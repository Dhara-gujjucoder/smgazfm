<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $notification = DB::table('email_notification')->where('id', 23)->first();

        if ($notification && is_string($notification->email_body)) {
            $body = $notification->email_body;

            // Unwrap Summernote/inline wrappers around HTML block tokens so series cards render in email clients.
            $body = preg_replace(
                '/<(span|b|strong|font)[^>]*>\s*(\[(?:classes_in_series|add_to_calendar|action_buttons_or_text)\])\s*<\/\1>/i',
                '$2',
                $body
            );
            $body = preg_replace('/<b>\s*<\/b>/i', '', $body);

            if (!str_contains($body, '[classes_in_series]')) {
                $body .= '<p>[classes_in_series]</p>';
            }

            DB::table('email_notification')->where('id', 23)->update([
                'email_body' => $body,
                'updated_at' => now(),
            ]);
        }

        $rule = DB::table('email_rules')->where('email_notification_id', 23)->first();
        if ($rule && is_string($rule->content) && !str_contains($rule->content, '[classes_in_series]')) {
            $extra = '<br>[add_to_calendar] shows the add-to-calendar button'
                . '<br>[classes_in_series] shows the recurring classes-in-series list (empty for single schedules)';

            DB::table('email_rules')->where('id', $rule->id)->update([
                'content' => rtrim($rule->content) . $extra,
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Intentionally left blank — body cleanup is safe to keep.
    }
};
