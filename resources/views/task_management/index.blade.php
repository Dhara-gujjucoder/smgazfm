@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="common-wrap-box">
    <div class="row justify-content-end text-end">
        <div class="fillter-add-row">
            <div class="fil-left-col">
                <div class="fil-exp-btns">
                    @can('create-task')
                        <button type="button" class="table-sm-btn big-btn bluebg" id="openModal">
                            <i class="ti ti-plus"></i> {{ __('Add New Task') }}
                        </button>
                    @endcan
                    <div class="all-filter-group filter-by-category">
                        <label><i class="ti ti-adjustments"></i>Filter by Category</label>
                        <select name="taskcategoryid" id="taskCategoryId" class="form-control select2"
                            data-placeholder="Select Category">
                            <option value="all">All Category </option>
                            @foreach ($category as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            {{-- <div class="fil-right-col">
                <div class="fil-exp-btns">
                    <button type="button" class="table-sm-btn big-btn whiteborder-btn disable-hover" disabled>Total Count
                        <span id="filtered_users_count"></span></button>
                    <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i
                            class="ti ti-file-export"></i> Export</button>
                </div>
            </div> --}}
        </div>
    </div>
    <section class="page-content">
        <div class="row ">
            <div class="">
                <div class="">
                    <div class="header_add">
                        <div class="form"></div>
                    </div>
                    <div
                        class="commontable tablesection invoice-table table-responsive oddeven-table camp-tab-dark-color">
                        <table class="table" id="task_management">
                            <thead>
                                <tr>
                                    <th scope="col">{{ __('Title') }}</th>
                                    <th scope="col">{{ __('Category') }}</th>
                                    <th scope="col">{{ __('Status') }}</th>
                                    <th scope="col">{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>

<!--  Single Modal for Add & Edit -->
<div class="modal fade" id="taskModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <form id="taskForm">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="taskModalLabel">Add Task</h5>
                            <span>Manage tasks for the portal.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="task_id">
                    <div class="mb-3">
                        <div class="status-radio">
                            <div class="form-check radio-div">
                                <input type="radio" name="is_parent" value="0" id="is_not_primary"
                                    class="form-check-input" checked>
                                <label for="is_not_primary" class="form-check-label">Task</label>
                            </div>
                            <div class="form-check radio-div">
                                <input type="radio" name="is_parent" value="1" id="is_parent_location"
                                    class="form-check-input">
                                <label for="is_parent_location" class="form-check-label">Category</label>
                            </div>
                            <span class="text-danger error-text status_error"></span>
                        </div>
                    </div>

                    <div id="isPrimaryLocation">
                        <div class="mb-3 errormessageshow">
                            <label class="form-label">Select Category <span>*</span></label>
                            <select class="form-control select2" name="task_category_id" id="task_category_id"
                                data-placeholder="Select Category">
                                <option value="">Select Category</option>
                                @foreach ($category as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>


                    <div class="mb-3">
                        <label>Title: <span>*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="Enter Title">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status: <span>*</span></label>
                        <div class="status-radio">
                            <div class="form-check radio-div">
                                <input type="radio" name="status" value="1" id="status-active"
                                    class="form-check-input" checked>
                                <label for="status-active" class="form-check-label">Active</label>
                            </div>
                            <div class="form-check radio-div">
                                <input type="radio" name="status" value="0" id="status-inactive"
                                    class="form-check-input">
                                <label for="status-inactive" class="form-check-label">Inactive</label>
                            </div>
                            <span class="text-danger error-text status_error"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="bntsize table-sm-btn big-btn common-btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="bntsize table-sm-btn big-btn redbg" id="submitBtn">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@section('script')
<script>
    var task_management_table = $('#task_management').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        deferRender: true, // Prevents unnecessary DOM rendering
        processing: true,
        serverSide: true,
        // ajax: "{{ route('task_management.index') }}",
            ajax: {
            url: "{{ route('task_management.index') }}",
            type: "GET",
            data: function(d) {
                d.taskcategoryid = $('#taskCategoryId').val();
            }
        },
        columns: [{
                data: 'title',
                name: 'title',
                searchable: true
            },
            {
                data: 'task_category_id',
                name: 'task_category_id',
                searchable: true
            },
            {
                data: 'status',
                name: 'status',
                searchable: false
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            },
        ],

    });
    $('#taskCategoryId').change(function () {
    task_management_table.ajax.reload();
});

    // Bind Export Button Click for download excel data
    /* $('#exportExcel').on('click', function() {
        var rowCount = task_management_table.rows({
            filter: 'applied'
        }).data().length;

        if (rowCount === 0) {
            // alert('No data to export.');
            Swal.fire({
                title: 'Alert!',
                text: 'You cannot download the XLS file because no data is currently available.',
                icon: 'warning',
                showCancelButton: false,
                confirmButtonText: 'OK',
                customClass: {
                    popup: 'my-custom-popup cust-pop-mess',
                    title: 'my-custom-title',
                    confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                    // icon: 'my-custom-icon swal2-warning' // Optional, for custom styling
                }
            });
            return;
        }
        $("#screenLoader").show();
        const params = task_management_table.ajax.params();
        params.length = -1;
        params.start = 0;

        $.ajax({
            url: task_management_table.ajax.url(),
            data: params,
            type: 'GET',
            success: function(res) {
                const $tempTable = $('<table id="temp-export-table" style="display:none;"></table>')
                    .appendTo('body');

                const tempDT = $tempTable.DataTable({
                    data: res.data,
                    columns: [{
                            data: 'title',
                            title: 'Title'
                        },
                        {
                            data: 'status',
                            title: 'Status'
                        }
                    ],
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Task Management',
                        filename: 'Task Management -' + new Date().toISOString()
                            .slice(
                                0, 10),
                        exportOptions: {
                            columns: ':visible'
                        }
                    }],
                    paging: false,
                    searching: false,
                    ordering: false,
                    info: false,
                    destroy: true
                });

                setTimeout(() => {
                    $("#screenLoader").hide();
                    tempDT.button('.buttons-excel').trigger();

                    // Cleanup after short delay
                    setTimeout(() => {
                        tempDT.destroy();
                        $tempTable.remove();
                    }, 2000);
                }, 500);
            },
            error: function(xhr, status, error) {
                console.error('Failed to fetch data for export.', status, error);
            }
        });
    }); */

    // Set total records count for listing
    $('#task_management').on('xhr.dt', function(e, settings, json, xhr) {
        $('#filtered_task_management_count').text('(' + json.filteredCount +
            ')'); // Set filtered user count in a div/span
    });

    $(document).ready(function() {
        let validator = $("#taskForm").validate({
            rules: {

                task_category_id: {
                    required: function() {
                        return $('input[name="is_parent"]:checked').val() == 0;
                    }
                },
                title: {
                    required: true,
                    maxlength: 255
                },
            },
            messages: {
                task_category_id: {
                    required: "Category is required."
                },
                title: {
                    required: "The Title field is required",
                    maxlength: "Maximum length is 255 characters"
                },
            },

            errorPlacement: function(error, element) {
                if (element.is("select")) {
                    error.insertAfter(element.closest("div.mb-3"));

                } else {
                    error.insertAfter(element); // Show error message after input field
                }
            },
            highlight: function(element) {
                var $element = $(element);
                if ($element.is("select")) {
                    $element.closest("div.mb-3").addClass('is-invalid');
                } else {
                    $(element).addClass("is-invalid"); // Add red border
                }
            },
            unhighlight: function(element) {
                var $element = $(element);
                if ($element.is("select")) {
                    $element.closest("div.mb-3").removeClass('is-invalid');
                } else {
                    $(element).removeClass("is-invalid"); // Remove red border when valid
                }
            },
            submitHandler: function(form, event) {
                event.preventDefault();

                let task_id = $("#taskForm input[name=task_id]").val();
                let url = task_id ? "{{ route('task_management.update', ':id') }}".replace(':id',
                        task_id) :
                    "{{ route('task_management.store') }}";
                let method = task_id ? "PUT" : "POST";

                // Create FormData object
                let formData = new FormData(form);
                formData.append("_method", method);

                $('#submitBtn').text('Loading...').prop('disabled', true);
                $('#submitBtn').append(
                    '<span class="spinner-border spinner-border-sm ms-2" role="status" aria-hidden="true"></span>'
                );

                $.ajax({
                    url: url,
                    method: "POST",
                    data: formData,
                    processData: false, // Prevent jQuery from processing data
                    contentType: false, // Prevent jQuery from setting contentType
                    success: function(response) {
                        if (response.success) {
                            $('#taskModal').modal('hide');
                            task_management_table.ajax.reload();
                            show_success(response.message);
                            $('#submitBtn').text('Save').prop('disabled', false);
                            $('#submitBtn').find('.spinner-border').remove();
                            // window.location.reload();
                        }
                    },
                    error: function(response) {
                        if (response.status == 422) {
                            display_errors(response.responseJSON.errors);
                        } else {
                            show_error(response.message);
                            $('#submitBtn').text('Save').prop('disabled', false);
                            $('#submitBtn').find('.spinner-border').remove();
                        }
                    }
                });
            }

        });

        //  Open Modal for Adding a New Admin
        $('#openModal').click(function() {
            $('#taskModalLabel').text('Add Task');
            $('#submitBtn').text('Create');
            $('#taskForm')[0].reset();
            $('input[name="task_id"]').val('');
            validator.resetForm();
            $('#taskForm').find(".is-invalid").removeClass("is-invalid");
            $('#taskModal').modal('show');
            $('#isPrimaryLocation').show();
            $('input[name="is_parent"]').prop('disabled', false);

        });

        //  Open Modal for Editing an Admin
        $(document).on('click', '.edit-btn', function() {

            $('#taskForm')[0].reset()
            let task_id = $(this).data('id');
            $.get('{{ route('task_management.edit', ':id') }}'.replace(':id', task_id), function(
                task) {

                $('#taskModalLabel').text('Edit Task');
                $('#submitBtn').text('Update');
                $('input[name="task_id"]').val(task.id);
                $('input[name="title"]').val(task.title);
                $('input[name="status"][value="' + task.status + '"]').prop('checked', true);

                $('input[name="is_parent"][value="' + task.is_parent + '"]').prop('checked',
                    true);
                $('input[name="is_parent"]').trigger('change');
                $('select[name="task_category_id"]').val(task.task_category_id).trigger(
                    'change');

                $('input[name="is_parent"]').prop('disabled', true);
                validator.resetForm();

                $('#taskForm').find(".is-invalid").removeClass("is-invalid");
                $('#taskModal').modal('show');
            });
        });

    });

    $(document).on('click', '.deleteUser', function(event) {
        let id = $(this).data('id');
        event.preventDefault();
        let $clickedBtn = $(this);

        $.ajax({
            url: "{{ route('task_management.isdeletable', ':id') }}".replace(':id', id),
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                let form = $clickedBtn.closest('.delete-form'); // Get the closest form
                let title, text, btnName, new_url, method;
                if (response.is_deletable == true) {
                    title = 'Are you sure?';
                    text = response
                        .message; //'You want to remove this Admin? Once removed, it cannot be recovered.';
                    btnName = 'Delete';
                } else {
                    title = 'Alert!';
                    text = response.message;
                    btnName = 'Inactive';
                    method = 'POST';
                    new_url = '{{ url('task_management/deactive') }}/' + id;
                }

                Swal.fire({
                    title: title,
                    html: text,
                    icon: 'warning', // Set the icon to warning
                    showCancelButton: true, // Display a cancel button
                    confirmButtonText: btnName, // Text for the confirm button
                    customClass: {
                        popup: 'my-custom-popup cust-pop-mess delete-popup-note', // Custom class for the popup
                        title: 'my-custom-title', // Custom class for the title
                        confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
                        cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
                        icon: 'my-custom-icon swal2-warning'
                    }

                }).then((result) => {
                    if (result.isConfirmed) {
                        if (method === 'POST') {
                            $.ajax({
                                url: new_url,
                                type: 'POST',
                                data: {
                                    _method: method,
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    task_management_table.ajax.reload();

                                    show_success(response.msg);
                                }
                            });
                        } else {
                            form.submit(); // Submit form if confirmed
                        }
                    }
                })
                // window.location.reload();

            },
            error: function(xhr) {
                show_error(response.message);
            }
        });
    });


    $(document).ready(function() {
        $('#isPrimaryLocation').show();

        $('input[name="is_parent"]').change(function() {

            if ($('input[name="is_parent"]:checked').val() == 1) {
                $('#isPrimaryLocation').hide();
                $('select[name="task_category_id"]').val(null).trigger('change');


            } else if ($('input[name="is_parent"]:checked').val() == 0) {
                $('#isPrimaryLocation').show();
            } else {
                $('#isPrimaryLocation').show();
            }
        });
    });
</script>
@endsection
