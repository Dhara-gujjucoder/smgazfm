@extends('layouts.module')

@section('title')
Signature matrices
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
            <div>
                <p class="dc-eyebrow">SOW-02 · Controlled Document Governance · Copper Core Development Program</p>
                <h3 class="fw-bold mb-1">Documents</h3>
                <p class="mb-0 text-muted">Create, classify, publish and govern every controlled document from one
                    version-aware repository.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="javascript:void(0)" class="btn btn-outline-secondary table-sm-btn big-btn">
                    <i class="ti ti-download"></i> Export repository</a>
                <a href="{{ route('admin.document.create') }}" class="btn table-sm-btn big-btn redbg">
                    <i class="ti ti-plus"></i> Create document</a>
            </div>
        </div>

        <!-- Tabs -->
        <div class="setting-tabs mb-3">
            <ul>
                <li><a href="{{ route('admin.document.dashboard') }}">Repository</a></li>
                <li><a href="{{ route('admin.document.categories.index') }}">Categories</a></li>
                <li><a href="{{ route('admin.document.workflow') }}">Workflow &amp; reviews</a></li>
                <li><a href="{{ route('admin.document.signature-matrices') }}" class="active">Signature matrices</a></li>
                <!-- <li><a href="javascript:void(0)">Audit history</a></li> -->
            </ul>
        </div>

        <!-- Stat cards (theme gradient boxes) -->
        @include('document-new.partials.stat-cards')

        <!-- Toggle + filters -->
        <div class=" d-flex justify-content-end align-items-center flex-wrap gap-3 mb-3">

            <div class="sm-filters">
                <div class="sm-filter">

                    <select class="form-control select2">
                        <option>All sites</option>
                        <option>Ray</option>
                        <option>Mission</option>
                        <option>Silver Bell</option>
                        <option>Hayden</option>
                    </select>
                </div>
                <div class="sm-filter">

                    <select class="form-control select2">
                        <option>All departments</option>
                    </select>
                </div>
                <div class="sm-filter">

                    <select class="form-control select2">
                        <option>All user types</option>
                    </select>
                </div>
                <div class="sm-filter">

                    <select class="form-control select2">
                        <option>All signature statuses</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Info note -->
        <div class="sm-note mb-4">
            <span class="sm-note-ico"><i class="ti ti-layout-grid"></i></span>
            <div>
                <b>Every result is version-specific and drillable</b>
                <p>Select any percentage or signature state to open the underlying assigned population, signing method
                    and audit record.</p>
            </div>
            <div class="sm-legend">
                <span><i style="background:#039855"></i> 90%+</span>
                <span><i style="background:#EC930D"></i> 70–89%</span>
                <span><i style="background:#d92d20"></i> Below 70%</span>
            </div>
        </div>

        <!-- Matrix -->
        <div class="resources-section">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0">Document × audience signature matrix</h6>
                <small class="text-muted">Current published versions</small>
            </div>
            <div class="table-responsive">
                <table class="sm-matrix">
                    <thead>
                        <tr>
                            <th>Signature required document</th>
                            <th>Ray</th>
                            <th>Mission</th>
                            <th>Silver Bell</th>
                            <th>Hayden</th>
                            <th>Contractors</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        // [doc, version] then cells: [site => [pct, state, color]]
                        $sites = ['Ray', 'Mission', 'Silver Bell', 'Hayden', 'Contractors'];
                        $smRows = [
                        ['Drug & Alcohol Policy', 'v3.2', [[88, 'Attention', 'green'], [84, 'Attention', 'green'], [79, 'Attention', 'yellow'], [91, 'Current', 'green'], [72, 'Attention', 'yellow']]],
                        ['Safety & Health Rulebook', 'v6.0', [[97, 'Current', 'green'], [93, 'Current', 'green'], [91, 'Current', 'green'], [96, 'Current', 'green'], [89, 'Attention', 'green']]],
                        ['Contractor Access Rules', 'v2.1', [[82, 'Attention', 'green'], [74, 'Attention', 'yellow'], [68, 'Overdue', 'red'], [80, 'Attention', 'green'], [76, 'Attention', 'yellow']]],
                        ['MSHA Rules Acknowledgement', 'v1.4', [[71, 'Attention', 'yellow'], [65, 'Overdue', 'red'], [59, 'Overdue', 'red'], [69, 'Overdue', 'yellow'], [63, 'Overdue', 'red']]],
                        ];
                        @endphp
                        @foreach ($smRows as $row)
                        <tr>
                            <td style="width:230px;">
                                <div class="sm-doc">
                                    <b>{{ $row[0] }} {{ $row[1] }}</b>
                                    <small>Click a cell for signatory records</small>
                                </div>
                            </td>
                            @foreach ($row[2] as $i => $cell)
                            <td>
                                <div class="sm-cell {{ $cell[2] }}" role="button" tabindex="0"
                                    data-doc="{{ $row[0] }} {{ $row[1] }}" data-site="{{ $sites[$i] }}"
                                    data-pct="{{ $cell[0] }}">
                                    <b>{{ $cell[0] }}%</b>
                                    <small>{{ $cell[1] }}</small>
                                </div>
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Side popup: version-specific signatory detail -->
<div class="offcanvas offcanvas-end sm-oc" tabindex="-1" id="signatoryDetail">
    <div class="offcanvas-header border-bottom">
        <div>
            <div class="sm-oc-eyebrow">Version-specific signatory detail</div>
            <h4 id="ocDoc">Drug &amp; Alcohol Policy v3.2</h4>
            <div class="site" id="ocSite">Silver Bell</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="dv-sign-overview mb-2">
            <div class="dv-sign-chart">
                <canvas id="completionChart"
                    data-signed="196"
                    data-pending="40"
                    data-overdue="12"
                    data-complete="79"></canvas>
            </div>
            <div class="dv-sign-kpis">
                <div class="dv-sign-kpi dv-sign-kpi-signed">
                    <small>Signed</small>
                    <b id="ocSigned">196</b>
                </div>
                <div class="dv-sign-kpi dv-sign-kpi-pending">
                    <small>Pending</small>
                    <b id="ocPending">40</b>
                </div>
                <div class="dv-sign-kpi dv-sign-kpi-overdue">
                    <small>Overdue</small>
                    <b id="ocOverdue">12</b>
                </div>
            </div>
        </div>

        <div class="sm-oc-sec">Signing route breakdown</div>
        <div class="sm-bar-row">
            <div class="top"><span><b>Account e-sign</b> <small>134 assigned</small></span><b>82%</b></div>
            <div class="sm-bar"><span style="width:82%;background:#039855"></span></div>
        </div>
        <div class="sm-bar-row">
            <div class="top"><span><b>Employee number + validation</b> <small>76 assigned</small></span><b>64%</b></div>
            <div class="sm-bar"><span style="width:64%;background:#EC930D"></span></div>
        </div>
        <div class="sm-bar-row">
            <div class="top"><span><b>Facilitator / witness</b> <small>38 assigned</small></span><b>47%</b></div>
            <div class="sm-bar"><span style="width:47%;background:#d92d20"></span></div>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <div class="sm-oc-sec mb-0">Underlying signatory records</div>
            <a href="javascript:void(0)" style="font-size:12px;color:var(--secondary-color,#d22730);">Filter</a>
        </div>
        @php
        $smRecs = [
        ['DG', '#039855', 'Danny Garcia', 'EMP-10482 · Account e-sign', 'Signed', 'green', 'Aug 3, 2026'],
        ['MA', '#EC930D', 'Maria Alvarez', 'EMP-11219 · Hourly validation', 'Pending', 'yellow', 'Due Aug 9'],
        ['TB', '#d92d20', 'Taylor Brooks', 'CTR-4401 · Facilitator / witness', 'Overdue', 'red', 'Due Aug 1'],
        ['JR', '#039855', 'Jose Ramirez', 'EMP-09871 · Account e-sign', 'Signed', 'green', 'Jul 29, 2026'],
        ];
        @endphp
        @foreach ($smRecs as $rec)
        <a href="{{ route('admin.document.dashboard') }}" class="sm-rec">
            <span class="sm-rec-av" style="background:{{ $rec[1] }}">{{ $rec[0] }}</span>
            <div class="info">
                <b>{{ $rec[2] }}</b>
                <small>{{ $rec[3] }}</small>
            </div>
            <div class="text-end">
                <span class="sm-pill {{ $rec[5] }}" data-bs-toggle="tooltip" data-bs-placement="left"
                    title="{{ $rec[4] }} · {{ $rec[6] }}">{{ $rec[4] }}</span>
                <div style="font-size:10px;color:#8a8a8a;margin-top:3px;">{{ $rec[6] }}</div>
            </div>
        </a>
        @endforeach
    </div>
    <div class="sm-oc-foot">
        <a href="javascript:void(0)" class="bntsize table-sm-btn big-btn blackbg">Send reminders</a>
        <a href="javascript:void(0)" class="table-sm-btn big-btn bluebg">Export signatory detail</a>
    </div>
