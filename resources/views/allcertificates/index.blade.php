@extends('layouts.main')
@section('custom_style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endsection
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="common-wrap-box">
    <div class="dashboard-middle-wrapper certificate-sec-part">
        <div class="filter-flex-w">
            <div class="course-filter ceritificate-filter-section">
                {{-- <div class="all-filter-group multifilter w250">
                    <label for="filter_training_type" class="form-label"><i class="ti ti-adjustments"></i>Training Type</label>
                    <select name="filter_training_type" id="filter_training_type" class="form-select select2">
                        <option value="all">All</option>
                        <option value="1">Task Training</option>
                        <option value="2">Digital Task Training</option>
                        <option value="3">MSHA Training (MSHA)</option>
                        <option value="4">Schedule MSHA</option>
                        <option value="5">Industry Certificate</option>
                        <option value="6">ASARCO Certificate</option>
                    </select>
                </div>

                

                <div class="all-filter-group multifilter w250">
                    <label for="filter_expire" class="form-label"><i class="ti ti-adjustments"></i>Expired Type</label>
                    <select name="filter_expire_type" id="filter_expire_type" class="form-select select2">
                        <option value="all">All</option>
                        <option value="1">Valid</option>
                        <option value="2">This Month</option>
                        <option value="3">Next Month</option>
                        <option value="4">Expired</option>
                        <option value="5">Never</option>
                        <option value="6">Archived</option>
                    </select>
                </div>

                <div class="all-filter-group">
                    <label><i class="ti ti-adjustments"></i> Filter by Company</label>
                    <select name="filter_company[]" id="filter_company" class="form-control select2"
                        data-placeholder="Select Company">
                        <option value="all">All Companies</option>
                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}">{{ $company->name }}</option>
                        @endforeach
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

                <!-- <div class="addnew-certbtn">
                    <button type="button" class="table-sm-btn big-btn bluebg" id="applyFilter">
                        Apply
                    </button> 
                </div> -->
                <div class="rep-btn">
                    <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i
                            class="ti ti-file-export"></i> Export </button>
                </div>

                {{-- <div class="all-filter-group filter_task_type multifilter w250" style="display:none;">
                    <label for="filter_task_type" class="form-label"><i class="ti ti-adjustments"></i>MSHA Type</label>
                    <select name="filter_task_type" id="filter_task_type" class="form-select select2">
                        <option value="all">All</option>
                        <option value="1">New Minor Training (MSHA)</option>
                        <option value="2">Annual Refresher Training (MSHA)</option>
                    </select>
                </div> --}}
            </div>
            <!-- <div class="addnew-certbtn"><a href="" class="table-sm-btn big-btn bluebg"><i class="ti ti-plus"></i> Add
                    New Certificates</a></div> -->
        </div>
    </div>

    {{-- <div class="legend-bg">
        <div class="legend-item">
            <div class="legend-color-info green-gred-bg legend-red"></div> <!-- legend-red -->
            <span>Expired</span>
        </div>
        <div class="legend-item">
            <div class="legend-color-info black-gred-bg legend-orange"></div> <!-- legend-orange -->
            <span> This Months</span>
        </div>
        <div class="legend-item">
            <div class="legend-color-info blue-gred-bg legend-yellow"></div> <!-- legend-yellow -->
            <span> Next Month</span>
        </div>
        <div class="legend-item">
            <div class="legend-color-info greencolorbg legend-green"></div> <!-- legend-green -->
            <span>Valid/Never</span>
        </div>
        <div class="legend-item">
            <div class="legend-color-info gray-gred-bg"></div>
            <span>Archived</span>
        </div>
    </div> --}}

    <div class="dash-recent-activity">
        <div class="camp-tab-dark-color cer-table-sec commontable invoice-table tablesection">
            <table class="table" id="TaskTrainingCertificate">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Learner Name</th>
                        <th>Email</th>
                        <th>Learner Type</th>
                        <th>Type</th>
                        <th>Issue Date</th>
                        <th>Expiry Date</th>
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
    // $('#applyFilter').click(function() {
    //     task_training_certificate.ajax.reload();
    // });

    $('#to_filter_expire, #from_filter_expire, #filter_expire_type, #filter_training_type, #filter_task_type, #filter_company')
        .change(
            function() {
                task_training_certificate.ajax.reload();
            });

    $('#filter_training_type').change(function() {
        if ($(this).val() === '3') {
            $('.filter_task_type').show();
        } else {
            $('#filter_task_type').val('all').trigger('change');
            $('.filter_task_type').hide();
        }
    })

    let task_training_certificate = $('#TaskTrainingCertificate').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        responsive: true,
        info: false,
        lengthChange: false,
        pageLength: '{{ Config::get('custom.pagination_limit') }}',
        columnDefs: [{
            orderable: false,
            targets: 3
        }],
        ajax: {
            url: "{{ route('all_certificates.index') }}",
            data: function(d) {
                d.title = $('#title').val();
                d.filter_expire_type = $('#filter_expire_type').val();
                d.from_filter_expire = $('#from_filter_expire').val();
                d.to_filter_expire = $('#to_filter_expire').val();
                d.status = $('#status').val();
                d.filter_training_type = $('#filter_training_type').val();
                d.filter_task_type = $('#filter_task_type').val();
                d.filter_company = $('#filter_company').val();
            }
        },
        columns: [{
                data: 'title',
                name: 'title',
                searchable: true,
                orderable: true
            },
            {
                data: 'learner_name',
                name: 'learner_name',
                searchable: true,
                orderable: true
            },
            {
                data: 'email',
                name: 'email',
                searchable: true,
                orderable: true,
            },
            {
                data: 'learner_type',
                name: 'learner_type',
                searchable: true,
                orderable: false,
            },
            {
                data: 'type',
                name: 'type',
                searchable: true,
                orderable: true
            }, {
                data: 'issue_date',
                name: 'issue_date',
                searchable: true
            },
            {
                data: 'expiry_date',
                name: 'expiry_date',
                searchable: true
            }, {
                data: 'status',
                name: 'status',
                searchable: true
            }, {
                data: 'file_path',
                name: 'file_path',
            }
        ],
    });


    $(".datepicker").flatpickr({
        enableTime: true,
        disableMobile: "true",
        dateFormat: "Y-m-d",
        enableTime: false,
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
        var rowCount = task_training_certificate.rows({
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
        const params = task_training_certificate.ajax.params();
        params.length = -1;
        params.start = 0;

        $.ajax({
            url: task_training_certificate.ajax.url(),
            data: params,
            type: 'GET',
            success: function(res) {
                const $tempTable = $('<table id="temp-export-table" style="display:none;"></table>')
                    .appendTo('body');

                const tempDT = $tempTable.DataTable({
                    data: res.data,
                    columns: [{
                            data: 'title',
                            title: 'Title'
                        },
                        {
                            data: 'learner_name',
                            title: 'Learner Name'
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
                            data: 'type',
                            title: 'Type'
                        }, {
                            data: 'issue_date',
                            title: 'Issue Date'

                        },
                        {
                            data: 'expiry_date',
                            title: 'Expiry Date'
                        }, {
                            data: 'status',
                            title: 'status'
                        }
                    ],
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Task Training',
                        filename: 'Task Training -' + new Date().toISOString()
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
</script>
@endsection
