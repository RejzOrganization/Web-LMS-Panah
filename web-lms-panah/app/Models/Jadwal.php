<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jadwal extends Model
{
    protected $fillable = [
        'user_id',
        'pertemuan_ke',
        'hari',
        'tanggal',
        'waktu_awal',
        'waktu_akhir'
    ];

    public function pelatih(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}