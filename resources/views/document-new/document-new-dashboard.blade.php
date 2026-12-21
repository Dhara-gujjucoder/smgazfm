@extends('layouts.module')

@section('title')
Documents
@endsection

<!-- Custom Style Section -->
@section('custom_style')

<link href="{{ asset('css/new-doc.css') }}" rel="stylesheet">
<link href="{{ asset('css/new-doc-responsive.css') }}" rel="stylesheet">
<script src="{{ asset('js/jquery.min.js') }}"></script>

@endsection

<!-- Content Section -->
@section('content')
<div class="main-content">
    <div class="dashboard-middle-wrapper">

        <!-- Page head -->
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
            <div>
                <p class="dc-eyebrow">SOW-02 · Controlled Document Governance · Copper Core Development Program</p>
                <h2 class="fw-bold mb-1">Documents</h2>
                <p class="mb-0 text-muted">Create, classify, publish and govern every controlled document from one
                    version-aware repository.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="javascript:void(0)" class="btn btn-outline-secondary table-sm-btn big-btn">
                    <i class="ti ti-download"></i> Export repository</a>
                <a href="{{  route('admin.document.create') }}" class="btn table-sm-btn big-btn redbg">
                    <i class="ti ti-plus"></i> Create document</a>
            </div>
        </div>
        <!-- Tabs -->
        <div class="setting-tabs mt-3 mb-3">
            <ul>
                <li><a href="{{ route('admin.document.dashboard') }}" class="active">Repository</a></li>
                <li><a href="{{ route('admin.document.categories.index') }}">Categories</a></li>
                <li><a href="{{ route('admin.document.workflow') }}">Workflow &amp; reviews</a></li>
                <li><a href="{{ route('admin.document.signature-matrices') }}">Signature matrices</a></li>
                <!-- <li><a href="javascript:void(0)">Audit history</a></li> -->
            </ul>
        </div>

        <!-- Stat cards (theme gradient boxes) -->
        @include('document-new.partials.stat-cards')



        <!-- Filter bar -->
        <div class="search-bars">
            <div class="sm-filters g-2  mb-3">
                <div class="sm-filter search-bar">
                    <div class="dt-search w-100">
                        <input type="search" id="docSearch" class="dt-input form-control" placeholder="Search title, ID, category or owner...">
                    </div>
                </div>
                <div class="sm-filter">
                    <select id="docFilterClassification" class="form-control select2">
                        <option value="all" @selected(!request()->filled('classification') || request('classification') === 'all')>All classifications</option>
                        <option value="signature_required" @selected(request('classification') === 'signature_required')>Signature required</option>
                        <option value="company_document" @selected(request('classification') === 'company_document')>Company document</option>
                    </select>
                </div>
                <div class="sm-filter">
                    <select id="docFilterCategory" class="form-control select2">
                        <option value="all" @selected(!request()->filled('category') || request('category') === 'all')>All categories</option>
                        @foreach (($categories ?? collect()) as $category)
                            <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm-filter">
                    <select id="docFilterStatus" class="form-control select2">
                        <option value="all" @selected(!request()->filled('status') || request('status') === 'all')>All statuses</option>
                        <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                        <option value="pending-review" @selected(request('status') === 'pending-review')>Pending Review</option>
                        <option value="reviewer-rework" @selected(request('status') === 'reviewer-rework')>Reviewer Rework</option>
                        <option value="pending-approval" @selected(request('status') === 'pending-approval' || request('status') === 'reviewed')>Pending Approval</option>
                        <option value="approval-rework" @selected(request('status') === 'approval-rework')>Approval Rework</option>
                        <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
                        <option value="published" @selected(request('status') === 'published')>Published</option>
                        <option value="archived" @selected(request('status') === 'archived')>Archived</option>
                        <option value="review_due" @selected(request('status') === 'review_due')>Review due</option>
                    </select>
                </div>
            </div>
        </div>


        <!-- Main split -->
        <div class="resp-cls">
            <div class="row g-3">

                <!-- Repository table -->
                <div class="col-lg-12" id="docTableCol">

                    <div class="wf-panel dd-repo-panel" style="margin-top:0;">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Controlled document repository</h6>
                            <small class="text-muted"><span id="docRecordCount">0</span> records shown</small>
                        </div>
                        <div class="dd-repo-table dv-rec-table hide_entries">
                            <table class="table dd-repo-table-inner mb-0 nowrap" id="docRepoTable" style="width:100%">
                            <thead>
                                <tr>
                                    <th class="all">Document</th>
                                    <th class="min-tablet-l">Classification</th>
                                    <th class="desktop">Version</th>
                                    <th class="min-tablet-l">Category</th>
                                    <th class="desktop">Audience</th>
                                    <th class="all">Status</th>
                                    <th class="all">Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                        </div>
                    </div>

                </div>

                <!-- Document control record -->
                <div class="col-lg-4 d-none" id="docRecordCol">
                    <div class="bg-white border record-cls p-3 h-100 dd-rec">
                        <div class="dd-rec-head">
                            <h6>Document control record</h6>
                            <span class="dd-dots" style="cursor:pointer;" id="docRecordClose"><i class="ti ti-x"></i></span>
                        </div>

                        <div class="dd-rec-card">
                            <div class="dd-rec-ico" id="recIco"><i class="ti ti-writing-sign"></i></div>
                            <div>
                                <span class="dd-tag" id="recClass">—</span>
                                <h5 id="recName">—</h5>
                                <p id="recMeta">—</p>
                            </div>
                        </div>

                        <div class="dd-meta">
                            <div>
                                <small>Current version</small>
                                <b id="recVersion">—</b>
                            </div>
                            <div>
                                <small>Effective</small>
                                <b id="recEffective">—</b>
                            </div>
                            <div>
                                <small>Review date</small>
                                <b id="recReview">—</b>
                            </div>
                            <div>
                                <small>Audience</small>
                                <b id="recAudience">—</b>
                            </div>
                        </div>

                        <!-- Flow -->
                        <div class="dd-flow" id="recFlow"></div>

                        <!-- Completion -->
                        <div class="dd-comp">
                            <div>
                                <div class="dd-pct">0%</div>
                                <small>Current-version completion</small>
                                <div class="dd-bar"><span style="width:82%"></span></div>
                            </div>
                            <div class="dd-comp-r">
                                <small>Signing rules</small>
                                <b>Account e-sign · Hourly validation</b>
                                <div style="margin-top:0px;">
                                    <small>Outstanding</small>
                                    <b id="recOutstanding">—</b>
                                </div>
                            </div>
                        </div>

                        <!-- Version history -->
                        <div class="dd-vh">
                            <div class="dd-vh-head">
                                <b>Version history</b>
                                <a href="javascript:void(0)" id="viewAllVersionsBtn">View all versions</a>
                            </div>
                            <div id="recVersionList">
                                <p class="cdb-history-empty mb-0">Select a document to see its versions.</p>
                            </div>
                        </div>
                        <!-- 
                        <div class="dd-chips">
                            <span class="dd-chip"><i class="ti ti-book"></i> Learning Path acknowledgement</span>
                            <span class="dd-chip"><i class="ti ti-users"></i> Contractor onboarding</span>
                        </div> -->

                        <div class="dd-rec-actions">
                            <a href="javascript:void(0)" id="docEditBtn" class="bntsize table-sm-btn big-btn blackbg">Edit</a>
                            <a href="javascript:void(0)" id="docReportBtn" class="bntsize table-sm-btn big-btn blackbg d-none">View Report</a>
                            <a href="javascript:void(0)" id="createVersionBtn" class="upload-btn bntsize table-sm-btn big-btn bluebg d-none">Create new version</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Update history modal -->
    <div class="modal fade addlearner-popup" id="documentHistoryModal" tabindex="-1"
        aria-labelledby="documentHistoryLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered enroll-lg-popup">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt=""></div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="documentHistoryLabel">Update history</h5>
                            <span id="documentHistoryContext">Document changes</span>
                            <small id="documentHistoryDescription" class="d-none text-muted"></small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="dd-hist-timeline" id="documentHistoryList">
                        <p class="cdb-history-empty">Loading update history...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Version history modal -->
    <div class="modal fade addlearner-popup" id="documentVersionsModal" tabindex="-1"
        aria-labelledby="documentVersionsLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered enroll-lg-popup">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt=""></div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="documentVersionsLabel">Version history</h5>
                            <span id="documentVersionsContext">All retained versions</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="dd-hist-timeline" id="documentVersionsList">
                        <p class="cdb-history-empty">Loading versions...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Version Modal (theme modal pattern) -->
    <div class="modal fade addlearner-popup" id="createVersionModal" tabindex="-1"
        aria-labelledby="createVersionLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered enroll-lg-popup">
            <div class="modal-content">
                <form id="createVersionForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt=""></div>
                        <div class="modal-main-title">
                            <small class="cv-modal-eyebrow">Version control</small>
                            <h5 class="modal-title" id="createVersionLabel">Create a new version</h5>
                            <span id="cvDocContext">Drug &amp; Alcohol Policy · Current published version v3.2</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                        @csrf
                        <input type="hidden" id="cvDocumentId" value="">
                        <input type="hidden" name="source" value="upload">
                        <div class="mb-3">
                            <div class="cv-ver-flow">
                                <div class="cv-ver-card">
                                    <small>Current</small>
                                    <div class="cv-ver-row">
                                        <strong id="cvCurrentVersion">v3.2</strong>
                                        <span class="cv-badge protected">Protected</span>
                                    </div>
                                </div>
                                <div class="cv-ver-arrow"><i class="ti ti-arrow-right"></i></div>
                                <div class="cv-ver-card is-new">
                                    <small>New working version</small>
                                    <div class="cv-ver-row">
                                        <input type="text" class="form-control" id="cvNewVersion" name="version_number" value="1.1">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="cvChangeSummary">Change summary</label>
                            <textarea id="cvChangeSummary" name="change_summary" class="form-control" rows="4"
                                placeholder="Describe what changed and why this version is required."></textarea>
                        </div>

                        <div class="mb-3" id="cvCurrentFilesWrap" style="display:none;">
                            <label class="cdb-label">Current version files</label>
                            <p class="cv-section-hint">Open a published file to review it before you replace it.</p>
                            <div id="cvCurrentFiles" class="cv-current-files"></div>
                        </div>

                        <div class="mb-3 mt-3">
                            <label class="cdb-label">Upload replacement file <span class="text-danger">*</span></label>
                            <div class="up-pit-rel cls-browser-file cv-upload-card">
                                <div class="browser-file-bor form-input-icon browserbox p-3">
                                    <div class="user-profile">
                                        <div class="file-img-prev1">
                                            <i class="ti ti-cloud-upload"></i>
                                        </div>
                                        <div class="uploadOuter">
                                            <div class="photo-text-cover">Drag &amp; drop or click to upload</div>
                                            <p class="upload-doc-info">Supported formats: PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, JPG, JPEG, PNG, MP4</p>
                                            <p class="upload-doc-info">Maximum file size: 10 MB</p>
                                        </div>
                                    </div>
                                    <span class="dragBox">
                                        <input type="file" id="cvFiles" name="document_files[]" class="form-control" multiple
                                            accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png,.mp4">
                                    </span>
                                </div>

                       
                                <div id="cvFilesError" class="invalid-feedback"></div>
                                <div id="cvFilesPreview" class="upload-file-progressbar" style="margin-top:20px;"></div>
                            </div>
                        </div>

                        <div class="mb-3" id="cvResignWrap">
                            <div class="cdb-toggle-row">
                                <div>
                                    <b>Require the audience to re-sign</b>
                                    <p>Prior signatures stay historical; new tasks are generated only when this version is published.</p>
                                </div>
                                <label class="cdb-switch">
                                    <input type="checkbox" name="require_resign" checked>
                                    <span class="cdb-slider"></span>
                                </label>
                            </div>

                        </div>

                        <div class="cv-modal-note">
                            <i class="ti ti-shield-check"></i>
                            <div class="classification-cls">
                                <b><span id="cvNoteVersion">v3.2</span> will not be overwritten</b>
                                <p>It remains available to authorized administrators with every approval and signature record intact.</p>
                            </div>
                        </div>

                </div>
                        <div class="modal-footer mt-3">
                            <button type="button" class="bntsize table-sm-btn big-btn blackbg"
                                data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="bntsize table-sm-btn big-btn redbg" id="cvSubmitBtn">Create version and publish</button>
                        </div>
                    </form>
            </div>
        </div>
    </div>
