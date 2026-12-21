<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ControlledDocumentSignature extends Model
{
    protected $fillable = [
        'signature_request_id',
        'document_version_id',
        'user_id',
        'employee_number',
        'hourly_session_id',
        'signed_at',
        'signature_method',
        'typed_name',
        'acknowledgement_checked',
        'signature_file',
        'signature_data',
        'facilitator_id',
        'witness_id',
        'witness_name',
        'validation_method',
        'validation_metadata',
        'ip_address',
        'user_agent',
        'device_metadata',
        'voided_by',
        'voided_at',
        'void_reason',
    ];

    protected $casts = [
        'signed_at' => 'datetime',
        'acknowledgement_checked' => 'boolean',
        'validation_metadata' => 'array',
        'device_metadata' => 'array',
        'voided_at' => 'datetime',
    ];

    public function request(): BelongsTo
    {
        return $this->belongsTo(ControlledDocumentSignatureRequest::class, 'signature_request_id');
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(ControlledDocumentVersion::class, 'document_version_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function hourlySession(): BelongsTo
    {
        return $this->belongsTo(HourlySignatureSession::class, 'hourly_session_id');
    }

    public function facilitator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'facilitator_id');
    }
}
