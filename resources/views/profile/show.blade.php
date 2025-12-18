@extends('layouts.app')

@section('title', 'Profil - ' . auth()->user()->name)

@section('content')
<div class="min-h-screen bg-gray-50 text-gray-900 transition-colors dark:bg-gray-900 dark:text-gray-50">
    <div class="mx-auto max-w-6xl px-4 py-6 lg:flex lg:gap-6">
        <aside class="sticky top-24 mb-6 w-full lg:mb-0 lg:w-72">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-800">
                <div class="mb-4 space-y-2 text-center">
                    <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-full text-3xl font-bold text-white shadow"
                        style="background: linear-gradient(135deg, #0d6efd 0%, #6f42c1 100%);">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h5 class="text-lg font-bold">{{ $user->name }}</h5>
                    <p class="break-all text-sm text-gray-500 dark:text-gray-300">{{ $user->email }}</p>
                </div>
                <div class="mb-4 rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 p-4 text-center text-white shadow">
                    <div class="text-3xl font-bold">{{ $currentLevel }}</div>
                    <p class="mt-1 text-xs opacity-90">LEVEL</p>
                </div>
                <div class="mb-4">
                    <div class="mb-2 flex justify-between text-xs font-semibold text-gray-500 dark:text-gray-300">
                        <span>XP: {{ number_format($currentXP) }}</span>
                        <span>{{ number_format($nextLevelXP) }}</span>
                    </div>
                    <div class="h-2 w-full rounded-full bg-gray-200 dark:bg-gray-700">
                        <div class="h-2 rounded-full bg-amber-400" style="width: {{ $xpProgress }}%"></div>
                    </div>
                    <p class="mt-2 text-center text-xs text-gray-500 dark:text-gray-300">{{ round($xpProgress) }}% to Level {{ $currentLevel + 1 }}</p>
                </div>
                <nav class="space-y-2 border-t border-gray-200 pt-3 dark:border-gray-700">
                    <a href="{{ route('profile.show') }}" class="block rounded-lg bg-blue-100 px-3 py-2 text-sm font-semibold text-blue-700 dark:bg-blue-900 dark:text-blue-100">📋 Profil</a>
                    <a href="{{ route('leaderboard.all-time') }}" class="block rounded-lg px-3 py-2 text-sm font-semibold hover:bg-gray-100 dark:hover:bg-gray-800">🏆 Leaderboard</a>
                    <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm font-semibold hover:bg-gray-100 dark:hover:bg-gray-800">⚙️ Pengaturan</a>
                </nav>
            </div>
        </aside>

        <main class="w-full space-y-6">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-800 dark:bg-gray-800">
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-300">Pelajaran</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $stats['completed_lessons'] }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-300">dari {{ $stats['total_lessons'] }}</p>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-800 dark:bg-gray-800">
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-300">Quiz</p>
                    <p class="text-2xl font-bold text-green-600">{{ $stats['total_quizzes'] }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-300">Diselesaikan</p>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-800 dark:bg-gray-800">
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-300">Total XP</p>
                    <p class="text-2xl font-bold text-amber-500">{{ number_format($stats['total_xp']) }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-300">Poin</p>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-800 dark:bg-gray-800">
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-300">Rata-rata</p>
                    <p class="text-2xl font-bold text-purple-500">{{ $stats['avg_score'] }}%</p>
                    <p class="text-sm text-gray-500 dark:text-gray-300">Score</p>
                </div>
            </div>

            <div class="grid gap-4 lg:grid-cols-2">
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-800">
                    <h5 class="mb-3 text-lg font-bold">🎖️ XP LEVEL BADGE</h5>
                    @if($badges->count() > 0)
                        <div class="space-y-3">
                            @foreach($badges->take(2) as $badge)
                                <div class="flex items-center gap-3 rounded-xl border-l-4 border-amber-400 bg-gray-50 p-3 dark:bg-gray-900">
                                    <span class="text-2xl">{{ $badge->badge->icon ?? '⭐' }}</span>
                                    <div>
                                        <p class="font-bold text-gray-900 dark:text-gray-100">{{ $badge->badge->name }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-300">{{ ucfirst($badge->badge->level ?? 'bronze') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="py-4 text-center text-sm text-gray-500 dark:text-gray-300">Belum ada badge</p>
                    @endif
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-800">
                    <h5 class="mb-3 text-lg font-bold">🏅 ACHIEVEMENTS</h5>
                    <div class="grid grid-cols-4 gap-2">
                        @for($i = 0; $i < 8; $i++)
                            @if($i < $badges->count())
                                <div class="flex aspect-square items-center justify-center rounded bg-amber-100 text-2xl dark:bg-amber-900">
                                    {{ $badges[$i]->badge->icon ?? '⭐' }}
                                </div>
                            @else
                                <div class="flex aspect-square items-center justify-center rounded bg-gray-100 text-gray-400 dark:bg-gray-800 dark:text-gray-500">
                                    🔒
                                </div>
                            @endif
                        @endfor
                    </div>
                </div>
            </div>

            <div class="grid gap-4 lg:grid-cols-2">
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-800">
                    <h5 class="mb-3 text-lg font-bold">👥 FRIENDS LEADERBOARD</h5>
                    <div class="max-h-96 space-y-2 overflow-y-auto">
                        @forelse($friendsLeaderboard as $index => $friend)
                            <div class="flex items-center gap-3 rounded-lg p-2 hover:bg-gray-50 dark:hover:bg-gray-900">
                                <div class="flex h-10 w-10 items-center justify-center rounded-full text-white font-bold"
                                    style="background: linear-gradient(135deg, #0d6efd 0%, #6f42c1 100%);">
                                    {{ strtoupper(substr($friend->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold">{{ $friend->name }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-300">Level {{ $friend->level ?? 1 }}</p>
                                </div>
                                <div class="text-right text-sm">
                                    @if($index == 0)
                                        🥇
                                    @elseif($index == 1)
                                        🥈
                                    @elseif($index == 2)
                                        🥉
                                    @else
                                        <span class="text-gray-500 dark:text-gray-400">#{{ $index + 1 }}</span>
                                    @endif
                                    <div class="font-bold text-amber-500">{{ number_format($friend->xp) }} XP</div>
                                </div>
                            </div>
                        @empty
                            <p class="py-6 text-center text-sm text-gray-500 dark:text-gray-300">Tidak ada teman di leaderboard</p>
                        @endforelse
                    </div>
                    <a href="{{ route('leaderboard.all-time') }}" class="mt-3 block text-center text-sm font-semibold text-blue-600 hover:underline dark:text-blue-400">
                        Lihat Leaderboard Lengkap →
                    </a>
                </div>

                <div class="space-y-3 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-800">
                    <h5 class="text-lg font-bold">📊 PERINGKAT SAYA</h5>
                    <div class="space-y-3 text-sm">
                        <div class="rounded-xl border-l-4 border-amber-400 bg-amber-50 p-3 dark:border-amber-500 dark:bg-amber-900/40">
                            <p class="text-xs text-gray-600 dark:text-gray-300">SEPANJANG MASA</p>
                            <p class="text-2xl font-bold text-amber-500">
                                @if($rankings['all_time'])
                                    #{{ $rankings['all_time']->rank }}
                                @else
                                    -
                                @endif
                            </p>
                            @if($rankings['all_time'])
                                <p class="text-xs text-gray-600 dark:text-gray-300">{{ number_format($rankings['all_time']->total_xp) }} XP</p>
                            @endif
                        </div>
                        <div class="rounded-xl border-l-4 border-blue-500 bg-blue-50 p-3 dark:border-blue-400 dark:bg-blue-900/40">
                            <p class="text-xs text-gray-600 dark:text-gray-300">MINGGU INI</p>
                            <p class="text-2xl font-bold text-blue-600">
                                @if($rankings['weekly'])
                                    #{{ $rankings['weekly']->rank }}
                                @else
                                    -
                                @endif
                            </p>
                            @if($rankings['weekly'])
                                <p class="text-xs text-gray-600 dark:text-gray-300">{{ number_format($rankings['weekly']->total_score) }} Poin</p>
                            @endif
                        </div>
                        <div class="rounded-xl border-l-4 border-green-500 bg-green-50 p-3 dark:border-green-400 dark:bg-green-900/40">
                            <p class="text-xs text-gray-600 dark:text-gray-300">BULAN INI</p>
                            <p class="text-2xl font-bold text-green-600">
                                @if($rankings['monthly'])
                                    #{{ $rankings['monthly']->rank }}
                                @else
                                    -
                                @endif
                            </p>
                            @if($rankings['monthly'])
                                <p class="text-xs text-gray-600 dark:text-gray-300">{{ number_format($rankings['monthly']->total_score) }} Poin</p>
                            @endif
                        </div>
                    </div>
                    <div class="space-y-2 pt-2">
                        <a href="{{ route('lessons.index') }}" class="inline-flex w-full items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">📚 Lanjutkan Belajar</a>
                        <a href="{{ route('quizzes.index') }}" class="inline-flex w-full items-center justify-center rounded-lg bg-purple-600 px-4 py-2 text-sm font-semibold text-white hover:bg-purple-700">✍️ Ambil Quiz</a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection

