<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Course;
use App\Models\QuizAttempt;
use App\Models\LearningPath;
use App\Models\ScormSession;
use Illuminate\Http\Request;
use App\Models\CourseComplete;
use App\Models\GeneralSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\CourseEnrollment;
use App\Models\LearnerCertificate;
use App\Models\CertificateSettings;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;
use App\Models\LearningPathEnrollment;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    public function edit($id)
    {
        $certificateSettings = CertificateSettings::where('id', $id)->first();
        $all_certificates = CertificateSettings::get();
        $generalSettings = GeneralSetting::first();
        return view('certificate.show', compact('certificateSettings', 'all_certificates', 'generalSettings'));
    }

    public function store(Request $request)
    {
        $certificate = CertificateSettings::create([
            'certificate_name' => $request->certificate_name,
        ]);

        return response()->json(['success' => true, 'message' => 'Certificate Added Successfully', 'id' => $certificate->id]);
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());

        $certificate = CertificateSettings::find($id);
        if ($request->input('switch1_state') == '1' && $certificate->custom_logo_path == null && !$request->hasFile('custom_logo')) {
            $request->validate(
                [
                    'switch1_state' => 'required',
                    'custom_logo' => 'required_if:switch1_state,1|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                ],
                [
                    'custom_logo.required_if' => 'Please Upload the image when Custom Logo is enabled.',
                    'custom_logo.image' => 'The Custom Logo must be an image.',
                    'custom_logo.mimes' => 'The Custom Logo must be a file of type: jpeg, png, jpg, gif, svg.',
                    'custom_logo.max' => 'The Custom Logo may not be greater than 2MB.',
                ]
            );
        }

        if ($certificate) {
            $data['custom_logo'] = $request->switch1_state;
            if ($data['custom_logo'] === "0") {
                $existingImagePath = $certificate->custom_logo_path;
                if ($existingImagePath) {
                    $fileName = basename($existingImagePath);
                    unlinkFile($fileName, 'certificate-logo');
                }
                $data['custom_logo_path'] = null;
            } else {
                if ($request->hasFile('custom_logo')) {
                    $existingImagePath = $certificate->custom_logo_path;
                    if ($existingImagePath) {
                        $fileName = basename($existingImagePath);
                        unlinkFile($fileName, 'certificate-logo');
                    }
                    $data['custom_logo_path'] = storeImage($request->file('custom_logo'), 'certificate-logo', 'certificate_logo_' . time());
                } else {
                    $data['custom_logo_path'] = $certificate->custom_logo_path ?? null;
                }
            }
            $data['company_name'] = $request->switch2_state;
            $data['duration'] = $request->switch3_state;
            $data['quiz_score'] = $request->switch4_state;
            $data['start_date'] = $request->switch5_state;
            $data['expire_date'] = $request->switch6_state;
            // dd($data);
            $certificate->update($data);
            return redirect()->back()->with('success', 'Certificate Settings Updated Successfully');
        }
        return redirect()->back()->with('error', 'Error updating certificate settings');
    }

    public function rename(Request $request, $id)
    {
        $certificate = CertificateSettings::find($id);
        if ($certificate) {
            $certificate->update(['certificate_name' => $request->certificate_rename]);
            return response()->json(['success' => true, 'message' => 'Certificate Name Updated Successfully', 'id' => $id]);
        }
        return response()->json(['success' => false, 'message' => 'Certificate not found']);
    }

    public function delete($id)
    {
        $certificate = CertificateSettings::find($id);
        if ($certificate) {
            $existingImagePath = $certificate->custom_logo_path;
            if ($existingImagePath) {
                $fileName = basename($existingImagePath);
                unlinkFile($fileName, 'certificate-logo');
            }
            $certificate->delete();
            $certificate = CertificateSettings::default()->first();
            if ($id) {
                $certificate = CertificateSettings::orderBy('created_at')->first();
            }
            return response()->json(['success' => true, 'message' => 'Certificate Deleted Successfully', 'id' => $certificate->id]);
        }
        return response()->json(['success' => false, 'message' => 'Certificate not found']);
    }

    public function setdefault($id)
    {
        $certificate = CertificateSettings::find($id);
        if ($certificate) {
            CertificateSettings::default()->update(['set_as_default' => 0]);
            $certificate->update(['set_as_default' => 1]);
            return response()->json(['success' => true, 'message' => 'Certificate Set as Default Successfully', 'id' => $id]);
        }
        return response()->json(['success' => false, 'message' => 'Certificate not found']);
    }

    /**
     * Download a learner's certificate PDF file.
     *
     * @param int $id Learner Certificate ID
     *
     * @return \Illuminate\Http\Response
     *
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    public function download($id)
    {
        $certificate = LearnerCertificate::findOrFail($id);

        // Optional: add permission check
        // if (auth()->check() && auth()->id() !== $certificate->user_id) {
        //     abort(403, 'Unauthorized');
        // }

        $filePath = 'certificates/certificate_' . $certificate->id . '.pdf';

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'Certificate not found.');
        }

        return Storage::disk('public')->download($filePath, 'Certificate.pdf');
    }

    public function downloadCertificate($encryptedId)
    {
        try {
            $certificateId = Crypt::decrypt($encryptedId);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(404);
        }

        $certificate = LearnerCertificate::find($certificateId);
        $filename = basename($certificate->certificate_path);
        $filePath = storage_path('app/public/certificates/' . $filename);


        if (file_exists($filePath)) {
            return response()->download($filePath);
        }

        abort(404);
    }


    public function regeneratePDF($type = 'course')
    {
        // Log::info($type);

        $query = LearnerCertificate::where('course_id', 29);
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
        return 'success';
    }

    public function regenerateCertiandMail($id, $type)
    {
        $id = Crypt::decrypt($id);
        $certificate = LearnerCertificate::findOrFail($id);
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

        $old_path = $certificate->certificate_path;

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
            mkdir(storage_path('app/public/certificates'), 0777, true);
        }

        if (file_exists($path)) {
            @unlink($path); 
        }

        $pdf->save($path);

        // Remove old file
        if ($old_path) {
            $old_filename = basename($old_path);
            $old_file_path = storage_path("app/public/certificates/{$old_filename}");

            if (file_exists($old_file_path)) {
                @unlink($old_file_path);
            }
        }

        $certificate->update([
            'certificate_path' => asset("storage/certificates/{$filename}"),
        ]);

        if ($type == 'course') {
            sendCourseCompletionEmail(
                $certificate->user_id,
                $course->id,
                $id,
            );
            return response()->json(['success' => true, 'message' => 'Certificate successfully generated and emailed.']);
        } elseif ($type == 'learning_path') {
            sendLearningPathCompletionEmail(
                $certificate->user_id,
                $learning_path->id,
                $id,
            );
            return response()->json(['success' => true, 'message' => 'Certificate successfully generated and emailed.']);
        }

        return response()->json(['success' => false, 'message' => 'An error while processing']);
    }


    public function singlepdf($id, $type = 'course')   /* PDF view purpose stream pdf */
    {
        // Log::info($type);

        $certificate = LearnerCertificate::where('id', $id)->first();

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
        ])->render();

        $pdf = Pdf::setOptions(['isRemoteEnabled' => true])
            ->loadHtml($html)
            ->setPaper('a4', 'landscape');

        $random_string = bin2hex(random_bytes(10));
        $filename =  'certificate.pdf'; //"{$random_string}.pdf";
        $path = storage_path("app/public/certificates/{$filename}");

        return $pdf->stream($filename); //  opens in browser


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
        return 'success';
    }


    public function singlepdf_view_purpose($id, $type = 'course')   /****** temporary PDF view pupose added function ******/
    {
        // Log::info($type);

        $certificate = LearnerCertificate::where('id', $id)->first();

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


        return view('certificate.certificate',  [
            'certificateSettings' => $certificateSettings,
            'course_enrollment' => $course_enrollment,
            'learning_path_enrollment' => $learning_path_enrollment,
            'certificate' => $certificate, // Pass the certificate model to the view
            'type' => $type, // Pass the type to the view
        ]);

        
        $html = view('certificate.certificate', [
            'certificateSettings' => $certificateSettings,
            'course_enrollment' => $course_enrollment,
            'learning_path_enrollment' => $learning_path_enrollment,
            'certificate' => $certificate, // Pass the certificate model to the view
            'type' => $type, // Pass the type to the view
        ])->render();

        $pdf = Pdf::setOptions(['isRemoteEnabled' => true])
            ->loadHtml($html)
            ->setPaper('a4', 'landscape');

        $random_string = bin2hex(random_bytes(10));
        $filename =  'certificate.pdf'; //"{$random_string}.pdf";
        $path = storage_path("app/public/certificates/{$filename}");

        return $pdf->stream($filename); //  opens in browser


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
        return 'success';
    }
}
