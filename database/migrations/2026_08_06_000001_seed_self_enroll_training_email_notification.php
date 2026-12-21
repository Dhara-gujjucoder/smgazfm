<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!DB::table('email_notification')->where('id', 36)->exists()) {
            DB::table('email_notification')->insert([
                'id'           => 36,
                'email_type'   => 'self_enroll_training',
                'email_subject'=> 'Self-Enroll Training Confirmation',
                'email_body'   => '<p>Hi [learner_name],</p>
<p>You have successfully self-enrolled in the following training schedule. Please review the details below:</p>
<p>Training Title: <b>[training_name]</b></p>
<p>Class: <b>[class_detail]</b></p>
<p>Location: <b>[location_detail]</b></p>
<p>Schedule Date: <b>[date]</b></p>
<p>Time: <b>[start_time] – [end_time]</b></p>
<p>Host: <b>[host_name]</b></p>
<p>Meeting Detail:<br><b>[meeting_detail]</b></p>
<p>Please make sure to attend the session on time.</p>
<p>If you have any questions or need further assistance, feel free to reach out.</p>',
                'email_status' => 1,
                'attachment'   => null,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('email_notification')->where('id', 36)->delete();
    }
};
