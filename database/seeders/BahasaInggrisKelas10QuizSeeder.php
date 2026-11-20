<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class BahasaInggrisKelas10QuizSeeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Bahasa Inggris')->firstOrFail();

        $packages = [
            [
                'type' => 'latihan',
                'title' => 'Latihan Bahasa Inggris Kelas 10',
                'description' => 'Latihan soal tentang descriptive text, recount text, dan narrative text.',
                'questions' => [
                    [
                        'question' => 'What is the main purpose of descriptive text?',
                        'option_a' => 'To describe a particular person, place, or thing',
                        'option_b' => 'To tell past experiences',
                        'option_c' => 'To entertain readers with a story',
                        'option_d' => 'To explain how to make something',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Which tense is commonly used in descriptive text?',
                        'option_a' => 'Simple Past Tense',
                        'option_b' => 'Simple Present Tense',
                        'option_c' => 'Past Perfect Tense',
                        'option_d' => 'Future Tense',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'What is the purpose of recount text?',
                        'option_a' => 'To describe an object',
                        'option_b' => 'To explain a process',
                        'option_c' => 'To retell past experiences or events',
                        'option_d' => 'To persuade readers',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Which word is an example of a time connector in recount text?',
                        'option_a' => 'Beautiful',
                        'option_b' => 'Because',
                        'option_c' => 'Although',
                        'option_d' => 'Then',
                        'correct_answer' => 'D',
                    ],
                    [
                        'question' => 'What is the main purpose of narrative text?',
                        'option_a' => 'To entertain readers through a story',
                        'option_b' => 'To describe a person',
                        'option_c' => 'To report scientific facts',
                        'option_d' => 'To give instructions',
                        'correct_answer' => 'A',
                    ],
                ],
            ],
            [
                'type' => 'quiz',
                'title' => 'Kuis Bahasa Inggris Kelas 10',
                'description' => 'Evaluasi pemahaman tentang descriptive text, recount text, dan narrative text.',
                'questions' => [
                    [
                        'question' => 'Which part of descriptive text introduces the subject being described?',
                        'option_a' => 'Resolution',
                        'option_b' => 'Identification',
                        'option_c' => 'Complication',
                        'option_d' => 'Reorientation',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Which of the following sentences is a descriptive sentence?',
                        'option_a' => 'I visited Bali last year.',
                        'option_b' => 'Once upon a time, there lived a king.',
                        'option_c' => 'My cat has soft white fur and blue eyes.',
                        'option_d' => 'First, prepare the ingredients.',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'What is the generic structure of recount text?',
                        'option_a' => 'Orientation, Events, Reorientation',
                        'option_b' => 'Identification, Description',
                        'option_c' => 'Goal, Materials, Steps',
                        'option_d' => 'Thesis, Arguments, Reiteration',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Which tense is commonly used in recount text?',
                        'option_a' => 'Simple Present Tense',
                        'option_b' => 'Simple Future Tense',
                        'option_c' => 'Present Continuous Tense',
                        'option_d' => 'Simple Past Tense',
                        'correct_answer' => 'D',
                    ],
                    [
                        'question' => 'In narrative text, the part where the main problem is solved is called ...',
                        'option_a' => 'Orientation',
                        'option_b' => 'Resolution',
                        'option_c' => 'Complication',
                        'option_d' => 'Identification',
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

        $this->command->info('Berhasil membuat 10 soal Bahasa Inggris Kelas 10: 5 latihan dan 5 kuis.');
    }
}