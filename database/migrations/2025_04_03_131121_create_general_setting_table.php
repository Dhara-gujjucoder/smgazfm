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
        Schema::create('general_setting', function (Blueprint $table) {
            $table->id();
            $table->string('company_logo', 255)->nullable();
            $table->string('favicon', 255)->nullable();
            $table->string('company_name', 255)->nullable();
            $table->string('tagline', 255)->nullable();
            $table->string('primary_code', 255)->nullable(); 
            $table->string('secondary_code', 255)->nullable();
            $table->string('sidebar_code', 255)->nullable();
            $table->string('heading_code', 255)->nullable();
            $table->string('default_tag_code', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('general_setting');
    }
};
