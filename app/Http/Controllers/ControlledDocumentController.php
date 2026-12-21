<?php

namespace App\Http\Controllers;

use App\Models\ControlledDocument;
use App\Models\ControlledDocumentAudienceRule;
use App\Models\ControlledDocumentAudienceSnapshot;
use App\Models\ControlledDocumentAuditEvent;
use App\Models\ControlledDocumentCategory;
use App\Models\ControlledDocumentNotificationLog;
use App\Models\ControlledDocumentRead;
use App\Models\ControlledDocumentReviewCycle;
use App\Models\ControlledDocumentSignature;
use App\Models\ControlledDocumentSignatureRequest;
use App\Models\ControlledDocumentUpdateHistory;
use App\Models\ControlledDocumentVersion;
use App\Models\ControlledDocumentVersionFile;
use App\Models\ControlledDocumentViewEvent;
use App\Models\ControlledDocumentWorkflowApproval;
use App\Models\ControlledDocumentWorkflowHistory;
use App\Services\DocumentWorkflowService;
use App\Support\DocumentWorkflowStatus;
use App\Models\Department;
use App\Models\Group;
use App\Models\TrainingLocation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class ControlledDocumentController extends Controller
{
    public const AUDIENCE_OPTIONS = [
        'all_employees' => ['All employees', 'all_employees', null],
        'hourly_employees' => ['Hourly employees', 'employee_type', '2'],
        'salaried_employees' => ['Salaried employees', 'employee_type', '1'],
        'contractors' => ['Contractors', 'contractor_type', '0'],
        'sites' => ['Sites', 'site', null],
        'departments' => ['Departments', 'department', null],
        'groups' => ['Groups', 'group', null],
        'individual_users' => ['Individual users', 'individual_user', null],
    ];

    private const WORKFLOW_COMMENTS_PREVIEW = 4;

    private array $repositoryRowMetaCache = [];

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->repositoryDataTable($request);
        }

        $categories = ControlledDocumentCategory::query()
            ->where('status', 1)
            ->orderBy('name')
            ->get(['id', 'name']);

        $stats = ControlledDocument::dashboardStats();

        return view('document-new.document-new-dashboard', compact('categories', 'stats'));
    }

    public function create()
    {
        return view('document-new.document-new-html', array_merge($this->formLookups(), [
            'page_title' => 'Create a controlled document',
            'formWorkflow' => $this->workflowService()->formButtons(null),
        ]));
    }

    public function workflow()
    {
        return view('document-new.workflow.index', array_merge(
            ['stats' => ControlledDocument::dashboardStats()],
            $this->workflowBoardData()
        ));
    }

    public function signatureMatrices()
    {
        return view('document-new.signature-matrices.index', [
            'stats' => ControlledDocument::dashboardStats(),
        ]);
    }

    public function edit($id)
    {
        $document = ControlledDocument::query()
            ->with([
                'currentVersion.files',
                'audienceRules',
            ])
            ->findOrFail($id);

        $version = $document->currentVersion;
        if ($version && $version->file_path && $version->files->isEmpty()) {
            ControlledDocumentVersionFile::create([
                'document_version_id' => $version->id,
                'file_name' => $version->file_name ?: basename($version->file_path),
                'file_path' => $version->file_path,
                'file_mime' => $version->file_mime,
                'file_size' => $version->file_size,
                'sort_order' => 1,
            ]);
            $document->load('currentVersion.files');
        }

        [$selectedAudience, $selectedTargetIds] = $this->audienceFromRules($document->audienceRules);

        $lookups = $this->formLookups();
        if ($document->category_id && ! $lookups['categories']->contains('id', $document->category_id)) {
            $currentCategory = ControlledDocumentCategory::query()->find($document->category_id);
            if ($currentCategory) {
                $lookups['categories']->prepend($currentCategory);
            }
        }

        if ($document->isLockedForEdit()) {
            return redirect()->route('admin.document.show', $document->id);
        }

        return view('document-new.document-new-html', array_merge($lookups, [
            'document' => $document,
            'page_title' => 'Edit a controlled document',
            'selectedAudience' => $selectedAudience,
            'selectedTargetIds' => $selectedTargetIds,
            'formWorkflow' => $this->workflowService()->formButtons($document),
        ]));
    }

    public function show($id)
    {
        return view('document-new.document-new-show', $this->documentPageData($id));
    }

    public function show_detail($id)
    {
        return view('document-new.show-detail', $this->documentPageData($id));
    }

    public function history($id)
    {
        $document = ControlledDocument::query()->findOrFail($id);

        $histories = ControlledDocumentUpdateHistory::query()
            ->with('user:id,name')
            ->where('document_id', $document->id)
            ->latest('id')
            ->limit(50)
            ->get()
            ->map(function ($history) {
                $fieldLabel = $history->field_label ?: 'this document';

                return [
                    'user' => optional($history->user)->name ?: 'Unknown user',
                    'field' => $history->field,
                    'field_label' => $fieldLabel,
                    'card_title' => 'Updated '.$fieldLabel,
                    'card_meta' => trim((optional($history->user)->name ?: 'Unknown user').' · '.(optional($history->created_at)->format('M j, Y g:i A') ?: '')),
                    'created_at' => optional($history->created_at)->format('M j, Y g:i A'),
                ];
            });

        return response()->json([
            'success' => true,
            'title' => $document->title,
            'description' => $document->description,
            'histories' => $histories,
        ]);
    }

    public function versions($id)
    {
        $document = ControlledDocument::query()
            ->with([
                'category:id,name',
                'owner:id,name',
                'currentVersion',
                'versions' => function ($query) {
                    $query->with(['creator:id,name', 'publisher:id,name', 'approvals'])->orderByDesc('id');
                },
                'audienceRules',
            ])
            ->findOrFail($id);

        $this->appendAudienceLabels(collect([$document]));
        $locked = $document->isLockedForEdit();
        $current = $document->currentVersion;

        return response()->json([
            'success' => true,
            'document' => [
                'id' => $document->id,
                'title' => $document->title,
                'code' => $document->document_code ?: 'Draft',
                'category' => optional($document->category)->name ?: '—',
                'owner' => optional($document->owner)->name ?: 'Unassigned',
                'classification' => $document->classification === 'signature_required' ? 'Signature Required Document' : 'Company Document',
                'audience' => $document->audience_label ?? '—',
                'version' => 'v'.ltrim((string) optional($current)->version_number, 'vV'),
                'effective' => optional(optional($current)->effective_date)->format('M j, Y') ?: '—',
                'review_date' => optional(optional($current)->review_date)->format('M j, Y') ?: '—',
                'locked' => $locked,
                'edit_url' => $locked
                    ? route('admin.document.show_detail', $document->id)
                    : route('admin.document.edit', $document->id),
                'report_url' => route('admin.document.show_detail', $document->id),
                'create_url' => route('admin.document.versions.store', $document->id),
                'can_create_version' => $document->canCreateNewVersion(),
                'classification_key' => $document->classification,
                'current_files' => $this->detailFiles($current)->map(function ($file) {
                    $path = (string) ($file->file_path ?? '');

                    return [
                        'name' => $file->file_name ?: basename($path),
                        'url' => $path !== '' ? asset('storage/'.$path) : null,
                    ];
                })->values(),
                'next_version' => $this->nextVersionNumber($document),
                'workflow_step' => $this->workflowStep($document, $current),
                'outstanding_count' => $this->outstandingCount($current),
            ],
            'versions' => $document->versions->map(function ($version) use ($document) {
                return $this->versionListItem($document, $version);
            })->values(),
        ]);
    }

    public function storeVersion(Request $request, $id)
    {
        $document = ControlledDocument::query()
            ->with(['currentVersion.files', 'audienceRules'])
            ->findOrFail($id);

        $current = $document->currentVersion;
        if (! $current) {
            throw ValidationException::withMessages([
                'version_number' => 'This document does not have a version to copy.',
            ]);
        }

        if (! $document->canCreateNewVersion()) {
            throw ValidationException::withMessages([
                'version_number' => 'A new version can only be created after the document is published.',
            ]);
        }

        $validated = $request->validate([
            'version_number' => 'required|string|max:50',
            'change_summary' => 'nullable|string|max:2000',
            'require_resign' => 'nullable|boolean',
            'document_files' => 'required|array|min:1',
            'document_files.*' => 'file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,mp4|max:10240',
        ], [
            'version_number.required' => 'Please enter a version number.',
            'document_files.required' => 'Please upload at least one replacement file.',
            'document_files.min' => 'Please upload at least one replacement file.',
            'document_files.*.mimes' => 'Each file must be a PDF, Word, PowerPoint, Excel, image or MP4 file.',
            'document_files.*.max' => 'Each file must not exceed 10MB.',
        ]);

        $versionNumber = $this->normalizeVersionNumber($validated['version_number']);
        if ($versionNumber === '') {
            throw ValidationException::withMessages([
                'version_number' => 'Please enter a valid version number.',
            ]);
        }

        $exists = ControlledDocumentVersion::query()
            ->where('document_id', $document->id)
            ->where('version_number', $versionNumber)
            ->exists();
        if ($exists) {
            throw ValidationException::withMessages([
                'version_number' => 'This version number already exists for the document.',
            ]);
        }

        $userId = auth()->id();
        $user = $request->user();
        $requireResign = $document->classification === 'signature_required' && $request->boolean('require_resign');
        $ip = $request->ip();
        $changeSummary = $validated['change_summary'] ?? null;
        $uploadedFiles = array_values(array_filter($request->file('document_files', []) ?: []));
        $isCompanyDocument = $document->classification === 'company_document';

        DB::transaction(function () use ($document, $current, $versionNumber, $userId, $user, $requireResign, $changeSummary, $ip, $uploadedFiles, $isCompanyDocument) {
            $newVersion = $current->replicate([
                'published_by',
                'published_at',
                'superseded_by',
                'superseded_at',
            ]);
            $newVersion->version_number = $versionNumber;
            $newVersion->version_label = 'Working draft';
            $newVersion->status = 'draft';
            $newVersion->change_summary = $changeSummary;
            $newVersion->require_re_signature = $requireResign;
            $newVersion->published_by = null;
            $newVersion->published_at = null;
            $newVersion->superseded_by = null;
            $newVersion->superseded_at = null;
            $newVersion->due_date = $newVersion->due_date ?: $newVersion->effective_date;
            $newVersion->created_by = $userId;
            $newVersion->save();

            if (! $uploadedFiles) {
                throw ValidationException::withMessages([
                    'document_files' => 'Please upload at least one replacement file.',
                ]);
            }

            $this->attachUploadedFilesToVersion($newVersion, $uploadedFiles);
            $this->copyAudienceRulesToVersion($document, $current->id, $newVersion->id, $userId);

            ControlledDocumentWorkflowApproval::create([
                'document_version_id' => $newVersion->id,
                'step' => 'owner_review',
                'assigned_to' => $newVersion->owner_reviewer_id,
                'status' => 'pending',
                'sort_order' => 1,
            ]);
            ControlledDocumentWorkflowApproval::create([
                'document_version_id' => $newVersion->id,
                'step' => 'final_approval',
                'assigned_to' => $newVersion->final_approver_id,
                'status' => 'pending',
                'sort_order' => 2,
            ]);

            $current->update([
                'status' => 'superseded',
                'superseded_by' => $newVersion->id,
                'superseded_at' => now(),
            ]);

            $document->update([
                'current_version_id' => $newVersion->id,
                'status' => 'draft',
                'publish_status' => 0,
                'review_status' => 0,
            ]);

            $fromNumber = $this->normalizeVersionNumber((string) $current->version_number);
            ControlledDocumentUpdateHistory::create([
                'document_id' => $document->id,
                'document_version_id' => $newVersion->id,
                'user_id' => $userId,
                'field' => 'version',
                'field_label' => 'document version from "'.$fromNumber.'" to "'.$versionNumber.'"',
                'created_at' => now(),
            ]);

            ControlledDocumentAuditEvent::create([
                'document_id' => $document->id,
                'document_version_id' => $newVersion->id,
                'event_type' => 'uploaded',
                'actor_type' => 'user',
                'actor_id' => $userId,
                'metadata_json' => [
                    'change_summary' => $changeSummary,
                    'from_version' => $current->version_number,
                    'to_version' => $versionNumber,
                ],
                'ip_address' => $ip,
                'created_at' => now(),
            ]);

            $document->current_version_id = $newVersion->id;
            $newVersion->load('approvals');
            $document->setRelation('currentVersion', $newVersion);

            if ($isCompanyDocument) {
                $this->workflowService()->publishThroughWorkflow($document, $user);
            } else {
                $this->workflowService()->apply($document, $newVersion, 'send_to_review', '', $user);
            }
        });

        return response()->json([
            'success' => true,
            'msg' => $isCompanyDocument
                ? 'New document version created and published successfully.'
                : 'New document version created and sent for review.',
            'redirect' => route('admin.document.dashboard'),
        ]);
    }

    public function review(Request $request, $id)
    {
        $document = ControlledDocument::query()
            ->with('currentVersion')
            ->findOrFail($id);

        if ($document->isReviewed()) {
            throw ValidationException::withMessages([
                'review_description' => 'This document has already been marked as reviewed.',
            ]);
        }

        $validated = $request->validate([
            'review_description' => 'required|string|max:5000',
        ], [
            'review_description.required' => 'Please add a review description.',
        ]);

        $version = $document->currentVersion;
        $userId = auth()->id();

        DB::transaction(function () use ($document, $version, $validated, $userId, $request) {
            $document->update(['review_status' => 1, 'publish_status' => 0, 'status' => 'draft']);

            if ($version) {
                $version->update(['status' => 'approved']);
                $this->syncApprovalStep($version, 'owner_review', 'approved', $validated['review_description'], $userId, true);
                $this->syncApprovalStep($version, 'final_approval', 'pending', null, $userId, false);

                ControlledDocumentAuditEvent::create([
                    'document_id' => $document->id,
                    'document_version_id' => $version->id,
                    'event_type' => 'approved',
                    'actor_type' => 'user',
                    'actor_id' => $userId,
                    'metadata_json' => ['review_description' => $validated['review_description']],
                    'ip_address' => $request->ip(),
                    'created_at' => now(),
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'msg' => 'Document marked as reviewed successfully.',
            'redirect' => route('admin.document.show', $document->id),
        ]);
    }

    private function workflowService(): DocumentWorkflowService
    {
        return app(DocumentWorkflowService::class);
    }

    public function storeComment(Request $request, $id)
    {
        $document = ControlledDocument::query()
            ->with(['currentVersion.approvals', 'currentVersion.creator:id,name'])
            ->findOrFail($id);
        $action = $request->input('workflow_action', 'comment') ?: 'comment';
        $action = match ($request->route()?->getName()) {
            'admin.document.workflow.submit-review' => 'send_to_review',
            'admin.document.workflow.review-rework', 'admin.document.workflow.approval-rework' => 'send_back',
            'admin.document.workflow.send-approval' => 'send_to_approval',
            'admin.document.workflow.publish' => 'publish',
            'admin.document.workflow.reject' => 'reject',
            'admin.document.workflow.archive' => 'archive',
            default => $action,
        };
        $validated = $request->validate([
            'comment' => 'nullable|string|max:5000',
            'workflow_action' => 'nullable|string|in:comment,send_to_review,send_to_approval,send_back,reject,publish,archive',
        ]);
        $comment = trim((string) ($validated['comment'] ?? ''));

        try {
            $payload = $this->workflowService()->handleAction($document, $request->user(), $action, $comment, $request->ip());
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            abort($e->getStatusCode(), $e->getMessage() ?: 'You are not authorized to perform this action.');
        }

        return response()->json(array_merge(['success' => true], $payload));
    }

    private function workflowStatusSlug(string $key): string
    {
        return strtolower(str_replace('_', '-', $key));
    }

    private function userCanManageWorkflow(?User $user, ControlledDocument $document, ?ControlledDocumentVersion $version, string $key, string $action): bool
    {
        if (! $user) {
            return false;
        }
        if ($user->hasAnyRole(['super_admin', 'superadmin', 'admin'])) {
            return true;
        }

        $isOwner = (int) $document->owner_id === (int) $user->id
            || (int) optional($version)->created_by === (int) $user->id;
        $isReviewer = (int) optional($version)->owner_reviewer_id === (int) $user->id;
        $isApprover = (int) optional($version)->final_approver_id === (int) $user->id;

        if ($action === 'comment') {
            return ! in_array($key, ['PUBLISHED', 'ARCHIVED'], true);
        }

        return match ($action) {
            'send_to_review' => $isOwner && in_array($key, ['DRAFT', 'REVIEWER_REWORK'], true),
            'send_to_approval' => (
                (($isOwner || $isReviewer) && $key === 'PENDING_REVIEW')
                || (($isOwner || $isApprover) && $key === 'APPROVAL_REWORK')
            ),
            'publish' => $isApprover && $key === 'PENDING_APPROVAL',
            'send_back' => ! in_array($key, ['PUBLISHED', 'ARCHIVED'], true)
                && ($isOwner || $isReviewer || $isApprover),
            'reject' => ($isReviewer && $key === 'PENDING_REVIEW') || ($isApprover && $key === 'PENDING_APPROVAL'),
            default => false,
        };
    }

    private function applyWorkflowAction(
        ControlledDocument $document,
        ?ControlledDocumentVersion $version,
        string $action,
        string $comment,
        int $userId
    ): string {
        $user = auth()->user() ?: User::query()->find($userId);
        if (! $user) {
            abort(403, 'You are not authorized to perform this action.');
        }

        return $this->workflowService()->apply($document, $version, $action, $comment, $user);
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

    private function workflowUiState(ControlledDocument $document, ?ControlledDocumentVersion $version, $user = null): array
    {
        return $this->workflowService()->uiState($document, $version, $user);
    }

    public function store(Request $request)
    {
        $validated = $this->validateDocumentRequest($request, false);

        try {
            $document = DB::transaction(function () use ($request, $validated) {
                $files = $request->file('document_files', []);
                if (! is_array($files)) {
                    $files = $files ? [$files] : [];
                }
                $files = array_values(array_filter($files));
                if ($files === []) {
                    throw ValidationException::withMessages([
                        'document_files' => 'Please upload at least one file.',
                    ]);
                }

                Storage::disk('public')->makeDirectory('controlled-documents');

                $storedFiles = [];
                foreach ($files as $index => $file) {
                    $path = $file->store('controlled-documents', 'public');
                    if (! $path) {
                        throw ValidationException::withMessages([
                            'document_files' => 'Unable to save the uploaded file. Check storage/app/public permissions and that php artisan storage:link has been run.',
                        ]);
                    }
                    $storedFiles[] = [
                        'file_name' => $file->getClientOriginalName(),
                        'file_path' => $path,
                        'file_mime' => $file->getClientMimeType(),
                        'file_size' => $file->getSize(),
                        'sort_order' => $index + 1,
                    ];
                }
                $primaryFile = $storedFiles[0];
                $userId = auth()->id();
                $signatureRequired = $validated['classification'] === 'signature_required';
                $publishImmediately = $request->boolean('publish_immediately');
                $isPublish = $request->input('save_action') === 'publish';
                $sendForReview = $this->isSendForReviewSave($request);
                $resubmitApproval = $this->isResubmitApprovalSave($request);

                $document = ControlledDocument::create([
                    'document_code' => ControlledDocument::nextDocumentCode(),
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'category_id' => $validated['category_id'],
                    'classification' => $validated['classification'],
                    'status' => 'draft',
                    'review_status' => 0,
                    'publish_status' => 0,
                    'owner_id' => $validated['owner_id'],
                    'source_type' => $validated['source'],
                    'allow_download' => true,
                    'created_by' => $userId,
                ]);

                $version = ControlledDocumentVersion::create([
                    'document_id' => $document->id,
                    'version_number' => '1.0',
                    'version_label' => 'Initial draft',
                    'status' => 'draft',
                    'classification' => $validated['classification'],
                    'source_type' => $validated['source'],
                    'file_name' => $primaryFile['file_name'],
                    'file_path' => $primaryFile['file_path'],
                    'file_mime' => $primaryFile['file_mime'],
                    'file_size' => $primaryFile['file_size'],
                    'effective_date' => $validated['effective_date'] ?? null,
                    'review_date' => $validated['next_review_date'] ?? null,
                    'due_date' => $validated['effective_date'] ?? null,
                    'owner_reviewer_id' => $validated['owner_reviewer_id'],
                    'final_approver_id' => $validated['final_approver_id'],
                    'publish_immediately' => $publishImmediately,
                    'create_signature_tasks' => $signatureRequired,
                    'allow_download' => true,
                    'hourly_signing_enabled' => $signatureRequired,
                    'allow_account_esign' => true,
                    'allow_employee_number_sign' => $signatureRequired,
                    'allow_facilitator_sign' => $signatureRequired,
                    'signature_methods' => $signatureRequired
                        ? ['typed_name', 'checkbox', 'drawn', 'signature_pad', 'facilitator_attestation']
                        : null,
                    'published_by' => null,
                    'published_at' => null,
                    'created_by' => $userId,
                ]);

                $document->update(['current_version_id' => $version->id]);

                foreach ($storedFiles as $storedFile) {
                    ControlledDocumentVersionFile::create([
                        'document_version_id' => $version->id,
                        'file_name' => $storedFile['file_name'],
                        'file_path' => $storedFile['file_path'],
                        'file_mime' => $storedFile['file_mime'],
                        'file_size' => $storedFile['file_size'],
                        'sort_order' => $storedFile['sort_order'],
                    ]);
                }

                $targetIds = $this->audienceTargetIds($validated);
                $this->storeAudienceRules(
                    $document->id,
                    $version->id,
                    $validated['audience'],
                    $targetIds,
                    $signatureRequired,
                    $userId
                );

                $version->update([
                    'audience_preview_count' => $this->audienceUserCount($validated['audience'], $targetIds),
                ]);

                ControlledDocumentWorkflowApproval::create([
                    'document_version_id' => $version->id,
                    'step' => 'owner_review',
                    'assigned_to' => $validated['owner_reviewer_id'],
                    'status' => 'pending',
                    'sort_order' => 1,
                ]);

                ControlledDocumentWorkflowApproval::create([
                    'document_version_id' => $version->id,
                    'step' => 'final_approval',
                    'assigned_to' => $validated['final_approver_id'],
                    'status' => 'pending',
                    'sort_order' => 2,
                ]);

                if (! empty($validated['next_review_date'])) {
                    ControlledDocumentReviewCycle::create([
                        'document_id' => $document->id,
                        'document_version_id' => $version->id,
                        'owner_id' => $validated['owner_id'],
                        'review_due_date' => $validated['next_review_date'],
                        'status' => 'upcoming',
                    ]);
                }

                ControlledDocumentAuditEvent::create([
                    'document_id' => $document->id,
                    'document_version_id' => $version->id,
                    'event_type' => $isPublish ? 'published' : 'uploaded',
                    'actor_type' => 'user',
                    'actor_id' => $userId,
                    'metadata_json' => [
                        'title' => $document->title,
                        'document_code' => $document->document_code,
                        'classification' => $document->classification,
                        'audience' => $validated['audience'],
                        'audience_targets' => $targetIds,
                    ],
                    'ip_address' => $request->ip(),
                    'created_at' => now(),
                ]);

                $this->workflowService()->recordHistory(
                    $document,
                    $version,
                    null,
                    DocumentWorkflowStatus::DRAFT,
                    'create',
                    $request->user(),
                    ''
                );

                if ($isPublish) {
                    $this->workflowService()->publishThroughWorkflow($document->fresh(), $request->user());
                } elseif ($sendForReview) {
                    $version->load('approvals');
                    $this->applyWorkflowAction($document, $version, 'send_to_review', '', (int) $userId);
                } elseif ($resubmitApproval) {
                    $version->load('approvals');
                    $this->applyWorkflowAction($document, $version, 'send_to_approval', '', (int) $userId);
                }

                return $document;
            });
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Illuminate\Database\QueryException $e) {
            report($e);

            throw ValidationException::withMessages([
                'title' => 'Document could not be saved to the database. On the live server run php artisan migrate and confirm the controlled document tables exist.',
            ]);
        } catch (\Throwable $e) {
            report($e);

            throw ValidationException::withMessages([
                'title' => app()->hasDebugModeEnabled()
                    ? $e->getMessage()
                    : 'Document not created, please try again.',
            ]);
        }

        return response()->json([
            'success' => true,
            'msg' => $this->documentSaveMessage($request, false),
            'redirect' => route('admin.document.dashboard'),
        ]);
    }

    public function update(Request $request, $id)
    {
        $document = ControlledDocument::query()
            ->with(['currentVersion.files', 'audienceRules', 'category:id,name', 'owner:id,name'])
            ->findOrFail($id);

        if ($document->isLockedForEdit()) {
            throw ValidationException::withMessages([
                'title' => 'Documents in review, published, or already reviewed cannot be edited.',
            ]);
        }

        $version = $document->currentVersion;
        if (! $version) {
            throw ValidationException::withMessages([
                'title' => 'This document does not have a version to update.',
            ]);
        }

        $validated = $this->validateDocumentRequest($request, true);
        $removedFileIds = array_values(array_unique(array_map('intval', $request->input('removed_file_ids', []))));

        try {
            DB::transaction(function () use ($request, $validated, $document, $version, $removedFileIds) {
                $userId = auth()->id();
                $signatureRequired = $validated['classification'] === 'signature_required';
                $publishImmediately = $request->boolean('publish_immediately');
                $isPublish = $request->input('save_action') === 'publish';
                $sendForReview = $this->isSendForReviewSave($request);
                $resubmitApproval = $this->isResubmitApprovalSave($request);
                $reviewStatus = (int) $document->review_status;
                $targetIds = $this->audienceTargetIds($validated);
                [$oldAudienceKey, $oldTargetIds] = $this->audienceFromRules($document->audienceRules);
                $oldSnapshot = $this->documentHistorySnapshot(
                    $document,
                    $version,
                    $oldAudienceKey,
                    $oldTargetIds,
                    $version->files->pluck('file_name')->sort()->implode(', ')
                );

                $keptFiles = $version->files->whereNotIn('id', $removedFileIds);
                $newUploads = $request->file('document_files', []) ?: [];
                if ($keptFiles->isEmpty() && count($newUploads) === 0) {
                    throw ValidationException::withMessages([
                        'document_files' => 'Please keep or upload at least one file.',
                    ]);
                }

                foreach ($version->files->whereIn('id', $removedFileIds) as $file) {
                    if ($file->file_path) {
                        Storage::disk('public')->delete($file->file_path);
                    }
                    $file->delete();
                }

                $sortOrder = (int) $keptFiles->max('sort_order');
                foreach ($newUploads as $file) {
                    $sortOrder++;
                    ControlledDocumentVersionFile::create([
                        'document_version_id' => $version->id,
                        'file_name' => $file->getClientOriginalName(),
                        'file_path' => $file->store('controlled-documents', 'public'),
                        'file_mime' => $file->getClientMimeType(),
                        'file_size' => $file->getSize(),
                        'sort_order' => $sortOrder,
                    ]);
                }

                $remainingFiles = $version->files()->orderBy('sort_order')->get();
                $primaryFile = $remainingFiles->first();

                $document->update([
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'category_id' => $validated['category_id'],
                    'classification' => $validated['classification'],
                    'owner_id' => $validated['owner_id'],
                    'source_type' => $validated['source'],
                ]);

                $version->update([
                    'classification' => $validated['classification'],
                    'source_type' => $validated['source'],
                    'file_name' => $primaryFile->file_name,
                    'file_path' => $primaryFile->file_path,
                    'file_mime' => $primaryFile->file_mime,
                    'file_size' => $primaryFile->file_size,
                    'effective_date' => $validated['effective_date'] ?? null,
                    'review_date' => $validated['next_review_date'] ?? null,
                    'due_date' => $validated['effective_date'] ?? null,
                    'owner_reviewer_id' => $validated['owner_reviewer_id'],
                    'final_approver_id' => $validated['final_approver_id'],
                    'publish_immediately' => $publishImmediately,
                    'create_signature_tasks' => $signatureRequired,
                    'hourly_signing_enabled' => $signatureRequired,
                    'allow_employee_number_sign' => $signatureRequired,
                    'allow_facilitator_sign' => $signatureRequired,
                    'signature_methods' => $signatureRequired
                        ? ['typed_name', 'checkbox', 'drawn', 'signature_pad', 'facilitator_attestation']
                        : null,
                    'audience_preview_count' => $this->audienceUserCount($validated['audience'], $targetIds),
                ]);

                $document->audienceRules()->delete();
                $this->storeAudienceRules(
                    $document->id,
                    $version->id,
                    $validated['audience'],
                    $targetIds,
                    $signatureRequired,
                    $userId
                );

                ControlledDocumentWorkflowApproval::query()
                    ->where('document_version_id', $version->id)
                    ->where('step', 'owner_review')
                    ->update(['assigned_to' => $validated['owner_reviewer_id']]);

                ControlledDocumentWorkflowApproval::query()
                    ->where('document_version_id', $version->id)
                    ->where('step', 'final_approval')
                    ->update(['assigned_to' => $validated['final_approver_id']]);

                $this->syncReviewCycle(
                    $document->id,
                    $version->id,
                    $validated['owner_id'],
                    $validated['next_review_date'] ?? null,
                    $reviewStatus
                );

                $newSnapshot = $this->documentHistorySnapshot(
                    $document->fresh(),
                    $version->fresh(),
                    $validated['audience'],
                    $targetIds,
                    $remainingFiles->pluck('file_name')->sort()->implode(', ')
                );
                $this->recordChangedFields($document->id, $version->id, $userId, $oldSnapshot, $newSnapshot);

                ControlledDocumentAuditEvent::create([
                    'document_id' => $document->id,
                    'document_version_id' => $version->id,
                    'event_type' => $isPublish ? 'published' : 'edited',
                    'actor_type' => 'user',
                    'actor_id' => $userId,
                    'metadata_json' => null,
                    'ip_address' => $request->ip(),
                    'created_at' => now(),
                ]);

                if ($isPublish) {
                    $this->workflowService()->publishThroughWorkflow($document->fresh(), $request->user());
                } elseif ($sendForReview) {
                    $version->load('approvals');
                    $this->applyWorkflowAction($document->fresh(), $version->fresh(), 'send_to_review', '', (int) $userId);
                } elseif ($resubmitApproval) {
                    $version->load('approvals');
                    $this->applyWorkflowAction($document->fresh(), $version->fresh(), 'send_to_approval', '', (int) $userId);
                }
            });
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);

            throw ValidationException::withMessages([
                'title' => 'Document not updated, please try again.',
            ]);
        }

        return response()->json([
            'success' => true,
            'msg' => $this->documentSaveMessage($request, true),
            'redirect' => route('admin.document.dashboard'),
        ]);
    }

    public function destroy($id)
    {
        $document = ControlledDocument::query()->findOrFail($id);

        if (! $document->isDeletable()) {
            throw ValidationException::withMessages([
                'title' => $document->hasBeenReadOrSigned()
                    ? 'This document cannot be deleted after it has been read or signed.'
                    : 'Only draft documents can be deleted.',
            ]);
        }

        try {
            DB::transaction(function () use ($document) {
                $this->purgeDocument($document);
            });
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);

            throw ValidationException::withMessages([
                'title' => 'Document not deleted, please try again.',
            ]);
        }

        return response()->json([
            'success' => true,
            'msg' => 'Document deleted permanently.',
        ]);
    }

    private function isSendForReviewSave(Request $request): bool
    {
        return in_array($request->input('save_action'), [
            'send_for_review',
            'send_to_review',
            'resubmit_review',
        ], true);
    }

    private function isResubmitApprovalSave(Request $request): bool
    {
        return in_array($request->input('save_action'), [
            'resubmit_approval',
            'send_for_approval',
        ], true);
    }

    private function documentSaveMessage(Request $request, bool $isUpdate): string
    {
        if ($this->isResubmitApprovalSave($request)) {
            return $isUpdate
                ? 'Controlled document updated and resubmitted for approval.'
                : 'Controlled document saved and sent for approval.';
        }

        if ($this->isSendForReviewSave($request)) {
            return $isUpdate
                ? 'Controlled document updated and sent for review.'
                : 'Controlled document saved and sent for review.';
        }

        if ($request->input('save_action') === 'publish') {
            return $isUpdate
                ? 'Controlled document updated and published successfully.'
                : 'Controlled document created and published successfully.';
        }

        return $isUpdate
            ? 'Controlled document draft updated successfully.'
            : 'Controlled document draft created successfully.';
    }

    private function repositoryDataTable(Request $request)
    {
        $query = ControlledDocument::query()
            ->with([
                'category:id,name',
                'owner:id,name',
                'currentVersion.approvals',
                'audienceRules',
                'versions:id,document_id,status,published_at',
            ])
            ->withCount('reads')
            ->withExists(['signatureRequests as has_signed_activity' => function ($query) {
                $query->where(function ($inner) {
                    $inner->whereIn('status', ['signed', 'completed'])
                        ->orWhereNotNull('completed_at')
                        ->orWhereHas('signature', function ($signature) {
                            $signature->whereNull('voided_at');
                        });
                });
            }])
            ->latest();

        if ($request->filled('classification') && $request->classification !== 'all') {
            $query->where('classification', $request->classification);
        }

        if ($request->filled('category_id') && $request->category_id !== 'all') {
            $query->where('category_id', $request->category_id);
        }

        $status = $request->input('status');
        if ($status === 'all') {
            $status = null;
        }
        if ($status === 'review_due') {
            $query->whereHas('currentVersion', function ($builder) {
                $builder->whereNotNull('review_date')
                    ->whereDate('review_date', '<=', now()->addDays(30)->toDateString());
            });
        } elseif ($status === 'published') {
            $query->where(function ($builder) {
                $builder->where('publish_status', 1)->orWhere('status', 'active');
            });
        } elseif ($status === 'reviewed') {
            $query->where('review_status', 1);
        } elseif ($status === 'archived') {
            $query->where('status', 'archived');
        } elseif ($status === 'draft') {
            $query->where(function ($builder) {
                $builder->where('status', '!=', 'archived')
                    ->orWhereNull('status');
            })->where(function ($builder) {
                $builder->where(function ($inner) {
                    $inner->whereNull('publish_status')->orWhere('publish_status', '!=', 1);
                })->where('status', '!=', 'active');
            })->where(function ($builder) {
                $builder->whereNull('review_status')->orWhere('review_status', '!=', 1);
            });
        }

        return DataTables::of($query)
            ->addColumn('document', function (ControlledDocument $document) {
                $meta = $this->repositoryRowMeta($document);
                $title = e($document->title);
                $metaText = e($meta['meta']);
                $icon = e($meta['doc_icon']);
                $tone = e($meta['doc_icon_tone']);

                return '<div class="dd-doc-row">'
                    .'<span class="dd-doc-ico '.$tone.'"><i class="ti '.$icon.'"></i></span>'
                    .'<div class="dd-doc-cell"><b>'.$title.'</b><small>'.$metaText.'</small></div>'
                    .'</div>';
            })
            ->addColumn('classification', function (ControlledDocument $document) {
                $meta = $this->repositoryRowMeta($document);

                return '<span class="sm-pill '.$meta['class_pill'].'">'.e($meta['class_label']).'</span>';
            })
            ->addColumn('version', function (ControlledDocument $document) {
                return '<strong>v'.e($this->repositoryRowMeta($document)['version_label']).'</strong>';
            })
            ->addColumn('category', function (ControlledDocument $document) {
                return optional($document->category)->name ?: '—';
            })
            ->addColumn('audience', function (ControlledDocument $document) {
                return $document->audience_label ?? '—';
            })
            ->addColumn('doc_status', function (ControlledDocument $document) {
                $meta = $this->repositoryRowMeta($document);

                return '<span class="sm-pill sm-pill-dot '.$meta['status_pill'].'">'.e($meta['status_label']).'</span>';
            })
            ->addColumn('action', function (ControlledDocument $document) {
                $meta = $this->repositoryRowMeta($document);
                $html = '<div class="dd-actions">'
                    .'<a href="'.e(route('admin.document.show', $document->id)).'" class="dd-act-btn review">Review</a>';

                if (! $meta['locked']) {
                    $html .= '<a href="'.e(route('admin.document.edit', $document->id)).'" class="dd-act-btn edit">Edit</a>';
                }

                $html .= '<a href="'.e(route('admin.document.show_detail', $document->id)).'" class="dd-act-btn report">View Report</a>';

                if ($document->isDeletable()) {
                    $html .= '<button type="button" class="dd-act-btn delete js-doc-delete"'
                        .' data-url="'.e(route('admin.document.destroy', $document->id)).'"'
                        .' data-title="'.e($document->title).'">Delete</button>';
                }

                $html .= '<button type="button" class="dd-act-btn history js-doc-history"'
                    .' data-url="'.e(route('admin.document.history', $document->id)).'"'
                    .' data-title="'.e($document->title).'">History</button>'
                    .'</div>';

                return $html;
            })
            ->filterColumn('document', function ($query, $keyword) {
                $query->where(function ($builder) use ($keyword) {
                    $builder->where('title', 'like', '%'.$keyword.'%')
                        ->orWhere('document_code', 'like', '%'.$keyword.'%')
                        ->orWhereHas('category', function ($category) use ($keyword) {
                            $category->where('name', 'like', '%'.$keyword.'%');
                        })
                        ->orWhereHas('owner', function ($owner) use ($keyword) {
                            $owner->where('name', 'like', '%'.$keyword.'%');
                        });
                });
            })
            ->orderColumn('document', 'title $1')
            ->orderColumn('classification', 'classification $1')
            ->orderColumn('doc_status', 'status $1')
            ->setRowClass('dd-row')
            ->setRowAttr([
                'data-name' => fn (ControlledDocument $document) => $document->title,
                'data-id' => fn (ControlledDocument $document) => $document->id,
                'data-versions' => fn (ControlledDocument $document) => route('admin.document.versions', $document->id),
                'data-create-version' => fn (ControlledDocument $document) => route('admin.document.versions.store', $document->id),
                'data-meta' => fn (ControlledDocument $document) => $this->repositoryRowMeta($document)['meta'],
                'data-class' => fn (ControlledDocument $document) => $this->repositoryRowMeta($document)['class_label'],
                'data-version' => fn (ControlledDocument $document) => 'v'.$this->repositoryRowMeta($document)['version_label'],
                'data-category' => fn (ControlledDocument $document) => optional($document->category)->name,
                'data-audience' => fn (ControlledDocument $document) => $document->audience_label ?? '—',
                'data-edit' => fn (ControlledDocument $document) => $this->repositoryRowMeta($document)['primary_url'],
                'data-report' => fn (ControlledDocument $document) => route('admin.document.show_detail', $document->id),
                'data-locked' => fn (ControlledDocument $document) => $this->repositoryRowMeta($document)['locked'] ? '1' : '0',
                'data-classification' => fn (ControlledDocument $document) => $document->classification,
                'data-category-id' => fn (ControlledDocument $document) => $document->category_id,
                'data-status' => fn (ControlledDocument $document) => $this->repositoryRowMeta($document)['status_key'],
                'data-review-due' => fn (ControlledDocument $document) => $this->repositoryRowMeta($document)['review_due'] ? '1' : '0',
            ])
            ->rawColumns(['document', 'classification', 'version', 'doc_status', 'action'])
            ->make(true);
    }

    private function repositoryRowMeta(ControlledDocument $document): array
    {
        if (isset($this->repositoryRowMetaCache[$document->id])) {
            return $this->repositoryRowMetaCache[$document->id];
        }

        if (! array_key_exists('audience_label', $document->getAttributes())) {
            $this->appendAudienceLabels(collect([$document]));
        }

        $classLabel = $document->classification === 'signature_required' ? 'Signature required' : 'Company document';
        $locked = $document->isLockedForEdit();
        $reviewDate = optional($document->currentVersion)->review_date;
        $reviewDue = $reviewDate ? $reviewDate->lte(now()->addDays(30)) : false;
        $version = $document->currentVersion;
        $ownerApproval = optional($version)->approvals?->firstWhere('step', 'owner_review');
        $finalApproval = optional($version)->approvals?->firstWhere('step', 'final_approval');
        $workflowKey = $this->currentWorkflowStatusKey($document, $version, $ownerApproval, $finalApproval);
        $workflowCatalog = $this->workflowStatusCatalog()[$workflowKey] ?? ['label' => 'Draft', 'tone' => 'gray'];

        if ($document->isPublished() || $workflowKey === 'PUBLISHED') {
            $statusLabel = 'Published';
            $statusKey = 'published';
        } elseif ($document->status === 'archived' || $workflowKey === 'ARCHIVED') {
            $statusLabel = 'Archived';
            $statusKey = 'archived';
        } else {
            $statusLabel = $workflowCatalog['label'];
            $statusKey = $this->workflowStatusSlug($workflowKey);
        }
        $statusPill = 'tone-'.$statusKey;

        $meta = [
            'class_label' => $classLabel,
            'locked' => $locked,
            'review_due' => $reviewDue,
            'status_label' => $statusLabel,
            'status_pill' => $statusPill,
            'status_key' => $statusKey,
            'class_pill' => $document->classification === 'signature_required' ? 'purple' : 'blue',
            'doc_icon' => $document->classification === 'signature_required' ? 'ti-writing-sign' : 'ti-file-text',
            'doc_icon_tone' => $document->classification === 'signature_required' ? 'purple' : 'blue',
            'version_label' => optional($document->currentVersion)->version_number ?? '1.0',
            'meta' => ($document->document_code ?: 'Draft').' · Updated '.optional($document->updated_at)->format('M j, Y'),
            'primary_url' => $locked
                ? route('admin.document.show_detail', $document->id)
                : route('admin.document.edit', $document->id),
        ];

        $this->repositoryRowMetaCache[$document->id] = $meta;

        return $meta;
    }

    private function appendAudienceLabels($documents): void
    {
        $siteIds = [];
        $departmentIds = [];
        $groupIds = [];

        foreach ($documents as $document) {
            foreach ($document->audienceRules as $rule) {
                if ($rule->rule_type === 'site' && $rule->rule_value) {
                    $siteIds[] = $rule->rule_value;
                } elseif ($rule->rule_type === 'department' && $rule->rule_value) {
                    $departmentIds[] = $rule->rule_value;
                } elseif ($rule->rule_type === 'group' && $rule->rule_value) {
                    $groupIds[] = $rule->rule_value;
                }
            }
        }

        $siteNames = $siteIds
            ? TrainingLocation::whereIn('id', $siteIds)->pluck('title', 'id')
            : collect();
        $departmentNames = $departmentIds
            ? Department::whereIn('id', $departmentIds)->pluck('title', 'id')
            : collect();
        $groupNames = $groupIds
            ? Group::whereIn('id', $groupIds)->pluck('name', 'id')
            : collect();

        $fallback = [
            'all_employees' => 'All employees',
            'employee_type' => 'Employees',
            'contractor_type' => 'Contractors',
            'all_users' => 'All users',
            'site' => 'Sites',
            'department' => 'Departments',
            'group' => 'Groups',
            'individual_user' => 'Individual users',
        ];

        foreach ($documents as $document) {
            $rules = $document->audienceRules;
            $type = optional($rules->first())->rule_type;
            $label = $fallback[$type] ?? '—';

            if ($type === 'employee_type') {
                $label = optional($rules->first())->rule_value === '2' ? 'Hourly employees' : 'Salaried employees';
            } elseif ($type === 'site') {
                $names = $rules->pluck('rule_value')->map(fn ($id) => $siteNames[(int) $id] ?? null)->filter();
                $label = $names->isNotEmpty() ? $names->implode(', ') : 'Sites';
            } elseif ($type === 'department') {
                $names = $rules->pluck('rule_value')->map(fn ($id) => $departmentNames[(int) $id] ?? null)->filter();
                $label = $names->isNotEmpty() ? $names->implode(', ') : 'Departments';
            } elseif ($type === 'group') {
                $names = $rules->pluck('rule_value')->map(fn ($id) => $groupNames[(int) $id] ?? null)->filter();
                $label = $names->isNotEmpty() ? $names->implode(', ') : 'Groups';
            }

            $document->setAttribute('audience_label', $label);
        }
    }

    private function audienceTargetIds(array $validated): array
    {
        $audience = $validated['audience'] ?? '';
        $map = [
            'sites' => 'site_ids',
            'departments' => 'department_ids',
            'groups' => 'group_ids',
        ];

        if (! isset($map[$audience])) {
            return [];
        }

        return array_values(array_unique(array_filter($validated[$map[$audience]] ?? [])));
    }

    private function storeAudienceRules(
        int $documentId,
        int $versionId,
        string $audienceKey,
        array $targetIds,
        bool $signatureRequired,
        ?int $userId
    ): void {
        $audience = self::AUDIENCE_OPTIONS[$audienceKey];

        if ($targetIds) {
            foreach ($targetIds as $index => $targetId) {
                ControlledDocumentAudienceRule::create([
                    'document_id' => $documentId,
                    'document_version_id' => $versionId,
                    'rule_type' => $audience[1],
                    'rule_value' => (string) $targetId,
                    'match_mode' => 'include',
                    'required_flag' => $signatureRequired,
                    'sort_order' => $index + 1,
                    'created_by' => $userId,
                ]);
            }

            return;
        }

        ControlledDocumentAudienceRule::create([
            'document_id' => $documentId,
            'document_version_id' => $versionId,
            'rule_type' => $audience[1],
            'rule_value' => $audience[2],
            'match_mode' => 'include',
            'required_flag' => $signatureRequired,
            'sort_order' => 1,
            'created_by' => $userId,
        ]);
    }

    private function audienceUsers(string $audienceKey, array $targetIds)
    {
        $columns = ['id', 'name', 'email', 'payroll_id'];

        return match ($audienceKey) {
            'all_employees' => $this->learnerQuery()->whereIn('learner_type', [1, 2])->orderBy('name')->get($columns),
            'hourly_employees' => $this->learnerQuery()->where('learner_type', 2)->orderBy('name')->get($columns),
            'salaried_employees' => $this->learnerQuery()->where('learner_type', 1)->orderBy('name')->get($columns),
            'contractors' => $this->learnerQuery()->whereIn('learner_type', [0, 3])->orderBy('name')->get($columns),
            'sites' => $targetIds
                ? $this->learnerQuery()->whereIn('primary_location_id', $targetIds)->orderBy('name')->get($columns)
                : collect(),
            'departments' => $targetIds
                ? $this->learnerQuery()->whereIn('dept_id', $targetIds)->orderBy('name')->get($columns)
                : collect(),
            'groups' => $this->groupLearners($targetIds, $columns),
            'individual_users' => $targetIds
                ? User::query()->where('status', 1)->whereIn('id', $targetIds)->orderBy('name')->get($columns)
                : collect(),
            default => collect(),
        };
    }

    private function groupLearners(array $groupIds, array $columns)
    {
        if (! $groupIds) {
            return collect();
        }

        $userIds = [];
        foreach (Group::query()->whereIn('id', $groupIds)->get() as $group) {
            $userIds = array_merge(
                $userIds,
                $group->learners()->where('users.status', 1)->pluck('users.id')->all()
            );
        }

        $userIds = array_values(array_unique($userIds));
        if (! $userIds) {
            return collect();
        }

        return User::query()->whereIn('id', $userIds)->orderBy('name')->get($columns);
    }

    private function audienceUserCount(string $audienceKey, array $targetIds): int
    {
        return match ($audienceKey) {
            'all_employees' => $this->learnerQuery()->whereIn('learner_type', [1, 2])->count(),
            'hourly_employees' => $this->learnerQuery()->where('learner_type', 2)->count(),
            'salaried_employees' => $this->learnerQuery()->where('learner_type', 1)->count(),
            'contractors' => $this->learnerQuery()->whereIn('learner_type', [0, 3])->count(),
            'sites' => $targetIds
                ? $this->learnerQuery()->whereIn('primary_location_id', $targetIds)->count()
                : 0,
            'departments' => $targetIds
                ? $this->learnerQuery()->whereIn('dept_id', $targetIds)->count()
                : 0,
            'groups' => $this->groupLearnerCount($targetIds),
            'individual_users' => $targetIds
                ? User::query()->where('status', 1)->whereIn('id', $targetIds)->count()
                : 0,
            default => 0,
        };
    }

    private function groupLearnerCount(array $groupIds): int
    {
        if (! $groupIds) {
            return 0;
        }

        $userIds = [];
        foreach (Group::query()->whereIn('id', $groupIds)->get() as $group) {
            $userIds = array_merge(
                $userIds,
                $group->learners()->where('users.status', 1)->pluck('users.id')->all()
            );
        }

        return count(array_unique($userIds));
    }

    private function learnerQuery()
    {
        return User::query()
            ->where('status', 1)
            ->whereHas('roles', function ($query) {
                $query->where('name', 'learner');
            });
    }

    private function ownerOptions()
    {
        return User::query()
            ->where('status', 1)
            ->whereHas('roles', function ($query) {
                $query->whereIn('name', ['learner', 'admin', 'super_admin']);
            })
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
    }

    private function formLookups(): array
    {
        $categories = ControlledDocumentCategory::query()
            ->where('status', 1)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name']);

        $owners = $this->ownerOptions();

        $sites = TrainingLocation::query()
            ->where('status', 1)
            ->where('is_primary', 1)
            ->orderBy('title')
            ->get(['id', 'title']);

        $departments = Department::query()
            ->where('status', 1)
            ->orderBy('title')
            ->get(['id', 'title']);

        $groups = Group::query()
            ->active()
            ->orderBy('name')
            ->get(['id', 'name']);

        $siteIds = $sites->pluck('id');
        $departmentIds = $departments->pluck('id');

        $siteUserCounts = collect();
        if ($siteIds->isNotEmpty()) {
            $siteUserCounts = $this->learnerQuery()
                ->whereIn('primary_location_id', $siteIds)
                ->selectRaw('primary_location_id, COUNT(*) as aggregate')
                ->groupBy('primary_location_id')
                ->pluck('aggregate', 'primary_location_id');
        }

        $departmentUserCounts = collect();
        if ($departmentIds->isNotEmpty()) {
            $departmentUserCounts = $this->learnerQuery()
                ->whereIn('dept_id', $departmentIds)
                ->selectRaw('dept_id, COUNT(*) as aggregate')
                ->groupBy('dept_id')
                ->pluck('aggregate', 'dept_id');
        }

        $groupUserCounts = [];
        foreach ($groups as $group) {
            $groupUserCounts[$group->id] = $group->learners()->where('users.status', 1)->count();
        }

        return [
            'categories' => $categories,
            'owners' => $owners,
            'sites' => $sites,
            'departments' => $departments,
            'groups' => $groups,
            'siteUserCounts' => $siteUserCounts,
            'departmentUserCounts' => $departmentUserCounts,
            'groupUserCounts' => $groupUserCounts,
            'audienceCounts' => [
                'all_employees' => $this->learnerQuery()->whereIn('learner_type', [1, 2])->count(),
                'hourly_employees' => $this->learnerQuery()->where('learner_type', 2)->count(),
                'salaried_employees' => $this->learnerQuery()->where('learner_type', 1)->count(),
                'contractors' => $this->learnerQuery()->whereIn('learner_type', [0, 3])->count(),
            ],
            'audienceOptions' => self::AUDIENCE_OPTIONS,
            'selectedAudience' => 'all_employees',
            'selectedTargetIds' => [],
        ];
    }

    private function validateDocumentRequest(Request $request, bool $isUpdate): array
    {
        $audienceKeys = array_keys(self::AUDIENCE_OPTIONS);
        $ownerIds = $this->ownerOptions()->pluck('id')->all();

        $rules = [
            'title' => 'required|string|max:255',
            'category_id' => [
                'required',
                'integer',
                Rule::exists('controlled_document_categories', 'id')->whereNull('deleted_at'),
            ],
            'owner_id' => ['required', 'integer', Rule::in($ownerIds ?: [0])],
            'description' => 'nullable|string',
            'source' => 'required|in:upload',
            'document_files' => $isUpdate ? 'nullable|array' : 'required|array|min:1',
            'document_files.*' => 'file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,mp4|max:10240',
            'classification' => 'required|in:signature_required,company_document',
            'audience' => ['required', 'string', Rule::in($audienceKeys)],
            'site_ids' => 'exclude_unless:audience,sites|required|array|min:1',
            'site_ids.*' => [
                'integer',
                Rule::exists('training_rooms_management', 'id')->where(function ($query) {
                    $query->where('status', 1)->where('is_primary', 1);
                }),
            ],
            'department_ids' => 'exclude_unless:audience,departments|required|array|min:1',
            'department_ids.*' => [
                'integer',
                Rule::exists('departments', 'id')->where('status', 1),
            ],
            'group_ids' => 'exclude_unless:audience,groups|required|array|min:1',
            'group_ids.*' => [
                'integer',
                Rule::exists('groups', 'id')->where('status', 1),
            ],
            'owner_reviewer_id' => ['required', 'integer', Rule::in($ownerIds ?: [0])],
            'final_approver_id' => ['required', 'integer', Rule::in($ownerIds ?: [0])],
            'effective_date' => 'required|date',
            'next_review_date' => 'required_unless:classification,company_document|nullable|date|after_or_equal:effective_date',
            'publish_immediately' => 'nullable|boolean',
            'save_action' => 'nullable|in:draft,publish,send_for_review,send_to_review,send_to_approval,send_for_approval,resubmit_review,resubmit_approval',
        ];

        if ($isUpdate) {
            $rules['removed_file_ids'] = 'nullable|array';
            $rules['removed_file_ids.*'] = 'integer';
        }

        return $request->validate($rules, [
            'title.required' => 'The document title field is required.',
            'category_id.required' => 'Please select a document category.',
            'owner_id.required' => 'Please select a document owner.',
            'source.required' => 'Please choose a document source.',
            'document_files.required' => 'Please upload at least one file.',
            'document_files.min' => 'Please upload at least one file.',
            'document_files.*.mimes' => 'Each file must be a PDF, Word, PowerPoint, Excel, image or MP4 file.',
            'document_files.*.max' => 'Each file must not exceed 10MB.',
            'classification.required' => 'Please choose a document classification.',
            'audience.required' => 'Please choose who should receive or see this document.',
            'site_ids.required' => 'Please select one or more sites.',
            'site_ids.min' => 'Please select one or more sites.',
            'department_ids.required' => 'Please select one or more departments.',
            'department_ids.min' => 'Please select one or more departments.',
            'group_ids.required' => 'Please select one or more groups.',
            'group_ids.min' => 'Please select one or more groups.',
            'owner_reviewer_id.required' => 'Please select an owner reviewer.',
            'final_approver_id.required' => 'Please select a final approver.',
            'effective_date.required' => 'Please select an effective date.',
            'effective_date.date' => 'Please select a valid effective date.',
            'next_review_date.required' => 'Please select a next review date.',
            'next_review_date.required_unless' => 'Please select a next review date.',
            'next_review_date.date' => 'Please select a valid next review date.',
            'next_review_date.after_or_equal' => 'The next review date must be on or after the effective date.',
        ]);
    }

    private function audienceFromRules($rules): array
    {
        $rules = collect($rules);
        $type = optional($rules->first())->rule_type;
        $values = $rules->pluck('rule_value')->filter(fn ($value) => $value !== null && $value !== '')->values()->all();

        return match ($type) {
            'all_employees' => ['all_employees', []],
            'employee_type' => [optional($rules->first())->rule_value === '2' ? 'hourly_employees' : 'salaried_employees', []],
            'contractor_type' => ['contractors', []],
            'site' => ['sites', $values],
            'department' => ['departments', $values],
            'group' => ['groups', $values],
            'individual_user' => ['individual_users', $values],
            default => ['all_employees', []],
        };
    }

    private function documentHistorySnapshot($document, $version, string $audienceKey, array $targetIds, string $fileNames): array
    {
        $targetKey = implode(',', collect($targetIds)->map(fn ($id) => (string) $id)->sort()->values()->all());

        return [
            'title' => trim((string) $document->title),
            'category_id' => (string) $document->category_id,
            'owner_id' => (string) $document->owner_id,
            'description' => (string) ($document->description ?? ''),
            'classification' => (string) $document->classification,
            'audience' => $audienceKey . ':' . $targetKey,
            'files' => $fileNames,
            'owner_reviewer_id' => (string) $version->owner_reviewer_id,
            'final_approver_id' => (string) $version->final_approver_id,
            'effective_date' => optional($version->effective_date)->format('Y-m-d') ?: '',
            'next_review_date' => optional($version->review_date)->format('Y-m-d') ?: '',
            'publish_immediately' => $version->publish_immediately ? '1' : '0',
        ];
    }

    private function recordChangedFields(int $documentId, int $versionId, ?int $userId, array $oldSnapshot, array $newSnapshot): void
    {
        $labels = [
            'title' => 'document title',
            'category_id' => 'document category',
            'owner_id' => 'document owner',
            'classification' => 'classification',
            'audience' => 'audience',
            'files' => 'files',
            'owner_reviewer_id' => 'owner reviewer',
            'final_approver_id' => 'final approver',
            'effective_date' => 'effective date',
            'next_review_date' => 'next review date',
            'publish_immediately' => 'publish immediately',
        ];

        foreach ($labels as $field => $label) {
            $oldValue = $this->normalizeHistoryValue($oldSnapshot[$field] ?? '');
            $newValue = $this->normalizeHistoryValue($newSnapshot[$field] ?? '');
            if ($oldValue === $newValue) {
                continue;
            }

            if ($field === 'title' && $newValue !== '') {
                $label .= ' to "'.\Illuminate\Support\Str::limit($newValue, 80, 'â€¦').'"';
            }

            ControlledDocumentUpdateHistory::create([
                'document_id' => $documentId,
                'document_version_id' => $versionId,
                'user_id' => $userId,
                'field' => $field,
                'field_label' => $label,
                'created_at' => now(),
            ]);
        }
    }

    private function normalizeHistoryValue(mixed $value): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', (string) $value) ?? '');

        return $text;
    }

    private function syncReviewCycle(int $documentId, int $versionId, int $ownerId, ?string $nextReviewDate, int $reviewStatus): void
    {
        $cycle = ControlledDocumentReviewCycle::query()
            ->where('document_id', $documentId)
            ->latest('id')
            ->first();

        if ($nextReviewDate) {
            $status = $reviewStatus === 1 ? 'upcoming' : 'cancelled';
            if ($cycle) {
                $cycle->update([
                    'document_version_id' => $versionId,
                    'owner_id' => $ownerId,
                    'review_due_date' => $nextReviewDate,
                    'status' => $status,
                ]);

                return;
            }

            if ($reviewStatus === 1) {
                ControlledDocumentReviewCycle::create([
                    'document_id' => $documentId,
                    'document_version_id' => $versionId,
                    'owner_id' => $ownerId,
                    'review_due_date' => $nextReviewDate,
                    'status' => 'upcoming',
                ]);
            }

            return;
        }

        if ($cycle && $reviewStatus === 0) {
            $cycle->update(['status' => 'cancelled']);
        }
    }

    private function workflowBoardData(): array
    {
        $documents = ControlledDocument::query()
            ->with(['category:id,name', 'currentVersion.approvals'])
            ->latest('updated_at')
            ->get();

        $columns = [
            'draft' => [
                'label' => 'Draft',
                'dot' => 'gray',
                'badge' => 'gray',
                'items' => [],
            ],
            'owner_review' => [
                'label' => 'Owner review',
                'dot' => 'blue',
                'badge' => 'blue',
                'items' => [],
            ],
            'approval' => [
                'label' => 'Approval',
                'dot' => 'yellow',
                'badge' => 'yellow',
                'items' => [],
            ],
            'published' => [
                'label' => 'Published',
                'dot' => 'green',
                'badge' => 'green',
                'items' => [],
            ],
        ];

        foreach ($documents as $document) {
            $version = $document->currentVersion;
            $owner = optional($version)->approvals?->firstWhere('step', 'owner_review');
            $final = optional($version)->approvals?->firstWhere('step', 'final_approval');
            $key = $this->currentWorkflowStatusKey($document, $version, $owner, $final);
            $columnKey = match ($key) {
                'DRAFT', 'REVIEWER_REWORK' => 'draft',
                'PENDING_REVIEW' => 'owner_review',
                'PENDING_APPROVAL', 'APPROVAL_REWORK' => 'approval',
                'PUBLISHED' => 'published',
                default => null,
            };

            if (! $columnKey) {
                continue;
            }

            $versionNumber = ltrim((string) (optional($version)->version_number ?: '1.0'), 'vV');
            $columns[$columnKey]['items'][] = [
                'url' => route('admin.document.show_detail', $document->id),
                'code' => ($document->document_code ?: 'Draft').' · v'.$versionNumber,
                'title' => $document->title ?: 'Untitled document',
                'category' => optional($document->category)->name ?: 'Uncategorized',
                'status_label' => $this->workflowStatusCatalog()[$key]['label'] ?? $columns[$columnKey]['label'],
                'badge' => $columns[$columnKey]['badge'],
            ];
        }

        $now = now()->startOfDay();
        $reviews = ControlledDocument::query()
            ->with(['category:id,name', 'currentVersion'])
            ->where(function ($query) {
                $query->whereNull('status')->orWhere('status', '!=', 'archived');
            })
            ->whereHas('currentVersion', function ($query) {
                $query->whereNotNull('review_date');
            })
            ->get()
            ->sortBy(fn (ControlledDocument $document) => optional($document->currentVersion)->review_date?->timestamp ?? 0)
            ->take(8)
            ->map(function (ControlledDocument $document) use ($now) {
                $reviewDate = $document->currentVersion->review_date;
                $days = (int) $now->diffInDays($reviewDate, false);
                if ($days < 0) {
                    $badge = 'Overdue';
                    $tone = 'yellow';
                    $soon = 'soon';
                    $meta = (optional($document->category)->name ?: 'Uncategorized').' · Review overdue';
                } elseif ($days <= 7) {
                    $badge = 'Due soon';
                    $tone = 'yellow';
                    $soon = 'soon';
                    $meta = (optional($document->category)->name ?: 'Uncategorized').' · Review due in '.$days.' day'.($days === 1 ? '' : 's');
                } else {
                    $badge = 'Scheduled';
                    $tone = 'gray';
                    $soon = '';
                    $meta = (optional($document->category)->name ?: 'Uncategorized').' · Review due in '.$days.' days';
                }

                return [
                    'url' => route('admin.document.show_detail', $document->id),
                    'month' => strtoupper($reviewDate->format('M')),
                    'day' => $reviewDate->format('j'),
                    'title' => $document->title ?: 'Untitled document',
                    'meta' => $meta,
                    'badge' => $badge,
                    'tone' => $tone,
                    'soon' => $soon,
                ];
            })
            ->values()
            ->all();

        $changeTones = ['orange', 'indigo', 'green'];
        $changes = ControlledDocumentUpdateHistory::query()
            ->with(['document:id,title,document_code', 'user:id,name'])
            ->latest('id')
            ->limit(6)
            ->get()
            ->map(function (ControlledDocumentUpdateHistory $history, int $index) use ($changeTones) {
                $document = $history->document;
                $field = $history->field_label ?: ($history->field ?: 'document');

                return [
                    'url' => $document ? route('admin.document.show_detail', $document->id) : route('admin.document.dashboard'),
                    'title' => 'Updated '.$field,
                    'meta' => trim((optional($history->user)->name ?: 'Unknown user').' · '.($document->title ?? 'Document')),
                    'tone' => $changeTones[$index % count($changeTones)],
                ];
            })
            ->all();

        return [
            'workflowColumns' => $columns,
            'workflowReviews' => $reviews,
            'workflowChanges' => $changes,
        ];
    }

    private function workflowStep(ControlledDocument $document, ?ControlledDocumentVersion $version): int
    {
        if ($document->isPublished()) {
            return 4;
        }

        if (optional($version)->status === 'in_review') {
            return 2;
        }

        $ownerApproved = $document->isReviewed();
        $finalApproved = false;

        if ($version) {
            $approvals = ControlledDocumentWorkflowApproval::query()
                ->where('document_version_id', $version->id)
                ->get()
                ->keyBy('step');

            $ownerApproved = $ownerApproved
                || optional($approvals->get('owner_review'))->status === 'approved';
            $finalApproved = optional($approvals->get('final_approval'))->status === 'approved';
        }

        if ($finalApproved) {
            return 3;
        }

        if ($ownerApproved) {
            return 2;
        }

        return 1;
    }

    private function outstandingCount(?ControlledDocumentVersion $version): int
    {
        if (! $version) {
            return 0;
        }

        $pending = ControlledDocumentSignatureRequest::query()
            ->where('document_version_id', $version->id)
            ->where('status', 'pending')
            ->count();

        if ($pending > 0) {
            return $pending;
        }

        $assigned = ControlledDocumentSignatureRequest::query()
            ->where('document_version_id', $version->id)
            ->count();

        if ($assigned > 0) {
            return 0;
        }

        return (int) ($version->audience_preview_count ?? 0);
    }

    private function documentPageData($id): array
    {
        $document = ControlledDocument::query()
            ->with([
                'category:id,name,default_review_cycle',
                'owner:id,name',
                'currentVersion.files',
                'currentVersion.ownerReviewer:id,name',
                'currentVersion.finalApprover:id,name',
                'currentVersion.approvals.assignee:id,name',
                'currentVersion.approvals.actor:id,name',
                'currentVersion.creator:id,name',
                'currentVersion.publisher:id,name',
                'versions' => function ($query) {
                    $query->with(['creator:id,name', 'publisher:id,name', 'approvals'])->orderByDesc('id');
                },
                'audienceRules',
                'reviewCycles',
                'signatureRequests.user:id,name,payroll_id',
                'signatureRequests.signature',
            ])
            ->findOrFail($id);

        $this->appendAudienceLabels(collect([$document]));

        $ownerReview = ControlledDocumentWorkflowApproval::query()
            ->with('actor:id,name')
            ->where('document_version_id', optional($document->currentVersion)->id)
            ->where('step', 'owner_review')
            ->first();

        $versionItems = $document->versions->map(function ($version) use ($document) {
            return $this->versionListItem($document, $version);
        })->values();

        return array_merge(
            compact('document', 'ownerReview', 'versionItems'),
            $this->documentDetailPayload($document, $versionItems)
        );
    }

    private function documentDetailPayload(ControlledDocument $document, $versionItems): array
    {
        $version = $document->currentVersion;
        $publishedVersion = $document->versions->first(function ($item) use ($document) {
            return (int) $document->current_version_id === (int) $item->id && $document->isPublished();
        }) ?: $document->versions->first(fn ($item) => $item->published_at);

        $draftVersion = $document->versions->first(function ($item) use ($publishedVersion) {
            if ($publishedVersion && (int) $item->id === (int) $publishedVersion->id) {
                return false;
            }

            return ! $item->published_at || $item->status === 'draft';
        });

        $reviewDate = optional($version)->review_date;
        $reviewCycle = $reviewDate ? $reviewDate->format('M j, Y') : null;
        if (! $reviewCycle && optional($document->category)->default_review_cycle) {
            $reviewCycle = $document->category->default_review_cycle.' months';
        }

        $signingVersion = $publishedVersion ?: $version;
        $requests = collect($document->signatureRequests ?? [])
            ->when($signingVersion, fn ($rows) => $rows->where('document_version_id', $signingVersion->id))
            ->values();

        $workflowState = $this->workflowUiState($document, $version);
        $workflowLabel = $workflowState['label'];
        $documentComments = $this->documentComments($document);

        return [
            'publishedLabel' => $publishedVersion ? 'v'.ltrim((string) $publishedVersion->version_number, 'vV') : '—',
            'draftLabel' => $draftVersion
                ? 'v'.ltrim((string) $draftVersion->version_number, 'vV').' - '.$workflowLabel
                : ($document->isPublished() ? '—' : ('v'.ltrim((string) optional($version)->version_number, 'vV').' - '.$workflowLabel)),
            'reviewCycle' => $reviewCycle ?: '—',
            'ownerName' => optional($document->owner)->name ?: 'Unassigned',
            'audienceLabel' => $document->audience_label ?: '—',
            'documentDescription' => trim((string) ($document->description ?? '')),
            'classLabel' => $document->classification === 'signature_required' ? 'Yes - all recipients' : 'No - view only',
            'documentDueDate' => $this->formatMemberDate($this->memberDueDate($document)),
            'documentPublishDate' => $this->memberPublishDate($document),
            'files' => $this->detailFiles($version),
            'audienceRows' => $this->detailAudienceRows($document),
            'signingStats' => $this->detailSigningStats($requests),
            'signingRoutes' => $this->detailSigningRoutes($requests),
            'approvalRows' => $this->detailApprovalRows($document, $version),
            'signatoryRecords' => $this->detailMemberRecords($document, $requests),
            'memberListTitle' => $this->memberListTitle($document),
            'isSignatureRequired' => $document->isSignatureRequired(),
            'timelineItems' => $versionItems,
            'statusHistoryItems' => $this->statusFlowItems($document, $version),
            'documentComments' => $documentComments,
            'workflowCommentsHasMore' => $this->documentCommentsQuery($document)->count() > self::WORKFLOW_COMMENTS_PREVIEW,
            'workflowState' => $workflowState,
        ];
    }

    public function comments(Request $request, $id)
    {
        $document = ControlledDocument::query()->findOrFail($id);
        $beforeId = max(0, (int) $request->query('before_id', 0));
        $limit = self::WORKFLOW_COMMENTS_PREVIEW;

        $rows = $this->documentCommentsQuery($document, $beforeId)
            ->limit($limit + 1)
            ->get();
        $hasMore = $rows->count() > $limit;
        $comments = $rows
            ->take($limit)
            ->map(fn ($event) => $this->commentCard($event))
            ->values()
            ->all();

        return response()->json([
            'success' => true,
            'comments' => $comments,
            'has_more' => $hasMore,
        ]);
    }

    private function documentCommentsQuery(ControlledDocument $document, int $beforeId = 0)
    {
        $query = ControlledDocumentAuditEvent::query()
            ->with(['actor:id,name', 'version:id,version_number'])
            ->where('document_id', $document->id)
            ->where('event_type', 'comment')
            ->orderByDesc('id');

        if ($beforeId > 0) {
            $query->where('id', '<', $beforeId);
        }

        return $query;
    }

    private function documentComments(ControlledDocument $document, ?int $limit = null, int $beforeId = 0): array
    {
        $limit = $limit ?? self::WORKFLOW_COMMENTS_PREVIEW;

        return $this->documentCommentsQuery($document, $beforeId)
            ->limit($limit)
            ->get()
            ->map(fn ($event) => $this->commentCard($event))
            ->values()
            ->all();
    }

    private function commentCard(ControlledDocumentAuditEvent $event): array
    {
        return $this->workflowService()->commentCard($event);
    }

    private function memberListTitle(ControlledDocument $document): string
    {
        $label = trim((string) ($document->audience_label ?: ''));
        if ($label === '' || $label === '—') {
            return 'Audience Member List';
        }

        if (! preg_match('/^all\s+/i', $label)) {
            $label = 'All '.$label;
        }

        return \Illuminate\Support\Str::title($label);
    }

    private function workflowStatusCatalog(): array
    {
        return $this->workflowService()->catalog();
    }

    private function currentWorkflowStatusKey(ControlledDocument $document, ?ControlledDocumentVersion $version, $owner, $final): string
    {
        return $this->workflowService()->currentKey($document, $version, $owner, $final);
    }

    private function statusFlowItems(ControlledDocument $document, ?ControlledDocumentVersion $version): array
    {
        return $this->workflowService()->historyItems($document, $version);
    }

    private function detailFiles(?ControlledDocumentVersion $version)
    {
        if (! $version) {
            return collect();
        }

        $files = $version->files ?? collect();
        if ($files->isEmpty() && $version->file_path) {
            $files = collect([(object) [
                'file_name' => $version->file_name ?: basename($version->file_path),
                'file_path' => $version->file_path,
            ]]);
        }

        return $files
            ->unique(fn ($file) => strtolower(trim((string) ($file->file_path ?: $file->file_name))))
            ->values();
    }

    private function detailAudienceRows(ControlledDocument $document): array
    {
        $rules = collect($document->audienceRules ?? []);
        if ($rules->isEmpty()) {
            return [];
        }

        [$key, $ids] = $this->audienceFromRules($rules);
        $count = $this->audienceUserCount($key, array_map('intval', $ids));
        $details = [
            'all_employees' => 'All sites, all departments, active learners',
            'hourly_employees' => 'Hourly employees only',
            'salaried_employees' => 'Salaried employees only',
            'contractors' => 'Active contractors',
            'sites' => 'Selected sites',
            'departments' => 'Selected departments',
            'groups' => 'Selected groups',
            'individual_users' => 'Selected individuals',
        ];

        return [[
            'title' => $document->audience_label ?: (self::AUDIENCE_OPTIONS[$key][0] ?? 'Audience'),
            'detail' => $details[$key] ?? 'Assigned audience',
            'count' => $count === 1 ? '1 user' : number_format($count).' users',
        ]];
    }

    private function detailSigningStats($requests): array
    {
        $signed = $requests->where('status', 'signed')->count();
        $overdue = $requests->filter(function ($request) {
            if ($request->status === 'overdue') {
                return true;
            }

            return $request->status === 'pending'
                && $request->due_date
                && $request->due_date->lt(now()->startOfDay());
        })->count();
        $pending = $requests->where('status', 'pending')->count() - $requests->filter(function ($request) {
            return $request->status === 'pending'
                && $request->due_date
                && $request->due_date->lt(now()->startOfDay());
        })->count();
        $assigned = $requests->count();
        $complete = $assigned > 0 ? (int) round(($signed / $assigned) * 100) : 0;

        return [
            'assigned' => $assigned,
            'signed' => $signed,
            'pending' => max(0, $pending),
            'overdue' => $overdue,
            'complete' => $complete,
        ];
    }

    private function detailSigningRoutes($requests): array
    {
        $colors = [
            'Account e-sign' => '#039855',
            'Hourly validation' => '#EC930D',
            'Facilitator / witness' => '#d92d20',
            'Drawn signature' => '#5170fe',
        ];

        return collect($requests)
            ->groupBy(function ($request) {
                $method = optional($request->signature)->signature_method ?: $request->source;

                return $this->signatureMethodLabel($method) ?: 'Assigned';
            })
            ->map(function ($rows, $label) use ($colors) {
                $assigned = $rows->count();
                $signed = $rows->where('status', 'signed')->count();
                $pct = $assigned ? (int) round(($signed / $assigned) * 100) : 0;

                return [
                    $label,
                    $assigned === 1 ? '1 assigned' : $assigned.' assigned',
                    $pct,
                    $colors[$label] ?? '#5170fe',
                ];
            })
            ->values()
            ->all();
    }

    private function detailApprovalRows(ControlledDocument $document, ?ControlledDocumentVersion $version): array
    {
        $approvals = collect(optional($version)->approvals ?? []);
        $ownerApproval = $approvals->firstWhere('step', 'owner_review');
        $finalApproval = $approvals->firstWhere('step', 'final_approval');

        return [
            [
                'Document Owner Review',
                optional(optional($version)->ownerReviewer)->name ?: 'Unassigned',
                $ownerApproval && $ownerApproval->status === 'approved' ? 'Approved' : 'Pending',
                $ownerApproval && $ownerApproval->status === 'approved' ? 'green' : 'yellow',
            ],
            [
                'Publish Authorization',
                optional(optional($version)->finalApprover)->name ?: 'Unassigned',
                $finalApproval && $finalApproval->status === 'approved' ? 'Approved' : 'Pending',
                $finalApproval && $finalApproval->status === 'approved' ? 'green' : 'yellow',
            ],
        ];
    }

    private function detailMemberRecords(ControlledDocument $document, $requests): array
    {
        $isSignature = $document->isSignatureRequired();
        $rules = collect($document->audienceRules ?? []);
        if ($rules->isEmpty()) {
            return $this->detailSignatoryRecords($requests, $document);
        }

        [$key, $ids] = $this->audienceFromRules($rules);
        $users = $this->audienceUsers($key, array_map('intval', $ids));
        if ($users->isEmpty()) {
            return $this->detailSignatoryRecords($requests, $document);
        }

        $colors = ['#039855', '#EC930D', '#d92d20', '#5170fe', '#7c6fe0'];
        $requestsByUser = collect($requests)->keyBy('user_id');
        $audienceLabel = $document->audience_label ?: (self::AUDIENCE_OPTIONS[$key][0] ?? 'Audience');
        $readDates = $isSignature ? collect() : $this->memberReadDates($document);
        $dueDate = $this->memberDueDate($document);
        $publishDate = $this->memberPublishDate($document);

        return $users->values()->map(function ($user, $index) use ($colors, $requestsByUser, $audienceLabel, $isSignature, $readDates, $dueDate, $publishDate) {
            $name = $user->name ?: 'Unnamed user';
            $identifier = $user->payroll_id ?: $user->email;
            $request = $requestsByUser->get($user->id);
            $meta = $identifier ? $identifier.' · '.$audienceLabel : $audienceLabel;

            if ($isSignature) {
                if ($request) {
                    $method = optional($request->signature)->signature_method ?: $request->source ?: $audienceLabel;
                    $meta = trim(($identifier ? $identifier.' · ' : '').($this->signatureMethodLabel($method) ?: $audienceLabel));
                }

                return $this->signatureMemberRow(
                    $name,
                    $colors[$index % count($colors)],
                    $meta ?: $audienceLabel,
                    $request,
                    $dueDate
                );
            }

            $readAt = $readDates->get($user->id);

            return $this->companyMemberRow(
                $name,
                $colors[$index % count($colors)],
                $meta ?: $audienceLabel,
                $readAt,
                $dueDate,
                $publishDate
            );
        })->all();
    }

    private function detailSignatoryRecords($requests, ControlledDocument $document): array
    {
        $colors = ['#039855', '#EC930D', '#d92d20', '#5170fe', '#7c6fe0'];
        $isSignature = $document->isSignatureRequired();
        $readDates = $isSignature ? collect() : $this->memberReadDates($document);
        $dueDate = $this->memberDueDate($document);
        $publishDate = $this->memberPublishDate($document);

        return $requests->values()->map(function ($request, $index) use ($colors, $isSignature, $readDates, $dueDate, $publishDate) {
            $user = $request->user;
            $name = optional($user)->name ?: 'Unassigned user';
            $method = optional($request->signature)->signature_method ?: $request->source ?: 'Assigned';
            $identifier = optional($user)->payroll_id ?: optional($request)->employee_number;
            $meta = trim(($identifier ? $identifier.' · ' : '').$this->signatureMethodLabel($method)) ?: 'Assigned';

            if ($isSignature) {
                return $this->signatureMemberRow($name, $colors[$index % count($colors)], $meta, $request, $dueDate);
            }

            $readAt = optional($user)->id ? $readDates->get($user->id) : null;

            return $this->companyMemberRow($name, $colors[$index % count($colors)], $meta, $readAt, $dueDate, $publishDate);
        })->all();
    }

    private function signatureMemberRow(string $name, string $color, string $meta, $request, $dueDate = null): array
    {
        $due = optional($request)->due_date ?: $dueDate;
        $status = $request ? $this->signatoryStatus($request, $due) : 'Pending';
        $tone = match ($status) {
            'Signed' => 'green',
            'Overdue' => 'red',
            default => 'yellow',
        };
        $signDate = '—';
        if ($request && $status === 'Signed') {
            $signDate = optional(optional($request->signature)->signed_at ?: $request->completed_at)->format('M j, Y') ?: '—';
        }

        return $this->memberRowPayload(
            $name,
            $color,
            $meta,
            $status,
            $tone,
            $this->formatMemberDate($due),
            $signDate
        );
    }

    private function companyMemberRow(string $name, string $color, string $meta, $readAt, $dueDate = null, $publishDate = null): array
    {
        $isRead = ! empty($readAt);
        $isOverdue = ! $isRead && ($this->dateValue($dueDate)?->lt(now()->startOfDay()) ?? false);
        $status = $isRead ? 'Read' : ($isOverdue ? 'Overdue' : 'Unread');
        $tone = $isRead ? 'green' : ($isOverdue ? 'red' : 'gray');

        return $this->memberRowPayload(
            $name,
            $color,
            $meta,
            $status,
            $tone,
            $publishDate ?: '—',
            $this->formatMemberDate($readAt)
        );
    }

    private function memberRowPayload(string $name, string $color, string $meta, string $status, string $tone, string $colA, string $colB): array
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $initials = strtoupper(substr($parts[0] ?? 'U', 0, 1).substr($parts[1] ?? '', 0, 1));

        return [
            'initials' => $initials,
            'color' => $color,
            'name' => $name,
            'meta' => $meta,
            'status' => $status,
            'tone' => $tone,
            'col_a' => $colA,
            'col_b' => $colB,
        ];
    }

    private function memberReadDates(ControlledDocument $document)
    {
        $version = $document->relationLoaded('currentVersion')
            ? $document->currentVersion
            : $document->currentVersion()->with('files')->first();

        if (! $version) {
            return collect();
        }

        if (! $version->relationLoaded('files')) {
            $version->load('files');
        }

        $stored = ControlledDocumentRead::query()
            ->where('document_version_id', $version->id)
            ->pluck('read_at', 'user_id');

        $computed = ControlledDocumentViewEvent::readDatesForVersion($version);
        foreach ($computed as $userId => $readAt) {
            if ($stored->has($userId)) {
                continue;
            }
            ControlledDocumentRead::remember($version, (int) $userId, $readAt);
            $stored->put($userId, $readAt);
        }

        return $stored;
    }

    private function memberDueDate(ControlledDocument $document)
    {
        $version = $document->currentVersion;

        return optional($version)->due_date ?: optional($version)->effective_date;
    }

    private function formatMemberDate($value): string
    {
        $date = $this->dateValue($value);

        return $date ? $date->format('M j, Y') : '—';
    }

    private function dateValue($value): ?\Carbon\Carbon
    {
        if (empty($value)) {
            return null;
        }
        if ($value instanceof \Carbon\Carbon) {
            return $value;
        }

        try {
            return \Carbon\Carbon::parse($value);
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function memberPublishDate(ControlledDocument $document): string
    {
        $version = $document->currentVersion;

        return optional(optional($version)->published_at)->format('M j, Y') ?: '—';
    }

    private function signatoryStatus($request, $dueDate = null): string
    {
        if ($request->status === 'signed') {
            return 'Signed';
        }
        if ($request->status === 'overdue') {
            return 'Overdue';
        }
        $due = $request->due_date ?: $dueDate;
        if ($request->status === 'pending' && ($this->dateValue($due)?->lt(now()->startOfDay()) ?? false)) {
            return 'Overdue';
        }

        return 'Pending';
    }

    private function signatureMethodLabel(?string $method): string
    {
        return match ($method) {
            'typed_name', 'account_esign', 'account e-sign' => 'Account e-sign',
            'employee_number', 'hourly_validation' => 'Hourly validation',
            'facilitator', 'facilitator_attestation', 'witness' => 'Facilitator / witness',
            'drawn', 'signature_pad' => 'Drawn signature',
            default => $method ? str_replace('_', ' ', $method) : '',
        };
    }

    private function versionListItem(ControlledDocument $document, ControlledDocumentVersion $version): array
    {
        $isCurrent = (int) $document->current_version_id === (int) $version->id;
        $status = 'Draft';
        if ($version->status === 'superseded') {
            $status = 'Superseded';
        } elseif ($isCurrent && $document->isPublished()) {
            $status = 'Published';
        } elseif ($isCurrent) {
            $approvals = $version->relationLoaded('approvals')
                ? $version->approvals
                : $version->approvals()->get();
            $owner = collect($approvals)->firstWhere('step', 'owner_review');
            $final = collect($approvals)->firstWhere('step', 'final_approval');
            $status = $this->workflowStatusCatalog()[$this->currentWorkflowStatusKey($document, $version, $owner, $final)]['label'] ?? 'Draft';
        } elseif ($version->published_at) {
            $status = 'Published';
        }

        $date = optional($version->published_at ?: $version->created_at)->format('M j, Y');
        $actorName = $status === 'Published'
            ? (optional($version->publisher)->name ?: optional($version->creator)->name)
            : (optional($version->creator)->name ?: optional($version->publisher)->name);
        $headline = $isCurrent
            ? ($document->isPublished() ? 'Current published version' : 'Current working version')
            : ($version->status === 'superseded' ? 'Retained for authorized administrators' : 'Prior version');
        $number = 'v'.ltrim((string) $version->version_number, 'vV');

        $cardTitle = match ($status) {
            'Published' => $number.' Published',
            'Pending Review', 'Reviewed' => $number.' Review Pending',
            'Pending Approval' => $number.' Approval Pending',
            'Reviewer Rework', 'Approval Rework', 'Rejected' => $number.' '.$status,
            'Superseded', 'Archived' => $number.' Archived',
            default => $number.' Draft Created',
        };
        $tone = DocumentWorkflowStatus::slugFromLabel($status);
        $cardMeta = implode(' · ', array_filter([
            $date,
            $actorName ? 'by '.$actorName : null,
        ]));

        return [
            'id' => $version->id,
            'number' => $number,
            'status' => $status,
            'is_current' => $isCurrent,
            'headline' => $headline,
            'date' => $date,
            'summary' => $version->change_summary,
            'tone' => $tone,
            'card_title' => $cardTitle,
            'card_meta' => $cardMeta,
            'actor' => $actorName,
            'include_in_history' => $version->status !== 'superseded',
        ];
    }

    private function normalizeVersionNumber(string $value): string
    {
        $value = trim($value);
        $value = ltrim($value, 'vV');

        return $value;
    }

    private function nextVersionNumber(ControlledDocument $document): string
    {
        $current = $this->normalizeVersionNumber((string) optional($document->currentVersion)->version_number ?: '1.0');
        if (! preg_match('/^(\d+)\.(\d+)$/', $current, $matches)) {
            $matches = [null, 1, 0];
        }

        $major = (int) $matches[1];
        $minor = (int) $matches[2];

        do {
            $minor++;
            $next = $major.'.'.$minor;
        } while (
            ControlledDocumentVersion::query()
                ->where('document_id', $document->id)
                ->where('version_number', $next)
                ->exists()
        );

        return $next;
    }

    private function attachUploadedFilesToVersion(ControlledDocumentVersion $version, array $files): void
    {
        $primary = null;

        foreach (array_values($files) as $index => $file) {
            $stored = [
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $file->store('controlled-documents', 'public'),
                'file_mime' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'sort_order' => $index + 1,
            ];

            ControlledDocumentVersionFile::create([
                'document_version_id' => $version->id,
                'file_name' => $stored['file_name'],
                'file_path' => $stored['file_path'],
                'file_mime' => $stored['file_mime'],
                'file_size' => $stored['file_size'],
                'sort_order' => $stored['sort_order'],
            ]);

            if ($index === 0) {
                $primary = $stored;
            }
        }

        if ($primary) {
            $version->update([
                'source_type' => 'upload',
                'file_name' => $primary['file_name'],
                'file_path' => $primary['file_path'],
                'file_mime' => $primary['file_mime'],
                'file_size' => $primary['file_size'],
            ]);
        }
    }

    private function copyVersionFiles(ControlledDocumentVersion $from, ControlledDocumentVersion $to): void
    {
        $files = $from->files;
        if ($files->isEmpty() && $from->file_path) {
            $files = collect([(object) [
                'file_name' => $from->file_name,
                'file_path' => $from->file_path,
                'file_mime' => $from->file_mime,
                'file_size' => $from->file_size,
                'sort_order' => 1,
            ]]);
        }

        $primaryPath = $to->file_path;
        foreach ($files as $index => $file) {
            $newPath = $file->file_path;
            if ($file->file_path && Storage::disk('public')->exists($file->file_path)) {
                $extension = pathinfo($file->file_path, PATHINFO_EXTENSION);
                $newPath = 'controlled-documents/'.Str::random(40).($extension ? '.'.$extension : '');
                Storage::disk('public')->copy($file->file_path, $newPath);
            }

            ControlledDocumentVersionFile::create([
                'document_version_id' => $to->id,
                'file_name' => $file->file_name,
                'file_path' => $newPath,
                'file_mime' => $file->file_mime,
                'file_size' => $file->file_size,
                'sort_order' => $file->sort_order ?? ($index + 1),
            ]);

            if ($index === 0) {
                $primaryPath = $newPath;
            }
        }

        if ($primaryPath && $primaryPath !== $to->file_path) {
            $to->update(['file_path' => $primaryPath]);
        }
    }

    private function purgeDocument(ControlledDocument $document): void
    {
        $versions = ControlledDocumentVersion::withTrashed()
            ->with(['files', 'signatures'])
            ->where('document_id', $document->id)
            ->get();
        $versionIds = $versions->pluck('id')->all();

        foreach ($versions as $version) {
            foreach ($version->files as $file) {
                if ($file->file_path) {
                    Storage::disk('public')->delete($file->file_path);
                }
            }
            if ($version->file_path) {
                Storage::disk('public')->delete($version->file_path);
            }
            foreach ($version->signatures as $signature) {
                if ($signature->signature_file) {
                    Storage::disk('public')->delete($signature->signature_file);
                }
            }
        }

        if ($versionIds) {
            ControlledDocumentVersionFile::query()->whereIn('document_version_id', $versionIds)->delete();
            ControlledDocumentAudienceSnapshot::query()->whereIn('document_version_id', $versionIds)->delete();
            ControlledDocumentWorkflowApproval::query()->whereIn('document_version_id', $versionIds)->delete();
            ControlledDocumentSignature::query()->whereIn('document_version_id', $versionIds)->delete();
            ControlledDocumentViewEvent::query()->whereIn('document_version_id', $versionIds)->delete();
            ControlledDocumentRead::query()->whereIn('document_version_id', $versionIds)->delete();
            ControlledDocumentSignatureRequest::withTrashed()->whereIn('document_version_id', $versionIds)->forceDelete();
        }

        ControlledDocumentAudienceRule::withTrashed()->where('document_id', $document->id)->forceDelete();
        ControlledDocumentSignatureRequest::withTrashed()->where('document_id', $document->id)->forceDelete();
        ControlledDocumentReviewCycle::withTrashed()->where('document_id', $document->id)->forceDelete();
        ControlledDocumentAuditEvent::query()->where('document_id', $document->id)->delete();
        ControlledDocumentNotificationLog::query()->where('document_id', $document->id)->delete();
        ControlledDocumentUpdateHistory::query()->where('document_id', $document->id)->delete();

        $document->update(['current_version_id' => null]);
        ControlledDocumentVersion::withTrashed()->where('document_id', $document->id)->forceDelete();
        $document->forceDelete();
    }

    private function copyAudienceRulesToVersion(ControlledDocument $document, int $fromVersionId, int $toVersionId, ?int $userId): void
    {
        $rules = $document->audienceRules->where('document_version_id', $fromVersionId);
        if ($rules->isEmpty()) {
            $rules = $document->audienceRules;
        }

        foreach ($rules as $rule) {
            ControlledDocumentAudienceRule::create([
                'document_id' => $document->id,
                'document_version_id' => $toVersionId,
                'rule_type' => $rule->rule_type,
                'rule_value' => $rule->rule_value,
                'match_mode' => $rule->match_mode,
                'required_flag' => $rule->required_flag,
                'sort_order' => $rule->sort_order,
                'created_by' => $userId,
            ]);
        }
    }
}
