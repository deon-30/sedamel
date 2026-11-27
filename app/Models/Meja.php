<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meja extends Model
{
    use HasFactory;

    protected $table = 'meja';
    protected $primaryKey = 'id_meja';

    protected $fillable = [
        'nomor_meja',
        'kapasitas_max',
        'area',
        'status_meja',
    ];

    // ─── Relationships ──────────────────────────────────────

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'id_meja', 'id_meja');
    }

    // ─── Scopes ─────────────────────────────────────────────

    public function scopeTersedia($query)
    {
        return $query->where('status_meja', 'tersedia');
    }

    /**
     * Cek apakah meja tersedia pada tanggal dan sesi tertentu.
     * Mengembalikan meja yang TIDAK memiliki reservasi aktif (pending/confirmed)
     * pada tanggal dan sesi yang diminta.
     */
    public function scopeAvailableOn($query, string $tanggal, int $idSesi)
    {
        return $query->where('status_meja', 'tersedia')
            ->whereDoesntHave('reservasi', function ($q) use ($tanggal, $idSesi) {
                $q->where('tgl_reservasi', $tanggal)
                  ->where('id_sesi', $idSesi)
                  ->whereIn('status_reservasi', ['pending', 'confirmed']);
            });
    }
}
