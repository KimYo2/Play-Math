<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Module;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    /**
     * Display list of all lessons
     */
    public function index()
    {
        $modules = Module::with('lessons')->get();

        return view('lesson.index', [
            'modules' => $modules,
        ]);
    }

    /**
     * Display a specific lesson
     */
    public function show(Lesson $lesson)
    {
        $lesson->load('module', 'quizzes');

        return view('lesson.show', [
            'lesson' => $lesson,
        ]);
    }
}
