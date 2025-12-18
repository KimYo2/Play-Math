@extends('layouts.app')

@section('title', 'Edit Quiz')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 space-y-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-wide text-purple-500">Admin</p>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-50">Edit Quiz</h1>
        <p class="text-gray-600 dark:text-gray-300">Perbarui detail quiz.</p>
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

    <form action="{{ route('admin.quizzes.update', $quiz) }}" method="POST" class="space-y-4 rounded-2xl border border-gray-200 bg-white/90 p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900/80">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Pelajaran</label>
            <select name="lesson_id" required
                    class="mt-1 w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-800 shadow-sm focus:border-purple-500 focus:ring-2 focus:ring-purple-200 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:focus:ring-purple-800">
                @foreach($lessons as $lesson)
                    <option value="{{ $lesson->id }}" @selected(old('lesson_id', $quiz->lesson_id) == $lesson->id)>{{ $lesson->module?->title }} — {{ $lesson->title }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Judul</label>
            <input type="text" name="title" value="{{ old('title', $quiz->title) }}" required
                   class="mt-1 w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-800 shadow-sm focus:border-purple-500 focus:ring-2 focus:ring-purple-200 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:focus:ring-purple-800">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Deskripsi</label>
            <textarea name="description" rows="4"
                      class="mt-1 w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-800 shadow-sm focus:border-purple-500 focus:ring-2 focus:ring-purple-200 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:focus:ring-purple-800">{{ old('description', $quiz->description) }}</textarea>
        </div>

        <div class="grid gap-3 md:grid-cols-2">
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Skor Maksimal</label>
                <input type="number" name="max_score" value="{{ old('max_score', $quiz->max_score) }}" min="0"
                       class="mt-1 w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-800 shadow-sm focus:border-purple-500 focus:ring-2 focus:ring-purple-200 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:focus:ring-purple-800">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nilai Lulus (%)</label>
                <input type="number" name="passing_score" value="{{ old('passing_score', $quiz->passing_score) }}" min="0" max="100"
                       class="mt-1 w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-800 shadow-sm focus:border-purple-500 focus:ring-2 focus:ring-purple-200 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:focus:ring-purple-800">
            </div>
        </div>

        <div class="flex flex-wrap gap-3 pt-2">
            <button type="submit" class="inline-flex items-center rounded-lg bg-purple-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-purple-700">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.quizzes.index') }}" class="inline-flex items-center rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection

