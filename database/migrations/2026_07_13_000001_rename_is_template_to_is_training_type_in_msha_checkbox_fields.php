<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('msha_checkbox_fields', function (Blueprint $table) {
            $table->renameColumn('is_template', 'is_training_type');
        });
    }

    public function down(): void
    {
        Schema::table('msha_checkbox_fields', function (Blueprint $table) {
            $table->renameColumn('is_training_type', 'is_template');
        });
    }
};
