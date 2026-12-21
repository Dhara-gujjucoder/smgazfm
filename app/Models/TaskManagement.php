<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskManagement extends Model
{
    protected $table = 'task_management';
    protected $guarded = [];

     public function scopeActive($query)
    {
        return $query->where('status', 1);
    }


    public function category()
    {
        return $this->belongsTo(TaskManagement::class, 'task_category_id');
    }


    public function subLocations()
    {
        return $this->hasMany(TaskManagement::class, 'task_category_id' , 'id');
    }

}
