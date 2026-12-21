<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailNotification extends Model
{
    protected $table = 'email_notification';

    protected $fillable = [
        'id',
        'email_type',
        'email_subject',
        'email_body',
        'email_status',
        'attachment'
    ];

}
