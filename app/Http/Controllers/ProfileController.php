<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil user
     */
    public function show()
    {
        /** @var User $user */
        $user = Auth::user();

        // Hitung statistik user
        $totalLessons = DB::table('lessons')->count();
        $completedLessons = DB::table('user_progress')
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        $totalXP = DB::table('quiz_attempts')
            ->where('user_id', $user->id)
            ->sum('xp_gained');

        $totalQuizzes = DB::table('quiz_attempts')
            ->where('user_id', $user->id)
            ->distinct('quiz_id')
            ->count('quiz_id');

        $avgScore = DB::table('quiz_attempts')
            ->where('user_id', $user->id)
            ->avg('score');

        // Ambil ranking
        $allTimeRank = DB::table('user_all_time_rankings')
            ->where('user_id', $user->id)
            ->first();

        $weeklyRank = DB::table('user_weekly_rankings')
            ->where('user_id', $user->id)
            ->first();

        $monthlyRank = DB::table('user_monthly_rankings')
            ->where('user_id', $user->id)
            ->first();

        // Ambil badges
        $badges = $user->badges()->with('badge')->latest('awarded_at')->get();

        // Ambil recent quiz attempts
        $recentAttempts = DB::table('quiz_attempts')
            ->join('quizzes', 'quiz_attempts.quiz_id', '=', 'quizzes.id')
            ->where('quiz_attempts.user_id', $user->id)
            ->select('quizzes.title', 'quiz_attempts.score', 'quiz_attempts.xp_gained', 'quiz_attempts.completed_at')
            ->latest('quiz_attempts.completed_at')
            ->limit(10)
            ->get();

        // Hitung XP untuk level berikutnya (simple: setiap level = 100 XP)
        $currentLevel = $user->level ?? 1;
        $xpForCurrentLevel = ($currentLevel - 1) * 100;
        $xpForNextLevel = $currentLevel * 100;
        $currentXP = $user->xp ?? 0;
        $xpProgress = max(0, min(100, (($currentXP - $xpForCurrentLevel) / ($xpForNextLevel - $xpForCurrentLevel)) * 100));

        // Ambil top friends/students untuk leaderboard (ambil 10 user random)
        $friendsLeaderboard = DB::table('users')
            ->where('role', 'student')
            ->where('id', '!=', $user->id)
            ->orderBy('xp', 'desc')
            ->limit(10)
            ->select('id', 'name', 'xp', 'level')
            ->get();

        return view('profile.show', [
            'user' => $user,
            'stats' => [
                'completed_lessons' => $completedLessons,
                'total_lessons' => $totalLessons,
                'total_xp' => $totalXP ?? 0,
                'total_quizzes' => $totalQuizzes,
                'avg_score' => round($avgScore ?? 0, 2),
            ],
            'rankings' => [
                'all_time' => $allTimeRank,
                'weekly' => $weeklyRank,
                'monthly' => $monthlyRank,
            ],
            'badges' => $badges,
            'recentAttempts' => $recentAttempts,
            'xpProgress' => $xpProgress,
            'currentLevel' => $currentLevel,
            'currentXP' => $currentXP,
            'nextLevelXP' => $xpForNextLevel,
            'friendsLeaderboard' => $friendsLeaderboard,
        ]);
    }

    /**
     * Tampilkan form edit profil
     */
    public function edit()
    {
        return view('profile.settings', [
            'user' => Auth::user(),
            'activeTab' => 'profile',
        ]);
    }

    /**
     * Update profil user
     */
    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update($validated);

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Tampilkan form ubah password
     */
    public function editPassword()
    {
        return view('profile.settings', [
            'user' => Auth::user(),
            'activeTab' => 'password',
        ]);
    }

    /**
     * Update password user
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        /** @var User $user */
        $user = Auth::user();

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('profile.show')->with('success', 'Password berhasil diubah!');
    }
}
