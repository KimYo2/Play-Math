<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Show homepage
     */
    public function homepage()
    {
        return view('welcome');
    }

    /**
     * Show user dashboard with comprehensive statistics
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Get comprehensive stats
        $totalScore = $this->getTotalScore($user->id);
        $quizzesCompleted = $this->getQuizzesCompleted($user->id);
        $lessonsProgress = $this->getLessonsProgress($user->id);
        $monthlyStats = $this->getMonthlyStats($user->id);
        $recentAttempts = $this->getRecentAttempts($user->id);

        $stats = [
            'xp' => $user->xp ?? 0,
            'level' => $user->level ?? 1,
            'kelas' => $user->kelas ?? 'SD4',
            'total_score' => $totalScore,
            'quizzes_completed' => $quizzesCompleted,
            'lessons_progress' => $lessonsProgress,
            'monthly_stats' => $monthlyStats,
            'recent_attempts' => $recentAttempts,
        ];

        return view('dashboard', [
            'user' => $user,
            'stats' => $stats,
        ]);
    }

    /**
     * Get total score dari semua quiz attempts
     */
    private function getTotalScore($userId)
    {
        return DB::table('quiz_attempts')
            ->where('user_id', $userId)
            ->sum('score') ?? 0;
    }

    /**
     * Get jumlah quiz yang sudah diselesaikan
     */
    private function getQuizzesCompleted($userId)
    {
        return DB::table('quiz_attempts')
            ->where('user_id', $userId)
            ->where('completed_at', '!=', null)
            ->distinct('quiz_id')
            ->count('quiz_id');
    }

    /**
     * Get progress untuk setiap lesson
     */
    private function getLessonsProgress($userId)
    {
        $total = DB::table('lessons')->count();

        $completed = DB::table('user_progress')
            ->where('user_id', $userId)
            ->where('status', 'completed')
            ->count();

        $unlocked = DB::table('user_progress')
            ->where('user_id', $userId)
            ->where('status', 'unlocked')
            ->count();

        $locked = DB::table('user_progress')
            ->where('user_id', $userId)
            ->where('status', 'locked')
            ->count();

        $percentage = $total > 0 ? round(($completed / $total) * 100, 1) : 0;

        return [
            'total' => $total,
            'completed' => $completed,
            'unlocked' => $unlocked,
            'locked' => $locked,
            'percentage' => $percentage,
        ];
    }

    /**
     * Get statistik quiz attempts per bulan (6 bulan terakhir)
     */
    private function getMonthlyStats($userId)
    {
        $months = [];
        $scores = [];
        $attempts = [];

        // Get 6 bulan terakhir
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthName = $date->format('M Y');

            $monthData = DB::table('quiz_attempts')
                ->where('user_id', $userId)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->selectRaw('SUM(score) as total_score, COUNT(*) as attempt_count')
                ->first();

            $months[] = $monthName;
            $scores[] = $monthData->total_score ?? 0;
            $attempts[] = $monthData->attempt_count ?? 0;
        }

        return [
            'months' => $months,
            'scores' => $scores,
            'attempts' => $attempts,
        ];
    }

    /**
     * Get recent quiz attempts (5 attempts terakhir)
     */
    private function getRecentAttempts($userId)
    {
        return DB::table('quiz_attempts')
            ->join('quizzes', 'quiz_attempts.quiz_id', '=', 'quizzes.id')
            ->join('lessons', 'quizzes.lesson_id', '=', 'lessons.id')
            ->where('quiz_attempts.user_id', $userId)
            ->select(
                'quizzes.title as quiz_title',
                'lessons.title as lesson_title',
                'quiz_attempts.score',
                'quiz_attempts.max_score',
                'quiz_attempts.completed_at'
            )
            ->orderBy('quiz_attempts.completed_at', 'desc')
            ->limit(5)
            ->get();
    }
}
