<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Asarco Certificate</title>
    @php
        // PDF uses filesystem paths; browser preview can pass asset() URLs via $frameSrc / $logoSrc
        $frameSrc = $frameSrc ?? public_path('images/frameneeww.png');
    @endphp
    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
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
        }

        .certi-fram-whitebg {
            text-align: center;
            padding: 95px 55px 35px;
            overflow: hidden;
               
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
    </style>
</head>
<body>
    @php
        if (empty($logoSrc)) {
            $logoSrc = !empty($certificateSettings->custom_logo_path)
                ? public_path('storage/' . ltrim($certificateSettings->custom_logo_path, '/'))
                : public_path('images/certificate-img.png');
            if (!file_exists($logoSrc)) {
                $logoSrc = public_path('images/certificate-img.png');
            }
        }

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

    <div class="certi-fram-border">
        <div class="certi-fram-whitebg">
            <div class="ceti-mid-part">
                <div class="certificate-logo">
                    <img src="{{ $logoSrc }}" alt="">
                </div>

                <div class="certificate-completion">Certificate of Completion</div>
                <div class="certificate-main-title">
                    {{ $training->template->title ?? $title ?? '' }}
                </div>
                <div class="certificate-name">{{ $learnerName }}</div>

                <div class="schedule-cert-info">
                    @if ($showDateRange && ($startDateFormatted || $endDateFormatted))
                        <div class="schedule-cert-info-row">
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

                @if ((int) ($certificateSettings->company_name ?? 0) === 1)
                    <div class="certificate-company-name">
                        {{ get_general_settings()->certificate_company_name ?? '' }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
