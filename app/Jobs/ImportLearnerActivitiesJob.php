<?php

namespace App\Jobs;

use App\Models\ActivityImport;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\LearnerActivityLog;
use App\Models\ScormSession;
use App\Models\User;
use Carbon\Carbon;
use DateInterval;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ImportLearnerActivitiesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $importId;
    protected $baseUrl = 'https://api.reach360.com/reports/activity?limit=2000';
    protected $token   = '1fe36114-934d-494a-86da-365de38345a1.ftJSwDM4BW2Uu8JnKnAixazcueDFgLzdseXjezRv77dOjw'; // Replace

    public function __construct($importId)
    {
        $this->importId = $importId;
    }

    public function handle()
    {
        $import = ActivityImport::find($this->importId);

        if (!$import || $import->status === 'completed') {
            return;
        }

        $import->update(['status' => 'running']);

        $maxPagesPerRun = 1000; // Safety limit to prevent infinite loops
        $currentPageCount = 0;

        $url = $import->next_url ?? $this->baseUrl;

        while ($url && $currentPageCount < $maxPagesPerRun) {

            $response = Http::withToken($this->token)
                ->get($url);

            if (!$response->successful()) {
                $import->update([
                    'status' => 'failed',
                    'error_message' => $response->body()
                ]);
                return;
            }

            $data = $response->json();

            if (empty($data['sessions'])) {
                break;
            }

            /*
            |--------------------------------------------------------------------------
            | Preload Users & Courses (AVOID N+1)
            |--------------------------------------------------------------------------
            */

            $emails = collect($data['sessions'])
                ->pluck('email')
                ->filter()
                ->map(fn($e) => strtolower(trim($e)))
                ->unique()
                ->values()
                ->toArray();
            $courseIds = collect($data['sessions'])->pluck('courseId')->unique();

            $users = User::whereIn('email', $emails)
                ->get()
                ->keyBy(fn($user) => strtolower($user->email));
            $courses = Course::whereIn('articulate_courses_id', $courseIds)
                ->get()
                ->keyBy('articulate_courses_id');

            foreach ($data['sessions'] as $session) {


                $email = strtolower(trim($session['email'] ?? ''));

                if (!$email) {
                    continue;
                }

                $user = $users[$email] ?? null;
                $course = $courses[$session['courseId']] ?? null;

                if (!$user || !$course) {
                    continue;
                }
                $enrollment = CourseEnrollment::where([
                    'user_id' => $user->id,
                    'course_id' => $course->id
                ])->first();

                if (!$enrollment) {
                    continue;
                }

                $duration = !empty($session['duration'])
                    ? $this->convertIsoToSeconds($session['duration'])
                    : 0;

                /*
                |--------------------------------------------------------------------------
                | Prevent Duplicate ScormSession
                |--------------------------------------------------------------------------
                */

                ScormSession::Create(
                    [
                        'user_id' => $user->id,
                        'course_id' => $course->id,
                        'session_time_iso' => $session['duration'],
                        'score' => (int) ($session['quizScorePercent'] ?? 0),
                        'course_enrollment_id' => $enrollment->id,
                        'course_version_id' => 1,
                        'course_name' => $session['courseTitle'],
                        'session_key' => Str::random(15),
                        'completion' => $enrollment->status ?? 1,
                        'session_time' => $duration,
                        'visited_lesson_count' => (int) ($session['numberOfLessonsCompleted'] ?? 0),
                        'created_at' => Carbon::parse($session['startedAt']),
                    ]
                );

                /*
            |--------------------------------------------------------------------------
            | Prevent Duplicate Log Entry
            |--------------------------------------------------------------------------
            */

                LearnerActivityLog::Create(
                    [
                        'course_api_id'  => $session['courseId'],
                        'course_user_id' => $session['userId'],
                        'course_id' => $course->id,
                        'user_id'   => $user->id,
                        'status'    => 1,
                    ]
                );

                $import->increment('total_imported');
            }

            $url = $data['nextUrl'] ?? null;

            $import->update(['next_url' => $url]);

            $currentPageCount++;
            $import->increment('pages_processed');
        }

        $import->update([
            'status' => $url ? 'paused' : 'completed',
            'finished_at' => $url ? null : now(),
            'next_url' => $url
        ]);
    }

    // private function convertIsoToSeconds($isoDuration)
    // {
    //     try {
    //         // Remove fractional seconds (e.g., `0.1S` → `0S`)
    //         $isoDuration = preg_replace('/\.\d+S/', 'S', $isoDuration);
    //         $interval = new DateInterval($isoDuration);
    //         return ($interval->h * 3600) + ($interval->i * 60) + $interval->s;
    //     } catch (Exception $e) {
    //         return 0; // Return 0 in case of an invalid format
    //     }
    // }
   
    private function convertIsoToSeconds($isoDuration)
    {
        try {
            preg_match('/PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+(\.\d+)?)S)?/', $isoDuration, $matches);

            $hours   = isset($matches[1]) ? (int) $matches[1] : 0;
            $minutes = isset($matches[2]) ? (int) $matches[2] : 0;
            $seconds = isset($matches[3]) ? (float) $matches[3] : 0;

            return ($hours * 3600) + ($minutes * 60) + $seconds;
        } catch (\Exception $e) {
            return 0;
        }
    }
}