</div>
@endsection

<!-- Script Section -->
@section('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $('.setting-tabs ul li a').on('click', function() {
        if ($(this).attr('href') === 'javascript:void(0)') {
            $('.setting-tabs ul li a').removeClass('active');
            $(this).addClass('active');
        }
    });

    $('.sm-toggle a').on('click', function() {
        $('.sm-toggle a').removeClass('active');
        $(this).addClass('active');
    });

    // Move offcanvas + backdrop to <body>
    $(function() {
        $('#signatoryDetail').appendTo('body');
        if (!document.getElementById('smBackdrop')) {
            $('body').append('<div id="smBackdrop" class="sm-backdrop"></div>');
        }
    });

    var smChart = null;
    var smCompletePct = 79;

    function smRenderChart(signed, pending, overdue, complete) {
        var chartEl = document.getElementById('completionChart');
        if (!chartEl || typeof Chart === 'undefined') {
            return;
        }

        smCompletePct = complete;
        chartEl.dataset.signed = signed;
        chartEl.dataset.pending = pending;
        chartEl.dataset.overdue = overdue;
        chartEl.dataset.complete = complete;

        if (smChart) {
            smChart.data.datasets[0].data = [signed, pending, overdue];
            smChart.update();
            smChart.resize();
            return;
        }

        smChart = new Chart(chartEl, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [signed, pending, overdue],
                    backgroundColor: ['#039855', '#EC930D', '#d92d20'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    spacing: 0,
                    hoverOffset: 0,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                cutout: '72%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label(context) {
                                const labels = ['Signed', 'Pending', 'Overdue'];
                                return `${labels[context.dataIndex]}: ${context.raw}`;
                            },
                        },
                    },
                },
            },
            plugins: [{
                id: 'completionCenterText',
                beforeDraw(chart) {
                    const {
                        ctx,
                        chartArea
                    } = chart;
                    if (!chartArea) {
                        return;
                    }

                    ctx.save();
                    const centerX = (chartArea.left + chartArea.right) / 2;
                    const centerY = (chartArea.top + chartArea.bottom) / 2;

                    ctx.textAlign = 'center';
                    ctx.fillStyle = '#EC930D';
                    ctx.font = '700 24px Inter, Arial, sans-serif';
                    ctx.fillText(`${smCompletePct}%`, centerX, centerY - 2);

                    ctx.fillStyle = '#8a8a8a';
                    ctx.font = '500 11px Inter, Arial, sans-serif';
                    ctx.fillText('complete', centerX, centerY + 16);
                    ctx.restore();
                },
            }],
        });
    }

    function smOpen() {
        var ocEl = document.getElementById('signatoryDetail');
        $('#smBackdrop').addClass('show');
        document.body.style.overflow = 'hidden';
        if (window.bootstrap && bootstrap.Offcanvas) {
            bootstrap.Offcanvas.getOrCreateInstance(ocEl, {
                backdrop: false,
                scroll: true
            }).show();
        } else {
            ocEl.classList.add('show');
            ocEl.style.visibility = 'visible';
            smRenderChart(
                parseInt(document.getElementById('ocSigned').textContent, 10) || 0,
                parseInt(document.getElementById('ocPending').textContent, 10) || 0,
                parseInt(document.getElementById('ocOverdue').textContent, 10) || 0,
                smCompletePct
            );
        }
    }

    function smClose() {
        var ocEl = document.getElementById('signatoryDetail');
        $('#smBackdrop').removeClass('show');
        document.body.style.overflow = '';
        if (window.bootstrap && bootstrap.Offcanvas) {
            var inst = bootstrap.Offcanvas.getInstance(ocEl);
            if (inst) inst.hide();
        } else {
            ocEl.classList.remove('show');
            ocEl.style.visibility = 'hidden';
        }
    }

    $(document).on('shown.bs.offcanvas', '#signatoryDetail', function() {
        smRenderChart(
            parseInt(document.getElementById('ocSigned').textContent, 10) || 0,
            parseInt(document.getElementById('ocPending').textContent, 10) || 0,
            parseInt(document.getElementById('ocOverdue').textContent, 10) || 0,
            smCompletePct
        );
    });

    // Cell click -> open side popup with that cell's data
    $(document).on('click', '.sm-cell', function() {
        var pct = parseInt($(this).data('pct'), 10) || 0;
        var assigned = 248;
        var signed = Math.round(assigned * pct / 100);
        var rest = assigned - signed;
        var overdue = pct >= 90 ? Math.round(rest * 0.1) : (pct >= 70 ? Math.round(rest * 0.35) : Math.round(rest * 0.65));
        var pending = rest - overdue;

        $('#ocDoc').text($(this).data('doc'));
        $('#ocSite').text($(this).data('site'));
        $('#ocSigned').text(signed);
        $('#ocPending').text(pending);
        $('#ocOverdue').text(overdue);
        smCompletePct = pct;
        smOpen();
        $('#signatoryDetail [data-bs-toggle="tooltip"]').each(function() {
            bootstrap.Tooltip.getOrCreateInstance(this);
        });
    });

    $(document).on('click', '#signatoryDetail .btn-close, #smBackdrop', smClose);
</script>
@endsection