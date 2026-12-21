<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailRules extends Model
{
    protected $table = 'email_rules';

    protected $fillable = [
        'id',
        'email_type',
        'email_notification_id',
        'title',
        'content',
    ];
}
