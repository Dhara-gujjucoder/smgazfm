@extends('layouts.main')
@section('custom_style')
    <style>
        .course-checkbox {
            width: 18px;
            height: 18px;
            border: 2px solid #6c757d;
            border-radius: 4px;
            cursor: pointer;
            accent-color: var(--secondary-color, #212529);
            vertical-align: middle;
            flex-shrink: 0;
            transition: 0.15s ease;
        }
        .course-checkbox:hover { border-color: var(--secondary-color, #212529); }
        .course-checkbox:checked { border-color: var(--secondary-color, #212529); }
        #course th:first-child,
        #course td:first-child { width: 40px; text-align: center; vertical-align: middle; }
    </style>
@endsection
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="common-wrap-box">
    <div class="fillter-add-row">
        <div class="fil-left-col">
            <div class="fil-exp-btns">
                @can('add course')
                    <a href="javascript:void(0)" class="table-sm-btn big-btn bluebg" id="openCourseModal">
                        <i class="ti ti-plus"></i> Add New Course
                    </a>
                @endcan
                <div class="all-filter-group">
                    <label><i class="ti ti-adjustments"></i> Filter by Category</label>
                    <select name="filter_category[]" id="filter_category" class="form-control select2"
                        onchange="applyFilters()" data-placeholder="Select Groups">
                        <option value="0">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->title }}
                                {{ category_type_suffix($category->type) }}</option>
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
        <!-- <div class="row ">
            <div class="">
                <div class=""> -->
                    <!-- <div class="header_add">
                        <div class="form"></div>
                    </div> -->
                    
                    @can('edit course')
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="all-filter-group">
                                <label><i class="ti ti-adjustments"></i> Bulk Action</label>
                                <select id="courseBulkSelect" class="form-control select2" data-placeholder="Select Action">
                                    <option value="">Select Action</option>
                                    <option value="1">Mark as Public</option>
                                    <option value="0">Mark as Private</option>
                                </select>
                            </div>
                            <button type="button" class="table-sm-btn big-btn bluebg" id="courseBulkApply">Apply</button>
                        </div>
                    @endcan
                    <div
                        class="commontable tablesection invoice-table table-responsive oddeven-table camp-tab-dark-color">
                        <table class="table" id="course">
                            {{-- <table class="table table-bordered" id="users">
                                <thead>
                                    <tr>
                                        <th scope="col">S#</th>
                                        <th scope="col">{{ __('Title') }}</th>
                                        <th scope="col">{{ __('Status') }}</th>
                                        <th scope="col">{{ __('Learners') }}</th>
                                        <th scope="col">{{ __('Last Updated') }}</th>
                                        <th scope="col">{{ __('Created By') }}</th>
                                        <th scope="col">{{ __('Created Date') }}</th>
                                        <th scope="col">{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table> --}}
                            <thead>
                                <tr>
                                    <th><input type="checkbox" class="course-checkbox" id="selectAllCourses"></th>
                                    <th>Title</th>
                                    <th>Categories</th>
                                    <th>Learners</th>
                                    <th>Last Updated</th>
                                    <th>Created By</th>
                                    <th>Status</th>
                                    <th>Create Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                <!-- </div>
            </div>
        </div> -->
    </section>
</div>

<!-- Add Course Modal -->
<div class="modal fade" id="courseModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <form id="courseForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="adminModalLabel">Add New Course</h5>
                            <span>Manage Courses for Learners.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="id" id="courseId">
                    <div class="mb-3">
                        <label class="form-label">Title: <span>*</span></label>
                        <input type="text" class="form-control" name="title" id="courseTitle"
                            placeholder="Enter Course Title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">SCORM File: <span>*</span></label>
                        <input type="file" class="form-control" name="SCORM_file" id="courseFile" accept=".zip"
                            required>
                        <div class="note-box"><strong>Note: </strong>Maximum file size allowed:
                            {{ Config::get('custom.max_scorm_file_size') }} MB</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Categories: </label>
                        <select class="form-control select2" name="category_id[]" id="category_id"
                            data-placeholder="Select Category" multiple>
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->title }}
                                    {{ category_type_suffix($category->type) }}</option>
                            @endforeach
                        </select>
                        <!-- New Selection -->
                        <!-- <div class="search-panel">
                            <div id="panel-pub">
                                <div class="search-result">
                                    <div class="row">
                                        <div class="col-lg-6 position-relative left-list" id="left-list">

                                            <div class="form-setting form-search">
                                                <i class="ti ti-search"></i>
                                                <input type="text" class="form-control form-control-small"
                                                    name="Training Title" id="left_search_pub"
                                                    placeholder="Search Categories">
                                                <div class="like-tooltip ms-2">
                                                    <i class="ti ti-info-circle"></i>
                                                    <div class="note-box"><strong>Note: </strong>Search the
                                                        categories you'd like to add to this learning path</div>
                                                </div>
                                            </div>
                                            <div class="add_all_btn">
                                                <button type="button" class="table-sm-btn bluebg"
                                                    id="addAllBtn">ADD ALL
                                                </button>
                                            </div>
                                            <div id="left-list-loader"
                                                class="loader-overlay add-remove-loader"
                                                style="display: none;">
                                                <div class="spinner-border text-primary" role="status"></div>
                                            </div>
                                            <div class="card-cls">
                                                @if ($categories->isNotEmpty())
                                                @foreach ($categories as $category)
                                                <div class="card" data-id="{{ $category->id }}">
                                                        <div class="card-img">
                                                            <img class="ler-fav-main-img"
                                                                src="{{ $category->image ? asset('storage/' . $category->image) : asset(Config::get('custom.no_data_image')) }}"
                                                                alt="">
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <h5 class="card-title">{{ $category->title }}</h5>
                                                            </p>
                                                        </div>
                                                        <div class="check-box">
                                                            <input type="checkbox"
                                                                class="form-check-input add-to-right"
                                                                name="" id=""
                                                                data-id="{{ $category->id }}"
                                                                data-name="{{ $category->title }}"
                                                                data-img="{{ $category->image ? asset('storage/' . $category->image) : asset(Config::get('custom.no_data_image')) }}">
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                    @endif
                                            </div>
                                        </div>
                                        <div class="col-lg-6 position-relative right-list" id="right-list">
                                            <div class="form-setting form-search">
                                                <i class="ti ti-search"></i>
                                                <input type="text" class="form-control form-control-small"
                                                    name="Training Title" id="right_search_pub"
                                                    placeholder="Search Categories">
                                                <div class="like-tooltip ms-2">
                                                    <i class="ti ti-info-circle"></i>
                                                    <div class="note-box"><strong>Note: </strong>Search the
                                                        categories you'd like to add to this learning path.</div>
                                                </div>
                                            </div>
                                            <div class="remove_all_btn">
                                                <button type="button" id="removeAllBtn"
                                                    class="table-sm-btn redbg">REMOVE ALL</button>
                                            </div>
                                            <div id="right-list-loader"
                                                class="loader-overlay add-remove-loader"
                                                style="display: none;">
                                                <div class="spinner-border text-primary" role="status"></div>
                                            </div>

                                            <div class="card-cls">

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                        <!-- End selection -->
                        <!-- <div id="selected_categories_wrapper">
                            <input type="hidden" name="category_id[]" value="">
                        </div> -->
                    </div>

                    <div class="mb-3">
                        <input type="hidden" name="is_public" value="0">
                        <div class="btn-blackbg form-check form-switch toggle-switch common-switch">
                            <label class="form-check-label" id="addIsPublicLabel" for="addIsPublic">Private</label>
                            <input class="form-check-input" type="checkbox" role="switch" id="addIsPublic"
                                name="is_public" value="1"
                                onchange="document.getElementById('addIsPublicLabel').textContent = this.checked ? 'Public' : 'Private'">
                        </div>
                    </div>

                    <div class="mb-3 cov-photo">
                        <label class="form-label">Cover Image: <span>*</span></label>
                        <div class="up-pit-rel">
                            <div class="browser-file-bor form-input-icon browserbox bor-photobg">
                                <div class="uploadpitcicon"><i class="ti ti-photo"></i></div>
                                <div class="uploadOuter">
                                    <div class="photo-text-cover">Cover Image </div>
                                    <span class="dragBox">
                                        <input type="file" name="cover_image" onChange="show_preview(event)"
                                            accept="image/*" ondragover="support_drag()" ondrop="support_drop()"
                                            id="cover_image" required />
                                    </span>
                                </div>

                            </div>
                            <div class="photo-max-widht">
                                <div class="photoposi">
                                    <div id="preview_cover_image" class="file-img-prev"><img src=""
                                            alt=""></div>
                                    <div class="closephoto"><a href="javascript:void(0);"><i class="ti ti-x"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="bntsize table-sm-btn big-btn blackbg"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit"
                        class="bntsize table-sm-btn big-btn scrom_add_save redbg">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!--  Model for search learner -->
<div class="modal fade leader-det-popup" id="enrollLModal" tabindex="-1" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo"><img
                            src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                            alt="">
                    </div>
                    <div class="modal-main-title">
                        <h5 class="modal-title" id="modalTitle">Enroll Learners</h5>
                        <span>Select the learners you'd like to enroll in this course.</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="user_id">
                <div class="box-min-height">
                    <div class="mb-0">
                        <div class="searchlistpro">
                            <div class="searchlist">
                                <input type="text" name="first_name" id="learner-search" class="form-control"
                                    placeholder="Enter Learner name" required autocomplete="off">
                                <input type="text" value="" class="searchicon-input">
                            </div>
                            <div class="boxlist-border li_suggestion">
                                <div id="enroll_learner_loading_wrap" class="text-center py-3"
                                    style="display: none;">
                                    <img src="{{ asset('images/li_loader.gif') }}" alt="" width="24"
                                        height="24">
                                </div>
                                <ul id="learner_list">
                                    <div class="searchimg enroll-learner-empty">
                                        <li>
                                            <div class="text-center w-100 p-2">
                                                <img src="{{ asset(Config::get('custom.no_data_image')) }}"
                                                    alt="">
                                            </div>
                                            <div class="text-center w-100 p-2 message-text">No learner found.</div>
                                        </li>
                                    </div>
                                </ul>
                                <div id="error-enroll_learner" class="text-danger small"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <!-- <div class="box-btn-padd"> -->
                    <button type="button" class="bntsize table-sm-btn big-btn blackbg" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="bntsize table-sm-btn big-btn redbg" id="submitBtn" onclick="enroll_learner()">Enroll Learner</button>
                <!-- </div> -->
            </div>

        </div>
    </div>
</div>


<!-- Enroll Modal -->
<div class="modal fade" id="enrollModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
    aria-labelledby="enrollModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <form id="enrollForm">
            <div class="modal-header">
                <h5 class="modal-title" id="enrollModalLabel">Enroll Learner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                    @csrf
                    {{-- <select id="yourSelectId2" data-placeholder="hi@example.com" multiple class="chosen-select search-input font-inter select2" name="learner_id[]">
                        <option value=""></option>
                        @if (!empty($learners))
                            @foreach ($learners as $learner)
                                <option data-image="{{ asset('images/avatar.png') }}" value="{{ $learner->id }}">
                                    {{ $learner->name }} {{ '@' . $learner->name }}
                                </option>
                            @endforeach
                        @endif
                    </select> --}}

                    <input type="hidden" id="course_id" name="course_id">
                    <label for="user_id">Select Learner:</label>
                    <div class="form-input-icon select-2-box addguest-tags custom-dropdown">
                        <div class="dropdown multyselect-todo">
                            <select id="yourSelectId12" data-placeholder="hi@example.com" multiple
                                class="chosen-select search-input font-inter select2" name="learner_id[]"
                                data-live-search="true">
                                <option value=""></option>
                                @if (!empty($learners))
                                    @foreach ($learners as $learner)
                                        <option data-image="{{ asset('images/avatar.png') }}"
                                            value="{{ $learner->id }}">{{ $learner->name }}
                                            {{ '@' . $learner->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        {{-- <input type="button" class="btn btn-primary" value="Invite" id="inviteGuest"> --}}
                        <input type="hidden" id="guest_invitation" name="guest_invitation" value="no">
                    </div>


                    {{-- <select id="user_id" name="learner_id[]" class="form-control select2"
                        data-placeholder="Select Learner" multiple>
                        <option></option>
                        @foreach ($learners as $learner)
                            <option value="{{ $learner->id }}">{{ $learner->name }}</option>
                        @endforeach
                    </select> --}}

                    {{-- <div class="form-input-icon select-2-box addguest-tags">
                        <div class="dropdown multyselect-todo">
                            <select id="yourSelectId" data-placeholder="hi@example.com" multiple
                                class="chosen-select search-input font-inter" name="guests[]" data-live-search="true">
                                <option value=""></option>
                                @if (!empty($learners))
                                    @foreach ($learners as $learner)
                                        <option data-image="{{ $learner->name }}" value="{{ $learner->id }}">
                                            {{ $learner->name }}
                                            {{ '@' . $learner->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <input type="button" class="btn btn-primary" value="Invite" id="inviteGuest">
                        <input type="hidden" id="guest_invitation" name="guest_invitation" value="no">
                    </div> --}}

            </div>
                    <div class="modal-footer mt-3">
                        <button type="submit" class="bntsize table-sm-btn big-btn blackbg">Save</button>
                        <button type="button" class="bntsize table-sm-btn big-btn redbg"
                            data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
        </div>
    </div>
</div>

@endsection
@section('script')
<script>
    var course_table = $('#course').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        responsive: true,
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('course.index') }}",
            data: function(d) {
                d.category_ids = $('select[name="filter_category[]"]').val();
            }
        },
        "order": [
            [6, 'desc']
        ], // Default order by 'created_at' column in descending order
        columns: [{
                data: 'checkbox',
                name: 'checkbox',
                orderable: false,
                searchable: false
            },
            {
                data: 'title',
                name: 'title',
                searchable: true
            },
            {
                data: 'categories',
                name: 'categories',
                searchable: true
            },

            {
                data: 'learners_count',
                name: 'learners_count',
                searchable: true
            },
            {
                data: 'updated_at',
                name: 'updated_at',
                searchable: true
            },
            {
                data: 'creator.name',
                name: 'creator.name',
                searchable: true
            },
            {
                data: 'status',
                name: 'status',
                searchable: true
            },
            {
                data: 'created_at',
                name: 'created_at',
                searchable: true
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
        //     filename: 'Courses ' + new Date().toISOString().slice(0, 10),
        //     title: 'Courses', // Set Title in Excel File
        //     attr: {
        //         'title': "Excel",
        //         'data-bs-toggle': 'tooltip'
        //     },
        //     exportOptions: {
        //         columns: [0, 1, 2, 3, 4, 5]
        //     }
        // }]
    });

    function applyFilters() {
        course_table.ajax.reload();
    }

    // Bind Export Button Click for download excel data
    $('#exportExcel').on('click', function() {
        var rowCount = course_table.rows({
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
                    icon: 'my-custom-icon swal2-warning' // Optional, for custom styling
                }
            });
            return;
        }
        $("#screenLoader").show();
        const params = course_table.ajax.params();
        params.length = -1;
        params.start = 0;

        $.ajax({
            url: course_table.ajax.url(),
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
                            data: 'categories',
                            title: 'Categories'
                        },

                        {
                            data: 'learners_count',
                            title: 'Learners'
                        },
                        {
                            data: 'updated_at',
                            title: 'Last Updated'
                        },
                        {
                            data: 'status',
                            title: 'Status'
                        },
                        {
                            data: 'creator.name',
                            title: 'Created By'
                        },
                        {
                            data: 'created_at',
                            title: 'Created Date'
                        }
                    ],
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Courses',
                        filename: 'Courses -' + new Date().toISOString().slice(0,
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


    function show_preview(event) {
        var fileName = URL.createObjectURL(event.target.files[0]);
        var preview = document.getElementById("preview_cover_image");
        var previewImg = document.createElement("img");
        previewImg.setAttribute("src", fileName);
        preview.innerHTML = "";
        preview.appendChild(previewImg);
    }

    $(".closephoto a").click(function() {
        $(".photoposi").fadeOut(500, function() {
            $('#preview_cover_image img').attr('src', "");
            // $("#UploadFileZip").click();
            $(".photoposi").fadeIn(500);
        });

    });

    $(document).ready(function() {
        // Ensure Select2 is initialized only after the document is ready

        setTimeout(function() {
            $('#yourSelectId').select2({
                // templateResult: formatState,
                // templateSelection: formatSelection,
                // matcher: matchCustom
            });
        }, 100);

    });


    $(document).ready(function() {
        let maxSizes = {
            file: {{ config('custom.max_scorm_file_size') * 1024 * 1024 }},
            cover_image: {{ config('custom.max_image_size') * 1024 * 1024 }},
            image_type: @json(config('custom.image_types'))
        };

        $.validator.addMethod("filesize", function(value, el, max) {
            return !el.files.length || el.files[0].size <= max;
        }, function(params, el) {

            let fieldLabel = toCamelCase(el.name);
            $(".invalid-feedback").remove();
            return "Upload  " + fieldLabel.trim() + " with a maximum size of " + Math.round(
                params / (1024 * 1024)) + " MB.";
        });

        $.validator.addMethod("fileType", function(value, el, types) {
            if (!el.files.length) return true; // No file selected
            let ext = el.files[0].name.split('.').pop().toLowerCase();
            return types.includes(ext);
        }, function(types, el) {
            let fieldLabel = toCamelCase(el.name);
            $(".invalid-feedback").remove();
            return "Please upload " + fieldLabel.trim() + " in " + types.join(", ")
                .toUpperCase() + " format only.";
        });


        $("#courseForm").validate({
            rules: {
                title: {
                    required: true,
                    minlength: 3,
                    maxlength: 255
                },
                category_id: {
                    required: true,
                },
                SCORM_file: {
                    required: true,
                    fileType: ["zip"],
                    filesize: maxSizes.file
                },
                cover_image: {
                    required: true,
                    fileType: maxSizes.image_type,
                    filesize: maxSizes.cover_image
                }
            },
            messages: {
                title: {
                    required: "The Title Field is required",
                    maxlength: "Maximum length is 255 characters",
                    minlength: "Maximum length is 3 characters"
                },
                SCORM_file: {
                    required: "The SCORM File Field is required",
                },
                cover_image: {
                    required: "The Cover Image Field is required",
                }
            },
            errorClass: "invalid-feedback",
            highlight: el => $(el).addClass("is-invalid"),
            unhighlight: el => $(el).removeClass("is-invalid"),
            submitHandler: form => ajaxSubmit(form)
        });

        $("#cover_image").change(function() {
            if ($("#courseForm").validate().element(this)) showPreview(this);
            else resetPreview();
        });

        function showPreview(input) {
            let reader = new FileReader();
            reader.onload = e => $("#preview_cover_image img").attr("src", e.target.result).show();
            reader.readAsDataURL(input.files[0]);
            $(".closephoto").show();
        }

        function resetPreview() {
            $("#preview_cover_image img").attr("src", "").hide();
            // $("#cover_image").val("");
            $(".closephoto").hide();
        }

        function ajaxSubmit(form) {
            let formData = new FormData(form);
            // Show loader
            $("#screenLoader").show();
            $.ajax({
                url: '{{ route('course.store') }}',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: () => $(".scrom_add_save").prop("disabled", true),
                success: res => {
                    $('#courseModal').modal('hide');
                    show_success(res.message);
                    course_table?.ajax.reload();
                    $("#courseForm")[0].reset();
                    if (res.redirection_url) {
                        window.location.href = res.redirection_url;
                    }
                    resetPreview();
                },
                error: xhr => {
                    $(".scrom_add_save").prop("disabled", false);
                    xhr.status === 422 ? displayErrors(xhr.responseJSON.errors) :
                        show_error(xhr.responseJSON.message || "An error occurred.");
                },
                complete: () => {
                    // Always hide loader and re-enable button
                    $("#screenLoader").hide();
                    $(".scrom_add_save").prop("disabled", false);
                }
            });
        }

        $(".closephoto").click(resetPreview);
    });

    function enroll_learner() {
        const selectedIds = window.getEnrollSelectedLearnerIds ? window.getEnrollSelectedLearnerIds() : [];
        $('#error-enroll_learner').text('');
        $.ajax({
            url: "{{ route('enroll.store') }}",
            type: "POST",
            data: {
                learner_id: selectedIds,
                course_id: $('#course_id').val(),
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                show_success(response.message);
                if (window.resetEnrollLearnerModal) {
                    window.resetEnrollLearnerModal();
                }
                $('#enrollLModal').modal('hide');
                course_table.ajax.reload();
            },
            error: function(xhr) {
                const errors = xhr.responseJSON?.errors || {};
                if (errors.learner_id) {
                    $('#error-enroll_learner').text(errors.learner_id[0]);
                } else if (errors.enroll_group_id) {
                    $('#error-enroll_learner').text(errors.enroll_group_id[0]);
                }
            }
        });
    }

    $(document).ready(function() {
        let selectedcategories = [];
        // Open Modal
        $('#openCourseModal').click(function() {
            $('#courseModal').modal('show');
            $('#courseForm')[0].reset(); // Reset form fields
            $('#addIsPublicLabel').text('Private');
            $('#removeAllBtn').trigger('click');
            $('#left_search_pub').val('');
            $('#right_search_pub').val('');
        });
        // Old Code for delete course
        // $(document).on('click', '.deleteCourse', function(event) {
        //     let id = $(this).data('id');
        //     event.preventDefault();
        //     let $clickedBtn = $(this);
        //     let form = $clickedBtn.closest('.delete-course-form'); // Get the closest form

        //     Swal.fire({
        //         title: 'Are you sure?',
        //         text: 'Once deleted, you will not be able to recover this course!',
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
        //             form.submit();
        //         }
        //     });
        // });

        // New Code for delete with isDeletable check
        $(document).on('click', '.deleteCourse', function(event) {
            let id = $(this).data('id');
            let $clickedBtn = $(this);

            $.ajax({
                url: "{{ route('course.isdeletable', ':id') }}".replace(':id', id),
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    let form = $clickedBtn.closest('.course-delete-btn');
                    let title, content, btnName, new_url, method;

                    if (response.is_deletable == true) {
                        title = 'Are you sure?';
                        content = response.message;
                        btnName = 'Delete';
                    } else {
                        title = 'Alert!';
                        content = response.message;
                        btnName = 'Unpublish';
                        new_url = '{{ route('course.deactive', ':id') }}'.replace(':id',
                            id);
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
                                        course_table.ajax.reload();
                                        show_success(response.msg);
                                    },
                                    error: function(xhr) {
                                        show_error(
                                            'An error occurred during deactivation.'
                                        );
                                    }
                                });
                            } else {
                                form.submit();
                            }
                        }
                    })
                },
                error: function(xhr) {
                    show_error('Could not check course deletability. Please try again.');
                }
            });
        });


        // Set total records count for listing
        $('#course').on('xhr.dt', function(e, settings, json, xhr) {
            $('#filtered_users_count').text('(' + json.filteredCount +
                ')'); // Set filtered user count in a div/span
        });

        $(document).on('click', '.enroll-btn', function() {
            const courseId = $(this).data('course-id');
            $('#course_id').val(courseId);
            $('#enrollLModal').modal('show');
        });


        // // Submit enrollment
        // $('#enrollForm').on('submit', function(e) {
        //     e.preventDefault();

        //     let formData = $(this).serialize(); // Serialize form data

        //     $.ajax({
        //         url: "{{ route('enroll.store') }}", // Replace with your store route
        //         type: "POST",
        //         data: formData,
        //         success: function(response) {
        //             show_success(response.message); // Show success message
        //             $('#enrollModal').modal('hide'); // Close Modal
        //             $('#enrollForm')[0].reset();
        //             course_table.ajax.reload();
        //         },
        //         error: function(xhr) {
        //             show_error("Error: " + xhr.responseJSON.message);
        //         }
        //     });
        // });


        $(document).on('click', '.deleteUser', function(event) {
            event.preventDefault();
            let form = $(this).closest('.delete-form'); // Get the closest form

            Swal.fire({
                title: "Are you sure?",
                text: "You want to remove this Course? Once removed, it cannot be recovered.",
                icon: 'warning', // Set the icon to warning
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
                    form.submit(); // Submit form if confirmed
                }
            })
        });
    });


    function displayErrors(errors) {
        $(".is-invalid").removeClass("is-invalid");
        $(".invalid-feedback").remove(); // Clear old errors

        for (let field in errors) {
            let message = Array.isArray(errors[field]) ? errors[field][0] : errors[field];
            let input = $(`[name="${field}"]`);

            console.log(input);
            console.log(field);
            input.addClass("is-invalid");
            input.after(`<div class="invalid-feedback">${message}</div>`);
        }
    }

    //****************************script for search panel for multiple selectbox*************************//
    // Left list search & sort
    $(document).on("keyup", "#left_search_pub", function() {
        let keyword = $(this).val().toLowerCase();

        // Show loader immediately
        $("#left-list-loader").show();


        // Small delay (simulate processing time)
        setTimeout(() => {
            $("#left-list .card-cls .card").sort(function(a, b) {
                let nameA = $(a).find(".card-title").text().toLowerCase();
                let nameB = $(b).find(".card-title").text().toLowerCase();

                // Check if names match keyword
                let matchA = keyword !== "" && nameA.includes(keyword);
                let matchB = keyword !== "" && nameB.includes(keyword);

                // Prioritize matches
                if (matchA && !matchB) return -1;
                if (!matchA && matchB) return 1;

                // If both match (or both don't), keep alphabetical
                return nameA.localeCompare(nameB);
            }).appendTo("#left-list .card-cls");
            // Hide loader after sorting
            $("#left-list-loader").hide();
        }, 400); // adjust delay (ms) as needed
    });

    // Right list search & sort
    $(document).on("keyup", "#right_search_pub", function() {
        let keyword = $(this).val().toLowerCase();

        // Show loader immediately
        $("#right-list-loader").show();

        // Small delay (simulate processing time)
        setTimeout(() => {
            $("#right-list .card-cls .card").sort(function(a, b) {
                let nameA = $(a).find(".card-title").text().toLowerCase();
                let nameB = $(b).find(".card-title").text().toLowerCase();

                let matchA = keyword !== "" && nameA.includes(keyword);
                let matchB = keyword !== "" && nameB.includes(keyword);

                if (matchA && !matchB) return -1;
                if (!matchA && matchB) return 1;

                return nameA.localeCompare(nameB);
            }).appendTo("#right-list .card-cls");
            // Hide loader after sorting
            $("#right-list-loader").hide();
        }, 400); // adjust delay (ms) as needed
    });

    $(document).on("click", ".add-to-right", function() {

        let id = $(this).data("id");
        let name = $(this).data("name");
        let img = $(this).data("img");
        let card = $(this).parent();
        // prevent duplicate
        if ($("#right-list .card-cls .card[data-id='" + id + "']").length > 0) {
            alert("Already added!");
            return;
        }

        let cardHtml = `
        <div class="card" data-id="${id}">
            <div class="card-img">
                <img src="${img}" class="img-fluid" alt="">
            </div>
            <div class="card-body p-0">
                <h5 class="card-title">${name}</h5>
            </div>
            <div class="check-box">
                <input type="checkbox" class="form-check-input remove-from-right border-0" checked>
                
            </div>
        </div>`;
        //  $("#left-list").hide(card);
        $(this).closest(".card").hide();
        $("#right-list .card-cls").append(cardHtml);
        updateSelectedCategories();

    });

    function updateSelectedCategories() {
        selectedcategories = [];
        $("#right-list .card-cls").find(".card").each(function() {
            selectedcategories.push({
                id: $(this).data('id'),
                name: $(this).data('name'),
                img: $(this).data('img')
            });
        })
        // Clear old hidden inputs
        $("#selected_categories_wrapper").empty();

        // Add one hidden input per ID
        selectedcategories.forEach(function(cat) {
            $("#selected_categories_wrapper").append(
                '<input type="hidden" name="category_id[]" value="' + cat.id + '">'
            );
        });

        console.log(selectedcategories);
    }

    $(document).on("click", ".remove-from-right", function() {
        let id = $(this).closest(".card").data("id");
        $("#left-list .card[data-id='" + id + "']").show();
        $(this).closest(".card").remove();
        $("#left-list .add-to-right[data-id='" + id + "']").prop("checked", false);
        // Clear old hidden inputs
        selectedcategories = selectedcategories.filter(function(course) {
            return course.id != id;
        });
    });

    // Add All button
    $(document).on("click", "#addAllBtn", function() {
        $("#left-list .card:visible").each(function() {
            $(this).find(".add-to-right").trigger('click');
        });
    });

    // Remove All button
    $(document).on("click", "#removeAllBtn", function() {
        // Clear right list
        $("#right-list .card-cls").empty();

        // Show all left cards again and uncheck
        $("#left-list .card").show();
        $("#left-list .add-to-right").prop("checked", false);

        // Reset selected array
        selectedcategories = [];
        // Clear old hidden inputs
        $("#selected_categories_wrapper").empty();
    });
    //****************************script for search panel for multiple selectbox*************************//


    $(document).on('click', '.view-all-categories', function() {
        let categories = $(this).data('categories');

        Swal.fire({
            // title: 'Categories',
            title: `<div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo"><img src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}">
                    </div>
                    <div class="modal-main-title">
                        <h5 class="modal-title">Categories</h5>
                        <span>Selected Categories for Course.</span>
                    </div>
                </div>
            </div>`,
            html: categories
                .split(', ')
                .map(cat => `<p>${cat}</p>`)
                .join(''),
            showCloseButton: true,
            showConfirmButton: false,
            customClass: {
                popup: 'my-custom-popup cust-pop-mess data-table-view-more',
                title: 'my-custom-title'
            }
        });
    });

    $(document).on('click', '.toggle-visibility-btn', function() {
        var id = $(this).data('id');
        var isPublic = $(this).data('is-public') == 1;
        var fromLabel = isPublic ? 'Public' : 'Private';
        var toLabel = isPublic ? 'Private' : 'Public';

        Swal.fire({
            title: 'Are you sure?',
            text: 'Are you sure you want to change this course from ' + fromLabel + ' to ' + toLabel +
                '?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, change it',
            customClass: {
                popup: 'my-custom-popup cust-pop-mess',
                title: 'my-custom-title',
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                icon: 'my-custom-icon swal2-warning'
            }
        }).then(function(result) {
            if (!result.isConfirmed) return;
            $("#screenLoader").show();
            $.ajax({
                url: '{{ route('courses.toggle-visibility', ':id') }}'.replace(':id', id),
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    show_success(response.message);
                    course_table.ajax.reload(null, false);
                },
                error: function(xhr) {
                    show_error(xhr.responseJSON?.message || 'An error occurred.');
                },
                complete: function() {
                    $("#screenLoader").hide();
                }
            });
        });
    });

    (function() {
        const enrollSearchConfig = {
            searchUrl: @json(route('learner.search')),
            csrfToken: @json(csrf_token()),
            searchType: 'course',
            contextId: null,
            contextInput: '#course_id',
            placeholderImage: @json('/' . Config::get('custom.no_data_image')),
        };

        let enrollSelectedLearners = [];
        let learnerSearchPage = 1;
        let learnerSearchTerm = '';
        let learnerHasMore = false;
        let learnerLoading = false;
        let learnerSearchTimer = null;
        let learnerSearchXhr = null;
        let scrollDebounceTimer = null;

        function getContextId() {
            if (enrollSearchConfig.contextInput) {
                return $(enrollSearchConfig.contextInput).val();
            }
            return enrollSearchConfig.contextId;
        }

        function getDefaultEmptyHtml() {
            return $('#enrollLModal .enroll-learner-empty').first().prop('outerHTML') || '';
        }

        function isSelected(id) {
            return enrollSelectedLearners.some(function(l) {
                return String(l.id) === String(id);
            });
        }

        function buildLearnerRowHtml(learner) {
            const checked = isSelected(learner.id) ? 'checked' : '';
            return '<li class="searchitemlist">' +
                '<label class="ser-list-flex-block" for="learner-check-' + learner.id + '">' +
                '<div class="ser-list-img"><img src="' + learner.profile_image + '" alt=""></div>' +
                '<div class="ser-list-info-title">' +
                '<h6>' + $('<span>').text(learner.name).html() + '</h6>' +
                '<p>' + $('<span>').text(learner.email).html() + '</p>' +
                '</div></label>' +
                '<div class="form-check">' +
                '<input class="form-check-input" type="checkbox" value="' + learner.id + '" ' +
                'id="learner-check-' + learner.id + '" name="enroll_learner_id[]" ' + checked + '>' +
                '</div></li>';
        }

        function buildNoResultsHtml() {
            return '<div class="searchimg"><li><div class="text-center w-100 p-2"><img src="' +
                enrollSearchConfig.placeholderImage +
                '"></div><div class="text-center w-100 p-2">No learners found</div></li></div>';
        }

        function getLoadMoreHtml() {
            return '<li id="enroll_learner_load_more" class="searchitemlist" style="justify-content:center;">' +
                '<img src="{{ asset('images/li_loader.gif') }}" alt="" width="24" height="24">' +
                '<span class="small text-muted ms-2">Loading more...</span></li>';
        }

        function resetLearnerListToEmpty() {
            $('#enrollLModal #enroll_learner_loading_wrap').hide();
            $('#enrollLModal #learner_list').html(getDefaultEmptyHtml());
        }

        function hideEnrollLoaders() {
            $('#enrollLModal #enroll_learner_loading_wrap').hide();
            $('#enrollLModal #enroll_learner_load_more').remove();
        }

        function checkEnrollLearnerScrollPagination() {
            if (!learnerHasMore || learnerLoading || learnerSearchTerm.length < 2) {
                return;
            }
            const el = document.querySelector('#enrollLModal #learner_list');
            if (!el || el.scrollHeight > el.clientHeight + 5) {
                return;
            }
            fetchEnrollLearners(learnerSearchPage + 1);
        }

        function handleEnrollLearnerListScroll() {
            clearTimeout(scrollDebounceTimer);
            scrollDebounceTimer = setTimeout(function() {
                const el = document.querySelector('#enrollLModal #learner_list');
                if (!el) {
                    return;
                }
                const nearBottom = el.scrollTop + el.clientHeight >= el.scrollHeight - 40;
                if (nearBottom && learnerHasMore && !learnerLoading && learnerSearchTerm.length >= 2) {
                    fetchEnrollLearners(learnerSearchPage + 1);
                }
            }, 100);
        }

        window.resetEnrollLearnerModal = function() {
            enrollSelectedLearners = [];
            learnerSearchPage = 1;
            learnerSearchTerm = '';
            learnerHasMore = false;
            learnerLoading = false;
            clearTimeout(learnerSearchTimer);
            clearTimeout(scrollDebounceTimer);
            if (learnerSearchXhr) {
                learnerSearchXhr.abort();
                learnerSearchXhr = null;
            }
            $('#enrollLModal #learner-search').val('');
            $('#enrollLModal #error-enroll_learner').text('');
            resetLearnerListToEmpty();
        };

        window.getEnrollSelectedLearnerIds = function() {
            return enrollSelectedLearners.map(function(l) {
                return l.id;
            });
        };

        function fetchEnrollLearners(page) {
            const search = $('#enrollLModal #learner-search').val().trim();
            if (search.length < 2) {
                resetLearnerListToEmpty();
                return;
            }
            if (learnerLoading) {
                return;
            }

            learnerLoading = true;
            learnerSearchTerm = search;

            if (page === 1) {
                $('#enrollLModal #enroll_learner_loading_wrap').show();
                $('#enrollLModal #learner_list').html('');
            } else {
                $('#enrollLModal #enroll_learner_load_more').remove();
                $('#enrollLModal #learner_list').append(getLoadMoreHtml());
            }

            const payload = {
                _token: enrollSearchConfig.csrfToken,
                search: search,
                type: enrollSearchConfig.searchType,
                page: page,
            };
            if (enrollSearchConfig.searchType === 'course') {
                payload.course_id = getContextId();
            } else {
                payload.learning_path_id = getContextId();
            }

            if (learnerSearchXhr) {
                learnerSearchXhr.abort();
            }

            const activeXhr = $.ajax({
                url: enrollSearchConfig.searchUrl,
                method: 'POST',
                data: payload,
                success: function(response) {
                    const learners = response.learners || [];
                    learnerHasMore = !!response.has_more;
                    learnerSearchPage = response.page || page;
                    let html = '';
                    if (learners.length > 0) {
                        learners.forEach(function(learner) {
                            html += buildLearnerRowHtml(learner);
                        });
                    } else if (page === 1) {
                        html = buildNoResultsHtml();
                    }

                    hideEnrollLoaders();

                    if (page === 1) {
                        $('#enrollLModal #learner_list').html(html);
                    } else {
                        $('#enrollLModal #learner_list').append(html);
                    }

                    setTimeout(checkEnrollLearnerScrollPagination, 0);
                },
                error: function(xhr, statusText) {
                    if (statusText !== 'abort') {
                        console.error('Error fetching learners:', xhr);
                        if (page === 1) {
                            resetLearnerListToEmpty();
                        }
                    }
                },
                complete: function(xhr, statusText) {
                    if (learnerSearchXhr !== activeXhr) {
                        return;
                    }
                    hideEnrollLoaders();
                    learnerLoading = false;
                    learnerSearchXhr = null;
                }
            });
            learnerSearchXhr = activeXhr;
        }

        $(document).on('input', '#enrollLModal #learner-search', function() {
            clearTimeout(learnerSearchTimer);
            const searchVal = $(this).val().trim();
            if (searchVal.length < 2) {
                learnerSearchPage = 1;
                learnerHasMore = false;
                if (learnerSearchXhr) {
                    learnerSearchXhr.abort();
                }
                resetLearnerListToEmpty();
                return;
            }
            learnerSearchTimer = setTimeout(function() {
                learnerSearchPage = 1;
                learnerHasMore = false;
                fetchEnrollLearners(1);
            }, 400);
        });

        $(document).on('change', '#enrollLModal input[name="enroll_learner_id[]"]', function() {
            const id = $(this).val();
            const $row = $(this).closest('li.searchitemlist');
            if (this.checked) {
                if (!isSelected(id)) {
                    enrollSelectedLearners.push({
                        id: id,
                        name: $row.find('h6').text(),
                        email: $row.find('p').text(),
                        profile_image: $row.find('img').attr('src'),
                    });
                }
            } else {
                enrollSelectedLearners = enrollSelectedLearners.filter(function(l) {
                    return String(l.id) !== String(id);
                });
            }
        });

        $('#enrollLModal #learner_list').on('scroll.enrollPaginate', handleEnrollLearnerListScroll);

        $('#enrollLModal').on('shown.bs.modal', function() {
            window.resetEnrollLearnerModal();
        });

        // Select All Courses
        $(document).on('change', '#selectAllCourses', function() {
            $('.course-row-checkbox').prop('checked', this.checked);
        });

        // Sync select-all when individual rows change
        $(document).on('change', '.course-row-checkbox', function() {
            if (!this.checked) {
                $('#selectAllCourses').prop('checked', false);
            } else if ($('.course-row-checkbox:not(:checked)').length === 0) {
                $('#selectAllCourses').prop('checked', true);
            }
        });

        // Re-sync select-all after DataTable redraws
        $('#course').on('draw.dt', function() {
            $('#selectAllCourses').prop('checked', false);
        });

        // Apply Bulk Action
        $(document).on('click', '#courseBulkApply', function() {
            var ids = $('.course-row-checkbox:checked').map(function() {
                return $(this).val();
            }).get();

            var is_public = $('#courseBulkSelect').val();

            if (ids.length === 0) {
                show_error('Please select at least one course.');
                return;
            }
            if (is_public === '') {
                show_error('Please select a bulk action.');
                return;
            }

            $("#screenLoader").show();
            $.ajax({
                url: '{{ route('courses.bulk-visibility') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    ids: ids,
                    is_public: is_public
                },
                success: function(response) {
                    show_success(response.message);
                    course_table.ajax.reload(null, false);
                    $('#selectAllCourses').prop('checked', false);
                    $('#courseBulkSelect').val('').trigger('change');
                },
                error: function(xhr) {
                    show_error(xhr.responseJSON?.message || 'An error occurred.');
                },
                complete: function() {
                    $("#screenLoader").hide();
                }
            });
        });

        $('#enrollLModal').on('hidden.bs.modal', function() {
            clearTimeout(learnerSearchTimer);
            clearTimeout(scrollDebounceTimer);
            if (learnerSearchXhr) {
                learnerSearchXhr.abort();
                learnerSearchXhr = null;
            }
            learnerLoading = false;
        });

        $(document).on('click', '#enrollLModal .btn-close, #enrollLModal [data-bs-dismiss="modal"]', function() {
            clearTimeout(learnerSearchTimer);
            if (learnerSearchXhr) {
                learnerSearchXhr.abort();
            }
        });
    })();
</script>
@endsection
