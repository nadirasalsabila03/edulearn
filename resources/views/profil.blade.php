<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil - EduLearn</title>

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

        /* SIDEBAR */

        .sidebar {
            width: 280px;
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

        .logo-icon {
            font-size: 35px;
        }

        .logo-text h2 {
            font-size: 25px;
        }

        .logo-text p {
            font-size: 12px;
            margin-top: 3px;
            color: #d8e7f5;
        }

        .menu {
            list-style: none;
        }

        .menu li {
            margin-bottom: 8px;
        }

        .menu a,
        .logout-button {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 13px 15px;
            color: white;
            text-decoration: none;
            border-radius: 9px;
            font-size: 16px;
        }

        .menu a:hover,
        .logout-button:hover {
            background: #24577f;
        }

        .menu a.active {
            background: #2d8bea;
        }

        .menu-icon {
            width: 24px;
            text-align: center;
            font-size: 19px;
        }

        .menu-divider {
            height: 1px;
            background: rgba(255,255,255,0.2);
            margin: 25px 8px;
        }

        .logout-form {
            margin: 0;
        }

        .logout-button {
            width: 100%;
            background: transparent;
            border: none;
            cursor: pointer;
            text-align: left;
        }

        /* MAIN */

        .main {
            flex: 1;
            padding: 25px 30px;
            overflow-x: hidden;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .search {
            width: 55%;
            background: white;
            border-radius: 12px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid #e1e8f0;
        }

        .search input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 14px;
        }

        .profile-top {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 9px 15px;
            border-radius: 12px;
            border: 1px solid #e1e8f0;
        }

        .profile-top-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e8f2ff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-top-info strong {
            display: block;
            font-size: 14px;
        }

        .profile-top-info small {
            color: #64748b;
            font-size: 12px;
        }

        /* TITLE */

        .page-title {
            margin-bottom: 25px;
        }

        .page-title h1 {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .page-title p {
            color: #64748b;
            font-size: 14px;
        }

        /* PROFILE */

        .profile-layout {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 20px;
        }

        .profile-card,
        .info-card {
            background: white;
            border: 1px solid #e1e8f0;
            border-radius: 14px;
            padding: 25px;
        }

        .profile-card {
            text-align: center;
        }

        .avatar {
            width: 100px;
            height: 100px;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: #e8f2ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 45px;
        }

        .profile-card h2 {
            font-size: 20px;
            margin-bottom: 6px;
        }

        .profile-card p {
            color: #64748b;
            font-size: 13px;
        }

        .status {
            display: inline-block;
            margin-top: 18px;
            padding: 7px 14px;
            border-radius: 20px;
            background: #e8f7ee;
            color: #21864a;
            font-size: 12px;
            font-weight: bold;
        }

        .info-card h2 {
            font-size: 20px;
            margin-bottom: 22px;
        }

        .info-row {
            display: grid;
            grid-template-columns: 180px 1fr;
            padding: 15px 0;
            border-bottom: 1px solid #edf1f5;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #64748b;
            font-size: 13px;
        }

        .info-value {
            font-size: 14px;
            font-weight: 600;
        }

        /* NOTIFICATION */

        .success-message {
            padding: 13px 15px;
            background: #e8f7ee;
            color: #21864a;
            border: 1px solid #bce5ca;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .error-message {
            padding: 13px 15px;
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .warning-message {
            padding: 13px 15px;
            background: #fff8e1;
            color: #8a6200;
            border: 1px solid #ffe0a3;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.6;
        }

        /* FORM KELAS */

        .grade-form {
            margin-top: 25px;
            padding-top: 22px;
            border-top: 1px solid #edf1f5;
        }

        .grade-form label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .grade-form select {
            width: 100%;
            height: 46px;
            padding: 0 12px;
            border: 1px solid #d7e0e8;
            border-radius: 7px;
            font-size: 14px;
            color: #173b57;
            background: white;
            outline: none;
        }

        .grade-form select:focus {
            border-color: #1976d2;
        }

        .grade-form button {
            width: 100%;
            height: 46px;
            margin-top: 15px;
            border: none;
            border-radius: 7px;
            background: #1976d2;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .grade-form button:hover {
            background: #125fa8;
        }

        .note {
            margin-top: 20px;
            padding: 15px;
            background: #f5f9ff;
            border-radius: 10px;
            color: #52677a;
            font-size: 13px;
            line-height: 1.6;
        }

        @media (max-width: 900px) {
            .profile-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 750px) {
            .container {
                display: block;
            }

            .sidebar {
                width: 100%;
            }

            .menu {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .menu li {
                margin-bottom: 0;
            }

            .main {
                padding: 20px;
            }

            .topbar {
                display: block;
            }

            .search {
                width: 100%;
                margin-bottom: 12px;
            }

            .info-row {
                grid-template-columns: 1fr;
                gap: 6px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="logo">

            <div class="logo-icon">
                🎓
            </div>

            <div class="logo-text">
                <h2>EduLearn</h2>
                <p>Bimbel Online untuk Siswa SMA</p>
            </div>

        </div>

        <ul class="menu">

            <li>
                <a href="{{ route('dashboard') }}">
                    <span class="menu-icon">⌂</span>
                    Beranda
                </a>
            </li>

            <li>
                <a href="{{ route('pelajaran') }}">
                    <span class="menu-icon">▣</span>
                    Pelajaran Saya
                </a>
            </li>


            <li>
                <a href="{{ route('latihan') }}">
                    <span class="menu-icon">✎</span>
                    Latihan & Quiz
                </a>
            </li>

            <div class="menu-divider"></div>

            <li>
                <a href="{{ route('profil') }}" class="active">
                    <span class="menu-icon">♙</span>
                    Profil
                </a>
            </li>

            <li>
                <form
                    action="{{ route('logout') }}"
                    method="POST"
                    class="logout-form"
                >
                    @csrf

                    <button
                        type="submit"
                        class="logout-button"
                    >
                        <span class="menu-icon">↪</span>
                        Keluar
                    </button>

                </form>
            </li>

        </ul>

    </aside>


    <!-- MAIN -->

    <main class="main">

        <!-- TOPBAR -->

        <div class="topbar">

            <div class="search">
                <span>⌕</span>

                <input
                    type="text"
                    placeholder="Cari materi, pelajaran, atau latihan soal..."
                >
            </div>

            <div class="profile-top">

                <div class="profile-top-icon">
                    👤
                </div>

                <div class="profile-top-info">

                    <strong>
                        {{ auth()->user()->name }}
                    </strong>

                    <small>
                        Siswa
                    </small>

                </div>

            </div>

        </div>


        <!-- TITLE -->

        <div class="page-title">

            <h1>Profil Saya</h1>

            <p>
                Informasi akun dan pengaturan kelas EduLearn.
            </p>

        </div>


        <!-- NOTIFICATION -->

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        @if (session('warning'))
            <div class="warning-message">
                {{ session('warning') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error-message">
                {{ $errors->first() }}
            </div>
        @endif


        <!-- PROFILE CONTENT -->

        <div class="profile-layout">


            <!-- PROFILE CARD -->

            <div class="profile-card">

                <div class="avatar">
                    👤
                </div>

                <h2>
                    {{ auth()->user()->name }}
                </h2>

                <p>
                    {{ auth()->user()->email }}
                </p>

                <span class="status">
                    ● Akun Aktif
                </span>

            </div>


            <!-- INFORMATION -->

            <div class="info-card">

                <h2>Informasi Akun</h2>

                <div class="info-row">

                    <div class="info-label">
                        Nama Lengkap
                    </div>

                    <div class="info-value">
                        {{ auth()->user()->name }}
                    </div>

                </div>

                <div class="info-row">

                    <div class="info-label">
                        Email
                    </div>

                    <div class="info-value">
                        {{ auth()->user()->email }}
                    </div>

                </div>

                <div class="info-row">

                    <div class="info-label">
                        Status Akun
                    </div>

                    <div class="info-value">
                        Siswa
                    </div>

                </div>

                <div class="info-row">

                    <div class="info-label">
                        Kelas Saat Ini
                    </div>

                    <div class="info-value">

                        @if (auth()->user()->grade)
                            Kelas {{ auth()->user()->grade }}
                        @else
                            Belum dipilih
                        @endif

                    </div>

                </div>

                <div class="info-row">

                    <div class="info-label">
                        Bergabung Sejak
                    </div>

                    <div class="info-value">
                        {{ auth()->user()->created_at->format('d F Y') }}
                    </div>

                </div>


                <!-- FORM PILIH KELAS -->

                <form
                    action="{{ route('profil.update') }}"
                    method="POST"
                    class="grade-form"
                >

                    @csrf
                    @method('PUT')

                    <label for="grade">
                        Pilih Kelas
                    </label>

                    <select
                        name="grade"
                        id="grade"
                        required
                    >

                        <option value="">
                            -- Pilih Kelas --
                        </option>

                        <option
                            value="10"
                            {{ auth()->user()->grade == '10' ? 'selected' : '' }}
                        >
                            Kelas 10
                        </option>

                        <option
                            value="11"
                            {{ auth()->user()->grade == '11' ? 'selected' : '' }}
                        >
                            Kelas 11
                        </option>

                        <option
                            value="12"
                            {{ auth()->user()->grade == '12' ? 'selected' : '' }}
                        >
                            Kelas 12
                        </option>

                    </select>

                    <button type="submit">
                        Simpan Kelas
                    </button>

                </form>


                <div class="note">

                    Pilih kelas sesuai tingkat pendidikan saat ini.
                    Materi dan latihan soal nantinya akan disesuaikan
                    dengan kelas yang dipilih. Kamu juga bisa
                    mengganti kelas melalui halaman profil ini.

                </div>

            </div>

        </div>

    </main>

</div>

</body>
</html>