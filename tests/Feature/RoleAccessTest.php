<?php

namespace Tests\Feature;

use App\Models\Staf;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private int $n = 0;

    private function make(string $role, ?string $stafRole = null): User
    {
        $i = ++$this->n;
        $u = User::create([
            'username' => "u$i", 'email' => "u$i@t.test",
            'password' => 'secret-pass', 'role' => $role, 'status_aktif' => true,
        ]);
        if ($role === 'pelanggan') {
            \App\Models\Pelanggan::create(['id_user' => $u->id_user, 'nama_lengkap' => 'P']);
        } else {
            Staf::create(['id_user' => $u->id_user, 'nip' => "NIP$i", 'nama_staf' => 'S', 'staf_role' => $stafRole]);
        }
        return $u;
    }

    public function test_matrix(): void
    {
        $paths = [
            'dashboard' => '/admin/dashboard', 'meja' => '/admin/meja', 'menu' => '/admin/menu',
            'reservasi' => '/admin/reservasi', 'pembayaran' => '/admin/pembayaran',
            'kitchen' => '/admin/kitchen', 'customer' => '/customer/dashboard',
        ];
        $allowed = [
            'admin'     => ['dashboard', 'meja', 'menu', 'reservasi', 'pembayaran', 'kitchen', 'customer'],
            'kasir'     => ['reservasi', 'pembayaran'],
            'dapur'     => ['kitchen'],
            'pelanggan' => ['customer'],
        ];
        $users = [
            'admin' => $this->make('admin', null), 'kasir' => $this->make('staf', 'kasir'),
            'dapur' => $this->make('staf', 'dapur'), 'pelanggan' => $this->make('pelanggan'),
        ];

        foreach ($users as $name => $user) {
            foreach ($paths as $key => $path) {
                $status = $this->actingAs($user)->get($path)->getStatusCode();
                if (in_array($key, $allowed[$name])) {
                    $this->assertNotEquals(403, $status, "$name should reach $key");
                } else {
                    $this->assertEquals(403, $status, "$name must be blocked from $key (got $status)");
                }
            }
        }
    }

    public function test_staf_without_role_and_guests_are_blocked(): void
    {
        $u = $this->make('staf', null);
        $this->actingAs($u)->get('/admin/reservasi')->assertForbidden();
        $this->actingAs($u)->get('/admin/kitchen')->assertForbidden();
        auth()->logout();
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_login_redirects_per_role(): void
    {
        foreach ([['admin', null, '/admin/dashboard'], ['staf', 'kasir', '/admin/reservasi'], ['staf', 'dapur', '/admin/kitchen'], ['pelanggan', null, '/customer/dashboard']] as [$r, $s, $to]) {
            $u = $this->make($r, $s);
            $this->post('/login', ['email' => $u->email, 'password' => 'secret-pass'])->assertRedirect($to);
            auth()->logout();
        }
    }

    public function test_command_creates_once_and_skips_existing(): void
    {
        $this->artisan('sedamel:create-test-accounts')->assertSuccessful();
        $this->assertEquals(4, User::count());
        $this->assertNotNull(User::where('role', 'pelanggan')->first()->pelanggan);
        $this->assertEquals(['kasir', 'dapur'], Staf::whereNotNull('staf_role')->orderBy('id_staf')->pluck('staf_role')->all());
        $hash = User::where('username', 'kasir.sedamel')->value('password');

        $this->artisan('sedamel:create-test-accounts')->assertSuccessful();
        $this->assertEquals(4, User::count());
        $this->assertEquals($hash, User::where('username', 'kasir.sedamel')->value('password'));
    }
}
