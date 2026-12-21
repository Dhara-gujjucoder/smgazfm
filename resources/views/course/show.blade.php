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
        @include('course.course_detail_top', [
            'course' => $course,
            'allowedLearnerIds' => $allowedLearnerIds,
        ])

        <div class="common-wrap-box">
            <div class="rep-tabs w-fit-content">
                <ul>
                    <li><a href="{{ route('course.show', $course->id) }}" class="active"><i
                                class="ti ti-activity-heartbeat"></i>Status </a></li>
                    <li><a href="{{ route('course.activity', $course->id) }}"><i class="ti ti-user"></i> All Activity</a>
                    </li>
                    {{-- <li><a href="{{ route('course.group', $course->id) }}"><i class="ti ti-user"></i> Group</a></li> --}}

                </ul>
            </div>

            <div class="course-filter report_filter">
                @include('filters.date_range_filter')
                @include('filters.learner_filter', [
                    'learners' => $course->learners()->when(auth()->user()->hasRole('manager'), function ($q) use ($allowedLearnerIds) {
                            $q->whereIn('user_id', $allowedLearnerIds);
                        })->get(),
                ])
                @include('filters.group_filter', [
                    'groups' => $course->groups()->when(auth()->user()->hasRole('manager'), function ($q) use ($allowedGroupIds) {
                            $q->whereIn('groups.id', $allowedGroupIds);
                        })->get(),
                ])

                <div class="all-filter-group">
                    <label><i class="ti ti-adjustments"></i> Filter by Company</label>
                    <select name="filter_company" id="filter_company" class="form-control select2" onchange="applyfilters()"
                        data-placeholder="Select Groups">
                        <option value="all">All Company</option>
                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}" @if (request()->filter_company == $company->id) selected @endif>
                                {{ $company->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rep-btn">
                    <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i
                            class="ti ti-file-export"></i> Export</button>
                </div>
            </div>

            <div class="dash-recent-activity">
                <div class="commontable tablesection invoice-table  oddeven-table camp-tab-dark-color">
                    <table class="table" id="course_detail">
                        <thead>
                            <tr>
                                <th>Learner </th>
                                <th>Learner Type</th>
                                <th>Company</th>
                                <th>Status </th>
                                <th>Duration </th>
                                <th>Quiz </th>
                                <th>Last Activity </th>
                                <th>Action</th>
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
    const isManager = @json(auth()->user()->hasRole('manager'));
    const CourseChart = document.getElementById('CourseTime');
    const CourseTime = new Chart(CourseChart, {
        type: 'doughnut',
        options: {
            cutout: '82%', // Keeps the ring thin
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



    let course_detail = $('#course_detail').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        "language": {
            "paginate": {
                "previous": '<i class="ti ti-chevron-left"></i>', // Custom Previous Button
                "next": '<i class="ti ti-chevron-right"></i>' // Custom Next Button
            }
        },
        ajax: {
            url: "{{ route('course.show', $course->id) }}",
            data: function(d) {
                d.learner_ids = $('select[name="filter_learner[]"]')
                    .val();
                d.group_ids = $('select[name="filter_group[]"]')
                    .val(); // Pass selected group IDs as a parameter
                d.date_range = $('#filter_date_range').val();
                d.company_id = $('#filter_company').val();
            }
        },
        columns: [{
                data: 'user_id',
                name: 'user_id',
                searchable: true
            },

            // {
            //     data: 'phone',
            //     name: 'phone',
            //     searchable: true
            // },
            {
                data: 'learner_type',
                name: 'learner_type'
            },
            {
                data: 'company',
                name: 'company'
            },

            {
                data: 'status',
                name: 'status',
                searchable: true,
                orderable: false
            },
            {
                data: 'duration',
                name: 'duration',
                searchable: true
            },
            {
                data: 'quiz',
                name: 'quiz',
                searchable: true
            },
            {
                data: 'updated_at',
                name: 'updated_at',
                searchable: true
            },

            {
                data: null,
                className: "dt-control-custom",
                orderable: false,
                searchable: false,
                defaultContent: '<button class="btn btn-sm btn-outline-info toggle-details">+</button>',
            }

        ],
        drawCallback: function(settings) {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        },
        createdRow: function(row, data, dataIndex) {
            if (!data.details.trim()) {
                $(row).find('.toggle-details').remove(); // Remove button if no details exist
            }
        },
        // "buttons": [{
        //     extend: 'excel',
        //     text: 'Excel',
        //     className: "btn btn-datatable",
        //     filename: 'Course Status ' + new Date().toISOString().slice(0, 10),
        //     title: 'Course Status', // Set Title in Excel File
        //     attr: {
        //         'title': "Excel",
        //         'data-bs-toggle': 'tooltip'
        //     },
        //     exportOptions: {
        //         columns: [0, 1, 2, 3, 4]
        //     }
        // }]

    });

    // Bind Export Button Click for download excel data
    $('#exportExcel').on('click', function() {
        var rowCount = course_detail.rows({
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
        const params = course_detail.ajax.params();
        params.length = -1;
        params.start = 0;

        $.ajax({
            url: course_detail.ajax.url(),
            data: params,
            type: 'GET',
            success: function(res) {
                const $tempTable = $('<table id="temp-export-table" style="display:none;"></table>')
                    .appendTo('body');

                const tempDT = $tempTable.DataTable({
                    data: res.data,
                    columns: [{
                            data: 'user_id',
                            title: 'Learner'
                        },
                        {
                            data: 'email',
                            title: 'Email'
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
                            data: 'status_2',
                            title: 'Status'
                        },
                        {
                            data: 'duration',
                            title: 'Duration'
                        },
                        {
                            data: 'quiz',
                            title: 'Quiz'
                        },
                        {
                            data: 'updated_at',
                            title: 'Last Activity'
                        }
                    ],
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Course Status',
                        filename: 'Course Status -' + new Date().toISOString()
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

    });

    // for apply filters and reload datatable
    function applyfilters() {
        course_detail.ajax.reload();
    }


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
        let routeUrl = "{{ route('certificate.regenerateCertiandMail', [':id', ':type']) }}".replace(':id', id)
            .replace(':type', 'course');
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
