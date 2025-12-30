@extends('layouts.app')

@section('title', 'Pelajaran - Play Math')

@section('content')
    <div class="relative font-sans selection:bg-purple-500 selection:text-white">

        <div class="mx-auto max-w-6xl px-4 py-8">
            <!-- Header -->
            <div class="mb-10 text-center md:text-left">
                <div
                    class="inline-flex items-center gap-2 mb-2 px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-xs font-bold uppercase tracking-widest border border-blue-500/30">
                    📚 Belajar
                </div>
                <h1
                    class="text-4xl md:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-white via-blue-100 to-white drop-shadow-sm mb-4">
                    Pelajaran
                </h1>
                <p class="text-lg text-white/70 max-w-2xl">
                    Pilih modul dan mulai petualangan matematikamu sekarang!
                </p>
            </div>

            @forelse($modules as $module)
                <div
                    class="mb-10 overflow-hidden rounded-[2rem] border border-white/20 bg-white/10 backdrop-blur-xl shadow-2xl relative group">
                    <!-- Glowing effect behind card -->
                    <div
                        class="absolute -top-40 -right-40 w-80 h-80 bg-blue-500/20 rounded-full blur-[80px] group-hover:bg-blue-500/30 transition-all duration-700">
                    </div>

                    <!-- Module Header -->
                    <div
                        class="relative px-6 py-6 md:px-8 border-b border-white/10 bg-gradient-to-r from-blue-600/80 to-indigo-600/80 backdrop-blur-md">
                        <div class="flex items-start md:items-center gap-6">
                            <div
                                class="flex h-20 w-20 flex-shrink-0 items-center justify-center rounded-2xl bg-white/20 shadow-inner text-5xl backdrop-blur-sm border border-white/20">
                                {{ $module->icon ?? '📘' }}
                            </div>
                            <div class="flex-1">
                                <div class="flex flex-col md:flex-row md:items-center justify-between gap-2 mb-2">
                                    <h2 class="text-2xl md:text-3xl font-black text-white tracking-tight drop-shadow-md">
                                        {{ $module->title }}
                                    </h2>
                                    <span
                                        class="self-start md:self-auto px-4 py-1.5 rounded-full bg-black/30 border border-white/10 text-sm font-bold text-white shadow-sm backdrop-blur-sm">
                                        {{ $module->lessons_count ?? $module->lessons->count() }} Pelajaran
                                    </span>
                                </div>
                                @if($module->description)
                                    <p class="text-white/80 text-sm md:text-base leading-relaxed max-w-3xl">
                                        {{ $module->description }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Lessons Grid -->
                    <div class="p-6 md:p-8 relative z-10">
                        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                            @forelse($module->lessons()->orderBy('order')->get() as $lesson)
                                <a href="{{ route('lessons.show', $lesson) }}"
                                    class="group/lesson relative flex flex-col justify-between h-full rounded-2xl border border-white/10 bg-white/5 p-5 transition-all duration-300 hover:bg-white/10 hover:border-blue-400/50 hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-900/20">

                                    <div class="mb-4">
                                        <div class="flex items-start justify-between gap-3 mb-2">
                                            <h3
                                                class="text-lg font-bold text-white group-hover/lesson:text-blue-300 transition-colors">
                                                {{ $lesson->title }}
                                            </h3>
                                            <span
                                                class="flex h-8 w-8 items-center justify-center rounded-full bg-white/5 border border-white/10 text-white/50 group-hover/lesson:bg-blue-500 group-hover/lesson:text-white group-hover/lesson:border-blue-400 transition-all">
                                                👉
                                            </span>
                                        </div>

                                        @if($lesson->description)
                                            <p class="text-sm text-white/60 line-clamp-2">
                                                {{ $lesson->description }}
                                            </p>
                                        @endif
                                    </div>

                                    <div class="mt-auto pt-4 border-t border-white/5 flex items-center justify-between">
                                        <div
                                            class="flex items-center gap-2 text-xs font-bold text-blue-300 bg-blue-500/10 px-2 py-1 rounded-lg border border-blue-500/20">
                                            <span>🎮</span>
                                            {{ $lesson->quizzes->count() }} Quiz
                                        </div>
                                        <span
                                            class="text-xs font-bold text-white/40 group-hover/lesson:text-white/80 transition-colors uppercase tracking-wider">
                                            Mulai Belajar
                                        </span>
                                    </div>
                                </a>
                            @empty
                                <div
                                    class="col-span-full py-8 text-center rounded-2xl border border-dashed border-white/20 bg-white/5">
                                    <p class="text-white/50 font-medium">Belum ada pelajaran tersedia di modul ini.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-3xl border border-dashed border-white/20 bg-white/5 p-12 text-center">
                    <div class="text-6xl mb-4 opacity-30">📭</div>
                    <h3 class="text-xl font-bold text-white mb-2">Belum Ada Modul</h3>
                    <p class="text-white/60">Modul pembelajaran belum tersedia saat ini.</p>
                </div>
            @endforelse

            <div class="mt-8">
                <a href="{{ route('dashboard') }}"
                    class="group inline-flex items-center gap-2 rounded-xl bg-white/10 px-5 py-3 text-sm font-bold text-white border border-white/20 hover:bg-white/20 hover:scale-105 transition-all duration-300 backdrop-blur-md shadow-lg">
                    <span class="group-hover:-translate-x-1 transition-transform">←</span>
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
@endsection