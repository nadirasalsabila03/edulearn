<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class KimiaKelas12QuizSeeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Kimia')->firstOrFail();

        $packages = [
            [
                'type' => 'latihan',
                'title' => 'Latihan Kimia Kelas 12',
                'description' => 'Latihan materi Sifat Koligatif Larutan, Reaksi Redoks dan Elektrokimia, serta Kimia Unsur dan Senyawa Karbon.',
                'questions' => [
                    [
                        'question' => 'Sifat koligatif larutan bergantung pada ...',
                        'option_a' => 'Jenis warna zat terlarut',
                        'option_b' => 'Jumlah partikel zat terlarut',
                        'option_c' => 'Bentuk wadah larutan',
                        'option_d' => 'Aroma larutan',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Penambahan zat terlarut nonvolatil ke dalam pelarut menyebabkan tekanan uap ...',
                        'option_a' => 'Menurun',
                        'option_b' => 'Meningkat',
                        'option_c' => 'Tetap',
                        'option_d' => 'Selalu menjadi nol',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Penurunan titik beku larutan terjadi karena ...',
                        'option_a' => 'Titik beku larutan lebih tinggi daripada pelarut murni',
                        'option_b' => 'Jumlah pelarut bertambah',
                        'option_c' => 'Adanya zat terlarut menurunkan titik beku pelarut',
                        'option_d' => 'Tekanan udara selalu meningkat',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Peristiwa oksidasi ditandai dengan ...',
                        'option_a' => 'Penurunan bilangan oksidasi',
                        'option_b' => 'Penerimaan elektron',
                        'option_c' => 'Pelepasan proton saja',
                        'option_d' => 'Pelepasan elektron',
                        'correct_answer' => 'D',
                    ],
                    [
                        'question' => 'Zat yang mengalami reduksi disebut ...',
                        'option_a' => 'Oksidator',
                        'option_b' => 'Reduktor',
                        'option_c' => 'Katalis',
                        'option_d' => 'Elektrolit',
                        'correct_answer' => 'A',
                    ],
                ],
            ],
            [
                'type' => 'quiz',
                'title' => 'Kuis Kimia Kelas 12',
                'description' => 'Kuis pemahaman materi Sifat Koligatif Larutan, Reaksi Redoks dan Elektrokimia, serta Kimia Unsur dan Senyawa Karbon.',
                'questions' => [
                    [
                        'question' => 'Tekanan osmotik merupakan tekanan yang diperlukan untuk ...',
                        'option_a' => 'Mempercepat penguapan larutan',
                        'option_b' => 'Menghentikan proses osmosis',
                        'option_c' => 'Menaikkan titik didih pelarut',
                        'option_d' => 'Menurunkan massa zat terlarut',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Faktor van’t Hoff digunakan untuk memperhitungkan ...',
                        'option_a' => 'Warna larutan',
                        'option_b' => 'Massa jenis pelarut',
                        'option_c' => 'Jumlah partikel hasil disosiasi zat terlarut',
                        'option_d' => 'Kecepatan penguapan',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Pada sel volta, energi yang dihasilkan berasal dari perubahan ...',
                        'option_a' => 'Energi kimia menjadi energi listrik',
                        'option_b' => 'Energi listrik menjadi energi panas',
                        'option_c' => 'Energi cahaya menjadi energi kimia',
                        'option_d' => 'Energi panas menjadi energi cahaya',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Pada proses elektrolisis, reaksi oksidasi berlangsung di ...',
                        'option_a' => 'Katode',
                        'option_b' => 'Larutan elektrolit saja',
                        'option_c' => 'Jembatan garam',
                        'option_d' => 'Anode',
                        'correct_answer' => 'D',
                    ],
                    [
                        'question' => 'Unsur-unsur golongan VIIA dalam tabel periodik dikenal sebagai ...',
                        'option_a' => 'Gas mulia',
                        'option_b' => 'Halogen',
                        'option_c' => 'Logam alkali',
                        'option_d' => 'Logam alkali tanah',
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

        $this->command->info('Berhasil membuat 10 soal Kimia Kelas 12: 5 latihan dan 5 kuis.');
    }
}