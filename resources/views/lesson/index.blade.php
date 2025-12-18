@extends('layouts.app')

@section('title', 'Semua Pelajaran')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10 space-y-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-wide text-blue-500">Pelajaran</p>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-50">Pelajaran</h1>
        <p class="text-gray-600 dark:text-gray-300">Pilih modul dan pelajaran untuk belajar</p>
    </div>

    @forelse($modules as $module)
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white/90 shadow-sm backdrop-blur dark:border-gray-800 dark:bg-gray-900/80">
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-5 text-white">
                <div class="flex items-start gap-4">
                    <span class="text-4xl">{{ $module->icon ?? '📚' }}</span>
                    <div class="flex-1">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-xl font-bold">{{ $module->title }}</h2>
                            <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold">
                                {{ $module->lessons_count ?? $module->lessons->count() }} Pelajaran
                            </span>
                        </div>
                        @if($module->description)
                            <p class="mt-2 text-sm text-white/90">{{ $module->description }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @forelse($module->lessons()->orderBy('order')->get() as $lesson)
                        <a href="{{ route('lessons.show', $lesson) }}" class="group h-full rounded-xl border border-gray-200 bg-white p-4 shadow-sm transition hover:-translate-y-1 hover:shadow-md dark:border-gray-800 dark:bg-gray-900">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                                    {{ $lesson->title }}
                                </h3>
                                <span class="text-lg text-gray-400 group-hover:text-blue-500">&rsaquo;</span>
                            </div>

                            @if($lesson->description)
                                <p class="mt-2 line-clamp-3 text-sm text-gray-600 dark:text-gray-300">
                                    {{ $lesson->description }}
                                </p>
                            @endif

                            <div class="mt-4 flex items-center justify-between text-sm">
                                <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1 font-semibold text-blue-700 dark:bg-blue-900/40 dark:text-blue-200">
                                    {{ $lesson->quizzes->count() }} Quiz
                                </span>
                                <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Klik untuk membuka</span>
                            </div>
                        </a>
                    @empty
                        <div class="rounded-lg border border-dashed border-gray-300 p-4 text-center text-gray-500 dark:border-gray-700 dark:text-gray-400">
                            Belum ada pelajaran
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @empty
        <div class="rounded-xl border border-dashed border-gray-300 bg-white/70 p-6 text-center text-gray-600 shadow-sm dark:border-gray-700 dark:bg-gray-900/70 dark:text-gray-300">
            Belum ada modul tersedia
        </div>
    @endforelse

    <div class="pt-2">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">
            ← Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
