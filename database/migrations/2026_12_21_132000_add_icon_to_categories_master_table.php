<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories_master', function (Blueprint $table) {
            $table->string('icon')->nullable()->after('type');
        });

        DB::table('categories_master')->where('type', 0)->update(['icon' => 'ti-shield-lock']);
        DB::table('categories_master')->where('type', 1)->update(['icon' => 'ti-certificate']);
        DB::table('categories_master')->where('type', 2)->update(['icon' => 'ti-spray']);

        Schema::dropIfExists('category_types');
    }

    public function down(): void
    {
        Schema::table('categories_master', function (Blueprint $table) {
            $table->dropColumn('icon');
        });
    }
};
