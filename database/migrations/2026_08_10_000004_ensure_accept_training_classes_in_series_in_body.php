<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $notification = DB::table('email_notification')->where('id', 24)->first();

        if (!$notification || !is_string($notification->email_body)) {
            return;
        }

        $body = $notification->email_body;

        $body = preg_replace(
            '/<(span|b|strong|font)[^>]*>\s*(\[classes_in_series\])\s*<\/\1>/i',
            '$2',
            $body
        );
        $body = preg_replace('/<(span|b|strong|font)[^>]*>\s*<\/\1>/i', '', $body);

        if (!str_contains($body, '[classes_in_series]')) {
            $body .= '<p>[classes_in_series]</p>';
        }

        DB::table('email_notification')->where('id', 24)->update([
            'email_body' => $body,
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        //
    }
};
