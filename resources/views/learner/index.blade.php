@extends('layouts.main')

@section('custom_style')
    <style>
        /* Learner bulk-select checkboxes */
        .learner-checkbox {
            width: 18px;
            height: 18px;
            border: 2px solid #6c757d;
            border-radius: 4px;
            cursor: pointer;
            accent-color: var(--table-btn-black-color, #212529);
            vertical-align: middle;
            flex-shrink: 0;
            transition: border-color 0.15s ease;
        }

        .learner-checkbox:hover {
            border-color: var(--table-btn-black-color, #212529);
        }

        .learner-checkbox:checked {
            border-color: var(--table-btn-black-color, #212529);
        }

        /* Centre the checkbox cell in the DataTable */
        #users th:first-child,
        #users td:first-child {
            width: 40px;
            text-align: center;
            vertical-align: middle;
        }
    </style>
@endsection

@section('content')

@section('title')
    {{ $page_title }}
@endsection
<div class="dashboard-middle-wrapper">
    <div class="fillter-add-row common-wrap-box">
        <div class="fil-left-col">
            <div class="fil-exp-btns">
                @can('add learner')
                    <button type="button" class="table-sm-btn big-btn bluebg" data-bs-toggle="modal"
                        data-bs-target="#adminModal" id="openModal"><i class="ti ti-plus"></i> Add New Learner</button>
                @endcan
                <div class="all-filter-group">
                    <label><i class="ti ti-adjustments"></i> Filter by Group</label>
                    <select name="filter_group[]" id="filter_group" class="form-control select2"
                        onchange="applyFilters()" data-placeholder="Select Groups">
                        <option value="0">All groups</option>
                        @foreach ($groups as $group)
                            <option value="{{ $group->id }}">{{ $group->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="all-filter-group">
                    <label><i class="ti ti-adjustments"></i> Filter by Category</label>
                    <select name="filter_category[]" id="filter_category" class="form-control select2"
                        onchange="applyFilters()" data-placeholder="Select Groups">
                        <option value="0">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->title }}
                                {{ category_type_suffix($category->type) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="all-filter-group filter_learner_type">
                    <label><i class="ti ti-adjustments"></i> Filter by Type</label>
                    <select name="filter_learner_type[]" id="filter_learner_type" class="form-control select2"
                        onchange="applyFilters()" data-placeholder="Select Type">
                        <option value="all">All Type</option>
                        <option value="0">External Contractors</option>
                        <option value="1">Salaried Employees</option>
                        <option value="2">Hourly Employee</option>
                        <option value="3">Internal Contractors</option>
                    </select>
                </div>

                <div class="all-filter-group">
                    <label><i class="ti ti-adjustments"></i> Filter by Company</label>
                    <select name="filter_company[]" id="filter_company" class="form-control select2"
                        onchange="applyFilters()" data-placeholder="Select Company">
                        <option value="all">All Companies</option>
                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}">{{ $company->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="all-filter-group">
                    <label><i class="ti ti-adjustments"></i> Filter by Site</label>
                    <select name="filter_site[]" id="filter_site" class="form-control select2" onchange="applyFilters()"
                        data-placeholder="Select Site">
                        <option value="all">All Sites</option>
                        @foreach ($sites as $site)
                            <option value="{{ $site->id }}">{{ $site->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="all-filter-group">
                    <label><i class="ti ti-adjustments"></i> Filter by Department</label>
                    <select name="filter_room[]" id="filter_room" class="form-control select2" onchange="applyFilters()"
                        data-placeholder="Select Department">
                        <option value="all">All Department</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}">{{ $room->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="all-filter-group">
                    <label><i class="ti ti-adjustments"></i> Filter by Import</label>
                    <select name="filter_import[]" id="filter_import" class="form-control select2"
                        onchange="applyFilters()" data-placeholder="Select Import">
                        <option value="all">All Import</option>
                        <option value="1">Imported</option>
                    </select>
                </div>

                <div class="all-filter-group">
                    <label><i class="ti ti-adjustments"></i> Filter by Status</label>
                    <select name="filter_status[]" id="filter_status[]" class="form-control select2"
                        onchange="applyFilters()" data-placeholder="Select Status">
                        <option value="all">All Status</option>
                        <option value="0">Inactive</option>
                        <option value="1">Active</option>
                        <option value="2">Unverified</option>
                    </select>
                </div>

                <div class="all-filter-group">
                    <label><i class="ti ti-adjustments"></i> Filter by Scheduling Role</label>
                    <select name="filter_scheduling_role[]" id="filter_scheduling_role" class="form-control select2"
                        onchange="applyFilters()" data-placeholder="Select Scheduling Role">
                        <option value="all">All Scheduling Roles</option>
                        <option value="scheduling_admin">Admin</option>
                        <option value="scheduling_manager">Manager</option>
                        <option value="scheduling_clerk">Clerk/Supervisor</option>
                    </select>
                </div>

            </div>
        </div>
        <div class="fil-right-col">
            <div class="fil-exp-btns">
                <button type="button" class="table-sm-btn big-btn whiteborder-btn disable-hover" disabled>Total Count
                    <span id="filtered_users_count"></span></button>
                <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="bulkimportfun"><i
                        class="ti ti-file-export"></i> Bulk Import</button>
                <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i
                        class="ti ti-file-export"></i> Export</button>
            </div>
        </div>
    </div>
    <section class="page-content common-wrap-box">
        <div class="row ">
            <div class="">
                <!-- <div class="tab-border-none"> -->
                    <div class="col-sm-12 ">
                        <div class="commontable tablesection  invoice-table  cer-table-sec camp-tab-dark-color">

                            @if (Auth::user()->can('edit learner') && Auth::user()->hasRole('super_admin'))
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <div class="all-filter-group">
                                        <label><i class="ti ti-adjustments"></i> Bulk Action</label>
                                        <select id="bulkStatusSelect" class="form-control select2"
                                            data-placeholder="Select Action">
                                            <option value="">Select Action</option>
                                            <option value="1">Active Learners</option>
                                            <option value="0">Inactive Learners</option>
                                            <option value="2">Bulk Delete</option>
                                        </select>
                                    </div>
                                    <button type="button" id="bulkStatusApply" class="table-sm-btn big-btn redbg">Apply</button>
                                </div>
                            @endif
                            <table class="table lerner-listing-table" id="users">
                                <thead>
                                    <tr>
                                        <th scope="col"
                                            class="@can('edit learner') lerner-listing-checkbox @endcan">
                                            @can('edit learner')
                                                <input type="checkbox" id="selectAllLearners" class="learner-checkbox"
                                                    title="Select all">
                                            @endcan
                                        </th>
                                        <th scope="col" hidden>{{ __('Id') }}</th>
                                        <th scope="col">{{ __('Name') }}</th>
                                        <th scope="col">{{ __('Email') }}</th>
                                        <th scope="col">{{ __('Learner Type') }}</th>
                                        <th scope="col">{{ __('Job Title') }}</th>
                                        <th scope="col">{{ __('Site') }}</th>
                                        <th scope="col">{{ __('Department') }}</th>
                                        <th scope="col">{{ __('Certificates') }}</th>
                                        <th scope="col">{{ __('Company') }}</th>
                                        <th scope="col">{{ __('Group') }}</th>
                                        {{-- <th scope="col">{{ __('Categories') }}</th>
                                        <th scope="col">{{ __('Enrollment') }}</th>
                                        <th scope="col">{{ __('Last Activity') }}</th> --}}
                                        <th scope="col">{{ __('Imported') }}</th>
                                        <th scope="col">{{ __('Status') }}</th>
                                        <th scope="col">{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                <!-- </div> -->
            </div>
        </div>
        <!-- Add/Edit Modal -->
        <div class="modal fade addlearner-popup" id="adminModal" tabindex="-1" aria-labelledby="adminModalLabel"
            aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered enroll-lg-popup">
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
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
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
                                    <div class="form-check radio-div">
                                        <input type="radio" name="learner_type" value="0" id="chkContractor"
                                            class="form-check-input">
                                        <label for="chkContractor" class="form-check-label"> External Contractors</label>
                                    </div>
                                    <div class="form-check radio-div">
                                        <input type="radio" name="learner_type" value="2"
                                            id="chkHourlyEmployee" class="form-check-input">
                                        <label for="chkHourlyEmployee" class="form-check-label"> Hourly
                                            Employees</label>
                                    </div>
                                    <div class="form-check radio-div">
                                        <input type="radio" name="learner_type" value="3"
                                            id="chkIntContractor" class="form-check-input">
                                        <label for="chkIntContractor" class="form-check-label"> Internal
                                            Contractors</label>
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
                            <div id="emailFieldPlaceholder">
                                <div class="mb-3" id="emailField">
                                    <label id="emailLabel">Email: <span id="emailRequiredStar">*</span></label>
                                    <input type="email" name="email" id="email" class="form-control"
                                        placeholder="Enter Email">
                                    <span class="text-danger error-text email_error"></span>
                                    <div id="hourlyEmailNote" style="display:none; margin-top:4px;">
                                        <small class="note-box mt-2"><strong>Note:</strong> If you do not enter an email address, the system will automatically generate one.</small>
                                    </div>
                                </div>
                            </div>
                            <div id="hourlyEmployeeFields" style="display: none;">


                                <div class="mb-3 category">
                                    <label class="form-label">Site: <span class="site-dept-job-required">*</span></label>
                                    <button type="button" id="clearSiteBtn" class="btn btn-secondary btn-sm">Clear</button>
                                    <select class="form-control select2" name="primary_location_id"
                                        id="primaryLocationId" data-placeholder="Select Site">
                                        <option value="">Select Site</option>
                                        @foreach ($sites as $parent)
                                            <option value="{{ $parent->id }}">{{ $parent->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3 category">
                                    <label class="form-label">Department: <span class="site-dept-job-required">*</span></label>
                                    <button type="button" id="clearDepartmentBtn" class="btn btn-secondary btn-sm">Clear</button>
                                    <select class="form-control select2" name="dept_id" id="deptId"
                                        data-placeholder="Select Department">
                                        <option value="">All Department</option>
                                    </select>
                                </div>


                                <div class="mb-3">
                                    <label for="Job Title"
                                        class="">{{ __('Job Title: ') }}<span class="site-dept-job-required">*</span></label>
                                    <input type="text" class="form-control" name="job_title" id="job_title"
                                        placeholder="Enter new job title">
                                </div>
                            </div>
                            <div id="contractorFields">
                                <div class="mb-3">
                                    <label for="company" class="">{{ __('Company: ') }}</label>
                                    <button type="button" id="clearCompanyBtn" class="btn btn-secondary btn-sm">Clear</button>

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
                                            <button type="button"
                                                class="btn btn-outline-secondary company-cancel-btn"
                                                id="cancelNewCompanyBtn" title="Cancel">
                                                <i class="ti ti-x"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label>Password: <span class="password-asterisk">*</span></label>
                                <input type="password" name="password" class="form-control"
                                    placeholder="Enter password" autocomplete="off">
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
                                            <div class="browser-file-bor form-input-icon browserbox bor-photobg">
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
                                    <button type="button" id="clearRadio"
                                        class="btn btn-secondary btn-sm">Clear</button>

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
                                <div class="mb-3" id="mshaIdField" style="display: none;">
                                    <label>MSHA ID:</label>
                                    <input type="text" name="user_msha_id" class="form-control"
                                        placeholder="Enter MSHA ID">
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
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="bntsize table-sm-btn big-btn blackbg"
                                data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="bntsize table-sm-btn big-btn redbg"
                                id="submitBtn">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Start Bulk import user -->
        <div class="modal fade importBulkUser-popup" id="bulkimport" tabindex="-1"
            aria-labelledby="bulkimportLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered import-modal">
                <div class="modal-content">
                    <form id="bulkimportform">
                        <div class="modal-header">
                            <div class="mod-hed-flex">
                                <div class="mod-title-logo"><img
                                        src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                        alt="">
                                </div>
                                <div class="modal-main-title">
                                    <h5 class="modal-title" id="bulkimportLabel">Bulk Import</h5>
                                    <span>Import multiple learners using an XLS file.</span>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @csrf
                            <div class="mb-3">
                                <div class="import-download">
                                    <label for="import_learners" class="form-label">Choose XLS File: <span>*</span>
                                    </label>
                                    <a href="{{ asset('user_import_example.xlsx') }}"
                                        class="table-sm-btn whiteborder-btn">Download Example</a>
                                </div>
                                <input type="file" class="form-control" name="import_learners"
                                    id="import_learners"
                                    accept=".xls,.xlsx,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet">
                            </div>
                            <div class="clsimportlog" id="response"></div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="bntsize table-sm-btn big-btn redbg">Import</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End bulk import user -->

        <!-- Certificate Modal -->


        <div class="modal fade addlearner-popup" id="certificateModal" tabindex="-1"
            aria-labelledby="certificateModalLabel" aria-hidden="true" data-bs-backdrop="static"
            data-bs-keyboard="false">
            <div
                class="modal-dialog modal-dialog-scrollable modal-dialog-centered custom-modal-width custom-loader-set">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="mod-hed-flex">
                            <h5 class="modal-title" id="certificateModalLabel">All Certificates</h5>
                        </div>
                        {{-- <div class="">
                            <h5 class="modal-title" id="CertificateCount">Total Certificates:</h5>
                        </div> --}}
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="certificate_loader" class="loader-overlay add-remove-loader" style="display:none;">
                            <div class="spinner-border text-primary" role="status"></div>
                        </div>
                        <div class="dash-recent-activity" id="certificate_table_wrapper" style="display:none;">
                            <div class="camp-tab-dark-color cer-table-sec commontable invoice-table tablesection">
                                <div class="text-end mb-2">
                                    <a href="javascript:void(0)" id="viewAllCertificates"
                                        class="table-sm-btn bluebg">
                                        View all
                                    </a>
                                </div>
                                <table class="table" id="TaskTrainingCertificate">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Type</th>
                                            <th>Issue Date</th>
                                            <th>Expiry Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Certificate Modal -->

        <div id="screenLoader"
            style="
            display: none;
            position: fixed;
            z-index: 9999;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(255, 255, 255, 0.8) url({{ asset('images/loader.gif') }}) no-repeat center center;
            background-size: 80px 80px;">
        </div>
    </section>
</div>
@endsection
@section('script')
<script>
    let task_training_certificate = null;

    function loadCertificates(learnerId) {
        let ajaxUrl = "{{ route('learner.certificates', ':id') }}".replace(':id', learnerId);
        // // ? Show loader
        // $('#certificate_loader').show();
        // $('#certificate_table_wrapper').hide();

        if (task_training_certificate) {
            task_training_certificate.ajax.url(ajaxUrl).load();

            // $('#certificate_loader').hide();
            // $('#certificate_table_wrapper').show();
            return;
        }

        task_training_certificate = $('#TaskTrainingCertificate')
            // ?? BEFORE AJAX (EVERY TIME)
            .on('preXhr.dt', function() {
                $('#certificate_loader').show();
                $('#certificate_table_wrapper').hide();
            })

            // AFTER AJAX (EVERY TIME)
            .on('xhr.dt', function() {
                setTimeout(() => {
                    $('#certificate_loader').fadeOut(200);
                    $('#certificate_table_wrapper').fadeIn(200);
                }, 600); // adjust delay if needed
            })

            .DataTable({
                paging: false,
                searching: false,
                ordering: false,
                info: false,
                lengthChange: false,
                // pageLength: 10,
                responsive: true,
                ajax: {
                    url: ajaxUrl,
                    complete: function() {
                        setTimeout(() => {
                            // $('#certificate_loader').fadeOut(200);
                            // $('#certificate_table_wrapper').fadeIn(200);
                        }, 1200);
                    }
                },
                columns: [{
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'type',
                        name: 'type'
                    },
                    {
                        data: 'issue_date',
                        name: 'issue_date'
                    },
                    {
                        data: 'expiry_date',
                        name: 'expiry_date'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'file_path',
                        name: 'file_path'
                    }
                ]
            });
    }

    $(document).on('click', '.certificate-popup', function() {

        let learnerId = $(this).data('id');
        let learnerName = $(this).data('name');
        let count = $(this).data('count');

        $('#certificateModalLabel').text(learnerName + "'s Certificates");
        loadCertificates(learnerId);
        // Set View More link dynamically
        let url = "{{ route('learner.certificates', ':id') }}".replace(':id', learnerId);
        $('#viewAllCertificates').attr('href', url);

        // Open modal
        $('#certificateModal').modal('show');
    });
</script>


<script>
    let is_edit = {{ Auth::user()->can('edit learner') ? 'true' : 'false' }};
    // Load all learners in datatable
    let users_table = $('#users').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        responsive: true,
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        "language": {
            "paginate": {
                "previous": '<i class="ti ti-chevron-left"></i>', // Custom Previous Button
                "next": '<i class="ti ti-chevron-right"></i>' // Custom Next Button
            }
        },
        order: [
            [1, 'DESC']
        ],
        processing: true,
        serverSide: true,
        columnDefs: [{
                targets: [0],
                orderable: false,
                searchable: false
            },
            {
                targets: [2, 3, 4, 5, 6],
                className: 'wrap-text'
            }
        ],
        ajax: {
            url: "{{ route('learners.index') }}",
            data: function(d) {
                d.group_ids = $('select[name="filter_group[]"]')
                    .val(); // Pass selected group IDs as a parameter
                d.category_ids = $('select[name="filter_category[]"]').val();
                d.filter_learner_type = $('select[name="filter_learner_type[]"]').val();
                d.filter_company = $('select[name="filter_company[]"]').val();
                d.filter_site = $('select[name="filter_site[]"]').val();
                d.filter_room = $('select[name="filter_room[]"]').val();
                d.filter_import = $('select[name="filter_import[]"]').val();
                d.filter_status = $('select[name="filter_status[]"]').val();
                d.filter_scheduling_role = $('select[name="filter_scheduling_role[]"]').val();
            }
        },
        columns: [{
                data: null,
                name: 'checkbox',
                orderable: false,
                searchable: false,
                visible: is_edit,
                render: function(data, type, row) {
                    return '<input type="checkbox" class="learner-row-checkbox learner-checkbox" value="' +
                        row.id + '">';

                }
            },
            {
                data: 'id',
                name: 'id',
                searchable: false,
                visible: false
            }, {
                data: 'name',
                name: 'name',
                searchable: true
            },
            {
                data: 'email',
                name: 'email',
                searchable: true
            },
            {
                data: 'learner_type',
                name: 'learner_type',
                searchable: true,
                orderable: false
            },
            {
                data: 'job_title',
                name: 'job_title',
                searchable: true,
                orderable: false
            },
            {
                data: 'site',
                name: 'site',
                searchable: true,
                orderable: false
            },
            {
                data: 'department',
                name: 'department',
                searchable: true,
                orderable: false
            },
            {
                data: 'certificate_status',
                name: 'certificate_status',
                searchable: true,
                orderable: false

            },
            {
                data: 'company',
                name: 'company',
                searchable: true,
                orderable: false
            },
            {
                data: 'groups',
                name: 'groups',
                searchable: true,
                orderable: false
            },
            // {
            //     data: 'categories',
            //     name: 'categories',
            //     searchable: true,
            //     orderable: false
            // },

            // {
            //     data: 'courses_count',
            //     name: 'courses_count',
            //     searchable: true
            // },
            // {
            //     data: 'updated_at',
            //     name: 'updated_at',
            //     searchable: true
            // },
            {
                data: 'imported',
                name: 'imported',
                orderable: true,
                searchable: true
            },

            {
                data: 'status',
                name: 'status',
                searchable: true
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            },
        ],
        // "buttons": [{
        //     extend: 'excel',
        //     text: 'Excel',
        //     className: "btn btn-datatable",
        //     filename: 'Learners ' + new Date().toISOString().slice(0, 10),
        //     title: 'Learners', // Set Title in Excel File
        //     attr: {
        //         'title': "Excel",
        //         'data-bs-toggle': 'tooltip'
        //     },
        //     exportOptions: {
        //         columns: [0, 1, 2, 3, 4, 5]
        //     }
        // }]

    });

    // Select / deselect all learner checkboxes
    $(document).on('change', '#selectAllLearners', function() {
        $('.learner-row-checkbox').prop('checked', this.checked);
    });

    // Keep select-all in sync when individual rows are toggled
    $(document).on('change', '.learner-row-checkbox', function() {
        if (!this.checked) {
            $('#selectAllLearners').prop('checked', false);
        } else if ($('.learner-row-checkbox:not(:checked)').length === 0) {
            $('#selectAllLearners').prop('checked', true);
        }
    });

    // Bulk status apply
    $('#bulkStatusApply').on('click', function() {
        const status = $('#bulkStatusSelect').val();
        const ids = $('.learner-row-checkbox:checked').map(function() {
            return this.value;
        }).get();

        if (!status) {
            show_error('Please select a status before applying.');
            return;
        }
        if (ids.length === 0) {
            show_error('Please select at least one learner.');
            return;
        }

        if (status == '2') {
            Swal.fire({
                title: 'Are you sure?',
                html: `You are about to permanently delete <strong>${ids.length}</strong> learner(s) and all their associated data. Learners with activity history will be soft-deleted instead. This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Delete',
                customClass: {
                    popup: 'my-custom-popup cust-pop-mess',
                    title: 'my-custom-title',
                    confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                    cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                    icon: 'my-custom-icon swal2-warning'
                }
            }).then((result) => {
                if (!result.isConfirmed) return;
                $.ajax({
                    url: '{{ route('learners.bulk-delete') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        ids: ids,
                    },
                    success: function(res) {
                        show_success(res.message);
                        users_table.ajax.reload(null, false);
                        $('#selectAllLearners').prop('checked', false);
                        $('#bulkStatusSelect').val('').trigger('change');
                    },
                    error: function(xhr) {
                        const msg = xhr.responseJSON?.message || 'An error occurred.';
                        show_error(msg);
                    }
                });
            });
        } else {
            $.ajax({
                url: '{{ route('learners.bulk-status') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    ids: ids,
                    status: status
                },
                success: function(res) {
                    show_success(res.message);
                    users_table.ajax.reload(null, false);
                    $('#selectAllLearners').prop('checked', false);
                    $('#bulkStatusSelect').val('').trigger('change');
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON?.message || 'An error occurred.';
                    show_error(msg);
                }
            });
        }
    });

    // Bind Export Button Click for download excel data
    $('#exportExcel').on('click', function() {
        var rowCount = users_table.rows({
            filter: 'applied'
        }).data().length;

        if (rowCount === 0) {
            // alert('No data to export.');
            Swal.fire({
                title: 'Alert!',
                text: 'You cannot download the XLS file because no data is currently available.',
                icon: 'warning',
                showCancelButton: false,
                confirmButtonText: 'OK',
                customClass: {
                    popup: 'my-custom-popup cust-pop-mess',
                    title: 'my-custom-title',
                    confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                    icon: 'my-custom-icon swal2-warning' // Optional, for custom styling
                }
            });
            return;
        }
        // users_table.button('.buttons-excel').trigger();
        $("#screenLoader").show();
        const params = users_table.ajax.params();
        params.length = -1;
        params.start = 0;

        $.ajax({
            url: users_table.ajax.url(),
            data: params,
            type: 'GET',
            success: function(res) {
                const $tempTable = $('<table id="temp-export-table" style="display:none;"></table>')
                    .appendTo('body');

                const tempDT = $tempTable.DataTable({
                    data: res.data,
                    columns: [{
                            data: 'name',
                            title: 'Name'
                        },
                        {
                            data: 'email',
                            title: 'Email'
                        },
                        {
                            data: 'learner_type',
                            title: 'Learner Type'
                        },
                        {
                            data: 'job_title',
                            title: 'Job Title',
                        },
                        {
                            data: 'site',
                            title: 'Site',
                        },
                        {
                            data: 'department',
                            title: 'Department',
                        },
                        {
                            data: 'company',
                            title: 'Company'
                        },
                        {
                            data: 'groups_export',
                            title: 'Group'
                        },
                        {
                            data: 'categories_export',
                            title: 'Categories'
                        },
                        {
                            data: 'courses_count',
                            title: 'Enrollment'
                        },

                        {
                            data: 'updated_at',
                            title: 'Last Activity'
                        },
                        {
                            data: 'status',
                            title: 'Status'
                        }
                    ],
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Learners',
                        filename: 'Learners-' + new Date().toISOString().slice(0,
                            10),
                        exportOptions: {
                            columns: ':visible',
                        }
                    }],
                    paging: false,
                    searching: false,
                    ordering: false,
                    info: false,
                    destroy: true
                });

                setTimeout(() => {
                    $("#screenLoader").hide();
                    tempDT.button('.buttons-excel').trigger();

                    // Cleanup after short delay
                    setTimeout(() => {
                        tempDT.destroy();
                        $tempTable.remove();
                    }, 2000);
                }, 500);
            },
            error: function(xhr, status, error) {
                console.error('Failed to fetch data for export.', status, error);
            }
        });
    });

    /****************Document ready functionalities**********************/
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
                        let isHourly = $('input[name="learner_type"]:checked').val() == '2';
                        let isAdd = $("#learnerForm input[name=learner_id]").val() === '';
                        if (isHourly && isAdd) return false;
                        return true;
                    },
                    strictEmail: {
                        depends: function() {
                            return $("#learnerForm input[name=email]").val() !== '';
                        }
                    },
                    remote: {
                        depends: function() {
                            return $("#learnerForm input[name=email]").val() !== '';
                        },
                        param: {
                            url: "{{ route('check-email') }}",
                            type: "POST",
                            data: {
                                email: function() {
                                    return $("#learnerForm input[name=email]").val();
                                },
                                learner_id: function() {
                                    return $("#learnerForm input[name=learner_id]").val();
                                },
                                _token: "{{ csrf_token() }}"
                            }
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
                        let isAdd = $("#learnerForm input[name=learner_id]").val() === '';
                        let isHourly = $('input[name="learner_type"]:checked').val() == '2';
                        // Required on add only, and not for hourly employees
                        return isAdd && !isHourly;
                    },
                    passwordStrength: {
                        depends: function() {
                            return $("#learnerForm input[name=password]").val() !== '';
                        }
                    },
                },
                password_confirmation: {
                    equalTo: {
                        depends: function() {
                            return $("#learnerForm input[name=password]").val() !== '';
                        },
                        param: "#learnerForm input[name=password]"
                    }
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
                            $('#adminModal').modal('hide');
                            users_table.ajax.reload();
                            show_success(response.message);
                            $('#submitBtn').text('Save').prop('disabled', false);
                            $('#submitBtn').find('.spinner-border').remove();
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

        $('input[name="scheduling_role"]').on('change', function() {
            $('#mshaIdField').show(); // Hide mshaIdField
        });
        // Set total records count for listing
        $('#users').on('xhr.dt', function(e, settings, json, xhr) {
            $('#filtered_users_count').text('(' + json.filteredCount +
                ')'); // Set filtered user count in a div/span
        });

        // Bind Edit Button Click for load user data
        $(document).on('click', '.edit-btn', function() {
            // $('input[name="learner_type"]').trigger('change');
            $('#learnerForm')[0].reset();
            $(".deactive_date").hide().html('');
            let user_id = $(this).data('id');
            $.get('{{ route('learners.edit', ':id') }}'.replace(':id', user_id), function(user) {
                let selectedGroups = user.groups ? user.groups.map(g => g.id) :
            []; // Get array of group IDs
                let selectedCategories = user.categories ? user.categories.map(c => c.id) :
            []; // Get array of category IDs


                /*** SET PARENT (Site) ***/
                $('#primaryLocationId').val(user.primary_location_id).trigger('change');

                /*** LOAD CHILD (Room) + SELECT ***/
                loadRooms(user.primary_location_id, user.dept_id);


                let selectedCompany = user.company ? user.company.id : '';
                $('#adminModalLabel').text('Edit Learner');
                $('#learnerForm').attr('data-id', user_id);
                $('#submitBtn').text('Update');
                $('input[name="learner_id"]').val(user.id);
                $('input[name="learner_type"][value="' + user.learner_type + '"]').prop(
                    'checked', true).trigger('change');
                // $('input[name="learner_type"]').trigger('change');
                $('input[name="payroll_id"]').val(user.payroll_id);
                $('input[name="user_msha_id"]').val(user.user_msha_id);
                $('input[name="first_name"]').val(user.first_name);
                $('input[name="last_name"]').val(user.last_name);
                $('input[name="email"]').val(user.email);
                $('input[name="job_title"]').val(user.job_title);
                $('select[name="group_id[]"]').val(selectedGroups);
                $('select[name="category_id[]"]').val(selectedCategories);
                // Company
                $("#new-company-inline").hide();
                $("#showAddCompanyInput").show();
                if (user.status == 0) {
                    $(".deactive_date").show().html(
                        '<label>Deactive Date: </label>' +
                        (user.last_deactive_date ? user.last_deactive_date : '') +
                        '');
                }
                $('select[name="company_id"]').val(selectedCompany);
                loadCompanies(selectedCompany || user.company_id);
                //
                $('input[name="status"][value="' + user.status + '"]').prop('checked', true);
                $('input[name="scheduling_role"][value="' + user.scheduling_role + '"]').prop(
                    'checked', true);
                if (user.scheduling_role || user.user_msha_id) {
                    $('#mshaIdField').show();
                } else {
                    $('#mshaIdField').hide();
                }
                $('#learnerForm').attr('data-action', 'edit').attr('data-id', user_id);
                $('input[name="phone"]').val(user.phone);
                $('#PFUploadPhoto').val('');
                if (user.profile_path) {
                    profileImagePath = "{{ asset('storage') }}/" + user.profile_path;
                    $('.closephoto').show();
                } else {
                    profileImagePath =
                        "data:image/svg+xml;charset=UTF-8," + encodeURIComponent(
                            '<svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64"><rect width="64" height="64" rx="32" fill="#4F46E5"/><text x="32" y="38" text-anchor="middle" fill="#fff" font-family="Arial,sans-serif" font-size="24" font-weight="600">' +
                            (user.name || 'U').trim().split(/\s+/).map(function(p) {
                                return p.charAt(0);
                            }).join('').substring(0, 2).toUpperCase() +
                            '</text></svg>'
                        );
                    $('.closephoto').hide();
                }
                $('#uploadzip-conv-browser img').attr('src', profileImagePath);
                $('.file-img-prev img').css('display', 'block');
                $('#adminModal').modal('show');
                validator.resetForm(); //  Reset validation messages
                $('#learnerForm').find(".password-asterisk").addClass("d-none");
                $('#learnerForm').find(".re-password-asterisk").addClass("d-none");
                $('#learnerForm').find(".is-invalid").removeClass("is-invalid");
            });
        });

        // Bind Delete Button Click for delete user
        $(document).on('click', '.deleteUser', function(event) {
            let id = $(this).data('id');
            let $clickedBtn = $(this);

            $.ajax({
                url: "{{ route('learner.isdeletable', ':id') }}".replace(':id', id),
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    let form = $clickedBtn.closest('.delete-form');
                    let title, content, btnName, new_url, method;
                    if (response.is_deletable == true) {
                        title = 'Are you sure?';
                        content = response.message;
                        btnName = 'Delete';
                    } else {
                        title = 'Alert!';
                        content = response.message;
                        btnName = 'Inactive';
                        new_url = '{{ route('learner.deactive', ':id') }}'.replace(':id',
                            id);
                        method = 'POST';
                    }
                    Swal.fire({
                        title: title,
                        html: content,
                        icon: 'warning', // Set the icon to warning
                        showCancelButton: true, // Display a cancel button
                        confirmButtonText: btnName, // Text for the confirm button
                        customClass: {
                            popup: 'my-custom-popup cust-pop-mess delete-popup-note', // Custom class for the popup
                            title: 'my-custom-title', // Custom class for the title
                            confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
                            cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
                            icon: 'my-custom-icon swal2-warning'
                        }

                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (method == 'POST') {
                                $.ajax({
                                    url: new_url,
                                    type: 'POST',
                                    data: {
                                        _method: method,
                                        _token: '{{ csrf_token() }}'
                                    },
                                    success: function(response) {
                                        users_table.ajax.reload();
                                        show_success(response.msg);
                                    }
                                });
                            } else {
                                form.submit(); // Submit form if confirmed
                            }
                        }
                    })
                },
                error: function(xhr) {
                    show_error(response.message);
                }
            });
        });

        //On Image change run the validation
        // $("#PFUploadPhoto").on("change", function () {
        //     $("#learnerForm").validate().element(this);
        //     $('.closephoto').show();
        // });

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

        $('#openModal').click(function() {
            $('#learnerForm')[0].reset();
            $('#mshaIdField').hide();

            $('.error-text').text('');
            $('#learner_id').val('');
            $('#adminModalLabel').text('Add Learner');
            $('#learnerForm').attr('data-action', 'create');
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
            $("#deptId").html('<option value="">Select Department</option>').trigger('change');
            loadCompanies();

            $('#adminModal').modal('show');
        });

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

                    select.val(selectedId ? String(selectedId) : '').trigger('change.select2');
                }
            });
        }

        window.clearCompanyFields = function() {
            $('#inline_company_name').val('');
            $('#new-company-inline').hide();
            $('#showAddCompanyInput').show();
            $('#company_select').siblings('.select2-container').show();
            $('#company_select').val(null).trigger('change.select2');
        };

    });

    /****************All functions**********************/

    // for apply filters and reload datatable
    function applyFilters() {
        users_table.ajax.reload();
    }

    // display error of array in modal popup form
    function display_errors(errors) {
        $("#learnerForm .error-text").text('');
        $.each(errors, function(key, value) {
            $('.' + key + '_error').text(value[0]);
        });
    }

    $('#clearRadio').on('click', function() {
        $('input[name="scheduling_role"]').prop('checked', false);
        $('#mshaIdField').hide();
    });

    $('#clearSiteBtn').on('click', function() {
        $('#primaryLocationId').val('').trigger('change');
    });

    $('#clearDepartmentBtn').on('click', function() {
        $('#deptId').val('').trigger('change');
    });

    $('#clearCompanyBtn').on('click', function() {
        clearCompanyFields();
    });
</script>

<script>
    function upzip_conv(event) {
        var fileName = URL.createObjectURL(event.target.files[0]);
        var preview = document.getElementById("uploadzip-conv-browser");
        var previewImg = document.createElement("img");
        previewImg.setAttribute("src", fileName);
        preview.innerHTML = "";
        preview.appendChild(previewImg);
    }

    function support_drag() {
        document.getElementById('UploadFileZip').parentNode.className = 'draging dragBox';
    }

    function support_drop() {
        document.getElementById('UploadFileZip').parentNode.className = 'dragBox';
    }
</script>


<script>
    function toggleSiteDeptJobRequired(isRequired) {
        $('.site-dept-job-required').toggle(isRequired);
        if (!isRequired) {
            $('#primaryLocationId, #deptId, #job_title').removeClass('is-invalid');
            $('#hourlyEmployeeFields .mb-3').removeClass('is-invalid');
        }
    }

    $(document).ready(function() {
        $('#contractorFields').hide();
        $('#hourlyEmployeeFields').hide();

        function positionEmailField(learnerType) {
            let isAdd = $("#learnerForm input[name=learner_id]").val() === '';
            if (learnerType == 2) {
                $('#hourlyEmployeeFields').prepend($('#emailField'));
                if (isAdd) {
                    $('#emailRequiredStar').hide();
                    $('#hourlyEmailNote').show();
                } else {
                    $('#emailRequiredStar').show();
                    $('#hourlyEmailNote').hide();
                }
            } else {
                $('#emailFieldPlaceholder').append($('#emailField'));
                $('#emailRequiredStar').show();
                $('#hourlyEmailNote').hide();
            }
            $('#emailField').show();
        }

        function togglePasswordRequired(learnerType) {
            let isAdd = $("#learnerForm input[name=learner_id]").val() === '';
            let passwordRequired = isAdd && learnerType != 2;
            $('.password-asterisk, .re-password-asterisk').toggleClass('d-none', !passwordRequired);
            if (!passwordRequired) {
                $('input[name="password"], input[name="password_confirmation"]').removeClass('is-invalid');
                $('input[name="password"], input[name="password_confirmation"]').next('label.error').remove();
            }
        }

        $('input[name="learner_type"]').change(function() {
            let learnerType = $(this).val();

            if (learnerType == 1) {
                $('#employeeFields').show();
                $('#contractorFields').hide();
                $('#hourlyEmployeeFields').show();
                positionEmailField(learnerType);
                togglePasswordRequired(learnerType);
                toggleSiteDeptJobRequired(true);

            } else if (learnerType == 2) {
                $('#hourlyEmployeeFields').show();
                $('#employeeFields').hide();
                $('#contractorFields').hide();
                positionEmailField(learnerType);
                togglePasswordRequired(learnerType);
                $('input[name="scheduling_role"]').prop('checked', false);
                toggleSiteDeptJobRequired(true);

            } else if (learnerType == 3) {
                $('#employeeFields').show();
                $('#contractorFields').show();
                $('#hourlyEmployeeFields').show();
                positionEmailField(learnerType);
                togglePasswordRequired(learnerType);
                toggleSiteDeptJobRequired(false);

            } else {
                $('#contractorFields').show();
                $('#employeeFields').hide();
                $('#hourlyEmployeeFields').hide();
                positionEmailField(learnerType);
                togglePasswordRequired(learnerType);
                $('input[name="scheduling_role"]').prop('checked', false);
                toggleSiteDeptJobRequired(false);
                // Clear Site
                $('#primaryLocationId').val('').trigger('change');

                // Clear Room
                $('#deptId').html('<option value="">Select Department</option>').trigger('change');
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
                $.get('{{ route('learners.edit', ':id') }}'.replace(':id', learner_id), function(
                    user) {
                    if (user.profile_path) {
                        Swal.fire({
                            title: "Are you sure?",
                            text: "You want to remove this Profile Photo? Once removed, it cannot be recovered.",
                            icon: 'warning',
                            showCancelButton: true, // Display a cancel button
                            confirmButtonText: 'Delete', // Text for the confirm button
                            customClass: {
                                popup: 'my-custom-popup cust-pop-mess', // Custom class for the popup
                                title: 'my-custom-title', // Custom class for the title
                                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
                                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
                                icon: 'my-custom-icon swal2-warning'
                            }

                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: "{{ route('learner.deleteimage') }}",
                                    type: "POST",
                                    data: {
                                        user_id: user.id,
                                        _token: "{{ csrf_token() }}"
                                    },
                                    success: function(response) {
                                        if (response.success) {
                                            $(".photoposi").fadeOut(500,
                                                function() {
                                                    $('#uploadzip-conv-browser img')
                                                        .attr('src',
                                                            "");
                                                    $("#UploadFileZip")
                                                        .click();
                                                    $(".photoposi")
                                                        .fadeIn(500);
                                                });
                                            show_success(response.message);
                                        } else {
                                            show_error(response.message);
                                        }
                                    },
                                    error: function(xhr) {
                                        show_error(response.message);
                                    }
                                });
                            }
                        })
                    } else {
                        $(".photoposi").fadeOut(500, function() {
                            $('#uploadzip-conv-browser img').attr('src', "");
                            $("#UploadFileZip").click();
                            $(".photoposi").fadeIn(500);
                        });
                    }
                });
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
    $(document).ready(function() {

        $('#bulkimportfun').click(function() {
            $('#bulkimportform')[0].reset();
            $('#response').empty();
            validation.resetForm();
            $('.is-invalid').removeClass('is-invalid');
            $('#bulkimport').modal('show');
        });

        let maxSizes = {
            file_size: {{ config('custom.max_image_size') * 1024 * 1024 }},
            file_type: ['xls', 'xlsx']
        };

        $.validator.addMethod("fileTypeforimport", function(value, el, types) {
            if (!el.files.length) return true;
            if (!Array.isArray(types)) {
                types = String(types).split(',').map(t => t.trim().toLowerCase());
            }
            let ext = el.files[0].name.split('.').pop().toLowerCase();
            return types.includes(ext);
        }, function(types, el) {
            let fieldLabel = typeof toCamelCase === 'function' ? toCamelCase(el.name) : el.name;
            if (!Array.isArray(types)) {
                types = String(types).split(',').map(t => t.trim().toUpperCase());
            } else {
                types = types.map(t => t.toUpperCase());
            }
            return "Please upload file in " + types.join(", ") + " format only.";
        });

        $.validator.addMethod("filesizeimport", function(value, el, max) {
            return !el.files.length || el.files[0].size <= max;
        }, function(params, el) {

            let fieldLabel = toCamelCase(el.name);
            return "Upload file with a maximum size of " + Math.round(
                params / (1024 * 1024)) + " MB.";
        });

        let validation = $("#bulkimportform").validate({
            rules: {
                import_learners: {
                    required: true,
                    fileTypeforimport: maxSizes.file_type,
                    filesizeimport: maxSizes.file_size
                },
            },
            messages: {
                import_learners: {
                    required: "The Choose XLS file field is required",
                },
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element);
            },
            highlight: function(element) {
                $(element).addClass("is-invalid");
            },
            unhighlight: function(element) {
                $(element).removeClass("is-invalid");
            },
            submitHandler: function(form) {
                $('#response').empty();
                $('#screenLoader').show();
                let formData = new FormData(form);
                $.ajax({
                    url: "{{ route('bulk.import') }}",
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#bulkimportform')[0].reset();
                        $('#screenLoader').hide();
                        if (response.success) {
                            let responseDiv = $('#response');
                            responseDiv.html(`${response.message}`);

                            if (response.skippedRows.length > 0) {
                                let skippedRowsHtml =
                                    '<p>The following rows were skipped during import due to <span class="import-errors">errors</span></p><ul>';
                                response.skippedRows.forEach(row => {
                                    // use Below code during import from \\192.168.0.11\project-status\SMGLMS\CopperCoreLearning\importusers\second
                                    let fullName = row.row.name || '';
                                    let parts = fullName.split(',');

                                    let lastName = parts[0] ? parts[0].trim() :
                                        'N/A';
                                    let firstName = parts[1] ? parts[1].trim() :
                                        'N/A';
                                    //

                                    skippedRowsHtml += `<li>
                                    <div class="imp-row-error">
                                        <b>Row Data:</b>

                                        <span class="${row.reasons.some(r => r.includes('payroll Id')) ? 'import-errors' : ''}">
                                            Payroll ID: ${row.row.empl_id || 'N/A'}
                                        </span>|

                                        <!-- use Below fields during import from \\192.168.0.11\project-status\SMGLMS\CopperCoreLearning\importusers\firstimport
                                        <span class="${row.reasons.some(r => r.includes('first name field')) ? 'import-errors' : ''}">
                                            First Name: ${row.row.first_name || 'N/A'}
                                        </span>|

                                        <span class="${row.reasons.some(r => r.includes('last name field')) ? 'import-errors' : ''}">
                                            Last Name: ${row.row.last_name || 'N/A'}
                                        </span>|
                                        -->

                                        <!-- use Below code during import from \\192.168.0.11\project-status\SMGLMS\CopperCoreLearning\importusers\second -->
                                        <span class="${row.reasons.some(r => r.includes('first name field')) ? 'import-errors' : ''}">
                                            First Name: ${firstName}
                                        </span>|

                                        <span class="${row.reasons.some(r => r.includes('last name field')) ? 'import-errors' : ''}">
                                            Last Name: ${lastName}
                                        </span>|
                                        <!-- -->

                                        <span class="">
                                            Job Code Description : ${row.row.job_code_description || 'N/A'}
                                        </span>|

                                        <span class="${row.reasons.some(r => r.includes('group') && r.includes('does not exist')) ? 'import-errors' : ''}">
                                            Group: ${row.row.group || 'N/A'}
                                        </span>|

                                        <span class="">
                                            Dept Description: ${row.row.dept_description || 'N/A'}
                                        </span>|

                                        <span class="${row.reasons.some(r => r.includes("Invalid Empl Type")) ? 'import-errors' : ''}">
                                            Employee Type: ${row.row.employee_type || 'N/A'}
                                        </span>|

                                        <span class="">
                                            Work Location: ${row.row.work_location || 'N/A'}
                                        </span>|

                                        <span class="${row.reasons.some(r => r.toLowerCase().includes('email')) ? 'import-errors' : ''}">
                                            Email: ${row.row.email || 'N/A'}
                                        </span>

                                    </div>`;
                                    skippedRowsHtml +=
                                        `<div class="imp-reason-error"><b>Reason:</b> <div class="import-underline">${row.reasons[0]}</div></div> </li>`;
                                });
                                // ${row.reasons.join(', ')}
                                skippedRowsHtml += '</ul>';

                                responseDiv.append(skippedRowsHtml);
                            }
                        } else {
                            let responseDiv = $('#response');
                            responseDiv.html(`${response.message}`);
                        }
                    },
                    error: function(xhr) {
                        $('#screenLoader').hide();
                        alert("An error occurred while processing the file.");
                    }
                });
            }
        });

        $('#import_learners').on('change', function() {
            var valid = $(this).valid();
            if (!valid) {
                var validator = $("#bulkimportform").validate();
                validator.showErrors(validator.errorMap);
                $(this).addClass("is-invalid");
            } else {
                $(this).removeClass("is-invalid");
            }
        });
    });

    $(document).on('click', '#send-cred', function() {
        console.log('working');
        let userId = $(this).data('id');
        let routeUrl = "{{ route('learners.send-credentials', ':id') }}".replace(':id', userId);

        $.ajax({
            url: routeUrl,
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                if (response.success) {
                    show_success(response.message);
                } else {
                    show_error(response.message);
                }
            },
            error: function(xhr) {
                let errorMessage = xhr.responseJSON?.message ||
                    'An error occurred. Please try again.';
                show_error(errorMessage);
            }
        });
    });

    $(document).on('click', '.view-all-categories', function() {
        let categories = $(this).data('categories');

        Swal.fire({
            // title: 'Categories',
            title: `<div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo"><img src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}">
                    </div>
                    <div class="modal-main-title">
                        <h5 class="modal-title">Categories</h5>
                        <span>Selected Categories for Learner.</span>
                    </div>
                </div>
            </div>`,
            html: categories
                .split(', ')
                .map(cat => `<p>${cat}</p>`)
                .join(''),
            showCloseButton: true,
            showConfirmButton: false,
            customClass: {
                popup: 'my-custom-popup cust-pop-mess data-table-view-more',
                title: 'my-custom-title'
            }
        });
    });

    // $(document).on('click', '.view-all-groups', function() {
    //     let groups = $(this).data('groups');

    //     Swal.fire({
    //         title: 'Groups',
    //         html: groups
    //             .split(', ')
    //             .map(group => `<p>${group}</p>`)
    //             .join(''),
    //         showCloseButton: true,
    //         showConfirmButton: false,
    //         customClass: {
    //             popup: 'my-custom-popup cust-pop-mess data-table-view-more',
    //             title: 'my-custom-title'
    //         }
    //     });
    // });

    $(document).on('click', '.view-all-groups', function() {
        let groups = $(this).data('groups');

        Swal.fire({
            title: `<div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo"><img src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}">
                    </div>
                    <div class="modal-main-title">
                        <h5 class="modal-title">Groups</h5>
                        <span>Selected Groups for Learner.</span>
                    </div>
                </div>
            </div>`,
            html: groups
                .split(', ')
                .map(group => `<p>${group}</p>`)
                .join(''),
            showCloseButton: true,
            showConfirmButton: false,
            customClass: {
                popup: 'my-custom-popup cust-pop-mess data-table-view-more',
                title: 'my-custom-title'
            },
            // width: 420
        });
    });

    // email varification button
    $(document).on('click', '.move-to-admin-btn', function(event) {
        let id = $(this).data('id');
        let name = $(this).data('name');

        let roleOptions = `<option value="">Select Role</option>`;
        @foreach ($admin_roles as $role)
            roleOptions += `<option value="{{ $role->name }}">{{ $role->title }}</option>`;
        @endforeach

        let groupOptions = '';
        @foreach ($groups as $group)
            groupOptions += `<option value="{{ $group->id }}">{{ $group->name }}</option>`;
        @endforeach

        Swal.fire({
            title: 'Move to Admin?',
            html: `
                <style>
                    #swal-move-admin-groups-wrap,
                    #swal-move-admin-groups-wrap .select2-container,
                    #swal-move-admin-groups-wrap .select2-selection--multiple {
                        overflow-x: hidden !important;
                        max-width: 100% !important;
                    }
                    #swal-move-admin-groups-wrap .select2-container {
                        width: 100% !important;
                    }
                    #swal-move-admin-groups-wrap .select2-search--inline .select2-search__field {
                        width: 100% !important;
                        max-width: 100% !important;
                        margin-left: 0 !important;
                    }
                </style>
                <p class="mb-3 text-start">Move <strong>${name}</strong> to an admin role.</p>
                <p class="mb-3 text-start">Learning history will be kept.</p>
                <div class="mb-3 text-start" id="swal-move-admin-role-wrap">
                    <label class="form-label">Role: <span class="text-danger">*</span></label>
                    <select id="swal-move-admin-role" class="form-select">${roleOptions}</select>
                    <label class="error" id="swal-move-admin-role-error" style="display:none;"></label>
                </div>
                <div class="mb-3 text-start" id="swal-move-admin-groups-wrap" style="display:none;">
                    <label class="form-label" for="swal-move-admin-groups">Groups<span class="text-danger">*</span></label>
                    <select id="swal-move-admin-groups" name="swal_move_admin_groups[]" class="form-control" multiple>${groupOptions}</select>
                    <label class="error" id="swal-move-admin-groups-error" style="display:none;"></label>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Move to Admin',
            customClass: {
                popup: 'my-custom-popup cust-pop-mess',
                title: 'my-custom-title',
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                icon: 'my-custom-icon swal2-warning'
            },
            didOpen: () => {
                const $role = $('#swal-move-admin-role');
                const $roleWrap = $('#swal-move-admin-role-wrap');
                const $groupsWrap = $('#swal-move-admin-groups-wrap');
                const $groups = $('#swal-move-admin-groups');
                const $roleError = $('#swal-move-admin-role-error');
                const $groupsError = $('#swal-move-admin-groups-error');

                if ($groups.hasClass('select2-hidden-accessible')) {
                    $groups.select2('destroy');
                }
                $groups.select2({
                    dropdownParent: $('.swal2-popup'),
                    width: '100%',
                    placeholder: 'Select an option'
                });

                $groupsWrap.find('.select2-container').css({
                    width: '100%',
                    maxWidth: '100%'
                });
                $groupsWrap.find('.select2-selection').css({
                    overflow: 'hidden'
                });

                const clearErrors = () => {
                    $roleError.hide().text('');
                    $groupsError.hide().text('');
                    $role.removeClass('is-invalid');
                    $roleWrap.removeClass('is-invalid');
                    $groupsWrap.removeClass('is-invalid');
                };

                const toggleGroups = () => {
                    clearErrors();
                    if ($role.val() === 'manager') {
                        $groupsWrap.show();
                    } else {
                        $groupsWrap.hide();
                        $groups.val(null).trigger('change');
                    }
                };
                $role.on('change', toggleGroups);
                $groups.on('change', function() {
                    $groupsError.hide().text('');
                    $groupsWrap.removeClass('is-invalid');
                });
                toggleGroups();
            },
            preConfirm: () => {
                const role = $('#swal-move-admin-role').val();
                const groups = $('#swal-move-admin-groups').val() || [];
                const $role = $('#swal-move-admin-role');
                const $roleWrap = $('#swal-move-admin-role-wrap');
                const $groupsWrap = $('#swal-move-admin-groups-wrap');
                const $roleError = $('#swal-move-admin-role-error');
                const $groupsError = $('#swal-move-admin-groups-error');
                let valid = true;

                $roleError.hide().text('');
                $groupsError.hide().text('');
                $role.removeClass('is-invalid');
                $roleWrap.removeClass('is-invalid');
                $groupsWrap.removeClass('is-invalid');

                if (!role) {
                    $roleError.text('The Role field is required').show();
                    $role.addClass('is-invalid');
                    valid = false;
                }
                if (role === 'manager' && groups.length === 0) {
                    $groupsError.text('The Groups field is required').show();
                    $groupsWrap.addClass('is-invalid');
                    valid = false;
                }

                if (!valid) {
                    return false;
                }

                return { role, groups };
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                $.ajax({
                    url: "{{ route('learners.move-to-admin', ':id') }}".replace(':id', id),
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        role: result.value.role,
                        groups: result.value.groups
                    },
                    success: function(response) {
                        if (response.success) {
                            users_table.ajax.reload(null, false);
                            show_success(response.message);
                        } else {
                            show_error(response.message);
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = xhr.responseJSON?.message ||
                            'An error occurred. Please try again.';
                        show_error(errorMessage);
                    }
                });
            }
        });
    });

    $(document).on('click', '.verify-btn', function(event) {
        let id = $(this).data('id');
        let $clickedBtn = $(this);

        Swal.fire({
            title: 'Are you sure?',
            text: 'Would you like to verify this learner email address now?',
            icon: 'warning', // Set the icon to warning
            showCancelButton: true, // Display a cancel button
            confirmButtonText: 'Verify', // Text for the confirm button
            customClass: {
                popup: 'my-custom-popup cust-pop-mess', // Custom class for the popup
                title: 'my-custom-title', // Custom class for the title
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
                icon: 'my-custom-icon swal2-warning'
            }

        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('learners.verify', ':id') }}".replace(':id',
                        id),
                    type: "GET",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        users_table.ajax.reload();
                        show_success(response.message);
                    },
                    error: function(xhr) {
                        show_error(response.message);
                    }
                });
            }
        });

    });
