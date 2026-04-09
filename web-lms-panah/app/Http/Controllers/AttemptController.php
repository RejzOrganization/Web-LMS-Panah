<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\Answer;
use App\Models\Option;
use Illuminate\Http\Request;

class AttemptController extends Controller
{
    public function start($quizId)
    {
        $quiz = Quiz::findOrFail($quizId);
        $userId = auth()->id();

        $lastAttempt = QuizAttempt::where('quiz_id', $quizId)
            ->where('user_id', $userId)
            ->latest()
            ->first();

        // ❌ kalau sudah mencapai max
        if ($lastAttempt && $lastAttempt->attempt_number >= $quiz->max_attempt) {
            return back()->with('error', 'Kesempatan habis');
        }

        // ✅ buat attempt baru
        $attempt = QuizAttempt::create([
            'quiz_id' => $quizId,
            'user_id' => $userId,
            'attempt_number' => $lastAttempt ? $lastAttempt->attempt_number + 1 : 1,
            'started_at' => now()
        ]);

        $questionIds = $quiz->questions()
            ->inRandomOrder()
            ->pluck('id')
            ->toArray();

        session(['quiz_'.$attempt->id => $questionIds]);

        return redirect()->route('quiz.question', [$attempt->id, 0]);
    }

    public function question($attemptId, $index)
    {
        $attempt = QuizAttempt::with('answers', 'quiz')->findOrFail($attemptId);

        // ✅ LOCK kalau sudah selesai
        if ($attempt->finished_at) {
            return redirect()->route('quiz.result', $attemptId);
        }

        // ✅ CEK WAKTU HABIS
        if ($this->isTimeUp($attempt)) {
            return redirect()->route('quiz.submit', $attemptId);
        }

        $questionIds = session('quiz_'.$attemptId);

        if (!$questionIds || !isset($questionIds[$index])) {
            return redirect()->route('quiz.submit', $attemptId);
        }

        $question = Question::with('options')
            ->findOrFail($questionIds[$index]);

        return view('atlet.quiz.question', compact(
            'attempt',
            'question',
            'index',
            'questionIds'
        ));
    }

    public function answer(Request $request, $attemptId, $index)
    {
        $request->validate([
            'option_id' => 'required|exists:options,id'
        ]);

        $attempt = QuizAttempt::findOrFail($attemptId);

        // ✅ CEK WAKTU HABIS (ANTI CHEAT)
        if ($this->isTimeUp($attempt)) {
            return redirect()->route('quiz.submit', $attemptId);
        }

        $questionIds = session('quiz_'.$attemptId);

        if (!$questionIds || !isset($questionIds[$index])) {
            return redirect()->route('quiz.question', [$attemptId, 0]);
        }

        $questionId = $questionIds[$index];

        Answer::updateOrCreate(
            [
                'attempt_id' => $attemptId,
                'question_id' => $questionId
            ],
            [
                'selected_option_id' => $request->option_id
            ]
        );

        return redirect()->route('quiz.question', [$attemptId, $index + 1]);
    }

    public function submit($attemptId)
    {
        $attempt = QuizAttempt::with('answers', 'quiz')->findOrFail($attemptId);

        // ✅ HANDLE kalau waktu habis
        if ($this->isTimeUp($attempt)) {
            $attempt->update([
                'finished_at' => now()
            ]);
        }

        $questionIds = session('quiz_'.$attemptId);
        $total = $questionIds ? count($questionIds) : 0;

        $correct = 0;

        foreach ($attempt->answers as $answer) {
            $option = Option::find($answer->selected_option_id);

            if ($option && $option->is_correct) {
                $correct++;
            }
        }

        $score = $total ? ($correct / $total) * 100 : 0;

        $attempt->update([
            'score' => $score,
            'finished_at' => now()
        ]);

        session()->forget('quiz_'.$attemptId);

        return view('atlet.quiz.result', compact('attempt', 'score'));
    }

    // ================= HELPER =================
    private function isTimeUp($attempt)
    {
        if (!$attempt->quiz->time_limit || !$attempt->started_at) {
            return false;
        }

        $timeLimit = $attempt->quiz->time_limit * 60;
        $elapsed = now()->diffInSeconds($attempt->started_at);

        return $elapsed >= $timeLimit;
    }
}