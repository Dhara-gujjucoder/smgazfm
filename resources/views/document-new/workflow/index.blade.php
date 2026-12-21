@extends('layouts.module')

@section('title')
Workflow & reviews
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
                <li><a href="{{ route('admin.document.workflow') }}" class="active">Workflow &amp; reviews</a></li>
                <li><a href="{{ route('admin.document.signature-matrices') }}">Signature matrices</a></li>
                <!-- <li><a href="javascript:void(0)">Audit history</a></li> -->

            </ul>
        </div>

        <!-- Stat cards (theme gradient boxes) -->
        @include('document-new.partials.stat-cards')

        <!-- Workflow board -->
        @php
            $workflowColumns = $workflowColumns ?? [];
            $draftCol = $workflowColumns['draft'] ?? ['label' => 'Draft', 'dot' => 'gray', 'badge' => 'gray', 'items' => []];
            $reviewCol = $workflowColumns['owner_review'] ?? ['label' => 'Owner review', 'dot' => 'blue', 'badge' => 'blue', 'items' => []];
            $approvalCol = $workflowColumns['approval'] ?? ['label' => 'Approval', 'dot' => 'yellow', 'badge' => 'yellow', 'items' => []];
            $publishedCol = $workflowColumns['published'] ?? ['label' => 'Published', 'dot' => 'green', 'badge' => 'green', 'items' => []];
        @endphp
        <div class="wf-board">
            @foreach ([$draftCol, $reviewCol, $approvalCol] as $col)
                <div class="wf-col">
                    <div class="wf-col-head">
                        <span class="lbl"><span class="dot {{ $col['dot'] }}"></span> {{ $col['label'] }}</span>
                        <span class="cnt">{{ count($col['items']) }}</span>
                    </div>
                    @forelse ($col['items'] as $item)
                        <div class="wf-doc">
                            <a href="{{ $item['url'] }}">
                                <div class="code">{{ $item['code'] }}</div>
                                <h6>{{ $item['title'] }}</h6>
                                <div class="sub">{{ $item['category'] }}</div>
                                <span class="wf-badge {{ $item['badge'] }}">{{ $item['status_label'] }}</span>
                            </a>
                        </div>
                    @empty
                        <p class="wf-empty mb-0">No documents in this stage.</p>
                    @endforelse
                </div>
            @endforeach
        </div>
        <div class="wf-col">
            <div class="wf-col-head">
                <span class="lbl"><span class="dot {{ $publishedCol['dot'] }}"></span> {{ $publishedCol['label'] }}</span>
                <span class="cnt">{{ count($publishedCol['items']) }}</span>
            </div>
            <div class="number-row">
                @forelse ($publishedCol['items'] as $item)
                    <div class="wf-doc">
                        <a href="{{ $item['url'] }}">
                            <div class="code">{{ $item['code'] }}</div>
                            <h6>{{ $item['title'] }}</h6>
                            <div class="sub">{{ $item['category'] }}</div>
                            <span class="wf-badge {{ $item['badge'] }}">{{ $item['status_label'] }}</span>
                        </a>
                    </div>
                @empty
                    <p class="wf-empty mb-0">No published documents yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Bottom split -->
        <div class="reviewcls">
            <div class="row g-3 ">
                <!-- Upcoming review schedule -->
                <div class="col-lg-7">
                    <div class="wf-panel">
                        <div class="wf-panel-head">
                            <h5>Upcoming review schedule</h5>
                        </div>
                        @forelse (($workflowReviews ?? []) as $r)
                        <a href="{{ $r['url'] }}" class="wf-review-item">
                            <div class="wf-date {{ $r['soon'] }}">
                                <small>{{ $r['month'] }}</small>
                                <b>{{ $r['day'] }}</b>
                            </div>
                            <div class="info">
                                <b>{{ $r['title'] }}</b>
                                <small>{{ $r['meta'] }}</small>
                            </div>
                            <span class="wf-badge {{ $r['tone'] }}">{{ $r['badge'] }}</span>
                            <span class="arrow"><i class="ti ti-chevron-right"></i></span>
                        </a>
                        @empty
                        <p class="wf-empty mb-0">No upcoming reviews scheduled.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Hourly employee signing + connected changes -->
                <div class="col-lg-5">
                    <div class="wf-panel">
                        <h5 class="mb-2" style="font-size:16px;font-weight:700;">Hourly employee signing</h5>
                        <div class="wf-sign-ico"><i class="ti ti-writing-sign"></i></div>
                        <h6 style="font-size:14px;font-weight:700;margin-bottom:4px;">Employee number + secondary validation
                        </h6>
                        <p class="text-muted" style="font-size:12px;">Hourly employees can sign a controlled version using
                            their employee number and an approved validation factor, or through an identified facilitator and
                            witness.</p>
                        <div class="wf-check"><i class="ti ti-check"></i> Version and timestamp recorded</div>
                        <div class="wf-check"><i class="ti ti-check"></i> Facilitator and witness recorded</div>
                        <div class="wf-check"><i class="ti ti-check"></i> Duplicate signing prevented</div>
                    </div>


                </div>
            </div>
        </div>
        <div class="wf-panel">
            <h5 class="mb-2" style="font-size:16px;font-weight:700;">Connected document changes</h5>
            @forelse (($workflowChanges ?? []) as $ch)
            <a href="{{ $ch['url'] }}" class="wf-change">
                <span class="wf-change-ico {{ $ch['tone'] }}"><i class="ti ti-link"></i></span>
                <div class="info">
                    <b>{{ $ch['title'] }}</b>
                    <small>{{ $ch['meta'] }}</small>
                </div>
                <span class="arrow"><i class="ti ti-chevron-right"></i></span>
            </a>
            @empty
            <p class="wf-empty mb-0">No connected document changes yet.</p>
            @endforelse
        </div>

    </div>
</div>
@endsection

<!-- Script Section -->
@section('script')
<script>
    $('.setting-tabs ul li a').on('click', function() {
        if ($(this).attr('href') === 'javascript:void(0)') {
            $('.setting-tabs ul li a').removeClass('active');
            $(this).addClass('active');
        }
    });
</script>
@endsection