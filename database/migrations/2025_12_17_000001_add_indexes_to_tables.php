<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add indexes for foreign keys
        Schema::table('lessons', function (Blueprint $table) {
            $table->index('module_id');
            $table->index('order');
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->index('lesson_id');
        });

        Schema::table('quiz_questions', function (Blueprint $table) {
            $table->index('quiz_id');
        });

        Schema::table('quiz_attempts', function (Blueprint $table) {
            // Note: user_id, quiz_id, completed_at, and composite [user_id, quiz_id] 
            // indexes already exist in create_quiz_attempts_table migration
            $table->index(['user_id', 'completed_at']);
        });

        Schema::table('quiz_answers', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('quiz_id');
            $table->index('question_id');
            $table->index(['user_id', 'quiz_id']);
            $table->index(['user_id', 'quiz_id', 'question_id']);
            $table->index('created_at');
        });

        Schema::table('user_progress', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('lesson_id');
            $table->index(['user_id', 'lesson_id']);
        });

        Schema::table('user_badges', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('badge_id');
            $table->index(['user_id', 'badge_id']);
        });

        Schema::table('user_all_time_rankings', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('rank');
            $table->index('total_score');
        });

        Schema::table('user_weekly_rankings', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('week_year');
            $table->index(['user_id', 'week_year']);
            $table->index('rank');
        });

        Schema::table('user_monthly_rankings', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('month_year');
            $table->index(['user_id', 'month_year']);
            $table->index('rank');
        });

        // Add index for users table
        Schema::table('users', function (Blueprint $table) {
            $table->index('role');
            $table->index('kelas');
            $table->index('xp');
            $table->index('level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            $table->dropIndex(['module_id']);
            $table->dropIndex(['order']);
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropIndex(['lesson_id']);
        });

        Schema::table('quiz_questions', function (Blueprint $table) {
            $table->dropIndex(['quiz_id']);
        });

        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'completed_at']);
        });

        Schema::table('quiz_answers', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['quiz_id']);
            $table->dropIndex(['question_id']);
            $table->dropIndex(['user_id', 'quiz_id']);
            $table->dropIndex(['user_id', 'quiz_id', 'question_id']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('user_progress', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['lesson_id']);
            $table->dropIndex(['user_id', 'lesson_id']);
        });

        Schema::table('user_badges', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['badge_id']);
            $table->dropIndex(['user_id', 'badge_id']);
        });

        Schema::table('user_all_time_rankings', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['rank']);
            $table->dropIndex(['total_score']);
        });

        Schema::table('user_weekly_rankings', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['week_year']);
            $table->dropIndex(['user_id', 'week_year']);
            $table->dropIndex(['rank']);
        });

        Schema::table('user_monthly_rankings', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['month_year']);
            $table->dropIndex(['user_id', 'month_year']);
            $table->dropIndex(['rank']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropIndex(['kelas']);
            $table->dropIndex(['xp']);
            $table->dropIndex(['level']);
        });
    }
};
