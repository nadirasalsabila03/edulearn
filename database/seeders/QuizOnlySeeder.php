<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class QuizOnlySeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // Quiz Matematika
            MathQuizSeeder::class,

            // Quiz Bahasa Indonesia
            BahasaIndonesiaKelas10QuizSeeder::class,
            BahasaIndonesiaKelas11QuizSeeder::class,
            BahasaIndonesiaKelas12QuizSeeder::class,

            // Quiz Bahasa Inggris
            BahasaInggrisKelas10QuizSeeder::class,
            BahasaInggrisKelas11QuizSeeder::class,
            BahasaInggrisKelas12QuizSeeder::class,

            // Quiz Biologi
            BiologiKelas10QuizSeeder::class,
            BiologiKelas11QuizSeeder::class,
            BiologiKelas12QuizSeeder::class,

            // Quiz Fisika
            FisikaKelas10QuizSeeder::class,
            FisikaKelas11QuizSeeder::class,
            FisikaKelas12QuizSeeder::class,

            // Quiz Kimia
            KimiaKelas10QuizSeeder::class,
            KimiaKelas11QuizSeeder::class,
            KimiaKelas12QuizSeeder::class,
        ]);
    }
}
