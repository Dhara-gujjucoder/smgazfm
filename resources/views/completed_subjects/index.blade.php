@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="common-wrap-box">
    <div class="row justify-content-end">
        <div class="fillter-add-row">
            <div class="fil-left-col">
                <div class="fil-exp-btns">
                    <button type="button" class="table-sm-btn big-btn bluebg" id="openModal">
                        <i class="ti ti-plus"></i> Add Checklist
                    </button>
                    <div class="all-filter-group adjust-width width-filter">
                        <label><i class="ti ti-adjustments"></i>Filter by Field Group</label>
                        <select name="field_id" id="FieldFilter" class="form-control select2"
                            data-placeholder="Select field groups">
                            <option value="all">All Field Groups</option>
                            {{-- <option value="1">Approved Training Received</option> --}}
                            <option value="2">Location A</option>
                            <option value="3">Industry B</option>
                            <option value="4">Completed Subjects</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <section class="page-content">
        <div class="row ">
            <div class="">
                <div class="">
                    <div
                        class="commontable tablesection invoice-table table-responsive oddeven-table camp-tab-dark-color">
                        <table class="table" id="completed_subject_table">
                            <thead>
                                <tr>
                                    <th hidden>id</th>
                                    <th>Field Label</th>
                                    <th>Field Group</th>
                                    <th>Status</th>
                                    <th>Prechecked</th>
                                    <th width="120">Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal -->
