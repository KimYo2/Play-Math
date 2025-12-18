@extends('layouts.app')

@section('title', 'Beranda - Play Math')

@section('content')
    <div class="min-h-screen">
        <!-- Hero Section -->
        <div class="relative overflow-hidden bg-gradient-to-br from-purple-600 via-pink-600 to-orange-600 py-20 px-4">
            <!-- Decorative Elements -->
            <div class="absolute top-0 right-0 w-96 h-96 bg-white/10 rounded-full -mr-48 -mt-48 animate-pulse"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-white/10 rounded-full -ml-32 -mb-32 animate-pulse"
                style="animation-delay: 1s;"></div>

            <div class="max-w-6xl mx-auto relative z-10">
                <div class="text-center text-white space-y-6">
                    <!-- Logo/Icon -->
                    <div class="flex justify-center mb-6">
                        <div
                            class="w-32 h-32 bg-white/20 backdrop-blur-sm rounded-3xl flex items-center justify-center text-7xl animate-bounce shadow-2xl">
                            🎯
                        </div>
                    </div>

                    <!-- Main Heading -->
                    <h1 class="text-5xl md:text-7xl font-bold mb-4">
                        <span class="block">Selamat Datang di</span>
                        <span class="block mt-2 text-yellow-300">Play Math!</span>
                    </h1>

                    <!-- Subtitle -->
                    <p class="text-xl md:text-2xl font-semibold opacity-95 max-w-3xl mx-auto">
                        Platform Pembelajaran Matematika yang Menyenangkan untuk Siswa SD & SMP
                    </p>

                    <p class="text-lg opacity-90 max-w-2xl mx-auto">
                        Belajar matematika jadi lebih seru dengan quiz interaktif, sistem poin, dan leaderboard! 🚀
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-wrap items-center justify-center gap-4 mt-8">
                        @auth
                            <a href="{{ route('lessons.index') }}"
                                class="inline-flex items-center gap-2 px-8 py-4 bg-white text-purple-600 rounded-full font-bold text-lg shadow-2xl hover:scale-105 transition-all duration-300 hover:shadow-xl">
                                <span>📚</span>
                                <span>Mulai Belajar</span>
                            </a>
                            <a href="{{ route('quizzes.index') }}"
                                class="inline-flex items-center gap-2 px-8 py-4 bg-yellow-400 text-purple-900 rounded-full font-bold text-lg shadow-2xl hover:scale-105 transition-all duration-300 hover:shadow-xl">
                                <span>🎮</span>
                                <span>Ambil Quiz</span>
                            </a>
                        @else
                            <a href="{{ route('register') }}"
                                class="inline-flex items-center gap-2 px-8 py-4 bg-white text-purple-600 rounded-full font-bold text-lg shadow-2xl hover:scale-105 transition-all duration-300 hover:shadow-xl">
                                <span>✨</span>
                                <span>Daftar Gratis</span>
                            </a>
                            <a href="{{ route('login') }}"
                                class="inline-flex items-center gap-2 px-8 py-4 bg-transparent border-4 border-white text-white rounded-full font-bold text-lg shadow-2xl hover:bg-white hover:text-purple-600 transition-all duration-300 hover:scale-105">
                                <span>🔐</span>
                                <span>Login</span>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="py-16 px-4 bg-gradient-to-br from-blue-50 to-purple-50 dark:from-gray-900 dark:to-gray-800">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-4xl font-bold text-center mb-12 text-gray-800 dark:text-gray-100">
                    <span class="text-5xl mr-2">📊</span>
                    Platform Terpercaya untuk Belajar Matematika
                </h2>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div
                        class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 text-center transform hover:scale-105 transition-all duration-300 border-4 border-blue-200 dark:border-blue-700">
                        <div class="text-5xl mb-3">📚</div>
                        <p class="text-4xl font-bold text-blue-600 dark:text-blue-400 mb-2">{{ $stats['modules'] ?? 0 }}</p>
                        <p class="font-semibold text-gray-700 dark:text-gray-300">Modul Pembelajaran</p>
                    </div>

                    <div
                        class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 text-center transform hover:scale-105 transition-all duration-300 border-4 border-green-200 dark:border-green-700">
                        <div class="text-5xl mb-3">📖</div>
                        <p class="text-4xl font-bold text-green-600 dark:text-green-400 mb-2">{{ $stats['lessons'] ?? 0 }}
                        </p>
                        <p class="font-semibold text-gray-700 dark:text-gray-300">Pelajaran Tersedia</p>
                    </div>

                    <div
                        class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 text-center transform hover:scale-105 transition-all duration-300 border-4 border-purple-200 dark:border-purple-700">
                        <div class="text-5xl mb-3">🎮</div>
                        <p class="text-4xl font-bold text-purple-600 dark:text-purple-400 mb-2">{{ $stats['quizzes'] ?? 0 }}
                        </p>
                        <p class="font-semibold text-gray-700 dark:text-gray-300">Quiz Interaktif</p>
                    </div>

                    <div
                        class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 text-center transform hover:scale-105 transition-all duration-300 border-4 border-orange-200 dark:border-orange-700">
                        <div class="text-5xl mb-3">👥</div>
                        <p class="text-4xl font-bold text-orange-600 dark:text-orange-400 mb-2">{{ $stats['users'] ?? 0 }}
                        </p>
                        <p class="font-semibold text-gray-700 dark:text-gray-300">Siswa Aktif</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="py-16 px-4 bg-white dark:bg-gray-900">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-4xl font-bold text-center mb-4 text-gray-800 dark:text-gray-100">
                    Mengapa Pilih Play Math?
                </h2>
                <p class="text-center text-lg text-gray-600 dark:text-gray-400 mb-12 max-w-2xl mx-auto">
                    Platform pembelajaran matematika yang dirancang khusus untuk membuat belajar jadi lebih menyenangkan!
                </p>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div
                        class="group bg-gradient-to-br from-blue-500 to-cyan-500 rounded-3xl shadow-2xl p-8 text-white transform hover:scale-105 transition-all duration-300">
                        <div class="text-6xl mb-4 group-hover:animate-bounce">📚</div>
                        <h3 class="text-2xl font-bold mb-3">Materi Lengkap</h3>
                        <p class="text-lg opacity-95">
                            Materi pembelajaran dari dasar hingga advanced dengan penjelasan yang mudah dipahami dan contoh
                            soal yang beragam
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div
                        class="group bg-gradient-to-br from-purple-500 to-pink-500 rounded-3xl shadow-2xl p-8 text-white transform hover:scale-105 transition-all duration-300">
                        <div class="text-6xl mb-4 group-hover:animate-bounce">🎮</div>
                        <h3 class="text-2xl font-bold mb-3">Quiz Interaktif</h3>
                        <p class="text-lg opacity-95">
                            Quiz dengan timer, instant feedback, sistem poin yang adil, dan auto-save untuk menjaga progress
                            kamu
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div
                        class="group bg-gradient-to-br from-green-500 to-emerald-500 rounded-3xl shadow-2xl p-8 text-white transform hover:scale-105 transition-all duration-300">
                        <div class="text-6xl mb-4 group-hover:animate-bounce">🏆</div>
                        <h3 class="text-2xl font-bold mb-3">Leaderboard & Badges</h3>
                        <p class="text-lg opacity-95">
                            Kompetisi sehat dengan leaderboard real-time (harian, mingguan, bulanan) dan sistem badge untuk
                            motivasi lebih
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- How It Works Section -->
        <div class="py-16 px-4 bg-gradient-to-br from-purple-50 to-pink-50 dark:from-gray-800 dark:to-gray-900">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-4xl font-bold text-center mb-12 text-gray-800 dark:text-gray-100">
                    <span class="text-5xl mr-2">🚀</span>
                    Cara Menggunakan Play Math
                </h2>

                <div class="grid md:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div
                            class="w-20 h-20 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-full flex items-center justify-center text-4xl mx-auto mb-4 shadow-xl animate-bounce">
                            1️⃣
                        </div>
                        <h3 class="text-xl font-bold mb-2 text-gray-800 dark:text-gray-100">Daftar Gratis</h3>
                        <p class="text-gray-600 dark:text-gray-400">Buat akun dengan email dan pilih kelas kamu (SD4-SMP9)
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-4xl mx-auto mb-4 shadow-xl animate-bounce"
                            style="animation-delay: 0.2s;">
                            2️⃣
                        </div>
                        <h3 class="text-xl font-bold mb-2 text-gray-800 dark:text-gray-100">Pilih Pelajaran</h3>
                        <p class="text-gray-600 dark:text-gray-400">Jelajahi modul dan pelajaran sesuai dengan level kamu
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="w-20 h-20 bg-gradient-to-br from-green-500 to-emerald-500 rounded-full flex items-center justify-center text-4xl mx-auto mb-4 shadow-xl animate-bounce"
                            style="animation-delay: 0.4s;">
                            3️⃣
                        </div>
                        <h3 class="text-xl font-bold mb-2 text-gray-800 dark:text-gray-100">Kerjakan Quiz</h3>
                        <p class="text-gray-600 dark:text-gray-400">Uji pemahaman dengan quiz interaktif dan kumpulkan XP
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="w-20 h-20 bg-gradient-to-br from-orange-500 to-red-500 rounded-full flex items-center justify-center text-4xl mx-auto mb-4 shadow-xl animate-bounce"
                            style="animation-delay: 0.6s;">
                            4️⃣
                        </div>
                        <h3 class="text-xl font-bold mb-2 text-gray-800 dark:text-gray-100">Raih Peringkat</h3>
                        <p class="text-gray-600 dark:text-gray-400">Bersaing di leaderboard dan kumpulkan badges keren!</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div
            class="py-20 px-4 bg-gradient-to-r from-purple-600 via-pink-600 to-orange-600 text-white relative overflow-hidden">
            <div class="absolute top-0 right-0 w-96 h-96 bg-white/10 rounded-full -mr-48 -mt-48"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-white/10 rounded-full -ml-32 -mb-32"></div>

            <div class="max-w-4xl mx-auto text-center relative z-10">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">
                    Siap Memulai Petualangan Matematika? 🎉
                </h2>
                <p class="text-xl mb-8 opacity-95">
                    Bergabunglah dengan ribuan siswa yang sudah belajar matematika dengan cara yang menyenangkan!
                </p>

                @auth
                    <div class="flex flex-wrap items-center justify-center gap-4">
                        <a href="{{ route('lessons.index') }}"
                            class="inline-flex items-center gap-2 px-8 py-4 bg-white text-purple-600 rounded-full font-bold text-lg shadow-2xl hover:scale-105 transition-all duration-300">
                            <span>📚</span>
                            <span>Lihat Pelajaran</span>
                        </a>
                        <a href="{{ route('leaderboard.all-time') }}"
                            class="inline-flex items-center gap-2 px-8 py-4 bg-yellow-400 text-purple-900 rounded-full font-bold text-lg shadow-2xl hover:scale-105 transition-all duration-300">
                            <span>🏆</span>
                            <span>Lihat Leaderboard</span>
                        </a>
                    </div>
                @else
                    <a href="{{ route('register') }}"
                        class="inline-flex items-center gap-3 px-10 py-5 bg-white text-purple-600 rounded-full font-bold text-xl shadow-2xl hover:scale-110 transition-all duration-300 hover:shadow-3xl">
                        <span class="text-3xl">✨</span>
                        <span>Daftar Gratis Sekarang</span>
                        <span class="text-3xl">→</span>
                    </a>
                    <p class="mt-4 text-sm opacity-90">
                        Sudah punya akun? <a href="{{ route('login') }}" class="underline font-bold hover:text-yellow-300">Login
                            di sini</a>
                    </p>
                @endauth
            </div>
        </div>
    </div>
@endsection