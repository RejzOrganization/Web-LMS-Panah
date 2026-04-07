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
        'created_by'
    ];

    // relasi ke pelatih
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // quiz punya banyak soal
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    // quiz punya banyak attempt
    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }
}
