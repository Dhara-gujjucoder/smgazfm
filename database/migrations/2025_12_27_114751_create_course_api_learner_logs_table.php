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
        Schema::create('course_api_learner_logs', function (Blueprint $table) {
           $table->id();
            // Relations
            $table->unsignedBigInteger('course_api_log_id')->comment('course_api_logs.id');
            $table->text('course_api_id')->nullable()->comment('API course UUID');
            $table->text('user_api_id')->nullable()->comment('API learner UUID');
            $table->unsignedBigInteger('course_id')->nullable()->comment('Local course ID');
            $table->unsignedBigInteger('user_id')->nullable()->comment('Local learner ID');
            // Status & audit
            $table->boolean('status')->default(1);
            $table->unsignedBigInteger('created_by')->default(1);
            $table->timestamps();
            // Indexes
            $table->index('course_api_log_id');
            $table->index('course_api_id');
            $table->index('user_api_id');
            $table->index('course_id');
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_api_learner_logs');
    }
};
