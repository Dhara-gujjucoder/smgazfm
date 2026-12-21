<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearnerActivity extends Model
{
    //
    protected $guarded = [];
    protected $casts = [
        'activity_data' => 'array',
    ];
}
