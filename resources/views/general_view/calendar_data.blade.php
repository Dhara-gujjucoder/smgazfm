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
   
</head>

<body class="general-calendar-body">
    <header class="header-bg-sec gc-page-header">
        <div class="header-flex">
            <div class="header-left-logo-title">
                <div class="header-logo ">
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

    <!-- Calendar -->
    <div class="calendar-general-view">
        <div class="calendar-container mb-4 learner-training-info general-calendar-view" id="calendarView">
            <div class="general-tab-filter">
                {{-- <div class="calendar-header">
                    <div class="view-toggle">
                        <button id="calendar" class="toggle-btn active" onclick="showcalendar()">Calendar View</button>
                        <!-- <button id="list_show" class="toggle-btn" onclick="showView()">List View</button> -->
                    </div>
                </div> --}}

                <div class="room-filter all-filter-width-full mb-4">
                    @if (request()->route('type') == 'allSchedule')
                        <div class="all-filter-group">
                            <label><i class="ti ti-adjustments"></i> Filter By Class</label>
                            <select name="filter_template" id="filter_template" class="form-control select2"
                                onchange="loadData()" data-placeholder="Select Class">
                                <option value="0">All Class</option>
                                {{-- <option value="1">Test Template</option> --}}
                                @foreach ($schedule_templates as $template)
                                    <option value="{{ $template->id }}">{{ $template->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="all-filter-group">
                        <label><i class="ti ti-adjustments"></i> Filter by Location</label>
                        <select name="filter_location" id="filter_location" class="form-control select2"
                            onchange="loadData()" data-placeholder="Select Location">
                            <option value="all">All Locations</option>
                            {{-- @foreach ($rooms as $location)
                                <option value="{{ $location->id }}" data-capacity="{{ $scheduled_capacity }}"
                                    data-description="{{ $location->description }}">{{ $location->title }}</option>
                            @endforeach --}}

                            @foreach ($rooms as $parent)
                                <!-- Parent -->
                                <option value="{{ $parent->id }}" data-capacity="{{ $parent->capacity }}"
                                    data-description="{{ $parent->description }}" class="font-weight-bold"
                                    data-parent="{{ $parent->id }}">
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

                    <div class="all-filter-group list_filters trainig-sec" style="display: none;">
                        <label>Select from date:</label>
                        <input type="text" class="form-control d-block datepicker" name="from_date" value=""
                            id="from_date" onchange="loadData()" placeholder="Select Date">
                    </div>
                    <div class="all-filter-group list_filters trainig-sec" style="display: none;">
                        <label>Select to date:</label>
                        <input type="text" class="form-control d-block datepicker" name="to_date" value=""
                            id="to_date" onchange="loadData()" placeholder="Select Date">
                    </div>
                </div>
            </div>


            {{-- <div class="room-filter mb-4">
                <label>Filter by Location:</label>
                <select class="filter-select" onchange="loadData()" name="filter_location">
                    <option value="">All Rooms</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}">{{ $room->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="room-filter mb-4">
                <label>Filter by Location:</label>
                <select class="filter-select" onchange="loadData()" name="filter_location">
                    <option value="">All Rooms</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}">{{ $room->title }}</option>
                    @endforeach
                </select>
            </div> --}}

            <div id="calendar_show">
                <div>
                    <div class="calendar-nav">
                        <button class="nav-btn" onclick="previousMonth()">‹</button>
                        <div class="calendar-month" id="currentMonth">July 2025</div>
                        <button class="nav-btn" onclick="nextMonth()">›</button>
                    </div>
                </div>
                <div class="calendar-grid" id="calendarGrid">
                    <div class="calendar-day-header">Sun</div>
                    <div class="calendar-day-header">Mon</div>
                    <div class="calendar-day-header">Tue</div>
                    <div class="calendar-day-header">Wed</div>
                    <div class="calendar-day-header">Thu</div>
                    <div class="calendar-day-header">Fri</div>
                    <div class="calendar-day-header">Sat</div>
                </div>

                <div class="legend">
                    <div class="legend-item">
                        <div class="legend-color compliance" style="background-color: #ff752c;"></div>
                        <span>Upcoming Schedule</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color compliance" style="background-color: #059669;"></div>
                        <span>Completed Schedule</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color compliance" style="background-color: #D92D20;"></div>
                        <span>Cancel Schedule</span>
                    </div>
                    {{-- <div class="legend-item">
                        <div class="legend-color compliance" style="background-color: #00d2f8;"></div>
                        <span>OverDue Schedule</span>
                    </div> --}}
                </div>


            </div>
            <div id="list_view" style="display: none;">
                <div class="wrappers">
                    <form action="" method="GET">
                        <div class="legend filter-box mt-0 mb-3 justify-content-end">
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
                    <div class="d-flex justify-content-end">
                        <div class="note-box">
                            <strong>Note: </strong>Use the Status filter with SELECT to allow multiple selections.
                        </div>
                    </div>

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

    </div>
    <div class="event-tooltip" id="eventTooltip"></div>

    <!-- My Training Calendar end here -->

    <!-- Enroll Via Payroll ID -->
    <div class="modal fade" id="EnrollModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
        aria-hidden="true">
        <div
            class="modal-dialog modal-dialog-scrollable modal-dialog-centered calandar-enroll-sec general-calendar-view">
            <div class="modal-content">
                <form id="EnrollviaPayrollForm" enctype="multipart/form-data">
                    <div class="modal-header">
                        <div class="mod-hed-flex">
                            <div class="mod-title-logo"><img
                                    src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                    alt="">
                            </div>
                            <div class="modal-main-title">
                                <h5 class="modal-title" id="adminModalLabel">Enroll Via Payroll ID</h5>
                                <span id="information">Manage Your Reservations.</span>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                            @csrf
                            <input type="hidden" name="schedule_id">

                            <div id="schedule_information"></div>

                            <div id="series_meetings_detail" style="display:none;"></div>

                            <div id="learners_detail"></div>

                            <div id="capacity_notice" class="reservation_show_button" style="display: none"></div>

                            <div class="reservation_show_button">
                                <b>Note:</b> Enter your Payroll ID to self-enroll. If you are already enrolled in the
                                other session for this training, you will be prompted to transfer to this session.
                                @guest
                                    <br>
                                    <a href="{{ route('login') }}" class="btn btn-outline-danger btn-sm table-sm-btn redbg mt-2">Login</a>
                                @endguest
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

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="bntsize table-sm-btn big-btn blackbg"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="bntsize table-sm-btn big-btn scrom_add_save redbg"
                            id="submitBtn">Self Enroll</button>
                    </div>
                </form>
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


