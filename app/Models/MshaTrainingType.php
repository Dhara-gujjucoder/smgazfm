<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MshaTrainingType extends Model
{
    protected $guarded = [];
    protected $table = 'msha_training_types';

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function mshaChecklistFields()
    {
        return $this->hasMany(ScheduleTemplateMshaChecklistField::class, 'msha_training_type_id');
    }
}
