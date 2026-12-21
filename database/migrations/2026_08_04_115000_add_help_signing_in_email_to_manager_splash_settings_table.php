<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('manager_splash_settings', function (Blueprint $table) {
            // Kept for migration history; column renamed to contact_support_email in later migration.
            if (!Schema::hasColumn('manager_splash_settings', 'help_signing_in_email')
                && !Schema::hasColumn('manager_splash_settings', 'contact_support_email')) {
                $table->string('help_signing_in_email')->nullable()->after('assistance_email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('manager_splash_settings', function (Blueprint $table) {
            if (Schema::hasColumn('manager_splash_settings', 'help_signing_in_email')) {
                $table->dropColumn('help_signing_in_email');
            }
        });
    }
};
