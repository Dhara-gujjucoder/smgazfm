@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="common-wrap-box">
    <div class="fillter-add-row">
        <div class="fil-left-col">
            <div class="fil-exp-btns">
                <a href="javascript:void(0)" class="table-sm-btn big-btn bluebg" id="openTypeModal">
                    <i class="ti ti-plus"></i> Add New MSHA Training Type
                </a>
            </div>
        </div>
    </div>

    <section class="page-content">
        <div class="row">
            <div class="">
                <div class="">
                    <div class="commontable tablesection invoice-table table-responsive oddeven-table camp-tab-dark-color">
                        <table class="table" id="msha_training_type">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Add / Edit Modal -->
<div class="modal fade" id="typeModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <form id="typeForm">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt=""></div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="typeModalLabel">Add New MSHA Training Type</h5>
                            <span>Manage MSHA training type.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="type_id" id="typeId">
                    <div class="mb-3">
                        <label class="form-label">Title <span>*</span></label>
                        <input type="text" class="form-control" name="title" id="typeTitle" placeholder="Enter title">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status:</label>
                        <div class="status-radio">
                            <div class="form-check radio-div">
                                <input type="radio" name="status" value="1" id="status-active" class="form-check-input" checked>
                                <label for="status-active" class="form-check-label">Active</label>
                            </div>
                            <div class="form-check radio-div">
                                <input type="radio" name="status" value="0" id="status-inactive" class="form-check-input">
                                <label for="status-inactive" class="form-check-label">Inactive</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3" style="display:none;">
                        <label class="form-label">Other (Specify):</label>
                        <div class="status-radio">
                            <div class="form-check radio-div">
                                <input type="radio" name="is_other" value="1" id="is-other-yes" class="form-check-input">
                                <label for="is-other-yes" class="form-check-label">Yes</label>
                            </div>
                            <div class="form-check radio-div">
                                <input type="radio" name="is_other" value="0" id="is-other-no" class="form-check-input" checked>
                                <label for="is-other-no" class="form-check-label">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3" style="display:none;">
                        <label class="form-label">New Task:</label>
                        <div class="status-radio">
                            <div class="form-check radio-div">
                                <input type="radio" name="is_new_task" value="1" id="is-new-task-yes" class="form-check-input">
                                <label for="is-new-task-yes" class="form-check-label">Yes</label>
                            </div>
                            <div class="form-check radio-div">
                                <input type="radio" name="is_new_task" value="0" id="is-new-task-no" class="form-check-input" checked>
                                <label for="is-new-task-no" class="form-check-label">No</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="bntsize table-sm-btn big-btn common-btn" data-bs-dismiss="modal">Cancel</button>
                    <button id="submitBtn" type="submit" class="bntsize table-sm-btn big-btn redbg">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    #mshaChecklistModal .msha-checklist-guide-note,
    #mshaManageChecklistModal .msha-checklist-guide-note {
        width: 100%;
        background: rgba(255, 225, 204, 0.5);
        border: 1px solid #e5e7eb;
        border-left: 2px solid #c9242b;
        border-radius: 8px;
        padding: 8px 12px;
        margin-bottom: 10px;
        font-size: 13px;
        line-height: 1.5;
        color: #374151;
    }

    #mshaChecklistModal .msha-checklist-guide-note p,
    #mshaManageChecklistModal .msha-checklist-guide-note p {
        margin: 0;
    }

    #mshaChecklistModal .msha-checklist-summary-label {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 6px;
        color: #1f2937;
    }

    #mshaChecklistModal .msha-checklist-empty-state {
        background: #f9fafb;
        border: 1px dashed #e5e7eb;
        border-radius: 8px;
        font-size: 12px;
        line-height: 1.5;
        padding: 16px 12px !important;
    }
</style>

