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
            position: relative;border-radius: 2px;
        }

        .checkbox.checked::after {
            content: "";
            position: absolute;
            left: 5px;
            top: -1px;
            width: 3px;border-radius: 2px;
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
            height: 20px;
        }

        i {
            margin-top: 6px !important;
            display: block;font-size: 14px;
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
            width: 40px;

            height: auto;
            margin: 20px 10px 0 0;

            object-fit: contain;
            /* display: block; */

        }
        .complete-cls i{margin-top: 0 !important;}
    </style>
</head>

<body>

    <table>
        <!-- HEADER -->
        <tr>
            <td class="header-left">
                Mine Safety & Health Administration<br>
                <span class="header-title">Certificate of Training</span>
            </td>
            <td style="text-align:right;">
                <div class="logo-placeholder"><img src="{{ public_path('images/logo-msha.png') }}" alt="">
                </div>
                <div style="font-size:11px; margin-top:4px;">OMB Control Number 1219-0009, Approval Expires 5/31/2027</div>
            </td>
        </tr>

    </table>
    <hr class="thin">
    <table>

        <tr>
            <td class="certif-cls">This certificate is required under the Federal Mine Safety and Health Act of 1977 (Mine Act), Pub. L. 95-164 (Nov. 9, 1977), as amended. Failure to comply may result in penalties and other sanctions as provided by sections 108 and 110 of the Mine Act.</td>
        </tr>
    </table>

    <hr class="thin">

    <!-- Issue Certificate Row -->
    <table>
        <tr>
            <td style="display: flex;     border-right: 1px solid #000;">
                <span class="arrow"></span> Issue Certificate immediately <br> upon Completion of Training
            </td>
            <td>
                Serial Number (for operator's use) <br>
                <i><strong>1234679</strong></i>

            </td>
        </tr>
    </table>

    <hr class="thin">

    <!-- 1 -->
    <table class="box">
        <tr>
            <td><strong>1. Print Full Name of Person Trained (first, middle, last)</strong> <br>
                <i><strong> Employe Name</strong></i>

            </td>
        </tr>

    </table>
    <hr class="thin">
    <!-- 2 -->
    <table class="box">
        <tr>
            <td colspan="6"><strong>2. Check Type of Approved Training Received:</strong></td>
        </tr>
        <tr>
            <td><span class="checkbox checked"></span> Annual Refresher</td>
            <td><span class="checkbox"></span> Experienced Miner</td>
            <td><span class="checkbox"></span> Hazard Training</td>
        </tr>
        <tr>
            <td><span class="checkbox"></span> New Task</td>
            <td><span class="checkbox"></span> New Miner</td>
            <td><span class="checkbox"></span> Other (Specify)</td>
        </tr>

    </table>
    <table class="table-sec">
        <tr>
            <th>Date</th>
            <th>Task</th>
            <th>Initials</th>
            <th>Date</th>
            <th>Task</th>
            <th>Initials</th>
        </tr>
        <tr>
            <td>2025-12-23</td>
            <td>Approved Training </td>
            <td>
                <img src="{{ public_path('images/logo-msha.png') }}" alt="">
                <img src="{{ public_path('images/logo-msha.png') }}" alt="">

            </td>
            <td>2025-12-23</td>
            <td>Approved Training</td>
            <td>
                <img src="{{ public_path('images/logo-msha.png') }}" alt="">
                <img src="{{ public_path('images/logo-msha.png') }}" alt="">

            </td>
        </tr>
        <tr style="height:40px;">
            <td>2025-12-23</td>
            <td>Approved Training</td>
            <td>
                <img src="{{ public_path('images/logo-msha.png') }}" alt="">
                <img src="{{ public_path('images/logo-msha.png') }}" alt="">

            </td>
            <td>2025-12-23</td>
            <td>Approved Training</td>
            <td>
                <img src="{{ public_path('images/logo-msha.png') }}" alt="">
                <img src="{{ public_path('images/logo-msha.png') }}" alt="">

            </td>
        </tr>
        <tr style="height:40px;">
            <td>2025-12-23</td>
            <td>Approved Training</td>
            <td>
                <img src="{{ public_path('images/logo-msha.png') }}" alt="">
                <img src="{{ public_path('images/logo-msha.png') }}" alt="">

            </td>
            <td>2025-12-23</td>
            <td>Approved Training</td>
            <td>
                <img src="{{ public_path('images/logo-msha.png') }}" alt="">
                <img src="{{ public_path('images/logo-msha.png') }}" alt="">

            </td>
        </tr>
        <tr style="height:40px;">
            <td>2025-12-23</td>
            <td>Approved Training</td>
            <td>
                <img src="{{ public_path('images/logo-msha.png') }}" alt="">
                <img src="{{ public_path('images/logo-msha.png') }}" alt="">

            </td>
            <td>2025-12-23</td>
            <td>Approved Training</td>
            <td>
                <img src="{{ public_path('images/logo-msha.png') }}" alt="">
                <img src="{{ public_path('images/logo-msha.png') }}" alt="">

            </td>
        </tr>

    </table>

    <!-- 3 -->
    <table class="box">
        <tr>
            <td colspan="4"><strong>3. Check Type of Operation and Related Industry:</strong></td>
        </tr>
        <tr>

            <td><span class="type-cls">A.</span><span class="checkbox"></span> Surface</td>
            <td><span class="checkbox checked"></span> Construction</td>
            <td><span class="checkbox"></span> Underground</td>
            <td><span class="checkbox"></span> Shaft & Slope</td>
        </tr>
        <tr>
            <td><span class="type-cls">B.</span><span class="checkbox"></span> Coal</td>
            <td><span class="checkbox"></span> Metal</td>
            <td><span class="checkbox"></span> Nonmetal</td>
            <td></td>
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
                <i><strong>2025-12-31</strong></i>
            </td>
            <td>
                <span class="checkbox checked check-cls"></span> Check if not completed and go to item 5

            </td>
        <tr>
            <td> <span class="arrow"></span> If completed, go to item 6, below
            </td>
        </tr>

        </tr>
    </table>
    <hr class="thin">
    <!-- 5 -->
    <table class="box">
        <tr>
            <td colspan="3"><strong>5. Check Subjects Completed (Use only for partially completed training):</strong></td>
        </tr>
        <tr>
            <td><span class="checkbox checked"></span> Introduction to Work Environment</td>
            <td><span class="checkbox"></span> Roof/Ground Control</td>
            <td><span class="checkbox"></span> Health</td>
        </tr>
        <tr>
            <td><span class="checkbox"></span> Hazard Recognition</td>
            <td><span class="checkbox"></span> Mine Map, Escape...</td>
            <td><span class="checkbox"></span> Electrical Hazards</td>
        </tr>
        <tr>
            <td><span class="checkbox"></span> Emergency Medical Procedures</td>
            <td><span class="checkbox"></span> Cleanup, Rock Dusting</td>
            <td><span class="checkbox"></span> First Aid</td>
        </tr>
        <tr>
            <td><span class="checkbox"></span> H&S Aspects of Tasks Assigned</td>
            <td><span class="checkbox"></span> Mandatory Safety Standards</td>
            <td><span class="checkbox"></span> Mine Gases</td>
        </tr>
        <tr>
            <td><span class="checkbox"></span> Statutory Rights of Miners</td>
            <td><span class="checkbox"></span> Authority & Supervisors</td>
            <td><span class="checkbox"></span> Explosives</td>
        </tr>
        <tr>
            <td><span class="checkbox"></span> Self-Rescue Devices</td>
            <td><span class="checkbox"></span> Prevention of Accidents</td>
            <td><span class="checkbox"></span> Other (Specify)</td>
        </tr>
    </table>
    <hr class="thin">
    <!-- 6 -->
    <table class="box sign-sec">
        <tr>
            <td style="border-right: 1px solid #000;width:50%; height:50px"><strong>6. False certification is punishable under section 110(a)
                    and (f) of the Mine Act.</strong></td>
            <td><span>I certify that the above training has been completed <br>(Instructor Signature)</span> <br>
                <div class="logo-placeholder"><img src="{{ public_path('images/logo-msha.png') }}" alt="">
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
            <td><i><strong>Name, ID, and Location of Training</strong></i></td>
        </tr>
    </table>
    <hr class="thin">
    <!-- 8 -->
    <table class="box sign-sec">
        <tr>
            <td style="border-right: 1px solid #000;width:50%; height:50px"><strong>8. Date</strong>
                <br>
                <span class="date-cls"><i><strong>2025-12-11</strong></i> </span>

            </td>
            <td><span>I verify that I have completed the above training <br> (Student Signature)</span>
                <br>
                <div class="logo-placeholder"><img src="{{ public_path('images/logo-msha.png') }}" alt="">
                </div>
            </td>
        </tr>

    </table>
    <hr class="thin">
    <!-- FOOTER -->
    <div class="footer">
        Page 1 of 4<br>
        MSHA Form 5000-23<br>
        (Rev.) September 2024<br>
        Previous editions are obsolete
    </div>

</body>

</html>
