<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningPathComplete extends Model
{
    protected $guarded = [];
    protected $table = 'learning_path_complete';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function learningPath()
    {
        return $this->belongsTo(LearningPath::class);
    }

    public function courseEnrollment()
    {
        return $this->hasOne(LearningPathEnrollment::class, 'learning_path_id', 'learning_path_id')
            ->where('user_id', $this->user_id);
    }
}
