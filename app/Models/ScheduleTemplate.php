<?php

namespace App\Models;

use App\Models\User;
use App\Models\TrainingType;
use Illuminate\Database\Eloquent\Model;

class ScheduleTemplate extends Model
{
    protected $table = 'schedule_templates';
    protected $guarded = [];
    // protected $appends = ['expiry_text'];

    public function creator()
    {
        return $this->hasOne(User::class, 'id', 'created_by');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1); //active templates
    }

    protected static function booted()
    {
        static::saving(function ($model) {
            $m = $model->expire_month;

            if ($m > 0) {
                $y = intdiv($m, 12);
                $r = $m % 12;

                if ($y && $r) {
                    $model->expiry_text = $y . ' year ' . $r . ' months';
                } elseif ($y) {
                    $model->expiry_text = $y . ' year';
                } else {
                    $model->expiry_text = $r . ' months';
                }
            } else {
                // covers 0, null, negative
                $model->expiry_text = null;
            }
        });
    }

    public function training_types()
    {
        return $this->belongsTo(TrainingType::class, 'training_type_id', 'id');
    }
    public function trainings()
    {
        return $this->hasMany(TrainingSchedule::class, 'template_id');
    }

    public function certificates()
    {
        return $this->hasMany(TaskTrainingCertificate::class, 'template_id');
    }

    public function scheduleCertificate()
    {
        return $this->belongsTo(ScheduleCertificateSettings::class, 'schedule_certificate_id');
    }

    public function asarcoSignatoryDefaults(): array
    {
        $empty = [
            'left_side_name_title' => '',
            'right_side_name_title' => '',
            'left_side_signature' => null,
            'right_side_signature' => null,
        ];

        if (!(int) $this->asarco_certificate || empty($this->schedule_certificate_id)) {
            return $empty;
        }

        $settings = $this->relationLoaded('scheduleCertificate')
            ? $this->scheduleCertificate
            : $this->scheduleCertificate()->first();

        return $settings ? $settings->asarcoSignatoryDefaults() : $empty;
    }

    public function mshaChecklistFields()
    {
        return $this->hasMany(ScheduleTemplateMshaChecklistField::class, 'schedule_template_id');
    }
}
