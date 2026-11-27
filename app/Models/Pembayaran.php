<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_reservasi',
        'tgl_bayar',
        'jumlah_deposit',
        'metode_bayar',
        'status_bayar',
        'bukti_bayar',
    ];

    protected $casts = [
        'tgl_bayar' => 'datetime',
        'jumlah_deposit' => 'decimal:2',
    ];

    // ─── Relationships ──────────────────────────────────────

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'id_reservasi', 'id_reservasi');
    }

    // ─── Scopes ─────────────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status_bayar', 'pending');
    }

    public function scopeVerified($query)
    {
        return $query->where('status_bayar', 'verified');
    }

    // ─── Accessors ──────────────────────────────────────────

    public function getJumlahFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->jumlah_deposit, 0, ',', '.');
    }
}
