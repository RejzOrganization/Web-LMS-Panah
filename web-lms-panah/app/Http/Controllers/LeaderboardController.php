<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;

class LeaderboardController extends Controller
{
    public function show($quizId)
    {
        $quiz = Quiz::findOrFail($quizId);

        // eager load user biar tidak N+1 query
        /**$leaderboard = QuizAttempt::with('user')
            ->where('quiz_id', $quizId)
            ->whereNotNull('score')
            ->orderByDesc('score')
            ->orderBy('finished_at')
            ->get();**/
        $leaderboard = QuizAttempt::with('user')
            ->selectRaw('user_id, MAX(score) as score, MIN(finished_at) as finished_at')
            ->addSelect('user_id')
            ->where('quiz_id', $quizId)
            ->whereNotNull('finished_at')
            ->groupBy('user_id')
            ->orderByDesc('score')
            ->orderBy('finished_at')
            ->get();

        return view('atlet.quiz.leaderboard', compact('quiz', 'leaderboard'));
    }
}