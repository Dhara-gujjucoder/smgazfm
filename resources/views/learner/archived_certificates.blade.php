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
        <div class="learner-user-profile new-status-boxbg cls-learner-profile-box learner-report-box {{ learner_profile_box_color($certificate_status, $learner->hasRole('learner')) }} ">

            <div class="profile_info">
                <div class="pro-box-flex">
                    <div class="learner-pro-img"><img src="{{ getProfileImage($learner->profile_path, $learner->name) }}"
                            alt="{{ $learner->name }}"></div>

                    <h6>{{ $learner->name }}</h6>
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
                        class="badge d-none {{ strtolower($learner->learner_type_text) }}">{{ $learner->learner_type_text }}</span>
                @endif
            </div>
        </div>

        <div class="cls-learner-report">
            <ul>
                <li
                    class="{{ request()->routeIs('learners.show') || request()->routeIs('learner.activity') ? 'cls-active' : '' }}">
                    <a href="{{ route('learners.show', $learner->id) }}"><i class="ti ti-file-search"></i>Analysis</a>
                </li>
                    {{-- <li class="{{ request()->routeIs('learner.training_report') ? 'cls-active' : '' }}">
                        <a href="{{ route('learner.training_report', $learner->id) }}"><i class="ti ti-file-analytics"></i>
                            Training Report</a>
                    </li> --}}
                    <li
                        class="{{ request()->routeIs('learner.certificates') || request()->routeIs('learner.learning_certificate') || request()->routeIs('learner.archived_certificates') ? 'cls-active' : '' }}">
                        <a href="{{ route('learner.certificates', $learner->id) }}"><i class="ti ti-certificate"></i>
                            Certificates</a>
                    </li>
                    {{-- @if ($learner->learner_type != 2 || $learner->resource_document_learner()->exists())
                    <li class="{{ request()->routeIs('learner.documents') ? 'cls-active' : '' }}">
                        <a href="{{ route('learner.documents', $learner->id) }}"><i class="ti ti-bookmarks"></i>
                            Documents</a>
                    </li>
                    @endif --}}
            </ul>
        </div>
    </div>
</div>

<div class="common-wrap-box certificate-sec-part">
    {{-- <div class="rep-tabs w-fit-content">
        <ul>
            <li><a href="{{ route('learner.certificates', $learner->id) }}"><i
                        class="ti ti-activity-heartbeat"></i>Task Training</a></li>
            <li><a href="{{ route('learner.learning_certificate', $learner->id) }}"><i
                        class="ti ti-file-certificate"></i>
                    Learning Certificate</a></li>
            <li><a href="{{ route('learner.archived_certificates', $learner->id) }}" class="active"><i
                        class="ti ti-file-certificate"></i>
                    Archived Certificates</a></li>
        </ul>
    </div> --}}

    <div class="filter-flex-w">
        <div class="course-filter">
            {{-- <div class="all-filter-group trainig-sec">
                <label for="from_filter_expire" class="form-label">From Expire date</label>
                <input type="text" class="form-control d-block datepicker" id="from_filter_expire"
                    name="from_filter_expire">
            </div>

            <div class="all-filter-group trainig-sec">
                <label for="to_filter_expire" class="form-label">To Expire date</label>
                <input type="text" class="form-control d-block datepicker" id="to_filter_expire"
                    name="to_filter_expire">
            </div> --}}

            {{-- <div class="addnew-certbtn">
                <button type="button" class="table-sm-btn big-btn bluebg" id="applyFilter">
                    Apply
                </button>
            </div> --}}
        </div>
    </div>

    <div class="dash-recent-activity">
        <div class="camp-tab-dark-color cer-table-sec commontable invoice-table tablesection">
            <table class="table" id="ArchivedCertificate">
                <thead>
                    <tr>
                        <th hidden>ID</th>
                        <th>Title</th>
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
    $('#applyFilter').click(function() {
        archived_certificate.ajax.reload();
    });

    $(".datepicker").flatpickr({
        enableTime: false,
        disableMobile: "true",
        dateFormat: "Y-m-d",
    });

    let archived_certificate = $('#ArchivedCertificate').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: false,
        lengthChange: false,
        pageLength: 10,
        responsive: true,
        columnDefs: [{
            orderable: false,
            targets: 6
        }],
        order: [
            [0, 'desc']
        ],
        ajax: {
            url: "{{ route('learner.archived_certificates', $learner->id) }}",
            data: function(d) {
                d.from_filter_expire = $('#from_filter_expire').val();
                d.to_filter_expire = $('#to_filter_expire').val();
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
            {
                data: 'type',
                name: 'type',
                searchable: true,
                orderable: true
            },
            {
                data: 'issue_date',
                name: 'issue_date',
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
                data: 'file_path',
                name: 'file_path',
            }
        ],
    });

    const Response = document.getElementById('ResponseTime');
    var expire_in_this_month = @json($expire_in_this_month);
    var expire_in_next_month = @json($expire_in_next_month);
    var expired = @json($expired);
    var expire_never = @json($expire_never);
    const ResponseTime = new Chart(Response, {
        type: 'doughnut',
        options: {
            cutout: '82%',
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
                    display: false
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
                    'rgb(217, 45, 32)',
                    'rgb(232, 117, 22)',
                    'rgb(244, 161, 28)',
                    'rgb(22, 134, 83)'
                ],
                borderWidth: 1,
            }],
        }
    });
</script>
@endsection
