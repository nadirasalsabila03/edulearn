<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Quiz - EduLearn</title>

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
            max-width: 700px;
            margin: auto;
        }

        .card {
            background: white;
            border: 1px solid #e3eaf2;
            border-radius: 12px;
            padding: 30px;
        }

        h1 {
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d6e0ea;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #2d8bea;
        }

        .error {
            color: #c62828;
            font-size: 13px;
            margin-top: 5px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 11px 18px;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: #2d8bea;
            color: white;
        }

        .btn-secondary {
            background: #edf2f7;
            color: #173b57;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h1>Edit Quiz</h1>

        <p class="subtitle">
            Perbarui informasi quiz EduLearn.
        </p>

        <form
            action="{{ route('admin.quizzes.update', $quiz->id) }}"
            method="POST"
        >

            @csrf
            @method('PUT')

            <div class="form-group">

                <label for="subject_id">
                    Pelajaran
                </label>

                <select
                    name="subject_id"
                    id="subject_id"
                    required
                >

                    @foreach($subjects as $subject)

                        <option
                            value="{{ $subject->id }}"
                            {{ old('subject_id', $quiz->subject_id) == $subject->id ? 'selected' : '' }}
                        >
                            {{ $subject->name }}
                        </option>

                    @endforeach

                </select>

                @error('subject_id')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>


            <div class="form-group">

                <label for="title">
                    Judul Quiz
                </label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $quiz->title) }}"
                    required
                >

                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>


            <div class="form-group">

                <label for="description">
                    Deskripsi
                </label>

                <textarea
                    id="description"
                    name="description"
                >{{ old('description', $quiz->description) }}</textarea>

                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>


            <div class="buttons">

                <a
                    href="{{ route('admin.quizzes') }}"
                    class="btn btn-secondary"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>