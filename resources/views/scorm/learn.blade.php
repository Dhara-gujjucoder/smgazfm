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
    <link href="{{ asset('css/color-theme.css') }}" rel="stylesheet">
    <link href="{{ asset('css/scorm/style.css') }}" rel="stylesheet">

</head>

<body>

    <header class="header-bg-sec">
        <div class="header-flex">
            <div class="header-left-logo-title">
                <div class="header-logo">
                    <img src="{{ getCompanylogo(get_general_settings()->company_logo) }}" alt="">
                </div>
                <div class="title-dur-due">
                    <div class="quiz-title">{{ $course->title }}</div>
                    <div class="dur-due-box">
                        <div class="com-down-col">
                            @if ($course->show_estimated_duration && $course->estimated_duration)
                                @php
                                    $estimated_duration_hour = explode(':', $course->estimated_duration)[0] ?? '';
                                    $estimated_duration_min = explode(':', $course->estimated_duration)[1] ?? '';
                                @endphp
                                <img src="{{ asset('images/stopwatch-w.svg') }}" alt="">
                                <span>{{ $estimated_duration_hour . 'hr ' . $estimated_duration_min . 'min' }}</span>
                                <div class="head-form-icon" data-title="Course duration"><img
                                        src="{{ asset('images/info-circle-w.svg') }}" alt=""></div>
                            @endif
                        </div>
                        <div class="com-down-col">
                            @if ($course->due_type)
                                <img src="{{ asset('images/calendar-time-w.svg') }}" alt="">
                                @if ($course->due_type == 'date')
                                    <span>{{ \Carbon\Carbon::parse($course->due_date)->format('d/m/Y') }}</span>
                                    <div class="head-form-icon" data-title="Due date"><img
                                            src="{{ asset('images/info-circle-w.svg') }}" alt=""></div>
                                @elseif ($course->due_type == 'day')
                                    <span>{{ $course->due_in_days }} Days</span>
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
                    <div class="d-flex justify-content-center align-items-center back_button"
                        style="color: var(--white-font);">
                        @php
                            $route = $course->user_course_enrollment?->learning_path_id
                                ? route('learning-path.learn', $course->user_course_enrollment->learning_path_id)
                                : route('learner.dashboard');
                        @endphp
                        @if (!(auth()->user()->hasRole('admin') || auth()->user()->hasRole('super_admin')))
                            <a href="{{ $route }}" class="text-white"><i class="ti ti-chevron-left"></i>
                                Back</a>
                        @endif
                    </div>
                    {{-- <div class="progress-circle">
                            <svg width="36" height="36">
                                <circle class="bg" cx="18" cy="18" r="15"></circle>
                                <circle class="progress" cx="18" cy="18" r="15"></circle>
                            </svg>
                            <div class="percentage" id="progress-text">0%</div>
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

    <div class="quiz-section course_fullview_wrapper video">
        <iframe class=" video_iframe" id="video-id" src=""
            sandbox="allow-scripts allow-same-origin allow-popups allow-downloads allow-forms allow-modals" allowfullscreen></iframe>
    </div>



    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script type="text/javascript" src="{{ asset('js/lzwCompress.js') }}"></script>

    <script>
        // var v =
        //     '{"v":2,"d":[123,34,112,114,111,103,114,101,115,115,34,58,256,108,263,115,111,110,265,267,34,48,266,256,99,266,49,44,257,281,48,48,283,105,278,276,290,280,58,282,34,289,275,277,275,293,49,125,303,283,49,292,281,288,290,299,279,281,303,125,283,50,307,294,309,298,318,302,305,322,315,34,317,300,313,283,51,325,283,52,325,304,34,332,329,319,296,310,336,326,335,340,323,34,53,322,320,256,311,34,301,314,283,54,351,342,321,347,326,306,363,316,333,338,368,346,312,294,326,350,363,337,55,360,297,353,344,283,56,368,57,379,343,376,364,354,301,352,291,389,305,365,372,348,49,328,398,393,391,313,337,49,339,402,361,381,366,34,397,355,330,327,368,408,415,373,334,382,413,371,420,295,380,394,398,357,413,375,430,305,359,347,403,423,49,378,437,410,429,426,431,49,384,442,428,404,373,406,386,449,388,430,337,50,451,427,456,445,458,414,356,316,401,426,438,395,327,419,466,327,425,392,443,460,431,50,433,469,478,423,50,436,409,450,368,465,416,468,474,473,416,476,416,482,474,487,445,283,441,434,34,448,505,454,505,49,479,396,485,504,502,327,507,483,489,471,50,509,519,462,356,337,51,460,470,510,368,493,416,495,421,34,497,452,326,51,491,341,520,457,540,533,536,51,535,461,362,545,331,538,551,411,531,412,547,348,550,431,51,499,534,501,477,544,463,540,515,568,525,405,540,518,494,523,573,552,570,334,529,484,471,52,542,348,52,560,530,582,537,550,592,526,345,555,596,416,588,326,560,431,52,565,543,574,536,602,367,586,567,308,585,558,505,604,337,52,572,615,569,474,611,417,586,577,623,609,399,532,423,52,579,630,581,625,633,471,53,512,349,588,600,539,283,53,591,616,593,53,595,651,597,648,599,655,575,648,607,556,444,656,349,614,608,638,660,349,622,668,557,516,626,619,374,629,673,664,670,53,636,536,54,584,624,670,54,645,659,647,34,54,604,358,654,688,693,54,658,699,302,337,54,662,326,54,667,663,479,705,672,711,423,54,679,715,471,54,684,348,55,687,631,431,55,691,703,727,650,730,377,562,503,702,726,377,662,646,704,326,55,710,741,727,714,743,718,746,377,722,751,326,56,725,669,693,56,626,56,732,738,755,698,764,383,737,758,742,383,707,406,290,97,281,295,477,112,274,756,283,112,285,287,34,114,266,50,283,274,701,283,113,100,266,116,114,117,101,794,108,266,91,93,283,114,788,58,798,800,783,113,266,102,97,108,115,801,692,295,107,615,274,48,364,360,823,58,786,274,51,603,828,266,831,266,833,331,835,830,791,789,345,841,837,58,50,374,841,295,832,708,851,843,830,743,855,34,853,383,859,274,849,283,753,34,829,852,836,390,863,838,314,326,784,294,286,303],"cpv":"98MLMAoE"}';


        // var progressData = JSON.parse(v);
        // // let decodedData = decompressLZString(suspendData.cpv);
        // console.log(progressData.d);
        // var decompressed = lzwCompress.unpack(progressData.d);
        // console.log(decompressed);
        // var parsed = JSON.parse(decompressed);
        // console.log(parsed);
    </script>
    <script>
        let savedSuspendData = `{!! $suspend_data !!}`; // JSON-safe
        var API_1484_11 = {}; // SCORM API
        let scormData = {}; // Store SCORM data
        let completionTriggered = false;
        let waitForFinalSuspend = false;
        let attemptCount = {{ $quizAttemptCount ?? 0 }};

        let requiredKeys = [ // List of required SCORM values

            'cmi.interactions.0.id',
            'cmi.interactions.0.type',
            'cmi.interactions.0.learner_response',
            'cmi.interactions.0.result',
            'cmi.interactions.0.correct_responses.0.pattern',
            'cmi.interactions.0.description'
        ];

        (function($) {
            $(document).ready(function() {
                setupScormApi();
                let video_element = $('#video-id');
                video_element.attr('src', '{{ $course_url }}');

                // setTimeout(() => {
                //     var location = API_1484_11.GetValue('cmi.location');
                //     displayLog("location::::"+location);

                // }, 2000);
            });

            function setupScormApi() {
                API_1484_11.Initialize = Initialize;
                API_1484_11.Commit = Commit;
                API_1484_11.Terminate = Terminate;
                API_1484_11.GetValue = GetValue;
                API_1484_11.SetValue = SetValue;
                API_1484_11.GetErrorString = GetErrorString;
                API_1484_11.GetDiagnostic = GetDiagnostic;
                API_1484_11.GetLastError = GetLastError;
            }

            function displayLog(textToDisplay) {
                console.log(textToDisplay);
            }

            function Initialize(parameter) {
                displayLog('Initialize ' + parameter);
                return "true"; // SCORM expects a string "true"
            }

            function Commit(parameter) {
                displayLog('Commit: ' + parameter);
                return "true";
            }

            function Terminate(parameter) {
                displayLog('Terminate ' + parameter);
                return "true";
            }

            function GetValue(name) {
                displayLog('GetValue ' + name);
                if (name === "cmi.suspend_data" && savedSuspendData) {
                    return savedSuspendData;
                }
                return ""; // Return empty string if no value found
            }


            function SetValue(name, value) {



                if (requiredKeys.includes(name)) {
                    scormData[name] = value;
                } else {
                    if (name === "cmi.suspend_data") {
                        savedSuspendData = value;
                        let progressPercentage = null;
                        let score = null;
                        let possibleScore = null;
                        let isQuiz = 0;

                        try {
                            let progressData = JSON.parse(value);
                            // Storyline stores progress in an LZW number array.
                            // Other packages (v4) put a compressed string in `d`.
                            // That string is not JSON; parsing it aborts Initialize.
                            if (progressData && Array.isArray(progressData.d)) {
                                let decompressed = lzwCompress.unpack(progressData.d);
                                let parsed = JSON.parse(decompressed);
                                progressPercentage = parsed.progress?.p ?? null;
                                Object.values(parsed.progress?.lessons ?? {}).forEach(lesson => {
                                    if (lesson.qd) {
                                        isQuiz = 1;
                                        score = lesson.s; // actual score
                                        possibleScore = lesson.ps; // possible/passing score
                                        attemptCount = lesson.r ?? 0;
                                        console.log(`Quiz Score: ${score} / ${possibleScore}`);
                                    }
                                });

                                if (isQuiz === 0) {
                                    score = null;
                                    possibleScore = null;
                                }
                            }
                        } catch (err) {
                            console.error("Error parsing suspend_data:", err);
                            // Opaque bookmark string. Save it unchanged so Initialize can finish.
                        }

                        trackScorm(name, value, progressPercentage, score, possibleScore, isQuiz)
                            .then(() => {
                                console.log('waitForFinalSuspend.....' + waitForFinalSuspend);
                                if (waitForFinalSuspend) {
                                    waitForFinalSuspend = false;
                                    completionTriggered = true;
                                    console.log("Final suspend_data received and tracked.");
                                    completeScormCourse('{{ $course->id }}');
                                }
                            })
                            .catch((err) => {
                                console.error("Error saving SCORM data before completion:", err);
                            });

                    } else {

                        trackScorm(name, value).catch((err) => console.error(err));
                    }
                }


                // Check if all required keys are present
                if (requiredKeys.every(k => scormData.hasOwnProperty(k))) {
                    // console.log(scormData);
                    // sendScormData(scormData); // Call AJAX once all keys are set
                    trackScormQuiz(scormData, attemptCount);
                    scormData = {}; // Reset for next interaction
                }


                if (name === "cmi.completion_status") {
                    if (value == 'completed') {
                        console.log("Completion status set — waiting for final suspend data...");
                        waitForFinalSuspend = true; // flag that next suspend_data is the final one
                        // completeScormCourse('{{ $course->id }}');
                    }
                }


                displayLog('SetValue ' + name + ' = ' + value);
                return "true";
            }

            function GetErrorString() {
                return "No error"; // SCORM requires an error string
            }

            function GetDiagnostic() {
                return "No diagnostic info";
            }

            function GetLastError() {
                return "0"; // No error
            }
        })(jQuery);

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

        function trackScorm(key, value, progress = 0, score = 0, possibleScore = 0,isQuiz = 0) {

            var course_id = "{{ $course->id }}";
            var uniquekey = '{{ $sessionKey }}';

            const isLearner = {{ auth()->user()->hasRole('learner') ? 'true' : 'false' }};

            return new Promise((resolve, reject) => {
                if (!isLearner) {
                    return resolve('not_learner');
                }

                $.ajax({
                    type: 'POST',
                    url: '{{ route('scorm.track') }}',
                    data: {
                        course_id: course_id,
                        uniquekey: uniquekey,
                        progress: progress,
                        score: score,
                        possibleScore: possibleScore,
                        attemptCount: attemptCount,
                        isQuiz:isQuiz,
                        key: key,
                        value: value,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        console.log(data);
                        resolve(data);
                    },
                    error: function(xhr) {
                        console.log(' Error tracking SCORM data', xhr);
                        reject(xhr); // ← MUST reject
                    }
                });
            });

        }



        function trackScormQuiz(scormData, attemptCount) {

            var course_id = "{{ $course->id }}";
            var uniquekey = '{{ $sessionKey }}';
            if ('{{ auth()->user()->hasRole('learner') }}') {
                $.ajax({
                    type: 'POST',
                    url: '{{ route('scorm.track') }}',
                    data: {
                        course_id: course_id,
                        uniquekey: uniquekey,
                        key: 'cmi.all_data',

                        scormData: scormData,
                        attemptCount: attemptCount,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(data) {}
                });
            }
        }
        let isProcessing = false;


        function completeScormCourse(course_id) {

            if (isProcessing) return; // skip if already processing
            isProcessing = true;
            var course_id = course_id;
            var uniquekey = '{{ $sessionKey }}';
            console.log("Marking course complete via AJAX...");
            $.ajax({
                type: 'POST',
                url: '{{ route('course.complete', $course->id) }}',
                data: {
                    course_id: course_id,
                    uniquekey: uniquekey,
                    attemptCount: attemptCount,
                    key: 'cmi.complete',
                    _token: '{{ csrf_token() }}'
                },
                success: function(data) {
                    // console.log(data);
                },
                complete: function() {
                    isProcessing = false; // allow next one
                }
            });
        }
    </script>
</body>

</html>
