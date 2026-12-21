<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralSetting extends Model
{
    //
    protected $table = 'general_setting';
    
    protected $fillable = [
        'company_logo',
        'favicon',
        'company_name',
        'certificate_company_name',
        'tagline',
        'default_theme',
        'primary_code',
        'secondary_code',
        'sidebar_code',
        'heading_code',
        'default_tag_code',
        'sidebar_text_code',
        'course_code',
        'learner_code',
        'learning_path_code',
        'total_group_code',
        'course_inprogress_code',
        'course_completed_code',
        'certificate_code'
    ];  
}
