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
                         <a href="{{ route('class_schedule.training_schedules', ['type' => 'training']) }}"
                             class="main-boxbg new-green-bg">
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
                         <a href="{{ route('class_schedule.training_schedules', ['type' => 'completed']) }}"
                             class="main-boxbg new-yellow-bg">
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
                         <a href="{{ route('class_schedule.training_schedules', ['type' => 'upcoming']) }}"
                             class="main-boxbg new-orange-bg">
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
                         <a href="{{ route('class_schedule.training_schedules', ['type' => 'cancelled']) }}"
                             class="main-boxbg new-black-bg">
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
     <div class="dash-resent-comp dashboard-resent-sec mb-4">
         <div class="wrapper">
             <div class="top-bar">
                 <h2 class="heading mb-0">Upcoming Schedule</h2>
                 @if (auth()->user()->can('add schedule'))
                     <div class="new-training ms-auto">
                         <a href="{{ route('class_schedule.create') }}" class="table-sm-btn big-btn bluebg">
                             <i class="ti ti-plus"></i>Schedule New Class
                         </a>
                     </div>
                 @endif
             </div>

             {{-- @foreach ($upcoming_trainings as $up_training)
                 <div class="training-item {{ training_box_class($up_training) }}"
                     style="background-color: {{ $up_training->template->training_types->color }};">
                     <!-- <div class="session-icon icon-purple"></div> -->
                     <div class="session-content">
                            <div class="session-info">
                                <div class="session-title">
                                    @if ($up_training->template->training_types->icon)
                                        <img src="{{ asset('storage/' . $up_training->template->training_types->icon) }}" />
                                    @endif
                                    <div class="cls-session-short-info">
                                    <h3>{{ $up_training->title }}
                                    </h3>
                                    <span class="training-type"><b>{{ $up_training->template->title }}</b> -> {{ $up_training->template->training_types->title }}</span>
                                    </div>

                                </div>
                            </div>

                         <div class="session-meta">
                             <span class="date"><i class="ti ti-calendar-time"></i>
                                 {{ date('M d, Y', strtotime($up_training->scheduled_on)) }}
                             </span>
                             <span class="time"><i class="ti ti-clock-hour-3"></i>
                                 {{ date('h:i A', strtotime($up_training->scheduled_from)) . '-' . date('h:i A', strtotime($up_training->scheduled_to)) }}
                             </span>

                             <span class="time"><i class="ti ti-user"></i>{{ $up_training->creator->name }}</span>
                             <span class="make"><i class="ti ti-map-pin"></i> {{ $up_training->location?->title }}</span>
                         </div>
                         <div class="learner-detail">
                             <!-- <h4>Learners :</h4> -->
                             <span>Capacity: <strong>{{ $up_training->scheduled_capacity }}</strong></span>
                             <span class="acc-colr">Accept:
                                 <strong>{{ $up_training->learners()->where('invitation_status', 2)->count() }}</strong></span>
                             <span class="ped-colr">Pending:
                                 <strong>{{ $up_training->learners()->where('invitation_status', 1)->count() }}</strong></span>
                             <span class="dec-colr">Decline:
                                 <strong>{{ $up_training->learners()->where('invitation_status', 3)->count() }}</strong></span>
                         </div>
                     </div>
                     <div class="session-status">
                         <div class="btn-group">
                             @if (auth()->user()->can('edit schedule') && $up_training->status == 1)
                                 <a href="{{ route('class_schedule.edit', $up_training->id) }}"
                                     class="btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg">Edit</a>
                             @endif
                             @if (auth()->user()->can('delete schedule') && $up_training->status == 1)
                                 <button class="btn btn-outline-danger btn-sm table-sm-btn blackbg deleteTraining"
                                     data-id="{{ $up_training->id }}">Delete</button>
                                 <button class="btn btn-outline-warning btn-sm table-sm-btn redbg cancelTraining"
                                     data-id="{{ $up_training->id }}">Cancel</button>
                             @endif
                             <a href="{{ route('class_schedule.show', $up_training->id) }}"
                                 class="btn btn-sm table-sm-btn btn-view"><i class="ti ti-eye"></i></a>

                         </div>
                     </div>
                 </div>
             @endforeach --}}


             <div class="upcoming-loader-box">
                 <div id="upcoming-loading-indicator" style="display:none;">
                     <div class="spinner-border text-primary" role="status">
                         <span class="visually-hidden">Loading...</span>
                     </div>
                 </div>
                 <div id="training-wrapper">
                     @include('training.partials.training_list', [
                         'upcoming_trainings' => $upcoming_trainings,
                     ])
                 </div>
             </div>

             <div class="text-center mt-3" @if (!$upcoming_trainings->hasMorePages()) style="display: none;" @endif>
                 <button id="loadMoreTraining" class="btn btn-outline-secondary btn-sm table-sm-btn big-btn bluebg mx-auto"
                     data-page="2">
                     Load More
                 </button>
             </div>

         </div>
     </div>
     <!-- Calendar -->
     <div class="calendar-container mb-4 learner-training-info common-card-container" id="calendarView">
         <div class="calendar-header">
             <div class="view-toggle">
                 <button id="calendar" class="toggle-btn active" onclick="showcalendar()">Calendar View</button>
                 <button id="list_show" class="toggle-btn" onclick="showView()">List View</button>
             </div>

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
                     {{-- <option value="1">Test Template</option> --}}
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
                         <!-- Parent -->
                         <option value="{{ $parent->id }}" data-capacity="{{ $parent->capacity }}"
                             data-description="{{ $parent->description }}" class="font-weight-bold"
                             data-parent="{{ $parent->id }}">
                             {{ $parent->title }}
                         </option>
                         <!-- Child -->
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
                 <select name="filter_recurring" id="filter_recurring" class="form-control select2"
                     onchange="loadData()" data-placeholder="Select Meeting Type">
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

         <div class="legend filter-box mt-0 mb-2">
             <label class="legend-item table-sm-btn round-border-btn orangebg" for="filterbtncheck1">
                 <input class="btn-check" type="checkbox" name="filter_status[]" id="filterbtncheck1"
                     value="1" onchange="loadData()">
                 <span>Scheduled</span>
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
         <div class="mb-3">
             <div class="note-box m-0">
                 <strong>Note: </strong>Use the Status filter with SELECT to allow multiple selections.
             </div>
         </div>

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
         </div>
         <div id="list_view" style="display: none;">
             <div class="wrappers">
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
     <div class="event-tooltip" id="eventTooltip"></div>

     <!-- Calendar Event Detail Modal -->
     <div class="modal fade" id="calendarEventModal" tabindex="-1" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable calender-event-detail-popup">
             <div class="modal-content">
                 <div class="modal-header">
                     <div class="mod-hed-flex">
                         <div class="mod-title-logo"><img
                                 src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                 alt=""></div>
                         <div class="modal-main-title">
                             <h5 class="modal-title" id="calEventTitle"></h5>
                             <span id="calEventSubtitle"></span>
                         </div>
                     </div>
                     <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                 </div>
                 <div class="modal-body position-relative">
                     <div id="calEventRecurringLabel" class="is_recurring cal-modal-tag" style="display:none;">Recurring Schedule</div>
                     <p id="calEventDescription" class="text-center text-muted small mb-3"></p>
                     <div class="cal-event-info-card p-3 rounded-3 mb-3 d-flex justify-content-between align-items-center">
                         <div>
                             <div class="mb-1"><strong>Room:</strong> <span id="calEventRoom"></span></div>
                             <div><strong>Date &amp; Time:</strong> <span id="calEventDateTime"></span></div>
                         </div>
                         <div class="text-end ms-3 flex-shrink-0">
                             <div class="cal-capacity-badge" id="calEventCapacityBadge"></div>
                             <div class="cal-capacity-counts">
                                 <div class="cal-available-text" id="calEventAvailable"></div>
                                 <div class="cal-available-text" id="calEventWaiting"></div>
                             </div>
                         </div>
                     </div>
                     <div id="calEventSeriesMeetings" class="mb-3" style="display:none;"></div>
                     <h6 class="fw-semibold mb-2">Enrolled employees</h6>
                     <div id="calEventEnrolledLoader" class="text-center py-2" style="display:none;">
                         <div class="spinner-border spinner-border-sm text-secondary" role="status"></div>
                     </div>
                     <div id="calEventEnrolled"></div>
                 </div>
                 <div class="modal-footer justify-content-between">
                     <button type="button" class="bntsize table-sm-btn big-btn blackbg " data-bs-dismiss="modal">Close</button>
                     <!-- <div class="d-flex gap-2"> -->
                         {{-- @can('edit schedule') --}}
                    <button id="calEventInviteBtn" class="bntsize invite-btn table-sm-btn big-btn blackbg ms-auto"
                        data-bs-dismiss="modal" style="display:none;">Invite</button>
                    {{-- @endcan --}}
                    <a href="#" id="calEventViewBtn" class="bntsize table-sm-btn big-btn bluebg">View Details</a>
                     <!-- </div> -->
                 </div>
             </div>
         </div>
     </div>

     <!-- Calendar Enroll Accept Modal -->
     <div class="modal fade" id="calEnrollAcceptModal" tabindex="-1" aria-hidden="true">
         <div class="modal-dialog modal-sm modal-dialog-centered">
             <div class="modal-content">
                 <div class="modal-header">
                     <div class="mod-hed-flex">
                         <div class="mod-title-logo"><img
                                 src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                 alt=""></div>
                         <div class="modal-main-title">
                             <h5 class="modal-title">Manage Learner Enrollment</h5>
                             <span>Update the learner's status for the scheduled training.</span>
                         </div>
                     </div>
                     <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                 </div>
                 <div class="modal-body text-center">
                     <p>Are you sure you want to <b>ACCEPT</b> this learner?</p>
                     <p class="text-muted small">This action will approve the learner.</p>
                 </div>
                 <div class="modal-footer">
                    <button type="button" class="btn btn-secondary table-sm-btn big-btn blackbg" data-bs-dismiss="modal">No</button>
                    <button type="button" class="btn btn-success table-sm-btn big-btn redbg" id="calEnrollConfirmAccept">Yes, Accept</button>
                 </div>
             </div>
         </div>
     </div>
     <!-- Calendar Enroll Remove Modal -->
     <div class="modal fade" id="calEnrollRemoveModal" tabindex="-1" aria-hidden="true">
         <div class="modal-dialog modal-sm modal-dialog-centered">
             <div class="modal-content">
                 <div class="modal-header">
                     <div class="mod-hed-flex">
                         <div class="mod-title-logo"><img
                                 src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                 alt=""></div>
                         <div class="modal-main-title">
                             <h5 class="modal-title">Manage Learner Enrollment</h5>
                             <span>Update the learner's status for the scheduled training.</span>
                         </div>
                     </div>
                     <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                 </div>
                 <div class="modal-body text-center">
                     <p>Are you sure you want to <b>Remove</b> this learner?</p>
                     <p class="text-muted small">This action will decline the learner.</p>
                 </div>
                 <div class="modal-footer">
                     <button type="button" class="btn btn-secondary table-sm-btn big-btn blackbg" data-bs-dismiss="modal">No</button>
                     <button type="button" class="btn btn-danger table-sm-btn big-btn redbg" id="calEnrollConfirmRemove">Yes, Remove</button>
                 </div>
             </div>
         </div>
     </div>

     <!-- My Training Calendar end here -->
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
                     <button type="button" class="btn-close close-invite-popup" data-bs-dismiss="modal"></button>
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
                                                         @foreach ($groups as $group)
                                                             <div class="card" data-id="{{ $group->id }}">
                                                                 <div class="card-body p-0">


                                                                     <h5 class="card-title">{{ $group->name }}</h5>
                                                                     <p class="card-text card-email">Learners:
                                                                         {{ $group->learners?->count() ?? 0 }}</p>
                                                                     <div class="checkboxcls">
                                                                         <input type="checkbox" class="pre-required-check"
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
                     <button type="button" class="table-sm-btn big-btn blackbg close-invite-popup"
                         data-bs-dismiss="modal">Close</button>
                     <button type="button" class="table-sm-btn big-btn bluebg" id="saveInvitation">Save
                         changes</button>
                     <div class="capacity-msg text-end error text-danger invalid-feedback" style="display: none;">Maximum
                         capacity reached</div>
                 </div>
             </div>
         </div>
     </div>

    <!-- Add/Edit Modal -->
    <div class="modal fade addlearner-popup" id="adminModal" tabindex="-1" aria-labelledby="adminModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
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
                                <h5 class="modal-title" id="adminModalLabel">Add Learner</h5>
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
                        <button type="submit" class="bntsize table-sm-btn big-btn redbg" id="submitBtn">Save</button>
                    </div>
                 </form>
             </div>
         </div>
     </div>

     <!-- Capacity Modal -->
     <div class="modal fade manage-capacity-popup" id="capacityModal" tabindex="-1"
         aria-labelledby="capacityModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
         <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
             <div class="modal-content">
                <form id="capacityForm">
                    <div class="modal-header">
                        <div class="mod-hed-flex">
                            <div class="mod-title-logo"><img
                                    src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                    alt="">
                            </div>
                            <div class="modal-main-title">
                                <h5 class="modal-title" id="capacityModalLabel">Manage Capacity</h5>
                                <span id="training-info"></span>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @csrf

                        <div class="status-strip">
                            <div class="status-item">
                                <span class="acc-colr">Accepted:</span>
                                <strong id="accepted-count">0</strong>
                            </div>

                            <span class="status-sep">·</span>

                            <div class="status-item">
                                <span class="ped-colr">Pending:</span>
                                <strong id="pending-count">1</strong>
                            </div>

                            <span class="status-sep">·</span>

                            <div class="status-item">
                                <span class="dec-colr">Declined:</span>
                                <strong id="declined-count">0</strong>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Capacity: </label>
                            <input type="text" name="capacity" id="training_capacity" class="form-control"
                                placeholder="Enter Capacity">
                            <span class="text-danger error-text capacity_error"></span>
                        </div>


                        <input type="hidden" name="current_page" id="current_page" value="">

                        <input type="hidden" name="capacity_schedule_id" id="capacity_schedule_id" value="">
                        <input type="hidden" name="current_capacity" value="">

                        <div class="note-box"> Note: You will be able to edit the capacity of the selected class schedule
                            here.</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="bntsize table-sm-btn big-btn blackbg" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="bntsize table-sm-btn big-btn redbg" id="submitBtncapacity">Save</button>
                    </div>
                </form>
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
 @endsection
 @section('script')
     <script>
         $(document).on('select2:open', function(e) {
             let selectElement = $(e.target); // Get the element that triggered the event
             //  console.log('Dropdown opened'); // Debugging log

             if (selectElement.parent().hasClass('report-selectbox')) {
                 selectElement.parent().addClass("select-box-border");
             }
             // selectElement.parent().addClass("select-box-border");
         });

         $(document).on('click', '#loadMoreTraining', function() {
             let btn = $(this);
             let page = btn.data('page');
             console.log(page);
             //  btn.prop('disabled', true).text('Loading...');
             let isReloadSpecificPage = btn.data('reload') || false;
             let ReloadPageNo = btn.data('reload-page') || false;

             $.ajax({
                 url: "{{ route('class_schedule.index') }}",
                 type: "GET",
                 data: {
                     page: page,
                     load_more_training: true
                 },

                 beforeSend: function() {
                     $('#training-wrapper').css('opacity', '0.5');
                     $('#upcoming-loading-indicator').show();
                     //  btn.prop('disabled', true).text('Loading...');
                 },

                 success: function(res) {

                     if (isReloadSpecificPage) {
                         let newPage = $(res.html); // incoming page block
                         let items = $('.training-item[data-page="' + page + '"]');

                         items.not(':first').remove(); // remove duplicates
                         items.first().replaceWith(newPage);

                     } else {
                         // load more
                         $('#training-wrapper').append(res.html);
                     }

                     if (!res.hasMore) {
                         btn.fadeOut();
                     } else {
                         page = parseInt(page) + 1;
                         btn.data('page', page);
                         //  btn.prop('disabled', false).html('Load More');
                     }

                     btn.data('reload', false);
                 },

                 complete: function() {
                     $('#training-wrapper').css('opacity', '1');
                     $('#upcoming-loading-indicator').hide();
                 }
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

             // fetch learners when page loads and initialize dual lists
             fetchLearners(1);
         });
         // Function to load data with filters
         function loadData(url = "{{ route('class_schedule.index') }}") {

             $.ajax({
                 url: url,
                 type: 'GET',
                 data: {
                     filter_template: $('select[name="filter_template"]').val() || '',
                     filter_location: $('select[name="filter_location"]').val() || '',
                     filter_recurring: $('select[name="filter_recurring"]').val() || 'all',
                     from_date: $('#from_date').val() || '',
                     to_date: $('#to_date').val() || '',
                     filter_is_draft: $('input[name="filter_is_draft"]:checked').val() || '',
                     instructors: $('select[name="instructors"]').val() || '',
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

         $(document).on('click', 'a.edit-btn[data-recurring="1"]', function(event) {
             event.preventDefault();
             let id = $(this).data('id');
             let fallbackUrl = $(this).attr('href');

             $.ajax({
                 url: "{{ route('training.iseditable', ':id') }}".replace(':id', id),
                 type: "POST",
                 data: {
                     _token: "{{ csrf_token() }}"
                 },
                 success: function(response) {
                     if (response.is_editable === true) {
                         window.location.href = response.edit_url || fallbackUrl;
                         return;
                     }

                     Swal.fire({
                         title: 'Edit Not Allowed',
                         html: response.message ||
                             'This recurring schedule cannot be edited because one or more learners have already been marked present in this series.',
                         icon: 'warning',
                         confirmButtonText: 'OK',
                         customClass: {
                             popup: 'my-custom-popup cust-pop-mess delete-popup-note',
                             title: 'my-custom-title',
                             confirmButton: 'btn btn-primary table-sm-btn big-btn blackbg',
                             icon: 'my-custom-icon swal2-warning'
                         }
                     });
                 },
                 error: function() {
                     show_error("Something went wrong.");
                 }
             });
         });

         $(document).on('click', '.deleteTraining', function(event) {
             let id = $(this).data('id');
             let $clickedBtn = $(this);
             let isRecurring = String($clickedBtn.data('recurring') || '') === '1';

             if (isRecurring) {
                 openSeriesActionPopup(id, 'delete', $clickedBtn);
                 return;
             }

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
                         // ? case 1: deletable ? show delete confirm
                         title = 'Are you sure?';
                         content = response.message;
                         btnName = 'Delete';
                         method = 'DELETE';
                         new_url = '{{ route('class_schedule.destroy', ':id') }}'.replace(
                             ':id',
                             id);
                     } else {
                         // ? case 2: not deletable ? cancel training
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
                                     let parent = $clickedBtn.parent();

                                     parent.find(".edit-btn")
                                         .hide(); // first sibling
                                     parent.find(".deleteTraining")
                                         .hide(); // second sibling
                                     parent.find(".cancelTraining")
                                         .hide();
                                     $clickedBtn.hide();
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
                                 loadData();
                                 show_success(res.message);
                                 $('#recurringDetailsModal').modal('hide');
                                 let parent = $clickedBtn.parent();
                                 parent.find('.edit-btn').hide();
                                 parent.find('.deleteTraining').hide();
                                 parent.find('.cancelTraining').hide();
                                 $clickedBtn.hide();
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

         $(document).on('click', '.revertTraining', function() {

             let id = $(this).data('id');
             //  alert(id);
             let $clickedBtn = $(this);
             let newStatus = 4; // Cancelled status

             Swal.fire({
                 title: 'Are you sure want to reschedule this training?',
                 html: 'All learners and instructors will be notified via email about the updated schedule.',
                 icon: 'warning',
                 showCancelButton: true,
                 confirmButtonText: 'Revert Training',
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
                         url: '{{ route('training.revert', ':id') }}'.replace(':id', id),
                         type: 'POST',
                         data: {
                             _token: '{{ csrf_token() }}'
                         },
                         success: function(response) {
                             if (response.success) {
                                 show_success(response.message);
                             } else {
                                 show_error(response.message);
                             }
                             loadData();
                             // Hide clicked cancel button

                             let parent = $clickedBtn.parent();

                             parent.find(".revertTraining").hide(); // first sibling
                             //  parent.find(".deleteTraining").hide(); // second sibling
                             $clickedBtn.hide();
                         }
                     });
                 }
             });
         });
     </script>

     <script>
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
                         recurringLabel.textContent = seriesLabel(event, 'Day');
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
                         @php
                             $isSchedulingRole = auth()
                                 ->user()
                                 ->hasRole(['super_admin', 'admin', 'scheduling_admin', 'scheduling_manager', 'scheduling_clerk']);
                         @endphp
                         @if ($isSchedulingRole || auth()->user()->can('update invitation')) //(auth()->user()->is_instructor ||
                             //  alert(event.status);
                             if (Number(event.status) !== 4 && Number(event.status) !== 5) {
                                 //  alert(event.status);
                                 showTrainingDetails(event);

                             } else {
                                 window.location.href = "{{ route('class_schedule.show', ':id') }}".replace(
                                     ':id', event.id);
                             }
                         @else
                             window.location.href = "{{ route('class_schedule.show', ':id') }}".replace(
                                 ':id', event.id);
                         @endif
                     });
                     dayElement.appendChild(eventElement);
                 });

                 if ('{{ auth()->user()->can('add schedule') }}') {
                     // Add "+" button for adding new training
                     const addBtn = document.createElement('button');
                     addBtn.className = 'add-training-btn';
                     addBtn.textContent = '+';
                     addBtn.onclick = (e) => {
                         e.stopPropagation();
                         addTrainingOnDate(dateStr);
                     };

                     dayElement.appendChild(addBtn);
                     //  dayElement.onclick = () => selectDate(dateStr);
                 }

                 grid.appendChild(dayElement);
             }
         }

         function addTrainingOnDate(dateStr) {
             const baseUrl = "{{ route('class_schedule.create') }}";
             window.location.href = `${baseUrl}?date=${encodeURIComponent(dateStr)}`;
         }

         // Build a "Day 1 of 2" / "Class 1 of 2" label for a recurring series occurrence.
         // Falls back to "Recurring Schedule" when position data is unavailable.
         function seriesLabel(event, word) {
             const index = Number(event.series_index);
             const total = Number(event.series_total);
             if (index > 0 && total > 0) {
                 return `${word} ${index} of ${total}`;
             }
             return 'Recurring Schedule';
         }

         let _calCurrentEvent = null;

         // Build the "Classes in Series" navigator for a recurring event.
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
                </div>
             `;
         }

         function showTrainingDetails(event) {
             _calCurrentEvent = event;
             const colors = ['#059669', '#0284c7', '#7c3aed', '#dc2626', '#d97706', '#0891b2', '#db2777'];

             $('#calEventTitle').text(event.title);
             $('#calEventSubtitle').text(`${event.template_title} ? ${event.training_type}`);
             const calEventIsRecurring = !!(Number(event.is_recurring) || Number(event.parent_schedule_id));
             $('#calEventRecurringLabel').text(seriesLabel(event, 'Class')).toggle(calEventIsRecurring);
             $('#calEventDescription').text(event.description || '');
             $('#calEventRoom').text(event.room || '-');
             $('#calEventDateTime').text(`${event.date_display}, ${event.time}`);
             $('#calEventCapacityBadge').text(`${event.total_learners_accepted}/${event.total_capactiy}`);
             $('#calEventAvailable').text(`${event.available} Available`);
             $('#calEventWaiting').text(`${event.waiting ?? 0} Waitlist`);
             $('#calEventViewBtn').attr('href', "{{ route('class_schedule.show', ':id') }}".replace(':id', event.id));
             $('#calEventInviteBtn').data('training-id', event.id).data('capacity', event.total_capactiy).toggle(event.type
                 .includes('add'));
             const seriesHtml = getSeriesMeetingsHtml(event);
             $('#calEventSeriesMeetings').html(seriesHtml).toggle(!!seriesHtml);
             $('#calEventEnrolled').empty();
             $('#calendarEventModal').modal('show');
             refreshCalendarPopupParticipants();
         }

         // Accept/Remove handlers for calendar popup enrolled employees
         $(document).on('click', '.cal-enroll-accept-btn', function() {
             const recordId = $(this).data('record-id');
             $('#calEnrollAcceptModal').attr('data-record-id', recordId).modal('show');
         });

         $(document).on('click', '.cal-enroll-remove-btn', function() {
             const recordId = $(this).data('record-id');
             $('#calEnrollRemoveModal').attr('data-record-id', recordId).modal('show');
         });

         $('#calEnrollConfirmAccept').on('click', function() {
             const recordId = $('#calEnrollAcceptModal').attr('data-record-id');
             calEnrollAction(recordId, 'accept', $(this), '#calEnrollAcceptModal');
         });

         $('#calEnrollConfirmRemove').on('click', function() {
             const recordId = $('#calEnrollRemoveModal').attr('data-record-id');
             calEnrollAction(recordId, 'reject', $(this), '#calEnrollRemoveModal');
         });

         function calEnrollAction(recordId, action, $btn, modalId) {
             const url = "{{ route('confirmation.update', ['recordId' => '_ID_']) }}".replace('_ID_', recordId);
             $btn.prop('disabled', true);
             $.ajax({
                 url: url,
                 method: 'POST',
                 data: {
                     _token: '{{ csrf_token() }}',
                     action: action
                 },
                 dataType: 'json',
                 success: res => {
                     $(modalId).modal('hide');
                     refreshCalendarPopupParticipants();
                 },
                 error: xhr => {
                     const msg = xhr.responseJSON?.message || 'An error occurred.';
                     alert(msg);
                 },
                 complete: () => $btn.prop('disabled', false)
             });
         }

         function refreshCalendarPopupParticipants() {
             if (!_calCurrentEvent) return;
             $('#calEventEnrolled').empty();
             $('#calEventEnrolledLoader').show();
             @php $canEditSchedule = auth()->user()->can('update invitation'); @endphp
             const canEdit = {{ $canEditSchedule ? 'true' : 'false' }};
             $.ajax({
                 url: "{{ route('training.get_participants', ':id') }}".replace(':id', _calCurrentEvent.id),
                 type: 'GET',
                 success: res => {
                     $('#calEventCapacityBadge').text(`${res.enrolled_count}/${res.total_capacity}`);
                     $('#calEventAvailable').text(`${res.available} Available`);
                     $('#calEventWaiting').text(`${res.waiting ?? 0} Waitlist`);

                     const html = (res.learners || []).map(l => {
                         // Row colour — mirrors training_view_list.blade.php logic
                         let rowClass = 'yellow-bg';
                         if (l.invitation_status == 2 && l.is_self_enrolled == 1) rowClass = 'purple-bg';
                         else if (l.invitation_status == 2) rowClass = 'green-bg';

                         // Status tag
                         let statusTag = '';
                         if (l.invitation_status == 2 && l.is_self_enrolled == 1) {
                             statusTag =
                                 `<span class="session-meta session-self-enroll">Self Enroll</span>`;
                         } else if (l.is_mandatory_attend == 1) {
                             statusTag =
                                 `<span class="session-meta session-mandatory">Mandatory Attendance</span>`;
                         } else if (l.invitation_status == 2) {
                             statusTag = `<span class="session-meta session-accepted">Enrolled</span>`;
                         } else if (l.invited_by) {
                             statusTag = `<span class="session-meta session-invited">Invited</span>`;
                         }

                         // Learner type badge — same class pattern as training_view_list: "badge {type_text_lowercased}"
                         const typeBadge = l.learner_type_text ?
                             `<div class="learner-type"><span class="badge ${l.learner_type_text.toLowerCase()}">${l.learner_type_text}</span></div>` :
                             '';

                         // Hourly employees show payroll ID; others show email
                         const contact = l.learner_type == 2 ?
                             `<i class="ti ti-id"></i> ${l.payroll_id || ''}` :
                             `<i class="ti ti-mail"></i> ${l.email || ''}`;

                         const actionBtns = canEdit ? `
                             <div class="session-status w-30p">
                                 <div class="btn-group flex-column gap-1">
                                     ${l.invitation_status != 2 ? `<button class="cal-enroll-accept-btn table-sm-btn greenbg" data-record-id="${l.pivot_record_id}">Accept</button>` : ''}
                                     <button class="cal-enroll-remove-btn table-sm-btn redbg" data-record-id="${l.pivot_record_id}">Remove</button>
                                 </div>
                             </div>` : '';

                         return `<div class="session-box mb-0 ${rowClass}">
                            <div class="event-details">
                             <div class="session-icon brand-icon">
                                 <img src="${l.profile_image}" alt="">
                             </div>
                             <div class="session-content">
                                 <h3 class="session-title">
                                    <span class="employnm">${l.name}</span> 
                                     ${typeBadge}
                                     ${statusTag}
                                 </h3>
                                 <div class="session-meta">
                                     <span>${contact}</span>
                                 </div>
                             </div>
                             </div>
                             ${actionBtns}
                         </div>`;
                     }).join('') || '<span class="text-muted small">No enrolled employees</span>';
                     $('#calEventEnrolled').html(html);
                 },
                 error: () => $('#calEventEnrolled').html(
                     '<span class="text-muted small">Could not load employees</span>'),
                 complete: () => $('#calEventEnrolledLoader').hide()
             });
         }

         $(document).on('click', '#calEventInviteBtn', () => $('#inviteModal').data('fromCal', true));
         $(document).on('click', '.close-invite-popup', function() {
             if ($('#inviteModal').data('fromCal')) {
                 //  alert('ddf');
                 $('#inviteModal').data('fromCal', false).modal('hide');
                 showTrainingDetails(_calCurrentEvent);
             }
         });

         function previousMonth() {
             currentDate.setMonth(currentDate.getMonth() - 1);
             generateCalendar();
         }

         function nextMonth() {
             currentDate.setMonth(currentDate.getMonth() + 1);
             generateCalendar();
         }

         function filterCalendar() {
             let $selectedOption = $('select[name="filter_location"] option:selected');
             let selectedRoomId = $selectedOption.val();
             let selectedTemplate = parseInt($('select[name="filter_template"] option:selected').val()) ?? 0;
             let selectedParentId = $selectedOption.data('parent');
             let selectedMeetingType = $('select[name="filter_recurring"]').val() || 'all';
             let selectedInstructor = $('select[name="instructors"]').val() || 'all';
             let fromDate = ($('#from_date').val() || '').trim();
             let toDate = ($('#to_date').val() || '').trim();
             let selectedStatuses = $('input[name="filter_status[]"]:checked').map(function() {
                 return String($(this).val());
             }).get();

             trainingEvents = trainingEventsOriginal.filter(event => {
                 if (!isEventVisibleToViewer(event)) return false;

                 // Room Filter
                 if (selectedRoomId !== "all" && selectedRoomId !== "") {

                     selectedRoomId = parseInt(selectedRoomId);
                     //  Parent selected ? show parent + all children
                     if (selectedRoomId == selectedParentId) {
                         if (
                             event.parent_room_id != selectedRoomId &&
                             event.room_id != selectedRoomId
                         ) return false;
                     }
                     //  Child selected ? show only that child
                     else {
                         if (event.room_id != selectedRoomId) return false;
                     }
                 }


                 // Template Filter
                 if (selectedTemplate !== 0 && selectedTemplate !== "") {
                     if (event.template_id !== selectedTemplate) return false;
                 }

                 // Meeting Type Filter
                 const isRecurringEvent = !!(Number(event.is_recurring) || Number(event.parent_schedule_id));
                 if (selectedMeetingType === 'recurring' && !isRecurringEvent) return false;
                 if (selectedMeetingType === 'single' && isRecurringEvent) return false;

                 // Instructor Filter
                 if (selectedInstructor && selectedInstructor !== 'all') {
                     const instructorId = parseInt(selectedInstructor, 10);
                     const eventInstructorIds = (event.instructor_ids || []).map(id => parseInt(id, 10));
                     if (!eventInstructorIds.includes(instructorId)) return false;
                 }

                 // From / To date Filter
                 if (fromDate && event.date && event.date < fromDate) return false;
                 if (toDate && event.date && event.date > toDate) return false;

                 // Status Filter (same rules as list view)
                 if (selectedStatuses.length) {
                     const isDraft = Number(event.is_draft) === 1;
                     const eventStatus = String(event.status);
                     const includesDraft = selectedStatuses.includes('6');

                     if (includesDraft) {
                         if (!selectedStatuses.includes(eventStatus) && !isDraft) return false;
                     } else {
                         if (isDraft || !selectedStatuses.includes(eventStatus)) return false;
                     }
                 }

                 return true; // event passes all filters
             });

             generateCalendar();
         }


         $('#filter_location, #filter_template, #filter_recurring, #instructors, #from_date, #to_date').on('change',
             function() {
                 filterCalendar();
             });

         $(document).on('change', 'input[name="filter_status[]"]', function() {
             filterCalendar();
         });



         function showTooltip(e) {
             const tooltip = document.getElementById('eventTooltip');
             const eventEl = e.currentTarget;
             const eventData = JSON.parse(eventEl.getAttribute('data-event'));
             const isRecurring = !!(Number(eventData.is_recurring) || Number(eventData.parent_schedule_id));
             const recurringHtml = isRecurring ?
                 `<div class="is_recurring cal-tooltip-recurring">${seriesLabel(eventData, 'Day')}</div>` :
                 '';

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
             filterCalendar();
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

             let learners = $('#selected_learners').val();
             let groups = $('#selected_groups').val();

             // Prepare data object
             let postData = {
                 _token: '{{ csrf_token() }}'
             };

             // Only add if not empty
             if (learners.length > 0) {
                 postData.learners = learners;
             }

             if (groups.length > 0) {
                 postData.groups = groups;
             }


             $.ajax({
                 url: `{{ route('training.store_participants', ':id') }}`.replace(':id', trainingId),
                 type: 'POST',
                 data: postData,
                 beforeSend: function() {
                     $('#saveInvitation').prop('disabled', true).text('Saving...');
                 },
                 success: function(res) {

                     if (res.status) {

                         // optional: update hidden inputs if needed
                         // Only update if exists

                         // if (learners.length > 0) {
                         //     $('#selected_learners').val(JSON.stringify(learners));
                         // }

                         // if (groups.length > 0) {
                         //     $('#selected_groups').val(JSON.stringify(groups));
                         // }

                         //  $('#inviteModal').modal('hide');

                         // optional toast
                         show_success(res.message || 'Saved successfully');

                         if ($('#inviteModal').data('fromCal')) {
                             $('#inviteModal').data('fromCal', false).modal('hide');
                             showTrainingDetails(_calCurrentEvent);
                         } else if (typeof loadData === 'function') {
                             loadData();
                         }
                     }
                 },
                 error: function(xhr) {

                     let msg = xhr.responseJSON?.message || 'Something went wrong';
                     show_error(msg);
                 },
                 complete: function() {
                     $('#saveInvitation').prop('disabled', false).text('Save');
                 }
             });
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
             let validator = $("#learnerForm").validate({
                 ignore: "#inline_company_name, #company_select",
                 rules: {
                     payroll_id: {
                         required: function() {
                             return $("#learnerForm input[name=learner_type]:checked").val() >
                                 0; // Required only if learner_id is empty
                         },
                         minlength: 6,
                         remote: {
                             url: "{{ route('check-payroll_id') }}", // Update this with your route to check email existence
                             type: "POST",
                             data: {
                                 payroll_id: function() {
                                     return $("#learnerForm input[name=payroll_id]").val();
                                 },
                                 learner_id: function() {
                                     return $("#learnerForm input[name=learner_id]")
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
                             return $("#learnerForm input[name=learner_type]:checked").val() !=
                                 2; // Required only if learner_id is empty
                         },
                         strictEmail: true,
                         remote: {
                             url: "{{ route('check-email') }}", // Update this with your route to check email existence
                             type: "POST",
                             data: {
                                 email: function() {
                                     return $("#learnerForm input[name=email]").val();
                                 },
                                 learner_id: function() {
                                     return $("#learnerForm input[name=learner_id]")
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
                             return $("#learnerForm input[name=learner_id]").val() ===
                                 ""; // Required only if learner_id is empty
                         },
                         passwordStrength: true,
                     },
                     password_confirmation: {
                         equalTo: "#learnerForm input[name=password]"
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
                     let reloadPage = $("#learnerForm").data('reload-page');
                     let user_id = $("#learnerForm").attr("data-id");
                     $('.error-text').text('');
                     let action = $("#learnerForm").attr("data-action");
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

                     $('#submitBtn').text('Loading...').prop('disabled', true);
                     $('#submitBtn').append(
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
                                 $('#adminModal').modal('hide');
                                 // users_table.ajax.reload();
                                 show_success(response.message);
                                 $('#submitBtn').text('Save').prop('disabled', false);
                                 $('#submitBtn').find('.spinner-border').remove();

                                 if (reloadPage) {
                                     $('#loadMoreTraining').data('page', reloadPage)
                                         .data('reload', true).trigger('click');
                                 } else {
                                     loadData();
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

                                 $('#submitBtn').text('Save').prop('disabled', false);
                                 $('#submitBtn').find('.spinner-border').remove();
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
                 if ($("#learnerForm").validate().element(this)) showPreview(this);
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

                 $('#learnerForm')[0].reset();

                 $('.error-text').text('');
                 $('#learner_id').val('');
                 $('#adminModalLabel').text('Add Learner');
                 $('#learnerForm').attr('data-action', 'create');
                 $('#learnerForm').attr('data-reload-page', $(this).closest('.training-item').attr(
                     'data-page'));
                 $('#submitBtn').text('Create');
                 validator.resetForm(); // Reset validation messages
                 $('.closephoto').show();
                 $('#PFUploadPhoto').val('');
                 $('#uploadzip-conv-browser img').attr('src', "");
                 $('#learnerForm').find(".is-invalid").removeClass("is-invalid");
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

                 $('#adminModal').modal('show');
             });

         });

         // display error of array in modal popup form
         function display_errors(errors) {
             $("#learnerForm .error-text").text('');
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

         $(document).on('click', '.openCapacity', function() {
             $('#capacityForm')[0].reset();
             let reload_page_no = $(this).closest('.training-item').attr('data-page');
             $('#current_page').val(reload_page_no);
             $('#capacityForm').find(".is-invalid").removeClass("is-invalid");
             $('#capacityModal').modal('show');

             $('#training-info').html(`<p> <strong>${$(this).data('title')}</strong>`);

             $('#accepted-count').text($(this).data('accepted'));
             $('#pending-count').text($(this).data('pending'));
             $('#declined-count').text($(this).data('decline'));
             $('input[name="current_capacity"]').val($(this).data('capacity'));
             $('input[name="capacity_schedule_id"]').val($(this).data('training-id'));
         });

         //  $.validator.addMethod("greaterThanCurrentCapacity", function(value, element) {
         //      let currentCapacity = parseInt($('input[name="current_capacity"]').val() || 0);
         //      let newCapacity = parseInt(value || 0);
         //      return newCapacity >= currentCapacity;
         //  }, "Capacity must be greater than current capacity");

         $(document).on('submit', '#capacityForm', function(e) {
             e.preventDefault();

             let trainingId = $('#capacity_schedule_id').val();
             let capacity = $('#training_capacity').val();
             let reload_page_no = $('#current_page').val();
             //  alert(reload_page_no);
             let accepted_count = parseInt($('#accepted-count').text() || 0);
             let currentCapacity = parseInt($('input[name="current_capacity"]').val() || 0);
             let newCapacity = parseInt(capacity || 0);
             // console.log(currentCapacity);
             // reset
             $('#training_capacity').removeClass('is-invalid');
             $('.capacity-error').remove();

             // validation
             if (!capacity) {
                 showError('The Capacity field is required');
                 return;
             }

             if (!/^\d+$/.test(capacity)) {
                 showError('Please enter a valid number');
                 return;
             }

             if (newCapacity < accepted_count) {
                 showError(
                     'You cannot set the capacity lower than the total number of accepted participants.'
                 );
                 return;
             }

             if (newCapacity < 1) {
                 showError(
                     'You cannot set the capacity lower than the total number of accepted and pending participants.'
                 );
                 return;
             }
             //  console.log(newCapacity >= currentCapacity);
             //  if (newCapacity > currentCapacity) {
             //      showError('Capacity must be greater than current capacity');
             //      return;
             //  }



             // loader
             $('#submitBtncapacity')
                 .prop('disabled', true)
                 .html('Loading... <span class="spinner-border spinner-border-sm ms-2"></span>');

             $.ajax({
                 url: `{{ route('training.update_capacity', ':id') }}`.replace(':id', trainingId),
                 type: 'POST',
                 data: {
                     scheduled_capacity: capacity,
                     _token: '{{ csrf_token() }}'
                 },

                 success: function(response) {
                     if (response.success) {
                         $('#capacityModal').modal('hide');
                         show_success(response.message);

                         if (reload_page_no) {
                             $('#loadMoreTraining')
                                 .data('page', reload_page_no)
                                 .data('reload', true)
                                 .trigger('click');
                         } else {
                             loadData();
                         }

                         $(`button[data-training-id="${trainingId}"]`)
                             .attr('data-capacity', capacity);
                     }
                 },

                 error: function(xhr) {
                     let msg = xhr.responseJSON?.message || 'Something went wrong';
                     show_error(msg);
                 },

                 complete: function() {
                     $('#submitBtncapacity')
                         .prop('disabled', false)
                         .text('Save');
                 }
             });

             function showError(msg) {
                 $('#training_capacity').addClass('is-invalid');
                 $('#training_capacity').after(
                     `<div class="invalid-feedback capacity-error">${msg}</div>`
                 );
             }
         });
     </script>
 @endsection
