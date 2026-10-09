<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        Subject::create([
            'name' => 'Matematika',
            'description' => 'Pelajari konsep matematika untuk siswa SMA.',
        ]);

        Subject::create([
            'name' => 'Fisika',
            'description' => 'Pelajari konsep dasar fisika untuk siswa SMA.',
        ]);

        Subject::create([
            'name' => 'Kimia',
            'description' => 'Pelajari konsep dasar kimia untuk siswa SMA.',
        ]);

        Subject::create([
            'name' => 'Biologi',
            'description' => 'Pelajari berbagai konsep biologi untuk siswa SMA.',
        ]);

        Subject::create([
            'name' => 'Bahasa Indonesia',
            'description' => 'Tingkatkan kemampuan membaca dan menulis Bahasa Indonesia.',
        ]);

        Subject::create([
            'name' => 'Bahasa Inggris',
            'description' => 'Pelajari vocabulary, grammar, reading, dan komunikasi Bahasa Inggris.',
        ]);
    }
}