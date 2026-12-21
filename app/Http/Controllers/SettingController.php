<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Course;
use App\Mail\SupportEmail;
use App\Models\EmailRules;
use App\Jobs\GeneralCronJob;
use App\Mail\SelfEnrollMail;
use Illuminate\Http\Request;
use App\Models\NoticeSetting;
use App\Models\GeneralSetting;
use App\Models\SupportSetting;
use App\Models\Faq;
use App\Models\ManagerSplashSetting;
use App\Models\SplashWelcomeFeaturePoint;
use App\Models\SplashQuickLink;
use App\Models\SplashHelpSigningIn;
use App\Models\MshaFormSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Mail\DueDateCourseEmail;
use App\Mail\CompleteCourseEmail;
use App\Mail\TrainingCourseEmail;
use App\Models\EmailCredSettings;
use App\Models\EmailNotification;
use App\Services\SendGridService;
use App\Models\MaintenanceSetting;
use App\Models\CertificateSettings;
use App\Models\CourseForContractor;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use App\Mail\AfterDueDateCourseEmail;
use App\Mail\LearnerRegistrationMail;
use App\Models\EmailSendNotification;
use App\Mail\DueDateLearningPathEmail;
use App\Models\RequestTrainingSetting;
use App\Mail\CompleteLearningPathEmail;
use App\Mail\TrainingLearningPathEmail;
use Illuminate\Support\Facades\Artisan;
use App\Mail\AfterDueDateLearningPathEmail;
use App\Notifications\CustomResetPasswordNotification;

class SettingController extends Controller
{
    protected $sendGrid;
    public function __construct(SendGridService $sendGrid)
    {
        $this->sendGrid = $sendGrid;
    }

    public function index()
    {
        if (!auth()->user()->hasRole('super_admin')) {
            return redirect()->route('admin.dashboard');
        }
        $data['page_title'] = "Settings";
        $data['generalsetting'] = GeneralSetting::find('1');
        $data['certificate'] = CertificateSettings::default()->orderBy('created_at')->first();
        $data['courses'] = Course::active()->get();
        $data['course_for_contractors'] = CourseForContractor::pluck('course_id')->toArray();
        if (!$data['certificate']) {
            $data['certificate'] = CertificateSettings::orderBy('created_at')->first();
        }
        return view('settings.index', $data);
    }

    public function notification_index()
    {
        
        if (!auth()->user()->hasRole('super_admin')) {
            return redirect()->route('admin.dashboard');
        }
        $data['page_title'] = "Notification";
        // $data['generalsetting'] = GeneralSetting::find('1');

        return view('settings.notification_index', $data);
    }


    public function training_notification_index()
    {
        if (!auth()->user()->hasRole('super_admin')) {
            return redirect()->route('admin.dashboard');
        }
        $data['page_title'] = "Notification";
        $data['due_date_days'] = EmailSendNotification::where('email_type', 'like', 'before_due_date')->pluck('days');
        $data['before_due_date_certificate_days'] = EmailSendNotification::where('email_type', 'like', 'before_due_date_certificate')->pluck('days');
        return view('settings.training_notification_index', $data);
    }


    public function learner_notification()
    {
        if (!auth()->user()->hasRole('super_admin')) {
            return redirect()->route('admin.dashboard');
        }
        $data['page_title'] = "Settings";

        $data['due_date_days'] = EmailSendNotification::where('email_type', 'like', 'due_date_approach_course_email')->pluck('days');

        $data['after_due_date_send_email_type'] = EmailSendNotification::where('email_type', 'like', 'after_due_date_course_email')->first();

        $data['after_due_date_days'] = EmailSendNotification::where('email_type', 'like', 'after_due_date_course_email')->pluck('days');
        $data['email_cred_setting'] = EmailCredSettings::where('id', 1)->first();
        return view('settings.learner_notification', $data);
    }


    public function portal_notification()
    {
        if (!auth()->user()->hasRole('super_admin')) {
            return redirect()->route('admin.dashboard');
        }
        $data['page_title'] = "Settings";

        $data['due_date_days'] = EmailSendNotification::where('email_type', 'like', 'due_date_approach_course_email')->pluck('days');

        $data['after_due_date_send_email_type'] = EmailSendNotification::where('email_type', 'like', 'after_due_date_course_email')->first();

        $data['after_due_date_days'] = EmailSendNotification::where('email_type', 'like', 'after_due_date_course_email')->pluck('days');
        $data['email_cred_setting'] = EmailCredSettings::where('id', 1)->first();
        return view('settings.portal_notification', $data);
    }

    public function portal_notification_update(Request $request)
    {
        $data  = $request->only(['footer_message', 'copyright_message']);
        $setting = EmailCredSettings::firstOrNew(['id' => 1]);
        $setting->fill($data);
        $setting->save();
        return response()->json(['success' => true, 'message' => 'Portal Notifications have been updated successfully']);
    }

    public function registration()
    {
        $data['page_title'] = "Settings";
        return view('settings.registration', $data);
    }

    public function change_status(Request $request)
    {
        $data['email'] = EmailNotification::find($request->id);
        if ($request->id == 4 && ($request->email_status == '0' || $request->email_status == '1')) {
            $email_notification = new EmailNotification;
            $email_notification->where('id', 4)->update(['email_status' => $request->email_status]);
            $email_notification->where('id', 5)->update(['email_status' => $request->email_status]);
            $email_notification->where('id', 6)->update(['email_status' => $request->email_status]);
            $email_notification->where('id', 7)->update(['email_status' => $request->email_status]);
        } else if ($request->id == 29 && ($request->email_status == '0' || $request->email_status == '1')) {
            $email_notification = new EmailNotification;
            $email_notification->where('id', 29)->update(['email_status' => $request->email_status]);
            $email_notification->where('id', 31)->update(['email_status' => $request->email_status]);
        } else if ($request->id == 24 && ($request->email_status == '0' || $request->email_status == '1')) {
            $email_notification = new EmailNotification;
            $email_notification->where('id', 24)->update(['email_status' => $request->email_status]);
            $email_notification->where('id', 32)->update(['email_status' => $request->email_status]);
        } else if ((int) $request->id === 37 && ($request->email_status == '0' || $request->email_status == '1')) {
            // 2FA Email OTP: static content, only email_status toggles on/off
            EmailNotification::updateOrCreate(
                ['id' => 37],
                [
                    'email_type'    => 'email_otp',
                    'email_subject' => 'Email OTP',
                    'email_body'    => 'Email OTP',
                    'email_status'  => $request->email_status,
                ]
            );
        } else if ($request->id && ($request->email_status == '0' || $request->email_status == '1')) {
            $data['email']->update(['email_status' => $request->email_status]);
        }
         else {
            return response()->json(['error' => false, 'message' => 'Something went wrong!']);
        }

        // return response()->json(['success' => true, 'data' => $data['email']]);
        return response()->json(['success' => true, 'message' => 'Email notification status updated successfully!']);
    }

    public function edit_notification(Request $request)
    {
        // This function handles the editing of different email notifications based on the provided 'id' in the request.
        $data['page_title'] = "Settings";

        $notificationConfig = [
            1 => ['title' => 'Manage welcome email', 'view' => 'settings.welcome_email_notification'],
            2 => ['title' => 'Manage training assigned email', 'view' => 'settings.training_email_course'],
            3 => ['title' => 'Manage training assigned email', 'view' => 'settings.training_learning_path'],
            4 => ['title' => 'Manage due date approaching email', 'view' => 'settings.due_date_approach_email'],
            5 => ['title' => 'Manage due date approaching email', 'view' => 'settings.due_date_learning_path_email'],
            6 => ['title' => 'Manage after due date email', 'view' => 'settings.after_due_date_course_email'],
            7 => ['title' => 'Manage after due date email', 'view' => 'settings.after_due_date_learning_path_email'],
            8 => ['title' => 'Manage complete email', 'view' => 'settings.training_complete_email'],
            9 => ['title' => 'Manage complete email', 'view' => 'settings.learning_path_complete_email'],
            10 => ['title' => 'Manage reset password email', 'view' => 'settings.reset_password_email'],
            11 => ['title' => 'Manage support email', 'view' => 'settings.support_email_for_user'],
            12 => ['title' => 'Manage support email', 'view' => 'settings.support_email_for_admin'],
            13 => ['title' => 'Manage self enroll email', 'view' => 'settings.self_enroll_email'],
            14 => ['title' => 'Manage Learner Add', 'view' => 'settings.learner_add_for_all'],
            15 => ['title' => 'Manage Category Add', 'view' => 'settings.category_email'],
            16 => ['title' => 'Manage Learning Path Add', 'view' => 'settings.learning_path_email'],
            17 => ['title' => 'Manage Course Add', 'view' => 'settings.course_email'],
            18 => ['title' => 'Manage self register email', 'view' => 'settings.self_register_email'],
            19 => ['title' => 'Manage verify email', 'view' => 'settings.self_verify_email'],
            20 => ['title' => 'Manage Create Document', 'view' => 'settings.create_document_email'],
            21 => ['title' => 'Manage Read Document', 'view' => 'settings.read_document_email'],
            22 => ['title' => 'Manage Acknowledged Document', 'view' => 'settings.acknowledged_document_email'],
            23 => ['title' => 'Manage Schedule Training', 'view' => 'settings.schedule_training_email'],
            24 => ['title' => 'Manage Learner Accept Training Request', 'view' => 'settings.learner_accept_training_request_email'],
            25 => ['title' => 'Manage Learner Reject Training Request', 'view' => 'settings.learner_reject_training_request_email'],
            26 => ['title' => 'Manage Complete Meeting', 'view' => 'settings.complete_meeting_email'],
            27 => ['title' => 'Manage Before Due Date Email', 'view' => 'settings.before_due_date_email'],
            28 => ['title' => 'Manage Cancel Meeting', 'view' => 'settings.cancel_meeting_email'],
            29 => ['title' => 'Manage Certificate Expiration Email', 'view' => 'settings.certificate_expiration_email'],
            30 => ['title' => 'Manage Request Training Email', 'view' => 'settings.request_training_email'],
            31 => ['title' => 'Manage Certificate Expiration Email', 'view' => 'settings.certificate_expiration_email_learner'],
            32 => ['title' => 'Learner Accepted Training Request Confirmation', 'view' => 'settings.learner_accept_training_confirm_email'],
            33 => ['title' => 'When a learner joins the training waitlist through self-enrollment', 'view' => 'settings.waitlist_training_email'],
            34 => ['title' => 'Manage Waitlist Learner Invited Email', 'view' => 'settings.waiting_list_invited_email'],
            35 => ['title' => 'Manage Contact Support Email', 'view' => 'settings.contact_support_email_notification'],
            36 => ['title' => 'Manage Learner Self-Enroll Training', 'view' => 'settings.self_enroll_training_email'],
        ];

        if (!isset($notificationConfig[$request->id])) {
            abort(404);
        }

        $data['main_title'] = $notificationConfig[$request->id]['title'];
        $data['email'] = EmailNotification::find($request->id);

        $data['email_rules'] = EmailRules::where('email_notification_id', $request->id)->get();
        // dd($data['email']);
        return view($notificationConfig[$request->id]['view'], $data);
    }

