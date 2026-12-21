<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleInstructor extends Model
{
    protected $guarded = [];
    protected $table = 'schedule_instructors';

    public function trainings()
    {
        return $this->belongsToMany(TrainingSchedule::class,'training_id');
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }
}
