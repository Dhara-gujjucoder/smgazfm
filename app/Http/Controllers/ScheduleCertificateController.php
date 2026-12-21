<?php

namespace App\Http\Controllers;

use App\Models\GeneralSetting;
use App\Models\ScheduleCertificateSettings;
use Illuminate\Http\Request;

class ScheduleCertificateController extends Controller
{
    public function index()
    {
        $certificate = ScheduleCertificateSettings::default(1)->first();
        if (!$certificate) {
            $certificate = ScheduleCertificateSettings::where('type', 1)->orderBy('created_at')->first();
        }

        if (!$certificate) {
            $certificate = ScheduleCertificateSettings::create([
                'certificate_name' => 'ASARCO Certificate',
                'type' => 1,
                'set_as_default' => 1,
            ]);
        }

        return redirect()->route('schedule_certificate.edit', $certificate->id);
    }

    public function preview($trainingId = null)
    {
        $training = \App\Models\TrainingSchedule::with([
            'template',
            'instructors',
            'location.parentLocation',
        ])->find($trainingId);

        if (!$training) {
            $training = \App\Models\TrainingSchedule::with([
                'template',
                'instructors',
                'location.parentLocation',
            ])->latest('id')->firstOrFail();
        }

        $certificateSettings = null;
        if ($training->template?->schedule_certificate_id) {
            $certificateSettings = ScheduleCertificateSettings::find($training->template->schedule_certificate_id);
        }
        if (!$certificateSettings) {
            $certificateSettings = ScheduleCertificateSettings::default(1)->first()
                ?? ScheduleCertificateSettings::orderBy('id')->firstOrFail();
        }

        $user = $training->attendees()->with('learners')->first()?->learners
            ?? \App\Models\User::role('learner')->first()
            ?? auth()->user();

        $expiryDate = !empty($training->template?->expire_month)
            ? \Illuminate\Support\Carbon::today()->addMonthsNoOverflow((int) $training->template->expire_month)->toDateString()
            : null;

        $logoSrc = !empty($certificateSettings->custom_logo_path)
            ? asset('storage/' . ltrim($certificateSettings->custom_logo_path, '/'))
            : asset('images/asarco-logo.png');

        return view('certificate.schedule_certificate', [
            'certificateSettings' => $certificateSettings,
            'training' => $training,
            'user' => $user,
            'title' => $training->template->title ?? 'ASARCO Certificate',
            'expiryDate' => $expiryDate,
            'startDate' => $training->scheduled_on,
            'endDate' => $training->scheduled_on,
            'frameSrc' => asset('images/frameneeww.png'),
            'bgSrc' => asset('images/new-pdfbg.png'),
            'footerLogoSrc' => asset('images/asarco-logo.png'),
            'logoSrc' => $logoSrc,
        ]);
    }

    public function edit($id)
    {
        $certificateSettings = ScheduleCertificateSettings::findOrFail($id);
        $all_certificates = ScheduleCertificateSettings::orderBy('certificate_name')->get();
        $generalSettings = GeneralSetting::first();

        return view('schedule_certificate.show', compact('certificateSettings', 'all_certificates', 'generalSettings'));
    }

    public function store(Request $request)
    {
        $certificate = ScheduleCertificateSettings::create([
            'certificate_name' => $request->certificate_name,
            'type' => 1,
        ]);

        return response()->json(['success' => true, 'message' => 'Schedule Certificate Added Successfully', 'id' => $certificate->id]);
    }

    public function update(Request $request, $id)
    {
        $certificate = ScheduleCertificateSettings::find($id);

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
            $leftHasSignature = ($certificate->left_side_signature && (int) $request->input('left_side_signature_cleared', 0) !== 1)
                || str_starts_with((string) $request->input('left_side_signature'), 'data:image');
            $rightHasSignature = ($certificate->right_side_signature && (int) $request->input('right_side_signature_cleared', 0) !== 1)
                || str_starts_with((string) $request->input('right_side_signature'), 'data:image');

            $signatoryRules = [
                'left_side_name_title' => 'required|string|max:255',
                'right_side_name_title' => 'required|string|max:255',
            ];
            if (!$leftHasSignature) {
                $signatoryRules['left_side_signature'] = 'required';
            }
            if (!$rightHasSignature) {
                $signatoryRules['right_side_signature'] = 'required';
            }

            $request->validate($signatoryRules, [
                'left_side_name_title.required' => 'Please enter the left side name and title.',
                'right_side_name_title.required' => 'Please enter the right side name and title.',
                'left_side_signature.required' => 'Please add the left side signature.',
                'right_side_signature.required' => 'Please add the right side signature.',
            ]);

            $data['custom_logo'] = $request->switch1_state;
            if ($data['custom_logo'] === "0") {
                $existingImagePath = $certificate->custom_logo_path;
                if ($existingImagePath) {
                    $fileName = basename($existingImagePath);
                    unlinkFile($fileName, 'schedule-certificate-logo');
                }
                $data['custom_logo_path'] = null;
            } else {
                if ($request->hasFile('custom_logo')) {
                    $existingImagePath = $certificate->custom_logo_path;
                    if ($existingImagePath) {
                        $fileName = basename($existingImagePath);
                        unlinkFile($fileName, 'schedule-certificate-logo');
                    }
                    $data['custom_logo_path'] = storeImage($request->file('custom_logo'), 'schedule-certificate-logo', 'schedule_certificate_logo_' . time());
                } else {
                    $data['custom_logo_path'] = $certificate->custom_logo_path ?? null;
                }
            }

            $data['company_name'] = $request->switch2_state;
            $data['start_date'] = $request->switch3_state;
            $data['end_date'] = $request->switch4_state;
            $data['expire_date'] = $request->switch5_state;
            $data['time'] = $request->switch6_state;
            $data['location'] = $request->switch7_state;
            $data['instructors'] = $request->switch8_state;

            $data['left_side_name_title'] = trim((string) $request->input('left_side_name_title', '')) ?: null;
            $data['right_side_name_title'] = trim((string) $request->input('right_side_name_title', '')) ?: null;

            $leftSignature = $this->persistTemplateSignature(
                $request,
                $certificate,
                'left',
                $certificate->left_side_signature
            );
            $rightSignature = $this->persistTemplateSignature(
                $request,
                $certificate,
                'right',
                $certificate->right_side_signature
            );
            $data['left_side_signature'] = $leftSignature;
            $data['right_side_signature'] = $rightSignature;

            $certificate->update($data);

            return redirect()->back()->with('success', 'Schedule Certificate Settings Updated Successfully');
        }

