@extends('layouts.main')
@section('custom_style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endsection
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="dashboard-middle-wrapper certificate-sec-part">
    <div class="mb-3">
        @include('learner.learner_profile_top', $learner)
    </div>
</div>

<div class="common-wrap-box certificate-sec-part">
    <!------------------------------------------------------------
        ******** Task Training  || Learning Certificate ********
    -------------------------------------------------------------->
    {{-- <div class="rep-tabs w-fit-content">
        <ul>
            <li><a href="{{ route('learner.certificates', $learner->id) }}"><i class="ti ti-activity-heartbeat"></i>Task
                    Training</a></li>
            <li><a href="{{ route('learner.learning_certificate', $learner->id) }}" class="active"><i
                        class="ti ti-file-certificate"></i>
                    Learning Certificate</a></li>
            <li><a href="{{ route('learner.archived_certificates', $learner->id) }}"><i
                      class="ti ti-file-certificate"></i>
                    Archived Certificates</a></li>
        </ul>
    </div> --}}

    <!------------------------------------------------------------
        ********** Export **********
    -------------------------------------------------------------->
    <div class="filter-flex-w">
        <div class="course-filter">
            {{-- <div class="all-filter-group multifilter w250">
                <label for="filter_expire" class="form-label"><i class="ti ti-adjustments"></i>Expired Type</label>
                <select name="filter_expire_type" id="filter_expire_type" class="form-select select2">
                    <option value="all">All</option>
                    <option value="1">Valid</option>
                    <option value="2">This Month</option>
                    <option value="3">Next Month</option>
                    <option value="4">Expired</option>
                </select>
            </div>

            <div class="all-filter-group trainig-sec">
                <label for="filter_expire" class="form-label">From Expire date</label>
                <input type="text" class="form-control d-block datepicker" id="from_filter_expire"
                    name="training_requirements_completed_date">
            </div>

            <div class="all-filter-group trainig-sec">
                <label for="filter_expire" class="form-label">To Expire date</label>
                <input type="text" class="form-control d-block datepicker" id="to_filter_expire"
                    name="training_requirements_completed_date">
            </div> --}}

            {{-- <div class="addnew-certbtn"><button type="button" class="table-sm-btn big-btn bluebg" id="applyFilter">
                    Apply
                </button>
            </div> --}}
            
            <div class="course-filter">
                <div class="rep-btn">
                    <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i
                            class="ti ti-file-export"></i> Export</button>
                </div>
            </div>
        </div>
        <!-- <div class="addnew-certbtn"><a href="" class="table-sm-btn big-btn bluebg"><i class="ti ti-plus"></i> Add
                New Certificates</a></div> -->
    </div>

    <!----------------------------------------
        ************* Search *************
    ------------------------------------------>
    <!-- <div class="certificate-filter-part">
        <div class="cert-filter-search">
            <label>Search:</label>
            <input type="search" class="dt-input" placeholder="Search...">
        </div>
    </div> -->


    {{-- <div class="legend-bg">
        <div class="legend-item">
            <div class="legend-color-info green-gred-bg"></div> <!-- legend-red -->
            <span>Expired</span>
        </div>
        <div class="legend-item">
            <div class="legend-color-info black-gred-bg"></div> <!-- legend-orange -->
            <span> This Month</span>
        </div>
        <div class="legend-item">
            <div class="legend-color-info blue-gred-bg"></div> <!-- legend-yellow -->
            <span> Next Month</span>
        </div>
        <div class="legend-item">
            <div class="legend-color-info greencolorbg"></div> <!-- legend-green -->
            <span>Valid/Never</span>
        </div>
    </div> --}}

    <!----------------------------------------
        ************* Datatable *************
    ------------------------------------------>

    <div class="dash-recent-activity">
        <div class="commontable tablesection invoice-table cer-table-sec camp-tab-dark-color">
            <table class="table" id="LearningCertificate">
                <thead>
                    <tr>
                        <th>Course</th>
                        <!-- <th>Learning Path</th> -->
                        <th>Date</th>
                        <th>Expire Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

</div>


@endsection
@section('script')
<script src="{{ asset('js/chart.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    $('#applyFilter').click(function() {
        learning_certificate.ajax.reload();
    });

    $(".datepicker").flatpickr({
        enableTime: true,
        disableMobile: "true",
        dateFormat: "Y-m-d",
        enableTime: false,
    });


    let learning_certificate = $('#LearningCertificate').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: false,
        lengthChange: false,
        pageLength: 10,
        columnDefs: [{
            orderable: false,
            targets: 3
        }],
        ajax: {
            url: "{{ route('learner.learning_certificate', $learner->id) }}",
            data: function(d) {
                d.title = $('#title').val();
                d.filter_expire_type = $('#filter_expire_type').val();
                d.from_filter_expire = $('#from_filter_expire').val();
                d.to_filter_expire = $('#to_filter_expire').val();
            }
        },
        columns: [{
                data: 'course_id',
                name: 'course_id',
                searchable: true
            },
            // {
            //     data: 'learning_path_id',
            //     name: 'learning_path_id',
            //     searchable: true
            // },
            {
                data: 'date',
                name: 'date',
                searchable: true
            },
            {
                data: 'expiry_date',
                name: 'expiry_date',
                searchable: true
            },
            {
                data: 'status',
                name: 'status',
                searchable: true
            },
             {
                data: 'certificate_path',
                name: 'certificate_path',
                searchable: true
            }
        ],
    });

    // Apply all filters and reload the datatable
    function applyfilters() {
        learning_certificate.ajax.reload();
    }

    // Bind Export Button Click for download excel data
    $('#exportExcel').on('click', function() {
        var rowCount = learning_certificate.rows({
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
        const params = learning_certificate.ajax.params();
        params.length = -1;
        params.start = 0;

        $.ajax({
            url: learning_certificate.ajax.url(),
            data: params,
            type: 'GET',
            success: function(res) {
                const $tempTable = $('<table id="temp-export-table" style="display:none;"></table>')
                    .appendTo('body');

                const tempDT = $tempTable.DataTable({
                    data: res.data,
                    columns: [{
                            data: 'course_id',
                            title: 'Courses'
                        },
                        // {
                        //     data: 'learning_path_id',
                        //     title: 'Learning Path'
                        // },
                        {
                            data: 'date',
                            title: 'Date',
                        },
                        {
                            data: 'expiry_date',
                            title: 'Expire Date',
                        },
                        {
                            data: 'status',
                            title: 'Status',
                        }
                    ],
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Learner Certificate',
                        filename: 'Learner Certificate -' + new Date().toISOString()
                            .slice(0, 10),
                        exportOptions: {
                            columns: ':visible'
                        },
                        // customize: function(xlsx) {
                        //     var sheet = xlsx.xl.worksheets['sheet1.xml'];
                        //     // Make header row (A1:D1) bold
                        //     $('row:eq(0) c', sheet).attr('s', '1');
                        // }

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
        let type = $(this).data('type');
        let routeUrl = "{{ route('certificate.regenerateCertiandMail', [':id', ':type']) }}".replace(':id', id)
            .replace(':type', type);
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
