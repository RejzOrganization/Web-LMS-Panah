<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas';

    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'deadline',
        'file',
        'minggu'
    ];

    // relasi ke pengumpulan
    public function pengumpulan()
    {
        return $this->hasMany(PengumpulanTugas::class);
    }

    public function pelatih() {
        return $this->belongsTo(User::class, 'user_id');
    }
}