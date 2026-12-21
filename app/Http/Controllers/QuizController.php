<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use App\Models\CourseVersion;
use App\Models\CourseEnrollment;

class QuizController extends Controller
{
    public function quiz_report(Request $request, $course_id, $user_id, $version_id = null)
    {
        $data['page_title'] = 'Quiz Report';
        // Get version ID — either from URL or default to latest
        $version_id = $version_id ?? CourseVersion::where('course_id', $course_id)->where('is_latest', true)->value('id');

        if ($version_id == 'all') {
            $version_id = 0;
        }

        $data['attempts'] = QuizAttempt::with(['quiz_answers'])->where('user_id', $user_id)
            ->where('course_id', $course_id)
            ->when($version_id, function ($query, $version_id) {
                return $query->where('course_version_id', $version_id);
            })
            ->get();



        // Summing up all correct and incorrect answers from attempts
        // dd( $attempts_all);
        $final_attempt_count = QuizAttempt::where('user_id', $user_id)
            ->where('course_id', $course_id)
            ->where('is_final_attempt', 1)
            ->first();

        $final_attempts = $final_attempt_count
            ? QuizAttempt::with('quiz_answers')
            ->where('user_id', $user_id)
            ->where('course_id', $course_id)
            ->where('attempt_count', $final_attempt_count->attempt_count)
            ->get()
            : collect();

        $data['totalCorrect'] = $final_attempts->sum(fn($att) => $att->correctAnswers()->count());
        $data['totalIncorrect'] = $final_attempts->sum(fn($att) => $att->incorrectAnswers()->count());
        $data['attempts_all'] = $data['attempts']->pluck('attempt_count')->unique()->toArray();
        $data['learner'] = User::where('id', $user_id)->first();
        $data['course_id'] = $course_id;
        $data['enrollment'] = CourseEnrollment::where('user_id', $user_id)->where('course_id', $course_id)->first();
        $data['final_score'] = $data['enrollment']->quiz_score ?? 0;
        $data['versions'] = CourseVersion::where('course_id', $course_id)->orderByDesc('id')->get();
        $data['version_id'] = $version_id;
        return view('quiz.report', $data);
    }
}
