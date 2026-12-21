<?php

namespace App\Jobs;

use App\Jobs\GenerateCertificateJob;
use App\Models\CertificateSettings;
use App\Models\Course;
use App\Models\CourseApiLearnerLog;
use App\Models\CourseComplete;
use App\Models\CourseEnrollment;
use App\Models\CourseImport;
use App\Models\LearnerCertificate;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class ImportCourseLearnersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $courseId;
    protected $after;
    protected $baseUrl = 'https://api.reach360.com';
    protected $token   = '1fe36114-934d-494a-86da-365de38345a1.ftJSwDM4BW2Uu8JnKnAixazcueDFgLzdseXjezRv77dOjw'; // Replace
    public $timeout = 1200;
    public $tries = 5;

    protected $importId;

    /**
     * Create a new job instance.
     */
    public function __construct($importId)
    {
        $this->importId = $importId;
    }


    public function handle()
    {
        DB::connection()->disableQueryLog(); //  VERY IMPORTANT

        $import = CourseImport::findOrFail($this->importId);
        $import->update(['status' => 'processing']);

        $course = Course::where('articulate_courses_id', $import->course_id)
            ->firstOrFail();

        $params = [
            'limit' => 1000,
        ];

        if ($import->last_after) {
            $params['after'] = $import->last_after;
        }

        $certificatesToGenerate = [];
        $totalImported = 0;
    
        do {

            $response = Http::timeout(60)
                ->withHeaders([
                    'Content-Type'  => 'application/json',
                    'Authorization' => 'Bearer ' . $this->token,
                ])
                ->get($this->baseUrl . "/reports/courses/{$import->course_id}", $params);

            if (!$response->successful()) {
                throw new \Exception('API request failed');
            }

            $data = $response->json();

            if (!empty($data['learners'])) {


                $learners = collect($data['learners']);

                // Normalize & unique emails
                $emails = $learners
                    ->pluck('email')
                    ->filter()
                    ->map(fn($e) => strtolower(trim($e)))
                    ->unique()
                    ->values()
                    ->toArray();

                // Preload existing users
                $existingUsers = User::whereIn('email', $emails)
                    ->get()
                    ->keyBy(fn($user) => strtolower($user->email));


                foreach ($learners as $learner) {


                    // skip deleted learners
                    if (!empty($learner['userDeleted']) && $learner['userDeleted'] === true) {
                        Log::info('Skipping deleted learner: ' . $learner['email']);
                        continue;
                    }

                    if (empty($learner['email'])) {
                        continue;
                    }

                    /* ================= USER ================= */

                    $email = strtolower(trim($learner['email']));
                    $isNewUser = false;

                    /* ================= USER ================= */

                    if (isset($existingUsers[$email])) {

                        $user = $existingUsers[$email];
                    } else {

                        try {

                            $user = User::create([
                                'first_name' => $learner['firstName'] ?? '',
                                'last_name'  => $learner['lastName'] ?? '',
                                'name'       => trim(($learner['firstName'] ?? '') . ' ' . ($learner['lastName'] ?? '')),
                                'email'      => $email,
                                'password'   => Hash::make('123456789'),
                                'created_by' => 1,
                                'imported'   => 5,
                                'learner_type' => 0,
                                'status'     => 1,
                            ]);

                            $user->assignRole('learner');

                            $isNewUser = true;
                            $totalImported++;
                        } catch (QueryException $e) {

                            // Duplicate email protection
                            if ($e->errorInfo[1] == 1062) {
                                $user = User::where('email', $email)->first();
                            } else {
                                throw $e;
                            }
                        }

                        $existingUsers[$email] = $user;
                    }

                    $logStatus = $isNewUser ? 1 : 2;

                    /* ================= PROGRESS ================= */

                    $progressStatus = match ($learner['status'] ?? null) {
                        'Complete'    => 3,
                        'In Progress' => 2,
                        'Not Started' => 1,
                        default       => 1
                    };

                    /* ================= ENROLLMENT ================= */

                    CourseEnrollment::updateOrCreate(
                        [
                            'course_id' => $course->id,
                            'user_id'   => $user->id,
                        ],
                        [
                            'progress'    => $learner['progress'] ?? 0,
                            'passing_score' => 0,
                            'quiz_score'  => $learner['quizScorePercent'] ?? 0,
                            'status'      => $progressStatus,
                            'created_by'  => 1,
                        ]
                    );
                    // DB::table('course_enrollments')->insertOrIgnore([
                    //     'course_id'   => $course->id,
                    //     'user_id'     => $user->id,
                    //     'progress'    => $learner['progress'] ?? 0,
                    //     'passing_score' => 0,
                    //     'quiz_score'  => $learner['quizScorePercent'] ?? 0,
                    //     'status'      => $progressStatus,
                    //     'created_by'  => 1,
                    //     'created_at'  => now(),
                    //     'updated_at'  => now(),
                    // ]);

                    /* ================= COMPLETION ================= */

                    if ($progressStatus == 3) {

                        $completedAt = !empty($learner['completedAt'])
                            ? Carbon::parse($learner['completedAt'])->toDateString()
                            : now()->toDateString();

                        DB::table('course_completes')->insertOrIgnore([
                            'user_id'       => $user->id,
                            'course_id'     => $course->id,
                            'session_id'    => 0,
                            'certificate_id' => null,
                            'start_date'    => $completedAt,
                            'end_date'      => $completedAt,
                            'created_at'    => now(),
                            'updated_at'    => now(),
                        ]);

                        $certificateId = DB::table('learner_certificate')
                            ->insertGetId([
                                'user_id'   => $user->id,
                                'course_id' => $course->id,
                                'certificate_settings_id' => $course->certificate_id,
                                'date'      => $completedAt,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);

                        $certificatesToGenerate[] = $certificateId;
                    }

                    /* ================= API LOG ================= */

                    DB::table('course_api_learner_logs')->updateOrInsert(
                        [
                            'course_api_log_id' => $import->id,
                            'user_api_id'       => $learner['userId'],
                        ],
                        [
                            'course_id'     => $course->id,
                            'course_api_id' => $course->articulate_courses_id,
                            'user_id'       => $user->id,
                            'status'        => $logStatus,
                            'created_by'    => 1,
                            'updated_at'    => now(),
                        ]
                    );
                }
            }

            $nextAfter = null;

            if (!empty($data['nextUrl'])) {
                parse_str(parse_url($data['nextUrl'], PHP_URL_QUERY), $query);
                $nextAfter = $query['after'] ?? null;

                if ($nextAfter) {
                    $params['after'] = $nextAfter;
                    $import->update(['last_after' => $nextAfter]);
                }
            }
        } while ($nextAfter);

        /*  Dispatch certificates AFTER import */
        foreach ($certificatesToGenerate as $certificateId) {
            GenerateCertificateJob::dispatch($certificateId)
                ->onQueue('certificates');
        }

        $import->update([
            'status' => 'completed',
            'total_imported' => $totalImported,
            'last_after' => null
        ]);
    }

    public function failed(\Throwable $e)
    {
        CourseImport::where('id', $this->importId)
            ->update([
                'status' => 'failed',
                'error' => $e->getMessage()
            ]);
    }

    /**
     * Store a learner in the database.
     *
     * @param array $learner
     * @param int $course_id
     * @param int $import_id
     * @return \App\Models\User
     */
}
