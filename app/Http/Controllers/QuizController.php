<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Subject;
use App\Models\Result;
use App\Models\Setting;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    // SISWA - DAFTAR LATIHAN DAN QUIZ
    public function studentIndex(Request $request)
    {
        $user = auth()->user();

        abort_unless($user, 403);

        $user->refresh();

        if ($user->role !== 'admin' && !$user->grade) {
            return redirect()->route('profil')
                ->with('warning', 'Silakan pilih kelas terlebih dahulu.');
        }

        $request->validate([
            'grade' => 'sometimes|in:10,11,12',
            'type' => 'sometimes|in:latihan,quiz',
        ]);

        // Kelas profil menjadi pilihan awal.
        // Dropdown tetap bisa memilih kelas lain.
        $selectedGrade = (string) $request->query(
            'grade',
            $user->grade ?? '10'
        );

        $quizzes = Quiz::with(['subject', 'questions'])
            ->where('grade', $selectedGrade)
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->where('type', $request->type);
            })
            ->orderBy('subject_id')
            ->latest()
            ->get();

        return view('latihan', compact(
            'quizzes',
            'selectedGrade'
        ));
    }

    // ADMIN - DAFTAR QUIZ
    public function adminIndex()
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403
        );

        $quizzes = Quiz::with('subject', 'questions')
            ->latest()
            ->get();

        return view('quiz-admin', compact('quizzes'));
    }

    // ADMIN - FORM TAMBAH
    public function create()
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403
        );

        $subjects = Subject::orderBy('name')->get();

        return view('quiz-create', compact('subjects'));
    }

    // ADMIN - SIMPAN
    public function store(Request $request)
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403
        );

        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'grade' => 'required|in:10,11,12',
            'type' => 'required|in:latihan,quiz',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Quiz::create($validated);

        return redirect()->route('admin.quizzes')
            ->with('success', 'Latihan/Quiz berhasil ditambahkan.');
    }

    // ADMIN - FORM EDIT
    public function edit(Quiz $quiz)
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403
        );

        $subjects = Subject::orderBy('name')->get();

        return view('quiz-edit', compact('quiz', 'subjects'));
    }

    // ADMIN - UPDATE
    public function update(Request $request, Quiz $quiz)
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403
        );

        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'grade' => 'required|in:10,11,12',
            'type' => 'required|in:latihan,quiz',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $quiz->update($validated);

        return redirect()->route('admin.quizzes')
            ->with('success', 'Data berhasil diperbarui.');
    }

    // ADMIN - HAPUS
    public function destroy(Quiz $quiz)
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403
        );

        $quiz->delete();

        return redirect()->route('admin.quizzes')
            ->with('success', 'Data berhasil dihapus.');
    }

    // SISWA - TAMPILKAN SOAL
    public function showQuiz(Request $request, Quiz $quiz)
    {
        $user = auth()->user();

        abort_unless($user, 403);

        $request->validate([
            'grade' => 'sometimes|in:10,11,12',
        ]);

        // Ambil kelas yang sedang dipilih pada dropdown.
        $selectedGrade = (string) $request->query(
            'grade',
            $user->grade
        );

        if ($user->role !== 'admin') {
            if (!$user->grade) {
                return redirect()->route('profil')
                    ->with('warning', 'Pilih kelas terlebih dahulu.');
            }

            // Pastikan kuis sesuai kelas yang dipilih.
            abort_unless(
                (string) $quiz->grade === $selectedGrade,
                403
            );
        }

        $quiz->load(['subject', 'questions']);

        if ($quiz->questions->isEmpty()) {
            return redirect()
                ->route('latihan', ['grade' => $selectedGrade])
                ->with('error', 'Belum ada soal untuk latihan atau kuis ini.');
        }

        $isPractice = $quiz->type === 'latihan';
        $remainingSeconds = null;

        // Simpan kelas pilihan untuk proses pengerjaan.
        session([
            'selected_grade_' . $quiz->id => $selectedGrade,
        ]);

        // TIMER HANYA UNTUK QUIZ
        if (!$isPractice) {
            $sessionKey = 'quiz_started_at_' . $quiz->id;
            $durationKey = 'quiz_duration_' . $quiz->id;

            $durationMinutes = (int) (
                Setting::value('quiz_duration') ?? 5
            );

            if (!session()->has($sessionKey)) {
                session([
                    $sessionKey => now()->timestamp,
                    $durationKey => $durationMinutes * 60,
                ]);
            }

            $elapsed = now()->timestamp - session($sessionKey);

            $durationSeconds = (int) session(
                $durationKey,
                $durationMinutes * 60
            );

            $remainingSeconds = max(
                0,
                $durationSeconds - $elapsed
            );
        }

        return view('quiz-kerjakan', compact(
            'quiz',
            'isPractice',
            'remainingSeconds',
            'selectedGrade'
        ));
    }

    // SISWA - PERIKSA JAWABAN LATIHAN
    public function checkPractice(Request $request, Quiz $quiz)
    {
        $user = auth()->user();

        abort_unless($user, 403);
        abort_unless($quiz->type === 'latihan', 404);

        $selectedGrade = (string) session(
            'selected_grade_' . $quiz->id,
            $user->grade
        );

        if ($user->role !== 'admin') {
            abort_unless(
                (string) $quiz->grade === $selectedGrade,
                403
            );
        }

        $quiz->load(['subject', 'questions']);
        $questions = $quiz->questions;

        if ($questions->isEmpty()) {
            return redirect()
                ->route('latihan', ['grade' => $selectedGrade])
                ->with('error', 'Belum ada soal.');
        }

        $request->validate([
            'answers' => 'nullable|array',
            'answers.*' => 'nullable|string|in:A,B,C,D',
        ]);

        $answers = $request->input('answers', []);
        $corrections = [];

        foreach ($questions as $question) {
            $studentAnswer = strtoupper(
                $answers[$question->id] ?? ''
            );

            $correctAnswer = strtoupper(
                trim($question->correct_answer ?? '')
            );

            $corrections[$question->id] = [
                'student_answer' => $studentAnswer,
                'correct_answer' => $correctAnswer,
                'is_correct' => (
                    $studentAnswer !== '' &&
                    $studentAnswer === $correctAnswer
                ),
            ];
        }

        session()->forget('selected_grade_' . $quiz->id);

        return view('latihan-hasil', compact(
            'quiz',
            'questions',
            'corrections'
        ));
    }

    // SISWA - KOREKSI JAWABAN QUIZ DAN SIMPAN NILAI
    public function submitQuiz(Request $request, Quiz $quiz)
    {
        $user = auth()->user();

        abort_unless($user, 403);
        abort_unless($quiz->type === 'quiz', 404);

        $selectedGrade = (string) session(
            'selected_grade_' . $quiz->id,
            $user->grade
        );

        if ($user->role !== 'admin') {
            abort_unless(
                (string) $quiz->grade === $selectedGrade,
                403
            );
        }

        $sessionKey = 'quiz_started_at_' . $quiz->id;
        $durationKey = 'quiz_duration_' . $quiz->id;

        // Pastikan quiz sudah dimulai.
        abort_unless(session()->has($sessionKey), 403);

        $request->validate([
            'answers' => 'nullable|array',
            'answers.*' => 'nullable|string|in:A,B,C,D',
        ]);

        $startedAt = session($sessionKey);

        $durationSeconds = (int) session(
            $durationKey,
            ((int) (Setting::value('quiz_duration') ?? 5)) * 60
        );

        $elapsed = now()->timestamp - $startedAt;

        $quiz->load(['subject', 'questions']);
        $questions = $quiz->questions;

        if ($questions->isEmpty()) {
            session()->forget([
                $sessionKey,
                $durationKey,
                'selected_grade_' . $quiz->id,
            ]);

            return redirect()->route('latihan')
                ->with('error', 'Belum ada soal.');
        }

        $answers = $request->input('answers', []);

        // Jika waktu sudah lewat lebih dari 10 detik,
        // jawaban tidak dihitung.
        if ($elapsed > ($durationSeconds + 10)) {
            $answers = [];
        }

        $correct = 0;
        $total = $questions->count();

        foreach ($questions as $question) {
            $studentAnswer = strtoupper(
                $answers[$question->id] ?? ''
            );

            $correctAnswer = strtoupper(
                trim($question->correct_answer ?? '')
            );

            if (
                $studentAnswer !== '' &&
                $studentAnswer === $correctAnswer
            ) {
                $correct++;
            }
        }

        $score = (int) round(($correct / $total) * 100);

        $result = Result::create([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
            'score' => $score,
        ]);

        // Hapus timer dan kelas pilihan setelah selesai.
        session()->forget([
            $sessionKey,
            $durationKey,
            'selected_grade_' . $quiz->id,
        ]);

        return redirect()->route('quiz.result', $result);
    }

    // SISWA - HASIL QUIZ
    public function showResult(Result $result)
    {
        abort_unless(
            auth()->check() &&
            (int) $result->user_id === (int) auth()->id(),
            403
        );

        $result->load('quiz.subject');

        return view('quiz-hasil', compact('result'));
    }
}
