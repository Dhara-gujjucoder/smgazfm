<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('manager_splash_settings', function (Blueprint $table) {
            $table->id();
            $table->string('splash_heading')->nullable();
            $table->text('short_content')->nullable();
            $table->string('salaried_heading')->nullable();
            $table->string('salaried_title')->nullable();
            $table->longText('salaried_content')->nullable();
            $table->string('hourly_heading')->nullable();
            $table->string('hourly_title')->nullable();
            $table->longText('hourly_content')->nullable();
            $table->string('external_heading')->nullable();
            $table->string('external_title')->nullable();
            $table->longText('external_content')->nullable();
            $table->string('assistance_icon')->nullable();
            $table->string('assistance_title')->nullable();
            $table->string('assistance_email')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('manager_splash_settings');
    }
};
