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
    <link href="{{ asset('css/scorm/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/color-theme.css') }}" rel="stylesheet">
    <link href="{{ asset('css/new-common.css?v-2') }}" rel="stylesheet">
    <link href="{{ asset('css/learner_style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/toastify.css') }}" rel="stylesheet">
</head>

<body>

    <header class="header-bg-sec">
        <div class="header-flex">
            <div class="header-left-logo-title">
                <div class="header-logo">
                    <img src="{{ getCompanylogo(get_general_settings()->company_logo) }}" alt="">
                </div>
                <div class="title-dur-due">
                    <div class="quiz-title"> {{ $learning_path->title }}</div>
                    <div class="dur-due-box">
                        <div class="com-down-col">
                            @if ($learning_path->show_estimated_duration && $learning_path->estimated_duration)
                                @php
                                    $estimated_duration_hour =
                                        explode(':', $learning_path->estimated_duration)[0] ?? '';
                                    $estimated_duration_min = explode(':', $learning_path->estimated_duration)[1] ?? '';
                                @endphp
                                <img src="{{ asset('images/course-duration-w.svg') }}" alt="">
                                <span>{{ $estimated_duration_hour . 'hr ' . $estimated_duration_min . 'min' }}</span>
                                <div class="head-form-icon" data-title="Course duration"><img
                                        src="{{ asset('images/info-circle-w.svg') }}" alt=""></div>
                            @endif
                        </div>
                        <div class="com-down-col">
                            @if ($learning_path->due_type)
                                <img src="{{ asset('images/calendar-time-w.svg') }}" alt="">
                                @if ($learning_path->due_type == 'date')
                                    <span>{{ \Carbon\Carbon::parse($learning_path->due_date)->format('d/m/Y') }}</span>
                                    <div class="head-form-icon" data-title="Due date"><img
                                            src="{{ asset('images/info-circle-w.svg') }}" alt=""></div>
                                @elseif ($learning_path->due_type == 'day')
                                    <span>{{ $learning_path->due_in_days }} Days</span>
                                    <div class="head-form-icon" data-title="Due days"><img
                                            src="{{ asset('images/info-circle-w.svg') }}" alt=""></div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="header-right-user-det">
                {{-- <div class="qz-com-incom">
                    <div class="les-com-incom comp-less"><strong>5</strong> <span>Lesson Complete</span></div>
                    <div class="les-com-incom incomp-less"><strong><img src="{{ asset('images/scorm/close-icon.svg')}}"
                                alt=""></strong> <span>Quiz</span></div>
                    <div class="les-com-incom comp-less"><strong><img src="{{ asset('images/scorm/check-icon.svg')}}"
                                alt=""></strong> <span>Quiz</span></div>
                </div> --}}
                <div class="user-prog-flex">

                    <div class="d-flex justify-content-center align-items-center back_button">
                        @if (!(auth()->user()->hasRole('admin') || auth()->user()->hasRole('super_admin')))
                            <a href="{{ route('learner.dashboard') }}"><i
                                    class="ti ti-chevron-left"></i>Back</a>
                        @endif
                    </div>
                    {{-- <div class="d-flex justify-content-center align-items-center">
                        <div class="progress-circle">
                            <svg width="36" height="36">
                                <circle class="bg" cx="18" cy="18" r="15"></circle>
                                <circle class="progress" cx="18" cy="18" r="15"></circle>
                            </svg>
                            <div class="percentage" id="progress-text">0%</div>
                        </div>
                    </div> --}}
                    <!-- <div class="header-pro-photo"><a href="javascript:void(0)"><img
                                src="{{ asset('images/avatar.png') }}" alt=""></a></div> -->
                    <div class="header-profile">
                        <div class="header-pro-photo"><a href="javascript:void(0);"><img
                                    src="{{ getProfileImage(auth()->user()?->profile_path, auth()->user()?->name) }}"
                                    alt=""></a></div>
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
        </div>
    </header>

    <div class="quiz-section course_fullview_wrapper video gc-quiz-part">
        <div class="learn-header-main-container">
            <div class="learn-header-main">
                <div class="learning-text">
                    <div class="l-path">learning Path</div>
                    <h1>{{ $learning_path->title }}</h1>
                    <div class="box-progressbar text-end">
                        @if ($learning_path->complete_percentage > 0)
                            <p class="font_14 f_w_400">
                                {{ $learning_path->complete_percentage > 0 ? $learning_path->complete_percentage : '' }}%
                                Complete</p>
                        @endif
                        <div class="progress theme_progressBar">
                            <div class="progress-bar" role="progressbar"
                                style="width: {{ $learning_path->complete_percentage }}%" aria-valuenow="25"
                                aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                    </div>
                    <div class="lastactivecourse my-2">
                        {{-- <a href="#" class="text-link-unline">Course for Interaction</a> --}}
                    </div>
                    <a href="{{ route('course.learn',  $learning_path->next_course_id ?? $learning_path->courses[0]->id) }}" class="btn big-btn common-btn  common-dark-btn">Continue path</a>
                </div>
                <div class="learning-img">
                    <img src="{{ $learning_path->cover_image_path }}" class="img-fluid" alt="">
                </div>
            </div>
        </div>


        <div class="learn-fav-tabs-sec learning-course-detail gc-learn-fav-tabs-part">
            <div class="gc-learn-box-whitebg">
                <ul class="nav nav-pills" id="learn-fav-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <div class="nav-link l-course-name">Courses</div>
                    </li>
                    @if ($learning_path->earliest_due_on)
                        <li class="nav-item" role="presentation">
                            <div class="nav-link l-course-date"><i class="ti ti-calendar-event"></i>Next Due
                                {{ $learning_path->earliest_due_on?->format('d M Y') ?? 'No due date' }}
                            </div>
                        </li>
                    @endif
                </ul>
                <div class="tab-content" id="learn-fav-Content">
                    <!-- My Learning -->
                    <div class="tab-pane fade show active" id="learn-fav-tab-1" role="tabpanel"
                        aria-labelledby="mylearning-tab" tabindex="0">
                        <div class="fev-ler-box">
                            <div class="row">

                                @foreach ($learning_path->learning_path_courses as $course)
                                    <div class="col-xxl-4 col-xl-6 col-lg-6 col-md-6">
                                        <div class="ler-fav-box-border ler-fav-bigbox">
                                            <div class="ler-fav-box-img ler-fav-box-bigimg">
                                                <a target="_blank"
                                                    href="{{ route('course.learn', $course->course->id) }}">
                                                    <img class="ler-fav-main-img"
                                                        src="{{ $course->course->cover_image_path }}" alt="">
                                                    <!-- <div class="lea-fav-tag">Intermediate</div> -->
                                                </a>


                                            </div>
                                            @php $course_progress = $course->course->user_course_enrollment; @endphp
                                            <div class="ler-fav-det">
                                                <div class="ler-new-title">
                                                    <h6><a target="_blank"
                                                            href="{{ route('course.learn', $course->course->id) }}">{{ $course->course->title }}</a>
                                                    </h6>
                                                    @php
                                                        $is_fav = in_array($course->course->id, $favorites);
                                                    @endphp
                                                    <div class="fav-icon1"><a href="javascript:void(0);"
                                                            class="fav-icon addtofav"
                                                            data-id="{{ $course->id }}"><i
                                                                class="ti ti-heart clsfavorites"></i></a></div>
                                                </div>
                                                <a target="_blank"
                                                    href="{{ route('course.learn', $course->course->id) }}">
                                                    <div class="com-down-f">
                                                        @if ($course->show_estimated_duration || $course->due_type)
                                                            <!-- <div class="com-down-col">
                  @if ($course->show_estimated_duration && $course->estimated_duration)
