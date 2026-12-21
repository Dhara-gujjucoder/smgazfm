<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('controlled_document_view_events')) {
            return;
        }

        Schema::table('controlled_document_view_events', function (Blueprint $table) {
            if (! Schema::hasColumn('controlled_document_view_events', 'document_version_file_id')) {
                $table->unsignedBigInteger('document_version_file_id')->nullable()->after('document_version_id');
                $table->index(['user_id', 'document_version_file_id'], 'idx_cdve_user_file');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('controlled_document_view_events')) {
            return;
        }

        Schema::table('controlled_document_view_events', function (Blueprint $table) {
            if (Schema::hasColumn('controlled_document_view_events', 'document_version_file_id')) {
                $table->dropIndex('idx_cdve_user_file');
                $table->dropColumn('document_version_file_id');
            }
        });
    }
};
