<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    protected $guarded = [];
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id', 'id')->withDefault();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id')->withDefault();
    }

    public function quiz_answers()
    {
        return $this->hasMany(QuizAttemptAnswer::class, 'quiz_attempt_id', 'id');
    }


    public function correctAnswers()
    {
        return $this->quiz_answers()->where('is_correct', true);
    }

    public function incorrectAnswers()
    {
        return $this->quiz_answers()->where('is_correct', false);
    }

    protected static function booted()
    {
        static::creating(function ($quiz) {
            if (empty($quiz->course_version_id) && !empty($quiz->course_id)) {
                $latestVersion = \App\Models\CourseVersion::where('course_id', $quiz->course_id)
                    ->where('is_latest', true)
                    ->first();

                if ($latestVersion) {
                    $quiz->course_version_id = $latestVersion->id;
                } else {
                    $quiz->course_version_id = 0;
                    // throw new \Exception("No latest course version found for course ID {$session->course_id}.");
                }
            }
        });
    }
}