@php
    $estimated_duration_hour = explode(':', $course->estimated_duration)[0] ?? '';
    $estimated_duration_min = explode(':', $course->estimated_duration)[1] ?? '';
@endphp
                   <img src="{{ asset('images/course-duration.svg') }}" alt="">
                   <span>{{ $estimated_duration_hour . 'hr ' . $estimated_duration_min . 'min' }}</span>
@endif
                 </div> -->
                                                            @if ($course->due_type)
                                                                <div class="com-down-col">
                                                                    <img src="{{ asset('images/due-date.svg') }}"
                                                                        alt="">
                                                                    @if ($course->due_type == 'date')
                                                                        <div>Due Date:
                                                                            <strong>{{ \Carbon\Carbon::parse($course->due_date)->format('d/m/Y') }}</strong>
                                                                        </div>
                                                                    @elseif ($course->due_type == 'day')
                                                                        <div>Due Days:
                                                                            <strong>{{ $course->due_in_days }}</strong>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            @endif
                                                        @endif
                                                        @if ($course_progress && $course_progress->quiz_score > 0)
                                                            <div class="com-down-col">
                                                                <img src="{{ asset('images/quiz-score.svg') }}"
                                                                    alt="">
                                                                <div>Quiz Score: {!! $course_progress->quiz_display !!}</div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </a>
                                            </div>
                                            <a target="_blank"
                                                href="{{ route('course.learn', $course->course->id) }}"
                                                class="box-progressbar">
                                                <div class="progerss-info">
                                                    @if ($course->course->completedCourse)
                                                        <div class="com-down-col">Completed on
                                                            <strong>{{ $course->course->completedCourse ? $course->course->completedCourse->created_at->format('d/m/Y') : '' }}</strong>
                                                        </div>
                                                    @endif
                                                    <p>
                                                        @if ($course_progress && $course_progress->progress && $course_progress->progress < 100)
                                                            {{ $course_progress->progress ?? '' }}% Complete
                                                        @endif
                                                    </p>
                                                </div>
                                                <div class="progress theme_progressBar ">
                                                    <div class="progress-bar" role="progressbar"
                                                        style="width: {{ $course_progress->progress ?? 0 }}%;"
                                                        aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>


                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/toastify.js') }}"></script>
    <script src="{{ asset('js/sweetalert2@11.js') }}"></script>

    <script>
        /* ------header-profile-dropdown-start----  */

        $(document).ready(function() {
            $(".header-pro-photo a").click(function() {
                $('.header-pro-log').slideToggle(300);
            });
            $('body').click(function(evt) {
                if ($(evt.target).closest('.header-pro-photo a, .header-pro-log').length)
                    return;
                $('.header-pro-log').slideUp(300);
            });
        });

        /* ------header-profile-dropdown-end----  */
    </script>
    <script>
        const primaryColor = getComputedStyle(document.documentElement).getPropertyValue('--primary-color').trim();
    </script>
    @include('layouts.partials.flash-messages')
</body>

</html>
