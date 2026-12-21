<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'controlled_document_notification_logs',
            'controlled_document_audit_events',
            'controlled_document_review_cycles',
            'controlled_document_view_events',
            'controlled_document_signatures',
            'controlled_document_signature_requests',
            'hourly_signature_sessions',
            'controlled_document_workflow_approvals',
            'controlled_document_audience_snapshots',
            'controlled_document_audience_rules',
            'controlled_document_saved_audience_rules',
            'controlled_document_update_histories',
            'controlled_document_version_files',
            'controlled_document_versions',
            'controlled_documents',
            'controlled_document_saved_audiences',
            'controlled_document_categories',
        ];

        $database = DB::getDatabaseName();

        foreach ($tables as $tableName) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }

            $constraints = DB::select(
                'SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS
                 WHERE CONSTRAINT_SCHEMA = ? AND TABLE_NAME = ? AND CONSTRAINT_TYPE = ?',
                [$database, $tableName, 'FOREIGN KEY']
            );

            foreach ($constraints as $constraint) {
                Schema::table($tableName, function (Blueprint $table) use ($constraint) {
                    $table->dropForeign($constraint->CONSTRAINT_NAME);
                });
            }
        }
    }

    public function down(): void
    {
        // Relationships are managed by Eloquent models, not database foreign keys.
    }
};
