<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Soal - EduLearn</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            background: #f4f7fb;
            color: #173b57;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
            border: 1px solid #e0e8f0;
        }

        h1 {
            margin-top: 0;
        }

        .description {
            color: #64748b;
            margin-bottom: 25px;
        }

        .field {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5dfeb;
            border-radius: 8px;
            font-size: 14px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: 2px solid #2788e8;
            border-color: transparent;
        }

        .success {
            padding: 12px;
            background: #dcfce7;
            color: #166534;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .errors {
            padding: 12px 30px;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .button {
            display: inline-block;
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            background: #2788e8;
            color: white;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #2788e8;
            text-decoration: none;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .cancel {
            background: #eaf0f6;
            color: #173b57;
        }
    </style>
</head>

<body>
<div class="container">

    <a href="{{ route('admin.quizzes') }}" class="back">
        ← Kembali ke daftar quiz
    </a>

    <h1>Tambah Soal Quiz</h1>

    <p class="description">
        Quiz: <strong>{{ $quiz->title }}</strong>
    </p>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="errors">
            <strong>Periksa kembali input kamu:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.questions.store', $quiz->id) }}"
        method="POST"
    >
        @csrf

        <div class="field">
            <label for="question">Pertanyaan</label>
            <textarea
                id="question"
                name="question"
                required
            >{{ old('question') }}</textarea>
        </div>

        <div class="field">
            <label for="option_a">Opsi A</label>
            <input
                type="text"
                id="option_a"
                name="option_a"
                value="{{ old('option_a') }}"
                required
            >
        </div>

        <div class="field">
            <label for="option_b">Opsi B</label>
            <input
                type="text"
                id="option_b"
                name="option_b"
                value="{{ old('option_b') }}"
                required
            >
        </div>

        <div class="field">
            <label for="option_c">Opsi C</label>
            <input
                type="text"
                id="option_c"
                name="option_c"
                value="{{ old('option_c') }}"
                required
            >
        </div>

        <div class="field">
            <label for="option_d">Opsi D</label>
            <input
                type="text"
                id="option_d"
                name="option_d"
                value="{{ old('option_d') }}"
                required
            >
        </div>

        <div class="field">
            <label for="correct_answer">Kunci Jawaban</label>
            <select id="correct_answer" name="correct_answer" required>
                <option value="">-- Pilih jawaban benar --</option>
                <option value="A" {{ old('correct_answer') == 'A' ? 'selected' : '' }}>A</option>
                <option value="B" {{ old('correct_answer') == 'B' ? 'selected' : '' }}>B</option>
                <option value="C" {{ old('correct_answer') == 'C' ? 'selected' : '' }}>C</option>
                <option value="D" {{ old('correct_answer') == 'D' ? 'selected' : '' }}>D</option>
            </select>
        </div>

        <div class="actions">
            <button type="submit" class="button">
                Simpan Soal
            </button>

            <a
                href="{{ route('admin.quizzes') }}"
                class="button cancel"
            >
                Kembali
            </a>
        </div>
    </form>

</div>
</body>
</html>