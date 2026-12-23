<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8" />
    <title>Attendance Roster</title>
  <style>
   *,
*::before,
*::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: DejaVu Sans, sans-serif;
    color: #0F1923;
    font-size: 13px;
    line-height: 1.5;
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
    color-adjust: exact !important;
}

/* ── PAGE ── */
.page {
    width: 760px;
    margin: 20px auto 40px;
    background: #FFFFFF;
    box-shadow: 0 1px 3px #cccccc, 0 8px 32px #bbbbbb;
}

@media print {
    body {
        background: none;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        color-adjust: exact !important;
    }

    .print-btn {
        display: none;
    }

    .page {
        width: 100%;
        margin: 0;
        box-shadow: none;
    }

    table,
    th,
    td,
    tr {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        color-adjust: exact !important;
    }

    table.att {
         border-left: 1px solid #000 !important;
         border-right: 1px solid #000 !important;
          border-bottom: 1px solid #000 !important;
        border-top: none !important;
    }

    table.att thead tr {
        background: #545859 !important;
    }

    table.att thead th {
        color: #fff !important;
        border-right: 1px solid #777777 !important;
    }

    table.att thead th:last-child {
        border-right: none !important;
    }

    table.att tbody tr {
        border-bottom: 1px solid #000 !important;
    }

    table.att tbody tr:last-child {
        border-bottom: none !important;
    }

    table.att tbody td {
        border-right: 1px solid #000 !important;
    }

    table.att tbody td:last-child {
        border-right: none !important;
    }

    table.sigs {
        border-left: 1px solid #000 !important;
         border-right: 1px solid #000 !important;
          border-bottom: 1px solid #000 !important;

        border-top: none !important;
    }

    table.sigs td {
        border: none !important;
        border-right: 1px solid #000 !important;
    }

    table.sigs td:last-child {
        border-right: none !important;
    }

    .sig-bar {
        background: #c9242b !important;
        color: #fff !important;
        border: 1px solid #c9242b !important;
    }

    .header {
        background: #545859 !important;
    }

    .header-sub td {
        /* border: 1px solid #000 !important; */
    }

    .ubadge {
        background: #EAF4FB !important;
        color: #1A6B9A !important;
    }

    .sig-line {
        border-bottom: 1.5px solid #000 !important;
    }

    .footer {
        border-top: 3px solid #F4F7F9 !important;
    }

    @page {
        size: A4;
        margin: 8mm;
    }
}

/* ── HEADER ── */
.header {
    background: #545859;
    text-align: center;
}

.header img {
    max-width: 200px;
    max-height: 70px;
}

.header h1 {
    font-size: 20px;
    color: #fff;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-top: 12px;
    line-height: 1.2;
}

.header .sub {
    font-size: 12px;
    color: #AABBC8;
    margin-top: 4px;
    display: block;
    letter-spacing: 0.5px;
}

/* ── BODY ── */
.body {
    padding: 15px 0 0px 0;
}

/* ── SECTION TITLE ── */
.sec-title {
    font-size: 9px;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    color: #7A8F9E;
    padding-bottom: 5px;
    border-bottom: 1.5px solid #000 !important;
    margin-bottom: 10px;
}

/* ── INFO TABLE ── */
table.info {
    width: 100%;
    border-collapse: collapse;
}

table.info td {
    padding: 8px 12px;
    font-size: 12.5px;
}

table.info td.lbl {
    color: #3D4F5C;
    background: #f4f7f9;
    width: 13%;
    white-space: nowrap;
    font-size: 14px;
}

table.info td.val {
    background: #FFFFFF;
    color: #0F1923;
}

/* ── ATTENDEE SECTION ── */
.att-wrap {
    margin-bottom: 22px;
}

table.att {
    width: 100%;
    border-collapse: collapse;
    border-left: 1px solid #000 !important;
        border-right: 1px solid #000 !important;
            border-bottom: 1px solid #000 !important;
    border-top: none;
}

