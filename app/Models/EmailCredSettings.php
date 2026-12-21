<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailCredSettings extends Model
{
    protected $table = 'email_cred_settings';

    protected $fillable = [
        'notification_email',
        'footer_message',
        'copyright_message',
        'resend_note_message',
        'from_name',
        'from_email',
        'smtp',
        'host',
        'port',
        'username',
        'password',
        'support_emails',
        'encryption',
        'smtp_password',
        'email_disable',
        'mail_redirect_to'
    ];
        
}
