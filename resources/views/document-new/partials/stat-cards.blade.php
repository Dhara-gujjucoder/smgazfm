@php
    $stats = $stats ?? \App\Models\ControlledDocument::dashboardStats();
@endphp
<div class="dashboard-big-box mb-3">
    <div class="row">
        <div class="col-md-6 col-lg-3">
            <div class="dash-top-boxs">
                <a href="{{ route('admin.document.dashboard') }}" class="main-boxbg black-gred-bg">
                    <div class="boxicon-round-cor"><i class="ti ti-files"></i></div>
                    <div class="coun-title-main">
                        <h3>{{ number_format($stats['total']) }}</h3>
                        <div class="box-sib-title">Controlled documents</div>
                        <small>{{ number_format($stats['published']) }} published</small>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="dash-top-boxs">
                <a href="{{ route('admin.document.dashboard', ['classification' => 'signature_required']) }}" class="main-boxbg orange-gred-bg">
                    <div class="boxicon-round-cor"><i class="ti ti-writing-sign"></i></div>
                    <div class="coun-title-main">
                        <h3>{{ number_format($stats['signature']) }}</h3>
                        <div class="box-sib-title">Signature required</div>
                        <small>Creates compliance tasks</small>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="dash-top-boxs">
                <a href="{{ route('admin.document.dashboard', ['classification' => 'company_document']) }}" class="main-boxbg blue-gred-bg">
                    <div class="boxicon-round-cor"><i class="ti ti-file-text"></i></div>
                    <div class="coun-title-main">
                        <h3>{{ number_format($stats['company']) }}</h3>
                        <div class="box-sib-title">Company documents</div>
                        <small>View on demand</small>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="dash-top-boxs">
                <a href="{{ route('admin.document.dashboard', ['status' => 'review_due']) }}" class="main-boxbg green-gred-bg">
                    <div class="boxicon-round-cor"><i class="ti ti-clock"></i></div>
                    <div class="coun-title-main">
                        <h3>{{ number_format($stats['reviews_due']) }}</h3>
                        <div class="box-sib-title">Reviews due</div>
                        <small>Next 30 days</small>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
