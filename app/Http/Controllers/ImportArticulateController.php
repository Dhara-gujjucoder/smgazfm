<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Jobs\ImportCourseLearnersJob;
use App\Jobs\ImportLearnerActivitiesJob;
use App\Models\ActivityImport;
use App\Models\Course;
use App\Models\CourseImport;
use App\Models\LearnerCertificate;
use App\Models\ScormSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ImportArticulateController extends Controller
{
    //import_course_learners
    public function import_course_learners(Request $request)
    {
        $courseId = $request->input('course_id');
        $import = CourseImport::firstOrCreate(
            ['course_id' => $courseId],
            ['status' => 'pending']
        );

        if ($import->status === 'processing') {
            return response()->json([
                'status' => 'error',
                'message' => 'Import already running'
            ]);
        }

        ImportCourseLearnersJob::dispatch($import->id);

        return response()->json([
            'status' => 'success',
            'message' => $import->status
        ]);
    }

    public function import_activities(Request $request)
    {
        $running = ActivityImport::whereIn('status', ['pending', 'running'])->first();

        if ($running) {
            ImportLearnerActivitiesJob::dispatch($running->id);
            // return response()->json([
            //     'status' => 'error',
            //     'message' => 'Import already exists. Please resume.'
            // ]);
        }

        $import = ActivityImport::create([
            'status' => 'pending',
            'started_at' => now(),
            'next_url' => null
        ]);

        ImportLearnerActivitiesJob::dispatch($import->id);

        return response()->json([
            'status' => 'success',
            'message' => 'Activities import started'
        ]);
    }

    public function clearImportData()
    {
        $importIDs = CourseImport::pluck('id');
        foreach ($importIDs as $importId) {

            DB::transaction(function () use ($importId) {

                $import = CourseImport::findOrFail($importId);

                $course = Course::where(
                    'articulate_courses_id',
                    $import->course_id
                )->firstOrFail();

                // Get user IDs from logs (only users imported in this job)
                $userIds = DB::table('course_api_learner_logs')
                    ->where('course_api_log_id', $importId)
                    ->pluck('user_id')
                    ->unique()
                    ->toArray();

                if (empty($userIds)) {
                    return;
                }

                /* ================= DELETE CHILD TABLES FIRST ================= */


                /* delete generated pdf file also from storage */
                $certificates = LearnerCertificate::whereIn('user_id', $userIds)
                    ->where('course_id', $course->id)
                    ->get();

                foreach ($certificates as $certificate) {

                    if ($certificate->certificate_path) {

                        // If storing relative path (recommended)
                        Storage::disk('public')->delete($certificate->certificate_path);
                    }

                    $certificate->delete(); // ✅ works now
                }

                DB::table('course_completes')
                    ->whereIn('user_id', $userIds)
                    ->where('course_id', $course->id)
                    ->delete();

                DB::table('course_enrollments')
                    ->whereIn('user_id', $userIds)
                    ->where('course_id', $course->id)
                    ->delete();

                /* ================= DELETE Activity Import Logs ================= */

                DB::table('learner_activity_logs')
                    ->whereIn('user_id', $userIds)
                    ->where('course_id', $course->id)
                    ->delete();


                ScormSession::where('course_id', $course->id)
                    ->whereIn('user_id', $userIds)
                    ->delete();



                /* ================= DELETE USERS (ONLY IF IMPORTED BY JOB) ================= */

                DB::table('users')
                    ->whereIn('id', $userIds)
                    ->where('imported', 5) // Important safety condition
                    ->delete();



                /* ================= RESET IMPORT ================= */
                DB::table('course_api_learner_logs')
                    ->where('course_api_log_id', $importId)
                    ->delete();

                $import->update([
                    'status' => 'pending',
                    'last_after' => null,
                    'total_imported' => 0
                ]);
            });
        }

        ActivityImport::truncate();

        return "Import data cleared successfully.";
    }
}
