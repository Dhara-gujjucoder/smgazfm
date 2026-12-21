@extends('layouts.main')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/monthselect_flatpickr.css') }}">
@section('title')
    {{ $page_title }}
@endsection

<div class="common-wrap-box">
    <div class="fillter-add-row">
        <div class="fil-left-col">
            <div class="fil-exp-btns">
                <a href="javascript:void(0)" class="table-sm-btn big-btn bluebg " id="openTypeModal">
                    <i class="ti ti-plus"></i> Add New Type
                </a>
            </div>
        </div>
        <div class="fil-right-col">
            <div class="fil-exp-btns">
                {{-- <button type="button" class="table-sm-btn big-btn whiteborder-btn disable-hover" disabled>Total Count <span --}}
                {{-- id="filtered_users_count"></span></button> --}}
                {{-- <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i
                        class="ti ti-file-export"></i> Export</button> --}}
            </div>
        </div>
    </div>

    <section class="page-content">
        <div class="row ">
            <div class="">
                <div class="">
                    <div
                        class="commontable tablesection invoice-table table-responsive oddeven-table camp-tab-dark-color">
                        <table class="table" id="training_type">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Color</th>
                                    <th>Used Templates</th>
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

<div class="modal fade" id="typeModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <form class="m-0" id="typeForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="adminModalLabel">Add New Type</h5>
                            <span>Manage training type class schedule.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="type_id" id="locationId">

                    <!-- Title -->
                    <div class="mb-3">
                        <label class="form-label">Title <span>*</span></label>
                        <input type="text" class="form-control" name="title" id="locationTitle"
                            placeholder="Enter title">
                    </div>
                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label">Description <span>*</span></label>
                        <textarea class="form-control" name="description" id="locationDescription" placeholder="Enter description"></textarea>
                    </div>
                    <!-- Color -->
                    <div class="mb-3">
                        <label class="form-label">Color <span>*</span></label>
                        <input type="color" class="form-control form-control-color" name="color" id="locationColor">
                    </div>
                    <!-- Icon -->
                    <div class="col-sm-12">
                        <div class="mb-3 cov-photo">
                            <label>Icon: </label>
                            <div class="up-pit-rel">
                                <div class="browser-file-bor form-input-icon browserbox bor-photobg">
                                    <div class="uploadpitcicon"><i class="ti ti-photo"></i></div>
                                    <div class="uploadOuter">
                                        <div class="photo-text-cover">
                                            Icon
                                        </div>
                                        <span class="dragBox">
                                            <input type="file" accept="image/*" name="icon" id="PFUploadPhoto" />
                                        </span>
                                        <input type="hidden" id="remove_icon" name="remove_icon" value="0">
                                    </div>
                                </div>
                                <div class="photo-max-widht">
                                    <div class="photoposi">
                                        <div id="uploadzip-conv-browser" class="file-img-prev"><img src=""
                                                alt=""></div>
                                        <div class="closephoto"><a href="javascript:void(0);"><i
                                                    class="ti ti-x"></i></a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="note-box mt-2">
                                <strong>Note: </strong>Icon must be exactly 35 × 35 px.
                            </div>
                        </div>
                    </div>
                    <!-- Status -->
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
                    <button id="submitBtn" type="submit" class="bntsize table-sm-btn big-btn location_add_save bluebg">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@section('script')
