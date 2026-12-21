<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ControlledDocumentViewEvent extends Model
{
    protected $fillable = [
        'document_version_id',
        'document_version_file_id',
        'user_id',
        'employee_number',
        'event_type',
        'source',
        'occurred_at',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
    ];

    public function version(): BelongsTo
    {
        return $this->belongsTo(ControlledDocumentVersion::class, 'document_version_id');
    }

    public function file(): BelongsTo
    {
        return $this->belongsTo(ControlledDocumentVersionFile::class, 'document_version_file_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function recordFileAccess(
        ControlledDocumentVersionFile $file,
        User $user,
        string $eventType = 'view',
        ?string $source = null,
        ?string $ipAddress = null,
        ?string $userAgent = null
    ): self {
        $type = $eventType === 'download' ? 'download' : 'view';

        $event = static::create([
            'document_version_id' => $file->document_version_id,
            'document_version_file_id' => $file->id,
            'user_id' => $user->id,
            'employee_number' => $user->payroll_id,
            'event_type' => $type,
            'source' => $source,
            'occurred_at' => now(),
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);

        $version = $file->relationLoaded('version')
            ? $file->version
            : $file->version()->with(['files', 'document'])->first();
        if ($version) {
            if (! $version->relationLoaded('files')) {
                $version->load('files');
            }
            static::persistReadIfComplete($version, $user);
        }

        return $event;
    }

    public static function persistReadIfComplete(ControlledDocumentVersion $version, User $user): void
    {
        $classification = $version->classification
            ?: optional($version->relationLoaded('document') ? $version->document : $version->document()->first())->classification;
        if ($classification !== 'company_document') {
            return;
        }

        $alreadyRead = ControlledDocumentRead::query()
            ->where('document_version_id', $version->id)
            ->where('user_id', $user->id)
            ->exists();
        if ($alreadyRead) {
            return;
        }

        if (! $version->relationLoaded('files')) {
            $version->load('files');
        }

        $readAt = static::readDatesForVersion($version)->get($user->id);
        if (! $readAt) {
            return;
        }

        ControlledDocumentRead::remember($version, $user->id, $readAt);
    }

    public static function readDatesForVersion(ControlledDocumentVersion $version)
    {
        $fileIds = $version->relationLoaded('files')
            ? $version->files->pluck('id')->filter()->values()
            : $version->files()->pluck('id');

        if ($fileIds->isEmpty()) {
            if (! $version->file_path) {
                return collect();
            }

            return static::query()
                ->selectRaw('user_id, MIN(occurred_at) as read_at')
                ->where('document_version_id', $version->id)
                ->whereIn('event_type', ['view', 'download'])
                ->whereNotNull('user_id')
                ->groupBy('user_id')
                ->pluck('read_at', 'user_id');
        }

        $fileCount = $fileIds->count();
        $fileIdList = $fileIds->map(fn ($id) => (int) $id)->values();

        $perFile = static::query()
            ->selectRaw('user_id, document_version_file_id, MIN(occurred_at) as first_at')
            ->where('document_version_id', $version->id)
            ->whereIn('event_type', ['view', 'download'])
            ->whereNotNull('user_id')
            ->where(function ($query) use ($fileIdList, $fileCount) {
                $query->whereIn('document_version_file_id', $fileIdList);
                if ($fileCount === 1) {
                    $query->orWhereNull('document_version_file_id');
                }
            })
            ->groupBy('user_id', 'document_version_file_id')
            ->get();

        return $perFile
            ->groupBy('user_id')
            ->map(function ($rows) use ($fileIdList, $fileCount) {
                $covered = $rows->pluck('document_version_file_id')
                    ->filter()
                    ->map(fn ($id) => (int) $id)
                    ->unique()
                    ->values();

                if ($fileCount === 1 && $rows->contains(fn ($row) => empty($row->document_version_file_id))) {
                    $covered = $fileIdList;
                }

                if ($covered->intersect($fileIdList)->count() < $fileCount) {
                    return null;
                }

                return $rows->max('first_at');
            })
            ->filter();
    }
}
