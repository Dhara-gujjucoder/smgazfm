@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="common-wrap-box">
    <div class="fillter-add-row">
        <div class="fil-left-col">
            <div class="fil-exp-btns">
                <a href="javascript:void(0)" class="table-sm-btn big-btn bluebg " id="openlocationModal"><i class="ti ti-plus"></i> Add New Room</a>

                <div class="all-filter-group width-filter">
                    <label><i class="ti ti-adjustments"></i>Filter by Primary Location</label>
                    <select id="PrimaryLocationId" class="form-control select2" data-placeholder="All Primary Location">
                        <option value="all">All Primary Location </option>
                        @foreach ($primary_room as $room)
                            <option value="{{ $room->id }}">{{ $room->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="all-filter-group width-filter all-sites">
                    <label for="AllSite"><i class="ti ti-adjustments me-2"></i>Primary locations</label>
                    <input type="checkbox" name="all_site" id="AllSite" class="form-check-input">
                </div>
            </div>
        </div>
        <div class="fil-right-col">
            <div class="fil-exp-btns">
                <button type="button" class="table-sm-btn big-btn whiteborder-btn disable-hover" disabled>Total Count <span id="filtered_users_count"></span></button>
                <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i class="ti ti-file-export"></i> Export</button>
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
                        <table class="table" id="rooms">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Mine Name, ID, and Location</th>
                                    <th>Primary Location</th>
                                    <th>Capacity</th>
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
            <form id="roomForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="adminModalLabel">Add New Room</h5>
                            <span>Manage location/room for scheduled training.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="room_id" id="locationId">

                    <div class="mb-3">
                        <div class="status-radio">
                            <div class="form-check radio-div">
                                <input type="radio" name="is_primary" value="0" id="is_not_primary"
                                    class="form-check-input" checked>
                                <label for="is_not_primary" class="form-check-label">Room</label>
                            </div>
                            <div class="form-check radio-div">
                                <input type="radio" name="is_primary" value="1" id="is_primary_location"
                                    class="form-check-input">
                                <label for="is_primary_location" class="form-check-label">Site</label>
                            </div>
                            <span class="text-danger error-text status_error"></span>
                        </div>
                    </div>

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
                        <label class="form-label">Title: <span>*</span></label>
                        <input type="text" class="form-control" name="title" id="locationTitle"
                            placeholder="Enter Title">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description: <span>*</span></label>
                        <textarea class="form-control" name="description" id="locationAddress" placeholder="Enter Description"></textarea>
                    </div>
                    <div class="mb-3" id="MineLocation">
                        <label class="form-label">Mine Name, ID, and Location: <span
                                class="show_mine_location_star">*</span></label>
                        <textarea class="form-control" name="mine_location" id="mine_location"
                            placeholder="Enter Mine Name, ID, and Location"></textarea>
                    </div>
                    {{-- <div class="note-box show_star"><strong>Note: </strong>If "Mine Name, ID, and Location" is not
                        specified here, it will be automatically detected based on the selected Primary Location.</div> --}}
                    <div class="mb-3" id="RoomMaximumCapacity">
                        <label class="form-label">Capacity: <span>*</span></label>
                        <input type="number" class="form-control" name="capacity" id="locationAttendeesLimit"
                            placeholder="Enter Capacity" min="1">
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
                    <button type="button" class="bntsize table-sm-btn big-btn common-btn" data-bs-dismiss="modal">Cancel</button>
                    <button id="submitBtn" type="submit" class="bntsize table-sm-btn big-btn location_add_save redbg">Create</button>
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
    var room_table = $('#rooms').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        deferRender: true, // Prevents unnecessary DOM rendering
        processing: true,
        serverSide: true,
        responsive: true,
        // ajax: "{{ route('rooms.index') }}",
        ajax: {
            url: "{{ route('rooms.index') }}",
            type: "GET",
            data: function(d) {
                d.primary_location_id = $('#PrimaryLocationId').val();
                d.all_site = $('#AllSite').is(':checked') ? 1 : 0;
            }
        },
        columns: [{
                data: 'title',
                name: 'title',
                searchable: true
            },
            {
                data: 'description',
                name: 'description',
                searchable: true
            },
            {
                data: 'mine_location',
                name: 'mine_location',
                searchable: true
            },
            {
                data: 'primary_location_id',
                name: 'primary_location_id',
                searchable: true,
                orderable: false
            },
            {
                data: 'capacity',
                name: 'capacity',
                searchable: true
            },
            {
                data: 'status',
                name: 'status',
                searchable: false
            },
            {
                data: 'creator.name',
                name: 'creator.name',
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
        // "buttons": [{
        //     extend: 'excel',
        //     text: 'Excel',
        //     className: "btn btn-datatable",
        //     filename: 'Rooms ' + new Date().toISOString().slice(0, 10),
        //     title: 'Rooms',
        //     attr: {
        //         'title': "Excel",
        //         'data-bs-toggle': 'tooltip'
        //     },
        //     exportOptions: {
        //         columns: [0, 1, 2, 3, 4]
        //     },
        // }]
    });
    let isAutoChange = false;

    $('#PrimaryLocationId').on('change', function() {
        // $('#AllSite').prop('checked', false);

        if (!isAutoChange) {
            $('#AllSite').prop('checked', false);
        }
        room_table.ajax.reload();

    });
    $('#AllSite').on('click', function() {
        if ($(this).is(':checked')) {
            isAutoChange = true;

            $('#PrimaryLocationId').val('all').trigger('change'); // reset select2 properly

            isAutoChange = false;  //reset
        }
        room_table.ajax.reload();
    });

    $('#exportExcel').on('click', function() {
        var rowCount = room_table.rows({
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
        const params = room_table.ajax.params();
        params.length = -1;
        params.start = 0;

        $.ajax({
            url: room_table.ajax.url(),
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
                            data: 'description',
                            title: 'Description'
                        },
                        {
                            data: 'primary_location_id',
                            title: 'Primary Location'
                        },
                        {
                            data: 'capacity',
                            title: 'Capacity'
                        },
                        {
                            data: 'status',
                            title: 'Status'
                        },
                        {
                            data: 'creator.name',
                            title: 'Created By'
                        },
                    ],
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Locations/Rooms',
                        filename: 'Rooms -' + new Date().toISOString().slice(0, 10),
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
    $('#rooms').on('xhr.dt', function(e, settings, json, xhr) {
        $('#filtered_users_count').text('(' + json.filteredCount +
            ')'); // Set filtered user count in a div/span
    });

    $(document).ready(function() {
        // Open Modal

        $('#openlocationModal').click(function() {
            $('#roomForm')[0].reset(); // Reset form fields
            $('#submitBtn').text('Submit');
            $('input[name="room_id"]').val("");
            validator.resetForm();
            $('#roomForm').find('.is-invalid').removeClass('is-invalid');
            $('#locationModal').modal('show');
            $('input[name="is_primary"]').prop('disabled', false);
        });

        jQuery.validator.addMethod("positiveInteger", function(value, element) {
            return this.optional(element) || /^[1-9][0-9]*$/.test(value);
        }, "Please enter a valid positive integer (no decimals or dots).");


        let validator = $("#roomForm").validate({
            rules: {
                primary_location_id: {
                    required: function() {
                        return $('input[name="is_primary"]:checked').val() == 0;
                    }
                },
                title: {
                    required: true,
                    maxlength: 255
                },
                description: {
                    required: true,
                    maxlength: 255
                },
                mine_location: {
                    required: function() {
                        return $('input[name="is_primary"]:checked').val() == 1;
                    }
                },
                capacity: {
                    required: function() {
                        return $('input[name="is_primary"]:checked').val() == 0;
                    }
                    // required: true,
                    // positiveInteger: true
                },
            },
            messages: {
                primary_location_id: {
                    required: "Primary Location is required."
                },
                title: {
                    required: "Title is required.",
                    maxlength: "Title cannot exceed 100 characters."
                },
                description: {
                    required: "Description is required.",
                    maxlength: "Description cannot exceed 255 characters."
                },
                mine_location: {
                    required: "Mine Name, ID, and Location is required.",
                    maxlength: "Mine Name, ID, and Location cannot exceed 255 characters."
                },
                capacity: {
                    required: "Capacity is required.",
                    positiveInteger: "Please enter a valid Capacity (no decimals or dots)."
                }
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

                let room_id = $("#roomForm input[name=room_id]").val();
                let url = room_id ? "{{ route('rooms.update', ['room' => ':id']) }}".replace(':id',
                    room_id) : "{{ route('rooms.store') }}";
                let method = room_id ? "PUT" : "POST";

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
                            room_table.ajax.reload();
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
            $('#adminModalLabel').text('Add New Room');
            $('#isPrimaryLocation').show();
            $('#RoomMaximumCapacity').show();
            $('#MineLocation').hide();
        });

        $(document).on('click', '.edit-btn', function() {

            $('#roomForm')[0].reset()
            let room_id = $(this).data('id');
            $.get('{{ route('rooms.edit', ':id') }}'.replace(':id', room_id), function(room) {
                $('#adminModalLabel').text('Edit Room');
                $('#submitBtn').text('Update');
                $('input[name="is_primary"][value="' + room.is_primary + '"]').prop('checked',
                    true);
                $('input[name="is_primary"]').trigger('change');
                $('select[name="primary_location_id"]').val(room.primary_location_id).trigger(
                    'change');
                $('input[name="room_id"]').val(room.id);
                $('input[name="title"]').val(room.title);
                $('textarea[name="description"]').val(room.description);
                $('textarea[name="mine_location"]').val(room.mine_location);
                $('input[name="capacity"]').val(room.capacity);
                $('input[name="status"][value="' + room.status + '"]').prop('checked', true);


                $('input[name="is_primary"]').prop('disabled', true);


                validator.resetForm();
                $('#roomForm').find(".is-invalid").removeClass("is-invalid");
                $('#locationModal').modal('show');
            });
        });
    });

    $(document).on('click', '.deleteRoom', function(event) {
        let id = $(this).data('id');
        let $clickedBtn = $(this);

        $.ajax({
            url: "{{ route('rooms.isdeletable', ':id') }}".replace(':id', id),
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                let form = $clickedBtn.closest('.delete-form');
                let title, content, btnName, new_url, method;
                if (response.is_deletable == true) {
                    title = 'Are you sure?';
                    content = response.message;
                    btnName = 'Delete';
                } else {
                    title = 'Alert!';
                    content = response.message;
                    btnName = 'Inactive';
                    new_url = '{{ route('rooms.deactive', ':id') }}'.replace(':id', id);
                    method = 'POST';
                }
                Swal.fire({
                    title: title,
                    html: content,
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
                        if (method == 'POST') {
                            $.ajax({
                                url: new_url,
                                type: 'POST',
                                data: {
                                    _method: method,
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    room_table.ajax.reload();
                                    show_success(response.msg);
                                }
                            });
                        } else {
                            form.submit(); // Submit form if confirmed
                        }
                    }
                })
            },
            error: function(xhr) {
                show_error(response.message);
            }
        });
    });

    // $(document).on('click', '.deleteRoom', function(event) {
    //     let id = $(this).data('id');
    //     event.preventDefault();
    //     let $clickedBtn = $(this);
    //     let form = $clickedBtn.closest('.delete-form');
    //     Swal.fire({
    //         title: 'Are you sure?',
    //         text: 'You want to remove this Room? Once removed, it cannot be recovered.',
    //         icon: 'warning', // Set the icon to warning
    //         showCancelButton: true, // Display a cancel button
    //         confirmButtonText: 'Delete', // Text for the confirm button
    //         customClass: {
    //             popup: 'my-custom-popup cust-pop-mess', // Custom class for the popup
    //             title: 'my-custom-title', // Custom class for the title
    //             confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
    //             cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
    //             icon: 'my-custom-icon swal2-warning'
    //         }

    //     }).then((result) => {
    //         if (result.isConfirmed) {
    //             form.submit(); // Submit form if confirmed
    //         }
    //     })
    // });

    $('#locationAttendeesLimit').on('input', function() {
        // Remove any dots or non-digit characters
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    $(document).ready(function() {
        $('#isPrimaryLocation').show();
        $('#RoomMaximumCapacity').show();

        $('input[name="is_primary"]').change(function() {
            // alert($(this).val());
            if ($('input[name="is_primary"]:checked').val() == 1) {
                $('#isPrimaryLocation').hide();
                $('#RoomMaximumCapacity').hide();
                $('#MineLocation').show();
                $('select[name="primary_location_id"]').val(null).trigger('change');


            } else if ($('input[name="is_primary"]:checked').val() == 0) {
                $('#isPrimaryLocation').show();
                $('#RoomMaximumCapacity').show();
                $('#MineLocation').hide();
            } else {
                $('#isPrimaryLocation').show();
                $('#MineLocation').hide();
                $('#RoomMaximumCapacity').show();
            }
        });
    });


    function toggleStar() {
        if ($('input[name="is_primary"]:checked').val() == 0) {
            $('.show_star').show();
            $('.show_mine_location_star').hide();
        } else {
            $('.show_star').hide();
            $('.show_mine_location_star').show();

        }
    }

    // on page load (edit form case)
    toggleStar();

    // on change
    $('input[name="is_primary"]').on('change', function() {
        toggleStar();
    });
</script>
@endsection
