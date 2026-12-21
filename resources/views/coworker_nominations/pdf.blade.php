<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Employee / Leader of the Month Nomination Form</title>
    <style>
        @page { margin: 0.7in; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11.5px;
            color: #111;
            margin: 0;
            padding: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table.fixed { table-layout: fixed; }
        td { padding: 0; vertical-align: bottom; }
        .title {
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            text-decoration: underline;
            margin: 0 0 18px;
        }
        .label {
            width: 1%;
            white-space: nowrap;
            padding-right: 4px;
            vertical-align: bottom;
        }
        .value {
            border-bottom: 1px solid #111;
            padding: 2px 2px 3px;
            word-wrap: break-word;
            word-break: break-all;
        }
        .section { margin-top: 16px; }
        .section-title { margin: 0 0 8px; }
        .under { text-decoration: underline; font-weight: bold; }
        .italic { font-style: italic; }
        .cb {
            width: 16px;
            height: 16px;
            border: 1.5px solid #111;
            text-align: center;
            font-size: 15px;
            line-height: 15px;
            font-weight: bold;
        }
        .opt td { vertical-align: middle; }
        table.nominated { table-layout: fixed; }
        .nom-col { width: 38%; vertical-align: top; }
        .nom-gap { width: 24%; }
        table.checks {
            width: auto;
            margin-top: 8px;
            table-layout: auto;
        }
        table.checks td {
            vertical-align: middle;
            padding: 4px 0;
        }
        table.checks td.boxcell {
            width: 20px;
            padding-right: 8px;
        }
        .intro { margin: 16px 0 8px; line-height: 1.45; }
        .write-line {
            border-bottom: 1px solid #999;
            min-height: 20px;
            font-size: 11px;
            padding: 2px 2px 1px;
            word-wrap: break-word;
            word-break: break-all;
        }
        .hr-box { margin-top: 16px; }
        .hr-heading { font-weight: bold; margin: 0 0 6px; }
        .hr-dates { table-layout: fixed; }
        .hr-dates td { vertical-align: bottom; padding: 6px 0; }
        .hr-half { width: 50%; }
        .hr-half-inner { width: 100%; }
        .hr-half-inner .hr-date-label {
            width: 1%;
            white-space: nowrap;
            padding-right: 4px;
        }
        .hr-half-inner .hr-date-value {
            border-bottom: 1px solid #111;
            padding: 2px 2px 3px;
        }
        .hr-table td { vertical-align: bottom; padding: 6px 0; }
        .hr-label {
            width: 1%;
            white-space: nowrap;
            padding-right: 4px;
            vertical-align: bottom;
        }
        .hr-value {
            border-bottom: 1px solid #111;
            padding: 2px 2px 3px;
            vertical-align: bottom;
            word-wrap: break-word;
            word-break: break-all;
        }
    </style>
</head>
<body>
    @php
        $check = function ($checked) {
            return '<div class="cb">' . ($checked ? '&#10003;' : '&nbsp;') . '</div>';
        };
        $print = function ($value) {
            if ($value === null || $value === '') {
                return '&nbsp;';
            }

            return nl2br(e(wordwrap((string) $value, 70, "\n", true)));
        };
        $exampleLines = [];
        foreach (preg_split('/\r\n|\r|\n/', (string) $nomination->examples) as $line) {
            $chunks = $line === '' ? [''] : explode("\n", wordwrap($line, 95, "\n", true));
            foreach ($chunks as $chunk) {
                $exampleLines[] = $chunk;
            }
        }
        if ($exampleLines === []) {
            $exampleLines = [''];
        }
        $exampleLineCount = max(10, count($exampleLines));
    @endphp

    <div class="title">Employee / Leader of the Month Nomination Form</div>

    <table>
        <tr>
            <td class="label">Name of Nominee:</td>
            <td class="value">{!! $print($nomination->nominee_name) !!}</td>
            <td class="label" style="padding-left:12px;">Date:</td>
            <td class="value" style="width:22%;">{!! $print($nomination->nomination_date?->format('Y-m-d')) !!}</td>
        </tr>
    </table>

    <div class="section">
        <div class="section-title">Nomination:</div>
        <table class="opt">
            <tr>
                <td style="width:20px;">{!! $check($nomination->is_employee_of_the_month) !!}</td>
                <td style="padding-left:8px; padding-right:40px;"><span class="under">Employee of the Month</span></td>
                <td style="width:20px;">{!! $check($nomination->is_leader_of_the_month && !$nomination->is_employee_of_the_month) !!}</td>
                <td style="padding-left:8px;"><span class="under">Leader of the Month</span></td>
            </tr>
        </table>
    </div>

    <table class="section">
        <tr>
            <td class="label">Nomination Submission Month /Year:</td>
            <td class="value">{!! $print($nomination->submission_month_year) !!}</td>
        </tr>
    </table>

    <div class="section">
        <div class="section-title">Nominated for:</div>
        <table class="nominated">
            <tr>
                <td class="nom-col">
                    <span class="under">Employee Of the Month Values</span>
                    <table class="checks">
                        <tr><td class="boxcell">{!! $check($nomination->emp_value_safety) !!}</td><td class="italic">Safety</td></tr>
                        <tr><td class="boxcell">{!! $check($nomination->emp_value_teamwork) !!}</td><td class="italic">Teamwork</td></tr>
                        <tr><td class="boxcell">{!! $check($nomination->emp_value_work_ethic) !!}</td><td class="italic">Work Ethic</td></tr>
                        <tr><td class="boxcell">{!! $check($nomination->emp_value_initiative) !!}</td><td class="italic">Initiative</td></tr>
                        <tr><td class="boxcell">{!! $check($nomination->emp_value_leadership) !!}</td><td class="italic">Leadership</td></tr>
                    </table>
                </td>
                <td class="nom-gap"></td>
                <td class="nom-col">
                    <span class="under">Leader of the Month Goals</span>
                    <table class="checks">
                        <tr><td class="boxcell">{!! $check($nomination->leader_goal_safety) !!}</td><td class="italic">Safety</td></tr>
                        <tr><td class="boxcell">{!! $check($nomination->leader_goal_environmental) !!}</td><td class="italic">Environmental</td></tr>
                        <tr><td class="boxcell">{!! $check($nomination->leader_goal_human_capital) !!}</td><td class="italic">Human Capital</td></tr>
                        <tr><td class="boxcell">{!! $check($nomination->leader_goal_productivity) !!}</td><td class="italic">Productivity</td></tr>
                        <tr><td class="boxcell">{!! $check($nomination->leader_goal_leadership) !!}</td><td class="italic">Leadership</td></tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <div class="intro">Nominations are evaluated based clarity of information that best align with demonstrated Values (Employee) or Company Goals (Leader). Please provide specific examples:</div>
    @for ($i = 0; $i < $exampleLineCount; $i++)
        <div class="write-line">{{ $exampleLines[$i] ?? '' }}</div>
    @endfor

    <div class="hr-box">
        <div class="hr-heading">For HR Use Only:</div>
        <table class="hr-dates">
            <tr>
                <td class="hr-half" style="padding-right:10px;">
                    <table class="hr-half-inner">
                        <tr>
                            <td class="hr-date-label">Received Date:</td>
                            <td class="hr-date-value">{!! $print($nomination->hr_received_date?->format('Y-m-d')) !!}</td>
                        </tr>
                    </table>
                </td>
                <td class="hr-half" style="padding-left:10px;">
                    <table class="hr-half-inner">
                        <tr>
                            <td class="hr-date-label">Reviewed Date:</td>
                            <td class="hr-date-value">{!! $print($nomination->hr_reviewed_date?->format('Y-m-d')) !!}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        <table class="hr-table">
            <tr>
                <td class="hr-label">Nomination Selected:</td>
                <td class="hr-value">{!! $nomination->hr_selected ? e($nomination->hr_selected) : '&nbsp;' !!}</td>
            </tr>
        </table>
    </div>
</body>
</html>
