<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Learner Progress Report</title>
    <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('css/new-common.css?v-2') }}" rel="stylesheet">
    <link href="{{ asset('css/admin_style.css') }}" rel="stylesheet">
    <style>
        @media print {

            body {
                margin: 0;
                padding: 0;
                -webkit-print-color-adjust: exact;
                /* Chrome/Safari */
                print-color-adjust: exact;
            }

            .print-wrapper {
                padding: 0mm;
                /* REAL MARGIN for all pages */
                box-sizing: border-box;
            }

            .page-padding {
                padding: 10px 0;
                box-sizing: border-box;
                page-break-after: always;
            }

            .page-break {
                break-after: page;
                page-break-after: always;
            }
        }

        .page-break {
            break-after: page;
            page-break-after: always;
        }

        .learner-progress-page-sec {
            padding: 20px 20px 0px 20px;
        }

        h2 {
            margin-bottom: 10px;
        }

        h3 {
            margin-top: 10px;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }

        .chart-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            width: 100%;
            flex-wrap: wrap;
        }

        .chart-col {
            width: 100%;
            text-align: center;
        }

        .chart-col img {
            width: 290px;
            border: 2px solid #ccc;
            padding: 6px;
            background: #fafafa;
        }

        .chart-box {
            text-align: center;
            margin-bottom: 20px;
        }

        .chart-box-3 {
            text-align: center;
        }

        .chart-box-3 img {
            width: 80% !important;
        }

        .box-r-arrow {
            display: none;
        }

        .chart-box img {
            width: 100%;
            margin: 0 auto;
            border: 1px solid #ccc;
            padding: 6px;
            background: #fafafa;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 12px;
        }

        table td,
        table th {
            padding: 6px;
            border: 1px solid #666 !important;
            text-align: left;
        }

        table th {
            background: #eee;
        }

        .stats-box {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
        }

        .stat-item {
            padding: 10px;
            background: #f3f3f3;
            border: 1px solid #ccc;
            width: 30%;
            text-align: center;
            font-size: 14px;
        }

        .learner-listingpart table.dataTable {
            border-collapse: separate !important;
            background: #fff;
            border: 2px solid #eff0f1 !important;
            border-radius: 12px !important;
            border-spacing: 0;
            box-shadow: 0 1px 2px 0 rgba(16, 24, 40, .05);
            margin-top: 0px;
            font-size: 13px;
        }

        .learner-listingpart table.dataTable th {
            background-color: #545859 !important;
            color: #fff !important;
        }

        .learner-listingpart table.dataTable td,
        .learner-listingpart table.dataTable th {
            border: none !important;
        }

        .learner-listingpart table.dataTable td {
            background-color: transparent !important;
        }

        .learner-listingpart table.dataTable tr:nth-child(2n+1) {
            background-color: #f7f7f7 !important;
        }

        .learner-listingpart table.dataTable tr:nth-child(2n) {
            background-color: #fff !important;
        }

        .learner-perf .perf-grid table {
            border-collapse: separate !important;
            background: #fff;
            border: 2px solid #eff0f1 !important;
            border-radius: 12px !important;
            border-spacing: 0;
            box-shadow: 0 1px 2px 0 rgba(16, 24, 40, .05);
            font-size: 13px;
            margin-top: 0px;
        }

        .learner-perf .perf-grid table th {
            background-color: #545859 !important;
            color: #fff !important;
        }

        .learner-perf .perf-grid table td,
        .learner-perf .perf-grid table th {
            border: none !important;
        }

        .learner-perf .perf-grid table td {
            background-color: transparent !important;
        }

        .learner-perf .perf-grid table tr:nth-child(2n+1) {
            background-color: #f7f7f7 !important;
        }

        .learner-perf .perf-grid table tr:nth-child(2n) {
            background-color: #fff !important;
        }

        .learner-perf .perf-grid table th:first-child {
            border-radius: 10px 0px 0px 0px;
        }

        .learner-perf .perf-grid table th:last-child {
            border-radius: 0px 10px 0px 0px;
        }

        .learner-progress-page-sec .learner-chart-2,
        .learner-progress-page-sec .learner-chart-3 {
            margin-top: 0px;
        }


        .learner-pro-rep .boxicon-round-cor {
            flex-shrink: 0;
        }

        .coun-title-main h3 {
            margin-top: 0px;
            color: #fff;
        }

        .box-sib-title {
            color: #fff;
        }

        .box-r-arrow {
            color: #fff;
        }

        .orange-gred-bg {
            background: #333333;
        }

        .orange-gred-bg .boxicon-round-cor i {
            color: #333333;
        }

        .blue-gred-bg {
            background: #ffc700;
        }

        .blue-gred-bg .boxicon-round-cor i {
            color: #ffc700;
        }

        .black-gred-bg {
            background: #ff953a;
        }


        .learner-pro-rep table {
            border: none !important;
            margin-top: 0;
        }

        .learner-pro-rep table td,
        .learner-pro-rep table th {
            border: none !important;
        }

        .learner-chart-1 img,
        .learner-chart-2 img {
            border-radius: 12px;
        }

        .main-boxbg {
            min-height: inherit;
            padding: 10px;
            gap: 12px;
        }

        .coun-title-main h3 {
            font-size: 18px;
        }

        .box-sib-title {
            font-size: 14px;
        }

        .boxicon-round-cor {
            width: 40px;
            height: 40px;
        }

        .boxicon-round-cor i {
            font-size: 20px;
        }

        h2 {
            font-size: 22px;
        }

        .performers-sec {
            margin: 0px;
        }

        .learner-perf {
            margin-bottom: 30px;
        }

        .lear-prog-table {
            margin-left: -6px;
            margin-right: -6px;
        }

        .filters_Applied {
            padding-bottom: 3px;
            border-bottom: none;
        }


        .learner-perf.company-wise-table .perf-grid table th {
            background-color: #eff6ff;
            color: #000;
        }

        .learner-perf.company-wise-table .perf-grid table tr:nth-child(2n+1) {
            background-color: #fff !important;
        }

        .learner-perf.company-wise-table .perf-grid table tr td {
            border-bottom: 1px solid #e8edf3 !important;
        }

        .learner-perf.company-wise-table .perf-grid table tr:last-child td {
            border-bottom: none;
        }

        .learner-perf.company-wise-table .perf-grid table {
            border: 2px solid #e8edf3 !important;
        }


        .learner-perf.company-wise-table .perf-grid table th {
            background-color: #eff6ff;
            color: #000;
        }

        .learner-perf.company-wise-table .perf-grid table tr:nth-child(2n+1) {
            background-color: #fff !important;
        }

        .learner-perf.company-wise-table .perf-grid table tr:last-child td {
            border-bottom: none;
        }

        .learner-perf.company-wise-table .perf-grid table tr td {
            border-bottom: 2px solid #e8edf3 !important;
        }

        .learner-perf.company-wise-table .perf-grid table {
            border: 2px solid #e8edf3 !important;
        }

        .chart-main-title p {
            margin-bottom: 0px;
            line-height: normal;
        }

        .chart-main-title {
            margin-bottom: 15px !important;
        }

        .flex-dir {
            flex-direction: column;
            gap: 0 20px;
        }

        .multy-chart-sec {
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 0px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .multy-chart-sec:last-child {
            margin-bottom: 0px;
        }

        .learner-pro-rep {
            margin-bottom: 20px;
        }

        .learner-progress-page-sec .learner-pro-rep .note-box {
            margin-top: 5px;
            margin-bottom: 6px;
        }
    </style>
</head>

<body>
    <div class="learner-progress-page-sec">
        <div class="learner-pro-rep">
            <h2>Learner Progress Detailed Report</h2>
            <div class="note-box">
                Filters applied: {{ $filter_date_range }} • Company: {{ $filter_company_name }} • Learner Type:
                {{ $filter_learner_type }}
            </div>
            <div class="lear-prog-table">
                <table>
                    <tr>
                        <td>
                            <div class="dash-top-boxs">
                                <div class="main-boxbg orange-gred-bg">
                                    <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                                    <div class="boxicon-round-cor"><i class="ti ti-user"></i></div>
                                    <div class="coun-title-main">
                                        <h3>{{ $active_learners_count }}</h3>
                                        <div class="box-sib-title">Active Learners</div>
                                        {{-- <span class="greentext">↑ 12% from last month</span> --}}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="dash-top-boxs">
                                <div class="main-boxbg blue-gred-bg">
                                    <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                                    <div class="boxicon-round-cor"><i class="ti ti-user-exclamation"></i></div>
                                    <div class="coun-title-main">
                                        <h3>{{ $inactive_learners_count }}</h3>
                                        <div class="box-sib-title">Inactive Learners</div>
                                        {{-- <span class="redtext">↑ 5% from last month</span> --}}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="dash-top-boxs">
                                <div class="main-boxbg black-gred-bg">
                                    <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                                    <div class="boxicon-round-cor"><i class="ti ti-clock"></i></div>
                                    <div class="coun-title-main">
                                        <!-- Count needs to be change based on learning path -->
                                        <h3>{{ $average_learning_time }}h</h3>
                                        <div class="box-sib-title">Avg Learning Time</div>
                                        {{-- <span class="greentext">↑ 0.5h from last month</span> --}}
                                    </div>
                                </div>
                            </div>

                        </td>
                    </tr>
                </table>
            </div>
        </div>


        <div class="section">

            <div class="chart-row flex-dir">
                <div class="multy-chart-sec">
                    <div class="chart-main-title">
                        <h3 class="chart-title">Active vs Inactive Learners</h3>
                        <p class="chart-sub">Current learner status distribution</p>
                    </div>
                    <div class="chart-col learner-chart-1">
                        <img src="{{ $charts['chart1'] ?? '' }}" alt="Chart 1">
                    </div>
                </div>
                <div class="multy-chart-sec">
                    <div class="chart-main-title">
                        <h3 class="chart-title">Average Spent Time by Learner Type</h3>
                        <p class="chart-sub">Compare learning efficiency across different learner types</p>
                    </div>
                    <div class="chart-col learner-chart-2">
                        <img src="{{ $charts['avgChart'] ?? '' }}" alt="Average Time Chart">
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== CHART 2 — BAR ===================== -->
        <div class="section learner-chart-3 page-padding">
            <div class="chart-main-title">
                <h3 class="chart-title">Enrollments by Company</h3>
                <p class="chart-sub">Top companies by learner count</p>
            </div>

            <div class="chart-box chart-box-3">
                <img src="{{ $charts['chart2'] ?? '' }}" alt="Chart 2">
            </div>
        </div>




        <!-- =========================== CHART 4 — ACTIVITY TREND============================ -->
        <div class="section learner-chart-4 page-padding">
            <div class="chart-main-title">
                <h3 class="chart-title">Learner Activity Trend (Last 30 Days)</h3>
                <p class="chart-sub">Daily active learners over the past 30 days</p>
            </div>

            <div class="chart-box">
                <img src="{{ $charts['activityChart'] ?? '' }}" alt="Activity Trend Chart">
            </div>
        </div>

        <!-- =========================== TOP PERFORMERS TABLE   ============================ -->
        <div class="section learner-listingpart page-padding">

            <div class="performers-sec learner-performers">
                <div class="chart-main-title">
                    <h3 class="chart-title">Top Performers Leaderboard</h3>
                    <p class="chart-sub">Based on completion rate, quiz scores, and engagement</p>
                </div>
                {!! $leaderboard_html !!}

            </div>
        </div>

        <!-- =========================== COMPANY WISE PERFORMANCE ============================ -->
        <section class="learner-perf company-wise-table page-padding">
            <div class="chart-main-title">
                <h3 class="chart-title">Company-wise Performance Breakdown</h3>
                <p class="chart-sub">Detailed metrics by organization</p>
            </div>

            <div id="loading-indicator" style="text-align: center;    position: relative;display:none;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            <div class="perf-grid" id="company-performance-section">
                <table>
                    <!--  <thead>
                        <tr>
                            <th>Company</th>
                            <th>Total Learners</th>
                            <th>Completion %</th>
                            <th>Avg Time (hrs)</th>
                            <th>Avg Quiz Score</th>
                        </tr>
                    </thead> -->

                    <tbody>
                        @foreach ($company_wise_learners as $item)
                            <tr>
                                <td>{{ $item->company_name }}</td>
                                <td>{{ $item->total_learners }}</td>
                                <td>{{ $item->completion_percentage }}</td>
                                <td>{{ $item->avg_time_hours }}</td>
                                <td>{{ $item->avg_quiz_score }}</td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
                @if (!count($company_wise_learners))
                    <div class="text-center w-100 p-2"><img src="{{ asset(Config::get('custom.no_data_image')) }}" />
                    </div>
                    <div class="text-center w-100 p-2 message-text">No Data Found.</div>
                @endif

            </div>
        </section>

    </div>
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            exportReport();

        })

        function exportReport() {
            /*  alert('📥 Exporting Learner Progress & Engagement Report...\n\nThis would generate:\n• PDF with all visualizations\n• Excel with detailed learner data\n• At-risk learner list\n• Top performer profiles\n• Company breakdown'); */
            window.print();
            // Close after printing
            window.onafterprint = function() {
                window.close();
            };
        }
    </script>

</body>


</html>
