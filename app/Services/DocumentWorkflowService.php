<?php

namespace App\Services;

use App\Models\ControlledDocument;
use App\Models\ControlledDocumentAuditEvent;
use App\Models\ControlledDocumentVersion;
use App\Models\ControlledDocumentWorkflowApproval;
use App\Models\ControlledDocumentWorkflowHistory;
use App\Models\User;
use App\Support\DocumentWorkflowStatus as Status;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DocumentWorkflowService
{
    public function currentKey(ControlledDocument $document, ?ControlledDocumentVersion $version = null, $owner = null, $final = null): string
    {
        $version = $version ?: $document->currentVersion;
        if ($version && $owner === null && $final === null) {
            if (! $version->relationLoaded('approvals')) {
                $version->load('approvals');
            }
            $approvals = collect($version->approvals ?? []);
            $owner = $approvals->firstWhere('step', 'owner_review');
            $final = $approvals->firstWhere('step', 'final_approval');
        }

        $versionStatus = (string) optional($version)->status;
        $documentStatus = (string) $document->status;
        $ownerStatus = (string) optional($owner)->status;
        $finalStatus = (string) optional($final)->status;

        if ($documentStatus === 'archived' || in_array($versionStatus, ['archived', 'superseded'], true) || $document->archived_at) {
            return Status::ARCHIVED;
        }

        if ($document->isPublished() || optional($version)->published_at) {
            return Status::PUBLISHED;
        }

        if ($versionStatus === 'voided' || $documentStatus === 'voided' || $finalStatus === 'voided') {
            return Status::REJECTED;
        }

        if ($finalStatus === 'rejected' || $versionStatus === 'approval_rework') {
            return Status::APPROVAL_REWORK;
        }

        if ($ownerStatus === 'rejected' || $versionStatus === 'review_rework') {
            return Status::REVIEWER_REWORK;
        }

        if (
            $versionStatus === 'approved'
            || $ownerStatus === 'approved'
            || ((int) $document->review_status === 1 && $finalStatus !== 'approved')
        ) {
            return Status::PENDING_APPROVAL;
        }

        if ($versionStatus === 'in_review') {
            return Status::PENDING_REVIEW;
        }

        return Status::DRAFT;
    }

    public function catalog(): array
    {
        $items = [];
        foreach (Status::labels() as $key => $label) {
            $items[$key] = [
                'label' => $label,
                'description' => '',
                'tone' => Status::tone($key),
            ];
        }

        return $items;
    }

    public function userCan(?User $user, ControlledDocument $document, ?ControlledDocumentVersion $version, string $key, string $action): bool
    {
        if (! $user) {
            return false;
        }
        if ($user->hasAnyRole(['super_admin', 'superadmin', 'admin'])) {
            return true;
        }

        $isOwner = (int) $document->owner_id === (int) $user->id
            || (int) optional($version)->created_by === (int) $user->id
            || (int) $document->created_by === (int) $user->id;
        $isReviewer = (int) optional($version)->owner_reviewer_id === (int) $user->id;
        $isApprover = (int) optional($version)->final_approver_id === (int) $user->id;

        return match ($action) {
            'comment' => ! in_array($key, [Status::PUBLISHED, Status::ARCHIVED, Status::REJECTED], true),
            'send_to_review' => $isOwner && in_array($key, [Status::DRAFT, Status::REVIEWER_REWORK], true),
            'send_to_approval' => ($isReviewer && $key === Status::PENDING_REVIEW)
                || ($isOwner && $key === Status::APPROVAL_REWORK),
            'publish' => $isApprover && $key === Status::PENDING_APPROVAL,
            'send_back' => ($isReviewer && $key === Status::PENDING_REVIEW)
                || ($isApprover && $key === Status::PENDING_APPROVAL),
            'reject' => ($isReviewer && $key === Status::PENDING_REVIEW)
                || ($isApprover && $key === Status::PENDING_APPROVAL),
            'archive' => $user->hasAnyRole(['super_admin', 'superadmin', 'admin', 'manager'])
                && in_array($key, [Status::PUBLISHED, Status::REJECTED], true),
            default => false,
        };
    }

    public function actorRole(User $user, ControlledDocument $document, ?ControlledDocumentVersion $version): string
    {
        if ($user->hasAnyRole(['super_admin', 'superadmin', 'admin'])) {
            return 'Authorized Admin';
        }
        if ((int) optional($version)->final_approver_id === (int) $user->id) {
            return 'Approver';
        }
        if ((int) optional($version)->owner_reviewer_id === (int) $user->id) {
            return 'Reviewer';
        }

        return 'Document Owner';
    }

    public function recordHistory(
        ControlledDocument $document,
        ?ControlledDocumentVersion $version,
        ?string $previous,
        string $next,
        string $action,
        User $user,
        string $comment = ''
    ): ControlledDocumentWorkflowHistory {
        return ControlledDocumentWorkflowHistory::create([
            'document_id' => $document->id,
            'document_version_id' => optional($version)->id ?: $document->current_version_id,
            'previous_status' => $previous,
            'new_status' => $next,
            'action' => $action,
            'performed_by' => $user->id,
            'performed_by_role' => $this->actorRole($user, $document, $version),
            'comment' => $comment !== '' ? $comment : null,
            'created_at' => now(),
        ]);
    }

    public function apply(
        ControlledDocument $document,
        ?ControlledDocumentVersion $version,
        string $action,
        string $comment,
        User $user
    ): string {
        if (! $version) {
            throw ValidationException::withMessages([
                'workflow_action' => 'This document does not have a version to update.',
            ]);
        }

        if (! $version->relationLoaded('approvals')) {
            $version->load('approvals');
        }
        $approvals = collect($version->approvals ?? []);
        $owner = $approvals->firstWhere('step', 'owner_review');
        $final = $approvals->firstWhere('step', 'final_approval');
        $key = $this->currentKey($document, $version, $owner, $final);
        $target = Status::targetForAction($action, $key);

        if (! $target || ! Status::canTransition($key, $target)) {
            throw ValidationException::withMessages([
                'workflow_action' => 'The document status has changed. Please refresh the page and try again.',
            ]);
        }

        if (! $this->userCan($user, $document, $version, $key, $action)) {
            abort(403, 'You are not authorized to perform this action.');
        }

        $userId = (int) $user->id;

        if ($action === 'send_to_review') {
            $version->update(['status' => 'in_review']);
            $document->update(['review_status' => 0, 'publish_status' => 0, 'status' => 'draft']);
            $this->syncApprovalStep($version, 'owner_review', 'pending', $comment !== '' ? $comment : null, $userId, false);
        } elseif ($action === 'send_to_approval') {
            $version->update(['status' => 'approved']);
            $document->update(['review_status' => 1, 'publish_status' => 0, 'status' => 'draft']);
            $this->syncApprovalStep($version, 'owner_review', 'approved', $comment !== '' ? $comment : null, $userId, true);
            $this->syncApprovalStep($version, 'final_approval', 'pending', null, $userId, false);
        } elseif ($action === 'publish') {
            $version->update([
                'status' => 'current',
                'published_by' => $userId,
                'published_at' => $version->published_at ?: now(),
            ]);
            $document->update([
                'review_status' => 1,
                'publish_status' => 1,
                'status' => 'active',
            ]);
            $this->syncApprovalStep($version, 'owner_review', 'approved', null, $userId, true);
            $this->syncApprovalStep($version, 'final_approval', 'approved', $comment !== '' ? $comment : null, $userId, true);
        } elseif ($action === 'send_back') {
            if ($key === Status::PENDING_APPROVAL) {
                $version->update(['status' => 'approval_rework']);
                $document->update(['review_status' => 0, 'publish_status' => 0, 'status' => 'draft']);
                $this->syncApprovalStep($version, 'final_approval', 'rejected', $comment !== '' ? $comment : null, $userId, true);
            } else {
                $version->update(['status' => 'review_rework']);
                $document->update(['review_status' => 0, 'publish_status' => 0, 'status' => 'draft']);
                $this->syncApprovalStep($version, 'owner_review', 'rejected', $comment !== '' ? $comment : null, $userId, true);
            }
        } elseif ($action === 'reject') {
            $version->update(['status' => 'voided']);
            $document->update(['review_status' => 0, 'publish_status' => 0, 'status' => 'draft']);
            if ($key === Status::PENDING_APPROVAL) {
                $this->syncApprovalStep($version, 'final_approval', 'rejected', $comment, $userId, true);
            } else {
                $this->syncApprovalStep($version, 'owner_review', 'rejected', $comment, $userId, true);
            }
        } elseif ($action === 'archive') {
            $version->update(['status' => $version->status === 'current' ? 'archived' : $version->status]);
            $document->update([
                'status' => 'archived',
                'archived_by' => $userId,
                'archived_at' => now(),
            ]);
        }

        $document->refresh();
        $version->refresh();
        $this->recordHistory($document, $version, $key, $target, $action, $user, $comment);

        return $target;
    }

    public function publishThroughWorkflow(ControlledDocument $document, User $user): string
    {
        $version = $document->currentVersion;
        $this->apply($document, $version, 'send_to_review', '', $user);
        $document->refresh()->load('currentVersion.approvals');
        $this->apply($document, $document->currentVersion, 'send_to_approval', '', $user);
        $document->refresh()->load('currentVersion.approvals');

        return $this->apply($document, $document->currentVersion, 'publish', '', $user);
    }

    public function uiState(ControlledDocument $document, ?ControlledDocumentVersion $version = null, $user = null): array
    {
        $version = $version ?: $document->currentVersion;
        $key = $this->currentKey($document, $version);
        $catalog = $this->catalog()[$key] ?? ['label' => $key, 'description' => '', 'tone' => 'gray'];
        $user = $user ?: auth()->user();
        $closed = in_array($key, [Status::PUBLISHED, Status::ARCHIVED, Status::REJECTED], true);

        $forward = match ($key) {
            Status::DRAFT => ['action' => 'send_to_review', 'label' => 'Send for Review'],
            Status::REVIEWER_REWORK => ['action' => 'send_to_review', 'label' => 'Send for Review'],
            Status::PENDING_REVIEW => ['action' => 'send_to_approval', 'label' => 'Send for Approval'],
            Status::APPROVAL_REWORK => ['action' => 'send_to_approval', 'label' => 'Send for Approval'],
            Status::PENDING_APPROVAL => ['action' => 'publish', 'label' => 'Publish'],
            default => null,
        };
        $rework = in_array($key, [Status::PENDING_REVIEW, Status::PENDING_APPROVAL], true)
            ? ['action' => 'send_back', 'label' => 'Request Rework']
            : null;

        if ($forward && ! $this->userCan($user, $document, $version, $key, $forward['action'])) {
            $forward = null;
        }
        if ($rework && ! $this->userCan($user, $document, $version, $key, $rework['action'])) {
            $rework = null;
        }

        $actionNote = $this->actionNote($key, $forward, $rework, $closed);
        $headNote = $this->headNote($forward, $rework, $closed);

        return [
            'key' => $key,
            'slug' => Status::slug($key),
            'label' => $catalog['label'],
            'description' => $catalog['description'],
            'locked' => $closed,
            'closed' => $closed,
            'can_comment' => false,
            'rework' => $rework,
            'reject' => null,
            'archive' => null,
            'forward' => $forward,
            'action_note' => $actionNote,
            'head_note' => $headNote,
            'version_label' => $this->formatVersionLabel(optional($version)->version_number),
        ];
    }

    private function actionNote(string $key, ?array $forward, ?array $rework, bool $closed): string
    {
        if ($closed) {
            return match ($key) {
                Status::PUBLISHED => 'This document is published. Notes and status updates are closed.',
                Status::ARCHIVED => 'This document is archived. Notes and status updates are closed.',
                Status::REJECTED => 'This workflow was rejected. Notes and status updates are closed.',
                default => 'Notes and status updates are closed.',
            };
        }

        if (in_array($key, [Status::REVIEWER_REWORK, Status::APPROVAL_REWORK], true)) {
            return 'A message has been received from the reviewer or approver requesting that the document be rechecked. Please review the document carefully and follow the comments or instructions provided. Make all required corrections, and once the changes are completed, submit the document again for the next step in the approval process.';
        }

        if (in_array($key, [Status::DRAFT, Status::PENDING_REVIEW, Status::PENDING_APPROVAL], true)) {
            return 'Add a message here to provide any important comments, instructions, or additional information related to the document. This message can be used when submitting the document for review or approval, requesting corrections or rework, or publishing the document as the final approved version.';
        }

        $parts = [];
        if ($forward) {
            $nextKey = Status::targetForAction($forward['action'], $key);
            $next = $nextKey ? Status::label($nextKey) : '';
            $verb = strtolower((string) ($forward['label'] ?? 'continue'));
            $parts[] = $next !== ''
                ? 'Add a note, then '.$verb.' to move to '.$next.'.'
                : 'Add a note, then '.$verb.'.';
        }
        if ($rework) {
            $parts[] = $forward
                ? 'To send it back, add a note and request rework.'
                : 'Add a note and request rework.';
        }

        return implode(' ', $parts);
    }

    private function headNote(?array $forward, ?array $rework, bool $closed): string
    {
        if ($closed) {
            return 'This workflow is closed.';
        }
        if ($rework && $forward) {
            return 'A note is required for every status change, including Request Rework.';
        }
        if ($rework) {
            return 'A note is required when you request rework.';
        }
        if ($forward) {
            return 'A note is required when you '.$forward['label'].'.';
        }

        return 'A note is required before you change the status.';
    }

    public function formButtons(?ControlledDocument $document): array
    {
        $key = $document ? $this->currentKey($document) : Status::DRAFT;

        return match ($key) {
            Status::REVIEWER_REWORK => [
                'save_label' => 'Save',
                'save_action' => 'draft',
                'submit_label' => 'Save & Resubmit for Review',
                'submit_action' => 'send_for_review',
            ],
            Status::APPROVAL_REWORK => [
                'save_label' => 'Save',
                'save_action' => 'draft',
                'submit_label' => 'Save & Resubmit for Approval',
                'submit_action' => 'resubmit_approval',
            ],
            default => [
                'save_label' => 'Save as Draft',
                'save_action' => 'draft',
                'submit_label' => 'Save & Send for Review',
                'submit_action' => 'send_for_review',
            ],
        };
    }

    public function historyItems(ControlledDocument $document, ?ControlledDocumentVersion $version = null): array
    {
        $rows = ControlledDocumentWorkflowHistory::query()
            ->with(['actor:id,name', 'version:id,version_number'])
            ->where('document_id', $document->id)
            ->orderBy('id')
            ->get();

        if ($rows->isEmpty()) {
            $version = $version ?: $document->currentVersion;
            $key = $this->currentKey($document, $version);

            return [$this->historyCard(
                $key,
                'current',
                optional(optional($version)->created_at)->format('M j, Y'),
                optional(optional($version)->creator)->name,
                null,
                null,
                optional($version)->version_number
            )];
        }

        $lastId = $rows->last()->id;

        return $rows->map(function (ControlledDocumentWorkflowHistory $row) use ($lastId, $document, $version) {
            $state = 'done';
            if ((int) $row->id === (int) $lastId) {
                $state = match ($row->new_status) {
                    Status::REJECTED => 'terminated',
                    Status::ARCHIVED => 'archived',
                    default => 'current',
                };
            }

            return $this->historyCard(
                $row->new_status,
                $state,
                optional($row->created_at)->format('M j, Y'),
                optional($row->actor)->name,
                $row->performed_by_role,
                $row->comment,
                optional($row->version)->version_number ?: optional($version ?: $document->currentVersion)->version_number
            );
        })->values()->all();
    }

    public function handleAction(ControlledDocument $document, User $user, string $action, string $comment, ?string $ip = null): array
    {
        $version = $document->currentVersion;
        $currentKey = $this->currentKey($document, $version);

        if (Status::commentRequired($action) && $comment === '') {
            $message = match ($action) {
                'reject' => 'Please provide a rejection reason.',
                'send_back' => 'Please provide a reason for requesting rework.',
                default => 'Please add a note before changing the status.',
            };
            throw ValidationException::withMessages(['comment' => $message]);
        }

        if (in_array($currentKey, [Status::PUBLISHED, Status::ARCHIVED], true) && $action !== 'archive') {
            throw ValidationException::withMessages([
                'workflow_action' => 'This document is published. Notes and status updates are closed.',
            ]);
        }
        if ($currentKey === Status::REJECTED && ! in_array($action, ['archive', 'comment'], true)) {
            throw ValidationException::withMessages([
                'workflow_action' => 'This workflow has been rejected and cannot be updated.',
            ]);
        }

        $statusKey = $currentKey;
        $event = null;
        $notesClosed = in_array($currentKey, [Status::PUBLISHED, Status::ARCHIVED], true);
        DB::transaction(function () use ($document, $version, $action, $comment, $user, $ip, $notesClosed, &$statusKey, &$event) {
            if ($action !== 'comment') {
                $statusKey = $this->apply($document, $version, $action, $comment, $user);
                $document->refresh();
                $document->load(['currentVersion.approvals']);
                $version = $document->currentVersion;
            }

            if ($notesClosed || ($comment === '' && $action !== 'comment')) {
                return;
            }

            $event = ControlledDocumentAuditEvent::create([
                'document_id' => $document->id,
                'document_version_id' => $document->current_version_id,
                'event_type' => 'comment',
                'actor_type' => 'user',
                'actor_id' => $user->id,
                'metadata_json' => [
                    'comment' => $comment,
                    'status' => Status::slug($statusKey),
                    'action' => $action,
                    'version' => optional($version)->version_number,
                ],
                'ip_address' => $ip,
                'created_at' => now(),
            ]);
            $event->load(['actor:id,name', 'version:id,version_number']);
        });

        $document->refresh()->load([
            'currentVersion.approvals.actor:id,name',
            'currentVersion.creator:id,name',
            'currentVersion.publisher:id,name',
            'currentVersion.ownerReviewer:id,name',
            'currentVersion.finalApprover:id,name',
        ]);

        return [
            'comment' => $event ? $this->commentCard($event) : null,
            'workflow' => $this->uiState($document, $document->currentVersion, $user),
            'status_history' => $this->historyItems($document, $document->currentVersion),
        ];
    }

    public function commentCard(ControlledDocumentAuditEvent $event): array
    {
        $name = optional($event->actor)->name ?: 'User';
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $initials = collect($parts)->take(2)->map(function ($part) {
            return mb_strtoupper(mb_substr($part, 0, 1));
        })->implode('');
        $meta = is_array($event->metadata_json) ? $event->metadata_json : [];
        $action = (string) ($meta['action'] ?? '');
        $resultStatus = strtoupper(str_replace('-', '_', (string) ($meta['status'] ?? '')));
        $label = Status::label($resultStatus !== '' ? $resultStatus : Status::DRAFT);
        $class = Status::slug($resultStatus !== '' ? $resultStatus : Status::DRAFT);

        $versionNumber = optional($event->version)->version_number ?: ($meta['version'] ?? null);
        $versionLabel = $this->formatVersionLabel($versionNumber !== null && $versionNumber !== '' ? (string) $versionNumber : null);

        return [
            'id' => (int) $event->id,
            'name' => $name,
            'initials' => $initials !== '' ? $initials : 'U',
            'text' => (string) ($meta['comment'] ?? ''),
            'time' => optional($event->created_at)->diffForHumans() ?: 'Just now',
            'color' => '#d22730',
            'status' => $class,
            'status_label' => $label,
            'status_class' => $class,
            'version_label' => $versionLabel,
            'action' => $action,
        ];
    }

    private function historyCard(string $key, string $state, ?string $date, ?string $actor, ?string $role, ?string $comment, ?string $versionNumber = null): array
    {
        $note = match ($state) {
            'current' => 'Current',
            'terminated' => 'Terminated',
            'archived' => 'Archived',
            default => 'Completed',
        };
        $meta = implode(' · ', array_filter([
            $date,
            $actor,
            $role && $actor ? $role : null,
            $note,
        ]));
        $label = Status::label($key);
        $version = $this->formatVersionLabel($versionNumber);

        return [
            'key' => $key,
            'card_title' => $version !== '' ? $version.' '.$label : $label,
            'description' => '',
            'card_meta' => $meta ?: $note,
            'tone' => Status::slug($key),
            'state' => $state,
        ];
    }

    private function formatVersionLabel(?string $versionNumber): string
    {
        $versionNumber = trim((string) $versionNumber);
        if ($versionNumber === '') {
            return '';
        }

        return 'v'.ltrim($versionNumber, 'vV');
    }

    private function syncApprovalStep(
        ControlledDocumentVersion $version,
        string $step,
        string $status,
        ?string $comments,
        int $userId,
        bool $acted
    ): void {
        $assigned = $step === 'owner_review' ? $version->owner_reviewer_id : $version->final_approver_id;
        $row = ControlledDocumentWorkflowApproval::query()
            ->where('document_version_id', $version->id)
            ->where('step', $step)
            ->first();
        $payload = [
            'assigned_to' => $assigned,
            'status' => $status,
        ];
        if ($comments !== null) {
            $payload['comments'] = $comments;
        }
        if ($acted) {
            $payload['acted_by'] = $userId;
            $payload['acted_at'] = now();
        } else {
            $payload['acted_by'] = null;
            $payload['acted_at'] = null;
        }
        if ($row) {
            $row->update($payload);

            return;
        }

        ControlledDocumentWorkflowApproval::create(array_merge($payload, [
            'document_version_id' => $version->id,
            'step' => $step,
            'sort_order' => $step === 'owner_review' ? 1 : 2,
        ]));
    }
}
