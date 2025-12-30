@extends('layouts.app')

@section('title', 'Register - Play Math')

@section('content')
    <div
        class="min-h-screen flex items-center justify-center py-12 px-4 relative overflow-hidden font-sans selection:bg-blue-500 selection:text-white">

        <!-- Additional floating elements for depth -->
        <div class="absolute top-20 right-[10%] w-32 h-32 bg-purple-500/30 rounded-full blur-[40px] animate-pulse"></div>
        <div class="absolute bottom-10 left-[10%] w-40 h-40 bg-blue-500/30 rounded-full blur-[50px] animate-pulse"
            style="animation-delay: 2s"></div>

        <div class="max-w-7xl w-full grid lg:grid-cols-2 gap-8 items-center relative z-10">

            <!-- Left Side - Welcome Section -->
            <div class="hidden lg:block">
                <div
                    class="bg-white/10 backdrop-blur-lg rounded-[2.5rem] shadow-2xl p-12 text-white relative overflow-hidden group border border-white/20 h-full flex flex-col justify-between">
                    <!-- Inner Gradient -->
                    <div
                        class="absolute inset-0 bg-gradient-to-br from-blue-600/80 via-purple-600/80 to-pink-500/80 opacity-90 group-hover:opacity-100 transition-opacity duration-700">
                    </div>

                    <!-- Decorative Elements -->
                    <div
                        class="absolute top-0 right-0 w-64 h-64 bg-white/20 rounded-full -mr-32 -mt-32 blur-3xl group-hover:bg-white/30 transition-all duration-700">
                    </div>

                    <div class="relative z-10">
                        <!-- Icon -->
                        <div
                            class="w-20 h-20 bg-white/20 backdrop-blur-xl rounded-2xl flex items-center justify-center text-5xl mb-6 shadow-lg ring-1 ring-white/40 animate-bounce">
                            ✨
                        </div>

                        <!-- Text -->
                        <h1 class="text-5xl font-black mb-6 leading-tight tracking-tight drop-shadow-lg">Gabung Komunitas
                            <br /> Play Math</h1>
                        <p class="text-xl text-white/95 mb-10 font-medium leading-relaxed max-w-lg drop-shadow-md">
                            Dapatkan akses ke ribuan soal interaktif, quiz seru, dan kejar posisi teratas di leaderboard! 🏆
                        </p>

                        <!-- Features Grid -->
                        <div class="grid grid-cols-2 gap-4 mt-8">
                            <div
                                class="bg-black/20 backdrop-blur-md rounded-2xl p-5 border border-white/10 hover:bg-black/30 transition-all hover:-translate-y-1">
                                <div class="text-3xl mb-3">🎮</div>
                                <h3 class="font-bold text-lg mb-1">Interactive Quiz</h3>
                                <p class="text-sm text-white/70">Belajar sambil bermain game</p>
                            </div>
                            <div
                                class="bg-black/20 backdrop-blur-md rounded-2xl p-5 border border-white/10 hover:bg-black/30 transition-all hover:-translate-y-1">
                                <div class="text-3xl mb-3">📊</div>
                                <h3 class="font-bold text-lg mb-1">Live Tracking</h3>
                                <p class="text-sm text-white/70">Pantau perkembanganmu</p>
                            </div>
                            <div
                                class="bg-black/20 backdrop-blur-md rounded-2xl p-5 border border-white/10 hover:bg-black/30 transition-all hover:-translate-y-1">
                                <div class="text-3xl mb-3">🏅</div>
                                <h3 class="font-bold text-lg mb-1">Badges</h3>
                                <p class="text-sm text-white/70">Koleksi prestasi unik</p>
                            </div>
                            <div
                                class="bg-black/20 backdrop-blur-md rounded-2xl p-5 border border-white/10 hover:bg-black/30 transition-all hover:-translate-y-1">
                                <div class="text-3xl mb-3">🌍</div>
                                <h3 class="font-bold text-lg mb-1">Community</h3>
                                <p class="text-sm text-white/70">Bersaing dengan teman</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Register Form -->
            <div class="w-full">
                <div
                    class="bg-white/5 backdrop-blur-xl rounded-[2.5rem] shadow-2xl p-8 md:p-12 border border-white/10 relative overflow-hidden">

                    <!-- Glow effect -->
                    <div
                        class="absolute top-0 right-0 w-64 h-64 bg-blue-500/20 rounded-full blur-[80px] -mr-32 -mt-32 pointer-events-none">
                    </div>

                    <!-- Header -->
                    <div class="text-center mb-8 relative z-10">
                        <div
                            class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-white/10 to-white/5 rounded-3xl mb-4 shadow-lg ring-1 ring-white/10 backdrop-blur-sm">
                            <span class="text-4xl drop-shadow-md">📝</span>
                        </div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-blue-300 mb-2">Buat Akun Baru</p>
                        <h2 class="text-3xl font-black text-white tracking-tight drop-shadow-lg">Gratis untuk Siswa!</h2>
                    </div>

                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div
                            class="mb-6 rounded-2xl bg-red-500/20 border border-red-500/30 p-4 text-red-200 backdrop-blur-md relative z-10">
                            <div class="flex items-start gap-3">
                                <span class="text-xl mt-0.5">⚠️</span>
                                <div class="text-sm font-medium">
                                    <p class="font-bold mb-1">Ups, ada yang kurang pas:</p>
                                    <ul class="list-disc list-inside space-y-1 opacity-90">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Register Form -->
                    <form method="POST" action="{{ route('register.store') }}" class="space-y-5 relative z-10">
                        @csrf

                        <!-- Name Field -->
                        <div class="space-y-1 group">
                            <label for="name"
                                class="text-xs font-bold uppercase tracking-wider text-gray-400 ml-1 group-focus-within:text-blue-300 transition-colors">Nama
                                Lengkap</label>
                            <div class="relative">
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                    class="w-full px-5 py-3.5 rounded-xl border border-white/10 bg-black/40 text-white placeholder-gray-500 focus:border-blue-500 focus:bg-black/60 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 outline-none font-medium peer pl-11"
                                    placeholder="Cth: Budi Santoso">
                                <div
                                    class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 peer-focus:text-blue-400 transition-colors">
                                    <span class="text-lg">👤</span>
                                </div>
                            </div>
                        </div>

                        <!-- Email Field -->
                        <div class="space-y-1 group">
                            <label for="email"
                                class="text-xs font-bold uppercase tracking-wider text-gray-400 ml-1 group-focus-within:text-blue-300 transition-colors">Email
                                Address</label>
                            <div class="relative">
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                    class="w-full px-5 py-3.5 rounded-xl border border-white/10 bg-black/40 text-white placeholder-gray-500 focus:border-blue-500 focus:bg-black/60 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 outline-none font-medium peer pl-11"
                                    placeholder="nama@email.com">
                                <div
                                    class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 peer-focus:text-blue-400 transition-colors">
                                    <span class="text-lg">📧</span>
                                </div>
                            </div>
                        </div>

                        <!-- Kelas Field (Custom Select) -->
                        <div class="space-y-1 group">
                            <label for="kelas"
                                class="text-xs font-bold uppercase tracking-wider text-gray-400 ml-1 group-focus-within:text-blue-300 transition-colors">Kelas</label>
                            <div class="relative">
                                <select id="kelas" name="kelas" required
                                    class="w-full px-5 py-3.5 rounded-xl border border-white/10 bg-black/40 text-white placeholder-gray-500 focus:border-blue-500 focus:bg-black/60 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 outline-none font-bold peer pl-11 appearance-none cursor-pointer">
                                    <option value="" class="bg-gray-800 text-gray-400">-- Pilih Kelas --</option>
                                    <optgroup label="🏫 SD (Sekolah Dasar)" class="bg-gray-800 text-white font-bold">
                                        <option value="SD4" @selected(old('kelas') === 'SD4')
                                            class="bg-gray-800 text-white p-2">SD Kelas 4</option>
                                        <option value="SD5" @selected(old('kelas') === 'SD5')
                                            class="bg-gray-800 text-white p-2">SD Kelas 5</option>
                                        <option value="SD6" @selected(old('kelas') === 'SD6')
                                            class="bg-gray-800 text-white p-2">SD Kelas 6</option>
                                    </optgroup>
                                    <optgroup label="🏫 SMP (Sekolah Menengah Pertama)"
                                        class="bg-gray-800 text-white font-bold">
                                        <option value="SMP7" @selected(old('kelas') === 'SMP7')
                                            class="bg-gray-800 text-white p-2">SMP Kelas 7</option>
                                        <option value="SMP8" @selected(old('kelas') === 'SMP8')
                                            class="bg-gray-800 text-white p-2">SMP Kelas 8</option>
                                        <option value="SMP9" @selected(old('kelas') === 'SMP9')
                                            class="bg-gray-800 text-white p-2">SMP Kelas 9</option>
                                    </optgroup>
                                </select>
                                <div
                                    class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 peer-focus:text-blue-400 transition-colors">
                                    <span class="text-lg">🎓</span>
                                </div>
                                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                                    ▼
                                </div>
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div class="space-y-1 group">
                            <label for="password"
                                class="text-xs font-bold uppercase tracking-wider text-gray-400 ml-1 group-focus-within:text-blue-300 transition-colors">Password</label>
                            <div class="relative">
                                <input type="password" id="password" name="password" required
                                    class="w-full px-5 py-3.5 rounded-xl border border-white/10 bg-black/40 text-white placeholder-gray-500 focus:border-blue-500 focus:bg-black/60 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 outline-none font-medium peer pl-11"
                                    placeholder="Minimal 8 karakter">
                                <div
                                    class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 peer-focus:text-blue-400 transition-colors">
                                    <span class="text-lg">🔒</span>
                                </div>
                            </div>
                        </div>

                        <!-- Password Confirmation -->
                        <div class="space-y-1 group">
                            <label for="password_confirmation"
                                class="text-xs font-bold uppercase tracking-wider text-gray-400 ml-1 group-focus-within:text-blue-300 transition-colors">Konfirmasi
                                Password</label>
                            <div class="relative">
                                <input type="password" id="password_confirmation" name="password_confirmation" required
                                    class="w-full px-5 py-3.5 rounded-xl border border-white/10 bg-black/40 text-white placeholder-gray-500 focus:border-blue-500 focus:bg-black/60 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 outline-none font-medium peer pl-11"
                                    placeholder="Ulangi password">
                                <div
                                    class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 peer-focus:text-blue-400 transition-colors">
                                    <span class="text-lg">🔐</span>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                            class="group relative w-full overflow-hidden rounded-2xl bg-gradient-to-r from-blue-600 via-purple-600 to-pink-500 p-[2px] transition-all hover:scale-[1.02] active:scale-95 shadow-lg shadow-purple-500/25 mt-4">
                            <div
                                class="relative rounded-2xl bg-gray-900/50 backdrop-blur-sm px-6 py-4 transition-all group-hover:bg-transparent">
                                <span
                                    class="flex items-center justify-center gap-3 font-bold text-white text-lg tracking-wide">
                                    <span>🚀</span> Daftar Sekarang
                                </span>
                            </div>
                        </button>

                        <!-- Login Link -->
                        <p class="text-center text-sm text-gray-500 pt-2">
                            Sudah punya akun?
                            <a href="{{ route('login') }}"
                                class="font-bold text-blue-400 hover:text-blue-300 hover:underline transition-all">
                                Login di sini
                            </a>
                        </p>
                    </form>

                    <!-- Mobile Benefits (Hidden on Desktop) -->
                    <div class="lg:hidden mt-8 pt-6 border-t border-white/10">
                        <p class="text-center text-xs font-bold uppercase tracking-widest text-gray-500 mb-4">Fitur Keren
                        </p>
                        <div class="grid grid-cols-4 gap-2">
                            <div class="bg-white/5 rounded-xl p-2 text-center border border-white/5">
                                <div class="text-lg">🎮</div>
                            </div>
                            <div class="bg-white/5 rounded-xl p-2 text-center border border-white/5">
                                <div class="text-lg">🏆</div>
                            </div>
                            <div class="bg-white/5 rounded-xl p-2 text-center border border-white/5">
                                <div class="text-lg">⭐</div>
                            </div>
                            <div class="bg-white/5 rounded-xl p-2 text-center border border-white/5">
                                <div class="text-lg">📚</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection