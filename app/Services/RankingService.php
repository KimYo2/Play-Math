<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserAllTimeRanking;
use App\Models\UserWeeklyRanking;
use App\Models\UserMonthlyRanking;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RankingService
{
    /**
     * Update all-time rankings
     */
    public function updateAllTimeRankings(): void
    {
        // Get all users with their stats - optimized to avoid N+1 queries
        $users = User::select('users.id', 'users.name', 'users.email', 'users.xp', 'users.level')
            ->withCount([
                'quizAttempts as quiz_attempts' => function ($query) {
                    $query->whereNotNull('completed_at');
                },
                'quizAnswers as total_questions_attempted',
                'quizAnswers as total_questions_correct' => function ($query) {
                    $query->where('is_correct', true);
                },
            ])
            ->withSum([
                'quizAttempts as total_score' => function ($query) {
                    $query->whereNotNull('completed_at');
                },
            ], 'score')
            ->orderByDesc(DB::raw('COALESCE(total_score, 0)'))
            ->orderByDesc('xp')
            ->get();

        // Calculate rankings
        $rank = 1;
        foreach ($users as $user) {
            $totalScore = (int) ($user->total_score ?? 0);
            $correctAnswers = (int) ($user->total_questions_correct ?? 0);
            $totalQuestionsAttempted = (int) ($user->total_questions_attempted ?? 0);
            $quizAttempts = (int) $user->quiz_attempts;
            $averageScore = $quizAttempts > 0 ? $totalScore / $quizAttempts : 0;

            // Update or create ranking
            UserAllTimeRanking::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'rank' => $rank,
                    'total_score' => $totalScore,
                    'total_questions_correct' => $correctAnswers,
                    'total_questions_attempted' => $totalQuestionsAttempted,
                    'quiz_attempts' => $quizAttempts,
                    'total_xp' => (int) ($user->xp ?? 0),
                    'average_score' => round($averageScore, 2),
                ]
            );

            $rank++;
        }
    }

    /**
     * Update weekly rankings for current week
     */
    public function updateWeeklyRankings(): void
    {
        $now = Carbon::now();
        $weekStart = $now->clone()->startOfWeek();
        $weekEnd = $now->clone()->endOfWeek();
        $weekYear = $now->format('Y') . str_pad($now->weekOfYear, 2, '0', STR_PAD_LEFT);

        // Get all users with their weekly stats
        $users = User::select('users.id')
            ->withSum([
                'quizAttempts as total_score' => function ($query) use ($weekStart, $weekEnd) {
                    $query->whereBetween('completed_at', [$weekStart, $weekEnd]);
                },
            ], 'score')
            ->withCount([
                'quizAttempts as quiz_attempts' => function ($query) use ($weekStart, $weekEnd) {
                    $query->whereBetween('completed_at', [$weekStart, $weekEnd]);
                },
            ])
            ->with([
                'quizAnswers' => function ($query) use ($weekStart, $weekEnd) {
                    $query->where('is_correct', true)
                        ->whereBetween('created_at', [$weekStart, $weekEnd]);
                },
            ])
            ->orderByDesc(DB::raw('COALESCE(total_score, 0)'))
            ->get();

        // Calculate rankings
        $rank = 1;
        foreach ($users as $user) {
            $totalScore = (int) ($user->total_score ?? 0);
            $quizAttempts = (int) $user->quiz_attempts;

            // Only create ranking if user has attempts this week
            if ($quizAttempts > 0) {
                UserWeeklyRanking::updateOrCreate(
                    ['user_id' => $user->id, 'week_year' => $weekYear],
                    [
                        'week_start' => $weekStart,
                        'week_end' => $weekEnd,
                        'rank' => $rank,
                        'total_score' => $totalScore,
                        'questions_correct' => $user->quizAnswers->count(),
                        'quiz_attempts' => $quizAttempts,
                    ]
                );
                $rank++;
            }
        }
    }

    /**
     * Update monthly rankings for current month
     */
    public function updateMonthlyRankings(): void
    {
        $now = Carbon::now();
        $monthStart = $now->clone()->startOfMonth();
        $monthEnd = $now->clone()->endOfMonth();
        $monthYear = $now->format('Ym'); // e.g., 202401

        // Get all users with their monthly stats
        $users = User::select('users.id')
            ->withSum([
                'quizAttempts as total_score' => function ($query) use ($monthStart, $monthEnd) {
                    $query->whereBetween('completed_at', [$monthStart, $monthEnd]);
                },
            ], 'score')
            ->withCount([
                'quizAttempts as quiz_attempts' => function ($query) use ($monthStart, $monthEnd) {
                    $query->whereBetween('completed_at', [$monthStart, $monthEnd]);
                },
            ])
            ->with([
                'quizAnswers' => function ($query) use ($monthStart, $monthEnd) {
                    $query->where('is_correct', true)
                        ->whereBetween('created_at', [$monthStart, $monthEnd]);
                },
            ])
            ->orderByDesc(DB::raw('COALESCE(total_score, 0)'))
            ->get();

        // Calculate rankings
        $rank = 1;
        foreach ($users as $user) {
            $totalScore = (int) ($user->total_score ?? 0);
            $quizAttempts = (int) $user->quiz_attempts;

            // Only create ranking if user has attempts this month
            if ($quizAttempts > 0) {
                UserMonthlyRanking::updateOrCreate(
                    ['user_id' => $user->id, 'month_year' => $monthYear],
                    [
                        'month_start' => $monthStart,
                        'month_end' => $monthEnd,
                        'rank' => $rank,
                        'total_score' => $totalScore,
                        'questions_correct' => $user->quizAnswers->count(),
                        'quiz_attempts' => $quizAttempts,
                    ]
                );
                $rank++;
            }
        }
    }

    /**
     * Get user's all-time rank
     */
    public function getUserAllTimeRank(?int $userId = null): ?UserAllTimeRanking
    {
        $userId = $userId ?? auth()->id();

        return UserAllTimeRanking::where('user_id', $userId)
            ->with('user')
            ->first();
    }

    /**
     * Get user's weekly rank for current week
     */
    public function getUserWeeklyRank(?int $userId = null): ?UserWeeklyRanking
    {
        $userId = $userId ?? auth()->id();
        $weekYear = Carbon::now()->format('Y') . str_pad(Carbon::now()->weekOfYear, 2, '0', STR_PAD_LEFT);

        return UserWeeklyRanking::where('user_id', $userId)
            ->where('week_year', $weekYear)
            ->with('user')
            ->first();
    }

    /**
     * Get user's monthly rank for current month
     */
    public function getUserMonthlyRank(?int $userId = null): ?UserMonthlyRanking
    {
        $userId = $userId ?? auth()->id();
        $monthYear = Carbon::now()->format('Ym');

        return UserMonthlyRanking::where('user_id', $userId)
            ->where('month_year', $monthYear)
            ->with('user')
            ->first();
    }
}
