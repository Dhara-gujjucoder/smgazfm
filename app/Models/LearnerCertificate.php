<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearnerCertificate extends Model
{
    protected $table = "learner_certificate";
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
    public function learning_path()
    {
        return $this->belongsTo(LearningPath::class, 'learning_path_id');
    }

    public function course_enrollment()
    {
        return $this->hasOne(CourseEnrollment::class)->where('user_id', $this->user_id)
            ->where('course_id', $this->course_id);
    }
    public function course_enrollments()
    {
        return $this->hasOne(CourseEnrollment::class, 'course_id', 'course_id')
            ->whereColumn('course_enrollments.user_id', 'learner_certificate.user_id');
    }


    public function learning_path_enrollments()
    {
        return $this->hasOne(LearningPathEnrollment::class, 'learning_path_id', 'learning_path_id')
            ->whereColumn('learning_path_enrollments.user_id', 'learner_certificate.user_id');
    }
}
