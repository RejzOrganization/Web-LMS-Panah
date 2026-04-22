<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'level', 'avatar', 'is_approved', 'nisn', 'phone',
        'tinggi_badan', 'berat_badan', 'file_foto_3x4_atlet', 'file_foto_3x4_pelatih', 'file_kk_atlet', 'file_kk_pelatih', 'file_kartu_pelajar', 
        'file_sertifikat_kejuaraan', 'file_foto_kejuaraan', 'file_ktp', 'file_sertifikat_pelatih', 
        'file_daftar_prestasi'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_approved' => 'boolean',
        ];
    }

    public function isSuperAdmin(): bool { return $this->role === 'super_admin'; }
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isPelatih(): bool { return $this->role === 'pelatih'; }
    public function isAtlet(): bool { return $this->role === 'atlet'; }
    
    public function attempts() { return $this->hasMany(QuizAttempt::class); }
}