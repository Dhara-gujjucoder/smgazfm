<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('task_training_certificates', function (Blueprint $table) {
            if (!Schema::hasColumn('task_training_certificates', 'msha_type_id')) {
                $table->unsignedBigInteger('msha_type_id')->nullable()->after('template_id');
                if (Schema::hasTable('msha_training_types')) {
                    $table->foreign('msha_type_id')
                        ->references('id')
                        ->on('msha_training_types')
                        ->nullOnDelete();
                }
            }
        });

        if (
            Schema::hasColumn('task_training_certificates', 'msha_form_id')
            && Schema::hasTable('msha_form_selected_training_types')
        ) {
            DB::statement("
                UPDATE task_training_certificates ttc
                INNER JOIN (
                    SELECT s.msha_form_id, s.msha_training_type_id
                    FROM msha_form_selected_training_types s
                    INNER JOIN (
                        SELECT msha_form_id, MIN(id) AS min_id
                        FROM msha_form_selected_training_types
                        GROUP BY msha_form_id
                    ) first_sel ON first_sel.min_id = s.id
                ) sel ON sel.msha_form_id = ttc.msha_form_id
                SET ttc.msha_type_id = sel.msha_training_type_id
                WHERE ttc.msha_form_id IS NOT NULL
                  AND ttc.msha_type_id IS NULL
            ");
        }
    }

    public function down(): void
    {
        Schema::table('task_training_certificates', function (Blueprint $table) {
            if (Schema::hasColumn('task_training_certificates', 'msha_type_id')) {
                try {
                    $table->dropForeign(['msha_type_id']);
                } catch (\Throwable $e) {
                    // Foreign key may not exist if msha_training_types was missing at migrate time.
                }
                $table->dropColumn('msha_type_id');
            }
        });
    }
};
