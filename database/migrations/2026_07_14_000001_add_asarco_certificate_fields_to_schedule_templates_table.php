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
        Schema::table('schedule_templates', function (Blueprint $table) {
            $table->boolean('asarco_certificate')->default(0)->after('msha_certificate');
            $table->unsignedBigInteger('schedule_certificate_id')->nullable()->after('asarco_certificate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schedule_templates', function (Blueprint $table) {
            $table->dropColumn(['asarco_certificate', 'schedule_certificate_id']);
        });
    }
};
