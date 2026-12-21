<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('splash_welcome_feature_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('manager_splash_setting_id')
                ->constrained('manager_splash_settings')
                ->cascadeOnDelete();
            $table->string('icon')->nullable();
            $table->string('icon_title');
            $table->unsignedInteger('sort_order')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('splash_welcome_feature_points');
    }
};
