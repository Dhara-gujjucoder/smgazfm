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
        Schema::create('approved_training_received_tasks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('msha_form_id');
            $table->date('date')->nullable();
            $table->text('task')->nullable();
            $table->string('instructor_sign')->nullable();
            $table->string('student_sign')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approved_training_received_tasks');
    }
};
