@extends('layouts.module')

@section('title')
{{ $page_title }}
@endsection

<!-- Custom Style Section -->
@section('custom_style')

<link href="{{ asset('css/new-doc.css') }}" rel="stylesheet">
<link href="{{ asset('css/new-doc-responsive.css') }}" rel="stylesheet">
<script src="{{ asset('js/jquery.min.js') }}"></script>


@endsection

<!-- Content Section -->
@section('content')
@php
    $isEdit = !empty($document);
    $version = $isEdit ? $document->currentVersion : null;
    $selectedAudience = $selectedAudience ?? 'all_employees';
    $selectedTargetIds = collect($selectedTargetIds ?? [])->map(fn ($id) => (string) $id);
    $existingFiles = $isEdit ? ($version?->files ?? collect()) : collect();
    $existingFilesData = $existingFiles->map(function ($file) {
        return [
            'id' => $file->id,
            'name' => $file->file_name,
            'download_url' => $file->id ? route('controlled-documents.files.open', ['file' => $file->id, 'download' => 1]) : null,
        ];
    })->values();
    $formWorkflow = $formWorkflow ?? [
        'save_label' => 'Save as Draft',
        'save_action' => 'draft',
        'submit_label' => 'Save & Send for Review',
        'submit_action' => 'send_for_review',
    ];
@endphp

