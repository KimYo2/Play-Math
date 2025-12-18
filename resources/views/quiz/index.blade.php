@extends('layouts.app')

@section('title', 'Daftar Quiz')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10 space-y-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-wide text-purple-500">Quiz</p>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-50">Semua Quiz</h1>
        <p class="text-gray-600 dark:text-gray-300">Pilih quiz untuk mengetes pengetahuan Anda</p>
    </div>

    <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-4">
        <select class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 shadow-sm focus:border-purple-500 focus:ring-2 focus:ring-purple-200 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
            <option>Semua Modul</option>
            <option>Bilangan Bulat</option>
            <option>Pecahan</option>
            <option>Desimal</option>
            <option>Aljabar</option>
        </select>
        <select class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 shadow-sm focus:border-purple-500 focus:ring-2 focus:ring-purple-200 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
            <option>Semua Status</option>
            <option>Belum Dikerjakan</option>
            <option>Sudah Dikerjakan</option>
            <option>Lulus</option>
        </select>
    </div>

    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @forelse($quizzes as $quiz)
            <div class="group flex h-full flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white/90 shadow-sm transition hover:-translate-y-1 hover:shadow-lg dark:border-gray-800 dark:bg-gray-900/80">
                <div class="relative bg-gradient-to-r from-blue-600 to-purple-600 px-5 py-6 text-white">
                    @if($userAttempts->has($quiz->id))
                        <span class="absolute right-4 top-4 rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">✓ Selesai</span>
                    @else
                        <span class="absolute right-4 top-4 rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">Baru</span>
                    @endif
                    <div>
                        <p class="text-xs uppercase text-white/80">Quiz</p>
                        <p class="text-xl font-bold">{{ $quiz->title }}</p>
                    </div>
                </div>

                <div class="flex flex-1 flex-col gap-3 p-5">
                    @if($quiz->lesson?->module)
                        <p class="text-sm text-gray-600 dark:text-gray-300">📚 {{ $quiz->lesson->module->title }}</p>
                    @endif
                    @if($quiz->description)
                        <p class="text-sm text-gray-600 dark:text-gray-300 line-clamp-3">{{ $quiz->description }}</p>
                    @endif

                    <div class="grid grid-cols-3 gap-2 text-center text-sm">
                        <div class="rounded-xl border border-gray-200 px-3 py-2 dark:border-gray-800">
                            <p class="text-[11px] uppercase tracking-wide text-gray-500">Soal</p>
                            <p class="text-lg font-bold text-blue-600 dark:text-blue-300">{{ $quiz->questions->count() }}</p>
                        </div>
                        <div class="rounded-xl border border-gray-200 px-3 py-2 dark:border-gray-800">
                            <p class="text-[11px] uppercase tracking-wide text-gray-500">Waktu</p>
                            <p class="text-lg font-bold text-green-600 dark:text-green-300">15</p>
                            <p class="text-[11px] text-gray-500">menit</p>
                        </div>
                        <div class="rounded-xl border border-gray-200 px-3 py-2 dark:border-gray-800">
                            <p class="text-[11px] uppercase tracking-wide text-gray-500">Poin</p>
                            <p class="text-lg font-bold text-purple-600 dark:text-purple-300">{{ $quiz->max_score ?? 100 }}</p>
                        </div>
                    </div>

                    <div class="rounded-xl border border-dashed border-amber-200 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-800 dark:border-amber-800 dark:bg-amber-900/30 dark:text-amber-200">
                        Nilai Lulus: {{ $quiz->passing_score ?? 70 }}%
                    </div>

                    @if($userAttempts->has($quiz->id))
                        <div class="rounded-xl bg-green-50 px-4 py-3 text-sm font-semibold text-green-800 dark:bg-green-900/30 dark:text-green-200">
                            Skor Terakhir: {{ $userAttempts[$quiz->id] }} / {{ $quiz->max_score ?? 100 }}
                        </div>
                    @endif

                    <a href="{{ route('quizzes.show', $quiz) }}"
                       class="mt-auto inline-flex items-center justify-center rounded-xl bg-purple-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-300 dark:focus:ring-purple-800">
                        @if($userAttempts->has($quiz->id))
                            Ulangi Quiz
                        @else
                            Mulai Quiz
                        @endif
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-xl border border-dashed border-gray-300 bg-white/70 p-6 text-center text-gray-600 shadow-sm dark:border-gray-700 dark:bg-gray-900/70 dark:text-gray-300">
                Belum ada quiz tersedia
            </div>
        @endforelse
    </div>

    @if($quizzes->hasPages())
        <div class="flex justify-center">
            {{ $quizzes->links() }}
        </div>
    @endif

    <div class="pt-2">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">
            ← Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
