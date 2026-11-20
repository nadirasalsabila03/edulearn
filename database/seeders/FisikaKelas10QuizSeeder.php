<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class FisikaKelas10QuizSeeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Fisika')->firstOrFail();

        $packages = [
            [
                'type' => 'latihan',
                'title' => 'Latihan Fisika Kelas 10',
                'description' => 'Latihan soal tentang besaran, satuan, pengukuran, dan gerak lurus.',
                'questions' => [
                    [
                        'question' => 'Besaran yang hanya memiliki nilai dan tidak memiliki arah disebut ...',
                        'option_a' => 'Besaran vektor',
                        'option_b' => 'Besaran skalar',
                        'option_c' => 'Besaran turunan',
                        'option_d' => 'Besaran pokok',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Satuan SI untuk panjang adalah ...',
                        'option_a' => 'Kilogram',
                        'option_b' => 'Sekon',
                        'option_c' => 'Meter',
                        'option_d' => 'Ampere',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Berikut yang termasuk besaran pokok adalah ...',
                        'option_a' => 'Kecepatan',
                        'option_b' => 'Gaya',
                        'option_c' => 'Luas',
                        'option_d' => 'Massa',
                        'correct_answer' => 'D',
                    ],
                    [
                        'question' => 'Alat yang digunakan untuk mengukur diameter luar sebuah benda secara teliti adalah ...',
                        'option_a' => 'Termometer',
                        'option_b' => 'Jangka sorong',
                        'option_c' => 'Stopwatch',
                        'option_d' => 'Neraca',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Sebuah mobil menempuh jarak 120 meter dalam waktu 10 sekon. Kelajuan rata-ratanya adalah ...',
                        'option_a' => '10 m/s',
                        'option_b' => '12 m/s',
                        'option_c' => '15 m/s',
                        'option_d' => '20 m/s',
                        'correct_answer' => 'B',
                    ],
                ],
            ],
            [
                'type' => 'quiz',
                'title' => 'Kuis Fisika Kelas 10',
                'description' => 'Evaluasi pemahaman tentang besaran, pengukuran, gerak lurus, dan hukum Newton.',
                'questions' => [
                    [
                        'question' => 'Satuan SI untuk waktu adalah ...',
                        'option_a' => 'Meter',
                        'option_b' => 'Kilogram',
                        'option_c' => 'Sekon',
                        'option_d' => 'Kelvin',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Sebuah benda bergerak dengan kecepatan awal 5 m/s. Setelah 4 sekon kecepatannya menjadi 25 m/s. Percepatan rata-ratanya adalah ...',
                        'option_a' => '4 m/s²',
                        'option_b' => '5 m/s²',
                        'option_c' => '6 m/s²',
                        'option_d' => '8 m/s²',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Hukum I Newton dikenal juga sebagai hukum ...',
                        'option_a' => 'Aksi dan reaksi',
                        'option_b' => 'Kelembaman',
                        'option_c' => 'Percepatan',
                        'option_d' => 'Gravitasi',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Jika resultan gaya yang bekerja pada benda bermassa 4 kg adalah 20 N, percepatan benda tersebut sebesar ...',
                        'option_a' => '4 m/s²',
                        'option_b' => '5 m/s²',
                        'option_c' => '6 m/s²',
                        'option_d' => '8 m/s²',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Menurut Hukum III Newton, setiap aksi akan menghasilkan ...',
                        'option_a' => 'Gaya yang lebih besar',
                        'option_b' => 'Gaya yang lebih kecil',
                        'option_c' => 'Gaya reaksi yang sama besar dan berlawanan arah',
                        'option_d' => 'Percepatan yang selalu tetap',
                        'correct_answer' => 'C',
                    ],
                ],
            ],
        ];

        DB::transaction(function () use ($subject, $packages) {
            foreach ($packages as $package) {
                $quiz = Quiz::updateOrCreate(
                    [
                        'subject_id' => $subject->id,
                        'grade' => '10',
                        'type' => $package['type'],
                    ],
                    [
                        'title' => $package['title'],
                        'description' => $package['description'],
                    ]
                );

                $quiz->questions()->delete();

                foreach ($package['questions'] as $question) {
                    Question::create([
                        'quiz_id' => $quiz->id,
                        'question' => $question['question'],
                        'option_a' => $question['option_a'],
                        'option_b' => $question['option_b'],
                        'option_c' => $question['option_c'],
                        'option_d' => $question['option_d'],
                        'correct_answer' => $question['correct_answer'],
                    ]);
                }
            }
        });

        $this->command->info('Berhasil membuat 10 soal Fisika Kelas 10: 5 latihan dan 5 kuis.');
    }
}
