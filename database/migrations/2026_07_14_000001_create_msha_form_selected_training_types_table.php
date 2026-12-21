<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('msha_form_selected_training_types', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('msha_form_id');
            $table->unsignedBigInteger('msha_training_type_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('msha_form_selected_training_types');
    }
};
