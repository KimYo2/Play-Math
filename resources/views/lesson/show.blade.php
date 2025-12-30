@extends('layouts.app')

@section('title', $lesson->title)

@section('content')
<div class="relative font-sans text-white">
    <!-- Background Decoration -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-purple-600/20 rounded-full blur-[100px] -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-blue-600/20 rounded-full blur-[100px] translate-y-1/2 -translate-x-1/2"></div>
    </div>

    <div class="relative max-w-5xl mx-auto py-12 px-4">
        <!-- Back Navigation -->
        <div class="mb-8">
            <a href="{{ route('lessons.index') }}" 
               class="group inline-flex items-center gap-2 rounded-xl bg-white/5 px-4 py-2 text-sm font-bold text-white/80 border border-white/10 hover:bg-white/10 hover:text-white transition-all duration-300 backdrop-blur-md">
                <span class="group-hover:-translate-x-1 transition-transform">←</span>
                <span>Kembali ke Pelajaran</span>
            </a>
        </div>

        <!-- Header Card -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-purple-900/80 via-indigo-900/80 to-blue-900/80 p-1 border border-white/10 shadow-2xl backdrop-blur-xl mb-10">
            <!-- Inner Gradient & Content -->
            <div class="relative rounded-[20px] bg-black/20 p-8 md:p-12 overflow-hidden">
                <!-- Decorative Blobs -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-purple-500/30 rounded-full blur-[60px] -mr-16 -mt-16 animate-pulse"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-blue-500/30 rounded-full blur-[50px] -ml-12 -mb-12"></div>
                
                <div class="relative z-10">
                    <div class="flex flex-col md:flex-row items-start md:items-center gap-6 mb-6">
                        <!-- Module Icon Badge -->
                        <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-white/10 to-white/5 border border-white/20 backdrop-blur-md flex items-center justify-center text-4xl shadow-inner shrink-0">
                            📚
                        </div>
                        
                        <div>
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-xs font-bold uppercase tracking-widest border border-blue-500/30 mb-2">
                                {{ $lesson->module->title }}
                            </div>
                            <h1 class="text-4xl md:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-white via-blue-100 to-white drop-shadow-sm">
                                {{ $lesson->title }}
                            </h1>
                        </div>
                    </div>
                    
                    @if($lesson->description)
                        <div class="rounded-xl bg-white/5 border border-white/10 p-6 backdrop-blur-sm">
                            <p class="text-lg text-white/90 leading-relaxed font-medium">
                                {{ $lesson->description }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Layout Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Main Content (Left Column) -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Materi Section -->
                <div class="group rounded-3xl bg-white/5 border border-white/10 p-1 backdrop-blur-md relative overflow-hidden transition-all hover:bg-white/[0.07]">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-500/5 to-blue-500/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    
                    <div class="relative p-6 md:p-8">
                        <div class="flex items-center gap-4 mb-8 pb-6 border-b border-white/10">
                            <div class="w-12 h-12 rounded-xl bg-purple-500/20 flex items-center justify-center text-2xl border border-purple-500/30">
                                📖
                            </div>
                            <h2 class="text-2xl font-bold text-white">Materi Pelajaran</h2>
                        </div>
                        
                        @if($lesson->content)
                            <div class="prose prose-lg prose-invert max-w-none text-white/80 leading-relaxed">
                                {!! nl2br(e($lesson->content)) !!}
                            </div>
                        @else
                            <div class="text-center py-12 px-4 rounded-2xl bg-black/20 border border-white/5">
                                <div class="text-6xl mb-4 opacity-50">🔜</div>
                                <h3 class="text-xl font-bold text-white mb-2">Konten Segera Hadir</h3>
                                <p class="text-white/60">Materi pelajaran ini sedang disiapkan. Cek kembali nanti!</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar (Right Column) -->
            <div class="space-y-8">
                <!-- Quiz Section -->
                @if($lesson->quizzes->count() > 0)
                    <div class="rounded-3xl bg-gradient-to-b from-blue-900/40 to-black/40 border border-white/10 backdrop-blur-xl overflow-hidden sticky top-8">
                        <div class="p-6 border-b border-white/10 bg-white/5">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl animate-bounce">🎮</span>
                                <h2 class="text-xl font-bold text-white">Quiz Terkait</h2>
                            </div>
                            <p class="text-sm text-white/50 mt-1 pl-9">Uji pemahamanmu tentang materi ini</p>
                        </div>
                        
                        <div class="p-4 space-y-4">
                            @foreach($lesson->quizzes as $quiz)
                                <div class="group relative rounded-2xl bg-white/5 border border-white/10 p-4 transition-all duration-300 hover:bg-white/10 hover:border-blue-500/50 hover:-translate-y-1 hover:shadow-xl">
                                    <div class="flex justify-between items-start mb-3">
                                        <h3 class="font-bold text-white group-hover:text-blue-300 transition-colors">{{ $quiz->title }}</h3>
                                        @if($quiz->is_completed)
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-green-500/20 text-green-300 border border-green-500/30">
                                                Selesai
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-500/20 text-blue-300 border border-blue-500/30">
                                                Baru
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <div class="grid grid-cols-2 gap-2 mb-4">
                                        <div class="rounded-lg bg-black/20 p-2 text-center border border-white/5">
                                            <div class="text-lg font-bold text-purple-400">{{ $quiz->questions->count() }}</div>
                                            <div class="text-[10px] text-white/40 uppercase tracking-wider font-bold">Soal</div>
                                        </div>
                                        <div class="rounded-lg bg-black/20 p-2 text-center border border-white/5">
                                            <div class="text-lg font-bold text-amber-400">{{ $quiz->max_score }}</div>
                                            <div class="text-[10px] text-white/40 uppercase tracking-wider font-bold">Poin</div>
                                        </div>
                                    </div>
                                    
                                    <a href="{{ route('quizzes.show', $quiz) }}" 
                                       class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl bg-blue-600/20 text-blue-300 text-sm font-bold border border-blue-500/30 transition-all hover:bg-blue-600 hover:text-white group-hover:shadow-[0_0_15px_rgba(37,99,235,0.3)]">
                                        <span>🚀</span> Mulai Quiz
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <!-- No Quiz State -->
                    <div class="rounded-3xl bg-white/5 border border-white/10 p-6 text-center backdrop-blur-sm">
                        <div class="text-4xl mb-3 opacity-30">🎯</div>
                        <p class="text-sm text-white/60 font-medium">Belum ada quiz untuk pelajaran ini.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Footer Navigation -->
        <div class="mt-12 pt-8 border-t border-white/10 flex flex-wrap gap-4 justify-between items-center">
            <a href="{{ route('lessons.index') }}" 
               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white/5 border border-white/10 text-white font-bold hover:bg-white/10 transition-all hover:-translate-x-1">
                <span>←</span>
                <span>Daftar Pelajaran</span>
            </a>
            
            <a href="{{ route('home') }}" 
               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-600 text-white font-bold shadow-lg hover:shadow-blue-500/25 transition-all hover:-translate-y-1 hover:scale-105 active:scale-95">
                <span>Dashboard</span>
                <span>→</span>
            </a>
        </div>
    </div>
</div>
@endsection
