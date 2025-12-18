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
        Schema::create('user_monthly_rankings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->integer('month_year')->comment('e.g., 202401 for January 2024');
            $table->dateTime('month_start')->comment('First day of month');
            $table->dateTime('month_end')->comment('Last day of month');
            $table->integer('rank')->comment('Position in this month');
            $table->integer('total_score')->default(0)->comment('Score this month');
            $table->integer('questions_correct')->default(0)->comment('Correct answers this month');
            $table->integer('quiz_attempts')->default(0)->comment('Quizzes completed this month');
            $table->timestamps();

            // Composite unique for user per month
            $table->unique(['user_id', 'month_year']);

            // Indexes for sorting
            $table->index('total_score');
            $table->index('rank');
            $table->index('month_year');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_monthly_rankings');
    }
};
