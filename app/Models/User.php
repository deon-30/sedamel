<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $primaryKey = 'id_user';

    protected $fillable = [
        'username',
        'password',
        'role',
        'email',
        'status_aktif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
        'password' => 'hashed',
    ];

    // ─── Relationships ──────────────────────────────────────

    public function staf()
    {
        return $this->hasOne(Staf::class, 'id_user', 'id_user');
    }

    public function pelanggan()
    {
        return $this->hasOne(Pelanggan::class, 'id_user', 'id_user');
    }

    // ─── Scopes ─────────────────────────────────────────────

    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeStaf($query)
    {
        return $query->where('role', 'staf');
    }

    public function scopePelanggan($query)
    {
        return $query->where('role', 'pelanggan');
    }

    public function scopeAktif($query)
    {
        return $query->where('status_aktif', true);
    }

    // ─── Helpers ────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStaf(): bool
    {
        return $this->role === 'staf';
    }

    public function isPelanggan(): bool
    {
        return $this->role === 'pelanggan';
    }
}
