 @extends('layouts.module')

 @section('custom_style')
     <link href="{{ asset('css/training_scheduler.css') }}" rel="stylesheet">
     <link href="{{ asset('css/training_scheduler_responsive.css') }}" rel="stylesheet">
     <style>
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
             max-height: 60px;
             max-width: 200px;
         }
     </style>
 @endsection
 @section('title')
     {{ $page_title }}
 @endsection

 @section('content')
     <!-- Calendar -->
     <div class="calendar-container mb-4" id="calendarView">
         <div class="calendar-header">
             <div class="view-toggle">
                 <button id="list_show" class="toggle-btn active" onclick="showView()">Schedule Training</button>
                 {{-- <button id="calendar" class="toggle-btn" onclick="showcalendar()">Calendar View</button> --}}
             </div>

             <div class="d-flex justify-content-center align-items-center back_button" style="color: var(--white-font);">
                 <a href="{{ route('class_schedule.index') }}" class="text-white m-0"><i class="ti ti-chevron-left"></i>
                     Back</a>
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
                     <div class="legend-color technical" style="background-color: #7c3aed;"></div>
                     <span>Self Training</span>
                 </div>
                 <div class="legend-item">
                     <div class="legend-color compliance" style="background-color: #059669;"></div>
                     <span>Class Schedule</span>
                 </div>
             </div>

         </div>

         <div id="list_view">

             <div class="setting-box-width training-from">
                 <form id="settingform" action="{{ route('class_schedule.update', $training->id) }}" method="POST"
                     novalidate="novalidate" enctype="multipart/form-data">
                     @method('PUT')
                     @csrf

                     {{-- <div class="row">
                         <div class="col-lg-5">
                             <div class="form-setting ">
                                 <label for="training_template">Select Training Type<span>*</span></label>
                                 <select class="form-control select2" name="training_type_id" id="training_type_id">
                                     <option value="">Select Training Type</option>
                                     @foreach ($training_types as $training_type)
                                         <option value="{{ $training_type->id }}" data-color="{{ $training_type->color }}"
                                             data-icon="{{ $training_type->icon }}"
                                             {{ $training_type->id == $training->template->training_type_id ? 'selected' : '' }}>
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
                                     class="btn btn-secondary btn-sm add-class-template-btn">+
                                     Add Class
                                     Template</button>
                                 <div class="{{ auth()->user()->hasRole('scheduling_clerk') ? 'disabled-field' : '' }}">
                                     <select class="form-select select2" id="training_template" name="template_id"
                                         data-placeholder="Select Class Template">
                                         <option selected value="">Select Class Template</option>
                                         @foreach ($schedule_templates as $template)
                                             <option value="{{ $template->id }}"
                                                 data-training-type-id="{{ $template->training_types->id }}"
                                                 data-training-type="{{ $template->training_types->title }}"
                                                 data-expiry-date="{{ $template->expiry_text }}"
                                                 data-description="{{ $template->description }}"
                                                 data-asarco-certificate="{{ (int) $template->asarco_certificate }}"
                                                 {{ $template->id == $training->template_id ? 'selected' : '' }}>
                                                 {{ $template->title }}</option>
                                         @endforeach
                                     </select>
                                 </div>
                                 <div class="note-box expire_month_year" style="display: none"><strong>Expiry :
                                     </strong><span id="expire_month_year"> 2025 Dec </span></div>
                                 <div class="note-box training_type" style="display: none"><strong>Training Type :
                                     </strong><span id="training_type_text"> Type </span></div>

                             </div>
                         </div>
                     </div>

                     <div class="row">
                         <div class="col-lg-5">
                             <div class="form-setting">
                                 <label for="training_title">Description</label> <!-- <span class="text-danger">*</span> -->
                                 <textarea class="form-control" name="description" id="training_description"
                                     data-old-description="{{ $training->description }}" placeholder="Description">{{ $training->description }}</textarea>
                             </div>
                         </div>
                     </div>

                     <div class="row mb-3">
                         <div class="col-lg-5">
                             <input type="hidden" name="is_private" value="0">
                             <div class="form-check form-switch toggle-switch btn-blackbg common-switch m-0">
                                 <label class="form-check-label" id="isPrivateLabel" for="isPrivate">Private</label>
                                 <input class="form-check-input" type="checkbox" role="switch" id="isPrivate"
                                     name="is_private" value="1"
                                     {{ $training->is_private ? 'checked' : '' }}>
                             </div>
                         </div>
                     </div>

                     {{-- <div class="row">
                         <div class="col-lg-5">

                             <div class="form-setting">
                                 <label for="training_type">Type<span>*</span></label>
                                 <div class="{{ auth()->user()->hasRole('scheduling_clerk') ? 'disabled-field' : '' }}">
                                     <select class="form-select select2" id="training_type" name="training_type">
                                         <option selected value="">Select Type</option>
                                         <option value="1" {{ $training->training_type == 1 ? 'selected' : '' }}>
                                             Online
                                             Training</option>
                                         <option value="2" {{ $training->training_type == 2 ? 'selected' : '' }}>
                                             Offline
                                             Training</option>
                                     </select>
                                 </div>
                             </div>
                         </div>
                     </div> --}}
                     <div class="row">
                         <div class="status-radio mb-2">
                             {{-- <label for="training_type">Type <span>*</span></label><br> --}}
                             <label for="" class="form-check-label">Online Meeting ? <span>*</span></label>
                             <div class="form-check radio-div">
                                 <input class="form-check-input" type="radio" role="switch" name="training_type"
                                     id="training_type_online" {{ $training->training_type == 1 ? 'checked' : '' }}
                                     value="1">
                                 <label for="training_type_online" class="form-check-label">Yes</label>
                             </div>
                             <div class="form-check radio-div">
                                 <input class="form-check-input" type="radio" role="switch" name="training_type"
                                     id="training_type_offline" {{ $training->training_type == 2 ? 'checked' : '' }}
                                     value="2">
                                 <label for="training_type_offline" class="form-check-label">No</label>
                             </div>
                             <span class="text-danger error-text status_error"></span>
                         </div>
                     </div>
                     {{-- <div class="row">
                         <div class="col-lg-5">
                             <label for="training_type">Type<span>*</span></label><br>
                             <input class="form-check-input" type="radio" role="switch" name="training_type"
                                 id=""  value="2" {{ $training->training_type == 2 ? 'checked' : '' }}>
                             <label for="training_type">Offline</label>
                             <input class="form-check-input" type="radio" role="switch" name="training_type"
                                 id="" value="1" {{ $training->training_type == 1 ? 'checked' : '' }}>
                             <label for="training_type">Online</label>
                             {{-- <select class="form-select" id="training_type" name="training_type">
                                     <option selected value="">Select Type</option>
                                     <option value="1">Online Training</option>
                                     <option value="2">Offline Training</option>
                                 </select>
                         </div>
                     </div> --}}

                     <div class="row">
                         <div class="col-lg-5" id="url_input"
                             style="{{ $training->training_type == 1 ? '' : 'display: none;' }}">
                             <div class="form-setting">
                                 <label for="status">If Online Meeting, Please paste Link Here</label>
                                 <input type="text"
                                     class="form-control {{ auth()->user()->hasRole('scheduling_clerk') ? 'disabled-field' : '' }}"
                                     name="meeting_url" id="status" placeholder="Teams Meeting Link"
                                     value="{{ $training->meeting_url }}">
                             </div>
                         </div>
                     </div>

                     <div class="row">
                         <div class="col-lg-12">
                             <div class="up-pit-rel cls-browser-file">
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
                                             multiple>
                                         <div id="files_error" class="invalid-feedback"></div>
                                     </span>
                                 </div>
                                 <div id="previewArea" style="margin-top:20px;"></div>
                                 <div id="progressArea" style="margin-top:20px;"></div>
                             </div>
                         </div>
                     </div>


                     @if (!empty($files) && count($files))
                         <div class="dash-resent-mb">
                             <div class="dash-resent-comp dashboard-resent-sec title-table-head-sec mb-0">
                                 <div class="wrapper pb-0 mb-4">
                                     <div class="row">
                                         @foreach ($files as $file)
                                             @php
                                                 $ext = strtolower(pathinfo($file->file_name, PATHINFO_EXTENSION));
                                             @endphp
                                             <div class="img-icon-set col-xxl-4 col-lg-6 col-md-6 browser-file-bor">
                                                 <div class="session-box yellow-bg">
                                                     <div class="file-icon-large {{ $ext }}">
                                                         {{ $ext }}
                                                     </div>
                                                     <div class="session-content">
                                                         <h3 class="session-title">{{ $file->file_name }}</h3>
                                                     </div>
                                                     <a href="{{ asset('storage/' . $file->file_path) }}" download=""
                                                         class="download-btn">
                                                         <i class="ti ti-download"></i>
                                                     </a>
                                                     <button type="button"
                                                         class="btn btn-sm btn-outline-danger remove-file"
                                                         data-id="{{ $file->id }}">
                                                         <i class="ti ti-trash"></i>
                                                     </button>
                                                 </div>
                                             </div>
                                         @endforeach
                                     </div>
                                 </div>
                             </div>
                         </div>
                     @endif

                     <div class="row">
                         <div class="col-lg-5">
                             {{-- <div class="form-check form-switch btn-blackbg">
                                    <label class="form-check-label" for="flexSwitchCheckDefault">Required To Attend</label>
                                    <input
                                        class="form-check-input {{ auth()->user()->hasRole('scheduling_clerk') ? 'disabled-field' : '' }}"
                                        type="checkbox" role="switch" name="required_to_attend"
                                        id="flexSwitchCheckDefault"
                                        {{ old('required_to_attend', $training->required_to_attend) == 1 ? 'checked' : '' }}>
                                    </div>
                                    <div class="form-setting">
                                 <label for="required_to_attend">Required To Attend</label>
                                 <div class="mb-3">
                                     <div class="status-radio">
                                         <div class="form-check radio-div">
                                             <input type="radio" name="required_to_attend" value="1" id="required-yes"
                                                 class="form-check-input" {{ $training->required_to_attend == 1 ? 'checked' : '' }}>
                                             <label for="required-yes" class="form-check-label">Yes</label>
                                         </div>
                                         <div class="form-check radio-div">
                                             <input type="radio" name="required_to_attend" value="0" id="required-no"
                                                 class="form-check-input" {{ $training->required_to_attend == 0 ? 'checked' : '' }}>
                                             <label for="required-no" class="form-check-label">No</label>
                                         </div>
                                         <span class="text-danger error-text required_to_attend_error"></span>
                                     </div>
                                 </div>
                             </div> --}}
                         </div>
                     </div>

                     <div class="section-header">
                         <h2 class="section-title">Location & Schedule</h2>
                     </div>
                     <div class="row">
                         <div class="col-lg-5" id="locationRoom"
                             style="{{ $training->training_type == '1' ? 'display: none;' : '' }}">
                             <div class="form-setting">
                                 <label for="location-room">Class Locations/Rooms</label>
                                 <div class="{{ auth()->user()->hasRole('scheduling_clerk') ? 'disabled-field' : '' }}">
                                     <select class="form-select select2" id="training_room" name="room_id"
                                         onchange="getRoomCapacity(this.value)">
                                         <option selected value="">Select Class Location/Room</option>
                                         {{-- @foreach ($locations as $location)
                                             <option value="{{ $location->id }}"
                                                 data-capacity="{{ $scheduled_capacity }}"
                                                 data-description="{{ $location->description }}"
                                                 {{ $location->id == $training->room_id ? 'selected' : '' }}>
                                                 {{ $location->title }}</option>
                                         @endforeach --}}


                                         @foreach ($locations as $parent)
                                             <optgroup label="{{ $parent->title }}">
                                                 <!-- Parent (disabled) -->

                                                 <!-- Child -->
                                                 @foreach ($parent->subLocations as $child)
                                                     <option value="{{ $child->id }}"
                                                         data-capacity="{{ $child->id == $training->room_id ? $training->scheduled_capacity : $child->capacity }}"
                                                         data-description="{{ $child->description }}"
                                                         {{ $child->id == $training->room_id ? 'selected' : '' }}>
                                                         {{ $child->title }}
                                                     </option>
                                                 @endforeach
                                             </optgroup>
                                         @endforeach




                                     </select>
                                 </div>
                                 <div class="note-box" style="display: none;"><span id="location_desc"></span>
                                 </div>
                             </div>
                         </div>
                         <div class="row">
                             <div class="col-lg-5" id="capacity_div">
                                 <div class="form-setting">
                                     <label for="location-room">Capacity</label>
                                     <input type="text" class="form-control" id="schedule_capacity"
                                         name="scheduled_capacity" onchange="setScheduleCapacity(this)" value="{{ $training->scheduled_capacity }}">
                                     <div class="note-box"> Note: The default capacity is based on the selected room for
                                         offline meetings. You can manage the capacity here, and it will apply only to the
                                         Class Schedule for both online and offline meetings.
                                     </div>
                                     <input type="hidden" name="accepted_capacity" id="accepted_capacity"
                                         value="{{ $training->learners()->where('invitation_status', 2)->count() }}">
                                 </div>
                             </div>
                         </div>
                         <div class="col-lg-5">
                             <div class="form-setting">
                                 <label for="training_title">Start On<span>*</span></label>
                                 <input type="text"
                                     class="form-control d-block datepicker {{ auth()->user()->hasRole('scheduling_clerk') ? 'disabled-field' : '' }}"
                                     name="scheduled_on" id="scheduled_on" placeholder="Select Date"
                                     value="{{ $training->scheduled_on }}" onchange="createTitle();">
                             </div>
                         </div>
                     </div>

                     <div class="row">
                         <div class="col-lg-5">
                             <div class="form-setting">
                                 <label for="training_title">From<span>*</span></label>
                                 <input type="text"
                                     class="form-control d-block timepicker {{ auth()->user()->hasRole('scheduling_clerk') ? 'disabled-field' : '' }}"
                                     name="scheduled_from" id="scheduled_from" placeholder="Select Time"
                                     value="{{ $training->scheduled_from }}" onchange="createTitle();">
                             </div>
                         </div>
                         <div class="col-lg-5">
                             <div class="form-setting">
                                 <label for="training_title">To<span>*</span></label>
                                 <input type="text"
                                     class="form-control d-block timepicker {{ auth()->user()->hasRole('scheduling_clerk') ? 'disabled-field' : '' }}"
                                     name="scheduled_to" id="scheduled_to" placeholder="Select Time"
                                     value="{{ $training->scheduled_to }}" onchange="createTitle();">
                             </div>
                         </div>
                         <div class="row">
                             <div class="col-lg-5">
                                 <div class="form-setting no-space-before">
                                     <label for="instructors">Choose Instructor(s)</label>
                                     <button type="button" id="addInstructor"
                                         class="btn btn-secondary btn-sm add-class-template-btn"><b>+
                                             Add New Instructor</b></button>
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
                         @include('training.partials.asarco_certificate_signatories', ['training' => $training])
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
                                         value="{{ $training->title }}" style="border: none;width: 100%;" readonly>
                                 </div>
                             </div>
                         </div>
                         @php
                             $seriesDaySuffix = '';
                             if (preg_match('/\s*-\s*Day\s+(\d+)\s*$/i', (string) $training->title, $dayMatch)) {
                                 $seriesDaySuffix = ' - Day ' . $dayMatch[1];
                             }
                         @endphp
                         <input type="hidden" id="series_day_suffix" value="{{ $seriesDaySuffix }}">
                         <div class="row" id="identifier-url-row" style="display: none;">
                             <div class="col-lg-12">
                                 <div class="form-setting training-Title">

                                     <label for="training_title">Identifier URL</label>

                                     <div class="form-control d-flex align-items-center flex-wrap"
                                         style="min-height: 48px;">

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
                     </div>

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
                             <div class="count-cap">
                                 Capacity : <span id="capacity">{{ $training->scheduled_capacity }}</span>
                                 Learners : <span id="learners_count">0</span>
                             </div>
                         </div>
                         <div class="capacity-msg text-end error text-danger" style="display: none;">Maximum capacity
                             reached</div>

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
                                                                                     id="mandatory{{ $learner->id }}"
                                                                                     {{ $training->learnersNotInGroupRequired && in_array($learner->id, $training->learnersNotInGroupRequired->modelKeys()) ? 'checked' : '' }}>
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
                                                         learners here. To load more learners, please use the "Load More"
                                                         button at the bottom of the list. Also, by using the "Add All"
                                                         button, you will be able to Enroll only the learners that are
                                                         currently loaded.</div>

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
                                                                 learners you'd like to remove from this class schedule.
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
                                                         <div class="checkboxcls mb-2 mandatory_all_learner">
                                                             <input type="checkbox" class="all-required-check"
                                                                 id="mandatory_all_learner">
                                                             <label for="mandatory_all_learner">Mandatory Attendance
                                                                 All</label>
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
                                                         <div class="note-box"><strong>Note: </strong>Search the
                                                             groups you'd like to add to this class schedule.</div>
                                                     </div>
                                                 </div>
                                                 <div class="add_all_btn">
                                                     <button type="button" class="table-sm-btn redbg"
                                                         id="group_addAllBtn" onclick="save_changes(event)">ADD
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
                                                                         {{ $group->learners()->active()->count() ?? 0 }}
                                                                     </p>
                                                                     <div class="checkboxcls">
                                                                         <input type="checkbox" class="pre-required-check"
                                                                             id="mandatory_g{{ $group->id }}"
                                                                             {{ $training->groupsRequired && in_array($group->id, $training->groupsRequired->modelKeys()) ? 'checked' : '' }}>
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
                                                                         data-learners-count="{{ $group->learners()->active()->count() ?? 0 }}">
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
                                                         <div class="note-box"><strong>Note: </strong>Search the
                                                             groups you'd like to remove from this class schedule</div>
                                                     </div>
                                                 </div>
                                                 <div class="remove_all_btn">
                                                     <button type="button" class="table-sm-btn redbg"
                                                         id="group_removeAllBtn" onclick="save_changes(event)">REMOVE
                                                         ALL</button>
                                                 </div>

                                                 <div id="group_right_loader" class="loader-overlay add-remove-loader"
                                                     style="display: none;">
                                                     <div class="spinner-border text-primary" role="status"></div>
                                                 </div>
                                                 <div id="group_right_list">
                                                     <div class="checkboxcls mb-2 mandatory_all_group">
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
                     <input type="hidden" name="notify_learners" id="notify_learners" value="0">
                     @if ($training->isRecurringMeetingsSeries())
                         <input type="hidden" name="is_recurring" value="1">
                         <input type="hidden" id="is_recurring_meetings_series" value="1">
                         <div class="col-lg-12 mt-2">
                             <div class="note-box">
                                 <strong>Note:</strong> Saving this recurring schedule will apply your updates to the full series. If needed, all meetings will be deleted and recreated. When you save, you can choose whether to notify all invited learners.
                             </div>
                         </div>
                     @else
                         <input type="hidden" id="is_recurring_meetings_series" value="0">
                     @endif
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
     <div class="modal fade manage-schedule-popup" id="locationModal" tabindex="-1" data-bs-backdrop="static"
         data-bs-keyboard="false" aria-hidden="true">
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
                             <div id="colorPreview" class="common-multi-color-bg black-cont-ft box-border-green"
                                 style="background-color: #ffc107;">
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
                                     name="asarco_certificate" value="1"> <label for="asarco_certificate">Asarco Certificate</label>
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
                             <button id="submitBtn" type="submit"
                                 class="bntsize table-sm-btn big-btn location_add_save blackbg">Create</button>
                             <button type="button" class="bntsize table-sm-btn big-btn redbg"
                                 data-bs-dismiss="modal">Cancel</button>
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
                             <button type="submit" class="bntsize table-sm-btn big-btn blackbg"
                                 id="submitBtn">Save</button>
                             <button type="button" class="bntsize table-sm-btn big-btn redbg"
                                 data-bs-dismiss="modal">Cancel</button>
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

         /*  $('#training_type_id').on('change', function() {
               $('#AddClassTemplate').toggleClass('class-template-disabled-btn', !$(this).val());
         }); */

         /* AddClassTemplate button disable functionality */
         function toggleTemplateBtn() {
             $('#AddClassTemplate').toggleClass('class-template-disabled-btn', !$('#training_type_id').val());
         }

         // On change
         $('#training_type_id').on('change', function() {
             toggleTemplateBtn();
         });

         // On page load (for edit mode)
         $(document).ready(function() {
             toggleTemplateBtn();
             $('#training_type_id').trigger('change');
         });
         /* E n d */


         // Open Modal

         let maxSizes = {
             file: {{ config('custom.max_scorm_file_size') * 1024 * 1024 }},
             profile_photo: {{ config('custom.max_image_size') * 1024 * 1024 }},
             profile_type: @json(config('custom.image_types'))
         };
         $(document).ready(function() {
             $('#openlocationModal').click(function() {
                 $('#modalTitle').text('Create a Template');
                 $('#scheduleTempleteForm')[0].reset(); // Reset form fields
                 $('#submitBtn').text('Submit');
                 $('input[name="schedule_templete_id"]').val("");
                 validator.resetForm();
                 $('#scheduleTempleteForm').find('.is-invalid').removeClass('is-invalid');
                 $('#locationModal').modal('show');
                 resetPreview();
                 $('#is_certificate').trigger('change');
             });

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

             $(document).on('click', '.edit-btn', function() {

                 $('#scheduleTempleteForm')[0].reset()
                 let schedule_templete_id = $(this).data('id');

                 $("#scheduleTempleteForm input[name=schedule_templete_id]").val(schedule_templete_id);
                 // $("#PFUploadPhoto").rules("remove", "required");

                 $.get('{{ route('class_template.edit', ':id') }}'.replace(':id', schedule_templete_id),
                     function(scheduletemplate) {
                         $('#modalTitle').text('Edit a Template');
                         $('#submitBtn').text('Update');
                         $('input[name="schedule_templete_id"]').val(scheduletemplate.id);
                         $('#slug').removeAttr('readonly');
                         $('input[name="slug"]').val(scheduletemplate.slug);
                         $('#url-display').text(scheduletemplate.slug);
                         $('input[name="title"]').val(scheduletemplate.title);
                         $('#titlePreview').text(scheduletemplate.title);
                         $('textarea[name="description"]').val(scheduletemplate.description);
                         $('input[name="expire_month"]').val(scheduletemplate.expire_month);
                         $('.datepicker').flatpickr({
                             disableMobile: true,
                             dateFormat: "Y-m", // backend value (2025-12)
                             plugins: [
                                 new monthSelectPlugin({
                                     shorthand: true, // Jan, Feb, Mar
                                     dateFormat: "Y-m", // saved value (2025-12)
                                     altFormat: "F Y", // displayed value (December 2025)
                                     theme: "white" // white theme
                                 })
                             ]
                         })

                         $('#training_type_id').val(scheduletemplate.training_type_id).trigger('change');
                         $('input[name="color"]').val(scheduletemplate.color);
                         $('#colorPreview').css('background-color', scheduletemplate.color);
                         $('input[name="status"][value="' + scheduletemplate.status + '"]').prop(
                             'checked', true);

                         $('#PFUploadPhoto').val('');
                         if (scheduletemplate.icon) {
                             profileImagePath = "{{ asset('storage') }}/" + scheduletemplate.icon;
                             $('.closephoto').show();
                         } else {
                             profileImagePath = '';
                             //     "https://ui-avatars.com/api/?background=random&rounded=true&name=" +
                             //     scheduletemplate.title;
                             $('.closephoto').show();
                         }
                         $('#uploadzip-conv-browser img').attr('src', profileImagePath);
                         $('.file-img-prev img').css('display', 'block');
                         if (scheduletemplate.is_certificate) {
                             $('#is_certificate').prop(
                                 'checked', true);
                             $('#msha_certificate').prop(
                                 'checked', scheduletemplate.msha_certificate);
                             $('#asarco_certificate').prop(
                                 'checked', !!scheduletemplate.asarco_certificate);
                             if (scheduletemplate.asarco_certificate && scheduletemplate.schedule_certificate_id) {
                                 $('#schedule_certificate_id').val(scheduletemplate.schedule_certificate_id);
                             }
                         }
                         $('#is_certificate').trigger('change');
                         $('#asarco_certificate').trigger('change');
                         validator.resetForm();
                         $('#scheduleTempleteForm').find(".is-invalid").removeClass("is-invalid");
                         $('#locationModal').modal('show');
                     });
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
                 scheduling_role: {
                     required: "Please select a Scheduling Role"
                 },
                 dept_id: {
                     required: "Please select a Department"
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

             $('#colorPreview').css('background-color', color ? color : '#ffc107');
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


         $(document).on('click', '.remove-file', function() {
             let btn = $(this);
             let fileId = btn.data('id');

             $.ajax({
                 url: "{{ route('class_schedule.file.delete', ':id') }}".replace(':id', fileId),
                 type: 'DELETE',
                 data: {
                     _token: "{{ csrf_token() }}"
                 },
                 success: function(res) {
                     if (res.status) {
                         btn.closest('.browser-file-bor').remove();
                         show_success(res.message);
                     }
                 },
                 error: function() {
                     console.log('Delete failed');
                     show_error('Something went wrong');
                 }
             });
         });
     </script>
     <script>
         let selectedFiles = [];
         let progressMap = {}; // Track file key → progress %
         let total_file_size = {{ $training->files->sum('file_size') }};
         const fileInput = document.getElementById('files');
         const dataTransfer = new DataTransfer();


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

                 console.log(total_file_size, total_file_maxSize);
                 total_file_size -= file.size; // revert addition
                 // Total size check validation
                 if ((total_file_size) > total_file_maxSize) {
                     showError('files',
                         'Total file size exceeds the allowed limit of {{ config('custom.all_scheduled_document_max_size', 100) }} MB'
                     );
                     return;
                 }
                 if (!allowed.includes(ext)) return errors.push(` ${file.name} (invalid type)`);
                 //  if (file.size > single_file_maxSize) return errors.push(
                 //      ` ${file.name} (too large)`); //single file size vlaidation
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

         function showError(id, message) {
             $('#' + id).addClass('is-invalid');
             $('#' + id + '_error').text(message);
         }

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

         // === Handle remove click ===.
         $(document).on('click', '.remove-btn', function(event) {
             const key = $(this).data('key');
             const fileSize = $(this).data('file-size');
             // Remove from selectedFiles
             selectedFiles = selectedFiles.filter(f => (f.name + '_' + f.size) !== key);
             delete progressMap[key];
             total_file_size -= fileSize;
             console.log(total_file_size);
             // Re-render everything
             renderAll();
         });

         function getFileDetailsHTML(file, key, id) {
             return `<div style="flex:1;">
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

         /* =============
         End:: Select Documents Progress
         ============= */
     </script>
     <script>
         window.preselected_learners = @json($preselectedLearners);
         window.selected_learner = window.preselected_learners.map(l => {
             // console.log(l.pivot.is_mandatory_attend);
             return {
                 id: l.id,
                 name: l.name,
                 email: l.email,
                 img: l.profile_image,
                 learner_type: l.learner_type ?? null,
                 isRequired: l.pivot.is_mandatory_attend ?? false
             }
         });

         //  console.log(window.selected_learner);
         window.preselected_groups = @json($training->groups); // group IDs
         //  console.log(window.preselected_groups);
         window.selected_group = window.preselected_groups.map(g => {
             return {
                 id: g.id,
                 name: g.name,
                 learner_count: g.learner_count,
                 isRequired: g.pivot.is_mandatory_attend ?? false
             }
         });

         let isAvailable = false;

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
         const asarcoOriginalTemplateId = @json((string) ($training->template_id ?? ''));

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
                 const selected = String($('#training_template').val() || '');
                 if (selected && selected !== asarcoOriginalTemplateId) {
                     applyAsarcoTemplateSignatories();
                 }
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
         if ($('#training_room').val() > 0) {
             getRoomCapacity($('#training_room').val());
         }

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

         $.validator.addMethod("checkWithAcceptedCapacity", function(value, element) {
             if (!value) return true;

             let accepted_capacity = parseInt($('#accepted_capacity').val()) || 0;
             let input_capacity = parseInt(value) || 0;
             console.log("Checking capacity: input =", input_capacity, "accepted =", accepted_capacity);
             return input_capacity >= accepted_capacity;
         }, "Scheduled capacity cannot be less than accepted capacity");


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
                 template_id: {
                     required: true
                 },
                 training_type: {
                     required: true
                 },
                 'instructors[]': {
                     required: true
                 },
                 room_id: {
                     required: $('input[name="training_type"]:checked').val() == '2' ? true : false
                 },
                 scheduled_on: {
                     required: true,
                 },
                 scheduled_capacity: {
                     checkWithAcceptedCapacity: true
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
                 }
             },
             messages: {
                 title: "Please enter title.",
                 template_id: "Please select a template.",
                 training_type: "Please select training type.",
                 room_id: "Please select a room.",
                 scheduled_on: "Please select a date",
                 scheduled_capacity: "Scheduled capacity cannot be less than accepted capacity",
                 scheduled_from: {
                     required: "Please select a start time",
                     timeOrder: "Start time must be before end time"
                 },
                 scheduled_to: {
                     required: "Please select an end time",
                     timeOrder: "End time must be after start time"
                 },
                 'instructors[]': "Please select at least one instructor",
                 left_side_name_title: "Please enter the left side name and title",
                 right_side_name_title: "Please enter the right side name and title",
                 left_side_signature: "Please add the left side signature",
                 right_side_signature: "Please add the right side signature"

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
                         confirmRecurringSeriesUpdateAndSubmit(form);
                     } else if (isAvailable) {
                         console.log("Form is valid and available. Submitting...");
                         let capacity = checkCapacity();

                         if (capacity) {
                             $('.capacity-msg').hide();
                             confirmRecurringSeriesUpdateAndSubmit(form);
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
                                         scrollTop: $('#inviteLearnerView').offset()?.top - 100
                                     }, 600);
                                 });
                         }
                     }
                 });
             }
         });

         /* Recurring Meetings: confirm series recreate and ask whether to notify learners */
         function confirmRecurringSeriesUpdateAndSubmit(form) {
             const isRecurringMeetings = $('#is_recurring_meetings_series').val() == '1';
             const isDraft = $('#is_draft').val() == '1';

             if (!isRecurringMeetings) {
                 if (isDraft) {
                     $('#notify_learners').val(0);
                     form.submit();
                     return;
                 }

                 Swal.fire({
                     title: 'Notify Learners?',
                     html: 'Do you want to notify all invited learners about the changes to this schedule?',
                     icon: 'info',
                     iconHtml: '<i class="ti ti-mail"></i>',
                     showDenyButton: true,
                     showCancelButton: true,
                     confirmButtonText: 'Yes, Notify',
                     denyButtonText: "No, Don't Notify",
                     cancelButtonText: 'Cancel',
                     customClass: {
                         popup: 'my-custom-popup cust-pop-mess notify-popup-note',
                         title: 'my-custom-title',
                         confirmButton: 'btn btn-primary table-sm-btn big-btn blackbg',
                         denyButton: 'btn btn-secondary table-sm-btn big-btn redbg',
                         cancelButton: 'btn btn-secondary table-sm-btn big-btn',
                         icon: 'my-custom-icon'
                     }
                 }).then((result) => {
                     if (result.isConfirmed) {
                         $('#notify_learners').val(1);
                         form.submit();
                     } else if (result.isDenied) {
                         $('#notify_learners').val(0);
                         form.submit();
                     }
                 });
                 return;
             }
             const swalBase = {
                 title: 'Update Recurring Series?',
                 icon: 'warning',
                 showCancelButton: true,
                 customClass: {
                     popup: 'my-custom-popup cust-pop-mess delete-popup-note',
                     title: 'my-custom-title',
                     confirmButton: 'btn btn-primary table-sm-btn big-btn blackbg',
                     denyButton: 'btn btn-secondary table-sm-btn big-btn redbg',
                     cancelButton: 'btn btn-secondary table-sm-btn big-btn',
                     icon: 'my-custom-icon swal2-warning'
                 }
             };

             if (isDraft) {
                 Swal.fire({
                     ...swalBase,
                     html: 'Saving will delete all meetings in this series and recreate them with your updates as draft.',
                     confirmButtonText: 'Save as Draft',
                     cancelButtonText: 'Cancel'
                 }).then((result) => {
                     if (!result.isConfirmed) {
                         return;
                     }
                     $('#notify_learners').val(0);
                     form.submit();
                 });
                 return;
             }

             Swal.fire({
                 title: 'Notify Learners?',
                 html: 'Saving will apply your updates to the full series. If needed, all meetings will be deleted and recreated.<br><br>Do you want to notify all invited learners about these changes?',
                 icon: 'info',
                 iconHtml: '<i class="ti ti-mail"></i>',
                 showDenyButton: true,
                 showCancelButton: true,
                 confirmButtonText: 'Yes, Notify',
                 denyButtonText: "No, Don't Notify",
                 cancelButtonText: 'Cancel',
                 customClass: {
                     popup: 'my-custom-popup cust-pop-mess notify-popup-note',
                     title: 'my-custom-title',
                     confirmButton: 'btn btn-primary table-sm-btn big-btn blackbg',
                     denyButton: 'btn btn-secondary table-sm-btn big-btn redbg',
                     cancelButton: 'btn btn-secondary table-sm-btn big-btn',
                     icon: 'my-custom-icon'
                 }
             }).then((result) => {
                 if (result.isConfirmed) {
                     $('#notify_learners').val(1);
                     form.submit();
                 } else if (result.isDenied) {
                     $('#notify_learners').val(0);
                     form.submit();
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

         function setScheduleCapacity(el) {
             let input_capacity = parseInt($('#schedule_capacity').val()) || 0;
             //  let max_capacity = parseInt($('#capacity').text()) || 0;

             //  if (input_capacity > max_capacity) {
             //      $('#schedule_capacity').val(max_capacity);
             //      input_capacity = max_capacity;
             //  }
             $('#capacity').text(input_capacity);
             $("#settingform").validate().element(el);
         }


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


         function initDualList(selectorPrefix) {
             const leftSearch = `#${selectorPrefix}_left_search`;
             const rightSearch = `#${selectorPrefix}_right_search`;
             const leftList = `#${selectorPrefix}_left_list`;
             const rightList = `#${selectorPrefix}_right_list`;
             const leftLoader = `#${selectorPrefix}_left_loader`;
             const rightLoader = `#${selectorPrefix}_right_loader`;
             const addAllBtn = `#${selectorPrefix}_addAllBtn`;
             const removeAllBtn = `#${selectorPrefix}_removeAllBtn`;




             //  setTimeout(() => {
             //      const preselected =
             //          window[`preselected_${selectorPrefix}s`] ||
             //          window[`preselected_${selectorPrefix}`] || [];

             //      preselected.forEach(id => {
             //          console.log(`Preselecting ${selectorPrefix} with ID: ${id}`);
             //          const $card = $(`#${selectorPrefix}_left_list .card[data-id='${id}']`);
             //          console.log($card);
             //          if ($card.length) {
             //              // Simulate clicking "Add" to move to right side
             //              $card.find('.add-to-right').trigger('click');
             //          }
             //      });
             //  }, 300);

             let selectedLearners = window.selected_learner || [];
             let selectedGroups = window.selected_group || [];
             let learnerCount = selectedLearners.length;
             //  console.log(selectedGroups);
             let groupLearnerCount = selectedGroups.reduce((sum, g) => sum + (parseInt(g.learner_count) || 0),
                 0);
             let total = learnerCount + groupLearnerCount;
             $('#learners_count').text(total);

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
                     //scroll to top of list
                     $(`${rightList} .card-cls`).animate({
                         scrollTop: 0
                     }, 600);

                 }, 400);
             });

             //  Add single card
             $(document).on("click", `${leftList} .add-to-right`, function() {
                 let id = $(this).data("id");
                 let name = $(this).data("name");
                 let img = $(this).data("img");
                 let email = $(this).data("email");
                 let learner_type = $(this).data("learner-type") ?? null;
                 let learner_count = $(this).data("learners-count");
                 let isPreRequired = this.closest('.card').querySelector('.pre-required-check').checked;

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
                 updateSelected(selectorPrefix);
             });

             $(document).on("change", `${rightList} .required-check`, function() {
                 updateSelected(selectorPrefix);
             });

             $(document).on("change", `${rightList} .all-required-check`, function() {
                 let isChecked = $(this).is(':checked');
                 // alert(isChecked);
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
                     let learner_type = chk_input.data("learner-type") ?? null;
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

         //  function renderPreselectedLearners() {

         //     //  console.log(window.preselected_learners);
         //      let learners = window.preselected_learners || [];
         //      let html = '';

         //      learners.forEach(l => {
         //          html += getHtml(
         //              l.id,
         //              l.name,
         //              l.email,
         //              l.profile_image,
         //              l.learner_type_text?.toLowerCase() ?? null,
         //              0,
         //              l.is_pre_required ?? false
         //          );
         //      });

         //      $('#learner_right_list .card-cls').append(html);

         //      updateSelected('learner');
         //  }

         function renderPreselected(type) {

             let data = window[`preselected_${type}s`] || [];
             let rightList = `#${type}_right_list`;
             let leftList = `#${type}_left_list`;

             let html = '';

             data.forEach(item => {

                 console.log(item);
                 let id = item.id;

                 // skip duplicate
                 if ($(`${rightList} .card[data-id='${id}']`).length) return;
                 let display_email = item.learner_type == 2 ? item.payroll_id : item.email;
                 html += getHtml(
                     id,
                     item.name,
                     display_email ?? null,
                     item.profile_image ?? null,
                     item.learner_type_text?.toLowerCase() ?? null,
                     item.learner_count ?? 0,
                     item.pivot.is_mandatory_attend ?? false
                 );

                 // hide from left
                 $(`${leftList} .card[data-id='${id}']`).hide();
             });

             $(`${rightList} .card-cls`).append(html);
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
                     learner_type: $(this).data('learner-type') ?? null,
                     isRequired: $(this).find('.required-check').is(':checked')

                 };
                 //  console.log(obj);
                 //  console.log($(this));
                 if (type === 'group') {
                     // alert($(this).data('learners-count'));
                     obj.learner_count = $(this).data('learners-count') || 0;
                 }
                 window[`selected_${type}`].push(obj);
                 //  console.log(window[`selected_${type}`]);
             });
             let selectedLearners = window.selected_learner || [];
             let selectedGroups = window.selected_group || [];
             let learnerCount = selectedLearners.length;
             //  console.log(selectedGroups);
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
             const groupLearnerCount = selectedGroups.reduce((sum, g) => sum + (parseInt(g.learner_count) || 0), 0);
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


         /*=========================================start calendar script ============================================*/

         let selectedCount = 3;
         let currentDate = new Date(2025, 6, 1); // July 2025
         let currentView = 'form';

         // Sample training data
         const trainingEvents = [{
                 date: '2025-07-03',
                 title: 'Safety Protocol',
                 type: 'technical',
                 time: '09:00-12:00',
                 room: 'Training Room A',
                 attendees: 15
             },
             {
                 date: '2025-07-05',
                 title: 'Equipment Handling',
                 type: 'technical',
                 time: '14:00-17:00',
                 room: 'Workshop 1',
                 attendees: 8
             },

         ];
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
                 const dateStr = dayDate.toISOString().split('T')[0];
                 const dayEvents = trainingEvents.filter(event => event.date === dateStr);

                 dayEvents.forEach(event => {
                     const eventElement = document.createElement('div');
                     eventElement.className = `training-event ${event.type}`;
                     eventElement.textContent = event.title;
                     eventElement.setAttribute('data-event', JSON.stringify(event));
                     eventElement.addEventListener('mouseenter', showTooltip);
                     eventElement.addEventListener('mouseleave', hideTooltip);
                     eventElement.addEventListener('click', (e) => {
                         e.stopPropagation();
                     });
                     dayElement.appendChild(eventElement);
                 });

                 // Add "+" button for adding new training
                 const addBtn = document.createElement('button');
                 addBtn.className = 'add-training-btn';
                 addBtn.textContent = '+';
                 const manageTrainingScheduleUrl = "{{ route('class_schedule.create') }}";
                 addBtn.onclick = (e) => {
                     e.stopPropagation();
                     //  addTrainingOnDate(dateStr);
                     window.location.href = manageTrainingScheduleUrl;
                 };
                 dayElement.appendChild(addBtn);

                 //  dayElement.onclick = () => selectDate(dateStr);
                 grid.appendChild(dayElement);
             }
         }

         function previousMonth() {
             currentDate.setMonth(currentDate.getMonth() - 1);
             generateCalendar();
         }

         function nextMonth() {
             currentDate.setMonth(currentDate.getMonth() + 1);
             generateCalendar();
         }

         function filterByRoom(room) {
             const events = document.querySelectorAll('.training-event');
             events.forEach(event => {
                 const eventData = JSON.parse(event.getAttribute('data-event'));
                 if (room === '' || eventData.room === room) {
                     event.style.display = 'block';
                 } else {
                     event.style.display = 'none';
                 }
             });
         }

         function showTooltip(e) {
             const tooltip = document.getElementById('eventTooltip');
             const eventData = JSON.parse(e.target.getAttribute('data-event'));

             tooltip.innerHTML = `
                <strong>${eventData.title}</strong><br>
                Time: ${eventData.time}<br>
                Room: ${eventData.room}<br>
                Attendees: ${eventData.attendees}
            `;

             tooltip.style.display = 'block';
             tooltip.style.left = e.pageX + 10 + 'px';
             tooltip.style.top = e.pageY - 10 + 'px';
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

         $(document).ready(function() {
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
                     $("#training_type_text").text($('#training_template option:selected').data(
                         'training-type'));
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
             $('#training_template').trigger('change');



             let old_description = $('#training_description').data('old-description');
             if (old_description) {
                 $('#training_description').text(old_description || '');
             } else {
                 $('#training_description').text('');
             }

             // fetch learners when page loads and initialize dual lists
             fetchLearners(1);

         });

         function createTitle() {
             let templateText = $('#training_template').val() > 0 ? $('#training_template option:selected')
                 .text().trim() :
                 ''; //trim the text
             let scheduled_on = $('#scheduled_on').val().trim();
             let training_room = ($('input[name="training_type"]:checked').val() === "2" && $('#training_room')
                     .val() > 0) ?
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

             // Keep recurring " - Day N" label when regenerating title on edit
             let daySuffix = ($('#series_day_suffix').val() || '').trim();
             if (!daySuffix) {
                 const existingTitle = $('#training_title').val() || '';
                 const dayMatch = existingTitle.match(/\s*-\s*Day\s+\d+\s*$/i);
                 if (dayMatch) {
                     daySuffix = dayMatch[0].trim();
                     $('#series_day_suffix').val(' - ' + daySuffix.replace(/^-\s*/, ''));
                 }
             }
             if (daySuffix) {
                 title += daySuffix.startsWith('-') ? ' ' + daySuffix : (daySuffix.startsWith(' - ') ? daySuffix : ' - ' + daySuffix);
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

         function fetchLearners(init = false) {

             if (loadingLearners || !hasMoreLearners) return;

             loadingLearners = true;
             $('#learner_left_loader').show();

             $.ajax({
                 url: "{{ route('schedule.learners.get') }}",
                 type: 'GET',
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
                 },
                 complete: function() {
                     if (init) {
                         initDualList('learner'); // for learners
                         initDualList('group'); // for groups
                         renderPreselected('learner');
                         renderPreselected('group');
                         //  renderPreselectedLearners();
                     }
                 }
             });
         }

         // Load More button
         $(document).on('click', '#loadMoreLearners', function() {
             fetchLearners();
         });
     </script>
 @endsection
