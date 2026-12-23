@extends('layouts.main')
@section('custom_style')
    <link href="{{ asset('css/material.css') }}" rel="stylesheet">
    <link href="{{ asset('css/material-responsive.css') }}" rel="stylesheet">
    <link href="{{ asset('css/resources.css') }}" rel="stylesheet">
    <link href="{{ asset('css/resources-responsive.css') }}" rel="stylesheet">
@endsection
@section('content')
@section('title')
    {{ $page_title }}
@endsection
@php $learnerTypeArr = explode(',', $document?->learner_type) @endphp
<div class="main-content">
    <div class="learner-user-profile documents-detail-view new-status-boxbg resources-module">

        <div class="profile_info">
            <div class="pro-box-flex">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <div class="learner-pro-img"><i class="ti ti-files"></i></div>
                    <div class="docs-count">{{ $document?->files?->count() }} Documents</div>
                </div>
                <h6>{{ $document?->doc_title }}</h6>
                <div class="category-info mt-1 mb-2" title="Categories"><i class="ti ti-category"></i>
                    {{ $document?->category?->category }}</div>
                <p><strong>Shared on :</strong>
                    {{ $document?->published_at != '' && $document?->published_at != null ? $document?->published_at?->format('d M Y') : '' }}
                </p>
            </div>
        </div>
        <div class="progress-box-contain">
            <div class="progress-cls quiz-cls">
                <div class="cources-cls">
                    <div class="box-widht-50 left-chart">
                        <div class="chart-container">
                            <canvas id="ResponseTime" width="200" height="200" class="progress-canvas"></canvas>
                            <div class="chart-center-position">
                                <div class="chart-pers">{{ $learner_count }}</div>
                                <div class="chart-cource">Users</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="status-cls">
                    <h6>Users status</h6>
                    <ul class="answer-cls">
                        <li>
                            <div class="cou-pro-color greencolorbg"></div>
                            <span><strong>{{ $acknowledged_count }}</strong> Acknowledged </span>
                        </li>
                        <li>
                            <div class="cou-pro-color yellowcolorbg"></div>
                            <span><strong>{{ $read_count }}</strong> Read</span>
                        </li>
                        <li>
                            <div class="cou-pro-color dgraybg"></div>
                            <span><strong>{{ $unread_count }}</strong> Unread</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="reporting-box col-pl">
                <div class="cour-rep-flex">
                    <h2>{{ $percentage }}%</h2>
                    <div class="ch-report"><span class="redbg">Total Acknowledgement</span></div>
                </div>
            </div>
        </div>

        @if (in_array(0, $learnerTypeArr) || in_array(1, $learnerTypeArr) || in_array(3, $learnerTypeArr))
            <div class="badge-grp ms-auto d-flex flex-column gap-2">
                @if (in_array(0, $learnerTypeArr))
                    <span class="badge contractor">External Contractor ({{ $contractor_count }})</span>
                @endif

                @if (in_array(1, $learnerTypeArr))
                    <span class="badge employee">Employee ({{ $employee_count }})</span>
                @endif

                @if (in_array(3, $learnerTypeArr))
                    <span class="badge internal">Internal Contractor ({{ $internal_contractor_count }})</span>
                @endif
            </div>
        @endif
    </div>
    <div class="material-section resources-section">
        <div class="section-header border-0 mb-0 ">
            <h2 class="section-title mb-2">Document listing</h2>
            {{-- <div class="note-box"><strong>Note: </strong>Review each document carefully. Click the download icon to save a copy for your records.</div> --}}
            {{-- <div>
                <span class="badge contractor">External Contractor (100)</span>
                <span class="badge employee">Employee (50)</span>
            </div> --}}
        </div>
        {{-- <div class="file-meta-head">
            <div class="d-flex align-items-center justify-content-between flex-wrap mt-1 mb-3">
                <div class="category-info my-0">Category : Processes</div>
                <div><strong>Shared on :</strong> Oct 28, 2025</div>
            </div>
        </div> --}}

        {{-- <div class="document-count">
            <span>Total Documents: 5</span> • All documents must be acknowledged
        </div> --}}

        <div class="dash-resent-comp dashboard-resent-sec title-table-head-sec mb-0">
            <div class="wrapper row">
                @if ($document?->files->isNotEmpty())
                    @foreach ($document->files as $file)
                        <div class="col-xxl-4 col-lg-6 col-md-6">
                            <div class="session-box yellow-bg">
                                <div
                                    class="file-icon-large {{ strtolower(pathinfo($file->file_name, PATHINFO_EXTENSION)) }}">
                                    {{ strtoupper(pathinfo($file->file_name, PATHINFO_EXTENSION)) }}
                                    <div class="file-size">{{ number_format($file->file_size / (1024 * 1024), 2) }} MB
                                    </div>
                                </div>
                                <div class="session-content">
                                    <h3 class="session-title">{{ $file->file_name }}</h3>
                                </div>
                                <a href="{{ asset('storage/' . $file->file_path) }}" download class="download-btn">
                                    <i class="ti ti-download"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                @endif
                <!-- <div class="col-xxl-4 col-lg-6 col-md-6">
                    <div class="session-box yellow-bg">
                        <div class="file-icon-large pdf">PDF <div class="file-size">8.17 MB</div>
                        </div>
                        <div class="session-content">
                            <h3 class="session-title">Safety Training Manual 2025</h3>
                        </div>
                        <button class="download-btn">
                            <i class="ti ti-download"></i>
                        </button>
                    </div>
                </div>
                <div class="col-xxl-4 col-lg-6 col-md-6">
                    <div class="session-box yellow-bg">
                        <div class="file-icon-large docx">DOCX <div class="file-size">1.8 MB</div>
                        </div>
                        <div class="session-content">
                            <h3 class="session-title">COVID-19 Safety Protocol Update</h3>
                        </div>
                        <button class="download-btn">
                            <i class="ti ti-download"></i>
                        </button>
                    </div>
                </div>
                <div class="col-xxl-4 col-lg-6 col-md-6">
                    <div class="session-box yellow-bg">
                        <div class="file-icon-large pptx">PPTX <div class="file-size">5.6 MB</div>
                        </div>
                        <div class="session-content">
                            <h3 class="session-title">Equipment Operation Guide</h3>
                        </div>
                        <button class="download-btn">
                            <i class="ti ti-download"></i>
                        </button>
                    </div>
                </div>
                <div class="col-xxl-4 col-lg-6 col-md-6">
                    <div class="session-box yellow-bg">
                        <div class="file-icon-large">JPEG <div class="file-size">2.17 MB</div>
                        </div>
                        <div class="session-content">
                            <h3 class="session-title">Site Access & Security Policy</h3>
                        </div>
                        <button class="download-btn">
                            <i class="ti ti-download"></i>
                        </button>
                    </div>
                </div> -->
            </div>
        </div>
    </div>

    <div class="material-section resources-section">
        <div class="section-header border-0 mb-0">
            <div class="section-header-title">
                <h2 class="section-title mb-2">User Acknowledgement Status</h2>
                <p class="section-subtitle mb-0">Track which external contractors and employees have reviewed and acknowledged
                    these documents.</p>
            </div>
            <form id="search-form" class="tablesection">
                {{-- method="POST"> --}}
                <div class="select-cls">
                    <div class="dt-search w-100"><input type="search" class="dt-input form-control" id="search"
                            name="search" placeholder="Search Users" aria-controls="course"
                            onkeyup="searchDocuments()">
                    </div>

                    @if (count($learnerTypeArr) > 1)
                        <div class="d-none">
                        <select id="learner_type_search" name="learner_type_search" class="select2"
                            onchange="loadDocuments()" tabindex="-1" aria-hidden="true">
                            <option value="all">All Type</option>
                            @if (in_array(0, $learnerTypeArr))
                                <option value="0">External Contractor</option>
                            @endif
                            @if (in_array(1, $learnerTypeArr))
                                <option value="1">Salaried Employee</option>
                            @endif
                            @if (in_array(3, $learnerTypeArr))
                                <option value="3">Internal Contractor</option>
                            @endif
                        </select>
                        </div>
                    @endif
                </div>
            </form>
        </div>

        <div id="list_view" class="acknowled-status reports-page minHeightBox">
            <div class="wrappers">
                <form id="status-form" action="" method="GET">
                    <div class="legend filter-box mt-0 mb-3 justify-content-end">
                        <label class="legend-item table-sm-btn round-border-btn redbg" for="filterbtncheck1">
                            <input class="btn-check" type="checkbox" name="document_status_search[]"
                                id="filterbtncheck1" value="0">
                            <span>Unread ({{ $unread_count }})</span>
                        </label>
                        <label class="legend-item table-sm-btn round-border-btn orangebg" for="filterbtncheck2">
                            <input class="btn-check" type="checkbox" name="document_status_search[]"
                                id="filterbtncheck2" value="1">
                            <span>Read ({{ $read_count }})</span>
                        </label>
                        <label class="legend-item table-sm-btn round-border-btn greenbg" for="filterbtncheck3">
                            <input class="btn-check" type="checkbox" name="document_status_search[]"
                                id="filterbtncheck3" value="2">
                            <span>Acknowledged ({{ $acknowledged_count }})</span>
                        </label>
                    </div>
                </form>
                <div class="legend justify-content-end">
                    <div class="note-box"><strong>Note: </strong>Use the Status filter with SELECT to allow multiple
                        selections.
                    </div>
                </div>

                <div style="position: relative;" class="mt-4">
                    <div id="loader-overlay"
                        style="display: none; position: absolute; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.7);  z-index:10;\align-items:center; justify-content:center;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden"><img src="{{ asset('images/li_loader.gif') }}"></span>
                        </div>
                    </div>
                    <div id="document-list">
                        @include('resources.documents.view-list', [
                            'document' => $document,
                            'users' => $users,
                        ])
                    </div>
                    <!-- <div class="row user-status-view">
                        <div class="col-lg-4 file-card green-bg p-3">
                            <div class="file-header mb-0 d-flex align-items-start">
                                <div class="file-icon"><img
                                        src="https://ui-avatars.com/api/?background=random&rounded=true&name=John%20Doe"
                                        width="100%" height="100%" alt=""></div>
                                <div class="file-info">
                                    <h3 class="file-name">John Doe</h3>
                                    <a href="mailto:johndoe@gmail.com" class="file-meta d-flex flex-wrap gap-2 text-muted small">
                                        <span><i class="ti ti-mail"></i> johndoe@gmail.com</span>
                                    </a>
                                    <h5><i class="ti ti-users-group"></i>ASARCO Ray Mine Employees</h5>
                                    <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                        <span><strong>Acknowledged on :</strong> 29 Oct 2025</span>
                                    </div>
                                </div>
                                <div class="ms-auto">
                                    <span class="badge employee">Employee</span>
                                </div>
                            </div>

                            <div class="file-actions d-flex justify-content-end gap-2 mt-2 mb-0">
                                <a class="btn btn-success text-white table-sm-btn text-decoration-none" href="{{ route('resources.documents.user_view', ['id' => $id]) }}">User Report</a>
                            </div>
                        </div>
                        <div class="col-lg-4 file-card yellow-bg p-3">
                            <div class="file-header mb-0 d-flex align-items-start">
                                <div class="file-icon"><img
                                        src="https://ui-avatars.com/api/?background=random&rounded=true&name=Mike%20Smith"
                                        width="100%" height="100%" alt=""></div>
                                <div class="file-info">
                                    <h3 class="file-name">Mike Smith</h3>
                                    <a href="mailto:mikesmith@gmail.com" class="file-meta d-flex flex-wrap gap-2 text-muted small">
                                        <span><i class="ti ti-mail"></i> mikesmith@gmail.com</span>
                                    </a>
                                    <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                        <span><strong>Last viewed :</strong> 12 Oct 2025</span>
                                    </div>
                                </div>
                                <div class="ms-auto">
                                    <span class="badge contractor">External Contractor</span>
                                </div>
                            </div>

                            <div class="file-actions d-flex justify-content-end gap-2 mt-2 mb-0">
                                <a class="btn btn-success text-white table-sm-btn text-decoration-none" href="{{ route('resources.documents.user_view', ['id' => $id]) }}">User Report</a>
                            </div>
                        </div>
                        <div class="col-lg-4 file-card red-bg p-3">
                            <div class="file-header mb-0 d-flex align-items-start">
                                <div class="file-icon"><img
                                        src="https://ui-avatars.com/api/?background=random&rounded=true&name=Diana%20Nelson"
                                        width="100%" height="100%" alt=""></div>
                                <div class="file-info">
                                    <h3 class="file-name">Diana Nelson</h3>
                                    <a href="mailto:diana@gmail.com" class="file-meta d-flex flex-wrap gap-2 text-muted small">
                                        <span><i class="ti ti-mail"></i> diananelson@gmail.com</span>
                                    </a>
                                    <h5><i class="ti ti-users-group"></i>ASARCO Ray Mine Employees</h5>
                                    <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                        <span><strong>Shared on: </strong>Oct 28, 2025</span>
                                    </div>
                                </div>
                                <div class="ms-auto">
                                    <span class="badge employee">Employee</span>
                                </div>
                            </div>

                            <div class="file-actions d-flex justify-content-end gap-2 mt-2 mb-0">
                                <a class="btn btn-success text-white table-sm-btn text-decoration-none" href="{{ route('resources.documents.user_view', ['id' => $id]) }}">User Report</a>
                            </div>
                        </div>
                        <div class="col-lg-4 file-card red-bg p-3">
                            <div class="file-header mb-0 d-flex align-items-start">
                                <div class="file-icon"><img
                                        src="https://ui-avatars.com/api/?background=random&rounded=true&name=Lisa%20White"
                                        width="100%" height="100%" alt=""></div>
                                <div class="file-info">
                                    <h3 class="file-name">Lisa White</h3>
                                    <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                        <span><strong>Acknowledged on :</strong> 01 Oct 2025</span>
                                    </div>
                                </div>
                                <div class="ms-auto">
                                    <span class="badge contractor">External Contractor</span>
                                </div>
                            </div>

                            <div class="file-actions d-flex justify-content-end gap-2 mt-2 mb-0">
                                <a class="btn btn-success text-white table-sm-btn text-decoration-none" href="{{ route('resources.documents.user_view', ['id' => $id]) }}">User Report</a>
                            </div>
                        </div>
                        <div class="col-lg-4 file-card green-bg p-3">
                            <div class="file-header mb-0 d-flex align-items-start">
                                <div class="file-icon"><img
                                        src="https://ui-avatars.com/api/?background=random&rounded=true&name=Kevin%20Lee"
                                        width="100%" height="100%" alt=""></div>
                                <div class="file-info">
                                    <h3 class="file-name">Kevin Lee</h3>
                                    <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                        <span><strong>Last viewed :</strong> 10 Sept 2025</span>
                                    </div>
                                </div>
                                <div class="ms-auto">
                                    <span class="badge contractor">External Contractor</span>
                                </div>
                            </div>

                            <div class="file-actions d-flex justify-content-end gap-2 mt-2 mb-0">
                                <a class="btn btn-success text-white table-sm-btn text-decoration-none" href="{{ route('resources.documents.user_view', ['id' => $id]) }}">User Report</a>
                            </div>
                        </div>
                        <div class="col-lg-4 file-card yellow-bg p-3">
                            <div class="file-header mb-0 d-flex align-items-start">
                                <div class="file-icon"><img
                                        src="https://ui-avatars.com/api/?background=random&rounded=true&name=Jennifer%20Taylor"
                                        width="100%" height="100%" alt=""></div>
                                <div class="file-info">
                                    <h3 class="file-name">Jennifer Taylor</h3>
                                    <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                        <span><strong>Shared on: </strong>Oct 28, 2025</span>
                                    </div>
                                </div>
                                <div class="ms-auto">
                                    <span class="badge contractor">External Contractor</span>
                                </div>
                            </div>

                            <div class="file-actions d-flex justify-content-end gap-2 mt-2 mb-0">
                                <a class="btn btn-success text-white table-sm-btn text-decoration-none" href="{{ route('resources.documents.user_view', ['id' => $id]) }}">User Report</a>
                            </div>
                        </div>
                    </div> -->
                </div>

            </div>
        </div>


        <!-- <div class="tablesection pb-0">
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
        </div> -->
    </div>



