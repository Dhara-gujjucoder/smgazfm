@php
    $showSignatureCompletion = $showSignatureCompletion ?? true;
    $statusHistoryItems = $statusHistoryItems ?? [];
    $documentComments = $documentComments ?? [];
    $workflowCommentsHasMore = $workflowCommentsHasMore ?? false;
    $documentDescription = $documentDescription ?? trim((string) (optional($document ?? null)->description ?? ''));
    $currentChangeSummary = $currentChangeSummary ?? trim((string) (optional(optional($document ?? null)->currentVersion)->change_summary ?? ''));
    $workflowState = $workflowState ?? [
        'key' => 'DRAFT',
        'slug' => 'draft',
        'label' => 'Draft',
        'locked' => false,
        'can_comment' => false,
        'rework' => null,
        'forward' => ['action' => 'send_to_review', 'label' => 'Send for Review'],
    ];
    $versionCol = $showSignatureCompletion ? 'col-lg-9' : 'col-lg-5';
@endphp

<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <p class="dc-eyebrow">SOW-02 · Controlled Document Governance · Copper Core Development Program</p>
        <h2 class="fw-bold mb-1">{{ $document->title }}</h2>
        <p class="mb-0 text-muted">Controlled publication with version history, audience targeting, signature
            rules, and approval gates.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.document.dashboard') }}" class="bntsize table-sm-btn big-btn blackbg">
            Back to repository
        </a>
    </div>
</div>
<div class="row g-3 mb-3">
    @if ($showSignatureCompletion)
        <div class="col-lg-3">
            <div class="wf-panel dv-sign-card" style="margin-top:0;">
                <h5 class="dv-section-title">Signature completion</h5>
                <div class="dv-sign-overview">
                    <div class="dv-sign-chart">
                        <canvas id="completionChart" data-signed="{{ (int) $signingStats['signed'] }}"
                            data-pending="{{ (int) $signingStats['pending'] }}"
                            data-overdue="{{ (int) $signingStats['overdue'] }}"
                            data-complete="{{ (int) $signingStats['complete'] }}"></canvas>
                    </div>
                    <div class="dv-sign-kpis">
                        <div class="dv-sign-kpi dv-sign-kpi-signed">
                            <small>Signed</small>
                            <b>{{ $signingStats['signed'] }}</b>
                        </div>
                        <div class="dv-sign-kpi dv-sign-kpi-pending">
                            <small>Pending</small>
                            <b>{{ $signingStats['pending'] }}</b>
                        </div>
                        <div class="dv-sign-kpi dv-sign-kpi-overdue">
                            <small>Overdue</small>
                            <b>{{ $signingStats['overdue'] }}</b>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    <div class="{{ $versionCol }}">
        <div class="wf-panel dv-section-card" style="margin-top:0;">
            @php
                $versionCards = collect($timelineItems ?? [])
                    ->sortByDesc('id')
                    ->values();
            @endphp
            <div class="dv-version-series-head">
                <h5 class="dv-section-title mb-0">All Versions</h5>
                @if ($versionCards->isNotEmpty())
                    <span class="dv-version-count">{{ $versionCards->count() }}</span>
                @endif
            </div>
            <div class="dv-version-list">
                @forelse ($versionCards as $index => $item)
                    @php
                        $isCurrent = !empty($item['is_current']);
                        $status = $item['status'] ?? 'Draft';
                        $statusClass = $item['tone'] ?? \App\Support\DocumentWorkflowStatus::slugFromLabel($status);
                        $statusLabel =
                            $status === 'Superseded' ? 'Archived' : ($status === 'Current draft' ? 'Draft' : $status);
                        $pillTone = 'tone-' . $statusClass;
                        $date = $item['date'] ?? '—';
                        $number = $item['number'] ?? 'v' . ($index + 1);
                        $actor = $item['actor'] ?? null;
                        $meta = implode(' · ', array_filter([$date, $actor]));
                    @endphp
                    <div class="dv-version-row tone-{{ $statusClass }}{{ $isCurrent ? ' is-current' : '' }}">
                        <span class="dv-version-ico" aria-hidden="true"><i class="ti ti-file-text"></i></span>
                        <div class="dv-version-main">
                            <div class="dv-version-row-top">
                                <b>{{ $number }}</b>
                                <div class="dv-version-pills">
                                    @if ($isCurrent)
                                        <span class="dv-version-now">Current</span>
                                    @endif
                                    <span class="sm-pill {{ $pillTone }}">{{ $statusLabel }}</span>
                                </div>
                            </div>
                            <small>{{ $meta !== '' ? $meta : '—' }}</small>
                        </div>
                    </div>
                @empty
                    <p class="cdb-history-empty mb-0">No versions recorded for this document yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@php
    $isSignatureRequired = $isSignatureRequired ?? isset($document) && $document->isSignatureRequired();
