<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - EduLearn</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f8fc;
            color: #173b57;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: #173b57;
            color: white;
            padding: 28px 18px;
            flex-shrink: 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 12px;
            margin-bottom: 40px;
        }

        .logo-icon { font-size: 35px; }

        .logo-text h2 { font-size: 25px; }

        .logo-text p {
            font-size: 12px;
            color: #d8e7f5;
            margin-top: 3px;
        }

        .menu { list-style: none; }

        .menu li { margin-bottom: 8px; }

        .menu a, .logout-button {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 13px 15px;
            color: white;
            text-decoration: none;
            border-radius: 9px;
            font-size: 15px;
        }

        .menu a:hover, .logout-button:hover {
            background: #24577f;
        }

        .menu a.active { background: #2d8bea; }

        .menu-icon {
            width: 24px;
            text-align: center;
            font-size: 19px;
        }

        .divider {
            height: 1px;
            background: rgba(255,255,255,.2);
            margin: 25px 8px;
        }

        .logout-button {
            width: 100%;
            background: transparent;
            border: none;
            cursor: pointer;
            text-align: left;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 30px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 9px 15px;
            border-radius: 10px;
            border: 1px solid #e3eaf2;
        }

        .profile-icon {
            width: 38px;
            height: 38px;
            background: #e5f1ff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-info strong {
            display: block;
            font-size: 14px;
        }

        .profile-info small { color: #64748b; }

        .page-heading { margin-bottom: 25px; }

        .page-heading h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #64748b;
            font-size: 14px;
        }

        .setting-card {
            background: white;
            border: 1px solid #e3eaf2;
            border-radius: 13px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .card-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 22px;
        }

        .card-icon {
            width: 45px;
            height: 45px;
            background: #eaf3ff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .card-heading h2 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .card-heading p {
            color: #64748b;
            font-size: 13px;
        }

        .form-group { margin-bottom: 20px; }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .form-control {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d7e0e8;
            border-radius: 8px;
            font-size: 14px;
            color: #173b57;
            background: white;
            outline: none;
        }

        .form-control:focus { border-color: #2d8bea; }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .help-text {
            color: #8490a3;
            font-size: 12px;
            margin-top: 7px;
        }

        .profile-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .profile-item {
            background: #f5f8fc;
            border-radius: 9px;
            padding: 16px;
        }

        .profile-item span {
            display: block;
            font-size: 12px;
            color: #64748b;
            margin-bottom: 7px;
        }

        .profile-item strong {
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .button {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }

        .button-primary {
            background: #2d8bea;
            color: white;
        }

        .button-primary:hover { background: #1976d2; }

        .save-area {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 30px;
        }

        .success-message {
            background: #e8f7ee;
            color: #21864a;
            border: 1px solid #bce5ca;
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .error-message {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        @media (max-width: 700px) {
            .container { display: block; }
            .sidebar { width: 100%; }
            .menu {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }
            .menu li { margin-bottom: 0; }
            .divider { display: none; }
            .main { padding: 20px; }
            .topbar { justify-content: flex-start; }
            .profile-details { grid-template-columns: 1fr; }
            .page-heading h1 { font-size: 23px; }
        }
    </style>
</head>

<body>
<div class="container">

    <aside class="sidebar">
        <div class="logo">
            <div class="logo-icon">🎓</div>
            <div class="logo-text">
                <h2>EduLearn</h2>
                <p>Panel Administrator</p>
            </div>
        </div>

        <ul class="menu">
            <li>
                <a href="{{ route('admin') }}">
                    <span class="menu-icon">⌂</span> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.users') }}">
                    <span class="menu-icon">👥</span> Data User
                </a>
            </li>
            <li>
                <a href="{{ route('admin.subjects') }}">
                    <span class="menu-icon">📚</span> Pelajaran
                </a>
            </li>
            <li>
                <a href="{{ route('admin.materials') }}">
                    <span class="menu-icon">📖</span> Materi
                </a>
            </li>
            <li>
                <a href="{{ route('admin.quizzes') }}">
                    <span class="menu-icon">📝</span> Quiz & Soal
                </a>
            </li>

            <div class="divider"></div>

            <li>
                <a href="{{ route('admin.settings') }}" class="active">
                    <span class="menu-icon">⚙</span> Pengaturan
                </a>
            </li>
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-button">
                        <span class="menu-icon">↪</span> Keluar
                    </button>
                </form>
            </li>
        </ul>
    </aside>

    <main class="main">

        <div class="topbar">
            <div class="profile">
                <div class="profile-icon">👤</div>
                <div class="profile-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>Administrator EduLearn</small>
                </div>
            </div>
        </div>

        <div class="page-heading">
            <h1>Pengaturan EduLearn</h1>
            <p>Kelola identitas website dan pengaturan kegiatan pembelajaran.</p>
        </div>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="error-message">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="error-message">
                <ul style="padding-left:20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- PROFIL ADMIN -->
        <section class="setting-card">
            <div class="card-heading">
                <div class="card-icon">👤</div>
                <div>
                    <h2>Profil Administrator</h2>
                    <p>Informasi akun administrator yang sedang masuk.</p>
                </div>
            </div>

            <div class="profile-details">
                <div class="profile-item">
                    <span>Nama Administrator</span>
                    <strong>{{ auth()->user()->name }}</strong>
                </div>

                <div class="profile-item">
                    <span>Email Administrator</span>
                    <strong>{{ auth()->user()->email }}</strong>
                </div>

                <div class="profile-item">
                    <span>Hak Akses</span>
                    <strong>Administrator</strong>
                </div>

                <div class="profile-item">
                    <span>Status Akun</span>
                    <strong>Aktif</strong>
                </div>
            </div>

            <p class="help-text">
                Untuk mengubah nama dan email, buka halaman Profil Admin.
            </p>

            <a href="{{ route('admin.profile') }}"
               class="button button-primary"
               style="margin-top:15px;">
                Kelola Profil Admin
            </a>
        </section>

        <!-- FORM PENGATURAN -->
        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            @method('PUT')

            <!-- IDENTITAS WEBSITE -->
            <section class="setting-card">
                <div class="card-heading">
                    <div class="card-icon">🌐</div>
                    <div>
                        <h2>Identitas Website</h2>
                        <p>Atur nama dan deskripsi platform EduLearn.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label>Nama Website</label>
                    <input
                        type="text"
                        name="app_name"
                        class="form-control"
                        value="{{ old('app_name', $setting->app_name) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Deskripsi Website</label>
                    <textarea
                        name="app_description"
                        class="form-control"
                    >{{ old('app_description', $setting->app_description) }}</textarea>
                </div>
            </section>

            <!-- AKADEMIK -->
            <section class="setting-card">
                <div class="card-heading">
                    <div class="card-icon">🎓</div>
                    <div>
                        <h2>Pengaturan Akademik</h2>
                        <p>Atur tahun ajaran yang sedang berlangsung.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label>Tahun Ajaran Aktif</label>
                    <input
                        type="text"
                        name="academic_year"
                        class="form-control"
                        value="{{ old('academic_year', $setting->academic_year) }}"
                        placeholder="Contoh: 2026/2027"
                        pattern="[0-9]{4}/[0-9]{4}"
                        required
                    >
                    <p class="help-text">
                        Gunakan format tahun ajaran, misalnya 2026/2027.
                    </p>
                </div>
            </section>

            <!-- KUIS -->
            <section class="setting-card">
                <div class="card-heading">
                    <div class="card-icon">📝</div>
                    <div>
                        <h2>Pengaturan Kuis</h2>
                        <p>Tentukan batas waktu pengerjaan kuis siswa.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label>Durasi Pengerjaan Kuis</label>

                    <select name="quiz_duration" class="form-control" required>
                        @foreach([5, 10, 15, 30] as $duration)
                            <option
                                value="{{ $duration }}"
                                {{ old('quiz_duration', $setting->quiz_duration) == $duration ? 'selected' : '' }}
                            >
                                {{ $duration }} Menit
                            </option>
                        @endforeach
                    </select>

                    <p class="help-text">
                        Durasi ini digunakan sebagai batas waktu pengerjaan kuis siswa.
                    </p>
                </div>
            </section>

            <div class="save-area">
                <button type="submit" class="button button-primary">
                    💾 Simpan Pengaturan
                </button>
            </div>

        </form>

    </main>
</div>
</body>
</html>
