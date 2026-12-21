@extends('layouts.module')

@section('title')
    Onboarding Matrix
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
                    <li><a href="{{ route('admin.onboarding.hr-review') }}">HR review</a></li>
                    <li><a href="{{ route('admin.onboarding.onboarding-matrix') }}" class="active">Onboarding matrix</a></li>
                </ul>
            </div>

            <div class="search-bars">
                <div class="sm-filters g-2 mb-3">
                    <div class="sm-filter search-bar">
                        <div class="dt-search w-100">
                            <input type="search" class="dt-input form-control" placeholder="Search onboarding matrix...">
                        </div>
                    </div>
                    <div class="sm-filter">
                        <select class="form-control select2">
                            <option>All sites</option>
                            <option>Ray Complex</option>
                            <option>Mission Complex</option>
                            <option>Hayden Operations</option>
                            <option>Silver Bell</option>
                        </select>
                    </div>
                    <div class="sm-filter">
                        <select class="form-control select2">
                            <option>All employee types</option>
                            <option>Salaried</option>
                            <option>Hourly</option>
                        </select>
                    </div>
                    <div>
                        <a href="javascript:void(0)" class="bntsize table-sm-btn big-btn blackbg">
                            <i class="ti ti-download"></i> Export matrix</a>
                    </div>
                </div>
            </div>

            @php
                $dot = function ($state) {
                    $colors = [
                        'complete' => '#039855',
                        'progress' => '#5170fe',
                        'review' => '#EC930D',
                        'idle' => '#cfd3da',
                    ];
                    return $colors[$state] ?? $colors['idle'];
                };
                $mxRows = [
                    ['Elena Martinez', 'Salaried / Ray Complex', ['complete', 'complete', 'complete', 'review', 'complete', 'idle'], 80, '#039855'],
                    ['Marcus Reed', 'Hourly / Ray Complex', ['complete', 'complete', 'progress', 'idle', 'complete', 'idle'], 62, '#5170fe'],
                    ['Sofia Alvarez', 'Hourly / Mission Complex', ['complete', 'progress', 'idle', 'idle', 'idle', 'idle'], 20, '#EC930D'],
                    ['Noah Williams', 'Salaried / Hayden Operations', ['complete', 'progress', 'idle', 'idle', 'idle', 'idle'], 14, '#EC930D'],
                    ['Gabriela Torres', 'Hourly / Silver Bell', ['complete', 'complete', 'complete', 'complete', 'complete', 'complete'], 100, '#039855'],
                ];
                $mxCols = ['Profile', 'Documents', 'Pre-courses', 'Certificates', 'Class', 'Approval'];
            @endphp

            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                <h6 class="mb-0">New employee onboarding matrix</h6>
                <div class="sm-legend">
                    <span><i style="background:#039855"></i> Complete</span>
                    <span><i style="background:#5170fe"></i> In progress</span>
                    <span><i style="background:#EC930D"></i> Review</span>
                    <span><i style="background:#cfd3da"></i> Not started</span>
                </div>
            </div>

            <div class="commontable tablesection invoice-table oddeven-table camp-tab-dark-color table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th><div class="updowndirection">New employee</div></th>
                            @foreach ($mxCols as $col)
                                <th class="text-center"><div class="updowndirection">{{ $col }}</div></th>
                            @endforeach
                            <th><div class="updowndirection">Overall</div></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mxRows as $r)
                            <tr class="dd-row" data-href="{{ route('admin.onboarding.new-hire') }}">
                                <td>
                                    <div class="sm-doc">
                                        <b>{{ $r[0] }}</b>
                                        <small>{{ $r[1] }}</small>
                                    </div>
                                </td>
                                @foreach ($r[2] as $st)
                                    <td class="text-center">
                                        <span class="dd-vh-dot" style="background:{{ $dot($st) }};display:inline-block;margin:0;"></span>
                                    </td>
                                @endforeach
                                <td style="min-width:140px;">
                                    <div class="ob-prog">
                                        <div class="bar"><span style="width:{{ $r[3] }}%;background:{{ $r[4] }}"></span></div>
                                        <span class="pct">{{ $r[3] }}%</span>
                                    </div>
                                </td>
                                <td><i class="ti ti-chevron-right text-muted"></i></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
@endsection

@section('script')
<script>
    $(document).on('click', 'tr.dd-row[data-href]', function () {
        window.location = $(this).data('href');
    });
</script>
@endsection
