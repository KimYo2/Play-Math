<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ContentGeneratorService;
use Illuminate\Support\Facades\Log;

class GenerateWeeklyContentCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'content:generate-weekly
                            {--topic= : Topik spesifik untuk konten (opsional)}
                            {--lesson-only : Hanya generate lesson}
                            {--quiz-only : Hanya generate quiz}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate weekly lesson and quiz content using Gemini AI';

    /**
     * Execute the console command.
     */
    public function handle(ContentGeneratorService $contentGenerator)
    {
        $this->info('🚀 Starting weekly content generation...');
        $this->newLine();

        $topic = $this->option('topic');
        $lessonOnly = $this->option('lesson-only');
        $quizOnly = $this->option('quiz-only');

        try {
            if ($lessonOnly) {
                // Generate lesson only
                $this->info("📚 Generating lesson for topic: " . ($topic ?? 'random'));
                $lesson = $contentGenerator->generateLesson($topic ?? 'Matematika Dasar');

                if ($lesson) {
                    $this->info("✅ Lesson created successfully!");
                    $this->line("   Title: {$lesson->title}");
                    $this->line("   ID: {$lesson->id}");
                } else {
                    $this->error("❌ Failed to generate lesson");
                    return 1;
                }
            } elseif ($quizOnly) {
                // Generate quiz only
                $this->info("📝 Generating quiz for topic: " . ($topic ?? 'random'));
                $quiz = $contentGenerator->generateQuiz($topic ?? 'Matematika Dasar', null, 10);

                if ($quiz) {
                    $this->info("✅ Quiz created successfully!");
                    $this->line("   Title: {$quiz->title}");
                    $this->line("   ID: {$quiz->id}");
                    $this->line("   Questions: {$quiz->questions()->count()}");
                } else {
                    $this->error("❌ Failed to generate quiz");
                    return 1;
                }
            } else {
                // Generate both lesson and quiz
                $this->info("🎯 Generating weekly content (lesson + quiz)...");
                $results = $contentGenerator->generateWeeklyContent($topic);

                if ($results['success']) {
                    $this->info("✅ Weekly content generated successfully!");
                    $this->newLine();

                    if ($results['lesson']) {
                        $this->line("📚 Lesson:");
                        $this->line("   Title: {$results['lesson']->title}");
                        $this->line("   ID: {$results['lesson']->id}");
                    }

                    if ($results['quiz']) {
                        $this->line("📝 Quiz:");
                        $this->line("   Title: {$results['quiz']->title}");
                        $this->line("   ID: {$results['quiz']->id}");
                        $this->line("   Questions: {$results['quiz']->questions()->count()}");
                    }
                } else {
                    $this->error("❌ Failed to generate weekly content");
                    $this->line("   Topic: {$results['topic']}");

                    if (!$results['lesson']) {
                        $this->error("   - Lesson generation failed");
                    }
                    if (!$results['quiz']) {
                        $this->error("   - Quiz generation failed");
                    }

                    return 1;
                }
            }

            $this->newLine();
            $this->info("✨ Content generation completed!");

            return 0;
        } catch (\Exception $e) {
            $this->error("❌ Error: " . $e->getMessage());
            $this->newLine();
            $this->warn("💡 Troubleshooting:");
            $this->line("   1. Pastikan GEMINI_API_KEY sudah di-set di .env");
            $this->line("   2. Jalankan: php artisan config:clear");
            $this->line("   3. Cek koneksi internet");
            $this->line("   4. Cek quota API di Google AI Studio");
            $this->line("   5. Cek log: storage/logs/laravel.log");

            Log::error('Weekly content generation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return 1;
        }
    }
}

