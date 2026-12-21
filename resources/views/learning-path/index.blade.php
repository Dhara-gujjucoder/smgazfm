@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="common-wrap-box">
    <div class="fillter-add-row">
        <div class="fil-left-col">
            <div class="fil-exp-btns">
                @can('add learningpath')
                    <a href="javascript:void(0)" class="table-sm-btn big-btn bluebg" id="openCourseModal">
                        <i class="ti ti-plus"></i> Add New Learning Path
                    </a>
                @endcan
                <div class="all-filter-group">
                    <label><i class="ti ti-adjustments"></i> Filter by Category</label>
                    <select name="filter_category[]" id="filter_category" class="form-control select2"
                        onchange="applyFilters()" data-placeholder="Select Groups">
                        <option value="0">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->title }} {{ category_type_suffix($category->type) }}</option>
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
                        <table class="table" id="course">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    {{-- <th>Status</th> --}}
                                    <th>Categories</th>
                                    <th>Courses</th>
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

                </div>
            </div>

        </div>
    </section>
</div>

<!-- Add Course Modal -->
<div class="modal fade" id="courseModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form id="pathForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="adminModalLabel">Add Learning Path</h5>
                            <span>Manage Learning Paths for Learners.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
            
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="id" id="courseId">

                    <div class="mb-3">
                        <label class="form-label">Title: <span>*</span></label>
                        <input type="text" class="form-control" name="title" id="courseTitle"
                            placeholder="Enter Learning path title">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Cover Image: <span>*</span></label>
                        <input type="file" class="form-control" name="cover_image" id="cover_image" accept="image/*">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Categories:</label>
                        <select class="form-control select2" name="category_id[]" id="category_id"
                            data-placeholder="Select Category" multiple>
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->title }} {{ category_type_suffix($category->type) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3 searchlistpro">
                        <label class="form-label">Select Course: <span>*</span></label>
                        <div class="searchlist">
                            <input type="text" name="course_ids" id="course-search" class="form-control"
                                placeholder="Enter Course title" autocomplete="off">
                            <input type="text" value="" class="searchicon-input">
                        </div>
                        <div class="boxlist-border li_suggestion list_scrollable">

                            <ul id="course_list">
                                <li class="loading_learner" id="loading_path_course" style="display: none;">
                                    <img src="{{ asset('images/li_loader.gif') }}">
                                </li>

                            </ul>
                            <div id="error-add_course" class="text-danger small"></div>
                        </div>


                    </div>

                    
                    


                </div>
                <div class="modal-footer">
                    <button type="button" class="bntsize table-sm-btn big-btn blackbg" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="bntsize table-sm-btn big-btn redbg">Save</button>
                </div>
            </form>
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
<script src="https://cdn.datatables.net/rowreorder/1.5.0/js/dataTables.rowReorder.js"></script>
<script src="https://cdn.datatables.net/rowreorder/1.5.0/js/rowReorder.dataTables.js"></script>
<script>
    var course_table = $('#course').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        responsive: true,
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        processing: true,
        serverSide: true,
           order: [
            [5, 'DESC']
        ],
        ajax: {
            url: "{{ route('learning-path.index') }}",
            data: function(d) {
                d.category_ids = $('select[name="filter_category[]"]').val();
            }
        },
        columns: [{
                data: 'title',
                name: 'title',
                searchable: true
            },
            // {
            //     data: 'status',
            //     name: 'status',
            //     searchable: true
            // },
            {
                data: 'categories',
                name: 'categories',
                searchable: true,
                orderable: false
            },
            {
                data: 'courses_count',
                name: 'courses_count',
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
                data: 'creator',
                name: 'creator',
                searchable: true
            },
            {
                data: 'status',
                name: 'status',
                searchable: false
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
        //     filename: 'Learning Paths ' + new Date().toISOString().slice(0, 10),
        //     title: 'Learning Paths', // Set Title in Excel File
        //     attr: {
        //         'title': "Excel",
        //         'data-bs-toggle': 'tooltip'
        //     },
        //     exportOptions: {
        //         columns: [0, 1, 2, 3, 4, 5]
        //     }
        // }]
    });

    $('#exportExcel').on('click', function() {
        var rowCount = course_table.rows({ filter: 'applied' }).data().length;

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
            success: function (res) {
                const $tempTable = $('<table id="temp-export-table" style="display:none;"></table>').appendTo('body');

                const tempDT = $tempTable.DataTable({
                    data: res.data,
                    columns: [
                        { data: 'title', title: 'Title' },
                        { data: 'courses_count', title: 'Courses' },
                        { data: 'learners_count', title: 'Learners' },
                        { data: 'updated_at', title: 'Last Updated' },
                        { data: 'creator', title: 'Created By' },
                        { data: 'status', title: 'Status' },
                        { data: 'created_at', title: 'Created Date' }
                    ],
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Learning Paths',
                        filename: 'Learning Paths -' + new Date().toISOString().slice(0, 10),
                        exportOptions: { columns: ':visible' }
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
            error: function (xhr, status, error) {
                console.error('Failed to fetch data for export.', status, error);
            }
        });
    });



    $(document).ready(function() {
        // Open Modal
        $('#openCourseModal').click(function() {
            $('#courseModal').modal('show');
            $('#pathForm')[0].reset(); // Reset form fields
        });

        $("#course-search").on("input", function() {
            var searchVal = $(this).val().toLowerCase();
            $('#loading_path_course').show();
            $.ajax({
                url: '{{ route('courses.search') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    search: searchVal,
                },
                success: function(courses) {
                    let html = ``;

                    if (courses.length > 0) {
                        courses.forEach(course => {
                            html += `<li class="searchitemlist">
                                            <label class="ser-list-flex-block"  for="group-check-${course.id}">
                                                <div class="ser-list-img"><img src="${course.cover_image_path}"
                                                        alt=""></div>
                                                <div class="ser-list-info-title">
                                                    <h6>${course.title}</h6>
                                                </div>
                                            </label>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="${course.id}" id="group-check-${course.id}" name="course_ids[]">
                                            </div>
                                        </li>`;
                        });
                    } else {
                        html +=
                            `<div class="searchimg"><li><div class="text-center w-100 p-2"><img src="` +
                            url + placeholder_image + `"></div>No course found.</li></div>`;
                    }

                    setTimeout(() => {
                        $('#loading_path_course').hide();
                        $('#course_list').html(html);
                    }, 300);
                },
                error: function(err) {
                    console.error('Error fetching course:', err);
                }
            });
            // $(".boxlist-border ul li").filter(function() {
            //     $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            // });
        });

        // Handle Form Submission
        $('#pathForm').submit(function(e) {
            e.preventDefault();

            let formData = new FormData(this); // Use FormData for file upload

            $.ajax({
                url: '{{ route('learning-path.store') }}', // Change this route based on your controller method
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('#courseModal').modal('hide'); // Close modal
                    show_success(response
                        .message); // Show success message (if you have a method)
                    $("#pathForm")[0].reset();
                    if (response.redirection_url) {
                        window.location.href = response.redirection_url;
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        displayErrors(xhr.responseJSON.errors); // Show validation errors
                    } else {
                        show_error(xhr.responseJSON.message);
                    }
                }
            });
        });

        function displayErrors(errors) {
            $('.invalid-feedback').remove();
            $('.is-invalid').removeClass('is-invalid');
            for (var field in errors) {
                var fieldElement = $('[name="' + field + '"]');
                fieldElement.addClass('is-invalid');
                var errorElement = '<div class="invalid-feedback"><strong>' + errors[field].join(', ') +
                    '</strong></div>';
                fieldElement.after(errorElement);
            }
        }

        // Set total records count for listing
        $('#course').on('xhr.dt', function(e, settings, json, xhr) {
            $('#filtered_users_count').text('(' + json.filteredCount +
                ')'); // Set filtered user count in a div/span
        });

        $(document).on('click', '.enroll-btn', function() {
            let courseId = $(this).data('course-id'); // Get Course ID
            $('#course_id').val(courseId); // Set hidden input value

            $('#enrollModal').modal('show'); // Open Modal

        });


        // Submit enrollment
        $('#enrollForm').on('submit', function(e) {
            e.preventDefault();

            let formData = $(this).serialize(); // Serialize form data

            $.ajax({
                url: "{{ route('enroll.store') }}", // Replace with your store route
                type: "POST",
                data: formData,
                success: function(response) {
                    show_success(response.message); // Show success message
                    $('#enrollModal').modal('hide'); // Close Modal
                    $('#enrollForm')[0].reset();
                    course_table.ajax.reload();
                },
                error: function(xhr) {
                    show_error("Error: " + xhr.responseJSON.message);
                }
            });
        });
    });

    //Old delete code
    // $(document).on('click', '.deleteLearningPath', function(event) {
    //     event.preventDefault();
    //     let id = $(this).data('id');
    //     let $clickedBtn = $(this);
    //     let form = $clickedBtn.closest('.delete-learning-path-form'); // Get the closest form

    //     Swal.fire({
    //         title: 'Are you sure?',
    //         text: 'Once deleted, you will not be able to recover this Learning path!',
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

    //New delete code with isDeletable check
    $(document).on('click', '.deleteLearningPath', function(event) {
        event.preventDefault();
        let id = $(this).data('id');
        let $clickedBtn = $(this);
        let form = $clickedBtn.closest('.delete-learning-path-form'); 

        
        $.ajax({
            url: "{{ route('learning_path.isdeletable', ':id') }}".replace(':id', id),
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                let title, content, btnName, new_url, method;
                
                if (response.is_deletable === true) {
                    
                    title = 'Are you sure?';
                    content = response.message;
                    btnName = 'Delete';
                    method = 'DELETE'; 
                } else {
                    title = 'Alert!';
                    content = response.message;
                    btnName = 'Unpublish';
                    new_url = '{{ route('learning_path.deactive', ':id') }}'.replace(':id', id);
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
                        if (method === 'POST' && new_url) {
                            $.ajax({
                                url: new_url,
                                type: 'POST',
                                data: {
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    course_table.ajax.reload(); 
                                    show_success(response.msg);
                                },
                                error: function(xhr) {
                                   show_error('An error occurred during deactivation.'); 
                                }
                            });
                        } else {
                            form.submit(); 
                        }
                    }
                });
            },
            error: function(xhr) {
                show_error('Could not check Learning Path deletability. Please try again.'); 
            }
        });
    });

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
                        <span>Selected Categories for Learning Path.</span>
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

    function applyFilters() {
        course_table.ajax.reload();
    }
    
</script>
@endsection
