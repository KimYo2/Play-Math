@extends('layouts.app')

@section('title', 'Pengaturan Akun')

@section('content')
@php($tab = $activeTab ?? 'profile')
<div class="bg-gray-50 text-gray-900 dark:bg-gray-900 dark:text-gray-50">
    <div class="mx-auto max-w-5xl px-4 py-10 space-y-6">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-blue-500">Pengaturan</p>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-50">Pengaturan Akun</h1>
                <p class="text-gray-600 dark:text-gray-300">Kelola data profil dan keamanan di satu tempat.</p>
            </div>
            <a href="{{ route('profile.show') }}" class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:-translate-y-0.5 hover:border-blue-200 hover:text-blue-600 hover:shadow-md transition dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:border-blue-800">
                ← Kembali ke Profil
            </a>
        </div>

        {{-- Alert success --}}
        @if (session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-800 shadow-sm dark:border-green-900/50 dark:bg-green-900/30 dark:text-green-100">
                {{ session('success') }}
            </div>
        @endif

        {{-- Alert errors --}}
        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 shadow-sm dark:border-red-900/50 dark:bg-red-900/30 dark:text-red-100">
                <div class="font-semibold mb-1">Periksa kembali isian Anda:</div>
                <ul class="list-disc space-y-1 pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Tabs --}}
        <div class="flex w-full flex-col gap-3 rounded-2xl border border-gray-200 bg-white/90 p-4 shadow-sm dark:border-gray-800 dark:bg-gray-900/80">
            <div class="flex items-center gap-2 rounded-xl bg-gray-100 p-1 text-sm font-semibold dark:bg-gray-800/80">
                <a href="#"
                   class="flex-1 rounded-lg px-3 py-2 text-center transition {{ $tab === 'profile' ? 'bg-white shadow text-blue-600 dark:bg-gray-900 dark:text-blue-300' : 'text-gray-600 hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-300' }}"
                   onclick="event.preventDefault(); setTab('profile')">
                    Profil
                </a>
                <a href="#"
                   class="flex-1 rounded-lg px-3 py-2 text-center transition {{ $tab === 'password' ? 'bg-white shadow text-blue-600 dark:bg-gray-900 dark:text-blue-300' : 'text-gray-600 hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-300' }}"
                   onclick="event.preventDefault(); setTab('password')">
                    Password
                </a>
            </div>

            <div class="grid gap-4 lg:grid-cols-2" x-data="{ tab: '{{ $tab }}' }" x-init="$watch('tab', (v) => localStorage.setItem('settings_tab', v)); tab = localStorage.getItem('settings_tab') || tab;">
                {{-- Form Profil --}}
                <div x-show="tab === 'profile'" x-cloak class="rounded-xl border border-gray-200 bg-white/95 p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900/90">
                    <div class="mb-4 flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-xl font-bold text-blue-700 dark:bg-blue-900/40 dark:text-blue-200">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Informasi Profil</p>
                            <p class="text-lg font-bold text-gray-900 dark:text-gray-100">{{ $user->name }}</p>
                        </div>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                                   class="mt-1 w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-800 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:focus:ring-blue-800">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                                   class="mt-1 w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-800 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:focus:ring-blue-800">
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 dark:focus:ring-blue-800">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Form Password --}}
                <div x-show="tab === 'password'" x-cloak class="rounded-xl border border-gray-200 bg-white/95 p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900/90">
                    <div class="mb-4 flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-amber-100 text-xl font-bold text-amber-700 dark:bg-amber-900/40 dark:text-amber-200">
                            🔒
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Keamanan</p>
                            <p class="text-lg font-bold text-gray-900 dark:text-gray-100">Ubah Password</p>
                        </div>
                    </div>

                    <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="current_password" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Password Saat Ini</label>
                            <input type="password" id="current_password" name="current_password" required
                                   class="mt-1 w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-800 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:focus:ring-blue-800">
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Password Baru</label>
                            <input type="password" id="password" name="password" minlength="8" required
                                   class="mt-1 w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-800 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:focus:ring-blue-800">
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Minimal 8 karakter dengan kombinasi huruf dan angka.</p>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Konfirmasi Password Baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" required
                                   class="mt-1 w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-800 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:focus:ring-blue-800">
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-amber-500 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-300 dark:focus:ring-amber-800">
                                Ubah Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function setTab(tab) {
        const el = document.querySelector('[x-data]');
        if (el && el.__x) {
            el.__x.$data.tab = tab;
        }
    }
</script>
@endsection

