<?php

namespace App\Http\Controllers;

use App\Models\UserAllTimeRanking;
use App\Models\UserWeeklyRanking;
use App\Models\UserMonthlyRanking;
use App\Services\RankingService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    protected RankingService $rankingService;

    public function __construct(RankingService $rankingService)
    {
        $this->rankingService = $rankingService;
    }

    /**
     * Display all-time leaderboard (top 10)
     */
    public function allTime()
    {
        // Get top 10 all-time rankings with user relation
        $topRankings = UserAllTimeRanking::with('user:id,name,email,kelas,level,xp')
            ->orderBy('rank')
            ->limit(10)
            ->get();

        // Get current user's rank if authenticated
        $userRank = auth()->check() ? $this->rankingService->getUserAllTimeRank(auth()->id()) : null;

        return view('leaderboard.all-time', [
            'rankings' => $topRankings,
            'userRank' => $userRank,
            'type' => 'all-time',
        ]);
    }

    /**
     * Display weekly leaderboard (top 10 current week)
     */
    public function weekly()
    {
        $weekYear = Carbon::now()->format('Y') . str_pad(Carbon::now()->weekOfYear, 2, '0', STR_PAD_LEFT);

        // Get top 10 weekly rankings
        $topRankings = UserWeeklyRanking::with('user:id,name,email,kelas,level')
            ->where('week_year', $weekYear)
            ->orderBy('rank')
            ->limit(10)
            ->get();

        // Get week period
        $weekStart = Carbon::now()->startOfWeek();
        $weekEnd = Carbon::now()->endOfWeek();

        // Get current user's rank if authenticated
        $userRank = auth()->check() ? $this->rankingService->getUserWeeklyRank(auth()->id()) : null;

        return view('leaderboard.weekly', [
            'rankings' => $topRankings,
            'userRank' => $userRank,
            'weekStart' => $weekStart,
            'weekEnd' => $weekEnd,
            'type' => 'weekly',
        ]);
    }

    /**
     * Display monthly leaderboard (top 10 current month)
     */
    public function monthly()
    {
        $monthYear = Carbon::now()->format('Ym');

        // Get top 10 monthly rankings
        $topRankings = UserMonthlyRanking::with('user:id,name,email,kelas,level')
            ->where('month_year', $monthYear)
            ->orderBy('rank')
            ->limit(10)
            ->get();

        // Get month period
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        // Get current user's rank if authenticated
        $userRank = auth()->check() ? $this->rankingService->getUserMonthlyRank(auth()->id()) : null;

        return view('leaderboard.monthly', [
            'rankings' => $topRankings,
            'userRank' => $userRank,
            'monthStart' => $monthStart,
            'monthEnd' => $monthEnd,
            'type' => 'monthly',
        ]);
    }

    /**
     * Display user's detailed rank info
     */
    public function userRank()
    {
        $userId = auth()->id();

        $allTimeRank = $this->rankingService->getUserAllTimeRank($userId);
        $weeklyRank = $this->rankingService->getUserWeeklyRank($userId);
        $monthlyRank = $this->rankingService->getUserMonthlyRank($userId);

        return view('leaderboard.user-rank', [
            'allTimeRank' => $allTimeRank,
            'weeklyRank' => $weeklyRank,
            'monthlyRank' => $monthlyRank,
        ]);
    }
}
