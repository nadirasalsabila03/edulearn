<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Subject;
use Illuminate\Http\Request;

class QuizController extends Controller
{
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
}