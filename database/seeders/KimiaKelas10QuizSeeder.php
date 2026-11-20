<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class KimiaKelas10QuizSeeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Kimia')->firstOrFail();

        $packages = [
            [
                'type' => 'latihan',
                'title' => 'Latihan Kimia Kelas 10',
                'description' => 'Latihan soal tentang struktur atom, sistem periodik unsur, dan ikatan kimia.',
                'questions' => [
                    [
                        'question' => 'Partikel atom yang memiliki muatan negatif adalah ...',
                        'option_a' => 'Proton',
                        'option_b' => 'Neutron',
                        'option_c' => 'Elektron',
                        'option_d' => 'Nukleus',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Nomor atom suatu unsur menunjukkan jumlah ...',
                        'option_a' => 'Neutron',
                        'option_b' => 'Proton',
                        'option_c' => 'Proton dan neutron',
                        'option_d' => 'Kulit elektron',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Atom-atom yang memiliki jumlah proton sama tetapi jumlah neutron berbeda disebut ...',
                        'option_a' => 'Isobar',
                        'option_b' => 'Isoton',
                        'option_c' => 'Isotop',
                        'option_d' => 'Ion',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Unsur dengan tujuh elektron valensi termasuk golongan ...',
                        'option_a' => 'IA',
                        'option_b' => 'IIA',
                        'option_c' => 'VIIA',
                        'option_d' => 'VIIIA',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Ikatan yang terbentuk karena adanya serah terima elektron disebut ...',
                        'option_a' => 'Ikatan kovalen',
                        'option_b' => 'Ikatan ion',
                        'option_c' => 'Ikatan logam',
                        'option_d' => 'Ikatan koordinasi',
                        'correct_answer' => 'B',
                    ],
                ],
            ],
            [
                'type' => 'quiz',
                'title' => 'Quiz Kimia Kelas 10',
                'description' => 'Evaluasi pemahaman struktur atom, sistem periodik unsur, dan ikatan kimia.',
                'questions' => [
                    [
                        'question' => 'Atom memiliki nomor atom 11. Jumlah proton dalam atom tersebut adalah ...',
                        'option_a' => '10',
                        'option_b' => '11',
                        'option_c' => '12',
                        'option_d' => '23',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Model atom yang menggambarkan elektron tersebar dalam muatan positif seperti roti kismis dikemukakan oleh ...',
                        'option_a' => 'Dalton',
                        'option_b' => 'Thomson',
                        'option_c' => 'Rutherford',
                        'option_d' => 'Bohr',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Dalam satu periode dari kiri ke kanan, jari-jari atom secara umum cenderung ...',
                        'option_a' => 'Membesar',
                        'option_b' => 'Mengecil',
                        'option_c' => 'Tetap',
                        'option_d' => 'Tidak berubah sama sekali',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Ikatan kovalen rangkap dua terbentuk ketika dua atom menggunakan bersama ...',
                        'option_a' => 'Satu pasangan elektron',
                        'option_b' => 'Dua pasangan elektron',
                        'option_c' => 'Tiga pasangan elektron',
                        'option_d' => 'Empat pasangan elektron',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Ikatan logam terjadi karena adanya gaya tarik antara ion positif logam dan ...',
                        'option_a' => 'Proton bebas',
                        'option_b' => 'Neutron bebas',
                        'option_c' => 'Elektron valensi yang bergerak bebas',
                        'option_d' => 'Inti atom',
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

        $this->command->info(
            'Berhasil membuat 10 soal Kimia Kelas 10: 5 latihan dan 5 kuis.'
        );
    }
}