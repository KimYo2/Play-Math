<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    /**
     * Display list of all quizzes
     */
    public function index()
    {
        $quizzes = Quiz::with(['lesson.module', 'questions'])
            ->paginate(12);

        // Get user's attempts
        $user = auth()->user();
        $userAttempts = $user ? QuizAttempt::where('user_id', $user->id)
            ->whereNotNull('completed_at')
            ->pluck('score', 'quiz_id') : collect();

        // Get all modules for filter
        $modules = \App\Models\Module::orderBy('title')->get();

        return view('quiz.index', [
            'quizzes' => $quizzes,
            'userAttempts' => $userAttempts,
            'modules' => $modules,
        ]);
    }

    /**
     * Display the quiz
     */
    public function show(Quiz $quiz)
    {
        // Check if quiz has questions
        $questions = $quiz->questions()->get();
        if ($questions->isEmpty()) {
            return redirect()->route('quizzes.index')
                ->with('error', 'Quiz ini belum memiliki soal. Silakan hubungi administrator.');
        }

        // Get user's latest attempt or create new
        $attempt = auth()->user()->quizAttempts()
            ->where('quiz_id', $quiz->id)
            ->whereNull('completed_at')
            ->first();

        // Calculate time limit (15 minutes)
        $timeLimit = 15 * 60;

        if (!$attempt) {
            $attempt = auth()->user()->quizAttempts()->create([
                'quiz_id' => $quiz->id,
                'max_score' => $quiz->questions()->sum(DB::raw('COALESCE(score, 10)')),
                'created_at' => now(), // Ensure created_at is explicit
            ]);
        } else {
            // Check if existing attempt is expired
            $timeElapsed = now()->diffInSeconds($attempt->created_at);

            if ($timeElapsed >= $timeLimit) {
                // Auto-close expired attempt
                $attempt->update([
                    'completed_at' => now(),
                    // We don't have 'is_expired' column unless added, but let's just close it.
                    // If we want to restart, we just create a new one.
                ]);

                // Create a FRESH attempt immediately so user can play
                $attempt = auth()->user()->quizAttempts()->create([
                    'quiz_id' => $quiz->id,
                    'max_score' => $quiz->questions()->sum(DB::raw('COALESCE(score, 10)')),
                    'created_at' => now(),
                ]);
            }
        }

        $questions = $quiz->questions()
            ->with([
                'answers' => function ($query) {
                    $query->where('user_id', auth()->id());
                }
            ])
            ->get();

        $totalQuestions = $questions->count();
        $answeredQuestions = auth()->user()->quizAnswers()
            ->where('quiz_id', $quiz->id)
            ->distinct()
            ->count('question_id');

        // Recalculate time for the (potentially new) attempt
        $timeElapsed = now()->diffInSeconds($attempt->created_at);
        $timeRemaining = max(0, $timeLimit - $timeElapsed);

        // Calculate current score
        $currentScore = auth()->user()->quizAnswers()
            ->where('quiz_id', $quiz->id)
            ->sum('points_earned');

        return view('quiz.show', [
            'quiz' => $quiz,
            'attempt' => $attempt,
            'questions' => $questions,
            'totalQuestions' => $totalQuestions,
            'answeredQuestions' => $answeredQuestions,
            'timeRemaining' => $timeRemaining,
            'timeLimit' => $timeLimit,
            'currentScore' => $currentScore,
        ]);
    }

    /**
     * Store answer (auto-save)
     */
    public function storeAnswer(Request $request)
    {
        $validated = $request->validate([
            'quiz_id' => 'required|exists:quizzes,id',
            'question_id' => 'required|exists:quiz_questions,id',
            'answer' => 'required|string|max:255',
            'time_spent' => 'required|integer|min:0',
        ]);

        $userId = auth()->id();
        $question = QuizQuestion::findOrFail($validated['question_id']);

        // Verify that the question belongs to the quiz
        if ($question->quiz_id != $validated['quiz_id']) {
            return response()->json([
                'success' => false,
                'message' => 'Soal tidak sesuai dengan quiz yang dipilih.',
            ], 400);
        }

        // Normalize answers: trim whitespace and convert to uppercase
        $userAnswer = strtoupper(trim($validated['answer'] ?? ''));

        // Validate that answer is not empty after trimming
        if (empty($userAnswer)) {
            return response()->json([
                'success' => false,
                'message' => 'Jawaban tidak boleh kosong',
            ], 400);
        }

        $correctAnswer = strtoupper(trim($question->correct_option ?? ''));

        // Check if answer is correct
        $isCorrect = $userAnswer === $correctAnswer;
        $pointsEarned = $isCorrect ? ($question->score ?? 10) : 0;

        // Create or update answer
        QuizAnswer::updateOrCreate(
            [
                'user_id' => $userId,
                'quiz_id' => $validated['quiz_id'],
                'question_id' => $validated['question_id'],
            ],
            [
                'user_answer' => $userAnswer,
                'is_correct' => $isCorrect,
                'points_earned' => $pointsEarned,
                'time_spent_seconds' => $validated['time_spent'],
            ]
        );

        // Calculate total score
        $totalScore = auth()->user()->quizAnswers()
            ->where('quiz_id', $validated['quiz_id'])
            ->sum('points_earned');

        return response()->json([
            'success' => true,
            'is_correct' => $isCorrect,
            'points_earned' => $pointsEarned,
            'total_score' => $totalScore,
            'message' => $isCorrect ? 'Jawaban benar!' : 'Jawaban salah. Coba lagi!',
            'debug' => [
                'user_answer' => $userAnswer,
                'correct_answer' => $correctAnswer,
                'question_id' => $question->id,
            ],
        ]);
    }

    /**
     * Submit the quiz
     */
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'quiz_id' => 'required|exists:quizzes,id',
        ]);

        $quiz = Quiz::findOrFail($validated['quiz_id']);

        // Get the current attempt
        $attempt = auth()->user()->quizAttempts()
            ->where('quiz_id', $quiz->id)
            ->whereNull('completed_at')
            ->first();

        if (!$attempt) {
            return response()->json(['success' => false, 'message' => 'Attempt not found'], 404);
        }

        // Get all questions for this quiz to ensure we check all answers
        $allQuestions = $quiz->questions()->get();

        // Check if quiz has questions
        if ($allQuestions->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Quiz ini belum memiliki soal. Silakan hubungi administrator.',
                'debug' => [
                    'quiz_id' => $quiz->id,
                    'quiz_title' => $quiz->title,
                    'total_questions' => 0,
                ],
            ], 400);
        }

        // Get existing answers
        $existingAnswers = auth()->user()->quizAnswers()
            ->where('quiz_id', $quiz->id)
            ->get()
            ->keyBy('question_id');

        // Process all questions and ensure answers are saved
        foreach ($allQuestions as $question) {
            $existingAnswer = $existingAnswers->get($question->id);

            if ($existingAnswer) {
                // Re-validate existing answer
                $userAnswer = strtoupper(trim($existingAnswer->user_answer ?? ''));
                $correctAnswer = strtoupper(trim($question->correct_option ?? ''));
                $isCorrect = $userAnswer === $correctAnswer;
                $pointsEarned = $isCorrect ? ($question->score ?? 10) : 0;

                // Update if different
                if ($existingAnswer->is_correct !== $isCorrect || $existingAnswer->points_earned !== $pointsEarned) {
                    $existingAnswer->update([
                        'is_correct' => $isCorrect,
                        'points_earned' => $pointsEarned,
                    ]);
                }
            }
        }

        // Refresh answers after update - get all answers for this quiz
        $answers = auth()->user()->quizAnswers()
            ->where('quiz_id', $quiz->id)
            ->get();

        // If no answers found, return helpful error message
        if ($answers->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada jawaban yang ditemukan. Pastikan Anda sudah menjawab semua soal dan jawaban sudah tersimpan.',
                'debug' => [
                    'quiz_id' => $quiz->id,
                    'user_id' => auth()->id(),
                    'total_questions' => $allQuestions->count(),
                    'answered_count' => $answers->count(),
                    'hint' => 'Pastikan semua jawaban sudah tersimpan ke server sebelum submit. Coba refresh halaman dan jawab ulang.',
                ],
            ], 400);
        }

        $totalScore = $answers->sum('points_earned');
        $correctCount = $answers->where('is_correct', true)->count();
        $wrongCount = $answers->where('is_correct', false)->count();

        $durationSeconds = now()->diffInSeconds($attempt->created_at);

        // Update attempt
        $attempt->update([
            'score' => $totalScore,
            'correct_count' => $correctCount,
            'wrong_count' => $wrongCount,
            'duration_seconds' => $durationSeconds,
            'completed_at' => now(),
        ]);

        // Check if passing
        $passingScore = $quiz->passing_score ?? 70;
        $percentage = $attempt->max_score > 0 ? ($totalScore / $attempt->max_score * 100) : 0;
        $isPassing = $percentage >= $passingScore;

        // Award XP if passing
        if ($isPassing) {
            $xpEarned = $quiz->max_score ?? 100;
            auth()->user()->increment('xp', $xpEarned);

            // Calculate level up
            $this->checkLevelUp(auth()->user());
        }

        return response()->json([
            'success' => true,
            'message' => $isPassing ? 'Quiz passed!' : 'Quiz belum lulus. Coba lagi!',
            'score' => $totalScore,
            'max_score' => $attempt->max_score,
            'percentage' => round($percentage, 2),
            'correct_count' => $correctCount,
            'wrong_count' => $wrongCount,
            'is_passing' => $isPassing,
            'xp_earned' => $isPassing ? ($quiz->max_score ?? 100) : 0,
        ]);
    }

    /**
     * Auto submit when time runs out
     */
    public function autoSubmit(Request $request)
    {
        // Call submit with the quiz_id
        $request->merge(['auto_submit' => true]);
        return $this->submit($request);
    }

    /**
     * Check if timer expired
     */
    public function checkExpired(Request $request)
    {
        $validated = $request->validate([
            'quiz_id' => 'required|exists:quizzes,id',
        ]);

        $attempt = auth()->user()->quizAttempts()
            ->where('quiz_id', $validated['quiz_id'])
            ->whereNull('completed_at')
            ->first();

        if (!$attempt) {
            return response()->json(['expired' => true, 'message' => 'Quiz sudah selesai']);
        }

        $timeElapsed = now()->diffInSeconds($attempt->created_at);
        $timeLimit = 15 * 60; // Set to 15 minutes

        if ($timeElapsed >= $timeLimit) {
            return response()->json([
                'expired' => true,
                'message' => 'Waktu habis! Quiz otomatis disimpan.',
            ]);
        }

        return response()->json([
            'expired' => false,
            'time_remaining' => max(0, $timeLimit - $timeElapsed),
        ]);
    }

    /**
     * Check level up
     */
    private function checkLevelUp($user)
    {
        $xpPerLevel = 200;
        $newLevel = floor($user->xp / $xpPerLevel) + 1;

        if ($newLevel > $user->level) {
            $user->update(['level' => $newLevel]);
        }
    }
}
