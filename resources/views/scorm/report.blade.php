@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="dashboard-middle-wrapper">
    <div class="dashboard-big-box">
        <div class="row">
            <div class="col-md-6 col-lg-3">
                <div class="dash-top-boxs">
                    <a href="{{ route('course.index') }}" class="main-boxbg orange-gred-bg">
                        <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                        <div class="boxicon-round-cor"><i class="ti ti-book"></i></div>
                        <div class="coun-title-main">
                            <h3>{{ $courses_count }}</h3>
                            <div class="box-sib-title">Courses</div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="dash-top-boxs">
                    <a href="{{ route('learners.index') }}" class="main-boxbg blue-gred-bg">
                        <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                        <div class="boxicon-round-cor"><i class="ti ti-certificate-2"></i></div>
                        <div class="coun-title-main">
                            <h3>{{ $learner_count }}</h3>
                            <div class="box-sib-title">Learners</div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="dash-top-boxs">
                    <a href="{{ route('course.index') }}" class="main-boxbg black-gred-bg">
                        <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                        <div class="boxicon-round-cor"><i class="ti ti-rosette-discount-check"></i></div>
                        <div class="coun-title-main">
                            <h3>{{ $completed_courses_count }}</h3>
                            <div class="box-sib-title">Courses Completed</div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="dash-top-boxs">
                    <a href="{{ route('scorm.report') }}" class="main-boxbg green-gred-bg">
                        <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                        <div class="boxicon-round-cor"><i class="ti ti-users-group"></i></div>
                        <div class="coun-title-main">
                            <h3>{{ $group_count }}</h3>
                            <div class="box-sib-title">Groups</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="rep-tabs rep-tabs-main">
        <ul>
            <li><a href="{{ route('scorm.report') }}" class="{{ $tab == 'activity' ? 'active' : '' }}"><i
                        class="ti ti-activity-heartbeat"></i> All
                    Activity</a></li>
            <li><a href="{{ route('scorm.report', ['tab' => 'learners']) }}"
                    class="{{ $tab == 'learners' ? 'active' : '' }}"><i class="ti ti-user"></i> Learners</a></li>
            <li><a href="{{ route('scorm.report', ['tab' => 'groups']) }}"
                    class="{{ $tab == 'groups' ? 'active' : '' }}"><i class="ti ti-users-group"></i> Groups</a></li>

            {{-- @if (!auth()->user()->hasRole('manager')) --}}
                <li><a href="{{ route('scorm.report', ['tab' => 'courses']) }}"
                        class="{{ $tab == 'courses' ? 'active' : '' }}"><i class="ti ti-book"></i> Courses</a></li>
                <li><a href="{{ route('scorm.report', ['tab' => 'learning_path']) }}"
                        class="{{ $tab == 'learning_path' ? 'active' : '' }}"><i class="ti ti-route"></i> Learning
                        Paths</a></li>
            {{-- @endif --}}
        </ul>
    </div>
    <div class="common-wrap-box">
        <div class="rep-btn float-end" style="{{ $tab == 'activity' ? 'display:block;' : 'display:none;' }}">
            <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i
                    class="ti ti-file-export"></i> Export</button>
        </div>
        @include('scorm.report.' . $tab)
    </div>
</div>
@endsection

