@extends('layouts.module')

@section('custom_style')
@endsection
@section('title')
    {{ $page_title }}
@endsection

@section('content')
    <div class="learner-progress-page-sec">
        <div class="dashboard-big-box learner-form-sec">
            <div class="fillter-add-row common-wrap-box">
                <form id="filterForm" method="POST" action="{{ route('graphs.learner-progress.index') }}">
                    @csrf
                    <div class="fil-left-col">
                        <div class="fil-exp-btns">
                            <div class="all-filter-group">
                                <label><i class="ti ti-adjustments"></i> Filter by Range</label>
                                <input type="text" name="filter_date" id="filter_date" class="form-control rangepicker"
                                    placeholder="Select Date Range" autocomplete="off"
                                    value="{{ request()->filter_date ?? '' }}" />

                            </div>
                            <div class="all-filter-group">
                                <label><i class="ti ti-adjustments"></i> Filter by Company</label>
                                <select name="filter_company" id="filter_company" class="form-control select2"
                                    data-placeholder="Select Groups">
                                    <option value="0">All Company</option>
                                    @foreach ($companies as $company)
                                        <option value="{{ $company->id }}"
                                            @if (request()->filter_company == $company->id) selected @endif>
                                            {{ $company->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="all-filter-group">
                                <label><i class="ti ti-adjustments"></i> Filter by Type</label>
                                <select name="filter_learner_type" id="filter_learner_type" class="form-control select2"
                                    data-placeholder="Select Type">
                                    <option value="all">All Type</option>
                                    <option value="0" @if (request()->filter_learner_type == '0') selected @endif>External Contractors
                                    </option>
                                    <option value="1" @if (request()->filter_learner_type == '1') selected @endif>Salaried
                                        Employees
                                    </option>
                                    <option value="2" @if (request()->filter_learner_type == '2') selected @endif>Hourly Employee
                                    </option>
                                    <option value="3" @if (request()->filter_learner_type == '3') selected @endif>Internal Contractors
                                    </option>
                                </select>
                            </div>

                            {{-- <div class="all-filter-group">
                                <label><i class="ti ti-adjustments"></i> Filter by Status</label>
                                <select name="filter_status" id="filter_status" class="form-control select2"
                                    data-placeholder="Select Status">
                                    <option value="all">Status</option>
                                    <option value="1" @if (request()->filter_status == '1') selected @endif>Active</option>
                                    <option value="0" @if (request()->filter_status == '0') selected @endif>Inactive
                                    </option>

                                </select>
                            </div> --}}

                        </div>
                    </div>
                    <div class="fil-right-col">
                        <div class="fil-exp-btns">

                            <button type="submit" class="table-sm-btn big-btn bluebg"><i
                                    class="ti ti-search"></i>Apply</button>
                            <a href="{{ route('graphs.learner-progress.index') }}" class="table-sm-btn big-btn graybg"><i
                                    class="ti ti-trash"></i>Clear</a>
                            <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i
                                    class="ti ti-file-export"></i> Export</button>
                        </div>
                    </div>
                    <div class="filters_Applied">
                        <div class="note-box">
                            Filters applied: {{ $filter_date_range }} • Company: {{ $filter_company_name }} • Learner Type:
                            {{ $filter_learner_type }}
                        </div>
                    </div>
                </form>
            </div>

            <div class="row">
                <div class="col-md-6 col-lg-4">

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
                </div>
                <div class="col-md-6 col-lg-4">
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
                </div>
                <div class="col-md-6 col-lg-4">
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
                </div>

            </div>
        </div>

        <div class="chart-sec learner-chart-1">

            <div class="row">

                <div class="col-md-6 col-lg-6">
                    <div class="chart-box lms-learner-chart-1">
                        <h3 class="chart-title">Active vs Inactive Learners</h3>
                        <p class="chart-sub">Current learner status distribution</p>
                        {{-- <div class="note-box"><strong>Note:</strong> The date filter will be applied according to the
                            learner’s account creation date.
                        </div> --}}
                        <hr style="border:0;border-top:1px solid #e5e8ec;margin-bottom:20px;">

                        <canvas id="chart1"></canvas>

                        <div class="legend-row">
                            <div class="legend-item">
                                <span class="legend-color" style="background:#16865a;"></span> Active
                            </div>
                            <div class="legend-item">
                                <span class="legend-color" style="background:#9da7b7;"></span> Inactive
                            </div>
                            {{-- <div class="legend-item">
                             <span class="legend-color" style="background:#f4a100;"></span> At Risk
                         </div> --}}
                        </div>

                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="chart-box leaner-cls lms-learner-chart-2">
                        <h3 class="chart-title">Average Spent Time by Learner Type</h3>
                        <p class="chart-sub">Compare learning efficiency across different learner types</p>
                        {{-- <div class="note-box"> <strong>Note:</strong> The date filter will be applied based on the
                            activity’s creation date.
                        </div> --}}
                        <hr style="border:0;border-top:1px solid #e5e8ec;">

                        <canvas id="avgChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="chart-sec learner-chart-2">

            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="chart-box">
                        <h3 class="chart-title">Enrollment by Company</h3>
                        <p class="chart-sub">Top companies by learner count</p>
                        {{-- <div class="note-box"><strong>Note:</strong> The date filter will be applied according to the
                            learner’s account creation date. --}}
                        <hr style="border:0;border-top:1px solid #e5e8ec;margin-bottom:20px;">

                        {{-- <canvas id="chart2"></canvas> --}}
                        <canvas id="chart2" width="1200" height="600"></canvas>

                    </div>
                </div>

            </div>
        </div>
        <div class="chart-sec learner-chart-3">

            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="chart-box">
                        <h3 class="chart-title">Learner Activity Trends</h3>
                        <p class="chart-sub">Daily active learners over the past 30 days</p>
                        {{-- <div class="note-box"><strong>Note:</strong> The date filter will not affect this graph because it
                            always displays data for the last 30 days.</div> --}}
                        <hr style="border:0;border-top:1px solid #e5e8ec;margin-bottom:20px;">

                        <canvas id="activityChart" height="160"></canvas>
                    </div>
                </div>
            </div>
        </div>



        <section class="perf-wrap learner-perf">
            <div class="">
                <h3 class="chart-title">Top Performers Leaderboard</h3>
                <p class="chart-sub">Based on completion rate, quiz scores, and engagement</p>
                {{-- <div class="note-box"><strong>Note:</strong> The date filter does not impact this graph, as it presents the
                    top 10 learners overall.</div> --}}
                <div id="leaderboardSection"
                    class="commontable tablesection invoice-table table-responsive oddeven-table camp-tab-dark-color notification-page-table perfomance-cls ">
                    <table class="table dataTable dtr-inline" id="course">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>User</th>
                                <th>Details</th>
                                <th>Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 1; @endphp
                            @foreach ($top_learners as $index => $learner)
                                <!-- Row 1 -->
                                <tr>
                                    <td class="rank">{{ $i++ }}</td>
                                    <td>
                                        <div class="row-flex">
                                            <img class="avatar"
                                                src="{{ getProfileImage($learner->profile_path, $learner->name) }}"
                                                alt="{{ $learner->name }}">
                                            {{-- <div class="avatar" style="background:#3b82f6;">AF</div> --}}
                                            {{ $learner->name }}
                                        </div>
                                    </td>
                                    <td class="subtext">
                                        {{ $learner->company_name ? $learner->company_name . '•' : '' }}
                                        {{ $learner->completed_courses . '/' . $learner->total_courses }} courses completed
                                        •
                                        {{ $learner->spend_time }}h
                                    </td>
                                    <td class="score">{{ $learner->average_score }}%</td>
                                </tr>
                            @endforeach


                        </tbody>
                    </table>
                    @if ($top_learners->isEmpty())
                        <div class="text-center w-100 p-2"><img src="{{ asset(Config::get('custom.no_data_image')) }}" />
                        </div>
                        <div class="text-center w-100 p-2 message-text">No Data Found.</div>
                    @endif
                </div>
            </div>
        </section>

        <section class="perf-wrap learner-perf">
            <h3 class="chart-title">Company-wise Performance Breakdown</h3>
            <p class="chart-sub">Detailed metrics by organization</p>
            {{-- <div class="note-box"><strong>Note:</strong> The date filter will be applied according to the learner’s account
                creation date.</div> --}}

            <div id="loading-indicator" style="text-align: center;    position: relative;display:none;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            <div class="perf-grid" id="company-performance-section">
                @include('graphs.company_performance', [
                    'company_wise_learners' => $company_wise_learners,
                ])


            </div>
        </section>
    </div>
@endsection
@section('script')
    <script src="{{ asset('js/chart.js') }}"></script>
    <script>
        $('.rangepicker').flatpickr({
            mode: "range",
            disableMobile: true,
            //  dateFormat: "Y-m", // backend value (2025-12)
        })

        $(document).on('click', '#company-performance-section .pagination a', function(e) {
            e.preventDefault();

            let url = $(this).attr('href');

            $.ajax({
                url: url,
                type: 'GET',
                beforeSend: function() {
                    $('#company-performance-section').css('opacity', '0.5');
                    $('#loading-indicator').show();
                },
                success: function(data) {
                    $('#company-performance-section').html($(data).find('#company-performance-section')
                        .html());
                },
                complete: function() {
                    $('#company-performance-section').css('opacity', '1');
                    $('#loading-indicator').hide();
                }
            });
        });

        const ctx = document.getElementById('avgChart');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['External Contractor', 'Employee'],
                datasets: [{
                    label: 'Hours',
                    data: [{{ $contractor_avg_learning_time }}, {{ $employee_avg_learning_time }}],
                    borderRadius: 12,
                    backgroundColor: [
                        'rgba(80, 134, 239, 1)', // blue
                        'rgba(22, 134, 90, 1)' // green
                    ],
                    hoverBackgroundColor: [
                        'rgba(37, 119, 232, 1)',
                        'rgba(75, 192, 150, 1)'
                    ],
                    barPercentage: 0.5,
                    categoryPercentage: 0.5
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: {

                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Hours',
                            font: {
                                size: 14
                            }
                        },
                        grid: {
                            color: '#f0f0f0'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
    <script>
        //  const labels = [
        //      "Day 1", "Day 2", "Day 3", "Day 4", "Day 5", "Day 6", "Day 7", "Day 8", "Day 9", "Day 10",
        //      "Day 11", "Day 12", "Day 13", "Day 14", "Day 15", "Day 16", "Day 17", "Day 18", "Day 19", "Day 20",
        //      "Day 21", "Day 22", "Day 23", "Day 24", "Day 25", "Day 26", "Day 27", "Day 28", "Day 29", "Day 30"
        //  ];

        //  const values = [
        //      520, 535, 548, 542, 558, 565, 572, 568, 580, 575,
        //      590, 585, 595, 600, 605, 610, 615, 620, 625, 630,
        //      635, 640, 645, 650, 655, 660, 665, 670, 675, 690
        //  ];

        new Chart(document.getElementById("activityChart"), {
            type: "line",
            data: {
                labels: {!! json_encode($dates) !!},
                datasets: [{
                    label: "Active Learners",
                    data: {!! json_encode($activeCounts) !!},
                    borderColor: "#ef8a17",
                    backgroundColor: "#fff1df",
                    fill: true,
                    tension: 0.35, // curve smoothness
                    borderWidth: 2,
                    pointRadius: 4,
                    pointBackgroundColor: "#ef8a17",
                    pointBorderColor: "#ef8a17",
                    pointHoverRadius: 5
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        //  suggestedMin: 520,
                        //  suggestedMax: 700,
                        grid: {
                            color: "rgba(0,0,0,0.06)"
                        },
                        ticks: {
                            color: "#444"
                        }
                    },
                    x: {
                        grid: {
                            color: "rgba(0,0,0,0.04)"
                        },
                        ticks: {
                            maxRotation: 80,
                            minRotation: 80
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: true
                    }
                }
            }
        });

        /* ---------------- Doughnut Chart ---------------- */
        new Chart(document.getElementById("chart1"), {
            type: "doughnut",
            data: {
                labels: ["Active", "Inactive"],
                datasets: [{
                    data: [{{ $active_learners_count }}, {{ $inactive_learners_count }}],
                    backgroundColor: ["#16865a", "#abb3c0"],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: "70%",
                plugins: {
                    legend: {
                        display: false
                    }
                },
            }
        });

        /* ---------------- Bar Chart ---------------- */
        // new Chart(document.getElementById("chart2"), {
        //     type: "bar",
        //     data: {
        //         labels: {!! json_encode($company_names) !!},
        //         datasets: [{
        //             data: {!! json_encode($company_counts) !!},
        //             backgroundColor: [
        //                 "#4285F4",
        //                 "#34A853",
        //                 "#F4B400",
        //                 "#EA4335",
        //                 "#A142F4",
        //                 "#20B8E3",
        //                 "#9AA0A6"
        //             ],
        //             borderRadius: 6
        //         }]
        //     },
        //     options: {
        //         indexAxis: 'y', // Makes it horizontal
        //         scales: {
        //             y: {
        //                 beginAtZero: true
        //             }
        //         },
        //         plugins: {
        //             legend: {
        //                 display: false
        //             }
        //         }
        //     }
        // });

        const ctx1 = document.getElementById("chart2");
        const dpr = window.devicePixelRatio || 1;

        ctx1.width = ctx1.offsetWidth * dpr;

        const labels = {!! json_encode($company_names) !!};

        let dynamicHeight = labels.length * 20;
        ctx1.height = Math.max(dynamicHeight, 150); // 👈 Minimum height for 1–5 companies

        ctx1.getContext("2d").scale(dpr, dpr);


        new Chart(ctx1, {
            type: "bar",
            data: {
                labels: {!! json_encode($company_names) !!},
                datasets: [{
                    data: {!! json_encode($company_counts) !!},
                    maxBarThickness: 8,
                    backgroundColor: [
                        "#2576e8", /* blue */
                        "#228d62", /* green */
                        "#f39527", /* yellow */
                        "#ec263b", /* red */
                        "#a05ee0", /* violet */
                        "#20B8E3", /* light blue */
                        "#9da7b7" /* grey */
                    ],
                    borderRadius: 6
                }]
            },
            options: {
                indexAxis: 'y',
                scales: {
                    x: { //  VALUE axis for horizontal bar
                        beginAtZero: true,
                        ticks: {
                            precision: 0, //  no decimals
                            stepSize: 1 // 1,2,3,4 only
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            autoSkip: false, // Show all labels
                            maxRotation: 0, // No rotation
                            minRotation: 0,
                            callback: function(value, index, ticks) {
                                const label = this.getLabelForValue(value);
                                return label.length > 30 ? label.substring(0, 30) + '…' : label;
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        function convertChartsToImages() {

            let charts = ['chart1', 'chart2', 'avgChart', 'activityChart'];
            let images = {};

            charts.forEach(id => {
                let canvas = document.getElementById(id);
                if (canvas) {
                    images[id] = canvas.toDataURL("image/png");
                }
            });

            return images;
        }

        function convertChartsToImagesHD() {

            let charts = ['chart1', 'chart2', 'avgChart', 'activityChart'];
            let images = {};
            charts.forEach(id => {
                let canvas = document.getElementById(id);
                if (canvas) {
                    // Create a temporary higher resolution canvas
                    let scale = 2; // 2-4 is good for HD
                    let w = canvas.width;
                    let h = canvas.height;

                    let tempCanvas = document.createElement("canvas");
                    tempCanvas.width = w * scale;
                    tempCanvas.height = h * scale;

                    let ctx = tempCanvas.getContext("2d");
                    ctx.scale(scale, scale);
                    ctx.drawImage(canvas, 0, 0, w, h);

                    // Convert to base64 PNG
                    images[id] = tempCanvas.toDataURL("image/png");
                }
            });

            return images;
        }
        $('#exportExcel').on('click', function(e) {
            e.preventDefault();
            const newWin = window.open('', 'printWindow');

            let images = convertChartsToImages(); // <-- now it returns data

            let form = $('<form>', {
                method: 'POST',
                action: '{{ route('graphs.learner-progress.export') }}',
                target: 'printWindow'
            });

            // Add CSRF
            form.append('<input type="hidden" name="_token" value="{{ csrf_token() }}">');

            // Add chart images
            for (let key in images) {
                form.append('<input type="hidden" name="charts[' + key + ']" value="' + images[key] + '">');
            }

            // add leaderboard HTML
            form.append(
                '<textarea name="leaderboard_html" style="display:none;">' +
                document.getElementById("leaderboardSection").innerHTML +
                '</textarea>'
            );

            //  Add filters
            form.append('<input type="hidden" name="filter_date" value="' + $('#filter_date').val() + '">');
            form.append('<input type="hidden" name="filter_company" value="' + $('#filter_company').val() + '">');
            form.append('<input type="hidden" name="filter_learner_type" value="' + $('#filter_learner_type')
                .val() + '">');



            form.appendTo('body');
            form.submit();
        });
    </script>
    <script>
        function exportReport() {
            /*  alert('📥 Exporting Learner Progress & Engagement Report...\n\nThis would generate:\n• PDF with all visualizations\n• Excel with detailed learner data\n• At-risk learner list\n• Top performer profiles\n• Company breakdown'); */
            window.print();
        }
    </script>
@endsection