@endphp
<div class="row g-3 dv-detail-layout">
    <div class="col-xl-7 d-flex flex-column gap-3">
        <div class="wf-panel dv-profile-card" style="margin-top:0;">
            <div class="dv-profile-head">
                <div>
                    <h5>{{ $document->title ?: 'Untitled document' }}</h5>
                    <p class="mb-0">Controlled document profile and publish settings.</p>
                </div>
            </div>

            <div class="dv-profile-purpose">
                <small>Description / purpose</small>
                <p>{{ $documentDescription !== '' ? $documentDescription : 'No description provided.' }}</p>
            </div>
            @if ($currentChangeSummary !== '')
                <div class="dv-profile-purpose">
                    <small>Change summary</small>
                    <p>{{ $currentChangeSummary }}</p>
                </div>
            @endif

            <div class="dd-meta dv-profile-meta">
                <div>
                    <small>Current Published Version</small>
                    <b>{{ $publishedLabel }}</b>
                </div>
                <div>
                    <small>Draft Version</small>
                    <b id="dvDraftVersionLabel">{{ $draftLabel }}</b>
                </div>
                <div>
                    <small>Document Owner</small>
                    <b>{{ $ownerName }}</b>
                </div>
                <div>
                    <small>Review Cycle</small>
                    <b>{{ $reviewCycle }}</b>
                </div>
                <div>
                    <small>Signature Required</small>
                    <b>{{ $classLabel }}</b>
                </div>
                <div>
                    <small>{{ $isSignatureRequired ?? false ? 'Effective date' : 'Publish date' }}</small>
                    <b>{{ $isSignatureRequired ?? false ? $documentDueDate ?? '—' : $documentPublishDate ?? '—' }}</b>
                </div>
                <div>
                    <small>Target Audience</small>
                    <b>{{ $audienceLabel }}</b>
                </div>
            </div>

            <div class="cdb-files-readonly">
                <small>Document source</small>
                <div class="dv-file-list">
                    @forelse ($files as $file)
                        <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank" rel="noopener"
                            class="cdb-file-link table-sm-btn big-btn blackbg">
                            <span class="dd-doc-ico blue"><i class="ti ti-file-text"></i></span>
                            <span class="dd-doc-cell">
                                <b>{{ $file->file_name }}</b>
                            </span>
                        </a>
                    @empty
                        <p class="cdb-history-empty mb-0">No files attached.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-5 d-flex flex-column gap-3">
        <div class="wf-panel dv-section-card" style="margin-top:0;">
            <h5 class="dv-section-title">Status History</h5>
            <div class="dv-timeline" id="dvStatusTimeline">
                @forelse ($statusHistoryItems as $item)
                    @php
                        $dot = $item['tone'] ?? 'archived';
                        $state = $item['state'] ?? '';
                    @endphp
                    <div
                        class="dv-timeline-item tone-{{ $dot }}{{ $state === 'current' ? ' is-current' : '' }}">
                        <div class="dv-timeline-track">
                            <span class="dv-dot {{ $dot }}"></span>
                        </div>
                        <div class="dv-timeline-card tone-{{ $dot }}">
                            <b>{{ $item['card_title'] }}</b>
                            <small>{{ $item['card_meta'] ?? ($state === 'current' ? 'Current' : '—') }}</small>
                        </div>
                    </div>
                @empty
                    <p class="cdb-history-empty mb-0">No workflow status recorded for this document yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-12">
        
        <div class="wf-panel dv-comment-card dv-workflow-card" style="margin-top:0;">
            <div class="dv-section-head">
                <div class="dv-workflow-head-copy">
                    <span class="dv-workflow-ico" aria-hidden="true"><i class="ti ti-git-fork"></i></span>
                    <div>
                        <h5 class="dv-section-title mb-0">Document Workflow – Status &amp; Transitions</h5>
                        <p class="dv-workflow-head-note mb-0" id="dvWorkflowHeadNote" @if (empty($workflowState['head_note'])) hidden @endif>
                            {{ $workflowState['head_note'] ?? '' }}
                        </p>
                    </div>
                </div>
                <div id="dvCurrentStatusWrap" class="dv-comment-tags">
                    @if (!empty($workflowState['version_label']))
                        <span class="dv-comment-status tone-version">{{ $workflowState['version_label'] }}</span>
                    @endif
                    <span id="dvCurrentStatus" class="dv-comment-status tone-{{ $workflowState['slug'] ?? 'draft' }}">
                        <span class="dv-dot {{ $workflowState['slug'] ?? 'draft' }}"></span>
                        {{ $workflowState['label'] ?? 'Draft' }}
                    </span>
                </div>
            </div>
            <div class="dv-comment-feed" id="dvCommentFeed">
                @forelse ($documentComments as $comment)
                    <div class="dv-comment-item" data-id="{{ $comment['id'] ?? '' }}">
                        <span class="sm-rec-av"
                            style="background:{{ $comment['color'] }}">{{ $comment['initials'] }}</span>
                        <div class="dv-comment-body">
                            <div class="dv-comment-row-top">
                                <div class="dv-comment-identity">
                                    <b>{{ $comment['name'] }}</b>
                                    <small>{{ $comment['time'] }}</small>
                                </div>
                                <div class="dv-comment-tags">
                                    @if (!empty($comment['version_label']))
                                        <span class="dv-comment-status tone-version">{{ $comment['version_label'] }}</span>
                                    @endif
                                    <span class="dv-comment-status tone-{{ $comment['status_class'] }}">
                                        <span class="dv-dot {{ $comment['status_class'] }}"></span>
                                        {{ $comment['status_label'] }}
                                    </span>
                                </div>
                            </div>
                            <p>{{ $comment['text'] }}</p>
                        </div>
                    </div>
                @empty
                    <div class="no_data_img" id="dvCommentEmpty">
                        <div class="text-center w-100 p-2">
                            <img src="{{ asset(Config::get('custom.no_data_image')) }}" alt="">
                        </div>
                        <div class="text-center w-100 p-2 message-text">No workflow notes yet.</div>
                    </div>
                @endforelse
            </div>
            <div class="dv-notes-more" id="dvLoadMoreNotesWrap" @if (! $workflowCommentsHasMore) hidden @endif>
                <button type="button" class="table-sm-btn big-btn blackbg load-more-note" id="dvLoadMoreNotes"
                    @if (isset($document))
                        data-url="{{ route('admin.document.comments.index', $document->id) }}"
                        data-before-id="{{ (int) data_get(last($documentComments) ?: [], 'id', 0) }}"
                    @endif>
                    View Workflow History <i class="ti ti-refresh"></i>
                </button>
            </div>
            @if (isset($document) &&
                    empty($workflowState['locked']) &&
                    (!empty($workflowState['forward']) || !empty($workflowState['rework'])))
                <form id="dvCommentForm" class="dv-workflow-form"
                    action="{{ route('admin.document.comments.store', $document->id) }}" method="POST" novalidate>
                    @csrf
                    <input type="hidden" name="workflow_action" id="dvWorkflowAction" value="">
                    <div class="dv-comment-compose">
                        <label class="dv-workflow-label" for="dvCommentInput">Documents Submission</label>
                        <textarea name="comment" id="dvCommentInput" class="form-control" placeholder="Add a note for this status change (required)..."
                            maxlength="5000" required></textarea>
                        <div class="note-box mb-0 ">
                            <strong>Note: </strong>
                            <span id="dvWorkflowActionNote">{{ $workflowState['action_note'] ?? 'Add a note, then continue to the next status.' }}</span>
                        </div>

                        <div class="invalid-feedback d-none" id="dvCommentError" role="alert"></div>
                        <div class="dv-comments">
                            <button type="submit" class="table-sm-btn big-btn blackbg" id="dvCommentRework"
                                data-action="{{ $workflowState['rework']['action'] ?? 'send_back' }}"
                                @if (empty($workflowState['rework'])) hidden disabled @endif>
                                {{ $workflowState['rework']['label'] ?? 'Request Rework' }}
                            </button>
                            <button type="submit" class="table-sm-btn big-btn bluebg greenbtn" id="dvCommentApprove"
                                data-action="{{ $workflowState['forward']['action'] ?? 'send_to_review' }}"
                                @if (empty($workflowState['forward'])) hidden disabled @endif>
                                {{ $workflowState['forward']['label'] ?? 'Send for Review' }}
                            </button>
                        </div>
                    </div>
                </form>
            @elseif (isset($document) && !empty($workflowState['locked']))
                <div class="note-box mb-0 mt-3" id="dvWorkflowClosedNote">
                    <strong>Note: </strong>
                    {{ $workflowState['action_note'] ?? 'Notes and status updates are closed.' }}
                </div>
                @endif
              
            
        
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-12">
        <div class="wf-panel dv-records-card" style="margin-top:0;">
            <div class="dv-member-head">
                <label class="dv-section-title">{{ $memberListTitle ?? 'Audience Member List' }}</label>
                <div class="dv-member-filters">
                    <div class="sm-filters">
                        <div class="sm-filter dv-member-search">
                            <input type="text" id="signatorySearch" class="form-control"
                                placeholder="Search member...">
                        </div>
                        <div class="sm-filter dv-member-status">
                            <select id="signatoryStatusFilter" class="form-control select2">
                                <option value="all">All</option>
                                @if ($isSignatureRequired)
                                    <option value="Pending">Pending</option>
                                    <option value="Signed">Signed</option>
                                    <option value="Overdue">Overdue</option>
                                @else
                                    <option value="Unread">Unread</option>
                                    <option value="Read">Read</option>
                                    <option value="Overdue">Overdue</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <button type="button" id="signatoryFilterApply"
                        class="table-sm-btn big-btn blackbg">Apply</button>
                </div>
            </div>
            <div class="dv-rec-table dv-member-table">
                <div class="dv-rec-table-head">
                    <span>Member</span>
                    <span>Status</span>
                    @if ($isSignatureRequired)
                        <span>Due Date</span>
                        <span>Sign Date</span>
                    @else
                        <span>Publish Date</span>
                        <span>Read Date</span>
                    @endif
                </div>
                @forelse ($signatoryRecords as $rec)
                    <div class="dv-rec-table-row" data-status="{{ $rec['status'] }}">
                        <a href="javascript:void(0)" class="dv-rec-person">
                            <span class="sm-rec-av"
                                style="background:{{ $rec['color'] }}">{{ $rec['initials'] }}</span>
                            <div>
                                <b>{{ $rec['name'] }}</b>
                                <small>{{ $rec['meta'] }}</small>
                            </div>
                        </a>
                        <span class="sm-pill {{ $rec['tone'] }}">{{ $rec['status'] }}</span>
                        <span class="dv-rec-date">{{ $rec['col_a'] }}</span>
                        <span class="dv-rec-date">{{ $rec['col_b'] }}</span>
                    </div>
                @empty
                    <p class="cdb-history-empty mb-0">No audience members assigned to this document.</p>
                @endforelse
            </div>
            <div class="dv-member-pager" id="memberListPager"></div>
        </div>
    </div>
