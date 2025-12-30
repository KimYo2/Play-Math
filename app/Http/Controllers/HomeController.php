<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\User;
use App\Models\UserProgress;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman beranda/home
     */
    public function index()
    {
        $data = [];

        if (auth()->check()) {
            $user = auth()->user();

            // Hitung statistik user
            $modules = Module::with('lessons')->get();
            $moduleCount = Module::count();
            $totalLessons = DB::table('lessons')->count();
            $completedLessons = UserProgress::where('user_id', $user->id)
                ->where('status', 'completed')
                ->count();

            $totalQuizzes = DB::table('quizzes')->count();
            $attemptedQuizzes = DB::table('quiz_attempts')
                ->where('user_id', $user->id)
                ->distinct('quiz_id')
                ->count('quiz_id');

            // Ambil badge user
            $badges = $user->badges()->with('badge')->get();

            // Ambil recent activity
            $recentLessons = UserProgress::where('user_id', $user->id)
                ->with('lesson')
                ->latest('updated_at')
                ->limit(5)
                ->get();

            $data = [
                'user' => $user,
                'modules' => $modules,
                'stats' => [
                    'modules' => $moduleCount,
                    'lessons' => $totalLessons,
                    'quizzes' => $totalQuizzes,
                    'users' => User::count(),
                    'total_lessons' => $totalLessons,
                    'completed_lessons' => $completedLessons,
                    'total_quizzes' => $totalQuizzes,
                    'attempted_quizzes' => $attemptedQuizzes,
                ],
                'badges' => $badges,
                'recentLessons' => $recentLessons,
            ];
        } else {
            // Data untuk guest user
            $moduleCount = Module::count();
            $lessonCount = DB::table('lessons')->count();
            $quizCount = DB::table('quizzes')->count();
            $userCount = User::count();

            $data = [
                'stats' => [
                    'modules' => $moduleCount,
                    'lessons' => $lessonCount,
                    'quizzes' => $quizCount,
                    'users' => $userCount,
                ]
            ];
        }

        return view('home.index', $data);
    }
}
