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
        Schema::create('scorm_sessions', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->unsigned();
            $table->bigInteger('course_id')->unsigned();
            $table->text('session_key')->nullable();
            $table->boolean('completion')->default(0)->comment('Lesson is completed or not');
            $table->double('score')->nullable()->comment('Learner’s score in the lesson');
            $table->text('last_location')->nullable()->comment('Last visited location in SCORM');
            $table->longText('visited_lesson')->nullable()->comment('Visited lesson as JSON');
            $table->integer('visited_lesson_count')->default(0);
            $table->text('suspend_data')->nullable()->comment('SCORM suspend data for bookmarking');
            $table->text('session_time_iso')->nullable();
            $table->integer('session_time')->default(0);
            $table->timestamp('start_time')->nullable();
            $table->timestamp('end_time')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scorm_sessions');
    }
};
