@extends('layouts.app')

@section('title', 'Profil - ' . auth()->user()->name)

@section('content')
<div class="relative font-sans text-white">
    <!-- Background Decoration -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden">
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-purple-600/20 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-blue-600/20 rounded-full blur-[100px] translate-y-1/2 -translate-x-1/2"></div>
        <div class="absolute top-1/2 left-1/4 w-[300px] h-[300px] bg-pink-600/10 rounded-full blur-[80px]"></div>
    </div>

    <!-- Main Content Wrapper -->
    <div class="relative max-w-7xl mx-auto px-4 py-8 lg:flex lg:gap-8">
        
        <!-- Sidebar Profile -->
        <aside class="sticky top-24 mb-8 w-full lg:mb-0 lg:w-80 flex-shrink-0 z-10">
            <div class="rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl p-6 relative overflow-hidden group hover:border-white/20 transition-all duration-300">
                <!-- Profile Header -->
                <div class="mb-6 text-center relative z-10">
                    <div class="relative mx-auto mb-4 w-32 h-32 group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 animate-spin-slow blur-md opacity-75"></div>
                        <div class="relative flex h-full w-full items-center justify-center rounded-full border-4 border-white/10 bg-black/80 text-5xl font-bold text-white shadow-xl overflow-hidden backdrop-blur-sm">
                            @if(auth()->user()->avatar)
                                <img src="{{ auth()->user()->avatar }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                            @else
                                <span class="bg-gradient-to-br from-blue-400 to-purple-500 bg-clip-text text-transparent">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </span>
                            @endif
                        </div>
                        <div class="absolute bottom-1 right-1 h-7 w-7 rounded-full border-4 border-black bg-green-500 shadow-lg animate-pulse"></div>
                    </div>
                    
                    <h5 class="text-2xl font-black text-white mb-1 tracking-tight drop-shadow-md">{{ $user->name }}</h5>
                    <p class="text-sm font-medium text-white/50">{{ $user->email }}</p>
                </div>

                <!-- Level Card -->
                <div class="mb-6 relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 to-purple-700 p-5 text-center text-white shadow-lg shadow-purple-900/40 transform transition-transform hover:scale-[1.02]">
                    <div class="absolute top-0 right-0 -mr-4 -mt-4 h-24 w-24 rounded-full bg-white/10 blur-xl"></div>
                    <div class="absolute bottom-0 left-0 -ml-4 -mb-4 h-20 w-20 rounded-full bg-black/20 blur-lg"></div>
                    <div class="relative z-10">
                        <div class="text-6xl font-black tracking-tighter drop-shadow-md mb-1">{{ $currentLevel }}</div>
                        <p class="text-[10px] font-bold uppercase tracking-widest opacity-80">Current Level</p>
                    </div>
                </div>

                <!-- XP Progress -->
                <div class="mb-8 p-4 rounded-2xl bg-white/5 border border-white/5">
                    <div class="mb-2 flex justify-between items-end text-xs font-bold uppercase tracking-wider text-white/60">
                        <span>XP Progress</span>
                        <span class="text-purple-300">{{ number_format($currentXP) }} / {{ number_format($nextLevelXP) }}</span>
                    </div>
                    <div class="h-4 w-full rounded-full bg-black/30 backdrop-blur-sm border border-white/5 overflow-hidden p-[2px]">
                        <div class="h-full rounded-full bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500 shadow-[0_0_10px_rgba(168,85,247,0.5)] relative overflow-hidden transition-all duration-1000 ease-out" 
                             style="width: {{ $xpProgress }}%">
                            <div class="absolute inset-0 bg-white/20 w-full h-full animate-[shimmer_2s_infinite]"></div>
                        </div>
                    </div>
                    <p class="mt-3 text-center text-xs font-bold text-white/40">
                        <span class="text-white">{{ round($xpProgress) }}%</span> to Level {{ $currentLevel + 1 }}
                    </p>
                </div>

                <!-- Navigation -->
                <nav class="space-y-2">
                    <a href="{{ route('profile.show') }}" 
                       class="flex items-center gap-3 rounded-xl bg-gradient-to-r from-blue-600/20 to-blue-400/10 px-4 py-3 text-sm font-bold text-blue-300 border border-blue-500/30">
                        <span class="text-lg">👤</span>
                        Profil
                    </a>
                    <a href="{{ route('leaderboard.all-time') }}" 
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-bold text-white/60 hover:bg-white/10 hover:text-white transition-all duration-200 group">
                        <span class="text-lg group-hover:scale-110 transition-transform">🏆</span>
                        Leaderboard
                    </a>
                    <a href="{{ route('profile.edit') }}" 
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-bold text-white/60 hover:bg-white/10 hover:text-white transition-all duration-200 group">
                        <span class="text-lg group-hover:scale-110 transition-transform">⚙️</span>
                        Pengaturan
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" 
                                class="w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-bold text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-all duration-200 group text-left">
                            <span class="text-lg group-hover:scale-110 transition-transform">🚪</span>
                            Keluar
                        </button>
                    </form>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="w-full space-y-8">
            
            <!-- Quick Stats Grid -->
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Lessons Card -->
                <div class="group relative overflow-hidden rounded-2xl border border-white/10 bg-white/5 p-5 backdrop-blur-md transition-all hover:bg-white/10 hover:border-blue-500/50 hover:shadow-[0_0_30px_rgba(59,130,246,0.2)]">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-2.5 rounded-xl bg-blue-500/20 text-blue-300 text-xl group-hover:scale-110 transition-transform shadow-inner shadow-blue-500/20">
                            📚
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-blue-300 bg-blue-500/10 px-2 py-0.5 rounded-full border border-blue-500/20">Learn</span>
                    </div>
                    <p class="text-3xl font-black text-white mb-1 drop-shadow-sm">{{ $stats['completed_lessons'] }}</p>
                    <p class="text-xs font-bold text-white/40">Limitless Learning</p>
                </div>

                <!-- Quiz Card -->
                <div class="group relative overflow-hidden rounded-2xl border border-white/10 bg-white/5 p-5 backdrop-blur-md transition-all hover:bg-white/10 hover:border-green-500/50 hover:shadow-[0_0_30px_rgba(34,197,94,0.2)]">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-2.5 rounded-xl bg-green-500/20 text-green-300 text-xl group-hover:scale-110 transition-transform shadow-inner shadow-green-500/20">
                            🎯
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-green-300 bg-green-500/10 px-2 py-0.5 rounded-full border border-green-500/20">Quiz</span>
                    </div>
                    <p class="text-3xl font-black text-white mb-1 drop-shadow-sm">{{ $stats['total_quizzes'] }}</p>
                    <p class="text-xs font-bold text-white/40">Challenges Completed</p>
                </div>

                <!-- XP Card -->
                <div class="group relative overflow-hidden rounded-2xl border border-white/10 bg-white/5 p-5 backdrop-blur-md transition-all hover:bg-white/10 hover:border-amber-500/50 hover:shadow-[0_0_30px_rgba(245,158,11,0.2)]">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-2.5 rounded-xl bg-amber-500/20 text-amber-300 text-xl group-hover:scale-110 transition-transform shadow-inner shadow-amber-500/20">
                            ⚡
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-amber-300 bg-amber-500/10 px-2 py-0.5 rounded-full border border-amber-500/20">XP</span>
                    </div>
                    <p class="text-3xl font-black text-white mb-1 drop-shadow-sm">{{ number_format($stats['total_xp']) }}</p>
                    <p class="text-xs font-bold text-white/40">Total Points</p>
                </div>

                <!-- Score Card -->
                <div class="group relative overflow-hidden rounded-2xl border border-white/10 bg-white/5 p-5 backdrop-blur-md transition-all hover:bg-white/10 hover:border-purple-500/50 hover:shadow-[0_0_30px_rgba(168,85,247,0.2)]">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-2.5 rounded-xl bg-purple-500/20 text-purple-300 text-xl group-hover:scale-110 transition-transform shadow-inner shadow-purple-500/20">
                            ⭐
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-purple-300 bg-purple-500/10 px-2 py-0.5 rounded-full border border-purple-500/20">Avg</span>
                    </div>
                    <p class="text-3xl font-black text-white mb-1 drop-shadow-sm">{{ $stats['avg_score'] }}%</p>
                    <p class="text-xs font-bold text-white/40">Average Score</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <!-- Badges Section -->
                <div class="rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl p-6 relative overflow-hidden">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="p-2 rounded-xl bg-amber-500/20 text-amber-400 text-xl">
                            🎖️
                        </div>
                        <h5 class="text-lg font-bold text-white tracking-wide">LATEST BADGES</h5>
                    </div>

                    @if($badges->count() > 0)
                        <div class="space-y-4">
                            @foreach($badges->take(2) as $badge)
                                <div class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/5 p-4 hover:bg-white/10 transition-colors group">
                                    <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 text-3xl shadow-lg shadow-orange-500/20 group-hover:scale-110 transition-transform">
                                        {{ $badge->badge->icon ?? '⭐' }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-white text-lg">{{ $badge->badge->name }}</p>
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-white/10 text-white/60 border border-white/5">
                                                {{ ucfirst($badge->badge->level ?? 'bronze') }}
                                            </span>
                                            <span class="text-xs text-white/40">{{ $badge->awarded_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="py-8 text-center rounded-2xl border border-dashed border-white/10 bg-white/5">
                            <div class="text-4xl mb-3 opacity-30">🔒</div>
                            <p class="text-sm font-bold text-white/40">Belum ada badge yang diperoleh.</p>
                            <p class="text-xs text-white/30 mt-1">Selesaikan quiz untuk membuka badge!</p>
                        </div>
                    @endif
                </div>

                <!-- Achievements Grid -->
                <div class="rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl p-6 relative overflow-hidden">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="p-2 rounded-xl bg-pink-500/20 text-pink-400 text-xl">
                            🏅
                        </div>
                        <h5 class="text-lg font-bold text-white tracking-wide">ACHIEVEMENTS</h5>
                    </div>

                    <div class="grid grid-cols-4 gap-3">
                        @for($i = 0; $i < 8; $i++)
                            @if($i < $badges->count())
                                <div class="aspect-square flex items-center justify-center rounded-xl bg-gradient-to-br from-amber-500/20 to-orange-500/20 border border-amber-500/30 text-3xl hover:scale-105 transition-transform cursor-help shadow-lg shadow-orange-500/10" title="{{ $badges[$i]->badge->name }}">
                                    {{ $badges[$i]->badge->icon ?? '⭐' }}
                                </div>
                            @else
                                <div class="aspect-square flex flex-col items-center justify-center rounded-xl bg-white/5 border border-white/5 text-white/20 group hover:bg-white/10 transition-colors">
                                    <span class="text-xl mb-1 opacity-50 group-hover:opacity-100 transition-opacity">🔒</span>
                                </div>
                            @endif
                        @endfor
                    </div>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <!-- Leaderboard Section -->
                <div class="rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl p-6 relative overflow-hidden">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="p-2 rounded-xl bg-indigo-500/20 text-indigo-400 text-xl">
                                👥
                            </div>
                            <h5 class="text-lg font-bold text-white tracking-wide">TOP FRIENDS</h5>
                        </div>
                        <a href="{{ route('leaderboard.all-time') }}" class="text-xs font-bold text-indigo-300 hover:text-white transition-colors uppercase tracking-wider">View All</a>
                    </div>
                    
                    <div class="space-y-3 max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                        @forelse($friendsLeaderboard as $index => $friend)
                            <div class="flex items-center gap-4 rounded-xl p-3 bg-white/5 border border-white/5 hover:bg-white/10 hover:border-white/20 transition-all hover:-translate-y-0.5 hover:shadow-lg group">
                                <div class="flex-shrink-0 w-8 text-center group-hover:scale-110 transition-transform">
                                    @if($index == 0)
                                        <span class="text-2xl drop-shadow-md filter saturate-150">🥇</span>
                                    @elseif($index == 1)
                                        <span class="text-2xl drop-shadow-md filter saturate-150">🥈</span>
                                    @elseif($index == 2)
                                        <span class="text-2xl drop-shadow-md filter saturate-150">🥉</span>
                                    @else
                                        <span class="text-sm font-black text-white/30">#{{ $index + 1 }}</span>
                                    @endif
                                </div>
                                
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 text-white font-bold text-sm shadow-md ring-2 ring-white/10">
                                    {{ strtoupper(substr($friend->name, 0, 1)) }}
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <p class="truncate text-sm font-bold text-white">{{ $friend->name }}</p>
                                    <p class="text-[10px] text-white/50 font-bold uppercase tracking-wider">Level {{ $friend->level ?? 1 }}</p>
                                </div>
                                
                                <div class="text-right">
                                    <div class="font-black text-amber-400 text-sm drop-shadow-sm">{{ number_format($friend->xp) }} XP</div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-12 px-4 rounded-2xl bg-black/20">
                                <p class="text-sm font-bold text-white/40">Belum ada teman di leaderboard.</p>
                                <p class="text-xs text-white/30 mt-1">Ajak temanmu bermain!</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- My Rank & Actions -->
                <div class="flex flex-col gap-6">
                    <div class="rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl p-6 shadow-xl flex-1 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-teal-500/10 rounded-full blur-2xl"></div>
                        
                        <div class="flex items-center gap-3 mb-6 relative z-10">
                            <div class="p-2 rounded-xl bg-teal-500/20 text-teal-400 text-xl">
                                📊
                            </div>
                            <h5 class="text-lg font-bold text-white tracking-wide">MY RANKING</h5>
                        </div>

                        <div class="space-y-4 relative z-10">
                            <!-- All Time -->
                            <div class="group flex items-center justify-between p-4 rounded-2xl bg-gradient-to-r from-amber-500/10 to-transparent border border-amber-500/10 hover:border-amber-500/30 transition-all hover:bg-amber-500/5">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-amber-500/80 mb-1">Sepanjang Masa</p>
                                    <div class="flex items-baseline gap-2">
                                        <span class="text-3xl font-black text-amber-400 drop-shadow-sm">
                                            @if($rankings['all_time'])
                                                #{{ $rankings['all_time']->rank }}
                                            @else
                                                -
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                @if($rankings['all_time'])
                                    <div class="text-right">
                                        <p class="text-sm font-bold text-white">{{ number_format($rankings['all_time']->total_xp) }}</p>
                                        <p class="text-[10px] font-bold text-amber-500/60 uppercase">Total XP</p>
                                    </div>
                                @endif
                            </div>

                            <!-- Weekly -->
                            <div class="group flex items-center justify-between p-4 rounded-2xl bg-gradient-to-r from-blue-500/10 to-transparent border border-blue-500/10 hover:border-blue-500/30 transition-all hover:bg-blue-500/5">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-blue-400/80 mb-1">Minggu Ini</p>
                                    <div class="flex items-baseline gap-2">
                                        <span class="text-3xl font-black text-blue-400 drop-shadow-sm">
                                            @if($rankings['weekly'])
                                                #{{ $rankings['weekly']->rank }}
                                            @else
                                                -
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                @if($rankings['weekly'])
                                    <div class="text-right">
                                        <p class="text-sm font-bold text-white">{{ number_format($rankings['weekly']->total_score) }}</p>
                                        <p class="text-[10px] font-bold text-blue-400/60 uppercase">Score</p>
                                    </div>
                                @endif
                            </div>

                            <!-- Monthly -->
                            <div class="group flex items-center justify-between p-4 rounded-2xl bg-gradient-to-r from-emerald-500/10 to-transparent border border-emerald-500/10 hover:border-emerald-500/30 transition-all hover:bg-emerald-500/5">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-400/80 mb-1">Bulan Ini</p>
                                    <div class="flex items-baseline gap-2">
                                        <span class="text-3xl font-black text-emerald-400 drop-shadow-sm">
                                            @if($rankings['monthly'])
                                                #{{ $rankings['monthly']->rank }}
                                            @else
                                                -
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                @if($rankings['monthly'])
                                    <div class="text-right">
                                        <p class="text-sm font-bold text-white">{{ number_format($rankings['monthly']->total_score) }}</p>
                                        <p class="text-[10px] font-bold text-emerald-400/60 uppercase">Score</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="grid grid-cols-2 gap-4">
                        <a href="{{ route('lessons.index') }}" 
                           class="relative flex items-center justify-center gap-2 overflow-hidden rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-600 p-4 font-bold text-white hover:from-blue-500 hover:to-indigo-500 hover:shadow-[0_0_20px_rgba(37,99,235,0.4)] hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 shadow-lg">
                             <span class="relative z-10 flex items-center gap-2">
                                <span>📚</span> Belajar
                            </span>
                            <div class="absolute inset-0 bg-white/20 translate-y-full hover:translate-y-0 transition-transform duration-300"></div>
                        </a>
                        <a href="{{ route('quizzes.index') }}" 
                           class="relative flex items-center justify-center gap-2 overflow-hidden rounded-2xl bg-gradient-to-br from-purple-600 to-pink-600 p-4 font-bold text-white hover:from-purple-500 hover:to-pink-500 hover:shadow-[0_0_20px_rgba(219,39,119,0.4)] hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 shadow-lg">
                            <span class="relative z-10 flex items-center gap-2">
                                <span>⚡</span> Quiz
                            </span>
                            <div class="absolute inset-0 bg-white/20 translate-y-full hover:translate-y-0 transition-transform duration-300"></div>
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<style>
    @keyframes spin-slow {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .animate-spin-slow {
        animation: spin-slow 8s linear infinite;
    }
    
    /* Custom Scrollbar for Leaderboard */
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.3);
    }
</style>
@endsection