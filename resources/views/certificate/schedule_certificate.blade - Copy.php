<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Asarco Certificate</title>
    @php
    // PDF uses filesystem paths; browser preview can pass asset() URLs via $frameSrc / $bgSrc / $logoSrc
    $frameSrc = $frameSrc ?? public_path('images/frameneeww.png');
    $bgSrc = $bgSrc ?? public_path('images/new-pdfbg.png');
    @endphp
    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            font-family: 'DejaVu Sans', sans-serif;
        }

        @page {
            margin: 0;
            size: A4 landscape;
        }

        .certi-fram-border {
            width: 100%;
            height: 100%;
            max-height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
            page-break-after: avoid;
            page-break-inside: avoid;
            background: url('{{ $frameSrc }}') no-repeat center center;
            background-size: 100% 100%;
            position: relative;
        }

        .certi-fram-whitebg {
            text-align: center;
            padding: 50px 55px 35px;
            overflow: hidden;
            position: relative;

        }

        .ceti-mid-part {
            font-size: 16px;
            max-width: 820px;
            margin: 0 auto;
            text-align: center;
        }

        .certificate-logo {
            width: auto;
            max-width: 320px;
            margin: 0 auto 10px auto;
            text-align: center;
        }

        .certificate-logo img {
            max-width: 150px;
            max-height: 85px;
        }

        .certificate-completion {
            font-size: 17px;
            text-transform: uppercase;
            margin: 8px 0 14px;
            font-weight: 600;
        }

        .certificate-main-title {
            font-size: 40px;
            font-weight: bold;
            margin: 0 0 14px;
            border-bottom: 1px solid #eee;
            line-height: 1.15;
            padding: 0 20px 14px;
        }

        .certificate-name {
            font-size: 28px;
            margin: 0 0 12px;
            font-weight: 300;
            line-height: 1.2;
        }

        .schedule-cert-info {
            margin: 0 auto 12px;
            max-width: 90%;
            width: 100%;
            text-align: center;
        }

        .schedule-cert-info-row {
            margin: 0 auto 6px;
            font-size: 15px;
            line-height: 1.4;
            text-align: center;
            width: 100%;
        }

        .schedule-cert-info-label {
            font-weight: 600;
        }

        .schedule-cert-info-value {
            font-weight: 400;
        }

        .certificate-company-name {
            font-size: 26px;
            font-weight: 600;
            margin-top: 78px;
        }

        /* 31-07-26 */
        .certificatenew-cls {
            background: url('{{ $bgSrc }}') no-repeat center center;
            /* background-size: 100% 100%; */
        }

        body .certificatenew-cls .certificate-completion {
            font-size: 20px !important;
            font-weight: 600;
            color: #d02a16;
            margin-bottom: 22px !important;
        }

        .certificatenew-cls .certificate-name {
            font-size: 18px !important;
            margin-bottom: 10px !important;
            
        }

        /* .certificatenew-cls .certificate-main-title{margin-bottom: 18px !important;  font-weight: 600 !important;} */
        .certificatenew-cls .certificate-main-title {
            padding: 0 !important;
            border-bottom: 0 !important;
            margin: 0 0 8px !important;
            font-size: 30px !important;
        }

        .certificatenew-cls .certificate-titles {
            font-size: 22px !important;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 15px !important;
        }

        .certificatenew-cls .certificate-logo {
            /* position: absolute;
            bottom: 0;
            left: 0;
            right: 0; */
            margin: 0 auto;
        }

        .certificatenew-cls .ceti-mid-part {
            margin-bottom: 10px;
        }

        .certificatenew-cls .newcertificate-name {
            margin-bottom: 8px !important;
        }

        .certificatenew-cls .certificate-company-name {
            font-size: 22px !important;
            margin-top: 20px !important;
        }

        .contentcls {
            max-width: 550px;
            margin: auto;
            margin-bottom: 20px !important;
            font-size: 15px;
        }

        .sig-wrap {
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            gap: 80px;
            flex-wrap: wrap;
        }

        .sig-block {
            text-align: center;
            width: 29%;
            margin-top: 30px;
        }

        .sig-canvas {
            width: 260px;
            height: 68px;
            background: #fff;
            touch-action: none;
            cursor: crosshair;
            display: block;
        }

        .sig-rule {
            border: none;
            border-top: 1px solid #000000;
            margin: 10px 12px 8px;
            opacity: 1;
        }

        .sig-name {
            margin: 0;
            font-size: 13px;
            font-weight: 700;
            color: #333;
        }

        .sig-clear {
            margin-top: 8px;
            font-size: 12px;
            padding: 4px 12px;
            cursor: pointer;
        }

        .certificatenew-cls .certificate-logo img {
            max-height: 30px !important;
            max-width: 100% !important;
        }

        .certificate-logos img {
            width: 160px;
            height: 55px;
            max-height: 55px !important;
            max-width: 160px !important;
        }
        .asarco-sign-caption {
            margin: 0;
            font-size: 14px;
            line-height: 1.3;
        }
        .asarco-sign-rule {
            border: 0;
            border-top: 1px solid #000;
            width: 70%;
            margin: 4px auto 8px;
        }
        /* .footer-cls{margin-top: 50px;} */
        .top-cls{   max-height: 220px;}
        .middle-cls {
    height: 260px;
}
.footer-cls{    height: 161px;}
body .present-cls{font-weight: 400 !important;}
    </style>
