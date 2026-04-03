<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengumpulanTugas extends Model
{
    protected $table = 'pengumpulan_tugas';

    protected $fillable = [
        'tugas_id',
        'user_id',
        'jawaban_text',
        'file',
        'link',
        'nilai',
        'komentar'
    ];

    // relasi ke tugas
    public function tugas()
    {
        return $this->belongsTo(Tugas::class);
    }
    public function pelatih()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function atlet()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}