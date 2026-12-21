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
        Schema::create('asarco_schedule_certificates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('training_id');
            $table->unsignedBigInteger('template_id')->nullable();
            $table->unsignedBigInteger('schedule_certificate_id')->nullable();
            $table->string('title');
            $table->string('file_path');
            $table->date('issue_date');
            $table->date('expiry_date')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'training_id']);
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('training_id')->references('id')->on('training_schedules')->cascadeOnDelete();
            $table->foreign('template_id')->references('id')->on('schedule_templates')->nullOnDelete();
            $table->foreign('schedule_certificate_id')
                ->references('id')
                ->on('schedule_certificate_settings')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asarco_schedule_certificates');
    }
};
