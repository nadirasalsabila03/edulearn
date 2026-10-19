<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuestionController;


// ====================
// LOGIN & REGISTER
// ====================

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// ====================
// HALAMAN SISWA
// ====================

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Daftar pelajaran
    Route::get('/pelajaran', [SubjectController::class, 'index'])
        ->name('pelajaran');

    // Detail materi untuk siswa
    Route::get('/materi/{material}', [MaterialController::class, 'show'])
        ->name('materi.show');

    // Latihan quiz
    Route::get('/latihan', [QuizController::class, 'studentIndex'])
        ->name('latihan');

    // Profil
    Route::get('/profil', function () {
        return view('profil');
    })->name('profil');

    // Mengerjakan quiz
    Route::get('/quiz/{quiz}', [QuizController::class, 'showQuiz'])
        ->name('quiz.start');

    // Mengirim jawaban quiz
    Route::post('/quiz/{quiz}', [QuizController::class, 'submitQuiz'])
        ->name('quiz.submit');

    // Hasil quiz
    Route::get('/hasil-quiz/{result}', [QuizController::class, 'showResult'])
        ->name('quiz.result');


    // ====================
    // ADMIN DASHBOARD
    // ====================

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin');


    // ====================
    // ADMIN - DATA USER
    // ====================

    Route::get('/admin/users', [UserController::class, 'index'])
        ->name('admin.users');

    Route::get('/admin/users/create', [UserController::class, 'create'])
        ->name('admin.users.create');

    Route::post('/admin/users', [UserController::class, 'store'])
        ->name('admin.users.store');

    Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])
        ->name('admin.users.edit');

    Route::put('/admin/users/{user}', [UserController::class, 'update'])
        ->name('admin.users.update');

    Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])
        ->name('admin.users.destroy');


    // ====================
    // ADMIN - DATA PELAJARAN
    // ====================

    Route::get('/admin/subjects', [SubjectController::class, 'adminIndex'])
        ->name('admin.subjects');

    Route::get('/admin/subjects/create', [SubjectController::class, 'create'])
        ->name('admin.subjects.create');

    Route::post('/admin/subjects', [SubjectController::class, 'store'])
        ->name('admin.subjects.store');

    Route::get('/admin/subjects/{subject}/edit', [SubjectController::class, 'edit'])
        ->name('admin.subjects.edit');

    Route::put('/admin/subjects/{subject}', [SubjectController::class, 'update'])
        ->name('admin.subjects.update');

    Route::delete('/admin/subjects/{subject}', [SubjectController::class, 'destroy'])
        ->name('admin.subjects.destroy');


    // ====================
    // ADMIN - DATA MATERI
    // ====================

    Route::get('/admin/materials', [MaterialController::class, 'adminIndex'])
        ->name('admin.materials');

    Route::get('/admin/materials/create', [MaterialController::class, 'create'])
        ->name('admin.materials.create');

    Route::post('/admin/materials', [MaterialController::class, 'store'])
        ->name('admin.materials.store');

    Route::get('/admin/materials/{material}/edit', [MaterialController::class, 'edit'])
        ->name('admin.materials.edit');

    Route::put('/admin/materials/{material}', [MaterialController::class, 'update'])
        ->name('admin.materials.update');

    Route::delete('/admin/materials/{material}', [MaterialController::class, 'destroy'])
        ->name('admin.materials.destroy');


    // ====================
    // ADMIN - QUIZ
    // ====================

    Route::get('/admin/quizzes', [QuizController::class, 'adminIndex'])
        ->name('admin.quizzes');

    Route::get('/admin/quizzes/create', [QuizController::class, 'create'])
        ->name('admin.quizzes.create');

    Route::post('/admin/quizzes', [QuizController::class, 'store'])
        ->name('admin.quizzes.store');

    Route::get('/admin/quizzes/{quiz}/edit', [QuizController::class, 'edit'])
        ->name('admin.quizzes.edit');

    Route::put('/admin/quizzes/{quiz}', [QuizController::class, 'update'])
        ->name('admin.quizzes.update');

    Route::delete('/admin/quizzes/{quiz}', [QuizController::class, 'destroy'])
        ->name('admin.quizzes.destroy');


    // ====================
    // ADMIN - KELOLA SOAL QUIZ
    // ====================

    Route::get('/admin/quizzes/{quiz}/questions/create', [QuestionController::class, 'create'])
        ->name('admin.questions.create');

    Route::post('/admin/quizzes/{quiz}/questions', [QuestionController::class, 'store'])
        ->name('admin.questions.store');

});