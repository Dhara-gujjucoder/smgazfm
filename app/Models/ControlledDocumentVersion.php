<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ControlledDocumentVersion extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'document_id',
        'version_number',
        'version_label',
        'status',
        'classification',
        'source_type',
        'content_html',
        'file_name',
        'file_path',
        'file_mime',
        'file_size',
        'acknowledgement_statement',
        'effective_date',
        'review_date',
        'expiry_date',
        'owner_reviewer_id',
        'final_approver_id',
        'publish_immediately',
        'create_signature_tasks',
        'require_re_signature',
        'allow_download',
        'due_days_after_publish',
        'due_date',
        'hourly_signing_enabled',
        'allow_account_esign',
        'allow_employee_number_sign',
        'allow_facilitator_sign',
        'signature_methods',
        'audience_preview_count',
        'change_summary',
        'published_by',
        'published_at',
        'superseded_by',
        'superseded_at',
        'created_by',
    ];

    protected $casts = [
        'effective_date' => 'date',
        'review_date' => 'date',
        'expiry_date' => 'date',
        'due_date' => 'date',
        'publish_immediately' => 'boolean',
        'create_signature_tasks' => 'boolean',
        'require_re_signature' => 'boolean',
        'allow_download' => 'boolean',
        'hourly_signing_enabled' => 'boolean',
        'allow_account_esign' => 'boolean',
        'allow_employee_number_sign' => 'boolean',
        'allow_facilitator_sign' => 'boolean',
        'signature_methods' => 'array',
        'published_at' => 'datetime',
        'superseded_at' => 'datetime',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(ControlledDocument::class, 'document_id');
    }

    public function audienceRules(): HasMany
    {
        return $this->hasMany(ControlledDocumentAudienceRule::class, 'document_version_id');
    }

    public function audienceSnapshots(): HasMany
    {
        return $this->hasMany(ControlledDocumentAudienceSnapshot::class, 'document_version_id');
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(ControlledDocumentWorkflowApproval::class, 'document_version_id');
    }

    public function signatureRequests(): HasMany
    {
        return $this->hasMany(ControlledDocumentSignatureRequest::class, 'document_version_id');
    }

    public function signatures(): HasMany
    {
        return $this->hasMany(ControlledDocumentSignature::class, 'document_version_id');
    }

    public function viewEvents(): HasMany
    {
        return $this->hasMany(ControlledDocumentViewEvent::class, 'document_version_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(ControlledDocumentVersionFile::class, 'document_version_id')->orderBy('sort_order');
    }

    public function ownerReviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_reviewer_id');
    }

    public function finalApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'final_approver_id');
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