    public function edit_registration()
    {
        $data['page_title'] = "Settings";
        return view('settings.edit_registration_fields', $data);
    }


    public function email_settings()
    {
        $data['page_title'] = "Settings";
        $data['email_settings'] = EmailCredSettings::where('id', 1)->first();
        return view('settings.email_settings', $data);
    }

    public function show($id)
    {
        $generalSetting = GeneralSetting::find($id);
        if ($generalSetting) {
            return response()->json(['success' => true, 'data' => $generalSetting]);
        } else {
            return response()->json(['error' => false, 'message' => 'Setting not found']);
        }
    }


    public function training_notification_update(Request $request)
    {
        $delete_records = EmailSendNotification::where('email_type', 'before_due_date')->delete();
        EmailSendNotification::where('email_type', 'before_due_date_certificate')->delete();

        $email_noti_email_type = 'before_due_date';
        $send_email_type = $request->training_due_date_send_email_type;
        if ($send_email_type == 'onetime') {
            if(!empty($request->due_date)){
                foreach ($request->due_date as $key => $value) {
                    EmailSendNotification::create([
                        'email_type' => $email_noti_email_type,
                        'send_email_type' => $send_email_type,
                        'days' => $value,
                        'created_by' => auth()->user()->id,
                    ]);
                }
            }
            
            if(!empty($request->before_due_date_certificate)){
                foreach($request->before_due_date_certificate as $key => $value){
                    EmailSendNotification::create([
                        'email_type' => 'before_due_date_certificate',
                        'send_email_type' => $send_email_type,
                        'days' => $value,
                        'created_by' => auth()->user()->id,
                    ]);
                }
            }
        }
        return response()->json(['success' => true, 'message' => 'Notifications have been updated successfully']);
    }

    public function learner_notification_update(Request $request)
    {
        // $delete_records = EmailSendNotification::truncate();
        $delete_records = EmailSendNotification::whereNotIn('email_type', ['before_due_date', 'before_due_date_certificate'])->delete();

        //Two different email for due date
        $due_date_email = ['due_date_approach_course_email', 'due_date_learning_path_email'];

        //Two different email for after due date
        $after_due_date_email = ['after_due_date_course_email', 'after_due_date_learning_path_email'];

        //when due date is onetime due_date_send_email_type
        if ($request->due_date_send_email_type == 'onetime') {
            foreach ($due_date_email as $email_type) {
                foreach ($request->due_date as $key => $value) {
                    $email_send_notification = EmailSendNotification::create([
                        'email_type' => $email_type,
                        'send_email_type' => $request->due_date_send_email_type,
                        'days' => $value,
                        'created_by' => auth()->user()->id,
                    ]);
                }
            }
        }

        //When after due date is onetime
        if ($request->reminder_option == 'onetime') {
            foreach ($after_due_date_email as $email_type) {
                foreach ($request->after_due_date_sr as $key => $value) {
                    $email_send_notification = EmailSendNotification::create([
                        'email_type' => $email_type,
                        'send_email_type' => $request->reminder_option,
                        'days' => $value,
                        'created_by' => auth()->user()->id,
                    ]);
                }
            }
        }
        //when after due date is recurring
        else {
            foreach ($after_due_date_email as $email_type) {
                $email_send_notification = EmailSendNotification::create([
                    'email_type' => $email_type,
                    'send_email_type' => $request->reminder_option,
                    'days' => $request->after_due_date_rr,
                    'created_by' => auth()->user()->id,
                ]);
            }
        }

        $data   = $request->only(['footer_message', 'copyright_message', 'resend_note_message']);
        $setting = EmailCredSettings::firstOrNew(['id' => 1]);
        $setting->fill($data);
        $setting->save();

        return response()->json(['success' => true, 'message' => 'Learner Notifications have been updated successfully']);
    }

    public function update(Request $request, $id)
    {
        $generalSetting = GeneralSetting::find($id);
        if ($generalSetting) {
            $updateData = [
                'company_name' => $request->input('company_name'),
                'certificate_company_name' => $request->input('certificate_company_name'),
                'tagline'   => $request->input('tagline'),
            ];

            if ($request->theme_type == 'default_theme') {
                $themeData = [
                    'default_theme' => '1',
                    'primary_code' => null,
                    'secondary_code' => null,
                    'sidebar_code' => null,
                    'heading_code' => null,
                    'default_tag_code' => null,
                    'sidebar_text_code' => null,
                    'course_code' => null,
                    'learner_code' => null,
                    'learning_path_code' => null,
                    'total_group_code' => null,
                    'course_inprogress_code' => null,
                    'course_completed_code' => null,
                    'certificate_code' => null,

                    // 'primary_code' => "#0c111d",
                    // 'secondary_code' => "#222834",
                    // 'sidebar_code' => "#5170fe",
                    // 'heading_code' => "#5170fe",
                    // 'default_tag_code' => "#5170fe",
                ];
                $updateData = array_merge($updateData, $themeData);
                $path = public_path('css/color-theme.css');
                $primaryColor = "#0c111d";
                $navbarHoverColor = "#222834";
                $secondaryColor = "#5170fe";
                $tableTrColor = "#0c111d";
                $secondaryFont = "#5170fe";
                $navfont = "#9ea2ac";
                $courseBoxColor = "#EC930D";
                $learnerBoxColor = "#5170fe";
                $learningPathBoxColor = "#0c111d";
                $totalGroupBoxColor = "#039855";
                $courseInProgressColor = "#EC930D";
                $coursesCompletedBoxColor = "#0c111d";
                $certificateBoxColor = "#039855";

                if (File::exists($path)) {
                    $css = File::get($path);

                    if (preg_match('/--primary-color:\s*[^;]+;/', $css) && preg_match('/--navebar-hover-color:\s*[^;]+;/', $css) && preg_match('/--secondary-color:\s*[^;]+;/', $css) && preg_match('/--tabletr-color:\s*[^;]+;/', $css) && preg_match('/--secondary-font:\s*[^;]+;/', $css) && preg_match('/--navebar-font:\s*[^;]+;/', $css) && preg_match('/--coursebox-color:\s*[^;]+;/', $css) && preg_match('/--learnerbox-color:\s*[^;]+;/', $css) && preg_match('/--learningpathbox-color:\s*[^;]+;/', $css) && preg_match('/--totalgroupbox-color:\s*[^;]+;/', $css) && preg_match('/--coursesinprogress-color:\s*[^;]+;/', $css) && preg_match('/--coursescompletedbox-color:\s*[^;]+;/', $css) && preg_match('/--certificatesbox-color:\s*[^;]+;/', $css)) {
                        $search = [
                            '/--primary-color:\s*[^;]+;/',
                            '/--navebar-hover-color:\s*[^;]+;/',
                            '/--secondary-color:\s*[^;]+;/',
                            '/--tabletr-color:\s*[^;]+;/',
                            '/--secondary-font:\s*[^;]+;/',
                            '/--navebar-font:\s*[^;]+;/',
                            '/--coursebox-color:\s*[^;]+;/',
                            '/--learnerbox-color:\s*[^;]+;/',
                            '/--learningpathbox-color:\s*[^;]+;/',
                            '/--totalgroupbox-color:\s*[^;]+;/',
                            '/--coursesinprogress-color:\s*[^;]+;/',
                            '/--coursescompletedbox-color:\s*[^;]+;/',
                            '/--certificatesbox-color:\s*[^;]+;/',
                        ];
                        $replace = [
                            "--primary-color: {$primaryColor};",
                            "--navebar-hover-color: {$navbarHoverColor};",
                            "--secondary-color: {$secondaryColor};",
                            "--tabletr-color: {$tableTrColor};",
                            "--secondary-font: {$secondaryFont};",
                            "--navebar-font: {$navfont};",
                            "--coursebox-color: {$courseBoxColor};",
                            "--learnerbox-color: {$learnerBoxColor};",
                            "--learningpathbox-color: {$learningPathBoxColor};",
                            "--totalgroupbox-color: {$totalGroupBoxColor};",
                            "--coursesinprogress-color: {$courseInProgressColor};",
                            "--coursescompletedbox-color: {$coursesCompletedBoxColor};",
                            "--certificatesbox-color: {$certificateBoxColor};",
                        ];

                        $css = preg_replace($search, $replace, $css);
                    }
                    // else {
                    //     // Variable doesn't exist, add it inside :root or create new :root
                    //     if (strpos($css, ':root {') !== false) {
                    //         $css = preg_replace('/(:root\s*\{)/', "$1\n    --primary-color: {$primaryColor};", $css);
                    //     } else {
                    //         $css .= "\n:root {\n    --primary-color: {$primaryColor};\n}";
                    //     }
                    // }

                }

                File::put($path, $css);
            } elseif ($request->theme_type == 'custom_theme') {
                $themeData = [
                    'default_theme' => '0',
                    'primary_code' => $request->input('color_code'),
                    'secondary_code' => $request->input('secondary_code'),
                    'sidebar_code' => $request->input('sidebar_code'),
                    'heading_code' => $request->input('heading_code'),
                    'default_tag_code' => $request->input('default_tag_code'),
                    'sidebar_text_code' => $request->input('sidebar_text_code'),
                    'course_code' => $request->input('course_code'),
                    'learner_code' => $request->input('learner_code'),
                    'learning_path_code' => $request->input('learning_path_code'),
                    'total_group_code' => $request->input('total_group_code'),
                    'course_inprogress_code' => $request->input('course_inprogress_code'),
                    'course_completed_code' => $request->input('course_completed_code'),
                    'certificate_code' => $request->input('certificate_code'),
                ];
                $updateData = array_merge($updateData, $themeData);
                $path = public_path('css/color-theme.css');
                $primaryColor = $request->input('color_code');
                $navbarHoverColor = $request->input('secondary_code');
                $secondaryColor = $request->input('sidebar_code');
                $tableTrColor = $request->input('heading_code');
                $secondaryFont = $request->input('default_tag_code');
                $navfont = $request->input('sidebar_text_code');
                $courseBoxColor = $request->input('course_code');
                $learnerBoxColor = $request->input('learner_code');
                $learningPathBoxColor = $request->input('learning_path_code');
                $totalGroupBoxColor = $request->input('total_group_code');
                $courseInProgressColor = $request->input('course_inprogress_code');
                $coursesCompletedBoxColor = $request->input('course_completed_code');
                $certificateBoxColor = $request->input('certificate_code');
                if (File::exists($path)) {
                    $css = File::get($path);

                    if (preg_match('/--primary-color:\s*[^;]+;/', $css) && preg_match('/--navebar-hover-color:\s*[^;]+;/', $css) && preg_match('/--secondary-color:\s*[^;]+;/', $css) && preg_match('/--tabletr-color:\s*[^;]+;/', $css) && preg_match('/--secondary-font:\s*[^;]+;/', $css) && preg_match('/--navebar-font:\s*[^;]+;/', $css) && preg_match('/--coursebox-color:\s*[^;]+;/', $css) && preg_match('/--learnerbox-color:\s*[^;]+;/', $css) && preg_match('/--learningpathbox-color:\s*[^;]+;/', $css) && preg_match('/--totalgroupbox-color:\s*[^;]+;/', $css) && preg_match('/--coursesinprogress-color:\s*[^;]+;/', $css) && preg_match('/--coursescompletedbox-color:\s*[^;]+;/', $css) && preg_match('/--certificatesbox-color:\s*[^;]+;/', $css)) {
                        $search = [
                            '/--primary-color:\s*[^;]+;/',
                            '/--navebar-hover-color:\s*[^;]+;/',
                            '/--secondary-color:\s*[^;]+;/',
                            '/--tabletr-color:\s*[^;]+;/',
                            '/--secondary-font:\s*[^;]+;/',
                            '/--navebar-font:\s*[^;]+;/',
                            '/--coursebox-color:\s*[^;]+;/',
                            '/--learnerbox-color:\s*[^;]+;/',
                            '/--learningpathbox-color:\s*[^;]+;/',
                            '/--totalgroupbox-color:\s*[^;]+;/',
                            '/--coursesinprogress-color:\s*[^;]+;/',
                            '/--coursescompletedbox-color:\s*[^;]+;/',
                            '/--certificatesbox-color:\s*[^;]+;/',
                        ];
                        $replace = [
                            "--primary-color: {$primaryColor};",
                            "--navebar-hover-color: {$navbarHoverColor};",
                            "--secondary-color: {$secondaryColor};",
                            "--tabletr-color: {$tableTrColor};",
                            "--secondary-font: {$secondaryFont};",
                            "--navebar-font: {$navfont};",
                            "--coursebox-color: {$courseBoxColor};",
                            "--learnerbox-color: {$learnerBoxColor};",
                            "--learningpathbox-color: {$learningPathBoxColor};",
                            "--totalgroupbox-color: {$totalGroupBoxColor};",
                            "--coursesinprogress-color: {$courseInProgressColor};",
                            "--coursescompletedbox-color: {$coursesCompletedBoxColor};",
                            "--certificatesbox-color: {$certificateBoxColor};",
                        ];

                        $css = preg_replace($search, $replace, $css);
                    }
                    // else {
                    //     // Variable doesn't exist, add it inside :root or create new :root
                    //     if (strpos($css, ':root {') !== false) {
                    //         $css = preg_replace('/(:root\s*\{)/', "$1\n    --primary-color: {$primaryColor};", $css);
                    //     } else {
                    //         $css .= "\n:root {\n    --primary-color: {$primaryColor};\n}";
                    //     }
                    // }

                }

                File::put($path, $css);
            }

            if ($request->hasFile('company_logo')) {
                $existingImagePath = GeneralSetting::where('id', $id)->value('company_logo');
                if ($existingImagePath) {
                    //if existing image is present then Unlink it
                    $fileName = basename($existingImagePath);
                    unlinkFile($fileName, 'company-logo');
                }
                $updateData['company_logo'] = storeImage($request->file('company_logo'), 'company-logo', 'company_logo_' . time());
            }

            if ($request->hasFile('favicon')) {
                $existingImagePath = GeneralSetting::where('id', $id)->value('favicon');
                if ($existingImagePath) {
                    //if existing image is present then Unlink it
                    $fileName = basename($existingImagePath);
                    unlinkFile($fileName, 'favicon');
                }
                $updateData['favicon'] = storeImage($request->file('favicon'), 'favicon', 'favicon_' . time());
            }

            $generalSetting->update($updateData);


            if ($request->course_id) {
                CourseForContractor::truncate();
                foreach ($request->course_id as $course_id) {
                    CourseForContractor::create([
                        'course_id' => $course_id,
                    ]);
                }
            }

            return response()->json(['success' => true, 'message' => 'General settings have been updated successfully']);
        } else {
            return response()->json(['error' => false, 'message' => 'Setting not found']);
        }
    }
    public function deleteImage(Request $request, $id)
    {
        $generalSetting = GeneralSetting::find($request->id);
        $existingImagePath = GeneralSetting::where('id', $generalSetting->id)->value('company_logo');
        if ($existingImagePath) {
            //if existing image is present then Unlink it
            $fileName = basename($existingImagePath);
            unlinkFile($fileName, 'company-logo');
        }
        $generalSetting->update(['company_logo' => null]);
        return response()->json(['success' => true, 'message' => 'Company Logo deleted successfully']);
    }

