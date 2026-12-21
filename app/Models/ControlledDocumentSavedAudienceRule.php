<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ControlledDocumentSavedAudienceRule extends Model
{
    protected $fillable = [
        'saved_audience_id',
        'rule_type',
        'rule_value',
        'match_mode',
        'required_flag',
        'sort_order',
    ];

    protected $casts = [
        'required_flag' => 'boolean',
    ];

    public function savedAudience(): BelongsTo
    {
        return $this->belongsTo(ControlledDocumentSavedAudience::class, 'saved_audience_id');
    }
}