<div class="main-content">
    <div class="cdb-wrap">
        <form id="cdbForm" class="cdb-card" action="{{ $isEdit ? route('admin.document.update', $document->id) : route('admin.document.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Header -->
            <div class="cdb-head">
                <!-- <p class="cdb-eyebrow">Administrator · Controlled Document Builder</p> -->
                <h6 class="cdb-sub">Build the record, choose its system behavior, target its audience and define the
                    publication route.</h6>
            </div>

            <!-- Tabs -->
            <div class="cdb-tabs">
                <ul>
                    <li><a href="javascript:void(0)" class="cdb-tab active" data-go="1">
                            <span class="cdb-tabnum">1</span> Document</a></li>
                    <li><a href="javascript:void(0)" class="cdb-tab" data-go="2">
                            <span class="cdb-tabnum">2</span> Classification &amp; audience</a></li>
                    <li><a href="javascript:void(0)" class="cdb-tab" data-go="3">
                            <span class="cdb-tabnum">3</span> Workflow &amp; publish</a></li>
                </ul>
            </div>

            <div class="cdb-body">
                <!-- ================= STEP 1 ================= -->
                <div class="cdb-pane is-active" data-pane="1">
                    <div class="cdb-section-head">
                        <div class="cdb-section-ico"><i class="ti ti-file-text"></i></div>
                        <div>
                            <h3>Document details and source</h3>
                            <p>Create content inside Copper Core or upload an existing controlled file.</p>
                        </div>
                    </div>

                    <div class="cdb-field full">
                        <label class="cdb-label">Document title</label>
                        <input type="text" name="title" class="form-control"
                            placeholder="e.g. Powered Haulage Communication Standard" value="{{ $isEdit ? $document->title : old('title') }}">
                    </div>

                    <div class="cdb-grid">
                        <div class="cdb-field">
                            <label class="cdb-label">Document category</label>
                            <select name="category_id" class="form-control select2" data-placeholder="Select a category">
                                <option value=""></option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected($isEdit && (int) $document->category_id === (int) $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cdb-field">
                            <label class="cdb-label">Document owner</label>
                            <select name="owner_id" class="form-control select2" data-placeholder="Select an owner">
                                <option value=""></option>
                                @foreach ($owners as $owner)
                                    <option value="{{ $owner->id }}" @selected($isEdit && (int) $document->owner_id === (int) $owner->id)>{{ $owner->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="cdb-field full">
                        <label class="cdb-label">Description / purpose</label>
                        <textarea name="description" class="form-control"
                            placeholder="Define the purpose, controlled use and intended audience for this document.">{{ $isEdit ? $document->description : old('description') }}</textarea>
                    </div>

                    <div class="cdb-field full" id="cdbUploadField">
                        <label class="cdb-label">Document source</label>
                        <input type="hidden" name="source" value="upload">
                        <div class="up-pit-rel cls-browser-file">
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
                                    <input type="file" id="cdbFiles" name="document_files[]" class="form-control" multiple
                                        accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png,.mp4">
                                </span>
                            </div>
                            <div id="cdbFilesError" class="invalid-feedback"></div>
                            <div id="cdbFilesPreview" class="upload-file-progressbar" style="margin-top:20px;"></div>
                        </div>
                    </div>
                </div>

                <!-- ================= STEP 2 ================= -->
                <div class="cdb-pane" data-pane="2">
                    <div class="cdb-section-head">
                        <div class="cdb-section-ico"><i class="ti ti-shield-check"></i></div>
                        <div>
                            <h3>Classification and audience</h3>
                            <p>The classification determines whether this version creates compliance tasks.</p>
                        </div>
                    </div>

                    <div class="cdb-bigcards">
                        <label class="cdb-bigcard {{ ($isEdit ? $document->classification : 'signature_required') === 'signature_required' ? 'is-selected' : '' }}">
                            <input type="radio" name="classification" value="signature_required" hidden @checked(($isEdit ? $document->classification : 'signature_required') === 'signature_required')>
                            <span class="cdb-src-ico"><i class="ti ti-writing-sign"></i></span>
                            <span>
                                <b>Signature Required Document</b>
                                <p>Creates assigned tasks, due dates, reminders and version-specific signatory
                                    records.</p>
                            </span>
                            <span class="cdb-radio"><i class="ti ti-check"></i></span>
                        </label>

                        <label class="cdb-bigcard {{ ($isEdit ? $document->classification : '') === 'company_document' ? 'is-selected' : '' }}">
                            <input type="radio" name="classification" value="company_document" hidden @checked(($isEdit ? $document->classification : '') === 'company_document')>
                            <span class="cdb-src-ico"><i class="ti ti-file-text"></i></span>
                            <span>
                                <b>Company Document</b>
                                <p>Available on demand with view/download tracking and no compliance task by
                                    default.</p>
                            </span>
                            <span class="cdb-radio"><i class="ti ti-check"></i></span>
                        </label>
                    </div>

                    <div class="cdb-target-head">
                        <div>
                            <small>Targeting</small>
                            <h4>Who should receive or see this document?</h4>
                        </div>
                        <div class="note-box ms-auto"><strong>Note: </strong>Multiple audiences allowed
                    </div>
                    </div>

                    <div class="cdb-checks">
                        @php
                        $cdbAudiences = [
                        ['all_employees', 'All employees', true],
                        ['hourly_employees', 'Hourly employees', false],
                        ['salaried_employees', 'Salaried employees', false],
                        ['contractors', 'Contractors', false],
                        ['sites', 'Sites', false],
                        ['departments', 'Departments', false],
                        ['groups', 'Groups', false],
                        ];
                        @endphp
                        @foreach ($cdbAudiences as $aud)
                        @php $audSelected = $selectedAudience === $aud[0]; @endphp
                        <label class="cdb-chk {{ $audSelected ? 'is-on' : '' }}">
                            <input type="radio" name="audience" value="{{ $aud[0] }}"
                                {{ $audSelected ? 'checked' : '' }}>
                            <span>{{ $aud[1] }}</span>
                        </label>
                        @endforeach
                    </div>

                    <div class="cdb-field full cdb-target-select" id="cdbTargetSites" data-audience="sites">
                        <label class="cdb-label">Select sites</label>
                        <select name="site_ids[]" class="form-control select2 cdb-audience-multi" multiple
                            data-placeholder="Select one or more sites">
                            @foreach ($sites as $site)
                                <option value="{{ $site->id }}" data-count="{{ (int) ($siteUserCounts[$site->id] ?? 0) }}" @selected($selectedAudience === 'sites' && $selectedTargetIds->contains((string) $site->id))>{{ $site->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cdb-field full cdb-target-select" id="cdbTargetDepartments" data-audience="departments">
                        <label class="cdb-label">Select departments</label>
                        <select name="department_ids[]" class="form-control select2 cdb-audience-multi" multiple
                            data-placeholder="Select one or more departments">
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" data-count="{{ (int) ($departmentUserCounts[$department->id] ?? 0) }}" @selected($selectedAudience === 'departments' && $selectedTargetIds->contains((string) $department->id))>{{ $department->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cdb-field full cdb-target-select" id="cdbTargetGroups" data-audience="groups">
                        <label class="cdb-label">Select groups</label>
                        <select name="group_ids[]" class="form-control select2 cdb-audience-multi" multiple
                            data-placeholder="Select one or more groups">
                            @foreach ($groups as $group)
                                <option value="{{ $group->id }}" data-count="{{ (int) ($groupUserCounts[$group->id] ?? 0) }}" @selected($selectedAudience === 'groups' && $selectedTargetIds->contains((string) $group->id))>{{ $group->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="cdb-preview">
                        <small>Audience rule preview</small>
                        <b id="cdbAudiencePreview">All employees</b>
                    </div>

                    <!-- <div class="cdb-notebar">
                        <div style="display:flex; gap:14px; align-items:flex-start;">
                            <i class="ti ti-writing-sign cdb-nb-ico"></i>
                            <div>
                                <b>Hourly signing is enabled for this version</b>
                                <p>Account e-sign, employee number with secondary validation, and facilitator/witness
                                    routes can be enabled independently.</p>
                            </div>
                        </div>
                        <button type="button" class="cdb-btn ghost">Signing methods</button>
                    </div> -->
                </div>

                <!-- ================= STEP 3 ================= -->
                <div class="cdb-pane" data-pane="3">
                    <div class="cdb-section-head">
                        <div class="cdb-section-ico"><i class="ti ti-check"></i></div>
                        <div>
                            <h3>Review, approval and publication</h3>
                            <p>Define the owner review, approval route, dates and signature behavior for this
                                version.</p>
                        </div>
                    </div>

                    <div class="cdb-grid">
                        <div class="cdb-field">
                            <label class="cdb-label">Owner reviewer</label>
                            <select name="owner_reviewer_id" class="form-control select2" data-placeholder="Select a reviewer">
                                <option value=""></option>
                                @foreach ($owners as $owner)
                                    <option value="{{ $owner->id }}" @selected($isEdit && (int) optional($version)->owner_reviewer_id === (int) $owner->id)>{{ $owner->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cdb-field">
                            <label class="cdb-label">Final approver</label>
                            <select name="final_approver_id" class="form-control select2" data-placeholder="Select an approver">
                                <option value=""></option>
                                @foreach ($owners as $owner)
                                    <option value="{{ $owner->id }}" @selected($isEdit && (int) optional($version)->final_approver_id === (int) $owner->id)>{{ $owner->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="date-cls" id="cdbDateFields">

                            <div class="cdb-field" id="cdbEffectiveDateField">
                                <label class="cdb-label">Effective date <span class="text-danger">*</span></label>
                                <input type="text" name="effective_date" class="form-control datepicker" placeholder="Select Date" value="{{ $isEdit ? optional(optional($version)->effective_date)->format('Y-m-d') : '' }}">
                            </div>
                            <div class="cdb-field" id="cdbReviewDateField">
                                <label class="cdb-label">Next review date <span class="text-danger">*</span></label>
                                <input type="text" name="next_review_date" class="form-control datepicker" placeholder="Select Date" value="{{ $isEdit ? optional(optional($version)->review_date)->format('Y-m-d') : '' }}">
                            </div>
                        </div>
                    </div>

                    <div class="cdb-toggle-row">
                        <div>
                            <b>Publish immediately after approval</b>
                            <p>Otherwise retain as an approved version awaiting manual publication.</p>
                        </div>
                        <label class="cdb-switch">
                            <input type="checkbox" name="publish_immediately" value="1" @checked($isEdit ? (bool) optional($version)->publish_immediately : true)>
                            <span class="cdb-slider"></span>
                        </label>
                    </div>

                    <!-- <div class="cdb-toggle-row">
                        <div>
                            <b>Create signature tasks on publication</b>
                            <p>Assigned users receive a due date, reminders and a version-specific compliance
                                record.</p>
                        </div>
                        <label class="cdb-switch">
                            <input type="checkbox" name="create_signature_tasks" checked>
                            <span class="cdb-slider"></span>
                        </label>
                    </div> -->

                    <div class="cdb-impact">
                        <span class="cdb-imp-ico"><i class="ti ti-users"></i></span>
                        <div>
                            <b id="cdbAudienceCountLabel">0 people in this audience</b>
                            <p id="cdbAudienceCountHelp">Earlier versions and their signatures remain historical. New assignments are created only for this published version.</p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Footer -->
            <div class="cdb-foot">
                <button type="button" class="table-sm-btn big-btn blackbg ghost back-btn" id="cdbBack" style="display:none;">
                    <i class="ti ti-arrow-left"></i> Back
                </button>
                <a href="{{ route('admin.document.dashboard') }}" class="bntsize table-sm-btn big-btn blackbg" id="cdbCancel">Cancel</a>
                <button type="button" class="table-sm-btn big-btn bluebg" id="cdbNext">
                    Continue <i class="ti ti-arrow-right"></i>
                </button>
                <button type="submit" class="table-sm-btn big-btn bluebg" id="cdbDraft" data-action="{{ $formWorkflow['save_action'] }}" style="display:none;">
                    {{ $formWorkflow['save_label'] }}
                </button>
                <button type="submit" class="table-sm-btn big-btn bluebg greenbtn" id="cdbPublish" data-action="{{ $formWorkflow['submit_action'] }}" style="display:none;">
                    {{ $formWorkflow['submit_label'] }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

<!-- Script Section -->
@section('script')

<script>
    (function() {
        const audienceCounts = @json($audienceCounts ?? []);
        const isEdit = @json($isEdit);
        const existingFilesData = @json($existingFilesData);
        const allowedExt = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'mp4'];
        const maxFileSize = 10 * 1024 * 1024;
        const $steps = $('.cdb-tab');
        const $panes = $('.cdb-pane');
        const total = $panes.length;
        let current = 1;
        let selectedFiles = [];
        let existingFiles = existingFilesData || [];
        let removedFileIds = [];
        let progressMap = {};

        $(".datepicker").flatpickr({
             enableTime: true,
             disableMobile: "true",
             dateFormat: "Y-m-d",
             enableTime: false,
         });

        function render() {
            $panes.removeClass('is-active').filter('[data-pane="' + current + '"]').addClass('is-active');

            $steps.each(function() {
                const n = +$(this).data('go');
                $(this).toggleClass('active', n === current);
                $(this).toggleClass('is-done', n < current);
            });

            $('#cdbBack').toggle(current > 1);
            $('#cdbNext').toggle(current < total);
            $('#cdbDraft, #cdbPublish').toggle(current === total);
            if (current === total) {
                updateAudienceCount();
            }
        }

        function clearErrors() {
            $('#cdbForm .is-invalid').removeClass('is-invalid');
            $('#cdbForm .invalid-feedback').not('#cdbFilesError').remove();
            $('#cdbFilesError').hide().empty();
        }

        function showFileError(message) {
            $('#cdbFiles').addClass('is-invalid');
            $('#cdbFilesError').show().html('<strong>' + message + '</strong>');
        }

        function showError(name, message) {
            var $field = $('#cdbForm [name="' + name + '"]').first();
            if (!$field.length) {
                return;
            }
            $field.addClass('is-invalid');
            var $error = $('<div class="invalid-feedback d-block" role="alert"><strong>' + message + '</strong></div>');
            if ($field.hasClass('select2') || $field.hasClass('select2-hidden-accessible')) {
                $field.next('.select2').after($error);
            } else {
                $field.after($error);
            }
        }

        function stepHasError(step) {
            var names = [];
            if (step === 1) {
                names = ['title', 'category_id', 'owner_id', 'source', 'document_files[]'];
            } else if (step === 2) {
                names = ['classification', 'audience', 'site_ids[]', 'department_ids[]', 'group_ids[]'];
            } else {
                names = ['owner_reviewer_id', 'final_approver_id', 'effective_date', 'next_review_date'];
            }
            var found = false;
            names.forEach(function(name) {
                if ($('#cdbForm [name="' + name + '"]').first().hasClass('is-invalid')) {
                    found = true;
                }
            });
            return found;
        }

        function validateStep(step, reset) {
            if (reset !== false) {
                clearErrors();
            }
            var ok = true;
            if (step === 1) {
                if (!$.trim($('[name="title"]').val() || '')) {
                    showError('title', 'The document title field is required.');
                    ok = false;
                }
                if (!$('[name="category_id"]').val()) {
                    showError('category_id', 'Please select a document category.');
                    ok = false;
                }
                if (!$('[name="owner_id"]').val()) {
                    showError('owner_id', 'Please select a document owner.');
                    ok = false;
                }
                if (!$('[name="source"]').val()) {
                    showError('source', 'Please choose a document source.');
                    ok = false;
                }
                if (!selectedFiles.length && !existingFiles.length) {
                    showFileError('Please upload at least one file.');
                    ok = false;
                }
            }
            if (step === 2) {
                if (!$('[name="classification"]:checked').val()) {
                    showError('classification', 'Please choose a document classification.');
                    ok = false;
                }
                var audience = $('[name="audience"]:checked').val();
                if (!audience) {
                    showError('audience', 'Please choose who should receive or see this document.');
                    ok = false;
                }
                if (audience === 'sites' && !($('[name="site_ids[]"]').val() || []).length) {
                    showError('site_ids[]', 'Please select one or more sites.');
                    ok = false;
                }
                if (audience === 'departments' && !($('[name="department_ids[]"]').val() || []).length) {
                    showError('department_ids[]', 'Please select one or more departments.');
                    ok = false;
                }
                if (audience === 'groups' && !($('[name="group_ids[]"]').val() || []).length) {
                    showError('group_ids[]', 'Please select one or more groups.');
                    ok = false;
                }
            }
            if (step === 3) {
                if (!$('[name="owner_reviewer_id"]').val()) {
                    showError('owner_reviewer_id', 'Please select an owner reviewer.');
                    ok = false;
                }
                if (!$('[name="final_approver_id"]').val()) {
                    showError('final_approver_id', 'Please select a final approver.');
                    ok = false;
                }
                var isCompanyDoc = $('[name="classification"]:checked').val() === 'company_document';
                var effectiveDate = $.trim($('[name="effective_date"]').val() || '');
                var nextReviewDate = $.trim($('[name="next_review_date"]').val() || '');
                if (!effectiveDate) {
                    showError('effective_date', 'Please select an effective date.');
                    ok = false;
                }
                if (!isCompanyDoc) {
                    if (!nextReviewDate) {
                        showError('next_review_date', 'Please select a next review date.');
                        ok = false;
                    } else if (effectiveDate && nextReviewDate < effectiveDate) {
                        showError('next_review_date', 'The next review date must be on or after the effective date.');
                        ok = false;
                    }
                }
            }
            return ok;
        }

        $('#cdbNext').on('click', function() {
            if (!validateStep(current)) {
                return;
            }
            if (current < total) {
                current++;
                render();
            }
        });

        $('#cdbBack').on('click', function() {
            if (current > 1) {
                current--;
                render();
            }
        });

        $steps.on('click', function() {
            var target = +$(this).data('go');
            if (target === current) {
                return;
            }
            if (target > current) {
                clearErrors();
                for (var step = 1; step < target; step++) {
                    if (!validateStep(step, false)) {
                        current = step;
                        render();
                        return;
                    }
                }
            }
            current = target;
            render();
        });

        // Source / audience selectable cards
        $(document).on('change', '.cdb-source input[type="radio"]', function() {
            const name = $(this).attr('name');
            $('input[name="' + name + '"]').closest('.cdb-source').removeClass('is-selected');
            $(this).closest('.cdb-source').addClass('is-selected');
        });

        $(document).on('change', '.cdb-source input[type="checkbox"]', function() {
            $(this).closest('.cdb-source').toggleClass('is-selected', this.checked);
        });

        // Step 2 big classification cards (radio)
        $(document).on('change', '.cdb-bigcard input[type="radio"]', function() {
            const name = $(this).attr('name');
            $('input[name="' + name + '"]').closest('.cdb-bigcard').removeClass('is-selected');
            $(this).closest('.cdb-bigcard').addClass('is-selected');
            updateAudienceCount();
            updateDateFieldsVisibility();
        });

        function updateDateFieldsVisibility() {
            var isCompany = $('[name="classification"]:checked').val() === 'company_document';
            $('#cdbDateFields').show();
            $('#cdbEffectiveDateField').show();
            $('#cdbReviewDateField').toggle(!isCompany);
        }

        function selectedLabels($select) {
            var labels = [];
            ($select.find('option:selected') || []).each(function() {
                if ($(this).val()) {
                    labels.push($(this).text());
                }
            });
            return labels;
        }

        function updateAudienceUi() {
            var audience = $('[name="audience"]:checked').val();
            var previewMap = {
                all_employees: 'All employees',
                hourly_employees: 'Hourly employees',
                salaried_employees: 'Salaried employees',
                contractors: 'Contractors',
                sites: 'Sites',
                departments: 'Departments',
                groups: 'Groups'
            };

            $('.cdb-target-select').removeClass('is-open');
            $('.cdb-audience-multi').each(function() {
                var $wrap = $(this).closest('.cdb-target-select');
                var active = $wrap.data('audience') === audience;
                $wrap.toggleClass('is-open', active);
                $(this).prop('disabled', !active);
                if ($(this).hasClass('select2-hidden-accessible')) {
                    $(this).trigger('change.select2');
                }
            });

            var preview = previewMap[audience] || 'Select an audience';
            if (audience === 'sites') {
                var sites = selectedLabels($('[name="site_ids[]"]'));
                preview = sites.length ? sites.join(', ') : 'Select one or more sites';
            } else if (audience === 'departments') {
                var departments = selectedLabels($('[name="department_ids[]"]'));
                preview = departments.length ? departments.join(', ') : 'Select one or more departments';
            } else if (audience === 'groups') {
                var groups = selectedLabels($('[name="group_ids[]"]'));
                preview = groups.length ? groups.join(', ') : 'Select one or more groups';
            }
            $('#cdbAudiencePreview').text(preview);
            updateAudienceCount();
        }

        function selectedOptionCounts($select) {
            var total = 0;
            ($select.find('option:selected') || []).each(function() {
                total += parseInt($(this).data('count'), 10) || 0;
            });
            return total;
        }

        function updateAudienceCount() {
            var audience = $('[name="audience"]:checked').val();
            var classification = $('[name="classification"]:checked').val();
            var count = 0;
            if (audience === 'sites') {
                count = selectedOptionCounts($('[name="site_ids[]"]'));
            } else if (audience === 'departments') {
                count = selectedOptionCounts($('[name="department_ids[]"]'));
            } else if (audience === 'groups') {
                count = selectedOptionCounts($('[name="group_ids[]"]'));
            } else {
                count = parseInt(audienceCounts[audience], 10) || 0;
            }
            var formatted = count.toLocaleString();
            var peopleLabel = count === 1 ? '1 person in this audience' : formatted + ' people in this audience';
            $('#cdbAudienceCountLabel').text(peopleLabel);
            if (classification === 'signature_required') {
                $('#cdbAudienceCountHelp').text('Earlier versions and their signatures remain historical. New assignments are created only for this published version.');
            } else {
                $('#cdbAudienceCountHelp').text('This company document will be available on demand to the selected audience.');
            }
        }

        function fileKey(file) {
            return file.name + '_' + file.size;
        }

        function addSelectedFiles(fileList) {
            var error = '';
            Array.from(fileList || []).forEach(function(file) {
                var ext = (file.name.split('.').pop() || '').toLowerCase();
                if (allowedExt.indexOf(ext) === -1) {
                    error = 'One or more files are not an allowed type.';
                    return;
                }
                if (file.size > maxFileSize) {
                    error = 'Each file must not exceed 10MB.';
                    return;
                }
                if (!selectedFiles.some(function(existing) { return fileKey(existing) === fileKey(file); })) {
                    selectedFiles.push(file);
                    progressMap[fileKey(file)] = 0;
                }
            });
            if (error) {
                showFileError(error);
            } else {
                $('#cdbFilesError').hide().empty();
                $('#cdbFiles').removeClass('is-invalid');
            }
            renderSelectedFiles();
        }

        function renderSelectedFiles() {
            var $preview = $('#cdbFilesPreview').empty();
            existingFiles.forEach(function(file) {
                var name = $('<div>').text(file.name || 'Document file').html();
                var downloadLink = file.download_url
                    ? '<a href="' + $('<div>').text(file.download_url).html() + '" class="cdb-file-icon-btn" title="Download document" aria-label="Download document"><i class="ti ti-download"></i></a>'
                    : '';
                $preview.append(
                    '<div class="file-item">' +
                        '<div style="display:flex;align-items:flex-start;gap:10px;">' +
                            '<span class="dd-doc-ico blue"><i class="ti ti-file-text"></i></span>' +
                            '<div style="flex:1;min-width:0;">' +
                                '<div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">' +
                                    '<small style="font-weight:bold;word-break:break-all;">' + name + '</small>' +
                                    '<div class="cdb-file-actions">' +
                                        downloadLink +
                                        '<button type="button" class="cdb-remove-existing cdb-file-icon-btn is-remove" data-id="' + file.id + '" title="Remove file" aria-label="Remove file"><i class="ti ti-x"></i></button>' +
                                    '</div>' +
                                '</div>' +
                                '<div class="progress" style="height:12px;margin-top:8px;">' +
                                    '<div class="progress-bar bg-success" style="width:100%;">100%</div>' +
                                '</div>' +
                            '</div>' +
                        '</div>' +
                    '</div>'
                );
            });
            selectedFiles.forEach(function(file) {
                var key = fileKey(file);
                var id = 'progress_' + btoa(unescape(encodeURIComponent(key))).replace(/[^a-z0-9]/gi, '');
                $preview.append(
                    '<div class="file-item" id="file-row-' + id + '">' +
                        '<div style="display:flex;align-items:flex-start;gap:10px;">' +
                            '<span class="dd-doc-ico blue"><i class="ti ti-file-text"></i></span>' +
                            '<div style="flex:1;min-width:0;">' +
                                '<div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">' +
                                    '<small style="font-weight:bold;word-break:break-all;">' + $('<div>').text(file.name).html() + '</small>' +
                                    '<button type="button" class="cdb-remove-file" data-key="' + key + '" style="cursor:pointer;color:#545859;background:none;border:0;padding:0;"><i class="ti ti-x"></i></button>' +
                                '</div>' +
                                '<div class="progress" style="height:12px;margin-top:8px;">' +
                                    '<div id="' + id + '" class="progress-bar bg-info" style="width:' + (progressMap[key] || 0) + '%;">' + (progressMap[key] || 0) + '%</div>' +
                                '</div>' +
                            '</div>' +
                        '</div>' +
                    '</div>'
                );
                if ((progressMap[key] || 0) < 100) {
                    animateFileProgress(id, key);
                }
            });
        }

        function animateFileProgress(id, key) {
            var percent = Math.max(progressMap[key] || 1, 1);
            var $bar = $('#' + id);
            var interval = setInterval(function() {
                percent += Math.floor(Math.random() * 12) + 8;
                if (percent >= 100) {
                    percent = 100;
                    clearInterval(interval);
                    $bar.addClass('bg-success');
                }
                progressMap[key] = percent;
                $bar.css('width', percent + '%').text(percent + '%');
            }, 70);
        }

        $('#cdbFiles').on('change', function() {
            addSelectedFiles(this.files);
            this.value = '';
        });

        $(document).on('click', '.cdb-remove-file', function() {
            var key = $(this).data('key');
            selectedFiles = selectedFiles.filter(function(file) { return fileKey(file) !== key; });
            delete progressMap[key];
            renderSelectedFiles();
        });

        $(document).on('click', '.cdb-remove-existing', function() {
            var id = parseInt($(this).data('id'), 10);
            existingFiles = existingFiles.filter(function(file) { return parseInt(file.id, 10) !== id; });
            if (removedFileIds.indexOf(id) === -1) {
                removedFileIds.push(id);
            }
            renderSelectedFiles();
        });

        let saveAction = 'draft';
        $('#cdbDraft, #cdbPublish').on('click', function() {
            saveAction = $(this).data('action') || 'draft';
        });

        $('#cdbForm select.select2').not('.cdb-audience-multi').each(function() {
            if ($(this).hasClass('select2-hidden-accessible')) {
                $(this).select2('destroy');
            }
            $(this).select2({
                placeholder: $(this).data('placeholder') || 'Select an option',
                allowClear: true,
                width: '100%'
            });
        });

        $('.cdb-audience-multi').each(function() {
            if ($(this).hasClass('select2-hidden-accessible')) {
                $(this).select2('destroy');
            }
            $(this).select2({
                placeholder: $(this).data('placeholder') || 'Select an option',
                closeOnSelect: false,
                width: '100%'
            });
        });

        // Step 2 audience radio (single select)
        $(document).on('change', '.cdb-chk input[type="radio"]', function() {
            $('.cdb-chk').removeClass('is-on');
            $(this).closest('.cdb-chk').addClass('is-on');
            updateAudienceUi();
        });

        $(document).on('change', '.cdb-audience-multi', function() {
            updateAudienceUi();
        });

        $('#cdbForm').on('submit', function(e) {
            e.preventDefault();
            clearErrors();
            var valid = true;
            [1, 2, 3].forEach(function(step) {
                if (!validateStep(step, false)) {
                    valid = false;
                }
            });
            if (!valid) {
                if (stepHasError(1)) {
                    current = 1;
                } else if (stepHasError(2)) {
                    current = 2;
                } else {
                    current = 3;
                }
                render();
                return;
            }

            var $submitBtns = $('#cdbDraft, #cdbPublish');
            $submitBtns.prop('disabled', true);
            $submitBtns.find('.spinner-border').remove();
            var $activeBtn = saveAction === 'draft' ? $('#cdbDraft') : $('#cdbPublish');
            $activeBtn.append('<span class="spinner-border spinner-border-sm ms-2" role="status" aria-hidden="true"></span>');

            var audience = $('[name="audience"]:checked').val();
            var formData = new FormData(this);
            ['site_ids[]', 'department_ids[]', 'group_ids[]'].forEach(function(name) {
                formData.delete(name);
            });
            var targetMap = {
                sites: 'site_ids[]',
                departments: 'department_ids[]',
                groups: 'group_ids[]'
            };
            if (targetMap[audience]) {
                var selected = $('[name="' + targetMap[audience] + '"]').val() || [];
                selected.forEach(function(id) {
                    formData.append(targetMap[audience], id);
                });
            }
            formData.delete('document_files[]');
            selectedFiles.forEach(function(file) {
                formData.append('document_files[]', file);
            });
            formData.delete('removed_file_ids[]');
            removedFileIds.forEach(function(id) {
                formData.append('removed_file_ids[]', id);
            });
            formData.delete('save_action');
            formData.append('save_action', saveAction);
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $submitBtns.prop('disabled', false);
                    $submitBtns.find('.spinner-border').remove();
                    show_success(response.msg);
                    setTimeout(function() {
                        window.location.href = response.redirect;
                    }, 1200);
                },
                error: function(xhr) {
                    $submitBtns.prop('disabled', false);
                    $submitBtns.find('.spinner-border').remove();
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors || {};
                        for (var field in errors) {
                            if (errors.hasOwnProperty(field)) {
                                var inputName = field;
                                if (field === 'site_ids' || field.indexOf('site_ids.') === 0) {
                                    inputName = 'site_ids[]';
                                } else if (field === 'department_ids' || field.indexOf('department_ids.') === 0) {
                                    inputName = 'department_ids[]';
                                } else if (field === 'group_ids' || field.indexOf('group_ids.') === 0) {
                                    inputName = 'group_ids[]';
                                } else if (field === 'document_files' || field.indexOf('document_files.') === 0) {
                                    showFileError(errors[field].join(', '));
                                    continue;
                                }
                                showError(inputName, errors[field].join(', '));
                            }
                        }
                        if (stepHasError(1)) {
                            current = 1;
                        } else if (stepHasError(2)) {
                            current = 2;
                        } else {
                            current = 3;
                        }
                        render();
                    } else if (xhr.status === 419) {
                        show_error('Your session expired. Refresh the page and try again.');
                    } else {
                        var payload = xhr.responseJSON || {};
                        var message = payload.msg
                            || payload.message
                            || (payload.errors && payload.errors.title && payload.errors.title[0])
                            || 'Document not created, please try again.';
                        show_error(message);
                    }
                }
            });
        });

        updateAudienceUi();
        updateDateFieldsVisibility();
        renderSelectedFiles();
        render();
    })();
</script>
@endsection