<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Subject;
use Illuminate\Http\Request;
use App\Models\Result;

class QuizController extends Controller
{
    public function studentIndex()
{
    $quizzes = Quiz::with('subject')
        ->latest()
        ->get();

    return view('latihan', compact('quizzes'));
}

    public function adminIndex()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        $quizzes = Quiz::with('subject')->latest()->get();

        return view('quiz-admin', compact('quizzes'));
    }

    public function create()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        $subjects = Subject::orderBy('name')->get();

        return view('quiz-create', compact('subjects'));
    }

    public function store(Request $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Quiz::create([
            'subject_id' => $request->subject_id,
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('admin.quizzes')
            ->with('success', 'Quiz berhasil ditambahkan.');
    }

    public function edit(Quiz $quiz)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        $subjects = Subject::orderBy('name')->get();

        return view('quiz-edit', compact('quiz', 'subjects'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $quiz->update([
            'subject_id' => $request->subject_id,
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('admin.quizzes')
            ->with('success', 'Quiz berhasil diperbarui.');
    }

    public function destroy(Quiz $quiz)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        $quiz->delete();

        return redirect()
            ->route('admin.quizzes')
            ->with('success', 'Quiz berhasil dihapus.');
    }

    // MENAMPILKAN SOAL QUIZ UNTUK SISWA
public function showQuiz(Quiz $quiz)
{
    $quiz->load('subject', 'questions');

    if ($quiz->questions->isEmpty()) {
        return redirect()
            ->route('latihan')
            ->with('error', 'Quiz ini belum memiliki soal.');
    }

    return view('quiz-kerjakan', compact('quiz'));
}


// MEMERIKSA JAWABAN DAN MENYIMPAN NILAI
public function submitQuiz(Request $request, Quiz $quiz)
{
    $quiz->load('questions');

    $questions = $quiz->questions;

    if ($questions->isEmpty()) {
        return redirect()
            ->route('latihan')
            ->with('error', 'Quiz ini belum memiliki soal.');
    }

    $request->validate([
        'answers' => 'nullable|array',
        'answers.*' => 'nullable|string|in:A,B,C,D',
    ]);

    $answers = $request->input('answers', []);
    $correct = 0;
    $total = $questions->count();

    foreach ($questions as $question) {
        $studentAnswer = strtoupper(
            $answers[$question->id] ?? ''
        );

        $correctAnswer = strtoupper(
            trim($question->correct_answer ?? '')
        );

        if ($studentAnswer !== '' && $studentAnswer === $correctAnswer) {
            $correct++;
        }
    }

    $score = (int) round(($correct / $total) * 100);

    $result = Result::create([
        'user_id' => auth()->id(),
        'quiz_id' => $quiz->id,
        'score' => $score,
    ]);

    return redirect()->route('quiz.result', $result);
}


// MENAMPILKAN HASIL QUIZ
public function showResult(Result $result)
{
    if ((int) $result->user_id !== (int) auth()->id()) {
        abort(403);
    }

    $result->load('quiz.subject');

    return view('quiz-hasil', compact('result'));
}
}