    public function deletefavImage(Request $request, $id)
    {
        $generalSetting = GeneralSetting::find($request->id);
        $existingImagePath = GeneralSetting::where('id', $generalSetting->id)->value('favicon');
        if ($existingImagePath) {
            //if existing image is present then Unlink it
            $fileName = basename($existingImagePath);
            unlinkFile($fileName, 'favicon');
        }
        $generalSetting->update(['favicon' => null]);
        return response()->json(['success' => true, 'message' => 'Favicon deleted successfully']);
    }

    public function show_notification(Request $request)
    {
        $emailNotification = EmailNotification::find($request->id);
        if ($emailNotification) {
            return response()->json(['success' => true, 'data' => $emailNotification]);
        } else {
            return response()->json(['error' => false, 'message' => 'Learner notification not found']);
        }
    }

    public function update_notification(Request $request, $id)
    {
        // dd($request->all());
        $notifications = [
            1 => ['email' => LearnerRegistrationMail::class, 'data' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'password' => "**********"], 'message' => 'Learner notification updated successfully'],
            2 => ['email' => TrainingCourseEmail::class, 'data' => ['course_name' => 'test', 'learner_name' => auth()->user()->name], 'message' => 'Training notification updated successfully'],
            3 => ['email' => TrainingLearningPathEmail::class, 'data' => ['learning_path_name' => 'test', 'learner_name' => auth()->user()->name], 'message' => 'Learning path notification updated successfully'],
            4 => ['email' => DueDateCourseEmail::class, 'data' => ['course_name' => 'Test', 'learner_name' => auth()->user()->name, 'due_date' => '20/04/2025'], 'message' => 'Manage due date notification updated successfully'],
            5 => ['email' => DueDateLearningPathEmail::class, 'data' => ['learning_path_name' => 'New Course Program', 'learner_name' => auth()->user()->name, 'course_name' => 'Test', 'due_date' => '20/04/2025'], 'message' => 'Manage due date notification updated successfully'],
            6 => ['email' => AfterDueDateCourseEmail::class, 'data' => ['course_name' => 'Course 1', 'learner_name' =>  auth()->user()->name, 'due_date' => '25/04/2025'], 'message' => 'Manage after due date notification updated successfully'],
            7 => ['email' => AfterDueDateLearningPathEmail::class, 'data' => ['learning_path_name' => 'Course 2', 'learner_name' =>  auth()->user()->name, 'course_name' => 'Testing', 'due_date' => '15/04/2025'], 'message' => 'Manage after due date notification updated successfully'],
            8 => ['email' => CompleteCourseEmail::class, 'data' => ['course_name' => 'test', 'certificate_id' => 1, 'learner_name' => auth()->user()->name], 'message' => 'Training complete notification updated successfully'],
            9 => ['email' => CompleteLearningPathEmail::class, 'data' => ['learning_path_name' => 'test', 'learner_name' => auth()->user()->name], 'message' => 'Learning path complete notification updated successfully'],
            10 => ['email' => CustomResetPasswordNotification::class, 'data' => ['name' => auth()->user()->name, 'actionUrl' => url(route('login'))],  'message' => 'Reset Password notification updated successfully'],
            11 => ['email' => SupportEmail::class, 'data' => ['support_subject' => 'Testing', 'name' => auth()->user()->name, 'support_description' => 'This is a test support description', 'date' => Carbon::now()->format('d F Y')], 'message' => 'Support notification updated successfully'],
            12 => ['email' => SupportEmail::class, 'data' => ['support_subject' => 'Testing', 'name' => auth()->user()->name, 'support_description' => 'This is a test support description', 'date' => Carbon::now()->format('d F Y'), 'email' => auth()->user()->email], 'message' => 'Support notification updated successfully'],
            13 => ['email' => SelfEnrollMail::class, 'data' => ['name' => auth()->user()->name, 'course_name' => 'Course 1'], 'message' => 'Self Enroll notification updated successfully'],
            14 => ['email' => SelfEnrollMail::class, 'data' => ['name' => auth()->user()->name, 'learner_name' => 'Test'], 'message' => 'Learner notification updated successfully'],
            15 => ['email' => SelfEnrollMail::class, 'data' => ['category_name' => 'Test'], 'message' => 'Category notification updated successfully'],
            16 => ['email' => SelfEnrollMail::class, 'data' => ['learning_path_name' => 'Test'], 'message' => 'Learning Path notification updated successfully'],
            17 => ['email' => SelfEnrollMail::class, 'data' => ['course_name' => 'Test'], 'message' => 'Course notification updated successfully'],
            18 => ['email' => SelfEnrollMail::class, 'data' => ['name' => auth()->user()->name, 'phone_number' => '0123456789', 'email' => auth()->user()->email], 'message' => 'Self Register notification updated successfully'],
            19 => ['email' => SelfEnrollMail::class, 'data' => ['name' => auth()->user()->name, 'url' => '#'], 'message' => 'Email verification notification updated successfully'],
            20 => ['email' => SelfEnrollMail::class, 'data' => ['name' => auth()->user()->name, 'url' => '#', 'user_name' => 'User Name', 'document_name' => 'Document Name'], 'message' => 'Email Create Document notification updated successfully'],
            21 => ['email' => SelfEnrollMail::class, 'data' => ['name' => auth()->user()->name, 'url' => '#', 'user_name' => 'User Name', 'document_name' => 'Document Name', 'company_name' => 'Company Name'], 'message' => 'Email Read Document notification updated successfully'],
            22 => ['email' => SelfEnrollMail::class, 'data' => ['name' => auth()->user()->name, 'url' => '#', 'user_name' => 'User Name', 'document_name' => 'Document Name', 'company_name' => 'Company Name'], 'message' => 'Email Acknowledged Document notification updated successfully'],
            23 => [
                'email' =>  SelfEnrollMail::class,
                'data' => [
                    'host_name' => auth()->user()->name,
                    'training_name' => 'Schedule Name',
                    'company_name' => 'Company Name',
                    'class_detail' => 'Test Template -> Test Training',
                    'location_detail' => 'Test Refinery -> Test Services',
                    'date' => Carbon::now()->format('d F Y'),
                    'start_time' => Carbon::now()->format('H:i A'),
                    'end_time' => Carbon::now()->format('H:i A'),
                    'meeting_detail' => 'This is for testing purpose.',
                    'action_buttons_or_text' => 'You have been scheduled',
                    'add_to_calendar' => '',
                    'classes_in_series' => preview_classes_in_series_html(),
                ],
                'message' => 'Class Schedule invitation notification updated successfully'
            ],
            24 => [
                'email' => SelfEnrollMail::class,
                'data' => [
                    'name' => auth()->user()->name,
                    'url' => '#',
                    'training_name' => 'Training Name',
                    'company_name' => 'Company Name',
                    'date' => Carbon::now()->format('d F Y'),
                    'start_time' => Carbon::now()->format('H:i A'),
                    'end_time' => Carbon::now()->format('H:i A'),
                    'learner_name' => auth()->user()->name,
                    'host_name' => auth()->user()->name,
                    'class_detail' => 'Test Template -> Test Training',
                    'location_detail' => 'Test Refinery -> Test Services',
                    'meeting_detail' => 'This is for testing purpose.',
                    'classes_in_series' => preview_classes_in_series_html(),
                ],
                'message' => 'Email Accept Training Request notification updated successfully',
            ],
            25 => [
                'email' => SelfEnrollMail::class,
                'data' => [
                    'name' => auth()->user()->name,
                    'url' => '#',
                    'training_name' => 'Training Name',
                    'company_name' => 'Company Name',
                    'date' => Carbon::now()->format('d F Y'),
                    'start_time' => Carbon::now()->format('H:i A'),
                    'end_time' => Carbon::now()->format('H:i A'),
                    'learner_name' => auth()->user()->name,
                    'host_name' => auth()->user()->name,
                    'class_detail' => 'Test Template -> Test Training',
                    'location_detail' => 'Test Refinery -> Test Services',
                    'meeting_detail' => 'This is for testing purpose.',
                    'classes_in_series' => preview_classes_in_series_html(),
                ],
                'message' => 'Email Reject Training Request notification updated successfully',
            ],
            26 => [
                'email' => SelfEnrollMail::class,
                'data' => [
                    'meeting_title' => 'Test',
                    'date' => Carbon::now()->format('d F Y'),
                    'host_name' => auth()->user()->name,
                    'start_time' => Carbon::now()->format('H:i A'),
                    'end_time' => Carbon::now()->format('H:i A'),
                    'class_detail' => 'Test Template -> Test Training',
                    'location_detail' => 'Test Refinery -> Test Services',
                    'meeting_detail' => 'This is for testing purpose.',
                    'classes_in_series' => preview_classes_in_series_html(),
                ],
                'message' => 'Complete Meeting notification updated successfully',
            ],
            27 => [
                'email' => SelfEnrollMail::class,
                'data' => [
                    'name' => auth()->user()->name,
                    'meeting_title' => 'Test',
                    'date' => Carbon::now()->format('d F Y'),
                    'start_time' => Carbon::now()->format('H:i A'),
                    'end_time' => Carbon::now()->format('H:i A'),
                    'host_name' => auth()->user()->name,
                    'class_detail' => 'Test Template -> Test Training',
                    'location_detail' => 'Test Refinery -> Test Services',
                    'meeting_detail' => 'This is for testing purpose.',
                    'classes_in_series' => preview_classes_in_series_html(),
                ],
                'message' => 'Before Due Date notification updated successfully',
            ],
            28 => [
                'email' => SelfEnrollMail::class,
                'data' => [
                    'meeting_title' => 'Test',
                    'date' => Carbon::now()->format('d F Y'),
                    'host_name' => auth()->user()->name,
                    'start_time' => Carbon::now()->format('H:i A'),
                    'end_time' => Carbon::now()->format('H:i A'),
                    'class_detail' => 'Test Template -> Test Training',
                    'location_detail' => 'Test Refinery -> Test Services',
                    'meeting_detail' => 'This is for testing purpose.',
                    'classes_in_series' => preview_classes_in_series_html(),
                ],
                'message' => 'Email Cancel Meeting notification updated successfully',
            ],
            29 => ['email' => SelfEnrollMail::class, 'data' => ['certificate_name' => 'Certificate Name', 'totalmembers' => 'Total Members'], 'message' => 'Certificate Expiration notification updated successfully'],
            30 => ['email' => SelfEnrollMail::class, 'data' => ['request_for' => 'Request For', 'subject' => 'Subject', 'request_type' => 'Request Type', 'description' => 'Description', 'sender_name' => auth()->user()->name, 'sender_role' => 'Role'], 'message' => 'Request Training notification updated successfully'],
            31 => ['email' => SelfEnrollMail::class, 'data' => ['learner_name' => auth()->user()->name, 'expire_date'=> Carbon::now()->format('d F Y'), 'certificate_name' => 'Certificate Test'], 'message' => 'Email Certificate Expiration notification updated successfully'],
            32 => ['email' => SelfEnrollMail::class, 'data' => ['name' => auth()->user()->name, 'url' => '#', 'training_name' => 'Training Name', 'company_name' => 'Company Name', 'date' => Carbon::now()->format('d F Y'), 'start_time' => Carbon::now()->format('H:i A'), 'end_time' => Carbon::now()->format('H:i A'), 'learner_name' => auth()->user()->name, 'host_name' => auth()->user()->name, 'class_detail' => 'Test Template -> Test Training', 'location_detail' => 'Test Refinery -> Test Services', 'meeting_detail' => 'This is for testing purpose.'], 'message' => 'Email Accept Training Confirm notification updated successfully'],
            33 => ['email' => SelfEnrollMail::class, 'data' => ['learner_name' => auth()->user()->name, 'training_name' => 'Training Name', 'company_name' => 'Company Name', 'date' => Carbon::now()->format('d F Y'), 'start_time' => Carbon::now()->format('h:i A'), 'end_time' => Carbon::now()->format('h:i A'), 'host_name' => auth()->user()->name, 'class_detail' => 'Test Template -> Test Training', 'location_detail' => 'Test Refinery -> Test Services', 'meeting_detail' => 'This is for testing purpose.'], 'message' => 'Waitlist training notification updated successfully'],
            34 => [
                'email' => SelfEnrollMail::class,
                'data' => [
                    'learner_name' => auth()->user()->name,
                    'training_name' => 'Training Name',
                    'company_name' => 'Company Name',
                    'date' => Carbon::now()->format('d F Y'),
                    'start_time' => Carbon::now()->format('h:i A'),
                    'end_time' => Carbon::now()->format('h:i A'),
                    'host_name' => auth()->user()->name,
                    'class_detail' => 'Test Template -> Test Training',
                    'location_detail' => 'Test Refinery -> Test Services',
                    'meeting_detail' => 'This is for testing purpose.',
                    'action_buttons_or_text' => 'You have been added to this training schedule from the waiting list.',
                    'add_to_calendar' => '',
                    'classes_in_series' => preview_classes_in_series_html(),
                ],
                'message' => 'Waiting list invited notification updated successfully',
            ],
            35 => ['email' => SelfEnrollMail::class, 'data' => ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'phone' => '0123456789', 'company' => 'Company Name', 'description' => 'This is a test contact support description', 'date' => Carbon::now()->format('d F Y')], 'message' => 'Contact Support notification updated successfully'],
            36 => [
                'email' => SelfEnrollMail::class,
                'data' => [
                    'learner_name' => auth()->user()->name,
                    'training_name' => 'Training Name',
                    'company_name' => 'Company Name',
                    'date' => Carbon::now()->format('d F Y'),
                    'start_time' => Carbon::now()->format('h:i A'),
                    'end_time' => Carbon::now()->format('h:i A'),
                    'host_name' => auth()->user()->name,
                    'class_detail' => 'Test Template -> Test Training',
                    'location_detail' => 'Test Refinery -> Test Services',
                    'meeting_detail' => 'This is for testing purpose.',
                    'classes_in_series' => preview_classes_in_series_html(),
                ],
                'message' => 'Self-Enroll Training notification updated successfully',
            ],
        ];

        if (isset($notifications[$request->id])) {
            $emailNotification = EmailNotification::find($id);
            if ($emailNotification) {
                $updateData = [
                    'email_type' => $request->input('email_type'),
                    'email_subject' => $request->input('email_subject'),
                    'email_body' => $request->input('email_body'),
                    'attachment' => $request->input('attachment', null),
                ];
                $emailNotification->update($updateData);

                // Send email if applicable
                if ($request->action_type == 'save_and_email' && $notifications[$request->id]['email']) {
                    // $data = $notifications[$request->id]['data'];
                    // Mail::to(auth()->user()->email)->send(new $notifications[$request->id]['email']($data));
                    $emailData = $notifications[$id]['data'];

                    $to = auth()->user()->email;
                    // $subject = $emailNotification->email_subject ?? 'Default Subject';
                    $subject = $this->replacePlaceholders($emailNotification->email_subject ?? 'Default Subject', $emailData);

                    $templateViews = [
                        1 => 'emails.learner_registration',
                        2 => 'emails.training_course',
                        3 => 'emails.training_learning_path',
                        4 => 'emails.due_date_course_email',
                        5 => 'emails.due_date_learning_path_email',
                        6 => 'emails.after_due_date_course_email',
                        7 => 'emails.after_due_date_learning_path_email',
                        8 => 'emails.training_complete_email',
                        9 => 'emails.learning_path_complete_email',
                        10 => 'emails.custom_reset',
                        11 => 'emails.support_to_user',
                        12 => 'emails.support_to_admin',
                        13 => 'emails.self_enroll',
                        14 => 'emails.learner_add_for_all_email',
                        15 => 'emails.category_add',
                        16 => 'emails.learning_path_add',
                        17 => 'emails.course_add',
                        18 => 'emails.new_user_notify_to_admin',
                        19 => 'emails.email_verification',
                        20 => 'emails.create_document_email',
                        21 => 'emails.read_document_email',
                        22 => 'emails.acknowledge_document_email',
                        23 => 'emails.schedule_training_email',
                        24 => 'emails.learner_accept_training_request_email',
                        25 => 'emails.learner_reject_training_request_email',
                        26 => 'emails.complete_meeting_email',
                        27 => 'emails.before_due_date_email',
                        28 => 'emails.cancel_meeting_email',
                        29 => 'emails.certificate_expiration_email',
                        30 => 'emails.request_training_email',
                        31 => 'emails.certificate_expiration_learner_email',
                        32 => 'emails.learner_accept_training_confirm_email',
                        33 => 'emails.waitlist_training_email',
                        34 => 'emails.waiting_list_invited_email',
                        35 => 'emails.contact_support',
                        36 => 'emails.self_enroll_training_email',
                    ];
                    $template = $templateViews[$id];
                    $htmlContent = view($template, ['data' => $emailData])->render();
                    if ($request->input('attachment') == 1) {
                        $attachmentPath = storage_path('app/public/certificates/certificate.pdf');
                    } else {
                        $attachmentPath = null;
                    }
                    $response = $this->sendGrid->sendEmail($to, $subject, $htmlContent, $attachmentPath);
                    Log::Info('Email sent to ' . auth()->user()->email);
                }
                return response()->json(['success' => true, 'message' => $notifications[$request->id]['message']]);
            }
        }

        return response()->json(['success' => false, 'message' => 'An error occurred']);
    }

    public function replacePlaceholders($text, $data)
    {
        foreach ($data as $key => $value) {
            $text = str_replace("[$key]", $value, $text);
        }
        return $text;
    }

    public function notification_preview($id)
    {
        $user = auth()->user();
        $notifications = [
            1 => [
                'email' => LearnerRegistrationMail::class,
                'data' => ['name' => $user->name, 'email' => $user->email, 'password' => '**********'],
                'message' => 'Learner notification sent successfully'
            ],
            2 => [
                'email' => TrainingCourseEmail::class,
                'data' => ['course_name' => 'test', 'learner_name' => $user->name, 'note' => ''],
                'message' => 'Training notification sent successfully'
            ],
            3 => [
                'email' => TrainingLearningPathEmail::class,
                'data' => ['learning_path_name' => 'test', 'learner_name' => $user->name, 'note' => ''],
                'message' => 'Learning path notification sent successfully',

            ],
            4 => [
                'email' => DueDateCourseEmail::class,
                'data' => ['course_name' => 'Test', 'learner_name' => $user->name, 'due_date' => '20/04/2025'],
                'message' => 'Manage due date notification sent successfully'
            ],
            5 => [
                'email' => DueDateLearningPathEmail::class,
                'data' => ['learning_path_name' => 'New Course Program', 'learner_name' => $user->name, 'course_name' => 'Test', 'due_date' => '20/04/2025'],
                'message' => 'Manage due date notification sent successfully'
            ],
            6 => [
                'email' => AfterDueDateCourseEmail::class,
                'data' => ['course_name' => 'Course 1', 'learner_name' => $user->name, 'due_date' => '25/04/2025'],
                'message' => 'Manage after due date notification sent successfully'
            ],
            7 => [
                'email' => AfterDueDateLearningPathEmail::class,
                'data' => ['learning_path_name' => 'Course 2', 'learner_name' => $user->name, 'course_name' => 'Testing', 'due_date' => '15/04/2025'],
                'message' => 'Manage after due date notification sent successfully'
            ],
            8 => [
                'email' => CompleteCourseEmail::class,
                'data' => [
                    'course_name' => 'test',
                    'learner_name' => auth()->user()->name
                ],
                'message' => 'Training complete notification sent successfully'
            ],
            9 => [
                'email' => CompleteLearningPathEmail::class,
                'data' => [
                    'learning_path_name' => 'test',
                    'learner_name' => auth()->user()->name
                ],
                'message' => 'Learning path complete notification sent successfully'
            ],
            10 => [
                'email' => CustomResetPasswordNotification::class,
                'data' => ['name' => auth()->user()->name, 'actionUrl' => url(route('login'))],
                'message' => 'Reset Password notification sent successfully'
            ],
            11 => [
                'email' => SupportEmail::class,
                'data' => ['support_subject' => 'Testing', 'name' => auth()->user()->name, 'support_description' => 'This is a test support description', 'date' => Carbon::now()->format('d F Y')],
                'message' => 'Support notification sent successfully'
            ],
            12 => [
                'email' => SupportEmail::class,
                'data' => ['support_subject' => 'Testing', 'name' => auth()->user()->name, 'support_description' => 'This is a test support description', 'date' => Carbon::now()->format('d F Y'), 'email' => auth()->user()->email],
                'message' => 'Support notification sent successfully'
            ],
            13 => [
                'email' => SelfEnrollMail::class,
                'data' => ['name' => auth()->user()->name, 'course_name' => 'Course 1', 'category_name' => 'Test CAT'],
                'message' => 'Self Enroll notification sent successfully'
            ],
            14 => [
                'email' => SelfEnrollMail::class,
                'data' => ['name' => auth()->user()->name, 'learner_name' => 'Test'],
                'message' => 'Learner notification sent successfully'
            ],
            15 => [
                'email' => SelfEnrollMail::class,
                'data' => ['category_name' => 'Test'],
                'message' => 'Category notification sent successfully'
            ],
            16 => [
                'email' => SelfEnrollMail::class,
                'data' => ['learning_path_name' => 'Test'],
                'message' => 'Learning Path notification sent successfully'
            ],
            17 => [
                'email' => SelfEnrollMail::class,
                'data' => ['course_name' => 'Test'],
                'message' => 'Course notification sent successfully'
            ],
            18 => [
                'email' => SelfEnrollMail::class,
                'data' => ['name' => auth()->user()->name, 'phone_number' => '0123456789', 'email' => auth()->user()->email],
                'message' => 'Self Register notification sent successfully'
            ],
            19 => [
                'email' => SelfEnrollMail::class,
                'data' => ['name' => auth()->user()->name, 'url' => '#'],
                'message' => 'Email verification notification sent successfully'
            ],
            20 => [
                'email' =>  SelfEnrollMail::class,
                'data' => ['name' => auth()->user()->name, 'url' => '#', 'user_name' => 'User Name', 'document_name' => 'Document Name'],
                'message' => 'Email Create Document notification sent successfully'
            ],
            21 => [
                'email' =>  SelfEnrollMail::class,
                'data' => ['name' => auth()->user()->name, 'url' => '#', 'user_name' => 'User Name', 'document_name' => 'Document Name', 'company_name' => 'Company Name'],
                'message' => 'Email Read Document notification sent successfully'
            ],
            22 => [
                'email' =>  SelfEnrollMail::class,
                'data' => ['name' => auth()->user()->name, 'url' => '#', 'user_name' => 'User Name', 'document_name' => 'Document Name', 'company_name' => 'Company Name'],
                'message' => 'Email Acknowledge Document notification sent successfully'
            ],
            23 => [
                'email' =>  SelfEnrollMail::class,
                'data' => [
                    'host_name' => auth()->user()->name,
                    'training_name' => 'Schedule Name',
                    'company_name' => 'Company Name',
                    'class_detail' => 'Test Template -> Test Training',
                    'location_detail' => 'Test Refinery -> Test Services',
                    'date' => Carbon::now()->format('d F Y'),
                    'start_time' => Carbon::now()->format('H:i A'),
                    'end_time' => Carbon::now()->format('H:i A'),
                    'meeting_detail' => 'This is for testing purpose.',
                    'action_buttons_or_text' => 'You have been scheduled',
                    'add_to_calendar' => '',
                    'classes_in_series' => preview_classes_in_series_html(),
                ],
                'message' => 'Class Schedule invitation notification sent successfully'
            ],
            24 => [
                'email' =>  SelfEnrollMail::class,
                'data' => [
                    'name' => auth()->user()->name,
                    'url' => '#',
                    'training_name' => 'Training Name',
                    'company_name' => 'Company Name',
                    'date' => Carbon::now()->format('d F Y'),
                    'start_time' => Carbon::now()->format('H:i A'),
                    'end_time' => Carbon::now()->format('H:i A'),
                    'learner_name' => auth()->user()->name,
                    'host_name' => auth()->user()->name,
                    'class_detail' => 'Test Template -> Test Training',
                    'location_detail' => 'Test Refinery -> Test Services',
                    'meeting_detail' => 'This is for testing purpose.',
                    'classes_in_series' => preview_classes_in_series_html(),
                ],
                'message' => 'Email Accept Training Request notification sent successfully',
            ],
            25 => [
                'email' =>  SelfEnrollMail::class,
                'data' => [
                    'name' => auth()->user()->name,
                    'url' => '#',
                    'training_name' => 'Training Name',
                    'company_name' => 'Company Name',
                    'date' => Carbon::now()->format('d F Y'),
                    'start_time' => Carbon::now()->format('H:i A'),
                    'end_time' => Carbon::now()->format('H:i A'),
                    'learner_name' => auth()->user()->name,
                    'host_name' => auth()->user()->name,
                    'class_detail' => 'Test Template -> Test Training',
                    'location_detail' => 'Test Refinery -> Test Services',
                    'meeting_detail' => 'This is for testing purpose.',
                    'classes_in_series' => preview_classes_in_series_html(),
                ],
                'message' => 'Email Reject Training Request notification sent successfully',
            ],
            26 => [
                'email' =>  SelfEnrollMail::class,
                'data' => [
                    'meeting_title' => 'Test',
                    'date' => Carbon::now()->format('d F Y'),
                    'host_name' => auth()->user()->name,
                    'start_time' => Carbon::now()->format('H:i A'),
                    'end_time' => Carbon::now()->format('H:i A'),
                    'class_detail' => 'Test Template -> Test Training',
                    'location_detail' => 'Test Refinery -> Test Services',
                    'meeting_detail' => 'This is for testing purpose.',
                    'classes_in_series' => preview_classes_in_series_html(),
                ],
                'message' => 'Complete Meeting notification sent successfully',
            ],
            27 => [
                'email' =>  SelfEnrollMail::class,
                'data' => [
                    'name' => auth()->user()->name,
                    'meeting_title' => 'Test',
                    'date' => Carbon::now()->format('d F Y'),
                    'start_time' => Carbon::now()->format('H:i A'),
                    'end_time' => Carbon::now()->format('H:i A'),
                    'host_name' => auth()->user()->name,
                    'class_detail' => 'Test Template -> Test Training',
                    'location_detail' => 'Test Refinery -> Test Services',
                    'meeting_detail' => 'This is for testing purpose.',
                    'classes_in_series' => preview_classes_in_series_html(),
                ],
                'message' => 'Before Due Date notification sent successfully',
            ],
            28 => [
                'email' =>  SelfEnrollMail::class,
                'data' => [
                    'meeting_title' => 'Test',
                    'date' => Carbon::now()->format('d F Y'),
                    'host_name' => auth()->user()->name,
                    'start_time' => Carbon::now()->format('H:i A'),
                    'end_time' => Carbon::now()->format('H:i A'),
                    'class_detail' => 'Test Template -> Test Training',
                    'location_detail' => 'Test Refinery -> Test Services',
                    'meeting_detail' => 'This is for testing purpose.',
                    'classes_in_series' => preview_classes_in_series_html(),
                ],
                'message' => 'Cancel Meeting notification sent successfully',
            ],
            29 => [
                'email' =>  SelfEnrollMail::class,
                'data' => ['certificate_name' => 'Certificate Name', 'totalmembers' => 'Total Members'],
                'message' => 'Certificate Expiration notification sent successfully'
            ],
            30 => [
                'email' =>  SelfEnrollMail::class,
                'data' => [
                    'request_for' => 'Request For',
                    'subject' => 'Subject',
                    'request_type' => 'Request Type',
                    'description' => 'Description',
                    'sender_name' => auth()->user()->name,
                    'sender_role' => 'Role',
                ],
                'message' => 'Request Training notification sent successfully'
            ],
            31 => [
                'email' =>  SelfEnrollMail::class,
                'data' => ['learner_name' => auth()->user()->name, 'expire_date'=> Carbon::now()->format('d F Y'), 'certificate_name' => 'Certificate Test'],
                'message' => 'Certificate Expiration notification sent successfully'
            ],
            33 => [
                'email' => SelfEnrollMail::class,
                'data' => [
                    'learner_name' => auth()->user()->name,
                    'training_name' => 'Training Name',
                    'company_name' => 'Company Name',
                    'date' => Carbon::now()->format('d F Y'),
                    'start_time' => Carbon::now()->format('h:i A'),
                    'end_time' => Carbon::now()->format('h:i A'),
                    'host_name' => auth()->user()->name,
                    'class_detail' => 'Test Template -> Test Training',
                    'location_detail' => 'Test Refinery -> Test Services',
                    'meeting_detail' => 'This is for testing purpose.',
                ],
                'message' => 'Waitlist training notification sent successfully',
            ],
            34 => [
                'email' => SelfEnrollMail::class,
                'data' => [
                    'learner_name' => auth()->user()->name,
                    'training_name' => 'Training Name',
                    'company_name' => 'Company Name',
                    'date' => Carbon::now()->format('d F Y'),
                    'start_time' => Carbon::now()->format('h:i A'),
                    'end_time' => Carbon::now()->format('h:i A'),
                    'host_name' => auth()->user()->name,
                    'class_detail' => 'Test Template -> Test Training',
                    'location_detail' => 'Test Refinery -> Test Services',
                    'meeting_detail' => 'This is for testing purpose.',
                    'action_buttons_or_text' => 'You have been added to this training schedule from the waiting list.',
                    'add_to_calendar' => '',
                    'classes_in_series' => preview_classes_in_series_html(),
                ],
                'message' => 'Waiting list invited notification sent successfully',
            ],
            35 => [
                'email' => SelfEnrollMail::class,
                'data' => [
                    'name' => auth()->user()->name,
                    'email' => auth()->user()->email,
                    'phone' => '0123456789',
                    'company' => 'Company Name',
                    'description' => 'This is a test contact support description',
                    'date' => Carbon::now()->format('d F Y'),
                ],
                'message' => 'Contact Support notification sent successfully',
            ],
            36 => [
                'email' => SelfEnrollMail::class,
                'data' => [
                    'learner_name' => auth()->user()->name,
                    'training_name' => 'Training Name',
                    'company_name' => 'Company Name',
                    'date' => Carbon::now()->format('d F Y'),
                    'start_time' => Carbon::now()->format('h:i A'),
                    'end_time' => Carbon::now()->format('h:i A'),
                    'host_name' => auth()->user()->name,
                    'class_detail' => 'Test Template -> Test Training',
                    'location_detail' => 'Test Refinery -> Test Services',
                    'meeting_detail' => 'This is for testing purpose.',
                    'classes_in_series' => preview_classes_in_series_html(),
                ],
                'message' => 'Self-Enroll Training notification sent successfully',
            ],
        ];

        if (!isset($notifications[$id])) {
            return response()->json(['success' => false, 'message' => 'An error occurred']);
        }

        $emailNotification = EmailNotification::find($id);

        if (!$emailNotification) {
            return response()->json(['success' => false, 'message' => 'Notification not found']);
        }

        // $emailClass = $notifications[$id]['email'];
        $emailData = $notifications[$id]['data'];

        $to = auth()->user()->email;
        // $subject = $emailNotification->email_subject ?? 'Default Subject';
        $subject = $this->replacePlaceholders($emailNotification->email_subject ?? 'Default Subject', $emailData);

        $templateViews = [
            1 => 'emails.learner_registration',
            2 => 'emails.training_course',
            3 => 'emails.training_learning_path',
            4 => 'emails.due_date_course_email',
            5 => 'emails.due_date_learning_path_email',
            6 => 'emails.after_due_date_course_email',
            7 => 'emails.after_due_date_learning_path_email',
            8 => 'emails.training_complete_email',
            9 => 'emails.learning_path_complete_email',
            10 => 'emails.custom_reset',
            11 => 'emails.support_to_user',
            12 => 'emails.support_to_admin',
            13 => 'emails.self_enroll',
            14 => 'emails.learner_add_for_all_email',
            15 => 'emails.category_add',
            16 => 'emails.learning_path_add',
            17 => 'emails.course_add',
            18 => 'emails.new_user_notify_to_admin',
            19 => 'emails.email_verification',
            20 => 'emails.create_document_email',
            21 => 'emails.read_document_email',
            22 => 'emails.acknowledge_document_email',
            23 => 'emails.schedule_training_email',
            24 => 'emails.learner_accept_training_request_email',
            25 => 'emails.learner_reject_training_request_email',
            26 => 'emails.complete_meeting_email',
            27 => 'emails.before_due_date_email',
            28 => 'emails.cancel_meeting_email',
            29 => 'emails.certificate_expiration_email',
            30 => 'emails.request_training_email',
            31 => 'emails.certificate_expiration_learner_email',
            33 => 'emails.waitlist_training_email',
            34 => 'emails.waiting_list_invited_email',
            35 => 'emails.contact_support',
            36 => 'emails.self_enroll_training_email',
        ];

        $template = $templateViews[$id];
        $htmlContent = view($template, ['data' => $emailData])->render();
        if ($emailNotification->attachment == 1) {
            $attachmentPath = storage_path('app/public/certificates/certificate.pdf');
        } else {
            $attachmentPath = null;
        }
        $response = $this->sendGrid->sendEmail($to, $subject, $htmlContent, $attachmentPath);
        $email_cred = EmailCredSettings::first();
        if (($email_cred->smtp == 1 && ($response->getstatusCode() == 202 || $response->getStatusCode() == 200)) || ($email_cred->smtp == 0 && $response->statusCode() == 202)) {
            Log::info('Email sent to ' . $to);
            return response()->json([
                'success' => true,
                'message' => $notifications[$id]['message'] ?? 'Email sent successfully'
            ]);
        } else {
            Log::error('Failed to send email: ' . $response->body());
            return response()->json([
                'success' => false,
                'message' => 'Failed to send email'
            ]);
        }
        //  if($id == 1)
        // {
            //     $to = 'parthb.gc@gmail.com';
            //     $subject = $emailNotification->email_subject;
            //     $htmlContent = view('emails.learner_registration', ['data' => $emailData])->render();
            //     // $imagePath =  public_path('images/logo.png'); , $imagePath
            //     $response = $this->sendGrid->sendEmail($to, $subject, $htmlContent);
            //     if ($response->statusCode() == 202) {
            //         Log::info('Email sent to ' . $to);
            //         return response()->json([
            //             'success' => true,
            //             'message' => $notifications[$id]['message']
            //         ]);
            //     } else {
            //         Log::error('Failed to send email: ' . $response->body());
            //         return response()->json([
            //             'success' => false,
            //             'message' => 'Failed to send email'
            //         ]);
            //     }
            // }
            //     Mail::to($user->email)->send(new $emailClass($emailData));
            //     Log::info('Email sent to ' . $user->email);
            //     return response()->json([
            //         'success' => true,
            //         'message' => $notifications[$id]['message']
        //     ]);

    }



    public function show_email_settings($id)
    {
        $email_settings = EmailCredSettings::where('id', $id)->first();
        if ($email_settings) {
            return response()->json(['success' => true, 'data' => $email_settings]);
        } else {
            return response()->json(['error' => false, 'message' => 'Email Setting not found']);
        }
    }

    public function update_email_settings(Request $request, $id)
    {
        $email_settings = EmailCredSettings::where('id', $id)->first();
        if ($email_settings) {
            $update_data = [
                'notification_email' => $request->notification_email,
                'from_name' => $request->from_name,
                'from_email' => $request->from_email,
            ];

            // if($request->smtp == 1){
            //     $update_data = array_merge($update_data, [
            //         'smtp' => 0,
            //         'host' => $request->host,
            //         'port' => $request->port,
            //         'username' => $request->username,
            //     ]);

            //     if (!empty($request->password)) {
            //         $update_data['password'] = $request->password;
            //     }
            // }
            // else{
            //     $update_data = array_merge($update_data, [
            //         'smtp' => 0,
            //         'host' => null,
            //         'port' => null,
            //         'username' => null,
            //         'password' => $request->password,
            //     ]);
            // }

            $update_data = array_merge($update_data, [
                'smtp' => $request->smtp,
                'password' => $request->password,
                'host' => $request->host,
                'port' => $request->port,
                'username' => $request->username,
                'encryption' => $request->encryption,
                'smtp_password' => $request->smtp_password,
                'email_disable' => $request->email_disable,
                'mail_redirect_to' => $request->mail_redirect_to
            ]);
            $email_settings->update($update_data);

            // Restart queues to apply new settings
            Artisan::call('queue:restart');
        }
        return response()->json(['success' => true, 'message' => 'Email settings have been updated successfully']);
    }


    public function request_training_settings()
    {
        $data['page_title'] = "Settings";
        $data['req_trining_setting'] = RequestTrainingSetting::where('id', 1)->first();
        return view('settings.request_training_setting', $data);
    }


    public function request_training_settings_update(Request $request)
    {
        $trainingSettings = RequestTrainingSetting::where('id', 1)->first();

        $update_data = [
            'title' => $request->title,
            'description' => $request->description,
            'support_emails' => $request->support_emails,
        ];

        if ($request->hasFile('image')) {
            $existingImagePath = RequestTrainingSetting::pluck('image')->first();
            if ($existingImagePath) {
                //if existing image is present then Unlink it
                $fileName = basename($existingImagePath);
                unlinkFile($fileName, 'request-training-image');
            }
            $updateData['image'] = storeImage($request->file('image'), 'request-training-image', 'image_' . time());
            $update_data =  array_merge($update_data, $updateData);
        }
        $trainingSettings->update($update_data);
        return response()->json(['success' => true, 'message' => 'Request Training settings have been updated successfully']);
    }

    public function request_training_settings_delete_image(Request $request)
    {
        $supportSettings = RequestTrainingSetting::where('id', 1)->first();
        $existingImagePath = RequestTrainingSetting::pluck('image')->first();
        if ($existingImagePath) {
            //if existing image is present then Unlink it
            $fileName = basename($existingImagePath);
            unlinkFile($fileName, 'request-training-image');
        }
        $supportSettings->update(['image' => null]);
        return response()->json(['success' => true, 'message' => 'Request Training image deleted successfully']);
    }

    public function msha_form_settings()
    {
        $data['page_title'] = "Settings";
        $data['msha_form_setting'] = MshaFormSetting::first();
        return view('settings.msha_form_setting', $data);
    }

    public function msha_form_settings_update(Request $request)
    {
        // dd('yes');
        $msha_form_setting = MshaFormSetting::where('id', 1)->first();

        $update_data = [
            'header_title' => $request->header_title,
            'header_description' => $request->header_description,
            'important_note' => $request->important_note,
            'footer_title' => $request->footer_title,
            'footer_description' => $request->footer_description,
        ];

        if ($request->hasFile('logo')) {
            $existingImagePath = MshaFormSetting::pluck('logo')->first();
            if ($existingImagePath) {
                //if existing image is present then Unlink it
                $fileName = basename($existingImagePath);
                unlinkFile($fileName, 'msha-form-logo');
            }
            $updateData['logo'] = storeImage($request->file('logo'), 'msha-form-logo', 'logo_' . time());
            $update_data =  array_merge($update_data, $updateData);
        }

        if (!$msha_form_setting) {
            MshaFormSetting::create($update_data);
        } else {
            $msha_form_setting->update($update_data);
        }

        // $msha_form_setting->update($update_data);
        return response()->json(['success' => true, 'message' => 'MSHA form settings have been updated successfully']);
    }

    public function msha_form_settings_delete_image(Request $request)
    {
        $supportSettings = MshaFormSetting::where('id', 1)->first();
        $existingImagePath = MshaFormSetting::pluck('logo')->first();
        if ($existingImagePath) {
            //if existing image is present then Unlink it
            $fileName = basename($existingImagePath);
            unlinkFile($fileName, 'msha-form-logo');
        }
        $supportSettings->update(['logo' => null]);
        return response()->json(['success' => true, 'message' => 'MSHA form logo deleted successfully']);
    }


    public function manager_splash_page()
    {
        $data['page_title'] = "Settings";
        $data['settings'] = ManagerSplashSetting::getSettings();
        return view('settings.manager_splash_page', $data);
    }

    public function splash_welcome_edit()
    {
        $settings = ManagerSplashSetting::getSettings();
        $data['page_title'] = "Settings";
        $data['settings'] = $settings;
        $data['feature_points'] = $settings->featurePoints;
        return view('settings.splash_welcome_content', $data);
    }

    public function splash_welcome_save(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'splash_heading' => 'required|string|max:255',
            'short_content' => 'required|string|max:1000',
            'icon_title' => 'required|array|min:1',
            'icon_title.*' => 'required|string|max:255',
            'icon' => 'nullable|array',
            'icon.*' => 'nullable|file|extensions:jpg,jpeg,png,svg,webp|max:2048',
            'existing_icon' => 'nullable|array',
            'existing_icon.*' => 'nullable|string|max:255',
        ], [
            'splash_heading.required' => 'Please enter Splash Heading.',
            'short_content.required' => 'Please enter Short Content.',
            'icon_title.required' => 'At least one Feature Point is required.',
            'icon_title.*.required' => 'Please enter Icon Title for each Feature Point.',
            'icon.*.file' => 'Each icon must be a valid file.',
            'icon.*.extensions' => 'Icon must be JPG, JPEG, PNG, SVG or WEBP.',
            'icon.*.max' => 'Icon size must not exceed 2MB.',
        ]);

        $iconTitles = $request->icon_title ?? [];
        $icons = $request->file('icon', []);
        $existingIcons = $request->existing_icon ?? [];

        $validator->after(function ($validator) use ($iconTitles, $icons, $existingIcons) {
            foreach ($iconTitles as $index => $title) {
                $hasNew = isset($icons[$index]) && $icons[$index];
                $hasExisting = !empty($existingIcons[$index] ?? null);
                if (!$hasNew && !$hasExisting) {
                    $validator->errors()->add("icon.$index", 'Please upload an icon for each Feature Point.');
                }
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            DB::beginTransaction();

            $settings = ManagerSplashSetting::getSettings();
            $settings->update([
                'splash_heading' => $request->splash_heading,
                'short_content' => $request->short_content,
            ]);

            $oldIcons = $settings->featurePoints()->pluck('icon')->filter()->values()->all();
            $keptIcons = [];

            $settings->featurePoints()->delete();

            foreach ($iconTitles as $index => $title) {
                $iconPath = null;

                if (isset($icons[$index]) && $icons[$index]) {
                    $iconPath = storeImage($icons[$index], 'splash/feature-points', 'feature_point_' . time() . '_' . $index);
                } elseif (!empty($existingIcons[$index] ?? null)) {
                    $iconPath = $existingIcons[$index];
                    $keptIcons[] = $iconPath;
                }

                SplashWelcomeFeaturePoint::create([
                    'manager_splash_setting_id' => $settings->id,
                    'icon' => $iconPath,
                    'icon_title' => $title,
                    'sort_order' => $index,
                    'status' => 1,
                ]);
            }

            foreach ($oldIcons as $oldIcon) {
                if ($oldIcon && !in_array($oldIcon, $keptIcons, true) && Storage::disk('public')->exists($oldIcon)) {
                    Storage::disk('public')->delete($oldIcon);
                }
            }

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Splash Welcome saved successfully.']);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Splash welcome save failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Something went wrong. Please try again.'], 500);
        }
    }

    public function salaried_asarco_employee_edit()
    {
        return $this->splash_section_edit('salaried', 'Salaried ASARCO Employee');
    }

    public function hourly_asarco_employee_edit()
    {
        return $this->splash_section_edit('hourly', 'Hourly ASARCO Employee');
    }

    public function external_contractor_edit()
    {
        return $this->splash_section_edit('external', 'External Contractor');
    }

    private function splash_section_edit(string $sectionKey, string $sectionTitle)
    {
        $settings = ManagerSplashSetting::getSettings();
        $data['page_title'] = "Settings";
        $data['section_title'] = $sectionTitle;
        $data['section_key'] = $sectionKey;
        $data['heading'] = $settings->{$sectionKey . '_heading'};
        $data['title'] = $settings->{$sectionKey . '_title'};
        $data['content'] = $settings->{$sectionKey . '_content'};
        return view('settings.splash_section_content', $data);
    }

    public function splash_section_save(Request $request)
    {
        $request->validate([
            'section_key' => 'required|in:salaried,hourly,external',
            'heading' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ], [
            'heading.required' => 'Please enter Heading.',
            'title.required' => 'Please enter Title.',
            'content.required' => 'Please enter Content.',
        ]);

        $plainText = trim(html_entity_decode(strip_tags($request->content)));
        if ($plainText === '') {
            return response()->json([
                'success' => false,
                'message' => 'Please enter Content.',
                'errors' => ['content' => ['Please enter Content.']],
            ], 422);
        }

        $settings = ManagerSplashSetting::getSettings();
        $key = $request->section_key;

        $settings->update([
            $key . '_heading' => $request->heading,
            $key . '_title' => $request->title,
            $key . '_content' => $request->content,
        ]);

        return response()->json(['success' => true, 'message' => 'Content saved successfully.']);
    }

    public function faq_settings_edit()
    {
        $data['page_title'] = "Settings";
        $data['faqs'] = Faq::orderBy('sort_order')->orderBy('id')->get();
        return view('settings.faq_content', $data);
    }

    public function quick_links_edit()
    {
        $data['page_title'] = "Settings";
        $data['quick_links'] = SplashQuickLink::orderBy('sort_order')->orderBy('id')->get();
        return view('settings.quick_links_content', $data);
    }

    public function quick_links_save(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|array|min:1',
            'title.*' => 'required|string|max:255',
            'link' => 'required|array|min:1',
            'link.*' => 'required|url|max:500',
            'icon' => 'nullable|array',
            'icon.*' => 'nullable|file|extensions:jpg,jpeg,png,svg,webp|max:2048',
            'existing_icon' => 'nullable|array',
            'existing_icon.*' => 'nullable|string|max:255',
        ], [
            'title.required' => 'At least one Quick Link is required.',
            'title.*.required' => 'Please enter Title for each Quick Link.',
            'link.required' => 'At least one Link is required.',
            'link.*.required' => 'Please enter Link for each Quick Link.',
            'link.*.url' => 'Please enter a valid Link URL (e.g. https://example.com).',
            'icon.*.file' => 'Each icon must be a valid file.',
            'icon.*.extensions' => 'Icon must be JPG, JPEG, PNG, SVG or WEBP.',
            'icon.*.max' => 'Icon size must not exceed 2MB.',
        ]);

        $titles = $request->title ?? [];
        $links = $request->link ?? [];
        $icons = $request->file('icon', []);
        $existingIcons = $request->existing_icon ?? [];

        $validator->after(function ($validator) use ($titles, $icons, $existingIcons) {
            foreach ($titles as $index => $title) {
                $hasNew = isset($icons[$index]) && $icons[$index];
                $hasExisting = !empty($existingIcons[$index] ?? null);
                if (!$hasNew && !$hasExisting) {
                    $validator->errors()->add("icon.$index", 'Please upload an icon for each Quick Link.');
                }
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            DB::beginTransaction();

            $oldIcons = SplashQuickLink::pluck('icon')->filter()->values()->all();
            $keptIcons = [];
            SplashQuickLink::query()->delete();

            foreach ($titles as $index => $title) {
                $iconPath = null;

                if (isset($icons[$index]) && $icons[$index]) {
                    $iconPath = storeImage($icons[$index], 'splash/quick-links', 'quick_link_' . time() . '_' . $index);
                } elseif (!empty($existingIcons[$index] ?? null)) {
                    $iconPath = $existingIcons[$index];
                    $keptIcons[] = $iconPath;
                }

                SplashQuickLink::create([
                    'icon' => $iconPath,
                    'title' => $title,
                    'link' => $links[$index] ?? '',
                    'sort_order' => $index,
                    'status' => 1,
                ]);
            }

            foreach ($oldIcons as $oldIcon) {
                if ($oldIcon && !in_array($oldIcon, $keptIcons, true) && Storage::disk('public')->exists($oldIcon)) {
                    Storage::disk('public')->delete($oldIcon);
                }
            }

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Quick Links saved successfully.']);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Quick links save failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Something went wrong. Please try again.'], 500);
        }
    }

    public function need_assistance_edit()
    {
        $data['page_title'] = "Settings";
        $data['settings'] = ManagerSplashSetting::getSettings();
        return view('settings.need_assistance_content', $data);
    }

    public function need_assistance_save(Request $request)
    {
        $settings = ManagerSplashSetting::getSettings();

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ], [
            'title.required' => 'Please enter Title.',
            'email.required' => 'Please enter Email.',
            'email.email' => 'Please enter a valid Email.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $settings->update([
            'assistance_title' => $request->title,
            'assistance_email' => $request->email,
        ]);

        return response()->json(['success' => true, 'message' => 'Need assistance content saved successfully.']);
    }

    public function need_help_signing_in_edit()
    {
        $data['page_title'] = "Settings";
        $data['help_items'] = SplashHelpSigningIn::orderBy('sort_order')->orderBy('id')->get();
        return view('settings.need_help_signing_in_content', $data);
    }

    public function need_help_signing_in_save(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|array|min:1',
            'title.*' => 'required|string|max:255',
            'content' => 'required|array|min:1',
            'content.*' => 'required|string',
            'link' => 'required|array|min:1',
            'link.*' => 'required|url|max:500',
            'link_label' => 'required|array|min:1',
            'link_label.*' => 'required|string|max:255',
            'icon' => 'nullable|array',
            'icon.*' => 'nullable|file|extensions:jpg,jpeg,png,svg,webp|max:2048',
            'existing_icon' => 'nullable|array',
            'existing_icon.*' => 'nullable|string|max:255',
        ], [
            'title.required' => 'At least one Help item is required.',
            'title.*.required' => 'Please enter Title for each Help item.',
            'content.required' => 'At least one Content is required.',
            'content.*.required' => 'Please enter Content for each Help item.',
            'link.required' => 'At least one Link is required.',
            'link.*.required' => 'Please enter Link for each Help item.',
            'link.*.url' => 'Please enter a valid Link URL (e.g. https://example.com).',
            'link_label.required' => 'At least one Link Label is required.',
            'link_label.*.required' => 'Please enter Link Label for each Help item.',
            'icon.*.file' => 'Each icon must be a valid file.',
            'icon.*.extensions' => 'Icon must be JPG, JPEG, PNG, SVG or WEBP.',
            'icon.*.max' => 'Icon size must not exceed 2MB.',
        ]);

        $titles = $request->title ?? [];
        $contents = $request->content ?? [];
        $links = $request->link ?? [];
        $linkLabels = $request->link_label ?? [];
        $icons = $request->file('icon', []);
        $existingIcons = $request->existing_icon ?? [];

        $validator->after(function ($validator) use ($titles, $contents, $icons, $existingIcons) {
            foreach ($titles as $index => $title) {
                $hasNew = isset($icons[$index]) && $icons[$index];
                $hasExisting = !empty($existingIcons[$index] ?? null);
                if (!$hasNew && !$hasExisting) {
                    $validator->errors()->add("icon.$index", 'Please upload an icon for each Help item.');
                }

                $plainText = trim(html_entity_decode(strip_tags($contents[$index] ?? '')));
                if ($plainText === '') {
                    $validator->errors()->add("content.$index", 'Please enter Content for each Help item.');
                }
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            DB::beginTransaction();

            $oldIcons = SplashHelpSigningIn::pluck('icon')->filter()->values()->all();
            $keptIcons = [];
            SplashHelpSigningIn::query()->delete();

            foreach ($titles as $index => $title) {
                $iconPath = null;

                if (isset($icons[$index]) && $icons[$index]) {
                    $iconPath = storeImage($icons[$index], 'splash/help-signing-in', 'help_icon_' . time() . '_' . $index);
                } elseif (!empty($existingIcons[$index] ?? null)) {
                    $iconPath = $existingIcons[$index];
                    $keptIcons[] = $iconPath;
                }

                SplashHelpSigningIn::create([
                    'icon' => $iconPath,
                    'title' => $title,
                    'content' => $contents[$index] ?? '',
                    'link' => $links[$index] ?? '',
                    'link_label' => $linkLabels[$index] ?? '',
                    'sort_order' => $index,
                    'status' => 1,
                ]);
            }

            foreach ($oldIcons as $oldIcon) {
                if ($oldIcon && !in_array($oldIcon, $keptIcons, true) && Storage::disk('public')->exists($oldIcon)) {
                    Storage::disk('public')->delete($oldIcon);
                }
            }

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Need Help signing in content saved successfully.']);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Need help signing in save failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Something went wrong. Please try again.'], 500);
        }
    }

    public function contact_support_email_save(Request $request)
    {
        $settings = ManagerSplashSetting::getSettings();

        $validator = Validator::make($request->all(), [
            'contact_support_email' => 'required|email|max:255',
        ], [
            'contact_support_email.required' => 'Please enter Email.',
            'contact_support_email.email' => 'Please enter a valid Email.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $settings->update([
            'contact_support_email' => $request->contact_support_email,
        ]);

        return response()->json(['success' => true, 'message' => 'Contact support email saved successfully.']);
    }

    public function faq_settings_save(Request $request)
    {
        $request->validate([
            'faq_title'   => 'required|array|min:1',
            'faq_title.*' => 'required|string|max:255',
            'faq_content' => 'required|array|min:1',
            'faq_content.*' => 'required|string',
        ], [
            'faq_title.required'    => 'At least one FAQ is required.',
            'faq_title.*.required'  => 'Each FAQ must have a title.',
            'faq_content.*.required' => 'Each FAQ must have content.',
        ]);

        Faq::truncate();

        $titles   = $request->faq_title;
        $contents = $request->faq_content;

        foreach ($titles as $index => $title) {
            Faq::create([
                'title'      => $title,
                'content'    => $contents[$index],
                'sort_order' => $index,
                'status'     => 1,
            ]);
        }

        return response()->json(['success' => true, 'message' => 'FAQs saved successfully.']);
    }

    public function support_settings()
    {
        $data['page_title'] = "Settings";
        $data['support_settings'] = SupportSetting::where('id', 1)->first();
        return view('settings.support_settings', $data);
    }


    public function support_settings_update(Request $request)
    {
        $supportSettings = SupportSetting::where('id', 1)->first();

        $update_data = [
            'support_page_title' => $request->support_page_title,
            'support_page_description' => $request->support_page_description,
            'support_emails' => $request->support_emails,
        ];

        if ($request->hasFile('support_image')) {
            $existingImagePath = SupportSetting::pluck('support_image')->first();
            if ($existingImagePath) {
                //if existing image is present then Unlink it
                $fileName = basename($existingImagePath);
                unlinkFile($fileName, 'support-image');
            }
            $updateData['support_image'] = storeImage($request->file('support_image'), 'support-image', 'support_image_' . time());
            $update_data =  array_merge($update_data, $updateData);
        }
        $supportSettings->update($update_data);
        return response()->json(['success' => true, 'message' => 'Support settings have been updated successfully']);
    }

    public function support_settings_delete_image(Request $request)
    {
        $supportSettings = SupportSetting::where('id', 1)->first();
        $existingImagePath = SupportSetting::pluck('support_image')->first();
        if ($existingImagePath) {
            //if existing image is present then Unlink it
            $fileName = basename($existingImagePath);
            unlinkFile($fileName, 'support-image');
        }
        $supportSettings->update(['support_image' => null]);
        return response()->json(['success' => true, 'message' => 'Support image deleted successfully']);
    }

    public function notice()
    {
        $page_title = 'Settings';
        $notice = NoticeSetting::where('id', 1)->first();
        return view('settings.notice', compact('page_title', 'notice'));
    }

    public function notice_update(Request $request)
    {
        $notice = NoticeSetting::where('id', 1)->update([
            'title'   => $request->title,
            'type'    => $request->type,
            'details' => $request->details,
            'status'  => $request->status
        ]);

        if ($notice) {
            return response()->json(['success' => true, 'message' => 'Notice updated successfully']);
        } else {
            return response()->json(['error' => false, 'message' => 'Notice not found']);
        }
    }

    public function maintenance()
    {
        $data['page_title'] = 'Maintenance';
        $data['maintenance'] = MaintenanceSetting::where('id', 1)->first();
        return view('settings.maintenance', $data);
    }

    public function maintenance_update(Request $request)
    {
        $maintenance = MaintenanceSetting::updateOrCreate(['id' => 1], [
            'title'   => $request->title,
            'description' => $request->description,
            'status'  => $request->status ?? 0
        ]);

        if ($maintenance->status == 1) {
            App::maintenanceMode()->activate([
                'secret' => $maintenance->secret,
                'template' => view('errors.custom_maintenance')->render(),
            ]);
        } else {
            App::maintenanceMode()->deactivate();
        }

        if ($maintenance) {
            return response()->json(['success' => true, 'message' => 'Maintenance updated successfully', 'status' => $maintenance->status]);
        } else {
            return response()->json(['error' => false, 'message' => 'Maintenance not found']);
        }
    }
}
