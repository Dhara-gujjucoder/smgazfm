<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResourceDocumentLearner extends Model
{
    protected $fillable = [
        'resource_document_id',
        'user_id',
        'status',
        'document_accept',
        'signature'
    ];

    /* Start:: relationship */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function resourceDocument(): BelongsTo
    {
        return $this->belongsTo(ResourceDocument::class, 'resource_document_id', 'id');
    }
    /* End:: relationship */
}
