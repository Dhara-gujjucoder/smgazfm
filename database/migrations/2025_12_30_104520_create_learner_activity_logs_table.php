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
        Schema::create('learner_activity_logs', function (Blueprint $table) {
            $table->id();
            // API & course mapping
            $table->text('course_api_id')->nullable()->comment('API course UUID');
            $table->text('course_user_id')->nullable()->comment('API course UUID');
            $table->unsignedBigInteger('course_id')->nullable()->comment('Local DB course ID');
            $table->unsignedBigInteger('user_id')->nullable()->comment('Local DB user ID');
            // Pagination tracking
            $table->text('activity_after')->nullable();
            $table->text('activity_message')->nullable();
            $table->boolean('activity_status')->default(1);
            // General status
            $table->boolean('status')->default(1);
            // Audit
            $table->unsignedBigInteger('created_by')->default(1);
            $table->timestamps();
            // Indexes
            $table->index('course_api_id');
            $table->index('course_id');
            $table->index('course_user_id');
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('learner_activity_logs');
    }
};
