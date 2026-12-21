<?php

use App\Http\Controllers\AllCertificateController;
use App\Http\Controllers\Auth\HourlyEmployeeAccessController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CompletedSubjectController;
use App\Http\Controllers\ControlledDocumentCategoryController;
use App\Http\Controllers\ControlledDocumentController;
use App\Http\Controllers\CourseApiController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CpdCategoryController;
use App\Http\Controllers\CPDController;
use App\Http\Controllers\JanitorialController;
use App\Http\Controllers\JanitorialCategoryController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DocumentCommentController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EmailLogController;
use App\Http\Controllers\EnrollController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\GeneralController;
use App\Http\Controllers\GraphsController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImpersonateController;
use App\Http\Controllers\ImportArticulateController;
use App\Http\Controllers\LearnerControlledDocumentController;
use App\Http\Controllers\LearnerController;
use App\Http\Controllers\LearningPathController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\MicrosoftAuthController;
use App\Http\Controllers\MSHACheckboxFieldController;
use App\Http\Controllers\MSHAFormsController;
use App\Http\Controllers\MshaTrainingTypeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\ContactSupportController;
use App\Http\Controllers\CoworkerNominationController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\RequestTrainingController;
use App\Http\Controllers\Resources\ResourceCategoriesController;
use App\Http\Controllers\Resources\ResourceDocumentLearerController;
use App\Http\Controllers\Resources\ResourceDocumentsController;
use App\Http\Controllers\Resources\ResourceReportsController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RoleToggleController;
use App\Http\Controllers\ScheduleCertificateController;
use App\Http\Controllers\ScheduleTemplateController;
use App\Http\Controllers\ScormController;
use App\Http\Controllers\ScormTrackController;
use App\Http\Controllers\ScriptController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\TaskManagementController;
use App\Http\Controllers\TrainingLocationController;
use App\Http\Controllers\TrainingReportController;
use App\Http\Controllers\TrainingSchedulerController;
use App\Http\Controllers\TrainingTypeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkerController;
use App\Jobs\SendTrainingInvitationEmail;
use App\Jobs\TestEmailJob;
use App\Models\Course;
use App\Models\User;
use App\Services\MicrosoftMailService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use romanzipp\QueueMonitor\Controllers\DeleteMonitorController;
use romanzipp\QueueMonitor\Controllers\PurgeMonitorsController;
use romanzipp\QueueMonitor\Controllers\RetryMonitorController;
use romanzipp\QueueMonitor\Controllers\ShowQueueMonitorController;

/* OTP Send for Admin login */

Route::get('/admin/otp', [OtpController::class, 'show'])
    ->name('admin.otp.verify');

Route::post('/admin/otp', [OtpController::class, 'verify'])
    ->name('admin.otp.submit');

Route::post('/admin/otp/totp', [OtpController::class, 'verifyTotp'])
    ->name('admin.otp.totp');

Route::post('/admin/otp/resend', [OtpController::class, 'resend'])
    ->name('admin.otp.resend');
/* End */


Auth::routes(['verify' => true]);
Route::get('/faqs', [FaqController::class, 'index'])->name('faqs.index');
Route::get('/employee-board', function () {
    return view('employee-board.employee-board-html');
});
Route::get('/send-test-email', [HomeController::class, 'sendTestEmail']);
// Route::get('register', function () {
// Hash::make('df');
// return redirect('/login');
// });

// Route::get('/clear', function () {
//     Artisan::call('optimize:clear');
//     Artisan::call('config:cache');

//     return 'Cache is cleared';
// });

Route::get('/phpv', function () {
    return phpinfo();
});

Route::get('/email/verify', function () {
    auth()->logout();

    return redirect()->route('login')->with('status', 'Please verify your email before logging in.');
})->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function ($id, $hash) {

    if (Auth::check()) {
        auth()->logout();
    }
    $user = User::findOrFail($id);
    // Check that the hash matches the user's email
    if (! hash_equals((string) $hash, sha1($user->email))) {
        abort(403, 'Invalid verification link');
    }

    $isHourlyAccess = request()->boolean('hourly_access');

    // Check if already verified
    if (! $user->hasVerifiedEmail()) {
        $user->email_verified_at = Carbon::now();
        $user->status = 1; // active
        $user->save();
    }

    if ($isHourlyAccess) {
        $token = Password::broker()->createToken($user);

        return redirect()->route('password.reset', [
            'token' => $token,
            'email' => Crypt::encryptString($user->email),
        ])->with('status', 'Your email has been successfully verified. Please set your password.');
    }

    return redirect('/login')->with('status', 'Your email has been successfully verified.');
})->name('verification.verify')->middleware('signed');

Route::post('/hourly-employee-access', [HourlyEmployeeAccessController::class, 'store'])
    ->name('hourly-employee-access.store');

Route::resource('register', RegisterController::class);
Route::post('/check-email', [RegisterController::class, 'checkEmail'])->name('check-email');

Route::get('contact-support', [ContactSupportController::class, 'index'])->name('contact-support.index');
Route::post('contact-support', [ContactSupportController::class, 'store'])->name('contact-support.store');
Route::post('coworker-nominations', [CoworkerNominationController::class, 'store'])->name('coworker-nominations.store');
Route::post('/check-room-availability', [TrainingSchedulerController::class, 'checkRoomAvailability'])->name('check-room-availability');

Route::middleware(['auth', 'role:superadmin'])->group(function () {
    // profile
    Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/home', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');
});

Route::middleware(['auth', 'role:admin,super_admin,manager,scheduling_admin,scheduling_manager,scheduling_clerk'])->group(function () {
    Route::resource('categories', CategoriesController::class);
    Route::resource('cpd_categories', CPDController::class);
    Route::post('cpd_category/is-deletable/{id}', [CPDController::class, 'isDeletable'])->name('cpd_categories.isdeletable');
    Route::post('cpd_category/deactive/{id}', [CPDController::class, 'deactive'])->name('cpd_categories.deactive');
    Route::resource('janitorial_categories', JanitorialController::class);
    Route::post('janitorial_category/is-deletable/{id}', [JanitorialController::class, 'isDeletable'])->name('janitorial_categories.isdeletable');
    Route::post('janitorial_category/deactive/{id}', [JanitorialController::class, 'deactive'])->name('janitorial_categories.deactive');
    Route::resource('learning-path', LearningPathController::class);
    Route::resource('course', CourseController::class);
    Route::resource('learners', LearnerController::class);
    Route::resource('groups', GroupController::class);
    Route::get('all_certificates', [AllCertificateController::class, 'index'])->name('all_certificates.index');
    // scorm track report
    Route::get('/analysis/{tab?}', [ScormTrackController::class, 'index'])->name('scorm.report');
    Route::resource('class_template', ScheduleTemplateController::class);
    Route::resource('training_type', TrainingTypeController::class);
    Route::resource('msha_checkbox_field', MSHACheckboxFieldController::class);
    Route::resource('msha_training_type', MshaTrainingTypeController::class);
    Route::resource('rooms', TrainingLocationController::class);
    Route::get('training_report', [TrainingReportController::class, 'index'])->name('training_report.index');
});

Route::middleware(['auth', 'role:admin,super_admin,manager,scheduling_admin,scheduling_manager'])->group(function () {
    Route::resource('department', DepartmentController::class);
    Route::get('company/linked-users-count/{id}', [CompanyController::class, 'linkedUsersCount'])->name('company.linked-users-count');
    Route::get('company/delete-info/{id}', [CompanyController::class, 'deleteInfo'])->name('company.delete-info');
    Route::resource('company', CompanyController::class);
});

