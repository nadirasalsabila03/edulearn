<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Quiz;
use App\Models\Question;

class FisikaKelas12QuizSeeder extends Seeder
{
    public function run()
    {
        $subject = Subject::where('name', 'Fisika')->firstOrFail();

        $packages = [
            [
                'type' => 'latihan',
                'title' => 'Latihan Fisika Kelas 12',
                'description' => 'Latihan soal listrik, magnet, gelombang, dan fisika modern.',
                'questions' => [
                    [
                        'question' => 'Besarnya kuat arus listrik adalah ...',
                        'option_a' => 'Muatan listrik per satuan waktu',
                        'option_b' => 'Energi per satuan waktu',
                        'option_c' => 'Hambatan per satuan waktu',
                        'option_d' => 'Tegangan per satuan waktu',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Jika tegangan 12 volt dan hambatan 4 ohm, kuat arusnya adalah ...',
                        'option_a' => '2 A',
                        'option_b' => '3 A',
                        'option_c' => '4 A',
                        'option_d' => '6 A',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Alat untuk mengukur kuat arus listrik adalah ...',
                        'option_a' => 'Voltmeter',
                        'option_b' => 'Termometer',
                        'option_c' => 'Amperemeter',
                        'option_d' => 'Barometer',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Gelombang elektromagnetik yang memiliki panjang gelombang paling pendek adalah ...',
                        'option_a' => 'Gelombang radio',
                        'option_b' => 'Gelombang mikro',
                        'option_c' => 'Cahaya tampak',
                        'option_d' => 'Sinar gamma',
                        'correct_answer' => 'D',
                    ],
                    [
                        'question' => 'Fenomena keluarnya elektron dari permukaan logam akibat penyinaran disebut ...',
                        'option_a' => 'Efek fotolistrik',
                        'option_b' => 'Efek Doppler',
                        'option_c' => 'Efek rumah kaca',
                        'option_d' => 'Difraksi',
                        'correct_answer' => 'A',
                    ],
                ],
            ],
            [
                'type' => 'quiz',
                'title' => 'Kuis Fisika Kelas 12',
                'description' => 'Kuis evaluasi materi listrik, magnet, gelombang, dan fisika modern.',
                'questions' => [
                    [
                        'question' => 'Dua hambatan 2 ohm dan 4 ohm disusun seri. Hambatan totalnya adalah ...',
                        'option_a' => '2 ohm',
                        'option_b' => '4 ohm',
                        'option_c' => '6 ohm',
                        'option_d' => '8 ohm',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Satuan medan magnet dalam SI adalah ...',
                        'option_a' => 'Tesla',
                        'option_b' => 'Joule',
                        'option_c' => 'Watt',
                        'option_d' => 'Newton',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Perubahan fluks magnet yang menimbulkan gaya gerak listrik disebut ...',
                        'option_a' => 'Induksi elektromagnetik',
                        'option_b' => 'Pemantulan cahaya',
                        'option_c' => 'Konduksi listrik',
                        'option_d' => 'Interferensi',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Menurut teori relativitas khusus, ketika kecepatan benda mendekati kecepatan cahaya, waktu yang terukur bagi pengamat luar akan ...',
                        'option_a' => 'Berjalan lebih cepat',
                        'option_b' => 'Mengalami perlambatan',
                        'option_c' => 'Berhenti selamanya',
                        'option_d' => 'Tidak berubah',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Energi foton berbanding lurus dengan ...',
                        'option_a' => 'Panjang gelombang',
                        'option_b' => 'Massa jenis',
                        'option_c' => 'Frekuensi',
                        'option_d' => 'Hambatan',
                        'correct_answer' => 'C',
                    ],
                ],
            ],
        ];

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
    }
}
