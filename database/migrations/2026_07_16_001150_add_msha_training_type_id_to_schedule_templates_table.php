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
        Schema::table('schedule_templates', function (Blueprint $table) {
            $table->string('msha_training_type_id')->nullable()->after('msha_certificate');
        });
    }

    public function down(): void
    {
        Schema::table('schedule_templates', function (Blueprint $table) {
            $table->dropColumn('msha_training_type_id');
        });
    }
};
