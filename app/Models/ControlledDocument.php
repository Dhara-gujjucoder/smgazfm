<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ControlledDocument extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'document_code',
        'title',
        'description',
        'category_id',
        'classification',
        'status',
        'review_status',
        'publish_status',
        'current_version_id',
        'owner_id',
        'source_type',
        'template_document_id',
        'allow_download',
        'created_by',
        'archived_by',
        'archived_at',
    ];

    protected $casts = [
        'allow_download' => 'boolean',
        'archived_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ControlledDocumentCategory::class, 'category_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function currentVersion(): BelongsTo
    {
        return $this->belongsTo(ControlledDocumentVersion::class, 'current_version_id');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(ControlledDocumentVersion::class, 'document_id');
    }

    public function audienceRules(): HasMany
    {
        return $this->hasMany(ControlledDocumentAudienceRule::class, 'document_id');
    }

    public function signatureRequests(): HasMany
    {
        return $this->hasMany(ControlledDocumentSignatureRequest::class, 'document_id');
    }

    public function reviewCycles(): HasMany
    {
        return $this->hasMany(ControlledDocumentReviewCycle::class, 'document_id');
    }

    public function auditEvents(): HasMany
    {
        return $this->hasMany(ControlledDocumentAuditEvent::class, 'document_id');
    }

    public function updateHistories(): HasMany
    {
        return $this->hasMany(ControlledDocumentUpdateHistory::class, 'document_id');
    }

    public function reads(): HasMany
    {
        return $this->hasMany(ControlledDocumentRead::class, 'document_id');
    }

    public function templateDocument(): BelongsTo
    {
        return $this->belongsTo(self::class, 'template_document_id');
    }

    public function isSignatureRequired(): bool
    {
        return $this->classification === 'signature_required';
    }

    public function isPublished(): bool
    {
        return (int) $this->publish_status === 1 || $this->status === 'active';
    }

    public function canCreateNewVersion(): bool
    {
        return $this->isPublished() && $this->status !== 'archived';
    }

    public function isReviewed(): bool
    {
        return (int) $this->review_status === 1;
    }

    public function isInReview(): bool
    {
        $version = $this->relationLoaded('currentVersion')
            ? $this->currentVersion
            : $this->currentVersion()->first(['id', 'status']);

        return optional($version)->status === 'in_review';
    }

    public function isLockedForEdit(): bool
    {
        if ($this->isPublished()) {
            return true;
        }

        $version = $this->relationLoaded('currentVersion')
            ? $this->currentVersion
            : $this->currentVersion()->first(['id', 'status']);

        return in_array(optional($version)->status, ['in_review', 'approved', 'current', 'voided', 'archived', 'superseded'], true);
    }

    public function isDeletable(): bool
    {
        if ($this->hasBeenReadOrSigned()) {
            return false;
        }

        if ($this->status !== 'draft' || $this->isPublished() || $this->isReviewed()) {
            return false;
        }

        $versions = $this->relationLoaded('versions')
            ? $this->versions
            : $this->versions()->get(['id', 'status', 'published_at']);

        return $versions->every(function ($version) {
            return $version->published_at === null
                && ! in_array($version->status, ['current', 'superseded', 'approved', 'in_review', 'review_rework', 'approval_rework'], true);
        });
    }

    public function hasBeenReadOrSigned(): bool
    {
        $attributes = $this->getAttributes();
        $hasReads = array_key_exists('reads_count', $attributes)
            ? (int) $this->reads_count > 0
            : $this->reads()->exists();

        if ($hasReads) {
            return true;
        }

        if (array_key_exists('has_signed_activity', $attributes)) {
            return (bool) $this->getAttribute('has_signed_activity');
        }

        return $this->signatureRequests()
            ->where(function ($query) {
                $query->whereIn('status', ['signed', 'completed'])
                    ->orWhereNotNull('completed_at')
                    ->orWhereHas('signature', function ($signature) {
                        $signature->whereNull('voided_at');
                    });
            })
            ->exists();
    }

    public static function dashboardStats(): array
    {
        $query = static::query();

        return [
            'total' => (clone $query)->count(),
            'published' => (clone $query)->where(function ($builder) {
                $builder->where('publish_status', 1)->orWhere('status', 'active');
            })->count(),
            'signature' => (clone $query)->where('classification', 'signature_required')->count(),
            'company' => (clone $query)->where('classification', 'company_document')->count(),
            'reviews_due' => (clone $query)->whereHas('currentVersion', function ($builder) {
                $builder->whereNotNull('review_date')
                    ->whereDate('review_date', '<=', now()->addDays(30)->toDateString());
            })->count(),
        ];
    }

    public static function nextDocumentCode(): string
    {
        $nextId = (int) static::withTrashed()->max('id') + 1;

        do {
            $code = 'CD-' . str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);
            $nextId++;
        } while (static::withTrashed()->where('document_code', $code)->exists());

        return $code;
    }
}