</head>

<body>
    @php
    if (empty($logoSrc)) {
        $logoSrc = !empty($certificateSettings->custom_logo_path)
            ? public_path('storage/' . ltrim($certificateSettings->custom_logo_path, '/'))
            : public_path('images/asarco-logo.png');
        if (!file_exists($logoSrc)) {
            $logoSrc = public_path('images/asarco-logo.png');
        }
    }

    $footerLogoSrc = $footerLogoSrc ?? public_path('images/asarco-logo.png');
    if (!str_starts_with((string) $footerLogoSrc, 'http') && !file_exists($footerLogoSrc)) {
        $footerLogoSrc = public_path('images/asarco-logo.png');
    }

    $resolveAsarcoSignatureSrc = function (?string $path) {
        if (empty($path)) {
            return null;
        }
        $relative = ltrim(str_replace('\\', '/', $path), '/');
        $filename = basename($relative);
        $directPublic = public_path('certificates/asarco_signatures/' . $filename);
        $storageFile = storage_path('app/public/' . $relative);
        $linkedPublic = public_path('storage/' . $relative);

        $source = null;
        foreach ([$directPublic, $storageFile, $linkedPublic] as $candidate) {
            if (is_file($candidate) && filesize($candidate) > 32) {
                $source = $candidate;
                break;
            }
        }

        if (!$source) {
            return null;
        }

        if (!is_file($directPublic) || filesize($directPublic) < 32) {
            $dir = dirname($directPublic);
            if (!is_dir($dir)) {
                @mkdir($dir, 0777, true);
            }
            @copy($source, $directPublic);
            if (is_file($directPublic) && filesize($directPublic) > 32) {
                $source = $directPublic;
            }
        }

        $ext = strtolower(pathinfo($source, PATHINFO_EXTENSION) ?: 'png');
        if ($ext === 'jpg') {
            $ext = 'jpeg';
        }

        return 'data:image/' . $ext . ';base64,' . base64_encode(file_get_contents($source));
    };

    $leftSignatureSrc = $resolveAsarcoSignatureSrc($training->left_side_signature ?? null);
    $rightSignatureSrc = $resolveAsarcoSignatureSrc($training->right_side_signature ?? null);
    $leftNameTitle = trim((string) ($training->left_side_name_title ?? ''));
    $rightNameTitle = trim((string) ($training->right_side_name_title ?? ''));

    $scheduledOn = $training->scheduled_on
    ? \Illuminate\Support\Carbon::parse($training->scheduled_on)->format('F j, Y')
    : null;

    $certStartDate = $startDate ?? null;
    $certEndDate = $endDate ?? null;
    $startDateFormatted = !empty($certStartDate)
    ? \Illuminate\Support\Carbon::parse($certStartDate)->format('F j, Y')
    : $scheduledOn;
    $endDateFormatted = !empty($certEndDate)
    ? \Illuminate\Support\Carbon::parse($certEndDate)->format('F j, Y')
    : $scheduledOn;

    $showStart = (int) ($certificateSettings->start_date ?? 0) === 1;
    $showEnd = (int) ($certificateSettings->end_date ?? 0) === 1;
    $showDateRange = $showStart || $showEnd;

    $timeFrom = $training->scheduled_from
    ? \Illuminate\Support\Carbon::parse($training->scheduled_from)->format('h:i a')
    : null;
    $timeTo = $training->scheduled_to
    ? \Illuminate\Support\Carbon::parse($training->scheduled_to)->format('h:i a')
    : null;
    $timeDisplay = trim(($timeFrom ?? '') . ($timeFrom && $timeTo ? ' - ' : '') . ($timeTo ?? ''));

    if ((int) ($training->training_type ?? 0) === 1) {
    $locationDisplay = !empty($training->meeting_url) ? $training->meeting_url : 'Online';
    } else {
    $parentTitle = $training->location?->parentLocation?->title;
    $roomTitle = $training->location?->title;
    $locationDisplay = collect([$parentTitle, $roomTitle])->filter()->implode(' -> ');
    }

    $instructorsDisplay = $training->instructors
    ->map(function ($instructor) {
    $name = trim(($instructor->first_name ?? '') . ' ' . ($instructor->last_name ?? ''));
    if ($name === '') {
    $name = $instructor->name ?? '';
    }
    $email = $instructor->email ?? '';
    return $email ? "{$name} ({$email})" : $name;
    })
    ->filter()
    ->implode(', ');

    $expiryDisplay = !empty($expiryDate)
    ? \Illuminate\Support\Carbon::parse($expiryDate)->format('F j, Y')
    : '-';

    $learnerName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
    if ($learnerName === '') {
    $learnerName = $user->name ?? '';
    }
    @endphp

    <div class="certi-fram-border certificatenew-cls">
        <div class="certi-fram-whitebg ">
            <div class="ceti-mid-part">

                <div class="top-cls">
                    <div class="certificate-completion">CERTIFICATE OF ACCOMPLISHMENT</div>
                    <div class="certificate-name present-cls">This certificate is proudly presented to</div>
                    <div class="certificate-main-title">
                        {{ $learnerName }}
                    </div>
                    <div class="certificate-name newcertificate-name present-cls">for the successful completion of the</div>
                    <div class="certificate-name certificate-titles">
                       
                        {{ $training->template->title ?? $title ?? '' }}
                    </div>
                </div>
                <div class="middle-cls">
                <div class="schedule-cert-info">
                    @if ($showDateRange && ($startDateFormatted || $endDateFormatted))

                    <div class="schedule-cert-info-row">
                        <span class="schedule-cert-info-label">Held on Date(s):</span>
                        <span class="schedule-cert-info-value">
                            @if ($showStart){{ $startDateFormatted }}@endif
                            @if ($showStart && $showEnd) - @endif
                            @if ($showEnd){{ $endDateFormatted }}@endif
                        </span>
                    </div>
                    @endif

                    @if ((int) ($certificateSettings->time ?? 0) === 1 && $timeDisplay !== '')
                    <div class="schedule-cert-info-row">
                        <span class="schedule-cert-info-label">Time:</span>
                        <span class="schedule-cert-info-value">{{ $timeDisplay }}</span>
                    </div>
                    @endif

                    @if ((int) ($certificateSettings->expire_date ?? 0) === 1)
                    <div class="schedule-cert-info-row">
                        <span class="schedule-cert-info-label">Expire Date:</span>
                        <span class="schedule-cert-info-value">{{ $expiryDisplay }}</span>
                    </div>
                    @endif

                    @if ((int) ($certificateSettings->location ?? 0) === 1 && $locationDisplay !== '')
                    <div class="schedule-cert-info-row">
                        <span class="schedule-cert-info-label">Location:</span>
                        <span class="schedule-cert-info-value">{{ $locationDisplay }}</span>
                    </div>
                    @endif

                    @if ((int) ($certificateSettings->instructors ?? 0) === 1 && $instructorsDisplay !== '')
                    <div class="schedule-cert-info-row">
                        <span class="schedule-cert-info-label">Instructors:</span>
                        <span class="schedule-cert-info-value">{{ $instructorsDisplay }}</span>
                    </div>
                    @endif
                </div>
                <div class="contentcls">In recognition of their dedication to professional growth, leadership development, and commitment to enhancing supervisory skills.</div>
