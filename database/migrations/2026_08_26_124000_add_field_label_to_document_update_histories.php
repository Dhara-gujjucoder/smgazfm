<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('controlled_document_update_histories', function (Blueprint $table) {
            $table->string('field', 80)->nullable()->after('user_id');
            $table->string('field_label', 120)->nullable()->after('field');
        });
    }

    public function down(): void
    {
        Schema::table('controlled_document_update_histories', function (Blueprint $table) {
            $table->dropColumn(['field', 'field_label']);
        });
    }
};