Route::middleware(['auth', 'role:admin,super_admin,manager,scheduling_admin,scheduling_manager,scheduling_clerk,learner'])->group(function () {
    Route::get('/admin', [HomeController::class, 'admin_index'])->name('admin.dashboard');
    Route::get('/admin/task-training-certificates/load', [HomeController::class, 'loadTaskTrainingCertificates'])->name('task.training.certificates.load');
    Route::post('/notifications/markasread', [HomeController::class, 'markAllAsRead'])->name('notifications.markasread');
    Route::post('/notification/read/{id}', [HomeController::class, 'markasread'])->name('notification.read.specific');

    Route::resource('task_management', TaskManagementController::class);
    Route::post('/check-title', [TaskManagementController::class, 'checkTitle'])->name('check-title');
    Route::post('task_management/is-deletable/{id}', [TaskManagementController::class, 'isDeletable'])->name('task_management.isdeletable');
    Route::post('task_management/deactive/{id}', [TaskManagementController::class, 'deactive'])->name('task_management.deactive');

    Route::resource('admin/users', UserController::class);
    Route::post('admin/notification/delete/{id}', [UserController::class, 'notification_delete'])->name('admin.notification.delete');
    Route::post('admin/is-deletable/{id}', [UserController::class, 'isDeletable'])->name('admin.isdeletable');
    Route::post('admin/deactive/{id}', [UserController::class, 'deactive'])->name('admin.deactive');
    Route::post('/admin-send-learner-credential/{id}', [UserController::class, 'sendCredential'])->name('admin.send-credentials');
    Route::post('admin/users/{id}/move-to-learner', [UserController::class, 'moveToLearner'])->name('users.move-to-learner');
    Route::get('groups/show_learners/{id}', [GroupController::class, 'show_learners'])->name('groups.show_learners');
    Route::post('group/deactivate/{id}', [GroupController::class, 'deactive'])->name('group.deactivate');
    Route::post('/search-groups', [GroupController::class, 'searchGroups'])->name('groups.search');
    Route::delete('/groups/{group}/users/{user}', [GroupController::class, 'removeUser'])->name('groups.removeUser');
    Route::post('/groups/{group}/users', [GroupController::class, 'addUsers'])->name('groups.addUsers');
    Route::post('group/is-deletable/{group}', [GroupController::class, 'isDeletable'])->name('group.isdeletable');
    Route::get('/group/learners', [GroupController::class, 'loadLearners'])->name('group.learners.get');


    Route::get('all_certificates', [AllCertificateController::class, 'index'])->name('all_certificates.index');
    Route::post('/learner/certificates/store', [AllCertificateController::class, 'store_certificate'])->name('learner.certificates.store');
    Route::get('download-sepcific-certi/{id}', [AllCertificateController::class, 'download_certificate'])->name('specific-certificate.download');

    Route::post('courses/{course}/is-deletable', [CourseController::class, 'isDeletable'])->name('course.isdeletable');
    Route::post('courses/{course}/deactivate', [CourseController::class, 'deactive'])->name('course.deactive');
    Route::post('/search-courses', [CourseController::class, 'searchCourses'])->name('courses.search');
    Route::post('/course-certificate-status/{id}', [CourseController::class, 'changeCertificateStatus'])->name('course.certificate-status');
    Route::post('/course-set-certificate/{id}', [CourseController::class, 'setCertificate'])->name('course.setCertificate');
    Route::post('/courses/bulk-visibility', [CourseController::class, 'bulkUpdateVisibility'])->name('courses.bulk-visibility');
    Route::post('/courses/{id}/toggle-visibility', [CourseController::class, 'toggleVisibility'])->name('courses.toggle-visibility');

    Route::post('/course/{id}/change-status', [CourseController::class, 'changeStatus'])->name('course.change-status');
    Route::post('/course/{id}/change-duration', [CourseController::class, 'changeDuration'])->name('course.change-duration');
    Route::post('/course/{id}/change-dueDate', [CourseController::class, 'changeDueDate'])->name('course.change-dueDate');
    Route::post('/course/{id}/change-expiryDate', [CourseController::class, 'changeExpiryDate'])->name('course.change-expiryDate');

    Route::get('get-enrolled-group/{id}/{type?}', [EnrollController::class, 'getEnrolledGroup'])->name('course.getEnrolledGroup');
    Route::get('get-enrolled-learner/{id}/{type?}', [EnrollController::class, 'getEnrolledLearner'])->name('course.getEnrolledLearner');

    // Remove Enroll Learners and Groups and Cover Image
    Route::delete('/remove-learner/{course_id}/{user_id}', [EnrollController::class, 'removeLearner'])->name('course.enrolled.learner.remove');

    Route::delete('/learning_path/remove-learner/{learning_path_id}/{user_id}', [EnrollController::class, 'learningPathRemoveLearner'])->name('learning-path.enrolled.learner.remove');

    Route::delete('/remove-group/{course_id}/{group_id}', [EnrollController::class, 'removeGroup'])->name('course.enrolled.group.remove');

    Route::delete('/learning_path/remove-group/{learning_path_id}/{group_id}', [EnrollController::class, 'learningPathRemoveGroup'])->name('learning-path.enrolled.group.remove');

    Route::delete('/course/{id}/remove-cover-image', [CourseController::class, 'removeCoverImage'])->name('course.removeCoverImage');

    Route::get('/course/activity/{course}', [CourseController::class, 'course_activity'])->name('course.activity');
    Route::get('/course/group/{course}', [CourseController::class, 'course_group'])->name('course.group');

    Route::post('learning-path/{id}/is-deletable', [LearningPathController::class, 'isDeletable'])->name('learning_path.isdeletable');
    Route::post('learning-path/{id}/deactive', [LearningPathController::class, 'deactive'])->name('learning_path.deactive');

    Route::get('learning-path/{learning_path}/activity', [LearningPathController::class, 'learning_path_activity'])->name('learning-path.activity');
    Route::get('learning-path/{learning_path}/courses', [LearningPathController::class, 'learning_path_courses'])->name('learning-path.courses');

    Route::post('/search-learning-path', [LearningPathController::class, 'searchLearningPath'])->name('learning-path.search');
    Route::post('/learning-path/reorder', [LearningPathController::class, 'reorder'])->name('learning-path.course.reorder');
    Route::post('/learning-path/{learning_path}/change-status', [LearningPathController::class, 'changeStatus'])->name('learning-path.change-status');
    Route::post('/learning-path/{learning_path}/change-duration', [LearningPathController::class, 'changeDuration'])->name('learning-path.change-duration');
    Route::post('/learning-path-certificate-status/{id}', [LearningPathController::class, 'changeCertificateStatus'])->name('learning-path.certificate-status');
    Route::post('/learning-path-set-certificate/{id}', [LearningPathController::class, 'setCertificate'])->name('learning-path.setCertificate');
    Route::delete('/learning-path/{learning_path}/remove-cover-image', [LearningPathController::class, 'removeCoverImage'])->name('learning-path.removeCoverImage');

    Route::get('/learning-path/{id}/get-enrolled-group', [EnrollController::class, 'getEnrolledGroup'])->name('learning-path.getEnrolledGroup');
    Route::get('/learning-path/{id}/get-enrolled-learner', [EnrollController::class, 'getEnrolledLearner'])->name('learning-path.getEnrolledLearner');

    Route::post('/learning-path/enroll-learner', [EnrollController::class, 'store_via_learning_path'])->name('learning-path.enroll.learner');

    Route::post('/learning-path/course-add', [LearningPathController::class, 'addCourseLearningPath'])->name('learning-path.course.add');
    Route::delete('/learning-path/course-remove/{id}', [LearningPathController::class, 'destroy_course'])->name('learning-path.course.remove');

    // Media Routes
    Route::resource('media', MediaController::class);

    // Route::post('/check-email', [UserController::class, 'checkEmail'])->name('check-email');
    Route::post('/check-payroll_id', [UserController::class, 'checkPayrollId'])->name('check-payroll_id');

    Route::post('/users-store', [UserController::class, 'store'])->name('users.store');
    Route::post('/user/delete-image', [UserController::class, 'deleteImage'])->name('user.deleteimage');
    Route::post('/check-old-password', [UserController::class, 'checkoldpassword'])->name('check-old-password');



    // Certificate Settings
    Route::get('/certificate/{id}', [CertificateController::class, 'edit'])->name('certificate.edit');
    Route::post('/save-certificate', [CertificateController::class, 'store'])->name('certificate.store');
    Route::post('/update-certificate/{id}', [CertificateController::class, 'update'])->name('certificate.update');
    Route::post('/certificate_rename/{id}', [CertificateController::class, 'rename'])->name('certificate.rename');
    Route::post('/certificate_delete/{id}', [CertificateController::class, 'delete'])->name('certificate.delete');
    Route::post('/certificate_default/{id}', [CertificateController::class, 'setdefault'])->name('certificate.set_default');

    // Schedule Certificate Settings
    Route::get('schedule-certificate', [ScheduleCertificateController::class, 'index'])->name('schedule_certificate.index');
    Route::get('schedule-certificate-preview/{trainingId?}', [ScheduleCertificateController::class, 'preview'])->name('schedule_certificate.preview');
    Route::get('schedule-certificate/{id}', [ScheduleCertificateController::class, 'edit'])->name('schedule_certificate.edit');
    Route::post('save-schedule-certificate', [ScheduleCertificateController::class, 'store'])->name('schedule_certificate.store');
    Route::post('update-schedule-certificate/{id}', [ScheduleCertificateController::class, 'update'])->name('schedule_certificate.update');
    Route::post('schedule_certificate_rename/{id}', [ScheduleCertificateController::class, 'rename'])->name('schedule_certificate.rename');
    Route::post('schedule_certificate_delete/{id}', [ScheduleCertificateController::class, 'delete'])->name('schedule_certificate.delete');
    Route::post('schedule_certificate_default/{id}', [ScheduleCertificateController::class, 'setdefault'])->name('schedule_certificate.set_default');

    Route::get('/quiz/{course_id}/{user_id}/{version_id?}', [QuizController::class, 'quiz_report'])->name('quiz.index');

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings/update/{id}', [SettingController::class, 'update'])->name('settings.update');
    Route::get('/settings/show/{id}', [SettingController::class, 'show'])->name('settings.show');
    Route::post('/settings/delete-image/{id}', [SettingController::class, 'deleteImage'])->name('settings.deleteimage');
    Route::post('/settings/delete-favimage/{id}', [SettingController::class, 'deletefavImage'])->name('settings.deletefavimage');
    Route::get('/settings/learner-notification', [SettingController::class, 'learner_notification'])->name('settings.learner_notification');
    Route::post('/settings/learner-notification-update', [SettingController::class, 'learner_notification_update'])->name('settings.learner_notification.update');
    Route::get('/settings/support_settings', [SettingController::class, 'support_settings'])->name('settings.support_settings');
    Route::PUT('/settings/support_settings_update', [SettingController::class, 'support_settings_update'])->name('settings.support_settings.update');
    Route::post('/settings/support_settings_delete_image', [SettingController::class, 'support_settings_delete_image'])->name('settings.support_settings.delete_image');

    Route::get('/settings/msha_form_settings', [SettingController::class, 'msha_form_settings'])->name('settings.msha_form_settings');
    Route::get('/settings/manager_splash_page', [SettingController::class, 'manager_splash_page'])->name('settings.manager_splash_page');
    Route::get('/settings/splash_welcome/edit', [SettingController::class, 'splash_welcome_edit'])->name('settings.splash_welcome.edit');
    Route::post('/settings/splash_welcome/save', [SettingController::class, 'splash_welcome_save'])->name('settings.splash_welcome.save');
    Route::get('/settings/salaried_asarco_employee/edit', [SettingController::class, 'salaried_asarco_employee_edit'])->name('settings.salaried_asarco_employee.edit');
    Route::get('/settings/hourly_asarco_employee/edit', [SettingController::class, 'hourly_asarco_employee_edit'])->name('settings.hourly_asarco_employee.edit');
    Route::get('/settings/external_contractor/edit', [SettingController::class, 'external_contractor_edit'])->name('settings.external_contractor.edit');
    Route::post('/settings/splash_section/save', [SettingController::class, 'splash_section_save'])->name('settings.splash_section.save');
    Route::get('/settings/faq_settings/edit', [SettingController::class, 'faq_settings_edit'])->name('settings.faq_settings.edit');
    Route::post('/settings/faq_settings/save', [SettingController::class, 'faq_settings_save'])->name('settings.faq_settings.save');
    Route::get('/settings/quick_links/edit', [SettingController::class, 'quick_links_edit'])->name('settings.quick_links.edit');
    Route::post('/settings/quick_links/save', [SettingController::class, 'quick_links_save'])->name('settings.quick_links.save');
    Route::get('/settings/need_assistance/edit', [SettingController::class, 'need_assistance_edit'])->name('settings.need_assistance.edit');
    Route::post('/settings/need_assistance/save', [SettingController::class, 'need_assistance_save'])->name('settings.need_assistance.save');
    Route::get('/settings/need_help_signing_in/edit', [SettingController::class, 'need_help_signing_in_edit'])->name('settings.need_help_signing_in.edit');
    Route::post('/settings/need_help_signing_in/save', [SettingController::class, 'need_help_signing_in_save'])->name('settings.need_help_signing_in.save');
    Route::post('/settings/contact_support_email/save', [SettingController::class, 'contact_support_email_save'])->name('settings.contact_support_email.save');
    Route::put('/settings/msha_form_settings_update', [SettingController::class, 'msha_form_settings_update'])->name('settings.msha_form_settings.update');
    Route::post('/settings/msha_form_settings_delete_image', [SettingController::class, 'msha_form_settings_delete_image'])->name('settings.msha_form_settings.delete_image');

    Route::get('/settings/request_training_settings', [SettingController::class, 'request_training_settings'])->name('settings.request_training_setting');
    Route::PUT('/settings/request_training_settings_update', [SettingController::class, 'request_training_settings_update'])->name('settings.request_training_setting.update');
    Route::post('/settings/request_training_delete_image', [SettingController::class, 'request_training_settings_delete_image'])->name('settings.request_training_setting.delete_image');

    Route::get('/settings/registration', [SettingController::class, 'registration'])->name('settings.registration');
    Route::get('/settings/portal-notification', [SettingController::class, 'portal_notification'])->name('settings.portal_notification');
    Route::post('/settings/portal-notification-update', [SettingController::class, 'portal_notification_update'])->name('settings.portal_notification.update');

    Route::get('/settings/notice', [SettingController::class, 'notice'])->name('settings.notice');
    Route::put('/settings/notice-update', [SettingController::class, 'notice_update'])->name('settings.notice-update');
    /* Maintenence Mode */
    Route::get('/maintenance', [SettingController::class, 'maintenance'])->name('settings.maintenance');
    Route::post('/maintenance-update', [SettingController::class, 'maintenance_update'])->name('settings.maintenance.update');

    /* Training notification setting */
    Route::get('class_schedule/notification', [SettingController::class, 'training_notification_index'])->name('settings.training_notification_index');
    Route::get('/class_schedule/edit_notification/{id}', [SettingController::class, 'edit_notification'])->name('training.edit.notification');
    Route::post('/class_schedule/notification-update', [SettingController::class, 'training_notification_update'])->name('settings.training_notification.update');
    /* End */

    /* Resources tab notification setting */
    Route::get('resources/notification', [SettingController::class, 'notification_index'])->name('settings.notification_index');
    Route::get('/resources/edit_notification/{id}', [SettingController::class, 'edit_notification'])->name('resources.edit.notification');
    /* End */

    // Learner Notification
    Route::get('/settings/edit_notification/{id}', [SettingController::class, 'edit_notification'])->name('settings.edit.notification');
    Route::get('/settings/change_status', [SettingController::class, 'change_status'])->name('settings.edit.change_status');
    Route::get('/settings/show_notification', [SettingController::class, 'show_notification'])->name('settings.show.notification');
    Route::post('/settings/update_notification/{id}', [SettingController::class, 'update_notification'])->name('settings.update.notification');
    Route::post('/settings/learner_notification/{id}', [SettingController::class, 'notification_preview'])->name('setting.learner_notification.preview');

    // Email Settings
    Route::get('/settings/email_settings', [SettingController::class, 'email_settings'])->name('settings.edit.email_cred');
    Route::post('/settings/update_email_settings/{id}', [SettingController::class, 'update_email_settings'])->name('settings.update.email_cred');
    Route::get('/settings/show_email_settings/{id}', [SettingController::class, 'show_email_settings'])->name('settings.show.email_cred');

    // Form Demo
    Route::get('/form-demo', [ProfileController::class, 'demo']);

    // Registration Fields
    Route::get('/settings/edit_registration_fields', [SettingController::class, 'edit_registration'])->name('settings.edit.registration');

    // Training Location or Room Management
    Route::post('rooms/is-deletable/{id}', [TrainingLocationController::class, 'isDeletable'])->name('rooms.isdeletable');
    Route::post('rooms/deactive/{id}', [TrainingLocationController::class, 'deactive'])->name('rooms.deactive');

    Route::middleware(['role:admin,super_admin,manager,scheduling_admin,scheduling_manager'])->group(function () {
        //department
        Route::post('department/is-deletable/{id}', [DepartmentController::class, 'isDeletable'])->name('department.isdeletable');
        Route::post('department/deactive/{id}', [DepartmentController::class, 'deactive'])->name('department.deactive');

        //company
        Route::post('company/is-deletable/{id}', [CompanyController::class, 'isDeletable'])->name('company.isdeletable');
        Route::post('company/deactive/{id}', [CompanyController::class, 'deactive'])->name('company.deactive');
        Route::post('company/verify/{id}', [CompanyController::class, 'verify'])->name('company.verify');
        Route::post('company/unverify/{id}', [CompanyController::class, 'unverify'])->name('company.unverify');
        Route::post('company/import', [CompanyController::class, 'import'])->name('company.import');
    });

    // class template
    Route::post('class_template/check-slug', [ScheduleTemplateController::class, 'checkSlug'])->name('scheduletemplate.check_slug');
    Route::post('class_template/is-deletable/{id}', [ScheduleTemplateController::class, 'isDeletable'])->name('scheduletemplate.isdeletable');
    Route::post('class_template/deactive/{id}', [ScheduleTemplateController::class, 'deactive'])->name('scheduletemplate.deactive');
    // training type
    Route::post('training_type/is-deletable/{id}', [TrainingTypeController::class, 'isDeletable'])->name('training_type.isdeletable');
    Route::post('training_type/deactive/{id}', [TrainingTypeController::class, 'deactive'])->name('training_type.deactive');
    Route::post('msha_training_type/is-deletable/{id}', [MshaTrainingTypeController::class, 'isDeletable'])->name('msha_training_type.isdeletable');
    Route::post('msha_training_type/deactive/{id}', [MshaTrainingTypeController::class, 'deactive'])->name('msha_training_type.deactive');
    Route::get('msha_training_type/{id}/msha-checklist-fields', [MshaTrainingTypeController::class, 'mshaChecklistFields'])->name('msha_training_type.msha_checklist_fields');
    Route::post('msha_training_type/{id}/msha-checklist-fields', [MshaTrainingTypeController::class, 'saveMshaChecklistFields'])->name('msha_training_type.save_msha_checklist_fields');
    Route::post('msha_training_type/{id}/msha-checklist-field', [MshaTrainingTypeController::class, 'storeMshaChecklistField'])->name('msha_training_type.store_msha_checklist_field');

    //MSHA checkboxes
    Route::post('msha_checkbox_field/is-deletable/{id}', [MSHACheckboxFieldController::class, 'isDeletable'])->name('msha_checkbox_field.isdeletable');
    Route::post('msha_checkbox_field/deactive/{id}', [MSHACheckboxFieldController::class, 'deactive'])->name('msha_checkbox_field.deactive');

    // Categories
    Route::post('category/is-deletable/{id}', [CategoriesController::class, 'isDeletable'])->name('category.isdeletable');
    Route::post('category/deactive/{id}', [CategoriesController::class, 'deactive'])->name('category.deactive');
    Route::post('/search-category', [CategoriesController::class, 'searchCategories'])->name('categories.search');

    Route::get('/companies/fetch', [LearnerController::class, 'fetchCompanies'])->name('companies.fetch');
    Route::post('/bulk-import', [LearnerController::class, 'bulk_import'])->name('bulk.import');
    Route::post('learner/is-deletable/{id}', [LearnerController::class, 'isDeletable'])->name('learner.isdeletable');
    Route::post('learner/deactive/{id}', [LearnerController::class, 'deactive'])->name('learner.deactive');
    Route::post('learners/bulk-status', [LearnerController::class, 'bulkUpdateStatus'])->name('learners.bulk-status');
    Route::post('learners/bulk-delete', [LearnerController::class, 'bulkDelete'])->name('learners.bulk-delete');
    Route::post('/learner/delete-image', [LearnerController::class, 'deleteImage'])->name('learner.deleteimage');
    Route::resource('enroll', EnrollController::class);
    Route::post('/learner/store_via_group', [EnrollController::class, 'store_via_group'])->name('learner.store_via_group');
    Route::post('/search-learner', [LearnerController::class, 'searchLearners'])->name('learner.search');
    Route::post('/send-learner-credential/{id}', [LearnerController::class, 'sendCredential'])->name('learners.send-credentials');
    Route::post('learners/{id}/move-to-admin', [LearnerController::class, 'moveToAdmin'])->name('learners.move-to-admin');
    Route::get('learners/verify/{id}', [LearnerController::class, 'verify'])->name('learners.verify');
    Route::get('/get-rooms/{id}', [LearnerController::class, 'get_rooms'])->name('get.rooms');


    Route::resource('pages', PagesController::class);
    Route::post('/check-slug', [PagesController::class, 'checkSlug'])->name('check-slug');
    Route::resource('roles', RoleController::class);

    // Notification
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notification.index');
    Route::post('/notification/delete/{id}', [NotificationController::class, 'notificationdelete'])->name('notification.delete');
    Route::post('/notifcation/delete-all', [NotificationController::class, 'notificationdeleteall'])->name('notification.deleteall');

    // Remove user course progress
    Route::get('/delete-user-progress/{user_id}/{course_id?}', [LearnerController::class, 'delete_user_progress']);

    // Impersonate Login as Learner
    Route::get('/login-as-learner/{user}', [ImpersonateController::class, 'loginAsLearner'])->name('login.as.learner');
    // Impersonate Login as User
    Route::get('/login-as-user/{user}', [ImpersonateController::class, 'loginAsUser'])->name('login.as.user');

    // Role Toggle
    Route::get('/toggle-learner-mode', [RoleToggleController::class, 'toggleLearnerMode'])->middleware('auth')->name('role.toggle');
});

