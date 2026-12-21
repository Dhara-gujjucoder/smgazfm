<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseEnrollment extends Model
{
    use SoftDeletes;
    /***************Status*****************/
    // 1 => not started 
    // 2 => in progress
    // 3 => completed
    /***************Status*****************/

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function course()
    {
        return $this->belongsTo(Course::class)->withTrashed();
    }

    public function scormSessionsWithUserMatch()
    {
        return ScormSession::where('course_id', $this->course_id)
            ->where('user_id', $this->user_id);
    }

    public function completedCourse()
    {
        return $this->hasOne(CourseComplete::class, 'course_id', 'course_id')
            ->where('user_id', $this->user_id);
    }

    public function scorm_sessions()
    {
        return $this->hasMany(ScormSession::class, 'course_enrollment_id', 'id');
    }

    public function last_scorm_session_for_user()
    {
        return $this->hasOne(ScormSession::class, 'course_id', 'course_id')
            ->whereColumn('user_id', 'course_enrollments.user_id') // dynamic comparison
            ->latest('updated_at');
    }
    public function last_scorm_session()
    {
        return $this->hasOne(ScormSession::class, 'course_id', 'course_id')
            ->where(function ($query) {
                $query->where('user_id', $this->user_id);
            })
            ->latest('updated_at');
    }

    public function first_scorm_session()
    {
        return $this->hasOne(ScormSession::class, 'course_id', 'course_id')
            ->where(function ($query) {
                $query->where('user_id', $this->user_id);
            })->orderBy('id', 'asc');
    }


    public function statusBadge()
    {
        return $this->status == 3 ? '<span class="table-sm-btn round-border-btn greenbg">Completed</span>' : ($this->status == 2 ? '<span class="table-sm-btn round-border-btn orangebg">Inprogress</span>' : '<span class="table-sm-btn round-border-btn darkgraybg">Notstarted</span>');
    }

    public function group()
    {
        return $this->belongsTo(Group::class, 'via_group_id');
    }

    public function learner_certificate()
    {
        return $this->hasOne(LearnerCertificate::class, 'course_id', 'course_id')
            ->where(function ($query) {
                $query->where('user_id', $this->user_id);
            });
    }

    public function getQuizAttribute()
    {
        if ($this->quiz_score > 0 && $this->status == 3) {
            $colorClass = $this->quiz_score >= $this->passing_score ? 'green-text' : 'red-text';
            $version_id = QuizAttempt::where('course_id', $this->course_id)
                ->where('user_id', $this->user_id)
                    ->where('is_final_attempt', 1)->first()?->course_version_id;
            return '<div class="' . $colorClass . '">
                        <a href="' . route('quiz.index', [
                'course_id'  => $this->course_id,
                'user_id'    => $this->user_id,
                'version_id' => $version_id,
            ]) . '" class="text-link-unline">'
                . $this->quiz_score . '%</a>
                    </div>';
        }

        return '';
    }

    public function getQuizDisplayAttribute()
    {
        if ($this->quiz_score > 0) {
            $colorClass = $this->quiz_score >= $this->passing_score ? 'green-text' : 'red-text';

            return '<strong class="' . $colorClass . '">' . $this->quiz_score . '%</strong>';
        }

        return '';
    }
}
