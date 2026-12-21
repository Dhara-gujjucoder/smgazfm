<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ResourceDocument extends Model
{
    protected $fillable = [
        'resource_category_id',
        'learner_type',
        'doc_title',
        'user_id',
        'status',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    /* Start:: relationship */
    public function files(): HasMany
    {
        return $this->hasMany(ResourceDocumentFile::class, 'resource_document_id', 'id');
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function category(): BelongsTo
    {
        return $this->belongsTo(ResourceCategory::class, 'resource_category_id', 'id');
    }

    /* single documents all employees who has read or acknowledge document */
    public function resourceDocumentLearnersEmployees(): HasMany
    {
        return $this->hasMany(ResourceDocumentLearner::class, 'resource_document_id', 'id')
            ->whereHas('user', function ($query) {
                $query->where('learner_type', 1);
            });
    }
    /* single documents all external contractors who has read or acknowledge document */
    public function resourceDocumentLearnersContractors(): HasMany
    {
        return $this->hasMany(ResourceDocumentLearner::class, 'resource_document_id', 'id')
            ->whereHas('user', function ($query) {
                $query->where('learner_type', 0);
            });
    }
    /* single documents external contractors who has read document */
    public function singleDocReadContractors()
    {
        return $this->hasMany(ResourceDocumentLearner::class, 'resource_document_id', 'id')
            ->where('status', 1)
            ->whereHas('user', function ($query) {
                $query->where('learner_type', 0);
            });
    }
    /* single documents employees who has read document */
    public function singleDocReadEmployees()
    {
        return $this->hasMany(ResourceDocumentLearner::class, 'resource_document_id', 'id')
            ->where('status', 1)
            ->whereHas('user', function ($query) {
                $query->where('learner_type', 1);
            });
    }
    /* single documents external contractors who has acknowledged document */
    public function singleDocAcknowledgeContractors()
    {
        return $this->hasMany(ResourceDocumentLearner::class, 'resource_document_id', 'id')
            ->where('status', 2)
            ->whereHas('user', function ($query) {
                $query->where('learner_type', 0);
            });
    }
    /* single documents employees who has acknowledged document */
    public function singleDocAcknowledgeEmployees()
    {
        return $this->hasMany(ResourceDocumentLearner::class, 'resource_document_id', 'id')
            ->where('status', 2)
            ->whereHas('user', function ($query) {
                $query->where('learner_type', 1);
            });
    }
    /* single documents internal contractors who has read or acknowledge document */
    public function resourceDocumentLearnersInternalContractors(): HasMany
    {
        return $this->hasMany(ResourceDocumentLearner::class, 'resource_document_id', 'id')
            ->whereHas('user', function ($query) {
                $query->where('learner_type', 3);
            });
    }
    public function singleDocReadInternalContractors()
    {
        return $this->hasMany(ResourceDocumentLearner::class, 'resource_document_id', 'id')
            ->where('status', 1)
            ->whereHas('user', function ($query) {
                $query->where('learner_type', 3);
            });
    }
    public function singleDocAcknowledgeInternalContractors()
    {
        return $this->hasMany(ResourceDocumentLearner::class, 'resource_document_id', 'id')
            ->where('status', 2)
            ->whereHas('user', function ($query) {
                $query->where('learner_type', 3);
            });
    }
    /* Resource Single Document All Learners details if read or acknowledge */
    public function singleDocumentAllLearners(): HasMany
    {
        return $this->hasMany(ResourceDocumentLearner::class, 'resource_document_id', 'id');
    }
    /* Resource Single Document Single Learner details if read or acknowledge */
    public function singleDocumentSingleLearner(): HasOne
    {
        return $this->hasOne(ResourceDocumentLearner::class, 'resource_document_id', 'id');
    }
    /* Document Created By */
    public function documentCreatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }


    public function documentAcknowledgeCount()
    {
        return $this->hasMany(ResourceDocumentLearner::class, 'resource_document_id', 'id')
            ->where('status', 2);   // Acknowledge
    }

    public function documentReadCount()
    {
        return $this->hasMany(ResourceDocumentLearner::class, 'resource_document_id', 'id')
            ->where('status', 1);   // Read
    }
    /* End:: relationship */
}
