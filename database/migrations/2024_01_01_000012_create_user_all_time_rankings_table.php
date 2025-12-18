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
        Schema::create('user_all_time_rankings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();
            $table->integer('rank')->comment('1st, 2nd, 3rd, etc');
            $table->integer('total_score')->default(0)->comment('Sum of all quiz scores');
            $table->integer('total_questions_correct')->default(0)->comment('Total correct answers');
            $table->integer('total_questions_attempted')->default(0)->comment('Total questions answered');
            $table->integer('quiz_attempts')->default(0)->comment('Number of quizzes completed');
            $table->integer('total_xp')->default(0)->comment('Total XP earned');
            $table->decimal('average_score', 5, 2)->default(0)->comment('Average quiz score');
            $table->timestamps();

            // Indexes for sorting
            $table->index('total_score');
            $table->index('rank');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_all_time_rankings');
    }
};
