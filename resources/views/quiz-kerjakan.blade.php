<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mengerjakan - EduLearn</title>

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

        .header,
        .question-card {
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

        .timer {
            display: inline-block;
            margin-top: 10px;
            padding: 12px 18px;
            background: #fff1f1;
            color: #dc2626;
            border-radius: 9px;
            font-size: 20px;
            font-weight: bold;
        }

        .timer.warning {
            background: #fff0d9;
            color: #c27803;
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

        .submit-button:disabled {
            background: #94a3b8;
            cursor: not-allowed;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px 10px;
            }

            .header,
            .question-card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('latihan') }}" class="back">
        ← Kembali ke daftar Latihan dan Quiz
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

        @if ($isPractice)

            <p class="muted">
                Mode Latihan: kerjakan dengan santai. Setelah selesai,
                kamu bisa melihat jawaban yang benar.
            </p>

        @else

            <p class="muted">
                Waktu pengerjaan mengikuti pengaturan administrator.
                Jawaban akan dikumpulkan otomatis ketika waktu habis.
            </p>

            <div class="timer" id="timerBox">
                Sisa waktu:
                <span id="timer">00:00</span>
            </div>

        @endif

    </div>

    <form
        id="quizForm"
        action="{{ $isPractice
            ? route('latihan.check', $quiz->id)
            : route('quiz.submit', $quiz->id) }}"
        method="POST"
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

        <button
            type="submit"
            class="submit-button"
            id="submitButton"
        >
            {{ $isPractice ? 'Periksa Jawaban' : 'Kumpulkan Quiz' }}
        </button>

    </form>

</div>


@if (!$isPractice)

<script>
    // Mengambil sisa waktu dari server
    let remaining = Math.max(
        0,
        Math.floor(Number(@json($remainingSeconds)))
    );

    let timeExpired = false;
    let isSubmitting = false;

    const timerDisplay = document.getElementById('timer');
    const timerBox = document.getElementById('timerBox');
    const quizForm = document.getElementById('quizForm');
    const submitButton = document.getElementById('submitButton');

    // Menampilkan timer
    function updateTimerDisplay() {

        const minutes = Math.floor(remaining / 60);
        const seconds = remaining % 60;

        timerDisplay.textContent =
            String(minutes).padStart(2, '0') + ':' +
            String(seconds).padStart(2, '0');

        // Peringatan ketika waktu tersisa 1 menit
        if (remaining <= 60) {
            timerBox.classList.add('warning');
        }
    }

    // Mengumpulkan kuis secara otomatis
    function expireQuiz() {

        if (timeExpired || isSubmitting) {
            return;
        }

        timeExpired = true;

        remaining = 0;

        updateTimerDisplay();

        alert(
            'Waktu kuis telah habis. Jawaban akan dikumpulkan otomatis.'
        );

        quizForm.requestSubmit();
    }

    // Proses hitung mundur
    function countdown() {

        if (timeExpired || isSubmitting) {
            return;
        }

        updateTimerDisplay();

        if (remaining <= 0) {
            expireQuiz();
            return;
        }

        remaining--;
    }

    // Konfirmasi pengumpulan kuis manual
    quizForm.addEventListener('submit', function(event) {

        if (isSubmitting) {
            event.preventDefault();
            return;
        }

        // Jika waktu sudah habis, langsung kumpulkan
        if (remaining <= 0) {
            timeExpired = true;
        }

        if (!timeExpired) {

            const confirmed = confirm(
                'Yakin ingin mengumpulkan jawaban kuis?'
            );

            if (!confirmed) {
                event.preventDefault();
                return;
            }

        }

        // Mencegah pengiriman berkali-kali
        isSubmitting = true;
        submitButton.disabled = true;
        submitButton.textContent = 'Mengumpulkan Jawaban...';

    });

    // Jalankan timer pertama kali
    countdown();

    // Jalankan hitung mundur setiap satu detik
    const timerInterval = setInterval(function() {

        if (timeExpired || isSubmitting) {
            clearInterval(timerInterval);
            return;
        }

        countdown();

        if (timeExpired || isSubmitting) {
            clearInterval(timerInterval);
        }

    }, 1000);

</script>

@endif

</body>
</html>
