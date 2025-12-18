@extends('layouts.app')

@section('title', 'Kelola Pelajaran')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8 space-y-6">
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-blue-500">Admin</p>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-50">Pelajaran</h1>
            <p class="text-gray-600 dark:text-gray-300">Kelola daftar pelajaran per modul.</p>
        </div>
        <a href="{{ route('admin.lessons.create') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-blue-700">
            + Tambah Pelajaran
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-800 dark:border-green-900/40 dark:bg-green-900/30 dark:text-green-100">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white/90 shadow-sm dark:border-gray-800 dark:bg-gray-900/80">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
            <thead class="bg-gray-50 dark:bg-gray-800/80">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Judul</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Modul</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Urutan</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                @forelse($lessons as $lesson)
                    <tr class="hover:bg-gray-50/70 dark:hover:bg-gray-800/60">
                        <td class="px-4 py-3 text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $lesson->title }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $lesson->module?->title ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $lesson->order ?? '-' }}</td>
                        <td class="px-4 py-3 text-right text-sm font-semibold">
                            <a href="{{ route('admin.lessons.edit', $lesson) }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400">Edit</a>
                            <form action="{{ route('admin.lessons.destroy', $lesson) }}" method="POST" class="inline-block ml-3" onsubmit="return confirm('Hapus pelajaran ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700 dark:text-red-400">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-300">
                            Belum ada pelajaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $lessons->links() }}
    </div>
</div>
@endsection

