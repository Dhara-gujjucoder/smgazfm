<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('training_schedules', function (Blueprint $table) {
            $table->string('left_side_name_title')->nullable()->after('is_last_occurrence');
            $table->string('left_side_signature')->nullable()->after('left_side_name_title');
            $table->string('right_side_name_title')->nullable()->after('left_side_signature');
            $table->string('right_side_signature')->nullable()->after('right_side_name_title');
        });
    }

    public function down(): void
    {
        Schema::table('training_schedules', function (Blueprint $table) {
            $table->dropColumn([
                'left_side_name_title',
                'left_side_signature',
                'right_side_name_title',
                'right_side_signature',
            ]);
        });
    }
};