table.att thead tr {
    background: #545859;
}

table.att thead th {
    padding: 8px 12px;
    color: #fff;
    font-size: 10.5px;
    text-align: left;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-right: 1px solid #777777 !important;
}

table.att thead th:last-child {
    border-right: none !important;
}

table.att thead th.c {
    text-align: center;
}

table.att tbody tr {
    border-bottom: 1px solid #000 !important;
}

table.att tbody tr:last-child {
    border-bottom: none !important;
}

table.att tbody td {
    padding: 10px 12px;
    vertical-align: middle;
    border-right: 1px solid #000 !important;
}

table.att tbody td:last-child {
    border-right: none !important;
}

td.num {
    text-align: center;
    width: 38px;
    font-weight: 700;
    color: #2e3e51;
    font-size: 13px;
}

td.sig {
    width: 40%;
}

/* user table */
table.utbl {
    border-collapse: collapse;
    width: 100%;
}

table.utbl td {
    border: none !important;
    padding: 0;
    vertical-align: middle;
}

.uname {
    font-size: 12.5px;
    color: #0F1923;
    display: block;
    line-height: 0;
    padding-top: 13px;
}

.uemail {
    font-size: 11px;
    color: #7A8F9E;
    margin-top: 1px;
    display: block;
    line-height: 1px;
    padding-top: 15px;
}

.ubadge {
    background: #EAF4FB;
    color: #1A6B9A;
    font-size: 9.5px;
    padding: 0px 9px 3px 9px;
    border-radius: 20px;
    margin-top: 4px;
    letter-spacing: 0.3px;
}

/* ── INSTRUCTOR SIG SECTION ── */
.sig-wrap {
    margin-bottom: 22px;
}

.sig-bar {
    background: #c9242b;
    color: #fff;
    font-size: 14px;
    letter-spacing: 2px;
    text-transform: uppercase;
    text-align: center;
    padding: 9px 12px;
    border: 1px solid #c9242b;
    overflow: hidden;
}

table.sigs {
    width: 100%;
    border-collapse: collapse;
    border-left: 1px solid #000 !important;
      border-right: 1px solid #000 !important;
        border-bottom: 1px solid #000 !important;
    border-top: none;
}

table.sigs td {
    width: 50%;
    padding: 4px 18px;
    border: none !important;
    border-right: 1px solid #000 !important;
    vertical-align: top;
}

table.sigs td:last-child {
    border-right: none !important;
}

.sig-label {
    font-size: 10.5px;
    color: #3D4F5C;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    display: block;
    margin-bottom: 50px;
}

.sig-line {
    border-bottom: 1.5px solid #000 !important;
    width: 100%;
}

.sig-name {
    font-size: 10px;
    color: #7A8F9E;
    margin-top: 0px;
    display: block;
}

/* ── FOOTER ── */
.footer {
    border-top: 3px solid #F4F7F9 !important;
    padding: 14px 28px 18px;
    text-align: center;
}

.footer p {
    font-size: 10px;
    color: #7A8F9E;
    line-height: 1.7;
}

.footer strong {
    color: #3D4F5C;
}

.title-block {
    text-align: center;
    padding: 20px 0 20px 0;
    border-bottom: 2px solid #c9242b !important;
}

.title-block h1 {
    font-size: 21px;
    text-transform: uppercase;
    letter-spacing: 2px;
    line-height: 1;
    margin-bottom: 2px;
}

.title-block p {
    font-size: 14px;
    margin-top: 5px;
    letter-spacing: 0.5px;
}

.instru-cls {
    width: 100%;
    margin-bottom: 60px;
}

.title-cls {
    width: 100%;
    border: none !important;
    padding: 0 !important;
}

.instru-cls .avcell {
    width: 50px !important;
    border: none !important;
    padding: 0 !important;
}

