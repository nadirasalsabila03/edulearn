<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mengerjakan Quiz - EduLearn</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 30px 16px;
            background: #f4f7fb;
            color: #173b57;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .header, .question-card {
            background: white;
            border: 1px solid #e0e8f0;
            border-radius: 14px;
            padding: 24px;
            margin-bottom: 20px;
        }

        .back {
            display: inline-block;
            color: #2788e8;
            text-decoration: none;
            margin-bottom: 18px;
        }

        h1 {
            margin: 0 0 10px;
            font-size: 27px;
        }

        .muted {
            color: #64748b;
            line-height: 1.6;
        }

        .question-number {
            color: #2788e8;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .question-text {
            font-size: 17px;
            font-weight: bold;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .option {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            padding: 14px;
            border: 1px solid #dce5ef;
            border-radius: 9px;
            margin-top: 10px;
            cursor: pointer;
            line-height: 1.5;
        }

        .option:hover {
            background: #f0f7ff;
            border-color: #2788e8;
        }

        .option input {
            margin-top: 4px;
        }

        .submit-button {
            width: 100%;
            padding: 15px;
            background: #2788e8;
            border: none;
            border-radius: 9px;
            color: white;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
        }

        .submit-button:hover {
            background: #176fca;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px 10px;
            }

            .header, .question-card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <a href="{{ route('latihan') }}" class="back">
        ← Kembali ke daftar quiz
    </a>

    <div class="header">
        <h1>{{ $quiz->title }}</h1>

        <p class="muted">
            Mata pelajaran:
            {{ $quiz->subject->name ?? 'Belum ditentukan' }}
        </p>

        <p class="muted">
            Jumlah soal: {{ $quiz->questions->count() }}
        </p>
    </div>

    <form
        action="{{ route('quiz.submit', $quiz->id) }}"
        method="POST"
        onsubmit="return confirm('Yakin ingin mengumpulkan jawaban?');"
    >
        @csrf

        @foreach ($quiz->questions as $index => $question)
            <div class="question-card">

                <div class="question-number">
                    SOAL {{ $index + 1 }}
                </div>

                <div class="question-text">
                    {{ $question->question }}
                </div>

                @foreach ([
                    'A' => $question->option_a,
                    'B' => $question->option_b,
                    'C' => $question->option_c,
                    'D' => $question->option_d
                ] as $letter => $option)
                    <label class="option">
                        <input
                            type="radio"
                            name="answers[{{ $question->id }}]"
                            value="{{ $letter }}"
                        >

                        <span>
                            <strong>{{ $letter }}.</strong>
                            {{ $option }}
                        </span>
                    </label>
                @endforeach

            </div>
        @endforeach

        <button type="submit" class="submit-button">
            Kumpulkan Jawaban
        </button>
    </form>

</div>
</body>
</html>