<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $fillable = [
        'title',
        'description',
        'time_limit',
        'max_attempt',
        'created_by',
        'is_active',
        'minggu'
    ];

    // relasi ke pelatih
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function pelatih() {
        return $this->belongsTo(User::class, 'created_by'); // Karena di Quiz pakainya created_by
    }
}

