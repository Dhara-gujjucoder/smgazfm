<!-- For Certificate status -->
<!-- profile-red-box     -- expired(4)
    profile-green-box    -- valid(1)
    profile-orange-box   -- Expire in this month(2)
    profile-yellow-box   -- Expire in next month(3)
    profile-default-box
-->
{{-- <div class="learner-user-profile status-boxbg cls-learner-profile-box learner-report-box profile-default-box "> --}}

<!-- status-boxbg -->
<div class="learner-user-profile new-status-boxbg cls-learner-profile-box learner-report-box
            {{-- @if ($certificate_status == 1) profile-green-box
            @elseif ($certificate_status == 2)
                profile-orange-box
            @elseif ($certificate_status == 3)
                profile-yellow-box
            @elseif ($certificate_status == 4)
                profile-red-box
            @elseif ($certificate_status == 5)
                profile-green-box
            @else
                profile-default-box @endif  --}}
            {{-- {{ learner_profile_box_color($certificate_status, $learner->hasRole('learner')) }} --}}
            profile-default-box
                ">

    <div class="profile_info">
        <div class="pro-box-flex">
            <div class="learner-pro-img"><img src="{{ getProfileImage($learner->profile_path, $learner->name) }}"
                    alt="{{ $learner->name }}"></div>

            <h6>{{ $learner->name }}</h6>
            {{-- <p>{{ $learner->email }}</p> --}}

            <span class="profile-info-details">
                @if ($learner->learner_type == '2')
                    <i class="ti ti-id"></i>
                    {{ $learner->payroll_id }}
                @else
                    <i class="ti ti-mail"></i>
                    {{ $learner->email }}
                @endif
            </span>

            @if ($learner?->parent_location)
                <div class="mt-2">
                    Location:
                    <span> {{ $learner?->parent_location?->title ?? '' }}  -&gt; <span>
                            {{ $learner?->department?->title ?? '' }}</span>
                    </span>
                </div>

                <div class="mt-2">
                    Job Title:
                    <span> {{ $learner?->job_title ?? '' }}</span>
                </div>
            @endif

            @if ($learner->trashed())
                <div class='cls-profile-status cls-profile-delete'>Deleted</div>
            @endif
            @if ($learner->status == 0)
                <div class="cls-inactive-details">
                    <div class='cls-profile-status'>Inactive</div>
                    <div class="cls-inactive-date">
                        {{ optional($learner->learner_deactive_history()->orderBy('inactive_date', 'desc')->first())->inactive_date
                            ? \Carbon\Carbon::parse(
                                optional($learner->learner_deactive_history()->orderBy('inactive_date', 'desc')->first())->inactive_date,
                            )->format('d M Y')
                            : '' }}
                    </div>
                </div>
            @endif
        </div>
    </div>
    @php
        // Calculate total courses
        $total = $progress->completed + $progress->in_progress + $progress->not_started;

        // Calculate percentage of completed courses
        $progress->completed_percentage = $total > 0 ? round(($progress->completed / $total) * 100, 2) : 0;
    @endphp
    <div class="progress-cls quiz-cls">
        <div class="cources-cls">
            <div class="box-widht-50 left-chart">
                <div class="chart-container">
                    <canvas id="ResponseTime"></canvas>
                    <div class="chart-center-position">
                        <div class="chart-pers"> {{ $learner->courses()->count() }} </div>
                        <div class="chart-cource">Courses</div>
                    </div>
                </div>
            </div>

        </div>
        <div class="status-cls">
            <h6>Course status</h6>
            <ul class="answer-cls">

                <li>
                    <div class="cou-pro-color greencolorbg"></div>
                    <span><strong> {{ $progress->completed }}</strong> Completed</span>
                </li>
                <li>
                    <div class="cou-pro-color yellowcolorbg"></div>
                    <span> <strong> {{ $progress->in_progress }}</strong> Inprogress</span>
                </li>
                <li>
                    <div class="cou-pro-color dgraybg"></div>
                    <span> <strong>{{ $progress->not_started }}</strong> Notstarted</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="reporting-box col-pl">
        <div class="cour-rep-flex">
            <h2>{{ convertSecondsToHour($progress->total_scorm_time) }}</h2>
            <div class="ch-report"><span class="redbg"><i class="ti ti-clock-hour-4"></i> Hours spent
                    learning</span></div>
        </div>
    </div>
    <div class="badge-grp ms-auto d-flex flex-column gap-2">
        @if ($learner->learner_type !== null)
            <span class="badge {{ strtolower($learner->learner_type_text) }}">{{ $learner->learner_type_text }}</span>
        @endif
    </div>
</div>

<div class="cls-learner-report">
    <ul>
        <li
            class="{{ request()->routeIs('learners.show') || request()->routeIs('learner.activity') ? 'cls-active' : '' }}">
            <a href="{{ route('learners.show', $learner->id) }}"><i class="ti ti-file-search"></i>Analysis</a>
        </li>
            {{-- <li class="{{ request()->routeIs('learner.training_report') ? 'cls-active' : '' }}">
                <a href="{{ route('learner.training_report', $learner->id) }}"><i class="ti ti-file-analytics"></i>
                    Training Report</a>
            </li> --}}
            <li
                class="{{ request()->routeIs('learner.certificates') || request()->routeIs('learner.learning_certificate') || request()->routeIs('learner.archived_certificates') ? 'cls-active' : '' }}">
                <a href="{{ route('learner.certificates', $learner->id) }}"><i class="ti ti-certificate"></i>
                    Certificates</a>
            </li>
            {{-- @if ($learner->learner_type != 2 || $learner->resource_document_learner()->exists())
            <li class="{{ request()->routeIs('learner.documents') ? 'cls-active' : '' }}">
                <a href="{{ route('learner.documents', $learner->id) }}"><i class="ti ti-bookmarks"></i> Documents</a>
            </li>
            @endif --}}
        <!-- @if ($learner->hasRole('learner')) -->

        <!-- @endif -->
    </ul>
</div>
