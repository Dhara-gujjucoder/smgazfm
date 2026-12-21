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
        Schema::create('course_versions', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('course_id')->unsigned();
            $table->string('version');
            $table->string('is_latest')->nullable();
            $table->timestamps();
        });

        Schema::table('scorm_sessions', function (Blueprint $table) {
            $table->bigInteger('course_version_id')->after('course_id');
        });

        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->bigInteger('course_version_id')->after('course_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_versions');
    }
};
