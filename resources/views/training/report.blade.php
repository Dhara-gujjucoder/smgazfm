 @extends('layouts.module')

 @section('custom_style')
     <link href="{{ asset('css/training_scheduler.css') }}" rel="stylesheet">
     <link href="{{ asset('css/training_scheduler_responsive.css') }}" rel="stylesheet">
 @endsection
 @section('title')
     {{ $page_title }}
 @endsection

 @section('content')
    <!-- My Training Calendar starts here -->
    <div class="main-content">
        <div class="dashboard-big-box">
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="dash-top-boxs">
                        <a href="#" class="main-boxbg new-green-bg">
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
                        <a href="#" class="main-boxbg new-yellow-bg">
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
                        <a href="#" class="main-boxbg new-orange-bg">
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
                        <a href="" class="main-boxbg new-black-bg">
                            <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                            <div class="boxicon-round-cor"><i class="ti ti-circle-x2"></i></div>
                            <div class="coun-title-main">
                                <h3>{{ $cancelled_trainings_count }}</h3>
                                <div class="box-sib-title">Cancel</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Calendar -->
    <div class="mb-4 learner-training-info common-card-container">
        <div class="calendar-header training-report-info">
            <div class="view-toggle">
                <button id="list_show" class="toggle-btn active" onclick="showTrainings()">All Trainings</button>
                <button id="calendar" class="toggle-btn" onclick="showLearners()">All Learners</button>
            </div>
        </div>
        <div id="list_view" class="reports-page">
            <div class="wrappers">
                <div class="room-filter mb-4">
                    <div class="all-filter-group trainig-sec">
                        <label>Search:</label>
                        <input type="text" class="form-control d-block" name="training_search" value=""
                            placeholder="Search" onkeyup="loadData()">
                    </div>
                    <div class="all-filter-group">
                        <label><i class="ti ti-adjustments"></i> Filter By Class</label>
                        <select name="filter_template" id="filter_template" class="form-control select2"
                            onchange="loadData()" data-placeholder="Select Class">
                            <option value="all">All Class</option>
                            @foreach ($schedule_templates as $template)
                                <option value="{{ $template->id }}">{{ $template->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="all-filter-group">
                        <label><i class="ti ti-adjustments"></i> Filter by Instructor</label>
                        <select class="form-select select2" id="instructors" name="instructors" onchange="loadData()"
                            data-placeholder="Select Instructor">
                            <option value="all">All Instructors</option>
                            @foreach ($instructors as $instructor)
                                <option value="{{ $instructor->id }}">{{ $instructor->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="all-filter-group width-filter">
                        <label><i class="ti ti-adjustments"></i> Filter by Room</label>
                        <select name="filter_room" id="filter_room" class="form-control select2" onchange="loadData()"
                            data-placeholder="Select Room">
                            <option value="all">All Rooms</option>
                            {{-- @foreach ($rooms as $location)
                                <option value="{{ $location->id }}" data-capacity="{{ $scheduled_capacity }}"
                                    data-description="{{ $location->description }}">
                                    {{ $location->title }}</option>
                            @endforeach --}}

                            @foreach ($rooms as $parent)
                                <!-- Parent -->
                                <option value="{{ $parent->id }}" data-capacity="{{ $parent->capacity }}"
                                    data-description="{{ $parent->description }}" class="font-weight-bold">
                                    {{ $parent->title }}
                                </option>
                                @foreach ($parent->subLocations as $child)
                                    <!-- Child -->
                                    <option value="{{ $child->id }}" data-capacity="{{ $child->capacity }}"
                                        data-description="{{ $child->description }}">
                                        &nbsp;&nbsp;&nbsp;{{ $child->title }}
                                    </option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>
                    <div class="all-filter-group">
                        <label><i class="ti ti-adjustments"></i> Filter by Schedule Type</label>
                        <select name="filter_schedule_type" id="filter_schedule_type" class="form-control select2"
                            onchange="loadData()" data-placeholder="Select Schedule Type">
                            <option value="all">All Schedule Types</option>
                            <option value="single">Single Schedule</option>
                            <option value="recurring">Recurring Schedule</option>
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
                <div class="text-end mb-3">
                    <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="export_all_training_excel">
                        <i class="ti ti-file-export"></i> Export
                    </button>
                </div>
                <form action="" method="GET">
                    <div class="legend filter-box mt-0 mb-2">
                        {{-- <button type="button" class="table-sm-btn big-btn whiteborder-btn"
                            id="export_all_learners_excel">
                            <i class="ti ti-file-export"></i> Export
                        </button> --}}
                        <label class="legend-item table-sm-btn round-border-btn must-attend blackbg"
                            for="filterbtncheck7">
                            <input class="btn-check" type="checkbox" name="all_data_show" id="filterbtncheck7"
                                value="1">
                            <span>All </span>
                        </label>
                        {{-- <label class="legend-item table-sm-btn round-border-btn must-attend must_attend"
                            for="filterbtncheck6">
                            <input class="btn-check" type="checkbox" name="filter_is_must_attend" id="filterbtncheck6"
                                value="1">
                            <span>Must Attend </span>
                        </label> --}}
                        <label class="legend-item table-sm-btn round-border-btn orangebg" for="filterbtncheck1">
                            <input class="btn-check" type="checkbox" name="filter_status[]" id="filterbtncheck1"
                                value="1">
                            <span>Scheduled </span>
                        </label>
                        <label class="legend-item table-sm-btn round-border-btn greenbg" for="filterbtncheck2">
                            <input class="btn-check" type="checkbox" name="filter_status[]" id="filterbtncheck2"
                                value="5">
                            <span>Completed</span>
                        </label>
                        <label class="legend-item table-sm-btn round-border-btn redbg" for="filterbtncheck3">
                            <input class="btn-check" type="checkbox" name="filter_status[]" id="filterbtncheck3"
                                value="4">
                            <span>Cancelled</span>
                        </label>
                        <label class="legend-item table-sm-btn round-border-btn skybg" for="filterbtncheck5">
                            <input class="btn-check" type="checkbox" name="filter_is_due" id="filterbtncheck5"
                                value="1">
                            <span>Due</span>
                        </label>

                    </div>
                    <div class="mb-3">
                        <div class="note-box m-0">
                            <strong>Note: </strong>Use the Status filter with Select to allow multiple selections. The 'All'
                            and 'Must Attend' filters are automatically disabled when other statuses are selected.
                        </div>
                    </div>
                </form>
                <div id="loading-indicator" style="display:none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
                <div id="training-schedule-list" class="list_training">
                </div>
            </div>
        </div>
        <div id="learners_show" style="display: none;">

            <div id="learners_show">
                <div class="wrappers">
                    <div class="room-filter mb-4 learner_search">
                        <div class="all-filter-group">
                            <label>Search:</label>
                            <input type="text" class="form-control d-block" name="learner_search" value=""
                                placeholder="Search" onkeyup="loadlearnerData()">
                        </div>
                        <div class="all-filter-group d-none">
                            <label><i class="ti ti-adjustments"></i> Learner Type:</label>
                            <select name="learner_type" class="form-control select2" onchange="loadlearnerData()"
                                data-placeholder="Select Template">
                                <option value="all">All Type</option>
                                <option value="0">External Contractors</option>
                                <option value="1">Salaried Employees</option>
                                <option value="2">Hourly Employee</option>
                                <option value="3">Internal Contractors</option>
                            </select>
                        </div>
                        <div class="all-filter-group width-filter">
                            <label><i class="ti ti-adjustments"></i>Filter by Training Template</label>
                            <select name="template_id" id="TemplateId" class="form-control select2"
                                data-placeholder="Select Training Template" onchange="loadlearnerData()">
                                <option value="all">All Training Template </option>
                                @foreach ($schedule_templates as $template)
                                    <option value="{{ $template->id }}">{{ $template->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="all-filter-group width-filter">
                            <label><i class="ti ti-adjustments"></i>Filter by Site</label>
                            <select name="site_id" id="site_id" class="form-control select2"
                                data-placeholder="Select Site" onchange="loadlearnerData()">
                                <option value="all">All Sites </option>
                                @foreach ($rooms as $parent)
                                    <!-- Parent -->
                                    <option value="{{ $parent->id }}" data-capacity="{{ $parent->capacity }}"
                                        data-description="{{ $parent->description }}" class="font-weight-bold">
                                        {{ $parent->title }}
                                    </option>
                                    @foreach ($parent->subLocations as $child)
                                        <!-- Child -->
                                        <option value="{{ $child->id }}" data-capacity="{{ $child->capacity }}"
                                            data-description="{{ $child->description }}">
                                            &nbsp;&nbsp;&nbsp;{{ $child->title }}
                                        </option>
                                    @endforeach
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="text-end mb-2">
                        <button type="button" class="table-sm-btn big-btn whiteborder-btn"
                            id="export_all_learner_excel">
                            <i class="ti ti-file-export"></i> Export
                        </button>
                    </div>
                    <div id="loading-learner-indicator" class="learner-loader-indicator" style="display:none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                    <div id="training-learner-list" class="list_learner">
                    </div>
                </div>
            </div>
        </div>
        <div class="event-tooltip" id="eventTooltip"></div>
        <!-- My Training Calendar end here -->
    @endsection
    @section('script')
    <script>
        $(document).ready(function() {
            let allCheckbox = $("#filterbtncheck7"); // ALL checkbox
            let must_attend = $("#filterbtncheck6");
            let otherCheckboxes = $(
                " #filterbtncheck1, #filterbtncheck2, #filterbtncheck3, #filterbtncheck5"); //#filterbtncheck6,

            // When ALL is clicked
            allCheckbox.on("change", function() {
                if ($(this).is(":checked")) {
                    otherCheckboxes.prop("checked", false);
                    must_attend.prop("checked", false);
                }
            });

            // When must_attend is clicked
            must_attend.on("change", function() {
                if ($(this).is(":checked")) {
                    otherCheckboxes.prop("checked", false);
                    allCheckbox.prop("checked", false);
                }
            });

            // When any other filter is clicked
            otherCheckboxes.on("change", function() {
                if ($(this).is(":checked")) {
                    allCheckbox.prop("checked", false);
                    must_attend.prop("checked", false);
                }
            });

            // When any relevant checkbox is clicked — update states then call loadData once
            allCheckbox.add(must_attend).add(otherCheckboxes).on("change", function() {
                loadData(); // now the DOM reflects final state
            });


        });

        $(document).ready(function() {
            loadData();
        });
        $(".datepicker").flatpickr({
            enableTime: true,
            disableMobile: "true",
            dateFormat: "Y-m-d",
            enableTime: false,
        });

        // Function to load data with filters
        function loadData(url = "{{ route('training_report.index') }}", isExport = false) {
            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    all_data_show: $('input[name="all_data_show"]:checked').val() || '',
                    filter_is_draft: $('input[name="filter_is_draft"]:checked').val() || '',
                    filter_is_must_attend: $('input[name="filter_is_must_attend"]:checked').val() || '',
                    filter_is_due: $('input[name="filter_is_due"]:checked').val() || '',
                    training_search: $('input[name="training_search"]').val() || '',
                    filter_template: $('select[name="filter_template"]').val() || '',
                    instructors: $('select[name="instructors"]').val() || '',
                    filter_room: $('select[name="filter_room"]').val() || '',
                    filter_schedule_type: $('select[name="filter_schedule_type"]').val() || '',
                    from_date: $('input[name="from_date"]').val() || '',
                    to_date: $('input[name="to_date"]').val() || '',
                    isExport: isExport,
                    filter_status: $('input[name="filter_status[]"]:checked').map(function() {
                        return $(this).val();
                    }).get(), // send an array of selected statuses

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
        // Handle pagination click
        $(document).on('click', '#training-schedule-list .pagination a', function(e) {
            e.preventDefault();

            let url = $(this).attr('href');
            if (!url) return;

            loadData(url); //  pass the clicked URL to the function
        });

        function loadlearnerData(url = "{{ route('training_report.learners') }}", isLearnerExport = false) {
            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    isLearnerExport: isLearnerExport,
                    filter_is_draft: $('input[name="filter_is_draft"]:checked').val() || '',
                    learner_search: $('input[name="learner_search"]').val() || '',
                    instructors: $('select[name="instructors"]').val() || '',
                    learner_type: $('select[name="learner_type"]').val() || '',
                    template_id: $('select[name="template_id"]').val() || '',
                    site_id: $('select[name="site_id"]').val() || '',
                    filter_status: $('input[name="filter_status[]"]:checked').map(function() {
                        return $(this).val();
                    }).get(), // send an array of selected statuses

                },
                beforeSend: function() {
                    $('#training-learner-list').css('opacity', '0.5');
                    $('#loading-learner-indicator').show();
                },
                success: function(data) {
                    // Replace only the list section
                    $('#training-learner-list').html(data.html);
                    if (data.file_url) {
                        window.location.href = data.file_url;
                    }
                },
                complete: function() {
                    $('#training-learner-list').css('opacity', '1');
                    $('#loading-learner-indicator').hide();
                },
                error: function() {
                    alert('Something went wrong while loading data.');
                }
            });
        }

        $(document).on('click', '#training-learner-list .pagination a', function(e) {
            e.preventDefault();

            let url = $(this).attr('href');
            if (!url) return;

            loadlearnerData(url); //  pass the clicked URL to the function
        });

        // Handle select2 open event globally
        $(document).on('select2:open', function(e) {
            let selectElement = $(e.target); // Get the element that triggered the event
            console.log('Dropdown opened'); // Debugging log

            if (selectElement.parent().hasClass('report-selectbox')) {
                selectElement.parent().addClass("select-box-border");
            }
            // selectElement.parent().addClass("select-box-border");
        });

        $('#learners_show').hide();

        function showTrainings() {
            $('#learners_show').hide();
            $('#calendar').removeClass('active');

            $('#list_show').addClass('active');
            $('#list_view').show();
        }

        function showLearners() {
            $('#calendar').addClass('active');
            $('#learners_show').show();
            $('#list_show').removeClass('active');
            $('#list_view').hide();
            loadlearnerData();
        }

        $('#export_all_training_excel').on('click', function(e) {
            //  e.preventDefault();
            let isExport = true
            loadData("{{ route('training_report.index') }}", true);
        });
        $('.export_single_training_excel').on('click', function(e) {
            alert('yessssss');
        })

        $('#export_all_learner_excel').on('click', function(e) {
            //  e.preventDefault();
            let isLearnerExport = true
            loadlearnerData("{{ route('training_report.learners') }}", true);
        });

        $(document).on('click', '.pagination a', function(e) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: $("#training-schedule-list").offset().top
            }, 400);
        });
    </script>
    @endsection
