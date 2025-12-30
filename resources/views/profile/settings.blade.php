@extends('layouts.app')

@section('title', 'Pengaturan Akun - Play Math')@section('content')
@php($tab = $activeTab ?? 'profile')
<div class="relative font-sans selection:bg-purple-500 selection:text-white">

    <div class="mx-auto max-w-6xl px-4 py-8">
        <!-- Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <div class="p-2 rounded-xl bg-purple-500/20 text-purple-400">
                        ⚙️
                    </div>
                    <h1 class="text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-white to-purple-200 drop-shadow-sm">
                        Pengaturan Akun
                    </h1>
                </div>
                <p class="text-white/70 ml-1">Kelola data profil, keamanan, dan preferensi aplikasi</p>
            </div>
            <a href="{{ route('profile.show') }}" class="group inline-flex items-center gap-2 rounded-xl bg-white/10 px-5 py-3 text-sm font-bold text-white border border-white/20 hover:bg-white/20 hover:scale-105 transition-all duration-300 backdrop-blur-md shadow-lg">
                <span class="group-hover:-translate-x-1 transition-transform">←</span>
                Kembali ke Profil
            </a>
        </div>

        {{-- Alert success --}}
        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-green-500/30 bg-green-500/20 px-6 py-4 text-green-100 shadow-[0_0_20px_rgba(34,197,94,0.2)] backdrop-blur-md animate-bounce-slight flex items-center gap-3">
                <span class="text-xl">✅</span>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        @endif

        {{-- Alert errors --}}
        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-500/30 bg-red-500/20 px-6 py-4 text-red-100 shadow-[0_0_20px_rgba(239,68,68,0.2)] backdrop-blur-md">
                <div class="flex items-center gap-3 font-bold mb-2">
                    <span class="text-xl">⚠️</span>
                    Periksa kembali input Anda:
                </div>
                <ul class="list-disc space-y-1 pl-11 text-sm opacity-90">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex flex-col lg:flex-row gap-8" x-data="{ tab: '{{ $tab }}' }" x-init="$watch('tab', (v) => localStorage.setItem('settings_tab', v)); tab = localStorage.getItem('settings_tab') || tab;">
            
            <!-- Sidebar Tabs -->
            <div class="w-full lg:w-72 flex-shrink-0">
                <div class="sticky top-24 rounded-3xl border border-white/20 bg-white/10 backdrop-blur-xl p-4 shadow-xl overflow-hidden">
                    <nav class="space-y-2">
                        <button @click="tab = 'profile'" 
                                :class="tab === 'profile' ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-lg scale-105 border-blue-400/50' : 'text-white/70 hover:bg-white/10 hover:text-white border-transparent'"
                                class="w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-bold transition-all duration-300 border border-white/5">
                            <span class="text-lg">👤</span>
                            Profil Saya
                        </button>
                        <button @click="tab = 'password'" 
                                :class="tab === 'password' ? 'bg-gradient-to-r from-amber-500 to-orange-600 text-white shadow-lg scale-105 border-amber-400/50' : 'text-white/70 hover:bg-white/10 hover:text-white border-transparent'"
                                class="w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-bold transition-all duration-300 border border-white/5">
                            <span class="text-lg">🔒</span>
                            Ganti Password
                        </button>
                        <button @click="tab = 'preferences'" 
                                :class="tab === 'preferences' ? 'bg-gradient-to-r from-purple-500 to-pink-600 text-white shadow-lg scale-105 border-purple-400/50' : 'text-white/70 hover:bg-white/10 hover:text-white border-transparent'"
                                class="w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-bold transition-all duration-300 border border-white/5">
                            <span class="text-lg">🎨</span>
                            Tampilan & Preferensi
                        </button>
                        <hr class="border-white/10 my-2">
                        <button @click="tab = 'danger'" 
                                :class="tab === 'danger' ? 'bg-gradient-to-r from-red-600 to-red-700 text-white shadow-lg scale-105 border-red-500/50' : 'text-red-400 hover:bg-red-500/10 hover:text-red-300 border-transparent'"
                                class="w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-bold transition-all duration-300 border border-white/5">
                            <span class="text-lg">⚠️</span>
                            Area Berbahaya
                        </button>
                    </nav>
                </div>
            </div>

            <!-- Content Area -->
            <div class="flex-1">
                
                {{-- Form Profil --}}
                <div x-show="tab === 'profile'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                     class="rounded-3xl border border-white/20 bg-white/10 backdrop-blur-xl p-6 md:p-8 shadow-2xl relative overflow-hidden">
                    
                    <div class="absolute top-0 right-0 -mt-10 -mr-10 w-32 h-32 bg-blue-500/20 rounded-full blur-xl"></div>

                    <div class="flex items-center gap-4 mb-8 relative z-10">
                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-2xl shadow-lg ring-4 ring-white/10">
                            👤
                        </div>
                        <div>
                            <h2 class="text-2xl font-black text-white">Informasi Profil</h2>
                            <p class="text-white/60 text-sm mt-1">Update data diri kamu disini.</p>
                        </div>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST" class="space-y-6 relative z-10">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="name" class="block text-sm font-bold text-blue-200 mb-2 ml-1">Nama Lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                                   class="w-full rounded-xl border border-white/20 bg-black/20 px-5 py-3 text-white placeholder-white/30 focus:border-blue-500 focus:bg-black/40 focus:ring-2 focus:ring-blue-500/50 transition-all outline-none">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-bold text-blue-200 mb-2 ml-1">Alamat Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                                   class="w-full rounded-xl border border-white/20 bg-black/20 px-5 py-3 text-white placeholder-white/30 focus:border-blue-500 focus:bg-black/40 focus:ring-2 focus:ring-blue-500/50 transition-all outline-none">
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/30 hover:shadow-blue-600/50 hover:scale-[1.02] active:scale-[0.98] transition-all duration-200">
                                <span>💾</span> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Form Password --}}
                <div x-show="tab === 'password'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                     class="rounded-3xl border border-white/20 bg-white/10 backdrop-blur-xl p-6 md:p-8 shadow-2xl relative overflow-hidden">
                    
                    <div class="absolute top-0 right-0 -mt-10 -mr-10 w-32 h-32 bg-amber-500/20 rounded-full blur-xl"></div>

                    <div class="flex items-center gap-4 mb-8 relative z-10">
                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 text-2xl shadow-lg ring-4 ring-white/10">
                            🔒
                        </div>
                        <div>
                            <h2 class="text-2xl font-black text-white">Ganti Password</h2>
                            <p class="text-white/60 text-sm mt-1">Jaga keamanan akunmu dengan password yang kuat.</p>
                        </div>
                    </div>

                    <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-6 relative z-10">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="current_password" class="block text-sm font-bold text-amber-200 mb-2 ml-1">Password Saat Ini</label>
                            <input type="password" id="current_password" name="current_password" required
                                   class="w-full rounded-xl border border-white/20 bg-black/20 px-5 py-3 text-white placeholder-white/30 focus:border-amber-500 focus:bg-black/40 focus:ring-2 focus:ring-amber-500/50 transition-all outline-none">
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-bold text-amber-200 mb-2 ml-1">Password Baru</label>
                            <input type="password" id="password" name="password" minlength="8" required
                                   class="w-full rounded-xl border border-white/20 bg-black/20 px-5 py-3 text-white placeholder-white/30 focus:border-amber-500 focus:bg-black/40 focus:ring-2 focus:ring-amber-500/50 transition-all outline-none">
                            <p class="mt-2 text-xs text-white/50 flex items-center gap-1">
                                ℹ️ Minimal 8 karakter, kombinasi huruf & angka lebih baik.
                            </p>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-bold text-amber-200 mb-2 ml-1">Konfirmasi Password Baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" required
                                   class="w-full rounded-xl border border-white/20 bg-black/20 px-5 py-3 text-white placeholder-white/30 focus:border-amber-500 focus:bg-black/40 focus:ring-2 focus:ring-amber-500/50 transition-all outline-none">
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-600 px-8 py-3.5 text-sm font-bold text-white shadow-lg shadow-amber-600/30 hover:shadow-amber-600/50 hover:scale-[1.02] active:scale-[0.98] transition-all duration-200">
                                <span>🔐</span> Update Password
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Preferences --}}
                <div x-show="tab === 'preferences'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                     class="rounded-3xl border border-white/20 bg-white/10 backdrop-blur-xl p-6 md:p-8 shadow-2xl relative overflow-hidden">
                    
                    <div class="absolute top-0 right-0 -mt-10 -mr-10 w-32 h-32 bg-purple-500/20 rounded-full blur-xl"></div>

                    <div class="flex items-center gap-4 mb-8 relative z-10">
                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-purple-500 to-pink-600 text-2xl shadow-lg ring-4 ring-white/10">
                            🎨
                        </div>
                        <div>
                            <h2 class="text-2xl font-black text-white">Tampilan</h2>
                            <p class="text-white/60 text-sm mt-1">Sesuaikan pengalaman penggunaan aplikasimu.</p>
                        </div>
                    </div>

                    <div class="space-y-6 relative z-10">
                        <!-- Theme Toggle (Manual) -->
                        <div class="flex items-center justify-between p-4 rounded-2xl bg-white/5 border border-white/10">
                            <div>
                                <h3 class="font-bold text-white text-lg">Tema Aplikasi</h3>
                                <p class="text-sm text-white/50">Pilih tema gelap atau terang.</p>
                            </div>
                            <div class="flex bg-black/30 rounded-lg p-1">
                                <button onclick="applyTheme('light')" class="px-4 py-2 rounded-md text-sm font-bold text-white/70 hover:text-white hover:bg-white/10 transition">☀️ Light</button>
                                <button onclick="applyTheme('dark')" class="px-4 py-2 rounded-md text-sm font-bold text-white/70 hover:text-white hover:bg-white/10 transition">🌙 Dark</button>
                            </div>
                        </div>

                        <!-- Music/Sound (Mockup for now) -->
                        <div class="flex items-center justify-between p-4 rounded-2xl bg-white/5 border border-white/10 opacity-75 cursor-not-allowed" title="Fitur segera hadir">
                            <div>
                                <h3 class="font-bold text-white text-lg">Efek Suara</h3>
                                <p class="text-sm text-white/50">Suara klik dan notifikasi (Segera Hadir)</p>
                            </div>
                            <div class="relative inline-flex h-6 w-11 items-center rounded-full bg-gray-600">
                                <span class="translate-x-1 inline-block h-4 w-4 transform rounded-full bg-white transition"></span>
                            </div>
                        </div>
                    </div>
                </div>

                 {{-- Danger Zone --}}
                 <div x-show="tab === 'danger'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                    class="rounded-3xl border border-red-500/30 bg-red-900/10 backdrop-blur-xl p-6 md:p-8 shadow-2xl relative overflow-hidden">
                   
                   <div class="absolute top-0 right-0 -mt-10 -mr-10 w-32 h-32 bg-red-500/10 rounded-full blur-xl"></div>

                   <div class="flex items-center gap-4 mb-8 relative z-10">
                       <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-red-500 to-red-700 text-white text-2xl shadow-lg ring-4 ring-red-500/20">
                           ⚠️
                       </div>
                       <div>
                           <h2 class="text-2xl font-black text-red-100">Area Berbahaya</h2>
                           <p class="text-red-200/60 text-sm mt-1">Tindakan di sini tidak dapat dibatalkan.</p>
                       </div>
                   </div>

                   <div class="space-y-6 relative z-10">
                       <div class="p-6 rounded-2xl bg-red-500/10 border border-red-500/20">
                           <h3 class="font-bold text-red-200 text-lg mb-2">Hapus Akun</h3>
                           <p class="text-sm text-red-200/70 mb-4">
                               Menghapus akun Anda akan menghapus semua data, progress quiz, dan badge secara permanen. Tindakan ini tidak bisa dibatalkan.
                           </p>
                           <button onclick="confirm('Apakah Anda yakin ingin menghapus akun? Semua data akan hilang permanen.') || event.preventDefault()" 
                                   class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-red-600 text-white font-bold hover:bg-red-700 transition shadow-lg shadow-red-900/20">
                               🗑️ Hapus Akun Saya Permanen
                           </button>
                       </div>
                   </div>
               </div>

            </div>
        </div>
    </div>
</div>
@endsection
