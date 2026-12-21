<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Certificate</title>

    <style>
        body {
            /* font-family: 'Inter', sans-serif; */
            font-family: 'Inter 18pt';
            margin: 0px;
            padding: 0px;
        }

        .certificate-wrapper .left-navbar {
            margin-top: 10px;
        }

        .cert-midd-sec {
            position: fixed;
            width: 100%;
            top: 0;
            padding: 0;
            background-color: var(--white-color);
            border-bottom: 1px solid var(--secondarygray-color);
        }

        .cert-name-input label {
            margin-bottom: 5px;
        }

        .cert-edit-icon {
            position: relative;
        }

        .fram-midd-sec {
            padding: 0 15px 0 55px;
        }

        .certificate-logo {
            width: auto;
            max-width: 450px;
            max-height: 112px;
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 15px auto;
        }

        .certificate-logo img {
            max-width: 100%;
            max-height: 110px;
        }

        .ceti-mid-part {
            font-size: 16px;
            max-width: 820px;
            margin-left: auto;
            margin-right: auto;
        }

        .certificate-completion {
            font-size: 19px;
            text-transform: uppercase;
            margin-bottom: 20px;
            margin-top: 20px;
            font-weight: 600;
        }

        .certificate-main-title {
            font-size: 50px;
            font-weight: bold;
            height: 210px;
            margin-bottom: 25px;
            border-bottom: 1px solid #eee;
            line-height: 1;
            position: relative;
            display: block;
        }
        
        .certificate-main-title span {
            display: block;
            width: 80%;
            /* padding: 0 10px 10px 10px; */
            text-align: center;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .certificate-name {
            font-size: 35px;
            margin-bottom: 0px;
            font-weight: 300;
            line-height: 0.9;
            height: 42px;
        }

        .certificate-date {
            display: inline-block !important;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin: 20px 0px;
            width: 100%;
            font-size: 15px;
            height: 28px;
        }

        .certificate-time {
            margin: 0 0 20px 0px;
            height: 28px;
        }

        .duration-score-sec {
            display: inline-block !important;
            align-items: center;
            justify-content: center;
            gap: 0;
            margin-bottom: 10px;
            width: 100%;
            gap: 15px;
        }

        .duration-score-sec br {
            display: none !important;
        }

        .certificate-duration {
            display: inline-block !important;
            align-items: center;
            justify-content: center;
        }

        .certificate-company-name {
            font-size: 30px;
            font-weight: 600;
        }

        @page {
            margin: 0;
            size: 1057px 816px;


        }

        html,
        body {
            margin: 0;
            padding: 0;
        }

        .certi-fram-border {
            width: 1057px;
            height: 817px;
            margin: 0;
            position: relative;
            position: relative;
        }

        .certi-fram-border {
            /* background-image: url(../images/frameneeww.png); */
            width: 100%;
            height: 100%;
        }



        .certi-fram-whitebg {
            /* border: 1px solid #d0a430; */
            vertical-align: middle;
            text-align: center;
            padding: 80px 0 0 0;
            /* margin: 57px 53px; */
            text-align: center;
        }

        .ceti-mid-part {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            height: 100%;
        }
    </style>
</head>

<body>
    <div class="dash certificate-wrapper">
        <div class="dash-app">
            <div class="dass-midd-padd p-0">
                <div class="cert-midd-sec ">
                    <div class="certi-fram-borders">
                        <div class="certi-fram-border"
                            style="background: url('{{ asset('images/frameneeww.png') }}') no-repeat center center; background-size: cover;">
                            <div class="certi-fram-whitebg">
                                <div class="ceti-mid-part">
                                    <div class="certificate-logo" id="anotherpreview" >
                                        <img src="{{ $certificateSettings->custom_logo_path
                                            ? asset('storage/' . $certificateSettings->custom_logo_path)
                                            : asset('images/certificate-img.png') }}"
                                            alt="">
                                    </div>
                                    @if ($type == 'course')
                                        <div class="certificate-completion" id="certificate-completion-course">
                                            Certificate of Completion</div>
                                        <div class="certificate-main-title">
                                            <span>
                                                {{ $certificate->course->title ?? '-' }}
                                            </span>
                                        </div>
                                    @else
                                        <div class="certificate-completion" id="certificate-learning-path">Certificate
                                            of Learning Path Completion</div>
                                        <div class="certificate-main-title">
                                            <span>{{ $certificate->learning_path->title ?? '-' }}</span>
                                        </div>
                                    @endif
                                    <div class="certificate-name">
                                        {{ $certificate->user->first_name . ' ' . $certificate->user->last_name }}
                                    </div>
                                    {{-- <div class="certificate-date">
                                        <div class="certificate-first-date">
                                            01 Jan 2024 - 31 Jan 2024
                                        </div>
                                    </div>
                                    <div class="certificate-time">
                                        <div class="certificate-first-date">
                                           <strong>Duration</strong> 00:42 24
                                        </div>
                                    </div> --}}

                                    <div class="certificate-date">
                                        <div class="certificate-first-date"
                                            style="{{ $certificateSettings->start_date == 1 ? ';' : ';' }}">
                                            @if ($type == 'course')
                                                {{ $course_enrollment->completedCourse->start_date && $certificateSettings->start_date == 1 ? date('d M Y', strtotime($course_enrollment->completedCourse->start_date)) . ' - ' : '' }}
                                                {{-- </div>
                                            <div class="certificate-last-date"> --}}
                                                {{ $course_enrollment->completedCourse->end_date ? date('d M Y', strtotime($course_enrollment->completedCourse->end_date)) : '' }}
                                            @endif
                                            @if ($type == 'learning_path')
                                                {{ $learning_path_enrollment->completedLearningPath->start_date && $certificateSettings->start_date == 1 ? date('d M Y', strtotime($learning_path_enrollment->completedLearningPath->start_date)) . ' - ' : '' }}
                                                {{-- </div>
                                            <div class="certificate-last-date"> --}}
                                                {{ $learning_path_enrollment->completedLearningPath->end_date ? date('d M Y', strtotime($learning_path_enrollment->completedLearningPath->end_date)) : '' }}
                                            @endif
                                        </div>
                                    </div>
                                    <div class="certificate-time">
                                        <div class="certificate-duration">
                                             @if ($type == 'course' && $certificateSettings->expire_date == 1 && $certificate->expiry_date)
                                                <strong>Expiry Date:</strong>
                                                <span>{{ $certificate->expiry_date ? date('d M Y', strtotime($certificate->expiry_date)) : '' }}
                                                    &nbsp;&nbsp;
                                                </span>
                                            @endif

                                            @if ($type == 'course' && $certificateSettings->duration == 1)
                                                <strong>Duration:</strong>
                                                <span>{{ convertSecondsToHuman($course_enrollment->scorm_sessions->sum('session_time')) }}
                                                    &nbsp;&nbsp;
                                            @endif
                                            @if ($type == 'learning_path' && $certificateSettings->duration == 1)
                                                <strong>Duration:</strong>
                                                <span>{{ convertSecondsToHuman($learning_path_enrollment->scorm_sessions()->sum('session_time')) }}
                                                    &nbsp;&nbsp;
                                                </span>
                                            @endif
                                            @if ($type == 'course' && $certificateSettings->quiz_score == 1)
                                                <strong>Score:</strong>
                                                <span>{{ $course_enrollment->quiz_score }}%</span></span>
                                            @endif

                                        </div>

                                    </div>
                                    <div class="certificate-company-name">
                                        {{ get_general_settings()->certificate_company_name ?? '' }}
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
