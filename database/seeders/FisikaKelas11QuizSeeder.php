<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class FisikaKelas11QuizSeeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Fisika')->firstOrFail();

        $packages = [
            [
                'type' => 'latihan',
                'title' => 'Latihan Fisika Kelas 11',
                'description' => 'Latihan soal elastisitas, hukum Hooke, fluida statis, suhu, dan kalor.',
                'questions' => [
                    [
                        'question' => 'Sifat benda yang dapat kembali ke bentuk semula setelah gaya dihilangkan disebut ...',
                        'option_a' => 'Plastisitas',
                        'option_b' => 'Elastisitas',
                        'option_c' => 'Kapilaritas',
                        'option_d' => 'Viskositas',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Menurut hukum Hooke, pertambahan panjang pegas berbanding lurus dengan ...',
                        'option_a' => 'Massa benda',
                        'option_b' => 'Gaya yang diberikan',
                        'option_c' => 'Volume benda',
                        'option_d' => 'Suhu lingkungan',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Sebuah pegas memiliki konstanta 200 N/m dan diberi gaya 10 N. Pertambahan panjang pegas adalah ...',
                        'option_a' => '0,02 m',
                        'option_b' => '0,05 m',
                        'option_c' => '0,10 m',
                        'option_d' => '0,20 m',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Tekanan hidrostatis dipengaruhi oleh ...',
                        'option_a' => 'Kedalaman, massa jenis zat cair, dan gravitasi',
                        'option_b' => 'Warna dan bentuk wadah',
                        'option_c' => 'Luas permukaan benda saja',
                        'option_d' => 'Massa benda saja',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Perpindahan kalor melalui zat tanpa disertai perpindahan partikel zat disebut ...',
                        'option_a' => 'Konveksi',
                        'option_b' => 'Radiasi',
                        'option_c' => 'Konduksi',
                        'option_d' => 'Evaporasi',
                        'correct_answer' => 'C',
                    ],
                ],
            ],
            [
                'type' => 'quiz',
                'title' => 'Kuis Fisika Kelas 11',
                'description' => 'Evaluasi pemahaman tentang elastisitas, fluida statis, suhu, dan kalor.',
                'questions' => [
                    [
                        'question' => 'Sebuah pegas bertambah panjang 0,04 m ketika diberi gaya 8 N. Konstanta pegas tersebut adalah ...',
                        'option_a' => '100 N/m',
                        'option_b' => '150 N/m',
                        'option_c' => '200 N/m',
                        'option_d' => '250 N/m',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Menurut hukum Pascal, tekanan yang diberikan pada zat cair dalam ruang tertutup akan ...',
                        'option_a' => 'Hanya diteruskan ke bawah',
                        'option_b' => 'Diteruskan sama besar ke segala arah',
                        'option_c' => 'Hilang setelah beberapa saat',
                        'option_d' => 'Hanya bekerja pada permukaan',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Sebuah benda memiliki volume tercelup 0,002 m³ di dalam air. Jika massa jenis air 1.000 kg/m³ dan g = 10 m/s², gaya ke atas yang dialami benda adalah ...',
                        'option_a' => '2 N',
                        'option_b' => '10 N',
                        'option_c' => '20 N',
                        'option_d' => '40 N',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Suhu 27°C jika dinyatakan dalam Kelvin adalah ...',
                        'option_a' => '246 K',
                        'option_b' => '273 K',
                        'option_c' => '300 K',
                        'option_d' => '310 K',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Sebanyak 2 kg air dipanaskan sehingga suhunya naik 5°C. Jika kalor jenis air 4.200 J/kg°C, kalor yang diperlukan adalah ...',
                        'option_a' => '4.200 J',
                        'option_b' => '8.400 J',
                        'option_c' => '21.000 J',
                        'option_d' => '42.000 J',
                        'correct_answer' => 'D',
                    ],
                ],
            ],
        ];

        DB::transaction(function () use ($subject, $packages) {
            foreach ($packages as $package) {
                $quiz = Quiz::updateOrCreate(
                    [
                        'subject_id' => $subject->id,
                        'grade' => '11',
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

        $this->command->info('Berhasil membuat 10 soal Fisika Kelas 11: 5 latihan dan 5 kuis.');
    }
}
