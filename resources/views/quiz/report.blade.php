@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection
<div class="dashboard-middle-wrapper">

    <div class="learner-user-profile status-boxbg">

        <div class="profile_info">
            <div class="pro-box-flex">
                <div class="learner-pro-img"><img src="{{ getProfileImage($learner->profile_path, $learner->name) }}"
                        alt="{{ $learner->name }}"></div>

                <h6>{{ $learner->name }}</h6>
                <p>{{ $learner->email }}</p>
            </div>
        </div>
     

        <div class="progress-cls quiz-cls">
            <div class="cources-cls">
                <div class="box-widht-50 left-chart">
                    <div class="chart-container">
                        <canvas id="ResponseTime"></canvas>
                        <div class="chart-center-position">
                            <div class="chart-pers">
                                {{ $final_score ?? 0 }}%</div>
                            <div class="chart-cource">Score</div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="status-cls">
                <h6>Answer Breakdown</h6>
                <ul class="answer-cls">
                    <li>
                        <div class="box-cl"><i class="ti ti-circle-check"></i></div>
                        <span><strong>{{ $totalCorrect }}</strong> Correct</span>
                    </li>
                    <li>
                        <div class="box-cl"><i class="ti ti-circle-x"></i></div>
                        <span> <strong>{{ $totalIncorrect }}</strong> Incorrect</span>
                    </li>
                    <li>
                        <span> Passing score {{ $enrollment->passing_score }}%</strong></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="pagin-copy">
        <div class="list-pagin-select">
            @if ($versions->count() > 1)
                <div class="all-filter-group multifilter">
                    <label for="version_filter" class="form-label"><i class="ti ti-adjustments"></i>Version</label>
                    <select name="version_filter" id="version_filter" class="form-select select2"
                        onchange="applyfilters()">
                        <option value="all">All Version</option>
                        @foreach ($versions as $item)
                            <option value="{{ $item->id }}" {{ $version_id == $item->id ? 'selected' : '' }}>Version
                                {{ $item->version }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
        </div>
        {{-- <div class="copycont">
            <a href=""><i class="ti ti-file-export"></i></a>
        </div> --}}
    </div>

    <div class="learnreport-listing">

        @foreach ($attempts_all as $item)
            @php
                $srNo = 1;
                $isFinal = $attempts->where('attempt_count', $item)->where('is_final_attempt', 1)->first();
            @endphp
            <div class="quiz-attempt-box {{ $isFinal ? 'final-attempt-box' : '' }}">
                <div class="quiz-attempt-title">
                    <h3>Score : {{ $attempts->where('attempt_count', $item)->sortByDesc('id')->first()->quiz_score }}%</h3>
                    <h4>{{ 'Attempt : ' . $item }}</h4>
                </div>
                @foreach ($attempts->where('attempt_count', $item) as $attempt)
                    @foreach ($attempt->quiz_answers->groupBy('question_text') as $question => $quiz_answers)
                        <div class="lear-report-sec">
                            <h6>{{ $srNo++ }}. {{ $question }}</h6>

                            @foreach ($quiz_answers as $quiz_answer)
                                @php
                                    $userAnswers = json_decode($quiz_answer->user_answer, true);
                                    $userAnswerText = is_array($userAnswers)
                                        ? implode(', ', $userAnswers)
                                        : $userAnswers;
                                @endphp

                                <div
                                    class="rep-listing {{ $quiz_answer->is_correct ? 'lightgreenbg' : 'lightredbg' }}">
                                    <div class="rep-list-cont">{{ $userAnswerText }}</div>
                                    <div
                                        class="cor-incor {{ $quiz_answer->is_correct ? 'correct-cont' : 'incorrect-cont' }}">
                                        <i
                                            class="ti {{ $quiz_answer->is_correct ? 'ti-circle-check' : 'ti-circle-x' }}"></i>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                @endforeach
            </div>
        @endforeach

        @if ($attempts->isEmpty())
            <div class="text-center w-100 p-2"><img src="{{ asset(Config::get('custom.no_data_image')) }}" /></div>
            <div class="text-center w-100 p-2 message-text">No Quiz Attempts Found.</div>
        @endif
    </div>

</div>

@endsection
@section('script')
<script src="{{ asset('js/chart.js') }}"></script>
<script>
    const Response = document.getElementById('ResponseTime');
    const ResponseTime = new Chart(Response, {
        type: 'doughnut',
        options: {
            responsive: true,
            // maintainAspectRatio: false,
            cutout: '87%', // Keeps the ring thin
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            let labels = ['Correct Answers', 'Incorrect Answers'];
                            let value = tooltipItem.raw;
                            return `${labels[tooltipItem.dataIndex]}: ${value}`;
                        }
                    }
                },
                legend: {
                    display: false // Hides the default legend if needed
                }
            },
            animation: {
                animateScale: false,
                animateRotate: false,
            },
            hover: {
                mode: null
            },
        },
        data: {
            datasets: [{
                data: ['{{ $totalCorrect }}', '{{ $totalIncorrect }}'],
                backgroundColor: [
                    'rgb(3, 152, 85)', // Green for correct answers
                    'rgb(217, 45, 32)', // Red for incorrect answers
                ],
                borderWidth: 1,
                // hoverOffset: 20,
            }],
        }
    });

    function applyfilters() {
        const versionId = document.getElementById('version_filter').value;
        let url = `{{ route('quiz.index', [$course_id, $learner->id]) }}`;

        url += `/${versionId}`;

        window.location.href = url;
    }
</script>
@endsection
