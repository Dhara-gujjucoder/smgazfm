<?php

namespace App\Http\Controllers;

use App\Models\ControlledDocument;
use App\Models\ControlledDocumentRead;
use App\Models\ControlledDocumentSignatureRequest;
use App\Models\ControlledDocumentVersion;
use App\Models\ControlledDocumentVersionFile;
use App\Models\ControlledDocumentViewEvent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LearnerControlledDocumentController extends Controller
{
    public function index()
    {
        $learner = auth()->user();

        return view('document-new.learner.index', [
            'page_title' => 'Controlled Documents',
            'learner' => $learner,
            'documentList' => $this->assignedDocuments($learner),
        ]);
    }

    public function openFile(Request $request, $fileId)
    {
        $file = ControlledDocumentVersionFile::query()
            ->with(['version.files', 'version.document.audienceRules'])
            ->findOrFail($fileId);

        $document = optional($file->version)->document;
        if (! $document) {
            abort(404);
        }

        $user = $request->user();
        $isStaff = $user && $user->hasAnyRole(['admin', 'super_admin', 'manager']);
        if (! $isStaff) {
            if (! $document->isPublished()) {
                abort(404);
            }
            if (! $this->userInAudience($user, $document)) {
                abort(403);
            }
        }

        $eventType = $request->boolean('download') ? 'download' : 'view';
        if ($eventType === 'download' && ! (bool) (optional($file->version)->allow_download ?? $document->allow_download ?? true)) {
            $eventType = 'view';
        }

        ControlledDocumentViewEvent::recordFileAccess(
            $file,
            $user,
            $eventType,
            'library',
            $request->ip(),
            substr((string) $request->userAgent(), 0, 500)
        );

        if (! $file->file_path || ! Storage::disk('public')->exists($file->file_path)) {
            abort(404);
        }

        $downloadName = $file->file_name ?: basename($file->file_path);
        $mime = $file->file_mime ?: 'application/octet-stream';

        if ($eventType === 'download') {
            return Storage::disk('public')->download($file->file_path, $downloadName, [
                'Content-Type' => $mime,
            ]);
        }

        return Storage::disk('public')->response($file->file_path, $downloadName, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="'.$downloadName.'"',
        ]);
    }

    private function assignedDocuments(User $learner)
    {
        $documents = ControlledDocument::query()
            ->with([
                'category:id,name',
                'owner:id,name',
                'audienceRules',
                'currentVersion.files',
                'signatureRequests' => function ($query) use ($learner) {
                    $query->where('user_id', $learner->id);
                },
            ])
            ->where(function ($query) {
                $query->where('publish_status', 1)->orWhere('status', 'active');
            })
            ->orderByDesc('id')
            ->get()
            ->filter(fn (ControlledDocument $document) => $this->userInAudience($learner, $document))
            ->values();

        $fileIds = $documents
            ->flatMap(fn (ControlledDocument $document) => collect(optional($document->currentVersion)->files ?? [])->pluck('id'))
            ->filter()
            ->unique()
            ->values();

        $openedFileIds = $fileIds->isEmpty()
            ? collect()
            : ControlledDocumentViewEvent::query()
                ->where('user_id', $learner->id)
                ->whereIn('document_version_file_id', $fileIds)
                ->whereIn('event_type', ['view', 'download'])
                ->pluck('document_version_file_id')
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->flip();

        return $documents
            ->map(fn (ControlledDocument $document) => $this->libraryItem($document, $learner, $openedFileIds))
            ->all();
    }

    private function libraryItem(ControlledDocument $document, User $learner, $openedFileIds = null): array
    {
        $openedFileIds = collect($openedFileIds ?? []);
        $version = $document->currentVersion;
        $isSignature = $document->isSignatureRequired();
        $updated = optional(optional($version)->published_at ?: $document->updated_at)->format('M j, Y') ?: '—';
        $due = optional($version)->due_date ?: optional($version)->effective_date;
        $effective = optional($due)->format('M j, Y') ?: '—';
        $number = $version ? 'v'.ltrim((string) $version->version_number, 'vV') : '—';
        $files = $this->libraryFiles($version, $openedFileIds);

        if ($isSignature) {
            [$statusLabel, $statusPill, $learnerStatus] = $this->signatureLibraryStatus($document, $learner);
            $icon = 'ti-writing-sign';
            $iconTone = 'purple';
            $classLabel = 'Signature required';
        } else {
            $readAt = null;
            if ($version) {
                $readAt = ControlledDocumentRead::query()
                    ->where('document_version_id', $version->id)
                    ->where('user_id', $learner->id)
                    ->value('read_at');
                if (! $readAt) {
                    $readAt = ControlledDocumentViewEvent::readDatesForVersion($version)->get($learner->id);
                    if ($readAt) {
                        ControlledDocumentRead::remember($version, $learner->id, $readAt);
                    }
                }
            }
            $isRead = ! empty($readAt);
            $isOverdue = ! $isRead && $due && $due->lt(now()->startOfDay());
            $statusLabel = $isRead ? 'Read' : ($isOverdue ? 'Overdue' : 'Unread');
            $statusPill = $isRead ? 'green' : ($isOverdue ? 'red' : 'gray');
            $learnerStatus = $isRead ? 'read' : 'unread';
            $icon = 'ti-file-text';
            $iconTone = 'blue';
            $classLabel = 'Company Document';
        }

        return [
            'id' => $document->id,
            'code' => $document->document_code ?: ('CD-'.$document->id),
            'version' => $number,
            'title' => $document->title ?: 'Untitled document',
            'category' => optional($document->category)->name ?: 'Uncategorized',
            'class' => $classLabel,
            'effective' => $effective,
            'owner' => optional($document->owner)->name ?: '—',
            'icon' => $icon,
            'icon_tone' => $iconTone,
            'updated' => $updated,
            'status_label' => $statusLabel,
            'status_pill' => $statusPill,
            'learner_status' => $learnerStatus,
            'file' => $files[0]['name'] ?? '—',
            'files' => $files,
            'track_read' => ! $isSignature,
        ];
    }

    private function libraryFiles(?ControlledDocumentVersion $version, $openedFileIds)
    {
        if (! $version) {
            return [];
        }

        $files = collect($version->files ?? []);
        if ($files->isEmpty()) {
            $files = ControlledDocumentVersionFile::query()
                ->where('document_version_id', $version->id)
                ->orderBy('sort_order')
                ->get();
        }
        if ($files->isEmpty() && $version->file_path) {
            $created = ControlledDocumentVersionFile::query()->create([
                'document_version_id' => $version->id,
                'file_name' => $version->file_name ?: basename($version->file_path),
                'file_path' => $version->file_path,
                'file_mime' => $version->file_mime,
                'file_size' => $version->file_size,
                'sort_order' => 1,
            ]);
            $files = collect([$created]);
            $version->setRelation('files', $files);
        }

        return $files->map(function ($file) use ($openedFileIds) {
            $id = (int) $file->id;

            return [
                'id' => $id,
                'name' => $file->file_name ?: basename((string) $file->file_path),
                'url' => route('controlled-documents.files.open', $file->id),
                'download_url' => route('controlled-documents.files.open', ['file' => $file->id, 'download' => 1]),
                'opened' => $openedFileIds->has($id),
            ];
        })->values()->all();
    }

    private function signatureLibraryStatus(ControlledDocument $document, User $learner): array
    {
        $request = collect($document->signatureRequests ?? [])->first();
        if (! $request) {
            $request = ControlledDocumentSignatureRequest::query()
                ->where('document_id', $document->id)
                ->where('user_id', $learner->id)
                ->when($document->current_version_id, fn ($query) => $query->where('document_version_id', $document->current_version_id))
                ->first();
        }

        $status = optional($request)->status ?: 'pending';
        if ($status === 'pending' && optional($request)->due_date && $request->due_date->lt(now()->startOfDay())) {
            $status = 'overdue';
        }

        return match ($status) {
            'signed' => ['Signed', 'green', '2'],
            'overdue' => ['Overdue', 'red', '0'],
            default => ['Pending', 'yellow', '1'],
        };
    }

    private function userInAudience(User $user, ControlledDocument $document): bool
    {
        $rules = collect($document->audienceRules ?? []);
        if ($rules->isEmpty()) {
            return false;
        }

        $type = optional($rules->first())->rule_type;
        $values = $rules->pluck('rule_value')->filter(fn ($value) => $value !== null && $value !== '')->values()->all();
        $ids = array_map('intval', $values);

        return match ($type) {
            'all_employees' => in_array((int) $user->learner_type, [1, 2], true),
            'employee_type' => (string) optional($rules->first())->rule_value === '2'
                ? (int) $user->learner_type === 2
                : (int) $user->learner_type === 1,
            'contractor_type' => in_array((int) $user->learner_type, [0, 3], true),
            'site' => (bool) array_intersect($user->siteIdList(), $ids),
            'department' => (bool) array_intersect($user->departmentIdList(), $ids),
            'group' => $ids && $user->groups()->whereIn('groups.id', $ids)->exists(),
            'individual_user' => in_array((int) $user->id, $ids, true),
            default => false,
        };
    }
}
