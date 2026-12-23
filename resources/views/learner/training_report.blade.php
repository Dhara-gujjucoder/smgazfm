@extends('layouts.main')
@section('custom_style')
    <!-- <link href="{{ asset('css/resources.css') }}" rel="stylesheet">
                                                                                                                                                                                                                                                            <link href="{{ asset('css/resources-responsive.css') }}" rel="stylesheet"> -->
    <link href="{{ asset('css/training_scheduler.css') }}" rel="stylesheet">
    <link href="{{ asset('css/training_scheduler_responsive.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endsection
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="main-content">
    {{-- <div class="learner-user-profile status-boxbg resources-module learner-info learner-report-box"> --}}
    <div
        class="learner-user-profile new-status-boxbg cls-learner-profile-box learner-report-box
            {{ learner_profile_box_color($certificate_status, $learner->hasRole('learner')) }}">
        <div class="profile_info">

            <div class="pro-box-flex mb-0">
                <div class="learner-pro-img"><img src="{{ getProfileImage($learner->profile_path, $learner->name) }}"
                        alt="{{ $learner->name }}"></div>
                <h6>{{ $learner->name }}</h6>

                {{-- <p>{{ $learner->email }}</p> --}}
                <span class="">
                    @if ($learner->learner_type == '2')
                        <i class="ti ti-id"></i>
                        {{ $learner->payroll_id }}
                    @else
                        <i class="ti ti-mail"></i>
                        {{ $learner->email }}
                    @endif
                </span>
            </div>
        </div>
        @php
            $all_trainings = $all_trainings->get();
            $total_count = $all_trainings->count();
            $schedule_count = $all_trainings->where('status', 1)->count();
            $overdue_count = $all_trainings->where('status', 3)->count();
            $closed_count = $all_trainings->where('status', 4)->count();
            $completed_count = $all_trainings->where('status', 5)->count();
        @endphp

        <div class="progress-cls quiz-cls">
            <div class="cources-cls">
                <div class="box-widht-50 left-chart">
                    <div class="chart-container">
                        <canvas id="ResponseTime" class="progress-canvas"></canvas>
                        <div class="chart-center-position">
                            <div class="chart-pers">{{ $total_count }}</div>
                            <div class="chart-cource">Trainings</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="status-cls">
                <h6>Training status</h6>
                <ul class="answer-cls">
                    <li>
                        <div class="cou-pro-color yellowcolorbg"></div>
                        <span><strong>{{ $schedule_count }}</strong> Scheduled</span>
                    </li>
                    <li>
                        <div class="cou-pro-color bg-danger"></div>
                        <span><strong>{{ $closed_count }}</strong> Cancelled</span>
                    </li>
                    <li>
                        <div class="cou-pro-color greencolorbg"></div>
                        <span><strong>{{ $completed_count }}</strong> Completed</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="reporting-box col-pl">
            <div class="cour-rep-flex">
                @php
                    $final_count = $total_count - $closed_count;
                    $percentage = $total_count > 0 && $final_count > 0 ? ($completed_count / $final_count) * 100 : 0;
                    $percentage = number_format($percentage, 2);
                @endphp
                <h2> {{ $percentage }} %</h2>
                <div class="ch-report"><span class="redbg">Total Attended</span></div>
            </div>
        </div>

        <div class="badge-grp ms-auto d-flex flex-column gap-2">
            @if ($learner->learner_type !== null)
                <span
                    class="badge d-none {{ strtolower($learner->learner_type_text) }}">{{ $learner->learner_type_text }}</span>
            @endif
        </div>
    </div>

    <div class="cls-learner-report">
        <ul>
            <li
                class="{{ request()->routeIs('learners.show') || request()->routeIs('learner.activity') ? 'cls-active' : '' }}">
                <a href="{{ route('learners.show', $learner->id) }}"><i class="ti ti-file-search"></i>Analysis</a>
            </li>
                {{-- <li class="{{ request()->routeIs('learner.training_report') ? 'cls-active' : '' }}">
                    <a href="{{ route('learner.training_report', $learner->id) }}"><i class="ti ti-file-analytics"></i>
                        Training Report</a>
                </li> --}}
                <li class="{{ request()->routeIs('learner.certificates') ? 'cls-active' : '' }}">
                    <a href="{{ route('learner.certificates', $learner->id) }}"><i class="ti ti-certificate"></i>
                        Certificates</a>
                </li>
                {{-- @if ($learner->learner_type != 2 || $learner->resource_document_learner()->exists())
                <li class="{{ request()->routeIs('learner.documents') ? 'cls-active' : '' }}">
                    <a href="{{ route('learner.documents', $learner->id) }}"><i class="ti ti-bookmarks"></i>
                        Documents</a>
                </li>
                @endif --}}
            <!-- @if ($learner->hasRole('learner'))

            @endif -->
        </ul>
    </div>

    <div class="material-section resources-section learner-training-info tra-boxshadownone">
        <div class="section-header border-0 mb-0">
            <div class="section-header-title">
                <h2 class="section-title mb-2">All class schedule</h2>
            </div>
            <div class="d-flex legend filter-box mt-0 mb-3 justify-content-end filter-sec">
                <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="export_all_learner_excel"><i
                        class="ti ti-file-export"></i> Export </button>
                <label class="legend-item table-sm-btn round-border-btn blackbg" for="filterbtncheck10">
                    <input class="btn-check" type="radio" name="filter_all" id="filterbtncheck10" checked>
                    <span>All ({{ $total_count }})</span>
                </label>
                <label class="legend-item table-sm-btn round-border-btn orangebg" for="filterbtncheck1">
                    <input class="btn-check" type="radio" name="filter_status[]" id="filterbtncheck1" value="1">
                    <span>Scheduled Training ({{ $schedule_count }})</span>
                </label>
                <!-- <label class="legend-item table-sm-btn round-border-btn skybg" for="filterbtncheck2">
                    <input class="btn-check" type="radio" name="filter_status[]" id="filterbtncheck2" value="3">
                    <span>Overdue Training ({{ $overdue_count }})</span>
                </label> -->
                <label class="legend-item table-sm-btn round-border-btn redbg" for="filterbtncheck3">
                    <input class="btn-check" type="radio" name="filter_status[]" id="filterbtncheck3" value="4">
                    <span>Cancelled Training ({{ $closed_count }})</span>
                </label>
                <label class="legend-item table-sm-btn round-border-btn greenbg" for="filterbtncheck4">
                    <input class="btn-check" type="radio" name="filter_status[]" id="filterbtncheck4" value="5">
                    <span>Completed Training ({{ $completed_count }})</span>
                </label>
            </div>
        </div>
        <div class="float-end note-box mt-0">
            <strong>Note: </strong>Use the Status filter with SELECT to allow a single selection.
        </div>

        <div class="room-filter">
            <div class="all-filter-group trainig-sec">
                <label>Search:</label>
                <input type="text" id="search" class="form-control  d-block" name="search"
                    placeholder="Search">
            </div>

            <div class="all-filter-group">
                <label><i class="ti ti-adjustments"></i> Filter By Class</label>
                <select name="filter_template[]" id="filter_template" class="form-control select2"
                    data-placeholder="Select Class">
                    <option value="0">Select Class</option>
                    @foreach ($schedule_templates as $template)
                        <option value="{{ $template->id }}">{{ $template->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="all-filter-group width-filter">
                <label><i class="ti ti-adjustments"></i> Filter by Room</label>
                <select name="filter_room[]" id="filter_room" class="form-control select2"
                    data-placeholder="Select Room">
                    <option value="0">Select Room</option>
                    {{-- @foreach ($rooms as $room)
                        <option value="{{ $room->id }}">{{ $room->title }}</option>
                    @endforeach --}}
                    @foreach ($rooms as $parent)
                        <!-- Parent -->
                        <option value="{{ $parent->id }}" class="font-weight-bold">
                            {{ $parent->title }}
                        </option>
                        @foreach ($parent->subLocations as $child)
                            <!-- Child -->
                            <option value="{{ $child->id }}">
                                &nbsp;&nbsp;&nbsp;{{ $child->title }}
                            </option>
                        @endforeach
                    @endforeach
                </select>
            </div>

            <div class="all-filter-group trainig-sec">
                <label>Select from date:</label>
                <input type="text" class="form-control d-block datepicker" name="from_date" id="from_date"
                    placeholder="Select Date">
            </div>

            <div class="all-filter-group trainig-sec">
                <label>Select to date:</label>
                <input type="text" class="form-control d-block datepicker" name="to_date" id="to_date"
                    placeholder="Select Date">
            </div>

            <div class="all-filter-group">
                <label><i class="ti ti-adjustments"></i>Filter by Status:</i></label>
                <select name="filter_invi_status[]" id="filter_invi_status" class="form-control select2"
                    data-placeholder="Select Status">
                    <option value="0">Select Status</option>
                    <option value="1">Pending</option>
                    <option value="2">Accepted</option>
                    <option value="3">Removed</option>
                    <option value="4">Self Enroll</option>
                </select>
            </div>
        </div>

        <div id="list_view" class="acknowled-status reports-page">
            <div class="wrappers">
                <div style="position: relative;" class="mt-4">
                    <div id="loading-indicator" style="display:none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                    <!-- Place below code in different file for dynamic purpose -->
                    <div id="training-schedule-list" class="list_training">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script src="{{ asset('js/chart.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    $(".datepicker").flatpickr({
        enableTime: true,
        disableMobile: "true",
        dateFormat: "Y-m-d",
        enableTime: false,
    });

    const Response = document.getElementById('ResponseTime');
    const ResponseTime = new Chart(Response, {
        type: 'doughnut',
        options: {
            cutout: '82%', // Keeps the ring thin
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            let labels = ['Scheduled', 'Overdue', 'Closed', 'Completed'];
                            let value = tooltipItem.raw;
                            return `${labels[tooltipItem.dataIndex]}: ${value}`;
                        }
                    }
                },
                legend: {
                    display: false // Hides the default legend if needed
                }
            }
        },
        data: {
            datasets: [{
                data: ["{{ $schedule_count }}", "{{ $overdue_count }}", "{{ $closed_count }}",
                    "{{ $completed_count }}"
                ],
                backgroundColor: [
                    'rgb(244, 161, 28)',
                    'rgb(0, 210, 248)',
                    'rgb(217, 45, 32)',
                    'rgb(22, 134, 83)',
                ],
                borderWidth: 1, // Slight border for a crisp look
                // hoverOffset: 20,
            }],
        }
    });

    $(document).ready(function() {
        $('input[name="filter_all"]').on('change', function() {
            if ($(this).is(':checked')) {
                $('input[name="filter_status[]"]').prop('checked', false);
            }
            loadData();
        });

        $('input[name="filter_status[]"]').on('change', function() {
            const anyChecked = $('input[name="filter_status[]"]:checked').length > 0;

            if (anyChecked) {
                $('input[name="filter_all"]').prop('checked', false);
            } else {
                $('input[name="filter_all"]').prop('checked', true);
            }
            loadData();
        });

        $('#search').on('keyup', function() {
            loadData();
        });

        $('#filter_template, #filter_room, #filter_invi_status').on('change', function() {
            loadData();
        });

        $('#from_date, #to_date').on('change', function() {
            loadData();
        });

        loadData();
    });

    function loadData(url = "{{ route('training_report_learner.show', $learner->id) }}", isLearnerExport = false) {

        $.ajax({
            url: url,
            type: 'GET',
            data: {
                filter_status: $('input[name="filter_status[]"]:checked').map(function() {
                    return $(this).val();
                }).get(), // send an array of selected statuses

                search: $('#search').val(),

                filter_template: $('#filter_template').val(),
                filter_room: $('#filter_room').val(),
                from_date: $('#from_date').val(),
                to_date: $('#to_date').val(),
                filter_invi_status: $('#filter_invi_status').val(),
                isLearnerExport: isLearnerExport,
                // type: 'learner_profile'
            },
            beforeSend: function() {
                $('#training-schedule-list').css('opacity', '0.5');
                $('#loading-indicator').show();
            },
            success: function(data) {
                // Replace only the list section
                $('#training-schedule-list').html(data.html);
                if (data.file_url) {
                    window.location.href = data.file_url;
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

    $(document).on('click', '#training-schedule-list .pagination a', function(e) {
        e.preventDefault();

        let url = $(this).attr('href');
        if (!url) return;

        loadData(url);
    });

    $('#export_all_learner_excel').on('click', function(e) {
        //  e.preventDefault();
        let isLearnerExport = true
        loadData("{{ route('training_report_learner.show', $learner->id) }}", true);
    });

    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        $('html, body').animate({
            scrollTop: $("#training-schedule-list").offset().top
        }, 400);
    });
</script>
@endsection