</div>

@endsection
@section('script')
<script src="{{ asset('js/chart.js') }}"></script>
<script>
    let documentId = "{{ $document->id }}";

    /* ----- Start:: Search Document ----- */
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    // Debounced loadDocuments function (waits 500ms after user stops typing)
    const debouncedLoadDocuments = debounce(function() {
        loadDocuments();
    }, 500);

    function searchDocuments() {
        debouncedLoadDocuments();
    }
    /* ----- End:: Search Document ----- */

    $('input[name="document_status_search[]"]').on('click', function() {
        loadDocuments();
    });

    $(document).on('click', '#document-list .pagination a', function(e) {
        e.preventDefault();
        let page = $(this).attr('href').split('page=')[1];
        loadDocuments(page);
    });

    function loadDocuments(page = 1) {
        $('#loader-overlay').show();
        let formData = $('#search-form').serialize();
        let formData1 = $('#status-form').serialize();
        let dataArr = $('input[name="document_status_search[]"]:checked').map(function() {
            return $(this).val();
        }).get();
        let type = '';
        if (dataArr.length > 0) {
            formData1 = 'document_status_search=' + dataArr;
            formData += '&' + formData1;
        }

        $.ajax({
            url: "{{ route('resources.documents.view', ':id') }}".replace(':id', documentId) + "?page=" + page,
            data: formData,
            success: function(data) {
                $('#document-list').html(data);
                $("#loader-overlay").hide();
            }
        });
    }

    const Response = document.getElementById('ResponseTime');
    const ResponseTime = new Chart(Response, {
        type: 'doughnut',
        options: {
            cutout: '82%', // Keeps the ring thin
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            let labels = ['Acknowledged', 'Read', 'Unread'];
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
                data: ["{{ $acknowledged_count }}", "{{ $read_count }}", "{{ $unread_count }}"],
                backgroundColor: [
                    'rgb(22, 134, 83)',
                    'rgb(244, 161, 28)',
                    'rgb(107, 114, 128)',
                ],
                borderWidth: 1, // Slight border for a crisp look
                // hoverOffset: 20,
            }],
        }
    });
</script>
@endsection