</script>
<script>
    // Function to handle custom UI feedback (replaces alert())
    function showFeedback(type, message) {
        const feedbackDiv = $('#feedback-message');
        feedbackDiv.removeClass('d-none alert-success alert-danger alert-info').addClass(`alert-${type}`).text(message);
        setTimeout(() => feedbackDiv.addClass('d-none'), 5000); // Hide after 5 seconds
    }

    // --- Core Interaction Logic ---
    $(document).ready(function() {
        // 1. Initialize the Select2 plugin
        const $selectField = $('#company_select');
        const $inlineInputGroup = $('#new-company-inline');
        const $inlineInput = $('#inline_company_name');
        const $addButton = $('#showAddCompanyInput');

        // $selectField.select2({
        //     placeholder: "Select an existing Company",
        //     allowClear: true
        // });

        // Function to switch visibility between the Select2 field and the inline input
        function toggleCompanyInput(showInline) {
            const $visibleSelect2 = $selectField.siblings('.select2-container'); // THE REAL ONE
            if (showInline) {
                // Select2 uses a generated container, so we hide that container
                $visibleSelect2.hide();
                $inlineInputGroup.show();
                $addButton.hide();
                $inlineInput.prop('required', true).focus(); // Make inline input required
                $selectField.prop('required', false); // Disable select requirement
            } else {
                $visibleSelect2.show();
                $inlineInputGroup.hide();
                $addButton.show();
                $inlineInput.val(''); // Clear the input field
                $inlineInput.prop('required', false); // Disable inline requirement
                $selectField.prop('required', true); // Re-enable select requirement
            }
        }

        // 2. Handle click on "Add Company" button (Near the label)
        $addButton.on('click', function(e) {
            e.preventDefault();
            toggleCompanyInput(true);
        });

        // 3. Handle click on "Cancel" button
        $('#cancelNewCompanyBtn').on('click', function() {
            toggleCompanyInput(false);
            clearCompanyFields();
        });

        // When selecting an existing company, close the manual "Add Company" input
        $("#company_select").on("change", function() {
            if ($(this).val()) {
                $("#inline_company_name").val('');
                $("#new-company-inline").hide();
                $("#showAddCompanyInput").show();
                $selectField.siblings('.select2-container').show();
            }
        });

        // When typing a new company name, clear the select without firing
        // the change handler above (that would hide/clear this input)
        $("#inline_company_name").on("input", function() {
            if ($(this).val().length > 0) {
                $("#company_select").val('').trigger('change.select2');
            }
        });

        // 4. Handle click on "Save" button (AJAX to Laravel Controller)
        // $('#saveInlineCompanyBtn').on('click', function() {
        //     var companyName = $inlineInput.val().trim();

        //     if (companyName.length < 3) {
        //         showFeedback('danger', 'Company name must be at least 3 characters.');
        //         $inlineInput.focus();
        //         return;
        //     }

        //     // Disable buttons during AJAX
        //     const $saveBtn = $('#saveInlineCompanyBtn');
        //     const $cancelBtn = $('#cancelNewCompanyBtn');
        //     $saveBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
        //     $cancelBtn.prop('disabled', true);

        //     // AJAX call to the Laravel endpoint
        //     $.ajax({
        //         url: COMPANY_STORE_ROUTE,
        //         method: 'POST',
        //         data: {
        //             _token: CSRF_TOKEN,
        //             name: companyName
        //         },
        //         dataType: 'json',
        //         success: function(response) {
        //             // Re-enable buttons and set original text
        //             $saveBtn.prop('disabled', false).html('<i class="fas fa-check"></i>');
        //             $cancelBtn.prop('disabled', false);

        //             if (response.success) {
        //                 const newCompany = response.company;

        //                 // 5. Add the new option and select it
        //                 var newOption = new Option(newCompany.name, newCompany.id, true, true);
        //                 $selectField.append(newOption);
        //                 $selectField.val(newCompany.id).trigger('change'); // Auto-select the newly added company

        //                 // 6. Switch back to the Select2 view
        //                 toggleCompanyInput(false);

        //                 showFeedback('success', `Company "${newCompany.name}" saved and automatically selected!`);

        //             } else {
        //                 // Handle server error (e.g., validation failure)
        //                 const errorMessage = response.message + (response.errors ? ": " + response.errors.join(', ') : '');
        //                 showFeedback('danger', errorMessage);
        //                 // Keep the input open for correction if failed
        //             }
        //         },
        //         error: function(xhr) {
        //             $saveBtn.prop('disabled', false).html('<i class="fas fa-check"></i>');
        //             $cancelBtn.prop('disabled', false);

        //             let errorMessage = 'Network error while saving company.';
        //             if (xhr.responseJSON && xhr.responseJSON.errors) {
        //                 // Laravel validation errors (422)
        //                 errorMessage = Object.values(xhr.responseJSON.errors).flat().join('<br>');
        //             } else if (xhr.responseJSON && xhr.responseJSON.message) {
        //                 errorMessage = xhr.responseJSON.message;
        //             }

        //             showFeedback('danger', errorMessage);
        //             console.error("AJAX Error:", xhr);
        //         }
        //     });
        // });

        // 7. Prevent form submission if inline input is open
        // $('#learnerForm').on('submit', function(e) {
        //     // Check if the inline input is visible AND it has content (to prevent accidental empty submission)
        //     if ($inlineInputGroup.is(':visible') && $inlineInput.val().trim() !== '') {
        //         e.preventDefault();
        //         showFeedback('info', 'Please click the green checkmark to save the new company, or the red X to cancel, before submitting the main form.');
        //         $inlineInput.focus();
        //         return;
        //     }
        //     // The form will proceed with Laravel validation if the main form is submitted.
        // });
    });


    users_table.on('responsive-display', function(e, datatable, row, showHide, update) {
        if (showHide) {
            // parent tr
            var parentTr = row.node();
            var parentClasses = parentTr.className;

            // child tr
            var childTr = $(parentTr).next('tr.child');

            // parent ki classes child me add
            childTr.addClass(parentClasses);
        }
    });


    /******* load rooms *******/
    $('#primaryLocationId').on('change', function() {
        let parentId = $(this).val();
        loadRooms(parentId);
    });

    function loadRooms(parentId, selectedRoom = '', target = '#deptId') {
        if (parentId) {
            $.ajax({
                url: "{{ route('get.rooms', ':id') }}".replace(':id', parentId),
                type: 'GET',
                success: function(data) {
                    let html = '<option value="">Select Department</option>';
                    if (data.length > 0) {
                        $.each(data, function(key, value) {
                            let selected = (value.id == selectedRoom) ? 'selected' : '';
                            html +=
                                `<option value="${value.id}" ${selected}>${value.title}</option>`;
                        });
                    } else {
                        html += '<option value="">No Department Found</option>';
                    }
                    $(target).html(html).trigger('change');
                }
            });
        } else {
            $(target).html('<option value="">Select Department</option>').trigger('change');
        }
    }


    $('#filter_site').on('change', function() {
        let parentId = $(this).val();

        if (parentId === 'all' || parentId === '') {
            $('#filter_room').html('<option value="all">All Department</option>').trigger('change');
        } else {
            loadRooms(parentId, '', '#filter_room');
        }
    });
</script>
@endsection
