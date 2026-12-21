<?php

namespace App\Jobs;

use App\Models\CertificateSettings;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\LearnerCertificate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class GenerateCertificateJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $timeout = 600;
    public $tries = 3;

    protected $certificateId;
    protected $type;

    public function __construct($certificateId, $type = 'course')
    {
        $this->certificateId = $certificateId;
        $this->type = $type;
    }

    public function handle()
    {
        $certificate = LearnerCertificate::find($this->certificateId);
    
        if (!$certificate) {
            return;
        }

        // Prevent duplicate generation
        if (!empty($certificate->certificate_path)) {
            return;
        }

        $courseEnrollment = CourseEnrollment::where('user_id', $certificate->user_id)
            ->where('course_id', $certificate->course_id)
            ->first();

        if ($this->type === 'course') {
            $certificateSettings = CertificateSettings::where('id', $certificate->course->certificate_id)->first();
        } else {
            $certificateSettings = CertificateSettings::default()->first();
        }

        $html = view('certificate.certificate', [
            'certificateSettings' => $certificateSettings,
            'course_enrollment'   => $courseEnrollment,
            'learning_path_enrollment' => null,
            'certificate' => $certificate,
            'type' => $this->type,
        ])->render();

        $pdf = Pdf::setOptions([
            'isRemoteEnabled' => true,
            'isHtml5ParserEnabled' => true
        ])
            ->loadHtml($html)
            ->setPaper('a4', 'landscape');

        $randomString = bin2hex(random_bytes(10));
        $filename = "{$randomString}.pdf";
        // $path = storage_path("app/public/certificates/{$filename}");


        Storage::disk('public')->put("certificates/{$filename}", $pdf->output());
        
        // $pdf->save($path);

        $certificate->update([
            'certificate_path' => "https://coppercorelearning.gujjucoders.com/storage/certificates/{$filename}"
        ]);
    }

    public function failed(\Throwable $e)
    {
        Log::error('Certificate generation failed', [
            'certificate_id' => $this->certificateId,
            'error' => $e->getMessage()
        ]);
    }
}
