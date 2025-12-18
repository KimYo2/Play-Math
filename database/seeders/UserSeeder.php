<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin Play Math',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'kelas' => 'SD4',
            'role' => 'admin',
            'xp' => 1000,
            'level' => 10,
        ]);

        // Demo student users
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'student@example.com',
            'password' => Hash::make('password123'),
            'kelas' => 'SD5',
            'role' => 'student',
            'xp' => 150,
            'level' => 3,
        ]);

        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@example.com',
            'password' => Hash::make('password123'),
            'kelas' => 'SD6',
            'role' => 'student',
            'xp' => 200,
            'level' => 4,
        ]);

        User::create([
            'name' => 'Ahmad Wijaya',
            'email' => 'ahmad@example.com',
            'password' => Hash::make('password123'),
            'kelas' => 'SMP7',
            'role' => 'student',
            'xp' => 300,
            'level' => 5,
        ]);

        // Generate additional random students
        User::factory()
            ->count(10)
            ->create([
                'role' => 'student',
            ]);
    }
}
