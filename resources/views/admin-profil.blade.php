<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin - EduLearn</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f8fc;
            color: #263445;
        }

        .sidebar {
            width: 280px;
            height: 100vh;
            background: #173b57;
            position: fixed;
            left: 0;
            top: 0;
            padding: 30px 20px;
            color: white;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 40px;
            padding-left: 12px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #dce7ef;
            padding: 15px;
            margin-bottom: 8px;
            border-radius: 9px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #2d8bea;
            color: white;
        }

        .main {
            margin-left: 280px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 20px 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .profile {
            text-align: right;
        }

        .profile strong {
            display: block;
            color: #173b57;
        }

        .profile small {
            color: #7b8794;
        }

        .page-title {
            margin-bottom: 25px;
        }

        .page-title h2 {
            color: #173b57;
            margin-bottom: 8px;
        }

        .page-title p {
            color: #7b8794;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
            max-width: 850px;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 20px;
            padding-bottom: 25px;
            margin-bottom: 25px;
            border-bottom: 1px solid #edf0f4;
        }

        .avatar {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: #e4f1ff;
            color: #2d8bea;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            font-weight: bold;
        }

        .admin-info h3 {
            color: #173b57;
            margin-bottom: 6px;
        }

        .admin-info p {
            color: #7b8794;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            font-weight: 600;
            color: #34495e;
        }

        .form-group input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #dce3eb;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }

        .form-group input:focus {
            border-color: #2d8bea;
        }

        .btn {
            background: #2d8bea;
            color: white;
            border: none;
            padding: 13px 22px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn:hover {
            background: #176fc5;
        }

        .success {
            background: #e5f8ec;
            color: #21834a;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 6px;
        }

        .logout {
            margin-top: 25px;
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="logo">EduLearn</div>

        <nav class="menu">
            <a href="{{ route('admin') }}">▦ Dashboard</a>
            <a href="{{ route('admin.users') }}">♙ Data User</a>
            <a href="{{ route('admin.subjects') }}">▤ Pelajaran</a>
            <a href="{{ route('admin.materials') }}">▣ Materi</a>
            <a href="{{ route('admin.quizzes') }}">☷ Quiz & Soal</a>
            <a href="{{ route('admin.settings') }}">⚙ Pengaturan</a>
            <a href="{{ route('admin.profile') }}" class="active">♙ Profil Admin</a>

            <div class="logout">
                <a href="#"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    ↪ Keluar
                </a>
            </div>
        </nav>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    </aside>

    <main class="main">

        <header class="topbar">
            <div>
                <strong>Profil Administrator</strong>
            </div>

            <div class="profile">
                <strong>{{ $admin->name }}</strong>
                <small>Admin EduLearn</small>
            </div>
        </header>

        <section class="page-title">
            <h2>Profil Admin</h2>
            <p>Kelola informasi akun administrator EduLearn.</p>
        </section>

        <section class="card">

            <div class="admin-info">
                <div class="avatar">
                    {{ strtoupper(substr($admin->name, 0, 1)) }}
                </div>

                <div>
                    <h3>{{ $admin->name }}</h3>
                    <p>Administrator EduLearn</p>
                </div>
            </div>

            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="success" style="background:#fff0f0;color:#c0392b;">
                    Periksa kembali data yang kamu masukkan.
                </div>
            @endif

            <form action="{{ route('admin.profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama Administrator</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $admin->name) }}"
                        required
                    >
                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Email Administrator</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $admin->email) }}"
                        required
                    >
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn">
                    Simpan Perubahan
                </button>
            </form>

        </section>

    </main>

</body>
</html>
