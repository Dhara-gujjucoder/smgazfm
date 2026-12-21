<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\ScormSession;

class SyncScormSessionStatus extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'scorm:sync-session-status';

    /**
     * The console command description.
     */
    protected $description = 'Sync SCORM session statuses using course_complets for all users and courses';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting SCORM session status sync...');

        DB::table('course_enrollments')
            ->whereNull('deleted_at')
            ->select('user_id', 'course_id')
            ->distinct()
            ->orderBy('user_id')
            ->chunk(500, function ($enrollments) {

                foreach ($enrollments as $enrollment) {

                    $userId   = $enrollment->user_id;
                    $courseId = $enrollment->course_id;

                    $completedSessionId = DB::table('course_completes')
                        ->where('user_id', $userId)
                        ->where('course_id', $courseId)
                        ->value('session_id');

                    // Reset
                    ScormSession::where('user_id', $userId)
                        ->where('course_id', $courseId)
                        ->update(['completion' => 2]);

                    // Mark completed
                    if ($completedSessionId) {
                        ScormSession::where('user_id', $userId)
                            ->where('course_id', $courseId)
                            ->where('id', '>=', $completedSessionId)
                            ->update(['completion' => 3]);
                    }
                }
            });

        $this->info('SCORM session status sync completed successfully.');

        return Command::SUCCESS;
    }
}
