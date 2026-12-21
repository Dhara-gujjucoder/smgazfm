<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovedTrainingReceivedTask extends Model
{
    protected $table = 'approved_training_received_tasks';
    protected $guarded = [];

    public function msha_form()
    {
        return $this->belongsTo(MSHAForms::class, 'msha_form_id');
    }

    public function task_detail()
    {
        return $this->belongsTo(TaskManagement::class, 'task');
    }
}
