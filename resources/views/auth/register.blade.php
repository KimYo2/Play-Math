@extends('layouts.app')

@section('title', 'Register - Play Math')

@section('content')
    <div
        class="min-h-screen flex items-center justify-center py-12 px-4 bg-gradient-to-br from-blue-100 via-purple-100 to-pink-100 dark:from-gray-900 dark:via-blue-900 dark:to-purple-900">
        <div class="max-w-6xl w-full grid lg:grid-cols-2 gap-8 items-center">

            <!-- Left Side - Welcome Section -->
            <div class="hidden lg:block">
                <div
                    class="bg-gradient-to-br from-blue-600 via-purple-600 to-pink-600 rounded-3xl shadow-2xl p-12 text-white relative overflow-hidden">
                    <!-- Decorative Elements -->
                    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>
                    <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full -ml-24 -mb-24"></div>

                    <div class="relative z-10">
                        <!-- Icon -->
                        <div
                            class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center text-5xl mb-6 animate-bounce">
                            ✨
                        </div>

                        <!-- Text -->
                        <h1 class="text-4xl font-bold mb-4">Gabung Play Math</h1>
                        <p class="text-xl opacity-95 mb-8">
                            Belajar interaktif, quiz seru, dan leaderboard kompetitif!
                        </p>

                        <!-- Mascot/Illustration Placeholder -->
                        <div class="flex justify-center my-8">
                            <div
                                class="w-64 h-64 bg-white/10 backdrop-blur-sm rounded-3xl flex items-center justify-center">
                                <div class="text-center">
                                    <div class="text-8xl mb-4 animate-bounce">🎓</div>
                                    <p class="text-2xl font-bold">Ayo Mulai!</p>
                                    <p class="text-lg opacity-90">Belajar jadi seru!</p>
                                </div>
                            </div>
                        </div>

                        <!-- Benefits -->
                        <div class="grid grid-cols-2 gap-4 mt-8">
                            <div class="bg-white/15 backdrop-blur-sm rounded-xl p-4">
                                <div class="text-3xl mb-2">🎮</div>
                                <p class="font-bold">Quiz Interaktif</p>
                                <p class="text-sm opacity-80">Belajar sambil main</p>
                            </div>
                            <div class="bg-white/15 backdrop-blur-sm rounded-xl p-4">
                                <div class="text-3xl mb-2">🏆</div>
                                <p class="font-bold">Leaderboard</p>
                                <p class="text-sm opacity-80">Raih peringkat 1</p>
                            </div>
                            <div class="bg-white/15 backdrop-blur-sm rounded-xl p-4">
                                <div class="text-3xl mb-2">⭐</div>
                                <p class="font-bold">Badges</p>
                                <p class="text-sm opacity-80">Kumpulkan semua</p>
                            </div>
                            <div class="bg-white/15 backdrop-blur-sm rounded-xl p-4">
                                <div class="text-3xl mb-2">📚</div>
                                <p class="font-bold">Materi Lengkap</p>
                                <p class="text-sm opacity-80">SD & SMP</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Register Form -->
            <div class="w-full">
                <div
                    class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl p-8 md:p-12 border-4 border-blue-200 dark:border-blue-700">
                    <!-- Header -->
                    <div class="text-center mb-8">
                        <div
                            class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-500 to-purple-500 rounded-2xl mb-4 shadow-lg">
                            <span class="text-3xl">📝</span>
                        </div>
                        <p class="text-sm font-bold uppercase tracking-wide text-blue-600 dark:text-blue-400 mb-2">DAFTAR
                        </p>
                        <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Buat Akun Baru</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">Gratis untuk semua siswa SD & SMP!</p>
                    </div>

                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div class="mb-6 rounded-2xl bg-gradient-to-r from-red-500 to-pink-500 p-4 text-white shadow-lg">
                            <div class="flex items-start gap-3">
                                <span class="text-2xl">⚠️</span>
                                <div>
                                    <p class="font-bold mb-2">Terjadi kesalahan:</p>
                                    <ul class="list-disc list-inside space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <li class="text-sm">{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Register Form -->
                    <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                        @csrf

                        <!-- Name Field -->
                        <div>
                            <label for="name" class="block text-sm font-bold text-gray-700 dark:text-gray-200 mb-2">
                                👤 Nama Lengkap
                            </label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                class="w-full px-4 py-3 rounded-xl border-3 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:border-blue-500 focus:ring-4 focus:ring-blue-200 dark:focus:ring-blue-800 transition-all duration-300"
                                placeholder="Masukkan nama lengkap kamu">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email Field -->
                        <div>
                            <label for="email" class="block text-sm font-bold text-gray-700 dark:text-gray-200 mb-2">
                                📧 Email
                            </label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                class="w-full px-4 py-3 rounded-xl border-3 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:border-blue-500 focus:ring-4 focus:ring-blue-200 dark:focus:ring-blue-800 transition-all duration-300"
                                placeholder="nama@email.com">
                            @error('email')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kelas Field -->
                        <div>
                            <label for="kelas" class="block text-sm font-bold text-gray-700 dark:text-gray-200 mb-2">
                                🎓 Kelas
                            </label>
                            <select id="kelas" name="kelas" required
                                class="w-full px-4 py-3 rounded-xl border-3 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:border-blue-500 focus:ring-4 focus:ring-blue-200 dark:focus:ring-blue-800 transition-all duration-300">
                                <option value="">-- Pilih Kelas --</option>
                                <optgroup label="🏫 SD (Sekolah Dasar)">
                                    <option value="SD4" @selected(old('kelas') === 'SD4')>SD Kelas 4</option>
                                    <option value="SD5" @selected(old('kelas') === 'SD5')>SD Kelas 5</option>
                                    <option value="SD6" @selected(old('kelas') === 'SD6')>SD Kelas 6</option>
                                </optgroup>
                                <optgroup label="🏫 SMP (Sekolah Menengah Pertama)">
                                    <option value="SMP7" @selected(old('kelas') === 'SMP7')>SMP Kelas 7</option>
                                    <option value="SMP8" @selected(old('kelas') === 'SMP8')>SMP Kelas 8</option>
                                    <option value="SMP9" @selected(old('kelas') === 'SMP9')>SMP Kelas 9</option>
                                </optgroup>
                            </select>
                            @error('kelas')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password Field -->
                        <div>
                            <label for="password" class="block text-sm font-bold text-gray-700 dark:text-gray-200 mb-2">
                                🔒 Password
                            </label>
                            <input type="password" id="password" name="password" required
                                class="w-full px-4 py-3 rounded-xl border-3 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:border-blue-500 focus:ring-4 focus:ring-blue-200 dark:focus:ring-blue-800 transition-all duration-300"
                                placeholder="Minimal 8 karakter">
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400 flex items-center gap-1">
                                <span>💡</span>
                                <span>Gunakan kombinasi huruf dan angka</span>
                            </p>
                            @error('password')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password Confirmation Field -->
                        <div>
                            <label for="password_confirmation"
                                class="block text-sm font-bold text-gray-700 dark:text-gray-200 mb-2">
                                🔐 Konfirmasi Password
                            </label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                class="w-full px-4 py-3 rounded-xl border-3 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:border-blue-500 focus:ring-4 focus:ring-blue-200 dark:focus:ring-blue-800 transition-all duration-300"
                                placeholder="Ulangi password kamu">
                            @error('password_confirmation')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                            class="w-full py-4 px-6 bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 text-white rounded-2xl font-bold text-lg shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300 active:scale-95 mt-6">
                            <span class="flex items-center justify-center gap-2">
                                <span>✨</span>
                                <span>Daftar Sekarang</span>
                                <span>🚀</span>
                            </span>
                        </button>

                        <!-- Login Link -->
                        <p class="text-center text-sm text-gray-600 dark:text-gray-400 pt-4">
                            Sudah punya akun?
                            <a href="{{ route('login') }}"
                                class="font-bold text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 transition-colors">
                                Login di sini
                            </a>
                        </p>
                    </form>

                    <!-- Mobile Benefits -->
                    <div class="lg:hidden mt-8 pt-8 border-t-2 border-gray-200 dark:border-gray-700">
                        <p class="text-center text-sm font-bold text-gray-600 dark:text-gray-400 mb-4">Kenapa Harus Daftar?
                        </p>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-blue-50 dark:bg-blue-900/30 rounded-xl p-3 text-center">
                                <div class="text-2xl mb-1">🎮</div>
                                <p class="text-xs font-bold text-blue-600 dark:text-blue-400">Quiz Interaktif</p>
                            </div>
                            <div class="bg-purple-50 dark:bg-purple-900/30 rounded-xl p-3 text-center">
                                <div class="text-2xl mb-1">🏆</div>
                                <p class="text-xs font-bold text-purple-600 dark:text-purple-400">Leaderboard</p>
                            </div>
                            <div class="bg-pink-50 dark:bg-pink-900/30 rounded-xl p-3 text-center">
                                <div class="text-2xl mb-1">⭐</div>
                                <p class="text-xs font-bold text-pink-600 dark:text-pink-400">Badges</p>
                            </div>
                            <div class="bg-green-50 dark:bg-green-900/30 rounded-xl p-3 text-center">
                                <div class="text-2xl mb-1">📚</div>
                                <p class="text-xs font-bold text-green-600 dark:text-green-400">Materi Lengkap</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection