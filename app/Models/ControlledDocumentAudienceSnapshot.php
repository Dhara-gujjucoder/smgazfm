<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ControlledDocumentAudienceSnapshot extends Model
{
    protected $fillable = [
        'document_version_id',
        'user_id',
        'employee_number',
        'matched_rules',
        'signature_required',
        'assigned_at',
    ];

    protected $casts = [
        'matched_rules' => 'array',
        'signature_required' => 'boolean',
        'assigned_at' => 'datetime',
    ];

    public function version(): BelongsTo
    {
        return $this->belongsTo(ControlledDocumentVersion::class, 'document_version_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
