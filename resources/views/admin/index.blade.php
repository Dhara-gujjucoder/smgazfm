@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="common-wrap-box">
    <!-- <div class="row justify-content-end text-end"> -->
        <div class="fillter-add-row">
            <div class="fil-left-col">
                <div class="fil-exp-btns">
                    @can('create-user')
                        <button type="button" class="table-sm-btn big-btn bluebg" id="openModal">
                            <i class="ti ti-plus"></i> {{ __('Add New Admin') }}
                        </button>
                    @endcan
                    <div class="all-filter-group">
                        <label><i class="ti ti-adjustments"></i> Filter by Group</label>
                        <select name="filter_group[]" id="filter_group" class="form-control select2"
                            onchange="applyFilters()" data-placeholder="Select Groups">
                            <option value="0">All groups</option>
                            @foreach ($groups as $group)
                                <option value="{{ $group->id }}">{{ $group->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="all-filter-group">
                        <label><i class="ti ti-adjustments"></i> Filter by Site</label>
                        <select name="filter_site[]" id="filter_site" class="form-control select2" onchange="applyFilters()"
                            data-placeholder="Select Site">
                            <option value="all">All Sites</option>
                            @foreach ($sites as $site)
                                <option value="{{ $site->id }}">{{ $site->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="all-filter-group">
                        <label><i class="ti ti-adjustments"></i> Filter by Department</label>
                        <select name="filter_room[]" id="filter_room" class="form-control select2" onchange="applyFilters()"
                            data-placeholder="Select Department">
                            <option value="all">All Department</option>
                            @foreach ($rooms as $room)
                                <option value="{{ $room->id }}">{{ $room->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="fil-right-col">
                <div class="fil-exp-btns">
                    <button type="button" class="table-sm-btn big-btn whiteborder-btn disable-hover" disabled>Total Count
                        <span id="filtered_users_count"></span></button>
                    <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i
                            class="ti ti-file-export"></i> Export</button>
                </div>
            </div>
        </div>
    <!-- </div> -->
    <section class="page-content">
        <div class="row ">
            <div class="">
                <div class="">
                    <div class="header_add">

                        <div class="form"></div>
                    </div>
                    <div
                        class="commontable tablesection invoice-table table-responsive oddeven-table camp-tab-dark-color">
                        <table class="table" id="users">
                            <thead>
                                <tr>
                                    <th scope="col">{{ __('Name') }}</th>
                                    <th scope="col">{{ __('Email') }}</th>
                                    <th scope="col">{{ __('Roles') }}</th>
                                    <th scope="col">{{ __('Groups') }}</th>
                                    <th scope="col">{{ __('Last Activity') }}</th>
                                    <th scope="col" class="d-none">{{ __('Phone') }}</th>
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
<!-- leader-det-popup -->
<div class="modal fade addlearner-popup" id="adminModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <form id="adminForm">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="adminModalLabel">Add Admin</h5>
                            <span>Manage admins for the portal.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <!-- profile-form-box  -->
                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="user_id">
                    <div class="mb-3">
                        <label>Payroll ID: </label>
                        <input type="text" name="payroll_id" id="payroll_id" class="form-control"
                            placeholder="Enter Payroll ID">
                        <span class="text-danger error-text payroll_id_error"></span>
                    </div>
                    <div class="mb-3">
                        <label>First Name: <span>*</span></label>
                        <input type="text" name="first_name" class="form-control" placeholder="Enter First name">
                    </div>

                    <div class="mb-3">
                        <label>Last Name: <span>*</span></label>
                        <input type="text" name="last_name" class="form-control" placeholder="Enter Last name">
                    </div>
                    <div class="mb-3">
                        <label>Email: <span>*</span></label>
                        <input type="email" name="email" class="form-control" placeholder="Enter Email">
                    </div>

                    <div class="mb-3">
                        <label>Role: <span>*</span></label>
                        <select name="role" id="roles" class="form-select">
                            <option value="">Select Role</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->name }}">{{ $role->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div id="groupsDiv">
                        <div class="mb-3">
                            <label for="groups">Groups <span>*</span></label>
                            <select id="groups" name="groups[]" class="form-control select2" multiple
                                data-placeholder="Select Groups">
                                @foreach ($groups as $group)
                                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Site: <span>*</span></label>
                        <button type="button" id="clearSiteBtn" class="btn btn-secondary btn-sm">Clear</button>
                        <select class="form-control select2" name="primary_location_id[]" id="primaryLocationId"
                            data-placeholder="Select Site" multiple>
                            @foreach ($sites as $site)
                                <option value="{{ $site->id }}">{{ $site->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Department: <span>*</span></label>
                        <button type="button" id="clearDepartmentBtn" class="btn btn-secondary btn-sm">Clear</button>
                        <select class="form-control select2" name="dept_id[]" id="deptId"
                            data-placeholder="Select Department" multiple>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Phone:</label>
                        <input type="text" name="phone" class="form-control" placeholder="Enter Phone">
                    </div>

                    <div class="mb-3">
                        <label>Password: <span class="password-asterisk">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Enter Password"
                            autocomplete="off">
                    </div>

                    <div class="mb-3">
                        <label>Confirm Password: <span class="re-password-asterisk">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control"
                            placeholder="Re-enter Password" autocomplete="off">
                    </div>
                    <!-- <div class="mb-3 userprofileuploadphoto form-input-icon browserbox mb-3">
                        <div id="Profileupload-Photo" class="file-img-prev"><img src="{{ asset('images/avatar.png') }}" alt=""></div>
                        <div class="uploadOuter">
                        <div class="photo-text-cover">Profile Photo</div>
                        <span class="dragBox">
                        <input type="file" name="profile_photo" onChange="upzip_conv(event)" ondragover="support_drag()" ondrop="support_drop()" id="PFUploadPhoto" />
                        </span>
                        </div>
                    </div> -->
                    <div class="col-sm-12">
                        <div class="mb-3 cov-photo">
                            <label>Profile photo:</label>
                            <div class="up-pit-rel">
                                <div class="browser-file-bor form-input-icon browserbox bor-photobg">
                                    <div class="uploadpitcicon"><i class="ti ti-photo"></i></div>
                                    <div class="uploadOuter">
                                        <div class="photo-text-cover">Profile Photo</div>
                                        <span class="dragBox">
                                            <input type="file" accept="image/*" name="profile_photo"
                                                onChange="upzip_conv(event)" ondragover="support_drag()"
                                                ondrop="support_drop()" id="PFUploadPhoto" />
                                        </span>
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
                        </div>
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
                    {{-- <button type="submit" class="btn btn-primary" id="submitBtn">Create</button> --}}
                </div>
                <div class="modal-footer">
                    <button type="button" class="bntsize table-sm-btn big-btn blackbg" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="bntsize table-sm-btn big-btn redbg" id="submitBtn">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@section('script')
<script>
    var users_table = $('#users').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        deferRender: true, // Prevents unnecessary DOM rendering
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('users.index') }}",
            data: function(d) {
                d.group_ids = $('select[name="filter_group[]"]').val();
                d.filter_site = $('select[name="filter_site[]"]').val();
                d.filter_room = $('select[name="filter_room[]"]').val();
            }
        },
        columns: [{
                data: 'name',
                name: 'name',
                searchable: true
            },
            {
                data: 'email',
                name: 'email',
                searchable: true
            },
            {
                data: 'roles',
                name: 'roles',
                searchable: true
            },
            {
                data: 'groups',
                name: 'groups',
                searchable: true
            },
            {
                data: 'updated_at',
                name: 'updated_at',
                searchable: true
            },
            {
                data: 'phone',
                name: 'phone',
                searchable: false,
                visible: false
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
        // "buttons": [{
        //     extend: 'excel',
        //     text: 'Excel',
        //     className: "btn btn-datatable",
        //     filename: 'Users ' + new Date().toISOString().slice(0, 10),
        //     title: 'Admin Users',
        //     attr: {
        //         'title': "Excel",
        //         'data-bs-toggle': 'tooltip'
        //     },
        //     exportOptions: {
        //         columns: [0, 1, 2, 4]
        //     },
        // }]
    });

    // Bind Export Button Click for download excel data
    $('#exportExcel').on('click', function() {
        var rowCount = users_table.rows({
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
        const params = users_table.ajax.params();
        params.length = -1;
        params.start = 0;

        $.ajax({
            url: users_table.ajax.url(),
            data: params,
            type: 'GET',
            success: function(res) {
                const $tempTable = $('<table id="temp-export-table" style="display:none;"></table>')
                    .appendTo('body');

                const tempDT = $tempTable.DataTable({
                    data: res.data,
                    columns: [{
                            data: 'name',
                            title: 'Name'
                        },
                        {
                            data: 'email',
                            title: 'Email'
                        },
                        {
                            data: 'roles',
                            title: 'Roles',
                        },
                        {
                            data: 'groups_export',
                            title: 'Groups',
                        },
                        {
                            data: 'updated_at',
                            title: 'Last Activity'
                        },
                        {
                            data: 'status',
                            title: 'Status'
                        }
                    ],
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Admin Users',
                        filename: 'Admin Users -' + new Date().toISOString().slice(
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

    });

    // Set total records count for listing
    $('#users').on('xhr.dt', function(e, settings, json, xhr) {
        $('#filtered_users_count').text('(' + json.filteredCount +
            ')'); // Set filtered user count in a div/span
    });

    $(document).on('click', '.view-all-roles', function() {
        let roles = $(this).data('roles');

        Swal.fire({
            // title: 'All Roles',
            title: `<div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo"><img src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}">
                    </div>
                    <div class="modal-main-title">
                        <h5 class="modal-title">All Roles</h5>
                        <span>Selected Roles for User.</span>
                    </div>
                </div>
            </div>`,
            html: roles
                .split(', ')
                .map(role => `<p>${role}</p>`)
                .join(''),
            showCloseButton: true,
            showConfirmButton: false,
            customClass: {
                popup: 'my-custom-popup cust-pop-mess data-table-view-more',
                title: 'my-custom-title'
            }
        });
    });

    $(document).on('click', '.view-all-groups', function() {
        let groups = $(this).data('groups');

        Swal.fire({
            title: `<div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo"><img src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}">
                    </div>
                    <div class="modal-main-title">
                        <h5 class="modal-title">All Groups</h5>
                        <span>Selected Groups for User.</span>
                    </div>
                </div>
            </div>`,
            html: groups
                .split(', ')
                .map(group => `<p>${group}</p>`)
                .join(''),
            showCloseButton: true,
            showConfirmButton: false,
            customClass: {
                popup: 'my-custom-popup cust-pop-mess data-table-view-more',
                title: 'my-custom-title'
            },
            width: 420
        });
    });




    $(document).ready(function() {

        let maxSizes = {
            file: {{ config('custom.max_scorm_file_size') * 1024 * 1024 }},
            profile_photo: {{ config('custom.max_image_size') * 1024 * 1024 }},
            profile_type: @json(config('custom.image_types'))
        };

        $.validator.addMethod("strictEmail", function(value, element) {
            return this.optional(element) || /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(
                value);
        }, "Please enter a valid Email");

        $.validator.addMethod("passwordStrength", function(value, element) {
                if (value === "") {
                    return true;
                }

                if (value.length < 8 || value.length > 16 || !/[A-Z]/.test(value) || !/\d/.test(value) || !
                    /[^A-Za-z\d@]/.test(value) || /@/.test(value)) {
                    return false;
                }

                return true;
            },
            "Password must be 8-16 characters long, have at least one uppercase letter, one number, one special character, and must not contain '@'."
        );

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

        let validator = $("#adminForm").validate({
            rules: {
                payroll_id: {
                    minlength: 6,
                    remote: {
                        url: "{{ route('check-payroll_id') }}", // Update this with your route to check email existence
                        type: "POST",
                        data: {
                            payroll_id: function() {
                                return $("#adminForm input[name=payroll_id]").val();
                            },
                            learner_id: function() {
                                return $("#adminForm input[name=user_id]")
                                    .val(); // Pass learner ID
                            },
                            _token: "{{ csrf_token() }}" // Include CSRF token for security
                        }
                    },
                    maxlength: 255
                },
                first_name: {
                    required: true,
                    maxlength: 255
                },
                last_name: {
                    required: true,
                    maxlength: 255
                },
                email: {
                    required: true,
                    strictEmail: true,
                    remote: {
                        url: "{{ route('check-email') }}",
                        type: "POST",
                        data: {
                            email: function() {
                                return $("#adminForm input[name=email]").val();
                            },
                            user_id: function() {
                                return $("#adminForm input[name=user_id]").val();
                            },
                            _token: "{{ csrf_token() }}"
                        }
                    },
                    maxlength: 255
                },
                phone: {
                    maxlength: 255
                },
                role: {
                    required: true
                },
                'groups[]': {
                    required: true
                },
                'primary_location_id[]': {
                    required: true
                },
                'dept_id[]': {
                    required: true
                },
                password: {
                    required: function() {
                        return $("#adminForm input[name=user_id]").val() === "";
                    },
                    passwordStrength: true,
                    // remote: {
                    //     url: "{{ route('check-old-password') }}",
                    //     type: "POST",
                    //     data: {
                    //         password: function() {
                    //             return $("#adminForm input[name=password]").val();
                    //         },
                    //         user_id: function() {
                    //             return $("#adminForm input[name=user_id]").val();
                    //         },
                    //         _token: "{{ csrf_token() }}"
                    //     }
                    // }
                },
                password_confirmation: {
                    equalTo: "#adminForm input[name=password]"
                },
                profile_photo: {
                    fileType: maxSizes.profile_type,
                    filesize: maxSizes.profile_photo
                }
            },
            messages: {
                 payroll_id: {
                    remote: "Payroll ID is already taken",
                    minlength: "The minimum allowed length is 6 digits",
                },
                first_name: {
                    required: "The First Name field is required",
                    maxlength: "Maximum length is 255 characters"
                },
                last_name: {
                    required: "The Last Name field is required",
                    maxlength: "Maximum length is 255 characters"
                },
                email: {
                    required: "The Email field is required",
                    strictEmail: "Please enter a valid Email",
                    remote: "Email is already taken",
                    maxlength: "Maximum length is 255 characters"
                },
                phone: {
                    maxlength: "Maximum length is 255 characters"
                },
                'groups[]': {
                    required: "The Groups field is required"
                },
                'primary_location_id[]': {
                    required: "Please select a Site"
                },
                'dept_id[]': {
                    required: "Please select a Department"
                },
                role: {
                    required: "The Role field is required"
                },
                password: {
                    required: "The Password field is required",
                },
                password_confirmation: {
                    equalTo: "Passwords do not match"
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
                    // $element.closest('.select2').addClass('is-invalid');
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

                let user_id = $("#adminForm input[name=user_id]").val();
                let url = user_id ? "{{ route('users.update', ':id') }}".replace(':id', user_id) :
                    "{{ route('users.store') }}";
                let method = user_id ? "PUT" : "POST";

                // Create FormData object
                let formData = new FormData(form);
                formData.append("_method", method);

                // Append the selected image
                let profilePhoto = $("#PFUploadPhoto")[0].files[0];
                if (profilePhoto) {
                    formData.append("profile_photo", profilePhoto);
                }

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
                            $('#adminModal').modal('hide');
                            users_table.ajax.reload();
                            show_success(response.message);
                            $('#submitBtn').text('Save').prop('disabled', false);
                            $('#submitBtn').find('.spinner-border').remove();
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

        function toggleGroupsDropdown() {
            $('#groupsDiv').show();
        }

        toggleGroupsDropdown();

        $("#PFUploadPhoto").change(function() {
            if ($("#adminForm").validate().element(this)) showPreview(this);
            else resetPreview();
        });

        function showPreview(input) {
            let reader = new FileReader();
            reader.onload = e => $("#uploadzip-conv-browser img").attr("src", e.target.result).show();
            reader.readAsDataURL(input.files[0]);
            $(".closephoto").show();
        }

        function resetPreview() {
            $("#uploadzip-conv-browser img").attr("src", "").hide();
            // $("#cover_image").val("");
            $(".closephoto").hide();
        }

        //  Open Modal for Adding a New Admin
        $('#openModal').click(function() {
            $('#adminModalLabel').text('Add Admin');
            $('#submitBtn').text('Create');
            $('#adminForm')[0].reset();
            $('input[name="user_id"]').val('');
            $('select[name="groups[]"]').val(null).trigger('change');
            $('#primaryLocationId').val(null).trigger('change');
            $('#deptId').html('').val(null).trigger('change');
            validator.resetForm();
            $('.closephoto').show();
            $('#PFUploadPhoto').val('');
            $('#uploadzip-conv-browser img').attr('src', "");
            $('#adminForm').find(".is-invalid").removeClass("is-invalid");
            toggleGroupsDropdown();
            $('#adminModal').modal('show');
        });


        //  Open Modal for Editing an Admin
        $(document).on('click', '.edit-btn', function() {

            $('#adminForm')[0].reset()
            let user_id = $(this).data('id');
            $.get('{{ route('users.edit', ':id') }}'.replace(':id', user_id), function(user) {
                $('#adminModalLabel').text('Edit Admin');
                $('#submitBtn').text('Update');
                $('input[name="user_id"]').val(user.id);
                $('input[name="payroll_id"]').val(user.payroll_id);
                $('input[name="first_name"]').val(user.first_name);
                $('input[name="last_name"]').val(user.last_name);
                $('input[name="email"]').val(user.email);
                $('input[name="phone"]').val(user.phone);
                let selectedRoles = user.roles.map(role => role.name);
                $('select[name="role"]').val(selectedRoles);
                let selectedGroups = user.group_managers.map(group => group.id);
                $('select[name="groups[]"]').val(selectedGroups).trigger('change');
                let selectedSites = user.site_ids && user.site_ids.length
                    ? user.site_ids
                    : String(user.primary_location_id || '').split(',').filter(Boolean);
                let selectedDepartments = user.department_ids && user.department_ids.length
                    ? user.department_ids
                    : String(user.dept_id || '').split(',').filter(Boolean);
                $('#primaryLocationId').val(selectedSites).trigger('change.select2');
                loadRooms(selectedSites, selectedDepartments);
                $('input[name="status"][value="' + user.status + '"]').prop('checked', true);
                $('#PFUploadPhoto').val('');

                if (user.profile_path) {
                    profileImagePath = "{{ asset('storage') }}/" + user.profile_path;
                    $('.closephoto').show();
                } else {
                    profileImagePath =
                        "https://ui-avatars.com/api/?background=random&rounded=true&name=" +
                        user.name;
                    $('.closephoto').hide();
                }
                $('#uploadzip-conv-browser img').attr('src', profileImagePath);
                $('.file-img-prev img').css('display', 'block');
                validator.resetForm();
                toggleGroupsDropdown();

                $('#adminForm').find(".is-invalid").removeClass("is-invalid");
                $('#adminForm').find(".password-asterisk").addClass("d-none");
                $('#adminForm').find(".re-password-asterisk").addClass("d-none");
                $('#adminModal').modal('show');
            });
        });

    });

    //  Handle Add & Edit Form Submission
    // $('#adminForm').submit(function(e) {
    //     e.preventDefault();
    //     let user_id = $('input[name="user_id"]').val();
    //     let url = user_id ? '{{ route('users.update', ':id') }}'.replace(':id', user_id) :
    //         "{{ route('users.store') }}";
    //     let method = user_id ? "PUT" : "POST";

    //     $.ajax({
    //         url: url,
    //         type: "POST",
    //         data: $(this).serialize() + "&_method=" + method,
    //         success: function(response) {
    //             $('#adminModal').modal('hide');
    //             users_table.ajax.reload();
    //             show_success(response.message);
    //         },
    //         error: function(response) {
    //             show_error('Error occurred!');
    //         }
    //     });
    // });

    $(document).on('click', '.send-cred', function() {
        console.log('working');
        let userId = $(this).data('id');
        let routeUrl = "{{ route('admin.send-credentials', ':id') }}".replace(':id', userId);

        $.ajax({
            url: routeUrl,
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                if (response.success) {
                    show_success(response.message);
                } else {
                    show_error(response.message);
                }
            },
            error: function(xhr) {
                let errorMessage = xhr.responseJSON?.message ||
                    'An error occurred. Please try again.';
                show_error(errorMessage);
            }
        });
    });

    $(document).on('click', '.move-to-learner-btn', function(event) {
        let id = $(this).data('id');
        let name = $(this).data('name');

        Swal.fire({
            title: 'Move to Learner?',
            html: `
                <p class="mb-3 text-start">Move <strong>${name}</strong> to a learner role.</p>
                <p class="mb-3 text-start">Activity history will be kept.</p>
                <div class="mb-3 text-start d-none">
                    <label class="form-label">Learner Type: <span class="text-danger">*</span></label>
                    <select id="swal-move-learner-type" class="form-select">
                        <option value="1" selected>Salaried Employees</option>
                        <option value="0">External Contractors</option>
                        <option value="2">Hourly Employees</option>
                        <option value="3">Internal Contractors</option>
                    </select>
                    <label class="error" id="swal-move-learner-type-error" style="display:none;"></label>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Move to Learner',
            customClass: {
                popup: 'my-custom-popup cust-pop-mess',
                title: 'my-custom-title',
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                icon: 'my-custom-icon swal2-warning'
            },
            didOpen: () => {
                $('#swal-move-learner-type').on('change', function() {
                    $('#swal-move-learner-type-error').hide().text('');
                    $(this).removeClass('is-invalid');
                });
            },
            preConfirm: () => {
                const $learnerType = $('#swal-move-learner-type');
                const $error = $('#swal-move-learner-type-error');
                const learnerType = $learnerType.val();

                $error.hide().text('');
                $learnerType.removeClass('is-invalid');

                if (learnerType === '' || learnerType === null) {
                    $error.text('The Learner Type field is required').show();
                    $learnerType.addClass('is-invalid');
                    return false;
                }
                return { learner_type: learnerType };
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                $.ajax({
                    url: "{{ route('users.move-to-learner', ':id') }}".replace(':id', id),
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        learner_type: result.value.learner_type
                    },
                    success: function(response) {
                        if (response.success) {
                            users_table.ajax.reload(null, false);
                            show_success(response.message);
                        } else {
                            show_error(response.message);
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = xhr.responseJSON?.message ||
                            'An error occurred. Please try again.';
                        show_error(errorMessage);
                    }
                });
            }
        });
    });

    $(document).on('click', '.deleteAdminNotifications', function(event) {
        event.preventDefault();
        let user_id = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            html: 'You want to remove all notifications? Once removed, it cannot be recovered.',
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

        }).then((result) => {
            if (result.isConfirmed) {

                $.ajax({
                    url: "{{ route('admin.notification.delete', ':id') }}".replace(':id',
                        user_id),
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {

                        show_success(response.message);

                        notifications_table.ajax.reload();
                    },
                    error: function(xhr) {
                        show_error(xhr.responseJSON.message);
                    }
                });

            }
        });
    });

    $(document).on('click', '.deleteUser', function(event) {
        let id = $(this).data('id');
        event.preventDefault();
        let $clickedBtn = $(this);

        $.ajax({
            url: "{{ route('admin.isdeletable', ':id') }}".replace(':id', id),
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
                    new_url = '{{ url('admin/deactive') }}/' + id;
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
                                    users_table.ajax.reload();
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

    function applyFilters() {
        users_table.ajax.reload();
    }

    function normalizeIdList(value) {
        if (Array.isArray(value)) {
            return value.map(String).filter(function(id) {
                return id && id !== 'all';
            });
        }
        if (value === null || value === undefined || value === '' || value === 'all') {
            return [];
        }
        return String(value).split(',').map(function(id) {
            return id.trim();
        }).filter(function(id) {
            return id && id !== 'all';
        });
    }

    function loadRooms(parentId, selectedRoom = '', target = '#deptId') {
        let parentIds = normalizeIdList(parentId);
        let selectedIds = normalizeIdList(selectedRoom);
        if (!selectedIds.length && target === '#deptId') {
            selectedIds = normalizeIdList($(target).val());
        }

        if (parentIds.length) {
            $.ajax({
                url: "{{ route('get.rooms', ':id') }}".replace(':id', parentIds.join(',')),
                type: 'GET',
                success: function(data) {
                    let html = target === '#filter_room' ? '<option value="all">All Department</option>' : '';
                    if (data.length > 0) {
                        $.each(data, function(key, value) {
                            let selected = selectedIds.indexOf(String(value.id)) !== -1 ? 'selected' : '';
                            html +=
                                `<option value="${value.id}" ${selected}>${value.title}</option>`;
                        });
                    }
                    $(target).html(html).val(target === '#filter_room' ? 'all' : selectedIds).trigger('change');
                }
            });
        } else if (target === '#filter_room') {
            $(target).html('<option value="all">All Department</option>').trigger('change');
        } else {
            $(target).html('').val(null).trigger('change');
        }
    }

    $('#primaryLocationId').on('change', function() {
        let parentId = $(this).val();
        loadRooms(parentId, $(this).data('keep-departments') || '');
        $(this).removeData('keep-departments');
    });

    $('#filter_site').on('change', function() {
        let parentId = $(this).val();

        if (parentId === 'all' || parentId === '') {
            $('#filter_room').html('<option value="all">All Department</option>').trigger('change');
        } else {
            loadRooms(parentId, '', '#filter_room');
        }
    });

    $('#clearSiteBtn').on('click', function() {
        $('#primaryLocationId').val(null).trigger('change');
    });

    $('#clearDepartmentBtn').on('click', function() {
        $('#deptId').val(null).trigger('change');
    });

    // $(".dataTables_filter").hide();
    // $(".dataTables_length").hide();

    function upzip_conv(event) {
        var fileName = URL.createObjectURL(event.target.files[0]);
        var preview = document.getElementById("uploadzip-conv-browser");
        var previewImg = document.createElement("img");
        previewImg.setAttribute("src", fileName);
        preview.innerHTML = "";
        preview.appendChild(previewImg);
    }

    function support_drag() {
        document.getElementById('UploadFileZip').parentNode.className = 'draging dragBox';
    }

    function support_drop() {
        document.getElementById('UploadFileZip').parentNode.className = 'dragBox';
    }

    $(document).ready(function() {
        $(".bor-photobg").click(function() {
            if ($("#uploadzip-conv-browser img").length === 0) {
                $("#UploadFileZip").click(); // Trigger file input if no image is present
            } else {
                $(".photoposi").fadeIn(500); // Show div if image exists
            }
        });

        $(".closephoto a").click(function() {
            let user_id = $('input[name="user_id"]').val();
            if (user_id == "") {
                $(".photoposi").fadeOut(500, function() {
                    $('#uploadzip-conv-browser img').attr('src', "");
                    $("#UploadFileZip").click();
                    $(".photoposi").fadeIn(500);
                });
            } else {
                $.get('{{ route('users.edit', ':id') }}'.replace(':id', user_id), function(user) {
                    if (user.profile_path) {
                        Swal.fire({
                            title: "Are you sure?",
                            text: "You want to remove this Profile photo? Once removed, it cannot be recovered.",
                            icon: 'warning',
                            showCancelButton: true, // Display a cancel button
                            confirmButtonText: 'Delete', // Text for the confirm button
                            customClass: {
                                popup: 'my-custom-popup cust-pop-mess', // Custom class for the popup
                                title: 'my-custom-title', // Custom class for the title
                                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
                                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
                                icon: 'my-custom-icon swal2-warning'
                            }

                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: "{{ route('user.deleteimage') }}",
                                    type: "POST",
                                    data: {
                                        user_id: user.id,
                                        _token: "{{ csrf_token() }}"
                                    },
                                    success: function(response) {
                                        if (response.success) {
                                            $(".photoposi").fadeOut(500,
                                                function() {
                                                    $('#uploadzip-conv-browser img')
                                                        .attr('src',
                                                            "");
                                                    $("#UploadFileZip")
                                                        .click();
                                                    $(".photoposi")
                                                        .fadeIn(500);
                                                });
                                            show_success(response.message);
                                        } else {
                                            show_error(response.message);
                                        }
                                    },
                                    error: function(xhr) {
                                        show_error(response.message);
                                    }
                                });
                            }
                        })
                    } else {
                        $(".photoposi").fadeOut(500, function() {
                            $('#uploadzip-conv-browser img').attr('src', "");
                            $("#UploadFileZip").click();
                            $(".photoposi").fadeIn(500);
                        });
                    }
                });
            }
        });

        $("#UploadFileZip").change(function(event) {
            var file = event.target.files[0];
            if (file) {
                var fileName = URL.createObjectURL(file);
                var preview = $("#uploadzip-conv-browser");
                preview.html(
                    `<img src="${fileName}" style="max-width:100%; max-height:200px; object-fit: cover;" />`
                );
                $(".photoposi").fadeIn(500);
            }
        });
    });
</script>
@endsection
