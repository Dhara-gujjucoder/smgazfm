<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="{{ get_general_settings()->company_name }}">

    <link rel="shortcut icon" href="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}">
    <title>{{ get_general_settings()->company_name }} - {{ get_general_settings()->tagline }}</title>

    <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('css/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/color-theme.css') }}" rel="stylesheet">
    <link href="{{ asset('css/training_scheduler.css') }}" rel="stylesheet">
    <link href="{{ asset('css/new-common.css') }}" rel="stylesheet">
    <link href="{{ asset('css/new-common-responsive.css') }}" rel="stylesheet">
    <link href="{{ asset('css/toastify.css') }}" rel="stylesheet">


    <link href="{{ asset('css/scorm/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/flatpickr.min.css') }}">

    {{-- Optional: Summernote or content styles if needed --}}
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">

    <style>
        .enroll-series-day-label {
            display: inline-block;
            background: rgba(0, 0, 0, 0.45);
            color: #fff;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            line-height: normal;
            text-transform: capitalize;
            margin-bottom: 6px;
            white-space: nowrap;
        }

        .attendance_detail {
            text-align: right;
        }

        .recurring-series-scroll {
            -webkit-overflow-scrolling: touch;
        }

        .recurring-series-item:hover {
            border-color: #198754 !important;
        }
    </style>

</head>

