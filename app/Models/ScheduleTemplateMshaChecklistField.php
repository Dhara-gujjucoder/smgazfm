<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleTemplateMshaChecklistField extends Model
{
    protected $guarded = [];

    protected $table = 'schedule_template_msha_checklist_fields';

    public function mshaTrainingType()
    {
        return $this->belongsTo(MshaTrainingType::class, 'msha_training_type_id');
    }

    public function mshaCheckboxField()
    {
        return $this->belongsTo(MSHACheckboxField::class, 'msha_checkbox_field_id');
    }
}
