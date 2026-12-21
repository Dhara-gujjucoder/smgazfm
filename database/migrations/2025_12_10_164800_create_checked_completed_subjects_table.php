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
        Schema::create('checked_completed_subjects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('msha_form_id');
            $table->unsignedBigInteger('completed_subject_id');
             $table->string('other_text')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('checked_completed_subjects');
    }
};
