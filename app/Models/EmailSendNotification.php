<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailSendNotification extends Model
{
    protected $table = 'email_send_notification';
    protected $fillable = [
        'email_type',
        'send_email_type',
        'days',
        'created_by',
    ];
}
