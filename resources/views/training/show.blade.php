@extends('layouts.module')

@section('custom_style')
    <link href="{{ asset('css/admin_style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/training_scheduler.css') }}" rel="stylesheet">
    <link href="{{ asset('css/training_scheduler_responsive.css') }}" rel="stylesheet">
    <link href="{{ asset('css/msha_form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/msha_form_responsive.css') }}" rel="stylesheet">
    <style>
        .disabled-section {
            opacity: 0.5;
            pointer-events: none;
        }

        .learner-signature-pad {
            width: 100%;
            height: 150px;
            border: 1px solid #ccc;
        }

        .asarco-signature-wrap {
            width: 100%;
        }

        .asarco-signatory-block .asarco-signature-pad {
            display: block;
            width: 100%;
            height: 150px;
            background-color: #ffffff;
            border: 1px solid #ccc;
            border-radius: 8px;
            touch-action: none;
            cursor: default;
        }

        .asarco-signatory-block label {
            display: block;
        }

        .asarco-signatory-block .asarco-side-heading {
            display: block;
            font-weight: 700 !important;
            color: #1f2430 !important;
            margin-bottom: 12px !important;
        }

        .asarco-existing-signature img {
            max-height: 80px;
            max-width: 100%;
            height: auto;
            display: block;
        }

        #completeTraining .asarco-view-signature,
        #regenerateAsarcoCertificateModal .asarco-view-signature {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 10px 12px;
            min-height: 70px;
            display: flex;
            align-items: center;
        }

        #completeTraining .asarco-view-signature img,
        #regenerateAsarcoCertificateModal .asarco-view-signature img {
            max-height: 90px;
            max-width: 100%;
            width: auto;
            object-fit: contain;
        }

        #completeTraining .asarco-view-missing,
        #regenerateAsarcoCertificateModal .asarco-view-missing {
            font-size: 13px;
            color: #c8102e;
            background: #fff5f6;
            border: 1px dashed #f5c2c7;
            border-radius: 8px;
            padding: 10px 12px;
            line-height: 1.4;
        }

        #completeTraining .asarco-signatory-block .error,
        #regenerateAsarcoCertificateModal .asarco-signatory-block .error {
            color: #dc3545;
            font-size: 13px;
            font-weight: 500;
            display: block;
            margin-top: 4px;
        }

        #completeTraining .asarco-complete-card,
        #regenerateAsarcoCertificateModal .asarco-complete-card {
            border: 1px solid #e8eaee;
            border-radius: 12px;
            background: #fff;
            padding: 16px 18px;
        }

        #completeTraining .asarco-view-block,
        #regenerateAsarcoCertificateModal .asarco-view-block {
            background: #f8f9fb;
            border: 1px solid #eef0f4;
            border-radius: 10px;
            padding: 14px;
            min-height: 100%;
        }

        #completeTraining .asarco-view-label,
        #regenerateAsarcoCertificateModal .asarco-view-label {
            font-size: 12px;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        #completeTraining .asarco-view-value,
        #regenerateAsarcoCertificateModal .asarco-view-value {
            font-size: 15px;
            color: #1f2430;
            font-weight: 500;
            word-break: break-word;
        }

        #completeTraining #asarco-certificate-signatories .asarco-signatory-block,
        #regenerateAsarcoCertificateModal #asarco-certificate-signatories .asarco-signatory-block {
            height: 100%;
        }

        #completeTraining .asarco-signature-wrap.asarco-signature-error,
        #regenerateAsarcoCertificateModal .asarco-signature-wrap.asarco-signature-error {
            outline: 1px solid #dc3545;
            border-radius: 8px;
        }

        /* Form wraps body+footer, so Bootstrap scrollable needs an explicit flex height chain. */
        #completeTraining .modal-dialog,
        #regenerateAsarcoCertificateModal .modal-dialog {
            max-height: calc(100vh - 2rem);
            margin: 1rem auto;
        }

        #completeTraining .modal-content,
        #regenerateAsarcoCertificateModal .modal-content {
            max-height: calc(100vh - 2rem);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        #completeTraining #completeTrainingForm,
        #regenerateAsarcoCertificateModal #regenerateAsarcoCertificateForm {
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
            min-height: 0;
            overflow: hidden;
        }

        #completeTraining .modal-body,
        #regenerateAsarcoCertificateModal .modal-body {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        #completeTraining .modal-header,
        #completeTraining .modal-footer,
        #regenerateAsarcoCertificateModal .modal-header,
        #regenerateAsarcoCertificateModal .modal-footer {
            flex-shrink: 0;
        }

        .file-item {
            display: inherit;
        }

        /* Title */
        #r-current-meeting .recurring-current-meeting>div:first-child {
            font-size: 17px !important;
            font-weight: 700 !important;
            color: #1f2430 !important;
            line-height: 1.35 !important;
            margin-bottom: 5px !important;
        }

        /* Manually Certificates accordion: keep missed badges aligned */
        #manualCertificatesAccordion .manual-cert-row {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        #manualCertificatesAccordion .manual-cert-row:last-child {
            margin-bottom: 0;
        }

        #manualCertificatesAccordion .manual-cert-row > .accordion-item {
            flex: 1 1 auto;
            min-width: 0;
            margin-bottom: 0;
            border: 1px solid rgba(0, 0, 0, 0.125);
            border-radius: 0.375rem;
            overflow: hidden;
        }

        #manualCertificatesAccordion .accordion-button {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            width: 100%;
        }

        #manualCertificatesAccordion .accordion-button::after {
            margin-left: 0 !important;
            flex-shrink: 0;

        }

        #manualCertificatesAccordion .manual-cert-learner {
            flex: 1 1 0;
            min-width: 0;
            overflow: hidden;
        }

        #manualCertificatesAccordion .manual-cert-badge {
            text-align: center;
            white-space: nowrap;
        }

        #manualCertificatesAccordion .manual-cert-msha-action-col {
            flex: 0 0 168px;
            width: 168px;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            justify-content: flex-start;
            gap: 0.35rem;
            
            padding-top: 0.85rem;
        }

        #manualCertificatesAccordion .manual-cert-msha-action,
        #manualCertificatesAccordion .manual-cert-asarco-action {
            width: fit-content;
            white-space: nowrap;
            padding: 12px 12px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
        }

        /* Meta row */
        #r-current-meeting .session-meta {
            margin-bottom: 14px !important;
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 8px 10px !important;
            font-size: 13px !important;
            color: #4b5563 !important;
        }

        #r-current-meeting .session-meta>span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 8px;
            background: #bf082a12;
            line-height: 1.3;
        }

        #r-current-meeting .session-meta i {
            font-size: 15px;
            color: #6b7280;
        }

        /* Description block */
        #r-current-meeting .recurring-current-meeting>div:last-child {
            font-size: 14px !important;
            line-height: 1.5 !important;
            padding-top: 12px;
            border-top: 1px solid #c5d0e2;
        }

        #r-current-meeting .recurring-current-meeting>div:last-child strong {
            display: block !important;
            margin-bottom: 4px !important;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .select-cls {
            border: 1px solid #e8eaee;
            border-radius: 12px;
            background: #fff;
            overflow: hidden;
        }

        /* Select All header */
        .select-cls>.d-flex {
            font-size: 14px !important;
            padding: 12px 14px !important;
            margin-bottom: 0 !important;
            border-bottom: 1px solid #e8eaee !important;
            background: #f8f9fb;
        }

        .select-cls label[for="selectAllUniqueLearners"] {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            cursor: pointer;
        }

        .select-cls #selectAllUniqueLearners {
            width: 18px;
            height: 18px;
            margin: 0 !important;
            border: 1.5px solid #c5cad3;
            border-radius: 5px;
            cursor: pointer;
            box-shadow: none;
        }

        .select-cls #selectAllUniqueLearners:checked {
            background-color: #c8102e;
            border-color: #c8102e;
        }

        .select-cls #selectAllUniqueLearners:focus {
            box-shadow: 0 0 0 3px rgba(200, 16, 46, 0.15);
        }

        /* Learners list */
        .select-cls #uniqueLearnersList {
            max-height: 300px !important;
            overflow-y: auto !important;
            font-size: 14px !important;
            padding: 4px;
        }

        .select-cls #uniqueLearnersList::-webkit-scrollbar {
            width: 6px;
        }

        .select-cls #uniqueLearnersList::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 8px;
        }

        /* Rows */
        .select-cls .unique-learner-row {
            padding: 12px 14px !important;
            margin: 0;
            border: none !important;
            border-bottom: 1px solid #eef0f3 !important;
            border-radius: 8px;
            gap: 12px;
            transition: background 0.15s ease;
        }

        .select-cls .unique-learner-row:last-child {
            border-bottom: none !important;
        }

        .select-cls .unique-learner-row label {
            flex: 1;
            margin: 0 !important;
            font-size: 14px;
            font-weight: 500;
            color: #1f2430;
            line-height: 1.4;
            cursor: pointer;
            word-break: break-word;
        }

        .select-cls .unique-learner-cb {
            width: 18px;
            height: 18px;
            margin: 0 !important;
            flex-shrink: 0;
            border: 1.5px solid #c5cad3;
            border-radius: 5px;
            cursor: pointer;
            box-shadow: none;
        }

        .select-cls .unique-learner-cb:checked {
            background-color: #c8102e;
            border-color: #c8102e;
        }

        .select-cls .unique-learner-cb:focus {
            box-shadow: 0 0 0 3px rgba(200, 16, 46, 0.15);
        }

        .msha-type-btn-row {
            padding: 10px 12px;
            min-height: auto;
        }

        .msha-type-btn-row .up-session-title {
            font-size: 14px;
        }

        .msha-type-btn-row .msha-type-status {
            display: block;
            margin-top: 2px;
        }

        .msha-type-btn-row.msha-type-completed {
            border-color: #b7dfc9;
            background: #f6fff9;
        }

        .msha-type-btn-row .open-msha-type-btn {
            background: #f39c12;
            box-shadow: 0 2px 8px rgba(243, 156, 18, 0.3);
        }

        .msha-type-btn-row .open-msha-type-btn:hover {
            background: #e67e22;
        }

        #openMSHAModal.msha-edit-action-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }


        /* 06-08-26 */
        /* No toggle arrow — rows are always expanded */
        #manualCertificatesAccordion .accordion-button::after {
            display: none !important;
        }

        #manualCertificatesAccordion .accordion-button {
            cursor: default;
            box-shadow: none !important;
            background-color: #fff !important;
            color: inherit !important;
        }
        body #manualCertificatesAccordion .manual-cert-msha-action-col {
            flex: 0 0 168px;
            width: 168px;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            justify-content: center;
            gap: 0.35rem;
            padding-top: 0;
        }

        #manualCertificatesAccordion .manual-cert-row {
            display: flex;
            align-items: stretch;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        #manualCertificatesAccordion{height:500px;overflow-y: auto;}
        #manualCertificatesAccordion .text-truncate {
            overflow: visible;
            text-overflow: unset;
            white-space: unset;
        }

        #manualCertificatesAccordion .list-unstyled li span i{padding-top: 3px;}

    </style>
@endsection

