<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class BahasaInggrisKelas11QuizSeeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Bahasa Inggris')->firstOrFail();

        $packages = [
            [
                'type' => 'latihan',
                'title' => 'Latihan Bahasa Inggris Kelas 11',
                'description' => 'Latihan soal tentang analytical exposition, procedure text, serta giving and asking for opinions.',
                'questions' => [
                    [
                        'question' => 'What is the main purpose of analytical exposition text?',
                        'option_a' => 'To entertain readers with a story',
                        'option_b' => 'To persuade readers that an idea is important',
                        'option_c' => 'To describe a particular place',
                        'option_d' => 'To retell past experiences',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'What is the generic structure of analytical exposition text?',
                        'option_a' => 'Orientation, Events, Reorientation',
                        'option_b' => 'Goal, Materials, Steps',
                        'option_c' => 'Thesis, Arguments, Reiteration',
                        'option_d' => 'Identification, Description',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'What is the purpose of procedure text?',
                        'option_a' => 'To explain how to do or make something',
                        'option_b' => 'To describe a person',
                        'option_c' => 'To tell a fictional story',
                        'option_d' => 'To express past experiences',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'Which word is commonly used to show steps in procedure text?',
                        'option_a' => 'Beautiful',
                        'option_b' => 'Yesterday',
                        'option_c' => 'Although',
                        'option_d' => 'First',
                        'correct_answer' => 'D',
                    ],
                    [
                        'question' => 'Which expression is used to ask for an opinion?',
                        'option_a' => 'Thank you very much.',
                        'option_b' => 'What do you think about this?',
                        'option_c' => 'See you tomorrow.',
                        'option_d' => 'I am sorry.',
                        'correct_answer' => 'B',
                    ],
                ],
            ],
            [
                'type' => 'quiz',
                'title' => 'Kuis Bahasa Inggris Kelas 11',
                'description' => 'Evaluasi pemahaman tentang analytical exposition, procedure text, serta giving and asking for opinions.',
                'questions' => [
                    [
                        'question' => 'The thesis in analytical exposition text contains ...',
                        'option_a' => 'The writer’s position or opinion about an issue',
                        'option_b' => 'The steps to make something',
                        'option_c' => 'The ending of a story',
                        'option_d' => 'The description of a person',
                        'correct_answer' => 'A',
                    ],
                    [
                        'question' => 'The reiteration in analytical exposition text is used to ...',
                        'option_a' => 'Introduce a new character',
                        'option_b' => 'List materials',
                        'option_c' => 'Restate the writer’s opinion',
                        'option_d' => 'Explain past events',
                        'correct_answer' => 'C',
                    ],
                    [
                        'question' => 'Which part of procedure text contains instructions arranged in order?',
                        'option_a' => 'Thesis',
                        'option_b' => 'Steps',
                        'option_c' => 'Orientation',
                        'option_d' => 'Reiteration',
                        'correct_answer' => 'B',
                    ],
                    [
                        'question' => 'Which expression is used to give an opinion?',
                        'option_a' => 'Where do you live?',
                        'option_b' => 'Can you help me?',
                        'option_c' => 'What time is it?',
                        'option_d' => 'In my opinion, education is important.',
                        'correct_answer' => 'D',
                    ],
                    [
                        'question' => 'Which response politely disagrees with someone’s opinion?',
                        'option_a' => 'I see your point, but I have a different opinion.',
                        'option_b' => 'You are completely wrong!',
                        'option_c' => 'I do not want to listen.',
                        'option_d' => 'That is a stupid idea.',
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

        $this->command->info('Berhasil membuat 10 soal Bahasa Inggris Kelas 11: 5 latihan dan 5 kuis.');
    }
}