</div>
@endsection

<!-- Script Section -->
@section('script')
<script>
    $('.setting-tabs ul li a').on('click', function() {
        if ($(this).attr('href') === 'javascript:void(0)') {
            $('.setting-tabs ul li a').removeClass('active');
            $(this).addClass('active');
        }
    });

    var activeRecord = null;
    var activeVersions = [];
    var cvSelectedFiles = [];
    var cvProgressMap = {};
    var cvAllowedExt = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'mp4'];
    var cvMaxFileSize = 10 * 1024 * 1024;

    function updateHistoryHtml(histories) {
        if (!histories || !histories.length) {
            return '<p class="cdb-history-empty mb-0">No field updates recorded for this document yet.</p>';
        }
        return histories.map(function(item) {
            var title = item.card_title || ('Updated ' + (item.field_label || 'this document'));
            var meta = item.card_meta || [item.user, item.created_at].filter(Boolean).join(' · ');
            return '<div class="dd-hist-row">' +
                '<span class="dd-hist-dot green"></span>' +
                '<div class="dd-hist-card">' +
                    '<b>' + escapeHtml(title) + '</b>' +
                    '<small>' + escapeHtml(meta) + '</small>' +
                '</div>' +
            '</div>';
        }).join('');
    }

    function versionTimelineHtml(versions) {
        if (!versions || !versions.length) {
            return '<p class="cdb-history-empty mb-0">No versions recorded for this document yet.</p>';
        }
        return versions.map(function(item) {
            var status = (item.status || '').toLowerCase();
            var tone = item.tone || '';
            if (!tone) {
                if (status.indexOf('publish') !== -1) tone = 'published';
                else if (status.indexOf('approval rework') !== -1) tone = 'approval-rework';
                else if (status.indexOf('pending approval') !== -1) tone = 'pending-approval';
                else if (status.indexOf('reviewer rework') !== -1) tone = 'reviewer-rework';
                else if (status.indexOf('pending review') !== -1 || status === 'reviewed') tone = 'pending-review';
                else if (status.indexOf('reject') !== -1) tone = 'rejected';
                else if (status.indexOf('supersed') !== -1 || status.indexOf('archiv') !== -1) tone = 'archived';
                else tone = 'draft';
            }
            var title = item.card_title || ((item.number || '') + ' ' + (item.status || '')).trim();
            var meta = item.card_meta || [item.date, item.actor ? ('by ' + item.actor) : ''].filter(Boolean).join(' · ');
            return '<div class="dd-hist-row">' +
                '<span class="dd-hist-dot ' + tone + '"></span>' +
                '<div class="dd-hist-card">' +
                    '<b>' + escapeHtml(title) + '</b>' +
                    '<small>' + escapeHtml(meta) + '</small>' +
                '</div>' +
            '</div>';
        }).join('');
    }

    function versionItemHtml(item) {
        return '<div class="dd-vh-item">' +
            '<span class="dd-vh-dot' + (item.is_current ? '' : ' muted') + '"></span>' +
            '<div>' +
            '<b>' + escapeHtml(item.number) + ' · ' + escapeHtml(item.status) + '</b>' +
            '<small>' + escapeHtml(item.headline) + (item.date ? ' · ' + escapeHtml(item.date) : '') + '</small>' +
            (item.summary ? '<small>' + escapeHtml(item.summary) + '</small>' : '') +
            '</div>' +
            '</div>';
    }

    function renderVersionList(versions, limit) {
        if (!versions || !versions.length) {
            return '<p class="cdb-history-empty mb-0">No versions recorded for this document yet.</p>';
        }
        var items = typeof limit === 'number' ? versions.slice(0, limit) : versions;
        return items.map(versionItemHtml).join('');
    }

    function workflowStepFromStatus(status) {
        if (status === 'published') return 4;
        if (status === 'reviewed' || status === 'pending-review' || status === 'pending-approval') return 2;
        return 1;
    }

    function renderWorkflow(step) {
        step = parseInt(step, 10) || 1;
        var labels = ['Draft', 'Review', 'Approval', 'Published'];
        var allComplete = step >= 4;
        var html = labels.map(function(label, i) {
            var n = i + 1;
            var cls = ' pending';
            var inner = '';

            if (allComplete) {
                cls = ' complete-all';
                inner = '<i class="ti ti-check"></i>';
            } else if (n < step) {
                cls = ' done';
                inner = '<i class="ti ti-check"></i>';
            } else if (n === step) {
                cls = ' current';
            }

            return '<div class="dd-flow-step' + cls + '">' +
                '<span class="dd-flow-dot">' + inner + '</span>' +
                '<small>' + label + '</small>' +
                '</div>';
        }).join('');
        $('#recFlow').html(html)
            .toggleClass('complete-all', allComplete)
            .css('--flow-p', ((Math.min(step, 4) - 1) / 3));
    }

    function renderOutstanding(count) {
        var n = parseInt(count, 10);
        if (isNaN(n) || n < 0) {
            $('#recOutstanding').text('—');
            return;
        }
        $('#recOutstanding').text(n + (n === 1 ? ' user' : ' users'));
    }

    function renderRecordIcon(classification) {
        var isSignature = (classification || '').toLowerCase().indexOf('signature') !== -1;
        $('#recIco').html(isSignature
            ? '<i class="ti ti-writing-sign"></i>'
            : '<i class="ti ti-file-text"></i>');
    }

    function syncRecordActions(locked, canCreate, editUrl, reportUrl) {
        var showEdit = !locked;
        $('#docEditBtn').attr('href', editUrl || 'javascript:void(0)').toggleClass('d-none', showEdit ? false : true).text('Edit');
        $('#docReportBtn').attr('href', reportUrl || 'javascript:void(0)').toggleClass('d-none', showEdit);
        $('#createVersionBtn').toggleClass('d-none', !canCreate);
    }

    function openRecord($row) {
        $('.dd-row').removeClass('active');
        $row.addClass('active');

        var owner = $row.data('class') === 'Signature required' ?
            'Signature Required Document' : 'Company Document';
        var code = ($row.data('meta') + '').split('·')[0].trim();

        $('#recClass').text(owner);
        $('#recName').text($row.data('name'));
        $('#recMeta').text(code + ' · ' + $row.data('category'));
        $('#recVersion').text($row.data('version'));
        $('#recAudience').text($row.data('audience'));
        $('#recEffective').text('—');
        $('#recReview').text('—');
        $('#recOutstanding').text('—');
        renderRecordIcon(owner);
        renderWorkflow(workflowStepFromStatus($row.data('status')));
        syncRecordActions(
            $row.data('locked') == '1',
            ($row.data('status') || '') === 'published',
            $row.data('edit'),
            $row.data('report')
        );
        $('#recVersionList').html('<p class="cdb-history-empty mb-0">Loading versions...</p>');
        activeRecord = {
            id: $row.data('id'),
            versionsUrl: $row.data('versions') || $row.attr('data-versions'),
            createUrl: $row.data('createVersion') || $row.attr('data-create-version'),
            name: $row.data('name'),
            version: $row.data('version'),
            classification: $row.data('classification') || '',
            canCreateVersion: ($row.data('status') || '') === 'published',
            reportUrl: $row.data('report') || '',
            currentFiles: []
        };

        $('#docTableCol').removeClass('col-lg-12').addClass('col-lg-8');
        $('#docRecordCol').removeClass('d-none');
        syncRecordPopupMode();
        recalcDocTable();

        if (!activeRecord.versionsUrl) {
            return;
        }

        $.getJSON(activeRecord.versionsUrl).done(function(response) {
            var doc = response.document || {};
            activeVersions = response.versions || [];
            $('#recClass').text(doc.classification || owner);
            $('#recName').text(doc.title || $row.data('name'));
            $('#recMeta').text((doc.code || code) + ' · ' + (doc.category || '') + ' · Owned by ' + (doc.owner || 'Unassigned'));
            $('#recVersion').text(doc.version || $row.data('version'));
            $('#recAudience').text(doc.audience || $row.data('audience'));
            $('#recEffective').text(doc.effective || '—');
            $('#recReview').text(doc.review_date || '—');
            renderRecordIcon(doc.classification || owner);
            renderWorkflow(doc.workflow_step != null ? doc.workflow_step : workflowStepFromStatus($row.data('status')));
            renderOutstanding(doc.outstanding_count);
            activeRecord.nextVersion = doc.next_version;
            activeRecord.version = doc.version;
            activeRecord.name = doc.title;
            activeRecord.classification = doc.classification_key || activeRecord.classification;
            activeRecord.canCreateVersion = !!doc.can_create_version;
            activeRecord.currentFiles = doc.current_files || [];
            activeRecord.reportUrl = doc.report_url || activeRecord.reportUrl;
            if (doc.create_url) {
                activeRecord.createUrl = doc.create_url;
            }
            syncRecordActions(!!doc.locked, activeRecord.canCreateVersion, doc.edit_url || $row.data('edit'), activeRecord.reportUrl);
            $('#recVersionList').html(renderVersionList(activeVersions, 3));
        }).fail(function() {
            $('#recVersionList').html('<p class="cdb-history-empty mb-0">Unable to load version history.</p>');
        });
    }

    function isMobileRecordView() {
        return window.matchMedia('(max-width: 991px)').matches;
    }

    function syncRecordPopupMode() {
        var isOpen = !$('#docRecordCol').hasClass('d-none');
        $('body').toggleClass('dd-rec-popup-open', isOpen && isMobileRecordView());
    }

    function closeRecord() {
        $('.dd-row').removeClass('active');
        $('#docRecordCol').addClass('d-none');
        $('#docTableCol').removeClass('col-lg-8').addClass('col-lg-12');
        $('body').removeClass('dd-rec-popup-open');
        $('#createVersionBtn').addClass('d-none');
        $('#docReportBtn').addClass('d-none');
        recalcDocTable();
    }

    $(document).on('click', '.dd-row a, .dd-row button', function(e) {
        e.stopPropagation();
    });

    $(document).on('click', '.dd-row', function(e) {
        if ($(e.target).closest('.dd-action-cell, a, button').length) {
            return;
        }
        var $control = $(e.target).closest('td.dtr-control');
        if ($control.length && (e.pageX - $control.offset().left) <= 32) {
            return;
        }
        openRecord($(this));
    });

    $('#docRecordClose').on('click', closeRecord);

    $(document).on('click', '#docRecordCol', function(e) {
        if (isMobileRecordView() && $(e.target).is('#docRecordCol')) {
            closeRecord();
        }
    });

    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && $('body').hasClass('dd-rec-popup-open')) {
            closeRecord();
        }
    });

    $(window).on('resize', function() {
        syncRecordPopupMode();
        recalcDocTable();
    });

    $('#docRepoTable tbody').on('click', 'td.dtr-control', function(e) {
        if ($(e.target).closest('a, button').length) {
            return;
        }
        var clickX = e.pageX - $(this).offset().left;
        if (clickX > 32) {
            e.stopImmediatePropagation();
            openRecord($(this).closest('tr.dd-row'));
            return false;
        }
    });

    var docRepoTable = $('#docRepoTable').DataTable({
        pageLength: '{{ Config::get('custom.pagination_limit') }}',
        responsive: true,
        autoWidth: false,
        processing: true,
        serverSide: true,
        searching: true,
        order: [],
        dom: 'rtip',
        ajax: {
            url: "{{ route('admin.document.dashboard') }}",
            data: function(d) {
                d.classification = filterValue($('#docFilterClassification').val());
                d.category_id = filterValue($('#docFilterCategory').val());
                d.status = filterValue($('#docFilterStatus').val());
            }
        },
        columns: [
            { data: 'document', name: 'document', className: 'all', responsivePriority: 1 },
            { data: 'classification', name: 'classification', className: 'min-tablet-l', searchable: false, responsivePriority: 4 },
            { data: 'version', name: 'version', className: 'desktop', orderable: false, searchable: false, responsivePriority: 5 },
            { data: 'category', name: 'category', className: 'min-tablet-l', orderable: false, searchable: false, responsivePriority: 3 },
            { data: 'audience', name: 'audience', className: 'desktop', orderable: false, searchable: false, responsivePriority: 6 },
            { data: 'doc_status', name: 'doc_status', className: 'all', searchable: false, responsivePriority: 2 },
            { data: 'action', name: 'action', className: 'min-tablet-l dd-action-cell', orderable: false, searchable: false, responsivePriority: 7 }
        ],
        language: {
            emptyTable: 'No controlled documents yet. Create a document to add the first record.',
            zeroRecords: 'No documents match the selected filters.',
            paginate: {
                previous: '<i class="ti ti-chevron-left"></i>',
                next: '<i class="ti ti-chevron-right"></i>'
            }
        }
    });

    function recalcDocTable() {
        if (!docRepoTable) {
            return;
        }
        setTimeout(function() {
            docRepoTable.columns.adjust().responsive.recalc();
        }, 50);
    }

    $('#docRepoTable').on('xhr.dt', function(e, settings, json) {
        var visible = json && typeof json.recordsFiltered !== 'undefined' ? json.recordsFiltered : 0;
        var word = visible === 1 ? 'record' : 'records';
        $('#docRecordCount').closest('small').html('<span id="docRecordCount">' + visible + '</span> ' + word + ' shown');
    });

    function filterValue(value) {
        value = (value || '').toString().trim();
        return (!value || value === 'all') ? '' : value;
    }

    function applyDocumentFilters() {
        if (docRepoTable) {
            docRepoTable.search($('#docSearch').val() || '').ajax.reload();
        }
    }

    var searchTimer;
    $('#docSearch').on('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(applyDocumentFilters, 300);
    });
    $('#docFilterClassification, #docFilterCategory, #docFilterStatus').on('change', applyDocumentFilters);

    function nextVersionLabel(current) {
        var m = (current + '').match(/^v?(\d+)\.(\d+)$/i);
        if (!m) return current;
        return 'v' + m[1] + '.' + (parseInt(m[2], 10) + 1);
    }

    function cvSubmitLabel(classification) {
        return classification === 'signature_required'
            ? 'Create version and start Review'
            : 'Create version and publish';
    }

    function renderCvCurrentFiles(files) {
        var $wrap = $('#cvCurrentFilesWrap');
        var $list = $('#cvCurrentFiles').empty();
        if (!files || !files.length) {
            $wrap.hide();
            return;
        }
        files.forEach(function(file) {
            var name = file.name || file.file_name || '';
            var url = file.url || '';
            var inner = '<span class="dd-doc-ico blue"><i class="ti ti-file-text"></i></span>' +
                '<span class="cv-file-meta">' +
                    '<b>' + escapeHtml(name) + '</b>' +
                    '<small>Current published file</small>' +
                '</span>' +
                '<span class="cv-file-open"><i class="ti ti-external-link"></i> Open</span>';
            if (url) {
                $list.append('<a href="' + escapeHtml(url) + '" target="_blank" rel="noopener" class="cv-file-chip">' + inner + '</a>');
            } else {
                $list.append('<div class="cv-file-chip is-static">' + inner + '</div>');
            }
        });
        $wrap.show();
    }

    function openCreateVersionModal() {
        if (!activeRecord || !activeRecord.createUrl) {
            show_error('Select a document first.');
            return;
        }
        if (!activeRecord.canCreateVersion) {
            show_error('A new version can only be created after the document is published.');
            return;
        }
        var name = activeRecord.name || $('#recName').text();
        var version = activeRecord.version || $('#recVersion').text();
        var next = activeRecord.nextVersion || nextVersionLabel(version);

        $('#cvDocumentId').val(activeRecord.id || '');
        $('#cvDocContext').text(name + ' · Current published version ' + version);
        $('#cvCurrentVersion').text(version);
        $('#cvNewVersion').val(next);
        $('#cvNoteVersion').text(version);
        $('#cvChangeSummary').val('');
        $('#cvSubmitBtn').text(cvSubmitLabel(activeRecord.classification));
        $('#cvResignWrap').toggle(activeRecord.classification === 'signature_required');
        $('#createVersionForm input[name="require_resign"]').prop('checked', activeRecord.classification === 'signature_required');
        $('#createVersionForm .invalid-feedback').not('#cvFilesError').remove();
        $('#cvNewVersion').removeClass('is-invalid');
        resetCvFiles();
        renderCvCurrentFiles(activeRecord.currentFiles || []);

        $('#createVersionModal').modal('show');
    }

    $('#createVersionBtn').on('click', function(e) {
        e.preventDefault();
        openCreateVersionModal();
    });

    $('#viewAllVersionsBtn').on('click', function(e) {
        e.preventDefault();
        if (!activeRecord) {
            return;
        }
        $('#documentVersionsContext').text(activeRecord.name || 'Document');
        $('#documentVersionsList').html(versionTimelineHtml(activeVersions));
        $('#documentVersionsModal').modal('show');
    });

    function cvFileKey(file) {
        return file.name + '_' + file.size;
    }

    function showCvFileError(message) {
        $('#cvFiles').addClass('is-invalid');
        $('.cv-upload-card').addClass('is-invalid');
        $('#cvFilesError').show().html('<strong>' + message + '</strong>');
    }

    function clearCvFileError() {
        $('#cvFiles').removeClass('is-invalid');
        $('.cv-upload-card').removeClass('is-invalid');
        $('#cvFilesError').hide().empty();
    }

    function resetCvFiles() {
        cvSelectedFiles = [];
        cvProgressMap = {};
        $('#cvFiles').val('');
        clearCvFileError();
        $('#cvFilesPreview').empty();
    }

    function addCvSelectedFiles(fileList) {
        var error = '';
        Array.from(fileList || []).forEach(function(file) {
            var ext = (file.name.split('.').pop() || '').toLowerCase();
            if (cvAllowedExt.indexOf(ext) === -1) {
                error = 'One or more files are not an allowed type.';
                return;
            }
            if (file.size > cvMaxFileSize) {
                error = 'Each file must not exceed 10MB.';
                return;
            }
            if (!cvSelectedFiles.some(function(existing) { return cvFileKey(existing) === cvFileKey(file); })) {
                cvSelectedFiles.push(file);
                cvProgressMap[cvFileKey(file)] = 0;
            }
        });
        if (error) {
            showCvFileError(error);
        } else {
            clearCvFileError();
        }
        renderCvSelectedFiles();
    }

    function renderCvSelectedFiles() {
        var $preview = $('#cvFilesPreview').empty();
        cvSelectedFiles.forEach(function(file) {
            var key = cvFileKey(file);
            var id = 'cv_progress_' + btoa(unescape(encodeURIComponent(key))).replace(/[^a-z0-9]/gi, '');
            $preview.append(
                '<div class="file-item">' +
                    '<div style="display:flex;align-items:flex-start;gap:10px;width:100%;">' +
                        '<span class="dd-doc-ico blue"><i class="ti ti-file-text"></i></span>' +
                        '<div style="flex:1;min-width:0;">' +
                            '<div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">' +
                                '<small style="font-weight:bold;word-break:break-all;">' + escapeHtml(file.name) + '</small>' +
                                '<button type="button" class="cv-remove-file" data-key="' + key + '" style="cursor:pointer;color:#545859;background:none;border:0;padding:0;"><i class="ti ti-x"></i></button>' +
                            '</div>' +
                            '<div class="progress" style="height:12px;margin-top:8px;">' +
                                '<div id="' + id + '" class="progress-bar bg-info" style="width:' + (cvProgressMap[key] || 0) + '%;">' + (cvProgressMap[key] || 0) + '%</div>' +
                            '</div>' +
                        '</div>' +
                    '</div>' +
                '</div>'
            );
            if ((cvProgressMap[key] || 0) < 100) {
                animateCvFileProgress(id, key);
            }
        });
    }

    function animateCvFileProgress(id, key) {
        var percent = Math.max(cvProgressMap[key] || 1, 1);
        var $bar = $('#' + id);
        var interval = setInterval(function() {
            percent += Math.floor(Math.random() * 12) + 8;
            if (percent >= 100) {
                percent = 100;
                clearInterval(interval);
                $bar.addClass('bg-success');
            }
            cvProgressMap[key] = percent;
            $bar.css('width', percent + '%').text(percent + '%');
        }, 70);
    }

    $('#cvFiles').on('change', function() {
        addCvSelectedFiles(this.files);
        this.value = '';
    });

    $(document).on('click', '.cv-remove-file', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var key = $(this).data('key');
        cvSelectedFiles = cvSelectedFiles.filter(function(file) { return cvFileKey(file) !== key; });
        delete cvProgressMap[key];
        renderCvSelectedFiles();
    });

    $('.cv-upload-card').on('dragover dragenter', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).addClass('is-dragging');
    }).on('dragleave drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).removeClass('is-dragging');
        if (e.type === 'drop' && e.originalEvent.dataTransfer) {
            addCvSelectedFiles(e.originalEvent.dataTransfer.files);
        }
    });

    $('#cvSubmitBtn').on('click', function() {
        if (!activeRecord || !activeRecord.createUrl) {
            show_error('Select a document first.');
            return;
        }
        var $btn = $(this);
        var versionNumber = $.trim($('#cvNewVersion').val() || '');
        $('#createVersionForm .invalid-feedback').not('#cvFilesError').remove();
        $('#cvNewVersion').removeClass('is-invalid');
        clearCvFileError();
        if (!versionNumber) {
            $('#cvNewVersion').addClass('is-invalid');
            $('#cvNewVersion').closest('.cv-ver-card').append('<div class="invalid-feedback d-block" role="alert"><strong>Please enter a version number.</strong></div>');
            return;
        }
        if (!cvSelectedFiles.length) {
            showCvFileError('Please upload at least one replacement file.');
            return;
        }
        $btn.prop('disabled', true);
        $btn.find('.spinner-border').remove();
        $btn.append('<span class="spinner-border spinner-border-sm ms-2" role="status" aria-hidden="true"></span>');

        var formData = new FormData();
        formData.append('_token', $('#createVersionForm input[name="_token"]').val());
        formData.append('version_number', versionNumber);
        formData.append('change_summary', $('#cvChangeSummary').val() || '');
        formData.append('require_resign', (activeRecord.classification === 'signature_required' && $('#createVersionForm input[name="require_resign"]').is(':checked')) ? 1 : 0);
        formData.append('source', 'upload');
        cvSelectedFiles.forEach(function(file) {
            formData.append('document_files[]', file);
        });

        $.ajax({
            url: activeRecord.createUrl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                show_success(response.msg);
                $('#createVersionModal').modal('hide');
                setTimeout(function() {
                    window.location.href = response.redirect;
                }, 1000);
            },
            error: function(xhr) {
                $btn.prop('disabled', false);
                $btn.find('.spinner-border').remove();
                if (xhr.status === 422) {
                    var errors = (xhr.responseJSON && xhr.responseJSON.errors) || {};
                    if (errors.document_files || Object.keys(errors).some(function(field) {
                        return field === 'document_files' || field.indexOf('document_files.') === 0;
                    })) {
                        var fileMessage = (errors.document_files && errors.document_files[0]) || 'Unable to upload the replacement file.';
                        Object.keys(errors).forEach(function(field) {
                            if (field.indexOf('document_files.') === 0 && errors[field] && errors[field][0]) {
                                fileMessage = errors[field][0];
                            }
                        });
                        showCvFileError(fileMessage);
                        return;
                    }
                    var message = (errors.version_number && errors.version_number[0]) || 'Unable to create this version.';
                    $('#cvNewVersion').addClass('is-invalid');
                    $('#cvNewVersion').closest('.cv-ver-card').append('<div class="invalid-feedback d-block" role="alert"><strong>' + message + '</strong></div>');
                    return;
                }
                show_error((xhr.responseJSON && xhr.responseJSON.message) || 'Unable to create this version.');
            }
        });
    });

    function escapeHtml(value) {
        return $('<div>').text(value || '').html();
    }

    $(document).on('click', '.js-doc-delete', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var url = $(this).data('url');
        var $row = $(this).closest('tr');

        Swal.fire({
            title: 'Are you sure?',
            html: 'Are you sure you want to permanently delete this document?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete',
            customClass: {
                popup: 'my-custom-popup cust-pop-mess delete-popup-note',
                title: 'my-custom-title',
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                icon: 'my-custom-icon swal2-warning'
            }
        }).then(function(result) {
            if (!result.isConfirmed) {
                return;
            }

            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if ($row.hasClass('active')) {
                        closeRecord();
                    }
                    docRepoTable.ajax.reload(null, false);
                    show_success(response.msg || 'Document deleted permanently.');
                },
                error: function(xhr) {
                    var errors = (xhr.responseJSON && xhr.responseJSON.errors) || {};
                    var message = (errors.title && errors.title[0])
                        || (xhr.responseJSON && xhr.responseJSON.message)
                        || 'Unable to delete this document.';
                    show_error(message);
                }
            });
        });
    });

    $(document).on('click', '.js-doc-history', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var historyUrl = $(this).data('url');
        var title = $(this).data('title') || $(this).closest('.dd-row').data('name') || 'Document';
        $('#documentHistoryContext').text(title);
        $('#documentHistoryDescription').text('').addClass('d-none');
        $('#documentHistoryList').html('<p class="cdb-history-empty">Loading update history...</p>');
        $('#documentHistoryModal').modal('show');

        if (!historyUrl) {
            $('#documentHistoryList').html('<p class="cdb-history-empty">Unable to load update history.</p>');
            return;
        }

        $.getJSON(historyUrl).done(function(response) {
            if (response.title) {
                $('#documentHistoryContext').text(response.title);
            }
            var description = $.trim(response.description || '');
            if (description) {
                $('#documentHistoryDescription').text(description).removeClass('d-none');
            }
            $('#documentHistoryList').html(updateHistoryHtml(response.histories || []));
        }).fail(function() {
            $('#documentHistoryList').html('<p class="cdb-history-empty">Unable to load update history.</p>');
        });
    });
</script>
@endsection