</div>
<script>
    (function() {
        var pageSize = 20;
        var currentPage = 1;
        var applyBtn = document.getElementById('signatoryFilterApply');
        var pager = document.getElementById('memberListPager');
        var rows = Array.prototype.slice.call(document.querySelectorAll('.dv-rec-table-row'));
        if (!rows.length) {
            return;
        }

        function matchedRows() {
            var query = (document.getElementById('signatorySearch')?.value || '').trim().toLowerCase();
            var status = document.getElementById('signatoryStatusFilter')?.value || 'all';

            return rows.filter(function(row) {
                var name = (row.querySelector('.dv-rec-person b')?.textContent || '').toLowerCase();
                var sub = (row.querySelector('.dv-rec-person small')?.textContent || '').toLowerCase();
                var rowStatus = row.getAttribute('data-status') || '';
                var matchSearch = !query || name.indexOf(query) !== -1 || sub.indexOf(query) !== -1;
                var matchStatus = status === 'all' || rowStatus === status;
                return matchSearch && matchStatus;
            });
        }

        function renderPager(totalPages) {
            if (!pager) {
                return;
            }
            if (totalPages <= 1) {
                pager.innerHTML = '';
                pager.style.display = 'none';
                return;
            }
            pager.style.display = 'flex';
            var html = '<button type="button" class="dv-page-btn" data-page="prev">&lt;</button>';
            for (var i = 1; i <= totalPages; i++) {
                html += '<button type="button" class="dv-page-btn' + (i === currentPage ? ' is-active' : '') +
                    '" data-page="' + i + '">' + i + '</button>';
            }
            html += '<button type="button" class="dv-page-btn" data-page="next">&gt;</button>';
            pager.innerHTML = html;
        }

        function renderPage() {
            var matched = matchedRows();
            var totalPages = Math.max(1, Math.ceil(matched.length / pageSize));
            if (currentPage > totalPages) {
                currentPage = totalPages;
            }
            var start = (currentPage - 1) * pageSize;
            var visible = matched.slice(start, start + pageSize);
            rows.forEach(function(row) {
                row.style.display = 'none';
            });
            visible.forEach(function(row) {
                row.style.display = '';
            });
            renderPager(matched.length ? totalPages : 0);
        }

        if (applyBtn) {
            applyBtn.addEventListener('click', function() {
                currentPage = 1;
                renderPage();
            });
        }
        document.getElementById('signatorySearch')?.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                currentPage = 1;
                renderPage();
            }
        });
        pager?.addEventListener('click', function(e) {
            var btn = e.target.closest('[data-page]');
            if (!btn) {
                return;
            }
            var matched = matchedRows();
            var totalPages = Math.max(1, Math.ceil(matched.length / pageSize));
            var next = btn.getAttribute('data-page');
            if (next === 'prev') {
                currentPage = Math.max(1, currentPage - 1);
            } else if (next === 'next') {
                currentPage = Math.min(totalPages, currentPage + 1);
            } else {
                currentPage = parseInt(next, 10) || 1;
            }
            renderPage();
        });

        renderPage();
    })();
