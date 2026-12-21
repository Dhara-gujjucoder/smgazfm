<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MshaFormSelectedTrainingType extends Model
{
    protected $guarded = [];
    protected $table = 'msha_form_selected_training_types';

    public function mshaTrainingType()
    {
        return $this->belongsTo(MshaTrainingType::class, 'msha_training_type_id');
    }
}
