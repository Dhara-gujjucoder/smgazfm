@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="common-wrap-box">
    <div class="fillter-add-row">
        <div class="fil-left-col">
            <div class="fil-exp-btns">
                <a href="javascript:void(0)" class="table-sm-btn big-btn bluebg " id="openlocationModal"><i class="ti ti-plus"></i> Add New Site</a>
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
                                    {{-- <th>Mine Name, ID, and Location</th> --}}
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

<!-- Add Site Modal -->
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
                            <h5 class="modal-title" id="adminModalLabel">Add New Site</h5>
                            <span>Manage sites used across the portal.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="room_id" id="locationId">
                    <input type="hidden" name="is_primary" value="1">

                    <div class="mb-3">
                        <label class="form-label">Title: <span>*</span></label>
                        <input type="text" class="form-control" name="title" id="locationTitle"
                            placeholder="Enter Title">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description: <span>*</span></label>
                        <textarea class="form-control" name="description" id="locationAddress" placeholder="Enter Description"></textarea>
                    </div>
                    {{-- <div class="mb-3" id="MineLocation">
                        <label class="form-label">Mine Name, ID, and Location: <span>*</span></label>
                        <textarea class="form-control" name="mine_location" id="mine_location"
                            placeholder="Enter Mine Name, ID, and Location"></textarea>
                    </div> --}}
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
    var room_table = $('#rooms').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        "dom": 'frtip',
        deferRender: true,
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: {
            url: "{{ route('rooms.index') }}",
            type: "GET"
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
            // {
            //     data: 'mine_location',
            //     name: 'mine_location',
            //     searchable: true
            // },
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
    });

    $('#exportExcel').on('click', function() {
        var rowCount = room_table.rows({
            filter: 'applied'
        }).data().length;

        if (rowCount === 0) {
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
                        // {
                        //     data: 'mine_location',
                        //     title: 'Mine Name, ID, and Location'
                        // },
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
                        title: 'Sites',
                        filename: 'Sites -' + new Date().toISOString().slice(0, 10),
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

    $('#rooms').on('xhr.dt', function(e, settings, json, xhr) {
        $('#filtered_users_count').text('(' + json.filteredCount + ')');
    });

    $(document).ready(function() {
        $('#openlocationModal').click(function() {
            $('#roomForm')[0].reset();
            $('#submitBtn').text('Create');
            $('input[name="room_id"]').val("");
            validator.resetForm();
            $('#roomForm').find('.is-invalid').removeClass('is-invalid');
            $('#adminModalLabel').text('Add New Site');
            $('#locationModal').modal('show');
        });

        let validator = $("#roomForm").validate({
            rules: {
                title: {
                    required: true,
                    maxlength: 255
                },
                description: {
                    required: true,
                    maxlength: 255
                },
                // mine_location: {
                //     required: true
                // },
            },
            messages: {
                title: {
                    required: "Title is required.",
                    maxlength: "Title cannot exceed 100 characters."
                },
                description: {
                    required: "Description is required.",
                    maxlength: "Description cannot exceed 255 characters."
                },
                // mine_location: {
                //     required: "Mine Name, ID, and Location is required.",
                //     maxlength: "Mine Name, ID, and Location cannot exceed 255 characters."
                // },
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

                let formData = new FormData(form);
                formData.append("_method", method);

                $.ajax({
                    url: url,
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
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

        $(document).on('click', '.edit-btn', function() {

            $('#roomForm')[0].reset()
            let room_id = $(this).data('id');
            $.get('{{ route('rooms.edit', ':id') }}'.replace(':id', room_id), function(room) {
                $('#adminModalLabel').text('Edit Site');
                $('#submitBtn').text('Update');
                $('input[name="room_id"]').val(room.id);
                $('input[name="title"]').val(room.title);
                $('textarea[name="description"]').val(room.description);
                // $('textarea[name="mine_location"]').val(room.mine_location);
                $('input[name="status"][value="' + room.status + '"]').prop('checked', true);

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
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: btnName,
                    customClass: {
                        popup: 'my-custom-popup cust-pop-mess delete-popup-note',
                        title: 'my-custom-title',
                        confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                        cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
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
                            form.submit();
                        }
                    }
                })
            },
            error: function(xhr) {
                show_error(response.message);
            }
        });
    });
</script>
@endsection
