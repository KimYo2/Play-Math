<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserProgressSeeder extends Seeder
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

        // Get lessons count
        $lessonsCount = DB::table('lessons')->count();

        if ($lessonsCount === 0) {
            $this->command->warn('No lessons found. Create lessons first.');
            return;
        }

        // Create user progress for each user
        foreach ($users as $user) {
            for ($lessonId = 1; $lessonId <= $lessonsCount; $lessonId++) {
                // Determine status based on probability
                $rand = rand(1, 100);
                if ($rand <= 30) {
                    $status = 'completed';
                    $xpEarned = rand(80, 100);
                } elseif ($rand <= 60) {
                    $status = 'unlocked';
                    $xpEarned = rand(20, 60);
                } else {
                    $status = 'locked';
                    $xpEarned = 0;
                }

                DB::table('user_progress')->insert([
                    'user_id' => $user->id,
                    'lesson_id' => $lessonId,
                    'status' => $status,
                    'xp_earned' => $xpEarned,
                    'started_at' => $status !== 'locked' ? Carbon::now()->subDays(rand(1, 60)) : null,
                    'completed_at' => $status === 'completed' ? Carbon::now()->subDays(rand(0, 30)) : null,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
        }

        $this->command->info('User progress seeded successfully!');
    }
}
