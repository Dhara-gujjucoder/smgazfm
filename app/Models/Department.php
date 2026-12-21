<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $table = 'departments';
    protected $guarded = [];

    public function creator()
    {
        return $this->hasOne(User::class, 'id', 'created_by');
    }

    public function parentLocation()
    {
        return $this->belongsTo(TrainingLocation::class, 'primary_location_id');
    }

}