.header-sub {
    padding: 0 !important;
    border: none !important;
    background-color: #fff !important;
    margin-bottom: unset;
    display: block;
    margin-right: -2px;
}

.header-sub td {
    border-top: 1px solid #000 !important;
     border-right: 1px solid #000 !important;
      border-bottom: 1px solid #000 !important;
}

.header-sub tr:last-child {
    border-bottom: 0 !important;
}

.logo-cls {
    width: 20%;
 
}
  </style>
 
</head>

<body>
    <div class="page">
        <!-- HEADER -->
        <div class="header">
            <table class="info">
                <tbody>
                    <tr>
                        <td class="logo-cls">
                            @php
                                $logoPath = get_general_settings()->company_logo;
                                $logoSrc = null;

                                if (!empty($logoPath) && file_exists(public_path('storage/' . $logoPath))) {
                                    $logoExt = pathinfo(public_path('storage/' . $logoPath), PATHINFO_EXTENSION);
                                    $logoSrc =
                                        'data:image/' .
                                        $logoExt .
                                        ';base64,' .
                                        base64_encode(file_get_contents(public_path('storage/' . $logoPath)));
                                }
                            @endphp

                            @if ($logoSrc)
                                <img src="{{ $logoSrc }}" alt="GrupoMexico ASARCO" />
                            @else
                                <img src="{{ public_path('assets/images/logo.png') }}" alt="GrupoMexico ASARCO" />
                            @endif
                        </td>
                        <td class="header-sub">
                            <table class="info">
                                <tbody>
                                    <tr>
                                        {{-- <td class="lbl"><strong>Class Name:</strong> </td> --}}
                                        <td class="val" colspan="3">{{ $training_schedule->title }}
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- <td class="lbl"><strong>Location</strong>:</td> --}}
                                        <td class="val" colspan="3">
                                            @if ($training_schedule->training_type == 1)
                                                {{ __('Online Training') }}
                                            @else
                                                <span>
                                                    {{ $training_schedule->location->parentLocation->title ?? '-' }}
                                                    -> <span>
                                                        {{ $training_schedule->location->title }}</span>
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        {{-- <td class="lbl"><strong>Date &amp; Time:</strong> </td> --}}
                                        <td class="val" colspan="3"> <strong>Date &amp; Time: </strong>
                                            {{ \Carbon\Carbon::parse($training_schedule->scheduled_on)->format('F d, Y') }}
                                            -
                                            {{ \Carbon\Carbon::parse($training_schedule->scheduled_from)->format('H:i') }}
                                            -
                                            {{ \Carbon\Carbon::parse($training_schedule->scheduled_to)->format('H:i') }}
                                        </td>
                                    </tr>
                                    @php
                                        use Carbon\Carbon;
                                        $from = Carbon::createFromFormat('H:i:s', $training_schedule->scheduled_from);
                                        $to = Carbon::createFromFormat('H:i:s', $training_schedule->scheduled_to);

                                        // If $to is less than $from, assume it's the next day
                                        if ($to->lessThan($from)) {
                                            $to->addDay();
                                        }

                                        $totalMinutes = $from->diffInMinutes($to);
                                        $diffInHours = intdiv($totalMinutes, 60);
                                        $diffInMinutes = $totalMinutes % 60;
                                    @endphp
                                    <tr>
                                        {{-- <td class="lbl"><strong>Duration:</strong></td> --}}
                                        <td class="val" colspan="3"> <strong>Duration: </strong>
                                            @if ($totalMinutes === 0)
                                                0 minutes
                                            @else
                                                {{ $diffInHours > 0 ? $diffInHours . ' hour' . ($diffInHours > 1 ? 's' : '') : '' }}
                                                {{ $diffInMinutes > 0 ? $diffInMinutes . ' minute' . ($diffInMinutes > 1 ? 's' : '') : '' }}
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="body">
            <!-- ATTENDEE LIST -->
            <div class="att-wrap">
                <div class="sig-bar"><strong> Attendees List</strong></div>
                <table class="att">
                    <thead>
                        <tr>
                            <th class="c">#</th>
                            <th>Attendee Name</th>
                            <th>Signature</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($training_schedule_learners as $learner)
                            <tr>
                                <td class="num">{{ $loop->iteration }}</td>
                                <td style="padding: 0;">
                                    <table class="utbl">
                                        <tbody>
                                            <tr>
                                                @php
                                                    $path = $learner->learners?->profile_path;
                                                    $imagePath = public_path('storage/' . $path);

                                                    if (!empty($path) && file_exists($imagePath)) {
                                                        $type = pathinfo($imagePath, PATHINFO_EXTENSION);
                                                        $data = file_get_contents($imagePath);
                                                        $src =
                                                            'data:image/' . $type . ';base64,' . base64_encode($data);
                                                    } else {
                                                        // convert avatar ALSO to base64 (IMPORTANT)
                                                        $avatarUrl = getProfileImage(null, $learner->learners?->name);
                                                        $avatarData = file_get_contents($avatarUrl);
                                                        $src = 'data:image/png;base64,' . base64_encode($avatarData);
                                                    }
                                                @endphp
                                                <!-- <td class="avcell">
                                                    <span class="av"><img src="{{ $src }}"
                                                            alt=""></span>
                                                </td> -->
                                                <td>
                                                    <span class="uname">{{ $learner->learners?->name }}</span>
                                                    <span class="uemail">
                                                        @if ($learner->learners?->learner_type == '2')
                                                            <i class="ti ti-id"></i>
                                                            {{ $learner->learners?->payroll_id }}
                                                        @else
                                                            <i class="ti ti-mail"></i>
                                                            {{ $learner->learners?->email }}
                                                        @endif
                                                    </span>
                                                    <span
                                                        class="ubadge d-none {{ strtolower($learner->learners?->learner_type_text) }}">{{ $learner->learners?->learner_type_text }}</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                                <td class="sig"></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- INSTRUCTOR SIGNATURE -->
            <div class="sig-wrap">
                <div class="sig-bar"><strong>Instructors Signature</strong> </div>
                <table class="sigs">
                    @foreach ($training_schedule->instructors->chunk(2) as $chunk)
                        <tr>
                            @foreach ($chunk as $instructor)
                                @php
                                    $p = $instructor->profile_path;
                                    $ip = public_path('storage/' . $p);
                                    if (!empty($p) && file_exists($ip)) {
                                        $ext = pathinfo($ip, PATHINFO_EXTENSION);
                                        $src =
                                            'data:image/' . $ext . ';base64,' . base64_encode(file_get_contents($ip));
                                    } else {
                                        $avatarUrl = getProfileImage(null, $instructor->name);
                                        $src = 'data:image/png;base64,' . base64_encode(file_get_contents($avatarUrl));
                                    }
                                @endphp
                                <td>
                                    <table class="utbls instru-cls">
                                        <tbody>
                                            <tr>
                                                <!-- <td class="avcell"><span class="av"><img src="{{ $src }}"
                                                            alt=""></span></td> -->
                                                <td class="title-cls">
                                                    <span class="uname">{{ $instructor->name }}</span>
                                                    <span class="uemail">
                                                        @if ($instructor->learner_type == '2')
                                                            {{ $instructor->payroll_id }}
                                                        @else
                                                            {{ $instructor->email }}
                                                        @endif
                                                    </span>

                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <div class="sig-line"></div>
                                    <span class="sig-name">Signature above</span>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
        <!-- FOOTER -->
        <div class="footer">
            <p>This form must be signed by all attendees and returned to the Safety Clerk.<br>
                <strong>{{ get_general_settings()->company_name }}</strong> &nbsp;&nbsp;|&nbsp;&nbsp; Generated:
                {{ now()->format('F d, Y') }}
            </p>
        </div>
    </div>
</body>

</html>
