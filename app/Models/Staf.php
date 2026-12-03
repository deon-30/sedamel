<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staf extends Model
{
    use HasFactory;

    protected $table = 'staf';
    protected $primaryKey = 'id_staf';

    protected $fillable = [
        'id_user',
        'nip',
        'nama_staf',
        'jabatan',
        'staf_role',
        'no_hp',
    ];

    // ─── Relationships ──────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
