<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // 1. Mata pelajaran
            SubjectSeeder::class,

            // 2. Materi Matematika (tetap terpisah)
            MatematikaKelas10Seeder::class,
            MatematikaKelas11Seeder::class,
            MatematikaKelas12Seeder::class,

            // 3. Materi lima mata pelajaran lainnya
            BahasaIndonesiaKelas10Seeder::class,
            BahasaIndonesiaKelas11Seeder::class,
            BahasaIndonesiaKelas12Seeder::class,

            BahasaInggrisKelas10Seeder::class,
            BahasaInggrisKelas11Seeder::class,
            BahasaInggrisKelas12Seeder::class,

            BiologiKelas10Seeder::class,
            BiologiKelas11Seeder::class,
            BiologiKelas12Seeder::class,

            FisikaKelas10Seeder::class,
            FisikaKelas11Seeder::class,
            FisikaKelas12Seeder::class,

            KimiaKelas10Seeder::class,
            KimiaKelas11Seeder::class,
            KimiaKelas12Seeder::class,

            // 4. Quiz Matematika
            MathQuizSeeder::class,

            // 5. Quiz lima mata pelajaran lainnya
            BahasaIndonesiaKelas10QuizSeeder::class,
            BahasaIndonesiaKelas11QuizSeeder::class,
            BahasaIndonesiaKelas12QuizSeeder::class,

            BahasaInggrisKelas10QuizSeeder::class,
            BahasaInggrisKelas11QuizSeeder::class,
            BahasaInggrisKelas12QuizSeeder::class,

            BiologiKelas10QuizSeeder::class,
            BiologiKelas11QuizSeeder::class,
            BiologiKelas12QuizSeeder::class,

            FisikaKelas10QuizSeeder::class,
            FisikaKelas11QuizSeeder::class,
            FisikaKelas12QuizSeeder::class,

            KimiaKelas10QuizSeeder::class,
            KimiaKelas11QuizSeeder::class,
            KimiaKelas12QuizSeeder::class,
        ]);
    }
}
