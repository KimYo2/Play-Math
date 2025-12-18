<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed users first
        $this->call(UserSeeder::class);

        // Seed educational content
        $this->call(ModuleSeeder::class);
        $this->call(LessonSeeder::class);
        $this->call(QuizSeeder::class);
        $this->call(QuizQuestionSeeder::class);

        // Seed user progress and attempts
        $this->call(UserProgressSeeder::class);
        $this->call(QuizAttemptSeeder::class);
    }
}
