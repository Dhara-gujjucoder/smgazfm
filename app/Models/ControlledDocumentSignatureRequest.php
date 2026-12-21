<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class ControlledDocumentSignatureRequest extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'document_id',
        'document_version_id',
        'user_id',
        'employee_number',
        'assigned_by',
        'due_date',
        'status',
        'source',
        'last_notified_at',
        'reminder_sent_at',
        'escalated_at',
        'escalated_to',
        'completed_at',
    ];

    protected $casts = [
        'due_date' => 'date',
        'last_notified_at' => 'datetime',
        'reminder_sent_at' => 'datetime',
        'escalated_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(ControlledDocument::class, 'document_id');
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(ControlledDocumentVersion::class, 'document_version_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function signature(): HasOne
    {
        return $this->hasOne(ControlledDocumentSignature::class, 'signature_request_id');
    }
}
