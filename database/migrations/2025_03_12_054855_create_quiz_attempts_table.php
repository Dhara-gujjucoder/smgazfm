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
        Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->unsigned();
            $table->bigInteger('course_id')->unsigned();
            $table->bigInteger('scorm_session_id')->unsigned();
            $table->bigInteger('quiz_score')->unsigned()->default(0);
            $table->double('passing_score')->comment('Minimum score required to pass');
            $table->double('user_score')->nullable()->comment('Score achieved in the quiz');
            $table->integer('total_questions')->comment('Number of questions in the quiz');
            $table->integer('correct_answers')->comment('Number of correctly answered questions');
            $table->timestamp('attempt_date')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_attempts');
    }
};
