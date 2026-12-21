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
        Schema::create('course_api_logs', function (Blueprint $table) {
            $table->id();
            // API & course mapping
            $table->text('course_api_id')->nullable()->comment('API course UUID');
            $table->unsignedBigInteger('course_id')->nullable()->comment('Local DB course ID');
            // Learner tracking
            $table->unsignedInteger('imported_learner')->default(0);
            $table->unsignedInteger('total_learner')->default(0);

            // Pagination tracking
            $table->text('learner_next_url')->nullable();
            $table->unsignedSmallInteger('learner_limit')->default(0);
            $table->text('learner_after')->nullable();

            // Status & messages
            $table->integer('course_status')->nullable();
            $table->integer('learner_status')->nullable();
            $table->integer('activity_status')->nullable();

            $table->text('course_message')->nullable();
            $table->text('learner_message')->nullable();

            // Dates from API process
            $table->timestamp('course_date')->nullable();
            $table->timestamp('learner_date')->nullable();

            // General status
            $table->boolean('status')->default(1);

            // Audit
            $table->unsignedBigInteger('created_by')->default(1);

            $table->timestamps();

            // Indexes
            $table->index('course_api_id');
            $table->index('course_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_api_logs');
    }
};
