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
            border: none;
            background: transparent;
            border-radius: 9px;
            font-size: 16px;
            width: 100%;
            cursor: pointer;
            text-align: left;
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
            background: rgba(255,255,255,.2);
            margin: 25px 8px;
        }

        /* MAIN */
        .main {
            flex: 1;
            padding: 25px 30px;
            min-width: 0;
            overflow-x: hidden;
        }

        /* TOPBAR */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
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
            color: #64748b;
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
            background: #dcecff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .profile-info strong {
            display: block;
            font-size: 14px;
        }

        .profile-info small {
            color: #64748b;
        }

        /* HEADER */
        .welcome {
            background: linear-gradient(110deg, #e8f4ff, #dceeff);
            border-radius: 15px;
            padding: 30px 35px;
            margin-bottom: 22px;
            border: 1px solid #d7e9f9;
        }

        .welcome h1 {
            font-size: 29px;
            margin-bottom: 8px;
            color: #102f4d;
        }

        .welcome p {
            color: #55718a;
            font-size: 14px;
            line-height: 1.6;
        }

        /* FILTER KELAS */
        .filter-box {
            background: white;
            padding: 20px 23px;
            border: 1px solid #e1e8f0;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .filter-box label {
            display: block;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .filter-box form {
            width: 100%;
        }

        .filter-box select {
            padding: 11px 15px;
            width: 360px;
            max-width: 100%;
            border: 1px solid #dbe4ed;
            border-radius: 8px;
            background: white;
            color: #173b57;
            font-size: 14px;
            outline: none;
            cursor: pointer;
        }

        .filter-box select:focus {
            border-color: #2d8bea;
        }

        .grade-note {
            margin-top: 10px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.5;
        }

        /* SECTION */
        .section {
            margin-bottom: 30px;
        }

        .section-title {
            margin-bottom: 16px;
        }

        .section-title h2 {
            font-size: 21px;
            margin-bottom: 6px;
        }

        .section-title p {
            color: #64748b;
            font-size: 13px;
        }

        /* CARDS */
        .quiz-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .quiz-card {
            display: block;
            background: white;
            border: 1px solid #e3eaf2;
            border-radius: 13px;
            padding: 22px;
            color: #173b57;
            transition: .2s;
        }

        .quiz-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,.06);
        }

        .card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .quiz-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            background: #eaf3ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .quiz-label {
            background: #eaf3ff;
            color: #2788e8;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .quiz-label.test {
            background: #fff2df;
            color: #c17a17;
        }

        .quiz-card h3 {
            font-size: 17px;
            margin-bottom: 8px;
        }

        .quiz-card .description {
            color: #64748b;
            font-size: 13px;
            line-height: 1.5;
            min-height: 40px;
            margin-bottom: 15px;
        }

        .quiz-info {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            padding: 13px 0;
            border-top: 1px solid #edf1f5;
            color: #64748b;
            font-size: 12px;
            margin-bottom: 15px;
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
            transition: .2s;
        }

        .quiz-button:hover {
            background: #176fca;
        }

        /* EMPTY */
        .empty {
            grid-column: 1 / -1;
            background: white;
            border: 1px solid #e1e8f0;
            border-radius: 13px;
            padding: 35px 20px;
            text-align: center;
        }

        .empty-icon {
            font-size: 35px;
            margin-bottom: 12px;
        }

        .empty h3 {
            margin-bottom: 8px;
            font-size: 16px;
        }

        .empty p {
            color: #64748b;
            font-size: 13px;
        }

        .no-result {
            display: none;
            text-align: center;
            padding: 20px;
            color: #64748b;
            font-size: 13px;
        }

        /* ALERT */
        .alert {
            padding: 13px 17px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .alert-warning {
            background: #fef3c7;
            color: #92400e;
        }

        /* RESPONSIVE */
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

            .menu-divider {
                display: none;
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

            .profile {
                width: fit-content;
            }

            .filter-box select {
                width: 100%;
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
                <a href="{{ route('latihan') }}" class="active">
                    <span class="menu-icon">▤</span>
                    Latihan & Quiz
                </a>
            </li>

            <li>
                <a href="{{ route('profil') }}">
                    <span class="menu-icon">♙</span>
                    Profil
                </a>
            </li>

            <div class="menu-divider"></div>

            <li>
                <form action="{{ route('logout') }}" method="POST">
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

        <!-- TOPBAR -->
        <div class="topbar">

            <div class="search">
                <span>⌕</span>
                <input
                    type="text"
                    id="searchInput"
                    placeholder="Cari latihan atau quiz..."
                >
            </div>

            <div class="profile">
                <div class="profile-icon">👤</div>

                <div class="profile-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>
                        Siswa - Kelas {{ auth()->user()->grade ?? '-' }}
                    </small>
                </div>
            </div>

        </div>

        <!-- ALERT -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning">
                {{ session('warning') }}
            </div>
        @endif

        <!-- HEADER -->
        <div class="welcome">
            <h1>Latihan & Quiz</h1>
            <p>
                Tingkatkan pemahaman enam mata pelajaran melalui latihan soal
                dan uji kemampuanmu melalui quiz.
            </p>
        </div>

        <!-- FILTER KELAS -->
        <div class="filter-box">

            <label for="grade">Pilih Kelas Pembelajaran</label>

            <form action="{{ route('latihan') }}" method="GET">

                <select
                    name="grade"
                    id="grade"
                    onchange="this.form.submit()"
                >
                    <option value="10"
                        {{ (string) $selectedGrade === '10' ? 'selected' : '' }}>
                        Kelas 10
                    </option>

                    <option value="11"
                        {{ (string) $selectedGrade === '11' ? 'selected' : '' }}>
                        Kelas 11
                    </option>

                    <option value="12"
                        {{ (string) $selectedGrade === '12' ? 'selected' : '' }}>
                        Kelas 12
                    </option>
                </select>

            </form>

            <p class="grade-note">
                Kelas akun kamu: {{ auth()->user()->grade ?? '-' }}.
                Kamu bisa memilih kelas lain untuk menjelajahi latihan dan quiz.
            </p>

        </div>

        <!-- LATIHAN SOAL -->
        <section class="section">

            <div class="section-title">
                <h2>📚 Latihan Soal</h2>
                <p>
                    Kerjakan latihan dari berbagai mata pelajaran
                    untuk memperdalam pemahaman materi.
                </p>
            </div>

            <div class="quiz-list">

                @forelse($quizzes->where('type', 'latihan') as $quiz)

                    <div class="quiz-card">

                        <div class="card-top">
                            <div class="quiz-icon">📝</div>
                            <span class="quiz-label">LATIHAN</span>
                        </div>

                        <h3>{{ $quiz->title }}</h3>

                        <p class="description">
                            {{ $quiz->description ?: 'Latihan soal untuk menguji pemahaman materi.' }}
                        </p>

                        <div class="quiz-info">
                            <span>
                                📘 {{ $quiz->subject->name ?? 'Mata Pelajaran' }}
                            </span>

                            <span>
                                🎓 Kelas {{ $quiz->grade }}
                            </span>

                            <span>
                                📝 {{ $quiz->questions->count() }} soal
                            </span>
                        </div>

                        <a
                            href="{{ route('quiz.start', [
                                'quiz' => $quiz->id,
                                'grade' => $selectedGrade
                            ]) }}"
                            class="quiz-button"
                        >
                            Mulai Latihan →
                        </a>

                    </div>

                @empty

                    <div class="empty">
                        <div class="empty-icon">📚</div>
                        <h3>Belum Ada Latihan Soal</h3>
                        <p>
                            Latihan kelas {{ $selectedGrade }} belum tersedia.
                        </p>
                    </div>

                @endforelse

            </div>
        </section>

        <!-- QUIZ -->
        <section class="section">

            <div class="section-title">
                <h2>🏆 Quiz</h2>
                <p>
                    Uji pemahamanmu dari berbagai mata pelajaran
                    dan lihat hasil nilai pengerjaan.
                </p>
            </div>

            <div class="quiz-list">

                @forelse($quizzes->where('type', 'quiz') as $quiz)

                    <div class="quiz-card">

                        <div class="card-top">
                            <div class="quiz-icon">🏆</div>
                            <span class="quiz-label test">QUIZ</span>
                        </div>

                        <h3>{{ $quiz->title }}</h3>

                        <p class="description">
                            {{ $quiz->description ?: 'Uji kemampuanmu melalui quiz.' }}
                        </p>

                        <div class="quiz-info">
                            <span>
                                📘 {{ $quiz->subject->name ?? 'Mata Pelajaran' }}
                            </span>

                            <span>
                                🎓 Kelas {{ $quiz->grade }}
                            </span>

                            <span>
                                📝 {{ $quiz->questions->count() }} soal
                            </span>
                        </div>

                        <a
                            href="{{ route('quiz.start', [
                                'quiz' => $quiz->id,
                                'grade' => $selectedGrade
                            ]) }}"
                            class="quiz-button"
                        >
                            Mulai Quiz →
                        </a>

                    </div>

                @empty

                    <div class="empty">
                        <div class="empty-icon">🏆</div>
                        <h3>Belum Ada Quiz</h3>
                        <p>
                            Quiz kelas {{ $selectedGrade }} belum tersedia.
                        </p>
                    </div>

                @endforelse

            </div>
        </section>

        <div class="no-result" id="noResult">
            Tidak ditemukan latihan atau quiz yang sesuai.
        </div>

    </main>
</div>

<!-- PENCARIAN LATIHAN DAN QUIZ -->
<script>
    const searchInput = document.getElementById('searchInput');
    const cards = document.querySelectorAll('.quiz-card');
    const noResult = document.getElementById('noResult');

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        let visibleCount = 0;

        cards.forEach(function (card) {
            const matches = card.textContent
                .toLowerCase()
                .includes(keyword);

            card.style.display = matches ? '' : 'none';

            if (matches) {
                visibleCount++;
            }
        });

        noResult.style.display =
            visibleCount === 0 && cards.length > 0
                ? 'block'
                : 'none';
    });
</script>

</body>
</html>
