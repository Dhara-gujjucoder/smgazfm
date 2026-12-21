 @extends('layouts.module')

 @section('custom_style')
     <link href="{{ asset('css/training_scheduler.css') }}" rel="stylesheet">
     <link href="{{ asset('css/training_scheduler_responsive.css') }}" rel="stylesheet">
     <style>
         .training-event.has-recurring-label {
             display: flex;
             flex-direction: column;
             gap: 4px;
             white-space: normal;
             line-height: 1.25;
             padding: 5px 6px 4px;
             overflow: hidden;
         }

         .training-event .training-event-title {
             display: -webkit-box;
             -webkit-line-clamp: 2;
             -webkit-box-orient: vertical;
             overflow: hidden;
             font-size: 11px;
             line-height: 1.25;
         }

         .cal-event-recurring-label,
         .cal-event-online-label,
         .cal-event-private-label {
             flex-shrink: 0;
             width: 100%;
             box-sizing: border-box;
             background: rgba(0, 0, 0, 0.55);
             color: #fff;
             padding: 3px 5px;
             border-radius: 10px;
             font-size: 9px;
             font-weight: 600;
             line-height: 1.2;
             text-align: center;
             white-space: nowrap;
             overflow: hidden;
             text-overflow: ellipsis;
             text-transform: capitalize;
             transition: background-color 0.2s ease, box-shadow 0.2s ease;
         }

         .cal-event-online-label {
             background: rgba(30, 90, 160, 0.75);
         }

         .cal-event-private-label {
             background: rgba(120, 40, 40, 0.7);
         }

         .training-event.has-recurring-label:hover .cal-event-recurring-label {
             background: rgba(0, 0, 0, 0.78);
             box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.35);
         }

         .training-event.has-recurring-label:hover .cal-event-online-label {
             background: rgba(30, 90, 160, 0.9);
             box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.35);
         }

         .training-event.has-recurring-label:hover .cal-event-private-label {
             background: rgba(120, 40, 40, 0.9);
             box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.35);
         }

         .event-tooltip .event-tooltip-header {
             display: flex;
             align-items: flex-start;
             justify-content: space-between;
             gap: 10px;
             margin-bottom: 7px;
             padding-bottom: 10px;
             border-bottom: 1px solid rgba(255, 255, 255, 0.2);
         }

         .event-tooltip .event-tooltip-header h6 {
             flex: 1;
             min-width: 0;
             margin-bottom: 0;
             padding-bottom: 0;
             border-bottom: none;
         }

         .event-tooltip .cal-tooltip-recurring {
             position: static;
             flex-shrink: 0;
             margin: 0;
             padding: 4px 10px;
             font-size: 11px;
             line-height: 1.2;
             border-radius: 20px;
             white-space: nowrap;
             background: rgba(0, 0, 0, 0.55);
             color: #fff;
             border: 1px solid rgba(255, 255, 255, 0.28);
             box-shadow: 0 1px 4px rgba(0, 0, 0, 0.28);
         }
     </style>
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
                         <a href="javascript:void(0);" class="main-boxbg new-orange-bg">
                             <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                             <div class="boxicon-round-cor"><i class="ti ti-book"></i></div>
                             <div class="coun-title-main">
                                 <h3>{{ $pending_count }}</h3>
                                 <div class="box-sib-title">Pending invitations</div>
                             </div>
                         </a>
                     </div>
                 </div>
                 <div class="col-md-6 col-lg-3">
                     <div class="dash-top-boxs">
                         <a href="javascript:void(0);" class="main-boxbg new-green-bg">
                             <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                             <div class="boxicon-round-cor"><i class="ti ti-rosette-discount-check"></i></div>
                             <div class="coun-title-main">
                                 <h3>{{ $accepted_count }}</h3>
                                 <div class="box-sib-title">Confirmed invitations</div>
                             </div>
                         </a>
                     </div>
                 </div>
                 <div class="col-md-6 col-lg-3">
                     <div class="dash-top-boxs">
                         <a href="javascript:void(0);" class="main-boxbg new-black-bg">
                             <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                             <div class="boxicon-round-cor competed-box"><i class="ti ti-browser-check"></i></div>
                             <div class="coun-title-main">
                                 <h3>{{ $completed_count }}</h3>
                                 <div class="box-sib-title">Completed</div>
                             </div>
                         </a>
                     </div>
                 </div>
                 <div class="col-md-6 col-lg-3">
                     <div class="dash-top-boxs ">
                         <a href="javascript:void(0);" class="main-boxbg new-red-bg">
                             <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                             <div class="boxicon-round-cor"><i class="ti ti-circle-x2"></i></div>
                             <div class="coun-title-main">
                                 <h3>{{ $cancel_count }}</h3>
                                 <div class="box-sib-title">Cancel</div>
                             </div>
                         </a>
                     </div>
                 </div>
             </div>
         </div>
     </div>

     <!-- Upcoming Training -->
     <div class="dash-resent-comp dashboard-resent-sec mb-4">
         <div class="wrapper">
             <div class="top-bar">
                 <h2 class="heading">Upcoming Schedule</h2>
             </div>
             @foreach ($upcoming_trainings as $up_training)
                 {{-- <div class="session-box yellow-bg {{ $up_training->required_to_attend == 1 ? 'required_training' : '' }}"> --}}
                 <div class="{{ training_box_class($up_training) }}"
                     style="background-color: {{ $up_training->template->training_types->color }};">
                     @if ($up_training->is_private || $up_training->is_recurring || $up_training->parent_schedule_id)
                         <div class="schedule-list-labels">
                             @if ($up_training->is_private)
                                 <div class="is_private">Private</div>
                             @endif
                             @if ($up_training->is_recurring || $up_training->parent_schedule_id)
                                 <div class="is_recurring">{{ $up_training->seriesDayLabel() }}</div>
                             @endif
                         </div>
                     @endif
                     <div class="session-content">
                         <div class="session-info">
                             <div class="session-title">
                                 @if ($up_training->template->training_types->icon)
                                     <img src="{{ asset('storage/' . $up_training->template->training_types->icon) }}" />
                                 @endif
                                 <div class="cls-session-short-info">
                                     <h3>{{ $up_training->title }}
                                     </h3>
                                     <span class="training-type"><b>{{ $up_training->template->title }}</b> ->
                                         {{ $up_training->template->training_types->title }}</span>
                                 </div>

                             </div>
                         </div>
                         <div class="session-meta">
                             <span class="date">
                                 <i
                                     class="ti ti-calendar-time"></i>{{ date('M d, Y', strtotime($up_training->scheduled_on)) }}
                             </span>

                             <span class="time">
                                 <i
                                     class="ti ti-clock-hour-3"></i>{{ date('h:i A', strtotime($up_training->scheduled_from)) }}
                                 - {{ date('h:i A', strtotime($up_training->scheduled_to)) }}
                             </span>
                             <span class="time"><i class="ti ti-user"></i>{{ $up_training->creator->name }}</span>
                             <span class="make">
                                 @if ($up_training->training_type == 2)
                                     <i class="{{ training_location_icon_class($up_training) }}"></i>
                                     <strong>{{ $up_training->location?->parentLocation?->title }}</strong> ->
                                     {{ $up_training->location?->title }}
                                 @else
                                     <i class="{{ training_location_icon_class($up_training) }}"></i> <strong>Online</strong>
                                 @endif
                             </span>
                         </div>
                     </div>
                     <div class="session-status">
                         <div class="btn-group">
                             @php
                                 $status = $up_training->myInvitation->first()?->invitation_status;
                                 $is_self_enrolled = $up_training->myInvitation->first()?->is_self_enrolled;
                                 $is_in_waiting_list = $up_training->myInvitation->first()?->is_in_waiting_list;
                             @endphp
                             @if (!$up_training->is_running && $up_training->acceptsNewLearners())
                                 @if ($status == 1 && $is_self_enrolled == 0)
                                     <button type="button"
                                         class="btn btn-outline-danger btn-sm table-sm-btn greenbg accept-btn"
                                         data-id="{{ $up_training->id }}">✓ Accept
                                     </button>

                                     <button type="button"
                                         class="deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg decline-btn"
                                         data-id="{{ $up_training->id }}">✕ Decline
                                     </button>
                                 @elseif (($status == 2 || $status == 3) && $is_self_enrolled == 0)
                                     @if ($status == 2)
                                         <button type="button"
                                             class="deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg decline-btn"
                                             data-id="{{ $up_training->id }}">✕ Decline
                                         </button>
                                         <button type="button"
                                             class="deleteCourse btn btn-outline-danger btn-sm table-sm-btn greenbg only-visible-btn">Accepted</button>
                                     @else
                                         <button type="button"
                                             class="deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg only-visible-btn">Declined</button>
                                         <button type="button"
                                             class="btn btn-outline-danger btn-sm table-sm-btn greenbg accept-btn"
                                             data-id="{{ $up_training->id }}">✓ Accept
                                         </button>
                                     @endif
                                 @elseif($is_self_enrolled == 0 && $is_in_waiting_list == 0)
                                     <button type="button"
                                         class="deleteCourse btn btn-sm table-sm-btn purplebg self-enroll-btn"
                                         data-room-id="{{ $up_training->room_id }}" data-id="{{ $up_training->id }}">Self
                                         Enroll</button>
                                 @else
                                     <button type="button" class="btn btn-sm table-sm-btn purplebg only-visible-btn"
                                         data-room-id="{{ $up_training->room_id }}" data-id="{{ $up_training->id }}">Self
                                         Enrolled</button>
                                 @endif
                             @elseif ($up_training->status == 4)
                                 <button type="button"
                                     class="btn btn-sm table-sm-btn redbg only-visible-btn">Canceled</button>
                             @elseif ($up_training->status == 5 || $up_training->isSeriesClosedForEnrollment())
                                 <button type="button"
                                     class="btn btn-sm table-sm-btn completedbg only-visible-btn">{{ $up_training->status == 5 ? 'Completed' : 'Enrollment Closed' }}</button>
                             @endif

                             @if ($up_training->is_recurring || $up_training->parent_schedule_id)
                                 <button class="btn btn-outline-info btn-sm table-sm-btn skybluebg view-recurring-btn"
                                     data-id="{{ $up_training->id }}"><i class="ti ti-repeat"></i> Recurring</button>
                             @endif

                             <a href="{{ route('class_schedule.show', $up_training->id) }}"
                                 class="btn btn-sm table-sm-btn btn-view"><i class="ti ti-eye"></i></a>
                         </div>
                     </div>
                 </div>
             @endforeach
             @if ($upcoming_trainings->isEmpty())
                 <div class="col-12">
                     <div class="text-center w-100 p-2">
                         <img src="{{ asset(Config::get('custom.no_data_image')) }}">
                         <div class="text-center w-100 p-2 message-text">No Upcoming Schedule found.</div>
                     </div>
                 </div>
             @endif
         </div>
     </div>
     <div class="calendar-container learner-training-info common-card-container mb-4" id="calendarView">
         <div class="calendar-header">
             <div class="view-toggle">
                 <button id="calendar" class="toggle-btn active" onclick="showcalendar()">Calendar View</button>
                 <button id="list_show" class="toggle-btn" onclick="showView()">List View</button>
             </div>

             {{-- <div class="room-filter">
                 <label>Filter by Room:</label>
                 <select class="filter-select" onchange="loadData()" name="filter_location">
                     <option value="">All Rooms</option>
                     @foreach ($rooms as $room)
                         <option value="{{ $room->id }}">{{ $room->title }}</option>
                     @endforeach
                 </select>
             </div> --}}
         </div>


         <!-- Calendar -->
         <div class="room-filter mb-4">
             {{-- <div class="all-filter-group trainig-sec">
                     <label>Search:</label>
                     <input type="text" class="form-control d-block" name="training_search" value=""
                         placeholder="Search" onkeyup="loadData()">
                 </div> --}}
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
                     {{-- @foreach ($rooms as $location)
                         <option value="{{ $location->id }}" data-capacity="{{ $scheduled_capacity }}"
                             data-description="{{ $location->description }}">
                             {{ $location->title }}</option>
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
             <div class="all-filter-group width-filter">
                 <label><i class="ti ti-adjustments"></i> Filter by Meeting Type</label>
                 <select name="filter_recurring" id="filter_recurring" class="form-control select2" onchange="loadData()"
                     data-placeholder="Select Meeting Type">
                     <option value="all">All Meetings</option>
                     <option value="recurring">Recurring Meeting</option>
                     <option value="single">Single Meeting</option>
                 </select>
             </div>
             <div class="all-filter-group trainig-sec listing_filter" style="display: none;">
                 <label>Select from date:</label>
                 <input type="text" class="form-control d-block datepicker" name="from_date" value=""
                     id="from_date" onchange="loadData()" placeholder="Select Date">
             </div>
             <div class="all-filter-group trainig-sec listing_filter" style="display: none;">
                 <label>Select to date:</label>
                 <input type="text" class="form-control d-block datepicker" name="to_date" value=""
                     id="to_date" onchange="loadData()" placeholder="Select Date">
             </div>
             <div class="all-filter-group listing_filter" style="display: none;">
                 <label><i class="ti ti-adjustments"></i>Filter by Status:</i></label>
                 <select name="filter_invi_status[]" id="filter_invi_status" class="form-control select2"
                     onchange="loadData()" data-placeholder="Select Status">
                     <option value="0">Select Status</option>
                     <option value="1">Pending</option>
                     <option value="2">Accepted</option>
                     <option value="3">Declined</option> Removed/Declined
                     <option value="4">Self Enroll</option>
                 </select>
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

             <div class="legend">
                 <div class="legend">
                     <div class="legend-item">
                         <div class="legend-color technical" style="background-color: #ff752c;"></div>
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
                         <div class="legend-color compliance" style="background-color: #7c3aed;"></div>
                         <span>Sefl Enrolled</span>
                     </div> --}}
                 </div>
             </div>
         </div>

         <div id="list_view" style="display: none;">


             <div class="wrappers">
                 <div class="text-end mb-3">
                     <button type="button" class="table-sm-btn big-btn whiteborder-btn"
                         id="export_auth_learner_training_excel">
                         <i class="ti ti-file-export"></i> Export
                     </button>
                 </div>
                 <div class="legend filter-box mt-0 mb-2">
                     <label class="legend-item table-sm-btn round-border-btn greenbg">
                         <input class="btn-check" type="radio" name="filter_status[]" value="all"
                             onchange="loadData()">
                         <span>All ({{ $all_count }})</span>
                     </label>
                     {{-- <label class="legend-item table-sm-btn round-border-btn greenbg">
                            <input class="btn-check" type="radio" name="filter_status[]" value="2"
                                onchange="loadData()">
                            <span>Accepted ({{ $accepted_count }})</span>
                        </label>
                        <label class="legend-item table-sm-btn round-border-btn redbg">
                            <input class="btn-check" type="radio" name="filter_status[]" value="3"
                                onchange="loadData()">
                            <span>Decline ({{ $rejected_count }})</span> <!--Decline means Rejected -->
                        </label>
                        <label class="legend-item table-sm-btn round-border-btn orangebg">
                            <input class="btn-check" type="radio" name="filter_status[]" value="1"
                                onchange="loadData()">
                            <span>Pending ({{ $pending_count }})</span>
                        </label>
                        <label class="legend-item table-sm-btn round-border-btn redbg">
                            <input class="btn-check" type="radio" name="filter_status[]" value="8"
                                onchange="loadData()">
                            <span>Cancel ({{ $cancel_count }})</span>
                        </label>
                        <label class="legend-item table-sm-btn round-border-btn completedbg">
                            <input class="btn-check" type="radio" name="filter_status[]" value="9"
                                onchange="loadData()">
                            <span>Completed ({{ $completed_count }})</span>
                        </label>
                        <label class="legend-item table-sm-btn round-border-btn purplebg">
                            <input class="btn-check" type="radio" name="filter_status[]" value="4"
                                onchange="loadData()">
                            <span>Self Enroll ({{ $self_enroll_count }})</span>
                        </label>
                        <label class="legend-item table-sm-btn round-border-btn blackbg">
                            <input class="btn-check" type="radio" name="filter_status[]" value="5"
                                onchange="loadData()">
                            <span>Running ({{ $running_count }})</span>
                     </label> --}}

                     <label class="legend-item table-sm-btn round-border-btn lightbluebg">
                         <input class="btn-check" type="radio" name="filter_status[]" value="6"
                             onchange="loadData()">
                         <span>My Trainings ({{ $my_training_count }})</span>
                     </label>
                     <label class="legend-item table-sm-btn round-border-btn orangebg">
                         <input class="btn-check" type="radio" name="filter_status[]" value="7"
                             onchange="loadData()">
                         <span>Other Trainings ({{ $other_training_count }})</span>
                     </label>
                 </div>
                 <div class="mb-3">
                     <div class="note-box m-0">
                         <strong>Note: </strong>Use the Status filter with SELECT to allow a single selection.
                     </div>
                 </div>

                 <div id="loading-indicator" style="display:none;">
                     <div class="spinner-border text-primary" role="status">
                         <span class="visually-hidden">Loading...</span>
                     </div>
                 </div>
                 <div id="training-schedule-list" class="training-schedule-list-hight-adjest"></div>
             </div>
         </div>
     </div> 

     <div class="event-tooltip" id="eventTooltip"></div>

     <form id="EnrollviaPayrollForm" style="display: none;">
         @csrf
         <input type="hidden" name="payrollId" value="{{ auth()->user()->payroll_id }}">
         <input type="hidden" name="schedule_id">
     </form>

     <div class="modal fade" id="EnrollModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
         aria-hidden="true">
         <div
             class="modal-dialog modal-dialog-scrollable modal-dialog-centered enroll-lg-popup calandar-enroll-sec general-calendar-view">
             <div class="modal-content">
                 <div class="modal-header">
                     <div class="mod-hed-flex">
                         <div class="mod-title-logo"><img
                                 src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                 alt="">
                         </div>
                         <div class="modal-main-title">
                             <h5 class="modal-title" id="calendarModalTitle">Class Schedule</h5>
                             <span id="calendarModalSubtitle">Manage Your Reservations.</span>
                         </div>
                     </div>
                     <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                 </div>
                 <div class="modal-body position-relative">
                     <div id="calendarModalRecurringLabel" class="is_recurring" style="display:none;">Recurring Schedule</div>
                     <div id="calendarModalScheduleInfo"></div>
                     <div id="calendarModalSeriesMeetings" class="mb-3" style="display:none;"></div>

                     <div id="calendarModalLearnersDetail"></div>

                </div>
                <div class="modal-footer">
                   <button type="button" class="deleteCourse btnsize table-sm-btn big-btn blackbg   self-enroll-btn" id="calendarModalSelfEnrollBtn">Self Enroll</button>
                     <a href="#" id="calendarModalViewDetails" class="bntsize table-sm-btn big-btn bluebg">View Full Details</a>
                </div>
             </div>
         </div>
     </div>

     <!-- Recurring Schedule Details Modal -->
     <div class="modal fade manage-schedule-popup" id="recurringDetailsModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
         <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered" style="max-width: 70%; width: 70%;">
             <div class="modal-content">
                 <div class="modal-header">
                     <div class="mod-hed-flex">
                         <div class="mod-title-logo"><img id="recurringModalIcon"
                                 src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                 alt=""></div>
                         <div class="modal-main-title">
                             <h5 class="modal-title" id="recurringModalTitle">Recurring Details</h5>
                             <span id="recurringModalSubtitle">View the current meeting and other meetings in this series.</span>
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
     <script src="{{ asset('js/flatpickr.min.js') }}"></script>
     <!-- My Training Calendar end here -->

     <script>
         $(document).on('select2:open', function(e) {
             let selectElement = $(e.target); // Get the element that triggered the event
             //  console.log('Dropdown opened'); // Debugging log

             if (selectElement.parent().hasClass('report-selectbox')) {
                 selectElement.parent().addClass("select-box-border");
             }
             // selectElement.parent().addClass("select-box-border");
         });


         $(".datepicker").flatpickr({
             enableTime: true,
             disableMobile: "true",
             dateFormat: "Y-m-d",
             enableTime: false,
         });
         $(document).ready(function() {
             loadData();
         });

         let currentPageUrl = '';

         // Function to load data with filters
         function loadData(url = "{{ route('my.class.schedule') }}", isExport = false) {

            currentPageUrl = url;

            // alert(currentPageUrl);
             $.ajax({
                 url: url,
                 type: 'GET',
                 data: {
                     filter_location: $('select[name="filter_location"]').val() || '',
                     filter_recurring: $('select[name="filter_recurring"]').val() || 'all',
                     filter_is_draft: $('input[name="filter_is_draft"]:checked').val() || '',
                     training_search: $('input[name="training_search"]').val() || '',
                     filter_template: $('select[name="filter_template"]').val() || '',
                     //  filter_room: $('select[name="filter_room"]').val() || '',
                     from_date: $('input[name="from_date"]').val() || '',
                     to_date: $('input[name="to_date"]').val() || '',
                     filter_invi_status: $('#filter_invi_status').val(),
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

             //  filterByRoom($('select[name="filter_location"] option:selected').text());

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
                     if (!res.success) { show_error(res.message || 'Error loading details.'); return; }
                     $('#recurringModalTitle').text(res.title || 'Recurring Details');
                     $('#recurringModalSubtitle').text(res.subtitle || 'View the current meeting and other meetings in this series.');
                     if (res.icon_url) { $('#recurringModalIcon').attr('src', res.icon_url); }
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


         // Handle select2 open event globally
         $(document).on('select2:open', function(e) {

             let selectElement = $(e.target); // Get the element that triggered the event
             console.log('Dropdown opened'); // Debugging log

             if (selectElement.parent().hasClass('report-selectbox')) {
                 selectElement.parent().addClass("select-box-border");
             }
             // selectElement.parent().addClass("select-box-border");
         });
     </script>

     <script>
         let selectedCount = 3;
         let currentDate = new Date(); // new Date(2025, 9, 1); // October 2025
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

             /* ADD THIS SECTION — LIMIT TO CURRENT + NEXT 2 MONTHS (clamp BEFORE rendering) */
             const baseDate = new Date(); // today's month
             const baseMonth = baseDate.getMonth();
             const baseYear = baseDate.getFullYear();

             // Calculate difference in months between currentDate and baseDate
             const diffMonths = (currentDate.getFullYear() - baseYear) * 12 + (currentDate.getMonth() - baseMonth);

             // If before current month → lock to current
             if (diffMonths < 0) {
                 currentDate = new Date(baseYear, baseMonth, 1);
             }

             // If more than 2 months ahead → lock to last allowed
             if (diffMonths > 2) {
                 currentDate = new Date(baseYear, baseMonth + 2, 1);
             }
             /* END OF ADDED SECTION */

             // Update month display (after clamping currentDate)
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

                 if (dayDate.getMonth() !== currentDate.getMonth()) {
                     dayElement.classList.add('other-month');
                 }

                 const today = new Date();
                 if (dayDate.toDateString() === today.toDateString()) {
                     dayElement.classList.add('today');
                 }

                 const dayNumber = document.createElement('div');
                 dayNumber.className = 'day-number';
                 dayNumber.textContent = dayDate.getDate();
                 dayElement.appendChild(dayNumber);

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
                         showTrainingDetails(event);
                     });
                     dayElement.appendChild(eventElement);
                 });

                 const addBtn = document.createElement('button');
                 addBtn.className = 'add-training-btn';
                 addBtn.onclick = (e) => {
                     e.stopPropagation();
                     addTrainingOnDate(dateStr);
                 };
                 // dayElement.appendChild(addBtn);

                 //  dayElement.onclick = () => selectDate(dateStr);
                 grid.appendChild(dayElement);
             }

             //  Enable/disable nav buttons based on allowed range
             // (expects buttons with IDs 'prevMonth' and 'nextMonth')
             const prevBtn = document.getElementById('prevMonth');
             const nextBtn = document.getElementById('nextMonth');
             // Recalculate diff after possible clamping
             const newDiff = (currentDate.getFullYear() - baseYear) * 12 + (currentDate.getMonth() - baseMonth);
             if (prevBtn) prevBtn.disabled = newDiff <= 0;
             if (nextBtn) nextBtn.disabled = newDiff >= 2;
         }

         const getCalendarModalScheduleHTML = (event) => `
             <div class="title-cls">${event.description ?? ''}</div>
             <div class="information_detail">
                 <div class="room_detail">
                     <strong>Room: ${event.room}</strong><br>
                     <span><strong>Date &amp; Time:</strong> ${event.date_display}, ${event.time}</span>
                 </div>
                 <div class="attendance_detail">
                     <span class="attendance-data">${event.total_learners_accepted}/${event.total_capactiy}</span>
                     <span class="tt-available-data">${event.available} Available</span>
                     <span class="tt-waiting-data">${event.waiting ?? 0} Waitlist</span>
                 </div>
             </div>
         `;

         const getCalendarModalLearnerHTML = (event) => {
             const learners = (event.training_learners || []).filter(training_learner => training_learner.learners);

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

             html += `</div></div>`;

             if (learners.length > 3) {
                 html += `
                     <button type="button" class="toggle-learners-btn read-more-cls bntsize table-sm-btn big-btn scrom_add_save common-btn">
                         Show More
                     </button>
                 `;
             }

             return html;
         };

         // Build the "Classes in Series" navigator for a recurring event
         // (same UI as class_schedule calendarEventModal).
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

         // Clicking a calendar schedule opens the same self-enroll/transfer popup as the
         // list view's Self Enroll button, instead of just navigating away.
         function showTrainingDetails(event) {
             const baseUrl = "{{ route('class_schedule.show', ':id') }}".replace(':id', event.id);

             document.getElementById('calendarModalTitle').innerHTML = `<b>${event.title}</b>`;
             document.getElementById('calendarModalSubtitle').innerHTML =
                 `${event.template_title} -> ${event.training_type}`;
             $('#calendarModalRecurringLabel').text(seriesLabel(event, 'Class')).toggle(!!(Number(event.is_recurring) || Number(event.parent_schedule_id)));
             document.getElementById('calendarModalScheduleInfo').innerHTML = getCalendarModalScheduleHTML(event);
             const seriesHtml = getSeriesMeetingsHtml(event);
             $('#calendarModalSeriesMeetings').html(seriesHtml).toggle(!!seriesHtml);
             document.getElementById('calendarModalLearnersDetail').innerHTML = getCalendarModalLearnerHTML(event);
             document.getElementById('calendarModalViewDetails').href = baseUrl;

             // .data(), not .attr(): jQuery caches data-* on first read, so only .data() reliably
             // updates it for a reused element across repeated modal opens.
             $('#calendarModalSelfEnrollBtn').data('id', event.id);
             $('#EnrollviaPayrollForm input[name="schedule_id"]').val(event.id);

             $('#EnrollModal').modal('show');
         }

         document.addEventListener('click', function(e) {
             if (e.target.classList.contains('toggle-learners-btn')) {
                 const hiddenLearners = e.target.parentElement.querySelectorAll('.extra-learner');
                 const isHidden = hiddenLearners[0]?.classList.contains('d-none');

                 hiddenLearners.forEach(el => el.classList.toggle('d-none'));
                 e.target.textContent = isHidden ? 'Show Less' : 'Show More';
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

                 const isRecurringEvent = !!(Number(event.is_recurring) || Number(event.parent_schedule_id));
                 if (selectedMeetingType === 'recurring' && !isRecurringEvent) return false;
                 if (selectedMeetingType === 'single' && isRecurringEvent) return false;

                 return true; // event passes all filters
             });

             generateCalendar();
         }

         $('#filter_location, #filter_template, #filter_recurring').on('change', function() {
             filterCalendar();
         });

         function filterByRoom(room) {
             if (room && room !== 'All Rooms') {
                 const events = document.querySelectorAll('.training-event');
                 events.forEach(event => {
                     const eventData = JSON.parse(event.getAttribute('data-event'));
                     if (room === '' || eventData.room === room) {
                         event.style.display = 'block';
                     } else {
                         event.style.display = 'none';
                     }
                 });
             } else {
                 const events = document.querySelectorAll('.training-event');
                 events.forEach(event => {
                     event.style.display = 'block';
                 });
             }
         }

         // Build a "Day 1 of 2" / "Class 1 of 2" label for a recurring series occurrence.
         // Falls back to "Recurring Schedule" when position data is unavailable
         // (e.g. series not using the "last schedule" certificate mode).
         function seriesLabel(event, word) {
             const index = Number(event.series_index);
             const total = Number(event.series_total);
             if (index > 0 && total > 0) {
                 return `${word} ${index} of ${total}`;
             }
             return 'Recurring Schedule';
         }

         function showTooltip(e) {
             const tooltip = document.getElementById('eventTooltip');
             const eventEl = e.currentTarget;
             const eventData = JSON.parse(eventEl.getAttribute('data-event'));
             const isRecurring = !!(Number(eventData.is_recurring) || Number(eventData.parent_schedule_id));
             const recurringHtml = isRecurring
                 ? `<div class="is_recurring cal-tooltip-recurring">${seriesLabel(eventData, 'Day')}</div>`
                 : '';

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
             $('.select2').select2();
             $(".datepicker").flatpickr({
                 enableTime: true,
                 disableMobile: "true",
                 dateFormat: "Y-m-d",
                 enableTime: false,
             });
             $('.listing_filter').hide();
         }


         function showView() {
             $('#calendar_show').hide();
             $('#calendar').removeClass('active');

             $('#list_show').addClass('active');
             $('#list_view').show();
             $('.select2').select2();
             $(".datepicker").flatpickr({
                 enableTime: true,
                 disableMobile: "true",
                 dateFormat: "Y-m-d",
                 enableTime: false,
             });
             $('.listing_filter').show();
         }

         /*--- list view status update all popup's ---*/
         $(document).on('click', '.accept-btn', function(e) {
             e.preventDefault();
             let id = $(this).data('id');
             let url = "{{ route('class_schedule.accept', ':id') }}";
             url = url.replace(':id', id);
             let btn = $(this);
             let btn_parent = $(this).parent();

             Swal.fire({
                     title: `<div class="modal-header"> <div class="mod-hed-flex"> <div class="mod-title-logo"><img src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"></div> <div class="modal-main-title"> <h5 class="modal-title">Class Schedule</h5> <span>Acceptance of this class schedule.</span></div></div></div>`,
                     text: "Kindly confirm whether you are willing to accept this class schedule so that we can finalize your enrollment.",
                     showCloseButton: true,
                     //  showCancelButton: true, // Display a cancel button
                     confirmButtonText: 'Yes, Accept it!',
                     customClass: {
                         popup: 'my-custom-popup cust-pop-mess larger-pop-mess', // Custom class for the popup
                         title: 'my-custom-title p-0', // Custom class for the title
                         confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
                         cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
                         icon: 'my-custom-icon swal2-warning'
                     }

                 })
                 .then((result) => {
                     if (result.isConfirmed) {
                         $.ajax({
                             url: url,
                             type: 'POST',
                             data: {
                                 _token: '{{ csrf_token() }}'
                             },
                             success: function(response) {
                                 show_success(response.message ||
                                     'Class schedule declined successfully.');
                                 // Optional: reload table or section
                                 loadData();

                                 window.location.reload();

                                 /*btn.replaceWith(
                                               `<button type="button"
                              class="deleteCourse btn btn-outline-danger btn-sm table-sm-btn greenbg only-visible-btn">Accepted</button>`
                                               );


                                           let targetBtn = btn_parent.find('.redbg.only-visible-btn');

                                           targetBtn
                                               .removeClass('only-visible-btn')
                                               .addClass('decline-btn')
                                               .text('✕ Decline').attr('data-id', btn.data('id'));*/

                             },

                             error: function(xhr) {
                                 Swal.fire({
                                     icon: 'error',
                                     title: 'Error!',
                                     text: xhr.responseJSON?.message ||
                                         'Something went wrong. Please try again.'
                                 });
                             }
                         });
                     }
                 });
         });

         $(document).on('click', '.decline-btn', function(e) {
             e.preventDefault();
             let id = $(this).data('id');
             let url = "{{ route('class_schedule.decline', ':id') }}";
             url = url.replace(':id', id);

             let btn = $(this);
             let btn_parent = $(this).parent();

             Swal.fire({
                     title: `<div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title">Class Schedule</h5>
                            <span>Decline of this class schedule.</span>
                        </div>
                    </div>
                </div>`,
                     text: "Please review the class schedule provided and confirm if you would like to decline it. If so, we can work with you to find a more suitable time.",
                     showCloseButton: true,
                     //  showCancelButton: true, // Display a cancel button
                     confirmButtonText: 'Yes, Decline it!',
                     customClass: {
                         popup: 'my-custom-popup cust-pop-mess larger-pop-mess', // Custom class for the popup
                         title: 'my-custom-title p-0', // Custom class for the title
                         confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
                         cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
                         icon: 'my-custom-icon swal2-warning'
                     }
                 })
                 .then((result) => {
                     if (result.isConfirmed) {
                         $.ajax({
                             url: url,
                             type: 'POST',
                             data: {
                                 _token: '{{ csrf_token() }}'
                             },
                             success: function(response) {
                                 show_success(response.message ||
                                     'Class schedule declined successfully.');
                                 loadData();

                                 window.location.reload();
                                 /*btn.replaceWith(
                                               `<button type="button"
                              class="deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg only-visible-btn">Declined</button>`
                                               );


                                           let targetBtn = btn_parent.find('.greenbg.only-visible-btn');

                                           targetBtn
                                               .removeClass('only-visible-btn')
                                               .addClass('accept-btn')
                                               .text('✓ Accept').attr('data-id', btn.data('id'));*/



                             },
                             error: function(xhr) {
                                 show_error(xhr.responseJSON?.message ||
                                     'Something went wrong. Please try again.');
                             }
                         });
                     }
                 });
         });
     </script>

     @include('general_view.partials.payroll_action_script')

     <script>
        // Reuses the same payroll-ID enroll/transfer backend as the public class pages.
        // payrollId may be blank here (logged-in user with no payroll ID) - the backend
        // falls back to the authenticated user in that case.
        $(document).on('click', '.self-enroll-btn', function(e) {
            e.preventDefault();
            const $btn = $(this);
            // Modal button also uses this class; list/upcoming/calendar modal all go through confirm.
            let id = $btn.data('id');
            let payrollId = $('#EnrollviaPayrollForm input[name="payrollId"]').val();

            $('#EnrollviaPayrollForm input[name="schedule_id"]').val(id);

            $.ajax({
                url: "{{ route('general-enroll.checkPayrollAction') }}",
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    payrollId: payrollId,
                    schedule_id: id,
                },
                success: function(response) {
                    if (!response.success) {
                        showPayrollSwalError(response.message);
                        return;
                    }

                    const form = document.getElementById('EnrollviaPayrollForm');

                    if (response.action === 'transfer') {
                        showTransferConfirm(response, function() {
                            submitPayrollTransfer(form, {
                                onTransferSuccess: function(resp) {
                                    show_success(resp.message);
                                    $('#EnrollModal').modal('hide');
                                    loadData(currentPageUrl);
                                }
                            });
                        });
                        return;
                    }

                    // Ensure list-view Self Enroll gets Classes in Series for recurring
                    // even if the API payload is incomplete (uses calendar event cache).
                    if (typeof enrichEnrollResponseWithSeries === 'function') {
                        response = enrichEnrollResponseWithSeries(response, id);
                    } else {
                        response.schedule_id = response.schedule_id || id;
                    }

                    showEnrollConfirm(response, function() {
                        submitPayrollEnroll(form, {
                            onEnrollSuccess: function(resp) {
                                show_success(resp.message);
                                // Enrolled or waitlisted either way -> hide this Self Enroll
                                // button immediately instead of waiting on a data refresh.
                                $btn.removeClass('self-enroll-btn').addClass('only-visible-btn').text('Self Enrolled');
                                $(`.self-enroll-btn[data-id="${id}"]`).removeClass('self-enroll-btn')
                                    .addClass('only-visible-btn').text('Self Enrolled');
                                $('#EnrollModal').modal('hide');
                                loadData(currentPageUrl);
                            }
                        });
                    }, true);
                },
                error: function(xhr) {
                    show_error(xhr.responseJSON?.message || 'Something went wrong while checking your enrollment.');
                }
            });
        });

         $('#export_auth_learner_training_excel').on('click', function(e) {
             let isExport = true
             loadData("{{ route('my.class.schedule') }}", true);
         });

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
 @endsection