</script>
<script>
    (function() {
        var form = document.getElementById('dvCommentForm');
        var feed = document.getElementById('dvCommentFeed');
        var commentBox = document.getElementById('dvCommentInput');
        var commentError = document.getElementById('dvCommentError');
        var workflowAction = document.getElementById('dvWorkflowAction');
        var timeline = document.getElementById('dvStatusTimeline');
        if (!form || !feed) {
            return;
        }

        var postUrl = form.getAttribute('action');

        function setCommentError(message) {
            if (commentBox) {
                commentBox.classList.toggle('is-invalid', !!message);
            }
            if (!commentError) {
                return;
            }
            commentError.textContent = message || '';
            commentError.classList.toggle('d-none', !message);
            commentError.classList.toggle('d-block', !!message);
        }

        function escapeHtml(value) {
            return String(value || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function appendComment(comment) {
            var empty = document.getElementById('dvCommentEmpty');
            if (empty) {
                empty.remove();
            }
            var item = document.createElement('div');
            item.className = 'dv-comment-item';
            if (comment.id) {
                item.setAttribute('data-id', comment.id);
            }
            var statusClass = comment.status_class || 'draft';
            var tags = '<div class="dv-comment-tags">';
            if (comment.version_label) {
                tags += '<span class="dv-comment-status tone-version">' + escapeHtml(comment.version_label) + '</span>';
            }
            tags += '<span class="dv-comment-status tone-' + escapeHtml(statusClass) + '">' +
                '<span class="dv-dot ' + escapeHtml(statusClass) + '"></span>' +
                escapeHtml(comment.status_label || 'Draft') +
                '</span></div>';
            item.innerHTML =
                '<span class="sm-rec-av" style="background:' + escapeHtml(comment.color || '#d22730') + '">' +
                escapeHtml(comment.initials || 'U') + '</span>' +
                '<div class="dv-comment-body">' +
                '<div class="dv-comment-row-top">' +
                '<div class="dv-comment-identity">' +
                '<b>' + escapeHtml(comment.name || 'User') + '</b>' +
                '<small>' + escapeHtml(comment.time || 'Just now') + '</small>' +
                '</div>' + tags +
                '</div>' +
                '<p></p>' +
                '</div>';
            item.querySelector('p').textContent = comment.text || '';
            feed.insertBefore(item, feed.firstChild);
            feed.scrollTop = 0;
        }

        function renderStatusHistory(items) {
            if (!timeline) {
                return;
            }
            if (!items || !items.length) {
                timeline.innerHTML =
                    '<p class="cdb-history-empty mb-0">No workflow status recorded for this document yet.</p>';
                return;
            }
            timeline.innerHTML = items.map(function(item) {
                var dot = item.tone || 'archived';
                var state = item.state || '';
                var current = state === 'current' ? ' is-current' : '';
                return '<div class="dv-timeline-item tone-' + escapeHtml(dot) + current + '">' +
                    '<div class="dv-timeline-track"><span class="dv-dot ' + escapeHtml(dot) +
                    '"></span></div>' +
                    '<div class="dv-timeline-card tone-' + escapeHtml(dot) + '">' +
                    '<b>' + escapeHtml(item.card_title || 'Status') + '</b>' +
                    '<small>' + escapeHtml(item.card_meta || (state === 'current' ? 'Current' : '—')) +
                    '</small>' +
                    '</div></div>';
            }).join('');
        }

        function renderCurrentStatus(workflow) {
            var wrap = document.getElementById('dvCurrentStatusWrap');
            var currentStatus = document.getElementById('dvCurrentStatus');
            if (!currentStatus || !workflow.label) {
                return;
            }
            var slug = workflow.slug || 'draft';
            currentStatus.hidden = false;
            currentStatus.className = 'dv-comment-status tone-' + slug;
            currentStatus.innerHTML = '<span class="dv-dot ' + escapeHtml(slug) + '"></span>' +
                escapeHtml(workflow.label);
            if (!wrap) {
                return;
            }
            var versionTag = wrap.querySelector('.tone-version');
            if (workflow.version_label) {
                if (!versionTag) {
                    versionTag = document.createElement('span');
                    versionTag.className = 'dv-comment-status tone-version';
                    wrap.insertBefore(versionTag, currentStatus);
                }
                versionTag.textContent = workflow.version_label;
            } else if (versionTag) {
                versionTag.remove();
            }
        }

        function applyWorkflow(workflow) {
            if (!workflow) {
                return;
            }
            renderCurrentStatus(workflow);
            if (workflow.locked) {
                if (form) {
                    form.remove();
                }
                var closed = document.getElementById('dvWorkflowClosedNote');
                if (!closed) {
                    closed = document.createElement('div');
                    closed.className = 'note-box mb-0 mt-3';
                    closed.id = 'dvWorkflowClosedNote';
                    feed.parentNode.appendChild(closed);
                }
                closed.innerHTML = '<strong>Note: </strong>' + escapeHtml(workflow.action_note ||
                    'Notes and status updates are closed.');
                var headNote = document.getElementById('dvWorkflowHeadNote');
                if (headNote) {
                    if (workflow.head_note) {
                        headNote.hidden = false;
                        headNote.textContent = workflow.head_note;
                    } else {
                        headNote.hidden = true;
                    }
                }
                return;
            }

            function syncButton(id, config) {
                var button = document.getElementById(id);
                if (!button) {
                    return;
                }
                if (config) {
                    button.hidden = false;
                    button.disabled = false;
                    button.setAttribute('data-action', config.action);
                    button.textContent = config.label;
                } else {
                    button.hidden = true;
                    button.disabled = true;
                }
            }
            syncButton('dvCommentApprove', workflow.forward);
            syncButton('dvCommentRework', workflow.rework);
            var actionNote = document.getElementById('dvWorkflowActionNote');
            if (actionNote && workflow.action_note) {
                actionNote.textContent = workflow.action_note;
            }
            var headNote = document.getElementById('dvWorkflowHeadNote');
            if (headNote) {
                if (workflow.head_note) {
                    headNote.hidden = false;
                    headNote.textContent = workflow.head_note;
                } else {
                    headNote.hidden = true;
                }
            }
            var draftLabel = document.getElementById('dvDraftVersionLabel');
            if (draftLabel && workflow.label) {
                var currentText = draftLabel.textContent || '';
                var prefix = currentText.split(' - ')[0] || currentText;
                draftLabel.textContent = prefix + ' - ' + workflow.label;
            }
            var heading = document.querySelector('.dv-comment-card .dv-section-title');
            if (heading) {
                heading.textContent = 'Document Workflow – Status & Transitions';
            }
        }

        function firstError(errors) {
            if (!errors) {
                return '';
            }
            if (errors.comment) {
                return errors.comment[0];
            }
            if (errors.workflow_action) {
                return errors.workflow_action[0];
            }
            if (errors.action) {
                return errors.action[0];
            }
            return '';
        }

        form.addEventListener('click', function(e) {
            var button = e.target.closest('button[data-action]');
            if (!button || !workflowAction) {
                return;
            }
            workflowAction.value = button.getAttribute('data-action') || '';
        });

        if (commentBox) {
            commentBox.addEventListener('input', function() {
                if ((commentBox.value || '').trim()) {
                    setCommentError('');
                }
            });
        }

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            var note = (commentBox && commentBox.value || '').trim();
            var action = workflowAction ? workflowAction.value : '';
            if (!note) {
                if (commentBox) {
                    commentBox.focus();
                }
                setCommentError(action === 'send_back'
                    ? 'Please provide a reason for requesting rework.'
                    : 'Please add a note before changing the status.');
                return;
            }
            setCommentError('');
            if (!workflowAction || !workflowAction.value) {
                if (typeof show_error === 'function') {
                    show_error('Please choose Rework or a status action.');
                }
                return;
            }
            var buttons = form.querySelectorAll('button[type="submit"]');
            buttons.forEach(function(button) {
                button.disabled = true;
            });
            fetch(postUrl, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: new FormData(form)
            }).then(function(response) {
                return response.json().then(function(data) {
                    return {
                        ok: response.ok,
                        data: data
                    };
                });
            }).then(function(result) {
                buttons.forEach(function(button) {
                    button.disabled = false;
                });
                if (workflowAction) {
                    workflowAction.value = '';
                }
                if (!result.ok || !result.data || !result.data.success) {
                    var message = firstError(result.data && result.data.errors) ||
                        (result.data && result.data.message) ||
                        'Unable to post comment.';
                    if (result.data && result.data.errors && result.data.errors.comment) {
                        setCommentError(result.data.errors.comment[0] || message);
                    } else if (typeof show_error === 'function') {
                        show_error(message);
                    }
                    return;
                }
                setCommentError('');
                if (result.data.comment) {
                    appendComment(result.data.comment);
                }
                renderStatusHistory(result.data.status_history || []);
                applyWorkflow(result.data.workflow);
                if (typeof show_success === 'function') {
                    show_success('Workflow updated successfully.');
                }
                if (commentBox) {
                    commentBox.value = '';
                    commentBox.focus();
                }
            }).catch(function() {
                buttons.forEach(function(button) {
                    button.disabled = false;
                });
                if (workflowAction) {
                    workflowAction.value = '';
                }
                if (typeof show_error === 'function') {
                    show_error('Unable to post comment.');
                }
            });
        });
    })();
