@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="fillter-add-row">
    <div class="fil-left-col">
        <div class="fil-exp-btns">
            <h4 class="mb-0"></h4>
        </div>
    </div>
    <div class="fil-right-col">
        <div class="fil-exp-btns">
            <button type="button" class="table-sm-btn big-btn whiteborder-btn disable-hover" disabled>
                Total Count <span id="filtered_users_count"></span>
            </button>
        </div>
    </div>
</div>

<section class="page-content">
    <div class="row">
        <div class="">
            <div class="commontable tablesection invoice-table table-responsive oddeven-table camp-tab-dark-color tab-border-none">
                <table class="table" id="nominationTable">
                    <thead>
                        <tr>
                            <th>Nominee</th>
                            <th>Date</th>
                            <th>Submission Month</th>
                            <th>Nomination</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- Edit Nomination Modal --}}
<div class="modal fade" id="nominationModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form id="nominationForm">
            <div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo">
                        <img src="{{ getFavicon(get_general_settings()->favicon) ?: asset('images/favicon.png') }}" alt="">
                    </div>
                    <div class="modal-main-title">
                        <h5 class="modal-title" id="nominationModalLabel">Edit Nomination</h5>
                        <span>Update coworker nomination details.</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                    @csrf
                    <input type="hidden" name="nomination_id" id="nomination_id">

                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label" for="edit_nominee_name">Name of Nominee <span>*</span></label>
                            <input type="text" class="form-control" id="edit_nominee_name" name="nominee_name" placeholder="Enter nominee's full name">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label" for="edit_nomination_date">Date <span>*</span></label>
                            <input type="text" class="form-control datepicker" id="edit_nomination_date" name="nomination_date" placeholder="Select date" autocomplete="off" readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomination <span>*</span></label>
                        <div class="d-flex flex-wrap gap-3" id="edit_nomination_type_wrap">
                            <div class="form-check">
                                <input type="radio" class="form-check-input" name="nomination_type" value="employee_of_the_month" id="edit_type_employee">
                                <label class="form-check-label" for="edit_type_employee">Employee of the Month</label>
                            </div>
                            <div class="form-check">
                                <input type="radio" class="form-check-input" name="nomination_type" value="leader_of_the_month" id="edit_type_leader">
                                <label class="form-check-label" for="edit_type_leader">Leader of the Month</label>
                            </div>
                        </div>
                        <div class="nomination-field-error" id="edit_nomination_type-error"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="edit_submission_month_year">Nomination Submission Month / Year <span>*</span></label>
                        <input type="text" class="form-control" id="edit_submission_month_year" name="submission_month_year" placeholder="e.g. August 2026">
                    </div>

                    <div class="mb-3" id="edit_nominated_for_block">
                        <label class="form-label">Nominated for</label>
                        <div class="row g-3">
                            <div class="col-md-6" id="edit_employee_values-col">
                                <div class="border rounded p-3" id="edit_employee_values-card">
                                    <h6 class="mb-2">Employee Of the Month Values</h6>
                                    @foreach (['Safety' => 'emp_value_safety', 'Teamwork' => 'emp_value_teamwork', 'Work Ethic' => 'emp_value_work_ethic', 'Initiative' => 'emp_value_initiative', 'Leadership' => 'emp_value_leadership'] as $label => $col)
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input edit-emp-value" name="employee_values[]" value="{{ $label }}" id="edit_{{ $col }}" data-col="{{ $col }}">
                                            <label class="form-check-label" for="edit_{{ $col }}">{{ $label }}</label>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="nomination-field-error" id="edit_employee_values-error"></div>
                            </div>
                            <div class="col-md-6" id="edit_leader_goals-col">
                                <div class="border rounded p-3" id="edit_leader_goals-card">
                                    <h6 class="mb-2">Leader of the Month Goals</h6>
                                    @foreach (['Safety' => 'leader_goal_safety', 'Environmental' => 'leader_goal_environmental', 'Human Capital' => 'leader_goal_human_capital', 'Productivity' => 'leader_goal_productivity', 'Leadership' => 'leader_goal_leadership'] as $label => $col)
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input edit-leader-goal" name="leader_goals[]" value="{{ $label }}" id="edit_{{ $col }}" data-col="{{ $col }}">
                                            <label class="form-check-label" for="edit_{{ $col }}">{{ $label }}</label>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="nomination-field-error" id="edit_leader_goals-error"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="edit_examples">Nominations are evaluated based on clarity of information that best aligns with demonstrated Values (Employee) or Company Goals (Leader). Please provide specific examples: <span>*</span></label>
                        <textarea class="form-control" id="edit_examples" name="examples" rows="4" placeholder="Provide specific examples"></textarea>
                    </div>

                    <div class="nom-confirm-box" id="edit_confirm_box">
                        <div class="form-check mb-0">
                            <input type="checkbox" class="form-check-input" name="is_confirmed" value="1" id="edit_is_confirmed">
                            <label class="form-check-label" for="edit_is_confirmed">I confirm this nomination is accurate and may be reviewed by authorized management.</label>
                        </div>
                    </div>
                    <div class="nomination-field-error mb-3" id="edit_is_confirmed-error"></div>

                    <div class="mb-3 border rounded p-3" id="edit_hr_block" style="background:#F7F8FA;">
                        <label class="form-label mb-3">For HR Use Only</label>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label" for="edit_hr_received_date">Received Date</label>
                                <input type="text" class="form-control" id="edit_hr_received_date" name="hr_received_date" placeholder="Received date" autocomplete="off" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="edit_hr_reviewed_date">Reviewed Date <span>*</span></label>
                                <input type="text" class="form-control datepicker" id="edit_hr_reviewed_date" name="hr_reviewed_date" placeholder="Select date" autocomplete="off" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="edit_hr_selected">Nomination Selected</label>
                                <input type="text" class="form-control" id="edit_hr_selected" name="hr_selected" autocomplete="off" readonly>
                            </div>
                        </div>
                        <div class="row g-3 mt-0">
                            <div class="col-md-4">
                                <label class="form-label" for="edit_status">Status <span>*</span></label>
                                <select class="form-control select2" name="status" id="edit_status">
                                    <option value="0">Pending</option>
                                    <option value="1">Accepted</option>
                                </select>
                                <div class="nomination-field-error" id="edit_status-error"></div>
                            </div>
                        </div>
                    </div>

            </div>
                    <div class="modal-footer">
                        <button id="nominationSubmitBtn" type="submit" class="bntsize table-sm-btn big-btn blackbg">Update</button>
                        <button type="button" class="bntsize table-sm-btn big-btn redbg" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<style>
    #nominationModal .nomination-field-error {
        min-height: 0;
        margin-top: 8px;
        margin-bottom: 4px;
        clear: both;
    }
    #nominationModal .nomination-field-error label.error {
        display: block;
        position: static !important;
        margin: 0;
    }
    #nominationModal .mb-3 {
        clear: both;
    }
    #nominationModal #edit_status {
        -webkit-appearance: menulist;
        -moz-appearance: menulist;
        appearance: auto;
        background-image: none;
        padding-right: 0.75rem;
        cursor: pointer;
    }
    #nominationModal #edit_employee_values-card.is-muted,
    #nominationModal #edit_leader_goals-card.is-muted,
    #nominationModal #edit_employee_values-col.is-muted,
    #nominationModal #edit_leader_goals-col.is-muted {
        opacity: 0.45;
        pointer-events: none;
        user-select: none;
    }
    #nominationModal .nom-confirm-box {
        border: 1px solid #D0D5DD;
        border-radius: 8px;
        background: #F5F7FA;
        padding: 14px 16px;
    }
    #nominationModal .nom-confirm-box .form-check-label {
        font-weight: 400;
        color: inherit;
        background: none;
        border: none;
        padding: 0;
    }
    #nominationModal .nom-confirm-box .form-check-input.is-invalid ~ .form-check-label,
    #nominationModal .nom-confirm-box .form-check-label.error,
    #nominationModal .nom-confirm-box .form-check-label.is-invalid {
        color: inherit !important;
        background: none !important;
        border: none !important;
        padding: 0 !important;
        font-weight: 400 !important;
    }
