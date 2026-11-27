<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPreorder extends Model
{
    use HasFactory;

    protected $table = 'detail_preorder';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_reservasi',
        'id_menu',
        'jumlah',
        'harga_satuan',
        'catatan_item',
        'status_masak',
    ];

    protected $casts = [
        'harga_satuan' => 'decimal:2',
    ];

    // ─── Relationships ──────────────────────────────────────

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'id_reservasi', 'id_reservasi');
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'id_menu', 'id_menu');
    }

    // ─── Accessors ──────────────────────────────────────────

    public function getSubtotalAttribute(): float
    {
        return $this->jumlah * $this->harga_satuan;
    }

    public function getSubtotalFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_masak) {
            'antrean'         => '🔴 Antrean',
            'dimasak'         => '🟡 Dimasak',
            'siap_disajikan'  => '🟢 Siap Disajikan',
            'disajikan'       => '✅ Disajikan',
            default           => $this->status_masak,
        };
    }
}
