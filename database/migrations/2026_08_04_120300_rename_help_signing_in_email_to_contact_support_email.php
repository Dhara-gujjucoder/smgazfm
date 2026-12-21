<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('manager_splash_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('manager_splash_settings', 'contact_support_email')) {
                $table->string('contact_support_email')->nullable()->after('assistance_email');
            }
        });

        if (Schema::hasColumn('manager_splash_settings', 'help_signing_in_email')) {
            DB::table('manager_splash_settings')->orderBy('id')->each(function ($row) {
                if (!empty($row->help_signing_in_email) && empty($row->contact_support_email)) {
                    DB::table('manager_splash_settings')
                        ->where('id', $row->id)
                        ->update(['contact_support_email' => $row->help_signing_in_email]);
                }
            });

            Schema::table('manager_splash_settings', function (Blueprint $table) {
                $table->dropColumn('help_signing_in_email');
            });
        }
    }

    public function down(): void
    {
        Schema::table('manager_splash_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('manager_splash_settings', 'help_signing_in_email')) {
                $table->string('help_signing_in_email')->nullable()->after('assistance_email');
            }
        });

        if (Schema::hasColumn('manager_splash_settings', 'contact_support_email')) {
            DB::table('manager_splash_settings')->orderBy('id')->each(function ($row) {
                if (!empty($row->contact_support_email) && empty($row->help_signing_in_email)) {
                    DB::table('manager_splash_settings')
                        ->where('id', $row->id)
                        ->update(['help_signing_in_email' => $row->contact_support_email]);
                }
            });

            Schema::table('manager_splash_settings', function (Blueprint $table) {
                $table->dropColumn('contact_support_email');
            });
        }
    }
};
