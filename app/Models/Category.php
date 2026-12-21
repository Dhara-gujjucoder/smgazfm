<?php

namespace App\Models;

use Illuminate\Support\Facades\Config;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories_master';
    protected $guarded = [];

    public function creator()
    {
        return $this->hasOne(User::class, 'id', 'created_by');
    }


    public function scopeActive($query)
    {
        return $query->where('status', 1); //active groups
    }

    // Accessor to get the image path or placeholder
    public function getImagePathAttribute()
    {
        // If the image exists, return the image path, else return the placeholder
        return $this->image ? asset('storage/' . $this->image) : asset(Config::get('custom.no_data_image'));
    }

    public function courses()
    {
        return  $this->hasManyThrough(
            Course::class,              // Final model
            CategoryConnection::class, // Intermediate model
            'category_id',             // Foreign key on CategoryConnection
            'id',                      // Foreign key on Course (likely 'id')
            'id',                      // Local key on Category
            'ref_id'                   // Local key on CategoryConnection that links to Course
        )->where('ref_type', 1);       // Filter to only Course connections;
    }

    // public function groups()
    // {
    //     return  $this->hasManyThrough(
    //         Group::class,              
    //         CategoryConnection::class, 
    //         'category_id',             
    //         'id',                      
    //         'id',                      
    //         'ref_id'                   
    //     )->where('ref_type', 2);       
    // }

    // public function learners()
    // {
    //     return  $this->hasManyThrough(
    //         User::class,              
    //         CategoryConnection::class, 
    //         'category_id',             
    //         'id',                      
    //         'id',                      
    //         'ref_id'                   
    //     )->where('ref_type', 3);       
    // }

    public function groups()
    {
        return $this->belongsToMany(Group::class, 'category_connection', 'category_id', 'ref_id')
            ->wherePivot('ref_type', 2);
    }

    public function learners()
    {
        return $this->belongsToMany(User::class, 'category_connection', 'category_id', 'ref_id')
            ->wherePivot('ref_type', 3);
    }

    public function getCoursesCountAttribute()
    {
        return $this->courses()->count();
    }

    public function getGroupsCountAttribute()
    {
        return $this->groups()->count();
    }

    public function getLearnersCountAttribute()
    {
        return $this->learners()->count();
    }
}
