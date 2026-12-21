@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="dashboard-middle-wrapper">
    <section class="page-content">
        <div class="learner-user-profile course-char-box new-status-boxbg">
            <div class="progress-cls quiz-cls col-pl">
                <div class="cources-cls">
                    <div class="box-widht-50 left-chart">
                        <div class="chart-container">

                        </div>
                    </div>
                </div>
                <div class="status-cls">
                    <h6>Course status</h6>
                    <ul class="answer-cls">
                        @php
                            $status = ['not started', 'in progress', 'completed'];
                            $status_color = ['dgraybg', 'yellowcolorbg', 'greencolorbg'];
                        @endphp
                        @foreach ($status as $key => $item)
                            @php $progress_d = $progress->where('status', ($key+1))->first(); @endphp

                            <li>
                                <div class="cou-pro-color {{ $status_color[$key] }}"></div>
                                <span><strong> {{ $progress_d->courses ?? 0 }}</strong> course {{ $item }} by
                                    {{ $progress_d->learners ?? 0 }} learner</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="reporting-box col-pl">
                <div class="cour-rep-flex">
                    <h2>{{ convertSecondsToHour($total_scorm_time) }}</h2>
                    <div class="ch-report"><span class="redbg"><i class="ti ti-clock-hour-4"></i> Hours spent learning</span></div>
                </div>
            </div>
        </div>

        <div class="rep-tabs rep-tabs-main">
            <ul>
                <li><a href="{{ route('groups.show', $id) }}" class="{{ $tab == 'activity' ? 'active' : '' }}">
                        <i class="ti ti-activity-heartbeat"></i> All Activity</a>
                </li>
                <li><a href="{{ route('groups.show', $id) }}?tab=learners"
                        class="{{ $tab == 'learners' ? 'active' : '' }}">
                        <i class="ti ti-user"></i> Learners</a>
                </li>
                <li><a href="{{ route('groups.show', $id) }}?tab=courses"
                        class="{{ $tab == 'courses' ? 'active' : '' }}">
                        <i class="ti ti-book"></i> Courses</a>
                </li>
                <li><a href="{{ route('groups.show', $id) }}?tab=learning_path"
                        class="{{ $tab == 'learning_path' ? 'active' : '' }}">
                        <i class="ti ti-book"></i> Learning Paths</a>
                </li>
            </ul>

        </div>

        <div class="common-wrap-box">
            <div class="course-filter report_filter">
                @if ($tab == 'activity')
                    @include('filters.date_range_filter')
                @endif
                @if ($tab == 'learners' || $tab == 'activity')
                    @include('filters.learner_filter', ['learners' => $group->learners])
                @endif
                @if ($tab == 'courses' || $tab == 'activity')
                    @include('filters.course_filter', ['courses' => $courses])
                @endif
                @if ($tab == 'learning_path' || $tab == 'activity')
                    @include('filters.learning_path_filter', ['learning_paths' => $learning_paths])
                @endif

                <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel">
                    <i class="ti ti-file-export"></i>Export
                </button>
            </div>
            @include('groups.report.' . $tab)
        </div>

    </section>
