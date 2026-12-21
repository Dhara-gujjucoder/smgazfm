<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedule_template_msha_checklist_fields', function (Blueprint $table) {
            $table->renameColumn('schedule_training_type_id', 'msha_training_type_id');
        });
    }

    public function down(): void
    {
        Schema::table('schedule_template_msha_checklist_fields', function (Blueprint $table) {
            $table->renameColumn('msha_training_type_id', 'schedule_training_type_id');
        });
    }
};
