@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="dashboard-middle-wrapper">
    <div class="mb-3">
        @include('learner.learner_profile_top', $learner)
    </div>
</div>

<div class="common-wrap-box">
    <div class="rep-tabs w-fit-content">
        <ul>
            <li><a href="{{ route('learners.show', $learner->id) }}" class="active"><i
                        class="ti ti-activity-heartbeat"></i>Status </a></li>
            <li><a href="{{ route('learner.activity', $learner->id) }}"><i class="ti ti-user"></i> All Activity</a></li>

        </ul>
    </div>

    <div class="course-filter">
        @include('filters.course_filter', $courses)
        <div class="rep-btn">
            <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i
                    class="ti ti-file-export"></i> Export</button>
        </div>
    </div>

    <div class="dash-recent-activity">
        <div class="commontable tablesection invoice-table  oddeven-table camp-tab-dark-color">
            <table class="table" id="learner_detail">
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Status</th>
                        <th>Duration</th>
                        <th>Quiz</th>
                        <th>Enrolled Date</th>
                        <th>Last Activity</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
@section('script')
<script src="{{ asset('js/chart.js') }}"></script>
<script>
    let learner_detail2 = $('#learner_detail').DataTable({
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
            url: "{{ route('learners.show', $learner->id) }}",
            data: function(d) {
                d.course_ids = $('select[name="filter_course[]"]')
                    .val(); // Pass selected group IDs as a parameter
            }
        },
        columns: [{
                data: 'course.title',
                name: 'course.title',
                searchable: true
            },

            // {
            //     data: 'phone',
            //     name: 'phone',
            //     searchable: true
            // },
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
                data: 'enroll_date',
                name: 'enroll_date',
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
        //     filename: 'Learner Status ' + new Date().toISOString().slice(0, 10),
        //     title: 'Learners Status', // Set Title in Excel File
        //     attr: {
        //         'title': "Excel",
        //         'data-bs-toggle': 'tooltip'
        //     },
        //     exportOptions: {
        //         columns: [0, 1, 2, 3, 4, 5]
        //     }
        // }]

    });

    $('#learner_detail tbody').on('click', 'button.toggle-details', function() {
        var tr = $(this).closest('tr');
        var row = learner_detail2.row(tr);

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

    // Apply all filters and reload the datatable
    function applyfilters() {
        learner_detail2.ajax.reload();
    }

    // Bind Export Button Click for download excel data
    $('#exportExcel').on('click', function() {
        var rowCount = learner_detail2.rows({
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
        const params = learner_detail2.ajax.params();
        params.length = -1;
        params.start = 0;

        $.ajax({
            url: learner_detail2.ajax.url(),
            data: params,
            type: 'GET',
            success: function(res) {
                const $tempTable = $('<table id="temp-export-table" style="display:none;"></table>')
                    .appendTo('body');

                const tempDT = $tempTable.DataTable({
                    data: res.data,
                    columns: [{
                            data: 'course.title',
                            title: 'Courses'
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
                            data: 'enroll_date',
                            title: 'Enrolled Date'
                        },
                        {
                            data: 'updated_at',
                            title: 'Last Activity'
                        }
                    ],
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Learner Status',
                        filename: 'Learner Status -' + new Date().toISOString()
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


    const Response = document.getElementById('ResponseTime');
    const ResponseTime = new Chart(Response, {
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


    // Handle select2 open event globally
    $(document).on('select2:open', function(e) {
        let selectElement = $(e.target); // Get the element that triggered the event
        console.log('Dropdown opened'); // Debugging log

        if (selectElement.parent().hasClass('report-selectbox')) {
            selectElement.parent().addClass("select-box-border");
        }
        // selectElement.parent().addClass("select-box-border");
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
