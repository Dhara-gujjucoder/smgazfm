<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('msha_training_types', 'is_new_task')) {
            Schema::table('msha_training_types', function (Blueprint $table) {
                $table->tinyInteger('is_new_task')->default(0)->after('is_other');
            });
        }
    }

    public function down(): void
    {
        Schema::table('msha_training_types', function (Blueprint $table) {
            $table->dropColumn('is_new_task');
        });
    }
};
