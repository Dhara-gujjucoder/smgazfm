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
        Schema::create('resource_document_learners', function (Blueprint $table) {
            $table->id();
            /* Foreign Key Assign */
            $table->foreignId('resource_document_id')->constrained('resource_documents')->onDelete('cascade')->comment('resource_document_id means resource_documents table id');
            /* Foreign Key Assign */
            $table->foreignId('user_id')->constrained('users')->comment('user_id means users table id and used as documents learners');
            $table->tinyInteger('status')->default(1)->comment('1-read, 2-acknowledged');
            $table->tinyInteger('document_accept')->default(0)->comment('0-uncheck, 1-checked');
            $table->text('signature')->nullable()->comment('Learner Signature in Acknowledged');

            /* Index Assign */
            $table->index(['resource_document_id', 'user_id', 'status', 'document_accept'], 'idx_resource_doc_learners');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resource_document_learners');
    }
};
