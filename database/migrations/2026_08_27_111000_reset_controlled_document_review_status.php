<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('controlled_documents')
            ->where('review_status', 1)
            ->update(['review_status' => 0]);
    }

    public function down(): void
    {
        DB::table('controlled_documents')
            ->where('publish_status', 0)
            ->where('status', 'draft')
            ->update(['review_status' => 1]);
    }
};