Route::get('/pages/{slug}', [PagesController::class, 'show'])->name('pages.slug');

Route::middleware(['auth', 'verified', 'role:learner,super_admin,admin,manager'])->group(function () {

    // dashboard route
    Route::get('/learner', [HomeController::class, 'learner_index'])->name('learner.dashboard');

    // learn or read course route
    Route::get('/course/learn/{course}', [ScormController::class, 'learn'])->name('course.learn');

    Route::get('/course/enrollself/{course}/{category_id?}', [ScormController::class, 'enrollself'])->name('course.enrollself');
    // learn or read learning path
    Route::get('/learning-path/{learning_path}/learn', [ScormController::class, 'learning_path'])->name('learning-path.learn');

    // track user progress routes
    Route::post('/track-scorm', [SCORMTrackController::class, 'trackScorm'])->name('scorm.track');
    Route::post('/course/{course}/complete', [SCORMTrackController::class, 'completeCourse'])->name('course.complete');
    Route::post('/course/upgrade/{course}', [CourseController::class, 'upgradeCourse'])->name('course.upgrade');

    // profile
    Route::resource('profile', ProfileController::class);
    Route::post('/profile/delete-image', [ProfileController::class, 'deleteImage'])->name('profile.deleteimage');

    // my learning
    Route::get('/mylearning/{with_learning_path?}', [HomeController::class, 'mylearning'])->name('mylearning');
    // my learning courses
    Route::get('/mylearningcourses/{with_learning_path?}', [HomeController::class, 'mylearningcourses'])->name('mylearningcourses');
    // favorites
    Route::post('/toggle-favorite', [HomeController::class, 'toggleFavorite'])->name('toggle.favorite');
    Route::get('/load-favorites', [HomeController::class, 'loadFavorites'])->name('load.favorites');
    Route::get('/type-load-favorites', [HomeController::class, 'typeloadFavorites'])->name('type.load.favorites');
    // courses for learner
    Route::get('/learner/courses', [HomeController::class, 'courses'])->name('learner.course.index');
    Route::get('/learner/activity/{user}', [LearnerController::class, 'learner_activity'])->name('learner.activity');
    Route::get('/learner/training_report/{id}', [LearnerController::class, 'learner_training_report'])->name('learner.training_report');

    /**** Learner certificates ****/
    Route::get('/learner/certificates/task_training/{id}', [LearnerController::class, 'learner_certificates'])->name('learner.certificates');

    Route::get('/learner/certificates/learning_certificate/{id}', [LearnerController::class, 'learning_certificate'])->name('learner.learning_certificate');
    Route::get('/learner/certificates/archived/{id}', [LearnerController::class, 'archived_certificates'])->name('learner.archived_certificates');
    // Route::get('/learner/all_certificates/{id}', [LearnerController::class, 'all_certificates'])->name('learner.all_certificates');

    /**** END ****/

    Route::get('/learner/documents/{id}', [LearnerController::class, 'learner_view_documents'])->name('learner.documents');
    // learning paths for learner
    Route::get('/learner/learning_path', [HomeController::class, 'learning_path'])->name('learner.learning_path.index');

    // Document
    Route::any('documents/index/{type?}', [DocumentController::class, 'index'])->name('document.index');
    Route::resource('document', DocumentController::class)->except(['index']);

    Route::post('/document/{id}/comment', [DocumentCommentController::class, 'store'])->name('document.comment.store');

    // Trainer Schedule
    Route::resource('training_scheduler', TrainingSchedulerController::class);

    // Notification
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notification.index');
    Route::post('/notification/delete/{id}', [NotificationController::class, 'notificationdelete'])->name('notification.delete');
    Route::post('/notifcation/delete-all', [NotificationController::class, 'notificationdeleteall'])->name('notification.deleteall');

    // For HTML Purpose
    Route::get('/learner_dashboard', [TrainingSchedulerController::class, 'trainingdashboard']);
    Route::get('/learner_training_calendar', [HomeController::class, 'trainingcalendar']);
    Route::get('/view_training_page', [HomeController::class, 'trainingpage'])->name('view-training');

    // For class schedule
    Route::post('/class_schedule_recurrence_preview', [TrainingSchedulerController::class, 'recurrencePreview'])->name('class_schedule.recurrence_preview');
    Route::resource('class_schedule', TrainingSchedulerController::class);
        Route::get('/class_schedule_demo', [TrainingSchedulerController::class, 'class_schedule_demo'])->name('class_schedule.class_schedule_demo');

    Route::get('/training_schedules', [TrainingSchedulerController::class, 'trainingSchedules'])->name('class_schedule.training_schedules');
    Route::get('/get_training_participants/{id}', [TrainingSchedulerController::class, 'getTrainingParticipants'])->name('training.get_participants');
    Route::get('/get_training_waiting_list/{id}', [TrainingSchedulerController::class, 'getWaitingListLearners'])->name('training.get_waiting_list');
    Route::post('/training_waiting_list/{id}/reorder', [TrainingSchedulerController::class, 'reorderWaitingList'])->name('training.waiting_list.reorder');
    Route::post('/store_training_participants/{id}', [TrainingSchedulerController::class, 'storeTrainingParticipants'])->name('training.store_participants');
    Route::post('/add_learner_and_enroll', [TrainingSchedulerController::class, 'learnerAddandEnroll'])->name('training.learner_add_enroll');
    //for report training
    Route::get('training_report_learners', [TrainingReportController::class, 'learners'])->name('training_report.learners');
    Route::get('/training_report_export', [TrainingReportController::class, 'export_all_training'])->name('training_report.export');
    Route::get('training_report_learner/{id}/details', [TrainingReportController::class, 'learner_detail_report'])->name('training_report_learner.show');
    Route::get('/single_training_export/{id}', [TrainingReportController::class, 'single_training_export'])->name('training_report.single_training_export');
    Route::get('/single_learner_export/{id}', [TrainingReportController::class, 'single_learner_export'])->name('training_report.single_learner_export');
    //For capacity update
    Route::post('/update_capacity/{id}', [TrainingSchedulerController::class, 'update_capacity'])->name('training.update_capacity');


    // For Support
    Route::get('/support', [SupportController::class, 'index'])->name('support.index');
    Route::post('/support/send-email', [SupportController::class, 'SendSupportEmail'])->name('support.send.email');

    // for Request Training
    Route::get('/request_training', [RequestTrainingController::class, 'index'])->name('request_training.index');
    Route::post('/request_training/send-email', [RequestTrainingController::class, 'SendRequestTrainingEmail'])->name('request_training.send.email');

    /* MSHA 5000-23 forms */
    // Route::prefix('learner')->name('resources.')->group(function () {

    Route::get('learner/msha_form', [MSHAFormsController::class, 'index'])->name('msha_form.index');
    Route::get('learner/msha_form/create', [MSHAFormsController::class, 'create'])->name('msha_form.create');
    Route::post('learner/msha_form/store', [MSHAFormsController::class, 'store'])->name('msha_form.store');
    Route::get('learner/msha_form/show', [MSHAFormsController::class, 'show'])->name('msha_form.show');
    Route::post('learner/msha_form/destroy', [MSHAFormsController::class, 'destroy'])->name('msha_form.destroy');


    Route::get('/msha-form-pdf', [MSHAFormsController::class, 'pdf_show'])->name('msha_form.pdf');
    Route::get('/msha-form-pdf-download', [MSHAFormsController::class, 'pdf_download'])->name('msha_form.download');


    //***********  blank MSHA form pdf download ***********/
    Route::get('/msha-form-blank-pdf-download', [MSHAFormsController::class, 'blank_form_pdf_download'])->name('msha_form.blank_pdf_download');
    //***********  blank MSHA form new task pdf download ***********/
    Route::get('/msha-form-blank-new-task-pdf-download', [MSHAFormsController::class, 'blank_new_task_pdf_download'])->name('msha_form.blank_new_task_pdf_download');
    //***********  blank MSHA form partial pdf download ***********/
    Route::get('/msha-form-blank-partial-pdf-download', [MSHAFormsController::class, 'blank_partial_pdf_download'])->name('msha_form.blank_partial_pdf_download');
    //************** END **************/


    Route::get('/msha-generate-pdf/{id}', [MSHAFormsController::class, 'generate_pdf'])->name('msha_form.generate_pdf');
    // });

    // For Categories
    Route::get('/learner/categories', [CategoryController::class, 'index'])->name('learner.categories.index');
    Route::get('/learner/category/{id}', [CategoryController::class, 'show'])->name('learner.categories.show');
    Route::get('/learner/cpd_categories', [CpdCategoryController::class, 'index'])->name('learner.cpd_categories.index');
    Route::get('/learner/cpd_categories/{id}', [CpdCategoryController::class, 'show'])->name('learner.cpd_categories.show');
    Route::get('/learner/janitorial_categories', [JanitorialCategoryController::class, 'index'])->name('learner.janitorial_categories.index');
    Route::get('/learner/janitorial_categories/{id}', [JanitorialCategoryController::class, 'show'])->name('learner.janitorial_categories.show');

    // Route::get('/learner/allcourses', [CategoryController::class, 'allcourse'])->name('learner.categories.allcourses');

    //For Support
    Route::get('/courseapi', [CourseApiController::class, 'index'])->name('courseapi.index');
    Route::get('/courseapi/view/{courseId}', [CourseApiController::class, 'viewImportedLearners'])->name('courseapi.view');
    Route::get('/courseapi/ajax', [CourseApiController::class, 'courseApiAjax'])->name('courseapi.ajax');
    Route::get('/courseapi/ajaxlearner', [CourseApiController::class, 'courseApiAjaxLearner'])->name('courseapi.ajaxlearner');
    Route::post('/courseapi/importallactivities', [CourseApiController::class, 'importAllActivities'])->name('courseapi.importallactivities');
    Route::post('/courseapi/importleaners', [CourseApiController::class, 'importLeaners'])->name('courseapi.importleaners');
    Route::post('/courseapi/importleanersfromapi', [CourseApiController::class, 'importLeanersFromApi'])->name('courseapi.importleanersfromapi');
});


