<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $material->title }} - EduLearn</title>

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

        .menu a,
        .logout-button {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 13px 15px;
            color: white;
            text-decoration: none;
            border-radius: 9px;
            font-size: 15px;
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

        /* KONTEN UTAMA */
        .main {
            flex: 1;
            padding: 28px 35px;
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 35px;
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

        .breadcrumb {
            margin-bottom: 20px;
            font-size: 14px;
            color: #64748b;
        }

        .breadcrumb a {
            color: #2788e8;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #64748b;
            font-size: 14px;
        }

        /* KARTU MATERI */
        .material-card {
            background: white;
            border: 1px solid #e1e8f0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(23, 59, 87, 0.04);
        }

        .material-header {
            background: #173b57;
            color: white;
            padding: 30px;
        }

        .material-label {
            display: inline-block;
            background: rgba(255,255,255,0.15);
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 17px;
        }

        .material-header h2 {
            font-size: 25px;
            line-height: 1.4;
            margin-bottom: 12px;
        }

        .material-meta {
            color: #d8e7f5;
            font-size: 13px;
        }

        .material-content {
            padding: 35px;
        }

        .content-title {
            font-size: 20px;
            margin-bottom: 25px;
            color: #173b57;
            padding-bottom: 15px;
            border-bottom: 1px solid #e1e8f0;
        }

        .content-text {
            width: 100%;
            min-width: 0;
            font-size: 15px;
            color: #475569;
            line-height: 1.9;
            overflow-wrap: break-word;
        }

        .lesson-content {
            min-width: 0;
        }

        /* FORMAT ISI MATERI */
        .lesson-content h2 {
            color: #173b57;
            font-size: 20px;
            line-height: 1.5;
            margin: 32px 0 14px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e8f2ff;
        }

        .lesson-content h2:first-child {
            margin-top: 0;
        }

        .lesson-content h3 {
            color: #24577f;
            font-size: 17px;
            margin: 22px 0 12px;
        }

        .lesson-content p {
            color: #475569;
            font-size: 15px;
            line-height: 1.9;
            margin-bottom: 14px;
        }

        .lesson-content ul,
        .lesson-content ol {
            padding-left: 25px;
            margin: 12px 0 22px;
        }

        .lesson-content li {
            color: #475569;
            font-size: 14px;
            line-height: 1.9;
            padding-left: 5px;
            margin-bottom: 5px;
        }

        .lesson-content strong {
            color: #173b57;
        }

        /* TABEL */
        .lesson-content table {
            display: block;
            width: 100%;
            max-width: 100%;
            border-collapse: collapse;
            margin: 18px 0 25px;
            font-size: 14px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .lesson-content thead,
        .lesson-content tbody {
            width: 100%;
        }

        .lesson-content th,
        .lesson-content td {
            min-width: 90px;
            vertical-align: middle;
            overflow-wrap: break-word;
        }

        .lesson-content thead {
            background: #173b57;
            color: white;
        }

        .lesson-content th {
            color: white;
            font-weight: bold;
            text-align: left;
        }

        .lesson-content th,
        .lesson-content td {
            border: 1px solid #dbe4ed;
            padding: 12px 14px;
        }

        .lesson-content tbody tr:nth-child(even) {
            background: #f5f8fc;
        }

        .lesson-content tbody tr:hover {
            background: #e8f2ff;
        }

        /* CONTOH SOAL */
        .lesson-example {
            background: #eff6ff;
            border-left: 4px solid #2788e8;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0 25px;
        }

        .lesson-example p {
            margin-bottom: 9px;
        }

        .lesson-example strong {
            color: #176fc5;
        }

        /* ILUSTRASI */
        .lesson-visual {
            background: #f5f8fc;
            border: 1px solid #dbe4ed;
            border-radius: 12px;
            padding: 22px;
            margin: 20px 0 25px;
            text-align: center;
            max-width: 100%;
            overflow: hidden;
        }

        .lesson-visual p {
            margin-bottom: 8px;
        }

        .lesson-visual ul {
            text-align: left;
        }

        .visual-title {
            font-weight: bold;
            font-size: 16px;
            color: #173b57;
            margin-bottom: 18px;
        }

        .visual-equation {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            max-width: 100%;
            font-size: 19px;
            font-weight: bold;
            color: #176fc5;
            padding: 15px;
            overflow-wrap: anywhere;
        }

        .visual-equation span {
            font-size: 13px;
            font-weight: normal;
            color: #64748b;
        }

        .lesson-visual svg {
            display: block;
            width: 100%;
            max-width: 450px;
            height: auto;
            margin: 0 auto 15px;
        }

        .lesson-content img {
            display: block;
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            margin: 20px auto;
        }

        .lesson-content figure {
            margin: 22px 0;
            text-align: center;
        }

        .lesson-content figcaption {
            color: #64748b;
            font-size: 12px;
            margin-top: 8px;
        }

        .lesson-content blockquote {
            background: #f5f8fc;
            border-left: 4px solid #2788e8;
            padding: 16px 20px;
            margin: 20px 0;
            border-radius: 8px;
            color: #475569;
        }

        /* FOOTER */
        .material-footer {
            border-top: 1px solid #e1e8f0;
            padding: 20px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .footer-info {
            color: #64748b;
            font-size: 12px;
        }

        .back-button {
            display: inline-block;
            background: #2788e8;
            color: white;
            padding: 11px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .back-button:hover {
            background: #176fc5;
        }

        /* RESPONSIVE TABLET */
        @media (max-width: 1000px) {
            .sidebar {
                width: 230px;
            }

            .main {
                padding: 24px;
            }

            .material-content {
                padding: 28px;
            }
        }

        /* RESPONSIVE HP */
        @media (max-width: 750px) {
            .container {
                display: block;
                min-height: 100vh;
            }

            .sidebar {
                width: 100%;
                padding: 18px 16px;
            }

            .logo {
                margin-bottom: 18px;
            }

            .menu {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 6px;
            }

            .menu li {
                margin-bottom: 0;
            }

            .menu a,
            .logout-button {
                gap: 8px;
                padding: 10px 12px;
                font-size: 13px;
            }

            .menu-divider-item {
                display: none;
            }

            .main {
                padding: 20px;
            }

            .topbar {
                margin-bottom: 24px;
            }

            .page-heading h1 {
                font-size: 24px;
            }

            .material-header,
            .material-content {
                padding: 22px;
            }

            .material-header h2 {
                font-size: 21px;
            }

            .material-footer {
                padding: 18px 22px;
                flex-direction: column;
                align-items: flex-start;
            }

            .lesson-content table {
                font-size: 12px;
            }

            .lesson-content th,
            .lesson-content td {
                padding: 8px;
            }
        }

        /* RESPONSIVE HP KECIL */
        @media (max-width: 480px) {
            .main {
                padding: 14px;
            }

            .profile {
                max-width: 100%;
            }

            .breadcrumb {
                font-size: 12px;
                line-height: 1.7;
            }

            .page-heading h1 {
                font-size: 22px;
            }

            .material-header,
            .material-content {
                padding: 18px;
            }

            .material-header h2 {
                font-size: 19px;
            }

            .content-title {
                font-size: 18px;
            }

            .lesson-content h2 {
                font-size: 18px;
                margin-top: 26px;
            }

            .lesson-content p {
                font-size: 14px;
            }

            .lesson-example,
            .lesson-visual {
                padding: 15px;
            }

            .visual-equation {
                font-size: 17px;
                padding: 10px 4px;
            }

            .material-footer {
                padding: 16px 18px;
            }

            .back-button {
                width: 100%;
                text-align: center;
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
                <a href="{{ route('pelajaran') }}" class="active">
                    <span class="menu-icon">▣</span>
                    Pelajaran Saya
                </a>
            </li>

            <li>
                <a href="{{ route('latihan') }}">
                    <span class="menu-icon">▤</span>
                    Latihan & Quiz
                </a>
            </li>

            <li class="menu-divider-item">
                <div class="menu-divider"></div>
            </li>

            <li>
                <a href="{{ route('profil') }}">
                    <span class="menu-icon">♙</span>
                    Profil
                </a>
            </li>

            <li>
                <form action="{{ route('logout') }}" method="POST"
                      class="logout-form">
                    @csrf

                    <button type="submit" class="logout-button">
                        <span class="menu-icon">↪</span>
                        Keluar
                    </button>
                </form>
            </li>

        </ul>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main">

        <div class="topbar">

            <div class="profile">
                <div class="profile-icon">👤</div>

                <div class="profile-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>
                        Siswa - Kelas {{ auth()->user()->grade }}
                    </small>
                </div>
            </div>

        </div>

        <div class="breadcrumb">
            <a href="{{ route('pelajaran') }}">Pelajaran Saya</a>
            / {{ $material->subject->name ?? 'Materi' }}
            / Detail Materi
        </div>

        <div class="page-heading">
            <h1>Detail Materi</h1>
            <p>Pelajari materi dan pahami setiap pembahasannya.</p>
        </div>

        <div class="material-card">

            <div class="material-header">

                <span class="material-label">
                    📚 {{ $material->subject->name ?? 'Mata Pelajaran' }}
                    · Kelas {{ $material->grade }}
                </span>

                <h2>{{ $material->title }}</h2>

                <div class="material-meta">
                    Materi pembelajaran EduLearn
                </div>

            </div>

            <div class="material-content">

                <h3 class="content-title">
                    📖 Isi Materi
                </h3>

                <div class="content-text lesson-content">
                    {!! $material->content !!}
                </div>

            </div>

            <div class="material-footer">

                <span class="footer-info">
                    Terus semangat belajar bersama EduLearn!
                </span>

                <a href="{{ route('pelajaran', ['grade' => $material->grade]) }}"
                   class="back-button">
                    ← Kembali ke Pelajaran
                </a>

            </div>

        </div>

    </main>

</div>

</body>
</html>