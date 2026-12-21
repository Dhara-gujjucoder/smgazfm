<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseComplete extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function session()
    {
        return $this->hasOne(ScormSession::class, 'id', 'session_id');
    }

    public function course()
    {
        return $this->hasOne(Course::class, 'id', 'course_id')->withTrashed();
    }

    public function course_enrollment()
    {
        return $this->hasOne(CourseEnrollment::class,'course_id','course_id')->where('user_id', $this->user_id)
            ->where('course_id', $this->course_id);
    }

}