<script src="{{ asset('js/flatpickr.min.js') }}"></script>
<script src="{{ asset('js/monthpicker_flatpickr.min.js') }}"></script>
@section('script')
    <script>
        var training_type_table = $('#training_type').DataTable({
            // "pageLength": '{{ Config::get('custom.pagination_limit') }}',
            "dom": 'frtip', // Removed 'l' to hide "Show entries"
            deferRender: true, // Prevents unnecessary DOM rendering
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: "{{ route('training_type.index') }}",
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
                    data: 'color',
                    name: 'color',
                    searchable: false
                },
                {
                    data: 'templates_count',
                    name: 'templates_count',
                    searchable: false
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
            "order": [],
        });

        $('#exportExcel').on('click', function() {
            var rowCount = training_type_table.rows({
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
            const params = training_type_table.ajax.params();
            params.length = -1;
            params.start = 0;

            $.ajax({
                url: training_type_table.ajax.url(),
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
                            title: 'Rooms',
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
            $('#openTypeModal').click(function() {
                $('#typeForm')[0].reset(); // Reset form fields
                $('#submitBtn').text('Submit');
                $('#adminModalLabel').text('Add New Type');
                $('input[name="type_id"]').val("");
                validator.resetForm();
                $('#typeForm').find('.is-invalid').removeClass('is-invalid');
                $('#typeModal').modal('show');
                resetPreview();
            });

            let maxSizes = {
                file: {{ config('custom.max_scorm_file_size') * 1024 * 1024 }},
                profile_photo: {{ config('custom.max_image_size') * 1024 * 1024 }},
                profile_type: @json(config('custom.image_types'))
            };

            $.validator.addMethod("filesize", function(value, el, max) {
                return !el.files.length || el.files[0].size <= max;
            }, function(params, el) {

                let fieldLabel = toCamelCase(el.name);
                return "Upload  " + fieldLabel.trim() + " with a maximum size of " + Math.round(
                    params / (1024 * 1024)) + " MB.";
            });

            $.validator.addMethod("fileType", function(value, el, types) {
                if (!el.files.length) return true; // No file selected
                let ext = el.files[0].name.split('.').pop().toLowerCase();
                return types.includes(ext);
            }, function(types, el) {
                let fieldLabel = toCamelCase(el.name);
                return "Please upload " + fieldLabel.trim() + " in " + types.join(", ")
                    .toUpperCase() + " format only.";
            });


            let validator = $("#typeForm").validate({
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
                    color: {
                        required: true,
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
                    color: {
                        required: "Color is required.",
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

                    let type_id = $('input[name="type_id"]').val();
                    let url = type_id ?
                        "{{ route('training_type.update', ':id') }}".replace(':id', type_id) :
                        "{{ route('training_type.store') }}";

                    let formData = new FormData(form);
                    if (type_id) formData.append('_method', 'PUT');

                    $.ajax({
                        url: url,
                        method: "POST",
                        data: formData,
                        processData: false, // Prevent jQuery from processing data
                        contentType: false, // Prevent jQuery from setting contentType
                        success: function(response) {
                            if (response.success) {
                                $('#typeModal').modal('hide');
                                training_type_table.ajax.reload();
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

            // $(document).on('click', '#openlocationModal', function() {
            //     $('#adminModalLabel').text('Add New Type');
            //     $('#isPrimaryLocation').show();
            // });





            $(document).on('click', '.edit-btn', function() {
                let id = $(this).data('id');

                $.get("{{ route('training_type.edit', ':id') }}".replace(':id', id), function(type) {
                    $('#adminModalLabel').text('Edit Training Type');
                    $('#submitBtn').text('Update');

                    $('input[name="type_id"]').val(type.id);
                    $('input[name="title"]').val(type.title);
                    $('textarea[name="description"]').val(type.description);
                    $('input[name="color"]').val(type.color);
                    $('input[name="status"][value="' + type.status + '"]').prop('checked', true);

                    $('#PFUploadPhoto').val('');
                    if (type.icon) {
                        profileImagePath = "{{ asset('storage') }}/" + type.icon;
                        $('.closephoto').show();
                    } else {
                        profileImagePath = '';
                        $('.closephoto').show();
                    }
                    $('#uploadzip-conv-browser img').attr('src', profileImagePath);
                    $('.file-img-prev img').css('display', 'block');
                    if (type.is_certificate) {
                        $('#is_certificate').prop(
                            'checked', true);
                        $('#msha_certificate').prop(
                            'checked', type.msha_certificate)
                    }

                    validator.resetForm();
                    $('#typeModal').modal('show');
                });
            });
        });

        $(document).on('click', '.deleteRoom', function(event) {
            let id = $(this).data('id');
            let $clickedBtn = $(this);

            $.ajax({
                url: "{{ route('training_type.isdeletable', ':id') }}".replace(':id', id),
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
                        new_url = '{{ route('training_type.deactive', ':id') }}'.replace(':id', id);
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
                                        training_type_table.ajax.reload();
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


        /* Photo upload & remove */
        $(".bor-photobg").click(function() {
            if ($("#uploadzip-conv-browser img").length === 0) {
                $("#UploadFileZip").click(); // Trigger file input if no image is present
            } else {
                $(".photoposi").fadeIn(500); // Show div if image exists
            }
        });

        $("#PFUploadPhoto").change(function() {
            if ($("#typeForm").validate().element(this)) {
                showPreview(this);
                $("#remove_icon").val(0);
            } else resetPreview();

        });

        function showPreview(input) {
            let reader = new FileReader();
            reader.onload = e => $("#uploadzip-conv-browser img").attr("src", e.target.result).show();
            reader.readAsDataURL(input.files[0]);
            $(".closephoto").show();
        }

        function resetPreview() {
            $("#uploadzip-conv-browser img").attr("src", "").hide();
            $("#PFUploadPhoto").val('');
            $(".closephoto").hide();
            $('#colorPreview').css('background-color', $("#colorPicker").val());
            // $("#PFUploadPhoto").rules("add", "required");
            $("#remove_icon").val(1);
        }


        $(".closephoto a").click(function() {
            let schedule_templete_id = $('input[name="schedule_templete_id"]').val();
            // if (schedule_templete_id == "") {
            resetPreview();
        });

    </script>
@endsection
