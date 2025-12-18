<?php

namespace App\Http\Controllers;

use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Http\Request;

class ScoreController extends Controller
{
    /**
     * Display user's scores
     */
    public function index()
    {
        $attempts = auth()->user()->quizAttempts()
            ->with('quiz.lesson.module')
            ->orderBy('completed_at', 'desc')
            ->paginate(10);

        $stats = [
            'total_attempts' => auth()->user()->quizAttempts()->count(),
            'passed_count' => auth()->user()->quizAttempts()
                ->whereRaw('(score / max_score * 100) >= 70')
                ->count(),
            'total_score' => auth()->user()->quizAttempts()->sum('score'),
            'average_score' => auth()->user()->quizAttempts()->avg('score'),
        ];

        return view('score.index', [
            'attempts' => $attempts,
            'stats' => $stats,
        ]);
    }

    /**
     * Display leaderboard
     */
    public function leaderboard()
    {
        $leaderboard = User::withCount([
                'quizAttempts as quiz_attempts_count' => function ($query) {
                    $query->whereNotNull('completed_at');
                },
            ])
            ->withSum([
                'quizAttempts as total_score' => function ($query) {
                    $query->whereNotNull('completed_at');
                },
            ], 'score')
            ->orderByDesc('total_score')
            ->orderByDesc('xp')
            ->orderByDesc('level')
            ->limit(20)
            ->get();

        return view('score.leaderboard', [
            'leaderboard' => $leaderboard,
        ]);
    }
}