@section('script')
<script>
    // Load all learners in datatable
    const isManager = @json(auth()->user()->hasRole('manager'));
    let scorm_track_table = $('#scorm_track').DataTable({
        "lengthMenu": [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, "All"]
        ],
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        responsive: true,
        searching: false,
        "order": [
            [0, 'desc']
        ], // Default order by 'created_at' column in descending order
        "dom": 'lfrtip', // Removed 'l' to hide "Show entries"
        "language": {
            "paginate": {
                "previous": '<i class="ti ti-chevron-left"></i>', // Custom Previous Button
                "next": '<i class="ti ti-chevron-right"></i>' // Custom Next Button
            }
        },
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('scorm.report') }}",
            data: function(d) {

                d.date_range = $('select[name="filter_date_range"]')
                    .val(); // Pass selected group IDs as a parameter
                d.learner_ids = $('select[name="filter_learner[]"]')
                    .val(); // Pass selected group IDs as a parameter
                d.course_ids = $('select[name="filter_course[]"]')
                    .val(); // Pass selected group IDs as a parameter
                d.group_ids = $('select[name="filter_group[]"]')
                    .val(); // Pass selected group IDs as a parameter
            }
        },
        columns: [{
                data: 'id',
                name: 'id',
                visible: false,
                exportable: false,
            },
            {
                data: 'user.name',
                name: 'user.name'
            },
            { 
                data: 'learner_type', 
                name: 'learner_type' 
            },
             { 
                data: 'company', 
                name: 'company' 
            },
            {
                data: 'course.title',
                name: 'course.title'
            },
            {
                data: 'date',
                name: 'date'
            },
            {
                data: 'session_time',
                name: 'session_time'
            },
            // {
            //     data: 'lesson',
            //     name: 'lesson'
            // },
            {
                data: 'quiz',
                name: 'quiz'
            },
            {
                data: 'completion_status',
                name: 'completion_status',
                visible: false,
                exportable: true
            }, // Hidden in web but available for export
            {
                data: 'completion',
                name: 'completion'
            }
        ],
        // "buttons": [{
        //     extend: 'excel',
        //     text: 'Excel', 
        //     className: "btn btn-datatable",
        //     filename: 'Learners ' + new Date().toISOString().slice(0, 10),
        //     title: 'Learners', // Set Title in Excel File
        //     attr: {
        //         'title': "Excel",
        //         'data-bs-toggle': 'tooltip'
        //     },
        //     exportOptions: {
        //         columns: [1, 2, 3, 4, 5, 6],
        //         modifier: {
        //             page: "all",
        //         }
        //     },

        // }],
    });

    // Load all learners in datatable
    let learners_table = $('#learners').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        responsive: true,
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        "language": {
            "paginate": {
                "previous": '<i class="ti ti-chevron-left"></i>', // Custom Previous Button
                "next": '<i class="ti ti-chevron-right"></i>' // Custom Next Button
            }
        },
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('scorm.report', ['tab' => 'learners']) }}",
            data: function(d) {
                d.group_ids = $('select[name="filter_group[]"]')
                    .val(); // Pass selected group IDs as a parameter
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
            { data: 'learner_type', name: 'learner_type' },
                { data: 'company', name: 'company' },
         
      
            {
                data: 'groups',
                name: 'groups',
                searchable: true,
                orderable: false
            },
            {
                data: 'courses_count',
                name: 'courses_count',
                searchable: true
            },
            {
                data: 'updated_at',
                name: 'updated_at',
                searchable: true
            },
            {
                data: 'status',
                name: 'status',
                searchable: true
            },
        ],
        "buttons": [{
            extend: 'excel',
            text: 'Excel',
            className: "btn btn-datatable",
            filename: 'Learners ' + new Date().toISOString().slice(0, 10),
            title: 'Learners', // Set Title in Excel File
            attr: {
                'title': "Excel",
                'data-bs-toggle': 'tooltip'
            },
            exportOptions: {
                columns: [0, 1, 2, 3, 4, 5]
            }
        }]

    });

    // Load all learners in datatable
    let groups = $('#groups').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        responsive: true,
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('groups.index') }}",
            data: function(d) {
                d.group_ids = $('select[name="filter_group[]"]')
                    .val(); // Pass selected group IDs as a parameter
            }
        },
        columns: [{
                data: 'name',
                name: 'name',
                searchable: true
            },
            {
                data: 'learners_count',
                name: 'learners_count',
                searchable: true
            },
            {
                data: 'enrollments_count',
                name: 'enrollments_count',
                searchable: true
            },
            {
                data: 'status',
                name: 'status',
                searchable: true
            },
        ],
        "language": {
            "paginate": {
                "previous": '<i class="ti ti-chevron-left"></i>', // Custom Previous Button
                "next": '<i class="ti ti-chevron-right"></i>' // Custom Next Button
            }
        },
        "buttons": [{
            extend: 'excel',
            text: 'Excel',
            className: "btn btn-datatable d-none",
            filename: 'Groups ' + new Date().toISOString().slice(0, 10),
            title: 'Groups', // Set Title in Excel File
            attr: {
                'title': "Excel",
                'data-bs-toggle': 'tooltip'
            },
            exportOptions: {
                columns: [0, 1, 2, 3]
            }
        }]
    });

    var course_table = $('#courses').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        responsive: true,
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        processing: true,
        serverSide: true,
        ajax: "{{ route('scorm.report', ['tab' => 'courses']) }}",
        columns: [{
                data: 'title',
                name: 'title',
                searchable: true
            },
            {
                data: 'status',
                name: 'status',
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
                data: 'created_at',
                name: 'created_at',
                searchable: true
            },
        ],
        "buttons": [{
            extend: 'excel',
            text: 'Excel',
            className: "btn btn-datatable",
            filename: 'Courses ' + new Date().toISOString().slice(0, 10),
            title: 'Courses', // Set Title in Excel File
            attr: {
                'title': "Excel",
                'data-bs-toggle': 'tooltip'
            },
            exportOptions: {
                columns: [0, 1, 2, 3, 4, 5]
            }
        }]
    });

    var learning_path_table = $('#learning_path_table').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        responsive: true,
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        processing: true,
        serverSide: true,
        ajax: "{{ route('scorm.report', ['tab' => 'learning-paths']) }}",
        columns: [{
                data: 'title',
                name: 'title',
                searchable: true
            },
            {
                data: 'publish_status',
                name: 'publish_status',
                searchable: true
            },
            {
                data: 'learners_count',
                name: 'learners_count',
                searchable: true
            },

            {
                data: 'creator.name',
                name: 'creator.name',
                searchable: true
            },
            {
                data: 'created_at',
                name: 'created_at',
                searchable: true
            },
        ],
        "buttons": [{
            extend: 'excel',
            text: 'Excel',
            className: "btn btn-datatable",
            filename: 'Courses ' + new Date().toISOString().slice(0, 10),
            title: 'Courses', // Set Title in Excel File
            attr: {
                'title': "Excel",
                'data-bs-toggle': 'tooltip'
            },
            exportOptions: {
                columns: [0, 1, 2, 3, 4, 5]
            }
        }]
    });


    // Bind Export Button Click for download excel data
    $('#exportExcel').on('click', function() {
        if ('{{ $tab == 'activity' }}') {
            var rowCount = scorm_track_table.rows({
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
            // scorm_track_table.button('.buttons-excel').trigger();
            $("#screenLoader").show();
            const params = scorm_track_table.ajax.params();
            params.length = -1;
            params.start = 0;

            $.ajax({
                url: scorm_track_table.ajax.url(),
                data: params,
                type: 'GET',
                // beforeSend: function () {
                //     console.log(' Sending AJAX request to fetch all data...');
                // },
                success: function(res) {
                    // console.log(' AJAX success. Total records fetched:', res.data.length);
                    const $tempTable = $(
                            '<table id="temp-export-table" style="display:none;"></table>')
                        .appendTo('body');
                    // console.log('📄 Temp hidden table created for export');

                    const tempDT = $tempTable.DataTable({
                        data: res.data,
                        columns: [{
                                data: 'user.name',
                                title: 'Name'
                            },
                            // exclude learner_type if role is Manager
                            { data: 'learner_type', title: 'Learner Type' },
                            { data: 'company', title: 'Company' },
                            {
                                data: 'course.title',
                                title: 'Course',
                            },
                            {
                                data: 'date',
                                title: 'Date'
                            },
                            {
                                data: 'session_time',
                                title: 'Session Time'
                            },
                            {
                                data: 'lesson',
                                title: 'Visited Lessons'
                            },
                            {
                                data: 'quiz',
                                title: 'Quiz'
                            },
                            {
                                data: 'completion_2',
                                title: 'Completion'

                            }
                        ],
                        dom: 'Bfrtip',
                        buttons: [{
                            extend: 'excelHtml5',
                            title: 'Learners Activity Report',
                            filename: 'Learners Activity Report -' + new Date()
                                .toISOString().slice(0, 10),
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
                        // console.log(' Triggering Excel export...');
                        $("#screenLoader").hide();

                        tempDT.button('.buttons-excel').trigger();

                        // Cleanup after short delay
                        setTimeout(() => {
                            tempDT.destroy();
                            $tempTable.remove();
                            // console.log('🧹 Temp table destroyed after export');
                        }, 2000);
                    }, 500);
                },
                error: function(xhr, status, error) {
                    console.error('Failed to fetch data for export.', status, error);
                    // alert('Failed to fetch data for export.');
                }
            });
        }
        if ('{{ $tab == 'learners' }}') {
            learners_table.button('.buttons-excel').trigger();
        }
        if ('{{ $tab == 'groups' }}') {
            groups.button('.buttons-excel').trigger();
        }
        if ('{{ $tab == 'courses' }}') {
            course_table.button('.buttons-excel').trigger();
        }
        if ('{{ $tab == 'learning_path' }}') {
            learning_path_table.button('.buttons-excel').trigger();
        }


    });

    // for apply filters and reload datatable
    function applyfilters() {
        scorm_track_table.ajax.reload();
    }


    // Handle select2 open event globally
    $(document).on('select2:open', function(e) {
        let selectElement = $(e.target); // Get the element that triggered the event
        console.log('Dropdown opened'); // Debugging log

        if (selectElement.parent().hasClass('report-selectbox')) {
            selectElement.parent().addClass("select-box-border");
        }
        // selectElement.parent().addClass("select-box-border");
    });

    $(".dt-length").hide();
    
    // Send certificate
    $(document).on('click', '.sendcertificate', function(e) {
        e.preventDefault(); 
        
        let id = $(this).data('id'); 
        let routeUrl = "{{route('certificate.regenerateCertiandMail', [':id', ':type'])}}".replace(':id', id).replace(':type', 'course');
        $('#screenLoader').show();
        
        $.ajax({
            url: routeUrl,
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                if (response.success) {
                    $('#screenLoader').hide();
                    show_success(response.message);
                } else {
                    $('#screenLoader').hide();
                    show_error(response.message);
                }
            },
            error: function(xhr) {
                $('#screenLoader').hide();
                let errorMessage = xhr.responseJSON?.message ||
                    'An error occurred. Please try again.';
                show_error(errorMessage);
            }
        });
    });
</script>
@endsection
