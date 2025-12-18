<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class QuizAttemptSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing users
        $users = User::all();

        if ($users->isEmpty()) {
            $this->command->warn('No users found. Run UserSeeder first.');
            return;
        }

        // Create quiz attempts for each user
        foreach ($users as $user) {
            // Create 5-15 quiz attempts for each user
            $attemptCount = rand(5, 15);

            for ($i = 0; $i < $attemptCount; $i++) {
                DB::table('quiz_attempts')->insert([
                    'user_id' => $user->id,
                    'quiz_id' => rand(1, 5), // Assumes 5 quizzes exist
                    'score' => rand(50, 100),
                    'max_score' => 100,
                    'completed_at' => Carbon::now()->subDays(rand(0, 180)),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
        }

        $this->command->info('Quiz attempts seeded successfully!');
    }
}
