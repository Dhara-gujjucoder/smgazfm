
<div class="learner-user-profile course-char-box new-status-boxbg">
    @php
        // Get total courses for all progress records
        $totalCompleted = $progress->completed;
        $totalCourses = $progress->completed + $progress->in_progress + $progress->not_started;

        // Calculate the average completed percentage
        $completedAvgPercentage = $totalCourses > 0 ? round(($totalCompleted / $totalCourses) * 100, 2) : 0;
    @endphp
    <div class="progress-cls quiz-cls col-pl">
        <div class="cources-cls">
            <div class="box-widht-50 left-chart">
                <div class="chart-container">
                    <canvas id="LearningPathTime"></canvas>
                    <div class="chart-center-position">
                          @php
                            $allowedLearnerIds = App\Models\GroupUser::whereIn('group_id', Auth::user()->group_managers->pluck('id'))
                                ->pluck('user_id')
                                ->toArray();
                        @endphp
                        <div class="chart-pers">{{ $learning_path->learners->when(auth()->user()->hasRole('manager'), function ($q) use ($allowedLearnerIds) {
                            return $q->whereIn('user_id', $allowedLearnerIds);
                        })->count() }}</div>
                        <div class="chart-cource">Learners</div>
                    </div>
                </div>
                {!! $learning_path->trashed() ? 
                    "<span class='table-sm-btn round-border-btn text-center darkgraybg mb-2 mt-3'>Deleted</span>" : 
                   '' !!}
                {!! $learning_path->publish_status == 0 ? 
                "<span class='table-sm-btn round-border-btn text-center darkgraybg mb-2 mt-3'>Unpublish</span>" :
                '' !!}
            </div>
        </div>
        <div class="status-cls">
            <h6>Learning Path status</h6>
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
            @if($learning_path->status == 0)
            <div class='table-sm-btn round-border-btn redbg'>Inactive</div>
            @endif
        </div>
    </div>

    <div class="reporting-box col-pl">
        <div class="cour-rep-flex">
            <h2>{{ convertSecondsToHour($progress->total_scorm_time) }}</h2>
            <div class="ch-report"><span class="redbg"><i class="ti ti-clock-hour-4"></i> Hours spent
                    learning</span></div>
        </div>
    </div>
</div>