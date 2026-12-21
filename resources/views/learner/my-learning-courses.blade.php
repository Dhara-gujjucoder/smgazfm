@if ((!$with_learning_path && $my_courses->isEmpty()) || ($with_learning_path && $my_courses->isEmpty()))
    <!-- && $my_learning_path->isEmpty() -->
    <div class="col-12">
        <div class="messageler groupmessageler">
            <div class="no-img-mess"><img src="{{ asset(Config::get('custom.no_data_image')) }}" alt=""></div>
            <div class="message-text">Course is not assigned to you. Please contact admin.</div>
        </div>
    </div>
@endif
@foreach ($my_courses as $course)
    @if ($course->type == 'course')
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
                            href="{{ route('certi.download', ['id' => $encryptedId]) }}" download>
                            Certificate<i class="ti ti-download"></i>
                        </a>
                    @endif
                </div>
                <div class="ler-fav-det">
                    <div class="ler-new-title">
                        <h6><a target="_blank" href="{{ route('course.learn', $course->id) }}">{{ $course->title }}</a>
                        </h6>
                        @php
                            $is_fav = in_array($course->id, $favorites);
                        @endphp
                        <div class="fav-icon1"><a href="javascript:void(0);" class="fav-icon addtofav"
                                data-id="{{ $course->id }}" data-type="course"><i
                                    class="ti ti-heart {{ $is_fav ? 'clsfavorites' : '' }}"></i></a></div>
                    </div>

                    @if ($course->user_course_enrollment)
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
                                @if ($course->pivot->quiz_score > 0)
                                    <div class="com-down-col">
                                        <img src="{{ asset('images/quiz-score.svg') }}" alt="">
                                        <div>Quiz Score:
                                            {!! $course->user_course_enrollment->quiz_display !!}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </a>
                    @else
                        <div class="enroll-info-here">
                            <div class="message-text">You have the ability to enroll in this course on your own. No
                                additional
                                approval is required.</div>
                            <a href="javascript:void(0)"
                                onclick="enrollSelf('{{ route('course.enrollself', ['course' => $course->id, 'self_enroll' => 1]) }}')"
                                class="lea-fav-tag new-lea-tag new-lea-tag-download"> Self Enroll<i
                                    class="ti ti-user"></i></a>
                        </div>
                    @endif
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
                            @if ($course->pivot?->progress && $course->pivot->progress < 100)
                                {{ $course->pivot->progress }}% Complete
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
                        <div class="progress-bar" role="progressbar" style="width: {{ $course->pivot?->progress }}%"
                            aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                </a>
            </div>
        </div>
    @else
        <div class="col-xxl-4 col-xl-6 col-lg-6 col-md-6">
            <div class="ler-fav-box-border ler-fav-bigbox">
                <div class="ler-fav-box-img ler-fav-box-bigimg">
                    <a target="_blank" href="{{ route('learning-path.learn', $course->id) }}">
                        <img class="ler-fav-main-img" src="{{ $course->cover_image_path }}" alt="">
                        <div class="lea-fav-tag new-lea-tag"><i class="ti ti-route-square"></i>Learning path</div>
                    </a>
                    @if ($course->completedLearningPath && $course->learner_certificate)
                        @php
                            $encryptedId = encrypt($course->learner_certificate->id);
                        @endphp
                        <a class="lea-fav-tag new-lea-tag new-lea-tag-download"
                            href="{{ route('certi.download', ['id' => $encryptedId]) }}" download>
                            Certificate<i class="ti ti-download"></i>
                        </a>
                    @endif
                </div>
                <div class="ler-fav-det">
                    <div class="ler-new-title">
                        <h6><a
                                target="_blank"href="{{ route('learning-path.learn', $course->id) }}">{{ $course->title }}</a>
                        </h6>
                        @php
                            $is_fav = in_array($course->id, $learning_path_favorites);
                        @endphp
                        <div class="fav-icon1"><a href="javascript:void(0);" class="fav-icon addtofav"
                                data-id="{{ $course->id }}" data-type="learning_path"><i
                                    class="ti ti-heart {{ $is_fav ? 'clsfavorites' : '' }}"></i></a></div>
                    </div>
                </div>

                <a target="_blank" href="{{ route('learning-path.learn', $course->id) }}" class="box-progressbar">
                    <div class="progerss-info">
                        @if ($course->completedLearningPath)
                            <div class="com-down-col">Completed on
                                <strong>{{ $course->completedLearningPath ? $course->completedLearningPath->created_at->format('d/m/Y') : '' }}</strong>
                            </div>
                        @endif

                        <p>
                            @if ($course->complete_percentage && $course->complete_percentage < 100)
                                {{ $course->complete_percentage }}% Complete
                            @endif
                        </p>

                        @if ($course->show_estimated_duration || $course->due_type)
                            <div class="learn-down-sec">
                                <div class="com-down-f">
                                    @if ($course->show_estimated_duration && $course->estimated_duration)
                                        <div class="com-down-col d-flex align-items-center gap-1">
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
                                    @if ($course->due_type)
                                        <div class="com-down-col d-flex align-items-center gap-1">
                                            <img src="{{ asset('images/calendar-time-w.svg') }}" alt="">
                                            @if ($course->due_type == 'date')
                                                <span>{{ \Carbon\Carbon::parse($course->due_date)->format('d/m/Y') }}
                                                </span>
                                                <div class="form-info"><i class="ti ti-info-circle"
                                                        data-original-title="Due date"></i>
                                                </div>
                                            @elseif ($course->due_type == 'day')
                                                <span>{{ $course->due_in_days }} Days</span>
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
                            style="width: {{ $course->complete_percentage }}%" aria-valuenow="25" aria-valuemin="0"
                            aria-valuemax="100">
                        </div>
                    </div>
                </a>
            </div>
        </div>
    @endif
@endforeach
