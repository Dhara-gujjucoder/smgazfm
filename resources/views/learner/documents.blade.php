@extends('layouts.main')
@section('custom_style')
    <link href="{{ asset('css/resources.css') }}" rel="stylesheet">
    <link href="{{ asset('css/resources-responsive.css') }}" rel="stylesheet">
@endsection
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="dashboard-middle-wrapper certificate-sec-part">
    {{-- @include('learner.learner_profile_top', $learner) --}}

    <div class="mb-3">
        <div class="learner-user-profile new-status-boxbg cls-learner-profile-box learner-report-box  {{ learner_profile_box_color($certificate_status, $learner->hasRole('learner')) }}">
            <div class="profile_info">
                <div class="pro-box-flex">
                    <div class="learner-pro-img"><img src="{{ getProfileImage($learner->profile_path, $learner->name) }}"
                            alt="{{ $learner->name }}"></div>
                    <h6>{{ $learner->name }}</h6>
                    <p>{{ $learner->email }}</p>
                </div>
            </div>
            <div class="progress-box-contain">
                <div class="progress-cls quiz-cls">
                    <div class="cources-cls">
                        <div class="box-widht-50 left-chart">
                            <div class="chart-container">
                                <canvas id="ResponseTime" class="progress-canvas"></canvas>
                                <div class="chart-center-position">
                                    <div class="chart-pers">{{ $total_documents }}</div>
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
                                <span><strong>{{ $acknowledge }}</strong> Acknowledged</span>
                            </li>
                            <li>
                                <div class="cou-pro-color yellowcolorbg"></div>
                                <span><strong>{{ $read }}</strong> Read</span>
                            </li>
                            <li>
                                <div class="cou-pro-color dgraybg"></div>
                                <span><strong>{{ $unread }}</strong> Unread</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="reporting-box col-pl">
                    <div class="cour-rep-flex">
                        <h2>{{ $percentage }}%</h2>
                        <div class="ch-report"><span class="redbg">Total Acknowledgement</span></div>
                        {{-- <div class="ch-report"><span class="redbg">Total Acknowledged Precentage</span></div> --}}
                    </div>
                </div>
            </div>
            <div class="badge-grp ms-auto d-flex flex-column gap-2">
                @if ($learner->learner_type !== null)
                    <span
                        class="badge d-none {{ strtolower($learner->learner_type_text) }}">{{ $learner->learner_type_text }}</span>
                @endif
            </div>
        </div>

        <div class="cls-learner-report">
            <ul>
                <li
                    class="{{ request()->routeIs('learners.show') || request()->routeIs('learner.activity') ? 'cls-active' : '' }}">
                    <a href="{{ route('learners.show', $learner->id) }}"><i class="ti ti-file-search"></i>Analysis</a>
                </li>
                    {{-- <li class="{{ request()->routeIs('learner.training_report') ? 'cls-active' : '' }}">
                        <a href="{{ route('learner.training_report', $learner->id) }}"><i class="ti ti-file-analytics"></i>
                            Training Report</a>
                    </li> --}}
                    <li
                        class="{{ request()->routeIs('learner.certificates') || request()->routeIs('learner.learning_certificate') || request()->routeIs('learner.archived_certificates') ? 'cls-active' : '' }}">
                        <a href="{{ route('learner.certificates', $learner->id) }}"><i class="ti ti-certificate"></i>
                            Certificates</a>
                    </li>
                    {{-- @if ($learner->learner_type != 2 || $learner->resource_document_learner()->exists())
                    <li class="{{ request()->routeIs('learner.documents') ? 'cls-active' : '' }}">
                        <a href="{{ route('learner.documents', $learner->id) }}"><i class="ti ti-bookmarks"></i>
                            Documents</a>
                    </li>
                    @endif --}}
            </ul>
        </div>
    </div>

</div>