Route::middleware(['auth', 'verified', 'role:super_admin,admin'])->group(function () {
    /* Start:: Resources Module Routes */
    Route::prefix('resources')->name('resources.')->group(function () {
        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [ResourceCategoriesController::class, 'index'])->name('index');
            Route::post('store', [ResourceCategoriesController::class, 'store'])->name('store');
            Route::put('update/{id}', [ResourceCategoriesController::class, 'update'])->name('update');
            Route::post('destroy/{id}', [ResourceCategoriesController::class, 'destroy'])->name('destroy');
            Route::post('is-deletable/{id}', [ResourceCategoriesController::class, 'isDeletable'])->name('isdeletable');
            Route::post('deactive/{id}', [ResourceCategoriesController::class, 'deactive'])->name('deactive');
        });
        Route::prefix('documents')->name('documents.')->group(function () {
            Route::get('/', [ResourceDocumentsController::class, 'index'])->name('index');
            Route::post('store', [ResourceDocumentsController::class, 'store'])->name('store');
            Route::get('edit/{id}', [ResourceDocumentsController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [ResourceDocumentsController::class, 'update'])->name('update');
            Route::get('idDeletable/{id}', [ResourceDocumentsController::class, 'idDeletable'])->name('idDeletable');
            Route::post('deactive/{id}', [ResourceDocumentsController::class, 'deactive'])->name('deactive');
            Route::delete('destroy/{id}', [ResourceDocumentsController::class, 'destroy'])->name('destroy');
            Route::post('publish/{id}', [ResourceDocumentsController::class, 'publish'])->name('publish');
            Route::get('/view/{id}', [ResourceDocumentsController::class, 'view'])->name('view');
            Route::get('/user/view/{id}', [ResourceDocumentsController::class, 'user_view'])->name('user_view');
            // Route::get('view/{resource_document_id}', [ResourceDocumentsController::class, 'learner_documents_view'])->name('view');
        });
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ResourceReportsController::class, 'index'])->name('index');
        });
    });

    Route::get('coworker-nominations', [CoworkerNominationController::class, 'index'])->name('coworker-nominations.index');
    Route::get('coworker-nominations/{id}/edit', [CoworkerNominationController::class, 'edit'])->name('coworker-nominations.edit');
    Route::put('coworker-nominations/{id}', [CoworkerNominationController::class, 'update'])->name('coworker-nominations.update');
    Route::get('coworker-nominations/{id}/pdf', [CoworkerNominationController::class, 'generatePdf'])->name('coworker-nominations.pdf');

    /* Start:: Graphs Module Routes */
    Route::prefix('graphs')->name('graphs.')->group(function () {
        Route::any('learner-progress', [GraphsController::class, 'index'])->name('learner-progress.index');
        Route::post('learner-progress/export', [GraphsController::class, 'exportPdf'])->name('learner-progress.export');
    });
    /* End:: Graphs Module Routes */
});

