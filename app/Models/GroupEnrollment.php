<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GroupEnrollment extends Model
{
    use SoftDeletes;
    protected $table = 'group_enrollments';

    protected $guarded = [];

    public function group()
    {
        return $this->belongsTo(Group::class);
    }


    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function learningPath()
    {
        return $this->belongsTo(LearningPath::class);
    }

   
}
