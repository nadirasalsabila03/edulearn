<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Latihan & Quiz - EduLearn</title>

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

        /* PAGE TITLE */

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

        /* QUIZ */

        .quiz-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .quiz-card {
            background: white;
            border: 1px solid #e1e8f0;
            border-radius: 14px;
            padding: 24px;
        }

        .quiz-icon {
            width: 52px;
            height: 52px;
            background: #e8f2ff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin-bottom: 15px;
        }

        .quiz-card h3 {
            font-size: 19px;
            margin-bottom: 8px;
        }

        .quiz-card p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .quiz-info {
            display: flex;
            gap: 20px;
            color: #64748b;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .quiz-button {
            display: block;
            text-align: center;
            background: #2788e8;
            color: white;
            text-decoration: none;
            padding: 11px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
        }

        .quiz-button:hover {
            background: #176fca;
        }

        .empty {
            background: white;
            border: 1px solid #e1e8f0;
            border-radius: 14px;
            padding: 45px;
            text-align: center;
        }

        .empty-icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .empty h3 {
            margin-bottom: 8px;
        }

        .empty p {
            color: #64748b;
            font-size: 14px;
        }

        @media (max-width: 950px) {
            .sidebar {
                width: 230px;
            }

            .quiz-list {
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
                <a href="{{ route('pelajaran') }}">
                    <span class="menu-icon">⌕</span>
                    Jelajahi Pelajaran
                </a>
            </li>

            <li>
                <a href="{{ route('latihan') }}" class="active">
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


            <div class="profile">

                <div class="profile-icon">
                    👤
                </div>

                <div class="profile-info">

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

            <h1>
                Latihan & Quiz
            </h1>

            <p>
                Uji pemahamanmu melalui latihan soal dan quiz
                dari berbagai mata pelajaran.
            </p>

        </div>


        <!-- QUIZ -->

        <div class="quiz-list">

            <!-- MATEMATIKA -->

            <div class="quiz-card">

                <div class="quiz-icon">
                    📐
                </div>

                <h3>
                    Latihan Matematika
                </h3>

                <p>
                    Uji pemahamanmu mengenai materi matematika
                    yang sudah dipelajari.
                </p>

                <div class="quiz-info">

                    <span>
                        📝 10 Soal
                    </span>

                    <span>
                        ⏱️ 15 Menit
                    </span>

                </div>

                <a
                    href="#"
                    class="quiz-button"
                >
                    Mulai Latihan →
                </a>

            </div>


            <!-- FISIKA -->

            <div class="quiz-card">

                <div class="quiz-icon">
                    ⚛️
                </div>

                <h3>
                    Quiz Fisika
                </h3>

                <p>
                    Kerjakan soal-soal fisika untuk menguji
                    pemahaman materi yang telah dipelajari.
                </p>

                <div class="quiz-info">

                    <span>
                        📝 10 Soal
                    </span>

                    <span>
                        ⏱️ 15 Menit
                    </span>

                </div>

                <a
                    href="#"
                    class="quiz-button"
                >
                    Mulai Quiz →
                </a>

            </div>


            <!-- KIMIA -->

            <div class="quiz-card">

                <div class="quiz-icon">
                    🧪
                </div>

                <h3>
                    Latihan Kimia
                </h3>

                <p>
                    Latihan soal untuk memperkuat pemahaman
                    konsep kimia.
                </p>

                <div class="quiz-info">

                    <span>
                        📝 10 Soal
                    </span>

                    <span>
                        ⏱️ 15 Menit
                    </span>

                </div>

                <a
                    href="#"
                    class="quiz-button"
                >
                    Mulai Latihan →
                </a>

            </div>


            <!-- BIOLOGI -->

            <div class="quiz-card">

                <div class="quiz-icon">
                    🧬
                </div>

                <h3>
                    Quiz Biologi
                </h3>

                <p>
                    Uji pemahamanmu mengenai berbagai materi
                    biologi SMA.
                </p>

                <div class="quiz-info">

                    <span>
                        📝 10 Soal
                    </span>

                    <span>
                        ⏱️ 15 Menit
                    </span>

                </div>

                <a
                    href="#"
                    class="quiz-button"
                >
                    Mulai Quiz →
                </a>

            </div>


            <!-- BAHASA INDONESIA -->

            <div class="quiz-card">

                <div class="quiz-icon">
                    📖
                </div>

                <h3>
                    Latihan Bahasa Indonesia
                </h3>

                <p>
                    Latihan membaca, memahami teks,
                    dan kemampuan berbahasa Indonesia.
                </p>

                <div class="quiz-info">

                    <span>
                        📝 10 Soal
                    </span>

                    <span>
                        ⏱️ 15 Menit
                    </span>

                </div>

                <a
                    href="#"
                    class="quiz-button"
                >
                    Mulai Latihan →
                </a>

            </div>


            <!-- BAHASA INGGRIS -->

            <div class="quiz-card">

                <div class="quiz-icon">
                    🌎
                </div>

                <h3>
                    Quiz Bahasa Inggris
                </h3>

                <p>
                    Latihan vocabulary, grammar,
                    reading, dan pemahaman Bahasa Inggris.
                </p>

                <div class="quiz-info">

                    <span>
                        📝 10 Soal
                    </span>

                    <span>
                        ⏱️ 15 Menit
                    </span>

                </div>

                <a
                    href="#"
                    class="quiz-button"
                >
                    Mulai Quiz →
                </a>

            </div>

        </div>

    </main>

</div>

</body>
</html>