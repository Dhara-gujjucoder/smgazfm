<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('controlled_document_workflow_histories')) {
            return;
        }

        Schema::create('controlled_document_workflow_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('document_id');
            $table->unsignedBigInteger('document_version_id')->nullable();
            $table->string('previous_status', 40)->nullable();
            $table->string('new_status', 40);
            $table->string('action', 50)->nullable();
            $table->unsignedBigInteger('performed_by')->nullable();
            $table->string('performed_by_role', 50)->nullable();
            $table->text('comment')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['document_id', 'id'], 'idx_cdwh_document_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('controlled_document_workflow_histories');
    }
};