Route::get('import_companies', [HomeController::class, 'import_companies'])->name('import_companies');

/* Start:: Resources Module Learner Routes */
Route::middleware(['auth', 'verified', 'role:learner'])->prefix('learner')->name('learner.')->group(function () {
    Route::prefix('resources')->name('resources.')->group(function () {
        Route::prefix('documents')->name('documents.')->group(function () {
            Route::get('/', [ResourceDocumentLearerController::class, 'learner_documents'])->name('index');
            Route::get('view/{resource_document_id}', [ResourceDocumentLearerController::class, 'learner_documents_view'])->name('view');
            Route::post('acknowledge', [ResourceDocumentLearerController::class, 'learner_document_acknowledge'])->name('acknowledge');
        });
    });
});
/* End:: Resources Module Routes */

Route::get('/download-certificate/{id}', [CertificateController::class, 'download'])
    ->name('certificate.download');

Route::get('/certificate/download/{id}', [CertificateController::class, 'downloadCertificate'])->name('certi.download');
Route::post('regenerateCertificateandMail/{id}/{type}', [CertificateController::class, 'regenerateCertiandMail'])->name('certificate.regenerateCertiandMail');

Route::get('singlepdf/{id}/{type?}', [CertificateController::class, 'singlepdf'])->name('certificate.regeneratesinglePDF');
Route::get('singlepdf_view/{id}/{type?}', [CertificateController::class, 'singlepdf_view_purpose'])->name('certificate.regeneratesingle_PDF');

