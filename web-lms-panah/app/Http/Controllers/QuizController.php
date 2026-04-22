<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Option;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();
        $search = $request->input('search');
        $id = $request->input('id');

        $query = Quiz::with(['attempts' => function ($q) use ($userId) {
            $q->where('user_id', $userId)
                ->latest();
        }])
        ->where('is_active', true);
        if ($id) {
            $query->where('id', $id);
        }
        if ($search && !$id) {
            $query->where('title', 'like', '%' . $search . '%');
        }
        $quizzes = $query->latest()->get();
        return view('atlet.quiz.index', compact('quizzes', 'search'));
    }
    public function pelatihIndex(Request $request)
    {
        $search = $request->input('search');
        $id = $request->input('id');

        // $quizzes = Quiz::where('created_by', auth()->id())
        $quizzes = Quiz::with('pelatih')
            ->when($id, function ($query, $id) {
                return $query->where('id', $id);
            })
            ->when($search, function ($query, $search) {
                return $query->where('title', 'like', '%' . $search . '%');
            })
            ->latest()
            ->get();

        return view('pelatih.quiz.index', compact('quizzes', 'search'));
    }
    public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'max_attempt' => 'required|integer|min:1',
        'minggu' => 'required|integer|min:1',
        'questions.*.question' => 'required'
    ]);

    $quiz = Quiz::create([
        'title' => $request->title,
        'description' => $request->description,
        'time_limit' => $request->time_limit,
        'max_attempt' => $request->max_attempt,
        'created_by' => auth()->id(),
        'minggu' => $request->minggu,
        'is_active' => true 
    ]);

    foreach ($request->questions as $qIndex => $qData) {

        $question = Question::create([
            'quiz_id' => $quiz->id,
            'question' => $qData['question']
        ]);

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
            'max_attempt' => $request->max_attempt,
            'minggu' => $request->minggu //
        ]);

        return redirect()
        ->route('pelatih.quiz.index')
        ->with('success', 'Perubahan quiz berhasil disimpan!');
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
    public function toggleStatus($id)
    {
        $quiz = Quiz::findOrFail($id);

        // optional: pastikan hanya pembuat yang bisa ubah
        if ($quiz->created_by != auth()->id()) {
            abort(403);
        }

        $quiz->update([
            'is_active' => !$quiz->is_active
        ]);

        return back()->with('success', 'Status quiz berhasil diubah!');
    }
}