 @extends('layouts.module')

 @section('custom_style')
     <link href="{{ asset('css/training_scheduler.css') }}" rel="stylesheet">
     <link href="{{ asset('css/training_scheduler_responsive.css') }}" rel="stylesheet">
 @endsection
 @section('title')
     {{ $page_title }}
 @endsection

 @section('content')
     <!-- Calendar -->
     <div class="calendar-container learner-training-info mb-4" id="calendarView">
         <div class="calendar-header">
             <div class="view-toggle">
                 <button id="list_show" class="toggle-btn active" onclick="showView()">Schedule Training</button>
                 <button id="calendar" class="toggle-btn" onclick="showcalendar()">Calendar View</button>
             </div>

             <div class="d-flex justify-content-center align-items-center back_button" style="color: var(--white-font);">
                 <a href="{{ route('class_schedule.index') }}" class="m-0"><i class="ti ti-chevron-left"></i>Back</a>
             </div>
         </div>

         <div id="calendar_show" style="display: none;">
             <div>
                 <div class="calendar-nav">
                     <button class="nav-btn" onclick="previousMonth()">‹</button>
                     <div class="calendar-month" id="currentMonth">July 2025</div>
                     <button class="nav-btn" onclick="nextMonth()">›</button>
                 </div>
             </div>
             <div class="calendar-grid calender-cls" id="calendarGrid">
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

         <div id="list_view">
             <div class="setting-box-width training-from">
                 <form id="settingform" action="{{ route('class_schedule.store') }}" method="POST" novalidate="novalidate"
                     enctype="multipart/form-data">
                     @csrf

                     {{-- <div class="row">
                         <div class="col-lg-5">
                             <div class="form-setting ">
                                 <label for="training_template">Select Training Type<span>*</span></label>
                                 <select class="form-control select2" name="training_type_id" id="training_type_id">
                                     <option value="">Select Training Type</option>
                                     @foreach ($training_types as $training_type)
                                         <option value="{{ $training_type->id }}" data-color="{{ $training_type->color }}"
                                             data-icon="{{ $training_type->icon }}">
                                             {{ $training_type->title }}</option>
                                     @endforeach
                                 </select>
                             </div>
                         </div>
                     </div> --}}
                     <div class="row">
                         <div class="col-lg-5">
                             <div class="form-setting ">
                                 <label for="training_template">Choose Class Template<span>*</span></label>
                                 <button type="button" id="AddClassTemplate"
                                     class="btn btn-secondary btn-sm add-class-template-btn"><b>+
                                         Add Class Template</b></button>
                                 <select class="form-select select2" id="training_template" name="template_id"
                                     data-placeholder="Select Class Template">
                                     <option selected value="">Select Class Template</option>
                                     @foreach ($schedule_templates as $template)
                                         <option value="{{ $template->id }}"
                                             data-training-type-id="{{ $template->training_types->id }}"
                                             data-training-type="{{ $template->training_types->title }}"
                                             data-expiry-date="{{ $template->expiry_text }}"
                                             data-description="{{ $template->description }}"
                                             data-asarco-certificate="{{ (int) $template->asarco_certificate }}">
                                             {{ $template->title }}</option>
                                     @endforeach
                                 </select>
                             </div>
                             <div class="note-box expire_month_year" style="display: none"><strong>Expiry : </strong><span
                                     id="expire_month_year"> 2025 Dec </span></div>
                             <div class="note-box training_type" style="display: none"><strong>Training Type :
                                 </strong><span id="training_type_text"> Type </span></div>
                         </div>
                     </div>

                     <div class="row">
                         <div class="col-lg-5">
                             <div class="form-setting">
                                 <label for="training_title">Description</label> <!-- <span class="text-danger">*</span> -->
                                 <textarea class="form-control" name="description" id="training_description" placeholder="Description"></textarea>
                             </div>
                         </div>
                     </div>

                     <div class="row mb-3">
                         <div class="col-lg-5">
                             <input type="hidden" name="is_private" value="0">
                             <div class="form-check form-switch toggle-switch btn-blackbg common-switch m-0">
                                 <label class="form-check-label" id="isPrivateLabel" for="isPrivate">Private</label>
                                 <input class="form-check-input" type="checkbox" role="switch" id="isPrivate"
                                     name="is_private" value="1">
                             </div>
                         </div>
                     </div>

                     <div class="row">
                         <div class="status-radio">
                             {{-- <label for="training_type">Type <span>*</span></label><br> --}}
                             <label for="" class="form-check-label">Online Meeting ? <span>*</span></label>
                             <div class="form-check radio-div">
                                 <input class="form-check-input" type="radio" role="switch" name="training_type"
                                     id="training_type_online" value="1">
                                 <label for="training_type_online" class="form-check-label">Yes</label>
                             </div>
                             <div class="form-check radio-div">
                                 <input class="form-check-input" type="radio" role="switch" name="training_type"
                                     id="training_type_offline" checked value="2">
                                 <label for="training_type_offline" class="form-check-label">No</label>
                             </div>
                             <span class="text-danger error-text status_error"></span>
                         </div>
                     </div>

                     <div class="row">
                         <div class="col-lg-5" id="url_input" style="display: none;">
                             <div class="form-setting mt-2">
                                 <label for="status">If Online Meeting, Please paste Link Here</label>
                                 <input type="text" class="form-control" name="meeting_url" id="status"
                                     placeholder="Teams Meeting Link">
                             </div>
                         </div>
                     </div>

                     <div class="row">
                         <div class="col-lg-12">
                             <div class="up-pit-rel cls-browser-file mt-3">
                                 <div class="browser-file-bor form-input-icon browserbox p-3">
                                     <div class="user-profile">
                                         <div id="uploadzip-conv-browser" class="file-img-prev1">
                                             <img src="{{ asset('images/upload-icon.svg') }}" alt="">
                                         </div>
                                         <div class="uploadOuter">
                                             <div class="photo-text-cover"> Drag &amp; drop or click to upload</div>
                                             <div class="note-box">
                                                 Pre Course Content.
                                             </div>
                                             <p class="upload-doc-info">Supported formats: PDF, DOC, DOCX, PPT, PPTX, XLS,
                                                 XLSX,
                                                 JPG,
                                                 JPEG, PNG, MP4</p>
                                             <p class="upload-doc-info">Maximum file size: 100 MB</p>
                                         </div>
                                     </div>
                                     <span class="dragBox">
                                         <input type="file" id="files" name="file_name[]" class="form-control"
                                             multiple="">
                                         <div id="files_error" class="invalid-feedback"></div>
                                     </span>
                                 </div>
                                 <div id="previewArea" style="margin-top:20px;">

                                 </div>
                                 <div id="progressArea" style="margin-top:20px;">

                                 </div>
                             </div>
                         </div>
                     </div>

                     <div class="row">
                         <div class="col-lg-5">
                         </div>
                     </div>
                     <div class="section-header">
                         <h2 class="section-title">Location & Schedule</h2>
                     </div>
                     <div class="row">
                         <div class="col-lg-5" id="locationRoom">
                             <div class="form-setting">
                                 <label for="location-room">Class Locations/Rooms</label>
                                 <select class="form-select select2" id="training_room" name="room_id"
                                     onchange="getRoomCapacity(this.value)">

                                     <option selected value="">Select Class Location/Room</option>

                                     @foreach ($locations as $parent)
                                         <optgroup label="{{ $parent->title }}">
                                             </option>
                                             @foreach ($parent->subLocations as $child)
                                                 <option value="{{ $child->id }}"
                                                     data-capacity="{{ $child->capacity }}"
                                                     data-description="{{ $child->description }}">
                                                     {{ $child->title }}
                                                 </option>
                                             @endforeach
                                         </optgroup>
                                     @endforeach
                                 </select>
                                 <div class="note-box" style="display: none;"><span id="location_desc"></span>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <div class="row">
                         <div class="col-lg-5" id="capacity_div">
                             <div class="form-setting">
                                 <label for="location-room">Capacity</label>
                                 <input type="text" class="form-control" id="schedule_capacity"
                                     name="scheduled_capacity" onchange="setScheduleCapacity()">
                                 <div class="note-box"> Note: The default capacity is based on the selected room for
                                     offline meetings. You can manage the capacity here, and it will apply only to the Class
                                     Schedule for both online and offline meetings.
                                 </div>
                             </div>
                         </div>
                         <div class="col-lg-5">
                             <div class="form-setting">
                                 <label for="training_title">Start On<span>*</span></label>
                                 <input type="text" class="form-control d-block datepicker" name="scheduled_on"
                                     id="scheduled_on" placeholder="Select Date" value="{{ $preset_date ?? '' }}"
                                     onchange="createTitle();">
                             </div>
                         </div>
                     </div>
                     <div class="row">
                         <div class="col-lg-5">
                             <div class="form-setting">
                                 <label for="training_title">From<span>*</span></label>
                                 <input type="text" class="form-control d-block timepicker" name="scheduled_from"
                                     id="scheduled_from" placeholder="Select From Time" onchange="createTitle();">
                             </div>
                         </div>
                         <div class="col-lg-5">
                             <div class="form-setting">
                                 <label for="training_title">To<span>*</span></label>
                                 <input type="text" class="form-control d-block timepicker" name="scheduled_to"
                                     id="scheduled_to" placeholder="Select To Time" onchange="createTitle();">
                             </div>
                         </div>

                         <div class="col-lg-12">
                             <div class="form-setting d-flex justify-content-start align-items-center gap-3 mt-2">
                                 <button type="button" class="table-sm-btn big-btn redbg"
                                     onclick="checkAvailability()">Check Availability</button>
                                 <div class="sucess-msg" style="display: none;"><i class="ti ti-home-check"></i> Room is
                                     available</div>
                                 <div class="failure-msg" style="display: none;"><i class="ti ti-home-cancel"></i> Room
                                     is not available</div>
                                 <div class="validation-msg" style="display: none;"><i class="ti ti-home-cancel"></i>
                                     Please Select Room and Date</div>
                             </div>
                         </div>

                         <div class="col-lg-12">
                             <div class="form-setting scedule-rescls">
                                 <div class="section-header">
                                     <h2 class="section-title">Meeting Management</h2>
                                 </div>

                                 <div class="form-check radio-div">
                                     <input class="form-check-input" type="radio" role="switch" name="is_recurring"
                                         id="recurring_no" value="0" checked>
                                     <label for="recurring_no" class="form-check-label">Single Day Class</label>
                                 </div>
                                 <div class="form-check radio-div">
                                     <input class="form-check-input" type="radio" role="switch" name="is_recurring"
                                         id="recurring_yes" value="1">
                                     <label for="recurring_yes" class="form-check-label">Multi Day Class</label>
                                 </div>
                             </div>
                         </div>
                         {{-- Recurrence pattern box (visible only for recurring schedules) --}}

                         <div class="col-lg-12" id="recurrence_box" style="display: none;">
                             <div class="recurrence-panel recurrence-panelcls">
                                 <div class="recurrence-section-title">Recurrence Pattern</div>
                                 <div class="row">
                                     <div class="col-lg-2 col-md-4 border-end recurrence-pattern-list paterncls">
                                         <div class="form-setting mb-0">
                                             <div class="form-check radio-div">
                                                 <input class="form-check-input recurrence-pattern" type="radio"
                                                     name="recurrence_pattern" id="pattern_daily" value="daily">
                                                 <label for="pattern_daily" class="form-check-label">Daily</label>
                                             </div>
                                             <div class="form-check radio-div">
                                                 <input class="form-check-input recurrence-pattern" type="radio"
                                                     name="recurrence_pattern" id="pattern_weekly" value="weekly"
                                                     checked>
                                                 <label for="pattern_weekly" class="form-check-label">Weekly</label>
                                             </div>
                                             <div class="form-check radio-div">
                                                 <input class="form-check-input recurrence-pattern" type="radio"
                                                     name="recurrence_pattern" id="pattern_monthly" value="monthly">
                                                 <label for="pattern_monthly" class="form-check-label">Monthly</label>
                                             </div>
                                             <div class="form-check radio-div">
                                                 <input class="form-check-input recurrence-pattern" type="radio"
                                                     name="recurrence_pattern" id="pattern_yearly" value="yearly">
                                                 <label for="pattern_yearly" class="form-check-label">Yearly</label>
                                             </div>
                                         </div>
                                     </div>
                                     <div class="col-lg-10 col-md-8">
                                         {{-- Interval (daily only) --}}
                                         <div id="interval_box" style="display: none;">
                                             <div class="form-setting d-flex align-items-center gap-2 flex-wrap mb-2">
                                                 <label for="recurrence_interval" class="mb-0 recurcls">Recur
                                                     every</label>
                                                 <input type="number" class="form-control"
                                                     style="width: 90px; height: 44px;" name="recurrence_interval"
                                                     id="recurrence_interval" value="1" min="1"
                                                     max="99">
                                                 <span id="recurrence_interval_unit">day(s)</span>
                                             </div>
                                         </div>
                                         {{-- Weekday radios (weekly only) --}}
                                         <div id="weekly_days_box">
                                             <div class="d-flex flex-wrap dyscls">
                                                 @foreach (['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $index => $day)
                                                     <div class="form-check radio-div recurrence-day-item">
                                                         <input class="form-check-input recurrence-day" type="radio"
                                                             name="recurrence_days"
                                                             id="recurrence_day_{{ $index }}"
                                                             value="{{ $index }}">
                                                         <label for="recurrence_day_{{ $index }}"
                                                             class="form-check-label">{{ $day }}</label>
                                                     </div>
                                                 @endforeach
                                             </div>
                                             <div class="text-danger small" id="recurrence_days_error"
                                                 style="display: none;">Please select a day of the week.</div>
                                         </div>
                                         {{-- Ordinal weekday options (monthly only): e.g. "the second Tuesday of every month" --}}
                                         <div id="monthly_options_box" style="display: none;">
                                             <div class="small text-muted mb-1">On the</div>
                                             <div class="d-flex flex-wrap ontopcls">
                                                 @foreach (['first' => 'First', 'second' => 'Second', 'third' => 'Third', 'fourth' => 'Fourth', 'last' => 'Last'] as $value => $label)
                                                     <div class="form-check radio-div recurrence-option-item">
                                                         <input class="form-check-input monthly-ordinal" type="radio"
                                                             name="monthly_ordinal"
                                                             id="monthly_ordinal_{{ $value }}"
                                                             value="{{ $value }}"
                                                             @if ($value === 'first') checked @endif>
                                                         <label for="monthly_ordinal_{{ $value }}"
                                                             class="form-check-label">{{ $label }}</label>
                                                     </div>
                                                 @endforeach
                                             </div>
                                             <div class="d-flex flex-wrap mt-1 ontopcls">
                                                 @foreach (['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $index => $day)
                                                     <div class="form-check radio-div recurrence-day-item">
                                                         <input class="form-check-input monthly-weekday" type="radio"
                                                             name="monthly_weekday"
                                                             id="monthly_weekday_{{ $index }}"
                                                             value="{{ $index }}"
                                                             @if ($index === 0) checked @endif>
                                                         <label for="monthly_weekday_{{ $index }}"
                                                             class="form-check-label">{{ $day }}</label>
                                                     </div>
                                                 @endforeach
                                             </div>
                                             <div class="small text-muted">of every month</div>
                                         </div>
                                         {{-- Month & date picker (yearly only) --}}
                                         <div id="yearly_options_box" style="display: none;">
                                             <div class="form-setting" style="max-width: 280px;">
                                                 <label for="yearly_month_day " class="form-label recurcls">Recur Every
                                                     Year On<span>*</span></label>
                                                 <input type="text" class="form-control d-block"
                                                     name="yearly_month_day" id="yearly_month_day"
                                                     placeholder="Select Month & Date">
                                             </div>
                                         </div>
                                         <div class="note-box mt-2" id="recurrence_hint" style="display: none;"></div>
                                     </div>
                                 </div>
                                 <hr>
                                 <div class="recurrence-section-title">Range of Recurrence</div>
                                 <div class="rngcls">
                                     <div class="row">
                                         <div class="col-lg-4 col-md-6">
                                             <div class="form-setting">
                                                 <label for="recurrence_start_display">Start</label>
                                                 <input type="text" class="form-control" id="recurrence_start_display"
                                                     readonly tabindex="-1" placeholder="Uses the Date of Schedule">
                                                 <div class="note-box">
                                                     Note: The recurrence start date is automatically taken from the "Start
                                                     On" field above.
                                                 </div>
                                             </div>
                                         </div>
                                         <div class="col-lg-4 col-md-6">
                                             <div class="form-setting">
                                                 <label for="recurrence_end_date">End By<span>*</span></label>
                                                 <input type="text" class="form-control d-block datepicker"
                                                     name="recurrence_end_date" id="recurrence_end_date"
                                                     placeholder="Select End Date">
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                                 <hr>
                                 <div class="recurrence-section-title">ASARCO Certificate Generation</div>
                                 <div class="row">
                                     <div class="col-lg-12">
                                         <div class="d-flex gap-4 flex-wrap">
                                             <div class="form-check radio-div">
                                                 <input class="form-check-input" type="radio"
                                                     name="recurrence_certificate_mode" id="cert_mode_per_schedule"
                                                     value="per_schedule" checked>
                                                 <label for="cert_mode_per_schedule" class="form-check-label">Bulk Schedule</label>
                                             </div>
                                             <div class="form-check radio-div">
                                                 <input class="form-check-input" type="radio"
                                                     name="recurrence_certificate_mode" id="cert_mode_last_schedule"
                                                     value="last_schedule">
                                                 <label for="cert_mode_last_schedule" class="form-check-label">Recurring Meetings</label>
                                             </div>
                                         </div>
                                         <div class="note-box mt-2" id="cert_mode_hint">
                                             Note: Certificates are generated for every schedule in this recurrence.
                                         </div>
                                     </div>
                                 </div>
                                 <div class="row mt-2" id="carry_learners_row">
                                     <div class="col-lg-12">
                                         <div class="form-check carycls">
                                             <input class="form-check-input" type="checkbox" name="carry_learners"
                                                 id="carry_learners" value="1">
                                             <label class="form-check-label" for="carry_learners">These will automatically enroll into the full class series.</label>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>

                     </div>
                     {{-- instructors dropdown --}}
                     <div class="row">
                         <div class="col-lg-5">
                             <div class="form-setting ">
                                 <label for="instructors">Choose Instructor(s)</label>
                                 <button type="button" id="addInstructor"
                                     class="btn btn-secondary btn-sm add-class-template-btn"><b>+
                                         Add New Instructor</b></button>
                                 <select class="form-select select2" id="instructors" name="instructors[]" multiple
                                     data-placeholder="Select Instructor(s)">
                                     @foreach ($instructors as $instructor)
                                         <option value="{{ $instructor->id }}">{{ $instructor->name }}</option>
                                     @endforeach
                                 </select>
                             </div>
                         </div>
                     </div>
                     @include('training.partials.asarco_certificate_signatories')
                     @php
                         $asarcoSignatoryDefaultsByTemplate = collect($schedule_templates ?? [])
                             ->filter(fn ($t) => (int) $t->asarco_certificate === 1)
                             ->mapWithKeys(fn ($t) => [(string) $t->id => $t->asarcoSignatoryDefaults()])
                             ->all();
                     @endphp
                     <div class="row">
                         <div class="col-lg-12">
                             <div class="form-setting input-group training-Title">
                                 <label for="training_title">Identifier Title</label>
                                 <!-- <span class="text-danger">*</span> -->
                                 <input type="text" class="" name="title" id="training_title"
                                     style="border: none;width: 100%;" readonly>
                             </div>
                         </div>
                     </div>
                     <div class="row" id="identifier-url-row" style="display: none;">
                         <div class="col-lg-12">
                             <div class="form-setting training-Title">

                                 <label for="training_title">Identifier URL</label>

                                 <div class="form-control d-flex align-items-center flex-wrap" style="min-height: 48px;">

                                     <strong class="me-2">
                                         <i class="ti ti-link"></i> Public url :
                                     </strong>

                                     <span>
                                         {{ url('/class') }}/
                                     </span>

                                     <span class="replace_url text-break" id="class-url-display"></span>

                                 </div>

                             </div>
                         </div>
                     </div>
                     {{-- For save purpose --}}
                     <input type="hidden" name="class_slug" id="class-slug">
                     <div class="section-header">
                         <h2 class="section-title">Invite Learners</h2>
                     </div>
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
                                 <div class="capacity-msg text-end error text-danger" style="display: none;">Maximum
                                     capacity reached</div>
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
                                                             <div  class="note-box"><strong>Note: </strong>Search the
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
                                                         <div class="card-cls learner_card-section user-list-cls">

                                                             {{-- Learners list --}}
                                                             {{-- @if ($learners->isNotEmpty())
                                                                 @foreach ($learners as $learner)
                                                                     <div class="card" data-id="{{ $learner->id }}">

                                                                         <div class="card-img">
                                                                             <img class="ler-fav-main-img"
                                                                                 src="{{ getProfileImage($learner->profile_path, $learner->name) }}"
                                                                                 alt="">

                                                                         </div>
                                                                         <div class="card-body p-0">

                                                                             <h5 class="card-title">{{ $learner->name }}
                                                                             </h5>
                                                                             <p class="card-email">
                                                                                 {{ $learner->learner_type != 2 ? $learner->email : $learner->payroll_id }}
                                                                             </p>

                                                                             <div class="learner-type">
                                                                                 <span
                                                                                     class="badge {{ strtolower($learner->learner_type_text) }}">{{ $learner->learner_type_text }}</span>
                                                                             </div>

                                                                             <div class="checkboxcls">
                                                                                 <input type="checkbox"
                                                                                     class="pre-required-check"
                                                                                     id="mandatory{{ $learner->id }}">
                                                                                 <label
                                                                                     for="mandatory{{ $learner->id }}">Mandatory
                                                                                     Attendance</label>
                                                                             </div>
                                                                         </div>

                                                                         <div class="check-box">
                                                                             <input type="checkbox"
                                                                                 class="form-check-input add-to-right"
                                                                                 name="" id=""
                                                                                 data-id="{{ $learner->id }}"
                                                                                 data-name="{{ $learner->name }}"
                                                                                 data-email="{{ $learner->learner_type != 2 ? $learner->email : $learner->payroll_id }}"
                                                                                 data-img="{{ getProfileImage($learner->profile_path, $learner->name) }}">
                                                                         </div>
                                                                     </div>
                                                                 @endforeach
                                                             @endif --}}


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
                                                         <div class="checkboxcls mt-0 mb-2 mandatory_all_learner" style="display: none;">
                                                             <input type="checkbox" class="all-required-check" id="mandatory_all_learner">
                                                             <label for="mandatory_all_learner">Mandatory Attendance All</label>
                                                         </div>
                                                         <div class="card-cls learner_card-section user-list-cls">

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
                                             <div class="col-lg-6">
                                                 <div class="form-setting form-search">
                                                     <i class="ti ti-search"></i>
                                                     <input type="text" class="form-control form-control-small"
                                                         name="Training Title" id="group_left_search"
                                                         placeholder="Search Groups">
                                                     <div class="like-tooltip ms-2">
                                                         <i class="ti ti-info-square-rounded"></i>
                                                         <div class="note-box"><strong>Note: </strong>Search the groups you'd like to add to this class schedule.</div>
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
                                             <div class="col-lg-6">
                                                 <div class="form-setting form-search">
                                                     <i class="ti ti-search"></i>
                                                     <input type="text" class="form-control form-control-small"
                                                         name="Training Title" id="group_right_search"
                                                         placeholder="Search Groups">
                                                     <div class="like-tooltip ms-2">
                                                         <i class="ti ti-info-square-rounded"></i>
                                                         <div class="note-box"><strong>Note: </strong>Search the groups you'd like to remove from this class schedule</div>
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
                                                     <div class="checkboxcls mt-0 mb-2 mandatory_all_group"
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
                     <input type="hidden" name="learners" id="selected_learners">
                     <input type="hidden" name="groups" id="selected_groups">
                     <div class="col-lg-12">
                         <div class="form-setting d-flex justify-content-end align-items-center gap-3 mt-4 mb-0">
                             <button type="submit" class="table-sm-btn big-btn common-btn" data-action="0">Schedule Training</button>
                             <button type="submit" class="table-sm-btn big-btn bluebg" data-action="1">Save as Draft</button>
                         </div>
                     </div>
                 </form>
             </div>
         </div>
     </div>
     <div class="event-tooltip" id="eventTooltip"></div>


     <!-- Add Class Template popup form -->
     <div class="modal fade manage-schedule-popup" id="locationModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content">
                <form id="scheduleTempleteForm" enctype="multipart/form-data">
                    <div class="modal-header">
                        <div class="mod-hed-flex">
                            <div class="mod-title-logo"><img
                                    src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                    alt="">
                            </div>
                            <div class="modal-main-title">
                                <h5 class="modal-title" id="modalTitle">Add New Template</h5>
                                <span>Manage schedule template.</span>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                            @csrf
                            <input type="hidden" name="schedule_templete_id" id="locationId">
                            <div class="mb-3">
                                <label class="form-label">Class Title: <span>*</span></label>
                                <input type="text" class="form-control" name="title" id="locationTitle"
                                    placeholder="Enter Title">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">URL: <span>*</span></label>
                                <input type="text" class="form-control" name="slug" id="slug" readonly>
                            </div>
                            <div class="note-box">
                                <strong>
                                    Note: You can access this template with: {{ url('/') }}/<span
                                        class="replace_url text-break" id="url-display"></span>
                                </strong>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description: <span>*</span></label>
                                <textarea class="form-control" name="description" id="locationAddress" placeholder="Enter Description"></textarea>
                            </div>
                            <div class="mb-3 errormessageshow">
                                <label class="form-label">Select Training Type: <span>*</span></label>
                                <select class="form-control select2" name="training_type_id" id="training_type_id">
                                    <option value="">Select Training Type</option>
                                    @foreach ($training_types as $training_type)
                                        <option value="{{ $training_type->id }}" data-color="{{ $training_type->color }}"
                                            data-icon="{{ $training_type->icon }}">
                                            {{ $training_type->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <input type="hidden" class="form-control form-control-color" name="color" id="colorPicker"
                                value="#ffc107">
                            <!-- Preview -->
                            <div class="mb-3">
                                <label class="form-label">Preview:</label>
                                <div id="colorPreview" class="common-multi-color-bg black-cont-ft box-border-common"
                                    style="background: linear-gradient(120deg, color-mix(in srgb, #ffc107 18%, #ffffff) 0%, #ffffff 60%);">
                                    <div class="session-content">
                                        <h3 class="session-title"><img id="IconImg"
                                                src="{{ config('custom.no_data_image') }}" alt="">Test Template</h3>
                                        <div class="session-meta">
                                            <span class="date"><i class="ti ti-calendar-time"></i>
                                                Dec 00, 0000
                                            </span>
                                            <span class="time"><i class="ti ti-clock-hour-3"></i>
                                                00:00 AM-00:00 PM
                                            </span>
                                            <span class="time"><i class="ti ti-user"></i>Super Admin</span>
                                            <span class="make"><i class="ti ti-map-pin"></i> PPE Training Corner</span>
                                        </div>
                                        <div class="learner-detail">
                                            <span>Capacity: <strong>0</strong></span>
                                            <span class="acc-colr">Accept:
                                                <strong>0</strong></span>
                                            <span class="ped-colr">Pending:
                                                <strong>0</strong></span>
                                            <span class="dec-colr">Decline:
                                                <strong>0</strong></span>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- Expire Month & Year -->
                            <div class="mb-3">
                                <label class="form-label"> Expire months of certificate: </label>
                                <input type="number" step="1" class="form-control" name="expire_month"
                                    id="expireMonthYear" placeholder="Enter No. of Months">
                                <div class="note-box mt-2">
                                    <strong>Note: </strong>Please do not add “Expire months of certificate.” A value of NULL
                                    means the certificate never expires.
                                </div>
                            </div>
                            <div class="mb-3 mt-2 ">
                                <label>Certificate will be provided at the end of this training ?</label>
                                <br>
                                <div class="checkboxcls" for="is_certificate">
                                    <input type="checkbox" class="pre-required-check" id="is_certificate"
                                        name="is_certificate" value="1"> <label for="is_certificate">Yes</label>
                                </div>

                            </div>
                            <div class="mb-3" id="asarco_div" style="display:none;">
                                <div class="checkboxcls" for="asarco_certificate">
                                    <input type="checkbox" class="pre-required-check" id="asarco_certificate"
                                        name="asarco_certificate" value="1"> <label for="asarco_certificate">Asarco
                                        Certificate</label>
                                </div>
                            </div>
                            <div class="mb-3" id="schedule_certificate_div" style="display:none;">
                                <label class="form-label" for="schedule_certificate_id">Select Certificate:</label>
                                <select class="form-control" name="schedule_certificate_id" id="schedule_certificate_id">
                                    <option value="">Select Certificate</option>
                                    @foreach ($scheduleCertificates as $certificate)
                                        <option value="{{ $certificate->id }}">{{ $certificate->certificate_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3" id="msha_div" style="display:none;">
                                <label>Is MSHA 5000-23 form certificate included ?</label>
                                <br>
                                <div class="checkboxcls" for="msha_certificate">
                                    <input type="checkbox" class="pre-required-check" id="msha_certificate"
                                        name="msha_certificate" value="1"> <label for="msha_certificate">Yes</label>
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
                            </div>
                    </div>
                    <div class="modal-footer">
							  <button type="button" class="bntsize table-sm-btn big-btn blackbg " data-bs-dismiss="modal">Cancel</button>
							  <button id="submitBtn" type="submit" class="bntsize table-sm-btn big-btn location_add_save bluebg">Create</button>
                    </div>
                </form>
             </div>
         </div>
     </div>

     <!-- Add Admin Template popup form -->
     <div class="modal fade addlearner-popup" id="instructorModal" tabindex="-1" data-bs-backdrop="static"
         data-bs-keyboard="false">
         <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
             <div class="modal-content">
               <form id="instructorForm" enctype="multipart/form-data">
                 <div class="modal-header">
                     <div class="mod-hed-flex">
                         <div class="mod-title-logo"><img
                                 src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                 alt="">
                         </div>
                         <div class="modal-main-title">
                             <h5 class="modal-title" id="adminModalLabel">Add Instructor</h5>
                             <span>Manage instructors and Assign to Schedule.</span>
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


								<div class="mb-3 category">
									<label class="form-label">Site: <span>*</span></label>
									<select class="form-control select2" name="primary_location_id" id="primaryLocationId"
											data-placeholder="Select Site">
											<option value="">Select Site</option>
											@foreach ($sites as $parent)
												<option value="{{ $parent->id }}">{{ $parent->title }}</option>
											@endforeach
									</select>
								</div>
								<div class="mb-3 category">
									<label class="form-label">Department: <span>*</span></label>
									<select class="form-control select2" name="dept_id" id="deptId"
											data-placeholder="Select Department">
											<option value="">All Department</option>
									</select>
								</div>


								<div class="mb-3">
									<label for="Job Title" class="">{{ __('Job Title: ') }}<span>*</span></label>
									<input type="text" class="form-control" name="job_title" id="job_title"
											placeholder="Enter new job title">
								</div>
							</div>
							<div id="contractorFields" style="display: none;">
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
													class="browser-file-bor form-input-icon browserbox bor-photobg flex-row align-items-center justify-content-start w-auto">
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
											<input type="radio" name="status" value="1" id="admin-status-active"
												class="form-check-input" checked>
											<label for="admin-status-active" class="form-check-label">Active</label>
									</div>
									<div class="form-check radio-div disabled">
											<input type="radio" name="status" value="0" id="admin-status-inactive"
												class="form-check-input" disabled>
											<label for="admin-status-inactive" class="form-check-label">Inactive</label>
									</div>
									<span class="text-danger error-text status_error"></span>

								</div>
								<div class="deactive_date">

								</div>
							</div>
                 </div>
						<div class="modal-footer">
							<button type="button" class="bntsize table-sm-btn big-btn blackbg" data-bs-dismiss="modal">Cancel</button>
							<button type="submit" class="bntsize table-sm-btn big-btn bluebg" id="submitBtn">Save</button>
						</div>
					</form>
             </div>
         </div>
     </div>
     @include('training.partials.asarco_certificate_example_modal')
 @endsection
 @section('script')
     <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.30.1/moment.min.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
     <script>
         /* ********* Add Class Template popup form all script ********* */

         //  $('#training_type_id').on('change', function() {
         //      $('#AddClassTemplate').toggleClass('class-template-disabled-btn', !$(this).val());
         //  });

         // Open Modal
         let maxSizes = {
             file: {{ config('custom.max_scorm_file_size') * 1024 * 1024 }},
             profile_photo: {{ config('custom.max_image_size') * 1024 * 1024 }},
             profile_type: @json(config('custom.image_types'))
         };
         $(document).ready(function() {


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

             let validator = $("#scheduleTempleteForm").validate({
                 rules: {
                     title: {
                         required: true,
                         maxlength: 255
                     },
                     slug: {
                         required: true,
                         remote: {
                             url: "{{ route('scheduletemplate.check_slug') }}",
                             type: "POST",
                             data: {
                                 _token: "{{ csrf_token() }}",
                                 // Send the ID so it doesn't fail "unique" check when editing the same record
                                 id: function() {
                                     return $("#scheduleTempleteForm input[name=schedule_templete_id]")
                                         .val();
                                 }
                             }
                         }
                     },
                     description: {
                         required: true,
                         maxlength: 500
                     },
                     training_type_id: {
                         required: true
                     },

                     // icon: {
                     //     required: $("#scheduleTempleteForm input[name=schedule_templete_id]").val() ?
                     //         false : true, // Only required in ADD mode
                     //     fileType: maxSizes.profile_type,
                     //     filesize: maxSizes.profile_photo
                     // },
                     color: {
                         required: true,
                         maxlength: 255
                     },
                     expire_month: {
                         required: false,
                     },
                     schedule_certificate_id: {
                         required: {
                             depends: function() {
                                 return $('#asarco_certificate').is(':checked');
                             }
                         }
                     }
                 },
                 messages: {
                     title: {
                         required: "Title is required.",
                         maxlength: "Title cannot exceed 255 characters."
                     },
                     slug: {
                         required: "Slug is required.",
                         remote: "This slug is already taken."
                     },
                     description: {
                         required: "Description is required.",
                         maxlength: "Description cannot exceed 500 characters."
                     },
                     training_type_id: {
                         required: "Training Type is required."
                     },
                     // icon: {
                     //     required: "Icon is required.",
                     //     maxlength: "Icon cannot exceed 500 characters."
                     // },
                     color: {
                         required: "Color is required.",
                         maxlength: "Color cannot exceed 255 characters."
                     },
                     expire_month: {
                         required: "Expire Month is required.",
                         maxlength: "Expire Month cannot exceed 255 characters."
                     },
                     schedule_certificate_id: {
                         required: "Please select a certificate."
                     }

                 },
                 errorPlacement: function(error, element) {
                     if (element.is(':checkbox')) {
                         error.insertAfter(element.closest('.checkboxcls'));
                     } else {
                         error.insertAfter(element);
                     }
                 },
                 highlight: function(element) {
                     $(element).addClass("is-invalid");
                 },
                 unhighlight: function(element) {
                     $(element).removeClass("is-invalid");
                 },
                 submitHandler: function(form, event) {
                     event.preventDefault();

                     let schedule_templete_id = $(
                         "#scheduleTempleteForm input[name=schedule_templete_id]").val();
                     let url = schedule_templete_id ?
                         "{{ route('class_template.update', ['class_template' => ':id']) }}"
                         .replace(':id', schedule_templete_id) :
                         "{{ route('class_template.store') }}";
                     let method = schedule_templete_id ? "PUT" : "POST";

                     // Create FormData object
                     let formData = new FormData(form);
                     formData.append("_method", method);

                     formData.append("training_type_id", $("#training_type_id").val());

                     $.ajax({
                         url: url,
                         method: "POST",
                         data: formData,
                         processData: false, // Prevent jQuery from processing data
                         contentType: false, // Prevent jQuery from setting contentType
                         success: function(response) {
                             if (response.success) {
                                 $('#locationModal').modal('hide');
                                 //  schedule_template_table.ajax.reload();
                                 show_success(response.message);

                                 $("#training_template").append('<option value="' + response.template.id +
                                     '" data-asarco-certificate="' + (response.template.asarco_certificate ? 1 : 0) +
                                     '" selected>' + response.template.title + '</option>');
                                 if (typeof asarcoSignatoryDefaultsByTemplate !== 'undefined' && response.asarco_signatories) {
                                     asarcoSignatoryDefaultsByTemplate[String(response.template.id)] = response.asarco_signatories;
                                 }
                                 $('#training_template').trigger('change');
                             }
                         },
                         error: function(response) {
                             if (response.status == 422) {
                                 display_errors(response.responseJSON.errors);
                             } else {
                                 show_error(response.message);
                             }
                         }
                     });
                 }
             });


         });

         //*****************************add instructor form validation*******************************//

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



         let adminFormvalidator = $("#instructorForm").validate({
             rules: {
                 payroll_id: {
                     required: function() {
                         return $("#instructorForm input[name=learner_type]:checked").val() >
                             0; // Required only if learner_id is empty
                     },
                     minlength: 6,
                     remote: {
                         url: "{{ route('check-payroll_id') }}", // Update this with your route to check email existence
                         type: "POST",
                         data: {
                             payroll_id: function() {
                                 return $("#instructorForm input[name=payroll_id]").val();
                             },
                             learner_id: function() {
                                 return $("#instructorForm input[name=learner_id]")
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
                 scheduling_role: {
                     required: true
                 },
                 email: {
                     required: function() {
                         return $("#instructorForm input[name=learner_type]:checked").val() !=
                             2; // Required only if learner_id is empty
                     },
                     strictEmail: true,
                     remote: {
                         url: "{{ route('check-email') }}", // Update this with your route to check email existence
                         type: "POST",
                         data: {
                             email: function() {
                                 return $("#instructorForm input[name=email]").val();
                             },
                             learner_id: function() {
                                 return $("#instructorForm input[name=learner_id]")
                                     .val(); // Pass learner ID
                             },
                             _token: "{{ csrf_token() }}" // Include CSRF token for security
                         }
                     },
                     maxlength: 255
                 },

                 primary_location_id: {
                     required: function() {
                         let type = $('input[name="learner_type"]:checked').val();
                         return type == 1 || type == 2;
                     }
                 },

                 dept_id: {
                     required: function() {
                         let type = $('input[name="learner_type"]:checked').val();
                         return type == 1 || type == 2;
                     }
                 },
                 job_title: {
                     required: function() {
                         let type = $('input[name="learner_type"]:checked').val();
                         return type == 1 || type == 2;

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
                         return $("#instructorForm input[name=learner_id]").val() ===
                             ""; // Required only if learner_id is empty
                     },
                     passwordStrength: true,
                 },
                 password_confirmation: {
                     equalTo: "#instructorForm input[name=password]"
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
                 primary_location_id: {
                     required: "Please select a Site"
                 },
                 dept_id: {
                     required: "Please select a Department"
                 },
                 scheduling_role: {
                     required: "Please select a Scheduling Role"
                 },
                 job_title: {
                     required: "The Job Title field is required",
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
                 if (element.is("select") || element.is(":radio")) {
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

                 let user_id = $("#learnerForm").attr("data-id");
                 $('.error-text').text('');
                 let action = $("#learnerForm").attr("data-action");
                 let url = action === "edit" ?
                     "{{ route('learners.update', ':id') }}".replace(':id', user_id) :
                     "{{ route('learners.store') }}";
                 let method = action === "edit" ? "PUT" : "POST";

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
                             $('#instructorModal').modal('hide');
                             $('#instructors').append('<option value="' + response.learner.id +
                                 '" selected>' + response.learner.name + '</option>'
                             ); // Append response.learner;
                             show_success(response.message);
                             $('#submitBtn').text('Save').prop('disabled', false);
                             $('#submitBtn').find('.spinner-border').remove();

                         }
                     },
                     error: function(response) {
                         // $('button[type="submit"]').prop('disabled', false);
                         if (response.status == 422) {
                             display_errors(response.responseJSON.errors);
                         } else {
                             show_error(response.message);

                             $('#submitBtn').text('Save').prop('disabled', false);
                             $('#submitBtn').find('.spinner-border').remove();


                         }
                     }
                 });
             }

         });

         function display_errors(errors) {
             $("#instructorForm .error-text").text('');
             $.each(errors, function(key, value) {
                 $('.' + key + '_error').text(value[0]);
             });
         }


         function toggleGroupsDropdown() {
             const selectedRoles = $('#roles').val() || [];
             if (selectedRoles.includes('manager')) {
                 $('#groupsDiv').show();
             } else {
                 $('#groupsDiv').hide();
             }
         }

         function loadCompanies(selectedId = null) {
             $.ajax({
                 url: "{{ route('companies.fetch') }}",
                 type: "GET",
                 success: function(response) {

                     let companies = response.companies; // IMPORTANT FIX!

                     let select = $("#company_select");
                     select.empty();

                     select.append(`<option value="">Select an existing Company</option>`);

                     companies.forEach(function(company) {
                         let sel = (selectedId == company.id) ? "selected" : "";
                         select.append(
                             `<option value="${company.id}" ${sel}>${company.name}</option>`
                         );
                     });

                     select.trigger("change.select2");
                 }
             });
         }

         // Run on page load in case "manager" is pre-selected
         toggleGroupsDropdown();

         // Run whenever roles change
         $('#roles').on('change', toggleGroupsDropdown);

         $("#PFUploadPhoto").change(function() {
             if ($("#instructorForm").validate().element(this)) showPreview(this);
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

         //  Open Modal for Adding a New Admin
         $('#addInstructor').click(function() {
             $('#instructorForm')[0].reset();

             $('.error-text').text('');
             $('#learner_id').val('');
             $('#instructorModalLabel').text('Add Instructor');
             $('#instructorForm').attr('data-action', 'create');
             $('#submitBtn').text('Create');
             adminFormvalidator.resetForm(); // Reset validation messages
             $('.closephoto').show();
             $('#PFUploadPhoto').val('');
             $('#uploadzip-conv-browser img').attr('src', "");
             $('#instructorForm').find(".is-invalid").removeClass("is-invalid");
             $('input[name="learner_type"]:checked').trigger('change');
             $("#new-company-inline").hide();
             $("#showAddCompanyInput").show();
             $(".deactive_date").hide().html('');
             loadCompanies();

             $('#instructorModal').modal('show');
         });

         //*****************************add instructor form End*******************************//

         $(document).on('click', '#AddClassTemplate', function() {
             $('#locationModal').modal('show');
         });

         $(document).on('click', '.asarco-signature-example-btn', function(e) {
             e.preventDefault();
             e.stopPropagation();
             var $btn = $(this);
             $('#asarcoSignatureExampleImage').attr('src', $btn.attr('data-example-src'));
             $('#asarcoSignatureExampleTitle').text($btn.attr('data-example-title'));
             $('#asarcoSignatureExampleModal').appendTo('body').modal('show');
         });

         $(document).on('change', '#training_type_id', function() {
             let selectedOption = $(this).find(':selected');
             let color = selectedOption.data('color');
             let icon = selectedOption.data('icon');

             console.log("{{ asset('storage') }}/" + icon);

				 let fill = color ? color : '#ffc107';
				 $('#colorPreview').css(
						'background',
						'linear-gradient(120deg, color-mix(in srgb, ' + fill + ' 18%, #ffffff) 0%, #ffffff 60%)'
					);
            //  $('#colorPreview').css('background-color', color ? color : '#ffc107');
             $('#colorPicker').val(color ? color : '#ffc107');

             if (icon) {
                 let profileImagePath = "{{ asset('storage') }}/" + icon;
                 console.log('FINAL IMAGE PATH:', profileImagePath);

                 $('#IconImg').attr('src', profileImagePath);
             } else {
                 $('#IconImg').attr('src', "{{ config('custom.no_data_image') }}");
             }
         });


         $(document).on('change', '#is_certificate', function() {
             let isChecked = $(this).is(':checked');
             if (isChecked) {
                 $('#msha_div').show();
                 $('#asarco_div').show();
             } else {
                 $('#msha_div').hide();
                 $('#asarco_div').hide();
                 $('#asarco_certificate').prop('checked', false);
                 $('#msha_certificate').prop('checked', false);
                 $('#schedule_certificate_id').val('');
                 $('#schedule_certificate_div').hide();
             }
         });

         $(document).on('change', '#asarco_certificate', function() {
             let isChecked = $(this).is(':checked');
             if (isChecked) {
                 $('#schedule_certificate_div').show();
             } else {
                 $('#schedule_certificate_div').hide();
                 $('#schedule_certificate_id').val('');
             }
         });

         $(document).ready(function() {
             $('#locationTitle').on('input', function() {
                 let title = $(this).val();

                 // Transform the title into a slug
                 let slug = title.toLowerCase()
                     .trim() // Remove whitespace from start/end
                     .replace(/[\s- ]+/g, '_') // Replace spaces and hyphens with _
                     .replace(/[^\w]/g, '') // Remove all non-alphanumeric chars (except _)
                     .replace(/_+/g, '_'); // Replace multiple underscores with a single one

                 $('#slug').val(slug);
                 $('#url-display').text(slug);
                 $("#slug").valid();
             });

             $('#slug').on('input', function() {
                 let currentVal = $(this).val();
                 let cleanedVal = currentVal.toLowerCase().replace(/[^a-z0-9-_]/g, '');

                 if (currentVal !== cleanedVal) {
                     $(this).val(cleanedVal);
                 }

                 $('#url-display').text(cleanedVal);
             });
         });

         /* ***** End ***** */

         /* ============= file upload script =======================*
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                Start:: Select Documents Progress
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            ============= */
         let selectedFiles = [];
         let progressMap = {}; // Track file key → progress %
         const fileInput = document.getElementById('files');
         const dataTransfer = new DataTransfer();
         var total_file_size = 0;

         $('#files').on('change', function() {
             const files = Array.from(this.files);
             const allowed = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'mp4',
                 'heic',
                 'heif'
             ];
             var single_file_maxSize = {{ config('custom.all_scheduled_document_max_size', 100) }} * 1024 *
                 1024; // 10 MB
             var total_file_maxSize = {{ config('custom.all_scheduled_document_max_size', 100) }} * 1024 *
                 1024; // 10 MB


             let errors = [];

             files.forEach(file => {
                 const ext = file.name.split('.').pop().toLowerCase();
                 const key = file.name + '_' + file.size;
                 total_file_size += file.size;

                 // Total size check validation
                 if ((total_file_size) > total_file_maxSize) {
                     total_file_size -= file.size; // revert addition
                     showError('files',
                         'Total file size exceeds the allowed limit of {{ config('custom.all_scheduled_document_max_size', 100) }} MB'
                     );
                     return;
                 }

                 if (!allowed.includes(ext)) return errors.push(` ${file.name} (invalid type)`);
                 //  if (file.size > single_file_maxSize) return errors.push(` ${file.name} (too large)`);
                 if (progressMap[key]) return errors.push(` ${file.name} (already added)`);

                 selectedFiles.push(file);
                 progressMap[key] = 0;
             });

             if (errors.length) {
                 showError('files', " \n" + errors.join(",\n"));

             }
             renderAll(); // Refresh previews and progress
             this.value = ''; // Reset input to allow re-selection
         });


         function renderAll() {
             $('#clearAll').toggle(selectedFiles.length > 0); // Show/hide master clear
             $('#previewArea').empty();
             $('#progressArea').empty();

             dataTransfer.items.clear();


             selectedFiles.forEach((file, index) => {
                 dataTransfer.items.add(file);

                 const ext = file.name.split('.').pop().toLowerCase();
                 const key = file.name + '_' + file.size;
                 const id = 'progress_' + btoa(key).replace(/[^a-z0-9]/gi, '');

                 // === Preview with Close Button ===
                 const icon = {
                     pdf: '📄',
                     heic: '📄',
                     heif: '📄',
                     xls: '📊',
                     xlsx: '📊',
                     doc: '📝',
                     docx: '📝',
                     ppt: '📽️',
                     pptx: '📽️'

                 } [ext] || '📁';

                 let previewHtml =
                     `<div class="file-box" id="preview-${key}" style="display:inline-block;position:relative;margin:5px;text-align:center">`;


                 let fileRowHtml =
                     `<div class="file-item" id="file-row-${key}" style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">`;

                 if (['jpg', 'jpeg', 'png'].includes(ext)) {
                     const reader = new FileReader();
                     reader.onload = e => {
                         fileRowHtml +=
                             `<div><img src="${e.target.result}" style="height:60px;width:60px;border:1px solid #ccc;"></div>`;
                         fileRowHtml += getFileDetailsHTML(file, key, id);
                         $('#previewArea').append(fileRowHtml);
                         animateIfNeeded(id, key);
                     };
                     reader.readAsDataURL(file);
                 } else {
                     fileRowHtml += `<div style="font-size:40px;">${icon}</div>`;
                     fileRowHtml += getFileDetailsHTML(file, key, id);
                     $('#previewArea').append(fileRowHtml);
                     animateIfNeeded(id, key);
                 }
                 // Animate only new
                 // if (progressMap[key] === 0) animateProgress(id, key);
             });
         }

         // === Handle remove click files ===.
         $(document).on('click', '.remove-btn', function(event) {
             const key = $(this).data('key');
             const fileSize = $(this).data('file-size');
             total_file_size -= fileSize;
             // Remove from selectedFiles
             selectedFiles = selectedFiles.filter(f => (f.name + '_' + f.size) !== key);
             delete progressMap[key];


             // Re-render everything
             renderAll();
         });

         function getFileDetailsHTML(file, key, id) {
             return `
                <div style="flex:1;">
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <small style="font-weight:bold;">${file.name}</small>
                        <button type="button" class="remove-btn" data-key="${key}" data-file-size="${file.size}" style="cursor:pointer;color:red;"><i class="ti ti-x"></i></button>
                    </div>
                    <div class="progress" style="height:8px;margin-top:5px;">
                        <div id="${id}" class="progress-bar bg-info" style="width:${progressMap[key]}%;">${progressMap[key]}%</div>
                    </div>
                </div>
            </div>`;
         }

         function animateIfNeeded(id, key) {
             if (progressMap[key] === 0) animateProgress(id, key);
         }

         function animateProgress(id, key) {
             let percent = 1;
             const bar = $('#' + id);
             const interval = setInterval(() => {
                 percent += Math.floor(Math.random() * 10) + 1;
                 if (percent >= 100) {
                     percent = 100;
                     clearInterval(interval);
                     bar.addClass('bg-success');
                 }
                 progressMap[key] = percent;
                 bar.css('width', percent + '%').text(percent + '%');
             }, 80);
         }

         function showError(id, message) {
             $('#' + id).addClass('is-invalid');
             $('#' + id + '_error').text(message);
         }

         /* =============
         End:: Select Documents Progress
         ============= */
     </script>

     <script>
         /*=======================validation and create shcedule script======================================*/
         let isAvailable = false;
         $(".timepicker").flatpickr({
             enableTime: true,
             noCalendar: true,
             disableMobile: "true",
             dateFormat: "H:i",
         });
         $(".datepicker").flatpickr({
             enableTime: true,
             disableMobile: "true",
             dateFormat: "Y-m-d",
             enableTime: false,
         });

         $(function() {
             initDualList('learner'); // for learners
             initDualList('group'); // for groups
         });

         /*=======================recurrence script======================================*/
         function isRecurringSchedule() {
             return $('input[name="is_recurring"]:checked').val() === '1';
         }

         // Yearly month & date picker (user sees "August 15", the field posts a full Y-m-d
         // date whose year is ignored server-side — only month/day drive the recurrence)
         const yearlyMonthDayPicker = flatpickr('#yearly_month_day', {
             dateFormat: 'Y-m-d',
             altInput: true,
             altFormat: 'F j',
             disableMobile: true,
             onChange: function() {
                 updateRecurrenceUI();
             }
         });

         $('input[name="is_recurring"]').on('change', function() {
             if (isRecurringSchedule()) {
                 $('#recurrence_box').slideDown();
                 syncRecurrenceStartDay();
                 updateRecurrenceUI();
             } else {
                 $('#recurrence_box').slideUp();
             }
         });

         $('.recurrence-pattern').on('change', updateRecurrenceUI);
         $(document).on('change', '.monthly-ordinal, .monthly-weekday', updateRecurrenceUI);

         function updateRecurrenceUI() {
             const pattern = $('input[name="recurrence_pattern"]:checked').val();

             // Interval only applies to daily; other patterns always recur every 1
             $('#interval_box').toggle(pattern === 'daily');

             $('#weekly_days_box').toggle(pattern === 'weekly');
             $('#monthly_options_box').toggle(pattern === 'monthly');
             $('#yearly_options_box').toggle(pattern === 'yearly');

             const startDate = $('#scheduled_on').val();
             const dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
             let hint = '';
             if (pattern === 'daily') {
                 const n = parseInt($('#recurrence_interval').val()) || 1;
                 hint = n === 1 ?
                     'Occurs every day in given date range.' :
                     'Occurs every ' + n + ' days in given date range.';
             } else if (pattern === 'weekly') {
                 const selectedDay = $('input[name="recurrence_days"]:checked').val();
                 hint = selectedDay !== undefined ?
                     'Occurs every ' + dayNames[parseInt(selectedDay)] + ' in given date range.' :
                     'Occurs every week on the selected day.';
             } else if (pattern === 'monthly') {
                 const ordinal = $('input[name="monthly_ordinal"]:checked').val() || 'first';
                 const weekday = dayNames[parseInt($('input[name="monthly_weekday"]:checked').val() || 0)];
                 hint = 'Occurs every ' + ordinal + ' ' + weekday + ' of the month in given date range.';
             } else if (pattern === 'yearly') {
                 // Default the yearly picker to the start date until the user picks a day
                 if (!$('#yearly_month_day').val() && startDate) {
                     yearlyMonthDayPicker.setDate(startDate, false);
                 }
                 const yearlyVal = $('#yearly_month_day').val();
                 hint = yearlyVal ?
                     'Occurs every year on ' + moment(yearlyVal, 'YYYY-MM-DD').format('MMMM D') + ' in given date range.' :
                     'Occurs every year on the selected month & date.';
             }
             $('#recurrence_hint').text(hint).toggle(hint !== '');
             syncRecurrenceStartDisplay();
         }

         // Mirror the "Start On" date into the Range of Recurrence section
         function syncRecurrenceStartDisplay() {
             const startDate = $('#scheduled_on').val();
             $('#recurrence_start_display').val(startDate ? moment(startDate).format('YYYY-MM-DD') : '');
         }

         // Auto-select the weekday of the start date (like Outlook), for both the weekly
         // day radio and the monthly "nth weekday" radios
         function syncRecurrenceStartDay() {
             const startDate = $('#scheduled_on').val();
             if (!startDate) return;
             const start = moment(startDate);
             $('#recurrence_day_' + start.day()).prop('checked', true);
             $('#monthly_weekday_' + start.day()).prop('checked', true);
             const nth = Math.ceil(start.date() / 7);
             const ordinals = {
                 1: 'first',
                 2: 'second',
                 3: 'third',
                 4: 'fourth'
             };
             $('#monthly_ordinal_' + (ordinals[nth] || 'last')).prop('checked', true);
             $('#recurrence_days_error').hide();
         }

         $('#scheduled_on').on('change', function() {
             if (isRecurringSchedule()) {
                 syncRecurrenceStartDay();
                 updateRecurrenceUI();
             }
         });

         $(document).on('change', '.recurrence-day', function() {
             if ($('.recurrence-day:checked').length) {
                 $('#recurrence_days_error').hide();
             }
             updateRecurrenceUI();
         });

         $('#recurrence_interval').on('change input', updateRecurrenceUI);

         $('input[name="recurrence_certificate_mode"]').on('change', function() {
             const perSchedule = $('input[name="recurrence_certificate_mode"]:checked').val() === 'per_schedule';
             $('#cert_mode_hint').text(perSchedule ?
                 'Note: Certificates are generated for every schedule in this recurrence.' :
                 'Note: All learners selected when adding the meeting will be automatically enrolled in the recurring meeting series. Learners can also enroll in the series before completing the first meeting. If a learner enrolls in any one class within the series, they will automatically be enrolled in all Classes in Series and will be required to complete all classes in the series.Certificates will be generated only after the learner completes the last schedule in the recurring series.');

             // Carry learners is optional for Bulk Schedule only — always start unchecked.
             // Recurring Meetings always carry learners to every occurrence.
             if (perSchedule) {
                 $('#carry_learners').prop('checked', false);
                 $('#carry_learners_row').show();
             } else {
                 $('#carry_learners').prop('checked', true);
                 $('#carry_learners_row').hide();
             }
         }).trigger('change');

         // When any submit button is clicked
         $('#settingform button[type="submit"]').click(function() {
             // Set the hidden field value based on clicked button's data-action
             $('#is_draft').val($(this).data('action'));
             captureAsarcoSignatures();
         });

         let asarcoLeftPad = null;
         let asarcoRightPad = null;
         let asarcoPadsReady = false;
         const asarcoSignatoryDefaultsByTemplate = @json($asarcoSignatoryDefaultsByTemplate ?? []);

         function setAsarcoSideSignaturePreview(side, src) {
             if (typeof showAsarcoSignatureOnPad === 'function') {
                 showAsarcoSignatureOnPad(side, src || null, null, true);
             }
         }

         function applyAsarcoTemplateSignatories() {
             const templateId = String($('#training_template').val() || '');
             const enabled = parseInt($('#training_template option:selected').data('asarco-certificate'), 10) === 1;
             if (!enabled || !templateId) {
                 return;
             }
             const data = asarcoSignatoryDefaultsByTemplate[templateId] || {};
             $('#left_side_name_title').val(data.left_side_name_title || '');
             $('#right_side_name_title').val(data.right_side_name_title || '');
             if (asarcoLeftPad) {
                 asarcoLeftPad.clear();
             }
             if (asarcoRightPad) {
                 asarcoRightPad.clear();
             }
             setAsarcoSideSignaturePreview('left', data.left_side_signature || null);
             setAsarcoSideSignaturePreview('right', data.right_side_signature || null);
         }

         function toggleAsarcoCertificateSignatories() {
             const enabled = parseInt($('#training_template option:selected').data('asarco-certificate'), 10) === 1;
             $('#asarco-certificate-signatories').toggle(enabled);
             if (enabled) {
                 applyAsarcoTemplateSignatories();
                 setTimeout(function() {
                     if (!asarcoPadsReady) {
                         initAsarcoSignaturePads();
                         asarcoPadsReady = true;
                     }
                 }, 50);
             }
             if (!enabled && $('#settingform').data('validator')) {
                 $('#left_side_name_title, #right_side_name_title, #left_side_signature, #right_side_signature')
                     .each(function() {
                         $(this).removeClass('is-invalid');
                         $(this).closest('.form-setting').find('label.error').remove();
                     });
             }
         }

         function isAsarcoCertificateEnabled() {
             return $('#asarco-certificate-signatories').is(':visible');
         }

         function sizeAsarcoCanvas(canvas) {
             if (!canvas) {
                 return;
             }
             canvas.width = canvas.offsetWidth;
             canvas.height = canvas.offsetHeight;
         }

         function initAsarcoSignaturePads() {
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
                sizeAsarcoCanvas(leftCanvas);
                asarcoLeftPad = new SignaturePad(leftCanvas, padOptions);
                leftCanvas.asarcoPad = asarcoLeftPad;
                var leftPreview = leftCanvas.closest('.asarco-signature-wrap').getAttribute('data-preview-src');
                if (leftPreview) {
                    showAsarcoSignatureOnPad('left', leftPreview);
                }
            }
            if (rightCanvas && typeof SignaturePad !== 'undefined') {
                sizeAsarcoCanvas(rightCanvas);
                asarcoRightPad = new SignaturePad(rightCanvas, padOptions);
                rightCanvas.asarcoPad = asarcoRightPad;
                var rightPreview = rightCanvas.closest('.asarco-signature-wrap').getAttribute('data-preview-src');
                if (rightPreview) {
                    showAsarcoSignatureOnPad('right', rightPreview);
                }
            }
         }

         function captureAsarcoSignatures() {
             if (asarcoLeftPad && !asarcoLeftPad.isEmpty() && $('#left_side_signature').closest('.asarco-signature-wrap').attr('data-signature-locked') !== '1') {
                 $('#left_side_signature').val(asarcoLeftPad.toDataURL('image/png'));
             }
             if (asarcoRightPad && !asarcoRightPad.isEmpty() && $('#right_side_signature').closest('.asarco-signature-wrap').attr('data-signature-locked') !== '1') {
                 $('#right_side_signature').val(asarcoRightPad.toDataURL('image/png'));
             }
         }

         $(document).on('click', '.asarco-clear-signature', function() {
             const side = $(this).data('side');
             if (side === 'left' && asarcoLeftPad) {
                 asarcoLeftPad.clear();
                 asarcoLeftPad.on();
                 $('#left_side_signature').val('');
                 $('#left_side_signature_cleared').val('1');
                $('.asarco-existing-signature[data-side="left"]').not('.asarco-view-signature').remove();
                $('.asarco-signature-file[data-side="left"]').val('');
                $('#left_side_signature').closest('.asarco-signature-wrap').attr('data-has-existing', '0').attr('data-signature-locked', '0').removeAttr('data-preview-src');
                var leftCanvas = document.getElementById('left_side_signature_pad');
                if (leftCanvas) {
                    leftCanvas.asarcoLoadToken = (leftCanvas.asarcoLoadToken || 0) + 1;
                }
             }
             if (side === 'right' && asarcoRightPad) {
                 asarcoRightPad.clear();
                 asarcoRightPad.on();
                 $('#right_side_signature').val('');
                 $('#right_side_signature_cleared').val('1');
                $('.asarco-existing-signature[data-side="right"]').not('.asarco-view-signature').remove();
                $('.asarco-signature-file[data-side="right"]').val('');
                $('#right_side_signature').closest('.asarco-signature-wrap').attr('data-has-existing', '0').attr('data-signature-locked', '0').removeAttr('data-preview-src');
                var rightCanvas = document.getElementById('right_side_signature_pad');
                if (rightCanvas) {
                    rightCanvas.asarcoLoadToken = (rightCanvas.asarcoLoadToken || 0) + 1;
                }
             }
         });

         $('#settingform').on('submit', function() {
             captureAsarcoSignatures();
         });

         toggleAsarcoCertificateSignatories();

         function checkAvailability(callback) {
             let id = $('#training_room').val();
             let trainingType = $('input[name="training_type"]:checked').val();

             $('.validation-msg').hide();
             $('.failure-msg').hide();
             $('.sucess-msg').hide();

             //  If training type = 2, skip AJAX check entirely
             if (trainingType == '1') {
                 $('.sucess-msg').show(); // optional, if you still want a success message
                 if (typeof callback === 'function') {
                     callback(true); // assume available
                 }
                 return; // exit early — no AJAX call
             }

             //  If training type != 2, proceed with normal availability check
             if (id) {
                 $.ajax({
                     url: "{{ route('check-room-availability', ':id') }}".replace(':id', id),
                     type: "POST",
                     data: {
                         scheduled_on: $('#scheduled_on').val(),
                         _token: "{{ csrf_token() }}"
                     },
                     success: function(response) {
                         let isAvailable = false;

                         if (response.is_available) {
                             isAvailable = true;
                             $('.sucess-msg').show();
                         } else {
                             $('.failure-msg').show();
                         }

                         if (typeof callback === 'function') {
                             callback(isAvailable);
                         }
                     },
                     error: function() {
                         console.error("Error checking availability");
                         if (typeof callback === 'function') {
                             callback(false);
                         }
                     }
                 });
             } else {
                 $('.validation-msg').show();
                 if (typeof callback === 'function') {
                     callback(false);
                 }
             }
         }

         $.validator.addMethod("timeOrder", function(value, element) {
             const start = $('#scheduled_from').val();
             const end = $('#scheduled_to').val();
             if (!start || !end) return true; // skip if one is empty
             return start < end;
         }, "Start time must be before end time");

         $.validator.addMethod("recurrenceEndAfterStart", function(value, element) {
             if (!isRecurringSchedule() || !value) return true;
             const start = $('#scheduled_on').val();
             if (!start) return true;
             return moment(value, 'YYYY-MM-DD').isAfter(moment(start, 'YYYY-MM-DD'));
         }, "End date must be after the schedule start date");

         $.validator.addMethod("recurrenceMaxRange", function(value, element) {
             if (!isRecurringSchedule() || !value) return true;
             const start = $('#scheduled_on').val();
             if (!start) return true;
             // Yearly recurrence allows a longer range (5 years), other patterns 2 years
             const maxYears = $('input[name="recurrence_pattern"]:checked').val() === 'yearly' ? 5 : 2;
             return moment(value, 'YYYY-MM-DD').isSameOrBefore(moment(start, 'YYYY-MM-DD').add(maxYears, 'years'));
         }, function() {
             const maxYears = $('input[name="recurrence_pattern"]:checked').val() === 'yearly' ? 5 : 2;
             return "Recurrence range cannot exceed " + maxYears + " years from the start date";
         });


         $.validator.addMethod("asarcoSignatureRequired", function(value, element) {
             if (!isAsarcoCertificateEnabled()) {
                 return true;
             }
             const side = $(element).data('side');
             const pad = side === 'left' ? asarcoLeftPad : asarcoRightPad;
             const hasExisting = parseInt($(element).closest('.asarco-signature-wrap').attr('data-has-existing'), 10) === 1;
             if (pad && !pad.isEmpty()) {
                 return true;
             }
             if (value && String(value).indexOf('data:image') === 0) {
                 return true;
             }
             return hasExisting;
         }, "Please add a signature");

         // Initialize form validation
         $("#settingform").validate({
             ignore: [],
             rules: {
                 title: {
                     required: true
                 },
                 training_type_id: {
                     required: true
                 },
                 template_id: {
                     required: true
                 },
                 'instructors[]': {
                     required: true
                 },
                 training_type: {
                     required: true
                 },
                 room_id: {
                     required: $('input[name="training_type"]:checked').val() == '1' ? true : false
                 },
                 scheduled_on: {
                     required: true,
                 },
                 scheduled_from: {
                     required: true,
                     timeOrder: true
                 },
                 scheduled_to: {
                     required: true,
                     timeOrder: true
                 },
                 left_side_name_title: {
                     required: isAsarcoCertificateEnabled
                 },
                 right_side_name_title: {
                     required: isAsarcoCertificateEnabled
                 },
                 left_side_signature: {
                     asarcoSignatureRequired: true
                 },
                 right_side_signature: {
                     asarcoSignatureRequired: true
                 },
                 recurrence_interval: {
                     required: function() {
                         return isRecurringSchedule() &&
                             $('input[name="recurrence_pattern"]:checked').val() === 'daily';
                     },
                     digits: true,
                     min: 1,
                     max: 99
                 },
                 yearly_month_day: {
                     required: function() {
                         return isRecurringSchedule() &&
                             $('input[name="recurrence_pattern"]:checked').val() === 'yearly';
                     }
                 },
                 recurrence_end_date: {
                     required: isRecurringSchedule,
                     recurrenceEndAfterStart: true,
                     recurrenceMaxRange: true
                 }
             },
             messages: {
                 title: "Please enter title.",
                 training_type_id: "Please select a training type.",
                 template_id: "Please select a template.",
                 training_type: "Please select training type.",
                 room_id: "Please select a room.",
                 scheduled_on: "Please select a date",
                 scheduled_from: {
                     required: "Please select a start time",
                     timeOrder: "Start time must be before end time"
                 },
                 'instructors[]': "Please select at least one instructor",
                 scheduled_to: {
                     required: "Please select an end time",
                     timeOrder: "End time must be after start time"
                 },
                 left_side_name_title: "Please enter the left side name and title",
                 right_side_name_title: "Please enter the right side name and title",
                 left_side_signature: "Please add the left side signature",
                 right_side_signature: "Please add the right side signature",
                 recurrence_interval: {
                     required: "Please enter the recurrence interval",
                     digits: "Interval must be a whole number",
                     min: "Interval must be at least 1",
                     max: "Interval cannot exceed 99"
                 },
                 yearly_month_day: {
                     required: "Please select the month and date for yearly recurrence"
                 },
                 recurrence_end_date: {
                     required: "Please select the recurrence end date",
                     recurrenceEndAfterStart: "End date must be after the schedule start date"
                 }
             },
             errorPlacement: function(error, element) {
                 error.addClass('text-danger small');
                 if (element.closest('.asarco-signature-wrap').length) {
                     error.insertAfter(element.closest('.asarco-signature-wrap'));
                 } else if (element.is('#left_side_name_title, #right_side_name_title')) {
                     error.insertAfter(element);
                 } else if (element.parent('.form-setting').length) {
                     error.appendTo(element.parent('.form-setting'));
                 } else {
                     error.insertAfter(element);
                 }
             },
             highlight: function(element) {
                 $(element).addClass('is-invalid');
             },
             unhighlight: function(element) {
                 $(element).removeClass('is-invalid');
             },
             submitHandler: function(form) {
                 captureAsarcoSignatures();
                 // Custom submit handler
                 // Add your condition here

                 // Recurring weekly pattern needs at least one weekday selected
                 if (isRecurringSchedule() &&
                     $('input[name="recurrence_pattern"]:checked').val() === 'weekly' &&
                     $('.recurrence-day:checked').length === 0) {
                     $('#recurrence_days_error').show();
                     $('html, body').animate({
                         scrollTop: $('#weekly_days_box').offset().top - 150
                     }, 400);
                     return false;
                 }

                 //  CRITICAL FIX: attach files HERE
                 const fileInput = document.getElementById('files');
                 if (fileInput && dataTransfer.files.length > 0) {
                     fileInput.files = dataTransfer.files;
                 }


                 $('#selected_learners').val(
                     (window.selected_learner || [])
                     .filter(l => l.id && parseInt(l.id) > 0)
                     .map(l => `${l.id}:${l.isRequired ? 1 : 0}`)
                     .join(',')
                 );

                 $('#selected_groups').val(
                     (window.selected_group || [])
                     .filter(g => g.id && parseInt(g.id) > 0)
                     .map(g => `${g.id}:${g.isRequired ? 1 : 0}`)
                     .join(',')
                 );

                 //  $('#selected_learners').val((window.selected_learner || []).map(l => l.id).join(','));
                 //  $('#selected_groups').val((window.selected_group || []).map(g => g.id).join(','));

                 checkAvailability(function(isAvailable) {
                     let trainingType = $('input[name="training_type"]:checked').val();
                     if (trainingType == '1') {
                         $('.capacity-msg').hide();

                         confirmRecurrenceAndSubmit(form);
                     } else if (isAvailable) {
                         console.log("Form is valid and available. Submitting...");
                         let capacity = checkCapacity();

                         if (capacity) {
                             $('.capacity-msg').hide();
                             confirmRecurrenceAndSubmit(form);
                         } else {
                             Swal.fire({
                                     title: `<div class="modal-header"> <div class="mod-hed-flex"> <div class="mod-title-logo"><img src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"></div> <div class="modal-main-title"> <h5 class="modal-title">Class Schedule</h5> <span>Maximum Capacity Reached.</span></div></div></div>`,
                                     text: 'You cannot add more learners. Please remove some to proceed.',
                                     showCloseButton: true,
                                     confirmButtonText: 'Yes, Accept it!',
                                     customClass: {
                                         popup: 'my-custom-popup cust-pop-mess larger-pop-mess',
                                         title: 'my-custom-title p-0',
                                         confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                                         cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                                         icon: 'my-custom-icon swal2-warning'
                                     }
                                 })
                                 .then(() => {
                                     $('html, body').animate({
                                         scrollTop: $('#inviteLearnerView').offset()?.top -
                                             100
                                     }, 600);
                                 });
                         }
                     }
                 });
             }
         });

         /* Recurring schedules get a confirmation popup listing every date that will be
            created; Confirm submits the form, Cancel returns to the form for changes. */
         function confirmRecurrenceAndSubmit(form) {
             if (!isRecurringSchedule()) {
                 form.submit();
                 return;
             }

             $.ajax({
                 url: "{{ route('class_schedule.recurrence_preview') }}",
                 type: "POST",
                 data: {
                     _token: "{{ csrf_token() }}",
                     is_recurring: 1,
                     scheduled_on: $('#scheduled_on').val(),
                     recurrence_pattern: $('input[name="recurrence_pattern"]:checked').val(),
                     recurrence_interval: $('#recurrence_interval').val(),
                     recurrence_days: $('input[name="recurrence_days"]:checked').val(),
                     monthly_ordinal: $('input[name="monthly_ordinal"]:checked').val(),
                     monthly_weekday: $('input[name="monthly_weekday"]:checked').val(),
                     yearly_month_day: $('#yearly_month_day').val(),
                     recurrence_end_date: $('#recurrence_end_date').val()
                 },
                 success: function(response) {
                     if (!response.status) {
                         Swal.fire({
                             title: `<div class="modal-header"> <div class="mod-hed-flex"> <div class="mod-title-logo"><img src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"></div> <div class="modal-main-title"> <h5 class="modal-title">Class Schedule</h5> <span>Recurrence Preview Failed</span></div></div></div>`,
                             text: response.message || 'Unable to generate the recurrence preview.',
                             showCloseButton: true,
                             confirmButtonText: 'OK',
                             customClass: {
                                 popup: 'my-custom-popup cust-pop-mess larger-pop-mess',
                                 title: 'my-custom-title p-0',
                                 confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                                 icon: 'my-custom-icon swal2-warning'
                             }
                         });
                         return;
                     }

                     const timeFrom = $('#scheduled_from').val();
                     const timeTo = $('#scheduled_to').val();
                     const timeRange = (timeFrom && timeTo) ?
                         moment(timeFrom, 'HH:mm').format('hh:mm A') + ' - ' + moment(timeTo, 'HH:mm').format(
                             'hh:mm A') :
                         '-';
                     const totalCount = 1 + response.dates.length;

                     const certPerSchedule = $('input[name="recurrence_certificate_mode"]:checked').val() !==
                         'last_schedule';
                     // Recurring Meetings always carry learners; Bulk Schedule uses the checkbox.
                     const carryLearners = !certPerSchedule || $('#carry_learners').is(':checked');
                     const learnerCount = (window.selected_learner || []).filter(l => l.id && parseInt(l.id) > 0)
                         .length;
                     const groupCount = (window.selected_group || []).filter(g => g.id && parseInt(g.id) > 0)
                         .length;
                     const hasInvitees = (learnerCount + groupCount) > 0;
                     const isDraft = $('#is_draft').val() == '1';

                     /* ---------- Reusable tag snippets ---------- */
                     const certTag =
                         '<span class="rp-tag rp-tag-cert"><i class="ti ti-certificate"></i> Certificate</span>';
                     const learnersTag =
                         '<span class="rp-tag rp-tag-learners"><i class="ti ti-users"></i> Learners invited</span>';

                     /* ---------- One timeline row per occurrence ---------- */
                     const buildOccurrence = function(index, date, isMaster, hasCertificate, hasLearners) {
                         return '<li class="rp-occurrence ' + (isMaster ? 'rp-main' : (isDraft ? 'rp-draft' :
                                 'rp-main')) + '">' +
                             '<span class="rp-node">' + index + '</span>' +
                             '<div class="rp-occ-info">' +
                             '<div class="rp-occ-date">' + date + '</div>' +
                             '<div class="rp-occ-time"><i class="ti ti-clock"></i> ' + timeRange + '</div>' +
                             '</div>' +
                             '<div class="rp-occ-tags">' +
                             (isMaster ?
                                 '<span class="rp-tag rp-tag-main">Main schedule</span>' :
                                 (isDraft ? '<span class="rp-tag rp-tag-draft">Draft</span>' :
                                     '<span class="rp-tag rp-tag-main">Scheduled</span>')) +
                             (hasLearners ? learnersTag : '') +
                             (hasCertificate ? certTag : '') +
                             '</div>' +
                             '</li>';
                     };

                     /* Certificate: every row in per-schedule mode, only the final occurrence in
                        last-schedule mode. Learners tag: master always; others only when carried forward. */
                     let rowsHtml = buildOccurrence(
                         1, response.master, true,
                         certPerSchedule || response.dates.length === 0,
                         hasInvitees
                     );
                     response.dates.forEach(function(date, i) {
                         rowsHtml += buildOccurrence(
                             i + 2, date, false,
                             certPerSchedule || i === response.dates.length - 1,
                             carryLearners && hasInvitees
                         );
                     });

                     //      let listHtml = '<div class="text-start">';

                     //      /* Summary strip */
                     //      listHtml += '<div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 12px">';
                     //      listHtml += '<div style="flex: 1; min-width: 140px; background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 8px 12px;">' +
                     //          '<div style="font-size: 11px; text-transform: uppercase; letter-spacing: .4px; color: #868e96;">Total Schedules</div>' +
                     //          '<div style="font-size: 18px; font-weight: 700; color: #d32f2f;">' + totalCount + '</div></div>';
                     //      listHtml += '<div style="flex: 1; min-width: 140px; background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 8px 12px;">' +
                     //          '<div style="font-size: 11px; text-transform: uppercase; letter-spacing: .4px; color: #868e96;">Time</div>' +
                     //          '<div style="font-size: 15px; font-weight: 600; color: #212529;"><i class="ti ti-clock"></i> ' + timeRange + '</div></div>';

                     //    /*  listHtml += '<div style="flex: 1; min-width: 140px; background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 8px 12px;">' +
                     //          '<div style="font-size: 11px; text-transform: uppercase; letter-spacing: .4px; color: #868e96;">Invited</div>' +
                     //          '<div style="font-size: 15px; font-weight: 600; color: #212529;"><i class="ti ti-users"></i> ' + learnerCount + ' learner(s), ' + groupCount + ' group(s)</div></div>';*/

                     //      listHtml += '</div>';

                     //      /* Schedule list */

                     //      listHtml += '<div style="max-height: 250px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 8px">';
                     //      listHtml += '<table style="width: 100%; border-collapse: collapse; font-size: 14px;">';
                     //      listHtml += '<thead><tr>' +
                     //          '<th style="' + thStyle + '">#</th>' +
                     //          '<th style="' + thStyle + '">Date</th>' +
                     //          '<th style="' + thStyle + '">Time</th>' +
                     //          '<th style="' + thStyle + '">Status</th>' +
                     //          '</tr></thead>';
                     //      listHtml += '<tbody>' + rowsHtml + '</tbody></table></div>';

                     //      /* Learner carry-forward status */
                     //      if (carryLearners) {
                     //          listHtml += '<div style="margin-top: 12px; padding: 10px 12px; border-radius: 8px; background: #ebfbee; border: 1px solid #b2f2bb; color: #2b8a3e; font-size: 13px;">' +
                     //              '<i class="ti ti-user-check"></i> <strong>Learners carried forward:</strong> the ' + learnerCount +
                     //              ' learner(s) and ' + groupCount + ' group(s) of this schedule will be copied to every occurrence.</div>';
                     //      } else {
                     //          listHtml += '<div style="margin-top: 12px; padding: 10px 12px; border-radius: 8px; background: #fff9db; border: 1px solid #ffe066; color: #997404; font-size: 13px;">' +
                     //              '<i class="ti ti-user-off"></i> <strong>Learners NOT carried forward:</strong> only the main schedule gets the invited learners; occurrences will be created without learners.</div>';
                     //      }

                     //      /* Certificate generation mode */
                     //      if (certPerSchedule) {
                     //          listHtml += '<div style="margin-top: 8px; padding: 10px 12px; border-radius: 8px; background: #e7f5ff; border: 1px solid #a5d8ff; color: #1971c2; font-size: 13px;">' +
                     //              '<i class="ti ti-certificate"></i> <strong>Certificate per schedule:</strong> a certificate is generated for every schedule in this recurrence.</div>';
                     //      } else {
                     //          const lastDate = response.dates.length ? response.dates[response.dates.length - 1] : response.master;
                     //          listHtml += '<div style="margin-top: 8px; padding: 10px 12px; border-radius: 8px; background: #e7f5ff; border: 1px solid #a5d8ff; color: #1971c2; font-size: 13px;">' +
                     //              '<i class="ti ti-certificate"></i> <strong>Certificate on last schedule only:</strong> the certificate is generated only for the final schedule (' + lastDate + ').</div>';
                     //      }

                     //      listHtml += '<p class="small text-muted mt-2 mb-0"><i class="ti ti-info-circle"></i> The recurring occurrences will be generated as draft schedules.</p>';
                     //         // , which you can review and publish from the schedule list.</p>';
                     //      listHtml += '</div>';

                     /* ---------- Assemble popup body ---------- */
                     let listHtml = '<div class="rp-wrap text-start">';

                     /* Summary chips */
                     listHtml += '<div class="rp-summary">' +
                         '<div class="rp-chip">' +
                         '<div class="rp-chip-label"><i class="ti ti-calendar"></i> Total schedules</div>' +
                         '<div class="rp-chip-value rp-red">' + totalCount + '</div>' +
                         '</div>' +
                         '<div class="rp-chip">' +
                         '<div class="rp-chip-label"><i class="ti ti-clock"></i> Class time</div>' +
                         '<div class="rp-chip-value">' + timeRange + '</div>' +
                         '</div>' +
                         '</div>';

                     /* Occurrence timeline */
                     listHtml += '<div class="rp-section-label">Schedule occurrences</div>';
                     listHtml += '<div class="rp-timeline-scroll"><ol class="rp-timeline">' + rowsHtml +
                         '</ol></div>';

                     /* Consolidated notes */
                     listHtml += '<div class="rp-notes"><div class="rp-notes-head">Before you confirm</div>';

                     /* Note 1 — learner carry-forward */
                     if (carryLearners) {
                         listHtml += '<div class="rp-note rp-note-good">' +
                             '<span class="rp-note-icon"><i class="ti ti-user-check"></i></span>' +
                             '<p><strong>Learners carried forward.</strong> The ' + learnerCount +
                             ' learner(s) and ' + groupCount +
                             ' group(s) of this schedule will be copied to every occurrence.</p>' +
                             '</div>';
                     } else {
                         listHtml += '<div class="rp-note rp-note-warn">' +
                             '<span class="rp-note-icon"><i class="ti ti-user-x"></i></span>' +
                             '<p><strong>Learners are not carried forward.</strong> Only the main schedule keeps the invited learners — the other occurrences are created without learners.</p>' +
                             '</div>';
                     }

                     /* Note 2 — certificate mode */
                     if (certPerSchedule) {
                         listHtml += '<div class="rp-note rp-note-info">' +
                             '<span class="rp-note-icon"><i class="ti ti-certificate"></i></span>' +
                             '<p><strong>Certificate per schedule.</strong> A certificate is generated for every schedule in this recurrence.</p>' +
                             '</div>';
                     } else {
                         const lastDate = response.dates.length ? response.dates[response.dates.length - 1] :
                             response.master;
                         listHtml += '<div class="rp-note rp-note-info">' +
                             '<span class="rp-note-icon"><i class="ti ti-certificate"></i></span>' +
                             '<p><strong>Certificate on the last schedule only.</strong> The certificate is generated for the final occurrence — ' +
                             lastDate + '.</p>' +
                             '</div>';
                     }

                     /* Note 3 — draft / scheduled status */
                     if (isDraft) {
                         listHtml += '<div class="rp-note rp-note-plain">' +
                             '<span class="rp-note-icon"><i class="ti ti-info-circle"></i></span>' +
                             '<p><strong>Saved as drafts.</strong> Recurring occurrences are generated as draft schedules you can review and publish from the schedule list.</p>' +
                             '</div>';
                     } else {
                         listHtml += '<div class="rp-note rp-note-plain">' +
                             '<span class="rp-note-icon"><i class="ti ti-info-circle"></i></span>' +
                             '<p><strong>Scheduled.</strong> All recurring occurrences will be created as scheduled trainings.</p>' +
                             '</div>';
                     }

                     listHtml += '</div>'; /* .rp-notes */
                     listHtml += '</div>'; /* .rp-wrap */


                     Swal.fire({
                         title: `<div class="modal-header"> <div class="mod-hed-flex"> <div class="mod-title-logo"><img src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"></div> <div class="modal-main-title"> <h5 class="modal-title">Class Schedule</h5> <span>Confirm Recurring Schedules</span></div></div></div>`,
                         html: listHtml,
                         width: '680px',
                         showCloseButton: true,
                         showCancelButton: true,
                         confirmButtonText: 'Confirm & Save',
                         cancelButtonText: 'Cancel',
                         customClass: {
                             popup: 'my-custom-popup cust-pop-mess larger-pop-mess recurrence-preview',
                             title: 'my-custom-title p-0',
                             confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                             cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                             icon: 'my-custom-icon swal2-warning'
                         }
                     }).then(function(result) {
                         if (result.isConfirmed) {
                             form.submit();
                         }
                         /* On cancel the popup just closes and the user can keep editing the form */
                     });
                 },
                 error: function() {
                     Swal.fire({
                         title: `<div class="modal-header"> <div class="mod-hed-flex"> <div class="mod-title-logo"><img src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"></div> <div class="modal-main-title"> <h5 class="modal-title">Class Schedule</h5> <span>Recurrence Preview Failed</span></div></div></div>`,
                         text: 'Unable to generate the recurrence preview. Please try again.',
                         showCloseButton: true,
                         confirmButtonText: 'OK',
                         customClass: {
                             popup: 'my-custom-popup cust-pop-mess larger-pop-mess',
                             title: 'my-custom-title p-0',
                             confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                             icon: 'my-custom-icon swal2-warning'
                         }
                     });
                 }
             });
         }

         function getRoomCapacity(room_id) {
             let capacity = $(`#locationRoom option[value='${room_id}']`).data('capacity') || 0;
             $('#capacity').text(capacity);
             $('#schedule_capacity').val(capacity);
             let location_desc = $(`#locationRoom option[value='${room_id}']`).data('description') || '';
             $('#location_desc').text(location_desc);
             $('.note-box').has('#location_desc').show();
             createTitle();

         }

         function setScheduleCapacity() {
             let input_capacity = parseInt($('#schedule_capacity').val()) || 0;
             let max_capacity = parseInt($('#capacity').text()) || 0;

             //  if (input_capacity > max_capacity) {
             //      $('#schedule_capacity').val(max_capacity);
             //      input_capacity = max_capacity;
             //  }
             $('#capacity').text(input_capacity);
         }

         function initDualList(selectorPrefix) {
             const leftSearch = `#${selectorPrefix}_left_search`;
             const rightSearch = `#${selectorPrefix}_right_search`;
             const leftList = `#${selectorPrefix}_left_list`;
             const rightList = `#${selectorPrefix}_right_list`;
             const leftLoader = `#${selectorPrefix}_left_loader`;
             const rightLoader = `#${selectorPrefix}_right_loader`;
             const addAllBtn = `#${selectorPrefix}_addAllBtn`;
             const removeAllBtn = `#${selectorPrefix}_removeAllBtn`;

             //  //  Left Search
             //  $(document).on("keyup", leftSearch, function() {
             //      let keyword = $(this).val().toLowerCase();
             //      $(leftLoader).show();

             //      setTimeout(() => {
             //          $(`${leftList} .card-cls .card`).sort(function(a, b) {
             //              let nameA = $(a).find(".card-title").text().toLowerCase();
             //              let emailA = $(a).find(".card-email").text().toLowerCase();

             //              let nameB = $(b).find(".card-title").text().toLowerCase();
             //              let emailB = $(b).find(".card-email").text().toLowerCase();

             //              // match if keyword in name OR email
             //              let matchA = keyword && (nameA.includes(keyword) || emailA.includes(
             //                  keyword));
             //              let matchB = keyword && (nameB.includes(keyword) || emailB.includes(
             //                  keyword));

             //              if (matchA && !matchB) return -1;
             //              if (!matchA && matchB) return 1;

             //              return nameA.localeCompare(nameB);
             //          }).appendTo(`${leftList} .card-cls`);
             //          $(leftLoader).hide();
             //      }, 400);
             //  });

             //  Right Search
             $(document).on("keyup", rightSearch, function() {
                 let keyword = $(this).val().toLowerCase();
                 $(rightLoader).show();

                 setTimeout(() => {
                     $(`${rightList} .card-cls .card`).sort(function(a, b) {
                         let nameA = $(a).find(".card-title").text().toLowerCase();
                         let emailA = $(a).find(".card-email").text().toLowerCase();

                         let nameB = $(b).find(".card-title").text().toLowerCase();
                         let emailB = $(b).find(".card-email").text().toLowerCase();

                         // match if keyword in name OR email
                         let matchA = keyword && (nameA.includes(keyword) || emailA.includes(
                             keyword));
                         let matchB = keyword && (nameB.includes(keyword) || emailB.includes(
                             keyword));

                         if (matchA && !matchB) return -1;
                         if (!matchA && matchB) return 1;

                         return nameA.localeCompare(nameB);
                     }).appendTo(`${rightList} .card-cls`);
                     $(rightLoader).hide();
                 }, 400);
             });

             function getHtml(id, name, email, img, learner_type, learner_count, isPreRequired) {

                 let cardHtml =
                     `<div class="card" data-id="${id}" data-name="${name}" data-email="${email}" data-img="${img}" data-learners-count="${learner_count || 0}">`;
                 if (img) {
                     cardHtml += `<div class="card-img"><img src="${img}" class="img-fluid" alt=""></div>`;
                 }
                 cardHtml += `<div class="card-body p-0">
                                <h5 class="card-title">${name}</h5>
                                  <p class="card-email">${email || 'Learners: ' + learner_count || ''}</p>`;
                 if (learner_type) {
                     cardHtml += `<div class="learner-type"><span class="badge ${learner_type}">${learner_type}</span>
                                                                                                </div>`;
                 }
                 cardHtml += `<div class="checkboxcls ${learner_type == 'hourly employees' ? 'req_disabled' : ''}">
                                            <input type="checkbox" class="required-check" id="mandatory_${id}" ${isPreRequired ? 'checked' : ''} ${learner_type == 'hourly employees' ? 'readonly' : ''}>
                                                <label for="mandatory_${id}">Mandatory Attendance</label>
                                </div>
                            </div>
                            <div class="check-box">
                                <input type="checkbox" class="form-check-input remove-from-right border-0" checked>
                            </div>
                        </div>`;
                 return cardHtml;
             }

             //  Add single card
             $(document).on("click", `${leftList} .add-to-right`, function() {
                 let id = $(this).data("id");
                 let name = $(this).data("name");
                 let img = $(this).data("img");
                 let email = $(this).data("email");
                 let learner_type = $(this).data("learner-type");
                 let learner_count = $(this).data("learners-count");
                 let isPreRequired = this.closest('.card').querySelector('.pre-required-check').checked;
                 // alert(isPreRequired);
                 if ($(`${rightList} .card-cls .card[data-id='${id}']`).length > 0) {
                     alert("Already added!");
                     return;
                 }
                 let cardHtml = getHtml(id, name, email, img, learner_type, learner_count, isPreRequired);
                 $(this).closest(".card").hide();
                 $(`${rightList} .card-cls`).append(cardHtml);
                 updateSelected(selectorPrefix);
             });

             //  Remove single card
             $(document).on("click", `${rightList} .remove-from-right`, function() {
                 let id = $(this).closest(".card").data("id");
                 $(`${leftList} .card[data-id='${id}']`).show();
                 $(this).closest(".card").remove();
                 $(`${leftList} .add-to-right[data-id='${id}']`).prop("checked", false);
                 //  $(`${leftList} .required-check`).prop("checked", false);


                 updateSelected(selectorPrefix);
             });
             $(document).on("change", `${rightList} .required-check`, function() {
                 updateSelected(selectorPrefix);
             });
             $(document).on("change", `${rightList} .all-required-check`, function() {
                 let isChecked = $(this).is(':checked');
                 // Set all checkboxes with class 'pre-required-check' to the same state
                 $('.required-check').prop('checked', isChecked);
                 updateSelected(selectorPrefix);
             });

             //  Add all
             $(document).on("click", addAllBtn, function() {
                 let allCards = $(`${leftList} .card:visible`);
                 let htmlToAppend = '';
                 allCards.each(function() {
                     let chk_input = $(this).find(".add-to-right");
                     let id = chk_input.data("id");
                     let name = chk_input.data("name");
                     let img = chk_input.data("img");
                     let email = chk_input.data("email");
                     let learner_type = chk_input.data("learner-type");
                     let learner_count = chk_input.data("learners-count");

                     let isPreRequired = chk_input.closest('.card').find('.pre-required-check').is(
                         ':checked');

                     // Skip if already added
                     if ($(`${rightList} .card[data-id='${id}']`).length > 0) {
                         return;
                     }

                     htmlToAppend += getHtml(id, name, email, img, learner_type, learner_count,
                         isPreRequired);
                 });
                 //  Hide all at once (faster)
                 allCards.hide();
                 //  Append once (very important)
                 $(`${rightList} .card-cls`).append(htmlToAppend);
                 updateSelected(selectorPrefix);

                 //  $(`${leftList} .card:visible`).each(function() {
                 //      $(this).find(".add-to-right").trigger('click');
                 //  });
             });

             //  Remove all
             $(document).on("click", removeAllBtn, function() {
                 $(`${rightList} .card-cls`).empty();
                 $(`${leftList} .card`).show();
                 $(`${leftList} .add-to-right`).prop("checked", false);
                 updateSelected(selectorPrefix);
             });
         }

         //  Update selected items array
         function updateSelected(type) {
             $('.capacity-msg').hide();
             window[`selected_${type}`] = [];
             $(`#${type}_right_list .card-cls .card`).each(function() {
                 const obj = {
                     id: $(this).data('id'),
                     name: $(this).data('name'),
                     email: $(this).data('email'),
                     img: $(this).data('img'),
                     isRequired: $(this).find('.required-check').is(':checked')
                 };
                 console.log(obj);
                 //  console.log($(this));
                 if (type === 'group') {
                     // alert($(this).data('learners-count'));
                     obj.learner_count = $(this).data('learners-count') || 0;
                 }
                 window[`selected_${type}`].push(obj);
                 // console.log(window[`selected_${type}`]);
             });
             let selectedLearners = window.selected_learner || [];
             let selectedGroups = window.selected_group || [];
             let learnerCount = selectedLearners.length;
             let groupLearnerCount = selectedGroups.reduce((sum, g) => sum + (parseInt(g.learner_count) || 0),
                 0);
             let total = learnerCount + groupLearnerCount;
             $('#learners_count').text(total);

             selectedLearners.length <= 0 ? $('.mandatory_all_learner').hide() : $('.mandatory_all_learner')
                 .show(); // Set mandatory_all_learner
             selectedGroups.length <= 0 ? $('.mandatory_all_group').hide() : $('.mandatory_all_group')
                 .show(); // Set mandatory_all_group

         }

         function checkCapacity() {
             const maxCapacity = parseInt($('#capacity').text() || 0);
             const selectedLearners = window.selected_learner || [];
             const selectedGroups = window.selected_group || [];
             console.log(selectedLearners);
             const learnerCount = selectedLearners.length;
             const groupLearnerCount = selectedGroups.reduce((sum, g) => sum + (parseInt(g.learner_count) || 0),
                 0);
             const total = learnerCount + groupLearnerCount;

             console.log(`Learners: ${learnerCount}, From groups: ${groupLearnerCount}, Total: ${total}`);

             return total <= maxCapacity;
         }

         // Handle select2 open event globally
         $(document).on('select2:open', function(e) {
             let selectElement = $(e.target); // Get the element that triggered the event
             //  console.log('Dropdown opened'); // Debugging log

             if (selectElement.parent().hasClass('report-selectbox')) {
                 selectElement.parent().addClass("select-box-border");
             }
             // selectElement.parent().addClass("select-box-border");
         });
     </script>

     <script>
         /*==========================================calendar script =============================*/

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

         let trainingEvents = (@json($trainingEvents) || []).filter(isEventVisibleToViewer);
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
                         showTrainingDetails(event);
                     });
                     dayElement.appendChild(eventElement);
                 });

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
                 grid.appendChild(dayElement);
             }
         }

         function addTrainingOnDate(dateStr) {
             const baseUrl = "{{ route('class_schedule.create') }}";
             window.location.href = `${baseUrl}?date=${encodeURIComponent(dateStr)}`;
         }

         // Build a "Day 1 of 2" label for a recurring series occurrence.
         // Falls back to "Recurring Schedule" when position data is unavailable.
         function seriesLabel(event, word) {
             const index = Number(event.series_index);
             const total = Number(event.series_total);
             if (index > 0 && total > 0) {
                 return `${word} ${index} of ${total}`;
             }
             return 'Recurring Schedule';
         }


         function showTrainingDetails(event) {
             const baseUrl = "{{ route('class_schedule.show', ':id') }}".replace(':id', event.id);
             window.location.href = `${baseUrl}`;
         }


         function previousMonth() {
             currentDate.setMonth(currentDate.getMonth() - 1);
             generateCalendar();
         }

         function nextMonth() {
             currentDate.setMonth(currentDate.getMonth() + 1);
             generateCalendar();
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

         function showcalendar() {
             $('#calendar').addClass('active');
             $('#calendar_show').show();
             $('#room-filter').show();

             $('#list_show').removeClass('active');
             $('#list_view').hide();
         }

         function showView() {
             $('#calendar_show').hide();
             $('#calendar').removeClass('active');
             $('#room-filter').hide();

             $('#list_show').addClass('active');
             $('#list_view').show();
         }

         $("input[name='training_type']").change(function() {

             var selectedValue = $('input[name="training_type"]:checked').val();
             $('.validation-msg').hide();
             if (selectedValue === "1") {
                 $("#url_input").slideDown();
                 $("#status").attr("required", true);
                 $("#locationRoom").slideUp();
             } else {
                 $("#url_input").slideUp();
                 $("#locationRoom").slideDown();
                 $("#status").removeAttr("required");

             }
             createTitle();
         });

         $('#training_template').on('change', function() {
             var selectedValue = $(this).val();
             let expiry_date = $(this).find(':selected').data('expiry-date');
             let description = $(this).find(':selected').data('description');
             let training_type_id = $(this).find(':selected').data('training-type-id');
             $('#training_type_id').val(training_type_id).trigger('change');
             $('#training_description').text(description || '');
             $('.expire_month_year').show();
             $('.training_type').show();
             if (training_type_id) {
                 $("#training_type_text").text($('#training_template option:selected').data('training-type'));
             }
             if (expiry_date) {
                 $("#expire_month_year").text("The certificate expires in  “" + expiry_date +
                     "“ based on the configured months in the Class Template.");
             } else {
                 $("#expire_month_year").text(
                     'The certificate will never expire based on the configuration in the Class Template.'
                 );
             }
             createTitle();
             toggleAsarcoCertificateSignatories();
         });

         function createTitle() {
             let templateText = $('#training_template').val() > 0 ? $('#training_template option:selected').text().trim() :
                 ''; //trim the text
             let scheduled_on = $('#scheduled_on').val().trim();
             let training_room = ($('input[name="training_type"]:checked').val() === "2" && $('#training_room').val() > 0) ?
                 $('#training_room').find('option:selected').text().trim() : '';
             let title = templateText;
             if (training_room) {
                 title += ' - ' + training_room;
             }
             if (scheduled_on) {
                 let formatted = moment(scheduled_on).format('MMM DD, YYYY');

                 title += ' - ' + formatted;
             }
             if ($('#scheduled_from').val() && $('#scheduled_to').val()) {
                 let from = moment($('#scheduled_from').val(), 'HH:mm').format('hh:mm A');
                 let to = moment($('#scheduled_to').val(), 'HH:mm').format('hh:mm A');

                 title += ' (' + from + ' to ' + to + ')';
             }
             //formate = Mar 26, 2026 at 08:00 AM to 12:00 PM
             $('#training_title').val(title);
             let slug = title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
             $('#class-url-display').text(slug);
             $('#class-slug').val(slug);
         }

         /*=========================================end calendar script ============================================*/

         /*=========================================load more script ============================================*/


         let learnerPage = 1;
         let learnerSearch = '';
         let loadingLearners = false;
         let hasMoreLearners = true;
         let debounceTimer;

         // Debounce search
         $('#learner_left_search').on('keyup', function() {
             clearTimeout(debounceTimer);
             learnerSearch = $(this).val();
             learnerPage = 1;
             hasMoreLearners = true;

             debounceTimer = setTimeout(() => {
                 $('#loadMoreLearners').hide();
                 $('#learner_left_list .card').remove();
                 fetchLearners();
             }, 400);
         });

         function fetchLearners() {

             if (loadingLearners || !hasMoreLearners) return;

             loadingLearners = true;
             $('#learner_left_loader').show();

             $.ajax({
                 url: "{{ route('schedule.learners.get') }}",
                 data: {
                     search: learnerSearch,
                     page: learnerPage,
                     selected_ids: (window.selected_learner || []).map(l => l.id).join(',')
                 },
                 success: function(response) {

                     $('#loadMoreLearners').before(response.html);
                     hasMoreLearners = response.next_page;
                     learnerPage++; //  Increment page for next fetch

                     if (!hasMoreLearners) {
                         $('#loadMoreLearners').hide();
                     } else {
                         $('#loadMoreLearners').show();
                     }

                     loadingLearners = false;
                     $('#learner_left_loader').hide();
                 }
             });
         }

         // Load More button
         $(document).on('click', '#loadMoreLearners', function() {
             fetchLearners();
         });

         // Initial load
         fetchLearners();
     </script>
 @endsection
