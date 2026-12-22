<!-- <div class="navbar-icon"><a href="#!" class="menu-toggle desk-none"><img class="nav-bar-icon" src="../images/mobile-bav-icon.svg" alt=""><img class="navclose-icon" src="../images/close-icon.svg" alt=""></a></div> -->
<div class="navbar-icon"><a href="#!" class="menu-toggle desk-none"><i class="ti ti-x"></i></a></div>

<button type="button" class="sidebar-collapse-toggle" aria-label="Collapse sidebar" aria-expanded="true">
    <i class="ti ti-chevron-left"></i>
</button>

<div class="leftsecpos staff-leftbar-panel">
    <div class="left-top-sec">
        <div class="account-name">
            <div class="account-info">
                <div class="account-holder">
                    <a
                        href="{{ auth()->user()->hasRole('learner') ? route('learner.dashboard') : route('admin.dashboard') }}"><img
                            src="{{ getCompanylogo(get_general_settings()->company_logo) ?? asset('images/logo.svg') }}"
                            alt="{{ get_general_settings()->company_name }}">
                    </a>
                </div>
                <!-- <div class="switch-acc"><img src="../images/switch.arrow.svg" alt="" /></div> -->
            </div>
        </div>
        <!-- <div class="search-form dark-inp"  data-bs-toggle="modal" data-bs-target="#search-modal"><input type="text" class="form-control form-input search-dark-icon" placeholder="Search"></div> -->
        <div class="sidebar-scroll">
        <div class="left-navbar navbar-menu navbar-comm">
            @php
                $isDashboard = request()->is('admin') || request()->is('learner');

                $isCourse = request()->is('course') || request()->is('course/*/edit');
                $isLearningPath =
                    request()->is('learning-path') ||
                    request()->is('learning-path/*/edit') ||
                    request()->is('learner/learning_path*');
                $isCategories =
                    request()->is('categories') ||
                    request()->is('learner/categories*') ||
                    request()->is('categories/*/edit') ||
                    request()->is('learner/category/*');
                $isCPDCategories =
                    request()->is('cpd_categories') ||
                    request()->is('cpd_categories*') ||
                    request()->is('learner/cpd_categories*');
                $isJanitorialCategories =
                    request()->is('janitorial_categories') ||
                    request()->is('janitorial_categories*') ||
                    request()->is('learner/janitorial_categories*');
                $isCoursesMenu =
                    $isCourse ||
                    $isLearningPath ||
                    $isCategories ||
                    $isCPDCategories ||
                    $isJanitorialCategories ||
                    request()->is('learner/courses*') ||
                    request()->is('learner/categories') ||
                    request()->is('categories');

                $isLearnerMenu =
                    request()->is('groups') ||
                    request()->is('groups/show_learners/*') ||
                    request()->is('groups/*/edit') ||
                    request()->is('learners') ||
                    request()->is('learner/*') ||
                    request()->is('department/*') ||
                    request()->is('company/*') ||
                    request()->is('rooms*');
                $isLearnerMenuOpen =
                    (request()->is('groups') ||  request()->is('groups/show_learners/*')  && !request()->is('groups/*/edit')) ||
                    request()->is('learners') ||
                    request()->is('all_certificates') ||
                    request()->is('department') ||
                    request()->is('company') ||
                    request()->is('rooms*');

                $isAnalysis =
                    request()->is('analysis*') ||
                    request()->is('learners/*') ||
                    request()->is('learner/*') ||
                    request()->is('quiz*') ||
                    (request()->is('learning-path/*') && !request()->is('learning-path/*/edit')) ||
                     request()->is('groups/*') && !request()->is('groups/show_learners/*') && !request()->is('groups/*/edit') || // Only groups/{id}
                    (request()->is('course/*') && !request()->is('course/*/edit'));

                $isPages = request()->is('pages*');
                $isAdminUsers = request()->is('admin/users*');
                $isDocument = request()->is('documents/index*');
                $isSupport = request()->is('support*');
                $isRequestTraining = request()->is('request_training*');
                $isMSHAform = request()->is('learner/msha_form*');
                $isCourseApi = request()->is('courseapi*');

                $isMshaTrainingType = request()->is('msha_training_type') || request()->is('msha_training_type/*');

                $isTrainingMenu =
                    request()->is('rooms') ||
                    request()->is('class_schedule*') ||
                    request()->is('training_schedules*') ||
                    request()->is('class_template') ||
                    request()->is('training_type') ||
                    request()->is('msha_training_type') ||
                    request()->is('msha_training_type/*') ||
                    request()->is('msha_checkbox_field') ||
                    request()->is('my_class_schedule') ||
                    request()->is('class_schedule/notification*') ||
                    request()->is('class_schedule/edit_notification*') ||
                    request()->is('schedule-certificate*') ||
                    request()->is('training_report') ||
                    request()->is('task_management') ||
                    request()->is('task_management/*/edit') ||
                    request()->is('training_report_learner/*');

                $isRooms = request()->is('rooms*');
                $isScheduleTemplate = request()->is('class_template');
                $isTrainingType = request()->is('training_type');
                $isMshaCheckboxField = request()->is('msha_checkbox_field');
                $isTrainingSchedule =
                    (request()->is('class_schedule*') || request()->is('training_schedules*')) &&
                    !(
                        request()->is('class_schedule/notification*') ||
                        request()->is('class_schedule/edit_notification*')
                    ) &&
                    !request()->is('schedule-certificate*');

                $isresourceMenu = request()->is('resources/*') || request()->is('edit_notification*') || request()->is('admin/document*');

                $isLearnerProgressMenu = request()->is('graphs/learner-progress*');
                $isAnalysisMenuOpen = $isAnalysis || $isLearnerProgressMenu;

                
                $isLearnerScheduleUserSidebar = auth()->user()->hasRole('learner')
                    && ! auth()->user()->hasAnyRole(['super_admin', 'admin', 'scheduling_admin', 'scheduling_manager', 'scheduling_clerk']);
                $isMyClassSchedule = request()->is('my_class_schedule')
                    || ($isLearnerScheduleUserSidebar && request()->is('training_schedules*'));
                
            @endphp

            <ul class="accordion" id="sidebarnav">
                <li>
                    <a class="nav-link {{ $isDashboard ? 'active' : '' }}"
                        href="{{ auth()->user()->hasRole('learner') ? route('learner.dashboard') : route('admin.dashboard') }}">
                        <i class="ti ti-layout-dashboard"></i>
                        <span class="menu-title">Dashboard</span>
                    </a>
                </li>

                <li class="{{ $isCoursesMenu ? 'menu-collapse-active' : '' }}">
                    <button type="button" class="subarrow" data-bs-toggle="collapse" data-bs-target="#course-nav"
                        aria-expanded="{{ $isCoursesMenu ? 'true' : 'false' }}" aria-controls="course-nav">
                        <i class="ti ti-school"></i>
                        <span class="menu-title">Courses</span>
                    </button>
                    <div class="nav-submenu collapse {{ $isCoursesMenu ? 'show' : '' }}" id="course-nav">
                        <nav class="sb-sidenav-menu-nested nav">
                            @if (auth()->user()->hasAnyRole('admin', 'super_admin', 'manager'))
                                <a class="nav-link {{ $isCategories ? 'active' : '' }}"
                                    href="{{ route('categories.index') }}">
                                    <i class="ti {{ category_type_icon(0) }}"></i>Security
                                </a>
                                <a class="nav-link {{ $isJanitorialCategories ? 'active' : '' }}"
                                    href="{{ route('janitorial_categories.index') }}">
                                    <i class="ti {{ category_type_icon(2) }}"></i>Janitorial
                                </a>
                                <a class="nav-link {{ $isCPDCategories ? 'active' : '' }}"
                                    href="{{ route('cpd_categories.index') }}">
                                    <i class="ti {{ category_type_icon(1) }}"></i>Professional Development
                                </a>
                                <a class="nav-link {{ $isLearningPath ? 'active' : '' }}"
                                    href="{{ route('learning-path.index') }}">
                                    <i class="ti ti-route"></i>Learning Path
                                </a>
                                <a class="nav-link {{ $isCourse ? 'active' : '' }}"
                                    href="{{ route('course.index') }}">
                                    <i class="ti ti-school"></i> All Courses
                                </a>
                            @elseif(auth()->user()->hasRole('learner'))
                                @if (learner_has_category_type(auth()->id(), 0))
                                    <a class="nav-link {{ $isCategories ? 'active' : '' }}"
                                        href="{{ route('learner.categories.index') }}">
                                        <i class="ti {{ category_type_icon(0) }}"></i>Security
                                    </a>
                                @endif
                                @if (learner_has_category_type(auth()->id(), 2))
                                    <a class="nav-link {{ $isJanitorialCategories ? 'active' : '' }}"
                                        href="{{ route('learner.janitorial_categories.index') }}">
                                        <i class="ti {{ category_type_icon(2) }}"></i>Janitorial
                                    </a>
                                @endif
                                @if (learner_has_category_type(auth()->id(), 1))
                                    <a class="nav-link {{ $isCPDCategories ? 'active' : '' }}"
                                        href="{{ route('learner.cpd_categories.index') }}">
                                        <i class="ti {{ category_type_icon(1) }}"></i>Professional Development
                                    </a>
                                @endif
                                <a class="nav-link {{ request()->is('learner/learning_path*') ? 'active' : '' }}"
                                    href="{{ route('learner.learning_path.index') }}">
                                    <i class="ti ti-book"></i>My Learning Path
                                </a>
                                <a class="nav-link {{ request()->is('learner/courses*') ? 'active' : '' }}"
                                    href="{{ route('learner.course.index') }}">
                                    <i class="ti ti-book"></i>My Courses
                                </a>
                            @endif
                        </nav>
                    </div>
                </li>

                @if (auth()->user()->hasAnyRole('admin', 'super_admin', 'manager', 'scheduling_admin', 'scheduling_manager', 'scheduling_clerk'))
                    <li class="{{ $isLearnerMenu ? 'menu-collapse-active' : '' }}">
                        <button type="button" class="subarrow" data-bs-toggle="collapse" data-bs-target="#learner-nav"
                            aria-expanded="{{ $isLearnerMenuOpen ? 'true' : 'false' }}" aria-controls="learner-nav">
                            <i class="ti ti-user"></i><span class="menu-title">Manage Learner</span>
                        </button>
                        <div class="nav-submenu collapse {{ $isLearnerMenuOpen ? 'show' : '' }}" id="learner-nav">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link {{ request()->is('learners*') ? 'active' : '' }}"
                                    href="{{ route('learners.index') }}">
                                    <i class="ti ti-users"></i>Learners
                                </a>
                                <a class="nav-link {{ request()->is('groups*') ? 'active' : '' }}"
                                    href="{{ route('groups.index') }}">
                                    <i class="ti ti-users-group"></i>Groups
                                </a>
                                <a class="nav-link {{ request()->is('all_certificates*') ? 'active' : '' }}"
                                    href="{{ route('all_certificates.index') }}">
                                    <i class="ti ti-certificate-2"></i>All Certificates
                                </a>
                                @if (auth()->user()->canAny(['add location', 'edit location', 'delete location']))
                                    <a class="nav-link {{ $isRooms ? 'active' : '' }}"
                                        href="{{ route('rooms.index') }}">
                                        <i class="ti ti-current-location"></i>Sites
                                    </a>
                                @endif
                                @if (!auth()->user()->hasRole('scheduling_clerk'))
                                    <a class="nav-link {{ request()->is('department*') ? 'active' : '' }}"
                                        href="{{ route('department.index') }}">
                                        <i class="ti ti-layout-dashboard"></i>Departments
                                    </a>
                                    <a class="nav-link {{ request()->is('company*') ? 'active' : '' }}"
                                        href="{{ route('company.index') }}">
                                        <i class="ti ti-building-skyscraper"></i>Companies
                                    </a>
                                @endif
                            </nav>
                        </div>
                    </li>
                @endif


                @if (auth()->user()->hasAnyRole('admin', 'super_admin', 'manager'))
                    <li class="{{ $isAnalysisMenuOpen ? 'menu-collapse-active' : '' }}">
                        <button type="button" class="subarrow" data-bs-toggle="collapse" data-bs-target="#analysis-nav"
                            aria-expanded="{{ $isAnalysisMenuOpen ? 'true' : 'false' }}"
                            aria-controls="analysis-nav">
                            <i class="ti ti-chart-pie-2"></i><span class="menu-title">Analysis</span>
                        </button>
                        <div class="nav-submenu collapse {{ $isAnalysisMenuOpen ? 'show' : '' }}" id="analysis-nav">
                            <nav class="sb-sidenav-menu-nested nav">
                                @if (auth()->user()->hasAnyRole('admin', 'super_admin', 'manager'))
                                    <a class="nav-link {{ $isAnalysis ? 'active' : '' }}"
                                        href="{{ route('scorm.report') }}">
                                        <i class="ti ti-chart-pie-2"></i>Analysis
                                    </a>
                                    <a href="{{ route('graphs.learner-progress.index') }}"
                                        class="{{ $isLearnerProgressMenu ? 'active' : '' }}">
                                        <i class="ti ti-report-analytics"></i>
                                        Learner Progress Report
                                    </a>
                                @endif
                            </nav>
                        </div>
                    </li>
                @endif
                {{-- <li>
                        <a href="{{ route('pages.index') }}" class="{{ $isPages ? 'active' : '' }}">
                            <i class="ti ti-book"></i>Pages
                        </a>
                    </li> --}}
                @if (auth()->user()->hasRole('super_admin'))
                    <li>
                        <a href="{{ route('users.index') }}" class="{{ $isAdminUsers ? 'active' : '' }}">
                            <i class="ti ti-users"></i><span class="menu-title">Manage Admins</span>
                        </a>
                    </li>
                    {{-- <li>
                        <a href="{{ route('roles.index') }}"
                            class="{{ request()->is('roles') || request()->is('roles/*') ? 'active' : '' }}">
                            <i class="ti ti-user-check"></i>Roles Management
                        </a>
                    </li> --}}
                @endif



                {{-- Class Scheduling module hidden from left sidebar --}}
                @if (false && (auth()->user()->hasRole('super_admin') ||
                        auth()->user()->hasRole('admin') ||
                        auth()->user()->hasRole('scheduling_admin') ||
                        auth()->user()->hasRole('scheduling_manager') ||
                        auth()->user()->hasRole('scheduling_clerk') ||
                        auth()->user()->hasRole('learner')))

                    <li class="{{ $isTrainingMenu ? 'menu-collapse-active' : '' }}">
                        <button type="button" class="subarrow" data-bs-toggle="collapse" data-bs-target="#training-nav"
                            aria-expanded="{{ $isTrainingMenu ? 'true' : 'false' }}" aria-controls="training-nav">
                            <i class="ti ti-calendar-event"></i><span class="menu-title">Class Scheduling</span>
                        </button>
                        <div class="nav-submenu collapse {{ $isTrainingMenu ? 'show' : '' }}" id="training-nav">
                            <nav class="sb-sidenav-menu-nested nav">

                                @if (auth()->user()->hasRole('super_admin') ||
                                        auth()->user()->hasRole('admin') ||
                                        auth()->user()->hasRole('scheduling_admin') ||
                                        auth()->user()->hasRole('scheduling_manager') ||
                                        auth()->user()->hasRole('scheduling_clerk'))
                                    <a class="nav-link {{ $isTrainingSchedule ? 'active' : '' }}"
                                        href="{{ route('class_schedule.index') }}">
                                        <i class="ti ti-calendar-event"></i>Class Schedule
                                    </a>
                                @endif

                                @if (auth()->user()->canAny(['add template', 'edit template', 'delete template']))
                                    <a class="nav-link {{ $isScheduleTemplate ? 'active' : '' }}"
                                        href="{{ route('class_template.index') }}">
                                        <i class="ti ti-list-details"></i>Class Templates
                                    </a>
                                @endif

                                @if (auth()->user()->hasRole('super_admin') || auth()->user()->can('training types'))
                                    <a class="nav-link {{ $isTrainingType ? 'active' : '' }}"
                                        href="{{ route('training_type.index') }}">
                                        <i class="ti ti-list"></i> Training Type
                                    </a>
                                @endif

                                @if (auth()->user()->hasRole('super_admin'))
                                    <a class="nav-link {{ $isMshaTrainingType ? 'active' : '' }}"
                                        href="{{ route('msha_training_type.index') }}">
                                        <i class="ti ti-list"></i> MSHA Training Types
                                    </a>
                                @endif

                                @if (auth()->user()->hasRole('super_admin') || auth()->user()->can('msha checkbox fields'))
                                    <a class="nav-link {{ $isMshaCheckboxField ? 'active' : '' }}"
                                        href="{{ route('msha_checkbox_field.index') }}">
                                        <i class="ti ti-list-check"></i>MSHA Form Checklist
                                    </a>
                                @endif

                                @if (auth()->user()->hasRole('learner'))
                                    <a class="nav-link {{ $isMyClassSchedule ? 'active' : '' }}"
                                        href="{{ $isLearnerScheduleUserSidebar ? route('class_schedule.training_schedules', ['type' => 'training']) : route('my.class.schedule') }}">
                                        <i class="ti ti-book"></i>My Class Schedule
                                    </a>
                                @endif
                               

                                @if (auth()->user()->hasRole('super_admin') ||
                                        auth()->user()->canAny(['add task', 'edit task', 'delete task']))
                                    <a class="nav-link {{ request()->is('task_management') || request()->is('task_management/*/edit') ? 'active' : '' }}"
                                        href="{{ route('task_management.index') }}">
                                        <i class="ti ti-checklist"></i>Task Management
                                    </a>
                                @endif

                                @if (auth()->user()->hasRole('super_admin') || auth()->user()->can('training report'))
                                    <a class="nav-link {{ request()->is('training_report') || request()->is('training_report_learner/*') ? 'active' : '' }}"
                                        href="{{ route('training_report.index') }}">
                                        <i class="ti ti-clipboard-data"></i>Report
                                    </a>
                                @endif
                                @if (auth()->user()->hasRole('super_admin'))
                                    <a class="nav-link {{ request()->is('class_schedule/notification*') || request()->is('class_schedule/edit_notification*') ? 'active' : '' }}"
                                        href="{{ route('settings.training_notification_index') }}">
                                        <i class="ti ti-mail"></i>Email Notification
                                    </a>
                                    <a class="nav-link {{ request()->is('schedule-certificate*') ? 'active' : '' }}"
                                        href="{{ route('schedule_certificate.index') }}">
                                        <i class="ti ti-certificate"></i>ASARCO Certificates
                                    </a>
                                @endif

                            </nav>
                        </div>
                    </li>
                @endif
                {{-- Resources module hidden from left sidebar --}}
                @if (false && (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('admin')))
                    <li class="{{ $isresourceMenu ? 'menu-collapse-active' : '' }}">
                        <button type="button" class="subarrow" data-bs-toggle="collapse" data-bs-target="#resources-nav"
                            aria-expanded="{{ $isresourceMenu ? 'true' : 'false' }}" aria-controls="resources-nav">
                            <i class="ti ti-user"></i><span class="menu-title">Resources</span>
                        </button>
                        <div class="nav-submenu collapse {{ $isresourceMenu ? 'show' : '' }}" id="resources-nav">
                            <nav class="sb-sidenav-menu-nested nav">
                                {{-- <a class="nav-link {{ request()->is('resources/categories*') ? 'active' : '' }}"
                                    href="{{ route('resources.categories.index') }}"><!-- route('resources.categories.index') -->
                                    <i class="ti ti-category"></i>Categories
                                </a>  --}}
                                <a class="nav-link {{ request()->is('admin/document/categories*') ? 'active' : '' }}"
                                    href="{{ route('admin.document.categories.index') }}"><!-- route('resources.categories.index') -->
                                    <i class="ti ti-category"></i>Categories
                                </a>
                                
                                {{-- <a class="nav-link {{ request()->is('resources/documents*') ? 'active' : '' }}"
                                    href="{{ route('resources.documents.index') }}">
                                    <i class="ti ti-file-description"></i>
                                    Documents
                                </a> --}}
                                <a class="nav-link {{ request()->is('admin/document/dashboard*') || request()->is('admin/document/workflow*') || request()->is('admin/document/signature-matrices*') || request()->is('admin/document/create*') || request()->is('admin/document/*/edit') ? 'active' : '' }}"
                                    href="{{ route('admin.document.dashboard') }}">
                                    <i class="ti ti-files"></i>Documents
                                </a>
                                <a class="nav-link {{ request()->is('resources/reports*') ? 'active' : '' }}"
                                    href="{{ route('resources.reports.index') }}">
                                    <i class="ti ti-file-analytics"></i>Reports
                                </a>
                                @if (auth()->user()->hasRole('super_admin'))
                                    <a class="nav-link {{ request()->is('resources/notification*') || request()->is('resources/edit_notification*') ? 'active' : '' }}"
                                        href="{{ route('settings.notification_index') }}">
                                        <i class="ti ti-bell-ringing"></i>Notification
                                    </a>
                                @endif
                            </nav>
                        </div>
                    </li>
                    {{-- <li>
                        <a href="{{ route('coworker-nominations.index') }}"
                            class="{{ request()->is('coworker-nominations*') ? 'active' : '' }}">
                            <i class="ti ti-users"></i>Coworker Nominations
                        </a>
                    </li> --}}
                @endif

                {{-- Learner Resources module hidden from left sidebar --}}
                @if (false && auth()->user()->hasRole('learner') && !session()->has('impersonating_learner'))
                    <li class="{{ request()->is('learner/resources*') ? 'menu-collapse-active' : '' }}">
                        <button type="button" class="subarrow" data-bs-toggle="collapse"
                            data-bs-target="#l-resorces-nav"
                            aria-expanded="{{ request()->is('learner/resources/documents*') ? 'true' : 'false' }}"
                            aria-controls="l-resorces-nav">
                            <i class="ti ti-book"></i><span class="menu-title">Resources</span>
                        </button>
                        <div class="nav-submenu collapse {{ request()->is('learner/resources/documents*') ? 'show' : '' }}"
                            id="l-resorces-nav">
                            <nav class="sb-sidenav-menu-nested nav">

                                <a class="nav-link {{ request()->is('learner/resources/documents*') ? 'active' : '' }}"
                                    href="{{ route('learner.resources.documents.index') }}">
                                    <i class="ti ti-files"></i>Documents
                                </a>
                                {{-- <a class="nav-link {{ request()->is('controlled-documents*') ? 'active' : '' }}"
                                    href="{{ route('controlled-documents.index') }}">
                                    <i class="ti ti-files"></i>Documents
                                </a> --}}
                            </nav>
                        </div>
                    </li>
                @endif
                <li>
                    <a href="{{ route('support.index') }}" class="{{ $isSupport ? 'active' : '' }}">
                        <i class="ti ti-help"></i><span class="menu-title">Support</span>
                    </a>
                </li>

                {{-- <li>
                    <a href="{{ route('courseapi.index') }}" class="{{ $isCourseApi ? 'active' : '' }}">
                        <i class="ti ti-message-share"></i>Course API
                    </a>
                </li> --}}
                <li>
                    <a href="{{ route('request_training.index') }}"
                        class="{{ $isRequestTraining ? 'active' : '' }}">
                        <i class="ti ti-folder-question"></i><span class="menu-title">Request Training</span>
                    </a>
                </li>

                {{--   <li>
                    <a href="{{ route('msha_form.index') }}" class="{{ $isMSHAform ? 'active' : '' }}">
                        <i class="ti ti-message-share"></i>MSHA 5000-23 forms
                    </a>
                </li> --}}
            </ul>


        </div>
        @if (auth()->user()->hasRole('learner'))
            <div class="assignedbg">
                <div class="ass-bg ass-box-padd">
                    <div class="ass-flex">
                        <div class="ass-title">Hours : </div>
                        <div class="ass-count">
                            <span>{{ $learner->enrollments->count() > 0 ? convertSecondsToHour($learner->sessions()->sum('session_time')) : 0 }}</span>
                        </div>
                    </div>
                    <div class="ass-flex">
                        <div class="ass-title">Completions : </div>
                        <div class="ass-count">
                            <span>{{ $learner->coursenrollment()->where('status', 3)->count() }}</span>
                        </div>
                    </div>
                </div>
                <div class="ass-course-bg ass-box-padd">
                    <div class="ass-flex">
                        <div class="ass-title">Learning path : </div>
                        <div class="ass-count"><span>{{ $learner->learning_paths()->count() }}</span></div>
                    </div>
                    <div class="ass-flex">
                        <div class="ass-title">Courses : </div>
                        <div class="ass-count"><span>{{ $learner->courses()->count() }}</span></div>
                    </div>
                </div>
            </div>
            @if ($learner->enrollments->count() > 0)
                <div class="lastactivecourse">
                    <h6>Last Activity Course</h6>
                    <p><a href="{{ $learner->last_scorm_session ? route('course.learn', $learner->last_scorm_session?->course->id) : '' }}"
                            class="text-link-unline">{{ $learner->last_scorm_session?->course->title ?? '' }}</a></p>
                </div>
            @endif
        @endif
        </div>{{-- /.sidebar-scroll --}}

    </div>
    <div class="leftftmenu">
        <div class="left-bottom-box">
            @if (auth()->user()->hasRole('super_admin'))
                <div class="left-navbar ft-bot-navbar">
                    <ul>
                        <li class="nav-link">
                            <a href="{{ route('settings.index') }}"
                                class="{{ request()->is('settings') || request()->is('settings/*') ? 'active' : '' }}"><i
                                    class="ti ti-settings"></i><span class="menu-title">Settings</span></a>
                        </li>
                        <li class="nav-link">
                            <a href="{{ route('settings.maintenance') }}"
                                class="{{ request()->is('maintenance') || request()->is('maintenance/*') ? 'active' : '' }}">
                                <i class="ti ti-device-analytics"></i><span class="menu-title">Maintenance</span></a>
                        </li>
                        <li class="nav-link">
                            <a href="{{ route('clear.cache') }}">
                                <i class="ti ti-refresh"></i><span class="menu-title">Clear Cache</span>
                            </a>
                        </li>
                    </ul>
                </div>
            @endif
            <div class="userbox">
                <div class="userbox-flex">
                    <div class="userbox-info">
                        <div class="left-avtar-img"><img
                                src="{{ getProfileImage(auth()->user()?->profile_path, auth()->user()?->name) }}" />
                        </div>
                        <div class="user-meta">
                            <h3> {{ Auth::user()->name }}</h3>
                            <span>{{ Auth::user()->email }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<div class="userprofile-logout">
    <ul>
        <li><a href="#"><i class="ti ti-user"></i> Profile</a></li>
        <li><a href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="ti ti-logout"></i> Logout
            </a>
        </li>
    </ul>
</div>
