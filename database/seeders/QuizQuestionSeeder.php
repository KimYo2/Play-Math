<?php

namespace Database\Seeders;

use App\Models\Quiz;
use App\Models\QuizQuestion;
use Illuminate\Database\Seeder;

class QuizQuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $quizzes = Quiz::all();

        // Bilangan Bulat - Quiz 1
        if ($quiz = $quizzes->where('title', 'Quiz: Pengenalan Bilangan Bulat')->first()) {
            // Delete existing questions first
            $quiz->questions()->delete();
            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari -5 + 3?',
                'option_a' => '-2',
                'option_b' => '2',
                'option_c' => '8',
                'option_d' => '-8',
                'correct_option' => 'A',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Bilangan negatif yang terbesar adalah?',
                'option_a' => '-100',
                'option_b' => '-10',
                'option_c' => '-1',
                'option_d' => '-0.5',
                'correct_option' => 'C',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari (-3) × (-4)?',
                'option_a' => '-12',
                'option_b' => '12',
                'option_c' => '-7',
                'option_d' => '7',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Manakah yang termasuk bilangan bulat?',
                'option_a' => '0.5',
                'option_b' => '-3',
                'option_c' => '1/2',
                'option_d' => 'Semua benar',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari |-7|?',
                'option_a' => '-7',
                'option_b' => '7',
                'option_c' => '0',
                'option_d' => '14',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Urutkan dari yang terkecil: -5, 3, -1, 0',
                'option_a' => '-5, -1, 0, 3',
                'option_b' => '3, 0, -1, -5',
                'option_c' => '-1, -5, 0, 3',
                'option_d' => '0, -1, -5, 3',
                'correct_option' => 'A',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 8 - (-3)?',
                'option_a' => '5',
                'option_b' => '11',
                'option_c' => '-5',
                'option_d' => '-11',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Bilangan bulat yang terletak antara -3 dan 1 adalah?',
                'option_a' => '-2, -1, 0',
                'option_b' => '-3, -2, -1, 0, 1',
                'option_c' => '-2, -1',
                'option_d' => '0 saja',
                'correct_option' => 'A',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari (-2)³?',
                'option_a' => '6',
                'option_b' => '-6',
                'option_c' => '8',
                'option_d' => '-8',
                'correct_option' => 'D',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Jika suhu di pagi hari -5°C dan naik 8°C, berapa suhu sekarang?',
                'option_a' => '-13°C',
                'option_b' => '3°C',
                'option_c' => '-3°C',
                'option_d' => '13°C',
                'correct_option' => 'B',
                'score' => 10,
            ]);
        }

        // Bilangan Bulat - Quiz 2
        if ($quiz = $quizzes->where('title', 'Quiz: Penjumlahan Bilangan Bulat')->first()) {
            // Delete existing questions first
            $quiz->questions()->delete();
            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 20 ÷ (-4)?',
                'option_a' => '-5',
                'option_b' => '5',
                'option_c' => '-16',
                'option_d' => '16',
                'correct_option' => 'A',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Jika a = -2 dan b = 3, berapa a + b × 2?',
                'option_a' => '2',
                'option_b' => '4',
                'option_c' => '-4',
                'option_d' => '6',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Manakah yang sama nilainya dengan -15?',
                'option_a' => '5 × (-3)',
                'option_b' => '-5 × 3',
                'option_c' => 'Keduanya benar',
                'option_d' => 'Kedua jawaban A dan B salah',
                'correct_option' => 'C',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 15 + (-8)?',
                'option_a' => '23',
                'option_b' => '7',
                'option_c' => '-7',
                'option_d' => '-23',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari -12 + (-5)?',
                'option_a' => '7',
                'option_b' => '-7',
                'option_c' => '17',
                'option_d' => '-17',
                'correct_option' => 'D',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari (-9) + 14?',
                'option_a' => '5',
                'option_b' => '-5',
                'option_c' => '23',
                'option_d' => '-23',
                'correct_option' => 'A',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 25 + (-30)?',
                'option_a' => '55',
                'option_b' => '5',
                'option_c' => '-5',
                'option_d' => '-55',
                'correct_option' => 'C',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari (-7) + (-3) + 10?',
                'option_a' => '0',
                'option_b' => '20',
                'option_c' => '-20',
                'option_d' => '14',
                'correct_option' => 'A',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Jika x = -6 dan y = 4, berapa x + y?',
                'option_a' => '10',
                'option_b' => '-10',
                'option_c' => '2',
                'option_d' => '-2',
                'correct_option' => 'D',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 100 + (-50) + (-30)?',
                'option_a' => '180',
                'option_b' => '20',
                'option_c' => '-20',
                'option_d' => '-180',
                'correct_option' => 'B',
                'score' => 10,
            ]);
        }

        // Bilangan Bulat - Quiz 3
        if ($quiz = $quizzes->where('title', 'Quiz: Pengurangan Bilangan Bulat')->first()) {
            // Delete existing questions first
            $quiz->questions()->delete();
            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 10 - 7?',
                'option_a' => '3',
                'option_b' => '-3',
                'option_c' => '17',
                'option_d' => '-17',
                'correct_option' => 'A',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 5 - (-3)?',
                'option_a' => '2',
                'option_b' => '8',
                'option_c' => '-2',
                'option_d' => '-8',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari -8 - 4?',
                'option_a' => '4',
                'option_b' => '-4',
                'option_c' => '12',
                'option_d' => '-12',
                'correct_option' => 'D',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari -6 - (-2)?',
                'option_a' => '-8',
                'option_b' => '-4',
                'option_c' => '4',
                'option_d' => '8',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 15 - 20?',
                'option_a' => '35',
                'option_b' => '5',
                'option_c' => '-5',
                'option_d' => '-35',
                'correct_option' => 'C',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 0 - (-9)?',
                'option_a' => '-9',
                'option_b' => '9',
                'option_c' => '0',
                'option_d' => '18',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari -10 - (-5)?',
                'option_a' => '-15',
                'option_b' => '-5',
                'option_c' => '5',
                'option_d' => '15',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Jika x = 12 dan y = -8, berapa x - y?',
                'option_a' => '4',
                'option_b' => '20',
                'option_c' => '-4',
                'option_d' => '-20',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 25 - 30?',
                'option_a' => '55',
                'option_b' => '5',
                'option_c' => '-5',
                'option_d' => '-55',
                'correct_option' => 'C',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari (-7) - (-3) - 2?',
                'option_a' => '-12',
                'option_b' => '-6',
                'option_c' => '6',
                'option_d' => '12',
                'correct_option' => 'B',
                'score' => 10,
            ]);
        }

        // Bilangan Bulat - Quiz 4
        if ($quiz = $quizzes->where('title', 'Quiz: Perkalian Bilangan Bulat')->first()) {
            // Delete existing questions first
            $quiz->questions()->delete();
            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 5 × (-3)?',
                'option_a' => '15',
                'option_b' => '-15',
                'option_c' => '8',
                'option_d' => '-8',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari (-4) × (-6)?',
                'option_a' => '-24',
                'option_b' => '24',
                'option_c' => '-10',
                'option_d' => '10',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari (-2) × 7?',
                'option_a' => '14',
                'option_b' => '-14',
                'option_c' => '5',
                'option_d' => '-5',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 8 × (-5)?',
                'option_a' => '40',
                'option_b' => '-40',
                'option_c' => '13',
                'option_d' => '-13',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari (-3) × (-4) × (-1)?',
                'option_a' => '12',
                'option_b' => '-12',
                'option_c' => '8',
                'option_d' => '-8',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 6 × (-2) × 3?',
                'option_a' => '36',
                'option_b' => '-36',
                'option_c' => '11',
                'option_d' => '-11',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Jika a = -3 dan b = -5, berapa a × b?',
                'option_a' => '-15',
                'option_b' => '15',
                'option_c' => '-8',
                'option_d' => '8',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari (-1) × (-1) × (-1)?',
                'option_a' => '1',
                'option_b' => '-1',
                'option_c' => '0',
                'option_d' => '3',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 10 × (-2) × (-1)?',
                'option_a' => '-20',
                'option_b' => '20',
                'option_c' => '-13',
                'option_d' => '13',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari (-7) × 0 × 5?',
                'option_a' => '-35',
                'option_b' => '35',
                'option_c' => '0',
                'option_d' => '-12',
                'correct_option' => 'C',
                'score' => 10,
            ]);
        }

        // Pecahan - Quiz 5
        if ($quiz = $quizzes->where('title', 'Quiz: Pengertian Pecahan')->first()) {
            // Delete existing questions first
            $quiz->questions()->delete();
            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Apa yang dimaksud dengan pecahan?',
                'option_a' => 'Bilangan bulat',
                'option_b' => 'Bilangan yang dinyatakan sebagai pembagian dua bilangan',
                'option_c' => 'Bilangan desimal',
                'option_d' => 'Bilangan negatif',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Pecahan 3/4 dibaca sebagai?',
                'option_a' => 'Tiga perempat',
                'option_b' => 'Empat per tiga',
                'option_c' => 'Tiga kali empat',
                'option_d' => 'Empat dibagi tiga',
                'correct_option' => 'A',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Pada pecahan 2/5, angka 2 disebut?',
                'option_a' => 'Penyebut',
                'option_b' => 'Pembilang',
                'option_c' => 'Pembagi',
                'option_d' => 'Hasil',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Pada pecahan 2/5, angka 5 disebut?',
                'option_a' => 'Pembilang',
                'option_b' => 'Penyebut',
                'option_c' => 'Pembagi',
                'option_d' => 'Hasil',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Pecahan manakah yang lebih besar?',
                'option_a' => '1/3',
                'option_b' => '1/2',
                'option_c' => '1/4',
                'option_d' => '1/5',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Pecahan senilai dengan 1/2 adalah?',
                'option_a' => '2/4',
                'option_b' => '3/6',
                'option_c' => '4/8',
                'option_d' => 'Semua benar',
                'correct_option' => 'D',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Pecahan 5/1 sama dengan?',
                'option_a' => '0.5',
                'option_b' => '5',
                'option_c' => '1/5',
                'option_d' => '0.2',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Pecahan biasa dari 0.5 adalah?',
                'option_a' => '1/5',
                'option_b' => '1/2',
                'option_c' => '5/1',
                'option_d' => '2/1',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Manakah yang merupakan pecahan campuran?',
                'option_a' => '3/4',
                'option_b' => '1 1/2',
                'option_c' => '2/3',
                'option_d' => '5/6',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Pecahan 8/4 sama dengan?',
                'option_a' => '1/2',
                'option_b' => '2',
                'option_c' => '4/8',
                'option_d' => '0.5',
                'correct_option' => 'B',
                'score' => 10,
            ]);
        }

        // Pecahan - Quiz 6: Menyederhanakan Pecahan
        if ($quiz = $quizzes->where('title', 'Quiz: Menyederhanakan Pecahan')->first()) {
            // Delete existing questions first
            $quiz->questions()->delete();

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Bentuk sederhana dari 4/8 adalah?',
                'option_a' => '1/2',
                'option_b' => '2/4',
                'option_c' => '1/4',
                'option_d' => '4/2',
                'correct_option' => 'A',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Bentuk sederhana dari 6/9 adalah?',
                'option_a' => '1/3',
                'option_b' => '2/3',
                'option_c' => '3/2',
                'option_d' => '6/3',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Bentuk sederhana dari 12/16 adalah?',
                'option_a' => '3/4',
                'option_b' => '6/8',
                'option_c' => '1/4',
                'option_d' => '2/3',
                'correct_option' => 'A',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Bentuk sederhana dari 15/20 adalah?',
                'option_a' => '3/4',
                'option_b' => '5/10',
                'option_c' => '1/2',
                'option_d' => '15/5',
                'correct_option' => 'A',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Bentuk sederhana dari 18/24 adalah?',
                'option_a' => '2/3',
                'option_b' => '3/4',
                'option_c' => '6/8',
                'option_d' => '9/12',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Bentuk sederhana dari 10/25 adalah?',
                'option_a' => '1/5',
                'option_b' => '2/5',
                'option_c' => '5/10',
                'option_d' => '1/2',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Bentuk sederhana dari 20/30 adalah?',
                'option_a' => '1/3',
                'option_b' => '2/3',
                'option_c' => '4/6',
                'option_d' => '10/15',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Bentuk sederhana dari 14/21 adalah?',
                'option_a' => '1/3',
                'option_b' => '2/3',
                'option_c' => '7/14',
                'option_d' => '1/2',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Bentuk sederhana dari 16/24 adalah?',
                'option_a' => '1/2',
                'option_b' => '2/3',
                'option_c' => '4/6',
                'option_d' => '8/12',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Bentuk sederhana dari 9/12 adalah?',
                'option_a' => '1/2',
                'option_b' => '2/3',
                'option_c' => '3/4',
                'option_d' => '1/3',
                'correct_option' => 'C',
                'score' => 10,
            ]);
        }

        // Pecahan - Quiz 7: Operasi Pecahan
        if ($quiz = $quizzes->where('title', 'Quiz: Operasi Pecahan')->first()) {
            // Delete existing questions first
            $quiz->questions()->delete();

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 1/2 + 1/4?',
                'option_a' => '2/6',
                'option_b' => '3/4',
                'option_c' => '1/6',
                'option_d' => '2/4',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 2/3 - 1/6?',
                'option_a' => '1/3',
                'option_b' => '1/2',
                'option_c' => '1/6',
                'option_d' => '3/6',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 3/5 × 2/3?',
                'option_a' => '6/15',
                'option_b' => '2/5',
                'option_c' => '5/8',
                'option_d' => '1/5',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 1/2 ÷ 1/4?',
                'option_a' => '1/8',
                'option_b' => '1/2',
                'option_c' => '2',
                'option_d' => '4',
                'correct_option' => 'C',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 1/3 + 1/6?',
                'option_a' => '2/9',
                'option_b' => '1/2',
                'option_c' => '2/6',
                'option_d' => '1/9',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 3/4 - 1/2?',
                'option_a' => '2/2',
                'option_b' => '1/4',
                'option_c' => '2/4',
                'option_d' => '1/2',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 2/5 × 3/4?',
                'option_a' => '5/9',
                'option_b' => '6/20',
                'option_c' => '3/10',
                'option_d' => '2/4',
                'correct_option' => 'C',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 4/5 ÷ 2/3?',
                'option_a' => '8/15',
                'option_b' => '6/5',
                'option_c' => '12/10',
                'option_d' => '2/2',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 1/2 + 1/3?',
                'option_a' => '2/5',
                'option_b' => '5/6',
                'option_c' => '2/6',
                'option_d' => '1/5',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa hasil dari 5/6 - 1/3?',
                'option_a' => '4/3',
                'option_b' => '1/2',
                'option_c' => '3/6',
                'option_d' => '4/6',
                'correct_option' => 'B',
                'score' => 10,
            ]);
        }

        // Persentase - Quiz 8: Konsep Persentase
        if ($quiz = $quizzes->where('title', 'Quiz: Konsep Persentase')->first()) {
            // Delete existing questions first
            $quiz->questions()->delete();

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Apa yang dimaksud dengan persentase?',
                'option_a' => 'Bilangan bulat',
                'option_b' => 'Bilangan yang dinyatakan sebagai bagian dari 100',
                'option_c' => 'Bilangan desimal',
                'option_d' => 'Bilangan pecahan',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => '50% sama dengan?',
                'option_a' => '0.5',
                'option_b' => '1/2',
                'option_c' => 'Keduanya benar',
                'option_d' => 'Tidak ada yang benar',
                'correct_option' => 'C',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => '25% sama dengan pecahan?',
                'option_a' => '1/4',
                'option_b' => '1/2',
                'option_c' => '1/3',
                'option_d' => '2/4',
                'correct_option' => 'A',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => '75% sama dengan pecahan?',
                'option_a' => '1/4',
                'option_b' => '1/2',
                'option_c' => '3/4',
                'option_d' => '2/3',
                'correct_option' => 'C',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => '10% sama dengan desimal?',
                'option_a' => '0.1',
                'option_b' => '0.01',
                'option_c' => '1.0',
                'option_d' => '10.0',
                'correct_option' => 'A',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => '100% sama dengan?',
                'option_a' => '0.1',
                'option_b' => '1',
                'option_c' => '10',
                'option_d' => '100',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => '1/5 sama dengan berapa persen?',
                'option_a' => '10%',
                'option_b' => '20%',
                'option_c' => '25%',
                'option_d' => '50%',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => '0.25 sama dengan berapa persen?',
                'option_a' => '2.5%',
                'option_b' => '25%',
                'option_c' => '250%',
                'option_d' => '0.25%',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => '3/4 sama dengan berapa persen?',
                'option_a' => '30%',
                'option_b' => '50%',
                'option_c' => '75%',
                'option_d' => '34%',
                'correct_option' => 'C',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => '0.8 sama dengan berapa persen?',
                'option_a' => '8%',
                'option_b' => '80%',
                'option_c' => '0.8%',
                'option_d' => '800%',
                'correct_option' => 'B',
                'score' => 10,
            ]);
        }

        // Persentase - Quiz 9: Menghitung Persentase
        if ($quiz = $quizzes->where('title', 'Quiz: Menghitung Persentase')->first()) {
            // Delete existing questions first
            $quiz->questions()->delete();

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa 20% dari 100?',
                'option_a' => '10',
                'option_b' => '20',
                'option_c' => '30',
                'option_d' => '40',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa 15% dari 200?',
                'option_a' => '15',
                'option_b' => '30',
                'option_c' => '45',
                'option_d' => '60',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa 25% dari 80?',
                'option_a' => '15',
                'option_b' => '20',
                'option_c' => '25',
                'option_d' => '30',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa 10% dari 150?',
                'option_a' => '10',
                'option_b' => '15',
                'option_c' => '20',
                'option_d' => '25',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa 50% dari 60?',
                'option_a' => '25',
                'option_b' => '30',
                'option_c' => '35',
                'option_d' => '40',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa 30% dari 90?',
                'option_a' => '25',
                'option_b' => '27',
                'option_c' => '30',
                'option_d' => '33',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa 75% dari 40?',
                'option_a' => '25',
                'option_b' => '30',
                'option_c' => '35',
                'option_d' => '40',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa 5% dari 200?',
                'option_a' => '5',
                'option_b' => '10',
                'option_c' => '15',
                'option_d' => '20',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa 40% dari 50?',
                'option_a' => '15',
                'option_b' => '20',
                'option_c' => '25',
                'option_d' => '30',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Berapa 12% dari 100?',
                'option_a' => '10',
                'option_b' => '12',
                'option_c' => '15',
                'option_d' => '20',
                'correct_option' => 'B',
                'score' => 10,
            ]);
        }

        // Aljabar - Quiz 10: Variabel dan Ekspresi
        if ($quiz = $quizzes->where('title', 'Quiz: Variabel dan Ekspresi')->first()) {
            // Delete existing questions first
            $quiz->questions()->delete();

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Jika x = 3, berapa nilai 2x + 4?',
                'option_a' => '9',
                'option_b' => '10',
                'option_c' => '11',
                'option_d' => '12',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Sederhanakan 3x + 2x - x',
                'option_a' => '4x',
                'option_b' => '5x',
                'option_c' => '6x',
                'option_d' => '2x',
                'correct_option' => 'A',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Jika y = 2 dan z = 5, berapa y + 2z?',
                'option_a' => '7',
                'option_b' => '9',
                'option_c' => '12',
                'option_d' => '14',
                'correct_option' => 'C',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Jika a = 4, berapa nilai 3a - 5?',
                'option_a' => '5',
                'option_b' => '7',
                'option_c' => '9',
                'option_d' => '11',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Sederhanakan 5x - 2x + 3x',
                'option_a' => '6x',
                'option_b' => '7x',
                'option_c' => '8x',
                'option_d' => '10x',
                'correct_option' => 'A',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Jika m = 6 dan n = 3, berapa 2m + n?',
                'option_a' => '12',
                'option_b' => '15',
                'option_c' => '18',
                'option_d' => '21',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Jika p = 5, berapa nilai p² - 2p?',
                'option_a' => '10',
                'option_b' => '15',
                'option_c' => '20',
                'option_d' => '25',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Sederhanakan 4a + 3b - 2a + b',
                'option_a' => '2a + 4b',
                'option_b' => '6a + 4b',
                'option_c' => '2a + 2b',
                'option_d' => '6a + 2b',
                'correct_option' => 'A',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Jika x = 7, berapa nilai 3x - 10?',
                'option_a' => '10',
                'option_b' => '11',
                'option_c' => '12',
                'option_d' => '13',
                'correct_option' => 'B',
                'score' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Jika y = 4, berapa nilai y² + 2y?',
                'option_a' => '20',
                'option_b' => '24',
                'option_c' => '28',
                'option_d' => '32',
                'correct_option' => 'B',
                'score' => 10,
            ]);
        }

        // Remaining quizzes with generic questions (if any)
        foreach ($quizzes as $quiz) {
            // Skip if already has questions
            if ($quiz->questions()->count() > 0) {
                continue;
            }

            // Add 10 generic questions for each remaining quiz
            for ($i = 1; $i <= 10; $i++) {
                QuizQuestion::create([
                    'quiz_id' => $quiz->id,
                    'question_text' => "Soal {$i} dari " . $quiz->title,
                    'option_a' => 'Jawaban A',
                    'option_b' => 'Jawaban B',
                    'option_c' => 'Jawaban C',
                    'option_d' => 'Jawaban D',
                    'correct_option' => chr(64 + ($i % 4 ?: 4)), // A, B, C, D
                    'score' => 10,
                ]);
            }
        }
    }
}
