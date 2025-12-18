@extends('layouts.app')

@section('title', 'Login - Play Math')

@section('content')
    <div
        class="min-h-screen flex items-center justify-center py-12 px-4 bg-gradient-to-br from-purple-100 via-pink-100 to-blue-100 dark:from-gray-900 dark:via-purple-900 dark:to-blue-900">
        <div class="max-w-6xl w-full grid lg:grid-cols-2 gap-8 items-center">

            <!-- Left Side - Welcome Section -->
            <div class="hidden lg:block">
                <div
                    class="bg-gradient-to-br from-purple-600 via-pink-600 to-orange-600 rounded-3xl shadow-2xl p-12 text-white relative overflow-hidden">
                    <!-- Decorative Elements -->
                    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>
                    <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full -ml-24 -mb-24"></div>

                    <div class="relative z-10">
                        <!-- Icon -->
                        <div
                            class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center text-5xl mb-6 animate-bounce">
                            🎯
                        </div>

                        <!-- Text -->
                        <h1 class="text-4xl font-bold mb-4">Selamat Datang di Play Math</h1>
                        <p class="text-xl opacity-95 mb-8">
                            Belajar dan tantang kemampuan matematikamu.
                        </p>

                        <!-- Mascot/Illustration Placeholder -->
                        <div class="flex justify-center my-8">
                            <div
                                class="w-64 h-64 bg-white/10 backdrop-blur-sm rounded-3xl flex items-center justify-center">
                                <div class="text-center">
                                    <div class="text-8xl mb-4 animate-bounce">👋</div>
                                    <p class="text-2xl font-bold">Hai!</p>
                                    <p class="text-lg opacity-90">Siap lanjut main?</p>
                                </div>
                            </div>
                        </div>

                        <!-- Demo Credentials -->
                        <div class="grid grid-cols-2 gap-4 mt-8">
                            <div class="bg-white/15 backdrop-blur-sm rounded-xl p-4">
                                <p class="text-sm opacity-80 mb-1">Demo Email</p>
                                <p class="font-bold text-lg">student@example.com</p>
                            </div>
                            <div class="bg-white/15 backdrop-blur-sm rounded-xl p-4">
                                <p class="text-sm opacity-80 mb-1">Demo Password</p>
                                <p class="font-bold text-lg">password123</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Login Form -->
            <div class="w-full">
                <div
                    class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl p-8 md:p-12 border-4 border-purple-200 dark:border-purple-700">
                    <!-- Header -->
                    <div class="text-center mb-8">
                        <div
                            class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl mb-4 shadow-lg">
                            <span class="text-3xl">🔐</span>
                        </div>
                        <p class="text-sm font-bold uppercase tracking-wide text-purple-600 dark:text-purple-400 mb-2">MASUK
                        </p>
                        <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Login Akun Anda</h2>
                    </div>

                    <!-- Success Message -->
                    @if (session('success'))
                        <div class="mb-6 rounded-2xl bg-gradient-to-r from-green-500 to-emerald-500 p-4 text-white shadow-lg">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">✅</span>
                                <p class="font-semibold">{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div class="mb-6 rounded-2xl bg-gradient-to-r from-red-500 to-pink-500 p-4 text-white shadow-lg">
                            <div class="flex items-start gap-3">
                                <span class="text-2xl">⚠️</span>
                                <div>
                                    @foreach ($errors->all() as $error)
                                        <p class="font-semibold">{{ $error }}</p>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Login Form -->
                    <form method="POST" action="{{ route('login') }}" class="space-y-6">
                        @csrf

                        <!-- Email Field -->
                        <div>
                            <label for="email" class="block text-sm font-bold text-gray-700 dark:text-gray-200 mb-2">
                                📧 Email
                            </label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                                class="w-full px-4 py-3 rounded-xl border-3 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:border-purple-500 focus:ring-4 focus:ring-purple-200 dark:focus:ring-purple-800 transition-all duration-300"
                                placeholder="nama@email.com">
                            @error('email')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password Field -->
                        <div>
                            <label for="password" class="block text-sm font-bold text-gray-700 dark:text-gray-200 mb-2">
                                🔒 Password
                            </label>
                            <input type="password" id="password" name="password" required
                                class="w-full px-4 py-3 rounded-xl border-3 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:border-purple-500 focus:ring-4 focus:ring-purple-200 dark:focus:ring-purple-800 transition-all duration-300"
                                placeholder="Masukkan password Anda">
                            @error('password')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" id="remember" name="remember"
                                    class="w-5 h-5 rounded border-gray-300 text-purple-600 focus:ring-purple-500"
                                    @checked(old('remember'))>
                                <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Ingat saya</span>
                            </label>
                            <a href="#"
                                class="text-sm font-bold text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 transition-colors">
                                Lupa password?
                            </a>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                            class="w-full py-4 px-6 bg-gradient-to-r from-purple-600 via-pink-600 to-orange-600 text-white rounded-2xl font-bold text-lg shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300 active:scale-95">
                            <span class="flex items-center justify-center gap-2">
                                <span>🚀</span>
                                <span>Login</span>
                            </span>
                        </button>

                        <!-- Register Link -->
                        <p class="text-center text-sm text-gray-600 dark:text-gray-400">
                            Belum punya akun?
                            <a href="{{ route('register') }}"
                                class="font-bold text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 transition-colors">
                                Daftar di sini
                            </a>
                        </p>
                    </form>

                    <!-- Mobile Demo Credentials -->
                    <div class="lg:hidden mt-8 pt-8 border-t-2 border-gray-200 dark:border-gray-700">
                        <p class="text-center text-sm font-bold text-gray-600 dark:text-gray-400 mb-4">Demo Credentials:</p>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-purple-50 dark:bg-purple-900/30 rounded-xl p-3 text-center">
                                <p class="text-xs text-gray-600 dark:text-gray-400 mb-1">Email</p>
                                <p class="font-bold text-sm text-purple-600 dark:text-purple-400">student@example.com</p>
                            </div>
                            <div class="bg-pink-50 dark:bg-pink-900/30 rounded-xl p-3 text-center">
                                <p class="text-xs text-gray-600 dark:text-gray-400 mb-1">Password</p>
                                <p class="font-bold text-sm text-pink-600 dark:text-pink-400">password123</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection