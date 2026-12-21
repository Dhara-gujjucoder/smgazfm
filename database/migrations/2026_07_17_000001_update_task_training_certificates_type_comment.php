<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Update type column comment to include 6 => ASARCO certificate.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE `task_training_certificates` MODIFY `type` VARCHAR(255) NOT NULL COMMENT '1=>Task training, 2=>Digital Task Training, 3=>MSHA Training, 4=>Schedule MSHA, 5=>Industry Certificate, 6=>ASARCO certificate'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `task_training_certificates` MODIFY `type` VARCHAR(255) NOT NULL COMMENT '1=>training, 2=>msha, 3=>other'");
    }
};
