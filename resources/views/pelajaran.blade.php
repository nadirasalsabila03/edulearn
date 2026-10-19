<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pelajaran - EduLearn</title>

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

        .filter {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .filter button {
            border: 1px solid #dbe4ed;
            background: white;
            color: #52677a;
            padding: 9px 16px;
            border-radius: 8px;
            cursor: pointer;
        }

        .filter button.active {
            background: #2788e8;
            color: white;
            border-color: #2788e8;
        }

        .courses {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .course {
            background: white;
            border: 1px solid #e1e8f0;
            border-radius: 14px;
            padding: 22px;
        }

        .course-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            background: #e8f2ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin-bottom: 15px;
        }

        .course h3 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .course p {
            font-size: 13px;
            color: #64748b;
            line-height: 1.6;
            min-height: 42px;
            margin-bottom: 18px;
        }

        .progress {
            width: 100%;
            height: 8px;
            background: #e8edf2;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 7px;
        }

        .progress-bar {
            height: 100%;
            width: 0%;
            background: #2788e8;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #64748b;
            margin-bottom: 15px;
        }

        .learn-button {
            display: block;
            text-align: center;
            text-decoration: none;
            background: #2788e8;
            color: white;
            padding: 10px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
        }

        .empty {
            background: white;
            padding: 40px;
            border-radius: 14px;
            text-align: center;
        }

        @media (max-width: 1050px) {
            .sidebar {
                width: 230px;
            }

            .courses {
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

            .courses {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const courses = document.querySelectorAll('.course');
    const filterButtons = document.querySelectorAll('.filter button');

    let activeFilter = 'Semua';

    function filterCourses() {
        const keyword = searchInput.value.trim().toLowerCase();

        courses.forEach(function (course) {
            const heading = course.querySelector('h3');
            const paragraphs = course.querySelectorAll('p');

            const name = heading
                ? heading.textContent.trim().toLowerCase()
                : '';

            const description = Array.from(paragraphs)
                .map(function (p) {
                    return p.textContent.trim().toLowerCase();
                })
                .join(' ');

            // Pencarian teks
            let matchesSearch =
                name.includes(keyword) ||
                description.includes(keyword);

            // Kata sains menampilkan Fisika, Kimia, dan Biologi
            if (keyword === 'sains') {
                matchesSearch = [
                    'fisika',
                    'kimia',
                    'biologi'
                ].some(function (subject) {
                    return name.includes(subject);
                });
            }

            // Kata bahasa menampilkan Bahasa Indonesia dan Bahasa Inggris
            if (keyword === 'bahasa') {
                matchesSearch = name.includes('bahasa');
            }

            // Filter kategori
            let matchesFilter = true;

            if (activeFilter === 'Matematika') {
                matchesFilter = name.includes('matematika');
            } else if (activeFilter === 'Sains') {
                matchesFilter = [
                    'fisika',
                    'kimia',
                    'biologi'
                ].some(function (subject) {
                    return name.includes(subject);
                });
            } else if (activeFilter === 'Bahasa') {
                matchesFilter = name.includes('bahasa');
            }

            course.style.display =
                matchesSearch && matchesFilter ? '' : 'none';
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterCourses);
    }

    filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            filterButtons.forEach(function (item) {
                item.classList.remove('active');
            });

            button.classList.add('active');
            activeFilter = button.textContent.trim();

            filterCourses();
        });
    });
});
</script>

<body>

<div class="container">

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
                <a href="{{ route('pelajaran') }}" class="active">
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


    <main class="main">

        <div class="topbar">

            <div class="search">
                <span>⌕</span>

                <input
                type="text"
                id="searchInput"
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


        <div class="page-title">

            <h1>
                Pelajaran yang Sedang Kamu Ikuti
            </h1>

            <p>
                Lanjutkan belajar dan tingkatkan progress kamu
                di setiap mata pelajaran.
            </p>

        </div>


        <div class="filter">

            <button class="active">
                Semua
            </button>

            <button>
                Matematika
            </button>

            <button>
                Sains
            </button>

            <button>
                Bahasa
            </button>

        </div>


        @if ($subjects->count() > 0)

            <div class="courses">

                @foreach ($subjects as $subject)

                    <div class="course" data-name="{{ strtolower($subject->name . ' ' . ($subject->description ?? '')) }}">
                        <div class="course-icon">
                            📚
                        </div>

                        <h3>
                            {{ $subject->name }}
                        </h3>

                        <p>
                            {{ $subject->description }}
                        </p>

                        <div class="progress">
                            <div class="progress-bar"></div>
                        </div>

                        <div class="progress-info">
                            <span>Progress</span>
                            <span>0%</span>
                        </div>

                        @if ($subject->materials->count() > 0)
                        <a
                            href="{{ route('materi.show', $subject->materials->first()->id) }}"
                            class="learn-button"
                        >
                            Baca Materi →
                        </a>
                        @else
                            <span class="learn-button" style="background: #9ca3af;">
                            Materi Belum Tersedia
                        </span>
                        @endif

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty">

                <h3>
                    Belum ada pelajaran
                </h3>

                <p>
                    Data pelajaran belum tersedia.
                </p>

            </div>

        @endif

    </main>

</div>

</body>
</html>