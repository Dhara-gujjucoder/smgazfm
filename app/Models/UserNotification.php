<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserNotification extends Model
{
    protected $table = 'user_notification';

    protected $fillable = [
        'notification_master_id',
        'message',
        'created_for',
        'created_by',
        'status',
        'route'
    ];


    public function notification_master()
    {
        return $this->belongsTo(NotificationMaster::class, 'notification_master_id', 'id');
    }

    public function created_by_user()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function created_for_user()
    {
        return $this->belongsTo(User::class, 'created_for', 'id');
    }
}