<body class="general-calendar-body general-class-body">
    <header class="header-bg-sec gc-page-header">
        <div class="header-flex">
            <div class="header-left-logo-title">
                <div class="header-logo">
                    <img src="{{ getCompanylogo(get_general_settings()->company_logo) }}" alt="">
                </div>
                <div class="title-dur-due">
                    <div class="quiz-title">
                        <h3></h3>
                    </div>
                </div>
            </div>
            <div class="header-right-user-det">
                <div class="user-prog-flex">
                    <div class="d-flex justify-content-center align-items-center text-white"></div>
                    <div class="header-profile"></div>
                </div>
            </div>
        </div>
    </header>
    <div class="setting-cls">
        <div class="tt-headers">

            <div class="top-headcls">
                <div class="training-label">
                    Employee Training Schedule
                </div>
                <h6>{{ $training_info->title }}</h6>
                <p>{{ $training_info->template->title ?? '' }} -> {{ $training_info->template->training_types->title ?? ''}}</p>
            </div>

        </div>

        <div class="head-cls">
            <div class="tt-description">{{ $training_info->description ?? '' }}</div>
            <div class="information_detail">
                <div>
                    <div class="room_detail"> <strong>Room:</strong> {{$training_info->training_type == 1 ? 'This is an Online Meeting' : $training_info->location?->parentLocation?->title . ' -> ' . $training_info->location?->title ?? ''}}</div>

                    <span>
                        <strong>Date & Time:</strong>{{ date('M d, Y', strtotime($training_info->scheduled_on)) ?? '' }}, {{ date('h:i a', strtotime($training_info->scheduled_from)) . ' - ' . date('h:i a', strtotime($training_info->scheduled_to)) ?? '' }}</span>
                </div>
                <div class="attendance_detail">
                    @if (!empty($is_series) && $series_index && $series_total)
                        <div class="enroll-series-day-label">Class {{ $series_index }} of {{ $series_total }}</div>
                    @endif
                    <span class="attendance-data">{{ $training_info->learners_count ?? '' }}/{{ $training_info->scheduled_capacity ?? '' }}</span>
                    <div class="tt-available-waiting-data">
                        <span class="tt-available-data">{{ $available }} Available</span>
                        <span class="tt-waiting-data">{{ $waiting ?? 0 }} Waitlist</span>
                    </div>
                </div>
            </div>

            @if (!empty($is_series) && ($series_meetings ?? collect())->count() > 1)
                <div class="public-series-box mb-3"
                    style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:12px 14px;box-shadow:0 1px 3px rgba(0,0,0,.04);">
                    <div class="d-flex align-items-center justify-content-between flex-wrap mb-2">
                        <h6 class="mb-0" style="font-size:15px;font-weight:700;">
                            Classes in Series
                            <span class="badge bg-secondary ms-1">{{ $series_meetings->count() }}</span>
                        </h6>
                    </div>
                    <div class="recurring-series-scroll"
                        style="display:flex;gap:10px;overflow-x:auto;padding:6px 2px 10px;">
                        @foreach ($series_meetings as $meeting)
                            @php
                                $isActive = !empty($meeting['is_current']);
                                $border = $isActive ? '#198754' : '#e5e7eb';
                                $background = $isActive ? '#eafaf1' : '#fff';
                                $dayColor = $isActive ? '#198754' : '#374151';
                            @endphp
                            <a href="{{ $meeting['url'] }}"
                                class="recurring-series-item {{ $isActive ? 'active' : '' }}"
                                aria-current="{{ $isActive ? 'true' : 'false' }}"
                                style="flex:0 0 auto;min-width:150px;border-radius:10px;padding:10px 12px;
                                       border:1px solid {{ $border }};background:{{ $background }};
                                       box-shadow:0 1px 2px rgba(0,0,0,.04);text-decoration:none;color:inherit;">
                                <div class="d-flex align-items-center justify-content-between mb-1" style="gap:8px;">
                                    <span style="font-size:12px;font-weight:700;color:{{ $dayColor }};">
                                        Day {{ $meeting['day'] }}
                                    </span>
                                    @if ($isActive)
                                        <span class="badge bg-success" style="font-size:10px;">Current</span>
                                    @elseif (!empty($meeting['is_last_occurrence']))
                                        <span class="badge bg-primary" style="font-size:10px;">Last</span>
                                    @endif
                                </div>
                                <div style="font-size:13.5px;font-weight:600;color:#111827;">
                                    {{ $meeting['date_display'] }}
                                </div>
                            </a>
                        @endforeach
                    </div>
                    <div class="reservation_show_button mt-1 mb-0">
                        <b>Note:</b> This class is a multi-day training course. Attendance are required to attend all scheduled training days.
                    </div>
                </div>
            @endif

            {{-- User Info --}}
            @if(!empty($training_learners) && $training_learners->count() > 0)
            <div class="learns-cls">
                <h6>Enrolled employees</h6>
                <div class="avatars-grid">

                    @foreach($training_learners as $index => $training_learner)
                    @if($training_learner->learners)

                    <div class="brand-div {{ $index >= 3 ? 'd-none extra-learner' : '' }}">
                        <div class="brand-icon">
                            <img src="{{ getProfileImage($training_learner->learners->profile_path, $training_learner->learners->name) }}" alt="">
                        </div>

                        <div class="brand-info table-hed-title">
                            <h6>{{ $training_learner->learners->name }}</h6>
                        </div>
                    </div>

                    @endif
                    @endforeach
                </div>
            </div>
            @endif


            @if($training_learners->count() > 3)
            <button type="button" class="toggle-learners-btn read-more-cls bntsize table-sm-btn big-btn scrom_add_save common-btn">
                Show More
            </button>
            @endif

            <div class="sss">
                @if (in_array($training_info->status, [4, 5]) || $training_info->isSeriesClosedForEnrollment())
                    <div class="text-end mt-2">
                        <button type="button" class="bntsize table-sm-btn big-btn scrom_add_save blackbg" disabled>
                            @if ($training_info->status == 4)
                                Canceled
                            @elseif ($training_info->status == 5)
                                Completed
                            @else
                                Enrollment Closed
                            @endif
                        </button>
                    </div>
                @else

                @auth
                    {{-- Authenticated user: show direct self-enroll button --}}
                    @php
                        $authEnrolled = !empty($auth_enrollment);
                        $authWaitlisted = !empty($auth_waitlisted);
                        $trainingOver = in_array($training_info->status, [4, 5]);
                    @endphp

                    @if ($trainingOver)
                        <div class="text-end mt-2">
                            <button type="button" class="bntsize table-sm-btn big-btn scrom_add_save blackbg" disabled>
                                {{ $training_info->status == 4 ? 'Canceled' : 'Completed' }}
                            </button>
                        </div>
                    @elseif ($authEnrolled)
                        <div class="text-end mt-2">
                            <button type="button" class="bntsize table-sm-btn big-btn scrom_add_save blackbg" disabled>
                                Self Enrolled
                            </button>
                        </div>
                    @elseif ($authWaitlisted)
                        <div class="text-end mt-2">
                            <button type="button" class="bntsize table-sm-btn big-btn scrom_add_save blackbg" disabled>
                                On Waitlist
                            </button>
                        </div>
                    @else
                        <div class="text-end mt-2">
                            <button type="button" class="bntsize table-sm-btn big-btn scrom_add_save blackbg"
                                id="authSelfEnrollBtn" data-id="{{ $training_info->id }}">
                                Self Enroll
                            </button>
                        </div>
                    @endif
                @else
                    {{-- Guest user: payroll ID form --}}
                    <form id="EnrollviaPayrollForm" enctype="multipart/form-data">
                        @csrf


                        <input type="hidden" name="schedule_id" value="{{ $training_info->id }}">

                        <div id="schedule_information"></div>

                        <div class="reservation_show_button">
                            <div class="reservation_button">
                                <b>Note:</b> Enter your Payroll ID to self-enroll in this session. If you are already
                                enrolled in the other session for this training, you will be prompted to transfer here.
                                Salaried employees and contractors must be logged in to transfer.
                            </div>
                            <a href="{{ route('login') }}" class="btn btn-outline-danger btn-sm table-sm-btn redbg mt-2">Login</a>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Payroll ID: <span>*</span></label>
                            <input type="text" class="form-control" name="payrollId" id="payrollID"
                                placeholder="Enter Payroll ID">
                        </div>

                        <div class="reservation_show_button">
                            <b>Note:</b> If the system does not recognize the Payroll ID, request your supervisor to add
                            it to the system.<br>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="bntsize table-sm-btn big-btn scrom_add_save blackbg"
                                id="submitBtn">Self Enroll</button>
                        </div>
                    </form>
                @endauth
                @endif
            </div>
        </div>
    </div>
    @include('layouts.page_footer')
