<div class="learner-user-profile course-char-box new-status-boxbg">
    @php
        // Get total courses for all progress records
        $totalCompleted = $progress->completed;
        $totalCourses = $progress->completed + $progress->in_progress + $progress->not_started;

    @endphp
    <div class="progress-cls quiz-cls col-pl">
        <div class="cources-cls">
            <div class="box-widht-50 left-chart">
                <div class="chart-container">
                    <canvas id="CourseTime"></canvas>
                    <div class="chart-center-position">
                      
                        <div class="chart-pers">
                            {{ $course->allLearners()->when(auth()->user()->hasRole('manager'), function ($q) use ($allowedLearnerIds) {
                                    $q->whereIn('user_id', $allowedLearnerIds);
                                })->count() }}
                        </div>
                        <div class="chart-cource">Learners</div>
                    </div>
                </div>
            </div>
            {!! $course->trashed()
                ? "<span class='table-sm-btn round-border-btn text-center darkgraybg mb-2 mt-3'>Deleted</span>"
                : '' !!}
            {!! $course->publish == 0
                ? "<span class='table-sm-btn round-border-btn text-center darkgraybg mb-2 mt-3'>Unpublish</span>"
                : '' !!}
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
    <div class="reporting-box col-pl">
        <div class="cour-rep-flex">
            <h2>{{ $progress->completed_avg_percentage }}%</h2>
            <div class="ch-report"><span class="greenbg"><i class="ti ti-report-analytics"></i> Avg Quiz
                    Score
                    (Report)</span></div>
        </div>
    </div>


</div>
