<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CertificateSettings extends Model
{
    protected $table = "certificate_settings";
    protected $fillable = [
        'certificate_name',
        'custom_logo',
        'custom_logo_path',
        'company_name',
        'duration',
        'quiz_score',
        'start_date',
        'expire_date',
        'set_as_default',
    ];
 
    public function scopeDefault($query)
    {
        return $query->where('set_as_default', 1); //active groups
    }

}
