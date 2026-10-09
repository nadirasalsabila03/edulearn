<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - EduLearn</title>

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
            transition: 0.2s;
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

        /* TOPBAR */

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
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

        .search span {
            font-size: 20px;
        }

        .search input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 14px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 9px 15px;
            border-radius: 12px;
            border: 1px solid #e1e8f0;
        }

        .profile-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e8f2ff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-info strong {
            display: block;
            font-size: 14px;
        }

        .profile-info small {
            color: #64748b;
            font-size: 12px;
        }

        /* WELCOME */

        .welcome {
            background: linear-gradient(135deg, #173b57, #2788e8);
            color: white;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 25px;
        }

        .welcome h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .welcome p {
            font-size: 14px;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .start-button {
            display: inline-block;
            background: white;
            color: #173b57;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 13px;
        }

        /* STATS */

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e1e8f0;
            border-radius: 14px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            background: #e8f2ff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .stat-card h3 {
            font-size: 22px;
            margin-bottom: 4px;
        }

        .stat-card p {
            color: #64748b;
            font-size: 12px;
        }

        /* CONTENT */

        .box {
            background: white;
            border: 1px solid #e1e8f0;
            border-radius: 14px;
            padding: 22px;
        }

        .box-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .box-header h2 {
            font-size: 20px;
        }

        .see-all {
            color: #2788e8;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .subjects {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .subject {
            border: 1px solid #e1e8f0;
            border-radius: 12px;
            padding: 18px;
        }

        .subject-icon {
            font-size: 28px;
            margin-bottom: 12px;
        }

        .subject h3 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .subject p {
            font-size: 12px;
            color: #64748b;
        }

        @media (max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .subjects {
                grid-template-columns: repeat(2, 1fr);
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

            .subjects {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 500px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .welcome h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="logo">
            <div class="logo-icon">🎓</div>

            <div class="logo-text">
                <h2>EduLearn</h2>
                <p>Bimbel Online untuk Siswa SMA</p>
            </div>
        </div>

        <ul class="menu">

            <li>
                <a href="{{ route('dashboard') }}" class="active">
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
                <a href="{{ route('pelajaran') }}">
                    <span class="menu-icon">⌕</span>
                    Jelajahi Pelajaran
                </a>
            </li>

            <li>
                <a href="{{ route('latihan') }}">
                    <span class="menu-icon">▤</span>
                    Latihan & Quiz
                </a>
            </li>

            <div class="menu-divider"></div>

            <li>
                <a href="{{ route('profil') }}">
                    <span class="menu-icon">♙</span>
                    Profil
                </a>
            </li>

            <li>
                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf

                    <button type="submit" class="logout-button">
                        <span class="menu-icon">↪</span>
                        Keluar
                    </button>
                </form>
            </li>

        </ul>

    </aside>


    <!-- MAIN -->

    <main class="main">

        <div class="topbar">

            <div class="search">
                <span>⌕</span>

                <input
                    type="text"
                    placeholder="Cari materi, pelajaran, atau latihan soal..."
                >
            </div>

            <div class="profile">

                <div class="profile-icon">
                    👤
                </div>

                <div class="profile-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>Siswa</small>
                </div>

            </div>

        </div>


        <!-- WELCOME -->

        <section class="welcome">

            <h1>
                Halo, {{ auth()->user()->name }}! 👋
            </h1>

            <p>
                Semangat belajar hari ini!
                Yuk lanjutkan perjalanan belajarmu bersama EduLearn.
            </p>

            <a
                href="{{ route('pelajaran') }}"
                class="start-button"
            >
                Mulai Belajar →
            </a>

        </section>


        <!-- STATS -->

        <section class="stats">

            <div class="stat-card">

                <div class="stat-icon">
                    📚
                </div>

                <div>
                    <h3>6</h3>
                    <p>Pelajaran</p>
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">
                    ✓
                </div>

                <div>
                    <h3>0</h3>
                    <p>Latihan Selesai</p>
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">
                    ⭐
                </div>

                <div>
                    <h3>-</h3>
                    <p>Nilai Rata-rata</p>
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">
                    📊
                </div>

                <div>
                    <h3>0%</h3>
                    <p>Progress Belajar</p>
                </div>

            </div>

        </section>


        <!-- PELAJARAN -->

        <section class="box">

            <div class="box-header">

                <h2>
                    Pelajaran Saya
                </h2>

                <a
                    href="{{ route('pelajaran') }}"
                    class="see-all"
                >
                    Lihat Semua →
                </a>

            </div>


            <div class="subjects">

                <div class="subject">
                    <div class="subject-icon">📐</div>
                    <h3>Matematika</h3>
                    <p>Pelajari konsep matematika untuk siswa SMA.</p>
                </div>

                <div class="subject">
                    <div class="subject-icon">⚛️</div>
                    <h3>Fisika</h3>
                    <p>Pelajari konsep dasar fisika untuk siswa SMA.</p>
                </div>

                <div class="subject">
                    <div class="subject-icon">🧪</div>
                    <h3>Kimia</h3>
                    <p>Pelajari konsep dasar kimia untuk siswa SMA.</p>
                </div>

                <div class="subject">
                    <div class="subject-icon">🧬</div>
                    <h3>Biologi</h3>
                    <p>Pelajari berbagai konsep biologi untuk siswa SMA.</p>
                </div>

                <div class="subject">
                    <div class="subject-icon">📖</div>
                    <h3>Bahasa Indonesia</h3>
                    <p>Tingkatkan kemampuan membaca dan menulis.</p>
                </div>

                <div class="subject">
                    <div class="subject-icon">🌎</div>
                    <h3>Bahasa Inggris</h3>
                    <p>Pelajari vocabulary, grammar, reading, dan komunikasi.</p>
                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>