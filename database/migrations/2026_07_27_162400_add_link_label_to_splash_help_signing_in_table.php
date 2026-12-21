<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('splash_help_signing_in', function (Blueprint $table) {
            $table->string('link_label')->nullable()->after('link');
        });
    }

    public function down(): void
    {
        Schema::table('splash_help_signing_in', function (Blueprint $table) {
            $table->dropColumn('link_label');
        });
    }
};
