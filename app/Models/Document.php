<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use PhpParser\Comment\Doc;

class Document extends Model
{
    protected $guarded = [];
    protected $appends = ['file_type', 'file_name'];

    /**
     * Get the course associated with the document.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id', 'id')->withTrashed();
    }

    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id', 'id');
    }

    public function learning_path()
    {
        return $this->belongsTo(LearningPath::class, 'learning_path_id', 'id');
    }

    // created by user relationship
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // comments
    public function comments()
    {
        return $this->hasMany(DocumentComment::class);
    }

    public function getFileTypeAttribute()
    {
        // return extension
        return strtoupper(pathinfo($this->original_name, PATHINFO_EXTENSION));
    }

    public function getFileNameAttribute()
    {
        // remove extension and return only name
        return substr($this->original_name, 0, strrpos($this->original_name, '.'));
    }

    public function getFileSizeAttribute()
    {
        // file size in mb
        return round($this->size / 1048576, 2);
    }
}