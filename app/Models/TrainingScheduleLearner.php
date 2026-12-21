<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class TrainingScheduleLearner extends Model
{
       protected $guarded = [];
       protected $appends = ['is_in_waiting_list'];
       protected static function booted()
       {
              static::addGlobalScope('active_learners', function (Builder $builder) {
                     $builder->where('user_id', '!=', 0);
              });
       }
       /**
        * Get the learner associated with this training schedule learner.
        *
        * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
        */
       public function learners()
       {
              return $this->belongsTo(User::class, 'user_id');
       }


       /**
        * Get the training schedule associated with this training schedule learner.
        *
        * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
        */
       public function schedule()
       {
              return $this->belongsTo(TrainingSchedule::class, 'schedule_id');
       }

       /**
        * Get the collection of schedules associated with this training schedule learner.
        *
        * @return \Illuminate\Database\Eloquent\Relations\HasMany
        */
       public function schedules()
       {
              return $this->hasMany(TrainingSchedule::class, 'schedule_id');
       }

       /**
        * Get the group associated with this training schedule learner.
        *
        * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
        */
       public function group()
       {
              return $this->belongsTo(Group::class, 'group_id');
       }

       /**
        * Decode the JSON string from the database column.
        * If the JSON string is empty or invalid, returns an empty array.
        * 
        * @param string $value The JSON string from the database column.
        * @return array|null
        */
       public function getDocumentsAttribute($value)
       {
              return json_decode($value ?? '[]', true) ?? [];
       }

       /**
        * Get the task training certificates associated with this training schedule learner.
        *
        * The task training certificates are filtered by the `training_id` of the schedule
        * associated with this learner.
        *
        * @return \Illuminate\Database\Eloquent\Relations\HasMany
        */

       public function learner_training_certificate()
       {
              return $this->hasOne(TaskTrainingCertificate::class, 'user_id', 'user_id');
       }

       public function learner_certificates()
       {
              return $this->hasMany(TaskTrainingCertificate::class, 'user_id', 'user_id')->whereHas('training', function ($query) {
                     $query->where('training_id', $this->schedule->training_id);
              });
       }


       public function all_certificates()
       {
              return $this->hasMany(TaskTrainingCertificate::class, 'user_id', 'user_id');
       }

       public function asarco_schedule_certificate()
       {
              return $this->hasOne(AsarcoScheduleCertificate::class, 'user_id', 'user_id');
       }
       /**
        * Get the user who marked the attendance for this learner.
        *
        * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
        */
       public function attendanceTakenBy()
       {
              return $this->belongsTo(User::class, 'attendance_taken_by');
       }

       public function msha_form()
       {
              return $this->belongsTo(MSHAForms::class, 'training_schedule_learner_id');
       }

       public function getIsInWaitingListAttribute()
       {
              $schedule = $this->schedule;
              if (! $schedule) {
                     return false;
              }

              $waitlistSchedule = $schedule->resolveWaitlistSchedule();

              return TrainingScheduleWaitingList::where('schedule_id', $waitlistSchedule->id)
                     ->where('user_id', $this->user_id)
                     ->where('status', TrainingScheduleWaitingList::STATUS_WAITING)
                     ->exists();
       }
}
