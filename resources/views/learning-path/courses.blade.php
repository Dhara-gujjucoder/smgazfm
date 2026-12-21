@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="dashboard-middle-wrapper">
    @include('learning-path.learning_path_detail_top', $learning_path)

    <div class="rep-tabs rep-tabs-main">
        <ul>
            <li><a href="{{ route('learning-path.show', $learning_path->id) }}"><i class="ti ti-activity-heartbeat"></i>Status</a></li>
            <li><a href="{{ route('learning-path.activity', $learning_path->id) }}"><i class="ti ti-user"></i>Activity</a></li>
            <li><a href="{{ route('learning-path.courses', $learning_path->id) }}" class="active"><i class="ti ti-school"></i>Courses</a>
            </li>
        </ul>
    </div>
</div>

<div class="common-wrap-box">
    <div class="course-filter float-end">
        <div class="rep-btn">
            <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i class="ti ti-file-export"></i>Export</button>
        </div>
    </div> 
    <div class="dash-recent-activity">
        <div class="commontable tablesection invoice-table  oddeven-table camp-tab-dark-color">
            <table class="table" id="course">
                <thead>
                    <tr>
                        <th>Courses Title</th>
                        {{-- <th>Total Lessons</th> --}}
                        <th>Avg Duration</th>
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
    const LearningPathChart = document.getElementById('LearningPathTime');
    const CourseTime = new Chart(LearningPathChart, {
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


    // Apply all filters and reload the datatable
    function applyfilters() {
        learner_detail2.ajax.reload();
    }

    // Bind Export Button Click for download excel data
    $('#exportExcel').on('click', function() {
        var rowCount = course_table.rows({ filter: 'applied' }).data().length;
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
            success: function (res) {
                const $tempTable = $('<table id="temp-export-table" style="display:none;"></table>').appendTo('body');

                const tempDT = $tempTable.DataTable({
                    data: res.data,
                    columns: [
                        { data: 'course.title', title: 'Courses Title' },
                        // { data: 'lesson_count', title: 'Lessons' },
                        { data: 'avg_duration', title: 'Average Duration' }                    
                    ],
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Learning Path Courses',
                        filename: 'Learning Path Courses -' + new Date().toISOString().slice(0, 10),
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

    // Handle select2 open event globally
    $(document).on('select2:open', function(e) {
        let selectElement = $(e.target); // Get the element that triggered the event
        console.log('Dropdown opened'); // Debugging log

        if (selectElement.parent().hasClass('report-selectbox')) {
            selectElement.parent().addClass("select-box-border");
        }
        // selectElement.parent().addClass("select-box-border");
    });

    var course_table = $('#course').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        //"searching": false, // Hide search box
        responsive: true,
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        processing: true,
        serverSide: true,
        rowReorder: {
            dataSrc: 'sequence', // Use 'sequence' for reordering
            // editor: editor
        },

        ajax: {
            url: "{{ route('learning-path.courses', ['learning_path' => $learning_path->id]) }}",
            data: function(d) {
                d.include_removed = true; // Add your parameter here
            }
        },
        columns: [{
                data: 'course_title',
                name: 'course_title',
                searchable: true
            },
            // {
            //     data: 'lesson_count',
            //     name: 'lesson_count',
            //     searchable: false
            // },
            {
                data: 'avg_duration',
                name: 'avg_duration',
                searchable: false
            },
            // {
            //     data: 'action',
            //     name: 'action',
            //     orderable: false,
            //     searchable: false
            // },
        ],
        // "buttons": [{
        //     extend: 'excel',
        //     text: 'Excel',
        //     className: "btn btn-datatable",
        //     filename: 'Learning Path Courses ' + new Date().toISOString().slice(0, 10),
        //     title: 'Learning Path Courses', // Set Title in Excel File
        //     attr: {
        //         'title': "Excel",
        //         'data-bs-toggle': 'tooltip'
        //     },
        //     exportOptions: {
        //         columns: [0, 1, 2]
        //     }
        // }]

    });
</script>
@endsection
