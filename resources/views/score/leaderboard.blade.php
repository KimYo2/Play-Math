@extends('layouts.app')

@section('title', 'Leaderboard')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">🏆 Leaderboard</h1>
        <p class="text-gray-600">Peringkat 20 terbaik berdasarkan Total Skor Quiz, XP, dan Level</p>
    </div>

    <!-- Leaderboard Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gradient-to-r from-yellow-400 to-orange-500 text-white">
                        <th class="px-6 py-4 text-left text-sm font-bold">Peringkat</th>
                        <th class="px-6 py-4 text-left text-sm font-bold">Nama</th>
                        <th class="px-6 py-4 text-center text-sm font-bold">Total Skor</th>
                        <th class="px-6 py-4 text-center text-sm font-bold">Level</th>
                        <th class="px-6 py-4 text-center text-sm font-bold">XP</th>
                        <th class="px-6 py-4 text-center text-sm font-bold">Quiz Selesai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaderboard as $index => $user)
                        <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors"
                            :class="$index < 3 ? 'bg-gray-50' : ''">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    @if($index === 0)
                                        <span class="text-2xl">🥇</span>
                                        <span class="font-bold text-lg text-yellow-600">1</span>
                                    @elseif($index === 1)
                                        <span class="text-2xl">🥈</span>
                                        <span class="font-bold text-lg text-gray-500">2</span>
                                    @elseif($index === 2)
                                        <span class="text-2xl">🥉</span>
                                        <span class="font-bold text-lg text-orange-600">3</span>
                                    @else
                                        <span class="font-bold text-gray-700">{{ $index + 1 }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $user->kelas ?? 'N/A' }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="font-bold text-lg text-purple-600">{{ number_format($user->total_score ?? 0) }}</span>
                                <p class="text-xs text-gray-500">Poin</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-full font-bold">
                                    Lv. {{ $user->level ?? 1 }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="font-bold text-lg text-green-600">{{ number_format($user->xp ?? 0) }}</span>
                                <p class="text-xs text-gray-500">XP</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="font-semibold text-gray-800">{{ $user->quiz_attempts_count ?? 0 }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-600">
                                Belum ada data leaderboard
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Back Button -->
    <div class="mt-8">
        <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
            ← Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
