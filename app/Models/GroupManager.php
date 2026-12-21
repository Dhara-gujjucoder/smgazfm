<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupManager extends Model
{
    protected $guarded = [];      
    
    public function managers()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function groups()
    {
        return $this->belongsTo(Group::class, 'group_id', 'id');
    }


}
