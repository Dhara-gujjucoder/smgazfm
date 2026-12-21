@extends('layouts.module')
@section('custom_style')
    <link href="{{ asset('css/resources.css') }}" rel="stylesheet">
    <link href="{{ asset('css/resources-responsive.css') }}" rel="stylesheet">
@endsection
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="main-content">
    <div id="alertNote"
        class="info-banner {{ isset($document?->singleDocumentSingleLearner) && $document->singleDocumentSingleLearner->status == '2' ? 'd-none' : '' }}">
        <h2>Important: Action Required</h2>
        @if (
            ($document->singleDocumentSingleLearner->status == '1' && $document->status != '0') ||
                $document->singleDocumentSingleLearner->status == '2')
            <p>Please review all documents listed below carefully. You must read, acknowledge, and digitally sign to
                confirm
                your understanding and acceptance of these policies and procedures. Your acknowledgement is required to
                proceed.</p>
        @else
            <p>Kindly wait for our acknowledgment of this document. The support team is currently reviewing the
                materials and will contact you once the review is complete.</p>
        @endif
    </div>
    <div class="material-section resources-section">
        <div class="section-header border-0 mb-0 pb-0">
            <h2 class="section-title mb-2">{{ $document?->doc_title }}</h2>
            <div class="category-info my-0" title="Categories"><i class="ti ti-category"></i>
                {{ $document?->category?->category }}</div>
        </div>
        <div class="file-meta-head">
            <div class="my-1">
                <small class="d-inline-block m-0 py-1 px-2 round-border-btn greenbg"><strong>Shared on :</strong>
                    {{ $document?->published_at?->format('M d, Y') }}</small>
                <span><i class="ti ti-user"></i> {{ $document?->documentCreatedBy?->name }}</span>
            </div>
            <div class="note-box"><strong>Note: </strong>Review each document carefully. Click the download icon to save
                a copy for your records.</div>
        </div>

        <div class="document-count">
            <span>Total Documents: {{ $document?->files->count() }}</span> • All documents must be acknowledged
        </div>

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
                        <div class="file-icon-large docx">DOC <div class="file-size">1.8 MB</div>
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
                        <div class="file-icon-large pptx">PPT <div class="file-size">5.6 MB</div>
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
                        <div class="file-icon-large">XLS <div class="file-size">2.17 MB</div>
                        </div>
                        <div class="session-content">
                            <h3 class="session-title">Site Access & Security Policy</h3>
                        </div>
                        <button class="download-btn">
                            <i class="ti ti-download"></i>
                        </button>
                    </div>
                </div>
                <div class="col-xxl-4 col-lg-6 col-md-6">
                    <div class="session-box yellow-bg">
                        <div class="file-icon-large">XLSX <div class="file-size">2.17 MB</div>
                        </div>
                        <div class="session-content">
                            <h3 class="session-title">Site Access & Security Policy</h3>
                        </div>
                        <button class="download-btn">
                            <i class="ti ti-download"></i>
                        </button>
                    </div>
                </div>
                <div class="col-xxl-4 col-lg-6 col-md-6">
                    <div class="session-box yellow-bg">
                        <div class="file-icon-large">JPG <div class="file-size">2.17 MB</div>
                        </div>
                        <div class="session-content">
                            <h3 class="session-title">Site Access & Security Policy</h3>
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
                </div>
                <div class="col-xxl-4 col-lg-6 col-md-6">
                    <div class="session-box yellow-bg">
                        <div class="file-icon-large">PNG <div class="file-size">2.17 MB</div>
                        </div>
                        <div class="session-content">
                            <h3 class="session-title">Site Access & Security Policy</h3>
                        </div>
                        <button class="download-btn">
                            <i class="ti ti-download"></i>
                        </button>
                    </div>
                </div>
                <div class="col-xxl-4 col-lg-6 col-md-6">
                    <div class="session-box yellow-bg">
                        <div class="file-icon-large">MP4 <div class="file-size">2.17 MB</div>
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

    {{-- <div class="material-section resources-section">
        <div class="section-header border-0 mb-0">
            <div class="">
                <h2 class="section-title mb-2">User Acknowledgement Status</h2>
                <p class="section-subtitle mb-0">Track which external contractors and employees have reviewed and acknowledged
                    these documents.</p>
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
                        <option value="0">Select Type</option>
                        <option value="1">External Contractor</option>
                        <option value="2">Employee</option>
                    </select>
                </div>
            </form>
        </div>

        <div id="list_view" class="acknowled-status">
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
                                    src="http://192.168.0.169/lms/asarco_smartlearn/public/images/li_loader.gif"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4 file-card green-bg p-3">
                            <div class="file-header mb-0 d-flex align-items-start">
                                <div class="file-icon"><img
                                        src="https://ui-avatars.com/api/?background=random&rounded=true&name=John%20Doe"
                                        width="100%" height="100%" alt=""></div>
                                <div class="file-info">
                                    <h3 class="file-name">John Doe</h3>
                                    <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                        <span><strong>Acknowledged on :</strong> 29 Oct 2025</span>
                                    </div>
                                </div>
                                <div class="e-c-count ms-auto">
                                    <span class="badge employee">Employee</span>
                                </div>
                            </div>

                            <div class="file-actions d-flex justify-content-end gap-2 mt-2 mb-0">
                               
                                <a class="btn btn-success text-white table-sm-btn text-decoration-none" href="#"
                                    download="pexels-pixabay-47547.jpg">View Details</a>
                            </div>
                        </div>
                        <div class="col-lg-4 file-card yellow-bg p-3">
                            <div class="file-header mb-0 d-flex align-items-start">
                                <div class="file-icon"><img
                                        src="https://ui-avatars.com/api/?background=random&rounded=true&name=Mike%20Smith"
                                        width="100%" height="100%" alt=""></div>
                                <div class="file-info">
                                    <h3 class="file-name">Mike Smith</h3>
                                    <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                        <span><strong>Last viewed :</strong> 12 Oct 2025</span>
                                    </div>
                                </div>
                                <div class="e-c-count ms-auto">
                                    <span class="badge contractor">External Contractor</span>
                                </div>
                            </div>

                            <div class="file-actions d-flex justify-content-end gap-2 mt-2 mb-0">
                                <a class="btn btn-success text-white table-sm-btn text-decoration-none" href="#"
                                    download="pexels-pixabay-47547.jpg">View Details</a>
                            </div>
                        </div>
                        <div class="col-lg-4 file-card red-bg p-3">
                            <div class="file-header mb-0 d-flex align-items-start">
                                <div class="file-icon"><img
                                        src="https://ui-avatars.com/api/?background=random&rounded=true&name=Diana%20Nelson"
                                        width="100%" height="100%" alt=""></div>
                                <div class="file-info">
                                    <h3 class="file-name">Diana Nelson</h3>
                                    <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                        <span><strong>Shared on: </strong>Oct 28, 2025</span>
                                    </div>
                                </div>
                                <div class="e-c-count ms-auto">
                                    <span class="badge contractor">External Contractor</span>
                                </div>
                            </div>

                            <div class="file-actions d-flex justify-content-end gap-2 mt-2 mb-0">
                                <a class="btn btn-success text-white table-sm-btn text-decoration-none" href="#"
                                    download="pexels-pixabay-47547.jpg">View Details</a>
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
                                <div class="e-c-count ms-auto">
                                    <span class="badge contractor">External Contractor</span>
                                </div>
                            </div>

                            <div class="file-actions d-flex justify-content-end gap-2 mt-2 mb-0">
                                <a class="btn btn-success text-white table-sm-btn text-decoration-none" href="#"
                                    download="pexels-pixabay-47547.jpg">View Details</a>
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
                                <div class="e-c-count ms-auto">
                                    <span class="badge contractor">External Contractor</span>
                                </div>
                            </div>

                            <div class="file-actions d-flex justify-content-end gap-2 mt-2 mb-0">
                                <a class="btn btn-success text-white table-sm-btn text-decoration-none" href="#"
                                    download="pexels-pixabay-47547.jpg">View Details</a>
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
                                <div class="e-c-count ms-auto">
                                    <span class="badge contractor">External Contractor</span>
                                </div>
                            </div>

                            <div class="file-actions d-flex justify-content-end gap-2 mt-2 mb-0">
                                <a class="btn btn-success text-white table-sm-btn text-decoration-none" href="#"
                                    download="pexels-pixabay-47547.jpg">View Details</a>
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
    </div> --}}

    <!-- Acknowledgement Section -->
    @if (
        ($document->singleDocumentSingleLearner->status == '1' && $document->status != '0') ||
            $document->singleDocumentSingleLearner->status == '2')
        <div class="material-section resources-section acknowledgement-section">
            <div class="section-header border-0 mb-0">
                <div class="">
                    <h2 class="section-title mb-2">Acknowledgement & Signature</h2>
                </div>
            </div>
            <div id="successMessage"
                class="success-message {{ isset($document?->singleDocumentSingleLearner) && $document->singleDocumentSingleLearner->status == '2' ? '' : 'd-none' }}">
                ✅ <strong>Congratulations!</strong>
                <p>You have successfully completed the document acknowledgment. Your digital signature and
                    acknowledgment have been securely saved in our system. You can view or verify your acknowledgment
                    details at any time.</p>
            </div>

            <!-- Terms Checkbox -->
            <div class="terms-checkbox">
                <div class="checkbox-wrapper">
                    <input type="checkbox" name="document_accept" id="document_accept" onchange="validateForm()"
                        {{ isset($document?->singleDocumentSingleLearner) && $document->singleDocumentSingleLearner->status == '2' ? 'checked  disabled' : '' }}>
                    <label for="document_accept" class="checkbox-label">
                        <strong>I Accept and Acknowledge:</strong><br>
                        I confirm that I have carefully read, understood, and agree to comply with all policies,
                        procedures,
                        safety requirements, and guidelines outlined in the documents listed above. I understand that:
                        <ul style="margin: 10px 0 0 20px; line-height: 1.8;">
                            <li>I am responsible for following all safety protocols and procedures</li>
                            <li>Failure to comply may result in disciplinary action or contract termination</li>
                            <li>I will immediately report any safety concerns or violations</li>
                            <li>This acknowledgement is legally binding and will be kept on record</li>
                            <li>I have had the opportunity to ask questions and seek clarification</li>
                        </ul>
                    </label>
                </div>
                <span id="document_accept_error" class="text-danger error-text"></span>
            </div>

            <!-- Digital Signature -->
            <div class="signature-box">
                <h3>Digital Signature</h3>
                <div
                    class="signature-info {{ isset($document?->singleDocumentSingleLearner) && $document->singleDocumentSingleLearner->status == '2' ? 'd-none' : '' }}">
                    <i class="ti ti-info-circle"></i> Please sign in the box below using your mouse or touchscreen.
                    Your
                    signature confirms your identity and acceptance of all documents.
                </div>
                <!-- If document acknowledged then show signature image only -->
                @if (
                    !isset($document?->singleDocumentSingleLearner) ||
                        (isset($document?->singleDocumentSingleLearner) && $document->singleDocumentSingleLearner->status == '1'))
                    <canvas id="signatureCanvas" class="signature-canvas"></canvas>
                    <span id="signature_error" class="text-danger error-text"></span>
                @endif
                <div id="signatureImageContainer" style="margin-top: 15px; display: none;">
                    <img id="savedSignatureImage" src="" alt="Your Signature"
                        style="max-width: 100%; border: 2px solid #28a745; border-radius: 4px;">
                </div>
                @if (isset($document?->singleDocumentSingleLearner) && $document->singleDocumentSingleLearner->status == '2')
                    <div style="margin-top: 15px;">
                        <img src="{{ isset($document?->singleDocumentSingleLearner) && $document->singleDocumentSingleLearner->signature != '' ? asset('storage/' . $document->singleDocumentSingleLearner->signature) : '' }}"
                            alt="Your Signature"
                            style="max-width: 100%; border: 2px solid #28a745; border-radius: 4px;">

                    </div>
                @endif
                <div
                    class="signature-controls {{ isset($document?->singleDocumentSingleLearner) && $document->singleDocumentSingleLearner->status == '2' ? 'd-none' : '' }}">
                    <button class="bntsize table-sm-btn big-btn blackbg" onclick="clearSignature()">
                        <i class="ti ti-trash"></i> Clear Signature
                    </button>
                </div>
            </div>

            <!-- Submit Button -->
            @if (
                !isset($document?->singleDocumentSingleLearner) ||
                    (isset($document?->singleDocumentSingleLearner) && $document->singleDocumentSingleLearner->status == '1'))
                <div class="submit-container">
                    <button class="btn-success bntsize table-sm-btn big-btn text-white text-decoration-none" id="submitBtn" onclick="submitAcknowledgement()">
                        Submit Acknowledgement
                    </button>
                </div>
            @endif
        </div>
    @endif
