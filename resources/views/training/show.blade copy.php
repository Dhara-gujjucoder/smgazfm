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
    </style>
@endsection
@section('title')
    {{ $page_title }}
@endsection

@section('content')
    <div class="session-details">

        <div class="learner-user-profile status-boxbg">
            <div class="profile_info">
                <div class="pro-box-flex">
                    <div class="pro-img">
                        <img src="{{ asset(Config::get('custom.no_data_image')) }}">
                    </div>
                </div>

                <div class="session-data">
                    <ul class="session-list">
                        <li><span>Date & Time:</span>{{ \Carbon\Carbon::parse($training->scheduled_on)->format('F d, Y') }}
                            - {{ \Carbon\Carbon::parse($training->scheduled_from)->format('H:i') }} -
                            {{ \Carbon\Carbon::parse($training->scheduled_to)->format('H:i') }}</li>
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
                        <li><span>Expiry Date:</span>{{ \Carbon\Carbon::parse($training->expiry_date)->format('F d, Y') }}
                        </li>
                        <li>
                            <span>Duration:</span>
                            @if ($totalMinutes === 0)
                                0 minutes
                            @else
                                {{ $diffInHours > 0 ? $diffInHours . ' hour' . ($diffInHours > 1 ? 's' : '') : '' }}
                                {{ $diffInMinutes > 0 ? $diffInMinutes . ' minute' . ($diffInMinutes > 1 ? 's' : '') : '' }}
                            @endif
                        </li>
                        <li><span>Location:</span>
                            @if ($training->training_type == 1)
                                {{ __('Online Training') }}
                            @else
                                {{ $training->location->title }}
                            @endif
                        </li>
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
                            <span> <strong id="present_count">{{ $present_count }}</strong>Present</span>
                        </li>
                        <li>
                            <div class="cou-pro-color yellowcolorbg"></div>
                            <span> <strong id="absent_count">{{ $absent_count }}</strong>Absent/Pending</span>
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
    </div>

    <div class="dash-resent-comp dashboard-resent-sec title-table-head-sec">

        <div class="wrapper atendee-list-wrapper learner-training-info">
            <div class="top-bar">

                <h2 class="heading">Attendee List ({{ $accepted_count }})</h2>
                <div class="d-flex legend filter-box mt-0 mb-3 justify-content-end filter-sec">
                    <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i
                            class="ti ti-file-export"></i> Export</button>

                    <label class="legend-item table-sm-btn round-border-btn blackbg" for="filterbtncheck10">
                        <input class="btn-check" type="radio" name="filter_all" id="filterbtncheck10">
                        All<span id="all_count">({{ $training->learners->count() }})</span>
                    </label>
                    <label class="legend-item table-sm-btn round-border-btn greenbg" for="filterbtncheck1">
                        <input class="btn-check" type="radio" name="filter_status[]" id="filterbtncheck1" value="2">
                        Accepted invitation<span id="accepted_count">({{ $accepted_count }})</span>
                    </label>
                    <label class="legend-item table-sm-btn round-border-btn orangebg" for="filterbtncheck2">
                        <input class="btn-check" type="radio" name="filter_status[]" id="filterbtncheck2" value="1">
                        Not Accepted invitation<span id="pending_count">({{ $pending_count }})</span>
                    </label>
                    <label class="legend-item table-sm-btn round-border-btn redbg" for="filterbtncheck3">
                        <input class="btn-check" type="radio" name="filter_status[]" id="filterbtncheck3" value="3">
                        Removed invitation<span id="rejected_count">({{ $rejected_count }})</span>
                    </label>
                </div>
            </div>

            <div class="room-filter mb-4 room-filter-signature-sec">
                <div class="filter-Attendee-sec">
                    <div class="all-filter-group">
                        <label>Search:</label>
                        <input type="text" id="search" class="form-control d-block" name="search"
                            placeholder="Search" onchange="loadData()">
                    </div>

                    <div class="all-filter-group">
                        <label><i class="ti ti-adjustments"></i> Filter by Group</label>
                        <select name="filter_group[]" id="filter_group" class="form-control select2" onchange="loadData()"
                            data-placeholder="Select Group">
                            <option value="0">Select Group</option>
                            @foreach ($groups as $group)
                                <option value="{{ $group->id }}">{{ $group->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-check form-switch toggle-switch btn-blackbg">
                    <label class="form-check-label" for="flexSwitchCheckDefault">Signature Bulk Upload</label>
                    <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault" checked>
                </div>

            </div>


            <div id="loading-indicator" style="display:none;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            <div id="training-schedule-list" class="list_training">

            </div>
            @if (!$isOnlyLearner)
                @if ($training->status != 4 && $training->status != 5)
                    <div class="training-submission-buttons upload-doc-box">
                        @if (auth()->user()->can('edit schedule'))
                            <div class="form-setting cov-photo">
                                <div class="up-pit-rel">
                                    <div class="browser-file-bor form-input-icon browserbox bor-photobg">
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
                                            <div id="uploadzip-conv-browser" class="file-img-prev"><img src=""
                                                    alt=""></div>
                                            <div class="closephoto"><a href="javascript:void(0);"><i
                                                        class="ti ti-x"></i></a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="uploadfilename"><a href="">MSHA-5000-23.jpg</a></div>

                            </div>
                            <div class="attendee-flex-btn">
                                <div class="form-setting w-auto">
                                    <button type="submit" class="table-sm-btn big-btn blackbg"
                                        id="triggerCompleteTraining" data-id="{{ $training->id }}">Complete
                                        Training</button>
                                </div>
                            </div>
                        @endif
                        @if (auth()->user()->can('delete schedule'))
                            <div class="form-setting w-auto">
                                <button type="submit" class="table-sm-btn big-btn redbg" data-bs-toggle="modal"
                                    data-bs-target="#cancelTraining" data-id="{{ $training->id }}">Cancel
                                    Training</button>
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
                                    <div class="signature-wrapper">
                                        <label class="signature-label">Digital Signature</label>
                                        <div class="signature-cell" id="learner_signature">
                                            <input type="hidden" class="learner-signature-input"
                                                name="person_responsible_for_training_sign" />
                                            <img class="signature-preview"
                                                style="width:140px;height:auto;border:1px solid #ccc;display:none;margin-top:5px;">
                                        </div>
                                        <canvas class="learner-signature-pad" width="620" height="150"
                                            style="background-color: #ffffff; border: 1px solid #ccc;   border-radius: 8px;"></canvas>
                                        {{-- <div class="note-box"><strong>Note: </strong>signature of person responsible for
                                            training</div> --}}
                                        <div class="signature-actions">
                                            <button type="button"
                                                class="bntsize table-sm-btn big-btn learner-signature-clear blackbg">Clear</button>
                                        </div>
                                        <div id="learner_signature_error" class="invalid-feedback"></div>
                                    </div>
                                </div>

                                <div class="signature-box certificates mb-4 "
                                    {{ !$training->template->is_certificate && !$training->template->msha_certificate ? 'style=display:none;' : '' }}>
                                    <form id="certificateForm" enctype="multipart/form-data">
                                        @csrf
                                        <div class="upload-mb">
                                            <div class="msha_form mb-2"
                                                {{ $training->template->is_certificate == 0 ? 'style=display:none;' : '' }}>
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
                                                                Supported formats: PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX,
                                                                JPG,
                                                                JPEG, PNG,
                                                                MP4
                                                            </p>
                                                            <p style="font-size: 12px; color: #7f8c8d; margin-top: -2px;">
                                                                Maximum file size: 10 MB
                                                            </p>
                                                        </div>

                                                    </div>

                                                    <span class="dragBox">
                                                        <input type="file" id="certificateInput" class="form-control">
                                                        <div id="certificate_error" class="invalid-feedback"></div>
                                                    </span>
                                                </div>
                                                {{-- <div class="doc-note mt-2">
                                                        <strong>Note: </strong>The issue date cannot be later than the expiry
                                                        date.
                                                        <strong>Note: </strong>The issue date cannot be later than the expiry
                                                        date.
                                                    </div> --}}

                                                <div id="certificatePreview" style="margin-top:20px;"></div>
                                                <div id="previewArea" style="margin-top:20px;"></div>
                                                <div id="progressArea" style="margin-top:20px;"></div>
                                                <div id="progressContainer" style="margin-top: 15px;"></div>
                                                <div id="uploadedFilesList"></div>

                                                <div class="global-highlighted-box">
                                                    <p><strong>Note: </strong>
                                                        Upload the certificate here, set the issue date, and specify the
                                                        expiration date. The expiration date is automatically calculated
                                                        based
                                                        on the class template configuration, with an option to modify it if
                                                        needed.
                                                    </p>

                                                </div>
                                            </div>
                                            <div class="msha_form mb-2 certi-box"
                                                {{ $training->template->msha_certificate == 0 ? 'style=display:none;' : '' }}>
                                                <label class="form-label">MSHA 5000-23 Certificate</label>
                                                <button type="button" class="table-sm-btn big-btn bluebg"
                                                    data-bs-toggle="modal" data-bs-target="#Mshamodal" id="openModal"><i
                                                        class="ti ti-plus"></i> Add
                                                    MSHA</button>

                                                <div class="global-highlighted-box">

                                                    <p><strong>Note: </strong>
                                                        Complete the MSHA 5000-23 form by clicking the <strong>Add
                                                            MSHA</strong>
                                                        button, then set the issue date and specify the expiration date. The
                                                        expiration date is automatically calculated based on the class
                                                        template
                                                        configuration, with an option to modify it if needed.
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="attendance-form-date">

                                                <div class="form-setting">
                                                    <label for="training_title">Issue Date<span>*</span></label>
                                                    <input type="text" class="form-control d-block datepicker"
                                                        name="issue_date" id="issue_date" placeholder="Select Date"
                                                        value="">
                                                </div>
                                                <div class="form-setting">
                                                    <label for="training_title">Expiry Date<span>*</span></label>
                                                    <input type="text" class="form-control d-block datepicker"
                                                        name="expire_date" id="expire_date" placeholder="Select Date"
                                                        value="">
                                                </div>
                                                {{-- <button type="button" class="bntsize table-sm-btn big-btn bluebg"
                                                    onclick="markpresent()">Save</button> --}}
                                            </div>

                                            <div class="doc-note" id="issue_date_error" style="display: none"></div>
                                            <div class="doc-note" id="expire_date_error" style="display: none"></div>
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
                                                    Supported formats: PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, JPG, JPEG, PNG,
                                                    MP4
                                                </p>
                                                <p style="font-size: 12px; color: #7f8c8d; margin-top: -2px;">
                                                    Maximum file size: 10 MB
                                                </p>
                                            </div>
                                        </div>
                                        <span class="dragBox">
                                            <input type="file" id="documentsInput" class="form-control" multiple>
                                            <div id="files_error" class="invalid-feedback"></div>
                                        </span>
                                    </div>
                                    <div id="documentsPreview" style="margin-top:20px;"></div>
                                    <div id="previewArea" style="margin-top:20px;"></div>
                                    <div id="progressArea" style="margin-top:20px;"></div>
                                    <div id="progressContainer" style="margin-top: 15px;"></div>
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
                    <button type="button" class="btn btn-success btn-sm" id="saveuploadfileandPresent">Save Certificate
                        and
                        Mark as Present</button>
                    <button type="button" class="btn btn-success btn-sm" id="confirmPresent">Yes, Mark Present</button>
                    <button type="button" class="btn btn-success btn-sm" id="uploadfile">Save
                        File(s)</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Pop-up for present -->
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
                <div class="modal-body text-center">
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
                    <button type="button" class="btn btn-success" id="confirmAccept">Yes, Accept</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Accept Modal -->
    <!-- Reject Modal pop-up -->
    <div class="modal fade" id="rejectModal" data-value="" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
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
                <div class="modal-body text-center">
                    <p>
                        Are you sure you want to <b>REJECT</b> this learner?
                    </p>
                    <p class="text-muted small">This action will decline the learner.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" id="confirmReject">Yes, Reject</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Reject Modal -->
    <!-- Complete Training Modal pop-up -->
    <div class="modal fade" id="completeTraining" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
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

                <div class="modal-body text-center">
                    <p>
                        Are you sure you are ready to complete this training? You will be marked as finished and would
                        not be able to make further changes.
                    </p>
                </div>

                <div class="modal-footer">
                    <form method="POST"
                        action="{{ route('trainings.update.status', ['id' => $training->id, 'status' => 'completed']) }}">
                        @csrf
                        <button type="submit" class="btn btn-success" id="completeTrainingConfirm">
                            Yes
                        </button>
                    </form>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Complete modal pop-up -->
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

                <div class="modal-body text-center">
                    <p>
                        In order to complete this training, all accepted invitations must have their attendance status
                        recorded. Please verify that every accepted invitation is appropriately marked as Present or
                        Absent before finalizing the training completion process.
                    </p>
                </div>
                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
                    <form method="POST"
                        action="{{ route('trainings.update.status', ['id' => $training->id, 'status' => 'cancel']) }}">
                        @csrf
                        <button type="submit" class="btn btn-success" id="cancelTraining">
                            Yes
                        </button>
                    </form>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Training modal pop-up  -->
    <!-- MSHA pop-up Model -->
    <div class="modal fade addmsha-popup-modal certificate-training-popup" id="Mshamodal" tabindex="-1"
        aria-labelledby="MshaLabel" aria-hidden="true" data-bs-keyboard="false">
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
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="MSHAForm">
                        <div class="contact-container">
                            <div class="header">
                                <div class="header-left">
                                    <h1>Certificate of Training</h1>
                                    <p>Mine Safety &amp; Health Administration</p>
                                </div>
                                <div class="header-right">
                                    <img src="{{ asset('images/logo-msha.png') }}" alt="">
                                    <div class="form-number">MSHA Form 5000-23</div>
                                    <div class="omb">OMB Control Number 1219-0009</div>
                                    <div class="omb">Approval Expires 5/31/2027</div>
                                </div>
                            </div>
                            <div class="alert-box">
                                <strong>Important:</strong>This certificate is required under the Federal Mine Safety and
                                Health Act of 1977
                                (Mine Act), Pub. L. 95-164 (Nov. 9, 1977), as amended. Failure to comply may result in
                                penalties and other
                                sanctions as provided by sections 108 and 110 of the Mine Ac
                            </div>

                            <form action="">
                                <div class="addlearner-popup">
                                    <div class="form-section">
                                        <div class="common-cls">
                                            <div class="mb-4">
                                                <label>Serial Number: </label>
                                                <input type="text" name="serial_number" id="serial_number"
                                                    class="form-control" placeholder="Serial Number">
                                                <div class="note-box"><strong>Note: </strong>for operator's use</div>
                                            </div>
                                        </div>
                                        <div class="common-cls">
                                            <div class="mb-4">
                                                <div class="section-header">
                                                    <div class="section-number">1</div>
                                                    <div class="section-title">
                                                        <label for="">Print Full Name of Person Trained</label>
                                                    </div>
                                                </div>
                                                <select class="form-control select2" name="learner_id"
                                                    data-placeholder="Select Learner">
                                                    <option value="">Select Learner</option>
                                                    @foreach ($learners as $l)
                                                        <option value="{{ $l->id }}">{{ $l->name }}</option>
                                                    @endforeach
                                                </select>
                                                <div class="note-box"><strong>Note: </strong>Enter name (first, middle,
                                                    last)</div>
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <div class="section-header">
                                                <div class="section-number">2</div>
                                                <div class="section-title">Check Type of Approved Training Received</div>
                                            </div>
                                            <div class="checkbox-grid">
                                                <div class="checkbox-item">
                                                    <input type="checkbox" id="annualRefresher" name="annual_refresher"
                                                        value="1" class="form-check-input">
                                                    <label for="annualRefresher" class="form-check-label">Annual
                                                        Refresher</label>
                                                </div>
                                                <div class="checkbox-item">
                                                    <input type="checkbox" id="experiencedMiner" name="experienced_miner"
                                                        value="1" class="form-check-input">
                                                    <label for="experiencedMiner" class="form-check-label">Experienced
                                                        Miner</label>
                                                </div>
                                                <div class="checkbox-item">
                                                    <input type="checkbox" id="hazardTraining" name="hazard_training"
                                                        value="1" class="form-check-input">
                                                    <label for="hazardTraining" class="form-check-label">Hazard
                                                        Training</label>
                                                </div>
                                                <div class="checkbox-item">
                                                    <input type="checkbox" id="newTask" name="new_task" value="1"
                                                        class="form-check-input">
                                                    <label for="newTask" class="form-check-label">New Task</label>
                                                </div>
                                                <div class="checkbox-item">
                                                    <input type="checkbox" id="newMiner" name="new_miner"
                                                        value="1" class="form-check-input">
                                                    <label for="newMiner" class="form-check-label">New Miner</label>
                                                </div>
                                                <div class="checkbox-item">
                                                    <input type="checkbox" id="otherTraining" name="other"
                                                        value="1" class="form-check-input">
                                                    <label for="otherTraining" class="form-check-label">Other<span
                                                            class="note-box speci-cls">Specify</span></label>
                                                </div>
                                            </div>
                                            <textarea name="training_type" id="otherTrainingSpecify" placeholder="Specify other training type"
                                                class="form-control" rows="2" disabled></textarea>

                                            <div class="task-training-section" id="taskTrainingSection">
                                                <h4>New Task Training Details</h4>
                                                <div class="table-responsive">
                                                    <table class="task-table">
                                                        <thead>
                                                            <tr>
                                                                <th>Date</th>
                                                                <th>Task</th>
                                                                <th>Initials</th>
                                                                <th></th>
                                                                <th>Date</th>
                                                                <th>Task</th>
                                                                <th>Initials</th>
                                                                <th></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="taskRows">
                                                            <tr class="task-row">
                                                                <td data-label="Date">
                                                                    <input name="date" type="text"
                                                                        class="form-control datepicker"
                                                                        placeholder="Select date" readonly disabled>
                                                                </td>
                                                                <td data-label="Task">
                                                                    <input name="task" type="text"
                                                                        class="form-control" disabled>
                                                                </td>
                                                                <td data-label="Initials" class="signature-cell">
                                                                    <button type="button"
                                                                        class="sign-popup form-control"></button>
                                                                </td>
                                                                <td data-label="">
                                                                    <button type="button"
                                                                        class="sign-popup form-control"></button>
                                                                </td>
                                                                <td data-label="Date">
                                                                    <input type="text" class="form-control datepicker"
                                                                        placeholder="Select date" readonly disabled>
                                                                </td>
                                                                <td data-label="Task">
                                                                    <input type="text" class="form-control" disabled>
                                                                </td>
                                                                <td data-label="Initials" class="signature-cell">
                                                                    <button type="button"
                                                                        class="sign-popup form-control"></button>
                                                                </td>
                                                                <td data-label="">
                                                                    <button type="button"
                                                                        class="sign-popup form-control"></button>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <button class="table-sm-btn big-btn redbg delete-btn"
                                                        disabled>Delete</button>
                                                </div>
                                                <button id="addRowBtn" class="table-sm-btn big-btn redbg" disabled>Add New
                                                    Row</button>
                                            </div>
                                        </div>
                                        <div class="mb-4 construc-sec">
                                            <div class="section-header">
                                                <div class="section-number">3</div>
                                                <div class="section-title">Check Type of Operation and Related Industry
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-group">
                                                    <div class="location-cls">Location A:</div>
                                                    <div class="radio-group">
                                                        <div class="radio-item">
                                                            <input type="checkbox" id="surface" name="surface"
                                                                value="1" class="form-check-input">
                                                            <label for="surface" class="form-check-label">Surface</label>
                                                        </div>
                                                        <div class="checkbox-item">
                                                            <input type="checkbox" id="construction" name="contruction"
                                                                value="1" class="form-check-input">
                                                            <label for="construction"
                                                                class="form-check-label">Construction</label>
                                                        </div>
                                                        <div class="radio-item">
                                                            <input type="checkbox" id="underground" name="underground"
                                                                value="1" class="form-check-input">
                                                            <label for="underground"
                                                                class="form-check-label">Underground</label>
                                                        </div>
                                                        <div class="checkbox-item">
                                                            <input type="checkbox" id="shaftSlope" name="shaft_slope"
                                                                value="1" class="form-check-input">
                                                            <label for="shaftSlope" class="form-check-label">Shaft &
                                                                Slope</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <div class="location-cls">Industry B:</div>
                                                    <div class="radio-group">
                                                        <div class="radio-item">
                                                            <input type="checkbox" id="coal" name="coal"
                                                                value="1" class="form-check-input">
                                                            <label for="coal" class="form-check-label">Coal</label>
                                                        </div>
                                                        <div class="radio-item">
                                                            <input type="checkbox" id="metal" name="metal"
                                                                value="1" class="form-check-input">
                                                            <label for="metal" class="form-check-label">Metal</label>
                                                        </div>
                                                        <div class="radio-item">
                                                            <input type="checkbox" id="nonmetal" name="nonmetal"
                                                                value="1" class="form-check-input">
                                                            <label for="nonmetal"
                                                                class="form-check-label">Nonmetal</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <div class="section-header">
                                                <div class="section-number">4</div>
                                                <div class="section-title">Date Training Requirements Completed</div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-group">
                                                    <input type="text"
                                                        class="form-control d-block datepicker flatpickr-input"
                                                        name="training_requirements_completed_date" id="expiry_date"
                                                        placeholder="Select Date" value="2025-12-31" readonly="readonly"
                                                        aria-invalid="false">
                                                </div>
                                                <div class="form-group">
                                                    <div class="checkbox-item trainig-cls">
                                                        <input name="training_not_completed" value="1"
                                                            type="checkbox" id="partialCompletion"
                                                            class="form-check-input">
                                                        <label for="partialCompletion" class="form-check-label">Training
                                                            not completed</label>
                                                    </div>
                                                    <div class="note-box"><strong>Note: </strong>If completed, go to item
                                                        6, below.</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-4" id="subjectsSection">
                                            <div class="form-sections">
                                                <div class="section-header">
                                                    <div class="section-number">5</div>
                                                    <div class="section-title">
                                                        Check Subjects Completed:
                                                    </div>
                                                </div>
                                                <div class="subjects-grid">
                                                    @foreach ($completed_subjects as $c_s)
                                                        <div class="checkbox-item">
                                                            <input type="checkbox" class="form-check-input"
                                                                name="completed_subject_id[]" value="{{ $c_s->id }}"
                                                                disabled>
                                                            <label class="form-check-label">{{ $c_s->title }}</label>
                                                        </div>
                                                    @endforeach

                                                    <div class="checkbox-item">
                                                        <input type="checkbox" id="otherTrainingCheck"
                                                            name="other_completed" value="other"
                                                            class="form-check-input" disabled>
                                                        <label for="otherTrainingCheck" class="form-check-label">Other
                                                            <span class="note-box speci-cls">Specify</span></label>
                                                    </div>
                                                </div>
                                                <textarea id="otherTrainingInput" name="other_completed_training" placeholder="Specify other training type"
                                                    class="form-control" disabled></textarea>
                                            </div>
                                        </div>
                                        <div class="common-cls">
                                            <div class="mb-4 sign-wraps">
                                                <div class="section-header">
                                                    <div class="section-number">6</div>
                                                    <div class="section-title">False certification is punishable under
                                                        section 110(a)
                                                        and (f) of the Mine Act</div>
                                                </div>
                                                <div class="signature-section">
                                                    <!-- Signature 1 -->
                                                    <div class="signature-box">
                                                        <div class="signature-wrapper">
                                                            <label class="signature-label">Digital Signature</label>
                                                            <div class="signature-cell">
                                                                <input type="hidden" class="signature-input"
                                                                    name="person_responsible_for_training_sign" />
                                                                <button type="button" class="sign-popup form-control">
                                                                </button>
                                                                <img class="signature-preview"
                                                                    style="width:140px;height:auto;border:1px solid #ccc;display:none;margin-top:5px;">
                                                            </div>
                                                            <!-- <canvas id="signaturePad1" class="signature-pad"></canvas> -->
                                                            <div class="note-box"><strong>Note: </strong>signature of
                                                                person responsible for
                                                                training</div>
                                                            <div class="signature-actions">
                                                                <button type="button" id="clearSignature1"
                                                                    class="btn btn-secondary">Clear</button>
                                                            </div>
                                                        </div>
                                                        <p class="info-text">I certify that the above training has been
                                                            completed</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="common-cls">
                                            <div class="mb-4">
                                                <div class="section-header">
                                                    <div class="section-number">7</div>
                                                    <div class="section-title">Mine Name, ID, and Location of Training
                                                    </div>
                                                </div>
                                                <div class="form-group full-width">
                                                    <textarea id="institutionDetails" name="mine_detail" placeholder="If institution, give name and address"
                                                        class="form-control" rows="4" required> </textarea>
                                                </div>
                                                <div class="note-box"><strong>Note: </strong>if institution, give name and
                                                    address</div>
                                            </div>
                                        </div>
                                        <div class="common-cls">
                                            <div class="mb-4 last-cls sign-wraps">
                                                <div class="section-header">
                                                    <div class="section-number">8</div>
                                                    <div class="section-title">Date & Signature</div>
                                                </div>
                                                <div class="form-group">
                                                    <input type="text" class="form-control d-block datepicker"
                                                        placeholder="Select Date">
                                                </div>
                                                <div class="signature-section digitl-sign">
                                                    <!-- Signature 2 -->
                                                    <div class="signature-box">
                                                        <div class="signature-wrapper">
                                                            <label class="signature-label">Digital Signature</label>
                                                            <div class="signature-cell">
                                                                <input type="hidden" class="signature-input"
                                                                    name="signatures[]" />
                                                                <button type="button" class="sign-popup form-control">

                                                                </button>
                                                                <img class="signature-preview"
                                                                    style="width:140px;height:auto;border:1px solid #ccc;display:none;margin-top:5px;">
                                                            </div>
                                                            <!-- <canvas class="signature-pad"></canvas> -->
                                                            <div class="note-box"><strong>Note: </strong>signature of
                                                                person trained</div>
                                                            <div class="signature-actions">
                                                                <button type="button" id="clearSignature2"
                                                                    class="btn btn-secondary">Clear</button>
                                                            </div>
                                                        </div>
                                                        <p class="info-text">I verify that I have completed the above
                                                            training</p>
                                                    </div>
                                                </div>
                                                <div class="img-upload">
                                                    <input type="file" id="fileInput" style="display:none;">
                                                    <button type="button" id="chooseFileBtn"
                                                        class="custom-file-button">Choose File</button>
                                                    <span id="fileName">No file chosen</span>
                                                    <div class="preview" id="preview" style="margin-top:10px;">
                                                        <img id="previewImg" src=""
                                                            style="display:none; max-width:100%;">
                                                        <div id="previewSVG" style="display:none;"></div>
                                                        <p>Preview will appear here</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="header-right  second-sign">
                                            <div class="form-number">MSHA Form 5000-23</div>
                                            <div class="omb">(Rev.) September 2024</div>
                                            <div class="omb">Previous editions are obsolete</div>
                                        </div>
                                        <div class="form-setting d-flex justify-content-end align-items-center gap-3 mt-4">
                                            <button type="button" class="table-sm-btn big-btn redbg">Draf
                                                Certificate</button>
                                            <button type="submit" class="table-sm-btn big-btn blackbg">Save
                                                Certificate</button>
                                        </div>
                                    </div>
                                </div>
                                <!--  popup  -->
                                <div class="modal fade addlearner-popup-inner" id="adminModal" tabindex="-1"
                                    aria-labelledby="adminModalLabel" aria-hidden="true" data-bs-keyboard="false">
                                    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                                        <div class="modal-content">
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
                                                <button type="button" class="btn-close cancelSignature"
                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="learnerForm">
                                                    @csrf
                                                    <input type="hidden" name="learner_id" id="learner_id">
                                                    <canvas class="signature-pad"></canvas>
                                                    <div class="text-end">
                                                        <button type="submit"
                                                            class="bntsize table-sm-btn big-btn blackbg"
                                                            id="submitBtn">Save</button>
                                                        <button type="button"
                                                            class="bntsize table-sm-btn big-btn redbg cancelSignature"
                                                            data-bs-dismiss="modal">Cancel</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- End MSHA -->
@endsection
@section('script')
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
    <script src="{{ asset('js/chart.js') }}"></script>


    <script>
        let currentPageUrl = '';
        let final_count = {{ $final_count }};
        let present_count = {{ $present_count }};
        let absent_count = {{ $absent_count }};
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

        $('#triggerCompleteTraining').on('click', function() {
            // let allMarked = final_count;
            if (final_count) {
                $('#completeTraining').modal('hide');
                $('#warningCompleteTraining').modal('show');
            } else {
                $('#completeTraining').modal('show');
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
                },
                beforeSend: function() {
                    $('#training-schedule-list').css('opacity', '0.5');
                    $('#loading-indicator').show();
                },
                success: function(response) {
                    // Replace only the list section
                    $('#training-schedule-list').html(response.html);
                    $('#present_count').text(response.data.present_count);
                    $('#absent_count').text(response.data.absent_count);
                    $('#attendance_rate').text(response.data.attendance_rate + '%');
                    $('#all_count').text('(' + response.data.all_count + ')');
                    $('#accepted_count').text('(' + response.data.accepted_count + ')');
                    $('#pending_count').text('(' + response.data.pending_count + ')');
                    $('#rejected_count').text('(' + response.data.rejected_count + ')');
                    final_count = response.data.final_count;
                    if (response.data.present_count !== present_count || response.data.absent_count !==
                        absent_count) {
                        drawResponseChart(response.data.present_count, response.data.absent_count);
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

        // ===============================================================================================
        // Handle Present, Absent, Accept, Reject button clicks
        // ===============================================================================================

        $(document).on('click', '.present', function() {
            var learnerId = $(this).data('id');
            $('#presentModal').attr('data-value', learnerId);
            var present = $(this).data('present');
            if (present == 2) {
                getUploadedFiles(learnerId);
                $('#highlightedBox').html(
                    '<p>This learner is already marked as <b>PRESENT</b>. You can upload additional files if needed.</p>'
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
                html(`<p>
                If you need to send any document to the learner, please click <strong>"Save File(s) and Mark as Present"</strong> — this will upload the file and record their attendance at the same time.
            </p>
            <p>
                If you only want to mark the learner as present without sending any document, click <strong>"Yes, Mark Present."</strong>
            </p>`);
            }
            $('#files').val('');
            $('#files').removeClass('is-invalid');
            $('#files_error').empty().removeClass('d-block');
            $('#documentsPreview').empty();
            $('#certificatePreview').empty();
            certificateFile = null;
            docProgress = {};
            selectedDocuments = [];
            $('#uploadForm')[0].reset();
            $('#presentModal').find('.is-invalid').removeClass('is-invalid');
            $('#presentModal').find('.doc-note').text('').hide();
            // renderAll();
        });

        $(document).on('click', '.absent', function() {
            var learnerId = $(this).data('id');
            $('#absentModal').attr('data-value', learnerId);
        });

        $(document).on('click', '.accept', function() {
            var learnerId = $(this).data('id');
            $('#acceptModal').attr('data-value', learnerId);
        });

        $(document).on('click', '.reject', function() {
            var learnerId = $(this).data('id');
            $('#rejectModal').attr('data-value', learnerId);
        });

        getUploadedFiles = (learnerId) => {
            const url = "{{ route('attendance.uploaded_files', ['learnerId' => '_ID_']) }}".replace(
                '_ID_', learnerId);

            $.ajax({
                url: url,
                method: 'GET',
                dataType: 'json',
                success: (response) => {
                    let filesHtml = '';
                    const list = $('#uploadedFilesList').empty();
                    drawStoredSignature('{{ url('/') }}/storage/' + response.learner.signature_image);
                    if (response.certificate) {

                        renderCertificate({
                                name: response.certificate.title,
                                size: response.certificate.size || 1
                            },
                            `${response.certificate.file_path}`
                        );
                        certificateFile = response.certificate.file_path;
                        $('#issue_date').val(response.certificate.issue_date);
                        $('#expire_date').val(response.certificate.expiry_date);
                    }
                    if (response.learner.documents.length === 0) {
                        list.append('<p>No files uploaded yet.</p>');
                        return;
                    } else {
                        $('#documentsPreview').empty('');
                        response.learner.documents.forEach(d => {
                            const key = 'db_' + d.id;

                            selectedDocuments.push({
                                key,
                                name: d.name,
                                file: null,
                                downloadUrl: '/' + d.path,
                                isExisting: true
                            });

                            docProgress[key] = 100;
                            renderDocument(selectedDocuments.at(-1));
                        });

                    }
                },
                error: (xhr) => {
                    show_error('Failed to fetch uploaded files.', false);
                }
            });
        }

        // Accept/Reject Script
        $(document).ready(function() {
            const CSRF_TOKEN = '{{ csrf_token() }}';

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

            $('#exportExcel').on('click', function(e) {
                e.preventDefault();
                const baseUrl = '{{ route('class_schedule.export') }}';
                const scheduleId = '{{ $training->id }}';
                const nameFilter = $('#search').val();
                const statusFilters = $('input[name="filter_status[]"]:checked').map(function() {
                    return $(this).val();
                }).get();
                const groupFilter = $('#filter_group').val();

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

                window.location.href = baseUrl + '?' + params.toString();
            });
        });


        //*********************************************************************************************************//
        /*********************************DOCUMENTS upload related scripts*****************************************/
        let selectedDocuments = [];
        let docProgress = {};
        const CERTIFICATE_REQUIRED = {{ $training->template->is_certificate ? 'true' : 'false' }};
        const allowedExt = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'mp4', 'heic',
            'heif'
        ];
        const maxSize = {{ config('custom.document_max_size', 10) }} * 1024 * 1024;

        function animateProgress(barId, map, key) {
            let percent = 1;
            const bar = $('#' + barId);

            const timer = setInterval(() => {
                percent += Math.floor(Math.random() * 10) + 1;
                if (percent >= 100) {
                    percent = 100;
                    clearInterval(timer);
                    bar.addClass('bg-success');
                }
                map[key] = percent;
                bar.css('width', percent + '%').text(percent + '%');
            }, 80);
        }

        function renderDocument(doc) {
            const barId = 'doc_' + btoa(doc.key).replace(/[^a-z0-9]/gi, '');

            $('#documentsPreview').append(`

                    <div class="file-item" id="doc-${doc.key}" style="margin-bottom:10px;">
                        <div style="flex:1;">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <small>${doc.name}</small>

                                ${doc.downloadUrl ? `<a href="${'{{ url('/') }}/storage/' + doc.downloadUrl}" target="_blank">
                                                                                                                            <i class="ti ti-download"></i>
                                                                                                                        </a>` : ''}

                                <button type="button"
                                    class="remove-doc text-danger"
                                    data-key="${doc.key}">
                                    <i class="ti ti-x"></i>
                                </button>
                            </div>

                            <div class="progress mt-1">
                                <div id="${barId}" class="progress-bar bg-info"
                                    style="width:${doc.isExisting ? '100%' : '0%'}">
                                    ${doc.isExisting ? '100%' : '0%'}
                                </div>
                            </div>
                        </div>
                    </div>
                `);

            if (!doc.isExisting) animateProgress(barId, docProgress, doc.key);
        }


        $('#documentsInput').on('change', function() {
            let errors = [];
            Array.from(this.files).forEach(file => {

                const error = validateFile(file);
                if (error) {
                    errors.push(error); //  collect error
                    return; // skip this file only
                }


                const key = 'new_' + file.name + '_' + file.size;

                if (selectedDocuments.some(d => d.key === key)) return;

                selectedDocuments.push({
                    key,
                    name: file.name,
                    file,
                    downloadUrl: null,
                    isExisting: false
                });

                docProgress[key] = 0;
                renderDocument(selectedDocuments.at(-1));
                console.log(selectedDocuments);
            });

            // Show all errors together (if any)
            if (errors.length) {
                showError('files', errors.join(', '));
            }

            this.value = '';
        });

        $(document).on('click', '.remove-doc', function() {
            const key = $(this).data('key');

            selectedDocuments = selectedDocuments.filter(d => d.key !== key);
            delete docProgress[key];


            $(this).closest('.file-item').remove();
        });



        //*********************************************************************************************************//
        /*********************************CERTIFICATE upload related scripts*****************************************/

        let certificateFile = null;
        let certProgress = {};

        function renderCertificate(file, downloadUrl = null) {
            const key = file.name + '_' + (file.size || Date.now());
            certProgress[key] = 0;
            console.log(file);
            const barId = 'cert_' + btoa(key).replace(/[^a-z0-9]/gi, '');

            $('#certificatePreview').html(`
                <div class="file-item" style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
                    <div style="flex:1;">
                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <small>${file.name}</small>
                            ${downloadUrl ? `<a href="${'{{ url('/') }}/storage/' + downloadUrl}" target="_blank" class="text-primary">
                                                                                                                                                                            <i class="ti ti-download"></i>
                                                                                                                                                                        </a>` : ''}
                            <button type="button" class="remove-certificate" data-key="${key}" style="cursor:pointer;color:red;"><i class="ti ti-x"></i></button>
                        </div>
                        <div class="progress mt-1">
                            <div id="${barId}" class="progress-bar bg-info" style="width:${downloadUrl ? '100%' : '0%'}">100%</div>
                        </div>
                    </div>
                </div>
            `);

            if (!downloadUrl) animateProgress(barId, certProgress, key);
        }


        $('#certificateInput').on('change', function() {
            const file = this.files[0];
            if (!file) return;
            const error = validateFile(file);
            if (error) {
                showError('certificate_file', error);
                return; // stop → no animation
            }

            certificateFile = file;
            renderCertificate(file);
            this.value = '';
        });

        // Remove certificate
        $(document).on('click', '.remove-certificate', function() {
            certificateFile = null;
            $('#certificatePreview').empty();
        });





        // ===============================================================================================================
        // File Upload script
        // ===============================================================================================================
        // --- Configuration: Use the single unified route ---
        const ATTENDANCE_UPDATE_URL = "{{ route('attendance.update') }}";
        const CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content') || $('#uploadForm input[name="_token"]').val();

        // --- Helper Functions ---
        const getAttendanceData = (modalId, statusValue) => ({
            record_id: $(`#${modalId}`).attr('data-value'),
            status: statusValue, // e.g., 2 for Present, 3 for Absent
        });

        const resetUploadArea = () => {
            // Resets client-side state, UI, and error messages
            selectedDocuments = [];
            progressMap = {};

            $('#files').val('').removeClass('is-invalid');
            $('#files_error').empty().removeClass('d-block');
            // renderAll();
            $('.learner-signature-clear').click();
            $('#uploadForm')[0].reset();
        };

        // Send Attendance Function
        function sendAttendance(config) {
            const {
                data,
                $btn,
                originalText,
                isFile = false,
                successModalId
            } = config;

            $btn.prop('disabled', true).text(isFile ? 'Uploading...' : 'Confirming...');
            $('#loading-indicator').show();

            $.ajax({
                url: ATTENDANCE_UPDATE_URL,
                method: 'POST',
                headers: isFile ? {} : {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                processData: !isFile,
                contentType: isFile ? false : 'application/x-www-form-urlencoded; charset=UTF-8',
                success: (response) => {
                    $(`#${successModalId}`).modal('hide');
                    show_success(response.message);

                    final_count = response.final_count;
                },
                error: (xhr) => {
                    $('#loading-indicator').hide();

                    // console.error('Error:', xhr.responseText);
                    if (xhr.status === 422 && xhr.responseJSON.errors.files) {
                        showError('files', xhr.responseJSON.errors.files.join('\n'));
                        $('#files').addClass('is-invalid');
                    }
                },
                complete: () => {
                    $btn.prop('disabled', false).text(originalText);
                    $('#loading-indicator').hide();
                    $(`#${successModalId}`).modal('hide');
                    if (!final_count) {
                        $('#triggerCompleteTraining').trigger('click');
                    }
                    // resetUploadArea();
                    loadData(currentPageUrl);
                }
            });
        }

        // Update File(s) Only Function
        function UpdateFile(config) {
            const {
                data,
                $btn,
                originalText,
                isFile = false,
                successModalId
            } = config;

            $btn.prop('disabled', true).text(isFile ? 'Uploading...' : 'Updating...');
            $('#loading-indicator').show();

            $.ajax({
                url: "{{ route('files.update') }}",
                method: 'POST',
                headers: isFile ? {} : {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                processData: !isFile,
                contentType: isFile ? false : 'application/x-www-form-urlencoded; charset=UTF-8',
                success: (response) => {
                    // $(`#${successModalId}`).modal('hide');
                    show_success(response.message);
                },
                error: (xhr) => {
                    $('#loading-indicator').hide();

                    // console.error('Error:', xhr.responseText);
                    if (xhr.status === 422 && xhr.responseJSON.errors.files) {
                        showError('files', xhr.responseJSON.errors.files.join('\n'));
                        $('#files').addClass('is-invalid');
                    }
                },
                complete: () => {
                    $btn.prop('disabled', false).text(originalText);
                    $('#loading-indicator').hide();
                    $(`#${successModalId}`).modal('hide');
                    loadData(currentPageUrl);
                }
            });
        }

        // 1. "Yes, Mark Present" Handler (Sends status object only)
        $('#confirmPresent').on('click', function() {
            if (learner_digital_sign_pad.isEmpty()) {
                $('#learner_signature').addClass('is-invalid');
                showError('learner_signature', 'Please provide your signature.');
                return false;
            }
            resetUploadArea();
            sendAttendance({
                data: getAttendanceData('presentModal', 2),
                $btn: $(this),
                originalText: 'Yes, Mark Present',
                successModalId: 'presentModal'
            });
        });

        // 2. "Save File(s) and Mark as Present" Handler (Sends FormData with files)
        $('#saveuploadfileandPresent').on('click', function() {
            markpresent();

        });


        function validateFile(file) {
            const ext = file.name.split('.').pop().toLowerCase();

            if (!allowedExt.includes(ext)) {
                return `${file.name} (invalid type)`;
            }

            if (file.size > maxSize) {
                return `${file.name} (too large)`;
            }

            return null; // valid
        }


        function validate_docs() {
            let isValid = true;
            $('#presentModal').find('.is-invalid').removeClass('is-invalid');
            $('#presentModal').find('.doc-note').text('').hide();

            if (learner_digital_sign_pad.isEmpty()) {
                $('#learner_signature').addClass('is-invalid');
                showError('learner_signature', 'Please provide your signature.');
                return false;
            }
            //  Certificate validation (ONLY if required)
            if (CERTIFICATE_REQUIRED && !certificateFile) {
                showError('certificate', 'Certificate is required.');
                $('#certificateInput').addClass('is-invalid');
                return false;
            }

            //  Documents validation
            // if (selectedDocuments.length === 0) {
            //     showError('files', 'Please upload document(s).');
            //     $('#files').addClass('is-invalid');
            //     return false;
            // }

            //  Date validation
            if (!$('[name="issue_date"]').val()) {
                showError('issue_date', 'Please select issue date.');
                return false;
            }

            if (!$('[name="expire_date"]').val()) {
                showError('expire_date', 'Please select expiry date.');
                return false;
            }

            return isValid;
        }


        function showError(id, message) {
            $('#' + id).addClass('is-invalid');
            $('#' + id + '_error').text(message).show();
            const $modalBody = $('#' + id + '_error').closest('.modal-body');


            $modalBody.animate({
                scrollTop: $modalBody.scrollTop() + $('#' + id + '_error').position().top - 200
            }, 400);

        }


        function markpresent() {

            if (!validate_docs()) return; // THIS WAS MISSING

            const formData = new FormData();
            const data = getAttendanceData('presentModal', 2);

            // Append files and data to FormData

            selectedDocuments.forEach(item => {
                if (item.isExisting === false) {
                    formData.append('files[]', item.file); // real File
                }
                if (item.isExisting === true) {
                    formData.append('existing_files[]', item.path); // string path
                }
            });
            formData.append('certificate_file', certificateFile);
            formData.append('issue_date', $('[name="issue_date"]').val());
            formData.append('expiry_date', $('[name="expire_date"]').val());
            if (!learner_digital_sign_pad.isEmpty()) {
                const sign_data = learner_digital_sign_pad.toDataURL();
                $('.learner-signature-input').val(sign_data);
                formData.append('learner_signature', $('.learner-signature-input').val());
            } else {
                showError('learner_signature', 'Please provide your signature.');
                return;
            }
            for (const key in data) {
                formData.append(key, data[key]);
            }
            formData.append('_token', CSRF_TOKEN); // CSRF token is necessary for file uploads

            sendAttendance({
                data: formData,
                $btn: $(this),
                originalText: 'Save File(s) and Mark as Present',
                isFile: true, // Flag to indicate file upload config is needed
                successModalId: 'presentModal'
            });
        }

        // 3. "Upload File(s)" Handler (Sends FormData with files only)
        $('#uploadfile').on('click', function() {


            if (!validate_docs()) return; // THIS WAS MISSING

            const formData = new FormData();
            const data = getAttendanceData('presentModal', 2);

            // Append files and data to FormData
            console.log(selectedDocuments);
            selectedDocuments.forEach(item => {
                if (item.isExisting === false) {
                    formData.append('files[]', item.file); // real File
                }
                if (item.isExisting === true) {
                    formData.append('existing_files[]', item.path); // string path
                }
            });
            formData.append('certificate_file', certificateFile);
            formData.append('issue_date', $('[name="issue_date"]').val());
            formData.append('expiry_date', $('[name="expire_date"]').val());
            for (const key in data) {
                formData.append(key, data[key]);
            }
            if (!learner_digital_sign_pad.isEmpty()) {
                const sign_data = learner_digital_sign_pad.toDataURL();
                $('.learner-signature-input').val(sign_data);
                formData.append('learner_signature', $('.learner-signature-input').val());
            } else {
                showError('learner_signature', 'Please provide your signature.');
                return;
            }
            formData.append('_token', CSRF_TOKEN); // CSRF token is necessary for file

            UpdateFile({
                data: formData,
                $btn: $(this),
                originalText: 'Upload File(s)',
                isFile: true, // Flag to indicate file upload config is needed
                successModalId: 'presentModal'
            });
        });

        // 3. NEW: "Yes, Mark Absent" Handler (Uses Absent status: 3)
        $('#confirmAbsent').on('click', function() {
            sendAttendance({
                data: getAttendanceData('absentModal', 3), // Status 3 for Absent
                $btn: $(this),
                originalText: 'Yes, Mark Absent',
                successModalId: 'absentModal'
            });
        });

        // --- Modal Reset ---
        $('#presentModal').on('hidden.bs.modal', resetUploadArea);

        // ===============================================================================================================
        // Send Reminder script
        // ===============================================================================================================
        $(document).on('click', '.sendreminder', function(e) {
            var learnerId = $(this).data('id');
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
    </script>

    <script>
        function isIOS() {
            return /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
        }

        function isAndroid() {
            return /Android/.test(navigator.userAgent);
        }

        $('#chooseFileBtn').on('click', function() {
            const input = $('#fileInput');

            if (isIOS()) {
                // iOS: Photo Library + Take Photo
                input.attr('accept', 'image/*');
                input.removeAttr('capture'); // iOS automatically shows library + camera
            } else if (isAndroid()) {
                // Android: best-effort to show Camera + Gallery
                input.attr('accept', 'image/*');
                input.removeAttr('capture'); // do NOT set capture
                // optional: input.attr('multiple', false); triggers chooser on some devices
            } else {
                input.attr('accept', 'image/*');
                input.removeAttr('capture');
            }

            input.click();
        });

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
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {

            //-----------------------------------------------------------
            // SIGNATURE PAD INIT
            //-----------------------------------------------------------
            function initSignaturePad(canvas) {
                const ctx = canvas.getContext("2d");

                function resizeCanvas() {
                    const ratio = window.devicePixelRatio || 1;
                    canvas.width = canvas.clientWidth * ratio;
                    canvas.height = canvas.clientHeight * ratio;
                    ctx.scale(ratio, ratio);
                    ctx.lineCap = "round";
                    ctx.lineJoin = "round";
                    ctx.lineWidth = 2;
                    ctx.strokeStyle = "#000";
                }
                resizeCanvas();
                window.addEventListener("resize", resizeCanvas);

                let drawing = false;

                function pos(e) {
                    const rect = canvas.getBoundingClientRect();
                    const x = (e.touches ? e.touches[0].clientX : e.clientX) - rect.left;
                    const y = (e.touches ? e.touches[0].clientY : e.clientY) - rect.top;
                    return {
                        x,
                        y
                    };
                }

                function start(e) {
                    if (canvas.classList.contains('disabled-section')) return;
                    drawing = true;
                    const p = pos(e);
                    ctx.beginPath();
                    ctx.moveTo(p.x, p.y);
                }

                function move(e) {
                    if (!drawing || canvas.classList.contains('disabled-section')) return;
                    const p = pos(e);
                    ctx.lineTo(p.x, p.y);
                    ctx.stroke();
                }

                function end() {
                    drawing = false;
                    ctx.closePath();
                }
                canvas.addEventListener("mousedown", start);
                canvas.addEventListener("mousemove", move);
                canvas.addEventListener("mouseup", end);
                canvas.addEventListener("mouseleave", end);
                canvas.addEventListener("touchstart", start, {
                    passive: false
                });
                canvas.addEventListener("touchmove", move, {
                    passive: false
                });
                canvas.addEventListener("touchend", end);
                return ctx;
            }

            document.querySelectorAll(".signature-pad").forEach(canvas => initSignaturePad(canvas));
            //-----------------------------------------------------------
            // CLEAR BUTTONS
            //-----------------------------------------------------------
            document.getElementById("clearSignature1")?.addEventListener("click", () => {
                const canvas = document.getElementById("signaturePad1");
                if (canvas) canvas.getContext("2d").clearRect(0, 0, canvas.width, canvas.height);
            });
            document.getElementById("clearSignature2")?.addEventListener("click", () => {
                const canvas = document.querySelectorAll(".signature-section .signature-pad")[1];
                if (canvas) canvas.getContext("2d").clearRect(0, 0, canvas.width, canvas.height);
            });
            //-----------------------------------------------------------
            // ENABLE/DISABLE SECTION FUNCTION
            //-----------------------------------------------------------
            function toggleSectionDisable(sectionId, isDisabled) {
                const section = document.getElementById(sectionId);
                if (!section) return;
                const elements = section.querySelectorAll('input, textarea, button, select, canvas');
                elements.forEach(el => {
                    if (el.tagName === 'CANVAS') {
                        el.classList.toggle('disabled-section', isDisabled);
                    } else {
                        el.disabled = isDisabled;
                    }
                });
                section.classList.toggle('disabled-section', isDisabled);
            }
            //-----------------------------------------------------------
            // ADD NEW TASK ROW
            //-----------------------------------------------------------
            document.getElementById("addRowBtn")?.addEventListener("click", function(e) {
                e.preventDefault();
                let tbody = document.getElementById("taskRows");
                let template = tbody.querySelector(".task-row");
                let newRow = template.cloneNode(true);

                // Clear all input values
                newRow.querySelectorAll("input").forEach(inp => inp.value = "");
                newRow.querySelectorAll("textarea").forEach(txt => txt.value = "");

                // Reset signature preview
                newRow.querySelectorAll(".signature-preview").forEach(img => img.remove());
                newRow.querySelectorAll(".signature-input").forEach(input => input.value = "");

                // Reattach sign-popup click event
                newRow.querySelectorAll(".sign-popup").forEach(btn => {
                    btn.addEventListener("click", function() {
                        activeSignatureCell = this.closest("td");
                    });
                });
                tbody.appendChild(newRow);
            });

            //-----------------------------------------------------------
            // OTHER TRAINING TEXTAREA TOGGLE
            //-----------------------------------------------------------
            document.getElementById('otherTraining')?.addEventListener('change', function() {
                const textarea = document.getElementById('otherTrainingSpecify');
                textarea.disabled = !this.checked;
                if (!this.checked) textarea.value = '';
            });
            document.getElementById("otherTrainingCheck")?.addEventListener("change", function() {
                const input = document.getElementById("otherTrainingInput");
                input.disabled = !this.checked;
                if (!this.checked) input.value = '';
            });
            //-----------------------------------------------------------
            // TASK TRAINING & SUBJECTS SECTION TOGGLE
            //-----------------------------------------------------------
            document.getElementById('newTask')?.addEventListener('change', function() {
                toggleSectionDisable('taskTrainingSection', !this.checked);
                document.getElementById("addRowBtn").disabled = !this.checked;
            });
            document.getElementById('partialCompletion')?.addEventListener('change', function() {
                toggleSectionDisable('subjectsSection', !this.checked);
            });
            toggleSectionDisable('taskTrainingSection', true);
            toggleSectionDisable('subjectsSection', true);

            //-----------------------------------------------------------
            // SIGNATURE MODAL → SAVE IMAGE INTO TABLE CELL
            //-----------------------------------------------------------
            let activeSignatureCell = null;
            document.querySelectorAll(".sign-popup").forEach(btn => {
                btn.addEventListener("click", function() {
                    activeSignatureCell = this.closest("td");
                });
            });

            document.getElementById("submitBtn")?.addEventListener("click", function(e) {
                e.preventDefault();
                const canvas = document.querySelector("#adminModal .signature-pad");
                if (!canvas || !activeSignatureCell) return;
                const imgURL = canvas.toDataURL("image/png");
                // Save into hidden input
                const input = activeSignatureCell.querySelector(".signature-input");
                if (input) input.value = imgURL;
                // Show preview
                const preview = activeSignatureCell.querySelector(".signature-preview");
                if (preview) {
                    preview.src = imgURL;
                    preview.style.display = "block";
                }
                // Close modal & clear canvas
                bootstrap.Modal.getInstance(document.getElementById("adminModal")).hide();
                canvas.getContext("2d").clearRect(0, 0, canvas.width, canvas.height);
            });

            document.getElementById("submitBtn")?.addEventListener("click", function(e) {
                e.preventDefault();
                const canvas = document.querySelector("#adminModal .signature-pad");
                if (!canvas) {
                    console.error("Signature canvas not found!");
                    return;
                }
                const imgURL = canvas.toDataURL("image/png");
                if (activeSignatureCell) {
                    activeSignatureCell.innerHTML =
                        `<img src="${imgURL}" style="width:140px;height:auto;border:1px solid #ccc;display:block;margin:auto;">`;
                } else {
                    console.warn("Cannot save signature, target TD is null.");
                }
                const modal = bootstrap.Modal.getInstance(document.getElementById("adminModal"));
                modal.hide();
                canvas.getContext("2d").clearRect(0, 0, canvas.width, canvas.height);
            });
            //-----------------------------------------------------------
            // FLATPICKR DATEPICKER
            //-----------------------------------------------------------
            $(".datepicker").flatpickr({
                enableTime: false,
                disableMobile: "true",
                dateFormat: "Y-m-d"
            });
            //-----------------------------------------------------------
            // FORM SUBMISSION
            //-----------------------------------------------------------
            document.getElementById('mshaForm')?.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = {
                    fullName: document.getElementById('fullName')?.value,
                    trainingTypes: Array.from(document.querySelectorAll(
                        'input[name="trainingType"]:checked')).map(cb => cb.value),
                    location: document.querySelector('input[name="location"]:checked')?.value,
                    industry: document.querySelector('input[name="industry"]:checked')?.value,
                    operationTypes: Array.from(document.querySelectorAll(
                        'input[name="operationType"]:checked')).map(cb => cb.value),
                    completionDate: document.getElementById('completionDate')?.value,
                    partialCompletion: document.getElementById('partialCompletion')?.checked,
                    subjects: Array.from(document.querySelectorAll('input[name="subjects"]:checked'))
                        .map(cb => cb.value),
                    mineName: document.getElementById('mineName')?.value,
                    mineId: document.getElementById('mineId')?.value,
                    trainingLocation: document.getElementById('trainingLocation')?.value,
                    traineeDate: document.getElementById('traineeDate')?.value,
                    trainerDate: document.getElementById('trainerDate')?.value
                };

                console.log('Form Data:', formData);
                alert('Certificate saved successfully! (In production, this would save to database)');
            });
            //-----------------------------------------------------------
            // FORM RESET
            //-----------------------------------------------------------
            window.resetForm = function() {
                if (confirm('Are you sure you want to reset the form? All data will be lost.')) {
                    document.getElementById('mshaForm')?.reset();
                    document.getElementById('otherTrainingSpecify').disabled = true;
                    toggleSectionDisable('taskTrainingSection', true);
                    toggleSectionDisable('subjectsSection', true);
                }
            }

            // For signature modal within parent modal
            let signatureModal = new bootstrap.Modal(document.getElementById('adminModal'));

            document.querySelectorAll(".sign-popup").forEach(btn => {
                btn.addEventListener("click", function() {
                    signatureModal.show();
                });
            });

            const signatureModalEl = document.getElementById('adminModal');
            document.querySelectorAll(".cancelSignature").forEach(btn => {
                btn.addEventListener("click", function() {

                    const canvas = signatureModalEl.querySelector(".signature-pad");
                    if (canvas) {
                        canvas.getContext("2d").clearRect(0, 0, canvas.width, canvas.height);
                    }
                    signatureModal.hide();
                });
            });

            document.getElementById('adminModal').addEventListener('hidden.bs.modal', function() {
                setTimeout(() => {
                    parentModal.show();
                }, 200);
            });

        });
    </script>
    <!--  -->
@endsection