<div class="material-section resources-section tra-boxshadownone mb-0">
    <div class="section-header border-0 mb-0 pb-0">
        {{-- <div class="section-header-title">
            <h2 class="section-title mb-2">Acknowledgement Status</h2>
            <p class="section-subtitle mb-0">Kindly review the user’s acknowledgement status and confirm if all
                required documents have been received and acknowledged.</p>
        </div> --}}
        <form id="search-form" class="tablesection" method="POST">
            <div class="select-cls">
                <div class="dt-search w-100"><input type="search" class="dt-input form-control" id="search"
                        name="search" placeholder="Search document" aria-controls="course"
                        onkeyup="searchDocuments()">
                    {{-- onchange="loadDocuments()"> --}}
                </div>
                <select id="category_search" name="category_search" class="select2" onchange="loadDocuments()"
                    tabindex="-1" aria-hidden="true" data-placeholder="Select Category">
                    <option value="all">All Categories</option>
                    @if ($categories->isNotEmpty())
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->category }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
        </form>
    </div>
    <div id="list_view" class="acknowled-status reports-page minHeightBox">
        <div class="wrappers">
            <form action="" method="GET">
                <div class="d-flex legend filter-box mt-0 mb-3 justify-content-end filter-sec">
                    <label class="legend-item table-sm-btn round-border-btn redbg" for="filterbtncheck1">
                        <input class="btn-check" type="checkbox" name="document_status_search[]"
                            id="filterbtncheck1" value="0">
                        <span>Unread ({{ $unread }})</span>
                    </label>
                    <label class="legend-item table-sm-btn round-border-btn orangebg" for="filterbtncheck2">
                        <input class="btn-check" type="checkbox" name="document_status_search[]"
                            id="filterbtncheck2" value="1">
                        <span>Read ({{ $read }})</span>
                    </label>
                    <label class="legend-item table-sm-btn round-border-btn greenbg" for="filterbtncheck3">
                        <input class="btn-check" type="checkbox" name="document_status_search[]"
                            id="filterbtncheck3" value="2">
                        <span>Acknowledged ({{ $acknowledge }})</span>
                    </label>
                </div>
            </form>
            <div class="legend justify-content-end mt-0">
                <div class="note-box mt-0"><strong>Note: </strong>Use the Status filter with SELECT to allow multiple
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
                    <div class="row">
                        @if ($documents->isNotEmpty())
                            {{-- <div class="mb-3 w-100">
                                {!! $documents->withPath(route('learner.resources.documents.index'))->links('pagination::bootstrap-5') !!}
                            </div> --}}
                        @endif
                        @if ($documents->isNotEmpty())
                            @foreach ($documents as $document)
                                <div
                                    class="col-lg-4 file-card userBoxStatus {{ isset($document?->singleDocumentSingleLearner?->status) && $document->singleDocumentSingleLearner->status == 1 ? 'yellow-bg' : (isset($document?->singleDocumentSingleLearner?->status) && $document->singleDocumentSingleLearner->status == 2 ? 'green-bg' : 'red-bg') }} p-3">
                                    <div class="docStatus">
                                        @if (
                                            $document?->status == 0 &&
                                                ($document->single_doc_acknowledge_employees_count > 0 ||
                                                    $document->single_doc_acknowledge_contractors_count > 0))
                                            <span
                                                class="table-sm-btn round-border-btn graybgborder box-unpublish-btn">UnPublish</span>
                                        @elseif($document?->status == 0)
                                            <span class="table-sm-btn round-border-btn graybgborder">Draft</span>
                                        @endif
                                    </div>
                                    <div class="file-header mb-0 d-flex align-items-start">
                                        <div class="file-info">
                                            <h3 class="file-name">{{ $document->doc_title }}</h3>
                                            <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                                <span> <i class="ti ti-calendar-stats"></i>
                                                    {{ $document?->published_at != '' && $document?->published_at != null ? $document?->published_at?->format('d M Y') : '' }}</span>
                                                <span><i class="ti ti-user"></i>
                                                    {{ $document->user->name }}</span>
                                                <span><i class="ti ti-aspect-ratio"></i>
                                                    {{ format_file_size($document->files->sum('file_size')) }}</span>
                                                <span><i class="ti ti-files"></i> {{ $document->files->count() }}
                                                    Documents </span>
                                            </div>
                                            <h5 title="Categories"><i
                                                    class="ti ti-category"></i>{{ $document->category->category }}
                                            </h5>
                                        </div>
                                    </div>
                                    <!-- Document Unread, Read, Acknowledged button -->

                                    @if (isset($document?->singleDocumentSingleLearner?->status) && $document->singleDocumentSingleLearner->status == 1)
                                        <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                                            <a class="btn text-white table-sm-btn orangebg text-decoration-none"
                                                href="{{ route('resources.documents.view', ['id' => $document->id]) }}">View
                                                Document</a>
                                        </div>
                                    @elseif(isset($document?->singleDocumentSingleLearner?->status) && $document->singleDocumentSingleLearner->status == 2)
                                        <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                                            <!-- Show signature -->
                                            <a class="btn btn-success text-white table-sm-btn text-decoration-none openModal"
                                                data-signature="{{ isset($document?->singleDocumentSingleLearner) && $document->singleDocumentSingleLearner->signature != '' ? asset('storage/' . $document->singleDocumentSingleLearner->signature) : '' }}">
                                                {{ __('Show Acknowledgement') }}
                                            </a>

                                            <a class="btn btn-success text-white table-sm-btn text-decoration-none"
                                                href="{{ route('resources.documents.view', ['id' => $document->id]) }}">View
                                                Document</a>

                                        </div>
                                    @else
                                        <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                                            <a class="btn btn-danger deletedocument deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg"
                                                data-id="1"
                                                href="{{ route('resources.documents.view', ['id' => $document->id]) }}">View
                                                Document</a>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        @endif
                        @if ($documents->isEmpty())
                            <div class="col-12">
                                <div class="text-center w-100 p-2">
                                    <img src="{{ asset(Config::get('custom.no_data_image')) }}" />
                                    <div class="text-center w-100 p-2 message-text">No document Found.</div>
                                </div>
                            </div>
                        @endif
                    </div>
                    @if ($documents->isNotEmpty())
                        {{-- <div class="mb-3 w-100">
                                {!! $documents->withPath(route('learner.resources.documents.index'))->links('pagination::bootstrap-5') !!}
                            </div> --}}
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Acknowledge -->
<div class="modal fade signaturemodal" id="adminModal" tabindex="-1" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo"><img
                            src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                            alt="">
                    </div>
                    <div class="modal-main-title">
                        <h5 class="modal-title" id="adminModalLabel">Acknowledgement By User</h5>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <!-- profile-form-box  -->
            <div class="modal-body">
                <div id="show-signature"></div>

                <div class="text-end mt-2">
                    <button type="button" class="bntsize table-sm-btn big-btn redbg"
                        data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('script')
<script src="{{ asset('js/chart.js') }}"></script>

<script>
    $(document).on('click', '.openModal', function() {
        $('#adminModal').modal('show');
        let signaturePath = $(this).attr('data-signature');
        console.log(signaturePath);
        if (signaturePath !== '') {
            let imgTag = '<img src="' + signaturePath +
                '" alt="Signature" style="max-width: 100%; border: 2px solid #28a745; border-radius: 4px;"/>';
            $('#show-signature').html(imgTag);
        } else {
            $('#show-signature').html('<p>No signature available.</p>');
        }
    });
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
                data: ["{{ $acknowledge }}", "{{ $read }}", "{{ $unread }}"],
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

<script>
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
            })
            .get();
        if (dataArr.length > 0) {
            formData1 = 'document_status_search=' + dataArr;
            formData += '&' + formData1;
        }
        let type = '';
        $.ajax({
            // url: "{{ route('learner.resources.documents.index') }}" + "?page=" + page,
            url: "{{ route('resources.documents.user_view', ['id' => $learner->id]) }}" + "?page=" + page,
            data: formData,
            success: function(data) {
                $('#document-list').html(data);
                $("#loader-overlay").hide();
            }
        });
    }
</script>
@endsection
