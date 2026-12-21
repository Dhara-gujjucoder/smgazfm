<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ControlledDocumentReviewCycle extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'document_id',
        'document_version_id',
        'owner_id',
        'review_due_date',
        'status',
        'reminder_sent_at',
        'completed_by',
        'completed_at',
        'notes',
    ];

    protected $casts = [
        'review_due_date' => 'date',
        'reminder_sent_at' => 'datetime',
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

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
