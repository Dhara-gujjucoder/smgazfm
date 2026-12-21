@extends('layouts.module')

@section('title')
    {{ $page_title }}
@endsection

<!-- Custom Style Section -->
@section('custom_style')
    <link href="{{ asset('css/new-doc.css') }}" rel="stylesheet">
    <script src="{{ asset('js/jquery.min.js') }}"></script>
@endsection

<!-- Content Section -->
@section('content')
    <div class="main-content">
        <div class="dashboard-middle-wrapper dc-wrap">

            <!-- Page head -->
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                <div class="d-flex gap-3 align-items-start">
                    <!-- <div class="dd-rec-ico" style="width:52px;height:52px;"><i class="ti ti-users"></i></div> -->
                    <div>
                        <!-- <p class="dc-eyebrow">SOW-10 · Employee Onboarding · Copper Core Development Program</p> -->
                        <p class="mb-0 text-muted">Give new Salaried and Hourly employees controlled access to
                            pre-coursework, documents, certifications and scheduled orientation before full activation.</p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="javascript:void(0)" class="btn btn-outline-secondary table-sm-btn big-btn">
                        <i class="ti ti-eye"></i> Preview pre-hire portal</a>
                    <a href="{{  route('admin.onboarding.create') }}" class="btn table-sm-btn big-btn redbg">
                        <i class="ti ti-plus"></i> Start onboarding</a>
                </div>
            </div>

            <!-- Tabs -->
            <div class="setting-tabs mb-3">
                <ul>
                    <li><a href="{{ route('admin.onboarding.index') }}" class="active">Dashboard</a></li>
                    <li><a href="{{ route('admin.onboarding.new-hire') }}">New hires</a></li>
                    <li><a href="{{ route('admin.onboarding.templates') }}">Programs &amp; templates</a></li>
                    <li><a href="{{ route('admin.onboarding.hr-review') }}">HR review</a></li>
                    <li><a href="{{ route('admin.onboarding.onboarding-matrix') }}">Onboarding matrix</a></li>
                </ul>
            </div>

            <!-- Info banner -->
            <div class="ob-banner">
                <div class="l">
                    <span class="ico"><i class="ti ti-shield-check"></i></span>
                    <div>
                        <b>One employee record · controlled access expansion</b>
                        <p>Pre-onboarding completion is retained against the future employee record. Full employee
                            permissions are released only after the HR activation gate.</p>
                    </div>
                </div>
                <div class="ob-flowtag">
                    <span class="a">Pre-onboarding</span>
                    <i class="ti ti-arrow-right text-muted"></i>
                    <span class="b">Active employee</span>
                </div>
            </div>

            <!-- Stat cards (theme gradient boxes) -->
            <div class="dashboard-big-box mb-3">
                <div class="row g-3">
                    <div class="col-md-6 col-lg">
                        <div class="dash-top-boxs">
                            <a href="javascript:void(0)" class="main-boxbg orange-gred-bg">
                                <div class="boxicon-round-cor"><i class="ti ti-user-plus"></i></div>
                                <div class="coun-title-main">
                                    <h3>42</h3>
                                    <div class="box-sib-title">In onboarding</div>
                                    <small>24 Hourly · 18 Salaried</small>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg">
                        <div class="dash-top-boxs">
                            <a href="javascript:void(0)" class="main-boxbg blue-gred-bg">
                                <div class="boxicon-round-cor"><i class="ti ti-calendar"></i></div>
                                <div class="coun-title-main">
                                    <h3>18</h3>
                                    <div class="box-sib-title">Starting in 14 days</div>
                                    <small>Across 5 ASARCO sites</small>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg">
                        <div class="dash-top-boxs">
                            <a href="javascript:void(0)" class="main-boxbg black-gred-bg">
                                <div class="boxicon-round-cor"><i class="ti ti-clipboard-check"></i></div>
                                <div class="coun-title-main">
                                    <h3>9</h3>
                                    <div class="box-sib-title">HR review queue</div>
                                    <small class="checks-highlights"> 3 certificate checks overdue</small>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg">
                        <div class="dash-top-boxs">
                            <a href="javascript:void(0)" class="main-boxbg green-gred-bg">
                                <div class="boxicon-round-cor"><i class="ti ti-circle-check"></i></div>
                                <div class="coun-title-main">
                                    <h3>7</h3>
                                    <div class="box-sib-title">Ready to activate</div>
                                    <small>All required gates complete</small>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg">
                        <div class="dash-top-boxs">
                            <a href="javascript:void(0)" class="main-boxbg gray-gred-bg">
                                <div class="boxicon-round-cor"><i class="ti ti-trending-up"></i></div>
                                <div class="coun-title-main">
                                    <h3>94%</h3>
                                    <div class="box-sib-title">On-time completion</div>
                                    <small>↑ 4.2% this quarter</small>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stepper -->
            <div class="ob-steps">
                @php
                    $obUrl = route('admin.onboarding.index');
                    $obSteps = [
                        ['1', '6', 'Invite pending', 'Secure access not yet accepted'],
                        ['2', '20', 'Pre-onboarding', 'Completing assigned requirements'],
                        ['3', '9', 'HR review', 'Evidence and identity review'],
                        ['4', '7', 'Ready to activate', 'Waiting for confirmed start'],
                        ['5', '31', 'Activated this month', 'Employee access released'],
                    ];
                @endphp
                @foreach ($obSteps as $s)
                    <a href="{{ $obUrl }}" class="ob-step">
                        <span class="num">{{ $s[0] }}</span>
                        <b>{{ $s[1] }}</b>
                        <div class="t">{{ $s[2] }}</div>
                        <div class="d">{{ $s[3] }}</div>
                    </a>
                @endforeach
            </div>

            <!-- Bottom split -->
            <div class="row g-3">
                <!-- Queue -->
                <div class="col-lg-8">
                    <div class=" h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0">New employee onboarding queue</h6>
                            <a class="hires-cls" href="{{ route('admin.onboarding.index') }}">View
                                all new hires <i class="ti ti-arrow-right"></i></a>
                        </div>
                        <div class="commontable tablesection invoice-table oddeven-table camp-tab-dark-color table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>
                                            <div class="updowndirection">New employee</div>
                                        </th>
                                        <th>
                                            <div class="updowndirection">Start date</div>
                                        </th>
                                        <th>
                                            <div class="updowndirection">Progress</div>
                                        </th>
                                        <th>
                                            <div class="updowndirection">Status</div>
                                        </th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $obQueue = [
                                            ['EM', '#039855', 'Elena Martinez', 'Salaried · Ray Complex · Safety Specialist', 'Aug 24, 2026', 86, '#039855', 'HR review', 'green'],
                                            ['MR', '#5170fe', 'Marcus Reed', 'Hourly · Ray Complex · Haul Truck Operator', 'Aug 31, 2026', 63, '#5170fe', 'Pre-onboarding', 'blue'],
                                            ['SA', '#EC930D', 'Sofia Alvarez', 'Hourly · Mission Complex · Crusher Operator', 'Sep 7, 2026', 38, '#EC930D', 'Pre-onboarding', 'blue'],
                                            ['NW', '#EC930D', 'Noah Williams', 'Salaried · Hayden Operations · Reliability Engineer', 'Sep 14, 2026', 14, '#f0994a', 'Invite pending', 'gray'],
                                        ];
                                    @endphp
                                    @foreach ($obQueue as $q)
                                        <tr class="dd-row" data-href="{{ route('admin.onboarding.new-hire') }}">
                                            <td>
                                                <div class="ob-emp">
                                                    <span class="ob-av" style="background:{{ $q[1] }}">{{ $q[0] }}</span>
                                                    <span>
                                                        <b>{{ $q[2] }}</b>
                                                        <small>{{ $q[3] }}</small>
                                                    </span>
                                                </div>
                                            </td>
                                            <td>{{ $q[4] }}</td>
                                            <td style="min-width:160px;">
                                                <div class="ob-prog">
                                                    <div class="bar"><span
                                                            style="width:{{ $q[5] }}%;background:{{ $q[6] }}"></span></div>
                                                    <span class="pct">{{ $q[5] }}%</span>
                                                </div>
                                            </td>
                                            <td><span class="wf-badge {{ $q[8] }}">{{ $q[7] }}</span></td>
                                            <td><span class="arrow"><i class="ti ti-chevron-right"></i></span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Upcoming activity -->
                <div class="col-lg-4">
                    <div class="bg-white border record-cls p-3 h-100 dd-rec">
                        <h6 class="mb-3">Upcoming onboarding activity</h6>
                        @php
                            $obActs = [
                                ['blue', 'ti-calendar', 'New Hire Orientation · Ray', '12 learners · Aug 24, 8:00 AM'],
                                ['orange', 'ti-clipboard-check', 'MSHA evidence reviews', '3 due today · HR review queue'],
                                ['indigo', 'ti-file-text', 'Employee Handbook v5.1', '26 of 31 new hires signed'],
                                ['green', 'ti-users', 'New employee activations', '7 scheduled this week'],
                            ];
                        @endphp
                        @foreach ($obActs as $a)
                            <a href="{{ route('admin.onboarding.index') }}" class="wf-change">
                                <span class="wf-change-ico {{ $a[0] }}"><i class="ti {{ $a[1] }}"></i></span>
                                <div class="info">
                                    <b>{{ $a[2] }}</b>
                                    <small>{{ $a[3] }}</small>
                                </div>
                                <span class="arrow"><i class="ti ti-chevron-right"></i></span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

<!-- Script Section -->
@section('script')
    <script>
        $('.setting-tabs ul li a').on('click', function () {
            $('.setting-tabs ul li a').removeClass('active');
            $(this).addClass('active');
        });

        $(document).on('click', 'tr.dd-row[data-href]', function () {
            window.location = $(this).data('href');
        });
    </script>
@endsection
