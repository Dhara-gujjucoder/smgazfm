@extends('layouts.main')
@section('custom_style')
    <link href="{{ asset('css/resources.css') }}" rel="stylesheet">
    <link href="{{ asset('css/resources-responsive.css') }}" rel="stylesheet">
@endsection
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="main-content">
    <div class="learner-user-profile status-boxbg resources-module">
        <div class="profile_info">
            <div class="pro-box-flex">
                <div class="learner-pro-img"><img src="{{-- getProfileImage($learner->profile_path, $learner->name) --}}" alt="{{-- $learner->name --}}"></div>
                <h6>Test user</h6>
                <p>testuser@gmail.com</p>
            </div>
        </div>
        <div class="progress-box-contain">
            <div class="progress-cls quiz-cls">
                <div class="cources-cls">
                    <div class="box-widht-50 left-chart">
                        <div class="chart-container">
                            <canvas id="ResponseTime" class="progress-canvas"></canvas>
                            <div class="chart-center-position">
                                <div class="chart-pers">5</div>
                                <div class="chart-cource">Documents</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="status-cls">
                    <h6>Documents status</h6>
                    <ul class="answer-cls">
                        <li>
                            <div class="cou-pro-color greencolorbg"></div>
                            <span><strong>3</strong> Acknowledged</span>
                        </li>
                        <li>
                            <div class="cou-pro-color yellowcolorbg"></div>
                            <span><strong>1</strong> Read</span>
                        </li>
                        <li>
                            <div class="cou-pro-color dgraybg"></div>
                            <span><strong>2</strong> Unread</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="reporting-box col-pl">
                <div class="cour-rep-flex">
                    <h2>20.03 %</h2>
                    <div class="ch-report"><span class="redbg">Total Acknowledgement</span></div>
                    {{-- <div class="ch-report"><span class="redbg">Total Acknowledged Precentage</span></div> --}}
                </div>
            </div>
        </div>
        <div class="badge-grp ms-auto d-flex flex-column gap-2">
            <span class="badge contractor">External Contractor (100)</span>
            <span class="badge employee">Employee (50)</span>
        </div>
    </div>

    <div class="material-section resources-section">
        <div class="section-header border-0 mb-0">
            <div class="section-header-title">
                <h2 class="section-title mb-2">Acknowledgement Status</h2>
                <p class="section-subtitle mb-0">Kindly review the user’s acknowledgement status and confirm if all required documents have been received and acknowledged.</p>
            </div>
            <form id="search-form" class="tablesection"
                action="http://192.168.0.169/lms/asarco_smartlearn/public/documents/index" method="POST">
                <div class="select-cls">
                    <div class="dt-search w-100"><input type="search" class="dt-input form-control" id="search"
                            name="search" placeholder="Search document" aria-controls="course"
                            onchange="loadDocuments()">
                    </div>
                    <select id="" name="course_id" class="select2" onchange="loadDocuments()" tabindex="-1"
                        aria-hidden="true">
                        <option value="0">Select Category</option>
                        <option value="1">ASARCO Processes</option>
                        <option value="2">ASARCO Procedures</option>
                        <option value="3">ASARCO Documentation</option>
                    </select>
                </div>
            </form>
        </div>
        <div id="list_view" class="acknowled-status reports-page">
            <div class="wrappers">
                <form action="" method="GET">
                    <div class="legend filter-box mt-0 mb-3 justify-content-end">
                        <label class="legend-item table-sm-btn round-border-btn redbg" for="filterbtncheck1">
                            <input class="btn-check" type="checkbox" name="" id="" value="1">
                            <span>Unread (50)</span>
                        </label>
                        <label class="legend-item table-sm-btn round-border-btn orangebg" for="filterbtncheck2">
                            <input class="btn-check" type="checkbox" name="" id="" value="5">
                            <span>Read (100)</span>
                        </label>
                        <label class="legend-item table-sm-btn round-border-btn greenbg" for="filterbtncheck3">
                            <input class="btn-check" type="checkbox" name="" id="" value="4">
                            <span>Acknowledged (25)</span>
                        </label>
                    </div>
                </form>
                <div style="position: relative;" class="mt-4">
                    <div id="loader-overlay"
                        style="display: none; position: absolute; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.7);  z-index:10;\align-items:center; justify-content:center;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden"><img
                                    src="{{ asset('images/li_loader.gif') }}"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4 file-card green-bg p-3">
                            <div class="file-header mb-0 d-flex align-items-start">
                                <div class="file-info">
                                    <h3 class="file-name">Heavy Equipment Operation Guide</h3>
                                    <div class="file-meta d-flex flex-wrap column-gap-2 text-muted small mt-1">
                                        <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                        <span><i class="ti ti-user"></i> Super Admin</span>
                                        <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                        <span><i class="ti ti-files"></i> 5 Documents</span>
                                    </div>
                                    <h5><i class="ti ti-category"></i>Processes</h5>
                                </div>
                            </div>
                            <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                                <button
                                    class="btn btn-success text-white table-sm-btn text-decoration-none"
                                    data-id="1">View Documents</button>
                            </div>
                        </div>
                        <div class="col-lg-4 file-card yellow-bg p-3">
                            <div class="file-header mb-0 d-flex align-items-start">
                                <div class="file-info">
                                    <h3 class="file-name">Heavy Equipment Operation Guide</h3>
                                    <div class="file-meta d-flex flex-wrap column-gap-2 text-muted small mt-1">
                                        <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                        <span><i class="ti ti-user"></i> Super Admin</span>
                                        <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                        <span><i class="ti ti-files"></i> 5 Documents</span>
                                    </div>
                                    <h5><i class="ti ti-category"></i>Processes</h5>
                                </div>
                            </div>
                            <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                                <button
                                    class="btn btn-success text-white table-sm-btn text-decoration-none"
                                    data-id="1">View Documents</button>
                            </div>
                        </div>
                        <div class="col-lg-4 file-card red-bg p-3">
                            <div class="file-header mb-0 d-flex align-items-start">
                                <div class="file-info">
                                    <h3 class="file-name">Heavy Equipment Operation Guide</h3>
                                    <div class="file-meta d-flex flex-wrap column-gap-2 text-muted small mt-1">
                                        <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                        <span><i class="ti ti-user"></i> Super Admin</span>
                                        <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                        <span><i class="ti ti-files"></i> 5 Documents</span>
                                    </div>
                                    <h5><i class="ti ti-category"></i>Processes</h5>
                                </div>
                            </div>
                            <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                                <button
                                    class="btn btn-success text-white table-sm-btn text-decoration-none"
                                    data-id="1">View Documents</button>
                            </div>
                        </div>
                        <div class="col-lg-4 file-card yellow-bg p-3">
                            <div class="file-header mb-0 d-flex align-items-start">
                                <div class="file-info">
                                    <h3 class="file-name">Heavy Equipment Operation Guide</h3>
                                    <div class="file-meta d-flex flex-wrap column-gap-2 text-muted small mt-1">
                                        <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                        <span><i class="ti ti-user"></i> Super Admin</span>
                                        <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                        <span><i class="ti ti-files"></i> 5 Documents</span>
                                    </div>
                                    <h5><i class="ti ti-category"></i>Processes</h5>
                                </div>
                            </div>
                            <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                                <button
                                    class="btn btn-success text-white table-sm-btn text-decoration-none"
                                    data-id="1">View Documents</button>
                            </div>
                        </div>
                        <div class="col-lg-4 file-card red-bg p-3">
                            <div class="file-header mb-0 d-flex align-items-start">
                                <div class="file-info">
                                    <h3 class="file-name">Heavy Equipment Operation Guide</h3>
                                    <div class="file-meta d-flex flex-wrap column-gap-2 text-muted small mt-1">
                                        <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                        <span><i class="ti ti-user"></i> Super Admin</span>
                                        <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                        <span><i class="ti ti-files"></i> 5 Documents</span>
                                    </div>
                                    <h5><i class="ti ti-category"></i>Processes</h5>
                                </div>
                            </div>
                            <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                                <button
                                    class="btn btn-success text-white table-sm-btn text-decoration-none"
                                    data-id="1">View Documents</button>
                            </div>
                        </div>
                        <div class="col-lg-4 file-card green-bg p-3">
                            <div class="file-header mb-0 d-flex align-items-start">
                                <div class="file-info">
                                    <h3 class="file-name">Heavy Equipment Operation Guide</h3>
                                    <div class="file-meta d-flex flex-wrap column-gap-2 text-muted small mt-1">
                                        <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                        <span><i class="ti ti-user"></i> Super Admin</span>
                                        <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                        <span><i class="ti ti-files"></i> 5 Documents</span>
                                    </div>
                                    <h5><i class="ti ti-category"></i>Processes</h5>
                                </div>
                            </div>
                            <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                                <button
                                    class="btn btn-success text-white table-sm-btn text-decoration-none"
                                    data-id="1">View Documents</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tablesection pb-0">
            <div class="dt-container dt-empty-footer d-flex align-items-center justify-content-between">
                <div class="dt-info" aria-live="polite" id="scorm_track_info" role="status">Showing
                    1 to 20 of 515
                    entries</div>
                <div class="dt-paging float-none">
                    <nav aria-label="pagination">
                        <button class="dt-paging-button disabled first" role="link" type="button"
                            aria-controls="scorm_track" aria-disabled="true" aria-label="First" data-dt-idx="first"
                            tabindex="-1">«</button>
                        <button class="dt-paging-button disabled previous" role="link" type="button"
                            aria-controls="scorm_track" aria-disabled="true" aria-label="Previous"
                            data-dt-idx="previous" tabindex="-1"><i class="ti ti-chevron-left"></i></button>
                        <button class="dt-paging-button current" role="link" type="button"
                            aria-controls="scorm_track" aria-current="page" data-dt-idx="0">1</button>
                        <button class="dt-paging-button" role="link" type="button" aria-controls="scorm_track"
                            data-dt-idx="1">2</button>
                        <button class="dt-paging-button" role="link" type="button" aria-controls="scorm_track"
                            data-dt-idx="2">3</button>
                        <button class="dt-paging-button" role="link" type="button" aria-controls="scorm_track"
                            data-dt-idx="3">4</button>
                        <button class="dt-paging-button" role="link" type="button" aria-controls="scorm_track"
                            data-dt-idx="4">5</button>
                        <span class="ellipsis" aria-controls="scorm_track" data-dt-idx="ellipsis">…</span>
                        <button class="dt-paging-button" role="link" type="button" aria-controls="scorm_track"
                            data-dt-idx="25">26</button>
                        <button class="dt-paging-button next" role="link" type="button"
                            aria-controls="scorm_track" aria-label="Next" data-dt-idx="next"><i
                                class="ti ti-chevron-right"></i></button>
                        <button class="dt-paging-button last" role="link" type="button"
                            aria-controls="scorm_track" aria-label="Last" data-dt-idx="last">»</button>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script src="{{ asset('js/chart.js') }}"></script>
