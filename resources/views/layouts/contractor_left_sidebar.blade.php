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
                    <a href="{{ route('admin.dashboard') }}"><img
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
                $isCoursesMenu =
                    $isCourse ||
                    $isLearningPath ||
                    $isCategories ||
                    request()->is('learner/courses*') ||
                    request()->is('learner/categories') ||
                    request()->is('categories');

                $isLearnerMenu =
                    request()->is('groups') ||
                    request()->is('groups/*/edit') ||
                    request()->is('learners*') ||
                    request()->is('learner/*');
                $isLearnerMenuOpen =
                    (request()->is('groups') && !request()->is('groups/*/edit')) || request()->is('learners');

                $isAnalysis =
                    request()->is('analysis*') ||
                    request()->is('learners/*') ||
                    request()->is('learner/*') ||
                    request()->is('quiz*') ||
                    (request()->is('learning-path/*') && !request()->is('learning-path/*/edit')) ||
                    (request()->is('groups/*') && !request()->is('groups/*/edit')) ||
                    (request()->is('course/*') && !request()->is('course/*/edit'));

                $isPages = request()->is('pages*');
                $isAdminUsers = request()->is('admin/users*');
                $isDocument = request()->is('document/index*');
                $isSupport = request()->is('support*');

                
                $isTrainingMenu =
                    request()->is('rooms') ||
                    request()->is('class_schedule*') ||
                    request()->is('training_schedules*') ||
                    request()->is('class_template') ||
                    request()->is('my_class_schedule') ||
                    request()->is('class_schedule/notification*') ||
                    request()->is('class_schedule/edit_notification*') ||
                    request()->is('training_report') ||
                    request()->is('training_report_learner/*');
                $isRooms = request()->is('rooms*');
                $isScheduleTemplate = request()->is('class_template');
                $isTrainingSchedule = request()->is('class_schedule*') && !(request()->is('class_schedule/notification*') || request()->is('class_schedule/edit_notification*'));
                $isMyClassSchedule = request()->is('my_class_schedule') || request()->is('training_schedules*');
           
            @endphp



            <ul class="accordion" id="sidebarnav">
                <li>
                    <a class="nav-link {{ $isDashboard ? 'active' : '' }}" href="{{ route('learner.dashboard') }}">
                        <i class="ti ti-home"></i><span class="menu-title">Dashboard</span>
                    </a>
                </li>

                <li>
                    <a class="nav-link {{ request()->is('learner/courses*') ? 'active' : '' }}"
                        href="{{ route('learner.course.index') }}">
                        <i class="ti ti-book"></i><span class="menu-title">My Courses</span>
                    </a>
                </li>

                {{-- Resources module hidden from left sidebar --}}
                @if (false && auth()->user()->hasRole('learner'))
                    <li class="{{ request()->is('learner/resources/documents*') ? 'menu-collapse-active' : '' }}">
                        <button type="button" class="subarrow" data-bs-toggle="collapse" data-bs-target="#l-resorces-nav"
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
                            </nav>
                        </div>
                    </li>
                @endif

                
                {{-- Class Scheduling module hidden from left sidebar --}}
                @if (false)
                    <li class="{{ $isTrainingMenu ? 'menu-collapse-active' : '' }}">
                        <button type="button" class="subarrow" data-bs-toggle="collapse" data-bs-target="#training-nav"
                            aria-expanded="{{ $isTrainingMenu ? 'true' : 'false' }}" aria-controls="training-nav">
                            <i class="ti ti-book"></i><span class="menu-title">Training</span>
                        </button>
                        <div class="nav-submenu collapse {{ $isTrainingMenu ? 'show' : '' }}" id="training-nav">
                            <nav class="sb-sidenav-menu-nested nav">
                                @if (auth()->user()->hasRole('learner'))
                                    <a class="nav-link {{ $isMyClassSchedule ? 'active' : '' }}"
                                        href="{{ route('class_schedule.training_schedules', ['type' => 'training']) }}">
                                        <i class="ti ti-book"></i>My Class Schedule
                                    </a>
                                @endif
                            </nav>
                        </div>
                    </li>
                @endif
               


                {{-- <li>
                    <a href="{{ route('document.index') }}" class="{{ $isDocument ? 'active' : '' }}">
                        <i class="ti ti-bookmarks"></i>Documents
                    </a>
                </li> --}}

                <li>
                    <a href="{{ route('support.index') }}" class="{{ $isSupport ? 'active' : '' }}">
                        <i class="ti ti-message-share"></i><span class="menu-title">Support</span>
                    </a>
                </li>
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
                    <!-- <div class="ass-flex">
                                        <div class="ass-title">Learning path : </div>
                                        <div class="ass-count"><span>{{ $learner->learning_paths()->count() }}</span></div>
                                    </div> -->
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
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i
                    class="ti ti-logout"></i> Logout</a></li>
    </ul>
</div>
