@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection
<div class="common-wrap-box">
    <div class="fillter-add-row">
        <div class="fil-left-col">
            <div class="fil-exp-btns">
                <a href="javascript:void(0)" class="table-sm-btn big-btn bluebg " id="openlocationModal">
                    <i class="ti ti-plus"></i> Add Department
                </a>

                <div class="all-filter-group width-filter">
                    <label><i class="ti ti-adjustments"></i>Filter by Primary Location</label>
                    <select id="PrimaryLocationId" class="form-control select2" data-placeholder="All Primary Location">
                        <option value="all">All Primary Location </option>
                        @foreach ($primary_room as $room)
                            <option value="{{ $room->id }}">{{ $room->title }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="fil-right-col">
            <div class="fil-exp-btns">
                <button type="button" class="table-sm-btn big-btn whiteborder-btn disable-hover" disabled>Total Count <span
                        id="filtered_users_count"></span></button>
                <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i
                        class="ti ti-file-export"></i> Export</button>
            </div>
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
                        <table class="table" id="departmentTable">
                            <thead>
                                <tr>
                                    <th>Department</th>
                                    <th>Primary Location</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Created By</th>
                                    <th>Action</th>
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

<!-- Add Loaction Modal -->
<div class="modal fade" id="locationModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <form id="departmentForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="departmentModalLabel">Add New Department</h5>
                            <span>Manage department for scheduled training.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="department_id" id="locationId">

                    <div id="isPrimaryLocation">
                        <div class="mb-3 errormessageshow">
                            <label class="form-label">Select Primary Location <span>*</span></label>
                            <select class="form-control select2" name="primary_location_id" id="primary_location_id"
                                data-placeholder="Select Primary Location">
                                <option value="">Select Primary Location</option>
                                @foreach ($primary_room as $room)
                                    <option value="{{ $room->id }}">{{ $room->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Department <span>*</span></label>
                        <input type="text" class="form-control" name="title" id="locationTitle"
                            placeholder="Enter Department">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description: </label>
                        <textarea class="form-control" name="description" id="locationAddress" placeholder="Enter Description"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status:</label>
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
                    <button type="button" class="bntsize table-sm-btn big-btn blackbg"
                        data-bs-dismiss="modal">Cancel</button>
                    <button id="submitBtn" type="submit"
                        class="bntsize table-sm-btn big-btn location_add_save redbg">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>


@endsection
@section('script')
<script>
    $('.select2').select2({
        // placeholder: 'Select Primary Location'
    })
    var department_table = $('#departmentTable').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        deferRender: true, // Prevents unnecessary DOM rendering
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: {
            url: "{{ route('department.index') }}",
            type: "GET",
            data: function(d) {
                d.primary_location_id = $('#PrimaryLocationId').val();
            }
        },
        columns: [{
                data: 'title',
                name: 'title',
                searchable: true
            },{
                data: 'primary_location_id',
                name: 'primary_location_id',
                searchable: true,
                orderable: false
            },
            {
                data: 'description',
                name: 'description',
                searchable: true
            },
            {
                data: 'status',
                name: 'status',
                searchable: false
            },
            {
                data: 'created_by',
                name: 'created_by',
                searchable: true
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            },
        ],
        "order": [],
    });

    $('#PrimaryLocationId').on('change', function() {
        department_table.ajax.reload();

    });

    $('#exportExcel').on('click', function() {
        var rowCount = department_table.rows({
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
        const params = department_table.ajax.params();
        params.length = -1;
        params.start = 0;

        $.ajax({
            url: department_table.ajax.url(),
            data: params,
            type: 'GET',
            success: function(res) {
                const $tempTable = $('<table id="temp-export-table" style="display:none;"></table>')
                    .appendTo('body');

                const tempDT = $tempTable.DataTable({
                    data: res.data,
                    columns: [{
                            data: 'title',
                            title: 'Department'
                        }, {
                            data: 'primary_location_id',
                            title: 'Primary Location'
                        },
                        {
                            data: 'description',
                            title: 'Description'
                        },
                        {
                            data: 'status',
                            title: 'Status'
                        },
                        {
                            data: 'created_by',
                            title: 'Created By'
                        },
                    ],
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Department',
                        filename: 'Department -' + new Date().toISOString().slice(0,
                            10),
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
    });

    // Set total records count for listing
    $('#departmentTable').on('xhr.dt', function(e, settings, json, xhr) {
        $('#filtered_users_count').text('(' + json.filteredCount +
            ')'); // Set filtered user count in a div/span
    });

    $(document).ready(function() {
        // Open Modal

        $('#openlocationModal').click(function() {
            $('#departmentForm')[0].reset(); // Reset form fields
            $('#submitBtn').text('Submit');
            $('input[name="department_id"]').val("");
            validator.resetForm();
            $('#departmentForm').find('.is-invalid').removeClass('is-invalid');
            $('#locationModal').modal('show');
            $('input[name="is_primary"]').prop('disabled', false);
        });

        jQuery.validator.addMethod("positiveInteger", function(value, element) {
            return this.optional(element) || /^[1-9][0-9]*$/.test(value);
        }, "Please enter a valid positive integer (no decimals or dots).");


        let validator = $("#departmentForm").validate({
            rules: {
                primary_location_id: {
                    required: true,
                },
                title: {
                    required: true,
                    maxlength: 255
                },
                description: {
                    // required: true,
                    maxlength: 255
                },
            },
            messages: {
                primary_location_id: {
                    required: "Primary Location is required."
                },
                title: {
                    required: "Department is required.",
                    maxlength: "Department cannot exceed 255 characters."
                },
                description: {
                    // required: "Description is required.",
                    maxlength: "Description cannot exceed 255 characters."
                },
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element);
            },
            highlight: function(element) {
                $(element).addClass("is-invalid");
            },
            unhighlight: function(element) {
                $(element).removeClass("is-invalid");
            },
            submitHandler: function(form, event) {
                event.preventDefault();

                let department_id = $("#departmentForm input[name=department_id]").val();
                let url = department_id ?
                    "{{ route('department.update', ['department' => ':id']) }}"
                    .replace(':id',
                        department_id) : "{{ route('department.store') }}";
                let method = department_id ? "PUT" : "POST";

                // Create FormData object
                let formData = new FormData(form);
                formData.append("_method", method);

                $.ajax({
                    url: url,
                    method: "POST",
                    data: formData,
                    processData: false, // Prevent jQuery from processing data
                    contentType: false, // Prevent jQuery from setting contentType
                    success: function(response) {
                        if (response.success) {
                            $('#locationModal').modal('hide');
                            department_table.ajax.reload();
                            show_success(response.message);
                        }
                    },
                    error: function(response) {
                        if (response.status == 422) {
                            display_errors(response.responseJSON.errors);
                        } else {
                            show_error(response.message);
                        }
                    }
                });
            }
        });

        $(document).on('click', '#openlocationModal', function() {
            $('#departmentModalLabel').text('Add New Department');
            $('#isPrimaryLocation').show();
        });

        $(document).on('click', '.edit-btn', function() {

            $('#departmentForm')[0].reset()
            let department_id = $(this).data('id');
            $.get('{{ route('department.edit', ':id') }}'.replace(':id', department_id), function(
                room) {
                $('#departmentModalLabel').text('Edit Department');
                $('#submitBtn').text('Update');
                $('input[name="is_primary"][value="' + room.is_primary + '"]').prop('checked',
                    true);
                $('input[name="is_primary"]').trigger('change');
                $('select[name="primary_location_id"]').val(room.primary_location_id).trigger(
                    'change');
                $('input[name="department_id"]').val(room.id);
                $('input[name="title"]').val(room.title);
                $('textarea[name="description"]').val(room.description);
                $('input[name="status"][value="' + room.status + '"]').prop('checked', true);

                // $('input[name="is_primary"]').prop('disabled', true);

                validator.resetForm();
                $('#departmentForm').find(".is-invalid").removeClass("is-invalid");
                $('#locationModal').modal('show');
            });
        });
    });

    $(document).on('click', '.deleteDepartment', function(event) {
        let id = $(this).data('id');
        let $clickedBtn = $(this);

        $.ajax({
            url: "{{ route('department.isdeletable', ':id') }}".replace(':id', id),
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                let title = response.is_deletable ? 'Are you sure?' : 'Alert!';
                let btnName = response.is_deletable ? 'Delete' : 'Inactive';
                let actionUrl = response.is_deletable ?
                    "{{ route('department.destroy', ':id') }}".replace(':id', id) :
                    "{{ route('department.deactive', ':id') }}".replace(':id', id);

                Swal.fire({
                    title: title,
                    html: response.message,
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
                        $.ajax({
                            url: actionUrl,
                            type: 'POST',
                            data: {
                                _method: response.is_deletable ? "DELETE" : "POST",
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(response) {
                                department_table.ajax.reload();
                                show_success(response.message);
                            },
                            error: function(xhr) {
                                show_error(response.message);
                            }
                        });

                    }
                })
            },
            error: function(xhr) {
                show_error(response.message);
            }
        });
    });

    $('#locationAttendeesLimit').on('input', function() {
        // Remove any dots or non-digit characters
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // $(document).ready(function() {
    //     $('#isPrimaryLocation').show();

    //     $('input[name="is_primary"]').change(function() {
    //         // alert($(this).val());
    //         if ($('input[name="is_primary"]:checked').val() == 1) {
    //             $('#isPrimaryLocation').hide();
    //             $('select[name="primary_location_id"]').val(null).trigger('change');


    //         } else if ($('input[name="is_primary"]:checked').val() == 0) {
    //             $('#isPrimaryLocation').show();
    //         } else {
    //             $('#isPrimaryLocation').show();
    //         }
    //     });
    // });


    // function toggleStar() {
    //     if ($('input[name="is_primary"]:checked').val() == 0) {
    //         $('.show_star').show();
    //         $('.show_mine_location_star').hide();
    //     } else {
    //         $('.show_star').hide();
    //         $('.show_mine_location_star').show();

    //     }
    // }

    // on page load (edit form case)
    // toggleStar();

    // // on change
    // $('input[name="is_primary"]').on('change', function() {
    //     toggleStar();
    // });
</script>
@endsection
