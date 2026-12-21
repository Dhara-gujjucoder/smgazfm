<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LearningPathEnrollment extends Model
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
        return $this->belongsTo(User::class);
    }

    public function learningPath()
    {
        return $this->belongsTo(LearningPath::class)->withTrashed();
    }

    public function scormSessionsWithUserMatch()
    {
        return ScormSession::where('learning_path_id', $this->learning_path_id)
            ->where('user_id', $this->user_id);
    }

    public function scorm_sessions()
    {
        $courseIds = $this->learningPath->courses->pluck('id');
        return \App\Models\ScormSession::where('user_id', $this->user_id)
            ->whereIn('course_id', $courseIds);
    }

    public function statusBadge()
    {
        return $this->status == 3 ? '<span class="table-sm-btn round-border-btn greenbg">Completed</span>' : ($this->status == 2 ? '<span class="table-sm-btn round-border-btn orangebg">Inprogress</span>' : '<span class="table-sm-btn round-border-btn darkgraybg">Notstarted</span>');
    }

    public function learner_certificate()
    {
        return $this->hasOne(LearnerCertificate::class, 'learning_path_id', 'learning_path_id')
            ->where(function ($query) {
                $query->where('user_id', $this->user_id);
            });
    }

    public function completedLearningPath()
    {
        return $this->hasOne(LearningPathComplete::class, 'learning_path_id', 'learning_path_id')
            ->where('user_id', $this->user_id);
    }

    public function last_scorm_session_for_user()
    {
        return $this->scorm_sessions()
            ->where('user_id', $this->user_id)
            ->latest('updated_at')
            ->first();
    }
}
