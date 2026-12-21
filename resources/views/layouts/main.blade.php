<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="shortcut icon" href="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}">
    <title>{{ get_general_settings()->company_name }} - {{ get_general_settings()->tagline }}</title>
    <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('css/toastify.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dataTables.bootstrap5.min.css') }}">

    <link href="{{ asset('css/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/dataTables.dataTables.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/buttons.dataTables.css') }}" rel="stylesheet" />
    <link href="{{ asset('css//summernote-bs4.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    {{-- <link href="{{ asset('css/summernote.min.css')}}" rel="stylesheet"> --}}


    {{-- font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">
    {{-- font --}}
    <link href="{{ asset('css/color-theme.css') }}" rel="stylesheet">
    <link href="{{ asset('css/new-common.css?v-4') }}" rel="stylesheet">
    <link href="{{ asset('css/new-common-responsive.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/flatpickr.min.css') }}">
    @if (Auth::user()->hasAnyRole('admin', 'super_admin', 'manager'))
        <link href="{{ asset('css/admin_style.css') }}" rel="stylesheet">
    @elseif(Auth::user()->hasRole('learner'))
        <link href="{{ asset('css/learner_style.css') }}" rel="stylesheet">
        <link href="{{ asset('css/learner_responsive_style.css') }}" rel="stylesheet">
        <link href="{{ asset('css/category.css') }}" rel="stylesheet">
    @endif
    <script>
        // applied before first paint so a collapsed sidebar doesn't flash open on every page load
        try {
            if (localStorage.getItem('asarcoSidebarCompact') === '1') {
                document.documentElement.classList.add('sidebar-compact');
            }
        } catch (e) {}
    </script>
    <style>
        td.wrap-text {
            white-space: normal !important;
            word-wrap: break-word;
            max-width: 290px;
            /* Optional: limit column width */
        }
    </style>
    @yield('custom_style')
</head>

<body>
    <div class="menu-ovelay"></div>
    <div class="dash">
        <div class="dash-nav">
            @auth
                @if (auth()->user()->hasRole('learner') && Auth::user()->learner_type == 0)
                    @include('layouts.contractor_left_sidebar')
                @else
                    @include('layouts.left_sidebar')
                @endif
            @endauth
        </div>
        <div class="dash-app">
            <div class="dass-midd-padd p-0">
                @include('layouts.header')

                <main class="main-body">
                    @yield('content')
                </main>
            </div>
        </div>
    </div>
    <div id="screenLoader"
        style="
        display: none;
        position: fixed;
        z-index: 9999;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(255, 255, 255, 0.8) url({{ asset('images/loader.gif') }}) no-repeat center center;
        background-size: 80px 80px;">
    </div>
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    <!-- DataTables Core -->
    <script src="{{ asset('js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/dataTables.bootstrap5.min.js') }}"></script>

    <!-- DataTables Buttons Extension -->
    <script src="{{ asset('js/dataTables.buttons.min.js') }}"></script>

    <!-- JSZip (Required for Excel Export) -->
    <script src="{{ asset('js/jszip.min.js') }}"></script>

    <!-- HTML5 Export Buttons -->
    <script src="{{ asset('js/buttons.html5.min.js') }}"></script>

    <!-- DataTables Responsive -->
    <script src="{{ asset('js/dataTables.responsive.js') }}"></script>
    <script src="{{ asset('js/responsive.bootstrap5.js') }}"></script>

    <!-- for select2 dropdown and sweetalert -->
    <script src="{{ asset('js/select2.min.js') }}"></script>
    <script src="{{ asset('js/sweetalert2@11.js') }}"></script>


    <script src="{{ asset('js/toastify.js') }}"></script>
    <script src="{{ asset('js/main.js?v-2') }}"></script>
    <!-- <script src="{{ asset('js/summernote.min.js') }}"></script> -->
    {{-- summernote --}}
    <script src="{{ asset('js/popper.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/summernote-bs4.min.js') }}"></script>

    {{-- <script src="{{ asset('js/summernote.min.js')}}"></script> --}}

    {{-- End summernote --}}


    <script src="{{ asset('js/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('js/flatpickr.min.js') }}"></script>

    <!-- Script for the main search from header  -->
    <script>
        let url = '{{ url('/') }}';
        let placeholder_image = "/{{ Config::get('custom.no_data_image') }}";

        $(document).ready(function() {
            $("#headersearch").val('').trigger('input');
        });
        let activeTabId = 'learners-search-tab'; // default active tab
        const categoryTypeLabels = {
            0: @json(category_type_label(0)),
            1: @json(category_type_label(1)),
            2: @json(category_type_label(2))
        };

        // When the tab changes, update activeTabId
        $('button[data-bs-toggle="pill"]').on('shown.bs.tab', function(e) {
            activeTabId = $(e.target).attr('id');
            $("#headersearch").trigger('input');
        });

        // On search input
        $("#headersearch").on("input", function() {
            var searchVal = $(this).val().toLowerCase().trim();
            if (searchVal.length >= 2) {

                if (activeTabId === 'learners-search-tab') {
                    $('#loading_learner').show();
                    $.ajax({
                        url: '{{ route('learner.search') }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            search: searchVal,
                        },
                        success: function(learners) {
                            let html = ``;

                            if (learners.length > 0) {
                                const learnerShowRoute = "{{ route('learners.show', ':id') }}";

                                function getLearnerRoute(id) {
                                    return learnerShowRoute.replace(':id', id);
                                }

                                function getProfileImage(profile_path, name = 'User') {
                                    if (profile_path) {
                                        return "{{ asset('storage') }}/" + profile_path;
                                    }
                                    name = (name || 'User').trim() || 'User';
                                    const parts = name.split(/\s+/);
                                    let initials = (parts[0] || 'U').charAt(0).toUpperCase();
                                    if (parts[1]) {
                                        initials += parts[1].charAt(0).toUpperCase();
                                    }
                                    const palette = ['#4F46E5', '#0F766E', '#B45309', '#BE123C', '#1D4ED8', '#047857', '#7C3AED'];
                                    let hash = 0;
                                    for (let i = 0; i < name.length; i++) {
                                        hash = ((hash << 5) - hash) + name.charCodeAt(i);
                                        hash |= 0;
                                    }
                                    const color = palette[Math.abs(hash) % palette.length];
                                    const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64"><rect width="64" height="64" rx="32" fill="${color}"/><text x="32" y="38" text-anchor="middle" fill="#fff" font-family="Arial,sans-serif" font-size="24" font-weight="600">${initials}</text></svg>`;
                                    return 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(svg);
                                }
                                learners.forEach(learner => {
                                    html += `
                                    <li class="searchitemlist">
                                        <div class="ser-list-flex-block">
                                            <a href="${getLearnerRoute(learner.id)}">
                                                <div class="ser-list-img search-tab-icon"><img src="${getProfileImage(learner.profile_path, learner.name)}"/></div>
                                                <div class="ser-list-info-title">
                                                <h6><span>${learner.name} ${learner.learner_type == 0 ? '(External Contractors)' : learner.learner_type == 1 ? '(Salaried Employees)' : learner.learner_type == 2 ? '(Hourly Employee)' : learner.learner_type == 3 ? '(Internal Contractors)' : ''}</span></h6>
                                                </div>
                                            </a>
                                        </div>
                                    </li>`;
                                });
                            } else {
                                html +=
                                    `<li><div class="text-center w-100 p-2"><img src="{{ asset(Config::get('custom.no_data_image')) }}"/></div>No learner found.</li>`;
                            }

                            setTimeout(() => {
                                $('#loading_learner').hide();
                                $('#header_learner_list').html(html);
                            }, 200);
                        },
                        error: function(err) {
                            console.error('Error fetching learners:', err);
                        }
                    });
                }

                if (activeTabId === 'groups-search-tab') {
                    $('#loading_group').show();
                    $.ajax({
                        url: '{{ route('groups.search') }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            search: searchVal,
                        },
                        success: function(groups) {
                            let html = ``;

                            function getgrouproute() {
                                return "{{ route('groups.index') }}";
                            }
                            if (groups.length > 0) {
                                groups.forEach(group => {
                                    html += `
                                    <li class="searchitemlist">
                                        <div class="ser-list-flex-block">
                                            <a href="${getgrouproute()}">
                                                <div class="ser-list-img search-tab-icon"><i class="ti ti-users-group"></i></div>
                                                <div class="ser-list-info-title">
                                                <h6><span>${group.name}</span></h6>
                                                </div>
                                            </a>
                                        </div>
                                    </li>`;
                                });
                            } else {
                                html +=
                                    `<li><div class="text-center w-100 p-2"><img src="{{ asset(Config::get('custom.no_data_image')) }}"/></div>No groups found.</li>`;
                            }

                            setTimeout(() => {
                                $('#loading_group').hide();
                                $('#header_group_list').html(html);
                            }, 200);
                        },
                        error: function(err) {
                            console.error('Error fetching learners:', err);
                        }
                    });
                }

                if (activeTabId === 'courses-search-tab') {
                    $('#loading_course').show();
                    $.ajax({
                        url: '{{ route('courses.search') }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            search: searchVal,
                        },
                        success: function(courses) {
                            let html = ``;
                            const courseShowRoute = "{{ route('course.show', ':id') }}";

                            function getcourseShowRoute(id) {
                                return courseShowRoute.replace(':id', id);
                            }
                            if (courses.length > 0) {
                                courses.forEach(course => {
                                    html += `
                                    <li class="searchitemlist">
                                        <div class="ser-list-flex-block">
                                            <a href="${getcourseShowRoute(course.id)}">
                                                <div class="ser-list-img search-tab-icon"><i class="ti ti-book"></i></div>
                                                <div class="ser-list-info-title">
                                                <h6><span>${course.title}</span></h6>
                                                </div>
                                            </a>
                                        </div>
                                    </li>`;
                                });
                            } else {
                                html +=
                                    `<li><div class="text-center w-100 p-2"><img src="{{ asset(Config::get('custom.no_data_image')) }}"/></div>No course found.</li>`;
                            }

                            setTimeout(() => {
                                $('#loading_group').hide();
                                $('#header_course_list').html(html);
                            }, 200);
                        },
                        error: function(err) {
                            console.error('Error fetching learners:', err);
                        }
                    });
                }

                if (activeTabId === 'learningPaths-search-tab') {
                    $('#loading_learning_path').show();
                    // let html = ``;
                        // html += `<li><div class="text-center w-100 p-2">Coming Soon..</div></li>`;
                        // $('#loading_learning_path').hide();
                        // $('#header_learning_path_list').html(html);
                        //route for below:
                        // const courseShowRoute = "{{ route('course.show', ':id') }}";
                        //function getcourseShowRoute(id) {
                        //     return courseShowRoute.replace(':id', id);
                        // }
                    //${getcourseShowRoute(course.id)}
                    $.ajax({
                        url: '{{ route('learning-path.search') }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            search: searchVal,
                        },
                        success: function(learning_paths) {
                            let html = ``;
                            if (learning_paths.length > 0) {
                                learning_paths.forEach(learning_path => {
                                    html += `
                                    <li class="searchitemlist">
                                        <div class="ser-list-flex-block">
                                            <a href="#">
                                                <div class="ser-list-img search-tab-icon"><i class="ti ti-rosette-discount-check"></i></div>
                                                <div class="ser-list-info-title">
                                                <h6><span>${learning_path.title}</span></h6>
                                                </div>
                                            </a>
                                        </div>
                                    </li>`;
                                });
                            } else {
                                html +=
                                    `<li><div class="text-center w-100 p-2"><img src="{{ asset(Config::get('custom.no_data_image')) }}"/></div>No learning path found.</li>`;
                            }

                            setTimeout(() => {
                                $('#loading_group').hide();
                                $('#header_learning_path_list').html(html);
                            }, 200);
                        },
                        error: function(err) {
                            console.error('Error fetching learners:', err);
                        }
                    });
                }

                 if (activeTabId === 'categories-search-tab') {
                    $('#loading_categories').show();
                    $.ajax({
                        url: '{{ route('categories.search') }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            search: searchVal,
                        },
                        success: function(categories) {
                            let html = ``;
                            if (categories.length > 0) {
                                categories.forEach(category => {
                                    html += `
                                    <li class="searchitemlist">
                                        <div class="ser-list-flex-block">
                                            <a href="#">
                                                <div class="ser-list-img search-tab-icon"><i class="ti ti-route"></i></div>
                                                <div class="ser-list-info-title">
                                                <h6><span>${category.title} (${categoryTypeLabels[category.type] || 'Security'})</span></h6>
                                                </div>
                                            </a>
                                        </div>
                                    </li>`;
                                });
                            } else {
                                html +=
                                    `<li><div class="text-center w-100 p-2"><img src="{{ asset(Config::get('custom.no_data_image')) }}"/></div>No categories found.</li>`;
                            }

                            setTimeout(() => {
                                $('#loading_categories').hide();
                                $('#header_categories_list').html(html);
                            }, 200);
                        },
                        error: function(err) {
                            console.error('Error fetching learners:', err);
                        }
                    });
                }

            } else {
                let html =
                    `<li><div class="text-center w-100 p-2"><img src="{{ asset(Config::get('custom.no_data_image')) }}"/></div>Look For a Data</li>`;
                if (activeTabId === 'learners-search-tab') {
                    $('#header_learner_list').html(html);
                }

                if (activeTabId === 'groups-search-tab') {
                    $('#header_group_list').html(html);
                }

                if (activeTabId === 'courses-search-tab') {
                    $('#header_course_list').html(html);
                }

                if (activeTabId === 'learningPaths-search-tab') {
                    let html = `<li><div class="text-center w-100 p-2">Coming Soon...</li>`;
                    $('#header_learning_path_list').html(html);
                }
            }
        });
    </script>

    <script>
        const mobileBreakpoint = window.matchMedia("(max-width: 1199px )");

        $(document).ready(function() {
            $(".menu-toggle").click(function() {
                if (mobileBreakpoint.matches) {
                    $(".dash-nav").toggleClass("mobile-show");
                    $("body").toggleClass("mobile-show-body");
                    $("html").toggleClass("mobile-show-html");
                    $(".menu-ovelay").toggleClass("show-overlay");
                } else {
                    $(".dash").toggleClass("dash-compact");
                }
            });

            $('.select2').each(function() {
                let placeholderText = $(this).data('placeholder') ||
                    'Select an option'; // Get placeholder dynamically
                $(this).select2({
                    placeholder: placeholderText,
                    // allowClear: true // Allows clearing the selection
                });
            });
            // Reinitialize Select2 inside any modal when it is shown
            $(document).on('shown.bs.modal', function(e) {
                /*$ ('.select2').each(function() {
                    let placeholderText = $(this).data('placeholder') ||
                        'Select an option'; // Get placeholder dynamically
                    $(this).select2({
                        width: '100%',
                        dropdownParent: $(this).closest('.modal'),
                        placeholder: placeholderText,
                        // allowClear: true // Allows clearing the selection
                    });
                }); */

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
        });
    </script>
    <script>
        const primaryColor = getComputedStyle(document.documentElement).getPropertyValue('--primary-color').trim();
    </script>
    @include('layouts.partials.flash-messages')
    <!-- <script>
        $(document).ready(function() {
            $("#headersearch").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $(".boxlist-border-header ul li").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });
        });
    </script> -->

    <script>
        $(document).ready(function() {

            $("body").on("click", function(event) {
                // Check if the click is not inside the boxlist-border-header or the input field
                if (!$(event.target).closest(".boxlist-border-header, #headersearch").length) {
                    // Close the boxlist-border-header div if clicking outside
                    $(".boxlist-border-header").hide();
                } else {
                    // Open the boxlist-border-header div if clicking the input field or div content
                    // $(".boxlist-border-header").show();
                }
            });

            $("#headersearch").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                if (value.length >= 2) {
                    $(".boxlist-border-header").show();
                } else {
                    $(".boxlist-border-header").hide();
                }
                // Filter items inside the `boxlist-border-header` div
                $(".boxlist-border-header ul li").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });


        });

        // Convert snake_case or underscore_case to Camel Case
        function toCamelCase(str) {
            return str
                .replace(/_/g, " ") // Replace underscores with spaces
                .replace(/\b\w/g, char => char.toUpperCase()); // Capitalize first letter of each word
        }

        //Mark as Read
        $('.markasread').on('click', function(event) {
            event.preventDefault();
            var routeUrl = $(this).attr('href');

            $.ajax({
                url: routeUrl,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    $('.notification-list').html(
                        '<li><div class="text-center w-100 p-2"><img src="' + url +
                        placeholder_image +
                        '" /></div><div class="text-center w-100 p-2">No Notification Found.</div></li>'
                    );
                    $('.markasread').hide();
                    $('.noti-count').hide();
                    show_success(response.message);
                },
                error: function(xhr) {}
            })
        });

        //Mark as read specific 
        $('.markasreadspecific').on('click', function(event) {
            var id = $(this).attr('data-id');
            var notificationReadUrl = "{{ route('notification.read.specific', ':id') }}";
            $.ajax({
                url: notificationReadUrl.replace(':id', id),
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    $(event.target).closest('li').remove();
                    show_success(response.message);
                    let total_count = parseInt($('.noti-count').text(), 10) || 0;
                    let final_count = total_count - 1;

                    if (final_count > 0) {
                        $('.noti-count').text(final_count).show();
                    } else {
                        $('.noti-count').text(0).hide();
                        $('.markasread').hide();
                        $('.notification-list').html(
                            '<li><div class="text-center w-100 p-2"><img src="' + url +
                            placeholder_image +
                            '" /></div><div class="text-center w-100 p-2">No Notification Found.</div></li>'
                        );
                    }
                },
                error: function(xhr) {

                }
            });
        });
    </script>
    @include('layouts.media_script')

    @yield('script')

</body>

</html>