Route::get('/clear-cache', function () {
    try {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');

        return redirect()->back()->with('success', 'Cache Cleared Successfully');
    } catch (\Exception $e) {
        Log::error('Error clearing cache: ' . $e->getMessage());
        return 'Error clearing cache: ' . $e->getMessage();
    }
})->name('clear.cache');
Route::get('complete_course_script/{user_id}/{course_id}/{session_id?}', [ScriptController::class, 'completeCourseScript'])->name('certificate.complete_course_script');


include 'logical.php';

Route::get('/test-queue-email', function () {
    // 👇 Replace with your actual email address
    // Dispatch job to queue
    dispatch(new TestEmailJob);

    return ' Test email has been queued successfully!';
});

Route::get('certificate_script', [CertificateController::class, 'certificate_script'])->name('certificate_script');
Route::get('regeneratepdf', [CertificateController::class, 'regeneratePDF'])->name('certificate.regenerate');

// Route::get('/make-command', function () {
//     Artisan::call('make:command RenameCertificates');
//     return "Command created";
// });

/*******************************Training module********************************/

// Route::middleware(['auth', 'verified', 'role:admin,super_admin,manager'])->group(function () {

//     //Training Location or Room Management

// });

/* --- For learner --- */
Route::middleware(['auth', 'verified', 'role:learner,super_admin,admin,manager'])->group(function () {

    Route::get('/my_class_schedule', [TrainingSchedulerController::class, 'my_class_schedule'])->name('my.class.schedule');
    Route::post('/class_schedule/{id}/accept', [TrainingSchedulerController::class, 'status_accept'])->name('class_schedule.accept');

    Route::post('/class_schedule/{id}/decline', [TrainingSchedulerController::class, 'status_decline'])->name('class_schedule.decline');
    Route::get('/attendance/uploaded_files/{learnerId}', [TrainingSchedulerController::class, 'getScheduleLearner'])->name('attendance.uploaded_files');
    Route::delete('training-schedule/file/{id}', [TrainingSchedulerController::class, 'deleteFile'])->name('class_schedule.file.delete');

    Route::get('/schedule/learners', [TrainingSchedulerController::class, 'loadLearners'])->name('schedule.learners.get');


    Route::get('/pdf/html-demo', [TrainingSchedulerController::class, 'load_Learners_pdf'])->name('schedule.learners.pdf');
    Route::get('/class_attendee_list/{id}', [TrainingSchedulerController::class, 'class_attendee_list_pdf'])->name('class_attendee_list');


    /* Signature Bulk Upload */
    Route::post('/class_schedule/sign_upload', [TrainingSchedulerController::class, 'sign_bulk_upload'])->name('training.sign_bulk_upload');
    Route::post('/class_schedule/store_default_instructor_sign', [TrainingSchedulerController::class, 'store_default_instructor_sign'])->name('training.store_default_instructor_sign');

    Route::post('training/is-deletable/{id}', [TrainingSchedulerController::class, 'isDeletable'])->name('training.isdeletable');
    Route::post('training/is-editable/{id}', [TrainingSchedulerController::class, 'isEditable'])->name('training.iseditable');
    Route::post('training/cancel/{id}', [TrainingSchedulerController::class, 'cancel'])->name('training.cancel');
    Route::get('training/series-action-preview/{id}', [TrainingSchedulerController::class, 'seriesActionPreview'])->name('training.series_action_preview');
    Route::post('training/cancel-series/{id}', [TrainingSchedulerController::class, 'cancelSeries'])->name('training.cancel_series');
    Route::post('training/delete-series/{id}', [TrainingSchedulerController::class, 'deleteSeries'])->name('training.delete_series');

    Route::get('/class_schedule/{id}/recurring-details', [TrainingSchedulerController::class, 'recurringDetails'])->name('class_schedule.recurring_details');
    Route::get('/class_schedule_export', [TrainingSchedulerController::class, 'exportTrainingLearners'])->name('class_schedule.export');
    Route::post('/class_schedule_reminder', [TrainingSchedulerController::class, 'sendTrainingReminder'])->name('class_schedule.send_reminder');
    Route::post('/training/attendance/update', [TrainingSchedulerController::class, 'attendance_and_files_update'])->name('attendance.update');
    Route::post('/training/attendance/mark-all-present/{scheduleId}', [TrainingSchedulerController::class, 'markAllPresent'])->name('attendance.mark_all_present');
    // Route::post('/training/files/update', [TrainingSchedulerController::class, 'files_update'])->name('files.update');
    Route::post('/training/confirmation/{recordId}', [TrainingSchedulerController::class, 'updateLearnerStatus'])->name('confirmation.update');
    Route::get('/training/email-confirmation/{token}', [TrainingSchedulerController::class, 'updateLearnerStatusFromEmail'])->name('confirmation.email')->middleware('auth');
    Route::post('/trainings/{id}/update-status/{status}', [TrainingSchedulerController::class, 'updateTrainingSchedule'])
        ->name('trainings.update.status');
    Route::get('/trainings/{id}/completion-status', [TrainingSchedulerController::class, 'completionStatus'])->name('trainings.completion_status');
    Route::post('/training/{id}/update-instructors', [TrainingSchedulerController::class, 'updateInstructors'])
        ->name('training.update_instructors');

    Route::post('/trainings/{id}/revert', [TrainingSchedulerController::class, 'revertTrainingSchedule'])
        ->name('training.revert');
    Route::get('/trainings/{id}/last-schedule-learners', [TrainingSchedulerController::class, 'getLastScheduleLearners'])
        ->name('trainings.last_schedule_learners');
    Route::get('/trainings/{id}/manual-certificate-disputes', [TrainingSchedulerController::class, 'getManualCertificateDisputes'])
        ->name('trainings.manual_certificate_disputes');
    Route::post('/trainings/{id}/generate-asarco-certificate', [TrainingSchedulerController::class, 'generateAsarcoCertificate'])
        ->name('trainings.generate_asarco_certificate');
    Route::post('/trainings/{id}/regenerate-asarco-certificate', [TrainingSchedulerController::class, 'regenerateAsarcoCertificate'])
        ->name('trainings.regenerate_asarco_certificate');



    //controlled document 
    Route::get('/controlled-documents', [LearnerControlledDocumentController::class, 'index'])->name('controlled-documents.index');
    Route::get('/controlled-documents/files/{file}', [LearnerControlledDocumentController::class, 'openFile'])->whereNumber('file')->name('controlled-documents.files.open');

});

