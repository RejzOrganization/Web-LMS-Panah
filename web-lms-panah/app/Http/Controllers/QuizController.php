<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Option;

class QuizController extends Controller
{
    // list quiz untuk atlet
    public function index()
    {
        $userId = auth()->id();

        $quizzes = Quiz::with(['attempts' => function ($query) use ($userId) {
            $query->where('user_id', $userId)
                ->latest();
        }])->latest()->get();

        return view('atlet.quiz.index', compact('quizzes'));
    }
    public function pelatihIndex()
    {
        $quizzes = Quiz::latest()->get();

        return view('pelatih.quiz.index', compact('quizzes'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'max_attempt' => 'required|integer|min:1',
            'questions.*.question' => 'required'
        ]);

        $quiz = Quiz::create([
            'title' => $request->title,
            'description' => $request->description,
            'time_limit' => $request->time_limit,
            'max_attempt' => $request->max_attempt,
            'created_by' => auth()->id()
        ]);

        // loop soal
        foreach ($request->questions as $qIndex => $qData) {

            $question = Question::create([
                'quiz_id' => $quiz->id,
                'question' => $qData['question']
            ]);

            // loop opsi
            foreach ($qData['options'] as $oIndex => $opt) {

                Option::create([
                    'question_id' => $question->id,
                    'option_text' => $opt,
                    'is_correct' => ($qData['correct'] == $oIndex)
                ]);
            }
        }

        return back()->with('success', 'Quiz berhasil dibuat!');
    }
    public function edit($id)
    {
        $quiz = Quiz::with('questions.options')->findOrFail($id);

        return view('pelatih.quiz.edit', compact('quiz'));
    }
    public function update(Request $request, $id)
    {
        $quiz = Quiz::findOrFail($id);

        $quiz->update([
            'title' => $request->title,
            'description' => $request->description,
            'time_limit' => $request->time_limit,
            'max_attempt' => $request->max_attempt
        ]);

        return back()->with('success', 'Quiz berhasil diupdate');
    }
    public function destroy($id)
    {
        $quiz = Quiz::findOrFail($id);

        $quiz->delete();

        return back()->with('success', 'Quiz dihapus');
    }
    public function deleteQuestion($id)
    {
        $question = Question::findOrFail($id);
        $question->delete();

        return back()->with('success', 'Soal dihapus');
    }
    public function updateQuestion(Request $request, $id)
    {
        $question = Question::with('options')->findOrFail($id);
        
        $request->validate([
            'question' => 'required',
            'options.*' => 'required'
        ]);
        // update pertanyaan
        $question->update([
            'question' => $request->question
        ]);

        // update opsi
        foreach ($question->options as $index => $option) {

            $option->update([
                'option_text' => $request->options[$index],
                'is_correct' => ($request->correct == $index)
            ]);
        }

        return back()->with('success', 'Soal berhasil diupdate');
    }
}