</script>
<script>
    $(function() {
        var $feed = $('#dvCommentFeed');
        var $btn = $('#dvLoadMoreNotes');
        var $wrap = $('#dvLoadMoreNotesWrap');
        if (!$feed.length || !$btn.length) {
            return;
        }

        function escapeHtml(value) {
            return String(value || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function commentItem(comment) {
            var statusClass = comment.status_class || 'draft';
            var tags = '<div class="dv-comment-tags">';
            if (comment.version_label) {
                tags += '<span class="dv-comment-status tone-version">' + escapeHtml(comment.version_label) + '</span>';
            }
            tags += '<span class="dv-comment-status tone-' + escapeHtml(statusClass) + '">' +
                '<span class="dv-dot ' + escapeHtml(statusClass) + '"></span>' +
                escapeHtml(comment.status_label || 'Draft') +
                '</span></div>';
            var $item = $('<div class="dv-comment-item"></div>');
            if (comment.id) {
                $item.attr('data-id', comment.id);
            }
            $item.html(
                '<span class="sm-rec-av" style="background:' + escapeHtml(comment.color || '#d22730') + '">' +
                escapeHtml(comment.initials || 'U') + '</span>' +
                '<div class="dv-comment-body">' +
                '<div class="dv-comment-row-top">' +
                '<div class="dv-comment-identity">' +
                '<b>' + escapeHtml(comment.name || 'User') + '</b>' +
                '<small>' + escapeHtml(comment.time || 'Just now') + '</small>' +
                '</div>' + tags +
                '</div>' +
                '<p></p>' +
                '</div>'
            );
            $item.find('p').text(comment.text || '');
            return $item;
        }

        $btn.on('click', function() {
            var url = $btn.data('url');
            var beforeId = parseInt($btn.attr('data-before-id'), 10) || 0;
            if (!url || $btn.prop('disabled')) {
                return;
            }
            $btn.prop('disabled', true);
            $.getJSON(url, { before_id: beforeId })
                .done(function(data) {
                    var comments = (data && data.comments) || [];
                    comments.forEach(function(comment) {
                        var empty = document.getElementById('dvCommentEmpty');
                        if (empty) {
                            empty.remove();
                        }
                        $feed.append(commentItem(comment));
                    });
                    if (comments.length) {
                        $btn.attr('data-before-id', comments[comments.length - 1].id);
                    }
                    if (!data || !data.has_more) {
                        $wrap.attr('hidden', 'hidden');
                    }
                })
                .fail(function() {
                    if (typeof show_error === 'function') {
                        show_error('Unable to load workflow history.');
                    }
                })
                .always(function() {
                    $btn.prop('disabled', false);
                });
        });
    });
</script>
