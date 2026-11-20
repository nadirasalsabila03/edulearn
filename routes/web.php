<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\SettingController;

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


// ====================
// HALAMAN PENGGUNA
// ====================

Route::middleware('auth')->group(function () {

    // ====================
    // LOGOUT
    // ====================

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // ====================
    // PROFIL SISWA
    // ====================

    Route::get('/profil', function () {
        return view('profil');
    })->name('profil');

    Route::put('/profil', [AuthController::class, 'updateProfile'])
        ->name('profil.update');


    // ====================
    // HALAMAN SISWA
    // ====================

    Route::middleware('check.grade')->group(function () {

        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        Route::get('/pelajaran', [SubjectController::class, 'index'])
            ->name('pelajaran');

        Route::get('/materi/{material}', [MaterialController::class, 'show'])
            ->name('materi.show');


        // DAFTAR LATIHAN DAN QUIZ

        Route::get('/latihan', [QuizController::class, 'studentIndex'])
            ->name('latihan');


        // MULAI LATIHAN ATAU QUIZ

        Route::get('/quiz/{quiz}', [QuizController::class, 'showQuiz'])
            ->name('quiz.start');


        // KIRIM JAWABAN LATIHAN

        Route::post('/latihan/{quiz}/periksa', [QuizController::class, 'checkPractice'])
            ->name('latihan.check');


        // KIRIM JAWABAN QUIZ

        Route::post('/quiz/{quiz}', [QuizController::class, 'submitQuiz'])
            ->name('quiz.submit');


        // HASIL QUIZ

        Route::get('/hasil-quiz/{result}', [QuizController::class, 'showResult'])
            ->name('quiz.result');

    });


    // ====================
    // ADMIN DASHBOARD
    // ====================

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin');


    // ====================
    // ADMIN - PENCARIAN
    // ====================

    Route::get('/admin/search', function (Request $request) {

        // Pastikan hanya admin yang dapat mencari data admin
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403
        );

        $keyword = trim($request->query('q', ''));

        if ($keyword === '') {
            return response()->json([]);
        }

        // Konfigurasi tabel dan kolom pencarian
        $configs = [

            [
                'table' => 'users',
                'type' => 'Data User',
                'fields' => ['name', 'email'],
                'route' => 'admin.users.edit',
            ],

            [
                'table' => 'subjects',
                'type' => 'Pelajaran',
                'fields' => ['name', 'title'],
                'route' => 'admin.subjects.edit',
            ],

            [
                'table' => 'materials',
                'type' => 'Materi',
                'fields' => ['title', 'name'],
                'route' => 'admin.materials.edit',
            ],

            [
                'table' => 'quizzes',
                'type' => 'Quiz',
                'fields' => ['title', 'name'],
                'route' => 'admin.quizzes.edit',
            ],

        ];

        $results = [];

        foreach ($configs as $config) {

            $table = $config['table'];

            // Periksa apakah tabel tersedia
            if (!Schema::hasTable($table)) {
                continue;
            }

            $columns = Schema::getColumnListing($table);

            // Ambil hanya kolom yang benar-benar tersedia
            $searchFields = array_values(array_intersect(
                $config['fields'],
                $columns
            ));

            if (!in_array('id', $columns) || empty($searchFields)) {
                continue;
            }

            // Proses pencarian
            $query = DB::table($table)->where(function ($q) use ($searchFields, $keyword) {

                foreach ($searchFields as $field) {
                    $q->orWhere(
                        $field,
                        'LIKE',
                        '%' . $keyword . '%'
                    );
                }

            });

            $items = $query->limit(8)->get();

            foreach ($items as $item) {

                $label = '';

                foreach ($searchFields as $field) {

                    if (!empty($item->$field)) {
                        $label = $item->$field;
                        break;
                    }

                }

                if ($label === '') {
                    continue;
                }

                $results[] = [
                    'type' => $config['type'],
                    'label' => $label,
                    'url' => route($config['route'], $item->id),
                ];

            }

        }

        return response()->json($results);

    })->name('admin.search');


    // ====================
    // ADMIN - PROFIL
    // ====================

    Route::get('/admin/profil', [SettingController::class, 'profile'])
        ->name('admin.profile');

    Route::put('/admin/profil', [SettingController::class, 'updateProfile'])
        ->name('admin.profile.update');


    // ====================
    // ADMIN - PENGATURAN
    // ====================

    Route::get('/admin/pengaturan', [SettingController::class, 'index'])
        ->name('admin.settings');

    Route::put('/admin/pengaturan', [SettingController::class, 'update'])
        ->name('admin.settings.update');


    
    // ====================
    // ADMIN - USER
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
    // ADMIN - PELAJARAN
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
    // ADMIN - MATERI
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
    // ADMIN - LATIHAN DAN QUIZ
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
    // ADMIN - KELOLA SOAL
    // ====================

    Route::get('/admin/quizzes/{quiz}/questions/create', [QuestionController::class, 'create'])
        ->name('admin.questions.create');

    Route::post('/admin/quizzes/{quiz}/questions', [QuestionController::class, 'store'])
        ->name('admin.questions.store');

});
