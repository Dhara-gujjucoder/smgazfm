@extends('layouts.module')

@section('title')
    New Hires
@endsection

@section('custom_style')
    <link href="{{ asset('css/new-doc.css') }}" rel="stylesheet">
    <script src="{{ asset('js/jquery.min.js') }}"></script>
@endsection

@section('content')
    <div class="main-content">
        <div class="dashboard-middle-wrapper dc-wrap">

            <!-- Page head -->
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                <div class="d-flex gap-3 align-items-start">

                    <div>

                        <h3 class="fw-bold mb-1">Employee Onboarding</h3>
                        <p class="mb-0 text-muted">Give new Salaried and Hourly employees controlled access to
                            pre-coursework, documents, certifications and scheduled orientation before full activation.</p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="javascript:void(0)" class="btn btn-outline-secondary table-sm-btn big-btn">
                        <i class="ti ti-eye"></i> Preview pre-hire portal</a>
                    <a href="{{ route('admin.onboarding.create') }}" class="btn table-sm-btn big-btn redbg">
                        <i class="ti ti-plus"></i> Start onboarding</a>
                </div>
            </div>

            <!-- Tabs -->
            <div class="setting-tabs mb-3">
                <ul>
                    <li><a href="{{ route('admin.onboarding.index') }}">Dashboard</a></li>
                    <li><a href="{{ route('admin.onboarding.new-hire') }}" class="active">New hires</a></li>
                    <li><a href="{{ route('admin.onboarding.templates') }}">Programs &amp; templates</a></li>
                    <li><a href="{{ route('admin.onboarding.hr-review') }}">HR review</a></li>
                    <li><a href="{{ route('admin.onboarding.onboarding-matrix') }}">Onboarding matrix</a></li>
                </ul>
            </div>

            <!-- Filter bar -->
            <div class="search-bars">
                <div class="sm-filters g-2 mb-3">
                    <div class="sm-filter search-bar">
                        <div class="dt-search w-100">
                            <input type="search" class="dt-input form-control" placeholder="Search new hires...">
                        </div>
                    </div>
                    <div class="sm-filter">
                        <select class="form-control select2">
                            <option>All employee types</option>
                            <option>Salaried</option>
                            <option>Hourly</option>
                        </select>
                    </div>
                    <div class="sm-filter">
                        <select class="form-control select2">
                            <option>All onboarding stages</option>
                            <option>Invite pending</option>
                            <option>Pre-onboarding</option>
                            <option>HR review</option>
                            <option>Ready to activate</option>
                        </select>
                    </div>
                    <div>
                        <a href="javascript:void(0)" class="bntsize table-sm-btn big-btn blackbg">
                            <i class="ti ti-download"></i> Export</a>
                    </div>
                </div>
            </div>

            <!-- Main split -->
            <div class="resp-cls">
                <div class="row g-3">

                    <!-- New hire records table -->
                    <div class="col-lg-12" id="nhTableCol">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0">New hire records</h6>
                            <small class="text-muted">5 records shown</small>
                        </div>
                        <div class="commontable tablesection invoice-table oddeven-table camp-tab-dark-color table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th><div class="updowndirection">New employee</div></th>
                                        <th><div class="updowndirection">Program</div></th>
                                        <th><div class="updowndirection">Progress</div></th>
                                        <th><div class="updowndirection">Status</div></th>
                                        <th><div class="updowndirection">Start date</div></th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $nhHires = [
                                            [
                                                'initials' => 'EM', 'color' => '#039855', 'name' => 'Elena Martinez',
                                                'meta' => 'Salaried · Ray Complex · Safety Specialist',
                                                'program' => 'ASARCO Salaried Employee',
                                                'progress' => 86, 'progressColor' => '#039855',
                                                'status' => 'HR review', 'badge' => 'yellow',
                                                'start' => 'Aug 24, 2025',
                                                'site' => 'Ray Complex', 'department' => 'Safety',
                                                'next' => 'Certificate review',
                                                'steps' => '5/6', 'stepsPct' => 83,
                                                'checks' => [
                                                    ['Employee profile', 'Complete', 'green'],
                                                    ['Required documents', 'Complete', 'green'],
                                                    ['Pre-coursework', 'Complete', 'green'],
                                                    ['Certifications', 'HR review', 'yellow'],
                                                    ['Scheduled orientation', 'Seat reserved', 'blue'],
                                                    ['HR activation', 'Pending', 'gray'],
                                                ],
                                            ],
                                            [
                                                'initials' => 'MR', 'color' => '#5170fe', 'name' => 'Marcus Reed',
                                                'meta' => 'Hourly · Ray Complex · Haul Truck Operator',
                                                'program' => 'ASARCO Hourly Employee',
                                                'progress' => 63, 'progressColor' => '#5170fe',
                                                'status' => 'Pre-onboarding', 'badge' => 'blue',
                                                'start' => 'Aug 31, 2025',
                                                'site' => 'Ray Complex', 'department' => 'Mine Operations',
                                                'next' => 'Complete pre-coursework',
                                                'steps' => '4/6', 'stepsPct' => 67,
                                                'checks' => [
                                                    ['Employee profile', 'Complete', 'green'],
                                                    ['Required documents', 'Complete', 'green'],
                                                    ['Pre-coursework', 'In progress', 'blue'],
                                                    ['Certifications', 'Not started', 'gray'],
                                                    ['Scheduled orientation', 'Not scheduled', 'gray'],
                                                    ['HR activation', 'Locked', 'gray'],
                                                ],
                                            ],
                                            [
                                                'initials' => 'SA', 'color' => '#EC930D', 'name' => 'Sofia Alvarez',
                                                'meta' => 'Hourly · Mission Complex · Crusher Operator',
                                                'program' => 'ASARCO Hourly Employee',
                                                'progress' => 38, 'progressColor' => '#EC930D',
                                                'status' => 'Pre-onboarding', 'badge' => 'blue',
                                                'start' => 'Sep 7, 2025',
                                                'site' => 'Mission Complex', 'department' => 'Processing',
                                                'next' => 'Upload required documents',
                                                'steps' => '2/6', 'stepsPct' => 33,
                                                'checks' => [
                                                    ['Employee profile', 'Complete', 'green'],
                                                    ['Required documents', 'In progress', 'blue'],
                                                    ['Pre-coursework', 'Not started', 'gray'],
                                                    ['Certifications', 'Not started', 'gray'],
                                                    ['Scheduled orientation', 'Not scheduled', 'gray'],
                                                    ['HR activation', 'Locked', 'gray'],
                                                ],
                                            ],
                                            [
                                                'initials' => 'NW', 'color' => '#EC930D', 'name' => 'Noah Williams',
                                                'meta' => 'Salaried · Hayden Operations · Reliability Engineer',
                                                'program' => 'ASARCO Salaried Employee',
                                                'progress' => 14, 'progressColor' => '#f0994a',
                                                'status' => 'Invite pending', 'badge' => 'gray',
                                                'start' => 'Sep 14, 2025',
                                                'site' => 'Hayden Operations', 'department' => 'Engineering',
                                                'next' => 'Accept secure invite',
                                                'steps' => '1/6', 'stepsPct' => 17,
                                                'checks' => [
                                                    ['Employee profile', 'Invite sent', 'gray'],
                                                    ['Required documents', 'Locked', 'gray'],
                                                    ['Pre-coursework', 'Locked', 'gray'],
                                                    ['Certifications', 'Locked', 'gray'],
                                                    ['Scheduled orientation', 'Locked', 'gray'],
                                                    ['HR activation', 'Locked', 'gray'],
                                                ],
                                            ],
                                            [
                                                'initials' => 'GT', 'color' => '#5170fe', 'name' => 'Gabriella Torres',
                                                'meta' => 'Hourly · Silver Bell · Maintenance Tech',
                                                'program' => 'ASARCO Hourly Employee',
                                                'progress' => 100, 'progressColor' => '#039855',
                                                'status' => 'Ready to activate', 'badge' => 'green',
                                                'start' => 'Sep 18, 2025',
                                                'site' => 'Silver Bell', 'department' => 'Maintenance',
                                                'next' => 'HR activation approval',
                                                'steps' => '6/6', 'stepsPct' => 100,
                                                'checks' => [
                                                    ['Employee profile', 'Complete', 'green'],
                                                    ['Required documents', 'Complete', 'green'],
                                                    ['Pre-coursework', 'Complete', 'green'],
                                                    ['Certifications', 'HR review', 'yellow'],
                                                    ['Scheduled orientation', 'Seat reserved', 'blue'],
                                                    ['HR activation', 'Ready', 'green'],
                                                ],
                                            ],
                                        ];
                                    @endphp
                                    @foreach ($nhHires as $h)
                                        <tr class="dd-row nh-row"
                                            data-initials="{{ $h['initials'] }}"
                                            data-color="{{ $h['color'] }}"
                                            data-name="{{ $h['name'] }}"
                                            data-meta="{{ $h['meta'] }}"
                                            data-program="{{ $h['program'] }}"
                                            data-progress="{{ $h['progress'] }}"
                                            data-progress-color="{{ $h['progressColor'] }}"
                                            data-status="{{ $h['status'] }}"
                                            data-badge="{{ $h['badge'] }}"
                                            data-start="{{ $h['start'] }}"
                                            data-site="{{ $h['site'] }}"
                                            data-department="{{ $h['department'] }}"
                                            data-next="{{ $h['next'] }}"
                                            data-steps="{{ $h['steps'] }}"
                                            data-steps-pct="{{ $h['stepsPct'] }}"
                                            data-checks='@json($h['checks'])'>
                                            <td>
                                                <div class="ob-emp">
                                                    <span class="ob-av" style="background:{{ $h['color'] }}">{{ $h['initials'] }}</span>
                                                    <span>
                                                        <b>{{ $h['name'] }}</b>
                                                        <small>{{ $h['meta'] }}</small>
                                                    </span>
                                                </div>
                                            </td>
                                            <td>{{ $h['program'] }}</td>
                                            <td style="min-width:140px;">
                                                <div class="ob-prog">
                                                    <div class="bar"><span style="width:{{ $h['progress'] }}%;background:{{ $h['progressColor'] }}"></span></div>
                                                    <span class="pct">{{ $h['progress'] }}%</span>
                                                </div>
                                            </td>
                                            <td><span class="wf-badge {{ $h['badge'] }}">{{ $h['status'] }}</span></td>
                                            <td>{{ $h['start'] }}</td>
                                            <td><i class="ti ti-chevron-right text-muted"></i></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Onboarding record panel -->
                    <div class="col-lg-4 d-none" id="nhRecordCol">
                        <div class="bg-white border record-cls p-3 h-100 dd-rec">
                            <div class="dd-rec-head">
                                <h6>Onboarding record</h6>
                                <span class="dd-dots" style="cursor:pointer;" id="nhRecordClose"><i class="ti ti-x"></i></span>
                            </div>

                            <div class="dd-rec-card">
                                <span class="ob-av" id="recAv" style="width:52px;height:52px;font-size:14px;">GT</span>
                                <div>
                                    <span class="wf-badge green" id="recStatusBadge">Ready to activate</span>
                                    <h5 id="recName">Gabriella Torres</h5>
                                    <p id="recMeta">Hourly · Silver Bell · Maintenance Tech</p>
                                </div>
                            </div>

                            <div class="dd-comp">
                                <div class="progress-bar">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small>Pre-hire progress</small>
                                        <b id="recSteps" style="font-size:13px;">6/6</b>
                                    </div>
                                    <div class="dd-bar" style="width:100%;margin-top:8px;"><span id="recStepsBar" style="width:100%;background:#039855;"></span></div>
                                </div>
                            </div>

                            <div class="dd-meta">
                                <div>
                                    <small>Site</small>
                                    <b id="recSite">Silver Bell</b>
                                </div>
                                <div>
                                    <small>Department</small>
                                    <b id="recDepartment">Maintenance</b>
                                </div>
                                <div>
                                    <small>Start date</small>
                                    <b id="recStart">Sep 18, 2025</b>
                                </div>
                                <div>
                                    <small>Next action</small>
                                    <b id="recNext">HR activation approval</b>
                                </div>
                            </div>

                            <div class="dd-vh">
                                <div class="dd-vh-head">
                                    <b>Onboarding checklist</b>
                                </div>
                                <div id="recChecks"></div>
                            </div>

                            <div class="dd-rec-actions">
                                <a href="javascript:void(0)" class="bntsize table-sm-btn big-btn blackbg" id="nhViewAsLearner">View as learner</a>
                                <a href="javascript:void(0)" class="bntsize table-sm-btn big-btn redbg" id="recApproveBtn">Approve activation</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <div class="modal fade addlearner-popup" id="learnerViewModal" tabindex="-1" aria-labelledby="learnerViewLabel"
        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered custom-modal-width">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo">
                            <img src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}" alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="learnerViewLabel">Employee Onboarding</h5>
                            <span>Welcome to ASARCO</span>
                        </div>
                    </div>
                    <div>
                    <span class="wf-badge blue">Pre-onboarding access</span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="mainred-bg">
                        <div class="coun-title-main w-100">
                            <div class="row g-3 align-items-center">
                                <div class="col-lg-9">
                                    <div class="box-sib-title">Welcome to ASARCO</div>
                                    <h3 id="lpWelcomeName">Welcome.</h3>
                                    <p>Complete your assigned items before your anticipated start date. Your HR onboarding team will review your record before full Copper Core access is activated.</p>
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <small>Overall onboarding progress</small>
                                        <b id="lpPct">0%</b>
                                    </div>
                                    <div class="dd-bar" style="width:100%;margin-top:8px;">
                                        <span id="lpProgFill"></span>
                                    </div>
                                    <small id="lpProgMeta"></small>
                                </div>
                                <div class="col-lg-3">
                                    <div class="main-bgright">
                                        <div class="coun-title-main w-100">
                                            <div class="box-sib-title">Anticipated start</div>
                                            <h3 id="lpStartDay">—</h3>
                                            <div class="box-sib-title" id="lpStartMon"></div>
                                            <span class="wf-badge green mt-2">On track</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-lg-8">
                            <div class=" bg-white border record-cls p-3">
                                <div class="dd-vh-head">
                                    <b>My onboarding checklist</b>
                                    <small class="text-muted"><i class="ti ti-shield-check"></i> Completion is verified from source records</small>
                                </div>
                                <div id="lpChecks"></div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="bg-white border record-cls p-3">
                                <h6 class="mb-3">Your onboarding contacts</h6>
                                <div class="dd-rec-card mb-3">
                                    <span class="ob-av" style="background:#5170fe">MR</span>
                                    <div>
                                        <h5>Maria Reynolds</h5>
                                        <p>HR Onboarding Coordinator</p>
                                        <a href="javascript:void(0)">Send a message</a>
                                    </div>
                                </div>
                                <div class="cv-modal-note mb-3">
                                    <i class="ti ti-shield-lock"></i>
                                    <div class="classification-cls">
                                        <b>Limited access is active</b>
                                        <p>Only assigned onboarding work is available until your employment is fully activated by HR.</p>
                                    </div>
                                </div>
                                <a href="javascript:void(0)" class="bntsize table-sm-btn big-btn blackbg w-100">
                                    <i class="ti ti-help-circle"></i> Get onboarding help
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script>
    function renderChecks(checks) {
        var html = '';
        checks.forEach(function(item) {
            html += '<a href="{{ route('admin.onboarding.new-hire') }}" class="nh-check-item ">' +
                '<span>' + item[0] + '</span>' +
                '<span class="wf-badge ' + item[2] + '">' + item[1] + '</span>' +
                '</a>';
        });
        $('#recChecks').html(html);
    }

    function openRecord($row) {
        $('.nh-row').removeClass('active');
        $row.addClass('active');

        $('#recAv').text($row.data('initials')).css('background', $row.data('color'));
        $('#recName').text($row.data('name'));
        $('#recMeta').text($row.data('meta'));
        $('#recStatusBadge').text($row.data('status'))
            .removeClass('green yellow blue gray')
            .addClass($row.data('badge'));
        $('#recSite').text($row.data('site'));
        $('#recDepartment').text($row.data('department'));
        $('#recStart').text($row.data('start'));
        $('#recNext').text($row.data('next'));
        $('#recSteps').text($row.data('steps'));
        $('#recStepsBar').css({
            width: $row.data('stepsPct') + '%',
            background: $row.data('progressColor')
        });

        var checks = $row.data('checks');
        if (typeof checks === 'string') {
            checks = JSON.parse(checks);
        }
        renderChecks(checks);

        $('#recApproveBtn').toggle($row.data('badge') === 'green');

        $('#nhTableCol').removeClass('col-lg-12').addClass('col-lg-8');
        $('#nhRecordCol').removeClass('d-none');
    }

    function closeRecord() {
        $('.nh-row').removeClass('active');
        $('#nhRecordCol').addClass('d-none');
        $('#nhTableCol').removeClass('col-lg-8').addClass('col-lg-12');
    }

    $(document).on('click', '.nh-row', function() {
        openRecord($(this));
    });

    $('#nhRecordClose').on('click', closeRecord);

    var learnerItems = [
        { icon: 'ti-file-text', color: 'blue', title: 'Employee Handbook v5.1', sub: 'Document signature', status: 'Signed', cls: 'green' },
        { icon: 'ti-file-text', color: 'indigo', title: 'ASARCO Code of Conduct v4.2', sub: 'Document signature', status: 'Due Aug 22', cls: 'yellow' },
        { icon: 'ti-school', color: 'blue', title: 'ASARCO Safety Orientation', sub: 'LMS pre-course - Minimum score 80%', status: '72% complete', cls: 'blue' },
        { icon: 'ti-school', color: 'gray', title: 'Respectful Workplace', sub: 'LMS pre-course', status: 'Not started', cls: 'gray' },
        { icon: 'ti-id', color: 'orange', title: 'MSHA 5000-23', sub: 'Upload or confirm current certificate', status: 'Under review', cls: 'yellow' },
        { icon: 'ti-calendar', color: 'green', title: 'New Hire Orientation', sub: 'Ray Training Center - Aug 24 - 8:00 AM', status: 'Seat reserved', cls: 'blue' }
    ];

    function openLearnerPopup() {
        var $row = $('.nh-row.active');
        if (!$row.length) return;

        var name = String($row.data('name') || '');
        var first = name.split(' ')[0] || 'there';
        var pct = Number($row.data('progress') || 0);
        var start = String($row.data('start') || '');
        var done = Math.round(pct / 12.5);
        if (done > 8) done = 8;
        var m = start.match(/([A-Za-z]+)\s+(\d{1,2}),\s+(\d{4})/);

        $('#lpWelcomeName').text('Welcome, ' + first + '.');
        $('#lpPct').text(pct + '%');
        $('#lpProgFill').css({
            width: pct + '%',
            background: '#4caf50'
        });
        $('#lpProgMeta').text(done + ' of 8 requirements complete · Target ' + start);
        $('#lpStartDay').text(m ? m[2] : '—');
        $('#lpStartMon').text(m ? (m[1].slice(0, 3).toUpperCase() + ' ' + m[3]) : '');

        var html = '';
        learnerItems.forEach(function(item) {
            html += '<a href="javascript:void(0)" class="wf-change">' +
                '<span class="wf-change-ico ' + item.color + '"><i class="ti ' + item.icon + '"></i></span>' +
                '<div class="info"><b>' + item.title + '</b><small>' + item.sub + '</small></div>' +
                '<span class="wf-badge ' + item.cls + '">' + item.status + '</span>' +
                '<span class="arrow"><i class="ti ti-chevron-right"></i></span>' +
                '</a>';
        });
        $('#lpChecks').html(html);
        $('#learnerViewModal').modal('show');
    }

    $('#nhViewAsLearner').on('click', function(e) {
        e.preventDefault();
        openLearnerPopup();
    });
</script>
@endsection
