<!DOCTYPE html>
<html lang="id" id="htmlElement">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Play Math - Belajar Matematika Seru!')</title>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Tailwind CDN for additional utilities -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Theme Configuration -->
    <script>
        tailwind.config = { darkMode: 'class' };
        function applyTheme(theme) {
            const html = document.documentElement;
            const isDark = theme === 'dark';
            html.classList.toggle('dark', isDark);
            html.classList.toggle('dark-mode', isDark);
            localStorage.setItem('theme', theme);
        }
        function initTheme() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            applyTheme(savedTheme);
        }
        initTheme();
    </script>

    <style>
        /* Animated Background */
        body {
            position: relative;
            overflow-x: hidden;
        }

        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #4facfe 75%, #43e97b 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
        }

        @keyframes gradientShift {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .floating-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
            overflow: hidden;
        }

        .shape {
            position: absolute;
            opacity: 0.1;
            animation: float 20s infinite ease-in-out;
        }

        .shape:nth-child(1) {
            top: 10%;
            left: 10%;
            width: 80px;
            height: 80px;
            background: #FF6B6B;
            border-radius: 50%;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            top: 60%;
            left: 80%;
            width: 100px;
            height: 100px;
            background: #4ECDC4;
            border-radius: 30%;
            animation-delay: 2s;
        }

        .shape:nth-child(3) {
            top: 30%;
            left: 70%;
            width: 60px;
            height: 60px;
            background: #FFE66D;
            transform: rotate(45deg);
            animation-delay: 4s;
        }

        .shape:nth-child(4) {
            top: 70%;
            left: 20%;
            width: 90px;
            height: 90px;
            background: #FF8FA3;
            border-radius: 20%;
            animation-delay: 1s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-30px) rotate(180deg);
            }
        }

        /* Fun Navigation */
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, #FF6B6B, #4ECDC4);
            transform: translateX(-50%);
            transition: width 0.3s ease;
            border-radius: 10px;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-link:hover {
            transform: translateY(-2px);
        }

        /* Logo Animation */
        .logo-text {
            font-family: 'Fredoka', sans-serif;
            font-weight: 700;
            font-size: 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: rainbow 5s linear infinite;
            background-size: 200% 200%;
        }

        @keyframes rainbow {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }
    </style>
</head>