<script>
    $('.select2').each(function() {
        let placeholderText = $(this).data('placeholder') ||
            'Select an option'; // Get placeholder dynamically
        $(this).select2({
            placeholder: placeholderText,
            // allowClear: true // Allows clearing the selection
        });
    });

    $(document).ready(function() {
        loadData();

        $(".datepicker").flatpickr({
            enableTime: true,
            disableMobile: "true",
            dateFormat: "Y-m-d",
            enableTime: false,
        });
    });
    // Function to load data with filters
    function loadData() {
        let type = window.location.pathname.split('/').pop();
        let baseUrl = "{{ route('general-calendar.view') }}";
        let fetchUrl = `${baseUrl}/${type}`;
        $.ajax({
            url: fetchUrl,
            type: 'GET',
            data: {
                filter_template: $('select[name="filter_template"]').val() || '',
                filter_location: $('select[name="filter_location"]').val() || '',
                from_date: $('#from_date').val() || '',
                to_date: $('#to_date').val() || '',
                filter_is_draft: $('input[name="filter_is_draft"]:checked').val() || '',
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


    $(document).on('click', '.deleteTraining', function(event) {
        let id = $(this).data('id');
        let $clickedBtn = $(this);
        let newStatus = 4; // Cancelled status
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
                    // ✔ case 1: deletable → show delete confirm
                    title = 'Are you sure?';
                    content = response.message;
                    btnName = 'Delete';
                    method = 'DELETE';
                    new_url = '{{ route('class_schedule.destroy', ':id') }}'.replace(':id', id);
                } else {
                    // ✔ case 2: not deletable → cancel training
                    title = 'Alert!';
                    content = response.message;
                    btnName = 'Cancel Training';
                    method = 'POST';
                    new_url =
                        "{{ route('training.cancel', ['id' => ':id']) }}"
                        .replace(':id', id);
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
                                loadData();
                                show_success(response.message);
                            }
                        });
                    }
                });
            },
            error: function(xhr) {
                show_error("Something went wrong.");
            }
        });
    });

    $(document).on('click', '.cancelTraining', function(event) {
        let id = $(this).data('id');
        let $clickedBtn = $(this);
        let newStatus = 4; // Cancelled status

        Swal.fire({
            title: 'Are you sure?',
            html: 'You won\'t be able to revert this!',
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
                    url: "{{ route('training.cancel', ['id' => ':id']) }}"
                        .replace(':id', id),
                    type: 'POST',
                    data: {
                        _method: 'POST',
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        loadData();
                        show_success(response.message);
                        // Hide clicked cancel button

                        let parent = $clickedBtn.parent();

                        parent.find(".edit-btn").hide(); // first sibling
                        parent.find(".deleteTraining").hide(); // second sibling
                        $clickedBtn.hide();
                    }
                });

            }
        });
    });