</div>


@endsection
@section('script')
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

    // Validation function
    function validateForm() {
        let isValid = true;

        // Reset error messages
        document.getElementById('document_accept_error').textContent = '';

        if (canvas) {
            document.getElementById('signature_error').textContent = '';
        }

        // Validate document_accept checkbox
        const documentAccept = document.getElementById('document_accept');
        if (!documentAccept.checked) {
            document.getElementById('document_accept_error').textContent =
                'Please accept and acknowledge the documents.';
            isValid = false;
        }

        // Validate signature canvas
        if (canvas) {
            const signatureExists = checkSignature();
            if (!signatureExists) {
                document.getElementById('signature_error').textContent = 'Please provide your digital signature.';
                isValid = false;
            }
        }

        return isValid;
    }

    // Submit acknowledgement function
    function submitAcknowledgement() {
        // Clear previous errors
        if (canvas) {
            document.getElementById('signature_error').textContent = '';
        }
        document.getElementById('document_accept_error').textContent = '';

        // Validate form
        if (!validateForm()) {
            // Scroll to first error
            const firstError = document.querySelector('.error-text[style*="block"]');
            if (firstError) {
                firstError.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }
            return false;
        }

        // Get signature data
        let signatureData = '';
        if (canvas) {
            signatureData = canvas.toDataURL('image/png');
        }

        // Get form data
        const documentAccept = document.getElementById('document_accept').checked ? 1 : 0;
        const resourceDocumentId = '{{ $document->id ?? '' }}';
        const learnerID = '{{ $learner->id ?? '' }}';

        // Submit via AJAX
        $.ajax({
            url: "{{ route('learner.resources.documents.acknowledge') }}",
            method: 'POST',
            data: {
                resource_document_id: resourceDocumentId,
                learner_id: learnerID,
                document_accept: documentAccept,
                signature: signatureData,
                _token: '{{ csrf_token() }}'
            },
            beforeSend: function() {
                $('#submitBtn').prop('disabled', true).text('Submitting...');
                $('#submitBtn').append(
                    '<span class="spinner-border spinner-border-sm ms-2" role="status" aria-hidden="true"></span>'
                );
            },
            success: function(response) {
                if (response.success) {
                    show_success(response.message || 'Acknowledgement submitted successfully!');
                    if (response.signature_path) {
                        const signatureUrl = response.signature_path;
                        document.getElementById('savedSignatureImage').src = signatureUrl;
                        document.getElementById('signatureImageContainer').style.display = 'block';
                        document.getElementById('signatureCanvas').style.display = 'none';
                        $('.signature-controls').addClass('d-none');
                        $('#document_accept').prop('checked', true).prop('disabled', true);
                        $('#submitBtn').remove();
                        /* Alert Note remove */
                        $('#alertNote').addClass('d-none');
                        /* Signature Info Remove */
                        $('.signature-info').addClass('d-none');
                        $('#successMessage').removeClass('d-none');
                    }
                    // setTimeout(function() {
                    //     location.reload();
                    // }, 1500);
                } else {
                    show_error(response.message || 'Failed to submit acknowledgement.');
                    $('#submitBtn').prop('disabled', false).text('Submit Acknowledgement');
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    if (errors.document_accept) {
                        document.getElementById('document_accept_error').style.display = 'block';
                        document.getElementById('document_accept_error').textContent = errors
                            .document_accept[0];
                    }
                    if (errors.signature) {
                        if (canvas) {
                            document.getElementById('signature_error').style.display = 'block';
                            document.getElementById('signature_error').textContent = errors.signature[0];
                        }
                    }
                } else {
                    show_error('An error occurred. Please try again.');
                }
                $('#submitBtn').prop('disabled', false).text('Submit Acknowledgement');
            }
        });
    }
</script>
@endsection
