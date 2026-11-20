<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Latihan - EduLearn</title>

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

        h1 {
            margin: 0 0 10px;
            font-size: 26px;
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

        .answer {
            padding: 13px;
            border-radius: 8px;
            margin-top: 10px;
            line-height: 1.5;
        }

        .correct {
            background: #e8f8ef;
            border: 1px solid #86d6a5;
            color: #166534;
        }

        .incorrect {
            background: #fff0f0;
            border: 1px solid #f2aaaa;
            color: #991b1b;
        }

        .button {
            display: block;
            text-align: center;
            padding: 15px;
            background: #2788e8;
            color: white;
            text-decoration: none;
            border-radius: 9px;
            font-weight: bold;
        }

        .button:hover {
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

    <div class="header">
        <h1>Hasil Latihan</h1>

        <p class="muted">{{ $quiz->title }}</p>

        <p class="muted">
            Mata pelajaran:
            {{ $quiz->subject->name ?? 'Belum ditentukan' }}
        </p>

        <p class="muted">
            Latihan selesai! Periksa jawabanmu dan pelajari kunci jawaban berikut.
        </p>
    </div>

    @foreach ($questions as $index => $question)

        @php
            $correction = $corrections[$question->id];

            $options = [
                'A' => $question->option_a,
                'B' => $question->option_b,
                'C' => $question->option_c,
                'D' => $question->option_d,
            ];
        @endphp

        <div class="question-card">

            <div class="question-number">
                SOAL {{ $index + 1 }}
            </div>

            <div class="question-text">
                {{ $question->question }}
            </div>

            @if ($correction['student_answer'] !== '')
                <div class="answer {{ $correction['is_correct'] ? 'correct' : 'incorrect' }}">
                    <strong>Jawaban kamu:</strong>
                    {{ $correction['student_answer'] }}.
                    {{ $options[$correction['student_answer']] ?? '-' }}

                    <br>

                    <strong>
                        {{ $correction['is_correct'] ? 'Benar!' : 'Belum tepat.' }}
                    </strong>
                </div>
            @else
                <div class="answer incorrect">
                    <strong>Jawaban kamu:</strong> Belum dijawab.
                </div>
            @endif

            <div class="answer correct">
                <strong>Jawaban yang benar:</strong>
                {{ $correction['correct_answer'] }}.
                {{ $options[$correction['correct_answer']] ?? 'Belum tersedia' }}
            </div>

        </div>

    @endforeach

    <a href="{{ route('latihan') }}" class="button">
        Kembali ke Daftar Latihan
    </a>

</div>
</body>
</html>
