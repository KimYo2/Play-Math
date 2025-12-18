@extends('layouts.app')

@section('title', 'Dashboard Admin - Play Math')

@section('content')
<div class="min-h-screen bg-gray-50 text-gray-900 transition-colors dark:bg-gray-900 dark:text-gray-50">
    <div class="mx-auto max-w-6xl px-4 py-6 space-y-6">
        <header class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <h1 class="text-2xl font-bold">🎓 PlayMath Admin</h1>
            <div class="rounded-2xl border border-gray-200 bg-white px-4 py-3 shadow-sm dark:border-gray-800 dark:bg-gray-800">
                <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-300">Login sebagai</p>
                <p class="text-sm font-semibold">{{ Auth::user()->name }}</p>
            </div>
        </header>

        @if (session('success'))
            <div class="flex items-center justify-between rounded-xl border border-green-300 bg-green-50 px-4 py-3 text-green-800 dark:border-green-700 dark:bg-green-900/40 dark:text-green-100">
                <span>{{ session('success') }}</span>
                <button class="text-sm font-semibold" onclick="this.parentElement.remove()">×</button>
            </div>
        @endif

        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl bg-gradient-to-r from-blue-600 to-blue-500 p-4 text-white shadow">
                <p class="text-xs uppercase tracking-wide opacity-90">Total Pengguna</p>
                <p class="mt-2 text-3xl font-bold">1,234</p>
                <p class="text-xs opacity-80">Pengguna aktif platform</p>
            </div>
            <div class="rounded-2xl bg-gradient-to-r from-green-600 to-emerald-500 p-4 text-white shadow">
                <p class="text-xs uppercase tracking-wide opacity-90">Quiz Completion</p>
                <p class="mt-2 text-3xl font-bold">78%</p>
                <p class="text-xs opacity-80">Tingkat penyelesaian</p>
            </div>
            <div class="rounded-2xl bg-gradient-to-r from-purple-600 to-indigo-500 p-4 text-white shadow">
                <p class="text-xs uppercase tracking-wide opacity-90">Total Modul</p>
                <p class="mt-2 text-3xl font-bold">56</p>
                <p class="text-xs opacity-80">Modul aktif</p>
            </div>
            <div class="rounded-2xl bg-gradient-to-r from-amber-500 to-orange-500 p-4 text-white shadow">
                <p class="text-xs uppercase tracking-wide opacity-90">Total Stats</p>
                <p class="mt-2 text-3xl font-bold">9.8M</p>
                <p class="text-xs opacity-80">Data pembelajaran</p>
            </div>
        </section>

        <section class="grid gap-4 lg:grid-cols-2">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-800">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold">👥 Users</h2>
                    <span class="text-gray-500 dark:text-gray-300 text-lg">⋯</span>
                </div>
                <div class="mb-4 rounded-xl bg-gradient-to-r from-green-600 to-teal-400 p-4 text-white">
                    <p class="text-sm font-medium">New Users This Week</p>
                    <div class="mt-3 flex items-end gap-2 h-24">
                        @foreach ([40,60,35,70,50] as $h)
                            <div class="flex-1 rounded-t bg-white/30" style="height: {{ $h }}%;"></div>
                        @endforeach
                    </div>
                </div>
                <div class="flex items-end justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-300">Total Pengguna</p>
                        <p class="text-2xl font-bold">1,234</p>
                    </div>
                    <a href="{{ route('profile.show') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold hover:bg-gray-100 dark:border-gray-700 dark:hover:bg-gray-700">
                        Manage Users
                    </a>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-800 space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold">📚 Modules</h2>
                    <span class="text-gray-500 dark:text-gray-300 text-lg">⋯</span>
                </div>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500 dark:text-gray-300">Quiz Completion Rate</span>
                        <span class="font-semibold text-green-600 dark:text-green-400">78%</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500 dark:text-gray-300">Module Progress</span>
                        <span class="font-semibold text-green-600 dark:text-green-400">45/56</span>
                    </div>
                </div>
                <div class="flex gap-2 pt-2">
                    <a href="{{ route('admin.lessons.index') }}" class="flex-1 text-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold hover:bg-gray-100 dark:border-gray-700 dark:hover:bg-gray-700">View Modules</a>
                    <a href="{{ route('admin.lessons.create') }}" class="flex-1 text-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">Create Lesson</a>
                </div>
            </div>
        </section>

        <section class="grid gap-4 lg:grid-cols-3">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-800">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-base font-bold">❓ Quizzes</h2>
                    <span class="text-gray-500 dark:text-gray-300">i</span>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-300 mb-3">New Quizzes This Week</p>
                <div class="flex gap-3 text-2xl mb-4">
                    <span>📝</span><span>🏆</span><span>📊</span>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-300 mb-3">56 Total Modules</p>
                <div class="flex gap-2">
                    <a href="{{ route('admin.quizzes.index') }}" class="flex-1 text-center rounded-lg border border-gray-300 px-3 py-2 text-sm font-semibold hover:bg-gray-100 dark:border-gray-700 dark:hover:bg-gray-700">View Quiz</a>
                    <a href="{{ route('admin.quizzes.index') }}" class="flex-1 text-center rounded-lg border border-gray-300 px-3 py-2 text-sm font-semibold hover:bg-gray-100 dark:border-gray-700 dark:hover:bg-gray-700">Review Attempts</a>
                </div>
                <p class="mt-3 text-sm text-gray-500 dark:text-gray-300">Total questions in quizzes across all modules this semester.</p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-800">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-base font-bold">📊 Stats</h2>
                    <span class="text-gray-500 dark:text-gray-300">i</span>
                </div>
                <div class="mb-3 rounded-xl bg-gradient-to-r from-teal-500 to-sky-500 p-4 text-center text-white text-3xl font-bold">
                    9,876,543
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-300 mb-3">Total statistics and data points collected from all learning activities and interactions.</p>
                <button class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold hover:bg-gray-100 dark:border-gray-700 dark:hover:bg-gray-700">
                    View Details
                </button>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-800 flex flex-col">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-base font-bold">📈 Average Score</h2>
                    <span class="text-gray-500 dark:text-gray-300">⋯</span>
                </div>
                <div class="flex flex-1 flex-col items-center justify-center">
                    <div class="mb-2 text-4xl font-bold text-green-600">85%</div>
                    <div class="flex gap-2 text-green-600">
                        <span>↗</span><span>→</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid gap-3 md:grid-cols-2">
            <a href="{{ route('profile.show') }}" class="w-full text-center rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm font-semibold shadow-sm hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                Manage Users
            </a>
            <a href="{{ route('admin.quizzes.create') }}" class="w-full text-center rounded-lg bg-green-600 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-green-700">
                Create Quiz
            </a>
        </section>
    </div>
</div>
@endsection

