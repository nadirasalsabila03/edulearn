<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pelajaran - EduLearn</title>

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
            min-height: 100vh;
            padding: 30px;
        }

        .content {
            max-width: 1000px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 6px;
        }

        .header p {
            color: #64748b;
            font-size: 14px;
        }

        .button {
            text-decoration: none;
            border-radius: 8px;
            padding: 11px 18px;
            font-size: 14px;
        }

        .back-button {
            background: #173b57;
            color: white;
        }

        .back-button:hover {
            background: #24577f;
        }

        .add-button {
            background: #2d8bea;
            color: white;
        }

        .add-button:hover {
            background: #1877d1;
        }

        .actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .success {
            background: #ecfdf3;
            color: #067647;
            border: 1px solid #abefc6;
            padding: 14px 18px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            border: 1px solid #e3eaf2;
            border-radius: 13px;
            overflow: hidden;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f5f8fc;
            text-align: left;
            padding: 15px;
            font-size: 13px;
            color: #173b57;
        }

        td {
            padding: 15px;
            border-top: 1px solid #edf1f5;
            font-size: 14px;
            vertical-align: top;
        }

        .description {
            color: #64748b;
            line-height: 1.5;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .edit-button {
            background: #eef6ff;
            color: #1769aa;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 7px;
            font-size: 13px;
        }

        .delete-button {
            background: #fff0f0;
            color: #b42318;
            border: none;
            padding: 8px 12px;
            border-radius: 7px;
            font-size: 13px;
            cursor: pointer;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }

        @media (max-width: 600px) {

            .container {
                padding: 20px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .actions {
                width: 100%;
            }

            .button {
                flex: 1;
                text-align: center;
            }
        }
    </style>

</head>

<body>

<div class="container">

    <div class="content">

        <div class="header">

            <div>
                <h1>Data Pelajaran</h1>

                <p>
                    Kelola daftar pelajaran EduLearn.
                </p>
            </div>

            <div class="actions">

                <a
                    href="{{ route('admin') }}"
                    class="button back-button"
                >
                    ← Kembali
                </a>

                <a
                    href="{{ route('admin.subjects.create') }}"
                    class="button add-button"
                >
                    + Tambah Pelajaran
                </a>

            </div>

        </div>


        @if(session('success'))

            <div class="success">
                {{ session('success') }}
            </div>

        @endif


        <div class="card">

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Nama Pelajaran</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($subjects as $subject)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $subject->name }}
                                    </strong>
                                </td>

                                <td class="description">
                                    {{ $subject->description ?? '-' }}
                                </td>

                                <td>

                                    <div class="action-buttons">

                                        <a
                                            href="{{ route('admin.subjects.edit', $subject->id) }}"
                                            class="edit-button"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.subjects.destroy', $subject->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pelajaran ini?');"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="delete-button"
                                            >
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="4"
                                    class="empty"
                                >
                                    Belum ada data pelajaran.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>

</html>