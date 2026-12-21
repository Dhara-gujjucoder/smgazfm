<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ControlledDocumentRead extends Model
{
    protected $fillable = [
        'document_id',
        'document_version_id',
        'user_id',
        'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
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

    public static function remember(ControlledDocumentVersion $version, int $userId, $readAt): self
    {
        return static::query()->firstOrCreate(
            [
                'document_version_id' => $version->id,
                'user_id' => $userId,
            ],
            [
                'document_id' => $version->document_id,
                'read_at' => $readAt,
            ]
        );
    }
}
