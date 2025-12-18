@extends('layouts.app')

@section('title', 'Peringkat Saya')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Peringkat Anda</h1>
        <p class="text-gray-600">Lihat posisi Anda di semua kategori waktu</p>
    </div>

    <!-- All-Time Rank Card -->
    <div class="mb-6 bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-4">
            <h2 class="text-xl font-bold">Peringkat Semua Waktu</h2>
        </div>
        <div class="p-6">
            @if($allTimeRank)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <div class="flex items-center gap-3 mb-4">
                            <div class="text-4xl">
                                @if($allTimeRank->rank == 1) 🥇
                                @elseif($allTimeRank->rank == 2) 🥈
                                @elseif($allTimeRank->rank == 3) 🥉
                                @else 🎯 @endif
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Posisi Anda</p>
                                <p class="text-3xl font-bold text-blue-600">#{{ $allTimeRank->rank }}</p>
                            </div>
                        </div>
                        <div class="space-y-2 text-sm">
                            <p class="text-gray-600">{{ auth()->user()->name }} • {{ auth()->user()->kelas }}</p>
                            <p class="text-gray-600">Level {{ auth()->user()->level ?? 1 }} • {{ auth()->user()->xp ?? 0 }} XP</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-blue-50 rounded-lg">
                            <p class="text-sm text-gray-600 mb-1">Total Skor</p>
                            <p class="text-2xl font-bold text-blue-600">{{ $allTimeRank->total_score }}</p>
                        </div>
                        <div class="p-4 bg-green-50 rounded-lg">
                            <p class="text-sm text-gray-600 mb-1">Jawaban Benar</p>
                            <p class="text-2xl font-bold text-green-600">{{ $allTimeRank->total_questions_correct }}</p>
                        </div>
                        <div class="p-4 bg-purple-50 rounded-lg">
                            <p class="text-sm text-gray-600 mb-1">Rata-rata</p>
                            <p class="text-2xl font-bold text-purple-600">{{ number_format($allTimeRank->average_score, 1) }}</p>
                        </div>
                        <div class="p-4 bg-orange-50 rounded-lg">
                            <p class="text-sm text-gray-600 mb-1">Quiz Selesai</p>
                            <p class="text-2xl font-bold text-orange-600">{{ $allTimeRank->quiz_attempts }}</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('leaderboard.all-time') }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
                        Lihat Leaderboard Lengkap →
                    </a>
                </div>
            @else
                <p class="text-gray-600 text-center py-8">Belum ada data ranking all-time</p>
            @endif
        </div>
    </div>

    <!-- Weekly Rank Card -->
    <div class="mb-6 bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-4">
            <h2 class="text-xl font-bold">Peringkat Minggu Ini</h2>
        </div>
        <div class="p-6">
            @if($weeklyRank)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <div class="flex items-center gap-3 mb-4">
                            <div class="text-4xl">
                                @if($weeklyRank->rank == 1) 🥇
                                @elseif($weeklyRank->rank == 2) 🥈
                                @elseif($weeklyRank->rank == 3) 🥉
                                @else 🎯 @endif
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Posisi Anda</p>
                                <p class="text-3xl font-bold text-green-600">#{{ $weeklyRank->rank }}</p>
                            </div>
                        </div>
                        <div class="space-y-2 text-sm">
                            <p class="text-gray-600">{{ $weeklyRank->week_start->format('d M') }} - {{ $weeklyRank->week_end->format('d M Y') }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-green-50 rounded-lg">
                            <p class="text-sm text-gray-600 mb-1">Skor</p>
                            <p class="text-2xl font-bold text-green-600">{{ $weeklyRank->total_score }}</p>
                        </div>
                        <div class="p-4 bg-blue-50 rounded-lg">
                            <p class="text-sm text-gray-600 mb-1">Jawaban Benar</p>
                            <p class="text-2xl font-bold text-blue-600">{{ $weeklyRank->questions_correct }}</p>
                        </div>
                        <div class="p-4 bg-purple-50 rounded-lg col-span-2">
                            <p class="text-sm text-gray-600 mb-1">Quiz Selesai Minggu Ini</p>
                            <p class="text-2xl font-bold text-purple-600">{{ $weeklyRank->quiz_attempts }}</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('leaderboard.weekly') }}" class="text-green-600 hover:text-green-800 font-semibold text-sm">
                        Lihat Leaderboard Minggu Ini →
                    </a>
                </div>
            @else
                <p class="text-gray-600 text-center py-8">
                    Belum ada quiz yang diselesaikan minggu ini. Mulai quiz untuk masuk ranking!
                </p>
            @endif
        </div>
    </div>

    <!-- Monthly Rank Card -->
    <div class="mb-6 bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white px-6 py-4">
            <h2 class="text-xl font-bold">Peringkat Bulan Ini</h2>
        </div>
        <div class="p-6">
            @if($monthlyRank)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <div class="flex items-center gap-3 mb-4">
                            <div class="text-4xl">
                                @if($monthlyRank->rank == 1) 🥇
                                @elseif($monthlyRank->rank == 2) 🥈
                                @elseif($monthlyRank->rank == 3) 🥉
                                @else 🎯 @endif
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Posisi Anda</p>
                                <p class="text-3xl font-bold text-orange-600">#{{ $monthlyRank->rank }}</p>
                            </div>
                        </div>
                        <div class="space-y-2 text-sm">
                            <p class="text-gray-600">{{ $monthlyRank->month_start->format('d M') }} - {{ $monthlyRank->month_end->format('d M Y') }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-orange-50 rounded-lg">
                            <p class="text-sm text-gray-600 mb-1">Skor</p>
                            <p class="text-2xl font-bold text-orange-600">{{ $monthlyRank->total_score }}</p>
                        </div>
                        <div class="p-4 bg-blue-50 rounded-lg">
                            <p class="text-sm text-gray-600 mb-1">Jawaban Benar</p>
                            <p class="text-2xl font-bold text-blue-600">{{ $monthlyRank->questions_correct }}</p>
                        </div>
                        <div class="p-4 bg-purple-50 rounded-lg col-span-2">
                            <p class="text-sm text-gray-600 mb-1">Quiz Selesai Bulan Ini</p>
                            <p class="text-2xl font-bold text-purple-600">{{ $monthlyRank->quiz_attempts }}</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('leaderboard.monthly') }}" class="text-orange-600 hover:text-orange-800 font-semibold text-sm">
                        Lihat Leaderboard Bulan Ini →
                    </a>
                </div>
            @else
                <p class="text-gray-600 text-center py-8">
                    Belum ada quiz yang diselesaikan bulan ini. Mulai quiz untuk masuk ranking!
                </p>
            @endif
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