</div>
@endsection
@section('script')
<script>
    const isManager = @json(auth()->user()->hasRole('manager'));
    var groupId = '{{ $id }}';
    var groups_activity_table = $('#groups_activity_table').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        responsive: true,
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        processing: true,
        serverSide: true,
        order: [2, "desc"],
        ajax: {
            url: "{{ route('groups.show', ['group' => $id]) }}",
            data: function(d) {
                d.tab = 'activity'; // Set the tab to 'activity'
                d.date_range = $('#filter_date_range').val();
                d.learner_ids = $('select[name="filter_learner[]"]')
                    .val();
                d.course_ids = $('select[name="filter_course[]"]')
                    .val();
            }
        },
        columns: [{
                data: 'user_id',
                name: 'user_id',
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
                name: 'course.title',
            },
            {
                data: 'created_at',
                name: 'created_at',
            },
            {
                data: 'duration',
                name: 'duration',
            },
            // {
            //     data: 'lesson',
            //     name: 'lesson',
            // },
            {
                data: 'quiz',
                name: 'quiz',
            },
            {
                data: 'completion',
                name: 'completion',
            },

        ],
        // "buttons": [{
        //     extend: 'excel',
        //     text: 'Excel',
        //     className: "btn btn-datatable",
        //     filename: 'Group Activity ' + new Date().toISOString().slice(0, 10),
        //     title: 'Group Activity', // Set Title in Excel File
        //     attr: {
        //         'title': "Excel",
        //         'data-bs-toggle': 'tooltip'
        //     },
        //     exportOptions: {
        //         columns: [0, 1, 2, 3, 4, 5, 6]
        //     }
        // }]
    });

    var groups_learners_table = $('#groups_learners_table').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        responsive: true,
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('groups.show', ['group' => $id]) }}",
            data: function(d) {
                d.tab = 'learners'; // Set the tab to 'activity'
                d.learner_ids = $('select[name="filter_learner[]"]')
                    .val();
                d.course_ids = $('select[name="filter_course[]"]')
                    .val();
            }
        },
        columns: [{
                data: 'name',
                name: 'name',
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
                data: 'course_count',
                name: 'course_count',
            },
            {
                data: 'last_active',
                name: 'last_active',
            },
            {
                data: null,
                className: "dt-control-custom",
                orderable: false,
                searchable: false,
                defaultContent: '<button class="btn btn-sm btn-outline-info toggle-details">+</button>',
            }


        ],
        // "buttons": [{
        //     extend: 'excel',
        //     text: 'Excel',
        //     className: "btn btn-datatable",
        //     filename: 'Group Learners ' + new Date().toISOString().slice(0, 10),
        //     title: 'Group Learners', // Set Title in Excel File
        //     attr: {
        //         'title': "Excel",
        //         'data-bs-toggle': 'tooltip'
        //     },
        //     exportOptions: {
        //         columns: [0, 1, 2]
        //     }
        // }]
    });

    var groups_courses_table = $('#groups_courses_table').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        responsive: true,
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('groups.show', ['group' => $id]) }}",
            data: function(d) {
                d.tab = 'courses'; // Set the tab to 'activity'
                d.learner_ids = $('select[name="filter_learner[]"]')
                    .val();
                d.course_ids = $('select[name="filter_course[]"]')
                    .val();
            }
        },
        columns: [{
                data: 'title',
                name: 'title',
            },
            {
                data: 'completed_percentage',
                name: 'completed_percentage',
            },
            {
                data: 'average_duration',
                name: 'average_duration',
            },
            {
                data: null,
                className: "dt-control-custom",
                orderable: false,
                searchable: false,
                defaultContent: '<button class="btn btn-sm btn-outline-info toggle-details">+</button>',
            }


        ],
        // "buttons": [{
        //     extend: 'excel',
        //     text: 'Excel',
        //     className: "btn btn-datatable",
        //     filename: 'Group Courses ' + new Date().toISOString().slice(0, 10),
        //     title: 'Group Courses', // Set Title in Excel File
        //     attr: {
        //         'title': "Excel",
        //         'data-bs-toggle': 'tooltip'
        //     },
        //     exportOptions: {
        //         columns: [0, 1, 2]
        //     }
        // }]
    });

    var groups_learning_path_table = $('#groups_learning_path_table').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        responsive: true,
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('groups.show', ['group' => $id]) }}",
            data: function(d) {
                d.tab = 'learning_path'; // Set the tab to 'learning_path'
                d.learner_ids = $('select[name="filter_learner[]"]')
                    .val();
                d.course_ids = $('select[name="filter_course[]"]')
                    .val();
            }
        },
        columns: [{
                data: 'title',
                name: 'title',
                searchable: true
            },
            {
                data: 'courses_count',
                name: 'courses_count',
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




    $('#exportExcel').on('click', function() {
        if ('{{ $tab == 'activity' }}') {
            var rowCount = groups_activity_table.rows({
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
            // groups_activity_table.button('.buttons-excel').trigger();
            $("#screenLoader").show();
            const params = groups_activity_table.ajax.params();
            params.length = -1;
            params.start = 0;

            $.ajax({
                url: groups_activity_table.ajax.url(),
                data: params,
                type: 'GET',
                success: function(res) {
                    const $tempTable = $(
                            '<table id="temp-export-table" style="display:none;"></table>')
                        .appendTo('body');

                    const tempDT = $tempTable.DataTable({
                        data: res.data,
                        columns: [{
                                data: 'user_id',
                                title: 'Learner'
                            },
                            {
                                data: 'learner_type',
                                title: 'Learner Type'
                            },
                            {
                                data: 'company',
                                title: 'Company'
                            },
                            {
                                data: 'course.title',
                                title: 'Course'
                            },
                            {
                                data: 'created_at',
                                title: 'Date'
                            },
                            {
                                data: 'duration',
                                title: 'Duration'
                            },
                            // {
                            //     data: 'lesson',
                            //     title: 'Lessons'
                            // },
                            {
                                data: 'quiz',
                                title: 'Quiz'
                            },
                            {
                                data: 'completion_status',
                                title: 'Status'
                            }
                        ],
                        dom: 'Bfrtip',
                        buttons: [{
                            extend: 'excelHtml5',
                            title: 'Group Activity',
                            filename: 'Group Activity -' + new Date().toISOString()
                                .slice(0, 10),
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
        }
        if ('{{ $tab == 'learners' }}') {
            var rowCount = groups_learners_table.rows({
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
            const params = groups_learners_table.ajax.params();
            params.length = -1;
            params.start = 0;

            $.ajax({
                url: groups_learners_table.ajax.url(),
                data: params,
                type: 'GET',
                success: function(res) {
                    const $tempTable = $(
                            '<table id="temp-export-table" style="display:none;"></table>')
                        .appendTo('body');

                    const tempDT = $tempTable.DataTable({
                        data: res.data,
                        columns: [{
                                data: 'name',
                                title: 'Learner'
                            },
                            {
                                data: 'learner_type',
                                title: 'Learner Type'
                            },
                            {
                                data: 'company',
                                title: 'Company'
                            },
                            {
                                data: 'course_count',
                                title: 'Course'
                            },
                            {
                                data: 'last_active',
                                title: 'Last Activity'
                            }
                        ],
                        dom: 'Bfrtip',
                        buttons: [{
                            extend: 'excelHtml5',
                            title: 'Group Learners',
                            filename: 'Group Learners -' + new Date().toISOString()
                                .slice(0, 10),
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
        }

        if ('{{ $tab == 'courses' }}') {
            var rowCount = groups_courses_table.rows({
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
            const params = groups_courses_table.ajax.params();
            params.length = -1;
            params.start = 0;

            $.ajax({
                url: groups_courses_table.ajax.url(),
                data: params,
                type: 'GET',
                success: function(res) {
                    const $tempTable = $(
                            '<table id="temp-export-table" style="display:none;"></table>')
                        .appendTo('body');

                    const tempDT = $tempTable.DataTable({
                        data: res.data,
                        columns: [{
                                data: 'title',
                                title: 'Course'
                            },
                            {
                                data: 'completed_percentage',
                                title: 'Completed Percentage'
                            },
                            {
                                data: 'average_duration',
                                title: 'Average Duration'
                            }
                        ],
                        dom: 'Bfrtip',
                        buttons: [{
                            extend: 'excelHtml5',
                            title: 'Group Courses',
                            filename: 'Group Courses -' + new Date().toISOString()
                                .slice(0, 10),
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
        }

        if ('{{ $tab == 'learning_path' }}') {
            var rowCount = groups_learning_path_table.rows({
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
            const params = groups_learning_path_table.ajax.params();
            params.length = -1;
            params.start = 0;

            $.ajax({
                url: groups_learning_path_table.ajax.url(),
                data: params,
                type: 'GET',
                success: function(res) {
                    const $tempTable = $(
                            '<table id="temp-export-table" style="display:none;"></table>')
                        .appendTo('body');

                    const tempDT = $tempTable.DataTable({
                        data: res.data,
                        columns: [{
                                data: 'title',
                                title: 'Course'
                            },
                            {
                                data: 'courses_count',
                                title: 'Courses'
                            },
                            {
                                data: 'creator.name',
                                title: 'Creator'
                            },
                            {
                                data: 'created_at',
                                title: 'Created At'
                            }
                        ],
                        dom: 'Bfrtip',
                        buttons: [{
                            extend: 'excelHtml5',
                            title: 'Group Learning Paths',
                            filename: 'Group Learning Paths -' + new Date()
                                .toISOString()
                                .slice(0, 10),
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
        }
    });

    function applyfilters() {
        if ('{{ $tab == 'activity' }}') {
            groups_activity_table.ajax.reload();
        }
        if ('{{ $tab == 'learners' }}') {
            groups_learners_table.ajax.reload();
        }
        if ('{{ $tab == 'courses' }}') {
            groups_courses_table.ajax.reload();
        }
    }

    $(document).on('click', '.deleteUser', function(event) {
        event.preventDefault();
        let groupId = $(this).data('id');
        let userId = $(this).data('user-id');

        let url = "{{ route('groups.removeUser', [':groupId', ':userId']) }}"
            .replace(':groupId', groupId)
            .replace(':userId', userId);
        let method = 'DELETE';

        Swal.fire({
            title: 'Are you sure?',
            text: 'You want to remove this Learner from the Group? Once removed, it cannot be recovered.',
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
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _method: method,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        show_success(response.message);
                        users_table.ajax.reload();
                    }
                });
            }
        });
    });

    $('#groups_learners_table tbody').on('click', 'button.toggle-details', function() {
        var tr = $(this).closest('tr');
        var row = groups_learners_table.row(tr);

        if (row.child.isShown()) {
            $('div.child-row.inner-sub-table', row.child()).fadeOut(700, function() {
                row.child.hide();
            });
            $(this).text('+');
        } else {
            let rowData = row.data();
            row.child(`<div class="child-row inner-sub-table">${rowData.details}</div>`).show();
            $('div.child-row.inner-sub-table', row.child()).hide().fadeIn(700);
            $(this).text('-');
        }
    });

    $('#groups_courses_table tbody').on('click', 'button.toggle-details', function() {
        var tr = $(this).closest('tr');
        var row = groups_courses_table.row(tr);

        if (row.child.isShown()) {
            $('div.child-row.inner-sub-table', row.child()).fadeOut(700, function() {
                row.child.hide();
            });
            $(this).text('+');
        } else {
            let rowData = row.data();
            row.child(`<div class="child-row inner-sub-table">${rowData.details}</div>`).show();
            $('div.child-row.inner-sub-table', row.child()).hide().fadeIn(700);
            $(this).text('-');
        }
    });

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
