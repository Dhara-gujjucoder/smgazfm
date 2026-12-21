<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CheckedMSHACheckboxField extends Model
{
    //
    protected $guarded = [];
    protected $table = "checked_msha_form_checkbox_fields";


    public function checkbox_field()
    {
        return $this->belongsTo(MSHACheckboxField::class, 'checkbox_id');
    }
}
