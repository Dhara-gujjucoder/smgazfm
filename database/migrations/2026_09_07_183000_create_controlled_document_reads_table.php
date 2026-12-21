<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('controlled_document_reads')) {
            return;
        }

        Schema::create('controlled_document_reads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('document_id');
            $table->unsignedBigInteger('document_version_id');
            $table->unsignedBigInteger('user_id');
            $table->timestamp('read_at');
            $table->timestamps();

            $table->unique(['document_version_id', 'user_id'], 'uniq_cdr_version_user');
            $table->index(['document_id', 'user_id'], 'idx_cdr_doc_user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('controlled_document_reads');
    }
};