        return redirect()->back()->with('error', 'Error updating schedule certificate settings');
    }

    public function rename(Request $request, $id)
    {
        $certificate = ScheduleCertificateSettings::find($id);
        if ($certificate) {
            $certificate->update(['certificate_name' => $request->certificate_rename]);
            return response()->json(['success' => true, 'message' => 'Certificate Name Updated Successfully', 'id' => $id]);
        }

        return response()->json(['success' => false, 'message' => 'Certificate not found']);
    }

    public function delete($id)
    {
        $certificate = ScheduleCertificateSettings::find($id);
        if ($certificate) {
            $type = $certificate->type;
            $existingImagePath = $certificate->custom_logo_path;
            if ($existingImagePath) {
                $fileName = basename($existingImagePath);
                unlinkFile($fileName, 'schedule-certificate-logo');
            }
            $this->deleteTemplateSignature($certificate->left_side_signature);
            $this->deleteTemplateSignature($certificate->right_side_signature);
            $certificate->delete();

            $nextCertificate = ScheduleCertificateSettings::default($type)->first()
                ?? ScheduleCertificateSettings::where('type', $type)->orderBy('created_at')->first()
                ?? ScheduleCertificateSettings::orderBy('created_at')->first();

            if (!$nextCertificate) {
                $nextCertificate = ScheduleCertificateSettings::create([
                    'certificate_name' => 'ASARCO Certificate',
                    'type' => 1,
                    'set_as_default' => 1,
                ]);
            }

            return response()->json(['success' => true, 'message' => 'Certificate Deleted Successfully', 'id' => $nextCertificate->id]);
        }

        return response()->json(['success' => false, 'message' => 'Certificate not found']);
    }

    public function setdefault($id)
    {
        $certificate = ScheduleCertificateSettings::find($id);
        if ($certificate) {
            ScheduleCertificateSettings::where('type', $certificate->type)
                ->where('set_as_default', 1)
                ->update(['set_as_default' => 0]);

            $certificate->update(['set_as_default' => 1]);

            return response()->json(['success' => true, 'message' => 'Certificate Set as Default Successfully', 'id' => $id]);
        }

        return response()->json(['success' => false, 'message' => 'Certificate not found']);
    }

    private function persistTemplateSignature(Request $request, ScheduleCertificateSettings $certificate, string $side, ?string $existingPath): ?string
    {
        $payload = (string) $request->input($side . '_side_signature', '');
        $cleared = (int) $request->input($side . '_side_signature_cleared', 0) === 1;

        if (str_starts_with($payload, 'data:image')) {
            $encoded = explode(',', $payload)[1] ?? '';
            $binary = base64_decode(str_replace(' ', '+', $encoded), true);
            if ($binary === false || strlen($binary) < 500) {
                return $cleared ? null : $existingPath;
            }

            $relative = 'certificates/asarco_signatures/cert_' . $certificate->id . '_' . $side . '_' . bin2hex(random_bytes(4)) . '.png';
            $relative = \App\Models\TrainingSchedule::putAsarcoSignatureBinary($relative, $binary);

            if ($existingPath && $existingPath !== $relative) {
                $this->deleteTemplateSignature($existingPath);
            }

            return $relative;
        }

        if ($cleared) {
            $this->deleteTemplateSignature($existingPath);
            return null;
        }

        return $existingPath;
    }

    private function deleteTemplateSignature(?string $path): void
    {
        if (empty($path) || str_starts_with($path, 'data:image')) {
            return;
        }

        \App\Models\TrainingSchedule::deleteAsarcoSignatureFile($path);
    }
}
