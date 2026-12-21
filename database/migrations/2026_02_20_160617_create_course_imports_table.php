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
        Schema::create('course_imports', function (Blueprint $table) {
            $table->id();
            $table->text('course_id');
            $table->string('status')->default('pending'); // pending, processing, completed, failed
            $table->integer('total_imported')->default(0);
            $table->string('last_after')->nullable(); // pagination cursor
            $table->text('error')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_imports');
    }
};
