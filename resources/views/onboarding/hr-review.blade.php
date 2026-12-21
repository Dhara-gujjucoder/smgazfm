@extends('layouts.module')

@section('title')
    HR Review
@endsection

@section('custom_style')
    <link href="{{ asset('css/new-doc.css') }}" rel="stylesheet">
    <script src="{{ asset('js/jquery.min.js') }}"></script>
@endsection

@section('content')
    <div class="main-content">
        <div class="dashboard-middle-wrapper dc-wrap">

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

            <div class="setting-tabs mb-3">
                <ul>
                    <li><a href="{{ route('admin.onboarding.index') }}">Dashboard</a></li>
                    <li><a href="{{ route('admin.onboarding.new-hire') }}">New hires</a></li>
                    <li><a href="{{ route('admin.onboarding.templates') }}">Programs &amp; templates</a></li>
                    <li><a href="{{ route('admin.onboarding.hr-review') }}" class="active">HR review</a></li>
                    <li><a href="{{ route('admin.onboarding.onboarding-matrix') }}">Onboarding matrix</a></li>
                </ul>
            </div>

            <div class="dashboard-big-box mb-3">
                <div class="row g-3">
                    <div class="col-md-6 col-lg-3">
                        <div class="dash-top-boxs">
                            <a href="javascript:void(0)" class="main-boxbg orange-gred-bg">
                                <div class="boxicon-round-cor"><i class="ti ti-clipboard-list"></i></div>
                                <div class="coun-title-main">
                                    <h3>9</h3>
                                    <div class="box-sib-title">Awaiting HR review</div>
                                    <small>Across 4 onboarding programs</small>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="dash-top-boxs">
                            <a href="javascript:void(0)" class="main-boxbg blue-gred-bg">
                                <div class="boxicon-round-cor"><i class="ti ti-certificate"></i></div>
                                <div class="coun-title-main">
                                    <h3>5</h3>
                                    <div class="box-sib-title">Certificate validation</div>
                                    <small>3 MSHA + 2 role-specific</small>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="dash-top-boxs">
                            <a href="javascript:void(0)" class="main-boxbg black-gred-bg">
                                <div class="boxicon-round-cor"><i class="ti ti-file-alert"></i></div>
                                <div class="coun-title-main">
                                    <h3>2</h3>
                                    <div class="box-sib-title">Document exceptions</div>
                                    <small>Version-specific signatures</small>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="dash-top-boxs">
                            <a href="javascript:void(0)" class="main-boxbg green-gred-bg">
                                <div class="boxicon-round-cor"><i class="ti ti-circle-check"></i></div>
                                <div class="coun-title-main">
                                    <h3>7</h3>
                                    <div class="box-sib-title">Ready for activation</div>
                                    <small>Confirmed starts required</small>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @php
                $hrQueue = [
                    [
                        'initials' => 'PM', 'color' => '#EC930D',
                        'title' => 'MSHA 5000-23 certificate',
                        'sub' => 'Hans Meinherz · Certificate validation',
                        'when' => 'Today', 'status' => 'Review', 'badge' => 'yellow',
                    ],
                    [
                        'initials' => 'GT', 'color' => '#039855',
                        'title' => 'Final activation review',
                        'sub' => 'Gabriela Torres · All program requirements complete',
                        'when' => 'Today', 'status' => 'Ready', 'badge' => 'green',
                    ],
                    [
                        'initials' => 'JH', 'color' => '#d22730',
                        'title' => 'Employee Handbook v5.1',
                        'sub' => 'Julian Hayes · Signature identity exception',
                        'when' => 'Yesterday', 'status' => 'Exception', 'badge' => 'yellow',
                    ],
                    [
                        'initials' => 'AM', 'color' => '#5170fe',
                        'title' => 'Supervisor approval',
                        'sub' => 'Avery Morgan · Hiring manager confirmation',
                        'when' => 'Yesterday', 'status' => 'Review', 'badge' => 'blue',
                    ],
                ];
                $hrChecksL = [
                    'All documentation confirmed',
                    'Previous personnel record verified',
                    'Orientation seat reserved',
                ];
                $hrChecksR = [
                    'Required document signatures verified',
                    'Required certificates accounted',
                    'Payroll number assigned',
                ];
                $hrFlow = ['Profile', 'Documents', 'Pre-course', 'Certificates', 'Class', 'HR activation'];
            @endphp

            <div class="row g-3">
                <div class="col-lg-7">
                    <div class="wf-panel h-100" style="margin-top:0;">
                        <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <h6 class="mb-0">HR onboarding review queue</h6>
                        </div>
                        <div class="search-bars mb-3">
                            <div class="sm-filters">
                                <div class="sm-filter search-bar w-100">
                                    <div class="dt-search w-100">
                                        <input type="search" class="dt-input form-control" placeholder="Search review queue...">
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                        @foreach ($hrQueue as $i => $q)
                            <a href="javascript:void(0)" class="wf-change  {{ $i === 1 ? 'active' : '' }}">
                                <span class="ob-av" style="background:{{ $q['color'] }}">{{ $q['initials'] }}</span>
                                <div class="info">
                                    <b>{{ $q['title'] }}</b>
                                    <small>{{ $q['sub'] }}</small>
                                </div>
                                <small class="text-muted">{{ $q['when'] }}</small>
                                <span class="wf-badge {{ $q['badge'] }}">{{ $q['status'] }}</span>
                                <span class="arrow"><i class="ti ti-chevron-right"></i></span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="bg-white border record-cls p-3 h-100 dd-rec">
                        <div class="dd-rec-head">
                            <h6>Activation gate</h6>
                        </div>
                        <div class="dd-rec-card">
                            <span class="ob-av" style="background:#039855">GT</span>
                            <div>
                                <h5>Gabriela Torres</h5>
                                <p>Hourly · Silver Bell Maintenance · Industrial Mechanic</p>
                            </div>
                        </div>

                        <div class="dd-flow">
                            @foreach ($hrFlow as $fi => $fl)
                                <div class="dd-flow-step {{ $fi === 5 ? 'current' : '' }}">
                                    <div class="dd-flow-dot">
                                        @if ($fi === 5)
                                            6
                                        @else
                                            <i class="ti ti-check"></i>
                                        @endif
                                    </div>
                                    <small>{{ $fl }}</small>
                                </div>
                            @endforeach
                        </div>

                        <div class="dd-vh">
                            <div class="row g-2">
                                <div class="col-md-6 col-sm-12">
                                    @foreach ($hrChecksL as $c)
                                        <div class="dd-vh-item">
                                            <span class="dd-vh-dot"></span>
                                            <div><b>{{ $c }}</b></div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    @foreach ($hrChecksR as $c)
                                        <div class="dd-vh-item">
                                            <span class="dd-vh-dot"></span>
                                            <div><b>{{ $c }}</b></div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="ob-banner mb-3">
                            <div class="l">
                                <span class="ico"><i class="ti ti-shield-check"></i></span>
                                <div>
                                    <b>Activation expands this same user record.</b>
                                    <p>No duplicate record is created as onboarding history stays attached.</p>
                                </div>
                            </div>
                        </div>

                        <a href="javascript:void(0)" class="bntsize table-sm-btn big-btn redbg">
                            <i class="ti ti-check"></i> Approve employee activation
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('script')
<script>
    $(document).on('click', '.hr-q-item', function(e) {
        e.preventDefault();
        $('.hr-q-item').removeClass('active');
        $(this).addClass('active');
    });
</script>
@endsection