<body
    class="bg-gradient-to-br from-purple-50 via-pink-50 to-blue-50 dark:from-gray-900 dark:via-purple-900 dark:to-blue-900 text-gray-900 dark:text-gray-50">

    <!-- Animated Background -->
    <div class="animated-bg dark:opacity-20"></div>

    <!-- Floating Shapes -->
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <!-- Navigation -->
    <nav
        class="sticky top-0 z-50 backdrop-blur-lg bg-white/80 dark:bg-gray-900/80 border-b-4 border-purple-300 dark:border-purple-700 shadow-lg">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <!-- Logo -->
            <a class="flex items-center gap-3 group" href="{{ route('home') }}">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                    <span class="text-2xl">🎯</span>
                </div>
                <span class="logo-text hidden sm:inline">Play Math</span>
            </a>

            <!-- Mobile Menu Button -->
            <div class="flex items-center gap-2 lg:hidden">
                <button id="themeToggleBtnMobile"
                    class="p-2 rounded-xl bg-gradient-to-r from-purple-500 to-pink-500 text-white hover:scale-110 transition-transform duration-300"
                    title="Toggle theme">
                    <span id="moonIconMobile" class="text-xl">🌙</span>
                    <span id="sunIconMobile" class="hidden text-xl">☀️</span>
                </button>
                <button id="mobileMenuBtn"
                    class="p-2 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white hover:scale-110 transition-transform duration-300">
                    <span class="text-2xl">☰</span>
                </button>
            </div>

            <!-- Desktop Navigation -->
            <div id="navbarNav"
                class="hidden w-full flex-col items-start gap-4 mt-4 lg:mt-0 lg:flex lg:w-auto lg:flex-row lg:items-center lg:gap-6">
                @auth
                    <a class="nav-link px-4 py-2 text-base font-semibold text-gray-700 dark:text-gray-200 hover:text-purple-600 dark:hover:text-purple-400"
                        href="{{ route('home') }}">
                        🏠 Beranda
                    </a>
                    <a class="nav-link px-4 py-2 text-base font-semibold text-gray-700 dark:text-gray-200 hover:text-purple-600 dark:hover:text-purple-400"
                        href="{{ route('lessons.index') }}">
                        📚 Pelajaran
                    </a>
                    <a class="nav-link px-4 py-2 text-base font-semibold text-gray-700 dark:text-gray-200 hover:text-purple-600 dark:hover:text-purple-400"
                        href="{{ route('quizzes.index') }}">
                        🎮 Quiz
                    </a>
                    <a class="nav-link px-4 py-2 text-base font-semibold text-gray-700 dark:text-gray-200 hover:text-purple-600 dark:hover:text-purple-400"
                        href="{{ route('leaderboard.all-time') }}">
                        🏆 Leaderboard
                    </a>

                    <!-- Theme Toggle (Desktop) -->
                    <button type="button" id="themeToggleBtn"
                        class="hidden lg:flex p-3 rounded-xl bg-gradient-to-r from-purple-500 to-pink-500 text-white hover:scale-110 transition-transform duration-300 shadow-lg"
                        title="Toggle theme">
                        <span id="moonIcon" class="text-xl">🌙</span>
                        <span id="sunIcon" class="hidden text-xl">☀️</span>
                    </button>

                    <!-- User Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                            class="flex items-center gap-3 rounded-2xl px-4 py-2 bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-semibold hover:scale-105 transition-transform duration-300 shadow-lg">
                            <span class="text-xl">👤</span>
                            <span class="hidden lg:inline">{{ Auth::user()->name }}</span>
                            <span class="text-sm">▾</span>
                        </button>
                        <div x-show="open" @click.away="open = false" x-transition
                            class="absolute right-0 mt-3 w-64 overflow-hidden rounded-2xl border-2 border-purple-200 bg-white shadow-2xl dark:border-purple-700 dark:bg-gray-800">
                            @if (Auth::user()->role === 'admin')
                                <a class="flex items-center gap-3 px-5 py-3 text-sm font-semibold hover:bg-purple-50 dark:hover:bg-purple-900/30 transition-colors"
                                    href="{{ route('dashboard') }}">
                                    <span class="text-xl">⚙️</span>
                                    Dashboard Admin
                                </a>
                            @else
                                <a class="flex items-center gap-3 px-5 py-3 text-sm font-semibold hover:bg-purple-50 dark:hover:bg-purple-900/30 transition-colors"
                                    href="{{ route('profile.show') }}">
                                    <span class="text-xl">📋</span>
                                    Profil Saya
                                </a>
                            @endif
                            <a class="flex items-center gap-3 px-5 py-3 text-sm font-semibold hover:bg-purple-50 dark:hover:bg-purple-900/30 transition-colors"
                                href="{{ route('profile.edit') }}">
                                <span class="text-xl">⚙️</span>
                                Pengaturan
                            </a>
                            <hr class="border-purple-200 dark:border-purple-700">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="flex w-full items-center gap-3 px-5 py-3 text-left text-sm font-semibold text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 transition-colors">
                                    <span class="text-xl">🚪</span>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a class="nav-link px-4 py-2 text-base font-semibold text-gray-700 dark:text-gray-200 hover:text-purple-600 dark:hover:text-purple-400"
                        href="{{ route('home') }}">
                        🏠 Beranda
                    </a>
                    <a class="px-4 py-2 text-base font-semibold text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300"
                        href="{{ route('login') }}">
                        🔐 Login
                    </a>
                    <a class="rounded-full bg-gradient-to-r from-purple-600 to-pink-600 px-6 py-2 text-base font-bold text-white hover:scale-105 transition-transform duration-300 shadow-lg"
                        href="{{ route('register') }}">
                        ✨ Daftar Gratis
                    </a>
                    <button type="button" id="themeToggleBtn"
                        class="hidden lg:flex p-3 rounded-xl bg-gradient-to-r from-purple-500 to-pink-500 text-white hover:scale-110 transition-transform duration-300 shadow-lg"
                        title="Toggle theme">
                        <span id="moonIcon" class="text-xl">🌙</span>
                        <span id="sunIcon" class="hidden text-xl">☀️</span>
                    </button>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-8 px-4 min-h-screen">
        <div class="mx-auto max-w-7xl">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer
        class="mt-16 border-t-4 border-purple-300 dark:border-purple-700 bg-white/80 dark:bg-gray-900/80 backdrop-blur-lg py-8 text-center">
        <div class="mx-auto max-w-7xl px-6">
            <div class="mb-4">
                <span class="logo-text text-2xl">Play Math</span>
            </div>
            <p class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">
                🎯 Belajar Matematika dengan Cara yang Menyenangkan! 🎯
            </p>
            <p class="text-xs text-gray-500 dark:text-gray-400">
                &copy; 2025 Play Math. Dibuat dengan ❤️ untuk siswa SD & SMP
            </p>
            <div class="mt-4 flex justify-center gap-4">
                <span class="text-2xl animate-bounce">📐</span>
                <span class="text-2xl animate-bounce" style="animation-delay: 0.1s;">➕</span>
                <span class="text-2xl animate-bounce" style="animation-delay: 0.2s;">➖</span>
                <span class="text-2xl animate-bounce" style="animation-delay: 0.3s;">✖️</span>
                <span class="text-2xl animate-bounce" style="animation-delay: 0.4s;">➗</span>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        function updateThemeIcons() {
            const isDark = document.documentElement.classList.contains('dark');
            const moonIcons = document.querySelectorAll('#moonIcon, #moonIconMobile');
            const sunIcons = document.querySelectorAll('#sunIcon, #sunIconMobile');

            if (isDark) {
                moonIcons.forEach(icon => icon?.classList.add('hidden'));
                sunIcons.forEach(icon => icon?.classList.remove('hidden'));
            } else {
                moonIcons.forEach(icon => icon?.classList.remove('hidden'));
                sunIcons.forEach(icon => icon?.classList.add('hidden'));
            }
        }

        function toggleTheme() {
            const isDark = document.documentElement.classList.contains('dark');
            const nextTheme = isDark ? 'light' : 'dark';
            applyTheme(nextTheme);
            updateThemeIcons();
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Theme toggle buttons
            const themeBtns = document.querySelectorAll('#themeToggleBtn, #themeToggleBtnMobile');
            themeBtns.forEach(btn => {
                btn?.addEventListener('click', toggleTheme);
            });
            updateThemeIcons();

            // Mobile menu
            const mobileBtn = document.getElementById('mobileMenuBtn');
            const nav = document.getElementById('navbarNav');
            mobileBtn?.addEventListener('click', () => {
                nav?.classList.toggle('hidden');
                nav?.classList.toggle('flex');
            });
        });
    </script>
</body>

</html>