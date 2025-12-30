@extends('layouts.app')

@section('title', 'Login - Play Math')

@section('content')
    <div
        class="min-h-screen flex items-center justify-center py-12 px-4 relative overflow-hidden font-sans selection:bg-purple-500 selection:text-white">

        <!-- Additional floating elements for depth -->
        <div class="absolute top-20 right-[10%] w-32 h-32 bg-purple-500/30 rounded-full blur-[40px] animate-pulse"></div>
        <div class="absolute bottom-10 left-[10%] w-40 h-40 bg-blue-500/30 rounded-full blur-[50px] animate-pulse"
            style="animation-delay: 2s"></div>

        <div class="max-w-6xl w-full grid lg:grid-cols-2 gap-8 items-center relative z-10">

            <!-- Left Side - Welcome Section -->
            <div class="hidden lg:block">
                <div
                    class="bg-white/10 backdrop-blur-lg rounded-[2.5rem] shadow-2xl p-12 text-white relative overflow-hidden group border border-white/20 h-full">
                    <!-- Inner Gradient -->
                    <div
                        class="absolute inset-0 bg-gradient-to-br from-purple-600/80 via-pink-600/80 to-orange-500/80 opacity-90 group-hover:opacity-100 transition-opacity duration-700">
                    </div>

                    <!-- Decorative Elements -->
                    <div
                        class="absolute top-0 right-0 w-64 h-64 bg-white/20 rounded-full -mr-32 -mt-32 blur-3xl group-hover:bg-white/30 transition-all duration-700">
                    </div>
                    <div class="absolute bottom-0 left-0 w-48 h-48 bg-black/10 rounded-full -ml-24 -mb-24 blur-2xl"></div>

                    <!-- Floating shapes -->
                    <div class="absolute top-1/4 right-10 text-6xl animate-bounce delay-700 opacity-80 mix-blend-overlay"
                        style="animation-duration: 3s">✖️</div>
                    <div class="absolute bottom-1/4 left-10 text-6xl animate-bounce delay-100 opacity-80 mix-blend-overlay"
                        style="animation-duration: 4s">➗</div>

                    <div class="relative z-10">
                        <!-- Icon -->
                        <div
                            class="w-20 h-20 bg-white/20 backdrop-blur-xl rounded-2xl flex items-center justify-center text-5xl mb-6 shadow-lg ring-1 ring-white/40 animate-[wiggle_3s_ease-in-out_infinite]">
                            🎯
                        </div>

                        <!-- Text -->
                        <h1 class="text-5xl font-black mb-6 leading-tight tracking-tight drop-shadow-lg">Selamat Datang di
                            <br /> Play Math</h1>
                        <p class="text-xl text-white/95 mb-10 font-medium leading-relaxed max-w-md drop-shadow-md">
                            Belajar matematika jadi petualangan seru! Asah kemampuanmu dan jadilah juara. 🚀
                        </p>

                        <!-- Mascot/Illustration Placeholder -->
                        <div class="flex justify-center my-8 relative">
                            <div class="absolute inset-0 bg-white/30 blur-[60px] rounded-full transform scale-75"></div>
                            <div
                                class="w-full bg-white/10 backdrop-blur-md rounded-3xl p-6 border border-white/30 shadow-2xl relative transform hover:scale-105 transition-all duration-300">
                                <div class="flex items-center gap-4">
                                    <div class="text-6xl animate-pulse">👋</div>
                                    <div>
                                        <h3 class="text-2xl font-bold">Hai!</h3>
                                        <p class="text-white/90 font-medium">Siap lanjut main?</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Demo Credentials -->
                        <div class="mt-8 pt-8 border-t border-white/20">
                            <p class="text-xs font-bold uppercase tracking-widest text-white/70 mb-4">Demo Access</p>
                            <div class="grid grid-cols-2 gap-4">
                                <div
                                    class="bg-black/20 backdrop-blur-md rounded-xl p-4 border border-white/10 hover:bg-black/30 transition-colors cursor-help group/k">
                                    <p class="text-xs text-white/60 mb-1 group-hover/k:text-white/80 transition-colors">
                                        Email</p>
                                    <p class="font-bold text-sm tracking-wide font-mono">student@example.com</p>
                                </div>
                                <div
                                    class="bg-black/20 backdrop-blur-md rounded-xl p-4 border border-white/10 hover:bg-black/30 transition-colors cursor-help group/p">
                                    <p class="text-xs text-white/60 mb-1 group-hover/p:text-white/80 transition-colors">
                                        Password</p>
                                    <p class="font-bold text-sm tracking-wide font-mono">password123</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Login Form -->
            <div class="w-full">
                <div
                    class="bg-white/5 backdrop-blur-xl rounded-[2.5rem] shadow-2xl p-8 md:p-12 border border-white/10 relative overflow-hidden">

                    <!-- Glow effect background -->
                    <div
                        class="absolute top-0 right-0 w-64 h-64 bg-purple-500/20 rounded-full blur-[80px] -mr-32 -mt-32 pointer-events-none">
                    </div>

                    <!-- Header -->
                    <div class="text-center mb-10 relative z-10">
                        <div
                            class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-white/10 to-white/5 rounded-3xl mb-6 shadow-lg ring-1 ring-white/10 backdrop-blur-sm">
                            <span class="text-4xl drop-shadow-md">🔐</span>
                        </div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-purple-300 mb-3">Selamat Datang Kembali
                        </p>
                        <h2 class="text-4xl font-black text-white tracking-tight drop-shadow-lg">Login Akun Anda</h2>
                    </div>

                    <!-- Success Message -->
                    @if (session('success'))
                        <div
                            class="mb-6 rounded-2xl bg-green-500/20 border border-green-500/30 p-4 text-green-200 backdrop-blur-md flex items-center gap-3">
                            <span class="text-xl">✅</span>
                            <p class="font-semibold text-sm">{{ session('success') }}</p>
                        </div>
                    @endif

                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div class="mb-6 rounded-2xl bg-red-500/20 border border-red-500/30 p-4 text-red-200 backdrop-blur-md">
                            <div class="flex items-start gap-3">
                                <span class="text-xl mt-0.5">⚠️</span>
                                <div class="text-sm font-medium">
                                    @foreach ($errors->all() as $error)
                                        <p>{{ $error }}</p>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Login Form -->
                    <form method="POST" action="{{ route('login') }}" class="space-y-6 relative z-10">
                        @csrf

                        <!-- Email Field -->
                        <div class="space-y-2 group">
                            <label for="email"
                                class="text-sm font-bold text-gray-300 ml-1 group-focus-within:text-purple-300 transition-colors">
                                Email Address
                            </label>
                            <div class="relative">
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                                    class="w-full px-5 py-4 rounded-2xl border border-white/10 bg-black/40 text-white placeholder-gray-500 focus:border-purple-500 focus:bg-black/60 focus:ring-4 focus:ring-purple-500/20 transition-all duration-300 outline-none font-medium peer pl-12"
                                    placeholder="nama@email.com">
                                <div
                                    class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 peer-focus:text-purple-400 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div class="space-y-2 group">
                            <label for="password"
                                class="text-sm font-bold text-gray-300 ml-1 group-focus-within:text-purple-300 transition-colors">
                                Password
                            </label>
                            <div class="relative">
                                <input type="password" id="password" name="password" required
                                    class="w-full px-5 py-4 rounded-2xl border border-white/10 bg-black/40 text-white placeholder-gray-500 focus:border-purple-500 focus:bg-black/60 focus:ring-4 focus:ring-purple-500/20 transition-all duration-300 outline-none font-medium peer pl-12"
                                    placeholder="••••••••">
                                <div
                                    class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 peer-focus:text-purple-400 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="flex items-center justify-between pt-2">
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <div class="relative flex items-center">
                                    <input type="checkbox" id="remember" name="remember" class="peer sr-only"
                                        @checked(old('remember'))>
                                    <div
                                        class="w-5 h-5 border-2 border-gray-500 rounded peer-checked:bg-purple-500 peer-checked:border-purple-500 transition-all">
                                    </div>
                                    <svg class="absolute w-3 h-3 text-white hidden peer-checked:block left-1 top-1 pointer-events-none"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <span
                                    class="text-sm font-medium text-gray-400 group-hover:text-gray-300 transition-colors">Ingat
                                    saya</span>
                            </label>
                            <a href="#" class="text-sm font-bold text-purple-400 hover:text-purple-300 transition-colors">
                                Lupa password?
                            </a>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                            class="group relative w-full overflow-hidden rounded-2xl bg-gradient-to-r from-purple-600 via-pink-600 to-orange-500 p-[2px] transition-all hover:scale-[1.02] active:scale-95 shadow-lg shadow-purple-500/25 mt-4">
                            <div
                                class="relative rounded-2xl bg-gray-900/50 backdrop-blur-sm px-6 py-4 transition-all group-hover:bg-transparent">
                                <span
                                    class="flex items-center justify-center gap-3 font-bold text-white text-lg tracking-wide">
                                    <span>🚀</span> Login Sekarang
                                </span>
                            </div>
                        </button>

                        <!-- Register Link -->
                        <p class="text-center text-sm text-gray-500 pt-4">
                            Belum punya akun?
                            <a href="{{ route('register') }}"
                                class="font-bold text-purple-400 hover:text-purple-300 hover:underline transition-all">
                                Daftar di sini
                            </a>
                        </p>
                    </form>

                    <!-- Mobile Demo Credentials -->
                    <div class="lg:hidden mt-8 pt-6 border-t border-white/10">
                        <p class="text-center text-xs font-bold uppercase tracking-widest text-gray-500 mb-4">Demo
                            Credentials</p>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-white/5 rounded-xl p-3 text-center border border-white/5">
                                <p class="text-[10px] text-gray-500 mb-1">Email</p>
                                <p class="font-bold text-xs text-purple-300 font-mono">student@example.com</p>
                            </div>
                            <div class="bg-white/5 rounded-xl p-3 text-center border border-white/5">
                                <p class="text-[10px] text-gray-500 mb-1">Password</p>
                                <p class="font-bold text-xs text-pink-300 font-mono">password123</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes wiggle {

            0%,
            100% {
                transform: rotate(-3deg);
            }

            50% {
                transform: rotate(3deg);
            }
        }
    </style>
@endsection