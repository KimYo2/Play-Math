<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('quiz_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('quiz_id')
                ->constrained('quizzes')
                ->cascadeOnDelete();
            $table->foreignId('question_id')
                ->constrained('quiz_questions')
                ->cascadeOnDelete();
            $table->string('user_answer')->nullable()->comment('User answer: A/B/C/D atau text answer');
            $table->boolean('is_correct')->default(false);
            $table->integer('points_earned')->default(0);
            $table->integer('time_spent_seconds')->default(0)->comment('Time spent on this question');
            $table->timestamps();

            // Index untuk performa query
            $table->index(['user_id', 'quiz_id']);
            $table->index(['question_id', 'user_id']);
            $table->unique(['user_id', 'quiz_id', 'question_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_answers');
    }
};
