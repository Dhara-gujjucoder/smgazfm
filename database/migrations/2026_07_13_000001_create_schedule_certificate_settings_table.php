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
        Schema::create('schedule_certificate_settings', function (Blueprint $table) {
            $table->id();
            $table->string('certificate_name');
            $table->boolean('custom_logo')->default(0);
            $table->string('custom_logo_path')->nullable();
            $table->boolean('company_name')->default(1);
            $table->boolean('duration')->default(0);
            $table->boolean('start_date')->default(0);
            $table->boolean('end_date')->default(0);
            $table->boolean('location')->default(0);
            $table->boolean('instructors')->default(0);
            $table->boolean('set_as_default')->default(0);
            $table->tinyInteger('type')->comment('1=Asarco certificate, 2=MSHA certificate');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedule_certificate_settings');
    }
};