@section('content')

    <div class="session-details mb-4 learner-user-profile" style="background: linear-gradient(120deg, color-mix(in srgb, {{ $training->template?->training_types?->color ?? '#000000' }} 18%, #ffffff) 0%, #ffffff 60%);">
        <div class="profile_info session-new-profile {{ training_box_class($training) }}">
            <div class="session-data session-profile-data z-2">
                @if ($training->template->training_types?->icon)
                    <div class="session-profile-info">
                        <img src="{{ asset('storage/' . $training->template->training_types?->icon) }}">
                        <div class="cls-session-short-info-new">
                            <h3>{{ $training->template?->title }}</h3>
                            <span class="training-type">{{ $training->template?->training_types?->title }}
                            </span>
                        </div>
                    </div>
                @endif

                <ul class="session-list session-list-new">
                    <li><span>Date & Time:</span>{{ \Carbon\Carbon::parse($training->scheduled_on)->format('F d, Y') }}
                        - {{ \Carbon\Carbon::parse($training->scheduled_from)->format('h:i a') }} -
                        {{ \Carbon\Carbon::parse($training->scheduled_to)->format('h:i a') }}</li>
                    @php
                        use Carbon\Carbon;
                        $from = Carbon::createFromFormat('H:i:s', $training->scheduled_from);
                        $to = Carbon::createFromFormat('H:i:s', $training->scheduled_to);

                        // If $to is less than $from, assume it's the next day
                        if ($to->lessThan($from)) {
                            $to->addDay();
                        }

                        $totalMinutes = $from->diffInMinutes($to);
                        $diffInHours = intdiv($totalMinutes, 60);
                        $diffInMinutes = $totalMinutes % 60;
                    @endphp

                    <li>
                        <span>Duration:</span>
                        @if ($totalMinutes === 0)
                            0 minutes
                        @else
                            {{ $diffInHours > 0 ? $diffInHours . ' hour' . ($diffInHours > 1 ? 's' : '') : '' }}
                            {{ $diffInMinutes > 0 ? $diffInMinutes . ' minute' . ($diffInMinutes > 1 ? 's' : '') : '' }}
                        @endif
                    </li>
                    @if ($training->training_type == 1)
                        <li><span>Location:</span>
                            {{ __('Online Training') }}
                        </li>
                        <li>
                            <span>Meeting URL:</span>
                            <a href="{{ $training->meeting_url }}" class="meeting_url" target="_blank">
                                {{ $training->meeting_url }}
                            </a>
                            {{-- Only accepted learners will see the meeting link --}}
                            {{-- @if (in_array(auth()->user()->id, $training->learners->where('pivot.invitation_status', 2)->pluck('id')->toArray()))
                            @else
                                <a class="meeting_url">This Meeting URL is only visible after you accept this training.</a>
                            @endif --}}

                        </li>
                    @else
                        <li><span>Location:</span><span><strong>
                                    {{ $training->location->parentLocation->title ?? '-' }} </strong> -> <span>
                                    {{ $training->location->title }}</span>
                            </span>
                        </li>
                    @endif
                    @if (!$isOnlyLearner)
                        <li><span>Instructors:</span>
                            {{-- <div class="@if (!$loop->first) mt-2 @endif"> --}}
                            @if ($training->instructors->isNotEmpty())
                                <span>
                                    @foreach ($training->instructors as $key => $instructor)
                                        <div class="instruct-box">
                                            <strong><i class="ti ti-user"></i>{{--  $key+1 .'. ' --}}
                                                {{ $instructor->name }}</strong>
                                            @if ($instructor->learner_type == 2)
                                                <span><i class="ti ti-id"></i> {{ $instructor->payroll_id }}</span>
                                            @else
                                                {{-- <span><i class="ti ti-mail"></i> {{ $instructor->email }}</span> --}}
                                            @endif

                                            @if (!$loop->last)
                                            @endif
                                        </div>
                                    @endforeach
                                    @if ($canManageSchedule)
                                        <button class="table-sm-btn round-border-btn orangebg btn-black" data-bs-toggle="modal"
                                            data-bs-target="#instructorsModal">Update Instructors</button>
                                    @endif
                                </span>
                            @else
                                <span>-</span>
                            @endif
                        </li>
                    @endif
                    <li><span>Status:</span>
                        @if ($training->is_draft == 1)
                            <div class="table-sm-btn round-border-btn redbg">Draft</div>
                        @else
                            {!! $training->statusBadge() !!}
                        @endif
                    </li>
                </ul>
            </div>
        </div>

        <div class="progress-cls quiz-cls">
            <div class="cources-cls">
                <div class="box-widht-50 left-chart">
                    <div class="chart-container">
                        <canvas id="ResponseTime" width="200" height="200"
                            style="display: block; box-sizing: border-box; height: 200px; width: 200px;"></canvas>
                        <div class="chart-center-position">

                            @if ($training->training_type == 1)
                                <div class="chart-pers">
                                    {{ $training->learners->where('is_self_enrolled', 0)->count() }}</div>
                            @else
                                <div class="chart-pers">{{ $training->scheduled_capacity }} </div>
                            @endif
                            <div class="chart-cource">Capacity</div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="status-cls">
                <h6>Attendance Statistics</h6>
                <ul class="answer-cls">

                    <li>
                        <div class="cou-pro-color greencolorbg"></div>
                        <span> <strong id="present_count">{{ (int) ($present_count ?? 0) }}</strong>Present</span>
                    </li>
                    <li>
                        <div class="cou-pro-color yellowcolorbg"></div>
                        <span> <strong
                                id="absent_count">{{ (int) ($absent_count ?? 0) + (int) ($pending_attendance_count ?? 0) }}</strong>Absent/Pending</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="reporting-box col-pl">

            <div class="cour-rep-flex">
                <h2 id="attendance_rate">{{ $attendance_rate }}%</h2>
                <div class="ch-report"><span class="redbg"><i class="ti ti-clock-hour-4"></i>Attendance Rate</span>
                </div>
            </div>
        </div>
    </div>

    <div class="dash-resent-mb">
        @if ($training && ($training->description || $training->files->count() > 0))
            <div class="dash-resent-comp dashboard-resent-sec title-table-head-sec mb-0">
                <div class="files-section">
                    <div class="schedule-det-cont">
                        {{ $training->description }}
                        <div class="mt-3">
                            <strong class="me-1"><i class="ti ti-link"></i>Public Link:</strong><a
                                class="meeting_url mw-100 before-none" href="{{ url('/class') }}/{{ $training->slug }}"
                                target="_blank">
                                {{ url('/class') }}/{{ $training->slug }}</a>
                        </div>
                    </div>
                    @if ($training->files->count() > 0)
                        <div class="row mt-4">
                            @foreach ($training->files as $file)
                                @php
                                    $ext = strtolower(pathinfo($file->file_name, PATHINFO_EXTENSION));
                                @endphp
                                <div class="col-xxl-4 col-lg-6 col-md-6">
                                    <div class="session-box yellow-bg">
                                        <div class="file-icon-large {{ $ext }}">
                                            {{ $ext }}
                                            {{-- <div class="file-size">0.01 MB
                                        </div> --}}
                                        </div>
                                        <div class="session-content">
                                            <h3 class="session-title">{{ $file->file_name }}</h3>
                                        </div>
                                        <a href="{{ asset('storage/' . $file->file_path) }}" download=""
                                            class="download-btn">
                                            <i class="ti ti-download"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif
        <div id="alertNote"
            class="mt-3 submit-btn  documentFormNote  {{ $training->template->msha_certificate && !($certificate_deferred ?? false) ? '' : 'd-none' }}">
            <strong>Important: Location Permission Required</strong>
            <p>Please turn on your location and allow browser to access your location permission to proceed live photo
                capture in msha form.</p>
        </div>

        {{-- Recurring series navigator: every meeting of this series in one place. The current meeting
             is marked active; the rest are links that open that meeting in the same page. --}}
        @if (($recurrence_certificate_mode ?? '') === 'last_schedule' && ($series_schedules ?? collect())->count() > 1)
            <div class="dash-resent-comp dashboard-resent-sec title-table-head-sec mt-3">
                <div class="wrapper mb-0">
                    <div class="d-flex align-items-center justify-content-between flex-wrap mb-2">
                        <h3 class="mb-0" style="font-size:16px;font-weight:700;">
                            <i class="ti ti-calendar-repeat me-1"></i> Classes in Series
                            <span class="badge bg-secondary ms-1">{{ $series_schedules->count() }}</span>
                        </h3>
                        <span style="font-size:12.5px;color:#7f8c8d;">Click a meeting to open it.</span>
                    </div>

                    <div class="recurring-series-scroll"
                        style="display:flex;gap:10px;overflow-x:auto;padding:6px 2px 10px;">
                        @foreach ($series_schedules as $i => $s)
                            @php
                                $isActive = (int) $s->id === (int) $training->id;
                                $isMaster = empty($s->parent_schedule_id);
                            @endphp
                            <a href="{{ $isActive ? 'javascript:void(0)' : route('class_schedule.show', $s->id) }}"
                                class="recurring-series-item {{ $isActive ? 'active' : '' }}"
                                @if ($isActive) aria-current="true" @endif
                                style="flex:0 0 auto;min-width:150px;text-decoration:none;border-radius:10px;padding:10px 12px;
                                       border:1px solid {{ $isActive ? '#198754' : '#e5e7eb' }};
                                       background:{{ $isActive ? '#eafaf1' : '#fff' }};
                                       box-shadow:0 1px 2px rgba(0,0,0,.04);transition:.15s;">
                                <div class="d-flex align-items-center justify-content-between mb-1" style="gap:8px;">
                                    <span style="font-size:12px;font-weight:700;color:{{ $isActive ? '#198754' : '#374151' }};">
                                        Day {{ $i + 1 }}
                                    </span>
                                    @if ($isActive)
                                        <span class="badge bg-success" style="font-size:10px;">Current</span>
                                    @elseif ((int) $s->is_last_occurrence === 1)
                                        <span class="badge bg-primary" style="font-size:10px;">Last</span>
                                    @endif
                                </div>
                                <div style="font-size:13.5px;font-weight:600;color:#111827;">
                                    {{ \Carbon\Carbon::parse($s->scheduled_on)->format('M d, Y') }}
                                </div>
                                <div class="mt-1" style="font-size:11px;">{!! $s->statusBadge() !!}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="dash-resent-comp dashboard-resent-sec title-table-head-sec">
        <div class="atendee-list-wrapper learner-training-info">
            <div class="top-bar">

                <h2 class="heading" id="attendee_list_heading">Attendee List ({{ $accepted_count ?? 0 }})</h2>
                <div class="d-flex legend filter-box mt-0 mb-3 justify-content-end filter-sec">
                    <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i
                            class="ti ti-file-export"></i> Export</button>

                    <label class="legend-item table-sm-btn round-border-btn blackbg" for="filterbtncheck10">
                        <input class="btn-check" type="radio" name="filter_all" id="filterbtncheck10">
                        All<span id="all_count">({{ $training->learners->count() }})</span>
                    </label>
                    <label class="legend-item table-sm-btn round-border-btn greenbg" for="filterbtncheck1">
                        <input class="btn-check" type="radio" name="filter_status[]" id="filterbtncheck1"
                            value="2">
                        Accepted invitation<span id="accepted_count">({{ $accepted_count ?? 0 }})</span>
                    </label>
                    <label class="legend-item table-sm-btn round-border-btn orangebg" for="filterbtncheck2">
                        <input class="btn-check" type="radio" name="filter_status[]" id="filterbtncheck2"
                            value="1">
                        Not Accepted invitation<span id="pending_count">({{ $pending_count ?? 0 }})</span>
                    </label>
                    <label class="legend-item table-sm-btn round-border-btn redbg" for="filterbtncheck3">
                        <input class="btn-check" type="radio" name="filter_status[]" id="filterbtncheck3"
                            value="3">
                        Removed invitation<span id="rejected_count">({{ $rejected_count ?? 0 }})</span>
                    </label>
                </div>
            </div>

            <div class="room-filter mb-3 room-filter-signature-sec align-items-start">
                <div class="search-course-info">
                    <div class="form-setting form-search mb-2">
                        <input type="text" id="search" class="form-control d-block" name="search" placeholder="Search" onchange="loadData()">
                    </div>
                    <div class="note-box ms-auto"><strong>Note: </strong>Press Enter to search for learners.
                    </div>
                </div>
                <div class="filter-Attendee-sec me-auto">
                    <div class="all-filter-group">
                        <label><i class="ti ti-adjustments"></i> Filter by Group</label>
                        <select name="filter_group[]" id="filter_group" class="form-control select2"
                            onchange="loadData()" data-placeholder="Select Group">
                            <option value="0">Select Group</option>
                            @foreach ($groups as $group)
                                <option value="{{ $group->id }}">{{ $group->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="all-filter-group">
                        <label><i class="ti ti-signature"></i> Filter by Signature</label>
                        <select name="filter_signature" id="filter_signature" class="form-control select2"
                            onchange="loadData()" data-placeholder="All">
                            <option value="all">All</option>
                            <option value="signed">Signed</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>
                </div>

                @if ($training->status != 4 && $training->status != 5)
                    <div class="bulk-signature-upload-box bulk-new-signature-upload-box">
                        <input type="hidden" name="training_id" value="{{ $training->id }}">
                    </div>
                @endif

                @if ($canManageSchedule)
                    <div class="form-ch instructor_sign_div mb-0 ms-auto">
                        <button type="button" id="default_instructor_sign_button"
                            class="form-control sign-popup default_instructor_sign">Instructor Sign</button>
                        <input type="hidden" class="signature-input" name="default_instructor_sign" value="">
                        <div class="note-box mt-3"><strong>Note: </strong>Instructor Signature will reflect on msha form</div>
                    </div>
                @endif
            </div>

            <div class="room-filter mb-3 room-filter-signature-sec align-items-start upload-all-btns">
                @if ($canManageSchedule)
                    <div class="form-check form-switch toggle-switch btn-blackbg common-switch">
                        <label class="form-check-label" for="flexSwitchCheckDefault">Signed Roster Upload</label>
                        <input type="hidden" name="is_bulk_signature" value="0">
                        <input class="form-check-input" name="is_bulk_signature" value="1" type="checkbox"
                            role="switch" id="flexSwitchCheckDefault"
                            {{ old('is_bulk_signature', $training->is_bulk_signature ?? 0) == 1 ? 'checked' : '' }}>
                    </div>

                    <a href="{{ route('class_attendee_list', $training->id) }}" target="_blank"
                        class="btn btn-success common-btn roster-upload-btn table-sm-btn">
                        <i class="ti ti-download"></i> Roster Download
                    </a>
                    @php
                        $canAddLearners = $training->acceptsNewLearners();
                    @endphp
                    <a href="javascript:void(0);"
                        class="btn btn-success common-btn all-learner-btn table-sm-btn {{ $canAddLearners ? 'openModal' : 'disabled' }}"
                        data-training-id="{{ $training->id }}" data-template-id="{{ $training->template_id }}"
                        data-is-draft="{{ $training->is_draft }}" data-title="{{ $training->title }}"
                        @if (!$canAddLearners)
                            aria-disabled="true" tabindex="-1"
                            title="Cannot add learners: the master schedule is completed or its date has passed."
                            style="pointer-events: none; opacity: 0.65;"
                        @endif>
                        <i class="ti ti-plus"></i> Add Learner
                    </a>
                    <!-- <button class="btn btn-success invite-btn table-sm-btn invite-btn common-btn invite-schedule-btn" -->
                    <button class="btn btn-success table-sm-btn common-btn invite-schedule-btn invite-btn"
                        data-training-id="{{ $training->id }}" data-capacity="{{ $training->scheduled_capacity }}"
                        @if (!$canAddLearners)
                            disabled
                            title="Cannot invite learners: the master schedule is completed or its date has passed."
                        @endif><i
                            class="ti ti-user-check"></i> Invite</button>
                    <button class="btn btn-success table-sm-btn common-btn" id="markAllPresentBtn"
                        data-training-id="{{ $training->id }}">
                        <i class="ti ti-checks"></i> Mark All Present
                    </button>
                @endif
                <button type="button" class="btn btn-success table-sm-btn waiting-list-btn common-btn" id="waitingListLearnersBtn"
                    data-training-id="{{ $training->id }}">
                    <i class="ti ti-list"></i> Waitlist ({{ $waitlist_count }})
                </button>
                @if (!$isOnlyLearner && !empty($training->template?->msha_certificate))
                    <button type="button" class="btn btn-success table-sm-btn common-btn" data-bs-toggle="modal"
                        data-bs-target="#mshaBlankFormDownloadModal">
                        <i class="ti ti-download"></i> Generate MSHA Form
                    </button>
                @endif
                @if ($training->isRecurringMeetingsSeries())
                    {{-- Recurring Meetings only — hidden for Bulk Schedule --}}
                    <button type="button" class="btn btn-success table-sm-btn view-recurring-btn common-btn"
                        data-id="{{ $training->id }}">
                        <i class="ti ti-repeat"></i> Series Schedule
                    </button>
                @endif
                @if (auth()->user()->can('edit schedule') && $training->canRegenerateAsarcoCertificate())
                    <button type="button" class="btn btn-success table-sm-btn common-btn" id="regenerateAsarcoCertificateBtn"
                        data-bs-toggle="modal" data-bs-target="#regenerateAsarcoCertificateModal">
                        <i class="ti ti-certificate me-1"></i> Regenerate Asarco Certificate
                    </button>
                @endif
                @if (!$isOnlyLearner && !empty($show_manual_certificates))
                    <button type="button" class="btn btn-success table-sm-btn common-btn" id="manualCertificatesBtn"
                        data-id="{{ $training->id }}">
                        <i class="ti ti-certificate me-1"></i> Generate Manual Certificate
                        ({{ $manual_certificates_count ?? 0 }})
                    </button>
                @endif
                {{-- <a href="javascript:void(0);" class="btn btn-success invite-btn table-sm-btn common-btn">
                   <i class="ti ti-user-check"></i> Invite
                </a> --}}
            </div>
            @if (!$isOnlyLearner)

                <div
                    class="training-submission-buttons signature-submission-box upload-doc-box upload-doc-box-new m-0 p-0">
                    @if (auth()->user()->can('edit schedule'))
                        <div class="form-setting cov-photo">
                            <div class="up-pit-rel">

                                <form id="bulkSignatureForm" action="{{ route('training.sign_bulk_upload') }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div id="bulkSignatureBox"
                                        style="display: {{ $training->is_bulk_signature ? 'flex' : 'none' }};"
                                        class="browser-file-bor form-input-icon browserbox bor-photobg">
                                        <div class="uploadpitcicon"><i class="ti ti-photo"></i></div>
                                        <div class="uploadOuter">
                                            <div class="photo-text-cover">Signed Roster Upload</div>
                                            <span class="dragBox">
                                                <input type="file" accept="image/*" name="bulk_signature_image"
                                                    id="bulk_signature_image_input">
                                            </span>
                                        </div>
                                    </div>

                                    <div id="signRefresh">
                                        @if ($training->bulk_signature_image && $training->is_bulk_signature)
                                            <div class="photo-text-cover old-img text-end"><small>
                                                    <a href="{{ asset('storage/' . $training->bulk_signature_image) }}"
                                                        target="_blank">
                                                        {{ basename($training->bulk_signature_image) }}</a></small>
                                            </div>
                                        @endif
                                        <div id="bulkSignatureLoader" style="display:none;">
                                            <span class="spinner-border spinner-border-sm text-primary"></span>
                                        </div>
                                        <small id="bulkSignatureName" class="text-end text-danger"></small>
                                    </div>

                                    <div id="bulkSignatureMsg" class="text-danger fw-semibold"></div>
                                </form>


                                <div class="photo-max-widht">
                                    <div class="photoposi">
                                        <div id="uploadzip-conv-browser" class="file-img-prev"><img src=""
                                                alt=""></div>
                                        <div class="closephoto"><a href="javascript:void(0);"><i class="ti ti-x"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="uploadfilename"><a href="">MSHA-5000-23.jpg</a></div> --}}
                        </div>
                    @endif
                </div>

            @endif



            <div id="loading-indicator" style="display:none;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            <div id="training-schedule-list" class="list_training">

            </div>
            @if (!$isOnlyLearner)
                @if ($training->status != 4 && $training->status != 5)
                    <div class="training-submission-buttons upload-doc-box pe-0 mb-0">
                        @if (auth()->user()->can('cancel schedule') && $training->is_cancelable == 1)
                            <div class="form-setting w-auto m-0">
                                @if ($training->is_recurring || $training->parent_schedule_id)
                                    <button type="button" class="table-sm-btn big-btn common-btn" id="cancelTrainingBtn"
                                        data-id="{{ $training->id }}" data-recurring="1">Cancel Training</button>
                                @else
                                    <button type="submit" class="table-sm-btn big-btn common-btn" id="cancelTrainingBtn"
                                        data-bs-toggle="modal" data-bs-target="#cancelTraining"
                                        data-id="{{ $training->id }}">Cancel Training</button>
                                @endif
                            </div>
                        @endif

                        @if (auth()->user()->can('edit schedule'))
                            <div class="attendee-flex-btn">
                                <div class="form-setting w-auto">
                                    <button type="submit" class="table-sm-btn big-btn redbg"
                                        id="triggerCompleteTraining" data-id="{{ $training->id }}">Complete
                                        Training</button>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            @endif


        </div>
        <!-- End here HTML form -->
    </div>

    <!-- Pop-up for present-->
    <!-- Here Data-value will be dynamic -->
    <div class="modal fade attendance-popup" id="presentModal" data-value="" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="presentModalLabel">Attendance</h5>
                            <span id="presentModalDescription">Mark attendance for the selected learner.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="upload-area" id="uploadArea">
                        <form id="uploadForm" enctype="multipart/form-data">
                            @csrf
                            <div class="up-pit-rel">
                                <div class="signature-box mb-4">
                                    <div class="signature-wrapper signature-wrapper-width">
                                        <label class="signature-label">Learner Signature</label>
                                        <div class="signature-cell" id="learner_signature">
                                            <input type="hidden" class="learner-signature-input"
                                                name="person_responsible_for_training_sign" />
                                            <img class="signature-preview"
                                                style="width:140px;height:auto;border:1px solid #ccc;display:none;margin-top:5px;">
                                        </div>
                                        <canvas class="learner-signature-pad"
                                            style="background-color: #ffffff; border: 1px solid #ccc;   border-radius: 8px;"></canvas>
                                        {{-- <div class="note-box"><strong>Note: </strong>signature of person responsible for
                                            training</div> --}}
                                        <div class="signature-actions d-flex justify-content-end">
                                            <button type="button"
                                                class="bntsize table-sm-btn big-btn learner-signature-clear bluebg">Clear</button>
                                        </div>
                                        <div id="learner_signature_error" class="invalid-feedback"></div>
                                    </div>
                                </div>

                                {{-- Shown when either certificate mechanism needs learner input. The manual upload
                                     and the MSHA 5000-23 blocks are gated independently below, so a template with
                                     BOTH options ticked shows BOTH (each is separately required per learner).
                                     Hidden entirely on a recurring occurrence when certificates are issued only on
                                     the last schedule of the series and this is not that schedule. --}}
                                @php
                                    $certDeferred = $certificate_deferred ?? false;
                                    $showManualCert = $training->template->is_certificate && !$certDeferred;
                                    $showMshaCert = $training->template->msha_certificate && !$certDeferred;
                                @endphp
                                <div class="signature-box certificates mb-4 "
                                    {{ !$showManualCert && !$showMshaCert ? 'style=display:none;' : '' }}>
                                    <form id="certificateForm" enctype="multipart/form-data">
                                        @csrf
                                        <div class="upload-mb">
                                            <div class="msha_form mb-2 certificate_form"
                                                {{ !$showManualCert ? 'style=display:none;' : '' }}>
                                                <label class="form-label">Certificate</label>
                                                <div class="browser-file-bor form-input-icon browserbox p-3">
                                                    <div class="user-profile">
                                                        <div id="uploadzip-conv-browser" class="file-img-prev1">
                                                            <img src="{{ asset('images/upload-icon.svg') }}"
                                                                alt="">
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

                                                {{-- Preview of the uploaded certificate, directly under its upload box --}}
                                                <div id="certificatePreview" class="upload-file-progressbar mb-2"
                                                    style="margin-top:12px;"></div>

                                                <div class="global-highlighted-box my-2">
                                                    <p><strong>Note: </strong>
                                                        @if ($training->template->expire_month)
                                                            Upload the certificate here, set the issue date, and specify the
                                                            expiration date. The expiration date is automatically calculated
                                                            based
                                                            on the class template configuration, with an option to modify it
                                                            if
                                                            needed.
                                                        @else
                                                            Upload the certificate here. Please note that no expiry duration
                                                            is defined in the class template,
                                                            so this certificate will remain valid and will not expire.
                                                        @endif
                                                    </p>

                                                </div>
                                                {{-- Error for the MANUAL certificate upload only --}}
                                                <div id="certificate_error" class="invalid-feedback"></div>
                                            </div>
                                            @php
                                                /* One MSHA form per template MSHA training type */
                                                $_attMshaTypeIds = collect(
                                                    explode(
                                                        ',',
                                                        (string) ($training->template->msha_training_type_id ?? ''),
                                                    ),
                                                )
                                                    ->map(fn($v) => (int) trim($v))
                                                    ->filter()
                                                    ->all();
                                                $_attMshaTypes = !empty($_attMshaTypeIds)
                                                    ? \App\Models\MshaTrainingType::active()
                                                        ->whereIn('id', $_attMshaTypeIds)
                                                        ->get()
                                                    : collect();
                                            @endphp
                                            <div class="msha_form mb-2 msha_certificate_form"
                                                {{ !$showMshaCert ? 'style=display:none;' : '' }}>
                                                <div class="browser-file-bor form-input-icon browserbox p-3">
                                                    <label class="form-label mb-0">MSHA 5000-23 Certificate</label>
                                                    @if ($_attMshaTypes->isNotEmpty())
                                                        {{-- Hidden: keeps the learner data-attributes / existing JS wiring --}}
                                                        <button type="button" class="d-none"
                                                            id="openMSHAModal"></button>
                                                        <div id="mshaTypeButtons" class="w-100">
                                                            @foreach ($_attMshaTypes as $_attType)
                                                                <div class="up-session-box up-editedFileBox mb-2 msha-type-btn-row d-flex align-items-center"
                                                                    data-msha-type-id="{{ $_attType->id }}"
                                                                    data-msha-type-title="{{ $_attType->title }}">
                                                                    <div class="up-session-content flex-grow-1">
                                                                        <h3 class="up-session-title mb-0">
                                                                            {{ $_attType->title }}</h3>
                                                                        <span
                                                                            class="small text-muted msha-type-status">Click
                                                                            pencil icon to complete form</span>
                                                                    </div>
                                                                    <div
                                                                        class="download-trash-icon d-flex gap-1 flex-shrink-0">
                                                                        <button type="button"
                                                                            class="up-download-btn open-msha-type-btn"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#Mshamodal"
                                                                            data-msha-type-id="{{ $_attType->id }}"
                                                                            data-msha-form-id="" title="Edit MSHA">
                                                                            <i class="ti ti-pencil"></i>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        <button type="button" class="table-sm-btn big-btn orangebg msha-edit-action-btn" data-bs-toggle="modal" data-bs-target="#Mshamodal" id="openMSHAModal"><i class="ti ti-pencil"></i> Edit MSHA</button>
                                                    @endif
                                                    @if ($_attMshaTypes->isEmpty())
                                                        <div id="mshaListPreview" class="mt-2"></div>
                                                    @endif
                                                </div>
                                                <div class="global-highlighted-box my-2">

                                                    <p><strong>Note: </strong>
                                                        @if ($training->template->expire_month)
                                                            Complete the MSHA 5000-23 form using the pencil icon for
                                                            @if ($_attMshaTypes->isNotEmpty())
                                                                <strong>each training type</strong>,
                                                            @else
                                                                <strong>Edit MSHA</strong>,
                                                            @endif
                                                            then set the issue date and specify the expiration date.
                                                            The expiration date is automatically calculated based on the
                                                            class
                                                            template configuration, with an option to modify it if needed.
                                                        @else
                                                            Complete the MSHA 5000-23 form using the pencil icon for
                                                            @if ($_attMshaTypes->isNotEmpty())
                                                                <strong>each training type</strong>.
                                                            @else
                                                                <strong>Edit MSHA</strong>.
                                                            @endif
                                                            Please note that no expiry duration is defined in the class
                                                            template, so this certificate will remain valid and will not
                                                            expire.
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>
                                            {{-- Error for the MSHA 5000-23 requirement only --}}
                                            <div id="msha_certificate_error" class="invalid-feedback"></div>

                                            <div class="attendance-form-date"
                                                {{ !$training->template->expire_month ? 'style=display:none;' : '' }}>

                                                <div class="form-setting">
                                                    <label for="training_title">Issue Date<span>*</span></label>
                                                    <input type="text" class="form-control d-block datepicker"
                                                        name="cert_issue_date" id="cert_issue_date"
                                                        placeholder="Select Date" value="{{ date('Y-m-d') }}">
                                                </div>
                                                <div class="form-setting">
                                                    <label for="training_title">Expiry Date<span>*</span></label>
                                                    <input type="text" class="form-control d-block datepicker"
                                                        name="cert_expiry_date" id="cert_expiry_date"
                                                        placeholder="Select Date" value="{{ $default_expiry_date }}">
                                                </div>
                                                {{-- <button type="button" class="bntsize table-sm-btn big-btn bluebg"
                                                    onclick="markpresent()">Save</button> --}}
                                            </div>

                                            <div class="doc-note" id="cert_issue_date_error" style="display: none"></div>
                                            <div class="doc-note" id="cert_expiry_date_error" style="display: none">
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="signature-box mb-4">
                                    <label class="signature-label">Documents</label>
                                    <div class="browser-file-bor form-input-icon browserbox p-3">
                                        <div class="user-profile">
                                            <div id="uploadzip-conv-browser" class="file-img-prev1">
                                                <img src="{{ asset('images/upload-icon.svg') }}" alt="">
                                            </div>
                                            <div class="uploadOuter">
                                                <div class="photo-text-cover"> Drag & drop or click to upload</div>
                                                <p style="font-size: 12px; color: #7f8c8d; margin-top: -2px;">
                                                    Supported formats: PDF, DOC, DOCX, JPG, JPEG, PNG
                                                </p>
                                                <p style="font-size: 12px; color: #7f8c8d; margin-top: -2px;">
                                                    Maximum file size: {{ config('custom.document_max_size', 10) }} MB
                                                </p>
                                            </div>
                                        </div>
                                        <span class="dragBox">
                                            <input type="file" id="documentsInput" class="form-control" multiple>
                                            <div id="files_error" class="invalid-feedback"></div>
                                        </span>
                                    </div>
                                    <div id="documentsPreview" class="upload-file-progressbar" style="margin-top:20px;">
                                    </div>
                                    <div id="previewArea" style="margin-top:20px;"></div>
                                    <div id="progressArea" style="margin-top:20px;"></div>
                                    <div id="progressContainer" style="margin-top: 15px;"></div>

                                    <div class="uploadedFilesList-flex">

                                    </div>

                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="global-highlighted-box" id="highlightedBox">
                        <p>
                            If you need to send any document to the learner, please click <strong>"Save File(s) and Mark as
                                Present"</strong> — this will upload the file and record their attendance at the same time.
                        </p>
                        <p>
                            If you only want to mark the learner as present without sending any document, click
                            <strong>"Yes, Mark Present."</strong>
                        </p>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="bntsize table-sm-btn big-btn common-btn" id="confirmPresent">Yes, Mark Present</button>
                    <button type="button" class="bntsize table-sm-btn big-btn redbg"  id="saveuploadfileandPresent">Save Certificate and Mark as Present</button>
                    <button type="button" class="bntsize table-sm-btn big-btn common-btn" id="uploadfile">Save File(s)</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Pop-up for present -->

    <!-- Learner Sign-only modal (separate from attendance Present modal) -->
    <div class="modal fade attendance-popup" id="learnerSignModal" data-value="" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title">Sign & Attendance</h5>
                            <span>Capture the learner signature and mark them present.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="signature-box mb-0">
                        <div class="signature-wrapper signature-wrapper-width">
                            <label class="signature-label">Learner Signature</label>
                            <canvas id="learnerSignOnlyPad" class="learner-sign-only-pad" style="background-color: #ffffff; border: 1px solid #ccc; border-radius: 8px; width: 100%; height: 150px;"></canvas>
                            <div class="signature-actions d-flex justify-content-end mt-1">
                                <button type="button" class="bntsize table-sm-btn big-btn bluebg"   id="learnerSignOnlyClear">Clear</button>
                            </div>
                            <div id="learner_sign_only_error" class="invalid-feedback"  style="display:none;"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="bntsize table-sm-btn big-btn common-btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="bntsize table-sm-btn big-btn redbg" id="confirmLearnerSign">Save & Mark Present</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Learner Sign-only modal -->

    <!-- Pop-up for absent-->
    <div class="modal fade" id="absentModal" data-value="" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="absentModalLabel">Attendance</h5>
                            <span>Mark attendance for the selected learner.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center" id="absentModalDescription">
                    <p>
                        Are you sure you want to mark this learner as <b>ABSENT</b>?
                    </p>
                    <p class="text-muted small">This action cannot be undone easily.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" id="confirmAbsent">Yes, Mark Absent</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Pop-up for ansent -->
    <!-- Accept Modal pop-up -->
    <div class="modal fade" id="acceptModal" data-value="" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="acceptModalLabel">Manage Learner Enrollment</h5>
                            <span>Update the learner's status for the scheduled training.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <p>
                        Are you sure you want to <b>ACCEPT</b> this learner?
                    </p>
                    <p class="text-muted small">This action will approve the learner.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="bntsize table-sm-btn big-btn btn blackbg" data-bs-dismiss="modal">No</button>
                    <button type="button" class="bntsize table-sm-btn big-btn btn-success redbg" id="confirmAccept">Yes, Accept</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Accept Modal -->
    <!-- Reject Modal pop-up -->
    <div class="modal fade" id="rejectModal" data-value="" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="rejectModalLabel">Manage Learner Enrollment</h5>
                            <span>Update the learner's status for the scheduled training.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="rejectModalDescription">
                    <p class="mb-3">Are you sure you want to remove this learner?</p>
                    <div class="note-box mb-0 text-start"><strong>Note:</strong> If this removal creates an available
                        seat, the highest-priority learner on the Waitlist will be automatically invited. If you
                        want a different learner to be invited first, please reorder the Waitlist Learners by dragging
                        and
                        dropping learners before removing this learner.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="bntsize table-sm-btn big-btn blackbg" data-bs-dismiss="modal">No</button>
                    <button type="button" class="bntsize table-sm-btn big-btn btn-danger redbg" id="confirmReject">Yes, Remove</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Reject Modal -->
    <!-- Complete Training Modal pop-up -->
    @php
        $collectAsarcoSignatories = $training->shouldCollectAsarcoSignatoriesOnComplete();
        $canRegenerateAsarcoCertificate = auth()->user()->can('edit schedule')
            && $training->canRegenerateAsarcoCertificate();
        $asarcoSignatories = ($collectAsarcoSignatories || $canRegenerateAsarcoCertificate)
            ? $training->resolveAsarcoCertificateSignatories()
            : [];
        $asarcoHasExisting = trim((string) ($asarcoSignatories['left_side_name_title'] ?? '')) !== ''
            || trim((string) ($asarcoSignatories['right_side_name_title'] ?? '')) !== ''
            || !empty($asarcoSignatories['left_side_signature'])
            || !empty($asarcoSignatories['right_side_signature']);
    @endphp
    <div class="modal fade" id="completeTraining" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog {{ $collectAsarcoSignatories ? 'modal-xl' : 'modal-sm' }} modal-dialog-centered modal-dialog-scrollable asarco-certificate-modal">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="completeTrainingLabel">Manage Class Schedule</h5>
                            <span>Update the Class schedule.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form method="POST" id="completeTrainingForm"
                    action="{{ route('trainings.update.status', ['id' => $training->id, 'status' => 'completed']) }}">
                    @csrf
                    <div class="modal-body {{ $collectAsarcoSignatories ? '' : 'text-center' }}">
                        <p class="{{ $collectAsarcoSignatories ? 'text-center' : '' }}">
                            Are you sure you are ready to complete this training? You will be marked as finished and would
                            not be able to make further changes.
                        </p>
                        @php
                            $completeCertMode = $recurrence_certificate_mode
                                ?? $training->recurrence_certificate_mode
                                ?? $training->parentSchedule?->recurrence_certificate_mode;
                            $showBackgroundCertNote = !empty($training->template?->asarco_certificate)
                                && (
                                    ((int) $training->is_recurring === 0 && empty($training->parent_schedule_id))
                                    || $completeCertMode === 'per_schedule'
                                );
                        @endphp
                       
                        @if ($collectAsarcoSignatories && (int) $training->status !== 5)
                            <div class="text-start mt-3">
                                @include('training.partials.asarco_certificate_signatories', [
                                    'training' => $training,
                                    'signatories' => $asarcoSignatories,
                                    'visible' => true,
                                    'mode' => 'complete',
                                    'optionalSections' => $asarcoHasExisting,
                                ])
                            </div>
                        @endif

                        @if ($showBackgroundCertNote)
                            <div class="note-box w-100 mt-3 text-start"
                                style="background: #fde8eb; border: 1px solid #f5c2c7; color: #c8102e; font-size: 15px; line-height: 1.45; padding: 10px 12px;">
                                <strong>Note: </strong>Certificate generation runs in the background. Certificates will
                                appear once they are ready.
                            </div>
                        @endif
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" id="completeTrainingConfirm">
                            Yes
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Complete modal pop-up -->

    @if ($canRegenerateAsarcoCertificate)
        <div class="modal fade" id="regenerateAsarcoCertificateModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable asarco-certificate-modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="mod-hed-flex">
                            <div class="mod-title-logo"><img
                                    src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                    alt="">
                            </div>
                            <div class="modal-main-title">
                                <h5 class="modal-title">Regenerate Asarco Certificate</h5>
                                <span>Regenerate the Asarco certificate again.</span>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="regenerateAsarcoCertificateForm" action="javascript:void(0);">
                        @csrf
                        <div class="modal-body">
                            <p class="text-center">Are you sure you want to Regenerate the Asarco certificate?</p>
                            <div class="text-start mt-3">
                                @include('training.partials.asarco_certificate_signatories', [
                                    'training' => $training,
                                    'signatories' => $asarcoSignatories,
                                    'visible' => true,
                                    'mode' => 'complete',
                                    'optionalSections' => $asarcoHasExisting,
                                ])
                            </div>
                            <div class="note-box w-100 mt-3 text-start"
                                style="background: #fde8eb; border: 1px solid #f5c2c7; color: #c8102e; font-size: 15px; line-height: 1.45; padding: 10px 12px;">
                                <strong>Note: </strong>Certificate generation runs in the background. Certificates will
                                appear once they are ready.
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-success" id="regenerateAsarcoCertificateConfirm">
                                Yes
                            </button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Last Schedule Learner Selection Modal -->
    <div class="modal fade" id="lastScheduleLearnerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title">Generate Certificates - Last Schedule</h5>
                            <span>Select learners for certificate generation.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body" style="font-size: 15px;">
                    <p class="mb-2" style="font-size: 16px; line-height: 1.5;">
                        <strong id="commonLearnerCount">0</strong>
                        <span id="lastScheduleCommonCertText">learner(s) attended all meetings and will
                            automatically get a generated certificate.</span>
                    </p>

                    <div id="lastScheduleAutoGenNote" class="note-box w-100 mb-3"
                        style="background: #fde8eb; border: 1px solid #f5c2c7; color: #c8102e; font-size: 15px; line-height: 1.45; padding: 10px 12px;">
                        <strong>Note: </strong>Certificate generation runs in the background. Certificates will
                        appear once they are ready.
                    </div>

                    {{-- Partial attendees. Listed for information only for now — the selection
                         checkboxes are hidden until per-learner selection is enabled again. --}}
                    <div id="uniqueLearnersSection" style="display:none;">
                        <div class="note-box w-100 mb-3" style="font-size: 15px; line-height: 1.45; padding: 10px 12px;">
                            <strong>Note: </strong>This is the list of members who were absent in some of the
                            meetings of this series. No certificate will be generated for them — you need to
                            upload the certificate manually for these learners.
                        </div>

                        <div class="select-cls">
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom mb-1"
                                style="font-size: 15px;">
                                <label class="mb-0 fw-bold">List of learners</label>
                                <input class="form-check-input m-0 d-none" type="checkbox" id="selectAllUniqueLearners">
                            </div>

                            <div id="uniqueLearnersList" style="max-height: 300px; overflow-y: auto; font-size: 15px;">
                            </div>
                        </div>
                    </div>

                    {{-- Learners invited to the series but never marked present in any meeting.
                         Informational only — they receive no certificate. --}}
                    <div id="absentLearnersSection" class="mt-3" style="display:none;">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h6 class="mb-0 fw-bold" style="font-size: 15px; color:#c8102e;">
                                <i class="ti ti-user-off me-1"></i> Not present in any meeting
                                <span class="badge bg-danger ms-1" id="absentLearnerCount">0</span>
                            </h6>
                        </div>
                        <p class="mb-2" style="font-size: 13.5px; color:#6c757d;">
                            These learners were invited to this series but were never marked present in any of the
                            meetings, so no certificate will be generated for them — you need to upload the
                            certificate manually for these learners.
                        </p>
                        <div id="absentLearnersList"
                            style="max-height: 260px; overflow-y: auto; border:1px solid #f1d7db; border-radius:8px;">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <form method="POST" id="lastScheduleCertForm"
                        action="{{ route('trainings.update.status', ['id' => $training->id, 'status' => 'completed']) }}">
                        @csrf
                        <button type="submit" class="btn btn-success" id="lastScheduleCertSubmitBtn">Generate
                            Certificate & Complete</button>
                    </form>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Last Schedule Learner Selection Modal -->

    <!-- Manually Certificates (partial recurring attendees) Modal -->
    <div class="modal fade" id="manualCertificatesModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title">Manually Certificates</h5>
                            <span>Partial attendees in this recurring series.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body" style="font-size: 15px;">
                    <div class="note-box w-100 mb-3"
                        style="background: #fde8eb; border: 1px solid #f5c2c7; color: #c8102e; font-size: 15px; line-height: 1.45; padding: 10px 12px;">
                        <strong>Note: </strong>Please check the list below of learners who have not completed all
                        meetings in the recurring series. The list also shows the specific meeting(s) that each
                        learner did not attend.
                    </div>

                    <div id="manualCertificatesLoader" class="text-center py-4" style="display:none;">
                        <span class="spinner-border spinner-border-sm text-primary"></span>
                    </div>

                    <div id="manualCertificatesAccordion" class="accordion"></div>
                    <div id="manualCertificatesEmpty" class="text-muted text-center py-3" style="display:none;">
                        No partial attendees found.
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Manually Certificates Modal -->

    @if (!$isOnlyLearner && !empty($training->template?->msha_certificate))
        {{-- dd($training->template->is_certificate) --}}
        <div class="modal fade" id="mshaBlankFormDownloadModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="mod-hed-flex">
                            <div class="mod-title-logo"><img
                                    src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                    alt="">
                            </div>
                            <div class="modal-main-title">
                                <h5 class="modal-title">Generate MSHS Form</h5>
                                <span>Choose the blank form format to download.</span>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body generate-msha-form-body">
                        <div class="d-flex flex-column gap-2">
                            <p>Use this button to download a blank MSHA form that includes all
                                available fields. You can complete and print the form manually as needed.
                                <a href="{{ route('msha_form.blank_pdf_download') }}" target="_blank"
                                    class="btn btn-success table-sm-btn text-start common-btn">
                                     Click Here{{-- 1. MSHA-5000-23 Blank Form --}}
                                </a>
                            </p>

                            <p>Use this button to download a blank MSHA form that includes all available fields with empty
                                task box. You can complete and print the form manually as needed.
                               
                                <a href="{{ route('msha_form.blank_new_task_pdf_download') }}" target="_blank"
                                    class="btn btn-success table-sm-btn text-start common-btn">
                                      Click Here{{--2. MSHA-5000-23 New Task Blank Form--}}
                                </a>
                            </p>

                            <p>Use this button to download a blank MSHA form that includes all available fields with empty task box and Partially completed training. You can complete and print the form manually as needed.                                
                            <a href="{{ route('msha_form.blank_partial_pdf_download') }}" target="_blank"
                                class="btn btn-success table-sm-btn text-start common-btn">
                                 Click Here{{--3. MSHA-5000-23 Subjects Completed Blank Form--}}
                            </a>
                            </p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="bntsize table-sm-btn big-btn blackbg"
                            data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="modal fade" id="warningCompleteTraining" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="warningCompleteTrainingLabel">Manage Class Schedule</h5>
                            <span>Update the class scheduled.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p>
                        In order to complete this training, all invitations must have their attendance status and signatures
                        recorded and signed. Please verify that every invitation is
                        appropriately marked as Present
                        or
                        Absent before finalizing the training completion process.
                    </p>

                    <p id="warningMessage"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="bntsize table-sm-btn big-btn blackbg" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Cancel Training modal pop-up -->
    <div class="modal fade" id="cancelTraining" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="cancelTrainingLabel">Manage Class Schedule</h5>
                            <span>Update the class scheduled.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body text-center">
                    <p>
                        Are you sure you would like to cancel this training? Once canceled, your progress and attendance
                        details would not be saved. You can choose to continue later if you do not wish to lose your current
                        progress.
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="bntsize table-sm-btn big-btn blackbg" data-bs-dismiss="modal">No</button>
                    <form method="POST"
                        action="{{ route('trainings.update.status', ['id' => $training->id, 'status' => 'cancel']) }}">
                        @csrf
                        <button type="submit" class="bntsize table-sm-btn big-btn redbg" id="cancelTraining">
                            Yes
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- End Training modal pop-up  -->
    <!-- MSHA pop-up Model -->
    <div class="modal fade addmsha-popup-modal certificate-training-popup" id="Mshamodal" tabindex="-1"
        data-bs-backdrop="static" aria-labelledby="MshaLabel" aria-hidden="true" data-bs-keyboard="false"
        data-training_id="{{ $training->id }}"
        data-room_id="{{ $selected_room_id ?? $training->room_id }}"
        data-instructor_ids="{{ implode(',', $selected_instructor_ids ?? []) }}">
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
                        'training' => $training,
                        'msha_checkbox_fields' => $msha_checkbox_fields,
                        'msha_form_setting' => $msha_form_setting,
                        'mine_location' => $training?->location?->parentLocation?->mine_location
                            ?? $training?->location?->mine_location
                            ?? '',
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
                            <button type="button" class="bntsize table-sm-btn big-btn blackbg cancelSignature" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="bntsize table-sm-btn big-btn redbg"
                            id="submitBtn">Save</button>
                        </div>
                    </form>
            </div>
        </div>
    </div>
    <!-- End MSHA -->


    <!-- Add/Edit Modal -->
    <div class="modal fade addlearner-popup" id="learnerModal" tabindex="-1" aria-labelledby="learnerModalLabel"
        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content">
                <form id="learneraddForm">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="learnerModalLabel">Add Learner</h5>
                            <span>Manage Learners and Assign to Groups.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                        @csrf
                        <input type="hidden" name="learner_id" id="learner_id">
                        <div class="mb-3">

                            {{-- @if (auth()->user()->hasRole('manager')) style="visibility:hidden;height:0;" @endif --}}
                            <div class="status-radio">
                                <div class="form-check radio-div">
                                    <input type="radio" name="learner_type" value="1" id="chkEmployee"
                                        class="form-check-input" checked>
                                    <label for="chkEmployee" class="form-check-label">Salaried Employees </label>
                                </div>
                                <!-- <div class="form-check radio-div">
                                                                                                                                                    <input type="radio" name="learner_type" value="0" id="chkContractor"
                                                                                                                                                        class="form-check-input">
                                                                                                                                                    <label for="chkContractor" class="form-check-label"> External Contractors</label>
                                                                                                                                                </div> -->
                                <div class="form-check radio-div">
                                    <input type="radio" name="learner_type" value="2" id="chkHourlyEmployee"
                                        class="form-check-input">
                                    <label for="chkHourlyEmployee" class="form-check-label"> Hourly
                                        Employees</label>
                                </div>
                                <span class="text-danger error-text status_error"></span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Payroll ID: </label>
                            <input type="text" name="payroll_id" id="payroll_id" class="form-control"
                                placeholder="Enter Payroll ID">
                            <span class="text-danger error-text payroll_id_error"></span>
                        </div>
                        <div class="mb-3">
                            <label>First Name: <span>*</span></label>
                            <input type="text" name="first_name" id="first_name" class="form-control"
                                placeholder="Enter First Name">
                            <span class="text-danger error-text first_name_error"></span>
                        </div>
                        <div class="mb-3">
                            <label>Last Name: <span>*</span></label>
                            <input type="text" name="last_name" id="last_name" class="form-control"
                                placeholder="Enter Last Name">
                            <span class="text-danger error-text last_name_error"></span>
                        </div>
                        <div class="mb-3 ">
                            <label>Phone Number:</label>
                            <input type="text" name="phone" id="phone" class="form-control"
                                placeholder="Enter Phone Number">
                            <span class="text-danger error-text phone_error"></span>
                        </div>
                        <div class="mb-3" id="emailField">
                            <label>Email: <span>*</span></label>
                            <input type="email" name="email" id="email" class="form-control"
                                placeholder="Enter Email">
                            <span class="text-danger error-text email_error"></span>
                        </div>
                        <div id="hourlyEmployeeFields" style="display: none;">
                            <div class="mb-3">
                                <label for="Job Title" class="">{{ __('Job Title: ') }}</label>
                                <input type="text" class="form-control" name="job_title" id="job_title"
                                    placeholder="Enter new job title">
                            </div>
                        </div>
                        <div id="contractorFields">
                            <div class="mb-3">
                                <label for="company" class="">{{ __('Company: ') }}</label>

                                <button type="button" id="showAddCompanyInput" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-plus fa-sm mr-1"></i> Add Company
                                </button>

                                <select id="company_select" name="company_id" class="form-control select2">
                                    <option value="">Select an existing Company</option>
                                </select>

                                <div id="new-company-inline" class="input-group" style="display: none;">
                                    <input type="text" class="form-control" name="company_name"
                                        id="inline_company_name" placeholder="Enter new company name">
                                    <div class="input-group-append">
                                        <!-- <button type="button" class="btn btn-success" id="saveInlineCompanyBtn" title="Save">
                                                                                                                                                            <i class="ti ti-check"></i>
                                                                                                                                                        </button> -->
                                        <button type="button" class="btn btn-outline-secondary company-cancel-btn"
                                            id="cancelNewCompanyBtn" title="Cancel">
                                            <i class="ti ti-x"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Password: <span class="password-asterisk">*</span></label>
                            <input type="password" name="password" class="form-control" placeholder="Enter password"
                                autocomplete="off">
                            <span class="text-danger error-text password_error"></span>
                        </div>
                        <div class="mb-3">
                            <label>Confirm Password: <span class="re-password-asterisk">*</span></label>
                            <input type="password" name="password_confirmation" class="form-control"
                                placeholder="Re-enter password" autocomplete="off">
                        </div>
                        <div id="employeeFields">
                            <div class="mb-3">
                                <label>Group: @if (auth()->user()->hasRole('manager'))
                                        <span>*</span>
                                    @endif
                                </label>
                                <select name="group_id[]" id="group_id" class="form-control select2"
                                    data-placeholder="Select Groups" multiple>
                                    @foreach ($groups as $group)
                                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                                    @endforeach
                                </select>
                                <span class="text-danger error-text group_id_error"></span>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Categories:</label>
                                <select class="form-control select2" name="category_id[]" id="category_id"
                                    data-placeholder="Select Category" multiple>
                                    <option value="">Select Category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->title }}
                                            {{ category_type_suffix($category->type) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-12">
                                <div class="mb-3 cov-photo">
                                    <label>Profile photo:</label>
                                    <div class="up-pit-rel">
                                        <div
                                            class="browser-file-bor form-input-icon browserbox bor-photobg add-lerner-profile-photo-schedule">
                                            <div class="uploadpitcicon"><i class="ti ti-photo"></i></div>
                                            <div class="uploadOuter">
                                                <div class="photo-text-cover">Profile Photo</div>
                                                <span class="dragBox">
                                                    <input type="file" accept="image/*" name="profile_photo"
                                                        onChange="upzip_conv(event)" ondragover="support_drag()"
                                                        ondrop="support_drop()" id="PFUploadPhoto" />
                                                </span>
                                            </div>
                                        </div>
                                        <div class="photo-max-widht">
                                            <div class="photoposi">
                                                <div id="uploadzip-conv-browser" class="file-img-prev"><img
                                                        src="" alt=""></div>
                                                <div class="closephoto"><a href="javascript:void(0);"><i
                                                            class="ti ti-x"></i></a></div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="mb-3">
                                <label>Select Scheduling Role(s): <span>*</span></label>
                                <button type="button" id="clearRadio" class="btn btn-secondary btn-sm">Clear</button>

                                <div class="status-radio">
                                    <div class="form-check radio-div">
                                        <input type="radio" name="scheduling_role" value="scheduling_admin"
                                            id="chkAdmin" class="form-check-input">
                                        <label for="chkAdmin" class="form-check-label">Admin</label>
                                    </div>
                                    <div class="form-check radio-div">
                                        <input type="radio" name="scheduling_role" value="scheduling_manager"
                                            id="chkManager" class="form-check-input">
                                        <label for="chkManager" class="form-check-label">Manager</label>
                                    </div>
                                    <div class="form-check radio-div">
                                        <input type="radio" name="scheduling_role" value="scheduling_clerk"
                                            id="chkClerk" class="form-check-input">
                                        <label for="chkClerk" class="form-check-label">
                                            Clerk/Supervisor</label>
                                    </div>
                                    <span class="text-danger error-text status_error"></span>
                                </div>
                            </div>

                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status:</label>
                            <div class="status-radio">
                                <div class="form-check radio-div">
                                    <input type="radio" name="status" value="1" id="status-active"
                                        class="form-check-input" checked>
                                    <label for="status-active" class="form-check-label">Active</label>
                                </div>
                                <div class="form-check radio-div">
                                    <input type="radio" name="status" value="0" id="status-inactive"
                                        class="form-check-input">
                                    <label for="status-inactive" class="form-check-label">Inactive</label>
                                </div>
                                <span class="text-danger error-text status_error"></span>

                            </div>
                            <div class="deactive_date">

                            </div>
                        </div>
                        <input type="hidden" name="schedule_id" id="schedule_id" value="">
                        <input type="hidden" name="template_id" value="">
                        <input type="hidden" name="is_draft" value="">
                        <input type="hidden" name="training_title" value="">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="bntsize table-sm-btn big-btn blackbg" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="bntsize table-sm-btn big-btn redbg" id="submitBtnlearner">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="waitingListModal" tabindex="-1" data-bs-backdrop="static"
        data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered invite-learner-sec">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title">Waitlist</h5>
                            <span>Learners on the Waitlist for this class schedule.</span>
                            @if ($canManageSchedule)
                                <div class="note-box mt-2 mb-0"><strong>Note:</strong> You can change the learner's
                                    position by
                                    dragging and reordering the Waitlist. Learners with higher priority will be enrolled
                                    first when a seat becomes available.</div>
                            @endif
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="waitingListLoader" class="text-center py-4" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                    <div id="waitingListContent"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="bntsize table-sm-btn big-btn blackbg" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Recurring Schedule Details Modal -->
    <div class="modal fade manage-schedule-popup" id="recurringDetailsModal" tabindex="-1" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered" style="max-width: 70%; width: 70%;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img id="recurringModalIcon"
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt=""></div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="recurringModalTitle">Recurring Details</h5>
                            <span id="recurringModalSubtitle">View the current meeting and other meetings in this
                                series.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="recurringModalLoader" class="text-center py-4" style="display:none;">
                        <img src="{{ asset('images/li_loader.gif') }}" alt="" width="32">
                    </div>
                    <div id="recurringModalContent" class="recurringModalContents" style="display:none;">
                        <h6 class="fw-semibold mb-2">Current Meeting</h6>
                        <div id="r-current-meeting" class="mb-4"></div>
                        <h6 class="fw-semibold mb-2">Recurrence Meetings</h6>
                        <div id="r-occurrences-cards"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="table-sm-btn big-btn blackbg" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="inviteModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered invite-learner-sec">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="adminModalLabel">Invite Learners</h5>
                            <span>Manage list of learners and groups for class schedule.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="inviteLearnerView">
                        <div class="d-flex justify-content-between align-items-center gap-3">
                            <ul class="view-toggle nav nav-pills mb-3" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="toggle-btn nav-link active" id="pills-learner-tab"
                                        data-bs-toggle="pill" data-bs-target="#pills-learner" type="button"
                                        role="tab" aria-controls="pills-learner"
                                        aria-selected="true">Learners</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="toggle-btn nav-link" id="pills-group-tab" data-bs-toggle="pill"
                                        data-bs-target="#pills-group" type="button" role="tab"
                                        aria-controls="pills-group" aria-selected="false">Group</button>
                                </li>
                            </ul>
                            <div class="d-flex justify-content-between align-items-center gap-2">

                                <div class="count-cap">
                                    Capacity : <span id="capacity">0</span>
                                    {{-- Learners : <span id="learners_count">0</span> --}}
                                </div>
                                <div class="count-cap">
                                    {{-- Capacity : <span id="capacity">0</span> --}}
                                    Learners : <span id="learners_count">0</span>
                                </div>
                            </div>

                        </div>



                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-learner" role="tabpanel"
                                aria-labelledby="pills-learner-tab" tabindex="0">
                                <div class="search-panel">
                                    <div id="panel-pub">
                                        <div class="search-result">
                                            <div class="row">
                                                <div class="col-lg-6 position-relative left-list" id="left-list">

                                                    <div class="form-setting form-search">
                                                        <i class="ti ti-search"></i>
                                                        <input type="text" class="form-control form-control-small"
                                                            name="Training Title" id="learner_left_search"
                                                            placeholder="Search Learners">
                                                        <div class="like-tooltip ms-2">
                                                            <i class="ti ti-info-square-rounded"></i>
                                                            <div class="note-box"><strong>Note: </strong>Search the
                                                                learners you'd like to add to this class schedule.</div>
                                                        </div>
                                                    </div>
                                                    <div class="add_all_btn">
                                                        <button type="button" class="table-sm-btn bluebg"
                                                            id="learner_addAllBtn">ADD ALL
                                                        </button>
                                                    </div>
                                                    <div id="learner_left_list" class="loader-vertical-center">
                                                        <div id="learner_left_loader"
                                                            class="loader-overlay add-remove-loader"
                                                            style="display: none;">
                                                            <div class="spinner-border text-primary" role="status">
                                                            </div>
                                                        </div>
                                                        <div class="card-cls learner_card-section">

                                                            <div class="card-cls-flex-body">

                                                                <button type="button"
                                                                    class="table-sm-btn bluebg m-auto flex-shrink-0"
                                                                    id="loadMoreLearners" style="display: none;">
                                                                    Load More
                                                                </button>
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <div class="note-box"><strong>Note: </strong>We have displayed the
                                                        default {{ Config::get('custom.schedule_learners_limit') }}
                                                        learners here. To load more learners, please use the
                                                        "Load More" button at the bottom of the list. Also, by using the
                                                        "Add All" button, you will be able to Enroll only the learners that
                                                        are currently loaded.</div>
                                                </div>
                                                <div class="col-lg-6 position-relative right-list" id="right-list">
                                                    <div class="form-setting form-search">
                                                        <i class="ti ti-search"></i>
                                                        <input type="text" class="form-control form-control-small"
                                                            name="Training Title" id="learner_right_search"
                                                            placeholder="Search Learners">
                                                        <div class="like-tooltip ms-2">
                                                            <i class="ti ti-info-square-rounded"></i>
                                                            <div class="note-box"><strong>Note: </strong>Search the
                                                                learners you'd like to remove from this training schedule.
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="remove_all_btn">
                                                        <button type="button" id="learner_removeAllBtn"
                                                            class="table-sm-btn redbg">REMOVE ALL</button>
                                                    </div>
                                                    <div id="learner_right_loader"
                                                        class="loader-overlay add-remove-loader" style="display: none;">
                                                        <div class="spinner-border text-primary" role="status"></div>
                                                    </div>
                                                    <div id="learner_right_list">
                                                        <div class="checkboxcls mb-2 mandatory_all_learner"
                                                            style="display: none;">
                                                            <input type="checkbox" class="all-required-check"
                                                                id="mandatory_all_learner">
                                                            <label for="mandatory_all_learner">Mandatory Attendance
                                                                All</label>
                                                        </div>
                                                        <div class="card-cls learner_card-section">

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-group" role="tabpanel"
                                aria-labelledby="pills-group-tab" tabindex="0">
                                <div class="search-panel">
                                    <div class="search-result">
                                        <div class="row">
                                            <div class="col-lg-6 position-relative left-list">
                                                <div class="form-setting form-search">
                                                    <i class="ti ti-search"></i>
                                                    <input type="text" class="form-control form-control-small"
                                                        name="Training Title" id="group_left_search"
                                                        placeholder="Search Groups">
                                                    <div class="like-tooltip ms-2">
                                                        <i class="ti ti-info-square-rounded"></i>
                                                        <div class="note-box"><strong>Note: </strong>Search the
                                                            groups you'd like to add to this class schedule.</div>
                                                    </div>
                                                </div>
                                                <div class="add_all_btn">
                                                    <button type="button" class="table-sm-btn redbg"
                                                        id="group_addAllBtn">ADD
                                                        ALL</button>
                                                </div>
                                                <div id="group_left_loader" class="loader-overlay add-remove-loader"
                                                    style="display: none;">
                                                    <div class="spinner-border text-primary" role="status"></div>
                                                </div>
                                                <div id="group_left_list">
                                                    <div class="card-cls group_card">
                                                        @foreach ($all_groups as $group)
                                                            <div class="card" data-id="{{ $group->id }}">
                                                                <div class="card-body p-0">


                                                                    <h5 class="card-title">{{ $group->name }}</h5>
                                                                    <p class="card-text card-email">Learners:
                                                                        {{ $group->learners?->count() ?? 0 }}</p>
                                                                    <div class="checkboxcls">
                                                                        <input type="checkbox"
                                                                            class="pre-required-check"
                                                                            id="mandatory_g{{ $group->id }}">
                                                                        <label
                                                                            for="mandatory_g{{ $group->id }}">Mandatory
                                                                            Attendance</label>
                                                                    </div>

                                                                </div>
                                                                <div class="check-box">
                                                                    <input type="checkbox"
                                                                        class="form-check-input add-to-right"
                                                                        name="" id=""
                                                                        data-id="{{ $group->id }}"
                                                                        data-name="{{ $group->name }}"
                                                                        data-learners-count="{{ $group->learners?->count() ?? 0 }}">
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-lg-6 position-relative right-list">
                                                <div class="form-setting form-search">
                                                    <i class="ti ti-search"></i>
                                                    <input type="text" class="form-control form-control-small"
                                                        name="Training Title" id="group_right_search"
                                                        placeholder="Search Groups">
                                                    <div class="like-tooltip ms-2">
                                                        <i class="ti ti-info-square-rounded"></i>
                                                        <div class="note-box"><strong>Note: </strong>Search the
                                                            groups you'd like to remove from this class schedule</div>
                                                    </div>
                                                </div>

                                                <div class="remove_all_btn">
                                                    <button type="button" class="table-sm-btn redbg"
                                                        id="group_removeAllBtn">REMOVE
                                                        ALL</button>
                                                </div>

                                                <div id="group_right_loader" class="loader-overlay add-remove-loader"
                                                    style="display: none;">
                                                    <div class="spinner-border text-primary" role="status"></div>
                                                </div>
                                                <div id="group_right_list">
                                                    <div class="checkboxcls mb-2 mandatory_all_group"
                                                        style="display: none;">
                                                        <input type="checkbox" class="all-required-check"
                                                            id="mandatory_all_group">
                                                        <label for="mandatory_all_group">Mandatory Attendance All</label>
                                                    </div>
                                                    <div class="card-cls group_card">

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="is_draft" id="is_draft" value="">
                    <input type="hidden" name="training_id" id="training_id" value="">
                    <input type="hidden" name="learners" id="selected_learners">
                    <input type="hidden" name="groups" id="selected_groups">
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="bntsize table-sm-btn big-btn blackbg" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="bntsize table-sm-btn big-btn redbg" id="saveInvitation">Save
                        changes</button>
                    <div class="capacity-msg text-center error text-danger invalid-feedback" style="display: none;">Maximum
                        capacity reached</div>
                </div>
            </div>
        </div>
    </div>

    <!-- include complete training modal -->
    <div class="modal fade" id="instructorsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <form class="form" id="updateInstrctorsForm">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="completeTrainingLabel">Manage Instrctors</h5>
                            <span>Update the Class schedule instructors.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-setting no-space-before">
                                <label for="instructors">Choose Instructor(s)</label>
                                <select class="form-select select2" id="instructors" name="instructors[]" multiple
                                    data-placeholder="Select Instructor(s)">
                                    @foreach ($instructors as $instructor)
                                        <option
                                            value="{{ $instructor->id }}"{{ in_array($instructor->id, old('instructors', $training->instructors->pluck('id')->toArray())) ? 'selected' : '' }}>
                                            {{ trim($instructor->name) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="bntsize table-sm-btn big-btn blackbg" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="bntsize table-sm-btn big-btn redbg" id="updateInstructors"
                        onclick="updateInstructors()">
                        Update
                    </button>
                </div>
                </form>
            </div>
        </div>
    </div>

    @include('training.partials.asarco_certificate_example_modal')

@endsection
@section('script')
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script> --}}
    <script src="{{ asset('js/Sortable.min.js') }}"></script>
    <script src="{{ asset('js/chart.js') }}"></script>
    <script>
        $(document).on('click', '.task_instructor_sign', function() {
            mshaHiddenForSignature = true;
            $('#Mshamodal').modal('hide'); // close MSHA
            $('#adminModal').modal('show'); // open signature
        });

        $(document).on('click', '.task_student_sign', function() {
            mshaHiddenForSignature = true;
            $('#Mshamodal').modal('hide'); // close MSHA
            $('#adminModal').modal('show'); // open signature
        });

        let activeSignatureBtn = null;
        let mshaHiddenForSignature = false;
        let defaultStudentSign = null;
        let defaultInstructorSign = @json($training->default_instructor_sign ? asset('storage/' . $training->default_instructor_sign) : null);

        $(document).ready(function() {

            if (defaultInstructorSign) {

                $(`#default_instructor_sign_button`)
                    .css('background-image', `url(${defaultInstructorSign})`)
                    .css('background-size', 'contain')
                    .css('background-repeat', 'no-repeat')
                    .css('background-position', 'center')
                    .text('');

                $(`#default_instructor_sign_button`).addClass('default_instructor_signed');

                $(`#default_instructor_sign_button`)
                    .siblings('input[type="hidden"]')
                    .val(defaultInstructorSign);

                $('.task_instructor_sign').each(function() {
                    applySign($(this), 'task_instructor_sign[]', defaultInstructorSign);
                });

                if (signPads['trainer'] && signPads['trainer'].isEmpty()) {
                    drawSign('trainer', defaultInstructorSign);
                }
            }

            // fetch learners when page loads and initialize dual lists
            fetchLearners(1);
        });
        console.log(defaultInstructorSign);

        // Event delegation so it works for dynamically added rows
        $(document).on('click', '.task_student_sign, .task_instructor_sign', function() {
            activeSignatureBtn = this;
            mshaHiddenForSignature = true;

            $('#Mshamodal').modal('hide'); // close MSHA
            $('#adminModal').modal('show'); // open signature popup
        });

        // Event delegation so it works for dynamically added rows
        $(document).on('click', '.cancelSignature', function() {
            if (!$(activeSignatureBtn).hasClass(
                    'default_instructor_sign')) {

                $('#Mshamodal').modal('show'); // close MSHA
                $('#adminModal').modal('hide'); // open signature popup
            }
        });

        // Event delegation so it works for dynamically added rows
        $(document).on('click', '#default_instructor_sign_button', function() {
            activeSignatureBtn = this;
            $('#adminModal').modal('show'); // open signature popup
        });


        // Event delegation so it works for dynamically added rows
        // $(document).on('click', '.clear-row', function() {
        //     $(this).closest

        //     $('#Mshamodal').modal('show'); // close MSHA
        //     $('#adminModal').modal('hide'); // open signature popup
        // });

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
        $('#learnerForm').on('submit', function(e) {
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


            // default student reflact where its empty
            console.log('defaultStudentSign:', defaultStudentSign);
            if ($(activeSignatureBtn).hasClass('task_student_sign') && !defaultStudentSign) {
                defaultStudentSign = image;

                $('.task_student_sign').each(function() {
                    applySign($(this), 'task_student_sign[]', image);
                });
                drawSign('msha_learner', image);

            }

            //main default instructor sign
            if ($(activeSignatureBtn).hasClass(
                    'default_instructor_sign')) {
                defaultInstructorSign = image;
                storeDefaultInstructorSign(image);
                // if (signPads['trainer'] && signPads['trainer'].isEmpty()) {
                //     drawSign('trainer', image);
                // }

                // $('.task_instructor_sign').each(function() {
                //     applySign($(this), 'task_instructor_sign[]', image);
                // });
                $(activeSignatureBtn).addClass('default_instructor_signed');
            }

            // new task's instructor default sign reflact
            if (($(activeSignatureBtn).hasClass('task_instructor_sign')) ||
                ($(activeSignatureBtn).hasClass('default_instructor_sign'))) {

                $('.task_instructor_sign').each(function() {
                    applySign($(this), 'task_instructor_sign[]', defaultInstructorSign);
                });

                if (signPads['trainer'] && signPads['trainer'].isEmpty()) {
                    drawSign('trainer', defaultInstructorSign);
                }
            }



            /******************************************************/
            /*********************Repeat Signature*****************/


            signaturePad1.clear();
            if ($(activeSignatureBtn).hasClass('default_instructor_sign')) {
                $('#adminModal').modal('hide');
            } else {
                $('#adminModal').modal('hide');
                $('#Mshamodal').modal('show');

            }
        });

        // store default instructor sign
        function storeDefaultInstructorSign(image) {
            $.ajax({
                url: "{{ route('training.store_default_instructor_sign') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    training_id: "{{ $training->id }}",
                    default_instructor_signature: image
                },
                success: function(res) {
                    if (res.success) {
                        show_success(res.message);
                    }
                },
                error: function() {
                    show_error('Something went wrong while storing default instructor signature.');
                }
            });
        }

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


        let currentPageUrl = '';
        let final_count = {{ $final_count ?? 0 }};
        let pending_past_meetings_count = 0;
        let present_count = {{ $present_count ?? 0 }};
        let absent_count = {{ $absent_count ?? 0 }};
        let pending_attendance_count = {{ $pending_attendance_count ?? 0 }};
        let pending_sign_count = {{ $pending_sign_count ?? 0 }};
        let pending_doc_count = {{ $pending_doc_count ?? 0 }};
        let pending_msha_count = {{ $pending_msha_count ?? 0 }};
        let ResponseChart = null;
        loadData();

        // Handle filter changes
        // ===============================================================================================

        $('input[name="filter_status[]"]').on('change', function() {

            $('input[name="filter_all"]').prop('checked', false);

            loadData(); //Loading actual data instead of cached pagination URL
        });
        $('input[name="filter_all"]').on('change', function() {
            if ($(this).is(':checked')) {
                $('input[name="filter_status[]"]').prop('checked', false);
                loadData(); //Loading actual data instead of cached pagination URL
            }
        });

        /**************** Signature Bulk Upload *****************/
        let is_bulk_signature = "{{ $training->is_bulk_signature }}";
        let bulk_signature_image = "{{ $training->bulk_signature_image }}";

        function toggleBulkSignature() {

            const isChecked = $('#flexSwitchCheckDefault').is(':checked');

            // Always hide refresh first
            $('#signRefresh').stop(true, true).fadeOut(200);

            if (isChecked) {

                $('#bulkSignatureBox')
                    .stop(true, true)
                    .delay(200)
                    .fadeIn(250);

                if (bulk_signature_image) {
                    $('#signRefresh')
                        .delay(200)
                        .fadeIn(200);
                }

            } else {

                $('#bulkSignatureBox')
                    .stop(true, true)
                    .slideUp(250);
                bulk_signature_image = null;
            }
        }
        toggleBulkSignature(); // Initial state on page load

        $('#flexSwitchCheckDefault').on('change', function() {

            toggleBulkSignature();
            storeBulkSignature();
        });

        function storeBulkSignature() {
            // $('#bulkSignatureForm').submit();
            let isChecked = $('#flexSwitchCheckDefault').is(':checked') ? 1 : 0;
            let formData = new FormData();
            formData.append('_token', "{{ csrf_token() }}");
            formData.append('training_id', "{{ $training->id }}");
            formData.append('is_bulk_signature', isChecked);

            // Append file ONLY if selected
            if (bulk_signature_image instanceof File) {
                formData.append('bulk_signature_image', bulk_signature_image);
            }

            $.ajax({
                url: "{{ route('training.sign_bulk_upload') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.success) {
                        learner_signature_required = !res.is_bulk_signature;
                        is_bulk_signature = res.is_bulk_signature;
                        if (res.is_bulk_signature) {
                            $('#signRefresh').html(`<div class="photo-text-cover old-img text-end">
                                <small>
                                    <a href="${res.url}" target="_blank">${res.name}</a>
                                </small>
                            </div>
                            <div id="bulkSignatureLoader" style="display:none;">
                                                        <span class="spinner-border spinner-border-sm text-primary"></span>
                                                    </div>
                            <div id="bulkSignatureName" class="text-danger fw-semibold"></div>
                        `);

                            show_success(res.message);

                        } else {
                            show_success(res.message);
                            toggleBulkSignature();
                        }
                        // Refresh listing so Signature Status reflects bulk roster (Signed) or Pending
                        loadData(typeof currentPageUrl !== 'undefined' ? currentPageUrl : undefined);
                    }
                },
                error: function() {
                    alert('Something went wrong');
                }
            });
        }

        var completeAsarcoLeftPad = null;
        var completeAsarcoRightPad = null;
        var completeAsarcoPadsReady = false;

        function getAsarcoSignatoryForm() {
            var $regen = $('#regenerateAsarcoCertificateForm');
            if ($regen.length && $regen.find('#asarco-certificate-signatories').length) {
                return $regen;
            }
            return $('#completeTrainingForm');
        }

        function isCompleteAsarcoSignatoriesShown() {
            return getAsarcoSignatoryForm().find('#asarco-certificate-signatories').length > 0;
        }

        function sizeCompleteAsarcoCanvas(canvas) {
            if (!canvas) {
                return;
            }
            canvas.width = canvas.offsetWidth;
            canvas.height = canvas.offsetHeight;
        }

        function initCompleteAsarcoSignaturePads() {
            const leftCanvas = document.getElementById('left_side_signature_pad');
            const rightCanvas = document.getElementById('right_side_signature_pad');
            const padOptions = {
                backgroundColor: 'rgb(255, 255, 255)',
                penColor: 'rgb(0, 0, 0)',
                minWidth: 0.5,
                maxWidth: 2.5,
                throttle: 0,
                minDistance: 0
            };
            if (leftCanvas && typeof SignaturePad !== 'undefined') {
                sizeCompleteAsarcoCanvas(leftCanvas);
                completeAsarcoLeftPad = new SignaturePad(leftCanvas, padOptions);
                leftCanvas.asarcoPad = completeAsarcoLeftPad;
            }
            if (rightCanvas && typeof SignaturePad !== 'undefined') {
                sizeCompleteAsarcoCanvas(rightCanvas);
                completeAsarcoRightPad = new SignaturePad(rightCanvas, padOptions);
                rightCanvas.asarcoPad = completeAsarcoRightPad;
            }
        }

        function captureCompleteAsarcoSignatures() {
            if (completeAsarcoLeftPad && !completeAsarcoLeftPad.isEmpty() && $('#left_side_signature').closest('.asarco-signature-wrap').attr('data-signature-locked') !== '1') {
                $('#left_side_signature').val(completeAsarcoLeftPad.toDataURL('image/png'));
            }
            if (completeAsarcoRightPad && !completeAsarcoRightPad.isEmpty() && $('#right_side_signature').closest('.asarco-signature-wrap').attr('data-signature-locked') !== '1') {
                $('#right_side_signature').val(completeAsarcoRightPad.toDataURL('image/png'));
            }
        }

        function completeAsarcoHasSignature(side) {
            const pad = side === 'left' ? completeAsarcoLeftPad : completeAsarcoRightPad;
            const hiddenVal = $('#' + side + '_side_signature').val() || '';
            return (pad && !pad.isEmpty()) || String(hiddenVal).indexOf('data:image') === 0;
        }

        function completeAsarcoHasName(side) {
            return $.trim($('#' + side + '_side_name_title').val() || '') !== '';
        }

        function completeAsarcoHasExistingData() {
            return parseInt($('#asarco-certificate-signatories').attr('data-has-existing'), 10) === 1;
        }

        function completeAsarcoEditTouched() {
            return completeAsarcoHasName('left')
                || completeAsarcoHasName('right')
                || completeAsarcoHasSignature('left')
                || completeAsarcoHasSignature('right');
        }

        function completeAsarcoFieldsRequired() {
            if (!isCompleteAsarcoSignatoriesShown()) {
                return false;
            }
            if (!completeAsarcoHasExistingData()) {
                return true;
            }
            return completeAsarcoEditTouched();
        }

        function revalidateCompleteAsarcoFields() {
            var $form = getAsarcoSignatoryForm();
            if (!$form.length || !$form.data('validator')) {
                return;
            }
            $form.valid();
        }

        function copyAsarcoFieldsToLastScheduleForm() {
            var $src = $('#completeTrainingForm');
            var $dest = $('#lastScheduleCertForm');
            $dest.find('.asarco-complete-copied').remove();
            [
                'left_side_name_title',
                'right_side_name_title',
                'left_side_signature',
                'right_side_signature',
                'left_side_signature_cleared',
                'right_side_signature_cleared'
            ].forEach(function(name) {
                var val = $src.find('[name="' + name + '"]').val() || '';
                $('<input>').attr({
                    type: 'hidden',
                    name: name,
                    class: 'asarco-complete-copied'
                }).val(val).appendTo($dest);
            });
        }

        $('#completeTraining, #regenerateAsarcoCertificateModal').on('shown.bs.modal', function() {
            if (!isCompleteAsarcoSignatoriesShown() || completeAsarcoPadsReady) {
                return;
            }
            initCompleteAsarcoSignaturePads();
            if (completeAsarcoLeftPad) {
                completeAsarcoLeftPad.addEventListener('endStroke', function() {
                    captureCompleteAsarcoSignatures();
                    revalidateCompleteAsarcoFields();
                });
            }
            if (completeAsarcoRightPad) {
                completeAsarcoRightPad.addEventListener('endStroke', function() {
                    captureCompleteAsarcoSignatures();
                    revalidateCompleteAsarcoFields();
                });
            }
            completeAsarcoPadsReady = true;
        });

        $(document).on('click', '.asarco-signature-example-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var $btn = $(this);
            $('#asarcoSignatureExampleImage').attr('src', $btn.attr('data-example-src'));
            $('#asarcoSignatureExampleTitle').text($btn.attr('data-example-title'));
            $('#asarcoSignatureExampleModal').appendTo('body').modal('show');
        });

        $(document).on('click', '#completeTrainingForm .asarco-clear-signature, #regenerateAsarcoCertificateForm .asarco-clear-signature', function() {
            const side = $(this).data('side');
            var $form = getAsarcoSignatoryForm();
            if (side === 'left' && completeAsarcoLeftPad) {
                completeAsarcoLeftPad.clear();
            }
            if (side === 'right' && completeAsarcoRightPad) {
                completeAsarcoRightPad.clear();
            }
            var pad = side === 'left' ? completeAsarcoLeftPad : completeAsarcoRightPad;
            if (pad) {
                pad.on();
            }
            $('#' + side + '_side_signature').val('');
            $('#' + side + '_side_signature_cleared').val('1');
            $('#' + side + '_side_signature').closest('.asarco-signature-wrap').attr('data-has-existing', '0').attr('data-signature-locked', '0').removeAttr('data-preview-src');
            var clearedCanvas = document.getElementById(side + '_side_signature_pad');
            if (clearedCanvas) {
                clearedCanvas.asarcoLoadToken = (clearedCanvas.asarcoLoadToken || 0) + 1;
            }
            $form.find('.asarco-signature-file[data-side="' + side + '"]').val('');
            $form.find('.asarco-existing-signature[data-side="' + side + '"]').not('.asarco-view-signature').hide();
            revalidateCompleteAsarcoFields();
        });

        $(document).on('input change', '#completeTrainingForm #left_side_name_title, #completeTrainingForm #right_side_name_title, #regenerateAsarcoCertificateForm #left_side_name_title, #regenerateAsarcoCertificateForm #right_side_name_title', function() {
            revalidateCompleteAsarcoFields();
        });

        if (isCompleteAsarcoSignatoriesShown()) {
            $.validator.addMethod('asarcoCompleteRequiredName', function(value, element) {
                if (!completeAsarcoFieldsRequired()) {
                    return true;
                }
                return $.trim(value || '') !== '';
            }, 'Please enter the name and title.');

            $.validator.addMethod('asarcoCompleteRequiredSignature', function(value, element) {
                if (!completeAsarcoFieldsRequired()) {
                    return true;
                }
                const side = $(element).data('side');
                return completeAsarcoHasSignature(side);
            }, 'Please add the signature.');

            var asarcoValidateOptions = {
                ignore: [],
                rules: {
                    left_side_name_title: {
                        asarcoCompleteRequiredName: true
                    },
                    right_side_name_title: {
                        asarcoCompleteRequiredName: true
                    },
                    left_side_signature: {
                        asarcoCompleteRequiredSignature: true
                    },
                    right_side_signature: {
                        asarcoCompleteRequiredSignature: true
                    }
                },
                errorPlacement: function(error, element) {
                    if (element.closest('.asarco-signature-wrap').length) {
                        error.insertAfter(element.closest('.asarco-signature-wrap'));
                    } else {
                        error.insertAfter(element);
                    }
                },
                highlight: function(element) {
                    $(element).addClass('error');
                    if ($(element).closest('.asarco-signature-wrap').length) {
                        $(element).closest('.asarco-signature-wrap').addClass('asarco-signature-error');
                    }
                },
                unhighlight: function(element) {
                    $(element).removeClass('error');
                    if ($(element).closest('.asarco-signature-wrap').length) {
                        $(element).closest('.asarco-signature-wrap').removeClass('asarco-signature-error');
                    }
                }
            };

            getAsarcoSignatoryForm().validate(asarcoValidateOptions);
        }

        @if ($errors->has('left_side_name_title') || $errors->has('right_side_name_title') || $errors->has('left_side_signature') || $errors->has('right_side_signature'))
            $(function() {
                $('#completeTraining').modal('show');
            });
        @endif

        $('#triggerCompleteTraining').on('click', function(e) {
            e
                .preventDefault(); // this button only opens the confirm/warning flow; the modal has its own submit form

            if (is_bulk_signature == 1 && !bulk_signature_image) {
                /* $('#bulkSignatureMsg').text('Please upload bulk signature'); */
                setTimeout(function() {
                    $('#bulkSignatureMsg')
                        .text('Please upload bulk signature')
                        .fadeIn();

                    $('html, body').animate({
                        scrollTop: $('#bulkSignatureMsg').offset().top - ($(window).height() / 2)
                    }, 500);

                    setTimeout(function() {
                        $('#bulkSignatureMsg').fadeOut();
                    }, 5000);
                }, 500);

                return false;
            } else {
                // storeBulkSignature();
                // $('#bulkSignatureForm').submit();
            }

            let template_name = '{{ $training->template->title }}';
            //  final_count = not pending invitation learners;
            // pending_sign_count = invitation accepted but sign pending
            // pending_doc_count = invitation accepted but manual certificate not uploaded
            // pending_msha_count = invitation accepted but MSHA 5000-23 form (all types) not completed

            /* Always re-check with fresh counts from the server — MSHA forms and certificates can be
               saved through several sub-flows, so page-level counters may be stale. */
            $.get("{{ route('trainings.completion_status', $training->id) }}", function(res) {
                final_count = Number(res.final_count) || 0;
                pending_past_meetings_count = Number(res.pending_past_meetings_count) || 0;
                pending_sign_count = Number(res.pending_sign_count) || 0;
                pending_doc_count = Number(res.pending_doc_count) || 0;
                pending_msha_count = Number(res.pending_msha_count) || 0;
                is_bulk_signature = res.is_bulk_signature;

                evaluateCompleteTraining(template_name);
            }).fail(function() {
                /* Fall back to the counters already on the page */
                evaluateCompleteTraining(template_name);
            });
        });

        function evaluateCompleteTraining(template_name) {
            /* Last meeting of a recurring series: block until every earlier meeting is completed. */
            if (pending_past_meetings_count > 0) {
                $('#completeTraining').modal('hide');
                $('#warningMessage').html(
                    '<div class="reservation_show_button"><b>Note: </b>Please complete all meetings in the ' +
                    'recurring series, as learner certificates can only be generated after all connected ' +
                    'meetings have been completed.</div>'
                );
                $('#warningCompleteTraining').modal('show');
                return;
            }

            if (final_count > 0 || pending_doc_count > 0 || pending_msha_count > 0 || (pending_sign_count > 0 &&
                    is_bulk_signature == 0)) {
                $('#completeTraining').modal('hide');
                $('#warningCompleteTraining').modal('show');

                let messages = [];
                if (pending_doc_count > 0) {
                    messages.push(
                        'The selected template, <span class="text-danger fw-bold">' + template_name +
                        '</span>, requires a certificate to be uploaded for every learner before completion.'
                    );
                }
                if (pending_msha_count > 0) {
                    messages.push(
                        'An <b>MSHA 5000-23</b> form (for every required MSHA training type) must be completed for each learner before this training can be completed.'
                    );
                }
                if (pending_sign_count > 0 && is_bulk_signature == 0) {
                    messages.push(
                        "Please ensure that signatures are recorded for all learners. You can do this through the <b>Roster Upload</b> process or by signing each learner individually."
                    );
                }

                $('#warningMessage').html(
                    messages.length ?
                    '<div class="reservation_show_button"><b>Note: </b>' + messages.join('<br><br>') + '</div>' :
                    ''
                );
            } else {
                $('#completeTraining').modal('show');
            }
        }

        $('#completeTrainingConfirm').on('click', function(e) {
            var isLastOccurrence = {{ $is_last_occurrence ?? 0 }};
            var certMode = '{{ $recurrence_certificate_mode ?? '' }}';
            var shouldAutoGenerateAsarcoCertificate = {{ $training->template->asarco_certificate ? 1 : 0 }};

            if (isCompleteAsarcoSignatoriesShown()) {
                captureCompleteAsarcoSignatures();
                if (!$('#completeTrainingForm').valid()) {
                    e.preventDefault();
                    var $firstError = $('#completeTrainingForm label.error:visible, #completeTrainingForm .error:visible')
                        .first();
                    if ($firstError.length) {
                        var $body = $('#completeTraining .modal-body');
                        $body.animate({
                            scrollTop: $body.scrollTop() + $firstError.position().top - 20
                        }, 200);
                    }
                    return;
                }
            }

            /* Show attendance / certificate summary popup on the final meeting of any last_schedule
               series, regardless of which certificate option(s) the template uses.
               Auto PDF generation still runs only when ASARCO is enabled (job guard). */
            if (isLastOccurrence == 1 && certMode == 'last_schedule') {
                e.preventDefault();
                if (isCompleteAsarcoSignatoriesShown()) {
                    copyAsarcoFieldsToLastScheduleForm();
                }
                $('#completeTraining').modal('hide');

                var url = "{{ route('trainings.last_schedule_learners', ':id') }}";
                url = url.replace(':id', "{{ $training->id }}");

                $.get(url, function(data) {
                    $('#commonLearnerCount').text(data.common_count);
                    $('#selectAllUniqueLearners').prop('checked', false);

                    /* Keep same popup; only adjust auto-generation wording when ASARCO is off. */
                    if (shouldAutoGenerateAsarcoCertificate == 1) {
                        $('#lastScheduleCommonCertText').text(
                            'learner(s) attended all meetings and will automatically get a generated certificate.'
                        );
                        $('#lastScheduleAutoGenNote').show();
                        $('#lastScheduleCertSubmitBtn').text('Generate Certificate & Complete');
                    } else {
                        $('#lastScheduleCommonCertText').text(
                            'learner(s) attended all meetings of this series.'
                        );
                        $('#lastScheduleAutoGenNote').hide();
                        $('#lastScheduleCertSubmitBtn').text('Complete');
                    }

                    if (data.unique_learners.length > 0) {
                        $('#uniqueLearnersSection').show();
                        var html = '';
                        data.unique_learners.forEach(function(learner) {
                            html +=
                                '<div class="d-flex justify-content-between align-items-center py-2 border-bottom unique-learner-row">' +
                                '<label class="mb-0" for="learner_' + learner.id + '">' + learner
                                .name + ' (' + learner.email + ')</label>' +
                                '<input class="form-check-input unique-learner-cb m-0 d-none" type="checkbox" value="' +
                                learner.id + '" id="learner_' + learner.id + '">' +
                                '</div>';
                        });
                        $('#uniqueLearnersList').html(html);
                    } else {
                        $('#uniqueLearnersSection').hide();
                        $('#uniqueLearnersList').empty();
                    }

                    /* Learners who never attended any meeting of the series — read-only list. */
                    var absentLearners = data.absent_learners || [];
                    if (absentLearners.length > 0) {
                        var absentHtml = '';
                        absentLearners.forEach(function(learner, index) {
                            absentHtml +=
                                '<div class="d-flex align-items-center gap-2 p-2' +
                                (index ? ' border-top' : '') + '" style="background:#fff8f9;">' +
                                '<img src="' + learner.avatar + '" alt="" ' +
                                'style="width:34px;height:34px;border-radius:50%;object-fit:cover;flex:0 0 34px;">' +
                                '<div class="flex-grow-1" style="min-width:0;">' +
                                '<div class="fw-bold text-truncate " style="font-size:14px;">' +
                                $('<div>').text(learner.name).html() +
                                (learner.payroll_id ?
                                    ' <span class="text-muted fw-normal" style="font-size:12px;">#' +
                                    $('<div>').text(learner.payroll_id).html() + '</span>' : '') +
                                '</div>' +
                                '<div class="text-muted text-truncate" style="font-size:12.5px;">' +
                                $('<div>').text(learner.email || '').html() + '</div>' +
                                '</div>' +
                                '<span class="badge bg-danger-subtle text-danger" style="font-size:11.5px;">Absent</span>' +
                                '</div>';
                        });
                        $('#absentLearnerCount').text(absentLearners.length);
                        $('#absentLearnersList').html(absentHtml);
                        $('#absentLearnersSection').show();
                    } else {
                        $('#absentLearnersSection').hide();
                        $('#absentLearnersList').empty();
                    }

                    $('#lastScheduleLearnerModal').modal('show');
                });
            }
        });

        $('#selectAllUniqueLearners').on('change', function() {
            $('.unique-learner-cb').prop('checked', $(this).is(':checked'));
        });

        $(document).on('change', '.unique-learner-cb', function() {
            if (!$(this).is(':checked')) {
                $('#selectAllUniqueLearners').prop('checked', false);
            } else if ($('.unique-learner-cb:checked').length === $('.unique-learner-cb').length) {
                $('#selectAllUniqueLearners').prop('checked', true);
            }
        });

        $('#lastScheduleCertForm').on('submit', function() {
            $(this).find('input[name="selected_learner_ids[]"]').remove();
            $('.unique-learner-cb:checked').each(function() {
                $('<input>').attr({
                    type: 'hidden',
                    name: 'selected_learner_ids[]',
                    value: $(this).val()
                }).appendTo('#lastScheduleCertForm');
            });
        });

        function escapeHtmlText(value) {
            return $('<div>').text(value || '').html();
        }

        function manualCertDownloadRow(cert) {
            var certLabel = escapeHtmlText(cert.label || 'Certificate');
            return '<li class="d-flex align-items-center justify-content-between gap-2 py-2 border-top manual-cert-type-row" data-cert-type="' +
                escapeHtmlText(cert.type || '') + '">' +
                '<span class="d-flex align-items-start gap-2" style="min-width:0;">' +
                '<i class="ti ti-certificate" style="color:#198754;"></i>' +
                '<span class="text-truncate">' + certLabel + '</span>' +
                '</span>' +
                '<a class="btn btn-sm btn-success table-sm-btn greenbg" href="' +
                cert.download_url + '" target="_blank" rel="noopener">' +
                'Download <i class="ti ti-download"></i></a>' +
                '</li>';
        }

        function manualCertActionRow(labelText, actionInner, certType) {
            var lbl = escapeHtmlText(labelText);
            return '<li class="d-flex align-items-center justify-content-between gap-2 py-2 border-top manual-cert-type-row" data-cert-type="' +
                escapeHtmlText(certType || '') + '">' +
                '<span class="d-flex align-items-start gap-2" style="min-width:0;">' +
                '<i class="ti ti-certificate" style="color:#6c757d;"></i>' +
                '<span class="text-truncate">' + lbl + '</span>' +
                '</span>' + actionInner + '</li>';
        }

        function asarcoGenerateButtonHtml(learnerId) {
            return '<button type="button" class="btn btn-sm table-sm-btn redbg manual-cert-asarco-action" ' +
                'data-learner-id="' + learnerId + '">' +
                '<i class="ti ti-certificate me-1"></i>Generate Asarco Certificate</button>';
        }

        function asarcoGeneratingButtonHtml(learnerId) {
            return '<button type="button" class="btn btn-sm table-sm-btn redbg manual-cert-asarco-action" ' +
                'data-learner-id="' + learnerId + '" disabled>' +
                '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>' +
                'Generating...</button>';
        }

        function restoreAsarcoGenerateButton(learnerId) {
            var $row = $('.manual-cert-row[data-learner-id="' + learnerId + '"]')
                .find('.manual-cert-type-row[data-cert-type="asarco"]');
            if (!$row.length) {
                return;
            }
            $row.replaceWith(manualCertActionRow(
                'Asarco Certificate',
                asarcoGenerateButtonHtml(learnerId),
                'asarco'
            ));
        }

        function swapAsarcoRowToDownload(learnerId, cert) {
            var $row = $('.manual-cert-row[data-learner-id="' + learnerId + '"]')
                .find('.manual-cert-type-row[data-cert-type="asarco"]');
            if (!$row.length || !cert || !cert.download_url) {
                return;
            }
            $row.replaceWith(manualCertDownloadRow({
                type: 'asarco',
                label: cert.label || 'Asarco Certificate',
                download_url: cert.download_url
            }));
        }

        $('#manualCertificatesBtn').on('click', function() {
            var $btn = $(this);
            var trainingId = $btn.data('id');
            var url = "{{ route('trainings.manual_certificate_disputes', ':id') }}".replace(':id', trainingId);
            var showManualCertMsha =
                {{ !empty($training->template?->msha_certificate) && empty($certificate_deferred) ? 'true' : 'false' }};
            var showManualCertAsarco =
                {{ !empty($training->template?->asarco_certificate) ? 'true' : 'false' }};

            $btn.prop('disabled', true);
            $('#manualCertificatesAccordion').empty();
            $('#manualCertificatesEmpty').hide();
            $('#manualCertificatesLoader').show();
            $('#manualCertificatesModal').modal('show');

            $.get(url, function(data) {
                $('#manualCertificatesLoader').hide();
                var learners = data.learners || [];

                if (!learners.length) {
                    $('#manualCertificatesEmpty').show();
                    return;
                }

                var html = '';
                learners.forEach(function(learner) {
                    var collapseId = 'manualCertCollapse_' + learner.id;
                    var headingId = 'manualCertHeading_' + learner.id;
                    var name = escapeHtmlText(learner.name || '');
                    var typeText = learner.learner_type_text || '';
                    var typeBadge = typeText ?
                        '<div class="learner-type"><span class="badge ' +
                        escapeHtmlText(typeText.toLowerCase()) + '">' +
                        escapeHtmlText(typeText) + '</span></div>' :
                        '';
                    var isHourly = Number(learner.learner_type) === 2;
                    var contactRaw = isHourly ? (learner.payroll_id || '') : (learner.email || '');
                    var contact = escapeHtmlText(contactRaw);
                    var contactIcon = isHourly ? 'ti ti-id' : 'ti ti-mail';
                    var absentCount = (learner.absent_meetings || []).length;
                    var needsMsha = showManualCertMsha && !learner.has_msha;
                    var needsAsarco = showManualCertAsarco && !learner.has_asarco;
                    var mshaActionInner = (needsMsha && learner.certificates_url)
                        ? '<a href="' + learner.certificates_url +
                        '" target="_blank" rel="noopener" class="btn btn-sm table-sm-btn bluebg manual-cert-msha-action">' +
                        '<i class="ti ti-file-plus me-1"></i>Add MSHA Form</a>'
                        : '';
                    var asarcoActionInner = needsAsarco
                        ? asarcoGenerateButtonHtml(learner.id)
                        : '';

                        html += '<div class="manual-cert-row" data-learner-id="' + learner.id + '">' +
    '<div class="accordion-item">' +
    '<div class="accordion-header" id="' + headingId + '">' +
    '<div class="accordion-button no-toggle">' +
    '<span class="manual-cert-learner d-flex flex-column text-start">' +
    '<span class="fw-bold d-flex align-items-start gap-2 flex-wrap mb-2" style="font-size:15px;">' +
    '<span class="text-truncate ">' + name + '</span>' + typeBadge +
    '</span>' +
    '<span class="text-muted text-truncate " style="font-size:13px;">' +
    '<i class="' + contactIcon + '"></i> ' + contact +
    '</span>' +
    '</span>' +
    '<span class="badge bg-danger manual-cert-badge" style="font-size:12px;">' +
    absentCount + ' missed</span>' +
    '</div>' +
    '</div>' +
    '<div id="' + collapseId + '" class="accordion-collapse show">' +
    '<div class="accordion-body" style="font-size:14px;">';

                    if (absentCount > 0) {
                        html += '<ul class="list-unstyled mb-0">';
                        learner.absent_meetings.forEach(function(meeting, meetingIndex) {
                            var title = escapeHtmlText(meeting.title || '');
                            var date = escapeHtmlText(meeting.scheduled_on || '');
                            var from = escapeHtmlText(meeting.scheduled_from || '');
                            var to = escapeHtmlText(meeting.scheduled_to || '');
                            var timeLabel = (from && to) ? (from + ' - ' + to) : (from ||
                                to || '');

                            html += '<li class="d-flex align-items-start gap-2 py-2' +
                                (meetingIndex ? ' border-top' : '') + '">' +
                                '<i class="ti ti-calendar-off mt-1" style="color:#c8102e;"></i>' +
                                '<div style="min-width:0;">' +
                                '<div class="fw-bold">' + title + '</div>' +
                                '<div class="text-muted" style="font-size:13px;">' +
                                '<i class="ti ti-calendar-time me-1"></i>' + date +
                                (timeLabel ?
                                    ' &nbsp; <i class="ti ti-clock-hour-3 me-1"></i>' +
                                    timeLabel :
                                    '') +
                                '</div>' +
                                '</div>' +
                                '</li>';
                        });
                        html += '</ul>';
                    } else {
                        html += '<p class="text-muted mb-0">No meeting details available.</p>';
                    }

                    // Certificate section: per type show a Download link when the
                    // certificate exists, otherwise the action button while it is remaining.
                    var certByType = {};
                    (learner.certificates || []).forEach(function(cert) {
                        certByType[cert.type] = cert;
                    });

                    var certRows = '';
                    if (certByType.msha) {
                        certRows += manualCertDownloadRow(certByType.msha);
                    } else if (needsMsha && mshaActionInner) {
                        certRows += manualCertActionRow('MSHA Certificate', mshaActionInner, 'msha');
                    }
                    if (certByType.asarco) {
                        certRows += manualCertDownloadRow(certByType.asarco);
                    } else if (needsAsarco && asarcoActionInner) {
                        certRows += manualCertActionRow('Asarco Certificate', asarcoActionInner, 'asarco');
                    }

                    if (certRows) {
                        html += '<div class="fw-bold mt-3 mb-2">Certificates</div>';
                        html += '<ul class="list-unstyled mb-0">' + certRows + '</ul>';
                    }

                    html += '</div></div></div></div>';
                });

                $('#manualCertificatesAccordion').html(html);
            }).fail(function() {
                $('#manualCertificatesLoader').hide();
                $('#manualCertificatesEmpty').text('Failed to load partial attendees.').show();
            }).always(function() {
                $btn.prop('disabled', false);
            });
        });

        $(document).on('click', '.manual-cert-asarco-action', function(e) {
            e.preventDefault();
            e.stopPropagation();

            var $actionBtn = $(this);
            var learnerId = $actionBtn.data('learner-id');
            var trainingId = $('#manualCertificatesBtn').data('id');
            var generateAsarcoUrl =
                "{{ route('trainings.generate_asarco_certificate', ':id') }}".replace(':id', trainingId);

            if (!learnerId || $actionBtn.prop('disabled')) {
                return;
            }

            $actionBtn.closest('.manual-cert-type-row[data-cert-type="asarco"]').replaceWith(
                manualCertActionRow(
                    'Asarco Certificate',
                    asarcoGeneratingButtonHtml(learnerId),
                    'asarco'
                )
            );

            $.ajax({
                url: generateAsarcoUrl,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    learner_id: learnerId
                },
                success: function(res) {
                    if (res.success && res.certificate && res.certificate.download_url) {
                        swapAsarcoRowToDownload(learnerId, res.certificate);
                        if (typeof show_success === 'function') {
                            show_success(res.message || 'Asarco certificate generated successfully.');
                        }
                    } else {
                        if (typeof show_error === 'function') {
                            show_error(res.message || 'Failed to generate Asarco certificate.');
                        }
                        restoreAsarcoGenerateButton(learnerId);
                    }
                },
                error: function(xhr) {
                    var msg = xhr.responseJSON?.message || 'Failed to generate Asarco certificate.';
                    if (typeof show_error === 'function') {
                        show_error(msg);
                    }
                    restoreAsarcoGenerateButton(learnerId);
                }
            });
        });

        $(document).on('click', '#regenerateAsarcoCertificateConfirm', function() {
            var $confirmBtn = $(this);
            var $form = $('#regenerateAsarcoCertificateForm');
            if ($confirmBtn.prop('disabled')) {
                return;
            }

            if (isCompleteAsarcoSignatoriesShown()) {
                captureCompleteAsarcoSignatures();
                if ($form.data('validator') && !$form.valid()) {
                    var $firstError = $form.find('label.error:visible, .error:visible').first();
                    if ($firstError.length) {
                        var $body = $('#regenerateAsarcoCertificateModal .modal-body');
                        $body.animate({
                            scrollTop: $body.scrollTop() + $firstError.position().top - 20
                        }, 200);
                    }
                    return;
                }
            }

            $confirmBtn.prop('disabled', true);

            $.ajax({
                url: "{{ route('trainings.regenerate_asarco_certificate', $training->id) }}",
                type: 'POST',
                data: $form.serialize(),
                success: function(res) {
                    $('#regenerateAsarcoCertificateModal').modal('hide');
                    $confirmBtn.prop('disabled', false);
                    if (res.success) {
                        window.location.reload();
                    } else if (typeof show_error === 'function') {
                        show_error(res.message || 'Failed to generate Asarco certificate.');
                    }
                },
                error: function(xhr) {
                    $confirmBtn.prop('disabled', false);
                    var msg = xhr.responseJSON?.message || 'Failed to generate Asarco certificate.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        var first = Object.values(xhr.responseJSON.errors)[0];
                        if (first) {
                            msg = Array.isArray(first) ? first[0] : first;
                        }
                    }
                    if (typeof show_error === 'function') {
                        show_error(msg);
                    }
                }
            });
        });

        $('#bulk_signature_image_input').on('change', function() {
            if (this.files && this.files.length > 0) {
                $('#bulkSignatureLoader').fadeIn();
                // let name = '' +
                //     '{{ $training->id }}_' + this.files[0].name;
                bulk_signature_image = this.files[0]; // image object
                // $('#bulkSignatureName')
                //     .removeClass('text-danger')
                //     .addClass('text-success')
                //     .text(name)
                //     .fadeIn();
                $('.old-img').hide();
                toggleBulkSignature();
                storeBulkSignature();
                // .delay(2000)
                // .fadeOut();
            } else {
                bulk_signature_image = null;
                toggleBulkSignature();
                $('#bulkSignatureLoader').hide();
            }
        });

        // Function to load data with filters
        function loadData(url = '{{ route('class_schedule.show', $training->id) }}') {

            currentPageUrl = url;
            $('#absentModal').modal('hide');
            $('#acceptModal').modal('hide');
            $('#rejectModal').modal('hide');
            $('#completeTraining').modal('hide');
            let statuses = $('input[name="filter_status[]"]:checked').map(function() {
                return $(this).val();
            }).get();

            if (statuses.length === 0) {
                statuses = 'all';
            }

            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    filter_status: statuses, // send an array of selected statuses

                    name: $('#search').val(),

                    filter_group: $('#filter_group').val(),
                    filter_signature: $('#filter_signature').val(),
                },
                beforeSend: function() {
                    $('#training-schedule-list').css('opacity', '0.5');
                    $('#loading-indicator').show();
                },
                success: function(response) {
                    // Replace only the list section
                    $('#training-schedule-list').html(response.html);
                    $('#present_count').text(response.data.present_count ?? 0);
                    $('#absent_count').text(
                        Number(response.data.pending_attendance_count ?? 0) +
                        Number(response.data.absent_count ?? 0)
                    );
                    $('#attendance_rate').text(response.data.attendance_rate + '%');
                    $('#all_count').text('(' + (response.data.all_count ?? 0) + ')');
                    $('#accepted_count').text('(' + (response.data.accepted_count ?? 0) + ')');
                    $('#pending_count').text('(' + (response.data.pending_count ?? 0) + ')');
                    $('#rejected_count').text('(' + (response.data.rejected_count ?? 0) + ')');
                    $('#attendee_list_heading').text('Attendee List (' + (response.data.accepted_count ?? 0) + ')');
                    final_count = response.data.final_count;
                    pending_sign_count = response.data.pending_sign_count;
                    if (!response.data.is_cancelable) {
                        $('#cancelTrainingBtn').hide();
                    }
                    if (response.data.present_count !== present_count || response.data.absent_count !==
                        absent_count) {
                        drawResponseChart(response.data.present_count, Number(response.data
                                .pending_attendance_count) +
                            Number(response.data.absent_count));
                    }

                },
                complete: function() {
                    $('#training-schedule-list').css('opacity', '1');
                    $('#loading-indicator').hide();

                },
                error: function() {
                    alert('Something went wrong while loading data.');
                }
            });
        }

        // Handle pagination click for dynamically loaded content
        $(document).on('click', '#training-schedule-list .pagination a', function(e) {
            e.preventDefault();
            let pageUrl = $(this).attr('href');
            loadData(pageUrl); //  pass the clicked URL to the function
        });


        const Response = document.getElementById('ResponseTime');

        function drawResponseChart(present, absent) {

            // Destroy old chart first
            if (ResponseChart !== null) {
                ResponseChart.destroy();
            }

            const Response = document.getElementById('ResponseTime');

            ResponseChart = new Chart(Response, {
                type: 'doughnut',
                options: {
                    cutout: '82%',
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(tooltipItem) {
                                    let labels = ['Present', 'Absent'];
                                    return `${labels[tooltipItem.dataIndex]}: ${tooltipItem.raw}`;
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
                        data: [present, absent],
                        backgroundColor: [
                            'rgb(22, 134, 83)',
                            'rgb(244, 161, 28)'
                        ],
                        borderWidth: 1,
                    }]
                }
            });
        }



        /* =========================================================
           GLOBAL CONFIG
        ========================================================= */
        const CSRF_TOKEN = '{{ csrf_token() }}';
        {{-- Both requirements drop to false when certificates are deferred to the last schedule of a
             recurring series and this occurrence is not that last schedule. --}}
        const CERTIFICATE_REQUIRED =
            {{ $training->template->is_certificate && !($certificate_deferred ?? false) ? 'true' : 'false' }};
        const CERTIFICATE_EXPIRED_REQUIRED = {{ $training->template->expire_month ? 'true' : 'false' }};
        const MSHA_CERTIFICATE_EXPIRED_REQUIRED =
            {{ $training->template->msha_certificate && !($certificate_deferred ?? false) ? 'true' : 'false' }};
        var learner_signature_required = {{ $training->is_bulk_signature ? 'false' : 'true' }};
        const baseUrl = "{{ url('/') }}";
        const allowedExt = [
            'pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'heic', 'heif'
        ];

        const maxSize = {{ config('custom.document_max_size', 10) }} * 1024 * 1024;

        let learner_digital_sign_pad = null;
        let storedSignature = null;
        let selectedDocuments = [];
        let removedDocuments = [];
        let docProgress = {};
        let certProgress = {};
        let certificateFile = null;
        let currentLearnerId = null;

        /* =========================================================
           SIGNATURE
        ========================================================= */
        $('.learner-signature-clear').on('click', () => {
            learner_digital_sign_pad.clear();
        });

        function drawStoredSignature(url) {
            const canvas = learner_digital_sign_pad.canvas;
            learner_digital_sign_pad.fromDataURL(url, {
                width: canvas.width,
                height: canvas.height
            });
        }

        // //  resize when modal opens (important)
        $('#presentModal').on('shown.bs.modal', function() {
            const canvas = document.querySelector('.learner-signature-pad');


            //  init only once
            if (!learner_digital_sign_pad) {
                // resize every time (required)
                canvas.width = canvas.offsetWidth;
                canvas.height = canvas.offsetHeight;
                learner_digital_sign_pad = new SignaturePad(canvas);
            }

            // if (storedSignature && learner_digital_sign_pad.isEmpty()) {
            //     drawStoredSignature(storedSignature);
            // }
        });
        /* =========================================================
           HELPERS
        ========================================================= */
        const validateFile = file => {
            const ext = file.name.split('.').pop().toLowerCase();
            if (!allowedExt.includes(ext)) return `${file.name} (invalid type)`;
            if (file.size > maxSize) return `${file.name} (too large)`;
            return null;
        };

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

        /* =========================================================
           DOCUMENTS
        ========================================================= */
        const renderDocument = d => {
            let id = d.key
            const isExisting = d.isExisting === true;
            if (isExisting) {
                $('#documentsPreview').append(`
                    <div class="upload-PLR">
                        <div class="up-session-box up-editedFileBox">
                            <div class="up-file-icon-large text-uppercase ${getExtension(d.downloadUrl)}">
                                ${getExtension(d.downloadUrl)}
                                <div class="up-file-size"></div>
                            </div>
                            <div class="up-session-content">
                                <h3 class="up-session-title">${d.name ?? d.file.name}</h3>
                            </div>
                            <div class="download-trash-icon">
                                <a href="${baseUrl}/storage/${d.downloadUrl}" target="_blank" class="text-primary">
                                    <button type="button" class="up-download-btn download-file-bg"><i class="ti ti-download"></i></button>
                                </a>
                                <button type="button" class="up-download-btn remove-doc" data-key="${id}"><i class="ti ti-trash"></i></button>
                            </div>
                        </div>
                    </div>
                `);
            } else {
                $('#documentsPreview').append(`
                    <div class="file-item-PLR">
                        <div class="file-item">
                            <div style="display:flex;justify-content:space-between;align-items:center;word-break: break-all;">
                                <small>${d.name ?? d.file.name}</small>
                                <div><button type="button" class="remove-doc" data-key="${id}" style="color:red"> <i class="ti ti-x"></i></button>
                                </div>
                            </div>
                            <div class="progress mt-1">
                                <div id="${id}" class="progress-bar bg-info"
                                    style="width:0%">0%
                                </div>
                            </div>
                        </div>
                    </div>
                `);
            }

            /*  Animate ONLY for new files */
            if (!isExisting) {
                animateProgress(id, docProgress, d.key);
            } else {
                docProgress[d.key] = 100;
            }
        };


        $('#documentsInput').on('change', function() {
            let errors = [];

            [...this.files].forEach(file => {
                const err = validateFile(file);
                if (err) return errors.push(err);

                const key = 'doc_' + btoa(file.name).replace(/\W/g, '');

                selectedDocuments.push({
                    key,
                    file,
                    isExisting: false
                });

                renderDocument(selectedDocuments.at(-1));
            });

            if (errors.length) showError('files', errors.join(', '));
            this.value = '';
        });

        $(document).on('click', '.remove-doc', function() {
            const key = $(this).attr('data-key');
            selectedDocuments = selectedDocuments.filter(d => d.key !== key);
            $(this).closest('.file-item-PLR').remove();
        });

        $(document).on('click', '.remove-doc', function() {
            const key = $(this).attr('data-key');
            selectedDocuments = selectedDocuments.filter(d => d.key !== key);
            $(this).closest('.upload-PLR').remove();
        });


        /* =========================================================
           CERTIFICATE
        ========================================================= */
        function renderCertificate(file, downloadUrl = null, msha_form_id = null) {
            const key = 'cert_' + (file.name || 'existing') + '_' + (file.size || 1);
            const barId = 'cert_' + btoa(key).replace(/\W/g, '');
            const isExisting = !!downloadUrl;
            certProgress[key] = isExisting ? 100 : 0;
            if (isExisting) {
                $('#certificatePreview').append(`
                    <div class="upload-PLR" data-cert-key="${key}">
                        <div class="up-session-box up-editedFileBox">
                            <div class="up-file-icon-large text-uppercase ${getExtension(downloadUrl)}">${getExtension(downloadUrl)} <div class="up-file-size"></div></div>
                            <div class="up-session-content">
                                <h3 class="up-session-title">${file.name}</h3>
                            </div>
                            <div class="download-trash-icon">
                                <a href="${baseUrl}/storage/${downloadUrl}" target="_blank" class="text-primary"><button type="button" class="up-download-btn download-file-bg"><i
                                        class="ti ti-download"></i></button></a>
                                <button class="up-download-btn remove-cert" data-key="${key}" data-msha_form_id="${msha_form_id}"><i
                                        class="ti ti-trash"></i></button>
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
                                            : ''}<button type="button" class="remove-cert" data-key="${key}" style="color:red"> <i class="ti ti-x"></i></button>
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
            $(this).closest('.upload-PLR, .file-item-PLR').remove();
        });

        function hasMshaTypeRows() {
            return $('#mshaTypeButtons .msha-type-btn-row').length > 0;
        }

        function hasCompletedMshaCertificate() {
            if (hasMshaTypeRows()) {
                const $typeRows = $('#mshaTypeButtons .msha-type-btn-row');
                return $typeRows.length > 0 &&
                    $typeRows.length === $('#mshaTypeButtons .msha-type-completed').length;
            }
            return $('#mshaListPreview').length && $('#mshaListPreview').children().length > 0;
        }

        /* =========================================================
           VALIDATION
        ========================================================= */
        const validateAttendance = (status, fullValidation = true) => {
            // clear previous errors
            $('#learner_signature, #certificate, #cert_issue_date, #cert_expiry_date')
                .removeClass('is-invalid')
                .hide();
            $('#presentModal').find('.doc-note').text('').hide();
            $('#presentModal').find('.invalid-feedback').text('').hide();


            // always validate signature
            if (status === 2 && learner_signature_required && learner_digital_sign_pad.isEmpty()) {
                showError('learner_signature', 'Signature is required');
                return false;
            }

            // only validate certificate fields if fullValidation is true
            /* The manual certificate and the MSHA 5000-23 form are independent requirements:
               when the template ticks both, each is validated separately with its own message. */
            if (status === 2 && fullValidation && CERTIFICATE_REQUIRED) {
                if (!certificateFile) {
                    showError('certificate',
                        'Certificate is required. Please upload the certificate for this learner.');
                    return false;
                }

            }

            if (status === 2 && fullValidation && MSHA_CERTIFICATE_EXPIRED_REQUIRED) {
                if (!hasCompletedMshaCertificate()) {
                    showError('msha_certificate', hasMshaTypeRows() ?
                        'MSHA 5000-23 certificate is required. Please complete the form for each training type.' :
                        'MSHA 5000-23 certificate is required. Please complete the MSHA form.');
                    return false;
                }
            }

            if (certificateFile && CERTIFICATE_EXPIRED_REQUIRED) {

                if (!$('#cert_issue_date').val()) {
                    showError('cert_issue_date', 'Issue date is required');
                    return false;
                }
                if (!$('#cert_expiry_date').val()) {
                    showError('cert_expiry_date', 'Expiry date is required');
                    return false;
                }
            }

            return true;
        };

        /* =========================================================
           FINAL SUBMIT (ONLY FROM MODAL BUTTONS)
        ========================================================= */
        const submitAttendance = (learnerId, status, $btn, fullValidation = true) => {

            if (!validateAttendance(status, fullValidation)) return;


            const fd = new FormData();
            fd.append('_token', CSRF_TOKEN);
            fd.append('record_id', learnerId);
            fd.append('status', status);
            if ($('#cert_issue_date').val()) {
                fd.append('issue_date', $('#cert_issue_date').val());
            }
            if ($('#cert_expiry_date').val()) {
                fd.append('expiry_date', $('#cert_expiry_date').val());
            }


            if (status === 2 && !learner_digital_sign_pad.isEmpty()) {
                fd.append('signature', learner_digital_sign_pad.toDataURL());
            }

            selectedDocuments.forEach(d => {
                if (!d.isExisting) fd.append('files[]', d.file);
                else fd.append('existing_files[]', d.downloadUrl); // Send existing files
            });

            if (certificateFile && typeof certificateFile !== 'string') {
                fd.append('certificate_file', certificateFile);
            }

            if (typeof certificateFile === 'string') {
                fd.append('existing_certificate_file', certificateFile);
            }

            /* Manual upload types only (1/3/5). MSHA schedule certs are type 4 and saved
               separately via msha_form.store — do not tag this upload as type 2 when MSHA
               is also required, or it collides with how the two certificate kinds are tracked. */
            var type = CERTIFICATE_REQUIRED ? 1 : 3;
            var cert_status = CERTIFICATE_EXPIRED_REQUIRED ? 1 : 5;

            fd.append('type', type);
            fd.append('cert_status', cert_status);
            $btn.prop('disabled', true);

            $('#loading-indicator').show();

            $.ajax({
                url: "{{ route('attendance.update') }}",
                type: 'POST',
                data: fd,
                processData: false,
                contentType: false,

                success: res => {
                    $('#presentModal').modal('hide');
                    pending_sign_count = res.pending_sign_count;
                    pending_doc_count = res.pending_doc_count;
                    if (res.pending_msha_count !== undefined) {
                        pending_msha_count = res.pending_msha_count;
                    }
                    show_success(res.message);
                    loadData(currentPageUrl);
                },

                complete: () => {
                    $btn.prop('disabled', false);
                    $('#loading-indicator').hide();
                },

                error: (xhr) => {
                    $('#loading-indicator').hide();
                    $btn.prop('disabled', false);
                    let message = 'An unknown error occurred.';
                    let errors = xhr.responseJSON.errors;
                    let html = '';
                    let hasFileError = Object.keys(errors).some(key => key.startsWith('files'));
                    if (hasFileError) {
                        showError(`files`,
                            'Please upload files in supported format and size'
                        ); // Show generic error for files
                    } else {
                        let first = Object.values(errors)[0][0];
                        showError(`files`, first);
                    }
                }
            });
        };

        /* =========================================================
           MARK ALL PRESENT (BULK)
        ========================================================= */
        $('#markAllPresentBtn').on('click', function() {

            const $btn = $(this);
            const trainingId = $btn.data('training-id');
            swal.fire({
                title: 'Are you sure?',
                text: "This action will mark all learners with an accepted invitation as Present. Learners whose invitations are still pending will not be affected",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, mark all present',
                customClass: {
                    popup: 'my-custom-popup cust-pop-mess delete-popup-note', // Custom class for the popup
                    title: 'my-custom-title', // Custom class for the title
                    confirmButton: 'btn btn-success table-sm-btn big-btn greenbg', // Custom class for the confirm button
                    cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
                    icon: 'my-custom-icon swal2-warning'
                }
            }).then((result) => {
                if (result.isConfirmed) {

                    $btn.prop('disabled', true);
                    $('#loading-indicator').show();
                    $.ajax({
                        url: "{{ route('attendance.mark_all_present', ':id') }}".replace(':id',
                            trainingId),
                        type: 'POST',
                        data: {
                            _token: CSRF_TOKEN
                        },
                        success: function(res) {
                            show_success(res.message);
                            $('#present_count').text(res.present_count ?? 0);
                            $('#absent_count').text(Number(res.pending_attendance_count ?? 0) +
                                Number(res.absent_count ?? 0));
                            $('#attendance_rate').text(res.attendance_rate + '%');
                            drawResponseChart(res.present_count, Number(res
                                .pending_attendance_count) + Number(res.absent_count));
                            loadData(currentPageUrl);
                        },
                        error: function(xhr) {
                            alert(xhr.responseJSON?.message ?? 'An error occurred.');
                        },
                        complete: function() {
                            $btn.prop('disabled', false);
                            $('#loading-indicator').hide();
                        }
                    });
                }
            });

        });

        /* =========================================================
           PRESENT / ABSENT (ONLY OPEN MODALS)
        ========================================================= */
        $(document).on('click', '.present', function() {
            const learnerId = $(this).attr('data-id');
            $('#presentModal').find('.invalid-feedback').text('').hide();
            if (currentLearnerId != learnerId) {
                selectedDocuments = [];
                removedDocuments = [];
                certificateFile = null;
                docProgress = {};
                certProgress = {};
                if (learner_digital_sign_pad) {
                    learner_digital_sign_pad.clear();
                    defaultStudentSign = null;
                }
                currentLearnerId = learnerId;

            }
            const learnerStatus = $(this).attr('data-present');

            $('#uploadForm')[0].reset();
            $('#presentModal')
                .attr('data-value', learnerId)
                .modal('show');
            getUploadedFiles(learnerId);
            $('#openMSHAModal').attr('data-learner_id', learnerId);
            $('#openMSHAModal').attr('data-user_id', $(this).attr('data-user_id'));
            $('#openMSHAModal').attr('data-user_name', $(this).attr('data-user_name'));
            $('#openMSHAModal').attr('data-user_initials', $(this).attr('data-user_initials'));
            $('#openMSHAModal').attr('data-serial_number', $(this).attr('data-serial_number'));
            // $('select[name="learner_id"]').val($(this).attr('data-user_id')).trigger('change');
            if (learnerStatus == 2) {
                $('#highlightedBox').html(
                    '<p>This learner is already marked as <b>PRESENT</b>. You can upload additional files/certificate if needed.</p>'
                );
                $('#confirmPresent').hide();
                $('#saveuploadfileandPresent').hide();
                $('#uploadfile').show();
                $('#presentModalLabel').text('Upload Additional Files');
                $('#presentModalDescription').text('Upload additional files for the selected learner.');
            } else {
                $('#uploadfile').hide();
                $('#confirmPresent').show();
                $('#saveuploadfileandPresent').show();
                $('#presentModalLabel').text('Attendance');
                $('#presentModalDescription').text('Mark attendance for the selected learner.');
                $('#highlightedBox').
                html(`<p>If you need to send any files/certificate to the learner, please click <strong>"Save File(s) and Mark as Present"</strong> — this will upload the file and record their attendance at the same time.
            </p>
            <p>
                If you only want to mark the learner as present without sending any files/certificate, click <strong>"Yes, Mark Present."</strong>
            </p>`);
            }

        });

        $(document).on('click', '.absent', function() {
            const learnerId = $(this).attr('data-id');
            const documentCount = $(this).data('document-count');
            if (documentCount > 0) {
                $('#absentModalDescription').html(`
                        <p class="reservation_show_button"><strong>Warning:</strong> This learner has uploaded document(s). Changing their attendance status to absent will permanently delete the uploaded documents. This action cannot be undone.</p>
                    `);
            }
            $('#absentModal')
                .attr('data-value', learnerId)
                .modal('show');
        });

        $(document).on('click', '.accept', function() {
            var learnerId = $(this).attr('data-id');
            $('#acceptModal').attr('data-value', learnerId);
        });

        $(document).on('click', '.reject', function() {
            var learnerId = $(this).attr('data-id');
            const documentCount = $(this).data('document-count');
            let rejectModalHtml =
                '<p class="mb-3">Are you sure you want to remove this learner?</p>' +
                '<div class="note-box mb-0 text-start"><strong>Note:</strong> If this removal creates an available seat, the highest-priority learner on the Waitlist will be automatically invited. If you want a different learner to be invited first, please reorder the Waitlist Learners by dragging and dropping learners before removing this learner.</div>';

            if (documentCount > 0) {
                rejectModalHtml =
                    '<p class="reservation_show_button mb-3"><strong>Warning:</strong> This learner has uploaded document(s). Removing this learner will permanently delete the uploaded documents. This action cannot be undone.</p>' +
                    rejectModalHtml;
            }

            $('#rejectModalDescription').html(rejectModalHtml);
            $('#rejectModal').attr('data-value', learnerId);
        });

        /* =========================================================
           LEARNER SIGN-ONLY MODAL (separate from Present attendance modal)
        ========================================================= */
        let learnerSignOnlyPad = null;

        $(document).on('click', '.learner-sign-btn', function() {
            const learnerId = $(this).attr('data-id');
            $('#learnerSignModal').attr('data-value', learnerId);
            $('#learner_sign_only_error').text('').hide();
            $('#learnerSignOnlyPad').removeClass('is-invalid');
        });

        $('#learnerSignModal').on('shown.bs.modal', function() {
            const canvas = document.getElementById('learnerSignOnlyPad');
            if (!canvas) return;

            canvas.width = canvas.offsetWidth;
            canvas.height = canvas.offsetHeight || 150;

            if (!learnerSignOnlyPad) {
                learnerSignOnlyPad = new SignaturePad(canvas);
                learnerSignOnlyPad.addEventListener('beginStroke', () => {
                    $('#learnerSignOnlyPad').removeClass('is-invalid');
                    $('#learner_sign_only_error').text('').hide();
                });
            } else {
                learnerSignOnlyPad.clear();
            }
        });

        $('#learnerSignModal').on('hidden.bs.modal', function() {
            if (learnerSignOnlyPad) {
                learnerSignOnlyPad.clear();
            }
            $('#learner_sign_only_error').text('').hide();
            $('#learnerSignOnlyPad').removeClass('is-invalid');
        });

        $('#learnerSignOnlyClear').on('click', function() {
            if (learnerSignOnlyPad) {
                learnerSignOnlyPad.clear();
            }
            $('#learnerSignOnlyPad').removeClass('is-invalid');
            $('#learner_sign_only_error').text('').hide();
        });

        $('#confirmLearnerSign').on('click', function() {
            const learnerId = $('#learnerSignModal').attr('data-value');
            const $btn = $(this);

            if (!learnerSignOnlyPad || learnerSignOnlyPad.isEmpty()) {
                $('#learnerSignOnlyPad').addClass('is-invalid');
                $('#learner_sign_only_error').text('Signature is required').css('display', 'block');
                return;
            }

            const fd = new FormData();
            fd.append('_token', CSRF_TOKEN);
            fd.append('record_id', learnerId);
            fd.append('status', 2);
            fd.append('signature', learnerSignOnlyPad.toDataURL());
            fd.append('type', CERTIFICATE_REQUIRED ? 1 : 3);
            fd.append('cert_status', CERTIFICATE_EXPIRED_REQUIRED ? 1 : 5);

            $btn.prop('disabled', true);
            $('#loading-indicator').show();

            $.ajax({
                url: "{{ route('attendance.update') }}",
                type: 'POST',
                data: fd,
                processData: false,
                contentType: false,
                success: res => {
                    $('#learnerSignModal').modal('hide');
                    pending_sign_count = res.pending_sign_count;
                    pending_doc_count = res.pending_doc_count;
                    if (res.pending_msha_count !== undefined) {
                        pending_msha_count = res.pending_msha_count;
                    }
                    show_success(res.message);
                    loadData(currentPageUrl);
                },
                error: (xhr) => {
                    let message = xhr.responseJSON?.message || 'Unable to save signature.';
                    $('#learner_sign_only_error').text(message).css('display', 'block');
                },
                complete: () => {
                    $btn.prop('disabled', false);
                    $('#loading-indicator').hide();
                }
            });
        });

        /* =========================================================
           MODAL CONFIRM BUTTONS (ACTUAL SAVE)
        ========================================================= */
        $('#confirmPresent, #saveuploadfileandPresent, #uploadfile').on('click', function() {
            const learnerId = $('#presentModal').attr('data-value');
            const $btn = $(this);

            // determine validation type based on button
            const validateFull = !$btn.is('#confirmPresent'); // true for upload buttons
            submitAttendance(learnerId, 2, $btn, validateFull);
        });


        $('#confirmAbsent').on('click', function() {
            const learnerId = $('#absentModal').attr('data-value');
            submitAttendance(learnerId, 3, $(this));
        });

        // 1. ACCEPT Handler
        $('#confirmAccept').on('click', function() {
            const $modal = $('#acceptModal');

            sendConfirmation({
                learnerId: $modal.attr('data-value'),
                action: 'accept',
                $btn: $(this),
                originalText: 'Yes, Accept',
                successModalId: 'acceptModal'
            });
        });

        // 2. REJECT Handler
        $('#confirmReject').on('click', function() {
            const $modal = $('#rejectModal');

            sendConfirmation({
                learnerId: $modal.attr('data-value'),
                action: 'reject',
                $btn: $(this),
                originalText: 'Yes, Reject',
                successModalId: 'rejectModal'
            });
        });


        function sendConfirmation(config) {
            const {
                learnerId,
                action,
                $btn,
                originalText,
                successModalId
            } = config;

            // URL dynamically built based on the record ID
            const url = "{{ route('confirmation.update', ['recordId' => '_ID_']) }}".replace('_ID_',
                learnerId);

            $btn.prop('disabled', true);
            $('#loading-indicator').show();

            $.ajax({
                url: url,
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
                    _token: CSRF_TOKEN,
                    action: action,
                },
                dataType: 'json',
                success: (response) => {
                    // $(`#${successModalId}`).modal('hide');

                    show_success(response.message);
                },
                error: (xhr) => {
                    $('#loading-indicator').hide();
                    $btn.prop('disabled', false);
                    let message = 'An unknown error occurred.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    show_error(`Error: ${message}`, false);
                },
                complete: () => {
                    $('#loading-indicator').hide();
                    $btn.prop('disabled', false);
                    loadData(currentPageUrl);
                }
            });
        }

        // ===============================================================================================================
        // Send Reminder script
        // ===============================================================================================================
        $(document).on('click', '.sendreminder', function(e) {
            var learnerId = $(this).attr('data-id');
            var button = $(this);
            button.prop('disabled', true).text('Sending...');

            $.ajax({
                url: "{{ route('class_schedule.send_reminder') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    training_id: '{{ $training->id }}',
                    learner_id: learnerId,
                },
                success: function(response) {
                    show_success(response.message);
                },
                error: function(xhr) {
                    let message = 'An unknown error occurred.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    show_error(`Error: ${message}`, false);
                },
                complete: function() {
                    button.prop('disabled', false).text('Send Reminder');
                }
            });
        });


        /* =========================================================
           RESET ON MODAL CLOSE
        ========================================================= */
        $('#presentModal').on('hidden.bs.modal', () => {
            $('#documentsPreview, #certificatePreview, #mshaListPreview').empty();
            resetMshaTypeButtons();
            $('#learner_signature, #certificate, #cert_issue_date, #cert_expiry_date')
                .removeClass('is-invalid')
                .hide();
        });

        /* =========================================================
           LOAD EXISTING DATA
        ========================================================= */
        function getUploadedFiles(learnerId) {
            // storedSignature = null;

            /* Keep unsaved manual certificate (File object) when this reload is triggered
               after closing the MSHA modal — otherwise the preview is wiped and the
               first-uploaded file looks like it disappeared. */
            const pendingCertificateFile = (certificateFile && typeof certificateFile !== 'string')
                ? certificateFile
                : null;
            const pendingIssueDate = pendingCertificateFile ? $('#cert_issue_date').val() : '';
            const pendingExpiryDate = pendingCertificateFile ? $('#cert_expiry_date').val() : '';

            resetMshaTypeButtons();
            if ($('#openMSHAModal').length && !$('#openMSHAModal').hasClass('d-none')) {
                $('#openMSHAModal').html('<i class="ti ti-pencil"></i> Edit MSHA');
            }
            $.get(
                "{{ route('attendance.uploaded_files', ['learnerId' => '_ID_']) }}"
                .replace('_ID_', learnerId),

                res => {
                    selectedDocuments = [];
                    removedDocuments = [];
                    docProgress = {};
                    $('#documentsPreview, #certificatePreview').empty();
                    if (res.learner?.signature_image) {
                        storedSignature = `{{ url('/') }}/storage/${res.learner?.signature_image}`;
                        if (learner_digital_sign_pad) {
                            learner_digital_sign_pad.clear();
                            drawStoredSignature(storedSignature);
                        }
                    }

                    if (pendingCertificateFile) {
                        certificateFile = pendingCertificateFile;
                        certProgress = {};
                        renderCertificate(pendingCertificateFile);
                        if (pendingIssueDate) {
                            $('#cert_issue_date').val(pendingIssueDate);
                        }
                        if (pendingExpiryDate) {
                            $('#cert_expiry_date').val(pendingExpiryDate);
                        }
                    } else if (res.certificate) {
                        certificateFile = res.certificate.file_path;

                        renderCertificate({
                                name: res.certificate.title,
                                size: 1
                            },
                            res.certificate.file_path,
                            null
                        );

                        $('#cert_issue_date').val(res.certificate.issue_date);
                        $('#cert_expiry_date').val(res.certificate.expiry_date);
                    } else {
                        certificateFile = null;
                    }

                    if (!hasMshaTypeRows()) {
                        renderMshaList(res.msha_certificates || []);
                    }
                    syncMshaTypeButtons(res.msha_certificates || []);

                    res.learner?.documents?.forEach((d, index) => {
                        let key = 'doc_' + btoa(index).replace(/\W/g, '');

                        selectedDocuments.push({
                            key: key,
                            name: d.name,
                            file: null,
                            downloadUrl: `${d.path}`,
                            isExisting: true
                        });

                        docProgress[key] = 100;
                        renderDocument(selectedDocuments.at(-1));
                    });
                }
            );
        }

        function renderMshaList(certs) {
            const $list = $('#mshaListPreview');
            if (!$list.length || hasMshaTypeRows()) {
                return;
            }
            $list.empty();
            if (!certs || certs.length === 0) return;
            certs.forEach(function(cert) {
                const ext = (cert.file_path || '').split('.').pop().split('?')[0].toUpperCase();
                $list.append(`
                    <div class="up-session-box up-editedFileBox mb-2" data-msha-row="${cert.msha_form_id}">
                        <div class="up-file-icon-large text-uppercase ${ext.toLowerCase()}">${ext}<div class="up-file-size"></div></div>
                        <div class="up-session-content">
                            <h3 class="up-session-title">${cert.title}</h3>
                            ${(cert.msha_training_type_titles && cert.msha_training_type_titles.length)
                                ? `<span class="small text-muted">${cert.msha_training_type_titles.join(', ')}</span>`
                                : ''}
                        </div>
                        <div class="download-trash-icon">
                            <a href="${baseUrl}/storage/${cert.file_path}" target="_blank" class="text-primary">
                                <button type="button" class="up-download-btn download-file-bg"><i class="ti ti-download"></i></button>
                            </a>
                            <button type="button" class="up-download-btn edit-msha-cert" data-msha_form_id="${cert.msha_form_id}" title="Edit MSHA"><i class="ti ti-pencil"></i></button>
                        </div>
                    </div>
                `);
            });
        }

        function getExtension(downloadUrl) {
            return downloadUrl
                .split('.')
                .pop()
                .split('?')[0];
        }


        /*  =========================================================
               MSHA FORM SCRIPT
            ========================================================= */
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
            formData.append('training_schedule_learner_id', learnerId);
            formData.append('training_id', {{ $training->id }});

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
                    //  CLOSE MODAL ONLY ON SUCCESS — hidden.bs.modal will re-open present modal
                    form[0].reset();
                    $('#editing_msha_form_id').val('');
                    $('#Mshamodal .select2').val(null).trigger('change');
                    $('.text-danger').remove();
                    $('#Mshamodal').modal('hide');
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
                }
            });

        }

        function reopenPresentModalFromMsha() {
            const $present = $('#presentModal');
            const learnerId = $present.attr('data-value') || $('#Mshamodal').attr('data-learner_id');
            if (!$present.length || !learnerId) return;

            $present.modal('show');
            getUploadedFiles(learnerId);
        }

        // Keep present modal open when MSHA modal closes (nested modal stack fix)
        $('#Mshamodal').on('hidden.bs.modal', function() {
            if (mshaHiddenForSignature) {
                mshaHiddenForSignature = false;
                return;
            }
            reopenPresentModalFromMsha();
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
            const temp_canvas = signPads[key].canvas;

            signPads[key].fromDataURL(url, {
                width: temp_canvas.width,
                height: temp_canvas.height
            });
        }


        /* clear */
        $('.sign-clear').on('click', function() {
            signPads[$(this).attr('data-sign')]?.clear();
        });

        //-----------------------------------------------------------
        // ENABLE/DISABLE SECTION FUNCTION
        //-----------------------------------------------------------
        /* Default task-row initials: learner's first + last name for the student column,
           the schedule's first instructor's first + last name for the instructor column */
        @php
            $_firstInstructor = $training->instructors->first();
        @endphp
        const defaultInstructorInitials = @json(
            $_firstInstructor
                ? (trim(($_firstInstructor->first_name ?? '') . ' ' . ($_firstInstructor->last_name ?? '')) ?:
                $_firstInstructor->name)
                : '');

        function defaultStudentInitials() {
            return $('#openMSHAModal').attr('data-user_initials') || $('#openMSHAModal').attr('data-user_name') || '';
        }

        function assertTaskStudentInitials($scope) {
            const initials = defaultStudentInitials();
            ($scope || $('#taskTrainingSection tr.task-row')).each(function() {
                const $studentInput = $(this).find('input[name="task_student_sign[]"]');
                if (!$studentInput.val()) {
                    $studentInput.val(initials);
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

        function toggleSectionDisable(sectionId, isDisabled) {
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
                             placeholder="Initials" autocomplete="off">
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
                            placeholder="Initials" autocomplete="off">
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

            /* Prefill the new rows' initials: learner name for student, first instructor for instructor */
            $newLeft.add($newRight).find('input[name="task_student_sign[]"]').val(defaultStudentInitials());
            $newLeft.add($newRight).find('input[name="task_instructor_sign[]"]').val(defaultInstructorInitials);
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
                var shouldCheck = selectedTypeIds.length > 0 && selectedTypeIds.some(function(id) {
                    return allowedFor.indexOf(id) !== -1;
                });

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
            toggleSectionDisable('taskTrainingSection', !isChecked);
            const addRowBtn = document.getElementById('addRowBtn');
            if (addRowBtn) {
                addRowBtn.disabled = !isChecked;
            }
            if (isChecked) {
                assertTaskStudentInitials($('#taskTrainingSection tr.task-row'));
            } else {
                clearNewTaskSectionErrors();
            }
        }

        $(document).on('change', 'input[data-triggers-new-task="1"]', function() {
            toggleSectionDisable('taskTrainingSection', !this.checked);
            const addRowBtn = document.getElementById('addRowBtn');
            if (addRowBtn) {
                addRowBtn.disabled = !this.checked;
            }
            if (this.checked) {
                assertTaskStudentInitials($('#taskTrainingSection tr.task-row'));
            } else {
                clearNewTaskSectionErrors();
            }
        });

        syncNewTaskSection();

        document.getElementById('training_not_completed')?.addEventListener('change', function() {
            toggleSectionDisable('subjectsSection', !this.checked);
        });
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

            return {
                isComplete,
                hasUserInput
            };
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


        function buildMshaCheckboxGroupRules() {
            let rules = {};

            if ($('input[name="msha_training_type_ids[]"]').length > 0) {
                rules['msha_training_type_ids[]'] = {
                    atLeastOneRequired: true
                };
            }

            [2, 3].forEach(function(group) {
                let name = 'msha_checkbox_fields_' + group + '[]';
                if ($('input[name="' + name + '"]').length > 0) {
                    rules[name] = {
                        atLeastOneRequired: true
                    };
                }
            });

            if ($('input[name="msha_checkbox_fields_4[]"]').length > 0) {
                rules['msha_checkbox_fields_4[]'] = {
                    atLeastOneRequired: {
                        depends: function() {
                            return $('#training_not_completed').is(':checked');
                        }
                    }
                };
            }

            return rules;
        }

        function buildMshaOtherTextRules() {
            let rules = {};
            let messages = {};

            $('#MSHAForm textarea[name^="other_text_"]').each(function() {
                let fieldName = $(this).attr('name');

                // msha_training_type is_other textarea: other_text_msha_type_{typeId}
                let mshaTypeMatch = fieldName.match(/^other_text_msha_type_(\d+)$/);
                if (mshaTypeMatch) {
                    let typeId = mshaTypeMatch[1];
                    rules[fieldName] = {
                        required: function() {
                            return $('input[name="msha_training_type_ids[]"][value="' + typeId + '"]').is(
                                ':checked');
                        }
                    };
                    messages[fieldName] = {
                        required: "Please specify other option"
                    };
                    return;
                }

                // legacy checkbox field textarea: other_text_{fieldGroup}_{fieldId}
                let match = fieldName.match(/^other_text_(\d+)_(\d+)$/);
                if (!match) {
                    return;
                }

                let fieldGroup = match[1];
                let fieldId = match[2];

                rules[fieldName] = {
                    required: (function(fg, fi) {
                        return function() {
                            if (fg === '4' && !$('#training_not_completed').is(':checked')) {
                                return false;
                            }
                            return $('input[name="msha_checkbox_fields_' + fg + '[]"][value="' +
                                fi + '"]').is(':checked');
                        };
                    })(fieldGroup, fieldId)
                };
                messages[fieldName] = {
                    required: "Please specify other option"
                };
            });

            return {
                rules: rules,
                messages: messages
            };
        }

        const mshaOtherValidation = buildMshaOtherTextRules();
        const mshaCheckboxGroupRules = buildMshaCheckboxGroupRules();

        //-----------------------------------------------------------
        // FORM SUBMISSION
        //-----------------------------------------------------------
        $('#MSHAForm').validate({
            ignore: [],
            rules: Object.assign({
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
                trainer_sign: {
                    signatureRequired: true
                },
                msha_learner_date: {
                    required: true
                },
                msha_learner_sign: {
                    signatureRequired: true
                },
                task_rows_validator: {
                    taskRowsComplete: {
                        depends: function() {
                            return isNewTaskSectionActive();
                        }
                    }
                }

            }, mshaCheckboxGroupRules, mshaOtherValidation.rules),
            errorPlacement: function(error, element) {
                if (element.attr('name') === 'msha_training_type_ids[]' || element.attr('name') ===
                    'msha_checkbox_fields_2[]' || element
                    .attr('name') === 'msha_checkbox_fields_3[]' || element.attr('name') ===
                    'msha_checkbox_fields_4[]') {
                    // error.appendTo('#training-error');
                    error.appendTo(element.parent().parent().parent());
                } else if (element.attr('name') === 'task_rows_validator') {
                    error.appendTo('#new-task-error');
                } else if (element.attr('name') && element.attr('name').indexOf('other_text_') === 0) {
                    error.addClass('msha-other-field-error');
                    error.insertAfter(element);
                } else {
                    error.insertAfter(element);
                }
            },
            invalidHandler: function(form, validator) {
                if (!validator.errorList.length) return;

                let $el = $(validator.errorList[0].element);

                // signature ? scroll to canvas wrapper
                if ($el.attr('data-sign')) $el = $('.signature-pad[data-sign="' + $el.attr('data-sign') + '"]');

                // checkbox/radio ? first element
                if ($el.is(':checkbox, :radio')) $el = $('[name="' + $el.attr('name') + '"]:first');

                // table row ? scroll to row
                if ($el.attr('name') === 'task_rows_validator') $el = $('#new-task-error');

                const $body = $('#Mshamodal .modal-body');
                $body.animate({
                    scrollTop: $el.offset().top - $body.offset().top + $body.scrollTop() - 80
                }, 400);
            },
            messages: Object.assign({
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


            }, mshaOtherValidation.messages)
        });


        $(document).on('input', 'input[name="mine_detail"]', function() {
            if (this.value.length > 250) {
                this.value = this.value.substring(0, 250);
            }
        });




        //-----------------------------------------------------------
        // FORM RESET
        //-----------------------------------------------------------
        function resetMshaForm() {
            $('#MSHAForm')[0].reset();
            $('#editing_msha_form_id').val('');
            $('#MSHAForm').find('label.error').remove();
            $('#new-task-error').html('');
            $("#leftTaskRows tr").not(":first").remove();
            $("#leftTaskRows tr").find('.clear-row').trigger('click');
            $("#RightTaskRows tr").not(":first").remove();
            $("#RightTaskRows tr").find('.clear-row').trigger('click');
            updateDynamicChecklistFields();
            syncNewTaskSection();
            toggleSectionDisable('subjectsSection', true);
            initSign('msha_learner');
            initSign('trainer');
            $('#existing_live_photo').val('');
            $('#previewImg').attr('src', '');

            if (learner_digital_sign_pad && !learner_digital_sign_pad.isEmpty()) {
                drawSign('msha_learner', learner_digital_sign_pad.toDataURL('image/png'));
                defaultStudentSign = learner_digital_sign_pad.toDataURL('image/png');
            }
            /* Task-row initials are plain text inputs now — only the main signature pads get defaults */
            if (defaultInstructorSign) {
                if (signPads['trainer'] && signPads['trainer'].isEmpty()) {
                    drawSign('trainer', defaultInstructorSign);
                }
            }

            // Sync learner_id onto Mshamodal so save_msha_form can read it
            $('#Mshamodal').attr('data-learner_id', $('#openMSHAModal').attr('data-learner_id'));

            // Populate learner select
            $('select[name="learner_id"]').empty();
            $('select[name="learner_id"]').append(new Option($('#openMSHAModal').attr('data-user_name'), $('#openMSHAModal')
                .attr('data-user_id'), true, true)).trigger('change');
            $('select[name="learner_id"]').val($('#openMSHAModal').attr('data-user_id')).trigger('change');
            $('#serial_number').val($('#openMSHAModal').attr('data-serial_number'));

            /* Prefill task-row initials for the fresh form */
            assertTaskStudentInitials();
            $('input[name="task_instructor_sign[]"]').val(defaultInstructorInitials);

            // Instructors list
            let instructors = {!! json_encode($training->instructors) !!};
            if (instructors.length != 0) {
                $('.instructor_list').html('<div class="location-cls">Instructors:</div>');
                let html = `<ul>`;
                instructors.forEach(instructor => {
                    html +=
                        `<li>${instructor.name} ${instructor.user_msha_id ? ' - <i class="ti ti-id"></i> ' + instructor.user_msha_id : ''}</li>`;
                });
                html += `</ul>`;
                $('.instructor_list').append(html);
            } else {
                $('.instructor_list').html('');
            }

            if (typeof syncMshaScheduleFields === 'function') {
                syncMshaScheduleFields();
            }
        }

        // Open MSHA form (fallback single-button mode)
        $('#openMSHAModal').on('click', function(e) {
            // Location permission popup disabled
            resetMshaForm();
        });

        /* =========================================================
           ONE MSHA FORM PER TEMPLATE MSHA TRAINING TYPE
        ========================================================= */
        const MSHA_EDIT_BTN_HTML = '<i class="ti ti-pencil"></i>';

        function escapeMshaHtml(text) {
            return String(text || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function pendingMshaTypeRowHtml(typeId, typeTitle) {
            return `
                <div class="up-session-content flex-grow-1">
                    <h3 class="up-session-title mb-0">${escapeMshaHtml(typeTitle)}</h3>
                    <span class="small text-muted msha-type-status">Click pencil icon to complete form</span>
                </div>
                <div class="download-trash-icon d-flex gap-1 flex-shrink-0">
                    <button type="button" class="up-download-btn open-msha-type-btn"
                        data-bs-toggle="modal" data-bs-target="#Mshamodal"
                        data-msha-type-id="${typeId}" data-msha-form-id="" title="Edit MSHA">
                        ${MSHA_EDIT_BTN_HTML}
                    </button>
                </div>
            `;
        }

        function completedMshaTypeRowHtml(typeId, typeTitle, cert) {
            const ext = (cert.file_path || 'pdf').split('.').pop().split('?')[0].toUpperCase();
            const title = cert.title || typeTitle;
            const downloadHtml = cert.file_path ? `
                <a href="${baseUrl}/storage/${cert.file_path}" target="_blank"
                    class="text-primary msha-type-download-link" title="Download">
                    <button type="button" class="up-download-btn download-file-bg">
                        <i class="ti ti-download"></i>
                    </button>
                </a>
            ` : '';

            return `
                <div class="up-file-icon-large text-uppercase ${ext.toLowerCase()}">${ext}<div class="up-file-size"></div></div>
                <div class="up-session-content flex-grow-1">
                    <h3 class="up-session-title mb-0">${escapeMshaHtml(title)}</h3>
                    <span class="small text-success msha-type-status">
                        <i class="ti ti-circle-check"></i> ${escapeMshaHtml(typeTitle)} — Completed
                    </span>
                </div>
                <div class="download-trash-icon d-flex gap-1 flex-shrink-0">
                    ${downloadHtml}
                    <button type="button" class="up-download-btn open-msha-type-btn"
                        data-bs-toggle="modal" data-bs-target="#Mshamodal"
                        data-msha-type-id="${typeId}" data-msha-form-id="${cert.msha_form_id}" title="Edit MSHA">
                        ${MSHA_EDIT_BTN_HTML}
                    </button>
                </div>
            `;
        }

        function resetMshaTypeRow($row) {
            const typeId = String($row.data('msha-type-id'));
            const typeTitle = $row.data('msha-type-title') || '';
            $row.removeClass('msha-type-completed').html(pendingMshaTypeRowHtml(typeId, typeTitle));
        }

        function resetMshaTypeButtons() {
            $('.msha-type-btn-row').each(function() {
                resetMshaTypeRow($(this));
            });
        }

        /* Each training type row is the single source of truth for saved MSHA forms */
        function syncMshaTypeButtons(certs) {
            $('.msha-type-btn-row').each(function() {
                const $row = $(this);
                const typeId = String($row.data('msha-type-id'));
                const typeTitle = $row.data('msha-type-title') || '';
                const cert = (certs || []).find(function(c) {
                    return (c.msha_training_type_ids || []).map(String).indexOf(typeId) !== -1;
                });

                if (cert) {
                    $row.addClass('msha-type-completed')
                        .html(completedMshaTypeRowHtml(typeId, typeTitle, cert));
                } else {
                    resetMshaTypeRow($row);
                }
            });
        }

        /* Check ONLY the given training type in section 2 and cascade everything
           that depends on it (other-textarea, checklist fields 2/3/4, new-task section) */
        function applyMshaTypeSelection(typeId) {
            $('input[name="msha_training_type_ids[]"]').each(function() {
                const shouldCheck = String($(this).val()) === String(typeId);
                if ($(this).prop('checked') !== shouldCheck) {
                    $(this).prop('checked', shouldCheck).trigger('change');
                }
            });
            updateDynamicChecklistFields();
            syncNewTaskSection();
        }

        $(document).on('click', '.open-msha-type-btn', function() {
            // Location permission popup disabled
            const typeId = $(this).attr('data-msha-type-id');
            const formId = $(this).attr('data-msha-form-id');

            resetMshaForm();
            if (formId) {
                /* Existing form for this type: load all its saved fields */
                getMSHATraining($('#openMSHAModal').attr('data-learner_id'), formId);
            } else {
                /* Fresh form locked to this single training type */
                applyMshaTypeSelection(typeId);
            }
        });

        // Edit existing MSHA cert (fallback list only — when no per-type rows)
        $(document).on('click', '.edit-msha-cert', function() {
            const mshaFormId = $(this).data('msha_form_id');
            resetMshaForm();
            getMSHATraining($('#openMSHAModal').attr('data-learner_id'), mshaFormId);
        });


        function getMSHATraining(learner_id, msha_form_id) {
            $('#Mshamodal').attr('data-learner_id', learner_id);

            $('.signature-input').val('');
            $('.task_student_sign').css("background-image", "").removeClass("signed");
            storedSignature = {
                trainer: null,
                msha_learner: null
            };

            const params = msha_form_id ? {
                msha_form_id: msha_form_id
            } : {
                learner_id: learner_id,
                training_id: '{{ $training->id }}'
            };

            $.get("{{ route('msha_form.show') }}", params, function(res) {
                if (res.status) {
                    $('#editing_msha_form_id').val(res.training.id);

                    const d = res.training;



                    // ---------- Basic fields ----------
                    // $('select[name="learner_id"]').val(d.user_id).trigger('change');
                    $('#serial_number').val(d.serial_number);
                    $('#mine_detail').val(d.mine_detail);
                    $('input[name="msha_learner_date"]').val(d.msha_learner_date);
                    $('input[name="training_requirements_completed_date"]').val(d
                        .training_requirements_completed_date);

                    $('input[name="msha_training_type_ids[]"]').prop('checked', false);
                    $('input[name="msha_checkbox_fields_1[]"]').prop('checked', false);
                    $('input[name="msha_checkbox_fields_2[]"]').prop('checked', false);
                    $('input[name="msha_checkbox_fields_3[]"]').prop('checked', false);
                    $('input[name="msha_checkbox_fields_4[]"]').prop('checked', false);

                    (d.selected_training_types || []).forEach(function({
                        msha_training_type_id,
                        other_text
                    }) {
                        $('input[name="msha_training_type_ids[]"][value="' + msha_training_type_id + '"]')
                            .prop('checked', true);
                        if (other_text) {
                            var $ta = $('#other_text_msha_type_' + msha_training_type_id);
                            $ta.prop('disabled', false).val(other_text);
                        }
                    });

                    updateDynamicChecklistFields();

                    d.checked_msha_checkbox_fields.forEach(function({
                        field,
                        checkbox_id,
                        other_text
                    }) {
                        $('input[name="msha_checkbox_fields_' + field + '[]"][value="' + checkbox_id + '"]')
                            .prop('checked', true);
                        if (other_text) {
                            $('textarea[name="other_text_' + field + '_' + checkbox_id + '"]')
                                .show().prop('disabled', false).val(other_text);
                        }

                    });
                    // // ---------- Training type ----------
                    // if (d.annual_refresher) $('#annualRefresher').prop('checked', true);
                    // if (d.experienced_miner) $('#experiencedMiner').prop('checked', true);
                    // if (d.hazard_training) $('#hazardTraining').prop('checked', true);
                    // if (d.new_task) {
                    //     $('#newTask').prop('checked', true);
                    //     toggleSectionDisable('taskTrainingSection', false);
                    // }
                    // if (d.new_miner) $('#newMiner').prop('checked', true);

                    // if (d.other_training) {
                    //     $('#otherTraining').prop('checked', true);
                    //     $('#otherTrainingSpecify')
                    //         .prop('disabled', false)
                    //         .val(d.other_training_text);
                    // }

                    // // ---------- Location ----------
                    // if (d.surface) $('#surface').prop('checked', true);
                    // if (d.construction) $('#construction').prop('checked', true);
                    // if (d.underground) $('#underground').prop('checked', true);
                    // if (d.shaft_slope) $('#shaftSlope').prop('checked', true);


                    // // ---------- Industry ----------
                    // if (d.industry_coal) $('#coal').prop('checked', true);
                    // if (d.industry_metal) $('#metal').prop('checked', true);
                    // if (d.industry_nonmetal) $('#nonmetal').prop('checked', true);

                    // ----------  DATE COMPLETED ----------

                    if (d.training_not_completed == 1) {
                        $('#training_not_completed').prop('checked', true);
                        toggleSectionDisable('subjectsSection', false);
                    } else {
                        $('input[name="training_requirements_completed_date"]')
                            .val(d.training_requirements_completed_date);
                    }


                    // ---------- Subjects ----------
                    // if (d.completed_subjects) {
                    //     d.completed_subjects.forEach(row => {

                    //         // Normal subjects
                    //         if (row.subject_id != 0) {
                    //             $('input[name="completed_subject_id[]"][value="' + row.subject_id + '"]')
                    //                 .prop('checked', true);
                    //         }

                    //         // "Other" subject
                    //         if (row.subject_id == 0) {
                    //             $('#other_completed_subject').prop('checked', true);
                    //             $('#otherSubjectInput')
                    //                 .prop('disabled', false)
                    //                 .val(row.other_text || '');
                    //         }
                    //     });
                    // }

                    // ---------- Task rows ----------
                    const $newTaskCb = $('input[data-triggers-new-task="1"]');
                    if ($newTaskCb.length && $newTaskCb.is(':checked') && d.new_tasks && d.new_tasks.length) {
                        toggleSectionDisable('taskTrainingSection', false);
                        if (document.getElementById('addRowBtn')) {
                            document.getElementById('addRowBtn').disabled = false;
                        }
                        let tasks = d.new_tasks;
                        let half = Math.ceil(tasks.length / 2);
                        let leftTasks = tasks.slice(0, half);
                        let rightTasks = tasks.slice(half);

                        for (let i = 0; i < half; i++) {
                            //  ADD ROW ONLY AFTER FIRST ITERATION
                            if (i > 0) {
                                $("#addRowBtn").trigger('click');
                            }
                            /* Initials are plain text now. Legacy rows saved signature image
                               paths / data URLs — show those as blank instead of raw paths. */
                            const initialsValue = function(v) {
                                if (!v) return '';
                                return (String(v).startsWith('data:image') || String(v).startsWith('msha/')) ?
                                    '' : v;
                            };

                            // LEFT task
                            let left = leftTasks[i];
                            if (left) {
                                let rowL = $("#leftTaskRows tr").last();

                                rowL.find('input[name="task_date[]"]').val(left.date);
                                rowL.find('select[name="task_title[]"]').val(left.task).select2();
                                rowL.find('input[name="task_student_sign[]"]').val(initialsValue(left
                                    .student_sign) || defaultStudentInitials());
                                rowL.find('input[name="task_instructor_sign[]"]').val(initialsValue(left
                                    .instructor_sign) || defaultInstructorInitials);
                            }

                            // RIGHT task (next one)
                            let right = rightTasks[i];
                            if (right) {

                                let rowR = $("#RightTaskRows tr").last();

                                rowR.find('input[name="task_date[]"]').val(right.date);
                                rowR.find('select[name="task_title[]"]').val(right.task).select2();
                                rowR.find('input[name="task_student_sign[]"]').val(initialsValue(right
                                    .student_sign) || defaultStudentInitials());
                                rowR.find('input[name="task_instructor_sign[]"]').val(initialsValue(right
                                    .instructor_sign) || defaultInstructorInitials);
                            }
                        }
                        // applyTaskRowValidation();
                    }


                    // ---------- Live Photo (field currently commented out in msha_form) ----------
                    if (d.live_photo && $('#fileInput').length) {
                        $('#previewImg')
                            .attr('src', '{{ asset('storage') }}/' + d.live_photo)
                            .show();
                        $('#existing_live_photo').val(d.live_photo ?? '');
                        $('#geo_location').text(d.geo_location);
                    }

                    // ---------- Signatures ----------

                    if (d.trainer_sign) {
                        var trainer_sign_url = `{{ asset('storage') }}/` + d.trainer_sign;
                        drawSign('trainer', trainer_sign_url);
                    }
                    if (d.msha_learner_sign) {
                        var msha_learner_sign_url = `{{ asset('storage') }}/` + d.msha_learner_sign;
                        drawSign('msha_learner', msha_learner_sign_url);
                    }

                    $('#Mshamodal').modal('show');
                }
            });
        }

        $('#exportExcel').on('click', function(e) {
            e.preventDefault();
            const exportUrl = '{{ route('class_schedule.export') }}';
            const scheduleId = '{{ $training->id }}';
            const nameFilter = $('#search').val();
            const statusFilters = $('input[name="filter_status[]"]:checked').map(function() {
                return $(this).val();
            }).get();
            const groupFilter = $('#filter_group').val();
            const signatureFilter = $('#filter_signature').val();

            const params = new URLSearchParams();

            params.append('schedule_id', scheduleId);
            if (nameFilter) {
                params.append('name', nameFilter);
            }

            if (statusFilters) {
                const statusArray = Array.isArray(statusFilters) ? statusFilters : [statusFilters];
                statusArray.forEach(status => {
                    params.append('filter_status[]', status);
                });
            }

            if (groupFilter > 0) {
                params.append('filter_group', groupFilter);
            }

            if (signatureFilter && signatureFilter !== 'all') {
                params.append('filter_signature', signatureFilter);
            }

            window.location.href = exportUrl + '?' + params.toString();
        });


        $(document).ready(function() {
            let maxSizes = {
                file: {{ config('custom.max_scorm_file_size') * 1024 * 1024 }},
                profile_photo: {{ config('custom.max_image_size') * 1024 * 1024 }},
                profile_type: @json(config('custom.image_types'))
            };

            $.validator.addMethod("strictEmail", function(value, element) {
                return this.optional(element) || /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(
                    value);
            }, "Please enter a valid Email");

            $.validator.addMethod("passwordStrength", function(value, element) {
                    if (value === "") {
                        return true;
                    }

                    if (value.length < 8 || value.length > 16 || !/[A-Z]/.test(value) || !/\d/.test(value) || !
                        /[^A-Za-z\d@]/.test(value) || /@/.test(value)) {
                        return false;
                    }

                    return true;
                },
                "Password must be 8-16 characters long, have at least one uppercase letter, one number, one special character, and must not contain '@'."
            );

            $.validator.addMethod("filesize", function(value, el, max) {
                return !el.files.length || el.files[0].size <= max;
            }, function(params, el) {

                let fieldLabel = toCamelCase(el.name);
                return "Upload  " + fieldLabel.trim() + " with a maximum size of " + Math.round(
                    params / (1024 * 1024)) + " MB.";
            });

            $.validator.addMethod("fileType", function(value, el, types) {
                if (!el.files.length) return true; // No file selected
                let ext = el.files[0].name.split('.').pop().toLowerCase();
                return types.includes(ext);
            }, function(types, el) {
                let fieldLabel = toCamelCase(el.name);
                return "Please upload " + fieldLabel.trim() + " in " + types.join(", ")
                    .toUpperCase() + " format only.";
            });

            //validate model popup form via js
            let validator = $("#learneraddForm").validate({
                ignore: "#inline_company_name, #company_select",
                rules: {
                    payroll_id: {
                        required: function() {
                            return $("#learneraddForm input[name=learner_type]:checked").val() >
                                0; // Required only if learner_id is empty
                        },
                        minlength: 6,
                        remote: {
                            url: "{{ route('check-payroll_id') }}", // Update this with your route to check email existence
                            type: "POST",
                            data: {
                                payroll_id: function() {
                                    return $("#learneraddForm input[name=payroll_id]").val();
                                },
                                learner_id: function() {
                                    return $("#learneraddForm input[name=learner_id]")
                                        .val(); // Pass learner ID
                                },
                                _token: "{{ csrf_token() }}" // Include CSRF token for security
                            }
                        },
                        maxlength: 255
                    },
                    first_name: {
                        required: true,
                        maxlength: 255
                    },
                    last_name: {
                        required: true,
                        maxlength: 255
                    },
                    email: {
                        required: function() {
                            return $("#learneraddForm input[name=learner_type]:checked").val() !=
                                2; // Required only if learner_id is empty
                        },
                        strictEmail: true,
                        remote: {
                            url: "{{ route('check-email') }}", // Update this with your route to check email existence
                            type: "POST",
                            data: {
                                email: function() {
                                    return $("#learneraddForm input[name=email]").val();
                                },
                                learner_id: function() {
                                    return $("#learneraddForm input[name=learner_id]")
                                        .val(); // Pass learner ID
                                },
                                _token: "{{ csrf_token() }}" // Include CSRF token for security
                            }
                        },
                        maxlength: 255
                    },
                    phone: {
                        maxlength: 255,
                        maxlength: 10,
                        minlength: 10
                    },
                    'group_id[]': {
                        required: {{ Auth::user()->hasRole('manager') ? 'true' : 'false' }},
                    },
                    password: {
                        required: function() {
                            return $("#learneraddForm input[name=learner_id]").val() ===
                                ""; // Required only if learner_id is empty
                        },
                        passwordStrength: true,
                    },
                    password_confirmation: {
                        equalTo: "#learneraddForm input[name=password]"
                    },
                    profile_photo: {
                        fileType: maxSizes.profile_type,
                        filesize: maxSizes.profile_photo
                    }
                },
                messages: {
                    payroll_id: {
                        required: "The Payroll ID field is required",
                        remote: "Payroll ID is already taken",
                        minlength: "The minimum allowed length is 6 digits",
                    },
                    first_name: {
                        required: "The First Name field is required",
                        maxlength: "Maximum length is 255 characters"
                    },
                    last_name: {
                        required: "The Last Name field is required",
                        maxlength: "Maximum length is 255 characters"
                    },
                    email: {
                        required: "The Email field is required",
                        strictEmail: "Please enter a valid Email",
                        remote: "Email is already taken",
                        maxlength: "Maximum length is 255 characters"
                    },
                    phone: {
                        minlength: "The minimum allowed length is 10 digits",
                        maxlength: "The maximum allowed length is 10 digits"
                    },
                    'group_id[]': {
                        required: "Please select a Group"
                    },
                    password: {
                        required: "The Password field is required",
                    },
                    password_confirmation: {
                        equalTo: "Passwords do not match"
                    },
                },
                errorPlacement: function(error, element) {
                    if (element.is("select")) {
                        error.insertAfter(element.closest("div.mb-3"));
                    } else {
                        error.insertAfter(element); // Show error message after input field
                    }
                },
                highlight: function(element) {
                    var $element = $(element);
                    if ($element.is("select")) {
                        // $element.closest('.select2').addClass('is-invalid');
                        $element.closest("div.mb-3").addClass('is-invalid');
                    } else {
                        $(element).addClass("is-invalid"); // Add red border
                    }
                },
                unhighlight: function(element) {
                    var $element = $(element);
                    if ($element.is("select")) {
                        $element.closest("div.mb-3").removeClass('is-invalid');
                    } else {
                        $(element).removeClass("is-invalid"); // Remove red border when valid
                    }
                },
                //  FIX: Prevent normal submission and call AJAX instead
                submitHandler: function(form, event) {
                    event.preventDefault(); // Prevent normal submission
                    let reloadPage = $("#learneraddForm").data('reload-page');
                    let user_id = $("#learneraddForm").attr("data-id");
                    $('.error-text').text('');
                    let action = $("#learneraddForm").attr("data-action");
                    let url = action === "edit" ?
                        "{{ route('learners.update', ':id') }}".replace(':id', user_id) :
                        "{{ route('training.learner_add_enroll') }}";
                    let method = action === "edit" ? "PUT" : "POST";
                    let trainingId = $('#schedule_id').val();

                    // Create FormData object
                    let formData = new FormData(form);
                    formData.append("_method", method);

                    // Append the selected image
                    let profilePhoto = $("#PFUploadPhoto")[0].files[0];
                    if (profilePhoto) {
                        formData.append("profile_photo", profilePhoto);
                    }

                    $('#submitBtnlearner').text('Loading...').prop('disabled', true);
                    $('#submitBtnlearner').append(
                        '<span class="spinner-border spinner-border-sm ms-2" role="status" aria-hidden="true"></span>'
                    );

                    $.ajax({
                        url: url,
                        method: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        beforeSend: function() {
                            // $('button[type="submit"]').prop('disabled', true);
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#learnerModal').modal('hide');
                                // users_table.ajax.reload();
                                show_success(response.message);
                                $('#submitBtnlearner').text('Save').prop('disabled', false);
                                $('#submitBtnlearner').find('.spinner-border').remove();

                                if (reloadPage) {
                                    $('#loadMoreTraining').data('reload-page', reloadPage)
                                        .data('reload', true).trigger('click');
                                } else {
                                    loadData(currentPageUrl);
                                }


                                //  $('#loadMoreTraining')
                                //      .data('page', 1) // any page
                                //      .data('reload', true)
                                //      .trigger('click');
                                // window.location.reload();
                                // Increment the pending count
                                //  let pendingElem = $(`.pen-count-${trainingId}`);
                                //  let currentCount = parseInt(pendingElem.text()) || 0;
                                //  let newCount = currentCount + 1;
                                //  pendingElem.empty().text(newCount);
                            }
                        },
                        error: function(response) {
                            // $('button[type="submit"]').prop('disabled', false);
                            if (response.status == 422) {
                                // display_errors(response.responseJSON.errors);
                            } else {
                                show_error(response.message);

                                $('#submitBtnlearner').text('Save').prop('disabled', false);
                                $('#submitBtnlearner').find('.spinner-border').remove();
                            }
                        }
                    });
                }
            });

            // On change of category
            $('#category_id').on('change', function() {
                $(this).valid();
            });

            $("#PFUploadPhoto").change(function() {
                if ($("#learneraddForm").validate().element(this)) showPreview(this);
                else resetPreview();
            });

            function showPreview(input) {
                let reader = new FileReader();
                reader.onload = e => $("#uploadzip-conv-browser img").attr("src", e.target.result).show();
                reader.readAsDataURL(input.files[0]);
                $(".closephoto").show();
            }

            function resetPreview() {
                $("#uploadzip-conv-browser img").attr("src", "").hide();
                // $("#cover_image").val("");
                $(".closephoto").hide();
            }

            $(document).on('click', '.openModal', function() {
                $('#learneraddForm')[0].reset();

                $('.error-text').text('');
                $('#learner_id').val('');
                $('#learnerModalLabel').text('Add Learner');
                $('#learneraddForm').attr('data-action', 'create');
                $('#learneraddForm').attr('data-reload-page', $(this).closest('.training-item').attr(
                    'data-page'));
                $('#submitBtnlearner').text('Create');
                validator.resetForm(); // Reset validation messages
                $('.closephoto').show();
                $('#PFUploadPhoto').val('');
                $('#uploadzip-conv-browser img').attr('src', "");
                $('#learneraddForm').find(".is-invalid").removeClass("is-invalid");
                $('input[name="learner_type"]:checked').trigger('change');
                $("#new-company-inline").hide();
                $("#showAddCompanyInput").show();
                $(".deactive_date").hide().html('');
                let training_id = $(this).data('training-id');
                let template_id = $(this).data('template-id');
                let is_draft = $(this).data('is-draft');
                let title = $(this).data('title');
                $('input[name="schedule_id"]').val(training_id);
                $('input[name="template_id"]').val(template_id);
                $('input[name="is_draft"]').val(is_draft);
                $('input[name="training_title"]').val(title);

                $('#learnerModal').modal('show');
            });

        });

        // display error of array in modal popup form
        function display_errors(errors) {
            $("#learneraddForm .error-text").text('');
            $.each(errors, function(key, value) {
                $('.' + key + '_error').text(value[0]);
            });
        }

        $('#clearRadio').on('click', function() {
            $('input[name="scheduling_role"]').prop('checked', false);
        });

        $(document).ready(function() {
            $('#contractorFields').hide();
            $('#hourlyEmployeeFields').hide();
            $('input[name="learner_type"]').change(function() {

                if ($(this).val() == 1) {
                    $('#employeeFields').show();
                    $('#contractorFields').hide();
                    $('#hourlyEmployeeFields').hide();
                    $('#emailField').show();

                } else if ($(this).val() == 2) {
                    $('#hourlyEmployeeFields').show();
                    $('#employeeFields').hide();
                    $('#contractorFields').hide();
                    $('#emailField').hide().val('');
                    $('input[name="scheduling_role"]').prop('checked', false);

                } else {
                    $('#contractorFields').show();
                    $('#employeeFields').hide();
                    $('#hourlyEmployeeFields').hide();
                    $('#emailField').show();
                    $('input[name="scheduling_role"]').prop('checked', false);
                }
            });

            $(".bor-photobg").click(function() {
                if ($("#uploadzip-conv-browser img").length === 0) {
                    $("#UploadFileZip").click(); // Trigger file input if no image is present
                } else {
                    $(".photoposi").fadeIn(500); // Show div if image exists
                }
            });

            $(".closephoto a").click(function() {
                let learner_id = $('input[name="learner_id"]').val();
                if (learner_id == "") {
                    $(".photoposi").fadeOut(500, function() {
                        $('#uploadzip-conv-browser img').attr('src', "");
                        $("#UploadFileZip").click();
                        $(".photoposi").fadeIn(500);
                    });
                } else {

                }
            });

            $("#UploadFileZip").change(function(event) {
                var file = event.target.files[0];
                if (file) {
                    var fileName = URL.createObjectURL(file);
                    var preview = $("#uploadzip-conv-browser");
                    preview.html(
                        `<img src="${fileName}" style="max-width:100%; max-height:200px; object-fit: cover;" />`
                    );
                    $(".photoposi").fadeIn(500);
                }
            });

        });

        /*=============================== Invite learners script    ===============================*/

        /* ========================= GLOBAL STATE ========================= */

        window.selected_learner = [];
        window.selected_group = [];

        window.preselected_learners = [];
        window.preselected_groups = [];

        /* ========================= HTML BUILDER ========================= */

        function getHtml(id, name, email, img, learner_type, learner_count, isPreRequired) {

            let cardHtml = `<div class="card"
                        data-id="${id}"
                        data-name="${name}"
                        data-email="${email ?? ''}"
                        data-img="${img ?? ''}"
                        data-learners-count="${learner_count || 0}">`;

            if (img) {
                cardHtml += `<div class="card-img"><img src="${img}" class="img-fluid"></div>`;
            }

            cardHtml += `<div class="card-body p-0">
                        <h5 class="card-title">${name}</h5>
                        <p class="card-email">
                            ${email ? email : (learner_count ? 'Learners: ' + learner_count : '')}
                        </p>`;

            if (learner_type) {
                cardHtml += `<div class="learner-type">
                            <span class="badge ${learner_type}">${learner_type}</span>
                        </div>`;
            }

            cardHtml += `
                        <div class="checkboxcls">
                            <input type="checkbox" class="required-check" id="mandatory_${id}" ${isPreRequired ? 'checked' : ''}>
                            <label for="mandatory_${id}">Mandatory Attendance</label>
                        </div>
                    </div>

                    <div class="check-box">
                        <input type="checkbox" class="form-check-input remove-from-right border-0" checked>
                    </div>
                    </div>`;

            return cardHtml;
        }

        /* ========================= INIT ========================= */

        function initDualList(type) {

            const leftList = `#${type}_left_list`;
            const rightList = `#${type}_right_list`;

            // ADD SINGLE
            $(document).on("click", `${leftList} .add-to-right`, function() {

                let el = $(this);
                let id = el.data("id");

                if ($(`${rightList} .card[data-id='${id}']`).length) return;

                let cardHtml = getHtml(
                    id,
                    el.data("name"),
                    el.data("email"),
                    el.data("img"),
                    el.data("learner-type") ?? null,
                    el.data("learners-count"),
                    el.closest('.card').find('.pre-required-check').is(':checked')
                );

                el.closest(".card").hide();
                $(`${rightList} .card-cls`).append(cardHtml);

                updateSelected(type);
            });

            // REMOVE SINGLE
            $(document).on("click", `${rightList} .remove-from-right`, function() {

                let card = $(this).closest(".card");
                let id = card.data("id");

                $(`${leftList} .card[data-id='${id}']`).show();
                card.remove();

                updateSelected(type);
            });

            // REQUIRED CHANGE
            $(document).on("change", `${rightList} .required-check`, function() {
                updateSelected(type);
            });

            // ADD ALL
            $(document).on("click", `#${type}_addAllBtn`, function() {

                let html = '';

                $(`${leftList} .card:visible`).each(function() {

                    let el = $(this).find('.add-to-right');
                    let id = el.data("id");

                    if ($(`${rightList} .card[data-id='${id}']`).length) return;

                    html += getHtml(
                        id,
                        el.data("name"),
                        el.data("email"),
                        el.data("img"),
                        el.data("learner-type") ?? null,
                        el.data("learners-count"),
                        el.closest('.card').find('.pre-required-check').is(':checked')
                    );

                    $(this).hide();
                });

                $(`${rightList} .card-cls`).append(html);
                updateSelected(type);
            });

            // REMOVE ALL
            $(document).on("click", `#${type}_removeAllBtn`, function() {

                $(`${rightList} .card-cls`).empty();
                $(`${leftList} .card`).show();

                updateSelected(type);
            });
        }

        /* ========================= PRESELECT ========================= */

        function renderPreselected(type) {

            let data = window[`preselected_${type}s`] || [];
            let rightList = `#${type}_right_list`;
            let leftList = `#${type}_left_list`;

            let html = '';

            data.forEach(item => {

                let id = item.id;
                console.log(item);
                // skip duplicate
                if ($(`${rightList} .card[data-id='${id}']`).length) return;

                html += getHtml(
                    id,
                    item.name,
                    item.email ?? null,
                    item.profile_image ?? null,
                    item.learner_type_text?.toLowerCase() ?? null,
                    item.learner_count ?? 0,
                    item.is_pre_required ?? false
                );

                // hide from left
                $(`${leftList} .card[data-id='${id}']`).hide();
            });

            $(`${rightList} .card-cls`).append(html);
        }

        /* ========================= UPDATE STATE ========================= */

        function updateSelected(type) {

            window[`selected_${type}`] = [];

            $(`#${type}_right_list .card`).each(function() {

                let obj = {
                    id: $(this).data('id'),
                    name: $(this).data('name'),
                    email: $(this).data('email'),
                    img: $(this).data('img'),
                    learner_type: $(this).data('learner-type') ?? null,
                    isRequired: $(this).find('.required-check').is(':checked')
                };

                if (type === 'group') {
                    obj.learner_count = $(this).data('learners-count') || 0;
                }

                window[`selected_${type}`].push(obj);
            });

            // COUNT
            let totalLearners = window.selected_learner.length;
            let groupCount = window.selected_group.reduce((sum, g) => sum + (parseInt(g.learner_count) || 0), 0);

            $('#learners_count').text(totalLearners + groupCount);
            $('#selected_learners').val(
                (window.selected_learner || [])
                .map(l => `${l.id}:${l.isRequired ? 1 : 0}`)
                .join(',')
            );
            $('#selected_groups').val(
                (window.selected_group || [])
                .map(g => `${g.id}:${g.isRequired ? 1 : 0}`)
                .join(',')
            );


        }

        /* ========================= FETCH LEARNERS ========================= */

        let learnerPage = 1;
        let learnerSearch = '';
        let loading = false;
        let hasMore = true;

        function fetchLearners(init = false) {

            if (loading || !hasMore) return;

            loading = true;
            $('#learner_left_loader').show();
            $('#loadMoreLearners').show();
            $.ajax({
                url: "{{ route('schedule.learners.get') }}",
                type: 'GET',
                data: {
                    search: learnerSearch,
                    page: learnerPage
                },
                success: function(res) {

                    $('#loadMoreLearners').before(res.html);

                    hasMore = res.next_page;
                    learnerPage++;

                    if (!hasMore) $('#loadMoreLearners').hide();

                    // hide already selected
                    let ids = (window.selected_learner || []).map(l => l.id);

                    ids.forEach(id => {
                        $(`#learner_left_list .card[data-id='${id}']`).hide();
                    });
                },
                complete: function() {
                    loading = false;
                    $('#learner_left_loader').hide();

                    if (init) {
                        initDualList('learner');
                        initDualList('group');
                    }
                }
            });
        }

        /* ========================= INVITE CLICK ========================= */

        $(document).on('click', '.view-recurring-btn', function() {
            var id = $(this).data('id');
            var defaultIcon = '{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}';
            $('#recurringModalContent').hide();
            $('#recurringModalLoader').show();
            $('#recurringModalTitle').text('Recurring Details');
            $('#recurringModalSubtitle').text('View the current meeting and other meetings in this series.');
            $('#recurringModalIcon').attr('src', defaultIcon);
            $('#r-current-meeting').empty();
            $('#r-occurrences-cards').empty();
            $('#recurringDetailsModal').modal('show');

            $.ajax({
                url: '{{ route('class_schedule.recurring_details', ':id') }}'.replace(':id', id),
                type: 'GET',
                success: function(res) {
                    $('#recurringModalLoader').hide();
                    if (!res.success) {
                        show_error(res.message || 'Error loading details.');
                        return;
                    }
                    $('#recurringModalTitle').text(res.title || 'Recurring Details');
                    $('#recurringModalSubtitle').text(res.subtitle ||
                        'View the current meeting and other meetings in this series.');
                    if (res.icon_url) {
                        $('#recurringModalIcon').attr('src', res.icon_url);
                    }
                    $('#r-current-meeting').html(res.current_html || '');
                    $('#r-occurrences-cards').html(res.html || '');
                    $('#recurringModalContent').show();
                },
                error: function() {
                    $('#recurringModalLoader').hide();
                    show_error('Failed to load recurring schedule details.');
                }
            });
        });

        /* Delete / Cancel inside the recurring details modal (adapted from the schedule list page:
           redirect away if the currently viewed schedule is removed, otherwise reload) */
        function afterRecurringAction(id, message) {
            show_success(message);
            if (String(id) === '{{ $training->id }}') {
                window.location.href = '{{ route('class_schedule.index') }}';
            } else {
                location.reload();
            }
        }

        $(document).on('click', '.deleteTraining', function() {
            let id = $(this).data('id');
            $.ajax({
                url: "{{ route('training.isdeletable', ':id') }}".replace(':id', id),
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    let title, content, btnName, new_url = null,
                        method = null;

                    if (response.is_deletable === true) {
                        title = 'Are you sure?';
                        content = response.message;
                        btnName = 'Delete';
                        method = 'DELETE';
                        new_url = '{{ route('class_schedule.destroy', ':id') }}'.replace(':id', id);
                    } else {
                        title = 'Alert!';
                        content = response.message;
                        btnName = 'Cancel Training';
                        method = 'POST';
                        new_url = "{{ route('training.cancel', ['id' => ':id']) }}".replace(':id',
                            id);
                    }

                    Swal.fire({
                        title: title,
                        html: content,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: btnName,
                        customClass: {
                            popup: 'my-custom-popup cust-pop-mess delete-popup-note',
                            title: 'my-custom-title',
                            confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                            cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                            icon: 'my-custom-icon swal2-warning'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: new_url,
                                type: 'POST',
                                data: {
                                    _method: method,
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    afterRecurringAction(id, response.message);
                                }
                            });
                        }
                    });
                },
                error: function() {
                    show_error("Something went wrong.");
                }
            });
        });

        $(document).on('click', '.cancelTraining', function() {
            let id = $(this).data('id');
            let $clickedBtn = $(this);
            let isRecurring = String($clickedBtn.data('recurring') || '') === '1';

            if (isRecurring) {
                openSeriesActionPopup(id, 'cancel', $clickedBtn);
                return;
            }

            Swal.fire({
                title: 'Are you sure want to cancel this schedule?',
                html: 'All learners and instructors will be notified via email about the cancellation.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Cancel Training',
                customClass: {
                    popup: 'my-custom-popup cust-pop-mess delete-popup-note',
                    title: 'my-custom-title',
                    confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                    cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                    icon: 'my-custom-icon swal2-warning'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('training.cancel', ['id' => ':id']) }}".replace(':id', id),
                        type: 'POST',
                        data: {
                            _method: 'POST',
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            afterRecurringAction(id, response.message);
                        }
                    });
                }
            });
        });

        $(document).on('click', '#cancelTrainingBtn[data-recurring="1"]', function(e) {
            e.preventDefault();
            let id = $(this).data('id');
            openSeriesActionPopup(id, 'cancel', $(this));
        });

        function openSeriesActionPopup(id, action, $clickedBtn) {
            let previewUrl = "{{ route('training.series_action_preview', ':id') }}".replace(':id', id) +
                '?action=' + encodeURIComponent(action);
            let confirmUrl = action === 'delete' ?
                "{{ route('training.delete_series', ':id') }}".replace(':id', id) :
                "{{ route('training.cancel_series', ':id') }}".replace(':id', id);
            let title = action === 'delete' ? 'Delete Recurring Schedule?' : 'Cancel Recurring Schedule?';
            let confirmText = action === 'delete' ? 'Delete' : 'Cancel Training';

            $.ajax({
                url: previewUrl,
                type: 'GET',
                success: function(response) {
                    if (!response.success) {
                        show_error(response.message || 'Unable to load series details.');
                        return;
                    }

                    let hasTargets = Number(response.target_count || 0) > 0;

                    Swal.fire({
                        title: title,
                        html: response.html,
                        icon: 'warning',
                        showConfirmButton: hasTargets,
                        showCancelButton: true,
                        confirmButtonText: confirmText,
                        cancelButtonText: hasTargets ? 'Cancel' : 'Close',
                        width: '70%',
                        customClass: {
                            popup: 'my-custom-popup cust-pop-mess delete-popup-note series-action-swal cancel-series-swal',
                            title: 'my-custom-title',
                            actions: 'series-action-swal-actions',
                            confirmButton: 'btn table-sm-btn redbg series-action-confirm-btn',
                            cancelButton: 'btn table-sm-btn blackbg series-action-cancel-btn',
                            icon: 'my-custom-icon swal2-warning',
                            htmlContainer: 'series-action-swal-body'
                        }
                    }).then((result) => {
                        if (!result.isConfirmed || !hasTargets) {
                            return;
                        }

                        $.ajax({
                            url: confirmUrl,
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(res) {
                                $('#recurringDetailsModal').modal('hide');
                                afterRecurringAction(id, res.message);
                            },
                            error: function() {
                                show_error('Something went wrong.');
                            }
                        });
                    });
                },
                error: function() {
                    show_error('Failed to load recurring schedule details.');
                }
            });
        }

        $(document).on('click', '#waitingListLearnersBtn', function() {
            let trainingId = $(this).data('training-id');
            $('#waitingListContent').empty();
            $('#waitingListLoader').show();
            $('#waitingListModal').modal('show');

            $.ajax({
                url: "{{ route('training.get_waiting_list', ':id') }}".replace(':id', trainingId),
                type: 'GET',
                success: function(res) {
                    $('#waitingListContent').html(res.html);

                    var canManage = {{ $canManageSchedule ? 'true' : 'false' }};
                    var sortableEl = document.getElementById('waitingListSortable');
                    if (sortableEl && canManage) {
                        Sortable.create(sortableEl, {
                            animation: 150,
                            handle: '.wl-drag-handle',
                            filter: '[data-status="{{ \App\Models\TrainingScheduleWaitingList::STATUS_PROMOTED }}"]',
                            onEnd: function() {
                                // Only include STATUS_WAITING rows in the order sent to the server
                                var order = [];
                                $('#waitingListSortable li[data-id][data-status="{{ \App\Models\TrainingScheduleWaitingList::STATUS_WAITING }}"]')
                                    .each(function() {
                                        order.push($(this).data('id'));
                                    });

                                // Update priority labels only for STATUS_WAITING rows
                                var waitingPos = 0;
                                $('#waitingListSortable li[data-id]').each(function() {
                                    if ($(this).data('status') ==
                                        {{ \App\Models\TrainingScheduleWaitingList::STATUS_WAITING }}
                                    ) {
                                        waitingPos++;
                                        $(this).find('.wl-priority-label').text(
                                            'Position ' + waitingPos);
                                    }
                                });

                                $.ajax({
                                    url: "{{ route('training.waiting_list.reorder', ':id') }}"
                                        .replace(':id', trainingId),
                                    type: 'POST',
                                    data: {
                                        _token: '{{ csrf_token() }}',
                                        order: order
                                    },
                                    error: function() {
                                        show_error(
                                            'Failed to save the new priority order. Please try again.'
                                        );
                                    }
                                });
                            }
                        });
                    }
                },
                error: function() {
                    $('#waitingListContent').html(
                        '<div class="text-center py-4"><p class="text-danger mb-0">Unable to load Waitlist learners. Please try again.</p></div>'
                    );
                },
                complete: function() {
                    $('#waitingListLoader').hide();
                }
            });
        });

        $(document).on('click', '.invite-btn', function() {

            let trainingId = $(this).data('training-id');
            $('#training_id').val(trainingId);
            let capacity = $(this).data('capacity');
            $('#capacity').text(capacity); // set capacity
            // reset everything
            window.selected_learner = [];
            window.selected_group = [];
            window.preselected_learners = [];
            window.preselected_groups = [];

            $('#learner_right_list .card-cls').empty();
            $('#group_right_list .card-cls').empty();

            $('#learner_left_list .card').show();
            $('#group_left_list .card').show();

            $.ajax({
                url: "{{ route('training.get_participants', ':id') }}".replace(':id', trainingId),
                type: 'GET',
                success: function(res) {

                    window.preselected_learners = res.learners;
                    window.preselected_groups = res.groups;

                    renderPreselected('learner');
                    renderPreselected('group');

                    updateSelected('learner');
                    updateSelected('group');




                    $('#inviteModal').modal('show');
                }
            });
        });

        /* ========================= SEARCH ========================= */

        $('#learner_left_search').on('keyup', function() {

            clearTimeout(window.searchTimer);

            learnerSearch = $(this).val();
            learnerPage = 1;
            hasMore = true;

            window.searchTimer = setTimeout(() => {

                $('#learner_left_list .card').remove();
                fetchLearners();

            }, 400);
        });


        function initReorderSearch(inputSelector, listSelector) {

            let timer;

            $(document).on('keyup', inputSelector, function() {

                clearTimeout(timer);

                let keyword = $(this).val().toLowerCase().trim();

                timer = setTimeout(() => {

                    let container = $(listSelector);

                    let cards = container.find('.card');

                    cards.sort(function(a, b) {

                        let aEl = $(a);
                        let bEl = $(b);

                        let nameA = (aEl.data('name') || aEl.find('.card-title').text())
                            .toLowerCase();
                        let emailA = (aEl.data('email') || aEl.find('.card-email').text())
                            .toLowerCase();

                        let nameB = (bEl.data('name') || bEl.find('.card-title').text())
                            .toLowerCase();
                        let emailB = (bEl.data('email') || bEl.find('.card-email').text())
                            .toLowerCase();

                        let matchA = keyword && (nameA.includes(keyword) || emailA.includes(
                            keyword));
                        let matchB = keyword && (nameB.includes(keyword) || emailB.includes(
                            keyword));

                        // matching first
                        if (matchA && !matchB) return -1;
                        if (!matchA && matchB) return 1;

                        // fallback alphabetical
                        return nameA.localeCompare(nameB);
                    });

                    container.append(cards);

                    // scroll to top
                    container.animate({
                        scrollTop: 0
                    }, 200);

                }, 250);
            });
        }

        // 1. RIGHT SIDE LEARNER LIST
        initReorderSearch('#learner_right_search', '#learner_right_list .card-cls');

        // 2. LEFT SIDE GROUP LIST
        initReorderSearch('#group_left_search', '#group_left_list .card-cls');

        // 3. RIGHT SIDE GROUP LIST
        initReorderSearch('#group_right_search', '#group_right_list .card-cls');
        /* ========================= LOAD MORE ========================= */

        $(document).on('click', '#loadMoreLearners', function() {
            fetchLearners();
        });

        function checkCapacity() {
            const maxCapacity = parseInt($('#capacity').text() || 0);
            const selectedLearners = window.selected_learner || [];
            const selectedGroups = window.selected_group || [];
            console.log(selectedLearners);
            const learnerCount = selectedLearners.length;
            const groupLearnerCount = selectedGroups.reduce((sum, g) => sum + (parseInt(g.learner_count) || 0), 0);
            const total = learnerCount + groupLearnerCount;

            console.log(`Learners: ${learnerCount}, From groups: ${groupLearnerCount}, Total: ${total}`);
            return total <= maxCapacity;
        }

        $(document).on('click', '#saveInvitation', function() {

            let trainingId = $('#training_id').val();

            // optional capacity check
            if (!checkCapacity()) {
                $('.capacity-msg').show();
                return;
            }

            let learners = $('#selected_learners').val() || [];
            let groups = $('#selected_groups').val() || [];

            $.ajax({
                url: `{{ route('training.store_participants', ':id') }}`.replace(':id', trainingId),
                type: 'POST',
                data: {
                    learners: learners,
                    groups: groups,
                    _token: '{{ csrf_token() }}'
                },
                beforeSend: function() {
                    $('#saveInviteBtn').prop('disabled', true).text('Saving...');
                },
                success: function(res) {

                    if (res.status) {

                        // optional: update hidden inputs if needed
                        $('#selected_learners').val(
                            Array.isArray(learners) ? JSON.stringify(learners) : learners
                        );

                        $('#selected_groups').val(
                            Array.isArray(groups) ? JSON.stringify(groups) : groups
                        );

                        //  $('#inviteModal').modal('hide');

                        // optional toast
                        show_success(res.message || 'Saved successfully');
                        loadData(currentPageUrl);
                    }
                },
                error: function(xhr) {

                    let msg = xhr.responseJSON?.message || 'Something went wrong';
                    show_error(msg);
                },
                complete: function() {
                    $('#saveInviteBtn').prop('disabled', false).text('Save');
                }
            });
        });

        function updateInstructors() {
            let trainingId = {{ $training->id }};
            let instructors = $('#instructors').val() || [];

            $.ajax({
                url: `{{ route('training.update_instructors', ':id') }}`.replace(':id', trainingId),
                type: 'POST',
                data: {
                    instructors: instructors,
                    _token: '{{ csrf_token() }}'
                },
                beforeSend: function() {
                    $('#updateInstructors').prop('disabled', true).text('Updating...');
                },
                success: function(res) {

                    if (res.status) {
                        $('#instructorsModal').modal('hide');
                        show_success(res.message || 'Instructors updated successfully');
                        location.reload();
                    }
                },
                error: function(xhr) {

                    let msg = xhr.responseJSON?.message || 'Something went wrong';
                    show_error(msg);
                },
                complete: function() {
                    $('#updateInstructors').prop('disabled', false).text('Update');
                }
            });
        }
    </script>
    <!--  -->
@endsection
