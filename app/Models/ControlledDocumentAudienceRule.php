<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ControlledDocumentAudienceRule extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'document_id',
        'document_version_id',
        'saved_audience_id',
        'rule_type',
        'rule_value',
        'match_mode',
        'required_flag',
        'sort_order',
        'created_by',
    ];

    protected $casts = [
        'required_flag' => 'boolean',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(ControlledDocument::class, 'document_id');
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(ControlledDocumentVersion::class, 'document_version_id');
    }

    public function savedAudience(): BelongsTo
    {
        return $this->belongsTo(ControlledDocumentSavedAudience::class, 'saved_audience_id');
    }
}
