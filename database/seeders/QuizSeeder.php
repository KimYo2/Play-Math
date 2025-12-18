<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class QuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $quizzes = [
            // Lesson 1 quizzes
            [
                'lesson_id' => 1,
                'title' => 'Quiz: Pengenalan Bilangan Bulat',
                'description' => 'Uji pemahaman tentang pengertian bilangan bulat',
                'max_score' => 100,
                'passing_score' => 70,
            ],

            // Lesson 2 quizzes
            [
                'lesson_id' => 2,
                'title' => 'Quiz: Penjumlahan Bilangan Bulat',
                'description' => 'Latih kemampuan penjumlahan bilangan bulat',
                'max_score' => 100,
                'passing_score' => 70,
            ],

            // Lesson 3 quizzes
            [
                'lesson_id' => 3,
                'title' => 'Quiz: Pengurangan Bilangan Bulat',
                'description' => 'Uji pemahaman operasi pengurangan',
                'max_score' => 100,
                'passing_score' => 70,
            ],

            // Lesson 4 quizzes
            [
                'lesson_id' => 4,
                'title' => 'Quiz: Perkalian Bilangan Bulat',
                'description' => 'Latih perkalian dengan aturan tanda',
                'max_score' => 100,
                'passing_score' => 70,
            ],

            // Lesson 5 quizzes
            [
                'lesson_id' => 5,
                'title' => 'Quiz: Pengertian Pecahan',
                'description' => 'Uji pemahaman konsep pecahan',
                'max_score' => 100,
                'passing_score' => 70,
            ],

            // Lesson 6 quizzes
            [
                'lesson_id' => 6,
                'title' => 'Quiz: Menyederhanakan Pecahan',
                'description' => 'Latih penyederhanaan pecahan',
                'max_score' => 100,
                'passing_score' => 70,
            ],

            // Lesson 7 quizzes
            [
                'lesson_id' => 7,
                'title' => 'Quiz: Operasi Pecahan',
                'description' => 'Uji kemampuan operasi pecahan kompleks',
                'max_score' => 100,
                'passing_score' => 70,
            ],

            // Lesson 8 quizzes
            [
                'lesson_id' => 8,
                'title' => 'Quiz: Konsep Persentase',
                'description' => 'Uji pemahaman persentase',
                'max_score' => 100,
                'passing_score' => 70,
            ],

            // Lesson 9 quizzes
            [
                'lesson_id' => 9,
                'title' => 'Quiz: Menghitung Persentase',
                'description' => 'Latih perhitungan persentase',
                'max_score' => 100,
                'passing_score' => 70,
            ],

            // Lesson 10 quizzes
            [
                'lesson_id' => 10,
                'title' => 'Quiz: Variabel dan Ekspresi',
                'description' => 'Uji pemahaman aljabar dasar',
                'max_score' => 100,
                'passing_score' => 70,
            ],
        ];

        foreach ($quizzes as $quiz) {
            DB::table('quizzes')->insert([
                'lesson_id' => $quiz['lesson_id'],
                'title' => $quiz['title'],
                'description' => $quiz['description'],
                'max_score' => $quiz['max_score'],
                'passing_score' => $quiz['passing_score'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        $this->command->info('Quizzes seeded successfully! (' . count($quizzes) . ' quizzes created)');
    }
}
