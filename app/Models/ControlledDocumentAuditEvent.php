<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ControlledDocumentAuditEvent extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'document_id',
        'document_version_id',
        'event_type',
        'actor_type',
        'actor_id',
        'employee_number',
        'metadata_json',
        'ip_address',
        'created_at',
    ];

    protected $casts = [
        'metadata_json' => 'array',
        'created_at' => 'datetime',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(ControlledDocument::class, 'document_id');
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(ControlledDocumentVersion::class, 'document_version_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
