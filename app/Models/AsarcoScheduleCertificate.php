<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsarcoScheduleCertificate extends Model
{
    protected $table = 'asarco_schedule_certificates';

    protected $guarded = [];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function training()
    {
        return $this->belongsTo(TrainingSchedule::class, 'training_id');
    }

    public function template()
    {
        return $this->belongsTo(ScheduleTemplate::class, 'template_id');
    }

    public function certificateSettings()
    {
        return $this->belongsTo(ScheduleCertificateSettings::class, 'schedule_certificate_id');
    }
}
