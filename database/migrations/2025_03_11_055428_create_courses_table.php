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
        Schema::create('courses', function (Blueprint $table) {
            $table->id(); // Auto-incrementing UNSIGNED INT (Primary Key)
            $table->unsignedBigInteger('created_by'); // UNSIGNED INT for creator ID
            $table->text('title'); // Nullable text for title
            $table->string('slug')->nullable(); // Slug (assuming string type)
            $table->string('course_url')->nullable();
            $table->string('course_file')->nullable();
            $table->string('duration')->nullable(); // Duration (assuming string type)
            $table->string('image')->nullable(); // Image path (assuming string type)
            $table->boolean('publish')->nullable(); // Publish status (tinyint 1)
            $table->boolean('status')->default(1); // Active status (tinyint 1, default 1)
            $table->integer('total_enrolled')->default(0); // Total enrolled users
            $table->boolean('certificate_status')->default(1); // Certificate status (default 1 for On)
            $table->integer('certificate_id')->nullable();
            $table->timestamps(); // created_at & updated_at (nullable timestamps)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
