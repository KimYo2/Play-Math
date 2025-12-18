<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\ScoreController;
use App\Http\Controllers\LeaderboardController;

// ==================== Public Routes (No Auth Required) ====================
Route::get('/', [HomeController::class, 'index'])->name('home');

// ==================== Authentication Routes (Guest Only) ====================
Route::middleware('guest')->group(function () {
    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'store'])->name('register.store');

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});
// ==================== Protected Routes (Authenticated Users Only) ====================
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile Routes (untuk user biasa)
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/password', [ProfileController::class, 'editPassword'])->name('profile.password');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // Dashboard (untuk admin only)
    Route::middleware('admin')->get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Lessons
    Route::get('/lessons', [LessonController::class, 'index'])->name('lessons.index');
    Route::get('/lessons/{lesson}', [LessonController::class, 'show'])->name('lessons.show');

    // Quizzes
    Route::get('/quizzes', [QuizController::class, 'index'])->name('quizzes.index');
    Route::get('/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/submit', [QuizController::class, 'submit'])->name('quizzes.submit');
    Route::post('/quizzes/answer/store', [QuizController::class, 'storeAnswer'])->name('quizzes.answer.store');
    Route::post('/quizzes/check-expired', [QuizController::class, 'checkExpired'])->name('quizzes.check-expired');
    Route::post('/quizzes/auto-submit', [QuizController::class, 'autoSubmit'])->name('quizzes.auto-submit');

    // Scores
    Route::get('/scores', [ScoreController::class, 'index'])->name('scores.index');
    Route::get('/leaderboard', [ScoreController::class, 'leaderboard'])->name('leaderboard');

    // Leaderboard Rankings
    Route::get('/leaderboard/all-time', [LeaderboardController::class, 'allTime'])->name('leaderboard.all-time');
    Route::get('/leaderboard/weekly', [LeaderboardController::class, 'weekly'])->name('leaderboard.weekly');
    Route::get('/leaderboard/monthly', [LeaderboardController::class, 'monthly'])->name('leaderboard.monthly');
    Route::get('/leaderboard/my-rank', [LeaderboardController::class, 'userRank'])->name('leaderboard.my-rank');
});
// ==================== Admin Routes (Auth + Admin Only) ====================
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('admin/lessons', App\Http\Controllers\Admin\LessonController::class)->names('admin.lessons');
    Route::resource('admin/quizzes', App\Http\Controllers\Admin\QuizController::class)->names('admin.quizzes');
});
