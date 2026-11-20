<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class BiologiKelas12QuizSeeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Biologi')->firstOrFail();

        $packages = [
            [
                'type' => 'latihan',
                'title' => 'Latihan Biologi Kelas 12',
                'description' => 'Latihan soal tentang genetika, evolusi, dan bioteknologi modern.',
                'questions' => [
                    [
                        'question' => 'Apa fungsi utama DNA dalam makhluk hidup?',
                        'option_a' => 'Menghasilkan energi secara langsung',
                        'option_b' => 'Menyimpan informasi genetik',
                        'option_c' => 'Mengangkut oksigen',
                        'option_d' => 'Mencerna makanan',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Bagian DNA yang membawa informasi untuk sifat tertentu disebut ...',
                        'option_a' => 'Gen',
                        'option_b' => 'Sel',
                        'option_c' => 'Jaringan',
                        'option_d' => 'Organ',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Perubahan sifat genetik dalam suatu populasi dari generasi ke generasi disebut ...',
                        'option_a' => 'Respirasi',
                        'option_b' => 'Fotosintesis',
                        'option_c' => 'Evolusi',
                        'option_d' => 'Adaptasi buatan',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Proses seleksi alam terjadi ketika ...',
                        'option_a' => 'Semua organisme memiliki peluang hidup yang sama',
                        'option_b' => 'Organisme dengan sifat yang menguntungkan lebih mampu bertahan hidup',
                        'option_c' => 'Semua organisme mengalami perubahan secara bersamaan',
                        'option_d' => 'Organisme tidak mengalami persaingan',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Salah satu contoh penerapan bioteknologi modern adalah ...',
                        'option_a' => 'Pembuatan garam',
                        'option_b' => 'Pengeringan ikan',
                        'option_c' => 'Pembuatan insulin melalui rekayasa genetika',
                        'option_d' => 'Perebusan sayuran',
                        'correct_answer' => 'C',
                    ],
                ],
            ],
            [
                'type' => 'quiz',
                'title' => 'Kuis Biologi Kelas 12',
                'description' => 'Evaluasi pemahaman tentang genetika, evolusi, dan bioteknologi modern.',
                'questions' => [
                    [
                        'question' => 'Istilah yang digunakan untuk menyebut susunan genetik suatu individu adalah ...',
                        'option_a' => 'Fenotipe',
                        'option_b' => 'Genotipe',
                        'option_c' => 'Ekosistem',
                        'option_d' => 'Populasi',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Sifat yang tampak atau dapat diamati pada individu disebut ...',
                        'option_a' => 'Genotipe',
                        'option_b' => 'Alel',
                        'option_c' => 'Fenotipe',
                        'option_d' => 'Kromosom',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Manakah yang termasuk faktor yang dapat memengaruhi evolusi?',
                        'option_a' => 'Mutasi',
                        'option_b' => 'Pencernaan',
                        'option_c' => 'Fotosintesis',
                        'option_d' => 'Respirasi',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Contoh seleksi alam yang berkaitan dengan penggunaan antibiotik adalah ...',
                        'option_a' => 'Semua bakteri langsung mati',
                        'option_b' => 'Bakteri yang resisten dapat bertahan dan berkembang biak',
                        'option_c' => 'Antibiotik mengubah bakteri menjadi virus',
                        'option_d' => 'Bakteri berhenti berkembang biak selamanya',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Teknik bioteknologi modern yang digunakan untuk memperbanyak tanaman dari bagian jaringan disebut ...',
                        'option_a' => 'Fermentasi',
                        'option_b' => 'Seleksi alam',
                        'option_c' => 'Kultur jaringan',
                        'option_d' => 'Respirasi',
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

        $this->command->info('Berhasil membuat 10 soal Biologi Kelas 12: 5 latihan dan 5 kuis.');
    }
}