Route::get('/training/calendar/download/{scheduleId}', [TrainingSchedulerController::class, 'downloadIcs'])
    ->name('calendar.download');

/******************************End *Training module******************************** */
//     Artisan::call('make:command RenameCertificates');
//     return "Command created";
// });

Route::get('/maintenance/enable', function () {
    $secret = 'superadmin';

    // App::maintenanceMode()->activate([
    //     'secret' => $secret,

    //     'template' => view('errors.custom_maintenance')->render(),
    // ]);

    return "Maintenance Mode Enabled. <br> Click to bypass: <a href='" . url($secret) . "'>" . url($secret) . '</a>';
});

Route::get('/maintenance/disable', function () {
    // App::maintenanceMode()->deactivate();

    return 'Maintenance mode disabled!';
});

// Impersonate Exit
Route::middleware('auth')->get('/exit-impersonation', [ImpersonateController::class, 'exit'])->name('impersonate.exit');

Route::middleware(['web', 'auth', 'role:super_admin|admin'])
    ->prefix('jobs')
    ->name('queue-monitor::')
    ->group(function () {

        Route::get('/', ShowQueueMonitorController::class)->name('index');

        Route::patch('monitors/retry/{monitor}', [RetryMonitorController::class, 'retry'])
            ->name('retry');

        Route::delete('monitors/{monitor}', [DeleteMonitorController::class, 'destroy'])
            ->name('destroy');

        Route::delete('purge', [PurgeMonitorsController::class, 'purge'])
            ->name('purge');
    });

Route::middleware(['auth', 'verified', 'role:super_admin,admin'])->group(function () {
    Route::get('/admin/worker', [WorkerController::class, 'index'])->name('admin.worker.index');
    Route::post('/admin/worker/restart', [WorkerController::class, 'restart'])->name('admin.worker.restart');
});

