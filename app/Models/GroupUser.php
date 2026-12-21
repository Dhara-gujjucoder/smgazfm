<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GroupUser extends Model
{
    protected $guarded = [];

    public function scopeActive($query)
    {
        return $query->whereHas('user', function ($q) {
            $q->where('status', 1);   // <-- status from users table
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
