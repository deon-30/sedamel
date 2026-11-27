<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Reservasi extends Model
{
    use HasFactory;

    protected $table = 'reservasi';
    protected $primaryKey = 'id_reservasi';

    protected $fillable = [
        'id_pelanggan',
        'id_meja',
        'id_sesi',
        'tgl_reservasi',
        'jumlah_tamu',
        'status_reservasi',
        'kode_qr',
        'catatan_khusus',
    ];

    protected $casts = [
        'tgl_reservasi' => 'date',
    ];

    // ─── Boot ───────────────────────────────────────────────

    protected static function booted(): void
    {
        // Auto-generate kode QR unik saat reservasi dibuat
        static::creating(function (Reservasi $reservasi) {
            if (empty($reservasi->kode_qr)) {
                $reservasi->kode_qr = 'RSV-' . strtoupper(Str::random(10));
            }
        });
    }

    // ─── Relationships ──────────────────────────────────────

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function meja()
    {
        return $this->belongsTo(Meja::class, 'id_meja', 'id_meja');
    }

    public function sesiOperasional()
    {
        return $this->belongsTo(SesiOperasional::class, 'id_sesi', 'id_sesi');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_reservasi', 'id_reservasi');
    }

    public function detailPreorder()
    {
        return $this->hasMany(DetailPreorder::class, 'id_reservasi', 'id_reservasi');
    }

    // ─── Scopes ─────────────────────────────────────────────

    public function scopeHariIni($query)
    {
        return $query->where('tgl_reservasi', today());
    }

    public function scopeStatus($query, string $status)
    {
        return $query->where('status_reservasi', $status);
    }

    public function scopeAktif($query)
    {
        return $query->whereIn('status_reservasi', ['pending', 'confirmed']);
    }

    // ─── Computed ───────────────────────────────────────────

    /**
     * Total harga dari semua item pre-order.
     */
    public function getTotalPreorderAttribute(): float
    {
        return $this->detailPreorder->sum(function ($item) {
            return $item->jumlah * $item->harga_satuan;
        });
    }

    /**
     * Deposit yang harus dibayar (misalnya 50% dari total pre-order, minimum Rp 50.000).
     */
    public function getJumlahDepositAttribute(): float
    {
        $total = $this->total_preorder;
        if ($total <= 0) {
            return 50000; // Deposit minimum untuk reservasi tanpa pre-order
        }
        return max(50000, $total * 0.5);
    }
}
