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
        Schema::create('user_weekly_rankings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->integer('week_year')->comment('e.g., 202401 for week 1, year 2024');
            $table->dateTime('week_start')->comment('Monday of the week');
            $table->dateTime('week_end')->comment('Sunday of the week');
            $table->integer('rank')->comment('Position in this week');
            $table->integer('total_score')->default(0)->comment('Score this week');
            $table->integer('questions_correct')->default(0)->comment('Correct answers this week');
            $table->integer('quiz_attempts')->default(0)->comment('Quizzes completed this week');
            $table->timestamps();

            // Composite unique for user per week
            $table->unique(['user_id', 'week_year']);

            // Indexes for sorting
            $table->index('total_score');
            $table->index('rank');
            $table->index('week_year');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_weekly_rankings');
    }
};
