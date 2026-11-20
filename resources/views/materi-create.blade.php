<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Materi - EduLearn</title>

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
            max-width: 800px;
            margin: auto;
        }

        .card {
            background: white;
            border: 1px solid #e3eaf2;
            border-radius: 14px;
            padding: 30px;
        }

        h1 {
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .form-group {
            margin-bottom: 20px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d9e2ec;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
        }

        textarea {
            min-height: 220px;
            resize: vertical;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #2d8bea;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 12px 18px;
            border-radius: 9px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .back {
            background: #e8eef5;
            color: #173b57;
        }

        .save {
            background: #2d8bea;
            color: white;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h1>Tambah Materi</h1>
        <p class="subtitle">Tambahkan materi pembelajaran baru.</p>

        <form action="{{ route('admin.materials.store') }}" method="POST">

            @csrf

            <!-- PILIH PELAJARAN -->
            <div class="form-group">
                <label for="subject_id">Pelajaran</label>

                <select name="subject_id" id="subject_id" required>
                    <option value="">-- Pilih Pelajaran --</option>

                    @foreach($subjects as $subject)
                        <option
                            value="{{ $subject->id }}"
                            {{ old('subject_id') == $subject->id ? 'selected' : '' }}
                        >
                            {{ $subject->name }}
                        </option>
                    @endforeach
                </select>

                @error('subject_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- PILIH KELAS -->
            <div class="form-group">
                <label for="grade">Kelas</label>

                <select name="grade" id="grade" required>
                    <option value="">-- Pilih Kelas --</option>

                    <option value="10" {{ old('grade') == '10' ? 'selected' : '' }}>
                        Kelas 10
                    </option>

                    <option value="11" {{ old('grade') == '11' ? 'selected' : '' }}>
                        Kelas 11
                    </option>

                    <option value="12" {{ old('grade') == '12' ? 'selected' : '' }}>
                        Kelas 12
                    </option>
                </select>

                @error('grade')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- JUDUL MATERI -->
            <div class="form-group">
                <label for="title">Judul Materi</label>

                <input
                    type="text"
                    name="title"
                    id="title"
                    value="{{ old('title') }}"
                    placeholder="Contoh: Persamaan Linear"
                    required
                >

                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- ISI MATERI -->
            <div class="form-group">
                <label for="content">Isi Materi</label>

                <textarea
                    name="content"
                    id="content"
                    placeholder="Tulis isi materi di sini..."
                    required
                >{{ old('content') }}</textarea>

                @error('content')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- TOMBOL -->
            <div class="buttons">

                <a href="{{ route('admin.materials') }}" class="btn back">
                    Batal
                </a>

                <button type="submit" class="btn save">
                    Simpan Materi
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>
