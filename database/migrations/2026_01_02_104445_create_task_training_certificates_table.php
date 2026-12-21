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
        Schema::create('task_training_certificates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('training_id');
            $table->string('title');
            $table->string('type')->comment('1=>training, 2=>msha, 3=>other');
            $table->string('status')->comment('1=>valid, 2=>expire in this month, 3=>expire in next month, 4=>expired');
            $table->string('file_path');
            $table->date('issue_date');
            $table->date('expiry_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_training_certificates');
    }
};
