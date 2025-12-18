@extends('layouts.app')

@section('title', 'Leaderboard - Minggu Ini')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10 space-y-6">
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-green-500">Leaderboard</p>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-50">🏆 Leaderboard Minggu Ini</h1>
            <p class="text-gray-600 dark:text-gray-300">{{ $weekStart->format('d M') }} - {{ $weekEnd->format('d M Y') }}</p>
        </div>
        <div class="flex items-center gap-2 rounded-full border border-gray-200 bg-white/80 px-2 py-1 text-sm shadow-sm dark:border-gray-800 dark:bg-gray-900/80">
            <a href="{{ route('leaderboard.all-time') }}"
               class="rounded-full px-4 py-2 font-semibold transition {{ request()->routeIs('leaderboard.all-time') ? 'bg-green-600 text-white shadow' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800' }}">
                Semua Waktu
            </a>
            <a href="{{ route('leaderboard.weekly') }}"
               class="rounded-full px-4 py-2 font-semibold transition {{ request()->routeIs('leaderboard.weekly') ? 'bg-green-600 text-white shadow' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800' }}">
                Minggu Ini
            </a>
            <a href="{{ route('leaderboard.monthly') }}"
               class="rounded-full px-4 py-2 font-semibold transition {{ request()->routeIs('leaderboard.monthly') ? 'bg-green-600 text-white shadow' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800' }}">
                Bulan Ini
            </a>
        </div>
    </div>

    @auth
        @if($userRank)
            <div class="flex flex-col gap-4 rounded-2xl border border-green-200 bg-green-50/70 p-6 shadow-sm dark:border-green-900/40 dark:bg-green-900/30">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-green-700 dark:text-green-200">Posisi Anda Minggu Ini</p>
                        <div class="flex items-center gap-2 text-xl font-bold text-green-900 dark:text-green-100">
                            @if($userRank->rank <= 3)
                                @if($userRank->rank == 1) 🥇 @elseif($userRank->rank == 2) 🥈 @else 🥉 @endif
                            @else
                                #{{ $userRank->rank }}
                            @endif
                            <span>{{ auth()->user()->name }}</span>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div>
                            <p class="text-xs uppercase text-green-700 dark:text-green-200">Skor Minggu Ini</p>
                            <p class="text-2xl font-bold text-green-600 dark:text-green-300">{{ $userRank->total_score }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase text-green-700 dark:text-green-200">Quiz Selesai</p>
                            <p class="text-2xl font-bold text-blue-600 dark:text-blue-300">{{ $userRank->quiz_attempts }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="flex items-center gap-3 rounded-2xl border border-amber-200 bg-amber-50/80 p-4 text-sm font-semibold text-amber-800 shadow-sm dark:border-amber-800 dark:bg-amber-900/30 dark:text-amber-100">
                📝 Anda belum mengerjakan quiz minggu ini. Mulai quiz untuk masuk ranking!
            </div>
        @endif
    @endauth

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white/90 shadow-sm dark:border-gray-800 dark:bg-gray-900/80">
        <div class="hidden md:block">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                <thead class="bg-gray-50 dark:bg-gray-800/80">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Peringkat</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Nama</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Level</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Skor Minggu Ini</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Jawaban Benar</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Quiz Selesai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($rankings as $ranking)
                        <tr class="hover:bg-gray-50/70 dark:hover:bg-gray-800/60">
                            <td class="px-4 py-3 text-sm font-semibold text-gray-900 dark:text-gray-100">
                                @if($ranking->rank == 1)
                                    🥇 <span class="text-amber-500">#1</span>
                                @elseif($ranking->rank == 2)
                                    🥈 <span class="text-gray-500">#2</span>
                                @elseif($ranking->rank == 3)
                                    🥉 <span class="text-orange-500">#3</span>
                                @else
                                    #{{ $ranking->rank }}
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $ranking->user->name }}</div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $ranking->user->kelas ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700 dark:bg-green-900/40 dark:text-green-200">Lv. {{ $ranking->user->level ?? 1 }}</span>
                            </td>
                            <td class="px-4 py-3 text-right text-sm font-bold text-green-600 dark:text-green-300">{{ $ranking->total_score }}</td>
                            <td class="px-4 py-3 text-right text-sm font-semibold text-blue-600 dark:text-blue-300">{{ $ranking->questions_correct }}</td>
                            <td class="px-4 py-3 text-right text-sm font-semibold text-purple-600 dark:text-purple-300">{{ $ranking->quiz_attempts }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-300">
                                Belum ada peserta minggu ini
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 md:hidden">
            <div class="space-y-3">
                @forelse($rankings as $ranking)
                    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">
                                    @if($ranking->rank == 1)
                                        🥇
                                    @elseif($ranking->rank == 2)
                                        🥈
                                    @elseif($ranking->rank == 3)
                                        🥉
                                    @else
                                        #{{ $ranking->rank }}
                                    @endif
                                </span>
                                <div>
                                    <p class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ $ranking->user->name }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Lv. {{ $ranking->user->level ?? 1 }}</p>
                                </div>
                            </div>
                            <span class="text-sm font-bold text-green-600 dark:text-green-300">{{ $ranking->total_score }}</span>
                        </div>
                        <div class="mt-3 grid grid-cols-2 gap-3 text-center text-xs">
                            <div>
                                <p class="text-gray-500 dark:text-gray-400">Jawaban Benar</p>
                                <p class="font-semibold text-blue-600 dark:text-blue-300">{{ $ranking->questions_correct }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500 dark:text-gray-400">Quiz</p>
                                <p class="font-semibold text-purple-600 dark:text-purple-300">{{ $ranking->quiz_attempts }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-lg border border-dashed border-gray-300 bg-white/70 p-4 text-center text-gray-600 dark:border-gray-700 dark:bg-gray-900/70 dark:text-gray-300">
                        Belum ada peserta minggu ini
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="pt-2">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">
            ← Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
