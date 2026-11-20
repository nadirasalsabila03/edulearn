<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - EduLearn</title>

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
            color: #d8e7f5;
            margin-top: 3px;
        }

        .menu {
            list-style: none;
        }

        .menu li {
            margin-bottom: 8px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 13px 15px;
            color: white;
            text-decoration: none;
            border-radius: 9px;
            font-size: 16px;
        }

        .menu a:hover {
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

        .divider {
            height: 1px;
            background: rgba(255,255,255,0.2);
            margin: 25px 8px;
        }

        /* MAIN */
        .main {
            flex: 1;
            padding: 30px;
            min-width: 0;
        }

        /* TOPBAR */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            margin-bottom: 30px;
        }

        /* SEARCH */
        .search-wrapper {
            width: 60%;
            position: relative;
        }

        .search {
            width: 100%;
            background: white;
            border-radius: 12px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid #e1e8f0;
        }

        .search:focus-within {
            border-color: #2d8bea;
            box-shadow: 0 0 0 3px rgba(45,139,234,0.12);
        }

        .search span {
            font-size: 22px;
            color: #55718a;
        }

        .search input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 14px;
            color: #173b57;
            background: transparent;
        }

        .search input::placeholder {
            color: #8a9aaa;
        }

        /* PROFILE */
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
            font-size: 19px;
        }

        .profile-info strong {
            display: block;
            font-size: 14px;
        }

        .profile-info small {
            color: #64748b;
        }

        /* WELCOME */
        .welcome {
            background: #e8f4ff;
            padding: 28px 30px;
            border-radius: 14px;
            margin-bottom: 25px;
            border: 1px solid #d7e9f9;
        }

        .welcome h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #64748b;
            font-size: 14px;
        }

        /* STATISTIK */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat {
            background: white;
            padding: 22px;
            border-radius: 12px;
            border: 1px solid #e3eaf2;
        }

        .stat-icon {
            font-size: 25px;
            margin-bottom: 10px;
        }

        .stat h2 {
            font-size: 27px;
            margin-bottom: 5px;
        }

        .stat p {
            color: #64748b;
            font-size: 13px;
        }

        /* KELOLA DATA */
        .section-title {
            margin-bottom: 15px;
            font-size: 21px;
        }

        .manage {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .manage-card {
            display: block;
            background: white;
            border: 1px solid #e3eaf2;
            border-radius: 13px;
            padding: 22px;
            text-decoration: none;
            color: #173b57;
            transition: 0.2s;
            cursor: pointer;
        }

        .manage-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.06);
        }

        .manage-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            background: #eaf3ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 14px;
        }

        .manage-card h3 {
            margin-bottom: 7px;
        }

        .manage-card p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.5;
        }

        /* HASIL PENCARIAN KOSONG */
        .search-empty {
            display: none;
            background: white;
            border: 1px solid #e3eaf2;
            border-radius: 13px;
            padding: 25px;
            color: #64748b;
            text-align: center;
            grid-column: 1 / -1;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .sidebar {
                width: 230px;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 700px) {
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

            .divider {
                display: none;
            }

            .main {
                padding: 20px;
            }

            .topbar {
                display: block;
            }

            .search-wrapper {
                width: 100%;
                margin-bottom: 12px;
            }

            .profile {
                width: fit-content;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .manage {
                grid-template-columns: 1fr;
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
                <p>Panel Administrator</p>
            </div>
        </div>

        <ul class="menu">

            <li>
                <a href="{{ route('admin') }}" class="active">
                    <span class="menu-icon">⌂</span>
                    Dashboard
                </a>
            </li>

            <li>
                <a href="{{ route('admin.users') }}">
                    <span class="menu-icon">👥</span>
                    Data User
                </a>
            </li>

            <li>
                <a href="{{ route('admin.subjects') }}">
                    <span class="menu-icon">📚</span>
                    Pelajaran
                </a>
            </li>

            <li>
                <a href="{{ route('admin.materials') }}">
                    <span class="menu-icon">📖</span>
                    Materi
                </a>
            </li>

            <li>
                <a href="{{ route('admin.quizzes') }}">
                    <span class="menu-icon">📝</span>
                    Quiz & Soal
                </a>
            </li>

            <div class="divider"></div>

            <li>
                <a href="{{ route('admin.settings') }}">
                    <span class="menu-icon">⚙</span>
                    Pengaturan
                </a>
            </li>

            <li>
                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf

                    <button type="submit" style="
                        width:100%;
                        display:flex;
                        align-items:center;
                        gap:15px;
                        padding:13px 15px;
                        color:white;
                        background:transparent;
                        border:none;
                        border-radius:9px;
                        font-size:16px;
                        cursor:pointer;
                        text-align:left;
                    ">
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

            <div class="search-wrapper">

                <div class="search">
                    <span>⌕</span>

                    <input
                        type="text"
                        id="adminSearch"
                        placeholder="Cari user, pelajaran, materi, atau quiz..."
                        autocomplete="off"
                    >
                </div>

            </div>

            <div class="profile">

                <div class="profile-icon">👤</div>

                <div class="profile-info">
                    <strong>
                        {{ auth()->user()->name ?? 'Administrator' }}
                    </strong>

                    <small>Admin EduLearn</small>
                </div>

            </div>

        </div>

        <!-- WELCOME -->
        <section class="welcome">

            <h1>Selamat Datang, Admin 👋</h1>

            <p>
                Kelola data pengguna, pelajaran, materi, dan quiz EduLearn dengan mudah.
            </p>

        </section>

        <!-- STATISTIK -->
        <section class="stats">

            <div class="stat">
                <div class="stat-icon">👥</div>
                <h2>{{ $totalUsers ?? 0 }}</h2>
                <p>Total User</p>
            </div>

            <div class="stat">
                <div class="stat-icon">📚</div>
                <h2>{{ $totalSubjects ?? 0 }}</h2>
                <p>Total Pelajaran</p>
            </div>

            <div class="stat">
                <div class="stat-icon">📝</div>
                <h2>{{ $totalQuizzes ?? 0 }}</h2>
                <p>Total Quiz</p>
            </div>

        </section>

        <!-- KELOLA DATA -->
        <h2 class="section-title">
            Kelola Data EduLearn
        </h2>

        <section class="manage">

            <a href="{{ route('admin.users') }}" class="manage-card">
                <div class="manage-icon">👥</div>
                <h3>Data User</h3>
                <p>
                    Tambah, lihat, ubah, dan hapus data pengguna EduLearn.
                </p>
            </a>

            <a href="{{ route('admin.subjects') }}" class="manage-card">
                <div class="manage-icon">📚</div>
                <h3>Pelajaran</h3>
                <p>
                    Kelola daftar mata pelajaran yang tersedia untuk siswa.
                </p>
            </a>

            <a href="{{ route('admin.materials') }}" class="manage-card">
                <div class="manage-icon">📖</div>
                <h3>Materi</h3>
                <p>
                    Tambahkan dan kelola materi pembelajaran untuk setiap pelajaran.
                </p>
            </a>

            <a href="{{ route('admin.quizzes') }}" class="manage-card">
                <div class="manage-icon">📝</div>
                <h3>Quiz & Soal</h3>
                <p>
                    Kelola soal latihan dan quiz yang akan dikerjakan siswa.
                </p>
            </a>

            <div class="search-empty">
                Menu tidak ditemukan.
            </div>

        </section>

    </main>

</div>

<!-- JAVASCRIPT PENCARIAN -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('adminSearch');
    const welcome = document.querySelector('.welcome');
    const stats = document.querySelector('.stats');
    const sectionTitle = document.querySelector('.section-title');
    const manageCards = document.querySelectorAll('.manage-card');
    const emptyMessage = document.querySelector('.search-empty');

    if (!searchInput) return;

    const keywords = {
        'Data User': ['data user', 'user', 'pengguna'],
        'Pelajaran': ['pelajaran', 'mata pelajaran'],
        'Materi': ['materi', 'pembelajaran'],
        'Quiz & Soal': ['quiz', 'soal', 'kuis', 'latihan']
    };

    searchInput.addEventListener('input', function () {

        const keyword = this.value.toLowerCase().trim();
        let found = 0;

        if (keyword === '') {
            welcome.style.display = '';
            stats.style.display = '';
            sectionTitle.textContent = 'Kelola Data EduLearn';

            manageCards.forEach(function (card) {
                card.style.display = '';
            });

            emptyMessage.style.display = 'none';
            return;
        }

        welcome.style.display = 'none';
        stats.style.display = 'none';
        sectionTitle.textContent = 'Hasil Pencarian';

        manageCards.forEach(function (card) {

            const title = card.querySelector('h3')
                .textContent.trim();

            const cardKeywords = keywords[title] || [];

            const match = cardKeywords.some(function (item) {
                return item.includes(keyword) || keyword.includes(item);
            });

            if (match) {
                card.style.display = '';
                found++;
            } else {
                card.style.display = 'none';
            }
        });

        emptyMessage.style.display = found === 0 ? 'block' : 'none';

    });

});
</script>

</body>
</html>
