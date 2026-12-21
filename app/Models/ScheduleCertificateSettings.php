<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleCertificateSettings extends Model
{
    protected $table = 'schedule_certificate_settings';

    protected $fillable = [
        'certificate_name',
        'custom_logo',
        'custom_logo_path',
        'company_name',
        'start_date',
        'end_date',
        'expire_date',
        'time',
        'location',
        'instructors',
        'left_side_name_title',
        'left_side_signature',
        'right_side_name_title',
        'right_side_signature',
        'set_as_default',
        'type',
    ];

    public function scopeDefault($query, $type = null)
    {
        $query->where('set_as_default', 1);

        if ($type !== null) {
            $query->where('type', $type);
        }

        return $query;
    }

    public function asarcoSignatoryDefaults(): array
    {
        return [
            'left_side_name_title' => trim((string) ($this->left_side_name_title ?? '')),
            'right_side_name_title' => trim((string) ($this->right_side_name_title ?? '')),
            'left_side_signature' => TrainingSchedule::asarcoSignatureDisplaySrc($this->left_side_signature ?? null),
            'right_side_signature' => TrainingSchedule::asarcoSignatureDisplaySrc($this->right_side_signature ?? null),
        ];
    }
}