<!-- MSHA Form Checklist Modal -->
<div class="modal fade manage-schedule-popup" id="mshaChecklistModal" tabindex="-1" data-bs-backdrop="static"
    data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo"><img
                            src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                            alt=""></div>
                    <div class="modal-main-title">
                        <h5 class="modal-title">MSHA Form Checklist</h5>
                        <span>Configured checklist items for this MSHA training type.</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="mshaChecklistTypeId">
                <div class="d-flex justify-content-end align-items-center mb-3 flex-wrap gap-2">
                    <button type="button" class="table-sm-btn big-btn btn btn-primary  bluebg" id="mshaChecklistManageFields">
                        <i class="ti ti-list-check"></i> Manage Checklist Selection
                    </button>
                    {{-- <button type="button" class="table-sm-btn big-btn bluebg" id="mshaChecklistAddField">
                        <i class="ti ti-plus"></i> Add Checklist
                    </button> --}}
                </div>
                <div class="msha-checklist-guide-note">
                    <p><strong>Note:</strong> Below is the complete list of default checklist items associated with the selected training type. These checklist items will be automatically checked in the MSHA 5000-23 Form based on the selected training type.</p>
                </div>
                <div class="msha-checklist-summary-label">Your Checklist</div>
                <div id="mshaChecklistSummaryContainer" class="boxlist-border li_suggestion">
                    <div class="text-center p-3">Loading checklist items...</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="bntsize table-sm-btn big-btn common-btn" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- MSHA Form Checklist Selection Modal -->
<div class="modal fade manage-schedule-popup" id="mshaManageChecklistModal" tabindex="-1" data-bs-backdrop="static"
    data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form id="mshaChecklistForm">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt=""></div>
                        <div class="modal-main-title">
                            <h5 class="modal-title">Manage Checklist Selection</h5>
                            <span>Select checklist items for this MSHA training type.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                        @csrf
                        <div class="msha-checklist-guide-note">
                            <p><strong>Note:</strong> Select the checklist items that apply to this MSHA training type. All selections can be changed at any time.</p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <span class="text-muted" id="mshaChecklistSelectedCount">0 selected</span>
                            <button type="button" class="table-sm-btn big-btn btn btn-primary bluebg" id="mshaChecklistSelectAll">
                                Select All
                            </button>
                        </div>
                        <div id="mshaChecklistFieldsContainer" class="boxlist-border li_suggestion">
                            <div class="text-center p-3">Loading checklist items...</div>
                        </div>
                </div>
                <div class="modal-footer">
                    <!-- <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2"> -->
                        <span class="text-danger" id="mshaChecklistSubmitHint">Please select at least one checklist option to continue.</span>
                        <!-- <div class="d-flex gap-2 ms-auto"> -->
                            <button type="button" class="bntsize table-sm-btn big-btn common-btn" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="bntsize table-sm-btn big-btn redbg" id="mshaChecklistSubmitBtn" disabled>Submit</button>
                        <!-- </div> -->
                    <!-- </div> -->
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add MSHA Checklist Field Modal -->
<div class="modal fade" id="mshaAddChecklistModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="mshaAddChecklistForm">
            <div class="modal-header">
                <h5 class="modal-title">Add Checklist</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                    @csrf
                    <div class="mb-3">
                        <label>Field Group</label>
                        <select name="field" class="form-control">
                            <option value="1">Approved Training Received</option>
                            <option value="2">Location A</option>
                            <option value="3">Industry B</option>
                            <option value="4">Completed Subjects</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Field Label</label>
                        <input type="text" name="title" class="form-control" placeholder="Field Label">
                    </div>
                    <div class="mb-3">
                        <label>Prechecked</label>
                        <div class="status-radio">
                            <div class="form-check radio-div">
                                <input type="radio" name="is_prechecked" value="1" id="template-is_prechecked-yes">
                                <label for="template-is_prechecked-yes">Yes</label>
                            </div>
                            <div class="form-check radio-div">
                                <input type="radio" name="is_prechecked" value="0" checked id="template-is_prechecked-no">
                                <label for="template-is_prechecked-no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Status</label>
                        <div class="status-radio">
                            <div class="form-check radio-div">
                                <input type="radio" name="status" value="1" checked id="template-status-active">
                                <label for="template-status-active">Active</label>
                            </div>
                            <div class="form-check radio-div">
                                <input type="radio" name="status" value="0" id="template-status-inactive">
                                <label for="template-status-inactive">Inactive</label>
                            </div>
                        </div>
                    </div>
            </div>
                    <div class="modal-footer">
                        <button type="submit" class="table-sm-btn big-btn blackbg">Save</button>
                        <button type="button" class="table-sm-btn big-btn redbg" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
        </div>
    </div>
