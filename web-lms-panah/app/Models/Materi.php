<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Materi extends Model
{
    // Kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'user_id', 
        'judul', 
        'deskripsi', 
        'video_url', 
        'thumbnail', 
        'minggu_ke', 
        'level_target',
        'gambar',
        'pdf_path',
    ];

    /**
     * Relasi ke User (Guru pembuat materi)
     * Satu materi dimiliki oleh satu user (Guru)
     */
    public function pelatih(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}