</div>
                <div class="footer-cls">
                    <table width="100%" cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <td width="45%" align="center" valign="bottom" class="certificate-logos">
                                @if ($leftSignatureSrc)
                                    <img src="{!! $leftSignatureSrc !!}" width="160" height="55" alt="">
                                @else
                                    <div style="height:55px;"></div>
                                @endif
                                <hr class="asarco-sign-rule">
                                <p class="asarco-sign-caption">{{ $leftNameTitle !== '' ? $leftNameTitle : 'Name, Title' }}</p>
                            </td>

                            <td width="10%"></td>

                            <td width="45%" align="center" valign="bottom" class="certificate-logos">
                                @if ($rightSignatureSrc)
                                    <img src="{!! $rightSignatureSrc !!}" width="160" height="55" alt="">
                                @else
                                    <div style="height:55px;"></div>
                                @endif
                                <hr class="asarco-sign-rule">
                                <p class="asarco-sign-caption">{{ $rightNameTitle !== '' ? $rightNameTitle : 'Name, Title' }}</p>
                            </td>
                        </tr>
                    </table>
                    @if ((int) ($certificateSettings->company_name ?? 0) === 1)
                    <div class="certificate-company-name">
                        {{ get_general_settings()->certificate_company_name ?? '' }}
                    </div>
                    @endif
                    <div class="certificate-logo">
                        <img src="{{ $footerLogoSrc }}" alt="">
                    </div>
                </div>
            </div>

        </div>

    </div>

</body>

</html>