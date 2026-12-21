<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MSHAForms extends Model
{
    protected $table = 'msha_forms';
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function training()
    {
        return $this->hasOne(TrainingSchedule::class, 'id', 'training_id');
    }


    public function new_tasks()
    {
        return $this->hasMany(ApprovedTrainingReceivedTask::class, 'msha_form_id');
    }

     public function checked_msha_checkbox_fields()
    {
        return $this->hasMany(CheckedMSHACheckboxField::class, 'msha_form_id');
    }

    public function selected_training_types()
    {
        return $this->hasMany(MshaFormSelectedTrainingType::class, 'msha_form_id');
    }

    public function scheduleInstructors()
    {
        return $this->hasMany(ScheduleInstructor::class, 'msha_form_id');
    }

    public function instructors()
    {
        return $this->belongsToMany(User::class, 'schedule_instructors', 'msha_form_id', 'instructor_id');
    }
}
