<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Certificate</title>
    <style>
        /* @font-face {
    font-family:'Inter-18pt';
    src: url('../storage/fonts/Inter-18pt-Regular.eot');
 src: url('../storage/fonts/Inter-18pt-Regular.eot?#iefix') format('embedded-opentype'),
  url('../storage/fonts/Inter-18pt-Regular.woff2') format('woff2'),
  url('../storage/fonts/Inter-18pt-Regular.woff') format('woff'),
  url('../storage/fonts/Inter-18pt-Regular.svg#Inter-18pt-Regular') format('svg');
    font-weight: 400;
    font-style: normal;
    font-stretch: normal;
    unicode-range: U+0020-EE07;
} */
        /* @font-face {
    font-family: 'Inter';
    src: url("{{ asset('fonts/Inter-Regular.ttf') }}") format('truetype');
    font-weight: normal;
    font-style: normal;
}
@font-face {
    font-family: 'Inter';
    src: url("{{ asset('fonts/Inter-Bold.ttf') }}") format('truetype');
    font-weight: bold;
    font-style: normal;
}
body {
    font-family: 'Inter', sans-serif;
} */

        .certificate-wrapper .left-navbar {
            margin-top: 10px;
        }

        .cert-midd-sec {
            position: fixed;
            width: 100%;
            top: 0px;
            padding: 0px;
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
            padding: 0px 15px 0px 55px;
        }

        .certi-fram-border {
            padding: 40px 40px 40px 40px;
            width: 820px;
            height: 590px;
            margin: auto;
            display: flex;
            justify-content: center;
            align-items: center;
            /*background: linear-gradient(42deg, rgba(36,20,69,1) 0%, rgba(66,78,107,1) 100%); border-radius: 20px;*/
            /* margin: 0px auto 25px auto; */
            background: url(../images/frame.png) no-repeat top left;

            text-align: center;
        }

        .certi-fram-whitebg {
            /*background-color: var(--white-color); border: 1px solid #ccc; border-radius: 15px;*/
            padding: 55px;
            /* padding-top: 80px; */
            text-align: center;
            width: calc(100% - 110px);
            height: calc(100% - 110px);



        }

        .certificate-logo {
            width: auto;
            height: 84px;
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0px auto 5px auto;
        }

        .certificate-logo img {
            max-width: 100%;
            max-height: 82px;
        }

        .ceti-mid-part {
            font-size: 16px;
        }

        .certificate-completion {
            font-size: 16px;
            text-transform: uppercase;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .certificate-main-title {
            font-size: 50px;
            font-weight: 500;
            margin-bottom: 40px;
            /* font-family:'Inter-18pt'; */
        }

        .certificate-main-title span {
            display: inline-flex;
            padding: 0px 10px 30px 10px;
            border-bottom: 1px dashed #ccc;
            text-align: center;
        }

        .certificate-name {
            font-size: 30px;
            margin-bottom: 15px;
            font-weight: 300;
        }

        .certificate-date {
            display: inline-block !important;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 15px;
            width: 100%;

        }

        .duration-score-sec {
            display: inline-block !important;
            align-items: center;
            justify-content: center;
            gap: 0px;
            margin-bottom: 20px;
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
            font-weight: 500;
        }

        .certificate-completion {
            font-size: 16px;
            text-transform: uppercase;
            margin-bottom: 30px;
            font-weight: 500;
            /* font-family: 'Inter'; */
            font-family: Arial, Helvetica, sans-serif;

        }

        /* .certificate-main-title {
            font-size: 50px;
            font-weight: 500;
            margin-bottom: 50px;
        }*/
    </style>
</head>

<body>

    <div class="dash certificate-wrapper">

        <div class="dash-app">
            <div class="dass-midd-padd p-0">
                <div class="cert-midd-sec ">
                    <div class="certi-fram-border"
                        style="background: url('{{ asset('images/frame.png') }}') no-repeat top left; background-size: cover;">
                        <div class="certi-fram-whitebg">
                            <div class="ceti-mid-part">
                                <div class="certificate-logo" id="anotherpreview">
                                    <img src="{{ $certificateSettings->custom_logo_path ? asset('storage/' . $certificateSettings->custom_logo_path) : asset('images/certificate-img.png') }}"
                                        alt="">
                                </div>
                                @if ($type == 'course')
                                    <div class="certificate-completion" id="certificate-completion-course">Certificate
                                        of Completion</div>
                                    <div class="certificate-main-title"><span>{{ $certificate->course->title  }}</span>  
                                    </div>
                                @else
                                    <div class="certificate-completion" id="certificate-learning-path">Certificate of
                                        Learning Path Completion</div>
                                    <div class="certificate-main-title">
                                        <span>{{ $certificate->learning_path->title ?? '-' }}</span>
                                    </div>
                                @endif
                                <div class="certificate-name">
                                    {{ $certificate->user->first_name . ' ' . $certificate->user->last_name }}</div>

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
                                <div class="duration-score-sec">
                                    <div class="certificate-duration">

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
                                            <strong>Score:</strong> <span>{{ $course_enrollment->quiz_score }}%</span></span>
                                        @endif

                                    </div>
                                    <div class="certificate-score">
                                    </div>
                                </div>


                                <div class="certificate-company-name"
                                    style="{{ $certificateSettings->company_name == 1 ? ';' : 'display:none;' }}">
                                    {{ get_general_settings()->company_name ?? '' }}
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