<div class="modal fade" id="subjectModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="subjectForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add Checklist</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                        @csrf
                        <input type="hidden" name="id">
                        <div class="mb-3">
                            <label>Field Group</label>
                            <select name="field" class="form-control">
                                {{-- <option value="">All Types</option> --}}
                                {{-- <option value="1">Approved Training Received</option> --}}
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
                                    <input type="radio" name="is_prechecked" value="1" id="is_prechecked-yes">
                                    <label for="is_prechecked-yes">Yes</label>
                                </div>
                                <div class="form-check radio-div">
                                    <input type="radio" name="is_prechecked" value="0" checked id="is_prechecked-no">
                                    <label for="is_prechecked-no">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Status</label>
                            <div class="status-radio">
                                <div class="form-check radio-div">
                                    <input type="radio" name="status" value="1" checked id="status-active">
                                    <label for="status-active">Active</label>
                                </div>
                                <div class="form-check radio-div">
                                    <input type="radio" name="status" value="0" id="status-inactive">
                                    <label for="status-inactive">Inactive</label>
                                </div>
                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="table-sm-btn big-btn common-btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="table-sm-btn big-btn redbg" id="submitBtn">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    let table = $('#completed_subject_table').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        // ajax: "{{ route('msha_checkbox_field.index') }}",

        ajax: {
            url: "{{ route('msha_checkbox_field.index') }}",
            type: "GET",
            data: function(d) {
                d.field_id = $('#FieldFilter').val();
            }
        },

        order: [
            [0, 'desc']
        ],
        columns: [{
                data: 'id',
                name: 'id',
                visible: false,
                searchable: false
            },
            {
                data: 'title',
                name: 'title'
            },
            {
                data: 'field',
                name: 'field'
            },
            {
                data: 'status',
                name: 'status'
            },
            {
                data: 'is_prechecked',
                name: 'is_prechecked'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            },
        ]
    });
    $('#FieldFilter').on('change', function() {
        table.ajax.reload();
    });
    // open modal
    $('#openModal').click(function() {
        $('#subjectForm')[0].reset();
        $('input[name=id]').val('');
        $('input[name=status][value="1"]').prop('checked', true);
        $('input[name=is_prechecked][value="0"]').prop('checked', true);
        $('#modalTitle').text('Add Checklist');
        $('#subjectModal').modal('show');
    });

    // submit form
    // $('#subjectForm').submit(function(e) {
    // e.preventDefault();

    $('#subjectForm').validate({
        rules: {
            field: {
                required: true
            },
            title: {
                required: true,
                maxlength: 255
            },
            status: {
                required: true
            }
        },
        messages: {
            field: {
                required: "Please select type"
            },
            title: {
                required: "Title is required.",
                maxlength: "Title must be less than 255 characters"
            },
            status: {
                required: "Please select status"
            }
        },

        submitHandler: function(form) {

            let id = $('input[name=id]').val();
            let url = id ?
                "{{ route('msha_checkbox_field.update', ':id') }}".replace(':id', id) :
                "{{ route('msha_checkbox_field.store') }}";

            let method = id ? "PUT" : "POST";

            $.ajax({
                url: url,
                type: "POST",
                data: $(form).serialize() + "&_method=" + method,
                success: function(res) {
                    $('#subjectModal').modal('hide');
                    table.ajax.reload();
                    show_success(res.message);
                },
                error: function(xhr) {
                    // optional: show server validation errors
                    console.log(xhr.responseJSON);
                }
            });
        }
    });

    // });

    // edit
    $(document).on('click', '.editBtn', function() {
        let id = $(this).data('id');
        $.get("{{ route('msha_checkbox_field.edit', ':id') }}".replace(':id', id), function(res) {
            $('#modalTitle').text('Edit Checklist');
            $('input[name=id]').val(res.id);
            $('select[name="field"]').val(res.field);
            $('input[name=title]').val(res.title);
            $('input[name=status][value="' + res.status + '"]')
                .prop('checked', true);
            $('input[name=is_prechecked][value="' + res.is_prechecked + '"]')
                .prop('checked', true);
            if (res.id <= 32) {
                $('input[name=status]').prop('disabled', true);
            }

            $('#subjectModal').modal('show');
        });
    });

    // delete
    /* $(document).on('click', '.deleteBtn', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            html: 'You want to remove this Checkbox Fields? Once removed, it cannot be recovered.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete it!',
            customClass: {
                popup: 'my-custom-popup cust-pop-mess delete-popup-note',
                title: 'my-custom-title',
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                icon: 'my-custom-icon swal2-warning'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('msha_checkbox_field.destroy', ':id') }}"
                        .replace(':id', id),
                    type: "POST",
                    data: {
                        _method: "DELETE",
                        _token: "{{ csrf_token() }}"
                    },
                    success: function() {
                        table.ajax.reload();
                        show_success('Checkbox Fields Deleted successfully');
                    }
                });
            }
        });
    }); */


    $(document).on('click', '.deleteMSHAcheckbox', function(event) {
        event.preventDefault();

        let id = $(this).data('id');
        let $clickedBtn = $(this);

        $.ajax({
            url: "{{ route('msha_checkbox_field.isdeletable', ':id') }}".replace(':id', id),
            type: "POST",
            data: { _token: "{{ csrf_token() }}" },
            success: function(response) {

                if (!response.is_deletable) {
                    // In use — show info then automatically deactivate on confirm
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
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: "{{ route('msha_checkbox_field.destroy', ':id') }}".replace(':id', id),
                                type: "POST",
                                data: { _token: "{{ csrf_token() }}", _method: 'DELETE' },
                                success: function(res) {
                                    table.ajax.reload();
                                    show_success(res.message);
                                },
                                error: function(xhr) {
                                    show_error(xhr.responseJSON?.message || 'Something went wrong');
                                }
                            });
                        }
                    });
                } else {
                    // Not in use — confirm delete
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
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: "{{ route('msha_checkbox_field.destroy', ':id') }}".replace(':id', id),
                                type: "POST",
                                data: { _token: "{{ csrf_token() }}", _method: 'DELETE' },
                                success: function(res) {
                                    table.ajax.reload();
                                    show_success(res.message);
                                },
                                error: function(xhr) {
                                    show_error(xhr.responseJSON?.message || 'Something went wrong');
                                }
                            });
                        }
                    });
                }
            },
            error: function(xhr) {
                show_error(xhr.responseJSON?.message || 'Something went wrong');
            }
        });
    });
</script>
@endsection
