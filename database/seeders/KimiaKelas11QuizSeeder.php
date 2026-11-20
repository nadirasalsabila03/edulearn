<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class KimiaKelas11QuizSeeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Kimia')->firstOrFail();

        $packages = [
            [
                'type' => 'latihan',
                'title' => 'Latihan Kimia Kelas 11',
                'description' => 'Latihan materi Hidrokarbon dan Minyak Bumi, Termokimia, serta Laju Reaksi.',
                'questions' => [
                    [
                        'question' => 'Senyawa hidrokarbon tersusun atas unsur apa?',
                        'option_a' => 'Karbon dan hidrogen',
                        'option_b' => 'Karbon dan oksigen',
                        'option_c' => 'Hidrogen dan oksigen',
                        'option_d' => 'Karbon dan nitrogen',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Rumus umum alkana adalah ...',
                        'option_a' => 'CnH2n',
                        'option_b' => 'CnH2n+2',
                        'option_c' => 'CnH2n-2',
                        'option_d' => 'CnHn',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Reaksi yang melepaskan kalor ke lingkungan disebut ...',
                        'option_a' => 'Reaksi endoterm',
                        'option_b' => 'Reaksi netral',
                        'option_c' => 'Reaksi eksoterm',
                        'option_d' => 'Reaksi reversibel',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Pada reaksi endoterm, perubahan entalpi bernilai ...',
                        'option_a' => 'Negatif',
                        'option_b' => 'Positif',
                        'option_c' => 'Nol',
                        'option_d' => 'Tidak dapat ditentukan',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Faktor yang dapat mempercepat laju reaksi adalah ...',
                        'option_a' => 'Menurunkan suhu',
                        'option_b' => 'Mengurangi konsentrasi',
                        'option_c' => 'Memperkecil luas permukaan',
                        'option_d' => 'Menambahkan katalis',
                        'correct_answer' => 'D',
                    ],
                ],
            ],
            [
                'type' => 'quiz',
                'title' => 'Kuis Kimia Kelas 11',
                'description' => 'Kuis pemahaman materi Hidrokarbon dan Minyak Bumi, Termokimia, serta Laju Reaksi.',
                'questions' => [
                    [
                        'question' => 'Rumus umum alkena rantai terbuka dengan satu ikatan rangkap dua adalah ...',
                        'option_a' => 'CnH2n+2',
                        'option_b' => 'CnH2n',
                        'option_c' => 'CnH2n-2',
                        'option_d' => 'CnHn',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Fraksi minyak bumi yang umumnya digunakan sebagai bahan bakar pesawat jet adalah ...',
                        'option_a' => 'Aspal',
                        'option_b' => 'Parafin',
                        'option_c' => 'Kerosin',
                        'option_d' => 'Pelumas',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Persamaan termokimia menunjukkan hubungan antara reaksi kimia dan ...',
                        'option_a' => 'Perubahan entalpi',
                        'option_b' => 'Tekanan udara',
                        'option_c' => 'Massa jenis',
                        'option_d' => 'Volume gas saja',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Menurut teori tumbukan, reaksi dapat berlangsung apabila partikel mengalami ...',
                        'option_a' => 'Tumbukan dengan energi dan orientasi yang sesuai',
                        'option_b' => 'Tumbukan tanpa energi',
                        'option_c' => 'Perubahan warna terlebih dahulu',
                        'option_d' => 'Penurunan suhu',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Zat yang mempercepat laju reaksi dengan menurunkan energi aktivasi disebut ...',
                        'option_a' => 'Inhibitor',
                        'option_b' => 'Produk',
                        'option_c' => 'Reaktan',
                        'option_d' => 'Katalis',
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

        $this->command->info('Berhasil membuat 10 soal Kimia Kelas 11: 5 latihan dan 5 kuis.');
    }
}