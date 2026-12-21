<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>MSHA Certificate of Training - New Task Blank Form</title>
    <style>
        @page {
            margin: 20px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td,
        th {
            vertical-align: top;
            padding: 6px;
        }

        .header-left {
            font-size: 16px;
            font-weight: 500;
            vertical-align: bottom;
        }

        .header-title {
            font-size: 22px;
            font-weight: 600;
        }

        .logo-placeholder img {
            width: 314px;
            margin: 0 0 0 auto;
        }

        hr.thin {
            border: 0;
            border-top: 1px solid #000;
            margin: 0;
        }

        .arrow {
            display: inline-block;
            width: 0;
            height: 0;
            border-top: 6px solid transparent;
            border-bottom: 6px solid transparent;
            border-left: 12px solid #000;
            margin-right: 6px;
        }

        .box {
            padding: 0%;
        }

        .full td,
        .full th {
            border: 1px solid #000;
            padding: 6px;
        }

        .checkbox {
            width: 13px;
            height: 13px;
            border: 1px solid #000;
            display: inline-block;
            vertical-align: middle;
            margin-right: 5px;
            text-align: center;
            font-size: 12px;
            line-height: 13px;
            position: relative;
            border-radius: 2px;
        }

        .checkbox.checked::after {
            content: "";
            position: absolute;
            left: 5px;
            top: -1px;
            width: 3px;
            border-radius: 2px;
            height: 8px;
            border: solid #fff;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }

        span.checkbox.checked {
            background: #545859;
            border: #545859;
        }

        .line {
            border-bottom: 1px solid #000;
            height: 20px;
            margin-top: 3px;
        }

        .signature {
            border-bottom: 1px solid #000;
            height: 22px;
            width: 100%;
        }

        .footer {
            text-align: right;
            font-size: 11px;
            margin-top: 20px;
        }

        .certif-cls {
            width: 100%;
        }

        table.table-sec,
        table.table-sec td,
        table.table-sec th {
            border: 1px solid #000;
        }

        .table-sec td {
            padding: 15px;
        }

        span.type-cls {
            font-size: 16px;
            margin-right: 15px;
            font-weight: 500;
        }

        .check-cls {
            margin-left: 20px;
        }

        .date-cls {
            display: block;
            padding: 11px 0;
        }

        .sign-sec .logo-placeholder {
            margin: 15px 0 0 0;
        }

        .sign-sec .logo-placeholder img {
            width: 200px;
            height: auto;
        }

        i {
            margin-top: 6px !important;
            display: block;
            font-size: 14px;
        }

        .table-sec th,
        .table-sec td {
            border: 1px solid #000;
            text-align: center;
            vertical-align: middle;
            height: 45px;
            padding: 0;
        }

        .complete-cls i {
            margin-top: 0 !important;
        }

        .check-subjects-box td {
            padding: 0;
            text-align: left;
        }

        .check-subjects-box td:first-child {
            width: 25px;
        }

        .blank-sign-line {
            border-bottom: 1px solid #000;
            height: 50px;
            margin-top: 6px;
            width: 100%;
        }

        .blank-row td {
            height: 40px;
        }

        .blank-photo-box {
            width: 132px;
            height: 185px;
            border: 1px solid #ccc;
            margin-bottom: 20px;
        }

        /* =========================================================
           04-08-2026 : single-page fit
           (keep this block last - it overrides the values above)
           ========================================================= */

        /* writing lines : shorter */
        .line {
            height: 14px;
            margin-top: 2px;
        }

        /* New Task table : shorter blank row */
        .blank-row td {
            height: 24px;
        }

        /* item 2 : all checkboxes stay on one line */
        .training-type-cls td {
            white-space: nowrap;
        }

        /* item 5 : rows closer + long titles on a single line */
        .subjects-cls>tbody>tr>td {
            padding: 4px 6px;
        }

        .check-subjects-box {
            width: 100%;
        }

        .check-subjects-box td:last-child {
            white-space: nowrap;
        }

        /* items 6 & 8 : no dead space, bigger signature area */
        .sign-sec td {
            height: auto !important;
        }

        .sign-sec .logo-placeholder {
            margin: 4px 0 0 0;
            width: 100%;
        }

        .blank-sign-line {
            height: 40px;
            margin-top: 4px;
        }

        /* footer pulled up */
        .footer {
            margin-top: 8px;
        }
    </style>
</head>

<body>

    <table>
        <!-- HEADER -->
        <tr>
            <td class="header-left">
                {{ $msha_form_setting->header_title ?? '' }}<br>
                <span class="header-title">Certificate of Training</span>
            </td>
            @php
                $logoPath = $msha_form_setting->logo ?? null;
                $logoSrc = null;
                if ($logoPath && file_exists(public_path('storage/' . $logoPath))) {
                    $logoExt = pathinfo(public_path('storage/' . $logoPath), PATHINFO_EXTENSION);
                    $logoSrc =
                        'data:image/' .
                        $logoExt .
                        ';base64,' .
                        base64_encode(file_get_contents(public_path('storage/' . $logoPath)));
                }
            @endphp
            <td style="text-align:right;">
                <div class="logo-placeholder">
                    @if ($logoSrc)
                        <img src="{{ $logoSrc }}" alt="Logo" />
                    @endif
                </div>
                <div style="font-size:11px; margin-top:4px;">{{ $msha_form_setting->header_description ?? '' }}</div>
            </td>
        </tr>
    </table>
    <hr class="thin">

    <table>
        <tr>
            <td class="certif-cls">{{ $msha_form_setting->important_note ?? '' }}</td>
        </tr>
    </table>
    <hr class="thin">

    <!-- Issue Certificate Row -->
    <table>
        <tr>
            <td style="display:flex;">
                <span class="arrow"></span> Issue Certificate immediately <br> upon Completion of Training
            </td>
            <td style="border-left: 1px solid #000;">
                Serial Number (for operator's use)<br>
                <div class="line"></div>
            </td>
        </tr>
    </table>
    <hr class="thin">

    <!-- 1 -->
    <table class="box">
        <tr>
            <td>
                <strong>1. Print Full Name of Person Trained (first, middle, last)</strong><br>
                <div class="line"></div>
            </td>
        </tr>
    </table>
    <hr class="thin">

    <!-- 2 — New Task pre-checked; all others shown normally -->
    @php $pdfTrainingTypes = $msha_training_types ?? collect(); @endphp
    <table class="box training-type-cls">
        <tr>
            <td colspan="{{ max($pdfTrainingTypes->count(), 1) }}"><strong>2. Check Type of Approved Training
                    Received:</strong></td>
        </tr>
        @foreach ($pdfTrainingTypes->chunk(6) as $chunk)
            <tr>
                @foreach ($chunk as $type)
                    <td>
                        <span class="checkbox {{ $type->is_new_task ? 'checked' : '' }}"></span>
                        @if ($type->is_new_task)
                            <strong>{{ $type->title }}</strong>
                        @else
                            {{ $type->title }}
                        @endif
                    </td>
                @endforeach
            </tr>
        @endforeach
    </table>

    <!-- New Task Training Details -->
    <p style="font-weight:bold; margin: 6px 0 2px 0;">New Task Training Details</p>
    <table class="table-sec">
        <tr>
            <th>Date</th>
            <th>Task</th>
            <th>Student Initials</th>
            <th>Instructor Initials</th>
            <th>Date</th>
            <th>Task</th>
            <th>Student Initials</th>
            <th>Instructor Initials</th>
        </tr>
        <tr class="blank-row">
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    </table>

    <!-- 3 -->
    <table class="box">
        <tr>
            <td colspan="4"><strong>3. Check Type of Operation and Related Industry:</strong></td>
        </tr>
        <tr>
            @php $field2Items = $msha_checkbox_fields->where('field', 2); @endphp
            @foreach ($field2Items as $item)
                <td>
                    @if ($loop->first)
                        <span class="type-cls">A.</span>
                    @endif
                    <span class="checkbox"></span>
                    {{ $item->title }}
                </td>
            @endforeach
        </tr>
        <tr>
            @php $field3Items = $msha_checkbox_fields->where('field', 3); @endphp
            @foreach ($field3Items as $item)
                <td>
                    @if ($loop->first)
                        <span class="type-cls">B.</span>
                    @endif
                    <span class="checkbox"></span>
                    {{ $item->title }}
                </td>
            @endforeach
        </tr>
    </table>
    <hr class="thin">

    <!-- 4 -->
    <table class="box complete-cls">
        <tr>
            <td><strong>4. Date Training Requirements Completed</strong></td>
        </tr>
        <tr>
            <td>
                <div class="line"></div>
            </td>
            <td>
                <span class="checkbox check-cls"></span>
                Check if not completed and go to item 5
            </td>
        </tr>
        <tr>
            <td><span class="arrow"></span> If completed, go to item 6, below</td>
        </tr>
    </table>
    <hr class="thin">

    <!-- 5 -->
    @php
        [$field4Regular, $field4Other] = \App\Models\MSHACheckboxField::splitRegularAndOther(
            $dynamicCheckboxFields->where('field', 4),
        );
    @endphp
    @if ($field4Regular->count() > 0 || $field4Other)
        <table class="box subjects-cls">
            <tr>
                <td colspan="3">
                    <strong>5. Check Subjects Completed (Use only for partially completed training):</strong>
                </td>
            </tr>
            @foreach ($field4Regular->chunk(2) as $row)
                <tr>
                    @foreach ($row as $subject)
                        <td>
                            <table class="check-subjects-box">
                                <tr>
                                    <td><span class="checkbox"></span></td>
                                    <td>{{ $subject->title }}</td>
                                </tr>
                            </table>
                        </td>
                    @endforeach
                </tr>
            @endforeach
            @if ($field4Other)
                <tr>
                    <td colspan="3">
                        <span class="checkbox"></span>
                        <strong>Other (Specify)</strong>
                        <div class="line"></div>
                    </td>
                </tr>
            @endif
        </table>
    @endif

    <!-- 6 -->
    <table class="box sign-sec">
        <tr>
            <td style="border-right: 1px solid #000; width:50%; height:50px;">
                <strong>6. False certification is punishable under section 110(a) and (f) of the Mine Act.</strong>
            </td>
            <td>
                <span>I certify that the above training has been completed<br>(Signature of person responsible for
                    training)</span>
                <div class="logo-placeholder">
                    <div class="blank-sign-line"></div>
                </div>
            </td>
        </tr>
    </table>
    <hr class="thin">

    <!-- 7 -->
    <table class="box complete-cls">
        <tr>
            <td><strong>7. Mine Name, ID, and Location of Training:</strong></td>
        </tr>
        <tr>
            <td>
                <div class="line"></div>
            </td>
        </tr>
    </table>

    <!-- 8 -->
    <table class="box sign-sec">
        <tr>
            <td style="border-right: 1px solid #000; width:50%; height:50px;">
                <strong>8. Date</strong>
                <div class="line"></div>
            </td>
            <td>
                <span>I verify that I have completed the above training<br>(Student Signature)</span>
                <div class="logo-placeholder">
                    <div class="blank-sign-line"></div>
                </div>
            </td>
        </tr>
    </table>
    <hr class="thin">

    <!-- 9 -->
    {{-- <table class="box complete-cls">
        <tr>
            <td><strong>9. Live Photo:</strong></td>
        </tr>
        <tr>
            <td><div class="blank-photo-box"></div></td>
        </tr>
    </table> --}}

    <!-- FOOTER -->
    <div class="footer">
        {{ $msha_form_setting->footer_title ?? '' }}<br>
        <!-- {{ $msha_form_setting->footer_description ?? '' }} -->
    </div>

</body>

</html>
