@extends('layouts.module')

@section('title')
Programs &amp; Templates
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
                <li><a href="{{ route('admin.onboarding.templates') }}" class="active">Programs &amp; templates</a></li>
                <li><a href="{{ route('admin.onboarding.hr-review') }}">HR review</a></li>
                <li><a href="{{ route('admin.onboarding.onboarding-matrix') }}">Onboarding matrix</a></li>
            </ul>
        </div>

        <div class="row g-3 tpl-layout">

            <div class="col-xl-3 col-lg-4">
                <div class="wf-panel h-100" style="margin-top:0;">
                    <p class="dc-eyebrow">Reusable program library</p>
                    <h6 class="mb-3">Onboarding programs</h6>
                    @php
                    $obPrograms = [
                    ['Hourly Mine Operations', '455 assigned', 'blue', 'ti-layout-list'],
                    ['ASARCO Arizona Employee', '312 assigned', 'green', 'ti-users'],
                    ['Hourly Processing', '189 assigned', 'orange', 'ti-settings'],
                    ['Library Maintenance', '74 assigned', 'indigo', 'ti-books'],
                    ];
                    @endphp
                    @foreach ($obPrograms as $i => $prog)
                    <a href="javascript:void(0)" class="wf-doc tpl-prog {{ $i === 0 ? 'is-selected' : '' }}"
                        data-name="{{ $prog[0] }}">
                        <div class="tpl-prog-inner">
                            <span class="tpl-prog-ico {{ $prog[2] }}"><i class="ti {{ $prog[3] }}"></i></span>
                            <div>
                                <h6>{{ $prog[0] }}</h6>
                                <div class="sub mb-0">{{ $prog[1] }}</div>
                            </div>
                        </div>
                    </a>
                    @endforeach
                    <a href="javascript:void(0)" class="bntsize table-sm-btn big-btn blackbg">
                        <i class="ti ti-plus"></i> Create new program
                    </a>
                </div>
            </div>

            <div class="col-xl-9 col-lg-8">
                <div class="wf-panel mb-3" style="margin-top:0;">
                    <div class="wf-panel-head" style="margin-bottom:0;">
                        <div>
                            <p class="dc-eyebrow mb-1">Program builder · Version 2.0</p>
                            <h5 id="builderProgramName">Hourly Mine Operations</h5>
                        </div>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="javascript:void(0)" class="bntsize table-sm-btn big-btn blackbg">Preview learner view</a>
                            <a href="javascript:void(0)" class="bntsize table-sm-btn big-btn redbg">Publish changes</a>
                        </div>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-xl-8">
                        <div class="wf-panel h-100" style="margin-top:0;">
                    <div class="dd-vh-head mb-3">
                        <b>Program blocks</b>
                        <a href="javascript:void(0)"><i class="ti ti-plus"></i> Add onboarding block</a>
                    </div>

                    @php
                    $obBlocks = [
                    ['1', 'orange', 'ti-user', 'User Management', 'Employee profile', 'Update required information and department. Set your line manager information.', 'Profile to choose', 'Employee profile', 'Automatically verify from user record', '3 days before anticipated start'],
                    ['2', 'indigo', 'ti-file-text', 'DOC-01 · Document Control', 'Controlled document', 'Assign a controlled / read-only document for acknowledgement, training, or information.', 'Document to assign', 'Controlled document', 'Learner acknowledgement required', '7 days before anticipated start'],
                    ['3', 'blue', 'ti-school', 'LMS · User Account', 'LMS pre-course', 'Assign an LMS pre-course with defined access levels, system permissions, and profile information.', 'Course to assign', 'LMS pre-course', 'Course completion required', '10 days before anticipated start'],
                    ['4', 'green', 'ti-certificate', 'T&amp;M-01 · Certification upload', 'Certification upload', 'Collect or upload certifications and credentials for validation before start date.', 'Upload type', 'Certification upload', 'HR validation required', '7 days before anticipated start'],
                    ['5', 'orange', 'ti-calendar', 'T&amp;M-02 · Training Calendar', 'Instructor-led class', 'Schedule a classroom and work with administrators to manage participation rosters.', 'Class to schedule', 'Instructor-led class', 'Attendance confirmation required', '5 days before anticipated start'],
                    ['6', 'green', 'ti-circle-check', 'Onboarding Status', 'HR approval &amp; activation', 'Once all materials are complete, activate the user to gain full access to all platform areas.', 'Activation step', 'HR approval &amp; activation', 'Manual HR approval required', 'On confirmed start date'],
                    ];
                    @endphp
                    <div id="tplBlockList">
                    @foreach ($obBlocks as $i => $block)
                    <div class="wf-doc tpl-block {{ $i === 0 ? 'is-selected' : '' }}"
                        data-cat="{{ $block[3] }}"
                        data-title="{{ $block[4] }}"
                        data-desc="{{ $block[5] }}"
                        data-icon="{{ $block[2] }}"
                        data-color="{{ $block[1] }}"
                        data-resource-label="{{ $block[6] }}"
                        data-resource="{{ $block[7] }}"
                        data-completion="{{ $block[8] }}"
                        data-due="{{ $block[9] }}">
                        <div class="tpl-block-row">
                            <span class="tpl-num">{{ $block[0] }}</span>
                            <span class="wf-change-ico {{ $block[1] }}"><i class="ti {{ $block[2] }}"></i></span>
                            <div class="info">
                                <small class="tpl-cat">{!! $block[3] !!}</small>
                                <b>{!! $block[4] !!}</b>
                                <small class="tpl-desc">{{ $block[5] }}</small>
                            </div>
                            <span class="tpl-sort">
                                <button type="button" class="btn p-0 border-0 tpl-move-up" title="Move up"><i class="ti ti-chevron-up"></i></button>
                                <button type="button" class="btn p-0 border-0 tpl-move-down" title="Move down"><i class="ti ti-chevron-down"></i></button>
                            </span>
                        </div>
                    </div>
                    @endforeach
                    </div>
                        </div>
                    </div>

                    <div class="col-xl-4">
                <div class="wf-panel h-100 dd-rec tpl-config" style="margin-top:0;">
                    <div class="dd-rec-head">
                        <h6>Block configuration</h6>
                        <span class="wf-badge blue">Required</span>
                    </div>
                    <div class="dd-rec-card">
                        <span class="wf-change-ico orange" id="cfgIcon"><i class="ti ti-user"></i></span>
                        <div>
                            <small class="tpl-cat" id="cfgCat">User Management</small>
                            <h5 id="cfgTitle">Employee profile</h5>
                            <p id="cfgDesc">Update required information and department. Set your line manager information.</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label id="cfgResourceLabel">Profile to choose</label>
                        <select class="form-control select2" id="cfgResource">
                            <option selected>Employee profile</option>
                            <option>Controlled document</option>
                            <option>LMS pre-course</option>
                            <option>Certification upload</option>
                            <option>Instructor-led class</option>
                            <option>HR approval &amp; activation</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Completion rule</label>
                        <select class="form-control select2" id="cfgCompletion">
                            <option selected>Automatically verify from user record</option>
                            <option>Learner acknowledgement required</option>
                            <option>Course completion required</option>
                            <option>HR validation required</option>
                            <option>Manual HR approval required</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Due date rule</label>
                        <select class="form-control select2" id="cfgDue">
                            <option selected>3 days before anticipated start</option>
                            <option>5 days before anticipated start</option>
                            <option>7 days before anticipated start</option>
                            <option>10 days before anticipated start</option>
                            <option>On confirmed start date</option>
                        </select>
                    </div>
                    <label class="tpl-check">
                        <input type="checkbox" checked>
                        Block further steps until completion
                    </label>
                    <a href="javascript:void(0)" class="bntsize table-sm-btn big-btn redbg">Save block configuration</a>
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
    $(document).on('click', '.tpl-prog', function(e) {
        e.preventDefault();
        $('.tpl-prog').removeClass('is-selected');
        $(this).addClass('is-selected');
        $('#builderProgramName').text($(this).data('name'));
    });

    function renumberBlocks() {
        $('#tplBlockList .tpl-block').each(function(i) {
            $(this).find('.tpl-num').text(i + 1);
        });
    }

    $(document).on('click', '.tpl-move-up, .tpl-move-down', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var $block = $(this).closest('.tpl-block');
        if ($(this).hasClass('tpl-move-up')) {
            var $prev = $block.prev('.tpl-block');
            if ($prev.length) {
                $block.insertBefore($prev);
            }
        } else {
            var $next = $block.next('.tpl-block');
            if ($next.length) {
                $block.insertAfter($next);
            }
        }
        renumberBlocks();
        $('.tpl-block').removeClass('is-selected');
        $block.addClass('is-selected').triggerHandler('click');
    });

    $(document).on('click', '.tpl-block', function() {
        $('.tpl-block').removeClass('is-selected');
        $(this).addClass('is-selected');
        var $b = $(this);
        $('#cfgIcon').attr('class', 'wf-change-ico ' + $b.data('color'))
            .html('<i class="ti ' + $b.data('icon') + '"></i>');
        $('#cfgCat').html($b.data('cat'));
        $('#cfgTitle').html($b.data('title'));
        $('#cfgDesc').text($b.data('desc'));
        $('#cfgResourceLabel').text($b.data('resource-label'));
        $('#cfgResource').val($b.data('resource')).trigger('change');
        $('#cfgCompletion').val($b.data('completion')).trigger('change');
        $('#cfgDue').val($b.data('due')).trigger('change');
    });
</script>
@endsection