<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class BahasaIndonesiaKelas11QuizSeeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Bahasa Indonesia')->firstOrFail();

        $packages = [
            [
                'type' => 'latihan',
                'title' => 'Latihan Bahasa Indonesia Kelas 11',
                'description' => 'Latihan soal tentang teks argumentasi, cerpen dan unsur intrinsik, serta karya ilmiah.',
                'questions' => [
                    [
                        'question' => 'Apa tujuan utama teks argumentasi?',
                        'option_a' => 'Menghibur pembaca dengan cerita',
                        'option_b' => 'Meyakinkan pembaca melalui pendapat dan bukti',
                        'option_c' => 'Menggambarkan suatu tempat',
                        'option_d' => 'Menceritakan pengalaman pribadi',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Hal yang digunakan untuk memperkuat pendapat dalam teks argumentasi adalah ...',
                        'option_a' => 'Bukti dan fakta',
                        'option_b' => 'Imajinasi',
                        'option_c' => 'Dialog tokoh',
                        'option_d' => 'Cerita khayalan',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Unsur intrinsik cerpen yang menunjukkan tempat, waktu, dan suasana disebut ...',
                        'option_a' => 'Tema',
                        'option_b' => 'Alur',
                        'option_c' => 'Latar',
                        'option_d' => 'Amanat',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Tokoh yang menjadi pusat cerita dalam cerpen disebut ...',
                        'option_a' => 'Tokoh tambahan',
                        'option_b' => 'Tokoh utama',
                        'option_c' => 'Tokoh figuran',
                        'option_d' => 'Narator',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Apa tujuan penulisan karya ilmiah?',
                        'option_a' => 'Menyampaikan hasil kajian secara sistematis dan berdasarkan fakta',
                        'option_b' => 'Menceritakan pengalaman khayalan',
                        'option_c' => 'Menghibur pembaca dengan humor',
                        'option_d' => 'Menyampaikan pendapat tanpa sumber',
                        'correct_answer' => 'A',
                    ],
                ],
            ],
            [
                'type' => 'quiz',
                'title' => 'Kuis Bahasa Indonesia Kelas 11',
                'description' => 'Evaluasi pemahaman tentang teks argumentasi, cerpen dan unsur intrinsik, serta karya ilmiah.',
                'questions' => [
                    [
                        'question' => 'Bagian teks argumentasi yang berisi pendapat awal penulis disebut ...',
                        'option_a' => 'Orientasi',
                        'option_b' => 'Tesis',
                        'option_c' => 'Komplikasi',
                        'option_d' => 'Resolusi',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Gagasan utama yang mendasari sebuah cerpen disebut ...',
                        'option_a' => 'Tema',
                        'option_b' => 'Latar',
                        'option_c' => 'Alur',
                        'option_d' => 'Sudut pandang',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Rangkaian peristiwa yang membentuk jalannya cerita disebut ...',
                        'option_a' => 'Amanat',
                        'option_b' => 'Penokohan',
                        'option_c' => 'Alur',
                        'option_d' => 'Latar',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Bahasa dalam karya ilmiah sebaiknya menggunakan bahasa yang ...',
                        'option_a' => 'Tidak baku dan santai',
                        'option_b' => 'Penuh majas dan kiasan',
                        'option_c' => 'Objektif, jelas, dan baku',
                        'option_d' => 'Berlebihan dan sulit dipahami',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Bagian karya ilmiah yang memuat sumber referensi yang digunakan disebut ...',
                        'option_a' => 'Kata pengantar',
                        'option_b' => 'Daftar pustaka',
                        'option_c' => 'Kesimpulan',
                        'option_d' => 'Pendahuluan',
                        'correct_answer' => 'B',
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

        $this->command->info('Berhasil membuat 10 soal Bahasa Indonesia Kelas 11: 5 latihan dan 5 kuis.');
    }
}