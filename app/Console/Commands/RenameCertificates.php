<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Course;
use App\Models\QuizAttempt;
use Illuminate\Support\Str;
use App\Models\ScormSession;
use App\Models\CourseComplete;
use App\Models\LearningPath;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Console\Command;
use App\Models\CourseEnrollment;
use App\Models\LearnerCertificate;
use App\Models\CertificateSettings;
use Illuminate\Support\Facades\Log;
use App\Models\LearningPathEnrollment;
use Illuminate\Support\Facades\Storage;

class RenameCertificates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:rename-certificates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    // public function handle()
    // {
    //     Log::info('Starting certificate renaming process...');

    //     // 1. Get all certificates to process
    //     $certificates = LearnerCertificate::all();
    //     $total = $certificates->count();

    //     Log::info("Total certificates found: {$total}");

    //     $updatedCount = 0;
    //     $failedCount = 0;

    //     foreach ($certificates as $certificate) {
    //         $oldPathInDb = $certificate->certificate_path;

    //         if (empty($oldPathInDb)) {
    //             // Use Log::warning for skipping logic
    //             Log::warning("Skipping Certificate ID {$certificate->id}: No path stored in the database. Path was empty.");

    //             continue;
    //         }

    //         // A. Extract the old filename from the full URL
    //         $oldFilename = basename($oldPathInDb);

    //         // The file is expected to be in the 'certificates' directory inside the 'public' disk
    //         $oldStoragePath = 'certificates/' . $oldFilename; // Corrected path

    //         // Generate the new unique filename
    //         try {
    //             $randomString = bin2hex(random_bytes(10));
    //         } catch (\Exception $e) {
    //             // Log exception failure
    //             Log::error("Failed to generate random bytes for ID {$certificate->id}. Falling back to Str::random.", ['exception' => $e]);
    //             $randomString = Str::random(20);
    //         }

    //         $newFilename = "{$randomString}.pdf";
    //         $newStoragePath = 'certificates/' . $newFilename;

    //         // Log the rename action start
    //         Log::info("Processing ID: {$certificate->id}. Renaming '{$oldFilename}' to '{$newFilename}'.");

    //         //  RENAME THE FILE ON DISK 
    //         if (Storage::disk('public')->exists($oldStoragePath)) {

    //             // Attempt to rename/move the file
    //             if (Storage::disk('public')->move($oldStoragePath, $newStoragePath)) {

    //                 // Log successful file rename
    //                 Log::info("SUCCESS: File renamed on disk for ID {$certificate->id}.");

    //                 // UPDATE THE DATABASE PATH
    //                 // Replace the old filename part of the URL with the new filename
    //                 $newPathInDb = str_replace($oldFilename, $newFilename, $oldPathInDb);

    //                 $certificate->certificate_path = $newPathInDb;
    //                 $certificate->save();

    //                 // Log successful DB update
    //                 Log::info("SUCCESS: Database path updated for ID {$certificate->id}. New path: {$newPathInDb}");

    //                 $updatedCount++;
    //             } else {
    //                 // Log file rename failure
    //                 Log::error("FAILURE: Failed to rename file on disk for ID: {$certificate->id}. Path: {$oldStoragePath}");

    //                 $failedCount++;
    //             }

    //         } else {
    //             // Log file not found warning
    //             Log::warning("WARNING: File not found on disk at '{$oldStoragePath}' for ID {$certificate->id}. Updating database path only.");

    //             // Even if the file is missing, we can still update the database path if needed, 
    //             $newPathInDb = str_replace($oldFilename, $newFilename, $oldPathInDb);
    //             $certificate->certificate_path = $newPathInDb;
    //             $certificate->save();

    //             Log::info("SUCCESS: Database path updated despite missing file for ID {$certificate->id}. New path: {$newPathInDb}");
    //             $updatedCount++;
    //         }

    //     }

    //     // Log final summary
    //     Log::info('--- Certificate Renaming Summary ---');
    //     Log::info("Total Processed: {$total}");
    //     Log::info("Successfully Renamed & Updated: {$updatedCount}");
    //     Log::warning("Failed Renames: {$failedCount}");

    // }

    public function handle()
    {

        // $records = ScormSession::where('id', '>', 1358)->groupBy('course_id')->pluck('course_id');

        $processed_sessions = collect();
        $failed_sessions = collect();

        $sessions = ScormSession::get();

        foreach ($sessions as $session) {

            $course_enrollment = $session->course_enrollment;
            if ($course_enrollment->status == 3) {

                $quiz_attempts =  QuizAttempt::where('user_id', $session->user_id)
                    ->where('course_id', $session->course_id)
                    ->get();

                // Skip duplicate user-course pairs
                // if ($processed_sessions->contains(function ($item) use ($course_enrollment) {
                //     return $item['user_id'] == $course_enrollment->user_id
                //         && $item['course_id'] == $course_enrollment->course_id;
                // })) {
                //     continue;
                // }

                if (!$course_enrollment) {
                    $failed_sessions->push([
                        'session_id' => $session->id,
                        'course_id' => $session->course_id,
                        'user_id' => $session->user_id,
                        'reason' => 'No course enrollment found',
                    ]);
                    continue; // Skip if relation missing
                }

                if ($quiz_attempts->count() <= 0) {

                    $failed_sessions->push([
                        'session_id' => $session->id,
                        'course_id' => $session->course_id,
                        'user_id' => $session->user_id,
                        'reason' => 'No quiz attempts found',
                    ]);
                    continue; // Skip if no quiz attempts
                }

                if ($quiz_attempts->count() > 0) {

                    $all_attempt = QuizAttempt::where('user_id', $course_enrollment->user_id)
                        ->where('course_id', $course_enrollment->course_id)
                        ->get();

                    $all_attempt->each(function ($attempt) {
                        $attempt->is_final_attempt = 0;
                        $attempt->save();
                    });

                    $final_attempt = QuizAttempt::where('user_id', $course_enrollment->user_id)
                        ->where('course_id', $course_enrollment->course_id)
                        ->orderBy('quiz_score', 'DESC')->first();

                    if (!$final_attempt) {
                        $failed_sessions->push([
                            'session_id' => $session->id,
                            'course_id' => $session->course_id,
                            'user_id' => $session->user_id,
                            'reason' => 'No valid final attempt found',
                        ]);
                        continue; // no final attempt found
                    }

                    $final_attempt->is_final_attempt = 1;
                    $final_attempt->save();

                    $course_enrollment->quiz_score = $final_attempt->quiz_score;
                    $course_enrollment->passing_score = $final_attempt->passing_score;
                    // $course_enrollment->status = 3; // Completed
                    $course_enrollment->save();

                    $final_session = ScormSession::where('id', $final_attempt->scorm_session_id)->first();
                    if ($final_session) {
                        $final_session->completion = 1;
                        $final_session->save();
                    }

                    // //Create or update the course completion record
                    // $course_complete = CourseComplete::firstOrCreate(
                    //     [
                    //         'user_id' => (int)$course_enrollment->user_id,
                    //         'course_id' => (int)$course_enrollment->course_id,
                    //     ],
                    //     [
                    //         'session_id' => $session->id,
                    //         'certificate_id' => null,
                    //         'start_date'      => $course_enrollment->first_scorm_session->created_at->toDateString() ?? now()->toDateString(),
                    //         'end_date'        => now()->toDateString(),
                    //     ]
                    // );


                    // $course = Course::findOrFail($course_enrollment->course_id);
                    // $certificateSettings = CertificateSettings::where('id', $course->certificate_id)->first();

                    // if (!$certificateSettings) {
                    //     $failed_sessions->push([
                    //         'session_id' => $session->id,
                    //         'course_id' => $session->course_id,
                    //         'user_id' => $session->user_id,
                    //         'reason' => 'Certificate settings not found',
                    //     ]);
                    //     continue;
                    // }

                    // $learner_certificate = LearnerCertificate::firstOrCreate(
                    //     [
                    //         'user_id' => (int)$course_enrollment->user_id,
                    //         'course_id' => (int)$course_enrollment->course_id,
                    //     ],
                    //     [
                    //         'certificate_settings_id' => $certificateSettings->id,
                    //         'date' => Carbon::now(),
                    //     ]
                    // );
                    // // Only generate PDF if it was newly created
                    // if ($learner_certificate->wasRecentlyCreated) {
                    //     // $certificate_response = $this->generatePDF($learner_certificate->id);
                    //     $learner_certificate->certificate_path = $certificate_response['file_url'];
                    //     $learner_certificate->save();
                    // }

                    // Store processed data safely
                    $processed_sessions->push([
                        'session_id' => $session->id,
                        'course_id' => $course_enrollment->course_id,
                        'user_id' => $course_enrollment->user_id,
                        'course_enrollment_id' => $course_enrollment->id,
                        'final_quiz_attempt_id' => $final_attempt->id,
                        'quiz_score' => $final_attempt->quiz_score,
                        'passing_score' => $final_attempt->passing_score,
                    ]);
                }

                // 
            }
        }

        Log::info('Processing completed');
        Log::info($processed_sessions);
        Log::info('Failed sessions:');
        Log::info($failed_sessions);
        // return [
        //     'processed_sessions' => $processed_sessions,
        //     'failed_sessions' => $failed_sessions,
        // ];
    }

    function generatePDF($learner_certificate_id, $type = 'course')
    {
        Log::info($type);

        $certificate = LearnerCertificate::findOrFail($learner_certificate_id);
        $course_enrollment = CourseEnrollment::where('user_id', $certificate->user_id)
            ->where('course_id', $certificate->course_id)
            ->first();
        $learning_path_enrollment = LearningPathEnrollment::where('user_id', $certificate->user_id)
            ->where('learning_path_id', $certificate->learning_path_id)
            ->first();

        if ($type == 'course') {
            $course = Course::findOrFail($certificate->course_id);
            $certificateSettings = CertificateSettings::where('id', $course->certificate_id)->first();
        } elseif ($type == 'learning_path') {
            $learning_path = LearningPath::findOrFail($certificate->learning_path_id);
            $certificateSettings = CertificateSettings::where('id', $learning_path->certificate_id)->first();
        } else {
            $certificateSettings = CertificateSettings::default()->first();
        }




        // Log::info('learning_path_enrollment in pdf');
        // Generate a unique filename

        // return view('certificate.certificate', [
        //     'certificateSettings' => CertificateSettings::default()->first(),
        //     'course' => Course::find(1),
        //     'user' => User::find(1),
        //       'enrollment' => $enrollment
        // ]);
        $html = view('certificate.certificate', [
            'certificateSettings' => $certificateSettings,
            'course_enrollment' => $course_enrollment,
            'learning_path_enrollment' => $learning_path_enrollment,
            'certificate' => $certificate, // Pass the certificate model to the view
            'type' => $type, // Pass the type to the view
        ])->render(); // Already rendered HTML content

        $pdf = Pdf::setOptions(['isRemoteEnabled' => true])
            ->loadHtml($html)
            ->setPaper('a4', 'landscape');

        $random_string = bin2hex(random_bytes(10));
        $filename = "{$random_string}.pdf";
        $path = storage_path("app/public/certificates/{$filename}");

        // Log::info($path . ' in pdf');

        if (!file_exists(storage_path('app/public/certificates'))) {
            mkdir(storage_path('app/public/certificates'), 0777, true); // create with full permissions, recursively
        }
        // Force remove the file first
        if (file_exists($path)) {
            @unlink($path); // The @ suppresses any error if file is locked
        }

        $pdf->save($path);
        Log::info('save in pdf');
        return [
            'file_url' => asset("storage/certificates/{$filename}"),
            'file_path' => $path,
            'filename' => $filename,
        ];
        // Log::info('Starting certificate renaming process...');

        // // 1. Get all certificates to process
        // $certificates = LearnerCertificate::all();
        // $total = $certificates->count();

        // Log::info("Total certificates found: {$total}");

        // $updatedCount = 0;
        // $failedCount = 0;

        // foreach ($certificates as $certificate) {
        //     $oldPathInDb = $certificate->certificate_path;

        //     if (empty($oldPathInDb)) {
        //         // Use Log::warning for skipping logic
        //         Log::warning("Skipping Certificate ID {$certificate->id}: No path stored in the database. Path was empty.");

        //         continue;
        //     }

        //     // A. Extract the old filename from the full URL
        //     $oldFilename = basename($oldPathInDb);

        //     // The file is expected to be in the 'certificates' directory inside the 'public' disk
        //     $oldStoragePath = 'certificates/' . $oldFilename; // Corrected path

        //     // Generate the new unique filename
        //     try {
        //         $randomString = bin2hex(random_bytes(10));
        //     } catch (\Exception $e) {
        //         // Log exception failure
        //         Log::error("Failed to generate random bytes for ID {$certificate->id}. Falling back to Str::random.", ['exception' => $e]);
        //         $randomString = Str::random(20);
        //     }

        //     $newFilename = "{$randomString}.pdf";
        //     $newStoragePath = 'certificates/' . $newFilename;

        //     // Log the rename action start
        //     Log::info("Processing ID: {$certificate->id}. Renaming '{$oldFilename}' to '{$newFilename}'.");

        //     //  RENAME THE FILE ON DISK 
        //     if (Storage::disk('public')->exists($oldStoragePath)) {

        //         // Attempt to rename/move the file
        //         if (Storage::disk('public')->move($oldStoragePath, $newStoragePath)) {

        //             // Log successful file rename
        //             Log::info("SUCCESS: File renamed on disk for ID {$certificate->id}.");

        //             // UPDATE THE DATABASE PATH
        //             // Replace the old filename part of the URL with the new filename
        //             $newPathInDb = str_replace($oldFilename, $newFilename, $oldPathInDb);

        //             $certificate->certificate_path = $newPathInDb;
        //             $certificate->save();

        //             // Log successful DB update
        //             Log::info("SUCCESS: Database path updated for ID {$certificate->id}. New path: {$newPathInDb}");

        //             $updatedCount++;
        //         } else {
        //             // Log file rename failure
        //             Log::error("FAILURE: Failed to rename file on disk for ID: {$certificate->id}. Path: {$oldStoragePath}");

        //             $failedCount++;
        //         }

        //     } else {
        //         // Log file not found warning
        //         Log::warning("WARNING: File not found on disk at '{$oldStoragePath}' for ID {$certificate->id}. Updating database path only.");

        //         // Even if the file is missing, we can still update the database path if needed, 
        //         $newPathInDb = str_replace($oldFilename, $newFilename, $oldPathInDb);
        //         $certificate->certificate_path = $newPathInDb;
        //         $certificate->save();

        //         Log::info("SUCCESS: Database path updated despite missing file for ID {$certificate->id}. New path: {$newPathInDb}");
        //         $updatedCount++;
        //     }

        // }

        // // Log final summary
        // Log::info('--- Certificate Renaming Summary ---');
        // Log::info("Total Processed: {$total}");
        // Log::info("Successfully Renamed & Updated: {$updatedCount}");
        // Log::warning("Failed Renames: {$failedCount}");
        $type = 'course';

        $query = LearnerCertificate::query();
        $query->chunk(50, function ($certificates) use ($type) {

            foreach ($certificates as $certificate) {

                $course_enrollment = CourseEnrollment::where('user_id', $certificate->user_id)
                    ->where('course_id', $certificate->course_id)
                    ->first();
                $learning_path_enrollment = LearningPathEnrollment::where('user_id', $certificate->user_id)
                    ->where('learning_path_id', $certificate->learning_path_id)
                    ->first();

                if ($type == 'course') {
                    $course = Course::findOrFail($certificate->course_id);
                    $certificateSettings = CertificateSettings::where('id', $course->certificate_id)->first();
                } elseif ($type == 'learning_path') {
                    $learning_path = LearningPath::findOrFail($certificate->learning_path_id);
                    $certificateSettings = CertificateSettings::where('id', $learning_path->certificate_id)->first();
                } else {
                    $certificateSettings = CertificateSettings::default()->first();
                }


                $html = view('certificate.certificate', [
                    'certificateSettings' => $certificateSettings,
                    'course_enrollment' => $course_enrollment,
                    'learning_path_enrollment' => $learning_path_enrollment,
                    'certificate' => $certificate, // Pass the certificate model to the view
                    'type' => $type, // Pass the type to the view
                ])->render(); // Already rendered HTML content

                $pdf = Pdf::setOptions(['isRemoteEnabled' => true])
                    ->loadHtml($html)
                    ->setPaper('a4', 'landscape');

                $random_string = bin2hex(random_bytes(10));
                $filename = "{$random_string}.pdf";
                $path = storage_path("app/public/certificates/{$filename}");


                if (!file_exists(storage_path('app/public/certificates'))) {
                    mkdir(storage_path('app/public/certificates'), 0777, true); // create with full permissions, recursively
                }
                // Force remove the file first
                if (file_exists($path)) {
                    @unlink($path); // The @ suppresses any error if file is locked
                }

                $pdf->save($path);
                // Update the certificate record with the new file path
                $certificate->update([
                    'certificate_path' => asset("storage/certificates/{$filename}"),
                ]);
            }
        });
        // return 'success';

        Log::info("success");
    }
}
