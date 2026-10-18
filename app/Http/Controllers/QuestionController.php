<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function create(Quiz $quiz)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        return view('question-create', compact('quiz'));
    }

    public function store(Request $request, Quiz $quiz)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'question' => 'required|string',
            'option_a' => 'required|string|max:1000',
            'option_b' => 'required|string|max:1000',
            'option_c' => 'required|string|max:1000',
            'option_d' => 'required|string|max:1000',
            'correct_answer' => 'required|in:A,B,C,D',
        ]);

        $validated['quiz_id'] = $quiz->id;

        Question::create($validated);

        return redirect()
            ->route('admin.questions.create', $quiz->id)
            ->with('success', 'Soal berhasil disimpan!');
    }
}