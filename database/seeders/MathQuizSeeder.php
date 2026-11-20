<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Subject;

class MathQuizSeeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Matematika')->first();

        if (!$subject) {
            $this->command->error('Mata pelajaran Matematika tidak ditemukan.');
            return;
        }

        $packs = [

            // KELAS 10 - LATIHAN
            [
                'grade' => '10',
                'type' => 'latihan',
                'title' => 'Latihan Matematika Kelas 10',
                'description' => 'Latihan dasar aljabar dan persamaan.',
                'questions' => [
                    ['Nilai x dari 3x + 5 = 20 adalah ...', '3', '5', '7', '10', 'B'],
                    ['Hasil dari 2(3 + 4) adalah ...', '10', '12', '14', '16', 'C'],
                    ['Akar dari x² - 9 = 0 adalah ...', '1 dan 9', '3 dan -3', '2 dan 3', '0 dan 9', 'B'],
                    ['Gradien garis y = 4x + 2 adalah ...', '2', '4', '-2', '-4', 'B'],
                    ['Hasil dari 5² adalah ...', '10', '15', '20', '25', 'D'],
                ],
            ],

            // KELAS 10 - QUIZ
            [
                'grade' => '10',
                'type' => 'quiz',
                'title' => 'Quiz Matematika Kelas 10',
                'description' => 'Evaluasi pemahaman aljabar dan fungsi.',
                'questions' => [
                    ['Jika 2x = 18, nilai x adalah ...', '6', '7', '8', '9', 'D'],
                    ['Hasil dari 4² + 3² adalah ...', '12', '25', '49', '64', 'B'],
                    ['Nilai sin 30° adalah ...', '0', '1/2', '√2/2', '1', 'B'],
                    ['Rata-rata dari 4, 6, dan 8 adalah ...', '5', '6', '7', '8', 'B'],
                    ['Suku berikutnya dari 2, 4, 6, 8 adalah ...', '9', '10', '11', '12', 'B'],
                ],
            ],

            // KELAS 11 - LATIHAN
            [
                'grade' => '11',
                'type' => 'latihan',
                'title' => 'Latihan Matematika Kelas 11',
                'description' => 'Latihan matriks, logaritma, dan trigonometri.',
                'questions' => [
                    ['Hasil dari log₂ 8 adalah ...', '2', '3', '4', '8', 'B'],
                    ['Nilai tan 45° adalah ...', '0', '1/2', '1', '√3', 'C'],
                    ['Determinan matriks [[2,1],[3,4]] adalah ...', '5', '6', '8', '11', 'A'],
                    ['Hasil dari 3³ adalah ...', '9', '18', '27', '36', 'C'],
                    ['Nilai cos 60° adalah ...', '0', '1/2', '√3/2', '1', 'B'],
                ],
            ],

            // KELAS 11 - QUIZ
            [
                'grade' => '11',
                'type' => 'quiz',
                'title' => 'Quiz Matematika Kelas 11',
                'description' => 'Evaluasi matriks dan fungsi matematika.',
                'questions' => [
                    ['Turunan dari f(x) = x² adalah ...', 'x', '2x', '2x²', 'x³', 'B'],
                    ['Nilai log₃ 27 adalah ...', '2', '3', '6', '9', 'B'],
                    ['Jumlah sudut dalam segitiga adalah ...', '90°', '180°', '270°', '360°', 'B'],
                    ['Hasil dari 5! adalah ...', '25', '60', '100', '120', 'D'],
                    ['Jika f(x) = 2x + 3, maka f(2) adalah ...', '5', '6', '7', '8', 'C'],
                ],
            ],

            // KELAS 12 - LATIHAN
            [
                'grade' => '12',
                'type' => 'latihan',
                'title' => 'Latihan Matematika Kelas 12',
                'description' => 'Latihan integral, turunan, dan peluang.',
                'questions' => [
                    ['Turunan dari f(x) = 3x² adalah ...', '3x', '6x', '6x²', '9x', 'B'],
                    ['Integral dari 2x dx adalah ...', 'x² + C', '2x² + C', 'x + C', '2 + C', 'A'],
                    ['Nilai cos 0° adalah ...', '0', '1/2', '√2/2', '1', 'D'],
                    ['Jarak titik (0,0) ke (3,4) adalah ...', '3', '4', '5', '7', 'C'],
                    ['Peluang muncul angka genap pada dadu adalah ...', '1/6', '1/3', '1/2', '2/3', 'C'],
                ],
            ],

            // KELAS 12 - QUIZ
            [
                'grade' => '12',
                'type' => 'quiz',
                'title' => 'Quiz Matematika Kelas 12',
                'description' => 'Evaluasi integral, turunan, dan statistika.',
                'questions' => [
                    ['Integral dari 4x³ dx adalah ...', 'x⁴ + C', '4x⁴ + C', '12x² + C', 'x³ + C', 'A'],
                    ['Turunan dari cos x adalah ...', 'sin x', '-sin x', 'cos x', '-cos x', 'B'],
                    ['Median dari 2, 4, 6, 8, 10 adalah ...', '4', '5', '6', '8', 'C'],
                    ['Hasil dari 10% × 200 adalah ...', '10', '15', '20', '25', 'C'],
                    ['Hasil dari 3! adalah ...', '3', '6', '9', '12', 'B'],
                ],
            ],
        ];

        foreach ($packs as $pack) {

            $quiz = Quiz::updateOrCreate(
                [
                    'subject_id' => $subject->id,
                    'grade' => $pack['grade'],
                    'type' => $pack['type'],
                    'title' => $pack['title'],
                ],
                [
                    'description' => $pack['description'],
                ]
            );

            foreach ($pack['questions'] as $q) {

                Question::updateOrCreate(
                    [
                        'quiz_id' => $quiz->id,
                        'question' => $q[0],
                    ],
                    [
                        'option_a' => $q[1],
                        'option_b' => $q[2],
                        'option_c' => $q[3],
                        'option_d' => $q[4],
                        'correct_answer' => $q[5],
                    ]
                );
            }
        }

        $this->command->info('Berhasil menambahkan 30 soal Matematika!');
    }
}