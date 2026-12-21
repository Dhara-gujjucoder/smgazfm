@extends('layouts.module')

@section('custom_style')
    <link href="{{ asset('css/training_scheduler.css') }}" rel="stylesheet">
    <link href="{{ asset('css/training_scheduler_responsive.css') }}" rel="stylesheet">
@endsection

@section('content')
    {{-- <div class="backtopagelink mb-3">
        <a href="{{ route('class_schedule.index') }}" class="text-link-unline">
            <i class="ti ti-chevron-left"></i> Back to Class Schedule
        </a>
    </div> --}}

    

    <div class="main-content">
        <div class="dashboard-big-box">
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="dash-top-boxs">
                        <a href="{{ route('class_schedule.training_schedules', ['type' => 'training']) }}" class="main-boxbg new-green-bg">
                            <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                            <div class="boxicon-round-cor"><i class="ti ti-book"></i></div>
                            <div class="coun-title-main">
                                <h3>{{ $all_trainings_count }}</h3>
                                <div class="box-sib-title">Training</div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="dash-top-boxs ">
                        <a href="{{ route('class_schedule.training_schedules', ['type' => 'completed']) }}" class="main-boxbg new-yellow-bg">
                            <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                            <div class="boxicon-round-cor competed-box"><i class="ti ti-browser-check"></i></div>
                            <div class="coun-title-main">
                                <h3>{{ $completed_trainings_count }}</h3>
                                <div class="box-sib-title">Completed</div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="dash-top-boxs">
                        <a href="{{ route('class_schedule.training_schedules', ['type' => 'upcoming']) }}" class="main-boxbg new-orange-bg">
                            <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                            <div class="boxicon-round-cor"><i class="ti ti-rosette-discount-check"></i></div>
                            <div class="coun-title-main">
                                <h3>{{ $upcoming_trainings_count }}</h3>
                                <div class="box-sib-title">Upcoming</div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="dash-top-boxs ">
                        <a href="{{ route('class_schedule.training_schedules', ['type' => 'cancelled']) }}" class="main-boxbg new-black-bg">
                            <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                            <div class="boxicon-round-cor"><i class="ti ti-circle-x2"></i></div>
                            <div class="coun-title-main">
                                <h3>{{ $cancelled_trainings_count }}</h3>
                                <div class="box-sib-title">Cancelled</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="calendar-container active mb-4 learner-training-info common-card-container" id="calendarView">
        <div class="calendar-header">
            {{-- <div class="sett-main-title mb-3">
                <h5>{{ $page_heading }}</h5>
            </div> --}}
            <h2 class="heading mb-0">{{ $page_heading }}</h2>
            @if (auth()->user()->can('add schedule'))
                <div class="new-training ms-auto">
                    <a href="{{ route('class_schedule.create') }}" class="table-sm-btn big-btn bluebg">
                        <i class="ti ti-plus"></i>Schedule New Class
                    </a>
                </div>
            @endif
        </div>

        <div class="room-filter mb-4">
            <div class="all-filter-group">
                <label><i class="ti ti-adjustments"></i> Filter By Class</label>
                <select name="filter_template" id="filter_template" class="form-control select2" onchange="loadData()"
                    data-placeholder="Select Class">
                    <option value="0">All Class</option>
                    @foreach ($schedule_templates as $template)
                        <option value="{{ $template->id }}">{{ $template->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="all-filter-group width-filter">
                <label><i class="ti ti-adjustments"></i> Filter by Room</label>
                <select name="filter_location" id="filter_location" class="form-control select2" onchange="loadData()"
                    data-placeholder="Select Room">
                    <option value="all">All Rooms</option>
                    @foreach ($rooms as $parent)
                        <option value="{{ $parent->id }}" data-capacity="{{ $parent->capacity }}"
                            data-description="{{ $parent->description }}" class="font-weight-bold"
                            data-parent="{{ $parent->id }}">
                            {{ $parent->title }}
                        </option>
                        @foreach ($parent->subLocations as $child)
                            <option value="{{ $child->id }}" data-capacity="{{ $child->capacity }}"
                                data-description="{{ $child->description }}"
                                data-parent="{{ $child->primary_location_id }}">
                                &nbsp;&nbsp;&nbsp;{{ $child->title }}
                            </option>
                        @endforeach
                    @endforeach
                </select>
            </div>
            <div class="all-filter-group width-filter">
                <label><i class="ti ti-adjustments"></i> Filter by Meeting Type</label>
                <select name="filter_recurring" id="filter_recurring" class="form-control select2" onchange="loadData()"
                    data-placeholder="Select Meeting Type">
                    <option value="all">All Meetings</option>
                    <option value="recurring">Recurring Meeting</option>
                    <option value="single">Single Meeting</option>
                </select>
            </div>

            <div class="all-filter-group width-filter">
                <label><i class="ti ti-adjustments"></i> Filter by Instructor</label>
                <select class="form-select select2" id="instructors" name="instructors" onchange="loadData()"
                    data-placeholder="Select Instructor">
                    <option value="all">All Instructors</option>
                    @foreach ($instructors as $instructor)
                        <option value="{{ $instructor->id }}">{{ $instructor->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="all-filter-group trainig-sec">
                <label>Select from date:</label>
                <input type="text" class="form-control d-block datepicker" name="from_date" value=""
                    id="from_date" onchange="loadData()" placeholder="Select Date">
            </div>
            <div class="all-filter-group trainig-sec">
                <label>Select to date:</label>
                <input type="text" class="form-control d-block datepicker" name="to_date" value=""
                    id="to_date" onchange="loadData()" placeholder="Select Date">
            </div>
        </div>

        <div id="list_view">
            <div class="wrappers">
                @if(empty($hide_status_filters))
                    <form action="" method="GET">
                        <div class="legend filter-box mt-0 mb-2">
                            <label class="legend-item table-sm-btn round-border-btn orangebg" for="filterbtncheck1">
                                <input class="btn-check" type="checkbox" name="filter_status[]" id="filterbtncheck1"
                                    value="1" onchange="loadData()">
                                <span>Scheduled </span>
                            </label>
                            <label class="legend-item table-sm-btn round-border-btn greenbg" for="filterbtncheck2">
                                <input class="btn-check" type="checkbox" name="filter_status[]" id="filterbtncheck2"
                                    value="5" onchange="loadData()">
                                <span>Completed</span>
                            </label>
                            <label class="legend-item table-sm-btn round-border-btn redbg" for="filterbtncheck3">
                                <input class="btn-check" type="checkbox" name="filter_status[]" id="filterbtncheck3"
                                    value="4" onchange="loadData()">
                                <span>Cancelled</span>
                            </label>
                            <label class="legend-item table-sm-btn round-border-btn blackbg" for="filterbtncheck4">
                                <input class="btn-check" type="checkbox" name="filter_status[]" id="filterbtncheck4"
                                    value="6" onchange="loadData()">
                                <span>Draft</span>
                            </label>
                        </div>
                    </form>
                    <div class="mb-3">
                        <div class="note-box m-0">
                            <strong>Note: </strong>Use the Status filter with SELECT to allow multiple selections.
                        </div>
                    </div>
                @endif

                <div id="loading-indicator" style="display:none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
                <div id="training-schedule-list" class="list_training">
                </div>
            </div>
        </div>
    </div>

    @include('training.partials.schedule_list_modals')

    @if(!empty($is_learner_view))
        <form id="EnrollviaPayrollForm" style="display: none;">
            @csrf
            <input type="hidden" name="payrollId" value="{{ auth()->user()->payroll_id }}">
            <input type="hidden" name="schedule_id">
        </form>
    @endif
@endsection

@section('script')
<script>
    const scheduleBoxType = @json($schedule_type ?? 'training');
    let currentPageUrl = @json($ajax_route ?? route('class_schedule.index'));

    function loadData(url = @json($ajax_route ?? route('class_schedule.index'))) {
        currentPageUrl = url;
        $.ajax({
            url: url,
            type: 'GET',
            data: {
                box_type: scheduleBoxType,
                filter_template: $('select[name="filter_template"]').val() || '',
                filter_location: $('select[name="filter_location"]').val() || '',
                filter_recurring: $('select[name="filter_recurring"]').val() || 'all',
                from_date: $('#from_date').val() || '',
                to_date: $('#to_date').val() || '',
                instructors: $('select[name="instructors"]').val() || '',
                filter_status: $('input[name="filter_status[]"]:checked').map(function() {
                    return $(this).val();
                }).get(),
            },
            beforeSend: function() {
                $('#training-schedule-list').css('opacity', '0.5');
                $('#loading-indicator').show();
            },
            success: function(data) {
                $('#training-schedule-list').html(data.html);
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

    $(document).ready(function() {
        loadData();
        $(".datepicker").flatpickr({
            enableTime: false,
            disableMobile: "true",
            dateFormat: "Y-m-d",
        });
    });

    $(document).on('click', '#training-schedule-list .pagination a', function(e) {
        e.preventDefault();
        let url = $(this).attr('href');
        if (!url) return;
        loadData(url);
    });
</script>
@if(!empty($is_learner_view))
    @include('training.partials.learner_schedule_list_scripts')
    @include('general_view.partials.payroll_action_script')
@else
    @include('training.partials.schedule_list_scripts')
@endif
@endsection
