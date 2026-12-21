@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection
<div class="dashboard-middle-wrapper">
    <!-- <div class="justify-content-end text-end">
        <div class="col-lg-2 mb-4 ">
        </div>
    </div> -->
    <section class="page-content">
        @include('course.course_detail_top', $course)

        <div class="common-wrap-box">
            <div class="rep-tabs w-fit-content">
                <ul>
                    <li><a href="{{ route('course.show', $course->id) }}"><i class="ti ti-activity-heartbeat"></i>Status </a>
                    </li>
                    <li><a href="{{ route('course.activity', $course->id) }}" class="active"><i class="ti ti-user"></i> All
                            Activity</a>
                    </li>
                    {{-- <li><a href="{{ route('course.group', $course->id) }}"><i class="ti ti-user"></i> Group</a></li> --}}

                </ul>
            </div>
            <div class="course-filter">
                @include('filters.date_range_filter')
                @include('filters.learner_filter', ['learners' => $course->learners()->when(auth()->user()->hasRole('manager'), function ($q) use ($allowedLearnerIds) {
                                        $q->whereIn('user_id', $allowedLearnerIds);
                                    })->get()])
                @include('filters.group_filter', ['groups' => $course->groups()->when(auth()->user()->hasRole('manager'), function ($q) use ($allowedGroupIds) {
                                        $q->whereIn('groups.id', $allowedGroupIds);
                })->get()])
                <div class="rep-btn">
                    <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i class="ti ti-file-export"></i> Export</button>
                </div>
            </div>
            <div class="dash-recent-activity">
                <div class="commontable tablesection invoice-table  oddeven-table camp-tab-dark-color">
                    <table class="table" id="course_detail">
                        <thead>
                            <tr>
                                <th> </th>
                                <th>Learner </th>
                                <th>Learner Type</th>
                                <th>Company</th>
                                <th>Date </th>
                                <th>Duration </th>
                                {{-- <th>Total Lessons </th> --}}
                                <th>Quiz </th>
                                <th>Status </th>
                            </tr>
                        </thead>

                        <tbody>

                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
@section('script')
<script src="{{ asset('js/chart.js') }}"></script>

<script>
    const CourseChart = document.getElementById('CourseTime');
    const CourseTime = new Chart(CourseChart, {
        type: 'doughnut',
        options: {
            cutout: '87%', // Keeps the ring thin
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            let labels = ['Completed', 'Inprogress', 'Notstarted'];
                            let value = tooltipItem.raw;
                            return `${labels[tooltipItem.dataIndex]}: ${value}`;
                        }
                    }
                },
                legend: {
                    display: false // Hides the default legend if needed
                }
            }
        },
        data: {
            datasets: [{
                label: 'My First Dataset',
                data: @json([$progress->completed, $progress->in_progress, $progress->not_started]),
                backgroundColor: [
                    'rgb(22, 134, 83)',
                    'rgb(244, 161, 28)',
                    'rgb(107, 114, 128)',
                ],
                borderWidth: 1, // Slight border for a crisp look
                // hoverOffset: 20,
            }],
        }
    });
</script>

<script>
    const isManager = @json(auth()->user()->hasRole('manager'));	
    let course_detail = $('#course_detail').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        "order": [[0, 'desc']], 
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        "language": {
            "paginate": {
                "previous": '<i class="ti ti-chevron-left"></i>', // Custom Previous Button
                "next": '<i class="ti ti-chevron-right"></i>' // Custom Next Button
            }
        },
        ajax: {
            url: "{{ route('course.activity', $course->id) }}",
            data: function(d) {
                d.date_range = $('#filter_date_range').val();
                d.learner_ids = $('select[name="filter_learner[]"]')
                    .val();
                d.group_ids = $('select[name="filter_group[]"]')
                    .val(); // Pass selected group IDs as a parameter
            }
        },
        columns: [{
                data: 'id',
                name: 'id',
                visible: false,
                exportable: false,
                searchable: false,
            },
            {
                data: 'user.name',
                name: 'user.name'
            },
            { data: 'learner_type', name: 'learner_type' },
            { data: 'company', name: 'company' },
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
                data: 'completion',
                name: 'completion'
            }

        ],
        // "buttons": [{
        //     extend: 'excel',
        //     text: 'Excel',
        //     className: "btn btn-datatable",
        //     filename: 'Course Activity ' + new Date().toISOString().slice(0, 10),
        //     title: 'Course Activity', // Set Title in Excel File
        //     attr: {
        //         'title': "Excel",
        //         'data-bs-toggle': 'tooltip'
        //     },
        //     exportOptions: {
        //         columns: [1, 2, 3, 4, 5]
        //     }
        // }]

    });

    // for apply filters and reload datatable
    function applyfilters() {
        course_detail.ajax.reload();
    }


    // Bind Export Button Click for download excel data
    $('#exportExcel').on('click', function() {
        var rowCount = course_detail.rows({ filter: 'applied' }).data().length;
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
        const params = course_detail.ajax.params();
        params.length = -1;
        params.start = 0;

        $.ajax({
            url: course_detail.ajax.url(),
            data: params,
            type: 'GET',
            success: function (res) {
                const $tempTable = $('<table id="temp-export-table" style="display:none;"></table>').appendTo('body');

                const tempDT = $tempTable.DataTable({
                    data: res.data,
                    columns: [
                        { data: 'user.name', title: 'Learner' },
                        { data: 'learner_type', title: 'Learner Type' },
                        { data: 'company', title: 'Company' },
                        { data: 'date', title: 'Date' },
                        { data: 'session_time', title: 'Duration' },
                        // { data: 'lesson', title: 'Lesson' },
                        { data: 'quiz', title: 'Quiz' }, 
                        { data: 'completion_2', title: 'Status' }                        
                    ],
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Course Activity',
                        filename: 'Course Activity -' + new Date().toISOString().slice(0, 10),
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

    $('#course_detail tbody').on('click', 'button.toggle-details', function() {
        var tr = $(this).closest('tr');
        var row = course_detail.row(tr);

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
