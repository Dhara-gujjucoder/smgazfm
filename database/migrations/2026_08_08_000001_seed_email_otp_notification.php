<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!DB::table('email_notification')->where('id', 37)->exists()) {
            DB::table('email_notification')->insert([
                'id'            => 37,
                'email_type'    => 'email_otp',
                'email_subject' => 'Email OTP',
                'email_body'    => 'Email OTP',
                'email_status'  => 0,
                'attachment'    => null,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('email_notification')->where('id', 37)->delete();
    }
};
