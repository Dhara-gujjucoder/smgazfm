<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $fillable = ['name', 'status', 'created_by'];


    public function learners()
    {
        return $this->belongsToMany(User::class, 'group_users', 'group_id', 'user_id');
    }

    public function creator()
    {
        return $this->hasOne(User::class, 'id', 'created_by');
    }

    public function enrollments()
    {
        return $this->hasMany(GroupEnrollment::class, 'group_id', 'id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1); //active groups
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'group_enrollments', 'group_id', 'course_id')->wherePivotNull('deleted_at');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_connection', 'ref_id', 'category_id')
            ->where('ref_type', '2')->withTimestamps();
    }
}