</script>

<script>
    $(document).on('select2:open', function(e) {
        let selectElement = $(e.target); // Get the element that triggered the event
        //  console.log('Dropdown opened'); // Debugging log

        if (selectElement.parent().hasClass('report-selectbox')) {
            selectElement.parent().addClass("select-box-border");
        }
        // selectElement.parent().addClass("select-box-border");
    });
    // Reinitialize Select2 inside any modal when it is shown
    $(document).on('shown.bs.modal', function(e) {
        const modal = $(e.target); // get only the modal being opened

        modal.find('.select2').each(function() {
            let placeholderText = $(this).data('placeholder') || 'Select an option';
            $(this).select2({
                width: '100%',
                dropdownParent: modal, // only modal-based selects
                placeholder: placeholderText,
            });
        });

    });

    let selectedCount = 3;
    let currentDate = new Date(); // July 2025
    let currentView = 'form';

    @php
        $canViewPrivateSchedules = auth()->check() && auth()->user()->hasAnyRole([
            'super_admin', 'admin', 'scheduling_admin', 'scheduling_manager', 'scheduling_clerk',
        ]);
    @endphp
    const canViewPrivateSchedules = @json($canViewPrivateSchedules);

    function isEventVisibleToViewer(event) {
        if (typeof event.visible_to_viewer !== 'undefined') {
            return !!event.visible_to_viewer;
        }
        if (!Number(event.is_private)) return true;
        return !!canViewPrivateSchedules;
    }

    const trainingEventsOriginal = (@json($trainingEvents) || []).filter(isEventVisibleToViewer);
    let trainingEvents = [...trainingEventsOriginal]; // active events

    const calendarView = document.getElementById('calendarView');
    calendarView.classList.add('active');
    generateCalendar();


    function generateCalendar() {
        const grid = document.getElementById('calendarGrid');
        const monthElement = document.getElementById('currentMonth');

        // Clear existing calendar days
        const existingDays = grid.querySelectorAll('.calendar-day');
        existingDays.forEach(day => day.remove());

        // Update month display
        const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];
        monthElement.textContent = `${monthNames[currentDate.getMonth()]} ${currentDate.getFullYear()}`;

        // Get first day of month and number of days
        const firstDay = new Date(currentDate.getFullYear(), currentDate.getMonth(), 1);
        const lastDay = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1, 0);
        const startDate = new Date(firstDay);
        startDate.setDate(startDate.getDate() - firstDay.getDay());

        // Generate 42 days (6 rows × 7 days)
        for (let i = 0; i < 42; i++) {
            const dayDate = new Date(startDate);
            dayDate.setDate(startDate.getDate() + i);

            const dayElement = document.createElement('div');
            dayElement.className = 'calendar-day';

            // Check if day is in current month
            if (dayDate.getMonth() !== currentDate.getMonth()) {
                dayElement.classList.add('other-month');
            }

            // Check if today
            const today = new Date();
            if (dayDate.toDateString() === today.toDateString()) {
                dayElement.classList.add('today');
            }

            // Add day number
            const dayNumber = document.createElement('div');
            dayNumber.className = 'day-number';
            dayNumber.textContent = dayDate.getDate();
            dayElement.appendChild(dayNumber);

            // Add training events for this day
            const dateStr = dayDate.toLocaleDateString('en-CA');
            const dayEvents = trainingEvents.filter(event => event.date === dateStr);

            dayEvents.forEach(event => {
                const eventElement = document.createElement('div');
                const isRecurring = !!(Number(event.is_recurring) || Number(event.parent_schedule_id));
                const isOnline = !!Number(event.is_online);
                const isPrivate = !!Number(event.is_private);
                eventElement.className = `training-event ${event.type} ${event.required_to_attend}${isRecurring || isOnline || isPrivate ? ' has-recurring-label' : ''}`;
                eventElement.style = event.style;
                eventElement.setAttribute('data-event', JSON.stringify(event));

                const titleSpan = document.createElement('span');
                titleSpan.className = 'training-event-title';
                titleSpan.textContent = event.title;
                eventElement.appendChild(titleSpan);

                if (isPrivate) {
                    const privateLabel = document.createElement('span');
                    privateLabel.className = 'cal-event-private-label';
                    privateLabel.textContent = 'Private';
                    eventElement.appendChild(privateLabel);
                }

                if (isRecurring) {
                    const recurringLabel = document.createElement('span');
                    recurringLabel.className = 'cal-event-recurring-label';
                    const index = Number(event.series_index);
                    const total = Number(event.series_total);
                    recurringLabel.textContent = (index > 0 && total > 0)
                        ? `Day ${index} of ${total}`
                        : 'Recurring Schedule';
                    eventElement.appendChild(recurringLabel);
                }

                if (isOnline) {
                    const onlineLabel = document.createElement('span');
                    onlineLabel.className = 'cal-event-online-label';
                    onlineLabel.textContent = 'Online';
                    eventElement.appendChild(onlineLabel);
                }

                eventElement.addEventListener('mouseenter', showTooltip);
                eventElement.addEventListener('mouseleave', hideTooltip);
                eventElement.addEventListener('click', (e) => {
                    e.stopPropagation();
                    openEnrollModalForEvent(event);
                });

                dayElement.appendChild(eventElement);
            });



            grid.appendChild(dayElement);


        }
    }

    function getScheduleHTML(event) {
        const index = Number(event.series_index);
        const total = Number(event.series_total);
        // Recurring series only — not bulk/single meetings.
        const seriesLabel = (event.is_series && index > 0 && total > 0)
            ? `<div class="enroll-series-day-label">Class ${index} of ${total}</div>`
            : '';

        return `
            <div class="title-cls">${event.description ?? ''}</div>
            <div class="information_detail">
                <div class="room_detail">
                    <strong>Room: ${event.room}</strong><br>
                    <span><strong>Date & Time:</strong> ${event.date_display}, ${event.time}</span>
                </div>
                <div class="attendance_detail">
                    ${seriesLabel}
                    <span class="attendance-data">
                        ${event.total_learners_accepted}/${event.total_capactiy}
                    </span>
                    <div class="tt-available-waiting-data">
                        <span class="tt-available-data">${event.available} Available</span>
                        <span class="tt-waiting-data">${event.waiting ?? 0} Waitlist</span>
                    </div>
                </div>
            </div>
        `;
    }

    function getLearnerHtml(event) {
        const learners = (event.training_learners || [])
            .filter(training_learner => training_learner.learners);

        if (learners.length === 0) {
            return '';
        }

        let html = `
            <div class="learns-cls">
                <h6>Enrolled employees</h6>
                <div class="avatars-grid user-list-cls">
        `;

        learners.forEach((training_learner, index) => {
            html += `
                <div class="brand-div ${index >= 3 ? 'd-none extra-learner' : ''}">
                    <div class="brand-icon">
                        <img src="${training_learner.learners.profile_image ?? ''}" alt="">
                    </div>
                    <div class="brand-info table-hed-title">
                        <h6>${training_learner.learners.name ?? ''}</h6>
                    </div>
                </div>
            `;
        });

        html += `
                </div>
            </div>
        `;

        if (learners.length > 3) {
            html += `
                <button type="button"
                    class="toggle-learners-btn read-more-cls bntsize table-sm-btn big-btn scrom_add_save common-btn">
                    Show More
                </button>
            `;
        }

        return html;
    }

    function getSeriesMeetingsHtml(event) {
        const meetings = event.series_meetings || [];
        if (!event.is_series || meetings.length < 2) {
            return '';
        }

        let cards = '';
        meetings.forEach((meeting) => {
            const isActive = Number(meeting.id) === Number(event.id);
            const border = isActive ? '#198754' : '#e5e7eb';
            const background = isActive ? '#eafaf1' : '#fff';
            const dayColor = isActive ? '#198754' : '#374151';
            let badge = '';
            if (isActive) {
                badge = '<span class="badge bg-success" style="font-size:10px;">Current</span>';
            } else if (Number(meeting.is_last_occurrence) === 1) {
                badge = '<span class="badge bg-primary" style="font-size:10px;">Last</span>';
            }

            cards += `
                <div class="recurring-series-item ${isActive ? 'active' : ''}"
                    aria-current="${isActive ? 'true' : 'false'}"
                    style="flex:0 0 auto;min-width:150px;border-radius:10px;padding:10px 12px;
                           border:1px solid ${border};background:${background};
                           box-shadow:0 1px 2px rgba(0,0,0,.04);">
                    <div class="d-flex align-items-center justify-content-between mb-1" style="gap:8px;">
                        <span style="font-size:12px;font-weight:700;color:${dayColor};">
                            Day ${meeting.day}
                        </span>
                        ${badge}
                    </div>
                    <div style="font-size:13.5px;font-weight:600;color:#111827;">
                        ${meeting.date_display}
                    </div>
                </div>
            `;
        });

        return `
            <div class="public-series-box mb-3" style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:12px 14px;box-shadow:0 1px 3px rgba(0,0,0,.04);">
                <div class="d-flex align-items-center justify-content-between flex-wrap mb-2">
                    <h6 class="mb-0" style="font-size:15px;font-weight:700;">
                        Classes in Series
                        <span class="badge bg-secondary ms-1">${meetings.length}</span>
                    </h6>
                </div>
                <div class="recurring-series-scroll"
                    style="display:flex;gap:10px;overflow-x:auto;padding:6px 2px 10px;">
                    ${cards}
                </div>
                <div class="reservation_show_button mt-1 mb-0">
                    <b>Note:</b> This class is a multi-day training course. Attendance are required to attend all scheduled training days.
                </div>
            </div>
        `;
    }

    function openEnrollModalForEvent(event) {
        if (!event) {
            return;
        }

        document.querySelector('#EnrollviaPayrollForm input[name="schedule_id"]').value = event.id;
        document.getElementById('adminModalLabel').innerHTML = `<b>${event.title}</b>`;
        document.getElementById('information').innerHTML =
            `<b>${event.template_title}</b> -> ${event.training_type}`;
        document.getElementById('schedule_information').innerHTML = getScheduleHTML(event);

        const seriesHtml = getSeriesMeetingsHtml(event);
        const seriesEl = document.getElementById('series_meetings_detail');
        seriesEl.innerHTML = seriesHtml;
        seriesEl.style.display = seriesHtml ? 'block' : 'none';

        document.getElementById('learners_detail').innerHTML = getLearnerHtml(event);
        document.getElementById('payrollID').value = '';

        const form = $('#EnrollviaPayrollForm');
        form.find('.is-invalid').removeClass('is-invalid');
        if (form.data('validator')) {
            form.validate().resetForm();
        }

        const modalEl = document.getElementById('EnrollModal');
        const existing = bootstrap.Modal.getInstance(modalEl);
        if (existing) {
            existing.show();
        } else {
            new bootstrap.Modal(modalEl).show();
        }
    }

    document.addEventListener('click', function(e) {

        if (e.target.classList.contains('toggle-learners-btn')) {

            const hiddenLearners = e.target
                .parentElement
                .querySelectorAll('.extra-learner');

            const isHidden = hiddenLearners[0]?.classList.contains('d-none');

            hiddenLearners.forEach(el => {
                el.classList.toggle('d-none');
            });

            e.target.textContent = isHidden ? 'Show Less' : 'Show More';
        }
    });

    function addTrainingOnDate(dateStr) {
        const baseUrl = "{{ route('class_schedule.create') }}";
        window.location.href = `${baseUrl}?date=${encodeURIComponent(dateStr)}`;
    }

    // function showTrainingDetails(event) {
    //     const baseUrl = "{{ route('class_schedule.show', ':id') }}".replace(':id', event.id);
    //     window.location.href = `${baseUrl}`;
    // }

    // function previousMonth() {
    //     currentDate.setMonth(currentDate.getMonth() - 1);
    //     generateCalendar();
    // }

    // function nextMonth() {
    //     currentDate.setMonth(currentDate.getMonth() + 1);
    //     generateCalendar();
    // }

    // Initialize boundaries
    const today = new Date();
    const minDate = new Date();
    minDate.setMonth(today.getMonth() - 3); // 3 months back

    const maxDate = new Date();
    maxDate.setMonth(today.getMonth() + 3); // 3 months forward

    function previousMonth() {
        // Check if moving back stays within the last 3 months
        const tempDate = new Date(currentDate);
        tempDate.setMonth(tempDate.getMonth() - 1);

        if (tempDate >= minDate) {
            currentDate.setMonth(currentDate.getMonth() - 1);
            generateCalendar();
            updateNavigationButtons()
        }
        /*else {
            alert("Cannot go back more than 3 months.");
        }*/
    }

    function nextMonth() {
        // Check if moving forward stays within the next 3 months
        const tempDate = new Date(currentDate);
        tempDate.setMonth(tempDate.getMonth() + 1);

        if (tempDate <= maxDate) {
            currentDate.setMonth(currentDate.getMonth() + 1);
            generateCalendar();
            updateNavigationButtons()
        }
        /*else {
            alert("Cannot go forward more than 3 months.");
        }*/
    }

    function updateNavigationButtons() {
        const navButtons = document.querySelectorAll('.calendar-nav .nav-btn');
        const prevBtn = navButtons[0];
        const nextBtn = navButtons[1];

        const prevCheck = new Date(currentDate);
        prevCheck.setMonth(prevCheck.getMonth() - 1);

        const nextCheck = new Date(currentDate);
        nextCheck.setMonth(nextCheck.getMonth() + 1);

        prevBtn.disabled = prevCheck < minDate;
        nextBtn.disabled = nextCheck > maxDate;
    }


    function filterCalendar() {
        let $selectedOption = $('select[name="filter_location"] option:selected');
        let selectedRoomId = $selectedOption.val();
        let selectedTemplate = parseInt($('select[name="filter_template"] option:selected').val()) ?? 0;
        let selectedParentId = $selectedOption.data('parent');
        trainingEvents = trainingEventsOriginal.filter(event => {
            if (!isEventVisibleToViewer(event)) return false;

            // Room Filter
            if (selectedRoomId !== "all" && selectedRoomId !== "") {

                selectedRoomId = parseInt(selectedRoomId);
                console.log('Selected Room ID:', selectedRoomId);
                console.log('Event Parent Room ID:', selectedParentId);
                console.log('Event Room ID:', event);
                //  Parent selected → show parent + all children
                if (selectedRoomId == selectedParentId) {
                    if (
                        event.parent_room_id != selectedRoomId &&
                        event.room_id != selectedRoomId
                    ) return false;
                }
                //  Child selected → show only that child
                else {
                    if (event.room_id != selectedRoomId) return false;
                }
            }


            console.log(selectedTemplate, event.template_id);
            // Template Filter
            if (selectedTemplate !== 0 && selectedTemplate !== "") {
                if (event.template_id !== selectedTemplate) return false;
            }

            return true; // event passes all filters
        });

        generateCalendar();
    }


    $('#filter_location, #filter_template').on('change', function() {
        filterCalendar();
    });

    function showTooltip(e) {
        const tooltip = document.getElementById('eventTooltip');
        const eventData = JSON.parse(e.currentTarget.getAttribute('data-event'));
        const isRecurring = !!(Number(eventData.is_recurring) || Number(eventData.parent_schedule_id));
        const index = Number(eventData.series_index);
        const total = Number(eventData.series_total);
        const seriesText = (index > 0 && total > 0)
            ? `Day ${index} of ${total}`
            : 'Recurring Schedule';
        const recurringHtml = isRecurring
            ? `<div class="is_recurring cal-tooltip-recurring">${seriesText}</div>`
            : '';

        const dateObj = new Date(eventData.date);
        const formattedDate = dateObj.toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric'
        }).replace(/,/g, '');

        tooltip.innerHTML = `
        <div class="event-tooltip-header">
            <h6>${eventData.template_title} -> ${eventData.training_type}</h6>
            ${recurringHtml}
        </div>
        <h7>${eventData.title}</h7>
            <span class="date-time-highlight"><strong>Date & Time:</strong> ${eventData.date_display}, ${eventData.time}</span><br>
            <div class="tt-description">${eventData.description}</div>
            <strong>Room:</strong> ${eventData.room}<br>
            <span class="attendance-data">${eventData.total_learners_accepted}/${eventData.total_capactiy}</span>
            <span class="tt-available-data">${eventData.available} Available</span>
            <span class="tt-waiting-data">${eventData.waiting ?? 0} Waitlist</span>
        `;

        tooltip.style.display = 'block';

        const tooltipRect = tooltip.getBoundingClientRect();
        const viewportWidth = window.innerWidth;
        const viewportHeight = window.innerHeight;

        let left = e.pageX + 12;
        let top = e.pageY + 12;

        /* ---------- LEFT / RIGHT SAFE ---------- */
        if (left + tooltipRect.width > viewportWidth) {
            left = e.pageX - tooltipRect.width - 12;
        }

        /* ---------- TOP / BOTTOM SAFE ---------- */
        if (top + tooltipRect.height > viewportHeight) {
            top = e.pageY - tooltipRect.height - 12;
        }

        tooltip.style.left = left + 'px';
        tooltip.style.top = top + 'px';
    }


    // function showTooltip(e) {
    //     const tooltip = document.getElementById('eventTooltip');
    //     const eventData = JSON.parse(e.target.getAttribute('data-event'));
    //     const dateObj = new Date(eventData.date);

    //     const formattedDate = dateObj.toLocaleDateString('en-US', {
    //         weekday: 'short',
    //         month: 'numeric',
    //         day: 'numeric'
    //     }).replace(/,/g, '');

    //     tooltip.innerHTML = `
    //     <h6>${eventData.title}</h6>
    //     <span class="date-time-highlight"><strong>Date & Time:</strong> ${formattedDate}, ${eventData.time}</span><br>
    //     <div class="tt-description">${eventData.description}</div>
    //     <strong>Room:</strong>${eventData.room}<br>
    //     <span class="attendance-data">${eventData.total_learners_accepted}/${eventData.total_capactiy}</span><span class="tt-available-data">${eventData.available} Available</span>
    // `;


    //     tooltip.style.display = 'block';
    //     tooltip.style.left = e.pageX + 10 + 'px';
    //     tooltip.style.top = e.pageY - 10 + 'px';
    // }

    function hideTooltip() {
        document.getElementById('eventTooltip').style.display = 'none';
    }

    // Initialize calendar on page load
    document.addEventListener('DOMContentLoaded', function() {
        generateCalendar();
    });
