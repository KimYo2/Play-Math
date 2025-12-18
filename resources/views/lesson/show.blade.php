@extends('layouts.app')

@section('title', $lesson->title)

@section('content')
<div class="max-w-5xl mx-auto py-8 px-4">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('lessons.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-full shadow-md hover:shadow-lg transition-all duration-300 hover:scale-105 font-semibold text-gray-700 dark:text-gray-200">
            <span class="text-xl">←</span>
            <span>Kembali ke Pelajaran</span>
        </a>
    </div>

    <!-- Header Card -->
    <div class="bg-gradient-to-br from-purple-500 via-pink-500 to-orange-500 rounded-3xl shadow-2xl p-8 mb-8 text-white relative overflow-hidden">
        <!-- Decorative Elements -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full -ml-24 -mb-24"></div>
        
        <div class="relative z-10">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center text-3xl animate-bounce">
                    📚
                </div>
                <div>
                    <p class="text-sm font-semibold opacity-90">{{ $lesson->module->title }}</p>
                    <h1 class="text-4xl font-bold">{{ $lesson->title }}</h1>
                </div>
            </div>
            @if($lesson->description)
                <p class="text-lg opacity-95 max-w-3xl">{{ $lesson->description }}</p>
            @endif
        </div>
    </div>

    <!-- Content Card -->
    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl p-8 mb-8 border-4 border-purple-200 dark:border-purple-700">
        <div class="flex items-center gap-3 mb-6">
            <span class="text-4xl animate-pulse">📖</span>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Materi Pelajaran</h2>
        </div>
        
        @if($lesson->content)
            <div class="prose prose-lg max-w-none text-gray-700 dark:text-gray-300 leading-relaxed">
                {!! nl2br(e($lesson->content)) !!}
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-6xl mb-4 animate-bounce">🔜</div>
                <p class="text-xl text-gray-500 dark:text-gray-400 font-semibold">Konten pelajaran akan segera tersedia</p>
                <p class="text-gray-400 dark:text-gray-500 mt-2">Nantikan update selanjutnya!</p>
            </div>
        @endif
    </div>

    <!-- Related Quizzes -->
    @if($lesson->quizzes->count() > 0)
        <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-900 rounded-3xl shadow-xl p-8 border-4 border-blue-200 dark:border-blue-700">
            <div class="flex items-center gap-3 mb-6">
                <span class="text-4xl animate-wiggle">🎮</span>
                <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Quiz untuk Pelajaran Ini</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($lesson->quizzes as $quiz)
                    <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border-4 border-transparent hover:border-blue-400 dark:hover:border-blue-600">
                        <!-- Quiz Header -->
                        <div class="bg-gradient-to-r from-blue-500 to-cyan-500 p-6 text-white">
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform duration-300">
                                        🎯
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold">{{ $quiz->title }}</h3>
                                    </div>
                                </div>
                            </div>
                            @if($quiz->description)
                                <p class="text-sm opacity-90 line-clamp-2">{{ $quiz->description }}</p>
                            @endif
                        </div>
                        
                        <!-- Quiz Info -->
                        <div class="p-6">
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div class="text-center p-3 bg-purple-50 dark:bg-purple-900/30 rounded-xl">
                                    <p class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $quiz->questions->count() }}</p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400 font-semibold">Soal</p>
                                </div>
                                <div class="text-center p-3 bg-orange-50 dark:bg-orange-900/30 rounded-xl">
                                    <p class="text-2xl font-bold text-orange-600 dark:text-orange-400">{{ $quiz->max_score }}</p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400 font-semibold">Poin</p>
                                </div>
                            </div>
                            
                            <a href="{{ route('quizzes.show', $quiz) }}" 
                               class="block w-full py-3 px-6 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-xl font-bold text-center hover:from-green-600 hover:to-emerald-600 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 active:scale-95">
                                <span class="flex items-center justify-center gap-2">
                                    <span>🚀</span>
                                    <span>Mulai Quiz</span>
                                </span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Navigation Footer -->
    <div class="mt-8 flex flex-wrap gap-4 justify-between">
        <a href="{{ route('lessons.index') }}" 
           class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-full font-bold shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
            <span>←</span>
            <span>Semua Pelajaran</span>
        </a>
        <a href="{{ route('home') }}" 
           class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-500 text-white rounded-full font-bold shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
            <span>Dashboard</span>
            <span>→</span>
        </a>
    </div>
</div>

<style>
@keyframes wiggle {
    0%, 100% { transform: rotate(0deg); }
    25% { transform: rotate(-5deg); }
    75% { transform: rotate(5deg); }
}

.animate-wiggle {
    animation: wiggle 1s ease-in-out infinite;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection
