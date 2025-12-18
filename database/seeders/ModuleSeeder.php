<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modules = [
            [
                'title' => 'Bilangan Bulat',
                'description' => 'Pelajari operasi dasar dengan bilangan bulat termasuk penjumlahan, pengurangan, perkalian, dan pembagian.',
                'level_min' => 1,
                'order' => 1,
                'icon' => '🔢',
            ],
            [
                'title' => 'Pecahan',
                'description' => 'Memahami konsep pecahan, operasi pecahan, dan penerapannya dalam kehidupan sehari-hari.',
                'level_min' => 1,
                'order' => 2,
                'icon' => '📊',
            ],
            [
                'title' => 'Persentase',
                'description' => 'Pelajari cara menghitung persentase dan penerapannya dalam berbagai situasi praktis.',
                'level_min' => 2,
                'order' => 3,
                'icon' => '📈',
            ],
            [
                'title' => 'Aljabar Dasar',
                'description' => 'Pengenalan variabel, persamaan linear, dan cara menyelesaikan masalah dengan aljabar.',
                'level_min' => 2,
                'order' => 4,
                'icon' => 'ƒ(x)',
            ],
            [
                'title' => 'Geometri',
                'description' => 'Pelajari bentuk, luas, volume, dan sifat-sifat geometri dalam dua dan tiga dimensi.',
                'level_min' => 3,
                'order' => 5,
                'icon' => '🔺',
            ],
            [
                'title' => 'Statistika',
                'description' => 'Memahami data, rata-rata, median, modus, dan cara menyajikan data dalam berbagai bentuk.',
                'level_min' => 3,
                'order' => 6,
                'icon' => '📊',
            ],
            [
                'title' => 'Trigonometri',
                'description' => 'Pelajari fungsi trigonometri, sinus, kosinus, tangen, dan aplikasinya dalam masalah nyata.',
                'level_min' => 4,
                'order' => 7,
                'icon' => '📐',
            ],
            [
                'title' => 'Kalkulus Dasar',
                'description' => 'Pengenalan limit, turunan, integral, dan konsep-konsep fundamental kalkulus.',
                'level_min' => 5,
                'order' => 8,
                'icon' => '∫',
            ],
        ];

        foreach ($modules as $module) {
            DB::table('modules')->insert([
                'title' => $module['title'],
                'description' => $module['description'],
                'level_min' => $module['level_min'],
                'order' => $module['order'],
                'icon' => $module['icon'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        $this->command->info('Modules seeded successfully! (8 modules created)');
    }
}