Route::middleware(['auth', 'verified', 'role:admin,super_admin,manager'])->group(function () {
    Route::get('/admin/email-logs', [EmailLogController::class, 'index'])->name('admin.email-logs.index');
    Route::post('/admin/email-logs/delete-all', [EmailLogController::class, 'destroyAll'])->name('admin.email-logs.destroy-all');
    Route::post('/admin/email-logs/{id}/delete', [EmailLogController::class, 'destroy'])->name('admin.email-logs.destroy');

    Route::get('/admin/document/create', [ControlledDocumentController::class, 'create'])->name('admin.document.create');
    Route::post('/admin/document/store', [ControlledDocumentController::class, 'store'])->name('admin.document.store');
    Route::get('/admin/document/dashboard', [ControlledDocumentController::class, 'index'])->name('admin.document.dashboard');

    Route::get('/admin/document/categories', [ControlledDocumentCategoryController::class, 'index'])->name('admin.document.categories.index');
    Route::post('/admin/document/categories', [ControlledDocumentCategoryController::class, 'store'])->name('admin.document.categories.store');
    Route::get('/admin/document/categories/{id}/edit', [ControlledDocumentCategoryController::class, 'edit'])->whereNumber('id')->name('admin.document.categories.edit');
    Route::post('/admin/document/categories/{id}/delete', [ControlledDocumentCategoryController::class, 'destroy'])->whereNumber('id')->name('admin.document.categories.destroy');
    Route::post('/admin/document/categories/{id}', [ControlledDocumentCategoryController::class, 'update'])->whereNumber('id')->name('admin.document.categories.update');

    Route::get('/admin/document/workflow', [ControlledDocumentController::class, 'workflow'])->name('admin.document.workflow');
    Route::get('/admin/document/signature-matrices', [ControlledDocumentController::class, 'signatureMatrices'])->name('admin.document.signature-matrices');

    Route::post('/admin/document/{id}/delete', [ControlledDocumentController::class, 'destroy'])->whereNumber('id')->name('admin.document.destroy');
    Route::get('/admin/document/{id}/history', [ControlledDocumentController::class, 'history'])->whereNumber('id')->name('admin.document.history');
    Route::get('/admin/document/{id}/versions', [ControlledDocumentController::class, 'versions'])->whereNumber('id')->name('admin.document.versions');
    Route::post('/admin/document/{id}/versions', [ControlledDocumentController::class, 'storeVersion'])->whereNumber('id')->name('admin.document.versions.store');
    Route::get('/admin/document/{id}', [ControlledDocumentController::class, 'show'])->whereNumber('id')->name('admin.document.show');
    Route::post('/admin/document/{id}/review', [ControlledDocumentController::class, 'review'])->whereNumber('id')->name('admin.document.review');
    Route::get('/admin/document/{id}/comments', [ControlledDocumentController::class, 'comments'])->whereNumber('id')->name('admin.document.comments.index');
    Route::post('/admin/document/{id}/comments', [ControlledDocumentController::class, 'storeComment'])->whereNumber('id')->name('admin.document.comments.store');
    Route::post('/admin/document/{id}/submit-review', [ControlledDocumentController::class, 'storeComment'])->whereNumber('id')->name('admin.document.workflow.submit-review');
    Route::post('/admin/document/{id}/review-rework', [ControlledDocumentController::class, 'storeComment'])->whereNumber('id')->name('admin.document.workflow.review-rework');
    Route::post('/admin/document/{id}/send-approval', [ControlledDocumentController::class, 'storeComment'])->whereNumber('id')->name('admin.document.workflow.send-approval');
    Route::post('/admin/document/{id}/approval-rework', [ControlledDocumentController::class, 'storeComment'])->whereNumber('id')->name('admin.document.workflow.approval-rework');
    Route::post('/admin/document/{id}/publish', [ControlledDocumentController::class, 'storeComment'])->whereNumber('id')->name('admin.document.workflow.publish');
    Route::post('/admin/document/{id}/reject', [ControlledDocumentController::class, 'storeComment'])->whereNumber('id')->name('admin.document.workflow.reject');
    Route::post('/admin/document/{id}/archive', [ControlledDocumentController::class, 'storeComment'])->whereNumber('id')->name('admin.document.workflow.archive');
    Route::get('/admin/document/{id}/edit', [ControlledDocumentController::class, 'edit'])->whereNumber('id')->name('admin.document.edit');
    Route::post('/admin/document/{id}', [ControlledDocumentController::class, 'update'])->whereNumber('id')->name('admin.document.update');

    Route::get('/admin/document/{id}/detail', [ControlledDocumentController::class, 'show_detail'])->whereNumber('id')->name('admin.document.show_detail');
   



     Route::get('/admin/onboarding', function () {
        return view('onboarding.index', ['page_title' => 'Employee Onboarding']);
    })->name('admin.onboarding.index');

    Route::get('/admin/onboarding/create', function () {
        return view('onboarding.create', ['page_title' => 'Start employee onboarding']);
    })->name('admin.onboarding.create');


    Route::get('/admin/new-hire', function () {
        return view('onboarding.new-hire');
    })->name('admin.onboarding.new-hire');

    Route::get('/admin/templates', function () {
        return view('onboarding.templates');
    })->name('admin.onboarding.templates');

    Route::get('/admin/hr-review', function () {
        return view('onboarding.hr-review');
    })->name('admin.onboarding.hr-review');

    Route::get('/admin/onboarding-matrix', function () {
        return view('onboarding.onboarding-matrix');
    })->name('admin.onboarding.onboarding-matrix');

});

// General Calendar
Route::get('/{type?}', [GeneralController::class, 'general_data'])->name('general-calendar.view');
// General class
Route::get('/class/{type?}', [GeneralController::class, 'general_class'])->name('general-class.view');

Route::post('/general-enroll/check-enroll', [GeneralController::class, 'checkEnroll'])->name('general-enroll.checkEnroll');
Route::post('/general-enroll/check-payroll', [GeneralController::class, 'checkPayrollAction'])->name('general-enroll.checkPayrollAction');
Route::post('/general-enroll/self-enroll', [GeneralController::class, 'general_self_enroll'])->name('general-enroll.selfEnroll');
Route::post('/general-enroll/check-transfer', [GeneralController::class, 'checkTransfer'])->name('general-enroll.checkTransfer');
Route::post('/general-enroll/transfer', [GeneralController::class, 'general_transfer'])->name('general-enroll.transfer');



Route::get('/courses/import', [CourseController::class, 'showImportForm'])
    ->name('courses.import');
Route::post('/courses/import', [CourseController::class, 'importCourses'])
    ->name('courses.import');

Route::post('/course/leaners/import', [ImportArticulateController::class, 'import_course_learners'])
    ->name('course.learners.import');
Route::post('activities/import', [ImportArticulateController::class, 'import_activities'])
    ->name('activities.import');

Route::get('clear/import', [ImportArticulateController::class, 'clearImportData'])
    ->name('activities.clear');

//http://localhost/lms/asarco_smartlearn_merge/public/auth




Route::any('ms/send-mail', function (MicrosoftMailService $mail) {

    return $mail->sendMail(
        'dharaj.gc@gmail.com',
        'Test Email',
        'Hello from Microsoft Graph API'
    );
});

Route::get('/microsoft/connect', [MicrosoftAuthController::class, 'connect']);
Route::get('/ms/callback', [MicrosoftAuthController::class, 'callback']);


Route::get('send/calendar', function () {
    $schedule = \App\Models\TrainingSchedule::find(71); // Replace with your actual schedule ID
    $schedule->learners()->each(function ($learner) use ($schedule) {
        SendTrainingInvitationEmail::dispatch($learner->id, $schedule->id);
    });
});
