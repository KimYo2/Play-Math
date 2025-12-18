@extends('layouts.app')

@section('title', 'Skor Saya')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Skor Saya</h1>
        <p class="text-gray-600">Riwayat quiz dan statistik Anda</p>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <p class="text-gray-600 font-semibold mb-1">Total Usaha</p>
            <p class="text-3xl font-bold text-blue-600">{{ $stats['total_attempts'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <p class="text-gray-600 font-semibold mb-1">Lulus</p>
            <p class="text-3xl font-bold text-green-600">{{ $stats['passed_count'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <p class="text-gray-600 font-semibold mb-1">Total Skor</p>
            <p class="text-3xl font-bold text-purple-600">{{ $stats['total_score'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <p class="text-gray-600 font-semibold mb-1">Rata-rata</p>
            <p class="text-3xl font-bold text-orange-600">{{ round($stats['average_score'], 1) }}</p>
        </div>
    </div>

    <!-- Attempts Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">Riwayat Quiz</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Quiz</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Modul</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Skor</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Benar/Salah</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Waktu</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attempts as $attempt)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-6 py-3 font-medium text-gray-800">{{ $attempt->quiz->title }}</td>
                            <td class="px-6 py-3 text-gray-600">{{ $attempt->quiz->lesson?->module?->title }}</td>
                            <td class="px-6 py-3 text-center">
                                <span class="font-bold">{{ $attempt->score }}/{{ $attempt->max_score }}</span>
                                <span class="text-sm text-gray-500">({{ round($attempt->score / $attempt->max_score * 100, 1) }}%)</span>
                            </td>
                            <td class="px-6 py-3 text-center">
                                <span class="text-green-600 font-semibold">{{ $attempt->correct_count }}</span>
                                <span class="text-gray-600">/</span>
                                <span class="text-red-600 font-semibold">{{ $attempt->wrong_count }}</span>
                            </td>
                            <td class="px-6 py-3 text-center text-gray-600">
                                {{ floor($attempt->duration_seconds / 60) }}m {{ $attempt->duration_seconds % 60 }}s
                            </td>
                            <td class="px-6 py-3 text-center">
                                @php
                                    $percentage = $attempt->score / $attempt->max_score * 100;
                                    $isPassing = $percentage >= 70;
                                @endphp
                                @if($isPassing)
                                    <span class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">
                                        ✓ Lulus
                                    </span>
                                @else
                                    <span class="inline-block px-3 py-1 bg-orange-100 text-orange-700 rounded-full text-sm font-semibold">
                                        ✗ Belum
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-gray-600">{{ $attempt->completed_at?->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-600">
                                Belum ada riwayat quiz
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($attempts->hasPages())
        <div class="mt-6 flex justify-center">
            {{ $attempts->links() }}
        </div>
    @endif

    <!-- Back Button -->
    <div class="mt-8">
        <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
            ← Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
