<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CertificateSettings;
use App\Models\Course;
use App\Models\CourseComplete;
use App\Models\CourseEnrollment;
use App\Models\LearnerCertificate;
use App\Models\LearningPath;
use App\Models\LearningPathEnrollment;
use App\Models\QuizAttempt;
use App\Models\ScormSession;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ScriptController extends Controller
{
    public function completeCourseScript($user_id, $course_id, $session_id = null)
    {
        $user = User::find($user_id);
        // get enrollment details for generate certificate and status change
        $enrolled = CourseEnrollment::where('course_id', $course_id)
            ->where('user_id', $user->id)
            ->first();

        if ($session_id) {
            $session = ScormSession::find($session_id);
        } else {
            //get session details for generate certificate and status change
            $session = ScormSession::where([
                'user_id' => $user->id,
                'course_id' => $course_id,
            ])->latest()->first();
        }

        $course = Course::findOrFail($course_id);
        $certificate = CertificateSettings::default()->first();

        //get certificate settings
        $certificateSettings = CertificateSettings::where('id', $course->certificate_id)->first();
        if ($certificateSettings) {
            $certificate = $certificateSettings;
        }

        //mark session as completed
        $session->completion = 3;
        $session->save();


        //mark course as completed and store final score of quiz
        if ($enrolled->status != 3) {

            $last_quiz_attempt = QuizAttempt::where('user_id', $user->id)
                ->where('course_id', $enrolled->course_id)->where('scorm_session_id', $session->id)
                ->orderBy('id', 'desc')->first();

            if ($last_quiz_attempt) {
                $last_quiz_attempt->is_final_attempt = 1;
                $last_quiz_attempt->save();
            }
            $enrolled->quiz_score = $last_quiz_attempt->quiz_score ?? 0;
            $enrolled->passing_score = $last_quiz_attempt->passing_score ?? 0;
            $enrolled->save();
        }

        $enrolled->status = 3;
        $enrolled->save();

        // Create or update the course completion record
        $course_complete = CourseComplete::firstOrCreate(
            [
                'user_id' => (int)$user->id,
                'course_id' => (int)$course->id,
            ],
            [
                'session_id' => $session->id,
                'certificate_id' => null,
                'start_date' => optional($enrolled->first_scorm_session)->created_at?->toDateString() ?? now()->toDateString(),
                // 'start_date'      => $enrolled->first_scorm_session->created_at->toDateString() ?? now()->toDateString(),
                'end_date'        => now()->toDateString(),
            ]
        );

        // if the course has a certificate enabled, create or update the learner certificate
        // if ($course->certificate_status == 1) {
        $learner_certificate = LearnerCertificate::firstOrCreate(
            [
                'user_id' => (int)$user->id,
                'course_id' => (int)$course->id,
            ],
            [
                'certificate_settings_id' => $certificate->id,
                'date' => Carbon::now(),
            ]
        );
        // Only generate PDF if it was newly created
        if ($learner_certificate->wasRecentlyCreated) {
            $certificate_response = $this->generatePDF($learner_certificate->id);
            $learner_certificate->certificate_path = $certificate_response['file_url'];
            $learner_certificate->save();
        }

        // Create or update the course completion record
        $course_complete->certificate_id = $learner_certificate->id;
        $course_complete->save();

        // Return a response or redirect as needed
        return response()->json(['message' => 'Course marked as completed for user ID: ' . $user_id . ' and course ID: ' . $course_id]);
    }

    public function generatePDF($learner_certificate_id, $type = 'course')
    {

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
    }
}
