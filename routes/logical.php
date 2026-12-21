<?php

use App\Models\User;
use App\Models\Course;
use App\Models\Document;
use App\Models\LearningPath;
use App\Services\SendGridService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\ScormTrackController;

Route::post('/mention/search/{q?}', function (Illuminate\Http\Request $request) {

    $query = User::query()->select('id', 'name');
    if (in_array(Auth::user()->roles->pluck('name')->first(), ['learner'])) {
        // logged-in learner → get admins
        $query->role('admin');
    } elseif (in_array(Auth::user()->roles->pluck('name')->first(), ['admin'])) {
        // logged-in admin → get learners
        $document = Document::find($request->document_id);
        $share_type = $document->share_type ?? 0;
        if ($share_type === 1) {
            $query->whereIn('id', $document->course->learners->pluck('id'));
        } else if ($share_type === 2) {
            $query->whereIn('id', $document->group->learners->pluck('id'));
        }

        $query->role('learner');
    }
    if ($request->q) {
        $query->where('name', 'like', '%' . $request->q . '%');
    }

    return $query->limit(10)->get();
})->name('mention.search');

Route::get('/go/{hash}', function ($hash) {
    try {
        $course = Course::where('slug', $hash)->first();
        $learning_path = LearningPath::where('slug', $hash)->first();

        if (!($course || $learning_path)) {
            abort(404); // Clean fallback for missing course
        }

        if ($course) {

            $decryptedUrl = route('course.enrollself', [
                'course' => $course->id,
                'ref' => 'shared',
            ]);
        } else if ($learning_path) {

            $decryptedUrl = route('learning-path.learn', [
                'learning_path' => $learning_path->id,
                'ref' => 'shared',
            ]);
        } else {
            abort(404);
        }
        return redirect()->away($decryptedUrl);
    } catch (\Throwable $e) {
        abort(404);
    }
})->name('short.redirect');

Route::get('/download-qr/{qr_string}', function ($qr_string) {
    return downloadQR($qr_string);
})->where('qr_string', '.*')->name('qr.download');


Route::get('/send-email', function (SendGridService $sendGrid) {
    $sendGrid = new SendGridService();
    $response = $sendGrid->sendEmail(
        'parthb.gc@gmail.com',
        'Test Email',
        '<strong>HTML message</strong>'
    );

    return response()->json([
        'status' => method_exists($response, 'statusCode') ? $response->statusCode() : 500,
        'body' => method_exists($response, 'body') ? $response->body() : null,
    ]);
});

// Route::get('/make-job', function () {
//     $exitCode = Artisan::call('make:command AfterDueDateReminderLearningPathReminder');
//     return 'Command executed with exit code: ' . $exitCode;
// });

Route::get('/pdfgenerate/{id}', [ScormTrackController::class, 'generatePDF']);

Route::get('/queue-start', function () {
    $exitCode = Artisan::call('queue:work', [
        '--daemon' => true,
        '--tries' => 3,
    ]);
    return 'Queue worker started with exit code: ' . $exitCode;
});

Route::get('/run-command', function () {
    // Artisan::call('app:due-date-approaching-reminder');
    // Artisan::call('app:after-due-date-reminder');
    // Artisan::call('app:due-date-approaching-learning-path-reminder');
    // Artisan::call('app:after-due-date-reminder-learning-path-reminder');
    // Artisan::call('app:rename-certificates');
    // return 'Command executed';
});


Route::get('/run-due-date-reminder-course', function () {
    Artisan::call('app:due-date-approaching-reminder');
    return 'Command executed';
});

Route::get('/run-after-due-date-reminder-course', function () {
    Artisan::call('app:after-due-date-reminder');
    return 'Command executed';
});

Route::get('/run-due-date-reminder-learning-path', function () {
    Artisan::call('app:due-date-approaching-learning-path-reminder');
    return 'Command executed';
});

Route::get('/run-after-due-date-learning-path', function () {
    Artisan::call('app:after-due-date-reminder-learning-path-reminder');
    return 'Command executed';
});

Route::get('/clean-training', function () {

    DB::statement('SET FOREIGN_KEY_CHECKS=0;');

    DB::table('task_training_certificates')->truncate();
    DB::table('schedule_templates')->truncate();
    DB::table('training_rooms_management')->truncate();
    DB::table('training_schedules')->truncate();
    DB::table('training_schedule_groups')->truncate();
    DB::table('training_schedule_learners')->truncate();
    DB::table('training_types')->truncate();
    DB::table('approved_training_received_tasks')->truncate();
    DB::table('msha_forms')->truncate();
    DB::table('checked_completed_subjects')->truncate();

    DB::statement('SET FOREIGN_KEY_CHECKS=1;');

    return 'Tables cleaned successfully';
});
