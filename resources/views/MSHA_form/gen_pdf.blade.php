<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>MSHA Certificate of Training</title>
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

        .logo-placeholder {
            /* width: 120px;
            height: 55px;
            border: 1px solid #000;
            font-size: 10px;
            text-align: center;
            line-height: 55px;
            margin: 0 0 0 auto; */
            width: 314px;
            margin: 0 0 0 auto;
        }

        .logo-placeholder img {
            /* width: 120px;
            height: 55px;
            border: 1px solid #000;
            font-size: 10px;
            text-align: center;
            line-height: 55px;
            margin: 0 0 0 auto; */
            width: 320px;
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
            /* border: 1px solid #000; */
            padding: 0%;
            /* margin-top: 8px; */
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

        /* new */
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
            width: 170px;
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
            /* FIXED ROW HEIGHT */
            padding: 0;
        }

        .table-sec img {
            width: 110px;

            height: auto;
            margin: 0;

            object-fit: contain;
            /* display: block; */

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

        /* items 6 & 8 : no dead space */
        .sign-sec td {
            height: auto !important;
        }

        .sign-sec .logo-placeholder {
            margin: 4px 0 0 0;
            width: 100%;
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
                <span class="header-title">Certificate of Training </span>
            </td>

            @php
                $logoPath = $msha_form_setting->logo;
                $logoSrc = null;

                if (file_exists(public_path('storage/' . $logoPath))) {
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
                        <img src="{{ $logoSrc }}" alt="GrupoMexico ASARCO" />
                    @else
                        <img src="{{ public_path('assets/images/logo.png') }}" alt="GrupoMexico ASARCO" />
                    @endif

                    {{-- <img src="{{ public_path('storage/'.$msha_form_setting->logo ?? '') }}" alt=""> --}}

                </div>
                <div style="font-size:11px; margin-top:4px;">{{ $msha_form_setting->header_description ?? '' }}
                </div>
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
            <td style="display: flex;  ">
                <span class="arrow"></span> Issue Certificate immediately <br> upon Completion of Training
            </td>
            <td style="   border-left: 1px solid #000;">
                Serial Number (for operator's use) <br>
                <i><strong>{{ $msha_data->serial_number }}</strong></i>

            </td>
        </tr>
    </table>

    <hr class="thin">

    <!-- 1 -->
    <table class="box">
        <tr>
            <td><strong>1. Print Full Name of Person Trained (first, middle, last)</strong> <br>
                <i><strong> {{ $msha_data->user->name }}</strong></i>

            </td>
        </tr>

    </table>
    <hr class="thin">
    <!-- 2 -->
    <table class="box training-type-cls">
        @php
            $grouped = \App\Models\CheckedMSHACheckboxField::where('msha_form_id', $msha_data->id)
                ->get()
                ->groupBy('field');
            $MSHACheckboxFields = $msha_checkbox_fields ?? \App\Models\MSHACheckboxField::forMshaTrainingType(null);

            $location_a_checked = $grouped->get(2, collect())->pluck('checkbox_id');
            $industry_b_checked = $grouped->get(3, collect())->pluck('checkbox_id');
            $subject_checked = $grouped->get(4, collect());

            $field4Options = \App\Models\MSHACheckboxField::orderedWithOtherLast(
                $MSHACheckboxFields->where('field', 4),
            );
            [, $field4Other] = \App\Models\MSHACheckboxField::splitRegularAndOther(
                $MSHACheckboxFields->where('field', 4),
            );

            $pdfTrainingTypes = \App\Models\MshaTrainingType::active()->get();
            $selectedTrainingTypes = \App\Models\MshaFormSelectedTrainingType::where(
                'msha_form_id',
                $msha_data->id,
            )->get();
            $selectedTrainingTypeIds = $selectedTrainingTypes->pluck('msha_training_type_id');
        @endphp
        <tr>
            <td colspan="{{ max($pdfTrainingTypes->count(), 1) }}"><strong>2. Check Type of Approved Training
                    Received:</strong></td>
        </tr>
        @foreach ($pdfTrainingTypes->chunk(6) as $chunk)
            <tr>
                @foreach ($chunk as $type)
                    <td>
                        <span
                            class="checkbox {{ $selectedTrainingTypeIds->contains($type->id) ? 'checked' : '' }}"></span>
                        {{ $type->title }}
                    </td>
                @endforeach
            </tr>
        @endforeach
        @php
            $otherSelectedType = $selectedTrainingTypes->first(
                fn($s) => $pdfTrainingTypes->firstWhere('id', $s->msha_training_type_id)?->is_other,
            );
        @endphp
        @if ($otherSelectedType && $otherSelectedType->other_text)
            <tr>
                <td colspan="{{ max($pdfTrainingTypes->count(), 1) }}">
                    <strong>Other (Specify)</strong><br>
                    <i><strong>{{ $otherSelectedType->other_text }}</strong></i>
                </td>
            </tr>
        @endif
    </table>
    {{-- <table>

        @if ($msha_data->other_training == 1 && $msha_data->other_training_text)
            <tr>
                <td><strong> Other (Specify)</strong> <br>
                    <i><strong> {{ $msha_data->other_training_text }}</strong></i>
    </td>
    </tr>
    @endif
    </table> --}}
    @if (!empty($approved_training_received_tasks) && ($hasNewTask ?? false))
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
            @php
                $tasks = $approved_training_received_tasks->values();
                $half = ceil($tasks->count() / 2);
                $leftTasks = $tasks->slice(0, $half)->values();
                $rightTasks = $tasks->slice($half)->values();
            @endphp


            @for ($i = 0; $i < $half; $i++)
                <tr>
                    {{-- LEFT --}}
                    <td>
                        @if (isset($leftTasks[$i]))
                            {{ \Carbon\Carbon::parse($leftTasks[$i]->date)->format('M d, Y') }}
                        @endif
                    </td>
                    <td>
                        @if (isset($leftTasks[$i]))
                            {{ $leftTasks[$i]->task_detail?->title }}
                        @endif
                    </td>
                    {{-- <td style="width: 230px;">
                        @if (isset($leftTasks[$i]) && !empty($leftTasks[$i]->student_sign) && file_exists(public_path('storage/' . $leftTasks[$i]->student_sign)))
                            <img src="{{ public_path('storage/' . $leftTasks[$i]->student_sign) }}" alt="">
            @endif
            @if (isset($leftTasks[$i]) && !empty($leftTasks[$i]->instructor_sign) && file_exists(public_path('storage/' . $leftTasks[$i]->instructor_sign)))
            <img src="{{ public_path('storage/' . $leftTasks[$i]->instructor_sign) }}" alt="">
            @endif
            </td> --}}

                    {{-- Initials are plain text now; legacy forms stored signature image paths --}}
                    <td>
                        @if (isset($leftTasks[$i]) && !empty($leftTasks[$i]->student_sign))
                            @if (file_exists(public_path('storage/' . $leftTasks[$i]->student_sign)))
                                <img src="{{ public_path('storage/' . $leftTasks[$i]->student_sign) }}" alt="">
                            @else
                                {{ $leftTasks[$i]->student_sign }}
                            @endif
                        @endif
                    </td>
                    <td>
                        @if (isset($leftTasks[$i]) && !empty($leftTasks[$i]->instructor_sign))
                            @if (file_exists(public_path('storage/' . $leftTasks[$i]->instructor_sign)))
                                <img src="{{ public_path('storage/' . $leftTasks[$i]->instructor_sign) }}"
                                    alt="">
                            @else
                                {{ $leftTasks[$i]->instructor_sign }}
                            @endif
                        @endif
                    </td>

                    {{-- RIGHT --}}
                    <td>
                        @if (isset($rightTasks[$i]))
                            {{ \Carbon\Carbon::parse($rightTasks[$i]->date)->format('M d, Y') }}
                        @endif
                    </td>
                    <td>
                        @if (isset($rightTasks[$i]))
                            {{ $rightTasks[$i]->task_detail?->title }}
                        @endif
                    </td>
                    {{-- <td style="width: 230px;">
                        @if (isset($rightTasks[$i]) && !empty($rightTasks[$i]->student_sign) && file_exists(public_path('storage/' . $rightTasks[$i]->student_sign)))
                            <img src="{{ public_path('storage/' . $rightTasks[$i]->student_sign) }}" alt="">
            @endif
            @if (isset($rightTasks[$i]) && !empty($rightTasks[$i]->instructor_sign) && file_exists(public_path('storage/' . $rightTasks[$i]->instructor_sign)))
            <img src="{{ public_path('storage/' . $rightTasks[$i]->instructor_sign) }}" alt="">
            @endif
            </td> --}}
                    {{-- Initials are plain text now; legacy forms stored signature image paths --}}
                    <td>
                        @if (isset($rightTasks[$i]) && !empty($rightTasks[$i]->student_sign))
                            @if (file_exists(public_path('storage/' . $rightTasks[$i]->student_sign)))
                                <img src="{{ public_path('storage/' . $rightTasks[$i]->student_sign) }}"
                                    alt="">
                            @else
                                {{ $rightTasks[$i]->student_sign }}
                            @endif
                        @endif
                    </td>
                    <td>
                        @if (isset($rightTasks[$i]) && !empty($rightTasks[$i]->instructor_sign))
                            @if (file_exists(public_path('storage/' . $rightTasks[$i]->instructor_sign)))
                                <img src="{{ public_path('storage/' . $rightTasks[$i]->instructor_sign) }}"
                                    alt="">
                            @else
                                {{ $rightTasks[$i]->instructor_sign }}
                            @endif
                        @endif
                    </td>
                </tr>
            @endfor
        </table>
    @endif

    <!-- 3 -->
    <table class="box">

        <tr>
            <td colspan="4"><strong>3. Check Type of Operation and Related Industry:</strong></td>
        </tr>
        <tr>

            @foreach ($MSHACheckboxFields->where('field', 2) as $location_a)
                <td>
                    @if ($loop->first)
                        <span class="type-cls">A.</span>
                    @endif
                    <span class="checkbox {{ $location_a_checked->contains($location_a->id) ? 'checked' : '' }}">
                    </span>
                    {{ $location_a->title }}
                </td>
            @endforeach
        </tr>
        <tr>
            @foreach ($MSHACheckboxFields->where('field', 3) as $industry_b)
                <td>
                    @if ($loop->first)
                        <span class="type-cls">B.</span>
                    @endif
                    <span
                        class="checkbox {{ $industry_b_checked->contains($industry_b->id) ? 'checked' : '' }}"></span>
                    {{ $industry_b->title }}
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
            <!-- <td class="line"></td> -->
        </tr>
        <tr>
            <td>
                <i><strong>{{ \Carbon\Carbon::parse($msha_data->training_requirements_completed_date)->format('M d, Y') }}</strong></i>
            </td>
            <td>
                <span class="checkbox {{ $msha_data->training_not_completed == 1 ? 'checked' : '' }} check-cls"></span>
                Check if not completed and go to item 5

            </td>
        <tr>
            <td> <span class="arrow"></span> If completed, go to item 6, below
            </td>
        </tr>

        </tr>
    </table>
    <hr class="thin">
    <!-- 5 -->



    @if ($field4Options->count() > 0)
        <table class="box subjects-cls">
            <tr>
                <td colspan="3"><strong>5. Check Subjects Completed (Use only for partially completed
                        training):</strong>
                </td>
            </tr>

            @foreach ($field4Options->chunk(2) as $row)
                <tr>
                    @foreach ($row as $subject)
                        <td>
                            <table class="check-subjects-box">
                                <tr>
                                    <td><span
                                            class="checkbox {{ $subject_checked->pluck('checkbox_id')->contains($subject->id) ? 'checked' : '' }}"></span>
                                    </td>
                                    <td>{{ $subject->title }}</td>
                                </tr>
                            </table>
                        </td>
                    @endforeach
                </tr>
            @endforeach
            @if ($field4Other && $subject_checked->where('checkbox_id', $field4Other->id)->first()?->other_text)
                <tr>
                    <td colspan="3">
                        <strong>Other (Specify)</strong>
                        <i><strong>{{ $subject_checked->where('checkbox_id', $field4Other->id)->first()->other_text ?? '' }}</strong></i>
                    </td>
                </tr>
            @endif
        </table>
    @endif
    <hr class="thin">
    <!-- 6 -->
    <table class="box sign-sec">
        <tr>
            <td style="border-right: 1px solid #000;width:50%; height:50px"><strong>6. False certification is punishable
                    under section 110(a)
                    and (f) of the Mine Act.</strong></td>
            <!-- <td><span>I certify that the above training has been completed <br>(Instructor Signature)</span> <br>
                <div class="logo-placeholder">
                    @if (!empty($msha_data->trainer_sign) && file_exists(public_path('storage/' . $msha_data->trainer_sign)))
<img src="{{ public_path('storage/' . $msha_data->trainer_sign) }}" alt="">
@endif
                </div>
            </td> -->
            <td>
                <div>
                    <span>I certify that the above training has been completed <br>(Signature of person responsible for
                        training) {{-- (Instructor Signature) --}}</span>
                </div>

                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <!-- Signature -->
                        <td width="30%" valign="top">
                            @if (!empty($msha_data->trainer_sign) && file_exists(public_path('storage/' . $msha_data->trainer_sign)))
                                <img src="{{ public_path('storage/' . $msha_data->trainer_sign) }}"
                                    alt="Instructor Signature" style=" max-height:45px;">
                            @endif
                        </td>



                        @php
                            $pdfInstructors = collect($instructors ?? [])
                                ->map(function ($instructor) {
                                    return [
                                        'name' => is_array($instructor)
                                            ? $instructor['name'] ?? ''
                                            : $instructor->name ?? '',
                                        'user_msha_id' => is_array($instructor)
                                            ? $instructor['user_msha_id'] ?? ''
                                            : $instructor->user_msha_id ?? '',
                                    ];
                                })
                                ->filter(fn($instructor) => filled($instructor['name']))
                                ->values();
                        @endphp


                        <!-- Trainer Details -->
                        @if ($pdfInstructors->isNotEmpty())
                            <td width="100%" valign="top" align="left"
                                style="padding-top:0px;padding-right:0px;padding-left:10px;margin-top: -10px; border-left: 1px solid #d6d6d6;font-size: 12px;">
                                @foreach ($pdfInstructors as $instructor)
                                    <span style="display: block;"><strong>{{ $instructor['name'] }}</strong> <br>
                                        @if (!empty($instructor['user_msha_id']))
                                            MSHA {{ $instructor['user_msha_id'] }}
                                        @endif
                                    </span>
                                @endforeach
                            </td>
                        @endif

                    </tr>
                </table>
            </td>
        </tr>
    </table>
    {{-- All Instructors --}}
    {{-- <table class="box sign-sec">
        @php
            $pdfInstructors = collect($instructors ?? [])
                ->map(function ($instructor) {
                    return [
                        'name' => is_array($instructor) ? $instructor['name'] ?? '' : $instructor->name ?? '',
                        'user_msha_id' => is_array($instructor)
                            ? $instructor['user_msha_id'] ?? ''
                            : $instructor->user_msha_id ?? '',
                    ];
                })
                ->filter(fn($instructor) => filled($instructor['name']))
                ->values();
        @endphp
        @if ($pdfInstructors->isNotEmpty())
            <tr>
                <td colspan="2"><strong>Instructors:</strong></td>
            </tr>
            @foreach ($pdfInstructors->chunk(2) as $rows)
                <tr>
                    @foreach ($rows as $instructor)
                        <td style="width: 50%;">
                            {{ $instructor['name'] }}
                            @if (!empty($instructor['user_msha_id']))
                                - MSHA {{ $instructor['user_msha_id'] }}
                            @endif
                        </td>
                    @endforeach
                    @if ($rows->count() === 1)
                        <td style="width: 50%;"></td>
                    @endif
                </tr>
            @endforeach
        @endif
    </table> --}}
    <hr class="thin">
    <!-- 7 -->
    <table class="box complete-cls">
        <tr>
            <td><strong>7. Mine Name, ID, and Location of Training:</strong></td>
        </tr>

        <tr>
            <td><i><strong>{{ $msha_data->mine_detail }}</strong></i></td>
        </tr>
        </tr>
    </table>
    <hr class="thin">


    <!-- 8 -->
    <table class="box sign-sec">
        <tr>
            <td style="border-right: 1px solid #000;width:50%; height:50px"><strong>8. Date</strong>
                <br>
                <span
                    class="date-cls"><i><strong>{{ \Carbon\Carbon::parse($msha_data->msha_learner_date)->format('M d, Y') }}</strong></i>
                </span>

            </td>
            <td><span>I verify that I have completed the above training <br> (Student Signature)</span>
                <br>
                <div class="logo-placeholder">
                    @if (!empty($msha_data->msha_learner_sign) && file_exists(public_path('storage/' . $msha_data->msha_learner_sign)))
                        <img src="{{ public_path('storage/' . $msha_data->msha_learner_sign) }}" alt="">
                    @endif
                </div>
            </td>
        </tr>

    </table>
    @if (false)
        {{-- Live Photo temporarily disabled in download PDF --}}
        <hr class="thin">
        <!-- 9 -->
        <table class="box complete-cls">
            <tr>
                <td><strong>9. Live photo:</strong></td><br>
            </tr>
            <tr>
                @if (!empty($msha_data->live_photo) && file_exists(public_path('storage/' . $msha_data->live_photo)))
                    <td>
                        <div style="width:132px; height:185px; object-fit: contain; margin-bottom: 20px;">
                            @if ($live_photo_image)
                                <img src="{{ $live_photo_image }}" alt=""
                                    style="max-width:100%; max-height: 170px; object-fit: contain;">
                            @endif
                            @if ($msha_data->geo_location)
                                <div style="margin-top: 7px; white-space: nowrap;">
                                    GEO Location: {{ $msha_data->geo_location }}
                                </div>
                            @endif
                        </div>
                    </td>
                @endif
            </tr>

        </table>
    @endif
    <hr class="thin">
    <!-- FOOTER -->
    <div class="footer">
        {{ $msha_form_setting->footer_title ?? '' }}<br>
        <!-- {{ $msha_form_setting->footer_description ?? '' }} -->
    </div>
    <script type="text/php">
        if (isset($pdf)) {
            $pdf->page_text(500, 820, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0,0,0));
        }
    </script>
</body>

</html>