</style>
<script>
    var nomination_table = $('#nominationTable').DataTable({
        pageLength: '{{ Config::get('custom.pagination_limit') }}',
        dom: 'frtip',
        deferRender: true,
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: {
            url: "{{ route('coworker-nominations.index') }}",
            type: 'GET'
        },
        columns: [
            { data: 'nominee_name', name: 'nominee_name', searchable: true },
            { data: 'nomination_date', name: 'nomination_date', searchable: true },
            { data: 'submission_month_year', name: 'submission_month_year', searchable: true },
            { data: 'nomination_types', name: 'nomination_types', orderable: false, searchable: false },
            { data: 'status', name: 'status', orderable: true, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: []
    });

    $('#nominationTable').on('xhr.dt', function (e, settings, json) {
        if (json && typeof json.filteredCount !== 'undefined') {
            $('#filtered_users_count').text('(' + json.filteredCount + ')');
        }
    });

    const todayDate = '{{ \Carbon\Carbon::today()->toDateString() }}';

    if (typeof flatpickr !== 'undefined') {
        $('#edit_nomination_date, #edit_hr_reviewed_date').flatpickr({
            disableMobile: 'true',
            dateFormat: 'Y-m-d',
            enableTime: false
        });
    }

    function display_errors(errors) {
        $('#nominationForm').find('label.error').remove();
        $.each(errors, function (key, messages) {
            const message = messages[0];
            if (key === 'nomination_type') {
                $('#edit_nomination_type-error').html('<label class="error">' + message + '</label>');
            } else if (key === 'employee_values') {
                $('#edit_employee_values-error').html('<label class="error">' + message + '</label>');
            } else if (key === 'leader_goals') {
                $('#edit_leader_goals-error').html('<label class="error">' + message + '</label>');
            } else if (key === 'status') {
                $('#edit_status-error').html('<label class="error">' + message + '</label>');
            } else if (key === 'is_confirmed') {
                $('#edit_is_confirmed-error').html('<label class="error">' + message + '</label>');
            } else {
                const $el = $('#nominationForm [name="' + key + '"]').first();
                if ($el.length) {
                    $el.addClass('is-invalid');
                    $('<label class="error">' + message + '</label>').insertAfter($el);
                }
            }
        });
    }

    let nominationValidator = $('#nominationForm').validate({
        ignore: [],
        rules: {
            nominee_name: { required: true, maxlength: 255 },
            nomination_date: { required: true },
            submission_month_year: { required: true, maxlength: 255 },
            examples: { required: true },
            'nomination_type': { required: true },
            is_confirmed: { required: true },
            hr_reviewed_date: { required: true },
            status: { required: true },
            'employee_values[]': {
                required: {
                    depends: function () {
                        return $('#edit_type_employee').is(':checked');
                    }
                }
            },
            'leader_goals[]': {
                required: {
                    depends: function () {
                        return $('#edit_type_leader').is(':checked');
                    }
                }
            }
        },
        messages: {
            nominee_name: { required: 'Name of Nominee is required.' },
            nomination_date: { required: 'Date is required.' },
            submission_month_year: { required: 'Nomination Submission Month / Year is required.' },
            examples: { required: 'Specific examples are required.' },
            'nomination_type': { required: 'Please select a nomination type.' },
            is_confirmed: { required: 'Please confirm this nomination is accurate.' },
            'employee_values[]': { required: 'Please select at least one Employee of the Month value.' },
            'leader_goals[]': { required: 'Please select at least one Leader of the Month goal.' },
            hr_reviewed_date: { required: 'Reviewed Date is required.' },
            status: { required: 'Status is required.' }
        },
        errorPlacement: function (error, element) {
            if (element.attr('name') === 'nomination_type') {
                $('#edit_nomination_type-error').empty().append(error);
            } else if (element.attr('name') === 'is_confirmed') {
                $('#edit_is_confirmed-error').empty().append(error);
            } else if (element.attr('name') === 'employee_values[]') {
                $('#edit_employee_values-error').empty().append(error);
            } else if (element.attr('name') === 'leader_goals[]') {
                $('#edit_leader_goals-error').empty().append(error);
            } else if (element.attr('name') === 'status') {
                $('#edit_status-error').empty().append(error);
            } else {
                error.insertAfter(element);
            }
        },
        highlight: function (element) {
            $(element).addClass('is-invalid');
            if (element.name === 'is_confirmed') {
                $(element).closest('.form-check').find('.form-check-label').removeClass('is-invalid error');
            }
        },
        unhighlight: function (element) {
            $(element).removeClass('is-invalid error');
            if (element.name === 'is_confirmed') {
                $(element).closest('.form-check').find('.form-check-label').removeClass('is-invalid error');
            }
        },
        submitHandler: function (form, event) {
            event.preventDefault();

            const id = $('#nomination_id').val();
            const $btn = $('#nominationSubmitBtn');
            $btn.prop('disabled', true).text('Updating…');

            const formData = new FormData(form);
            formData.append('_method', 'PUT');

            $.ajax({
                url: "{{ route('coworker-nominations.update', ':id') }}".replace(':id', id),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    if (response.success) {
                        $('#nominationModal').modal('hide');
                        nomination_table.ajax.reload(null, false);
                        show_success(response.message);
                    }
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        display_errors(xhr.responseJSON.errors);
                    } else {
                        show_error((xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong.');
                    }
                },
                complete: function () {
                    $btn.prop('disabled', false).text('Update');
                }
            });
        }
    });

    function applyEditNominatedForMute() {
        const employeeType = $('#edit_type_employee').is(':checked');
        const leaderType = $('#edit_type_leader').is(':checked');
        const noneSelected = !employeeType && !leaderType;

        const muteEmployee = !noneSelected && !employeeType;
        const muteLeader = !noneSelected && !leaderType;

        $('#edit_employee_values-col, #edit_employee_values-card').toggleClass('is-muted', muteEmployee);
        $('#edit_leader_goals-col, #edit_leader_goals-card').toggleClass('is-muted', muteLeader);
        $('.edit-emp-value').prop('disabled', muteEmployee);
        $('.edit-leader-goal').prop('disabled', muteLeader);
        if (muteEmployee) {
            $('.edit-emp-value').prop('checked', false);
        }
        if (muteLeader) {
            $('.edit-leader-goal').prop('checked', false);
        }
    }

    function syncEditNominatedForVisibility(clearChildren) {
        if (clearChildren) {
            $('.edit-emp-value, .edit-leader-goal').prop('checked', false);
            $('#edit_employee_values-error').empty();
            $('#edit_leader_goals-error').empty();
        }
        applyEditNominatedForMute();
    }

    $(document).on('click', '.edit-btn', function () {
        $('#nominationForm')[0].reset();
        nominationValidator.resetForm();
        $('#nominationForm').find('.is-invalid').removeClass('is-invalid');
        $('#nominationForm').find('label.error').remove();
        $('.nomination-field-error').empty();
        $('.edit-emp-value, .edit-leader-goal').prop('disabled', false);

        const id = $(this).data('id');
        $.get("{{ route('coworker-nominations.edit', ':id') }}".replace(':id', id), function (row) {
            $('#nomination_id').val(row.id);
            $('#edit_nominee_name').val(row.nominee_name);
            $('#edit_nomination_date').val(row.nomination_date);
            if ($('#edit_nomination_date')[0] && $('#edit_nomination_date')[0]._flatpickr) {
                $('#edit_nomination_date')[0]._flatpickr.setDate(row.nomination_date || '', true);
            }
            $('#edit_submission_month_year').val(row.submission_month_year);
            $('#edit_examples').val(row.examples);

            $('#edit_type_employee').prop('checked', !!row.is_employee_of_the_month);
            $('#edit_type_leader').prop('checked', !!row.is_leader_of_the_month && !row.is_employee_of_the_month);

            $('.edit-emp-value, .edit-leader-goal').prop('disabled', false).each(function () {
                const col = $(this).data('col');
                $(this).prop('checked', !!row[col]);
            });

            $('#edit_hr_received_date').val(row.hr_received_date || '');
            const reviewedDate = todayDate;
            $('#edit_hr_reviewed_date').val(reviewedDate);
            if ($('#edit_hr_reviewed_date')[0] && $('#edit_hr_reviewed_date')[0]._flatpickr) {
                $('#edit_hr_reviewed_date')[0]._flatpickr.setDate(reviewedDate, true);
            }
            $('#edit_hr_selected').val(row.nominee_name || '');
            $('#edit_status').val(row.status == 1 ? '1' : '0');
            $('#edit_is_confirmed').prop('checked', !!row.is_confirmed);

            syncEditNominatedForVisibility(false);
            $('#nominationModal').modal('show');
        });
    });

    $('#edit_type_employee, #edit_type_leader').on('change', function () {
        syncEditNominatedForVisibility(true);
        nominationValidator.element('input[name="nomination_type"]');
        nominationValidator.element('input[name="employee_values[]"]');
        nominationValidator.element('input[name="leader_goals[]"]');
    });

    $(document).on('change', '.edit-emp-value, .edit-leader-goal', function () {
        nominationValidator.element(this);
    });

    $(document).on('click', '.generate-pdf-btn', function () {
        const id = $(this).data('id');
        window.location.href = "{{ route('coworker-nominations.pdf', ':id') }}".replace(':id', id);
    });

    $('#edit_nominee_name').on('input', function () {
        $('#edit_hr_selected').val($(this).val() || '');
    });

    syncEditNominatedForVisibility(false);
</script>
@endsection