</script>

<script>
    function showcalendar() {
        $('#calendar').addClass('active');
        $('#calendar_show').show();

        $('#list_show').removeClass('active');
        $('#list_view').hide();
        $('.list_filters').hide();
        $(".datepicker").flatpickr({
            enableTime: true,
            disableMobile: "true",
            dateFormat: "Y-m-d",
            enableTime: false,
        });
    }

    function showView() {
        $('#calendar_show').hide();
        $('#calendar').removeClass('active');

        $('#list_show').addClass('active');
        $('#list_view').show();
        $('.list_filters').show();
        $(".datepicker").flatpickr({
            enableTime: true,
            disableMobile: "true",
            dateFormat: "Y-m-d",
            enableTime: false,
        });

    }

    /* Pagination scroll up */
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        // your AJAX load function here...
        // scroll to top of the container
        $('html, body').animate({
            scrollTop: $("#training-schedule-list").offset().top
        }, 400);
    });

</script>

@include('general_view.partials.payroll_action_script')

<script>
    let validator = initPayrollEnrollForm({
        onEnrollSuccess: function(response) {
            $('#EnrollModal').modal('hide');
            show_success(response.message);
            validator.resetForm();
            loadData();
            generateCalendar();
        },
        onTransferSuccess: function(response) {
            $('#EnrollModal').modal('hide');
            show_success(response.message);
            validator.resetForm();
            loadData();
            generateCalendar();
        }
    });

    $('#EnrollModal').on('hidden.bs.modal', function() {
        let form = $('#EnrollviaPayrollForm');
        form[0].reset();
        validator.resetForm();
        form.find('.is-invalid').removeClass('is-invalid');
    });
</script>

<script>
    const primaryColor = getComputedStyle(document.documentElement).getPropertyValue('--primary-color').trim();
</script>
@include('layouts.partials.styled-flash-helpers')

</html>
