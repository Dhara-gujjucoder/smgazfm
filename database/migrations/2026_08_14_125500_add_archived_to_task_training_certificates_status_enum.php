<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `task_training_certificates` MODIFY `status` ENUM('1','2','3','4','5','6') NOT NULL COMMENT '1=>valid, 2=>expire in this month, 3=>expire in next month, 4=>expired, 5=>never expire, 6=>archived'");
    }

    public function down(): void
    {
        DB::table('task_training_certificates')->where('status', '6')->update(['status' => '4']);

        DB::statement("ALTER TABLE `task_training_certificates` MODIFY `status` ENUM('1','2','3','4','5') NOT NULL COMMENT '1=>valid, 2=>expire in this month, 3=>expire in next month, 4=>expired, 5=>never expire'");
    }
};
