@extends('layouts.app')

@section('title', 'Beranda - Play Math')

@section('content')
    <div class="relative font-sans selection:bg-purple-500 selection:text-white overflow-hidden">

        <!-- Hero Section -->
        <div class="relative pt-10 pb-20 px-4">
            <!-- Floating Elements -->
            <div class="absolute top-20 right-[10%] w-32 h-32 bg-purple-500/30 rounded-full blur-[40px] animate-pulse">
            </div>
            <div class="absolute bottom-10 left-[10%] w-40 h-40 bg-blue-500/30 rounded-full blur-[50px] animate-pulse"
                style="animation-delay: 2s;"></div>

            <div class="max-w-4xl mx-auto relative z-10 text-center">
                <!-- Badge -->
                <div
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 backdrop-blur-md shadow-xl mb-8 animate-bounce-slight">
                    <span class="flex h-2 w-2 rounded-full bg-green-400"></span>
                    <span class="text-xs font-bold uppercase tracking-widest text-white/90">Platform Belajar #1</span>
                </div>

                <!-- Main Heading -->
                <h1
                    class="text-6xl md:text-8xl font-black mb-6 tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-white via-purple-100 to-white drop-shadow-[0_0_15px_rgba(255,255,255,0.3)]">
                    Play Math
                </h1>

                <!-- Subtitle -->
                <p
                    class="text-xl md:text-2xl font-medium text-white/90 max-w-2xl mx-auto mb-10 leading-relaxed drop-shadow-md">
                    Belajar matematika jadi petualangan seru! 🚀
                    <span class="block text-white/70 text-lg mt-2 font-normal">Selesaikan misi, kumpulkan XP, dan raih
                        peringkat tertinggi.</span>
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-16">
                    @auth
                        <a href="{{ route('lessons.index') }}"
                            class="group relative inline-flex items-center justify-center gap-3 px-8 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-2xl font-bold text-lg shadow-[0_10px_20px_rgba(37,99,235,0.3)] hover:shadow-[0_15px_30px_rgba(37,99,235,0.4)] hover:scale-105 transition-all duration-300 border border-blue-400/30">
                            <span class="text-2xl group-hover:rotate-12 transition-transform">📚</span>
                            <span>Mulai Belajar</span>
                            <div
                                class="absolute inset-0 rounded-2xl ring-2 ring-white/20 group-hover:ring-white/40 transition-all">
                            </div>
                        </a>
                        <a href="{{ route('quizzes.index') }}"
                            class="group inline-flex items-center justify-center gap-3 px-8 py-4 bg-white/10 backdrop-blur-md text-white rounded-2xl font-bold text-lg border border-white/20 hover:bg-white/20 hover:border-white/40 hover:scale-105 transition-all duration-300 shadow-lg">
                            <span class="text-2xl group-hover:rotate-12 transition-transform">🎮</span>
                            <span>Main Quiz</span>
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                            class="group relative inline-flex items-center justify-center gap-3 px-10 py-5 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-2xl font-bold text-xl shadow-[0_10px_20px_rgba(219,39,119,0.3)] hover:shadow-[0_15px_30px_rgba(219,39,119,0.4)] hover:scale-105 transition-all duration-300 border border-purple-400/30 overflow-hidden">
                            <div
                                class="absolute inset-0 bg-white/20 translate-y-full hover:translate-y-0 transition-transform duration-300">
                            </div>
                            <span class="text-2xl">✨</span>
                            <span>Daftar Gratis Sekarang</span>
                        </a>
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center gap-2 px-8 py-4 text-white/80 font-bold hover:text-white transition-colors">
                            <span>Masuk Akun</span>
                            <span>→</span>
                        </a>
                    @endauth
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8 max-w-5xl mx-auto">
                    <div
                        class="group p-6 rounded-3xl bg-white/10 backdrop-blur-md border border-white/20 hover:bg-white/15 transition-all hover:-translate-y-2">
                        <div class="text-4xl mb-3 group-hover:scale-110 transition-transform text-center">📚</div>
                        <p class="text-3xl font-black text-white text-center mb-1">{{ $stats['modules'] ?? 0 }}</p>
                        <p class="text-xs font-bold uppercase tracking-wider text-blue-200 text-center">Modul</p>
                    </div>
                    <div
                        class="group p-6 rounded-3xl bg-white/10 backdrop-blur-md border border-white/20 hover:bg-white/15 transition-all hover:-translate-y-2">
                        <div class="text-4xl mb-3 group-hover:scale-110 transition-transform text-center">📖</div>
                        <p class="text-3xl font-black text-white text-center mb-1">{{ $stats['lessons'] ?? 0 }}</p>
                        <p class="text-xs font-bold uppercase tracking-wider text-green-200 text-center">Pelajaran</p>
                    </div>
                    <div
                        class="group p-6 rounded-3xl bg-white/10 backdrop-blur-md border border-white/20 hover:bg-white/15 transition-all hover:-translate-y-2">
                        <div class="text-4xl mb-3 group-hover:scale-110 transition-transform text-center">🎯</div>
                        <p class="text-3xl font-black text-white text-center mb-1">{{ $stats['quizzes'] ?? 0 }}</p>
                        <p class="text-xs font-bold uppercase tracking-wider text-purple-200 text-center">Quiz</p>
                    </div>
                    <div
                        class="group p-6 rounded-3xl bg-white/10 backdrop-blur-md border border-white/20 hover:bg-white/15 transition-all hover:-translate-y-2">
                        <div class="text-4xl mb-3 group-hover:scale-110 transition-transform text-center">👥</div>
                        <p class="text-3xl font-black text-white text-center mb-1">{{ $stats['users'] ?? 0 }}</p>
                        <p class="text-xs font-bold uppercase tracking-wider text-orange-200 text-center">Siswa</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="py-20 px-4">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-5xl font-black text-white mb-4 drop-shadow-md">Kenapa Play Math? 🤔</h2>
                    <p class="text-white/80 text-lg max-w-2xl mx-auto">Belajar matematika gak harus ngebosenin dan bikin
                        pusing. Disini beda!</p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div
                        class="group relative p-8 rounded-[2rem] bg-gradient-to-br from-blue-500/20 to-cyan-500/20 backdrop-blur-xl border border-white/10 hover:border-white/30 transition-all duration-500 hover:transform hover:scale-105">
                        <div
                            class="absolute inset-0 bg-blue-600/10 rounded-[2rem] blur-xl group-hover:bg-blue-600/20 transition-all">
                        </div>
                        <div class="relative z-10">
                            <div
                                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-cyan-400 flex items-center justify-center text-3xl shadow-lg mb-6 group-hover:rotate-12 transition-transform duration-300">
                                📚
                            </div>
                            <h3 class="text-2xl font-bold text-white mb-3">Materi Lengkap</h3>
                            <p class="text-white/70 leading-relaxed">
                                Penjelasan super gampang dimengerti, dari dasar banget sampe yang advanced. Gak pake ribet!
                            </p>
                        </div>
                    </div>

                    <!-- Feature 2 -->
                    <div
                        class="group relative p-8 rounded-[2rem] bg-gradient-to-br from-purple-500/20 to-pink-500/20 backdrop-blur-xl border border-white/10 hover:border-white/30 transition-all duration-500 hover:transform hover:scale-105">
                        <div
                            class="absolute inset-0 bg-purple-600/10 rounded-[2rem] blur-xl group-hover:bg-purple-600/20 transition-all">
                        </div>
                        <div class="relative z-10">
                            <div
                                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-500 to-pink-400 flex items-center justify-center text-3xl shadow-lg mb-6 group-hover:rotate-12 transition-transform duration-300">
                                🎮
                            </div>
                            <h3 class="text-2xl font-bold text-white mb-3">Quiz Seru</h3>
                            <p class="text-white/70 leading-relaxed">
                                Uji skill kamu lewat quiz interaktif. Ada timer, skor, dan feedback langsung biar makin
                                jago.
                            </p>
                        </div>
                    </div>

                    <!-- Feature 3 -->
                    <div
                        class="group relative p-8 rounded-[2rem] bg-gradient-to-br from-orange-500/20 to-yellow-500/20 backdrop-blur-xl border border-white/10 hover:border-white/30 transition-all duration-500 hover:transform hover:scale-105">
                        <div
                            class="absolute inset-0 bg-orange-600/10 rounded-[2rem] blur-xl group-hover:bg-orange-600/20 transition-all">
                        </div>
                        <div class="relative z-10">
                            <div
                                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-orange-500 to-yellow-400 flex items-center justify-center text-3xl shadow-lg mb-6 group-hover:rotate-12 transition-transform duration-300">
                                🏆
                            </div>
                            <h3 class="text-2xl font-bold text-white mb-3">Rank & Badges</h3>
                            <p class="text-white/70 leading-relaxed">
                                Kejar peringkat teratas di leaderboard dan koleksi badges keren buat pamer ke temen-temen!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Steps Section -->
        <div class="py-20 px-4 relative">
            <div class="absolute inset-0 bg-black/10 backdrop-blur-sm -z-10"></div>
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl md:text-4xl font-black text-center text-white mb-16">Cara Mulai Petualangan 🗺️</h2>

                <div class="grid md:grid-cols-4 gap-8 relative">
                    <!-- Connector Line (Desktop) -->
                    <div
                        class="hidden md:block absolute top-10 left-0 w-full h-1 bg-gradient-to-r from-blue-500 via-purple-500 to-orange-500 opacity-30">
                    </div>

                    <!-- Step 1 -->
                    <div class="relative text-center group">
                        <div
                            class="w-20 h-20 mx-auto bg-gray-800 rounded-full border-4 border-blue-500 flex items-center justify-center text-3xl shadow-[0_0_20px_rgba(59,130,246,0.5)] z-10 relative mb-6 group-hover:scale-110 transition-transform bg-gray-900">
                            🚀
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">1. Daftar</h3>
                        <p class="text-sm text-white/60">Bikin akun gratis cuma 1 menit</p>
                    </div>

                    <!-- Step 2 -->
                    <div class="relative text-center group">
                        <div
                            class="w-20 h-20 mx-auto bg-gray-800 rounded-full border-4 border-purple-500 flex items-center justify-center text-3xl shadow-[0_0_20px_rgba(168,85,247,0.5)] z-10 relative mb-6 group-hover:scale-110 transition-transform bg-gray-900">
                            🔍
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">2. Pilih</h3>
                        <p class="text-sm text-white/60">Cari materi sesuai kelasmu</p>
                    </div>

                    <!-- Step 3 -->
                    <div class="relative text-center group">
                        <div
                            class="w-20 h-20 mx-auto bg-gray-800 rounded-full border-4 border-green-500 flex items-center justify-center text-3xl shadow-[0_0_20px_rgba(34,197,94,0.5)] z-10 relative mb-6 group-hover:scale-110 transition-transform bg-gray-900">
                            ✍️
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">3. Belajar</h3>
                        <p class="text-sm text-white/60">Baca materi & kerjakan quiz</p>
                    </div>

                    <!-- Step 4 -->
                    <div class="relative text-center group">
                        <div
                            class="w-20 h-20 mx-auto bg-gray-800 rounded-full border-4 border-orange-500 flex items-center justify-center text-3xl shadow-[0_0_20px_rgba(249,115,22,0.5)] z-10 relative mb-6 group-hover:scale-110 transition-transform bg-gray-900">
                            👑
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">4. Juara</h3>
                        <p class="text-sm text-white/60">Naik level & jadi juara!</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Final CTA -->
        <div class="py-20 px-4 text-center">
            <div
                class="max-w-4xl mx-auto bg-gradient-to-br from-white/10 to-white/5 backdrop-blur-xl border border-white/20 rounded-[3rem] p-10 md:p-16 shadow-2xl relative overflow-hidden">
                <div class="absolute -top-20 -left-20 w-60 h-60 bg-blue-500/20 rounded-full blur-[80px]"></div>
                <div class="absolute -bottom-20 -right-20 w-60 h-60 bg-purple-500/20 rounded-full blur-[80px]"></div>

                <div class="relative z-10">
                    <h2 class="text-4xl md:text-5xl font-black text-white mb-6">Siap Jadi Jagoan Matematika? 🦸‍♂️</h2>
                    <p class="text-xl text-white/80 mb-10 max-w-2xl mx-auto">Gabung sekarang sama ribuan siswa lain. Gratis,
                        seru, dan bikin pinter!</p>

                    @auth
                        <a href="{{ route('lessons.index') }}"
                            class="inline-flex items-center gap-3 px-10 py-4 bg-white text-purple-700 hover:text-purple-900 rounded-full font-bold text-xl shadow-xl hover:scale-105 transition-all duration-300">
                            <span>Lanjut Belajar</span>
                            <span>👉</span>
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center gap-3 px-10 py-4 bg-white text-purple-700 hover:text-purple-900 rounded-full font-bold text-xl shadow-xl hover:scale-105 transition-all duration-300">
                            <span>Gas Daftar!</span>
                            <span>🚀</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes bounce-slight {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-5px);
            }
        }

        .animate-bounce-slight {
            animation: bounce-slight 3s infinite ease-in-out;
        }
    </style>
@endsection