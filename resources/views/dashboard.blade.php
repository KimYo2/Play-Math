@extends('layouts.app')

@section('title', 'Dashboard Admin - Play Math')

@section('content')
    <div class="font-sans text-white">
        <!-- Background Decoration -->
        <div class="fixed inset-0 pointer-events-none overflow-hidden">
            <div
                class="absolute top-0 right-0 w-[500px] h-[500px] bg-purple-600/20 rounded-full blur-[100px] -translate-y-1/2 translate-x-1/2">
            </div>
            <div
                class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-blue-600/20 rounded-full blur-[100px] translate-y-1/2 -translate-x-1/2">
            </div>
        </div>

        <div class="relative mx-auto max-w-7xl px-4 py-8 space-y-8">
            <!-- Header -->
            <header
                class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 rounded-3xl bg-white/5 border border-white/10 p-6 backdrop-blur-xl">
                <div class="flex items-center gap-4">
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-purple-500 to-pink-500 text-2xl shadow-lg">
                        🎓
                    </div>
                    <div>
                        <h1
                            class="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-r from-white via-purple-100 to-white">
                            PlayMath Admin
                        </h1>
                        <p class="text-sm text-white/60">Selamat datang kembali, admin!</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 rounded-2xl bg-black/20 border border-white/5 px-4 py-2">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-500/20 text-blue-300">
                        👤
                    </div>
                    <div>
                        <p class="text-[10px] uppercase tracking-wider text-white/40 font-bold">Login sebagai</p>
                        <p class="text-sm font-bold text-white">{{ Auth::user()->name }}</p>
                    </div>
                </div>
            </header>

            @if (session('success'))
                <div
                    class="flex items-center justify-between rounded-xl border border-green-500/30 bg-green-500/10 px-6 py-4 text-green-300 backdrop-blur-md shadow-[0_0_20px_rgba(34,197,94,0.2)]">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">✅</span>
                        <span class="font-bold">{{ session('success') }}</span>
                    </div>
                    <button class="text-white/50 hover:text-white transition-colors"
                        onclick="this.parentElement.remove()">✕</button>
                </div>
            @endif

            <!-- Key Stats Grid -->
            <section class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div
                    class="group relative overflow-hidden rounded-[2rem] bg-white/5 border border-white/10 p-6 hover:bg-white/10 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl">
                    <div
                        class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-blue-500/20 blur-xl group-hover:bg-blue-500/30 transition-colors">
                    </div>
                    <div class="relative z-10">
                        <p class="text-xs font-bold uppercase tracking-wider text-blue-300 mb-2">Total Pengguna</p>
                        <p class="text-4xl font-black text-white mb-1">1,234</p>
                        <p class="text-xs text-white/50">Pengguna aktif platform</p>
                    </div>
                </div>

                <div
                    class="group relative overflow-hidden rounded-[2rem] bg-white/5 border border-white/10 p-6 hover:bg-white/10 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl">
                    <div
                        class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-green-500/20 blur-xl group-hover:bg-green-500/30 transition-colors">
                    </div>
                    <div class="relative z-10">
                        <p class="text-xs font-bold uppercase tracking-wider text-green-300 mb-2">Quiz Completion</p>
                        <p class="text-4xl font-black text-white mb-1">78%</p>
                        <p class="text-xs text-white/50">Tingkat penyelesaian</p>
                    </div>
                </div>

                <div
                    class="group relative overflow-hidden rounded-[2rem] bg-white/5 border border-white/10 p-6 hover:bg-white/10 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl">
                    <div
                        class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-purple-500/20 blur-xl group-hover:bg-purple-500/30 transition-colors">
                    </div>
                    <div class="relative z-10">
                        <p class="text-xs font-bold uppercase tracking-wider text-purple-300 mb-2">Total Modul</p>
                        <p class="text-4xl font-black text-white mb-1">56</p>
                        <p class="text-xs text-white/50">Modul aktif</p>
                    </div>
                </div>

                <div
                    class="group relative overflow-hidden rounded-[2rem] bg-white/5 border border-white/10 p-6 hover:bg-white/10 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl">
                    <div
                        class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-orange-500/20 blur-xl group-hover:bg-orange-500/30 transition-colors">
                    </div>
                    <div class="relative z-10">
                        <p class="text-xs font-bold uppercase tracking-wider text-orange-300 mb-2">Total Stats</p>
                        <p class="text-4xl font-black text-white mb-1">9.8M</p>
                        <p class="text-xs text-white/50">Data pembelajaran</p>
                    </div>
                </div>
            </section>

            <!-- Main Content Area -->
            <section class="grid gap-6 lg:grid-cols-2">
                <!-- Users Section -->
                <div class="rounded-[2rem] border border-white/10 bg-white/5 p-8 backdrop-blur-xl">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="p-2 rounded-xl bg-blue-500/20 text-xl">👥</div>
                            <h2 class="text-xl font-bold text-white">Users Analytics</h2>
                        </div>
                        <button class="text-white/40 hover:text-white transition-colors">⋯</button>
                    </div>

                    <div
                        class="mb-6 rounded-2xl bg-gradient-to-br from-blue-600/30 to-purple-600/30 border border-white/10 p-6 relative overflow-hidden">
                        <div class="relative z-10">
                            <p class="text-sm font-bold text-blue-200 mb-4">New Users This Week</p>
                            <div class="flex items-end gap-2 h-32">
                                @foreach ([40, 60, 35, 70, 50, 65, 45] as $h)
                                    <div class="flex-1 group relative">
                                        <div class="w-full rounded-t-lg bg-white/20 hover:bg-white/40 transition-all duration-300 relative overflow-hidden"
                                            style="height: {{ $h }}%;">
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-blue-500/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between bg-black/20 rounded-2xl p-4 border border-white/5">
                        <div>
                            <p class="text-xs font-bold text-white/40 uppercase tracking-wider mb-1">Total Pengguna</p>
                            <p class="text-2xl font-black text-white">1,234</p>
                        </div>
                        <a href="{{ route('profile.show') }}"
                            class="px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/10 text-sm font-bold text-white transition-all hover:scale-105 active:scale-95">
                            Manage Users
                        </a>
                    </div>
                </div>

                <!-- Modules Section -->
                <div class="rounded-[2rem] border border-white/10 bg-white/5 p-8 backdrop-blur-xl flex flex-col">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="p-2 rounded-xl bg-green-500/20 text-xl">📚</div>
                            <h2 class="text-xl font-bold text-white">Modules Overview</h2>
                        </div>
                        <button class="text-white/40 hover:text-white transition-colors">⋯</button>
                    </div>

                    <div class="flex-1 space-y-4">
                        <div class="rounded-2xl bg-white/5 p-4 border border-white/5 hover:bg-white/10 transition-colors">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm text-white/60 font-medium">Quiz Completion Rate</span>
                                <span class="font-bold text-green-400">78%</span>
                            </div>
                            <div class="h-2 w-full bg-black/20 rounded-full overflow-hidden">
                                <div class="h-full bg-green-500 rounded-full" style="width: 78%"></div>
                            </div>
                        </div>

                        <div class="rounded-2xl bg-white/5 p-4 border border-white/5 hover:bg-white/10 transition-colors">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm text-white/60 font-medium">Module Progress</span>
                                <span class="font-bold text-blue-400">45/56</span>
                            </div>
                            <div class="h-2 w-full bg-black/20 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-500 rounded-full" style="width: 80%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 mt-6">
                        <a href="{{ route('admin.lessons.index') }}"
                            class="text-center rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold hover:bg-white/10 transition-all hover:-translate-y-0.5">
                            View Modules
                        </a>
                        <a href="{{ route('admin.lessons.create') }}"
                            class="text-center rounded-xl bg-gradient-to-r from-green-600 to-emerald-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-green-900/20 hover:shadow-green-500/30 transition-all hover:-translate-y-0.5">
                            + Create Lesson
                        </a>
                    </div>
                </div>
            </section>

            <!-- Bottom Grid -->
            <section class="grid gap-6 lg:grid-cols-3">
                <!-- Quizzes -->
                <div class="rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-bold flex items-center gap-2">
                            <span class="w-2 h-8 rounded-full bg-purple-500"></span>
                            Quizzes Activity
                        </h2>
                    </div>

                    <div class="bg-black/20 rounded-2xl p-4 border border-white/5 mb-4">
                        <p
                            class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-white to-white/60 mb-1">
                            56</p>
                        <p class="text-xs font-bold text-white/40 uppercase tracking-wider">Total Modules Active</p>
                    </div>

                    <div class="flex gap-2 mb-4">
                        <div class="p-3 rounded-xl bg-white/5 border border-white/5 text-2xl hover:scale-110 transition-transform cursor-help"
                            title="Written">📝</div>
                        <div class="p-3 rounded-xl bg-white/5 border border-white/5 text-2xl hover:scale-110 transition-transform cursor-help"
                            title="Trophies">🏆</div>
                        <div class="p-3 rounded-xl bg-white/5 border border-white/5 text-2xl hover:scale-110 transition-transform cursor-help"
                            title="Stats">📊</div>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('admin.quizzes.index') }}"
                            class="text-center rounded-xl border border-white/10 px-3 py-2 text-xs font-bold hover:bg-white/10 transition-colors">View
                            All</a>
                        <a href="{{ route('admin.quizzes.index') }}"
                            class="text-center rounded-xl border border-white/10 px-3 py-2 text-xs font-bold hover:bg-white/10 transition-colors">Review</a>
                    </div>
                </div>

                <!-- Stats -->
                <div
                    class="rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur-xl relative overflow-hidden group">
                    <div
                        class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                    </div>

                    <div class="flex items-center justify-between mb-4 relative z-10">
                        <h2 class="text-base font-bold flex items-center gap-2">
                            <span class="w-2 h-8 rounded-full bg-teal-500"></span>
                            Big Data
                        </h2>
                    </div>

                    <div
                        class="relative z-10 mb-4 rounded-2xl bg-gradient-to-r from-teal-500 to-cyan-600 p-6 shadow-lg shadow-teal-900/20 text-center">
                        <div class="text-3xl font-black text-white tracking-tight">9.8M+</div>
                        <div class="text-[10px] font-bold text-teal-100 uppercase tracking-wider mt-1">Data Points</div>
                    </div>

                    <button
                        class="relative z-10 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold hover:bg-white/10 transition-all hover:scale-[1.02]">
                        View Detailed Report
                    </button>
                </div>

                <!-- Average Score -->
                <div
                    class="rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur-xl flex flex-col items-center justify-center relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-green-500/10 rounded-full blur-[40px]"></div>

                    <div class="relative z-10 text-center">
                        <p class="text-sm font-bold text-white/50 uppercase tracking-widest mb-4">Average Score</p>
                        <div
                            class="text-6xl font-black text-transparent bg-clip-text bg-gradient-to-br from-green-400 to-emerald-600 mb-2">
                            85%
                        </div>
                        <div
                            class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-green-500/10 border border-green-500/20 text-green-400 text-xs font-bold">
                            <span>↗</span>
                            <span>Rising Trend</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Action Bar -->
            <section
                class="grid gap-4 md:grid-cols-2 p-1 rounded-[2rem] bg-white/5 border border-white/10 backdrop-blur-md">
                <a href="{{ route('profile.show') }}"
                    class="group flex items-center justify-center gap-3 rounded-[1.5rem] bg-white/5 hover:bg-white/10 border border-white/5 px-6 py-4 transition-all hover:scale-[1.01]">
                    <span class="text-2xl group-hover:scale-110 transition-transform">👥</span>
                    <div class="text-left">
                        <p class="text-sm font-bold text-white">Manage Users</p>
                        <p class="text-xs text-white/40">View and edit user accounts</p>
                    </div>
                </a>
                <a href="{{ route('admin.quizzes.create') }}"
                    class="group flex items-center justify-center gap-3 rounded-[1.5rem] bg-gradient-to-r from-purple-600 to-pink-600 px-6 py-4 shadow-lg shadow-purple-900/20 transition-all hover:scale-[1.01] hover:shadow-purple-600/30">
                    <span class="text-2xl group-hover:scale-110 transition-transform">✨</span>
                    <div class="text-left">
                        <p class="text-sm font-bold text-white">Create New Quiz</p>
                        <p class="text-xs text-white/80">Add clear challenges</p>
                    </div>
                </a>
            </section>
        </div>
    </div>
@endsection