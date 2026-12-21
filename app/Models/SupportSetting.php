<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportSetting extends Model
{
    protected $table = 'support_settings';
    protected $fillable = [
        'support_image',
        'support_page_title',
        'support_page_description',
        'support_emails',
    ];
}
