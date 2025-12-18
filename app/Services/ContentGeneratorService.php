<?php

namespace App\Services;

use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\Module;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ContentGeneratorService
{
    protected function getGeminiService(): GeminiService
    {
        return app(GeminiService::class);
    }

    /**
     * Generate and save a new lesson
     */
    public function generateLesson(string $topic, ?int $moduleId = null, string $level = 'dasar'): ?Lesson
    {
        try {
            DB::beginTransaction();

            // Get or use default module
            if (!$moduleId) {
                $module = Module::orderBy('order')->first();
                if (!$module) {
                    throw new \Exception('No module found. Please create a module first.');
                }
                $moduleId = $module->id;
            }

            // Get next order number
            $nextOrder = Lesson::where('module_id', $moduleId)->max('order') + 1;

            // Generate lesson content using Gemini
            $lessonData = $this->getGeminiService()->generateLesson($topic, $level);

            if (!$lessonData) {
                $error = 'Failed to generate lesson content from Gemini API. ';
                $error .= 'Please check: 1) API key is valid, 2) Internet connection, 3) API quota not exceeded.';
                throw new \Exception($error);
            }

            // Create lesson
            $lesson = Lesson::create([
                'module_id' => $moduleId,
                'title' => $lessonData['title'] ?? "Pelajaran: {$topic}",
                'description' => $lessonData['description'] ?? "Pelajaran tentang {$topic}",
                'content' => $lessonData['content'] ?? "Konten pelajaran tentang {$topic}",
                'order' => $nextOrder,
            ]);

            Log::info('Lesson generated successfully', [
                'lesson_id' => $lesson->id,
                'title' => $lesson->title,
            ]);

            DB::commit();

            return $lesson;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to generate lesson', [
                'topic' => $topic,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e; // Re-throw untuk mendapatkan error message yang lebih jelas
        }
    }

    /**
     * Generate and save a new quiz with questions
     */
    public function generateQuiz(string $topic, ?int $lessonId = null, int $questionCount = 10): ?Quiz
    {
        try {
            DB::beginTransaction();

            // Get or use latest lesson
            if (!$lessonId) {
                $lesson = Lesson::orderBy('created_at', 'desc')->first();
                if (!$lesson) {
                    throw new \Exception('No lesson found. Please create a lesson first.');
                }
                $lessonId = $lesson->id;
            }

            // Generate quiz content using Gemini
            $quizData = $this->getGeminiService()->generateQuiz($topic, $questionCount);

            if (!$quizData || !isset($quizData['questions'])) {
                $error = 'Failed to generate quiz content from Gemini API. ';
                $error .= 'Please check: 1) API key is valid, 2) Internet connection, 3) API quota not exceeded.';
                throw new \Exception($error);
            }

            // Create quiz
            $quiz = Quiz::create([
                'lesson_id' => $lessonId,
                'title' => $quizData['title'] ?? "Quiz: {$topic}",
                'description' => $quizData['description'] ?? "Quiz tentang {$topic}",
                'max_score' => $questionCount * 10, // 10 points per question
                'passing_score' => 70,
            ]);

            // Create questions
            $questions = $quizData['questions'] ?? [];
            foreach ($questions as $questionData) {
                QuizQuestion::create([
                    'quiz_id' => $quiz->id,
                    'question_text' => $questionData['question_text'] ?? '',
                    'option_a' => $questionData['option_a'] ?? '',
                    'option_b' => $questionData['option_b'] ?? '',
                    'option_c' => $questionData['option_c'] ?? '',
                    'option_d' => $questionData['option_d'] ?? '',
                    'correct_option' => strtoupper($questionData['correct_option'] ?? 'A'),
                    'score' => $questionData['score'] ?? 10,
                ]);
            }

            Log::info('Quiz generated successfully', [
                'quiz_id' => $quiz->id,
                'title' => $quiz->title,
                'questions_count' => count($questions),
            ]);

            DB::commit();

            return $quiz;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to generate quiz', [
                'topic' => $topic,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e; // Re-throw untuk mendapatkan error message yang lebih jelas
        }
    }

    /**
     * Generate weekly content (lesson + quiz)
     */
    public function generateWeeklyContent(?string $topic = null): array
    {
        $topics = [
            'Persamaan Linear Satu Variabel',
            'Sistem Persamaan Linear Dua Variabel',
            'Fungsi Kuadrat',
            'Trigonometri Dasar',
            'Statistika dan Peluang',
            'Geometri Bangun Datar',
            'Geometri Bangun Ruang',
            'Logaritma',
            'Barisan dan Deret',
            'Limit dan Turunan',
        ];

        // Use random topic if not provided
        if (!$topic) {
            $topic = $topics[array_rand($topics)];
        }

        $results = [
            'topic' => $topic,
            'lesson' => null,
            'quiz' => null,
            'success' => false,
        ];

        try {
            // Generate lesson
            try {
                $lesson = $this->generateLesson($topic);
                $results['lesson'] = $lesson;
            } catch (\Exception $e) {
                Log::error('Failed to generate lesson in weekly content', [
                    'topic' => $topic,
                    'error' => $e->getMessage(),
                ]);
                $results['lesson'] = null;
            }

            if ($results['lesson']) {
                // Generate quiz for the lesson
                try {
                    $quiz = $this->generateQuiz($topic, $results['lesson']->id, 10);
                    $results['quiz'] = $quiz;
                    $results['success'] = $quiz !== null;
                } catch (\Exception $e) {
                    Log::error('Failed to generate quiz in weekly content', [
                        'topic' => $topic,
                        'error' => $e->getMessage(),
                    ]);
                    $results['quiz'] = null;
                }
            }

            return $results;
        } catch (\Exception $e) {
            Log::error('Failed to generate weekly content', [
                'topic' => $topic,
                'error' => $e->getMessage(),
            ]);

            return $results;
        }
    }
}

