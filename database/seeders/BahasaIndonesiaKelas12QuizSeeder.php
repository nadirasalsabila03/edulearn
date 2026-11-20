<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class BahasaIndonesiaKelas12QuizSeeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Bahasa Indonesia')->firstOrFail();

        $packages = [
            [
                'type' => 'latihan',
                'title' => 'Latihan Bahasa Indonesia Kelas 12',
                'description' => 'Latihan soal tentang kritik dan esai sastra, penulisan esai, serta presentasi dan diskusi ilmiah.',
                'questions' => [
                    [
                        'question' => 'Apa tujuan utama kritik sastra?',
                        'option_a' => 'Menceritakan kembali isi karya sastra',
                        'option_b' => 'Menilai dan memberikan tanggapan terhadap karya sastra',
                        'option_c' => 'Mengubah seluruh isi karya sastra',
                        'option_d' => 'Membuat cerita berdasarkan imajinasi',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Kritik sastra yang baik seharusnya disertai dengan ...',
                        'option_a' => 'Alasan dan bukti yang jelas',
                        'option_b' => 'Pendapat tanpa dasar',
                        'option_c' => 'Cerita pribadi yang tidak berkaitan',
                        'option_d' => 'Pujian berlebihan',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Esai merupakan tulisan yang berisi ...',
                        'option_a' => 'Daftar tokoh dalam cerita',
                        'option_b' => 'Langkah-langkah membuat sesuatu',
                        'option_c' => 'Gagasan atau pandangan penulis terhadap suatu topik',
                        'option_d' => 'Percakapan antara dua tokoh',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Bagian awal dalam penulisan esai biasanya berisi ...',
                        'option_a' => 'Daftar pustaka',
                        'option_b' => 'Pendahuluan yang memperkenalkan topik',
                        'option_c' => 'Kesimpulan akhir',
                        'option_d' => 'Lampiran penelitian',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Apa tujuan presentasi ilmiah?',
                        'option_a' => 'Menyampaikan informasi atau hasil kajian secara jelas',
                        'option_b' => 'Menghibur audiens dengan cerita fiksi',
                        'option_c' => 'Menyampaikan informasi tanpa persiapan',
                        'option_d' => 'Menghindari pertanyaan audiens',
                        'correct_answer' => 'A',
                    ],
                ],
            ],
            [
                'type' => 'quiz',
                'title' => 'Kuis Bahasa Indonesia Kelas 12',
                'description' => 'Evaluasi pemahaman tentang kritik dan esai sastra, penulisan esai, serta presentasi dan diskusi ilmiah.',
                'questions' => [
                    [
                        'question' => 'Perbedaan utama kritik sastra dan esai sastra terletak pada ...',
                        'option_a' => 'Kritik hanya berisi cerita, sedangkan esai berisi dialog',
                        'option_b' => 'Kritik berfokus pada penilaian karya, sedangkan esai mengembangkan pandangan penulis',
                        'option_c' => 'Kritik tidak membutuhkan alasan, sedangkan esai membutuhkan tokoh',
                        'option_d' => 'Keduanya hanya berisi ringkasan cerita',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Dalam menulis esai, gagasan utama sebaiknya disampaikan secara ...',
                        'option_a' => 'Tidak teratur',
                        'option_b' => 'Berulang-ulang tanpa penjelasan',
                        'option_c' => 'Jelas dan sistematis',
                        'option_d' => 'Samar agar sulit dipahami',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Bagian penutup esai umumnya berisi ...',
                        'option_a' => 'Pengenalan topik baru',
                        'option_b' => 'Kesimpulan atau penegasan pandangan penulis',
                        'option_c' => 'Daftar tokoh',
                        'option_d' => 'Percakapan antartokoh',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Sikap yang tepat ketika mengikuti diskusi ilmiah adalah ...',
                        'option_a' => 'Memotong pembicaraan orang lain',
                        'option_b' => 'Memaksakan pendapat sendiri',
                        'option_c' => 'Menghargai pendapat dan menyampaikan argumen dengan sopan',
                        'option_d' => 'Menolak semua pendapat yang berbeda',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Ketika menyampaikan presentasi ilmiah, informasi yang disajikan harus ...',
                        'option_a' => 'Berdasarkan fakta dan disusun secara terstruktur',
                        'option_b' => 'Hanya berdasarkan dugaan',
                        'option_c' => 'Tidak berhubungan dengan topik',
                        'option_d' => 'Menggunakan istilah yang tidak dipahami audiens',
                        'correct_answer' => 'A',
                    ],
                ],
            ],
        ];

        DB::transaction(function () use ($subject, $packages) {
            foreach ($packages as $package) {
                $quiz = Quiz::updateOrCreate(
                    [
                        'subject_id' => $subject->id,
                        'grade' => '12',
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

        $this->command->info('Berhasil membuat 10 soal Bahasa Indonesia Kelas 12: 5 latihan dan 5 kuis.');
    }
}