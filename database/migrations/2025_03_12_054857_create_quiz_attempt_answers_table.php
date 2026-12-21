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
        Schema::create('quiz_attempt_answers', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('quiz_attempt_id')->unsigned();
            $table->text('question_id')->nullable();
            $table->text('question_text')->nullable()->comment('Question content');
            $table->string('question_type', 191)->nullable()->comment('e.g., multiple-choice, true/false');
            $table->text('correct_answer')->nullable()->comment('Correct answer(s)');
            $table->text('user_answer')->nullable()->comment("User's submitted answer");
            $table->boolean('is_correct')->default(0)->comment('Whether the answer is correct or not');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_attempt_answers');
    }
};
