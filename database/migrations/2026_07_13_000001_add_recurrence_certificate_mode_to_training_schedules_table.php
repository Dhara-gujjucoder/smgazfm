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
        Schema::table('training_schedules', function (Blueprint $table) {
            $table->string('recurrence_certificate_mode', 20)->nullable()->after('recurrence_end_date')
                ->comment('per_schedule = certificate for every occurrence, last_schedule = only on the final occurrence');
            $table->tinyInteger('carry_learners')->default(0)->after('recurrence_certificate_mode')
                ->comment('1 = learners/groups of the master schedule are carried forward to all generated occurrences');
            $table->tinyInteger('is_last_occurrence')->default(0)->after('carry_learners')
                ->comment('1 = the final meeting of a recurring series (used when certificate mode is last_schedule)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('training_schedules', function (Blueprint $table) {
            $table->dropColumn(['recurrence_certificate_mode', 'carry_learners', 'is_last_occurrence']);
        });
    }
};
