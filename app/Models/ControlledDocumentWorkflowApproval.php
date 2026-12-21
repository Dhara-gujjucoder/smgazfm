<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ControlledDocumentWorkflowApproval extends Model
{
    protected $fillable = [
        'document_version_id',
        'step',
        'assigned_to',
        'status',
        'comments',
        'acted_by',
        'acted_at',
        'sort_order',
    ];

    protected $casts = [
        'acted_at' => 'datetime',
    ];

    public function version(): BelongsTo
    {
        return $this->belongsTo(ControlledDocumentVersion::class, 'document_version_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acted_by');
    }
}
