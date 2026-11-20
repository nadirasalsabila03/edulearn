<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class BahasaInggrisKelas12QuizSeeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Bahasa Inggris')->firstOrFail();

        $packages = [
            [
                'type' => 'latihan',
                'title' => 'Latihan Bahasa Inggris Kelas 12',
                'description' => 'Latihan soal tentang job application letter, discussion text, serta public speaking and presentation.',
                'questions' => [
                    [
                        'question' => 'What is the main purpose of a job application letter?',
                        'option_a' => 'To describe a tourist attraction',
                        'option_b' => 'To apply for a job position',
                        'option_c' => 'To tell a past experience',
                        'option_d' => 'To entertain the reader',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Which information is commonly included in a job application letter?',
                        'option_a' => 'The applicant’s qualifications and work experience',
                        'option_b' => 'A fictional story',
                        'option_c' => 'A cooking recipe',
                        'option_d' => 'A travel diary',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'What is the purpose of discussion text?',
                        'option_a' => 'To describe a person',
                        'option_b' => 'To explain how to make something',
                        'option_c' => 'To present different points of view about an issue',
                        'option_d' => 'To retell a personal experience',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'In a discussion text, arguments usually present ...',
                        'option_a' => 'Only the writer’s personal story',
                        'option_b' => 'Instructions and materials',
                        'option_c' => 'Characters and settings',
                        'option_d' => 'Supporting and opposing viewpoints',
                        'correct_answer' => 'D',
                    ],
                    [
                        'question' => 'What is an important skill in public speaking?',
                        'option_a' => 'Speaking unclearly',
                        'option_b' => 'Communicating ideas clearly and confidently',
                        'option_c' => 'Avoiding eye contact',
                        'option_d' => 'Reading without understanding',
                        'correct_answer' => 'B',
                    ],
                ],
            ],
            [
                'type' => 'quiz',
                'title' => 'Kuis Bahasa Inggris Kelas 12',
                'description' => 'Evaluasi pemahaman tentang job application letter, discussion text, serta public speaking and presentation.',
                'questions' => [
                    [
                        'question' => 'Which part of a job application letter contains the reason for writing?',
                        'option_a' => 'Opening paragraph',
                        'option_b' => 'Closing greeting',
                        'option_c' => 'Attachment list',
                        'option_d' => 'Signature',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Which closing expression is appropriate for a formal job application letter?',
                        'option_a' => 'See you later!',
                        'option_b' => 'What’s up?',
                        'option_c' => 'Yours sincerely,',
                        'option_d' => 'Bye for now!',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'What is the generic structure of discussion text?',
                        'option_a' => 'Orientation, Complication, Resolution',
                        'option_b' => 'Issue, Arguments for and against, Conclusion',
                        'option_c' => 'Goal, Materials, Steps',
                        'option_d' => 'Identification, Description',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Why should a presenter understand the topic before giving a presentation?',
                        'option_a' => 'To avoid answering questions',
                        'option_b' => 'To make the presentation longer',
                        'option_c' => 'To memorize every word without understanding',
                        'option_d' => 'To explain information accurately and answer questions',
                        'correct_answer' => 'D',
                    ],
                    [
                        'question' => 'Which action helps maintain audience attention during a presentation?',
                        'option_a' => 'Using clear speech and appropriate eye contact',
                        'option_b' => 'Speaking too quickly',
                        'option_c' => 'Looking only at the floor',
                        'option_d' => 'Ignoring the audience',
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

        $this->command->info('Berhasil membuat 10 soal Bahasa Inggris Kelas 12: 5 latihan dan 5 kuis.');
    }
}