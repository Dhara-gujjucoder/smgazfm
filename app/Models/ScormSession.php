<?php

namespace App\Models;

use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;

class ScormSession extends Model
{
    protected $guarded = [];

    public function statusBadge()
    {
        return $this->completion == 3 ? '<span class="table-sm-btn round-border-btn greenbg">Completed</span>' : ($this->completion == 2 ? '<span class="table-sm-btn round-border-btn orangebg">Inprogress</span>' : '<span class="table-sm-btn round-border-btn darkgraybg">Notstarted</span>');
    }

    public function getStatusDisplayAttribute(): string
    {
        return match ($this->completion) {
            3 => 'Completed',
            2 => 'Inprogress',
            default => 'Notstarted',
        };
    }
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id', 'id')->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id')->withTrashed();
    }
    // public function quiz()
    // {
    //     return $this->hasOne(QuizAttempt::class, 'scorm_session_id');
    // }
    public function lesson_complete()
    {
        return $this->hasOne(CourseComplete::class, 'user_id', 'user_id')
            ->whereColumn('course_id', 'course_id');
    }

    public function quiz_attempts()
    {
        // return $this->hasMany(QuizAttempt::class, 'user_id', 'user_id'); 

        return $this->hasMany(QuizAttempt::class, 'scorm_session_id');
    }


    public function course_enrollment()
    {
        return $this->belongsTo(CourseEnrollment::class, 'course_enrollment_id', 'id')->withTrashed();
    }

    public function getQuizAttribute()
    {
        if ($this->course_enrollment?->quiz_score > 0 &&  $this->completion == 3) {
            $colorClass = $this->course_enrollment?->quiz_score >= $this->course_enrollment?->passing_score ? 'green-text' : 'red-text';

            $final_version_id = QuizAttempt::where('course_id', $this->course_id)
                ->where('user_id', $this->user_id)
                ->where('is_final_attempt', 1)->first()?->course_version_id;

            return '<div class="' . $colorClass . '">
                        <a href="' . route('quiz.index', [
                'course_id'  => $this->course_id,
                'user_id'    => $this->user_id,
                'version_id' => $final_version_id ?? $this->course_version_id,
            ]) . '" class="text-link-unline text-nowrap">'
                . $this->course_enrollment?->quiz_score . '%</a>
                    </div>';
        }

        return '';
    }

    public function getQuizPrintAttribute()
    {
        $enrollment = $this->course_enrollment;
        if ($enrollment && $enrollment?->quiz_score > 0 &&  $this->completion == 3) {
            $colorClass = $enrollment?->quiz_score >= $enrollment?->passing_score ? 'green-text' : 'red-text';

            $finalAttempt = QuizAttempt::where('course_id', $this->course_id)
                ->where('user_id', $this->user_id)
                ->where('is_final_attempt', 1)->first();

            if ($finalAttempt && $finalAttempt->scorm_session_id == $this->id) {
                $score = $enrollment?->quiz_score;
            } else {
                $quiz_score = QuizAttempt::where('course_id', $this->course_id)
                    ->where('user_id', $this->user_id)
                    ->where('scorm_session_id', $this->id)
                    ->max('quiz_score');
                $score = $quiz_score ? $quiz_score : ($this->quiz_score ?? 0);
            }
            if (!$score) {
                return '';
            }

            $colorClass = $score >= $enrollment->passing_score ? 'green-text' : 'red-text';
            $versionId  = $finalAttempt?->course_version_id ?? $this->course_version_id;

            return $score ? '<div class="' . $colorClass . '">
                        <a href="' . route('quiz.index', [
                'course_id'  => $this->course_id,
                'user_id'    => $this->user_id,
                'version_id' => $versionId ?? $this->course_version_id,
            ]) . '" class="text-link-unline">'
                . $score . '%</a>
                    </div>' : '';
        }

        return '';
    }

    protected static function booted()
    {
        static::creating(function ($session) {
            if (empty($session->course_version_id) && !empty($session->course_id)) {
                $latestVersion = \App\Models\CourseVersion::where('course_id', $session->course_id)
                    ->where('is_latest', true)
                    ->first();

                if ($latestVersion) {
                    $session->course_version_id = $latestVersion->id;
                } else {
                    $session->course_version_id = 0;
                    // throw new \Exception("No latest course version found for course ID {$session->course_id}.");
                }
            }
        });
    }
}
