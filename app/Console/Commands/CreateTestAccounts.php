<?php

namespace App\Console\Commands;

use App\Models\Pelanggan;
use App\Models\Staf;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Creates one account per role (admin, pelanggan, kasir, dapur).
 *
 * Safe by design: accounts whose email or username already exist are skipped
 * (never modified), nothing is deleted, and generated passwords are printed
 * once to the console only (never logged).
 */
class CreateTestAccounts extends Command
{
    protected $signature = 'sedamel:create-test-accounts
                            {--domain=sedamel.test : Email domain for the accounts}
                            {--dry-run : Show what would be created without writing}';

    protected $description = 'Create admin, pelanggan, kasir and dapur accounts (skips existing ones)';

    public function handle(): int
    {
        $domain = $this->option('domain');

        $accounts = [
            ['label' => 'Admin',          'username' => 'admin.sedamel',     'role' => 'admin',     'staf_role' => null,    'jabatan' => 'Administrator', 'nip' => 'ADM-0001', 'nama' => 'Admin SEDAMEL'],
            ['label' => 'Pelanggan',      'username' => 'pelanggan.sedamel', 'role' => 'pelanggan', 'staf_role' => null,    'jabatan' => null,            'nip' => null,       'nama' => 'Pelanggan Uji SEDAMEL'],
            ['label' => 'Kasir',          'username' => 'kasir.sedamel',     'role' => 'staf',      'staf_role' => 'kasir', 'jabatan' => 'Kasir',         'nip' => 'KSR-0001', 'nama' => 'Kasir SEDAMEL'],
            ['label' => 'Dapur (Kitchen)', 'username' => 'dapur.sedamel',    'role' => 'staf',      'staf_role' => 'dapur', 'jabatan' => 'Staf Dapur',    'nip' => 'DPR-0001', 'nama' => 'Dapur SEDAMEL'],
        ];

        $rows = [];

        foreach ($accounts as $a) {
            $email = $a['username'].'@'.$domain;

            $exists = User::where('email', $email)->orWhere('username', $a['username'])->exists()
                || ($a['nip'] && Staf::where('nip', $a['nip'])->exists());

            if ($exists) {
                $rows[] = [$a['label'], $email, $a['role'].($a['staf_role'] ? '/'.$a['staf_role'] : ''), 'SKIPPED (already exists)', '-'];
                continue;
            }

            if ($this->option('dry-run')) {
                $rows[] = [$a['label'], $email, $a['role'].($a['staf_role'] ? '/'.$a['staf_role'] : ''), 'would create', '-'];
                continue;
            }

            $password = Str::password(20, true, true, true, false);

            DB::transaction(function () use ($a, $email, $password) {
                $user = User::create([
                    'username'     => $a['username'],
                    'email'        => $email,
                    'password'     => Hash::make($password),
                    'role'         => $a['role'],
                    'status_aktif' => true,
                ]);

                if ($a['role'] === 'pelanggan') {
                    Pelanggan::create(['id_user' => $user->id_user, 'nama_lengkap' => $a['nama']]);
                } elseif ($a['role'] === 'staf' || $a['role'] === 'admin') {
                    Staf::create([
                        'id_user'   => $user->id_user,
                        'nip'       => $a['nip'],
                        'nama_staf' => $a['nama'],
                        'jabatan'   => $a['jabatan'],
                        'staf_role' => $a['staf_role'],
                    ]);
                }
            });

            // Verify the stored hash authenticates with the generated password.
            $ok = Hash::check($password, User::where('email', $email)->value('password'));

            $rows[] = [$a['label'], $email, $a['role'].($a['staf_role'] ? '/'.$a['staf_role'] : ''), $ok ? 'CREATED, login verified' : 'CREATED, VERIFY FAILED', $password];
        }

        $this->table(['Account', 'Email', 'Role', 'Result', 'Password (shown once)'], $rows);
        $this->warn('Store the passwords now; they cannot be shown again. Change them after first login.');

        return self::SUCCESS;
    }
}
