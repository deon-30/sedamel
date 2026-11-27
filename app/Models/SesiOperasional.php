<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SesiOperasional extends Model
{
    use HasFactory;

    protected $table = 'sesi_operasional';
    protected $primaryKey = 'id_sesi';

    protected $fillable = [
        'nama_sesi',
        'jam_mulai',
        'jam_selesai',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'jam_mulai' => 'datetime:H:i',
        'jam_selesai' => 'datetime:H:i',
    ];

    // ─── Relationships ──────────────────────────────────────

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'id_sesi', 'id_sesi');
    }

    // ─── Scopes ─────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
