<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz & Soal - Admin EduLearn</title>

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
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .header-left h1 {
            font-size: 28px;
            margin-bottom: 6px;
        }

        .header-left p {
            color: #64748b;
            font-size: 14px;
        }

        .header-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn-primary {
            background: #2d8bea;
            color: white;
        }

        .btn-primary:hover {
            background: #1876d1;
        }

        .btn-secondary {
            background: #edf2f7;
            color: #173b57;
        }

        .btn-secondary:hover {
            background: #dfe7ef;
        }

        .btn-edit {
            background: #e8f4ff;
            color: #1769aa;
        }

        .btn-edit:hover {
            background: #d8ecff;
        }

        .btn-delete {
            background: #ffe8e8;
            color: #c62828;
        }

        .btn-delete:hover {
            background: #ffd8d8;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            background: #e8f7ed;
            color: #247a3d;
            border: 1px solid #c8ead2;
        }

        .card {
            background: white;
            border: 1px solid #e3eaf2;
            border-radius: 12px;
            overflow: hidden;
        }

        .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #edf1f5;
            background: #f8fbff;
        }

        .card-header h2 {
            font-size: 17px;
            margin-bottom: 4px;
        }

        .card-header p {
            color: #64748b;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 15px 18px;
            text-align: left;
            border-bottom: 1px solid #edf1f5;
            font-size: 14px;
        }

        th {
            background: #f8fbff;
            color: #173b57;
            font-weight: bold;
        }

        td {
            color: #475569;
        }

        tbody tr:hover {
            background: #fafcff;
        }

        .quiz-title {
            color: #173b57;
            font-weight: bold;
        }

        .subject-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #e8f4ff;
            color: #1769aa;
            font-size: 12px;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .actions form {
            margin: 0;
        }

        .empty {
            text-align: center;
            padding: 50px 20px;
            color: #64748b;
        }

        .empty-icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .empty h3 {
            color: #173b57;
            margin-bottom: 7px;
        }

        .empty p {
            font-size: 14px;
            margin-bottom: 18px;
        }

        @media (max-width: 800px) {
            body {
                padding: 20px;
            }

            .header {
                display: block;
            }

            .header-actions {
                margin-top: 15px;
            }

            .card {
                overflow-x: auto;
            }

            table {
                min-width: 850px;
            }
        }

        @media (max-width: 500px) {
            body {
                padding: 15px;
            }

            .header-actions {
                display: block;
            }

            .header-actions .btn {
                display: block;
                width: 100%;
                text-align: center;
                margin-bottom: 8px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">

        <div class="header-left">
            <h1>Quiz & Soal</h1>

            <p>
                Kelola quiz pembelajaran EduLearn.
            </p>
        </div>

        <div class="header-actions">

            <a
                href="{{ route('admin') }}"
                class="btn btn-secondary"
            >
                ← Dashboard
            </a>

            <a
                href="{{ route('admin.quizzes.create') }}"
                class="btn btn-primary"
            >
                + Tambah Quiz
            </a>

        </div>

    </div>


    <!-- SUCCESS MESSAGE -->
    @if(session('success'))

        <div class="alert">
            {{ session('success') }}
        </div>

    @endif


    <!-- QUIZ TABLE -->
    <div class="card">

        <div class="card-header">

            <h2>Daftar Quiz</h2>

            <p>
                Daftar quiz yang tersedia di EduLearn.
            </p>

        </div>


        @if($quizzes->count() > 0)

            <table>

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Pelajaran</th>
                        <th>Judul Quiz</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>

                </thead>


                <tbody>

                    @foreach($quizzes as $quiz)

                        <tr>

                            <!-- NOMOR -->
                            <td>
                                {{ $loop->iteration }}
                            </td>


                            <!-- PELAJARAN -->
                            <td>

                                <span class="subject-badge">
                                    {{ $quiz->subject->name ?? '-' }}
                                </span>

                            </td>


                            <!-- JUDUL -->
                            <td>

                                <span class="quiz-title">
                                    {{ $quiz->title }}
                                </span>

                            </td>


                            <!-- DESKRIPSI -->
                            <td>

                                {{ $quiz->description ?? '-' }}

                            </td>


                            <!-- AKSI -->
                            <td>

                                <div class="actions">

                                    <!-- EDIT -->
                                    <a
                                        href="{{ route('admin.quizzes.edit', $quiz->id) }}"
                                        class="btn btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <!-- KELOLA SOAL -->
                                    <a
                                        href="{{ route('admin.questions.create', $quiz->id) }}"
                                        class="btn btn-edit"
                                    >
                                        Kelola Soal
                                    </a>


                                    <!-- HAPUS -->
                                    <form
                                        action="{{ route('admin.quizzes.destroy', $quiz->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus quiz ini?');"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-delete"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>


        @else

            <!-- KALAU BELUM ADA QUIZ -->

            <div class="empty">

                <div class="empty-icon">
                    📝
                </div>

                <h3>Belum Ada Quiz</h3>

                <p>
                    Belum ada quiz yang ditambahkan ke EduLearn.
                </p>

                <a
                    href="{{ route('admin.quizzes.create') }}"
                    class="btn btn-primary"
                >
                    + Tambah Quiz
                </a>

            </div>

        @endif

    </div>

</div>

</body>
</html>