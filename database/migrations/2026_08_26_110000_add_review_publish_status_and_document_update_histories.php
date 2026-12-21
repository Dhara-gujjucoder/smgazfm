<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('controlled_documents', function (Blueprint $table) {
            $table->tinyInteger('review_status')->default(1)->after('status')->comment('1=active, 0=inactive');
            $table->tinyInteger('publish_status')->default(0)->after('review_status')->comment('1=active, 0=inactive');
        });

        DB::table('controlled_documents')
            ->where('status', 'active')
            ->update(['publish_status' => 1]);

        Schema::create('controlled_document_update_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('document_id');
            $table->unsignedBigInteger('document_version_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('field', 80);
            $table->string('field_label', 120);
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['document_id', 'created_at'], 'idx_cduh_doc_time');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('controlled_document_update_histories');

        Schema::table('controlled_documents', function (Blueprint $table) {
            $table->dropColumn(['review_status', 'publish_status']);
        });
    }
};
