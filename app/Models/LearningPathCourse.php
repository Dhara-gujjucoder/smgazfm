<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LearningPathCourse extends Model
{
    use SoftDeletes;
    protected $table = 'learning_path_courses';
    protected $guarded = [];
    protected $appends = ['due_on'];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id')->withTrashed();
    }

    public function learningPath()
    {
        return $this->belongsTo(LearningPath::class, 'learning_path_id')->withTrashed();
    }

    public function learners()
    {
        return $this->belongsToMany(User::class, 'learning_path_enrollments', 'learning_path_id', 'user_id');
    }

    public function getDueOnAttribute()
    {
        if ($this->due_type === 'day') {
            return $this->due_in_days ? "{$this->due_in_days} Days" : '13';
        }

        if ($this->due_type === 'date') {
            return $this->due_date ? \Carbon\Carbon::parse($this->due_date)->format('d M Y') : 'DD/MM/YYYY';
        }

        return 'None';
    }

    public function getAvgDurationAttribute()
    {
        $learners_id = $this->learningPath->learners->pluck('pivot.user_id')->toArray();
        $avgDuration = ScormSession::where('course_id', $this->course_id)
            ->whereIn('user_id', $learners_id)
            ->avg('session_time');
        return $avgDuration ? convertSecondsToHuman($avgDuration) : '00:00:00';
    }


}