</div>

@endsection
@section('script')
<script>
    var msha_type_table = $('#msha_training_type').DataTable({
        "dom": 'frtip',
        deferRender: true,
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: "{{ route('msha_training_type.index') }}",
        columns: [
            { data: 'title',  name: 'title',  searchable: true },
            { data: 'status', name: 'status', searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
        "order": [],
    });

    // ── Add / Edit ─────────────────────────────────────────────────────────────

    var typeFormValidator;

    function displayTypeFormErrors(errors) {
        var mapped = {};
        $.each(errors, function(key, value) {
            mapped[key] = Array.isArray(value) ? value[0] : value;
        });
        if (typeFormValidator) {
            typeFormValidator.showErrors(mapped);
        }
    }

    function display_errors(errors) {
        var firstError = Object.values(errors)[0];
        if (firstError) {
            show_error(Array.isArray(firstError) ? firstError[0] : firstError);
        }
    }

    $(document).ready(function() {
        $('#openTypeModal').click(function() {
            $('#typeForm')[0].reset();
            $('#submitBtn').text('Create');
            $('#typeModalLabel').text('Add New MSHA Training Type');
            $('input[name="type_id"]').val('');
            if (typeFormValidator) {
                typeFormValidator.resetForm();
                $('#typeForm').find('.is-invalid').removeClass('is-invalid');
            }
            $('#typeModal').modal('show');
        });

        typeFormValidator = $('#typeForm').validate({
            rules: {
                title: { required: true, maxlength: 255 },
                status: { required: true },
            },
            messages: {
                title: { required: 'Title is required.', maxlength: 'Title cannot exceed 255 characters.' },
                status: { required: 'Status is required.' },
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element);
            },
            highlight: function(el) { $(el).addClass('is-invalid'); },
            unhighlight: function(el) { $(el).removeClass('is-invalid'); },
            submitHandler: function(form, e) {
                e.preventDefault();
                var typeId = $('input[name="type_id"]').val();
                var url = typeId
                    ? "{{ route('msha_training_type.update', ':id') }}".replace(':id', typeId)
                    : "{{ route('msha_training_type.store') }}";

                var formData = $(form).serialize();
                if (typeId) formData += '&_method=PUT';

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: formData,
                    success: function(res) {
                        if (res.success) {
                            $('#typeModal').modal('hide');
                            msha_type_table.ajax.reload();
                            show_success(res.message);
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON?.errors) {
                            displayTypeFormErrors(xhr.responseJSON.errors);
                        } else {
                            show_error(xhr.responseJSON?.message || 'An error occurred.');
                        }
                    }
                });
            }
        });

        $('#typeTitle').on('input', function() {
            if (typeFormValidator) {
                typeFormValidator.element(this);
            }
        });

        $(document).on('click', '.edit-btn', function() {
            var id = $(this).data('id');
            $.get("{{ route('msha_training_type.edit', ':id') }}".replace(':id', id), function(type) {
                $('#typeModalLabel').text('Edit MSHA Training Type');
                $('#submitBtn').text('Update');
                $('input[name="type_id"]').val(type.id);
                $('input[name="title"]').val(type.title);
                $('input[name="status"][value="' + type.status + '"]').prop('checked', true);
                $('input[name="is_other"][value="' + (type.is_other ? '1' : '0') + '"]').prop('checked', true);
                $('input[name="is_new_task"][value="' + (type.is_new_task ? '1' : '0') + '"]').prop('checked', true);
                typeFormValidator.resetForm();
                $('#typeForm').find('.is-invalid').removeClass('is-invalid');
                $('#typeModal').modal('show');
            });
        });
    });

    // ── Delete ─────────────────────────────────────────────────────────────────

    $(document).on('click', '.deleteRecord', function() {
        var id = $(this).data('id');

        $.ajax({
            url: "{{ route('msha_training_type.isdeletable', ':id') }}".replace(':id', id),
            type: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                if (!response.is_deletable) {
                    Swal.fire({
                        title: 'Alert!',
                        html: response.message,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Inactive',
                        cancelButtonText: 'Cancel',
                        customClass: {
                            popup: 'my-custom-popup cust-pop-mess delete-popup-note',
                            title: 'my-custom-title',
                            confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                            cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                            icon: 'my-custom-icon swal2-warning'
                        }
                    }).then(function(result) {
                        if (!result.isConfirmed) return;
                        $.ajax({
                            url: "{{ route('msha_training_type.destroy', ':id') }}".replace(':id', id),
                            type: 'POST',
                            data: { _method: 'DELETE', _token: '{{ csrf_token() }}' },
                            success: function(res) {
                                msha_type_table.ajax.reload();
                                show_success(res.message);
                            },
                            error: function(xhr) {
                                show_error(xhr.responseJSON?.message || 'Something went wrong');
                            }
                        });
                    });
                } else {
                    Swal.fire({
                        title: 'Are you sure?',
                        html: response.message,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Delete',
                        cancelButtonText: 'Cancel',
                        customClass: {
                            popup: 'my-custom-popup cust-pop-mess delete-popup-note',
                            title: 'my-custom-title',
                            confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                            cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                            icon: 'my-custom-icon swal2-warning'
                        }
                    }).then(function(result) {
                        if (!result.isConfirmed) return;
                        $.ajax({
                            url: "{{ route('msha_training_type.destroy', ':id') }}".replace(':id', id),
                            type: 'POST',
                            data: { _method: 'DELETE', _token: '{{ csrf_token() }}' },
                            success: function(res) {
                                msha_type_table.ajax.reload();
                                show_success(res.message);
                            },
                            error: function(xhr) {
                                show_error(xhr.responseJSON?.message || 'Something went wrong');
                            }
                        });
                    });
                }
            },
            error: function(xhr) {
                show_error(xhr.responseJSON?.message || 'Something went wrong');
            }
        });
    });

    // ── MSHA Checklist ─────────────────────────────────────────────────────────

    function isMshaLockedOtherField(field, lockedOtherIds) {
        if (lockedOtherIds && lockedOtherIds.length) {
            return lockedOtherIds.map(Number).includes(Number(field.id));
        }
        return (Number(field.field) === 1 || Number(field.field) === 4) &&
            (Number(field.is_other) === 1 || field.title === 'Other (Specify)');
    }

    function updateMshaChecklistSelectAllState() {
        var selectable = $('#mshaChecklistForm .msha-checklist-item:not(:disabled)');
        var totalChecked = $('#mshaChecklistForm .msha-checklist-item:checked').length;
        var totalItems   = $('#mshaChecklistForm .msha-checklist-item').length;

        $('#mshaChecklistSelectedCount').text(totalChecked + ' of ' + totalItems + ' selected');
        $('#mshaChecklistSelectAll').text(
            selectable.length > 0 && selectable.filter(':checked').length === selectable.length
                ? 'Deselect All' : 'Select All'
        );
        $('#mshaChecklistSubmitBtn').prop('disabled', totalChecked === 0);
        $('#mshaChecklistSubmitHint').toggle(totalChecked === 0);
    }

    function loadMshaChecklistSummary(typeId) {
        $('#mshaChecklistSummaryContainer').html('<div class="text-center p-3">Loading checklist items...</div>');

        $.get('{{ route('msha_training_type.msha_checklist_fields', ':id') }}'.replace(':id', typeId), function(res) {
            if (!res.success || !res.fields.length) {
                $('#mshaChecklistSummaryContainer').html('<div class="text-center p-3">No checklist items found.</div>');
                return;
            }
            var savedIds = (res.saved_selected_ids || []).map(Number);
            if (!savedIds.length) {
                $('#mshaChecklistSummaryContainer').html(
                    '<div class="msha-checklist-empty-state text-center text-muted">' +
                    '<i class="ti ti-clipboard-list d-block mb-1"></i>No checklist items configured yet.</div>'
                );
                return;
            }
            var html = '<ul>';
            var grouped = {};
            res.fields.forEach(function(f) {
                if (!savedIds.includes(Number(f.id))) return;
                if (!grouped[f.field]) grouped[f.field] = [];
                grouped[f.field].push(f);
            });
            Object.keys(grouped).sort().forEach(function(k) {
                html += '<li class="py-2 px-2"><strong class="text-danger">' + (res.field_options[k] || 'Other') + '</strong></li>';
                grouped[k].forEach(function(f) {
                    html += '<li class="searchitemlist"><div class="ser-list-flex-block"><div class="ser-list-info-title"><h6>' + f.title + '</h6></div></div></li>';
                });
            });
            html += '</ul>';
            $('#mshaChecklistSummaryContainer').html(html);
        }).fail(function() {
            $('#mshaChecklistSummaryContainer').html('<div class="text-center p-3 text-danger">Failed to load checklist items.</div>');
            show_error('Failed to load MSHA Form Checklist items.');
        });
    }

    function loadMshaChecklistFields(typeId) {
        $('#mshaChecklistFieldsContainer').html('<div class="text-center p-3">Loading checklist items...</div>');
        $('#mshaChecklistSubmitBtn').prop('disabled', true);
        $('#mshaChecklistSubmitHint').show();

        $.get('{{ route('msha_training_type.msha_checklist_fields', ':id') }}'.replace(':id', typeId), function(res) {
            if (!res.success || !res.fields.length) {
                $('#mshaChecklistFieldsContainer').html('<div class="text-center p-3">No checklist items found.</div>');
                updateMshaChecklistSelectAllState();
                return;
            }
            var html = '<ul>';
            var grouped = {};
            var selectedIds    = (res.selected_ids    || []).map(Number);
            var lockedOtherIds = (res.locked_other_ids || []).map(Number);

            res.fields.forEach(function(f) {
                if (!grouped[f.field]) grouped[f.field] = [];
                grouped[f.field].push(f);
            });

            Object.keys(grouped).sort().forEach(function(k) {
                if (k == 1) return; // hide Approved Training Received from selection
                html += '<li class="py-2 px-2"><strong class="text-danger">' + (res.field_options[k] || 'Other') + '</strong></li>';
                grouped[k].forEach(function(f) {
                    var locked   = false;
                    var checked  = selectedIds.includes(Number(f.id)) ? 'checked' : '';
                    var disabled = '';
                    var hidden   = '';
                    var nameAttr = 'name="msha_checkbox_field_ids[]" ';

                    html += '<li class="searchitemlist">' +
                        '<label class="ser-list-flex-block" for="msha-field-' + f.id + '">' +
                        '<div class="ser-list-info-title"><h6>' + f.title + '</h6></div></label>' +
                        '<div class="form-check">' + hidden +
                        '<input class="form-check-input msha-checklist-item" type="checkbox" id="msha-field-' + f.id + '" ' +
                        nameAttr + 'value="' + f.id + '" ' + checked + ' ' + disabled + '>' +
                        '</div></li>';
                });
            });
            html += '</ul>';
            $('#mshaChecklistFieldsContainer').html(html);
            updateMshaChecklistSelectAllState();
        }).fail(function() {
            $('#mshaChecklistFieldsContainer').html('<div class="text-center p-3 text-danger">Failed to load checklist items.</div>');
            $('#mshaChecklistSubmitBtn').prop('disabled', true);
            $('#mshaChecklistSubmitHint').show();
            show_error('Failed to load MSHA Form Checklist items.');
        });
    }

    $(document).on('click', '.msha-checklist-btn', function() {
        var typeId = $(this).data('id');
        $('#mshaChecklistTypeId').val(typeId);
        $('#mshaChecklistModal').modal('show');
        loadMshaChecklistSummary(typeId);
    });

    $(document).on('click', '#mshaChecklistManageFields', function() {
        var typeId = $('#mshaChecklistTypeId').val();
        $('#mshaChecklistSelectAll').text('Select All');
        $('#mshaChecklistSelectedCount').text('0 selected');
        $('#mshaChecklistSubmitBtn').prop('disabled', true);
        $('#mshaChecklistSubmitHint').show();

        $('#mshaChecklistModal').data('reopen-after-manage', true);
        $('#mshaChecklistModal').one('hidden.bs.modal', function() {
            loadMshaChecklistFields(typeId);
            $('#mshaManageChecklistModal').modal('show');
        }).modal('hide');
    });

    $('#mshaManageChecklistModal').on('hidden.bs.modal', function() {
        if (!$('#mshaChecklistModal').data('reopen-after-manage')) return;
        $('#mshaChecklistModal').removeData('reopen-after-manage');
        var typeId = $('#mshaChecklistTypeId').val();
        if (typeId) { loadMshaChecklistSummary(typeId); $('#mshaChecklistModal').modal('show'); }
    });

    $(document).on('click', '#mshaChecklistAddField', function() {
        $('#mshaAddChecklistForm')[0].reset();
        $('input[name=status][value="1"]', '#mshaAddChecklistForm').prop('checked', true);
        $('input[name=is_prechecked][value="0"]', '#mshaAddChecklistForm').prop('checked', true);
        if ($('#mshaAddChecklistForm').data('validator')) {
            $('#mshaAddChecklistForm').validate().resetForm();
            $('#mshaAddChecklistForm').find('.is-invalid').removeClass('is-invalid');
        }
        $('#mshaChecklistModal').data('reopen-after-add', true);
        $('#mshaChecklistModal').one('hidden.bs.modal', function() {
            $('#mshaAddChecklistModal').modal('show');
        }).modal('hide');
    });

    $('#mshaAddChecklistModal').on('hidden.bs.modal', function() {
        if (!$('#mshaChecklistModal').data('reopen-after-add')) return;
        $('#mshaChecklistModal').removeData('reopen-after-add');
        var typeId = $('#mshaChecklistTypeId').val();
        if (typeId) { loadMshaChecklistSummary(typeId); $('#mshaChecklistModal').modal('show'); }
    });

    $('#mshaAddChecklistForm').validate({
        rules: {
            field:  { required: true },
            title:  { required: true, maxlength: 255 },
            status: { required: true },
        },
        messages: {
            field:  { required: 'Please select field group' },
            title:  { required: 'Field label is required.', maxlength: 'Field label must be less than 255 characters' },
            status: { required: 'Please select status' },
        },
        submitHandler: function(form) {
            var typeId = $('#mshaChecklistTypeId').val();
            $.ajax({
                url: '{{ route('msha_training_type.store_msha_checklist_field', ':id') }}'.replace(':id', typeId),
                type: 'POST',
                data: $(form).serialize(),
                success: function(res) {
                    if (res.success) { $('#mshaAddChecklistModal').modal('hide'); show_success(res.message); }
                },
                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        display_errors(xhr.responseJSON.errors);
                    } else {
                        show_error(xhr.responseJSON?.message || 'Failed to add checklist field.');
                    }
                }
            });
        }
    });

    $(document).on('change', '#mshaChecklistForm .msha-checklist-item', function() {
        updateMshaChecklistSelectAllState();
    });

    $(document).on('click', '#mshaChecklistSelectAll', function() {
        var selectable = $('#mshaChecklistForm .msha-checklist-item:not(:disabled)');
        var shouldSelectAll = selectable.filter(':checked').length !== selectable.length;
        selectable.prop('checked', shouldSelectAll);
        $('#mshaChecklistForm .msha-checklist-item:disabled').prop('checked', true);
        updateMshaChecklistSelectAllState();
    });

    $('#mshaChecklistForm').on('submit', function(e) {
        e.preventDefault();
        var ids = [];
        $('#mshaChecklistForm input[name="msha_checkbox_field_ids[]"]').each(function() {
            if ($(this).hasClass('msha-checklist-locked-value') || $(this).is(':checked')) {
                ids.push($(this).val());
            }
        });
        if (!ids.length) return;

        var typeId = $('#mshaChecklistTypeId').val();
        $.ajax({
            url: '{{ route('msha_training_type.save_msha_checklist_fields', ':id') }}'.replace(':id', typeId),
            method: 'POST',
            data: { _token: '{{ csrf_token() }}', msha_checkbox_field_ids: ids },
            success: function(res) {
                if (res.success) { $('#mshaManageChecklistModal').modal('hide'); show_success(res.message); }
            },
            error: function(xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    display_errors(xhr.responseJSON.errors);
                } else {
                    show_error(xhr.responseJSON?.message || 'Failed to save MSHA Form Checklist.');
                }
            }
        });
    });
</script>
@endsection
