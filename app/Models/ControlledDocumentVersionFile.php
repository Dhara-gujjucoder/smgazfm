<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ControlledDocumentVersionFile extends Model
{
    protected $fillable = [
        'document_version_id',
        'file_name',
        'file_path',
        'file_mime',
        'file_size',
        'sort_order',
    ];

    public function version(): BelongsTo
    {
        return $this->belongsTo(ControlledDocumentVersion::class, 'document_version_id');
    }
}
