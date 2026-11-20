<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class BahasaIndonesiaKelas10QuizSeeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Bahasa Indonesia')->firstOrFail();

        $packages = [
            [
                'type' => 'latihan',
                'title' => 'Latihan Bahasa Indonesia Kelas 10',
                'description' => 'Latihan soal tentang teks laporan hasil observasi, teks eksposisi, dan teks negosiasi.',
                'questions' => [
                    [
                        'question' => 'Apa tujuan utama teks laporan hasil observasi?',
                        'option_a' => 'Menceritakan pengalaman pribadi',
                        'option_b' => 'Menyampaikan informasi berdasarkan hasil pengamatan',
                        'option_c' => 'Menghibur pembaca dengan cerita fiksi',
                        'option_d' => 'Mengajak pembaca membeli produk',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Ciri utama teks laporan hasil observasi adalah ...',
                        'option_a' => 'Bersifat objektif dan berdasarkan fakta',
                        'option_b' => 'Berisi khayalan penulis',
                        'option_c' => 'Mengutamakan dialog antartokoh',
                        'option_d' => 'Berisi pendapat tanpa bukti',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Teks eksposisi bertujuan untuk ...',
                        'option_a' => 'Menceritakan kejadian masa lalu',
                        'option_b' => 'Menggambarkan tokoh secara rinci',
                        'option_c' => 'Menjelaskan informasi dan menyampaikan pendapat disertai argumen',
                        'option_d' => 'Menyampaikan percakapan antara dua orang',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Bagian teks eksposisi yang berisi pendapat awal penulis disebut ...',
                        'option_a' => 'Tesis',
                        'option_b' => 'Penegasan ulang',
                        'option_c' => 'Orientasi',
                        'option_d' => 'Komplikasi',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Apa tujuan utama teks negosiasi?',
                        'option_a' => 'Menyampaikan laporan penelitian',
                        'option_b' => 'Mencapai kesepakatan antara pihak-pihak yang berkepentingan',
                        'option_c' => 'Menggambarkan suatu tempat',
                        'option_d' => 'Menceritakan pengalaman seseorang',
                        'correct_answer' => 'B',
                    ],
                ],
            ],
            [
                'type' => 'quiz',
                'title' => 'Kuis Bahasa Indonesia Kelas 10',
                'description' => 'Evaluasi pemahaman tentang teks laporan hasil observasi, teks eksposisi, dan teks negosiasi.',
                'questions' => [
                    [
                        'question' => 'Dalam teks laporan hasil observasi, informasi harus disampaikan berdasarkan ...',
                        'option_a' => 'Imajinasi',
                        'option_b' => 'Perasaan pribadi',
                        'option_c' => 'Fakta hasil pengamatan',
                        'option_d' => 'Cerita orang lain yang belum terbukti',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Struktur teks laporan hasil observasi umumnya diawali dengan ...',
                        'option_a' => 'Pernyataan umum',
                        'option_b' => 'Konflik',
                        'option_c' => 'Resolusi',
                        'option_d' => 'Penegasan ulang',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Bagian teks eksposisi yang berisi alasan atau bukti untuk mendukung pendapat disebut ...',
                        'option_a' => 'Orientasi',
                        'option_b' => 'Argumentasi',
                        'option_c' => 'Koda',
                        'option_d' => 'Penawaran',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Sikap yang tepat ketika melakukan negosiasi adalah ...',
                        'option_a' => 'Memaksakan kehendak',
                        'option_b' => 'Mengabaikan pendapat pihak lain',
                        'option_c' => 'Bersikap sopan dan menghargai pendapat pihak lain',
                        'option_d' => 'Menolak semua tawaran',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Hasil akhir yang diharapkan dari proses negosiasi adalah ...',
                        'option_a' => 'Pertengkaran',
                        'option_b' => 'Kesepakatan bersama',
                        'option_c' => 'Persaingan',
                        'option_d' => 'Perdebatan tanpa penyelesaian',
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

        $this->command->info('Berhasil membuat 10 soal Bahasa Indonesia Kelas 10: 5 latihan dan 5 kuis.');
    }
}