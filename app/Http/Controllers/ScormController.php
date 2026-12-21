<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Course;
use App\Models\Category;
use App\Models\QuizAttempt;
use Illuminate\Support\Str;
use App\Jobs\GeneralCronJob;
use App\Models\LearningPath;
use App\Models\ScormSession;
use Illuminate\Http\Request;
use App\Models\CourseEnrollment;
use App\Services\SendGridService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use App\Models\LearningPathEnrollment;
use Illuminate\Support\Facades\Storage;

class ScormController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function enrollself(Request $request, Course $course)
    {
        $category_id = $request->query('category_id');
        $isShared = $request->query('ref') === 'shared' || $request->query('self_enroll') == 1;
        if ($isShared && auth()->check() && auth()->user()->hasRole('learner')) {
            $enroll = CourseEnrollment::where('user_id', auth()->id())
                ->where('course_id', $course->id)
                ->first();

            if (!$enroll) {
                $enrollment = CourseEnrollment::create([
                    'user_id' => auth()->id(),
                    'course_id' => $course->id,
                    'created_by' => auth()->id(),
                    'via_self' => 1
                ]);

                // Send email to user when it enrolls from 'shared' link
                if ($request->query('ref') === 'shared') {
                    $emaildata = [
                        'course_name' => $course->title,
                        'learner_name' => auth()->user()->name,
                        'note' => ''
                    ];

                    $to = auth()->user()->email;
                    $subject = str_replace(['[course_name]'], [$course->title], getemailnotification(2)->email_subject);
                    $htmlContent = View::make('emails.training_course', ['data' => $emaildata])->render();
                    $sendGrid = new SendGridService();

                    if (getemailnotification(2)->email_status == 1) {
                        GeneralCronJob::dispatch($to, $subject, $htmlContent);
                    }
                    sendRoleBasedNotification(
                        1,
                        11,
                        [
                            'user_name' => auth()->user()->name,
                            'coursename' => $course->title
                        ],
                        'course.index'
                    );
                } else {
                    if ($category_id != null) {
                        $category = Category::find($category_id);
                        sendRoleBasedNotification(
                            1,
                            12,
                            [
                                'user_name' => auth()->user()->name,
                                'coursename' => $course->title,
                                'category_name' => $category->title
                            ],
                            'course.index'
                        );
                    }
                }

                // Send email to admin on user self-enrollment to course
                if ($enrollment) {
                    if ($category_id != null) {
                        $emailData = [
                            'name' => auth()->user()->name,
                            'course_name'  => $course->title,
                            'category_name' => $category->title
                        ];
                    } else {
                        $emailData = [
                            'name' => auth()->user()->name,
                            'course_name' => $course->title,
                            'category_name' => ''
                        ];
                    }
                    $to = User::role(['admin', 'super_admin'])->active()->pluck('email')->toArray(); //To all admins
                    $subject = str_replace(['[name]', '[course_name]'], [auth()->user()->name, $course->title], getemailnotification(13)->email_subject);
                    $htmlContent = View::make('emails.self_enroll', ['data' => $emailData])->render();
                    $sendGrid = new SendGridService();
                    if (getemailnotification(13)->email_status == 1) {
                        GeneralCronJob::dispatch($to, $subject, $htmlContent);
                    }
                }
            }
        }


        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Enrolled successfully',
                'redirect_url' => route('course.learn', ['course' => $course->id])
            ]);
        }
        return redirect()->route('course.learn', ['course' => $course->id]);
    }
    /**
     * Learner can learn a course if enrolled.
     *
     * @param Request $request
     * @param Course $course
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function learn(Request $request, Course $course)
    {

        $is_learner = CourseEnrollment::where('course_id', $course->id)
        ->where('user_id', auth()->id())->first();
        
        if (!$is_learner && (!(auth()->user()->hasRole('admin') || auth()->user()->hasRole('super_admin')))) {
            return redirect()->route('learner.dashboard')->with('error', 'You are not enrolled in this Course.');
        }

        // dd($is_learner);
        
        if ($is_learner && $is_learner->learning_path_id) {
            $learning_path = LearningPath::where('id', $is_learner->learning_path_id)->first();
            if ($learning_path) {

                // dd($learning_path->next_course_id);
                $course_sequence = $learning_path->learning_paths_courses()->where('course_id', $is_learner->course_id)->first();
                $next_course_sequence = $learning_path->learning_paths_courses()->where('course_id', $learning_path->next_course_id)->first();
                if($course_sequence && $next_course_sequence){
                    if ($course_sequence->pivot->sequence != $next_course_sequence->pivot->sequence) {
                        // User has not completed the first course
                        return redirect()->route('learning-path.learn', $is_learner->learning_path_id)->with('error', 'You must complete the previous course before accessing others.');
                    }
                }
            }
        }

        $suspend_data = '';
        $last_session = ScormSession::where('user_id', auth()->user()->id)
            ->where('course_id', $course->id)->whereNotNull('suspend_data')->orderBy('id', 'DESC')->first();
        if ($last_session && $last_session->suspend_data) {
            $suspend_data = $last_session->suspend_data;
        }
        $data['session_key'] = Str::random(15);
        $sessionKey = $data['session_key'];
        $course_url = str_replace('public/', '', $course->course_url);
        $course_url = asset($course_url);
        $quizAttemptCount = QuizAttempt::where('course_id', $course->id)
            ->where('user_id', auth()->id())
            ->max('attempt_count');
        return view('scorm.learn', compact('course_url', 'sessionKey', 'course', 'suspend_data', 'quizAttemptCount'));
        // return redirect()->away($course_url . "?session_key=" . $data['session_key']);
        // return view('scorm.learn',$data);
    }

    public function learning_path2(Request $request, LearningPath $learning_path)
    {

        $data['page_title'] = $learning_path->title;
        $data['learning_path'] = $learning_path;
        $data['learner'] = auth()->user();
        return view('learner.learning-path2', $data);
    }

    public function learning_path(Request $request, LearningPath $learning_path)
    {
        $data['learning_path'] = LearningPath::where('id', $learning_path->id)
            ->with(['learning_path_courses' => function ($q) {
                $q->whereNull('learning_path_courses.deleted_at') // exclude soft-deleted learning path courses
                    ->whereHas('course', function ($q2) {
                        $q2->whereNull('deleted_at');               // exclude soft-deleted courses
                        $q2->where('publish', 1);                  // based on publish status
                    })
                    ->with('course')->orderBy('learning_path_courses.sequence', 'asc'); // eager-load course
            }])
            ->first();

        $is_learner = LearningPathEnrollment::where('learning_path_id', $learning_path->id)
            ->where('user_id', auth()->id())->first();

        if (!$is_learner && (!(auth()->user()->hasRole('admin') || auth()->user()->hasRole('super_admin')))) {
            return redirect()->route('learner.dashboard')->with('error', 'You are not enrolled in this learning path.');
        }
        $data['page_title'] = $learning_path->title;

        $data['learner'] = auth()->user();

        $isShared = $request->query('ref') === 'shared';
        if ($isShared && auth()->check() && auth()->user()->hasRole('learner')) {

            foreach ($data['learning_path']->courses as $key => $course) {

                $enrollment = CourseEnrollment::firstOrCreate(
                    [
                        'user_id' => $data['learner']->id,
                        'course_id' => $course->id,
                    ],
                    [
                        'learning_path_id' => $learning_path->id,
                        'created_by' => auth()->id(),
                        'via_self' => 1
                    ]
                );
            }
            LearningPathEnrollment::firstOrCreate([
                'user_id' => $data['learner']->id,
                'learning_path_id' => $learning_path->id,

            ], [
                'created_by' => auth()->id(),
                'status' => 1,
                'via_self' => 1,
            ]);
        }

        $data['favorites'] = auth()->user()->favorites()->pluck('course_id')->toArray();



        return view('learner.learning-path', $data);
    }
}
