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
                             <h5 class="modal-title" id="inviteModalLabel">Invite Learners</h5>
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
     <div class="modal fade addlearner-popup" id="adminModal" tabindex="-1" aria-labelledby="adminModalLabel"
         aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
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
                         <div class="mb-3 d-none">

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
                             <button type="submit" class="bntsize table-sm-btn big-btn blackbg"
                                 id="submitBtn">Save</button>
                             <button type="button" class="bntsize table-sm-btn big-btn redbg "
                                 data-bs-dismiss="modal">Cancel</button>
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
                             <button type="submit" class="bntsize table-sm-btn big-btn blackbg"
                                 id="submitBtncapacity">Save</button>
                             <button type="button" class="bntsize table-sm-btn big-btn redbg"
                                 data-bs-dismiss="modal">Cancel</button>
                         </div>
                     </form>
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
