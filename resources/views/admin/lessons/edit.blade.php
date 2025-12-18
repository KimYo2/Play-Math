@extends('layouts.app')

@section('title', 'Edit Pelajaran')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 space-y-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-wide text-blue-500">Admin</p>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-50">Edit Pelajaran</h1>
        <p class="text-gray-600 dark:text-gray-300">Perbarui detail pelajaran.</p>
    </div>

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-900/50 dark:bg-red-900/30 dark:text-red-100">
            <ul class="list-disc space-y-1 pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.lessons.update', $lesson) }}" method="POST" class="space-y-4 rounded-2xl border border-gray-200 bg-white/90 p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900/80">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Modul</label>
            <select name="module_id" required
                    class="mt-1 w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-800 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:focus:ring-blue-800">
                @foreach($modules as $module)
                    <option value="{{ $module->id }}" @selected(old('module_id', $lesson->module_id) == $module->id)>{{ $module->title }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Judul</label>
            <input type="text" name="title" value="{{ old('title', $lesson->title) }}" required
                   class="mt-1 w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-800 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:focus:ring-blue-800">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Deskripsi</label>
            <textarea name="description" rows="3"
                      class="mt-1 w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-800 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:focus:ring-blue-800">{{ old('description', $lesson->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Konten</label>
            <textarea name="content" rows="6"
                      class="mt-1 w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-800 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:focus:ring-blue-800">{{ old('content', $lesson->content) }}</textarea>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Perluas pembahasan dengan contoh dan langkah.</p>
        </div>

        <div class="grid gap-3 md:grid-cols-2">
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Urutan</label>
                <input type="number" name="order" value="{{ old('order', $lesson->order) }}" min="0"
                       class="mt-1 w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-800 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:focus:ring-blue-800">
            </div>
        </div>

        <div class="flex flex-wrap gap-3 pt-2">
            <button type="submit" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-blue-700">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.lessons.index') }}" class="inline-flex items-center rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection

