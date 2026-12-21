<header class="main-header {{ request()->routeIs('class_schedule.show') ? 'training-header' : '' }} @if (auth()->user()->hasRole('learner') && notice()->status == 1) notification-cls @endif">
    <div class="mob-navbar"><a href="#!" class="menu-toggle desk-none"><img class="nav-bar-icon"
                src="{{ asset('images/mobile-bav-icon.svg') }}" alt=""></a></div>
    <div class="notification-sec">
        @if (auth()->user()->hasRole('learner') && notice()->status == 1)
            <div
                class="notice-box
        @if (notice()->type == 1) info-box
        @elseif(notice()->type == 2)
            warning-box
        @else
            urgent-box @endif">
                <div class="icon-cls"><i
                        class="
            @if (notice()->type == 1) ti ti-info-circle
            @elseif(notice()->type == 2)
                ti ti-bell
            @else
                ti ti-info-triangle @endif"></i>
                </div>

                <div class="notice-content">
                    <div class="notice-title">{{ notice()->title }}</div>
                    <div class="notice-text" id="infoText">
                        {!! notice()->details !!}
                    </div>
                    <button class="read-more-btn" data-target="infoText">Read more</button>
                </div>
            </div>
        @endif
    </div>
    @php
        $notifications = getUserNotifications();
    @endphp
    <div class="com-header-sec">
        <div class="header-row flex-center-between mob-fix-header mon-flex-wrap">
            <div class="header-col h-title set-header-title">
                <h2>{{ $page_title ?? '' }}</h2>
                <h6>{{ $page_desc ?? '' }}</h6>
            </div>
            {{-- <div class="searchlistpro">
                @if (auth()->user()->hasRole(['admin', 'super_admin']))
                    <div class="searchlist-header">
                        <input type="submit" name="search" class="searchicon-input" value="">
                        <input type="text" name="search" id="headersearch" class="form-control form-input"
                            placeholder="Search across all content" autocomplete="off" required>
                    </div>
                @endif
                <div class="boxlist-border-header tabbing_searchbar">
                    <div class="nav nav-pills" id="hed-search-tab" role="tablist">
                        <div class="nav-item" role="presentation">
                            <button class="nav-link active" id="learners-search-tab" data-bs-toggle="pill"
                                data-bs-target="#header-search-tab-1" type="button" role="tab"
                                aria-controls="header-search-tab-1" aria-selected="true">Learners</button>
                        </div>
                        <div class="nav-item" role="presentation">
                            <button class="nav-link" id="groups-search-tab" data-bs-toggle="pill"
                                data-bs-target="#header-search-tab-2" type="button" role="tab"
                                aria-controls="header-search-tab-2" aria-selected="false">Groups</button>
                        </div>
                        <div class="nav-item" role="presentation">
                            <button class="nav-link" id="courses-search-tab" data-bs-toggle="pill"
                                data-bs-target="#header-search-tab-3" type="button" role="tab"
                                aria-controls="header-search-tab-3" aria-selected="false">Courses</button>
                        </div>
                        <div class="nav-item" role="presentation">
                            <button class="nav-link" id="learningPaths-search-tab" data-bs-toggle="pill"
                                data-bs-target="#header-search-tab-4" type="button" role="tab"
                                aria-controls="header-search-tab-4" aria-selected="false">Learning Paths</button>
                        </div>
                        <div class="nav-item" role="presentation">
                            <button class="nav-link" id="categories-search-tab" data-bs-toggle="pill"
                                data-bs-target="#header-search-tab-5" type="button" role="tab"
                                aria-controls="header-search-tab-5" aria-selected="false">Categories</button>
                        </div>
                    </div>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="header-search-tab-1" role="tabpanel"
                            aria-labelledby="learners-search-tab" tabindex="0">
                            <div class="header-ser-listing">
                                <ul>
                                    <!-- <li class="searchitemlist">
                                        <div class="ser-list-flex-block">
                                        <a href="">
                                            <div class="ser-list-img"><img src="{{ asset('images/avatar.png') }}" alt=""></div>
                                            <div class="ser-list-info-title">
                                            <h6><span>hello Learner</span></h6>
                                            </div>
                                        </a>
                                        </div>
                                    </li>
                                    <li class="searchitemlist">
                                        <div class="ser-list-flex-block">
                                        <a href="">
                                            <div class="ser-list-img"><img src="{{ asset('images/avatar.png') }}" alt=""></div>
                                            <div class="ser-list-info-title">
                                            <h6><span>welcome Learner</span></h6>
                                            </div>
                                        </a>
                                        </div>
                                    </li>
                                    <li class="searchitemlist">
                                        <div class="ser-list-flex-block">
                                        <a href="">
                                            <div class="ser-list-img"><img src="{{ asset('images/avatar.png') }}" alt=""></div>
                                            <div class="ser-list-info-title">
                                            <h6><span>book Learner +8</span></h6>
                                            </div>
                                        </a>
                                        </div>
                                    </li>
                                    <li class="searchitemlist">
                                        <div class="ser-list-flex-block">
                                        <a href="">
                                            <div class="ser-list-img"><img src="{{ asset('images/avatar.png') }}" alt=""></div>
                                            <div class="ser-list-info-title">
                                            <h6><span>cup Learner +8</span></h6>
                                            </div>
                                        </a>
                                        </div>
                                    </li> -->
                                    <div id="header_learner_list" class="searchimg">
                                        <li class="loading_learner" id="loading_learner" style="display: none;">
                                            <img src="{{ asset('images/li_loader.gif') }}">
                                        </li>
                                    </div>
                                </ul>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="header-search-tab-2" role="tabpanel"
                            aria-labelledby="groups-search-tab" tabindex="0">
                            <div class="header-ser-listing">
                                <ul>
                                    <!-- <li class="searchitemlist">
                                    <div class="ser-list-flex-block">
                                        <a href="">
                                            <div class="ser-list-img"><img src="{{ asset('images/avatar.png') }}" alt=""></div>
                                            <div class="ser-list-info-title">
                                                <h6><span>hello Learner</span></h6>
                                            </div>
                                        </a>
                                    </div>
                                </li>
                                <li class="searchitemlist">
                                    <div class="ser-list-flex-block">
                                    <a href="">
                                        <div class="ser-list-img"><img src="{{ asset('images/avatar.png') }}" alt=""></div>
                                        <div class="ser-list-info-title">
                                        <h6><span>welcome Learner</span></h6>
                                        </div>
                                    </a>
                                    </div>
                                </li>
                                <li class="searchitemlist">
                                    <div class="ser-list-flex-block">
                                    <a href="">
                                        <div class="ser-list-img"><img src="{{ asset('images/avatar.png') }}" alt=""></div>
                                        <div class="ser-list-info-title">
                                        <h6><span>book Learner +8</span></h6>
                                        </div>
                                    </a>
                                    </div>
                                </li>
                                <li class="searchitemlist">
                                    <div class="ser-list-flex-block">
                                    <a href="">
                                        <div class="ser-list-img"><img src="{{ asset('images/avatar.png') }}" alt=""></div>
                                        <div class="ser-list-info-title">
                                        <h6><span>cup Learner +8</span></h6>
                                        </div>
                                    </a>
                                    </div>
                                </li> -->
                                    <div id="header_group_list" class="searchimg">
                                        <li class="loading_learner" id="loading_group" style="display: none;">
                                            <img src="{{ asset('images/li_loader.gif') }}">
                                        </li>
                                    </div>
                                </ul>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="header-search-tab-3" role="tabpanel"
                            aria-labelledby="courses-search-tab" tabindex="0">
                            <div class="header-ser-listing">
                                <ul>
                                    <!-- <li class="searchitemlist">
                                    <div class="ser-list-flex-block">
                                    <a href="">
                                        <div class="ser-list-img"><img src="{{ asset('images/avatar.png') }}" alt=""></div>
                                        <div class="ser-list-info-title">
                                        <h6><span>hello Learner</span></h6>
                                        </div>
                                    </a>
                                    </div>
                                </li>
                                <li class="searchitemlist">
                                    <div class="ser-list-flex-block">
                                    <a href="">
                                        <div class="ser-list-img"><img src="{{ asset('images/avatar.png') }}" alt=""></div>
                                        <div class="ser-list-info-title">
                                        <h6><span>welcome Learner</span></h6>
                                        </div>
                                    </a>
                                    </div>
                                </li>
                                <li class="searchitemlist">
                                    <div class="ser-list-flex-block">
                                    <a href="">
                                        <div class="ser-list-img"><img src="{{ asset('images/avatar.png') }}" alt=""></div>
                                        <div class="ser-list-info-title">
                                        <h6><span>demo Learner +8</span></h6>
                                        </div>
                                    </a>
                                    </div>
                                </li>
                                <li class="searchitemlist">
                                    <div class="ser-list-flex-block">
                                    <a href="">
                                        <div class="ser-list-img"><img src="{{ asset('images/avatar.png') }}" alt=""></div>
                                        <div class="ser-list-info-title">
                                        <h6><span>cup Learner +8</span></h6>
                                        </div>
                                    </a>
                                    </div>
                                </li> -->
                                    <div id="header_course_list" class="searchimg">
                                        <li class="loading_learner" id="loading_course" style="display: none;">
                                            <img src="{{ asset('images/li_loader.gif') }}">
                                        </li>
                                    </div>
                                </ul>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="header-search-tab-4" role="tabpanel"
                            aria-labelledby="learningPaths-search-tab" tabindex="0">
                            <div class="header-ser-listing">
                                <ul>
                                    <!-- <li class="searchitemlist">
                                        <div class="ser-list-flex-block">
                                            <a href="">
                                                <div class="ser-list-img"><img src="{{ asset('images/avatar.png') }}" alt=""></div>
                                                <div class="ser-list-info-title">
                                                <h6><span>hello Learner</span></h6>
                                                </div>
                                            </a>
                                        </div>
                                    </li>
                                    <li class="searchitemlist">
                                        <div class="ser-list-flex-block">
                                        <a href="">
                                            <div class="ser-list-img"><img src="{{ asset('images/avatar.png') }}" alt=""></div>
                                            <div class="ser-list-info-title">
                                            <h6><span>welcome Learner</span></h6>
                                            </div>
                                        </a>
                                        </div>
                                    </li>
                                    <li class="searchitemlist">
                                        <div class="ser-list-flex-block">
                                        <a href="">
                                            <div class="ser-list-img"><img src="{{ asset('images/avatar.png') }}" alt=""></div>
                                            <div class="ser-list-info-title">
                                            <h6><span>book Learner +8</span></h6>
                                            </div>
                                        </a>
                                        </div>
                                    </li>
                                    <li class="searchitemlist">
                                        <div class="ser-list-flex-block">
                                        <a href="">
                                            <div class="ser-list-img"><img src="{{ asset('images/avatar.png') }}" alt=""></div>
                                            <div class="ser-list-info-title">
                                            <h6><span>cup Learner +8</span></h6>
                                            </div>
                                        </a>
                                        </div>
                                    </li> -->
                                    <div id="header_learning_path_list" class="searchimg">
                                        <li class="loading_learner" id="loading_learning_path"
                                            style="display: none;">
                                            <img src="{{ asset('images/li_loader.gif') }}">
                                        </li>
                                    </div>
                                </ul>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="header-search-tab-5" role="tabpanel"
                            aria-labelledby="categories-search-tab" tabindex="0">
                            <div class="header-ser-listing">
                                <ul>
                                    <div id="header_categories_list" class="searchimg">
                                        <li class="loading_learner" id="loading_categories"
                                            style="display: none;">
                                            <img src="{{ asset('images/li_loader.gif') }}">
                                        </li>
                                    </div>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}

        </div>
        <div class="header-bell-user">
            @if (auth()->check() && auth()->user()->isImpersonated())
                <div class="impersonate-details">
                    You are acting on behalf of <strong>{{ auth()->user()->name }}</strong> <a
                        class="btn-secondary table-sm-btn btn-sm" href="{{ route('impersonate.exit') }}">Exit</a>
                </div>
            @endif
            @if (session()->has('impersonating_learner'))
                <div class="impersonate-details">
                    Viewing as Learner <a href="{{ route('role.toggle') }}"
                        class="btn-secondary table-sm-btn btn-sm">Switch back to
                        {{ ucfirst(session('original_role_name', 'Admin')) }}</a>
                </div>
            @endif

            @if (auth()->user()->hasAnyRole('admin', 'super_admin', 'manager'))
                <div class="impersonate-details">
                    Login as a Learner <a class="btn-secondary table-sm-btn btn-sm"
                        href="{{ route('role.toggle') }}">Click Here</a>
                </div>
            @endif
            <div class="hed-right-sec">
                <div class="header-noti h-notification">
                    <a href="javascript:void(0);" class="icon-btn grayborderbtn noti-btn"><i class="ti ti-bell"></i>
                        @if ($notifications->count() > 0)
                            <small class="noti-count">{{ $notifications->count() }}</small>
                        @endif
                    </a>
                </div>

                <div class="notification-box">
                    <div class="noti-bottomborder">
                        <div class="noti-head flex-center-between">
                            <h5>Notifications</h5>

                            @if ($notifications->count() > 0)
                                <a href="{{ route('notifications.markasread') }}"
                                    class="cursor_pointer text-link-unline markasread">Mark all as read</a>
                            @endif
                        </div>
                    </div>
                    <div class="notification-tabs-sec">
                        <div class="noti-list-block">
                            <div class="noti-listing">
                                <ul class="notification-list">
                                    <!-- <li>
                                        <div class="notifi-flex">
                                            <div class="noti-u-img">
                                                <a href=""><img src="{{ asset('images/list-avtar-img.png') }}" alt=""></a>
                                            </div>
                                            <div class="noti-sm-list">
                                                <div class="noti-list-det">
                                                    <h6><a href="">Brigid Dawson</a> and <a href="">John Dwyer</a></h6>
                                                    <div class="viewprofile-link">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard.</div>
                                                    <div class="noti-tile">5m ago</div>
                                                </div>

                                                <div class="noti-cancle-icon"><a href=""><i class="ti ti-x"></i></a></div>
                                            </div>
                                        </div>
                                    </li> -->
                                    {!! renderNotificationItems() !!}
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="noti-heads flex-center-between view-all-noti">
                        <a href="{{ route('notification.index') }}" class="cursor_pointer text-link-unline"
                            data-id="">View all</a>
                    </div>
                </div>
            </div>
            <div class="header-profile">
                <div class="header-pro-photo"><a href="javascript:void(0);"><img
                            src="{{ getProfileImage(auth()->user()?->profile_path, auth()->user()?->name) }}" alt=""></a></div>
                <div class="header-pro-log">
                    <ul>
                        <li><a href="{{ route('profile.index') }}"><i class="ti ti-user"></i> Profile</a></li>
                        <li><a href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i
                                    class="ti ti-logout"></i> Logout</a></li>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</header>
<script>
    document.querySelectorAll('.read-more-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-target');
            const text = document.getElementById(targetId);
            const isExpanded = text.classList.toggle('expanded');
            btn.textContent = isExpanded ? 'Show less' : 'Read more';
        });
    });
</script>
