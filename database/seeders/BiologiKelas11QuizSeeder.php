<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class BiologiKelas11QuizSeeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Biologi')->firstOrFail();

        $packages = [
            [
                'type' => 'latihan',
                'title' => 'Latihan Biologi Kelas 11',
                'description' => 'Latihan materi Struktur dan Fungsi Sel, Sistem Organ Manusia, serta Metabolisme dan Enzim.',
                'questions' => [
                    [
                        'question' => 'Unit struktural dan fungsional terkecil makhluk hidup adalah ...',
                        'option_a' => 'Jaringan',
                        'option_b' => 'Organ',
                        'option_c' => 'Sel',
                        'option_d' => 'Sistem organ',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Organel sel yang berperan dalam respirasi sel adalah ...',
                        'option_a' => 'Ribosom',
                        'option_b' => 'Mitokondria',
                        'option_c' => 'Membran sel',
                        'option_d' => 'Sitoplasma',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Sistem organ yang berfungsi mengolah makanan menjadi zat yang dapat diserap tubuh adalah ...',
                        'option_a' => 'Sistem pernapasan',
                        'option_b' => 'Sistem saraf',
                        'option_c' => 'Sistem ekskresi',
                        'option_d' => 'Sistem pencernaan',
                        'correct_answer' => 'D',
                    ],
                    [
                        'question' => 'Proses pemecahan molekul kompleks menjadi molekul lebih sederhana untuk menghasilkan energi disebut ...',
                        'option_a' => 'Katabolisme',
                        'option_b' => 'Anabolisme',
                        'option_c' => 'Fotosintesis',
                        'option_d' => 'Sintesis protein',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Enzim amilase berfungsi membantu menguraikan ...',
                        'option_a' => 'Protein',
                        'option_b' => 'Lemak',
                        'option_c' => 'Pati',
                        'option_d' => 'Vitamin',
                        'correct_answer' => 'C',
                    ],
                ],
            ],
            [
                'type' => 'quiz',
                'title' => 'Kuis Biologi Kelas 11',
                'description' => 'Kuis pemahaman materi Struktur dan Fungsi Sel, Sistem Organ Manusia, serta Metabolisme dan Enzim.',
                'questions' => [
                    [
                        'question' => 'Organel yang berperan dalam sintesis protein adalah ...',
                        'option_a' => 'Lisosom',
                        'option_b' => 'Ribosom',
                        'option_c' => 'Mitokondria',
                        'option_d' => 'Vakuola',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Bagian sel yang berfungsi mengatur keluar masuknya zat adalah ...',
                        'option_a' => 'Inti sel',
                        'option_b' => 'Ribosom',
                        'option_c' => 'Sitoplasma',
                        'option_d' => 'Membran sel',
                        'correct_answer' => 'D',
                    ],
                    [
                        'question' => 'Sistem organ yang bertugas melakukan pertukaran oksigen dan karbon dioksida adalah ...',
                        'option_a' => 'Sistem pernapasan',
                        'option_b' => 'Sistem pencernaan',
                        'option_c' => 'Sistem peredaran darah',
                        'option_d' => 'Sistem ekskresi',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Proses penyusunan molekul sederhana menjadi molekul yang lebih kompleks disebut ...',
                        'option_a' => 'Katabolisme',
                        'option_b' => 'Respirasi',
                        'option_c' => 'Anabolisme',
                        'option_d' => 'Fermentasi',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Enzim disebut sebagai katalis biologis karena berfungsi untuk ...',
                        'option_a' => 'Menghentikan seluruh reaksi kimia',
                        'option_b' => 'Mempercepat reaksi kimia dalam tubuh',
                        'option_c' => 'Mengubah semua zat menjadi energi',
                        'option_d' => 'Menghilangkan kebutuhan energi sel',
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

        $this->command->info('Berhasil membuat 10 soal Biologi Kelas 11: 5 latihan dan 5 kuis.');
    }
}