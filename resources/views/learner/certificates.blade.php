@extends('layouts.main')
@section('custom_style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="{{ asset('css/msha_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/msha_form_responsive.css') }}">
@endsection
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="dashboard-middle-wrapper certificate-sec-part">
    {{-- @include('learner.learner_profile_top', $learner) --}}

    <div class="mb-3">
        <div
            class="learner-user-profile new-status-boxbg cls-learner-profile-box learner-report-box
                {{ learner_profile_box_color($certificate_status, $learner->hasRole('learner')) }} ">

            <div class="profile_info">
                <div class="pro-box-flex">
                    <div class="learner-pro-img"><img src="{{ getProfileImage($learner->profile_path, $learner->name) }}"
                            alt="{{ $learner->name }}"></div>

                    <h6>{{ $learner->name }}</h6>
                    {{-- <p>{{ $learner->email }}</p> --}}
                    <span class="profile-info-details">
                        @if ($learner->learner_type == '2')
                            <i class="ti ti-id"></i>
                            {{ $learner->payroll_id }}
                        @else
                            <i class="ti ti-mail"></i>
                            {{ $learner->email }}
                        @endif
                    </span>

                    @if ($learner->trashed())
                        <div class='cls-profile-status cls-profile-delete'>Deleted</div>
                    @endif
                    @if ($learner->status == 0)
                        <div class="cls-inactive-details">
                            <div class='cls-profile-status'>Inactive</div>
                            <div class="cls-inactive-date">
                                {{ optional($learner->learner_deactive_history()->orderBy('inactive_date', 'desc')->first())->inactive_date
                                    ? \Carbon\Carbon::parse(
                                        optional($learner->learner_deactive_history()->orderBy('inactive_date', 'desc')->first())->inactive_date,
                                    )->format('d M Y')
                                    : '' }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            <div class="progress-cls quiz-cls">
                <div class="cources-cls">
                    <div class="box-widht-50 left-chart">
                        <div class="chart-container">
                            <canvas id="ResponseTime"></canvas>
                            <div class="chart-center-position">
                                <div class="chart-pers"> {{ $total }} </div>
                                <div class="chart-cource">Certificates</div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="status-cls">
                    <h6>Certificate status</h6>
                    <ul class="answer-cls">

                        <li>
                            <div class="cou-pro-color   green-gred-bg"></div>
                            <span> <strong>{{ $expired }}</strong> Expired</span>
                        </li>

                        <li>
                            <div class="cou-pro-color black-gred-bg"></div>
                            <span> <strong> {{ $expire_in_this_month }}</strong> This Month</span>
                        </li>
                        <li>
                            <div class="cou-pro-color blue-gred-bg"></div>
                            <span> <strong>{{ $expire_in_next_month }}</strong> Next Month</span>
                        </li>
                        <li>
                            <div class="cou-pro-color greencolorbg"></div>
                            <span><strong> {{ $expire_never }}</strong> Valid/Never</span>
                        </li>

                    </ul>
                </div>
            </div>
            <div class="reporting-box col-pl">
                <div class="cour-rep-flex">
                    <h2>{{ $total_valid }}%</h2>
                    <div class="ch-report"><span class="redbg"><i class="ti ti-clock-hour-4"></i> Total valid</span></div>
                </div>
            </div>
            <div class="badge-grp ms-auto d-flex flex-column gap-2">
                @if ($learner->learner_type !== null)
                    <span
                        class="badge {{ strtolower($learner->learner_type_text) }}">{{ $learner->learner_type_text }}</span>
                @endif
            </div>
        </div>

        <div class="cls-learner-report">
            <ul>
                <li
                    class="{{ request()->routeIs('learners.show') || request()->routeIs('learner.activity') ? 'cls-active' : '' }}">
                    <a href="{{ route('learners.show', $learner->id) }}"><i class="ti ti-file-search"></i>Analysis</a>
                </li>
                    <li class="{{ request()->routeIs('learner.training_report') ? 'cls-active' : '' }}">
                        <a href="{{ route('learner.training_report', $learner->id) }}"><i class="ti ti-file-analytics"></i>
                            Training Report</a>
                    </li>
                    <li
                        class="{{ request()->routeIs('learner.certificates') || request()->routeIs('learner.learning_certificate') || request()->routeIs('learner.archived_certificates') ? 'cls-active' : '' }}">
                        <a href="{{ route('learner.certificates', $learner->id) }}"><i class="ti ti-certificate"></i>
                            Certificates</a>
                    </li>
                    @if ($learner->learner_type != 2 || $learner->resource_document_learner()->exists())
                    <li class="{{ request()->routeIs('learner.documents') ? 'cls-active' : '' }}">
                        <a href="{{ route('learner.documents', $learner->id) }}"><i class="ti ti-bookmarks"></i>
                            Documents</a>
                    </li>
                    @endif
                <!-- @if ($learner->hasRole('learner')) -->
                <!-- @endif -->
            </ul>
        </div>
    </div>
</div>

<div class="common-wrap-box certificate-sec-part">
    <div class="rep-tabs w-fit-content">
        <ul>
            <li><a href="{{ route('learner.certificates', $learner->id) }}" class="active"><i
                        class="ti ti-activity-heartbeat"></i>Task Training</a></li>
            <li><a href="{{ route('learner.learning_certificate', $learner->id) }}"><i
                        class="ti ti-file-certificate"></i>
                    Learning Certificate</a></li>
            <li><a href="{{ route('learner.archived_certificates', $learner->id) }}"><i
                        class="ti ti-file-certificate"></i>
                    Archived Certificates</a></li>
        </ul>
    </div>

    <div class="filter-flex-w">
        <div class="course-filter">
            <!-- @include('filters.course_filter', $courses) -->
            <div class="all-filter-group multifilter w250">
                <label for="filter_expire" class="form-label"><i class="ti ti-adjustments"></i>Expired Type</label>
                <select name="filter_expire_type" id="filter_expire_type" class="form-select select2">
                    <option value="all">All</option>
                    <option value="1">Valid</option>
                    <option value="2">This Month</option>
                    <option value="3">Next Month</option>
                    <option value="4">Expired</option>
                    <option value="5">Never</option>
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
            </div>

            <div class="addnew-certbtn"><button type="button" class="table-sm-btn big-btn bluebg" id="applyFilter">
                    Apply
                </button></div>
            <div class="rep-btn">
                <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i
                        class="ti ti-file-export"></i> Export </button>
            </div>
        </div>
        <div class="addnew-certbtn"><a href="javascript:void(0)" class="table-sm-btn big-btn bluebg"
                data-bs-toggle="modal" data-bs-target="#addNewCertificate"><i class="ti ti-plus"></i> Add
                New Certificates</a></div>
    </div>

    <div class="legend-bg">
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
    </div>

    {{-- <div class="dash-recent-activity ">
        <div class="certi-sec">
            <div class="cer-table-sec camp-tab-dark-color"> --}}


    <div class="dash-recent-activity">
        <div class="camp-tab-dark-color cer-table-sec commontable invoice-table tablesection pb-0">
            <table class="table" id="TaskTrainingCertificate">
                <thead>
                    <tr>
                        <th hidden>ID</th>
                        <th>Title</th>
                        <!-- <th>Task</th>
                        <th>Other Type</th> -->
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

<div class="modal fade" id="addNewCertificate" tabindex="-1" aria-hidden="true"
    aria-labelledby="addNewCertificateLabel" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable custom-modal-width-set">
        <div class="modal-content">
            <form id="certificateForm">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="cancelTrainingLabel">Add New Certificate</h5>
                            <span>Upload the certificates for the learner.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close add-cert-close" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="learner_id" id="learner_id" value="{{ $learner->id }}">
                    <div class="mb-3">
                        <div class="status-radio">
                            <div class="form-check radio-div">
                                <input type="radio" name="learner_cert_type" value="1" id="chkTask"
                                    class="form-check-input" checked>
                                <label for="chkTask" class="form-check-label">Task training </label>
                            </div>
                            <div class="form-check radio-div">
                                <input type="radio" name="learner_cert_type" value="2" id="chkMSHA"
                                    class="form-check-input">
                                <label for="chkMSHA" class="form-check-label">Digital Task Training
                                    <!--MSHA training--></label>
                            </div>
                            <div class="form-check radio-div">
                                <input type="radio" name="learner_cert_type" value="3" id="chkMiner"
                                    class="form-check-input">
                                <label for="chkMiner" class="form-check-label"> <!--New miner & refresher
                                    training--> MSHA Training</label>
                            </div>

                            <div class="form-check radio-div">
                                <input type="radio" name="learner_cert_type" value="5" id="chkIndustry"
                                    class="form-check-input">
                                <label for="chkIndustry" class="form-check-label">Industry Certificate</label>
                            </div>
                            <span class="text-danger error-text status_error"></span>
                        </div>
                    </div>

                    <div class="task_training_cert_div">
                        <div class="upload-mb ">
                            <div class="msha_form mb-2 certificate_form">
                                <label class="form-label">Certificate<span>*</span></label>
                                <div
                                    class="browser-file-bor form-input-icon browserbox p-3 text-center justify-content-center">
                                    <div class="user-profile">
                                        <div id="uploadzip-conv-browser" class="file-img-prev1">
                                            <img src="{{ asset('images/upload-icon.svg') }}" alt="">
                                        </div>
                                        <div class="uploadOuter">
                                            <div class="photo-text-cover"> Drag & drop or click to upload
                                            </div>
                                            <p style="font-size: 12px; color: #7f8c8d; margin-top: -2px;">
                                                Supported formats: PDF, DOC, DOCX, JPG, JPEG, PNG
                                            </p>
                                            <p style="font-size: 12px; color: #7f8c8d; margin-top: -2px;">
                                                Maximum file size:
                                                {{ config('custom.document_max_size', 10) }} MB
                                            </p>
                                        </div>
                                    </div>
                                    <span class="dragBox">
                                        <input type="file" id="certificateInput" class="form-control">
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="msha_cert_div" style="display: none;">
                        <div
                            class="browser-file-bor form-input-icon browserbox p-3 justify-content-center msha-form-adjust">
                            <label class="form-label">Digital 5000-23 form <!-- MSHA 5000-23 Certificate--></label>
                            <button type="button" class="table-sm-btn mb-2 big-btn bluebg" data-bs-toggle="modal"
                                data-bs-target="#Mshamodal" id="openMSHAModal"><i class="ti ti-plus"></i> <!--Add
                                MSHA--> Create New Certificate</button>
                        </div>
                        <div class="note-box"><strong>Note: </strong>Allow camera and location access for get
                            live
                            location</div>
                    </div>
                    <div id="certificate_error" class="invalid-feedback"></div>
                    <div id="certificatePreview" class="upload-file-progressbar mb-2" style="margin-top:20px;"></div>

                    <div class="form-setting" id="certificate_title">
                        <label for="training_title">Title<span>*</span></label>
                        <input type="text" class="form-control d-block" name="title" id="certificatetitle"
                            placeholder="Title" value="{{ old('title') }}">
                        <div id="title_error" class="invalid-feedback"></div>
                    </div>
                    <div class="form-setting" id="task_management_ids">
                        <label for="task_management_id">Task<span>*</span></label>
                        <select name="task_id" id="task_management_id" class="form-control select2">
                            <option value="">Select</option>

                            @foreach ($tasks as $task)
                                <optgroup label="{{ $task->title }}">
                                    </option>
                                    @foreach ($task->subLocations as $child)
                                        <option value="{{ $child->id }}">
                                            {{ $child->title }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach

                        </select>
                        <div id="task_management_id_error" class="invalid-feedback"></div>
                    </div>

                    <div class="form-setting" id="type_ids">
                        <label for="other_training_id">Type<span>*</span></label>
                        <select name="type_id" id="other_training_id" class="form-control select2">
                            <option value="">Select</option>
                            <option value="1">New Miner Training</option>
                            <option value="2">Annual Refresher Training</option>
                        </select>
                        <div id="other_training_id_error" class="invalid-feedback"></div>

                    </div>

                    <div class="form-setting">
                        <label for="training_title">Issue Date<span>*</span></label>
                        <input type="text" class="form-control d-block datepicker" name="cert_issue_date"
                            id="cert_issue_date" placeholder="Select Date" value="{{ date('Y-m-d') }}">
                        <div id="cert_issue_date_error" class="invalid-feedback"></div>

                    </div>
                    <div class="form-setting">
                        <label for="training_title">Expiry Date</label>
                        <input type="text" class="form-control d-block datepicker" name="cert_expiry_date"
                            id="cert_expiry_date" placeholder="Select Date" value="">
                        <div id="cert_expiry_date_error" class="invalid-feedback"></div>
                        <div class="note-box"><strong>Note: </strong>Leave the expiration date empty if the certificate
                            should never expire. </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="bntsize table-sm-btn big-btn blackbg add-cert-close">Cancel</button>
                    <button type="button" class="bntsize table-sm-btn big-btn bluebg" id="uploadCertificate">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MSHA pop-up Model -->
<div class="modal fade addmsha-popup-modal certificate-training-popup" id="Mshamodal" tabindex="-1"
    data-bs-backdrop="static" aria-labelledby="MshaLabel" aria-hidden="true" data-bs-keyboard="false"
    @if (!empty($selected_room_id) || !empty($selected_instructor_ids) || request('training_id'))
        data-training_id="{{ request('training_id') }}"
        data-room_id="{{ $selected_room_id ?? '' }}"
        data-instructor_ids="{{ implode(',', $selected_instructor_ids ?? []) }}"
    @endif
>
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo"><img
                            src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                            alt="">
                    </div>
                    <div class="modal-main-title">
                        <h5 class="modal-title" id="MshaLabel">MSHA 5000-23 forms</h5>
                        <span></span>
                    </div>
                </div>
                <button type="button" class="btn-close mshaClose" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @include('training.msha_form', [
                    'learner' => $learner,
                    'msha_form_setting' => $msha_form_setting,
                    'msha_checkbox_fields' => $msha_checkbox_fields,
                    'mine_location' => $learner?->parent_location?->mine_location ?? '',
                    'msha_training_types' => $msha_training_types ?? collect(),
                    'tasks' => $tasks ?? collect(),
                    'locations' => $locations ?? collect(),
                    'instructors' => $instructors ?? collect(),
                    'selected_room_id' => $selected_room_id ?? null,
                    'selected_instructor_ids' => $selected_instructor_ids ?? [],
                ])
            </div>
        </div>
    </div>
</div>

<!--  popup  -->
<div class="modal fade addlearner-popup-inner" id="adminModal" tabindex="-1" aria-hidden="true"
    aria-labelledby="adminModalLabel" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <form id="learnerForm">
            <div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo"><img
                            src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                            alt="">
                    </div>
                    <div class="modal-main-title">
                        <h5 class="modal-title" id="adminModalLabel">Add Signature</h5>
                    </div>
                </div>
                <button type="button" class="btn-close cancelSignature" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                    @csrf
                    <input type="hidden" name="learner_id" id="learner_id">
                    <canvas class="signature-pad-modal" width="620" height="150"
                        style="background-color: #ffffff; border: 1px solid #ccc;   border-radius: 8px;"></canvas>
            </div>
                    <div class="modal-footer">
                        <button type="submit" class="bntsize table-sm-btn big-btn blackbg"
                            id="submitBtn">Save</button>
                        <button type="button" class="bntsize table-sm-btn big-btn redbg cancelSignature"
                            data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
        </div>
    </div>
</div>

@endsection
@section('script')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script src="{{ asset('js/chart.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    $('#applyFilter').click(function() {
        task_training_certificate.ajax.reload();
    });

    let task_training_certificate = $('#TaskTrainingCertificate').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: false,
        lengthChange: false,
        pageLength: 10,
        responsive: true,
        columnDefs: [{
            orderable: false,
            targets: 3
        }],
        order: [
            [0, 'desc']
        ],
        ajax: {
            url: "{{ route('learner.certificates', $learner->id) }}",
            data: function(d) {
                d.title = $('#title').val();
                d.filter_expire_type = $('#filter_expire_type').val();
                d.from_filter_expire = $('#from_filter_expire').val();
                d.to_filter_expire = $('#to_filter_expire').val();
                d.status = $('#status').val();

                d.listing_type = 'learner_certificate_listing';

            }
        },
        columns: [{
                data: 'id',
                name: 'id',
                searchable: false,
                orderable: true,
                visible: false
            },
            {
                data: 'title',
                name: 'title',
                searchable: true,
                orderable: true
            },
            /*{
                data: 'task_id',
                name: 'task_id',
                searchable: true,
                orderable: true
            },
            {
                data: 'type_id',
                name: 'type_id',
                searchable: true,
                orderable: true
            },*/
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

    const Response = document.getElementById('ResponseTime');
    var expire_in_this_month = @json($expire_in_this_month);
    var expire_in_next_month = @json($expire_in_next_month);
    var expired = @json($expired);
    var expire_never = @json($expire_never);
    const ResponseTime = new Chart(Response, {
        type: 'doughnut',
        options: {
            cutout: '82%', // Keeps the ring thin
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            let labels = ['This Month', 'Next Month', 'Expired',
                                'Valid/Never'
                            ];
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
                data: [
                    expired,
                    expire_in_this_month,
                    expire_in_next_month,
                    expire_never
                ],
                backgroundColor: [
                    'rgb(217, 45, 32)', //red
                    'rgb(232, 117, 22)', //orange   
                    'rgb(244, 161, 28)', //yellow
                    'rgb(22, 134, 83)' //valid,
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


    $(document).ready(function() {
        $('#certificate_title').hide();
        $('#type_ids').hide();

        // Auto-open Add Certificate / MSHA modals when linked from Manually Certificates
        var params = new URLSearchParams(window.location.search);
        var openAddCert = params.get('open_add_cert');
        var certType = params.get('cert_type');
        var openMsha = params.get('open_msha');
        var scheduleTrainingId = params.get('training_id');
        var scheduleLearnerPivotId = params.get('training_schedule_learner_id');

        if (scheduleTrainingId) {
            $('#addNewCertificate').attr('data-training_id', scheduleTrainingId);
            $('#Mshamodal').attr('data-training_id', scheduleTrainingId);
            @if (!empty($selected_room_id))
                $('#Mshamodal').attr('data-room_id', '{{ $selected_room_id }}');
            @endif
            @if (!empty($selected_instructor_ids))
                $('#Mshamodal').attr('data-instructor_ids', '{{ implode(',', $selected_instructor_ids) }}');
            @endif
        }
        if (scheduleLearnerPivotId) {
            $('#addNewCertificate').attr('data-training_schedule_learner_id', scheduleLearnerPivotId);
            $('#Mshamodal').attr('data-learner_id', scheduleLearnerPivotId);
            $('#Mshamodal').attr('data-training_schedule_learner_id', scheduleLearnerPivotId);
        }

        if (openAddCert === '1') {
            if (certType) {
                $('input[name="learner_cert_type"][value="' + certType + '"]').prop('checked', true)
                    .trigger('change');
            }

            $('#addNewCertificate').modal('show');

            if (openMsha === '1') {
                $('#addNewCertificate').one('shown.bs.modal', function() {
                    setTimeout(function() {
                        // Same setup as #openMSHAModal click (signatures init, form reset)
                        prepareMshaModalForOpen();
                        $('#Mshamodal').one('shown.bs.modal', function() {
                            // Re-init after modal is visible so canvas has real size
                            initSign('msha_learner');
                            initSign('trainer');
                        });
                        $('#Mshamodal').modal('show');
                    }, 200);
                });
            }

            if (window.history && window.history.replaceState) {
                var cleanUrl = window.location.pathname + window.location.hash;
                window.history.replaceState({}, document.title, cleanUrl);
            }
        }
    })

    $(document).on('change', 'input[name="learner_cert_type"]', function(e) {
        e.preventDefault();
        let type = $('input[name="learner_cert_type"]:checked').val();
        $('#certificate_title').hide();
        $('.task_training_cert_div').hide();
        $('.msha_cert_div').hide();


        if (type == 1) {
            $('#certificate_title').hide();
            $('#task_management_ids').show();
            $('.task_training_cert_div').show();
            $('#type_ids').hide();
        } else if (type == 3) {
            $('#certificate_title').hide();
            $('#task_management_ids').hide();
            $('.task_training_cert_div').show();
            $('#type_ids').show();
        } else if (type == 2) {
            $('#certificate_title').show();
            $('#task_management_ids').hide();
            $('.msha_cert_div').show();
            $('#type_ids').hide();
        }else if (type == 5){
            $('#certificate_title').show();
            $('#task_management_ids').hide();
            $('.task_training_cert_div').show();
            $('.msha_cert_div').hide();
            $('#type_ids').hide();
        } else {
            $('#certificate_title').hide();
            $('#task_management_ids').hide();
            $('.task_training_cert_div').hide();
            $('.msha_cert_div').hide();
            $('#type_ids').hide();
        }


        // if (type == 1 || type == 3) {
        //     $('.task_training_cert_div').show();
        // } else if (type == 2) {
        //     $('.msha_cert_div').show();
        // }

    });

    /* =========================================================
           CERTIFICATE
        ========================================================= */
    let certificateFile = null;
    let certProgress = {};
    const allowedExt = [
        'pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'heic', 'heif'
    ];

    const maxSize = {{ config('custom.document_max_size', 10) }} * 1024 * 1024;
    const validateFile = file => {
        const ext = file.name.split('.').pop().toLowerCase();
        if (!allowedExt.includes(ext)) return `${file.name} (invalid type)`;
        if (file.size > maxSize) return `${file.name} (too large)`;
        return null;
    };


    function renderCertificate(file, downloadUrl = null, msha_form_id = null) {
        const key = 'cert_' + (file.name || 'existing') + '_' + (file.size || 1);
        const barId = 'cert_' + btoa(key).replace(/\W/g, '');
        const isExisting = !!downloadUrl;
        const baseUrl = "{{ url('/') }}";

        $('#msha_form_id').val(msha_form_id);

        certProgress[key] = isExisting ? 100 : 0;
        if (isExisting) {
            $('#certificatePreview').html(`
                    <div class="upload-PLR">
                        <div class="up-session-box up-editedFileBox">
                            <div class="up-file-icon-large text-uppercase ${getExtension(downloadUrl)}">${getExtension(downloadUrl)} <div class="up-file-size"></div></div>
                            <div class="up-session-content">
                                <h3 class="up-session-title">${file.name}</h3>
                            </div>
                            <div class="download-trash-icon">
                                <a href="${downloadUrl}" target="_blank" class="text-primary"><button type="button" class="up-download-btn download-file-bg"><i
                                        class="ti ti-download"></i></button></a>
                                <button class="up-download-btn remove-cert" data-key="${key}" data-msha_form_id="${msha_form_id}"><i
                                        class="ti ti-x"></i></button>
                            </div>
                        </div>
                    </div>
               `);
        } else {
            $('#certificatePreview').html(`
                    <div class="file-item-PLR">
                        <div class="file-item">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <small>${file.name}</small>
                                <div>${isExisting  ? `<a href="${baseUrl}/storage/${downloadUrl}" target="_blank" class="text-primary me-2"><i class="ti ti-download"></i></a>`
                                            : ''}<button type="button" class="remove-cert" data-key="${key}" data-msha_form_id="${msha_form_id}" style="color:red"> <i class="ti ti-x"></i></button>
                                </div>
                            </div>
                            <div class="progress mt-1">
                                <div id="${barId}"  class="progress-bar bg-info" style="width:${isExisting ? '100%' : '0%'}">
                                    ${isExisting ? '100%' : '0%'}
                                </div>
                            </div>
                        </div>
                    </div>
                `); // Store new certificate file
            /*  Animate ONLY for new certificate */
            animateProgress(barId, certProgress, key);
        }
        $('#certificate, #certificate_error').removeClass('is-invalid').hide();

    }


    function getExtension(downloadUrl) {
        return downloadUrl
            .split('.')
            .pop()
            .split('?')[0];
    }

    $('#certificateInput').on('change', function() {
        const file = this.files[0];
        if (!file) return;

        // clear previous error
        $('#certificate, #certificate_error').removeClass('is-invalid').hide();

        const err = validateFile(file);
        if (err) {
            showError('certificate', err);
            this.value = '';
            return;
        }

        // replace existing certificate
        certificateFile = file;
        certProgress = {};
        $('#certificatePreview').empty();

        // render new certificate (with animation)
        renderCertificate(file);

        // reset input so same file can be selected again
        this.value = '';
    });


    $(document).on('click', '.remove-cert', function() {
        certificateFile = null;
        certProgress = {};
        $('#certificatePreview').empty();
        if ($(this).data('msha_form_id')) {
            clearMshaRecords($(this).data('msha_form_id'));
        }
    });


    const animateProgress = (id, map, key) => {
        let p = 1;
        const bar = $('#' + id);

        const timer = setInterval(() => {
            p += Math.floor(Math.random() * 8);
            if (p >= 100) {
                p = 100;
                clearInterval(timer);
            }
            map[key] = p;
            bar.css('width', p + '%').text(p + '%');
        }, 80);
    };

    const showError = (id, msg) => {
        let $error = $('#' + id + '_error');
        let $modal = $error.closest('.modal-body');
        console.log(id);
        $('#' + id).addClass('is-invalid');
        $error.text(msg).show();

        const scrollTo =
            $modal.scrollTop() +
            $error.position().top -
            ($modal.height() / 2) +
            ($error.outerHeight() / 2);

        $modal.animate({
            scrollTop: scrollTo
        }, 400);
    };

    //onclick upload certificate
    $('#uploadCertificate').on('click', function() {
        // clear previous error
        $('.error-text').text('');
        $('.invalid-feedback').text('').hide();
        if (!certificateFile) {
            showError('certificate', 'Please upload a certificate file.');
            return;
        }

        let type = $('input[name="learner_cert_type"]:checked').val();
        const task_management_id = $('#task_management_id').val();

        if (type == 1) {
            if (!task_management_id) {
                showError('task_management_id', 'Please select at least one task management.');
                return;
            }
        }

        const title = $('#certificatetitle').val();
        if (type == 2 || type == 5) {
            if (!title) {
                showError('title', 'Please enter a title.');
                return;
            }
        }

        const other_training_id = $('#other_training_id').val();
        if (type == 3) {
            // if (!title) {
            //     showError('title', 'Please enter a title.');
            //     return;
            // }

            if (!other_training_id) {
                showError('other_training_id', 'Please select at least one other training.');
                return;
            }
        }

        const issueDate = $('#cert_issue_date').val();
        const expiryDate = $('#cert_expiry_date').val();
        if (!issueDate) {
            showError('cert_issue_date', 'Please select an issue date.');
            return;
        }


        const formData = new FormData();
        formData.append('certificate', certificateFile);
        formData.append('type', type);
        formData.append('issue_date', issueDate);
        /* Only send fields that belong to the selected certificate type
           (avoids leftover task_id/type_id from a previous selection blanking the title) */
        if (type == 1) {
            formData.append('task_id', task_management_id);
        } else if (type == 3) {
            formData.append('type_id', other_training_id);
        } else if (type == 2 || type == 5) {
            formData.append('title', title);
        }
        formData.append('expiry_date', expiryDate);
        if ($('#addNewCertificate').attr('data-msha_form_id')) {

            formData.append('msha_form_id', $('#addNewCertificate').attr('data-msha_form_id'));
        }
        if ($('#addNewCertificate').attr('data-training_id')) {
            formData.append('training_id', $('#addNewCertificate').attr('data-training_id'));
        }
        formData.append('learner_id', '{{ $learner->id }}');
        formData.append('_token', '{{ csrf_token() }}');
        $.ajax({
            url: "{{ route('learner.certificates.store') }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function() {
                $('#screenLoader').show();
            },
            success: function(response) {
                if (response.success) {
                    $('#screenLoader').hide();
                    show_success(response.message);
                    $('#addNewCertificate').modal('hide');
                    certificateFile = null;
                    certProgress = {};
                    $('#certificatePreview').empty();
                    $('#certificateForm')[0].reset();
                    $('input[name="learner_cert_type"]').trigger('change');
                    task_training_certificate.ajax.reload();
                    $('#openMSHAModal').show();

                } else {
                    $('#screenLoader').hide();
                    show_error(response.message);
                }
                task_training_certificate.ajax.reload();
            },
            error: function(xhr) {
                $('#screenLoader').hide();
                let errorMessage = xhr.responseJSON?.message ||
                    'An error occurred. Please try again.';
                show_error(errorMessage);
            }
        });
    });


    let allowModalClose = true;

    $('.add-cert-close').on('click', function(e) {
        if (certificateFile) {
            allowModalClose = false;
        } else {
            $('#addNewCertificate').modal('hide');
        }

        if (!allowModalClose) {
            e.preventDefault(); // STOP modal close

            Swal.fire({
                title: "Are you sure?",
                text: "You want to remove this certificate? Once removed, it cannot be recovered.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Delete',
                customClass: {
                    popup: 'my-custom-popup cust-pop-mess',
                    title: 'my-custom-title',
                    confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                    cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                    icon: 'my-custom-icon swal2-warning'
                }
            }).then((result) => {

                if (result.isConfirmed) {

                    allowModalClose = true; // allow close now

                    certificateFile = null;
                    certProgress = {};
                    $('#certificatePreview').empty();
                    $('#certificateForm')[0].reset();
                    var mshaFormId = $('#addNewCertificate').data('msha_form_id');
                    if (mshaFormId) {
                        // ajax for clear msha records
                        clearMshaRecords(mshaFormId);

                    }
                    $('#addNewCertificate').modal('hide');
                }
            });
        }
    });


    function clearMshaRecords(mshaFormId) {

        $.ajax({
            url: "{{ route('msha_form.destroy') }}",
            type: 'POST',
            data: {
                msha_form_id: mshaFormId,
                _token: '{{ csrf_token() }}'
            },
            beforeSend: function() {
                $('#screenLoader').show();
            },
            success: function(response) {
                $('#screenLoader').hide();

                if (response.status) {
                    show_success(response.message);
                    $('#addNewCertificate').attr('data-msha_form_id', '');
                    task_training_certificate.ajax.reload();
                    $('#openMSHAModal').show();
                } else {
                    show_error(response.message);
                }


            }
        });
    }
    /* =========================================================
       MSHA FORM SCRIPT
    ========================================================= */
    $(document).on('click', '.task_instructor_sign', function() {
        $('#Mshamodal').modal('hide'); // close MSHA
        $('#adminModal').modal('show'); // open signature
    });

    $(document).on('click', '.task_student_sign', function() {
        $('#Mshamodal').modal('hide'); // close MSHA
        $('#adminModal').modal('show'); // open signature
    });

    let activeSignatureBtn = null;
    let defaultStudentSign = null;
    let defaultInstructorSign = null;
    /* Student initials default: the learner's first + last name */
    const defaultStudentInitialsText = @json(trim(($learner->first_name ?? '') . ' ' . ($learner->last_name ?? '')) ?: ($learner->name ?? ''));

    function assertTaskStudentInitials($scope) {
        ($scope || $('#taskTrainingSection tr.task-row')).each(function() {
            const $studentInput = $(this).find('input[name="task_student_sign[]"]');
            if (!$studentInput.val()) {
                $studentInput.val(defaultStudentInitialsText);
            }
        });
    }

    function isNewTaskSectionActive() {
        const $cb = $('input[data-triggers-new-task="1"]');
        const $section = $('#taskTrainingSection');
        return $cb.length && $cb.is(':checked') && $section.length && !$section.hasClass('disabled-section');
    }

    function clearNewTaskSectionErrors() {
        $('#new-task-error').empty();
        $('#taskTrainingSection tr.task-row').removeClass('error-row');
        $('input[name="task_rows_validator"]').removeClass('error');
    }


    // Event delegation so it works for dynamically added rows
    $(document).on('click', '.task_student_sign, .task_instructor_sign', function() {
        activeSignatureBtn = this;


        $('#Mshamodal').modal('hide'); // close MSHA
        $('#adminModal').modal('show'); // open signature popup
    });

    // Event delegation so it works for dynamically added rows
    $(document).on('click', '.cancelSignature', function() {
        activeSignatureBtn = this;

        $('#Mshamodal').modal('show'); // close MSHA
        $('#adminModal').modal('hide'); // open signature popup
    });

    function scrollToButton(btn) {
        const $btn = $(btn);

        const btnOffset = $btn.offset().top;
        const btnHeight = $btn.outerHeight();
        const windowHeight = $(window).height();

        const scrollTo = btnOffset - (windowHeight / 2) + (btnHeight / 2);

        $('html, body').animate({
            scrollTop: scrollTo
        }, 400, function() {
            $btn.addClass('border border-success');
            $btn.focus();

            setTimeout(() => {
                $btn.removeClass('border border-success');
            }, 1500);
        });
    }

    const signaturePad1 = new SignaturePad(document.querySelector('.signature-pad-modal'));
    $('#learnerForm')
        .on('submit', function(e) {
            e.preventDefault();

            if (signaturePad1.isEmpty()) {
                alert('Please sign first');
                return;
            }

            const image = signaturePad1.toDataURL('image/png');


            // Show image in the clicked button
            $(activeSignatureBtn)
                .css('background-image', `url(${image})`)
                .css('background-size', 'contain')
                .css('background-repeat', 'no-repeat')
                .css('background-position', 'center')
                .text(''); // remove text


            $(activeSignatureBtn)
                .siblings('input[type="hidden"]')
                .val(image);
            scrollToButton(activeSignatureBtn);


            let isValid = $('input[name="task_rows_validator"]').valid();


            /******************************************************/
            /*********************Repeat Signature*****************/


            // student
            if ($(activeSignatureBtn).hasClass('task_student_sign') && !defaultStudentSign) {
                defaultStudentSign = image;

                $('.task_student_sign').each(function() {
                    applySign($(this), 'task_student_sign[]', image);
                });

                drawSign('msha_learner', image);

            }

            // instructor
            if ($(activeSignatureBtn).hasClass('task_instructor_sign') && !defaultInstructorSign) {
                defaultInstructorSign = image;

                $('.task_instructor_sign').each(function() {
                    applySign($(this), 'task_instructor_sign[]', image);
                });
                drawSign('trainer', image);
            }


            /******************************************************/
            /*********************Repeat Signature*****************/


            signaturePad1.clear();

            $('#adminModal').modal('hide');
            $('#Mshamodal').modal('show');
        });

    function applySign($btn, inputName, image) {
        if ($btn.siblings(`input[name="${inputName}"]`).val()) return;
        $btn.css({
            backgroundImage: `url(${image})`,
            backgroundSize: 'contain',
            backgroundRepeat: 'no-repeat',
            backgroundPosition: 'center'
        }).text('');

        $btn.siblings(`input[name="${inputName}"]`).val(image);
    }


    function save_msha_form() {


        const form = $('#MSHAForm');

        // Attach signature images
        $.each(signPads, function(key, pad) {
            if (pad && !pad.isEmpty()) {
                $('input[name="' + (key === 'trainer' ?
                    'trainer_sign' :
                    'msha_learner_sign') + '"]').val(pad.toDataURL());
            }
        });
        assertTaskStudentInitials();
        if (!form.valid()) return; // modal stays open

        const formData = new FormData(form[0]);
        let learnerId = $('#Mshamodal').attr('data-learner_id');
        let scheduleTrainingId = $('#Mshamodal').attr('data-training_id')
            || $('#addNewCertificate').attr('data-training_id');
        let scheduleLearnerPivotId = $('#Mshamodal').attr('data-training_schedule_learner_id')
            || $('#addNewCertificate').attr('data-training_schedule_learner_id')
            || learnerId;
        if (scheduleLearnerPivotId) {
            formData.append('training_schedule_learner_id', scheduleLearnerPivotId);
        }
        if (scheduleTrainingId) {
            formData.append('training_id', scheduleTrainingId);
        }

        // Ensure Select2 instructor values are included in the submit payload
        formData.delete('instructors[]');
        (($('#MSHAForm #msha_instructors').val()) || []).forEach(function(id) {
            formData.append('instructors[]', id);
        });

        if ($('#cert_issue_date').val()) {
            formData.append('issue_date', $('#cert_issue_date').val());
        }
        if ($('#cert_expiry_date').val()) {
            formData.append('expiry_date', $('#cert_expiry_date').val());
        }
        $.ajax({
            url: "{{ route('msha_form.store') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,

            beforeSend() {
                $('.save_msha').prop('disabled', true).text('Saving...');
            },

            success(res) {
                //  CLOSE MODAL ONLY ON SUCCESS
                $('#Mshamodal').modal('hide');
                form[0].reset();
                $('.select2').val(null).trigger('change');
                $('#openMSHAModal').hide();
                certificateFile = res.file_path;

                renderCertificate({
                        name: res.file_name,
                        size: 1
                    },
                    res.file_path,
                    res.msha_form_id
                );
                $('#addNewCertificate').attr('data-msha_form_id', res.msha_form_id); // res.msha_form_id
                //   $('.is-invalid').removeClass('is-invalid');
                $('.text-danger').remove();
                show_success(res.message);
                $('#addNewCertificate').modal('show');


            },

            error(xhr) {
                //  MODAL WILL NOT CLOSE
                $('.is-invalid').removeClass('is-invalid');
                $('.text-danger').remove();

                if (xhr.status === 422) {
                    $.each(xhr.responseJSON.errors, function(key, msg) {
                        const el = $('[name="' + key + '"]');
                        el.addClass('is-invalid');
                        el.after(`<div class="text-danger">${msg[0]}</div>`);
                    });
                }
            },

            complete() {
                $('.save_msha').prop('disabled', false).text('Save Certificate');
                // $('#openMSHAModal').text('Edit MSHA');
            }
        });

    }

    $('.mshaClose').on('click', function() {
        $('#addNewCertificate').modal('show');
    });

    // Live Photo handlers (field currently commented out in msha_form)
    const mshaFileInput = document.getElementById('fileInput');
    if (mshaFileInput) {
    $('#fileInput').on('change', function() {
        const file = this.files[0];
        if (!file) return;

        $('#fileName').text(file.name);

        const reader = new FileReader();
        reader.onload = function(e) {
            if (file.type === "image/svg+xml") {
                $('#previewImg').hide();
                $('#previewText').hide();
                $('#preview').html(e.target.result);
            } else {
                $('#previewImg').attr('src', e.target.result).show();
                $('#previewText').hide();
            }
        };

        if (file.type === "image/svg+xml") {
            reader.readAsText(file);
        } else {
            reader.readAsDataURL(file);
        }
    });

    /* Location permission popup disabled
    mshaFileInput.addEventListener('change', function() {
        let geo_location_div = document.querySelector('.geo_location_div');
        if (geo_location_div) {
            geo_location_div.style.display = 'none';
        }
        if (!navigator.geolocation) {
            // alert('Geolocation not supported');
            return;
        }

        navigator.geolocation.getCurrentPosition(
            (position) => {
                const latEl = document.getElementById('latitude');
                const lngEl = document.getElementById('longitude');
                const geoEl = document.getElementById('geo_location');
                if (latEl) latEl.value = position.coords.latitude;
                if (lngEl) lngEl.value = position.coords.longitude;

                console.log('Latitude: ' + position.coords.latitude);
                console.log('Longitude: ' + position.coords.longitude);
                // Display to user
                if (geoEl) {
                    geoEl.innerText = position.coords.latitude + ', ' +
                    position.coords.longitude;
                }

                if (geo_location_div) {
                    geo_location_div.style.display = 'block';
                }
            },
            (error) => {
                // alert('Please allow location access');
            }, {
                enableHighAccuracy: true,
                timeout: 10000
            }
        );
    });
    */
    }

    //-----------------------------------------------------------
    // SIGNATURE PAD INIT
    //-----------------------------------------------------------

    let signPads = {};

    /* resize */
    function resizeSign($c, pad) {

        let r = window.devicePixelRatio || 1;
        $c[0].width = $c.width();
        $c[0].height = $c.height();
        // $c[0].getContext('2d').scale(r, r);
        pad.clear();

    }

    /* init */
    function initSign(key) {
        let $c = $('.signature-pad[data-sign="' + key + '"]');
        if (!$c.length) return;

        // $c.width($c.width());
        // $c.height($c.height());

        let pad = new SignaturePad($c[0]);
        // resizeSign($c, pad);
        // pad.onEnd = function() {
        //     const data = pad.isEmpty() ? '' : pad.toDataURL();
        //     $('input[name="' + (key === 'trainer' ? 'trainer_sign' : 'msha_learner_sign') + '"]')
        //         .val(data)
        //         .valid(); // revalidate
        // };

        signPads[key] = pad;
    }

    /* draw existing */
    function drawSign(key, url) {
        if (!signPads[key] || !url) return;
        signPads[key].clear();
        // resizeSign($('.signature-pad[data-sign="' + key + '"]'), signPads[key]);
        signPads[key].fromDataURL(url, {
            width: signPads[key].canvas.width,
            height: signPads[key].canvas.height
        });
    }


    /* clear */
    $('.sign-clear').on('click', function() {
        signPads[$(this).attr('data-sign')]?.clear();
    });

    //-----------------------------------------------------------
    // ENABLE/DISABLE SECTION FUNCTION
    //-----------------------------------------------------------
    function toggleTaskTrainingSection(isDisabled) {
        const section = document.getElementById('taskTrainingSection');
        if (!section) return;

        section.classList.toggle('disabled-section', isDisabled);

        if (!isDisabled) {
            section.querySelectorAll('input, textarea, button, select').forEach(el => {
                if (el.hasAttribute('data-skip')) return;
                el.disabled = false;
                el.removeAttribute('disabled');
            });
        }
    }

    function toggleSectionDisable(sectionId, isDisabled) {
        if (sectionId === 'taskTrainingSection') {
            toggleTaskTrainingSection(isDisabled);
            return;
        }

        const section = document.getElementById(sectionId);
        if (!section) return;
        const elements = section.querySelectorAll('input, textarea, button, select, canvas');
        elements.forEach(el => {
            if (el.tagName === 'CANVAS') {
                el.classList.toggle('disabled-section', isDisabled);
            } else if (!el.hasAttribute('data-skip')) {
                el.disabled = isDisabled;
            }
        });
        section.classList.toggle('disabled-section', isDisabled);
    }
    //-----------------------------------------------------------
    // ADD NEW TASK ROW
    //-----------------------------------------------------------
    function initTaskRowSelect2($container) {
        $container.find('select.task-select').each(function() {
            const $select = $(this);
            if ($select.hasClass('select2-hidden-accessible')) {
                return;
            }
            $select.select2({
                width: '100%',
                dropdownParent: $('#Mshamodal'),
                placeholder: $select.data('placeholder') || 'Select Task'
            });
        });
    }

    $("#addRowBtn").on("click", function(e) {
        e.preventDefault();

        let left_row = `
                <tr class="task-row">
                    <td data-label="Date">
                        <input name="task_date[]" type="text" class="form-control datepicker"
                            placeholder="Select date" >
                    </td>
                    <td data-label="Task">
                        <select name="task_title[]" class="form-control select2 task-select" data-placeholder="Select Task">
                            <option value=""></option>
                             @foreach ($tasks as $task)
                                <optgroup label="{{ $task->title }}">
                                    </option>
                                    @foreach ($task->subLocations as $child)
                                        <option value="{{ $child->id }}">
                                            {{ $child->title }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </td>
                    <td data-label="Student Initials">
                        <input type="text" name="task_student_sign[]" class="form-control task-initials-input task-student-initials"
                            placeholder="Initials" autocomplete="off" readonly>
                    </td>
                    <td data-label="Instructor Initials">
                        <input type="text" name="task_instructor_sign[]" class="form-control task-instructor-initials-input"
                            maxlength="20" placeholder="Initials" autocomplete="off">
                    </td>
                    <td data-label="" class="clear-td" style="width: 20px;border-right: 1px solid #c">
                        <button type="button"  class="btn btn-secondary clear-row">Clear</button>
                    </td>

                </tr>`;

        let right_row = `
                <tr class="task-row">
                    <td data-label="Date">
                        <input name="task_date[]" type="text" class="form-control datepicker"
                            placeholder="Select date" >
                    </td>
                    <td data-label="Task">
                        <select name="task_title[]" class="form-control select2 task-select" data-placeholder="Select Task">
                            <option value=""></option>
                            @foreach ($tasks as $task)
                                <optgroup label="{{ $task->title }}">
                                    </option>
                                    @foreach ($task->subLocations as $child)
                                        <option value="{{ $child->id }}">
                                            {{ $child->title }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </td>
                    <td data-label="Student Initials">
                        <input type="text" name="task_student_sign[]" class="form-control task-initials-input task-student-initials"
                            placeholder="Initials" autocomplete="off" readonly>
                    </td>
                    <td data-label="Instructor Initials">
                        <input type="text" name="task_instructor_sign[]" class="form-control task-instructor-initials-input"
                            maxlength="20" placeholder="Initials" autocomplete="off">
                    </td>
                    <td data-label="" class="clear-td" style="width: 20px;border-right: 1px solid #c">
                        <button type="button"  class="btn btn-secondary clear-row">Clear</button>
                    </td>
                    <td style="width: 20px;border-right: 1px solid #c" class="delete-td">
                        <button class="btn  btn-sm table-sm-btn redbg delete-row"><i class="ti ti-trash"></i></button>
                    </td>
                </tr>`;

        $("#leftTaskRows").append(left_row);
        $("#RightTaskRows").append(right_row);
        $(".datepicker").flatpickr({
            enableTime: false,
            disableMobile: "true",
            dateFormat: "Y-m-d"
        });

        let $newLeft = $('#leftTaskRows tr:last');
        let $newRight = $('#RightTaskRows tr:last');
        initTaskRowSelect2($newLeft.add($newRight));

        /* Prefill the new rows' student initials with the learner's name (instructor stays empty here) */
        $newLeft.add($newRight).find('input[name="task_student_sign[]"]').val(defaultStudentInitialsText);
    });

    $(document).on("click", ".clear-row", function() {
        let $row = $(this).closest("tr");

        const $date = $row.find('input[name="task_date[]"]');
        $date.val('');
        if ($date[0] && $date[0]._flatpickr) {
            $date[0]._flatpickr.clear();
        }

        const $task = $row.find('select[name="task_title[]"]');
        $task.val('').trigger('change');

        $row.find('input[name="task_instructor_sign[]"]').val("");
        assertTaskStudentInitials($row);
    });

    $(document).on("click", ".delete-row", function() {
        let index = $(this).closest("tr").index();

        $("#leftTaskRows tr").eq(index).remove();
        $("#RightTaskRows tr").eq(index).remove();
    });

    //-----------------------------------------------------------
    // TASK TRAINING & SUBJECTS SECTION TOGGLE
    //-----------------------------------------------------------
    //-----------------------------------------------------------
    // DYNAMIC CHECKLIST FIELDS (based on training type selection)
    //-----------------------------------------------------------
    function updateDynamicChecklistFields() {
        var selectedTypeIds = $('input[name="msha_training_type_ids[]"]:checked').map(function() {
            return parseInt($(this).val(), 10);
        }).get();

        $('.dynamic-checklist-field').each(function() {
            var $el = $(this);
            var allowedFor = ($el.attr('data-allowed-for') || '').split(',').map(Number).filter(Boolean);
            var shouldCheck = selectedTypeIds.length > 0 && selectedTypeIds.some(function(id) { return allowedFor.indexOf(id) !== -1; });

            var $checkbox = $el.find('input[type="checkbox"]');
            $checkbox.prop('checked', shouldCheck);

            var $ta = $el.find('textarea');
            if ($ta.length) {
                $ta.prop('disabled', !shouldCheck);
                if (!shouldCheck) $ta.val('');
            }
        });
    }

    $(document).on('change', 'input[name="msha_training_type_ids[]"]', function() {
        updateDynamicChecklistFields();
    });

    updateDynamicChecklistFields();

    function syncNewTaskSection() {
        const cb = document.querySelector('input[data-triggers-new-task="1"]');
        const isChecked = cb ? cb.checked : false;
        toggleTaskTrainingSection(!isChecked);
        if (isChecked) {
            assertTaskStudentInitials($('#taskTrainingSection tr.task-row'));
        } else {
            clearNewTaskSectionErrors();
        }
    }

    $(document).on('change', 'input[data-triggers-new-task="1"]', function() {
        toggleTaskTrainingSection(!this.checked);
        if (this.checked) {
            assertTaskStudentInitials($('#taskTrainingSection tr.task-row'));
        } else {
            clearNewTaskSectionErrors();
        }
    });

    document.getElementById('training_not_completed')?.addEventListener('change', function() {
        toggleSectionDisable('subjectsSection', !this.checked);
    });
    syncNewTaskSection();
    toggleSectionDisable('subjectsSection', true);

    //-----------------------------------------------------------
    // FLATPICKR DATEPICKER
    //-----------------------------------------------------------
    $(".datepicker").flatpickr({
        enableTime: false,
        disableMobile: "true",
        dateFormat: "Y-m-d"
    });
    $.validator.addMethod('atLeastOneRequired', function(value, element) {
        name = $(element).attr('name');
        return $('input[name="' + name + '"]:checked').length > 0;
    }, 'Please select at least one option.');

    $.validator.addMethod('signatureRequired', function(value, element) {
        const signKey = $(element).attr('data-sign'); // trainer | msha_learner
        // if signKey or pad is missing, treat as invalid
        if (!signKey || !signPads[signKey]) {
            return false;
        }
        return !signPads[signKey].isEmpty();
    }, 'Signature is required');

    function getTaskRowFieldState($row) {
        const date = $.trim($row.find('[name="task_date[]"]').val());
        const task = $.trim($row.find('[name="task_title[]"]').val());
        const s1 = $.trim($row.find('[name="task_student_sign[]"]').val());
        const s2 = $.trim($row.find('[name="task_instructor_sign[]"]').val());
        const isComplete = !!(date && task && s1 && s2);
        const hasUserInput = !!(date || task || s2);

        return { isComplete, hasUserInput };
    }

    $.validator.addMethod("taskRowsComplete", function() {
        if (!isNewTaskSectionActive()) {
            $('#new-task-error').empty();
            $('#taskTrainingSection tr.task-row').removeClass('error-row');
            return true;
        }

        assertTaskStudentInitials($('#taskTrainingSection tr.task-row'));

        const $leftRows = $('#leftTaskRows tr.task-row');
        const $rightRows = $('#RightTaskRows tr.task-row');
        let leftHasComplete = false;
        let rightHasComplete = false;

        $leftRows.each(function() {
            if (getTaskRowFieldState($(this)).isComplete) {
                leftHasComplete = true;
            }
        });
        $rightRows.each(function() {
            if (getTaskRowFieldState($(this)).isComplete) {
                rightHasComplete = true;
            }
        });

        if (leftHasComplete || rightHasComplete) {
            $('#taskTrainingSection tr.task-row').removeClass('error-row');
            return true;
        }

        let hasPartial = false;
        $leftRows.add($rightRows).each(function() {
            const state = getTaskRowFieldState($(this));
            if (state.hasUserInput && !state.isComplete) {
                $(this).addClass('error-row');
                hasPartial = true;
            } else {
                $(this).removeClass('error-row');
            }
        });

        if (!hasPartial) {
            $leftRows.first().addClass('error-row');
            $rightRows.first().addClass('error-row');
        }

        return false;
    }, "Please complete all New Task Training Details fields");


    //-----------------------------------------------------------
    // FORM SUBMISSION
    //-----------------------------------------------------------
    $('#MSHAForm').validate({
        ignore: [],
        rules: {
            serial_number: {
                maxlength: 50
            },
            learner_id: {
                required: true
            },
            training_requirements_completed_date: {
                required: function() {
                    return !$('#training_not_completed').is(':checked');
                }
            },
            mine_detail: {
                required: true
            },
            'msha_checkbox_fields_1[]': {
                atLeastOneRequired: true
            },
            'msha_checkbox_fields_2[]': {
                atLeastOneRequired: true
            },
            'msha_checkbox_fields_3[]': {
                atLeastOneRequired: true
            },
            'msha_checkbox_fields_4[]': {
                atLeastOneRequired: {
                    depends: function() {
                        return $('#training_not_completed').is(':checked') && !$(
                                '#other_completed_subject')
                            .is(':checked');
                    }
                }
            },
            'other_text_1_25': {
                required: function() {
                    return $('input[name="msha_checkbox_fields_1[]"][value="25"]').is(':checked');
                }
            },
            'other_text_4_19': {
                required: function() {
                    return $('#training_not_completed').is(':checked') &&
                        $('input[name="msha_checkbox_fields_4[]"][value="19"]').is(':checked');
                }
            },
            trainer_sign: {
                signatureRequired: true
            },
            msha_learner_date: {
                required: true
            },
            msha_learner_sign: {
                signatureRequired: true
            },
            // live_photo: {
            //     required: function() {
            //         return $('#existing_live_photo').val() === '';
            //     }
            // },
            task_rows_validator: {
                taskRowsComplete: {
                    depends: function() {
                        return isNewTaskSectionActive();
                    }
                }
            }

        },
        errorPlacement: function(error, element) {
            if (element.attr('name') === 'msha_checkbox_fields_1[]' || element.attr('name') ===
                'msha_checkbox_fields_2[]' || element
                .attr('name') === 'msha_checkbox_fields_3[]' || element.attr('name') ===
                'msha_checkbox_fields_4[]') {
                // error.appendTo('#training-error');
                error.appendTo(element.parent().parent().parent());
            } else if (element.attr('name') === 'task_rows_validator') {
                error.appendTo('#new-task-error');
            } else {
                error.insertAfter(element);
            }
        },


        invalidHandler: function(form, validator) {
            if (!validator.errorList.length) return;

            let $el = $(validator.errorList[0].element);

            // signature → scroll to canvas wrapper
            if ($el.attr('data-sign')) $el = $('.signature-pad[data-sign="' + $el.attr('data-sign') +
                '"]');

            // checkbox/radio → first element
            if ($el.is(':checkbox, :radio')) $el = $('[name="' + $el.attr('name') + '"]:first');

            // table row → scroll to row
            if ($el.attr('name') === 'task_rows_validator') $el = $('#new-task-error');

            const $body = $('#Mshamodal .modal-body');
            $body.animate({
                scrollTop: $el.offset().top - $body.offset().top + $body.scrollTop() - 80
            }, 400);
        },
        messages: {
            learner_id: "Please select learner",
            mine_detail: "Please  enter mine details",
            person_responsible_for_training_sign: "Trainer signature required",
            training_requirements_completed_date: "Please select date",
            'signatures[]': "Trainee signature required",
            other_training: "Please specify other training",
            other_completed_subject_input: "Please specify other subject",
            training_type: "Please specify other training",
            // live_photo: "Live photo is required",
            msha_learner_date: 'Please select date',


        }
    });


    $(document).on('input', 'input[name="mine_detail"]', function() {
        if (this.value.length > 250) {
            this.value = this.value.substring(0, 250);
        }
    });




    //-----------------------------------------------------------
    // FORM RESET
    //-----------------------------------------------------------
    function prepareMshaModalForOpen() {
        // Location permission popup disabled

        $('#MSHAForm')[0].reset();
        // $('#MSHAForm').valid();
        $('#MSHAForm').find('label.error').remove();
        $('#new-task-error').html('');
        // $('#MSHAForm')[0].validate().resetForm();
        $("#leftTaskRows tr").not(":first").remove();
        $("#leftTaskRows tr:first").find('.clear-row').trigger('click');
        $("#RightTaskRows tr").not(":first").remove();
        $("#RightTaskRows tr:first").find('.clear-row').trigger('click');
        assertTaskStudentInitials();
        // document.getElementById('otherTrainingSpecify').disabled = true;
        updateDynamicChecklistFields();
        syncNewTaskSection();
        toggleSectionDisable('subjectsSection', true);
        initSign('msha_learner');
        initSign('trainer');
        $('#existing_live_photo').val('');
        $('#previewImg').attr('src', '');
        if (typeof syncMshaScheduleFields === 'function') {
            syncMshaScheduleFields();
        }
    }

    //onclick add msha
    $('#openMSHAModal').on('click', function(e) {
        prepareMshaModalForOpen();
    });
</script>
@endsection
