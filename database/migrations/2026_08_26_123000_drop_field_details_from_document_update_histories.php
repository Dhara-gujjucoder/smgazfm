<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('controlled_document_update_histories', function (Blueprint $table) {
            $table->dropColumn(['field', 'field_label', 'old_value', 'new_value']);
        });
    }

    public function down(): void
    {
        Schema::table('controlled_document_update_histories', function (Blueprint $table) {
            $table->string('field', 80)->nullable();
            $table->string('field_label', 120)->nullable();
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
        });
    }
};
