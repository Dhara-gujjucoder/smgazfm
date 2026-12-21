@if (empty($favorites) && empty($favorite_learning_paths))
    <div class="col-12">
        <div class="messageler groupmessageler">
            <div class="no-img-mess"><img src="{{ asset(Config::get('custom.no_data_image')) }}" alt=""></div>
            <div class="message-text">Please choose your favorites to see them here.</div>
            <!-- <div class="cur-tabbtn"><a href="javascript:void(0);" class="table-sm-btn big-btn bluebg"
                data-bs-toggle="modal" data-bs-target="#EnrollGModal">Enroll Groups</a></div> -->
        </div>
    </div>
@else
    @if ($type == 'course' && !$favorites->isEmpty())
        @foreach ($favorites as $course)
            <div class="col-xxl-4 col-xl-6 col-lg-6 col-md-6">
                <div class="ler-fav-box-border ler-fav-bigbox">
                    <div class="ler-fav-box-img ler-fav-box-bigimg">
                        <a target="_blank" href="{{ route('course.learn', $course->id) }}">
                            <img class="ler-fav-main-img" src="{{ $course->cover_image_path }}" alt="">
                        </a>
                        @if ($course->completedCourse && $course->learner_certificate)
                            @php
                                $encryptedId = encrypt($course->learner_certificate->id);
                            @endphp
                            <a class="lea-fav-tag new-lea-tag new-lea-tag-download" 
                            href="{{ route('certi.download', ['id' => $encryptedId]) }}" 
                            download>
                                Certificate<i class="ti ti-download"></i>
                            </a>
                        @endif
                    </div>

                    <div class="ler-fav-det">
                        <div class="ler-new-title">
                            <h6><a target="_blank"
                                    href="{{ route('course.learn', $course->id) }}">{{ $course->title }}</a>
                            </h6>
                            <div class="fav-icon1"><a href="javascript:void(0);" class="fav-icon removefromfav"
                                    data-id="{{ $course->id }}"><i class="ti ti-heart clsfavorites"></i></a></div>
                        </div>

                        <a target="_blank" href="{{ route('course.learn', $course->id) }}">
                            <div class="com-down-f">
                                @if ($course->due_type)
                                    <div class="com-down-col">
                                        @if ($course->due_type)
                                            <img src="{{ asset('images/due-date.svg') }}" alt="">
                                            @if ($course->due_type == 'date')
                                                <div>Due Date:
                                                    <strong>{{ \Carbon\Carbon::parse($course->due_date)->format('d/m/Y') }}</strong>
                                                </div>
                                            @elseif ($course->due_type == 'day')
                                                <div>Due Days: <strong>{{ $course->due_in_days }}</strong></div>
                                            @endif
                                        @endif
                                    </div>
                                @endif
                                @if ($course->user_course_enrollment?->quiz_score > 0)
                                    <div class="com-down-col">
                                        <img src="{{ asset('images/quiz-score.svg') }}" alt="">
                                        <div>Quiz Score: {!! $course->user_course_enrollment?->quiz_display !!}</div>
                                    </div>
                                @endif
                            </div>
                        </a>
                    </div>

                    <a target="_blank" href="{{ route('course.learn', $course->id) }}" class="box-progressbar">
                        <div class="progerss-info">
                            @if ($course->completedCourse)
                                <div class="com-down-col">
                                    Completed on
                                    <strong>{{ $course->completedCourse ? $course->completedCourse->created_at->format('d/m/Y') : '' }}</strong>
                                </div>
                            @endif
                            <p>
                                @if ($course->user_course_enrollment?->progress && $course->user_course_enrollment?->progress < 100)
                                    {{ $course->user_course_enrollment?->progress }}% Complete
                                @endif
                            </p>

                            @if ($course->show_estimated_duration)
                                <div class="learn-down-sec">
                                    <div class="com-down-f">
                                        @if ($course->show_estimated_duration && $course->estimated_duration)
                                            <div class="com-down-col">
                                                @php
                                                    $estimated_duration_hour =
                                                        explode(':', $course->estimated_duration)[0] ?? '';
                                                    $estimated_duration_min =
                                                        explode(':', $course->estimated_duration)[1] ?? '';
                                                @endphp
                                                <img src="{{ asset('images/course-duration.svg') }}" alt="">
                                                <span>{{ $estimated_duration_hour . 'hr ' . $estimated_duration_min . 'min' }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="progress theme_progressBar">
                            <div class="progress-bar" role="progressbar"
                                style="width: {{ $course->user_course_enrollment->progress }}%" aria-valuenow="25"
                                aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        @endforeach
    @elseif($type == 'learning_path' && !$favorite_learning_paths->isEmpty())
        @foreach ($favorite_learning_paths as $path)
            <div class="col-xxl-4 col-xl-6 col-lg-6 col-md-6">
                <div class="ler-fav-box-border ler-fav-bigbox">
                    <div class="ler-fav-box-img ler-fav-box-bigimg">
                        <a target="_blank" href="{{ route('learning-path.learn', $path->id) }}">
                            <img class="ler-fav-main-img" src="{{ $path->cover_image_path }}" alt="">
                            <div class="lea-fav-tag new-lea-tag"><i class="ti ti-route-square"></i>Learning path</div>
                        </a>
                        @if ($path->completedLearningPath && $path->learner_certificate)
                            @php
                                $encryptedId = encrypt($path->learner_certificate->id);
                            @endphp
                            <a class="lea-fav-tag new-lea-tag new-lea-tag-download" 
                            href="{{ route('certi.download', ['id' => $encryptedId]) }}" 
                            download>
                                Certificate<i class="ti ti-download"></i>
                            </a>
                        @endif
                    </div>
                    <div class="ler-fav-det">
                        <div class="ler-new-title">
                            <h6><a target="_blank"
                                    href="{{ route('learning-path.learn', $path->id) }}">{{ $path->title }}</a>
                            </h6>
                            <div class="fav-icon1"><a href="javascript:void(0);" class="fav-icon removefromfav"
                                    data-id="{{ $path->id }}" data-type="learning_path"><i
                                        class="ti ti-heart clsfavorites"></i></a>
                            </div>
                        </div>
                    </div>

                    <a target="_blank" href="{{ route('course.learn', $path->id) }}" class="box-progressbar">
                        <div class="progerss-info">
                            @if ($path->completedLearningPath)
                                <div class="com-down-col">Completed on
                                    <strong>{{ $path->completedLearningPath ? $path->completedLearningPath?->created_at->format('d/m/Y') : '' }}</strong>
                                </div>
                            @endif
                            <p>
                                @if ($path->complete_percentage && $path->complete_percentage < 100)
                                    {{ $path->complete_percentage }}% Complete
                                @endif
                            </p>
                            @if ($path->show_estimated_duration || $path->due_type)
                                <div class="learn-down-sec">
                                    <div class="com-down-f">
                                        @if ($path->show_estimated_duration && $path->estimated_duration)
                                            <div class="com-down-col d-flex align-items-center gap-1">
                                                @php
                                                    $estimated_duration_hour =
                                                        explode(':', $path->estimated_duration)[0] ?? '';
                                                    $estimated_duration_min =
                                                        explode(':', $path->estimated_duration)[1] ?? '';
                                                @endphp
                                                <img src="{{ asset('images/course-duration.svg') }}" alt="">
                                                <span>{{ $estimated_duration_hour . 'hr ' . $estimated_duration_min . 'min' }}</span>
                                            </div>
                                        @endif
                                        @if ($path->due_type)
                                            <div class="com-down-col d-flex align-items-center gap-1">
                                                <img src="{{ asset('images/calendar-time-w.svg') }}" alt="">
                                                @if ($path->due_type == 'date')
                                                    <span>{{ \Carbon\Carbon::parse($path->due_date)->format('d/m/Y') }}</span>
                                                    <div class="form-info"><i class="ti ti-info-circle"
                                                            data-original-title="Due date"></i>
                                                    </div>
                                                @elseif ($path->due_type == 'day')
                                                    <span>{{ $path->due_in_days }} Days</span>
                                                    <div class="form-info"><i class="ti ti-info-circle"
                                                            data-original-title="Due Days"></i>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="progress theme_progressBar">
                            <div class="progress-bar" role="progressbar"
                                style="width: {{ $path->complete_percentage }}%" aria-valuenow="25"
                                aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        @endforeach
    @else
        <div class="col-12">
            <div class="messageler groupmessageler">
                <div class="no-img-mess"><img src="{{ asset(Config::get('custom.no_data_image')) }}" alt="">
                </div>
                <div class="message-text">Please choose your favorites to see them here.</div>
                <!-- <div class="cur-tabbtn"><a href="javascript:void(0);" class="table-sm-btn big-btn bluebg"
                    data-bs-toggle="modal" data-bs-target="#EnrollGModal">Enroll Groups</a></div> -->
            </div>
        </div>
    @endif
@endif
