<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Materi - EduLearn</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f8fc;
            color: #173b57;
            padding: 40px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .header h1 {
            font-size: 30px;
            margin-bottom: 6px;
        }

        .header p {
            color: #64748b;
        }

        .buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 12px 18px;
            border-radius: 9px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-back {
            background: #173b57;
            color: white;
        }

        .btn-add {
            background: #2d8bea;
            color: white;
        }

        .alert {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .table-wrapper {
            background: white;
            border: 1px solid #e3eaf2;
            border-radius: 14px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 16px 18px;
            text-align: left;
            border-bottom: 1px solid #e8eef5;
            vertical-align: top;
        }

        th {
            background: #f8fafc;
            color: #173b57;
        }

        td {
            color: #526b82;
        }

        td strong {
            color: #173b57;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .edit {
            background: #eaf3ff;
            color: #1670c5;
            padding: 9px 13px;
            border-radius: 8px;
            text-decoration: none;
        }

        .delete {
            background: #fff1f2;
            color: #dc2626;
            padding: 9px 13px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #64748b;
        }

        @media (max-width: 700px) {
            body {
                padding: 20px;
            }

            .header {
                display: block;
            }

            .buttons {
                margin-top: 15px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Data Materi</h1>
            <p>Kelola materi pembelajaran EduLearn.</p>
        </div>

        <div class="buttons">
            <a href="{{ route('admin') }}" class="btn btn-back">
                ← Kembali
            </a>

            <a href="{{ route('admin.materials.create') }}" class="btn btn-add">
                + Tambah Materi
            </a>
        </div>
    </div>


    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif


    <div class="table-wrapper">

        @if($materials->count())

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Materi</th>
                        <th>Pelajaran</th>
                        <th>Isi Materi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($materials as $material)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $material->title }}</strong>
                            </td>

                            <td>
                                {{ $material->subject->name ?? '-' }}
                            </td>

                            <td>
                                {{ \Illuminate\Support\Str::limit($material->content, 100) }}
                            </td>

                            <td>
                                <div class="actions">

                                    <a
                                        href="{{ route('admin.materials.edit', $material->id) }}"
                                        class="edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.materials.destroy', $material->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus materi ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete">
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

            <div class="empty">
                Belum ada materi.
            </div>

        @endif

    </div>

</div>

</body>
</html>