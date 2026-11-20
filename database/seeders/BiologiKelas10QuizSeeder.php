<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class BiologiKelas10QuizSeeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Biologi')->firstOrFail();

        $packages = [
            [
                'type' => 'latihan',
                'title' => 'Latihan Biologi Kelas 10',
                'description' => 'Latihan materi Keanekaragaman Hayati, Virus dan Peranannya, serta Ekosistem dan Lingkungan.',
                'questions' => [
                    [
                        'question' => 'Keanekaragaman hayati tingkat gen ditunjukkan oleh ...',
                        'option_a' => 'Berbagai jenis hewan di hutan',
                        'option_b' => 'Perbedaan varietas padi',
                        'option_c' => 'Perbedaan ekosistem laut dan hutan',
                        'option_d' => 'Berbagai jenis tumbuhan di kebun',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Keanekaragaman hayati tingkat ekosistem ditunjukkan oleh ...',
                        'option_a' => 'Perbedaan warna bunga mawar',
                        'option_b' => 'Perbedaan jenis kucing',
                        'option_c' => 'Ekosistem hutan mangrove dan terumbu karang',
                        'option_d' => 'Perbedaan varietas jagung',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Bagian virus yang berfungsi melindungi materi genetik disebut ...',
                        'option_a' => 'Kapsid',
                        'option_b' => 'Sitoplasma',
                        'option_c' => 'Membran inti',
                        'option_d' => 'Mitokondria',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Virus hanya dapat memperbanyak diri di dalam ...',
                        'option_a' => 'Air',
                        'option_b' => 'Tanah',
                        'option_c' => 'Udara',
                        'option_d' => 'Sel inang',
                        'correct_answer' => 'D',
                    ],
                    [
                        'question' => 'Organisme yang mampu membuat makanan sendiri dalam ekosistem disebut ...',
                        'option_a' => 'Konsumen',
                        'option_b' => 'Produsen',
                        'option_c' => 'Pengurai',
                        'option_d' => 'Predator',
                        'correct_answer' => 'B',
                    ],
                ],
            ],
            [
                'type' => 'quiz',
                'title' => 'Kuis Biologi Kelas 10',
                'description' => 'Kuis pemahaman materi Keanekaragaman Hayati, Virus dan Peranannya, serta Ekosistem dan Lingkungan.',
                'questions' => [
                    [
                        'question' => 'Salah satu tujuan konservasi keanekaragaman hayati adalah ...',
                        'option_a' => 'Mengurangi jumlah spesies',
                        'option_b' => 'Memperluas pencemaran lingkungan',
                        'option_c' => 'Menjaga kelestarian makhluk hidup',
                        'option_d' => 'Menghilangkan habitat alami',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Materi genetik yang dimiliki virus berupa ...',
                        'option_a' => 'DNA atau RNA',
                        'option_b' => 'DNA dan RNA sekaligus pada semua virus',
                        'option_c' => 'Protein saja',
                        'option_d' => 'Lemak dan karbohidrat',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Contoh penyakit yang dapat disebabkan oleh virus adalah ...',
                        'option_a' => 'Diabetes',
                        'option_b' => 'Anemia',
                        'option_c' => 'Hipertensi',
                        'option_d' => 'Influenza',
                        'correct_answer' => 'D',
                    ],
                    [
                        'question' => 'Komponen abiotik dalam ekosistem adalah ...',
                        'option_a' => 'Tumbuhan dan hewan',
                        'option_b' => 'Air, tanah, dan cahaya matahari',
                        'option_c' => 'Bakteri dan jamur',
                        'option_d' => 'Produsen dan konsumen',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Organisme yang berperan menguraikan sisa makhluk hidup adalah ...',
                        'option_a' => 'Produsen',
                        'option_b' => 'Herbivora',
                        'option_c' => 'Pengurai',
                        'option_d' => 'Konsumen tingkat pertama',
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

        $this->command->info('Berhasil membuat 10 soal Biologi Kelas 10: 5 latihan dan 5 kuis.');
    }
}