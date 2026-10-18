<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Quiz - EduLearn</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 25px 15px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f4f7fb;
            color: #173b57;
        }

        .result-card {
            width: 100%;
            max-width: 520px;
            background: white;
            border: 1px solid #e0e8f0;
            border-radius: 18px;
            padding: 35px;
            text-align: center;
        }

        .result-icon {
            font-size: 55px;
            margin-bottom: 15px;
        }

        h1 {
            margin-bottom: 10px;
        }

        .muted {
            color: #64748b;
            line-height: 1.6;
        }

        .score {
            margin: 25px 0;
            padding: 25px;
            background: #eaf4ff;
            border-radius: 14px;
        }

        .score-label {
            color: #52677d;
            font-size: 14px;
        }

        .score-number {
            font-size: 55px;
            font-weight: bold;
            color: #2788e8;
            margin: 10px 0;
        }

        .button {
            display: block;
            width: 100%;
            padding: 13px;
            border-radius: 9px;
            background: #2788e8;
            color: white;
            text-decoration: none;
            font-weight: bold;
            margin-top: 12px;
        }

        .button.secondary {
            background: white;
            color: #2788e8;
            border: 1px solid #2788e8;
        }
    </style>
</head>

<body>
<div class="result-card">

    <div class="result-icon">🎉</div>

    <h1>Quiz Selesai!</h1>

    <p class="muted">
        Kamu sudah menyelesaikan quiz
        <strong>{{ $result->quiz->title }}</strong>.
    </p>

    <div class="score">
        <div class="score-label">Nilai kamu</div>

        <div class="score-number">
            {{ $result->score }}
        </div>

        <p class="muted">
            @if ($result->score >= 80)
                Bagus! Pertahankan hasil belajarmu.
            @elseif ($result->score >= 60)
                Lumayan! Terus tingkatkan pemahamanmu.
            @else
                Jangan menyerah. Pelajari kembali materinya dan coba lagi.
            @endif
        </p>
    </div>

    <a href="{{ route('latihan') }}" class="button">
        Kembali ke Daftar Quiz
    </a>

    <a
        href="{{ route('quiz.start', $result->quiz_id) }}"
        class="button secondary"
    >
        Kerjakan Quiz Lagi
    </a>

</div>
</body>
</html>