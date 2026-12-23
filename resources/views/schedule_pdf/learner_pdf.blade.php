<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8" />
    <title>Attendance Roster</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet" />
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            /* background: #E8EDF2; */
            color: #0F1923;
            font-size: 13px;
            line-height: 1.5;
        }

        /* ── PAGE ── */
        .page {
            width: 760px;
            margin: 20px auto 40px;
            background: #FFFFFF;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .08), 0 8px 32px rgba(0, 0, 0, .10);
        }

        @media print {
            body {
                background: none;
            }

            .print-btn {
                display: none;
            }

            .page {
                width: 100%;
                margin: 0;
                box-shadow: none;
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
            /*padding: 22px 20px 16px;*/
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
            border-bottom: 1.5px solid #DDE4EA;
            margin-bottom: 10px;
        }

        /* ── INFO TABLE ── */
        table.info {
            width: 100%;
            border-collapse: collapse;
            /*margin-bottom: 22px;
            border: 1px solid #DDE4EA;*/
        }

        table.info td {
            padding: 8px 12px;
            /*border: 1px solid #DDE4EA;*/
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
            border: 1px solid #DDE4EA;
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
            border-right: 1px solid rgba(255, 255, 255, 0.25);
        }

        table.att thead th:last-child {
            border-right: none;
        }

        table.att thead th.c {
            text-align: center;
        }

        table.att tbody tr {
            border-bottom: 1px solid #DDE4EA;
        }

        table.att tbody tr:last-child {
            border-bottom: none;
        }

        table.att tbody td {
            padding: 10px 12px;
            vertical-align: middle;
            border-right: 1px solid #DDE4EA;
        }

        table.att tbody td:last-child {
            border-right: none;
        }

        td.num {
            text-align: center;
            width: 38px;
            font-weight: 700;
            color: #2e3e51;
            font-size: 13px;
        }

        td.sig {
            width: 32%;
        }

        /* user table — table layout, no flex */
        table.utbl {
            border-collapse: collapse;
            width: 100%;
        }

        table.utbl td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }

        td.avcell {
            width: 48px;
            padding-right: 12px !important;
        }

        .av img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #eee;
            color: #000;
            font-size: 13px;
            text-align: center;
            line-height: 40px;
            display: block;
            vertical-align: middle;
        }

        .uname {
            font-size: 12.5px;
            color: #0F1923;
            display: block;
        }

        .uemail {
            font-size: 11px;
            color: #7A8F9E;
            margin-top: 1px;
            display: block;
        }

        .ubadge {
            display: inline-block;
            background: #EAF4FB;
            color: #1A6B9A;
            font-size: 9.5px;
            padding: 2px 9px;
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
            border: 1px solid #DDE4EA;
            border-top: none;
        }

        table.sigs td {
            width: 50%;
            padding: 0px 18px;
            border: 1px solid #DDE4EA;
            vertical-align: top;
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
            border-bottom: 1.5px solid #0F1923;
            width: 100%;
        }

        .sig-name {
            font-size: 10px;
            color: #7A8F9E;
            margin-top: 4px;
            display: block;
        }

        /* ── FOOTER ── */
        .footer {
            border-top: 3px solid #F4F7F9;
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
            border-bottom: 2px solid #c9242b;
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
            margin-bottom: 50px;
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
            margin-bottom: -2px;
            display: block;
            margin-right: -2px;
        }

        .header-sub td {
            border: 1px solid #DDE4EA;
        }

        .header-sub tr:last-child {
            border-bottom: 0;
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
                        <td>
                            <img src="{{ public_path('storage/company-logo/company_logo_1773906508.png') }}" alt="GrupoMexico ASARCO" />
                        </td>
                        <td class="header-sub">
                            <table class="info">
                                <tbody>
                                    <tr>
                                        <td class="lbl"><strong>Class Name:</strong> </td>
                                        <td class="val" colspan="3">HR - Onboarding Training - Environmental Services - Mar 26, 2026 - 08:00 AM&ndash;12:00 PM</td>
                                    </tr>
                                    <tr>
                                        <td class="lbl"><strong>Location</strong>:</td>
                                        <td class="val" colspan="3">Warehouse &ndash; PPE Training Corner</td>
                                    </tr>
                                    <tr>
                                        <td class="lbl"><strong>Date &amp; Time:</strong> </td>
                                        <td class="val" colspan="3">March 20, 2026 &mdash; 12:00 &ndash; 16:00</td>
                                    </tr>
                                    <tr>
                                        <td class="lbl"><strong>Duration:</strong></td>
                                        <td class="val" colspan="3">4 hours</td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!--
        <div class="title-block">
            <h1>Class Schedule Attendance Roster</h1>
            <p>Safety Support Hub – Training Record</p>
        </div>-->

        <div class="body">

            <!-- CLASS INFO -->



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

                        <tr>
                            <td class="num">1</td>
                            <td style="padding: 0;">
                                <table class="utbl">
                                    <tbody>
                                        <tr>
                                            <td class="avcell"><span class="av"><img src="http://192.168.0.115/asarco_smartlearn/public/storage/template-icon/icon_1768889814.jpg" alt=""></span></td>
                                            <td>
                                                <span class="uname">Bhavik Gondaliya</span>
                                                <span class="uemail">bhavikg.gc+13@gmail.com</span>
                                                <span class="ubadge d-none">Salaried Employees</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                            <td class="sig"></td>
                        </tr>

                        <tr>
                            <td class="num">2</td>
                            <td style="padding: 0;">
                                <table class="utbl">
                                    <tbody>
                                        <tr>
                                            <td class="avcell"><span class="av"><img src="http://192.168.0.115/asarco_smartlearn/public/storage/template-icon/icon_1768889814.jpg" alt=""></span></td>
                                            <td>
                                                <span class="uname">Bhavik Gondaliya</span>
                                                <span class="uemail">bhavikg.gc+13@gmail.com</span>
                                                <span class="ubadge d-none">Salaried Employees</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                            <td class="sig"></td>
                        </tr>

                        <tr>
                            <td class="num">3</td>
                            <td style="padding: 0;">
                                <table class="utbl">
                                    <tbody>
                                        <tr>
                                            <td class="avcell"><span class="av"><img src="http://192.168.0.115/asarco_smartlearn/public/storage/template-icon/icon_1768889814.jpg" alt=""></span></td>
                                            <td>
                                                <span class="uname">Bhavik Gondaliya</span>
                                                <span class="uemail">bhavikg.gc+13@gmail.com</span>
                                                <span class="ubadge d-none">Salaried Employees</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                            <td class="sig"></td>
                        </tr>



                    </tbody>
                </table>
            </div>

            <!-- INSTRUCTOR SIGNATURE -->
            <div class="sig-wrap">
                <div class="sig-bar"><strong>Instructors Signature</strong> </div>
                <table class="sigs">
                    <tr>
                        <td>
                            <table class="utbls instru-cls">
                                <tbody>
                                    <tr>
                                        <td class="avcell"><span class="av"><img src="http://192.168.0.115/asarco_smartlearn/public/storage/template-icon/icon_1768889814.jpg" alt=""></span></td>
                                        <td class="title-cls">
                                            <span class="uname">Bhavik Gondaliya</span>
                                            <span class="uemail">bhavikg.gc+13@gmail.com</span>

                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="sig-line"></div>
                            <span class="sig-name">Signature above</span>
                        </td>
                        <td>
                            <table class="utbls instru-cls">
                                <tbody>
                                    <tr>
                                        <td class="avcell"><span class="av"><img src="http://192.168.0.115/asarco_smartlearn/public/storage/template-icon/icon_1768889814.jpg" alt=""></span></td>
                                        <td class="title-cls">
                                            <span class="uname">Bhavik Gondaliya</span>
                                            <span class="uemail">bhavikg.gc+13@gmail.com</span>

                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="sig-line"></div>
                            <span class="sig-name">Signature above</span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <table class="utbls instru-cls">
                                <tbody>
                                    <tr>
                                        <td class="avcell"><span class="av"><img src="http://192.168.0.115/asarco_smartlearn/public/storage/template-icon/icon_1768889814.jpg" alt=""></span></td>
                                        <td class="title-cls">
                                            <span class="uname">Bhavik Gondaliya</span>
                                            <span class="uemail">bhavikg.gc+13@gmail.com</span>

                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="sig-line"></div>
                            <span class="sig-name">Signature above</span>
                        </td>
                        <td>
                            <table class="utbls instru-cls">
                                <tbody>
                                    <tr>
                                        <td class="avcell"><span class="av"><img src="http://192.168.0.115/asarco_smartlearn/public/storage/template-icon/icon_1768889814.jpg" alt=""></span></td>
                                        <td class="title-cls">
                                            <span class="uname">Bhavik Gondaliya</span>
                                            <span class="uemail">bhavikg.gc+13@gmail.com</span>

                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="sig-line"></div>
                            <span class="sig-name">Signature above</span>
                        </td>
                    </tr>

                </table>
            </div>

        </div><!-- body -->

        <!-- FOOTER -->
        <div class="footer">
            <p>This form must be signed by all attendees and returned to the Safety Clerk.<br>
                <strong>Safety Support Hub</strong> &nbsp;&nbsp;|&nbsp;&nbsp; Generated: March 19, 2026
            </p>
        </div>

    </div>
</body>

</html>