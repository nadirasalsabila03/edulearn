<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            [
                'name' => 'Matematika',
                'description' => 'Pelajari konsep matematika untuk siswa SMA.',
            ],
            [
                'name' => 'Fisika',
                'description' => 'Pelajari konsep dasar fisika untuk siswa SMA.',
            ],
            [
                'name' => 'Kimia',
                'description' => 'Pelajari konsep dasar kimia untuk siswa SMA.',
            ],
            [
                'name' => 'Biologi',
                'description' => 'Pelajari berbagai konsep biologi untuk siswa SMA.',
            ],
            [
                'name' => 'Bahasa Indonesia',
                'description' => 'Tingkatkan kemampuan membaca dan menulis Bahasa Indonesia.',
            ],
            [
                'name' => 'Bahasa Inggris',
                'description' => 'Pelajari vocabulary, grammar, reading, dan komunikasi Bahasa Inggris.',
            ],
        ];

        foreach ($subjects as $subject) {
            Subject::updateOrCreate(
                ['name' => $subject['name']],
                ['description' => $subject['description']]
            );
        }
    }
}
