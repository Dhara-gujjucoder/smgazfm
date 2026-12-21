<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use SimpleSoftwareIO\QrCode\Image;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('msha_form_settings', function (Blueprint $table) {
            $table->id();
            $table->string('logo')->nullable();
            $table->string('header_title')->nullable();
            $table->text('header_description')->nullable();
            $table->text('important_note')->nullable();
            $table->string('footer_title')->nullable();
            $table->text('footer_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('msha_form_settings');
    }
};
