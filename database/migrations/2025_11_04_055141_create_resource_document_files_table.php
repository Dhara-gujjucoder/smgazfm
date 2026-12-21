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
        Schema::create('resource_document_files', function (Blueprint $table) {
            $table->id();
            /* Foreign Key Assign */
            $table->foreignId('resource_document_id')->constrained('resource_documents')->onDelete('cascade')->comment('resource_document_id means resource_documents table id');
            $table->string('file_name', 255)->comment('File Name EX:- safety-training-20251030033511.pdf (make this type of format)');
            $table->text('file_path')->comment('File Path EX:- /uploads/resources/documents/safety-training-20251030033511.pdf');
            $table->string('file_mime');
            $table->bigInteger('file_size')->unsigned()->comment('File Size in bytes');
            $table->string('file_type', 255)->nullable()->comment('File Type EX:- pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,mp4,heic,heif etc.');

            /* Index Assign */
            $table->index(['resource_document_id', 'file_name'], 'idx_resource_doc_files');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resource_document_files');
    }
};
