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
        Schema::create('checked_msha_form_checkbox_fields', function (Blueprint $table) {
            $table->id();
            $table->integer('field')->comment('1: Approved Training Received, 2: Location A, 3: Industry B, 4: Completed Subjects');
            $table->bigInteger('msha_form_id')->nullable();
            $table->bigInteger('checkbox_id')->nullable();
            $table->bigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_checked_msha_form_checkbox_fields');
    }
};
