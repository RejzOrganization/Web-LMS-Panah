<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    protected $fillable = [
        'quiz_id',
        'user_id',
        'attempt_number',
        'score',
        'started_at',
        'finished_at'
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // attempt punya banyak jawaban
    public function answers()
    {
        return $this->hasMany(Answer::class, 'attempt_id');
    }
}