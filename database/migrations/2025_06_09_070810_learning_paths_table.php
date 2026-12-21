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
        Schema::create('learning_paths', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            $table->unsignedBigInteger('cover_image_media_id')->nullable();
            $table->integer('status')->default(1);
            $table->integer('publish_status')->nullable()->default(1);

            $table->boolean('show_estimated_duration')->nullable()->default(false);
            $table->string('estimated_duration')->nullable(); // in minutes or as per your logic

            $table->integer('certificate_status')->default(true);
            $table->unsignedBigInteger('certificate_id')->nullable();
            $table->integer('created_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('learning_paths');
    }
};
