@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="dashboard-middle-wrapper">
    @include('learning-path.learning_path_detail_top', $learning_path)

    <div class="rep-tabs rep-tabs-main">
        <ul>
            <li><a href="{{ route('learning-path.show', $learning_path->id) }}" class="active"><i class="ti ti-activity-heartbeat"></i>Status</a></li>
            <li><a href="{{ route('learning-path.activity', $learning_path->id) }}"><i class="ti ti-user"></i>Activity</a></li>
            <li><a href="{{ route('learning-path.courses', $learning_path->id) }}"><i class="ti ti-school"></i>Courses</a>
            </li>
        </ul>
    </div>
</div>

<div class="common-wrap-box">
    <div class="course-filter report_filter">
        @include('filters.date_range_filter')
        @include('filters.learner_filter', ['learners' => $learning_path->learners])
        @include('filters.group_filter', ['groups' => $learning_path->groups])

        <div class="rep-btn">
            <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i
                    class="ti ti-file-export"></i> Export</button>
        </div>
    </div>
    <div class="dash-recent-activity">
        <div class="commontable tablesection invoice-table  oddeven-table camp-tab-dark-color">
            <table class="table" id="learning_path_table">
                <thead>
                    <tr>
                        <th>Learner</th>
                            <th>Learner Type</th>
                            <th>Company</th>
                        <th>Status</th>
                        <th>Duration</th>
                        <th>Date</th>
                        <th>Last activity</th>
                        <th></th>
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
    const isManager = @json(auth()->user()->hasRole('manager'));	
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
        learning_path_table.ajax.reload();
    }

    // Bind Export Button Click for download excel data
    $('#exportExcel').on('click', function() {
        var rowCount = learning_path_table.rows({ filter: 'applied' }).data().length;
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
        const params = learning_path_table.ajax.params();
        params.length = -1;
        params.start = 0;

        $.ajax({
            url: learning_path_table.ajax.url(),
            data: params,
            type: 'GET',
            success: function (res) {
                const $tempTable = $('<table id="temp-export-table" style="display:none;"></table>').appendTo('body');

                const tempDT = $tempTable.DataTable({
                    data: res.data,
                    columns: [
                        { data: 'user_id', title: 'Learner' },
                        { data: 'learner_type', title: 'Learner Type' },
                        { data: 'company', title: 'Company' },
                        { data: 'status_2', title: 'Status' },
                        { data: 'duration', title: 'Duration' },
                        { data: 'created_at', title: 'Date' },
                        { data: 'updated_at', title: 'Last Activity' }                  
                    ],
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Learning Path Status',
                        filename: 'Learning Path Status -' + new Date().toISOString().slice(0, 10),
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

    var learning_path_table = $('#learning_path_table').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        responsive: true,
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        processing: true,
        serverSide: true,
        order: [
            [3, 'DESC']
        ],
        ajax: {
            url: "{{ route('learning-path.show', ['learning_path' => $learning_path->id]) }}",
            data: function(d) {
                d.learner_ids = $('select[name="filter_learner[]"]')
                    .val();
                d.group_ids = $('select[name="filter_group[]"]')
                    .val(); // Pass selected group IDs as a parameter
                d.date_range = $('#filter_date_range').val();
            }
        },
        columns: [{
                data: 'user_id',
                name: 'user_id',
            },
            { data: 'learner_type', name: 'learner_type' },
            { data: 'company', name: 'company' },
      
            {
                data: 'status',
                name: 'status',
            },
            {
                data: 'duration',
                name: 'duration',
            },
            {
                data: 'created_at',
                name: 'created_at',
            },
            {
                data: 'updated_at',
                name: 'updated_at',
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
        //     filename: 'Learning Path Status ' + new Date().toISOString().slice(0, 10),
        //     title: 'Learning Path Status', // Set Title in Excel File
        //     attr: {
        //         'title': "Excel",
        //         'data-bs-toggle': 'tooltip'
        //     },
        //     exportOptions: {
        //         columns: [0, 1, 2, 3, 4]
        //     }
        // }],
        createdRow: function(row, data, dataIndex) {
            if (!data.details.trim()) {
                $(row).find('.toggle-details').remove(); // Remove button if no details exist
            }
        },
    });

        $('#learning_path_table tbody').on('click', 'button.toggle-details', function() {
        var tr = $(this).closest('tr');
        var row = learning_path_table.row(tr);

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
        let routeUrl = "{{route('certificate.regenerateCertiandMail', [':id', ':type'])}}".replace(':id', id).replace(':type', 'learning_path');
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
