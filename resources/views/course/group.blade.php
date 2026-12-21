@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection
<div class="dashboard-middle-wrapper">
    <div class="justify-content-end text-end">
        <div class="col-lg-2 mb-4 ">
        </div>
    </div>
    <section class="page-content">
        @include('course.course_detail_top',$course)
        <div class="rep-tabs">
            <ul>
                <li><a href="{{ route('course.show', $course->id) }}"><i
                            class="ti ti-activity-heartbeat"></i>Status </a></li>
                <li><a href="{{ route('course.activity', $course->id) }}" ><i class="ti ti-user"></i> All Activity</a>
                </li>
                <li><a href="{{ route('course.group', $course->id) }}"  class="active"><i class="ti ti-user"></i> Group</a></li>

            </ul>
        </div>
        <div class="course-filter">
            <div>
                &nbsp;
            </div>
            <div class="rep-btn">
                <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel" style="display:none"><i
                        class="ti ti-file-export"></i> Export</button>
            </div>
        </div>
        <div class="dash-recent-activity">
            <div class="commontable tablesection invoice-table  oddeven-table camp-tab-dark-color">
                <table class="table" id="group_activity_table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Learners</th>
                            <th>Status</th>
                            {{-- <th>Actions</th> --}}

                        </tr>
                    </thead>
                    
                    <tbody>

                    </tbody>

                </table>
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
                    'rgb(3, 152, 85)',
                    'rgb(236, 147, 13)',
                    'rgb(138, 138, 138)',
                ],
                borderWidth: 1, // Slight border for a crisp look
                // hoverOffset: 20,
            }],
        }
    });
</script>

<script>
      let group_detail = $('#group_activity_table').DataTable({
        responsive: true,
        processing: true,
        "pageLength": '{{ Config::get('custom.pagination_limit')}}',
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        "language": {
            "paginate": {
                "previous": '<i class="ti ti-chevron-left"></i>', // Custom Previous Button
                "next": '<i class="ti ti-chevron-right"></i>' // Custom Next Button
            }
        },
        ajax: {
            url: "{{ route('course.getEnrolledGroup', $course->id) }}",
            data: function(d) {
                d.group_ids = $('select[name="filter_group[]"]')
                    .val(); // Pass selected group IDs as a parameter
            }
        },
        columns: [{
                data: 'group.name',
                name: 'group.name',
                searchable: true
            },
            {
                data: 'learners_count',
                name: 'learners_count',
                searchable: true
            },

            {
                data: 'status',
                name: 'status',
                searchable: true
            },
            // {
            //     data: 'action',
            //     name: 'action',
            //     orderable: false,
            //     searchable: false
            // },

        ],
        "buttons": [{
            extend: 'excel',
            text: 'Excel',
            className: "btn btn-datatable",
            filename: 'Course Groups ' + new Date().toISOString().slice(0, 10),
            title: 'Course Groups', // Set Title in Excel File
            attr: {
                'title': "Excel",
                'data-bs-toggle': 'tooltip'
            },
            exportOptions: {
                columns: [0, 1, 2]
            }
        }],
        drawCallback: function(settings) {
            let api = this.api();
            if (api.rows({
                    page: 'current'
                }).data().length === 0) {
                $('#noGroupsDiv').show();
                $('.course-table-group').hide();
            } else {
                $('#noGroupsDiv').hide();
                $('.course-table-group').show();
            }
        }
    });

     // Bind Export Button Click for download excel data
     $('#exportExcel').on('click', function() {
        group_detail.button('.buttons-excel').trigger();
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
</script>
@endsection