</body>

<script src="{{ asset('js/jquery.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/flatpickr.min.js') }}"></script>
<script src="{{ asset('js/jquery.validate.min.js') }}"></script>
<script src="{{ asset('js/toastify.js') }}"></script>
<script src="{{ asset('js/select2.min.js') }}"></script>


@include('general_view.partials.payroll_action_script')

@guest
<script>
    let validator = initPayrollEnrollForm({
        onEnrollSuccess: function(response) {
            show_success(response.message);
            $('#payrollID').val('');
            validator.resetForm();
            setTimeout(function() {
                window.location.reload();
            }, 1500);
        },
        onTransferSuccess: function(response) {
            show_success(response.message);
            $('#payrollID').val('');
            validator.resetForm();
            setTimeout(function() {
                window.location.reload();
            }, 1500);
        }
    });
</script>
@endguest

@auth
<script>
    $(document).on('click', '#authSelfEnrollBtn', function () {
        const $btn = $(this);
        const scheduleId = $btn.data('id');
        const token = "{{ csrf_token() }}";

        setPayrollBtnLoading($btn, 'Checking...');

        $.ajax({
            url: "{{ route('general-enroll.checkPayrollAction') }}",
            method: 'POST',
            data: { _token: token, schedule_id: scheduleId },
            success: function (response) {
                resetPayrollBtn($btn, 'Self Enroll');

                if (!response.success) {
                    showPayrollSwalError(response.message);
                    return;
                }

                if (response.action === 'transfer') {
                    showTransferConfirm(response, function () {
                        setPayrollBtnLoading($btn, 'Transferring...');
                        $.ajax({
                            url: "{{ route('general-enroll.transfer') }}",
                            method: 'POST',
                            data: { _token: token, schedule_id: scheduleId },
                            success: function (res) {
                                resetPayrollBtn($btn, 'Self Enroll');
                                if (res.success) {
                                    show_success(res.message);
                                    setTimeout(function () { window.location.reload(); }, 1500);
                                } else {
                                    showPayrollSwalError(res.message);
                                }
                            },
                            error: function (xhr) {
                                resetPayrollBtn($btn, 'Self Enroll');
                                showPayrollSwalError(xhr.responseJSON?.message || 'Transfer could not be completed.');
                            }
                        });
                    });
                    return;
                }

                showEnrollConfirm(response, function () {
                    setPayrollBtnLoading($btn, 'Enrolling...');
                    $.ajax({
                        url: "{{ route('general-enroll.selfEnroll') }}",
                        method: 'POST',
                        data: { _token: token, schedule_id: scheduleId },
                        success: function (res) {
                            resetPayrollBtn($btn, 'Self Enroll');
                            if (res.success) {
                                show_success(res.message);
                                setTimeout(function () { window.location.reload(); }, 1500);
                            } else {
                                showPayrollSwalError(res.message);
                            }
                        },
                        error: function (xhr) {
                            resetPayrollBtn($btn, 'Self Enroll');
                            showPayrollSwalError(xhr.responseJSON?.message || 'Enrollment could not be completed.');
                        }
                    });
                }, true);
            },
            error: function () {
                resetPayrollBtn($btn, 'Self Enroll');
                showPayrollSwalError('Something went wrong while processing your request.');
            }
        });
    });
</script>
@endauth
<script>
    const primaryColor = getComputedStyle(document.documentElement).getPropertyValue('--primary-color').trim();
</script>
@include('layouts.partials.styled-flash-helpers')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const toggleBtn = document.querySelector('.toggle-learners-btn');
        const extraLearners = document.querySelectorAll('.extra-learner');

        if (toggleBtn) {

            toggleBtn.addEventListener('click', function() {

                extraLearners.forEach(function(item) {
                    item.classList.toggle('d-none');
                });

                toggleBtn.innerText =
                    toggleBtn.innerText === 'Show More' ?
                    'Show Less' :
                    'Show More';

            });

        }

    });
</script>

</html>
