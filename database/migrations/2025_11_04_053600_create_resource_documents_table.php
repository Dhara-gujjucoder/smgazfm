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
        Schema::create('resource_documents', function (Blueprint $table) {
            $table->id();
            /* Foreign Key Assign */
            $table->foreignId('resource_category_id')->constrained('resource_categories')->onDelete('cascade')->comment('resource_category_id means resource_categories table id');
            $table->string('learner_type', 255)->comment('0-External Contractors, 1-Employees, 2-Hourly, 3-Internal Contractors; comma separated for multiple types');
            $table->string('doc_title', 255)->comment('Document Title');
            /* Foreign Key Assign */
            $table->foreignId('user_id')->constrained('users')->comment('user_id means users table id and used as documents created by');
            $table->tinyInteger('status')->default(1)->comment('1=active,0=inactive');
            $table->timestamp('published_at')->nullable()->comment('published_at means document published date time | status - 1 active means published');

            /* Index Assign */
            $table->index(['resource_category_id', 'learner_type', 'doc_title', 'user_id', 'status'], 'idx_resource_docs');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resource_documents');
    }
};