<script>
    // Signature Pad Setup
    let canvas, ctx, isDrawing = false,
        hasSignature = false;

    window.addEventListener('load', function() {
        initSignaturePad();
    });

    function initSignaturePad() {
        canvas = document.getElementById('signatureCanvas');
        ctx = canvas.getContext('2d');

        // Set canvas size
        canvas.width = canvas.offsetWidth;
        canvas.height = canvas.offsetHeight;

        // Configure drawing
        ctx.strokeStyle = '#000';
        ctx.lineWidth = 2;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';

        // Mouse events
        canvas.addEventListener('mousedown', startDrawing);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', stopDrawing);
        canvas.addEventListener('mouseout', stopDrawing);

        // Touch events
        canvas.addEventListener('touchstart', handleTouch);
        canvas.addEventListener('touchmove', handleTouch);
        canvas.addEventListener('touchend', stopDrawing);
    }

    function startDrawing(e) {
        isDrawing = true;
        const rect = canvas.getBoundingClientRect();
        ctx.beginPath();
        ctx.moveTo(e.clientX - rect.left, e.clientY - rect.top);
        hasSignature = true;
        validateForm();
    }

    function draw(e) {
        if (!isDrawing) return;
        const rect = canvas.getBoundingClientRect();
        ctx.lineTo(e.clientX - rect.left, e.clientY - rect.top);
        ctx.stroke();
    }

    function stopDrawing() {
        isDrawing = false;
    }

    function handleTouch(e) {
        e.preventDefault();
        const touch = e.touches[0];
        const rect = canvas.getBoundingClientRect();
        const x = touch.clientX - rect.left;
        const y = touch.clientY - rect.top;

        if (e.type === 'touchstart') {
            isDrawing = true;
            ctx.beginPath();
            ctx.moveTo(x, y);
            hasSignature = true;
            validateForm();
        } else if (e.type === 'touchmove' && isDrawing) {
            ctx.lineTo(x, y);
            ctx.stroke();
        }
    }

    function clearSignature() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        hasSignature = false;
        validateForm();
    }

    function checkSignature() {
        const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        return imageData.data.some(channel => channel !== 0);
    }

    const Response = document.getElementById('ResponseTime');
    const ResponseTime = new Chart(Response, {
        type: 'doughnut',
        options: {
            cutout: '87%', // Keeps the ring thin
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            let labels = ['Completed', 'Inprogress', 'Notstarted'];
                            let value = tooltipItem.raw;
                            return `${labels[tooltipItem.dataIndex]}: ${value}`;
                        }
                    }
                },
                legend: {
                    display: false // Hides the default legend if needed
                }
            }
        },
        data: {
            datasets: [{
                data: ["1", "2", "3"],
                backgroundColor: [
                    'rgb(3, 152, 85)',
                    'rgb(236, 147, 13)',
                    'rgb(138, 138, 138)',
                ],
                borderWidth: 1, // Slight border for a crisp look
                // hoverOffset: 20,
            }],
        }
    });
</script>
@endsection
