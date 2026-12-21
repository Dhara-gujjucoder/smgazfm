@extends('layouts.module')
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

<div class="dashboard-big-box">
    <div class="row">
        <div class="col-md-6 col-lg-3">

            <div class="dash-top-boxs">
                <a href="#" class="main-boxbg orange-gred-bg">
                    <div class="boxicon-round-cor"><i class="ti ti-book"></i></div>
                    <div class="coun-title-main">
                        <h3>{{ $total_documents }}</h3>
                        <div class="box-sib-title">Documents</div>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="dash-top-boxs">
                <a href="#" class="main-boxbg redbg">
                    <div class="boxicon-round-cor"><i class="ti ti-user"></i></div>
                    <div class="coun-title-main">
                        <h3>{{ $unread }}</h3>
                        <div class="box-sib-title">Unread</div>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="dash-top-boxs">
                <a href="#" class="main-boxbg orangebg">
                    <div class="boxicon-round-cor"><i class="ti ti-rosette-discount-check"></i></div>
                    <div class="coun-title-main">
                        <!-- Count needs to be change based on learning path -->
                        <h3>{{ $read }}</h3>
                        <div class="box-sib-title">Read</div>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="dash-top-boxs">
                <a href="#" class="main-boxbg greenbg">
                    <div class="boxicon-round-cor"><i class="ti ti-users-group"></i></div>
                    <div class="coun-title-main">
                        <h3>{{ $acknowledge }}</h3>
                        <div class="box-sib-title">Acknowledged</div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="main-content">
    <div class="material-section resources-section">
        <div class="section-header border-0 mb-2">
            <h2 class="section-title">Shared Documents</h2>
            <form id="search-form" class="tablesection pb-0" method="POST">
                <div class="select-cls">
                    <div class="dt-search w-100"><input type="search" class="dt-input form-control" id="search"
                            name="search" placeholder="Search document" aria-controls="course"
                            onkeyup="searchDocuments()">
                    </div>
                    <select id="category_search" name="category_search" class="select2" onchange="loadDocuments()" tabindex="-1"
                        aria-hidden="true" data-placeholder="Select Category">
                        <option value="all">All Categories</option>
                        @if($categories->isNotEmpty())
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->category }}</option>
                            @endforeach
                        @endif
                        <!-- <option value="0">Select Category</option>
                        <option value="1">ASARCO Processes</option>
                        <option value="2">ASARCO Procedures</option>
                        <option value="3">ASARCO Documentation</option> -->
                    </select>
                </div>
            </form>
        </div>

        <div class="wrappers">
            <form id="status-form" method="POST">
                <div class="legend filter-box mt-0 mb-3 justify-content-end">
                    <label class="legend-item table-sm-btn round-border-btn redbg" for="filterbtncheck1">
                        <input class="btn-check" type="checkbox" name="document_status_search[]" id="filterbtncheck1" value="0">
                        <span>Unread</span>
                    </label>
                    <label class="legend-item table-sm-btn round-border-btn orangebg" for="filterbtncheck2">
                        <input class="btn-check" type="checkbox" name="document_status_search[]" id="filterbtncheck2" value="1">
                        <span>Read</span>
                    </label>
                    <label class="legend-item table-sm-btn round-border-btn greenbg" for="filterbtncheck3">
                        <input class="btn-check" type="checkbox" name="document_status_search[]" id="filterbtncheck3" value="2">
                        <span>Acknowledged</span>
                    </label>
                </div>
            </form>
            <div class="legend justify-content-end">
                <div class="note-box"><strong>Note: </strong>Use the Status filter with SELECT to allow multiple selections.
                </div>
            </div>
        </div>

        <div class="acknowled-status position-relative reports-page minHeightBox">
            <div id="loader-overlay"
                style="display: none; position: absolute; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.7);  z-index:10;\align-items:center; justify-content:center;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden"><img
                            src="{{ asset('images/li_loader.gif') }}"></span>
                </div>
            </div>
            <div id="document-list">
                @include('resources.documents.learner.documents-list', ['documents' => $documents])
            </div>
            <!-- <div class="row">
                <div class="col-lg-4 file-card red-bg p-3">
                    <div class="file-header mb-0 d-flex align-items-start">
                        {{-- <div class="file-icon"><img src="https://ui-avatars.com/api/?background=random&rounded=true&name=Super%20Admin" width="100%" height="100%" alt=""></div> --}}
                        <div class="file-info">
                            <h3 class="file-name">Heavy Equipment Operation Guide</h3>
                            <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                <span><i class="ti ti-user"></i> Super Admin</span>
                                <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                <span><i class="ti ti-files"></i> 5 Documents</span>
                            </div>
                            <h5 title="Categories"><i class="ti ti-category"></i>Processes</h5>
                        </div>
                    </div>



                    <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                        <a class="btn btn-success text-white table-sm-btn text-decoration-none"
                            href="{{ route('learner.resources.documents.view', 1) }}">View Documents</a>
                    </div>
                </div>
                <div class="col-lg-4 file-card yellow-bg p-3">
                    <div class="file-header mb-0 d-flex align-items-start">
                        <div class="file-info">
                            <h3 class="file-name">Emergency Response Procedures</h3>
                            <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                <span><i class="ti ti-user"></i> Super Admin</span>
                                <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                <span><i class="ti ti-files"></i> 1 Document</span>
                            </div>
                            <h5 title="Categories"><i class="ti ti-category"></i>Procedures</h5>
                        </div>
                    </div>

                    <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                        <form action="http://192.168.0.169/lms/asarco_smartlearn/public/document/1" method="POST"
                            class="delete-document-form d-inline-block">
                            <input type="hidden" name="" value="" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <a class="btn text-white table-sm-btn orangebg text-decoration-none"
                                href="#">Acknowledgement Pending</a>
                        </form>
                    </div>
                </div>
                <div class="col-lg-4 file-card green-bg p-3">
                    <div class="file-header mb-0 d-flex align-items-start">
                        <div class="file-info">
                            <h3 class="file-name">Safety Training Manual 2025</h3>
                            <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                <span><i class="ti ti-user"></i> Super Admin</span>
                                <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                <span><i class="ti ti-files"></i> 7 Documents</span>
                            </div>
                            <h5 title="Categories"><i class="ti ti-category"></i>Documentation</h5>
                        </div>
                    </div>

                    <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                        <a class="btn btn-success text-white table-sm-btn text-decoration-none" href="#">View
                            Documents</a>
                    </div>
                </div>
                <div class="col-lg-4 file-card green-bg p-3">
                    <div class="file-header mb-0 d-flex align-items-start">
                        {{-- <div class="file-icon"><img src="https://ui-avatars.com/api/?background=random&rounded=true&name=Super%20Admin" width="100%" height="100%" alt=""></div> --}}
                        <div class="file-info">
                            <h3 class="file-name">COVID-19 Safety Protocol Update</h3>
                            <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                <span><i class="ti ti-user"></i> Super Admin</span>
                                <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                <span><i class="ti ti-files"></i> 5 Documents</span>
                            </div>
                            <h5 title="Categories"><i class="ti ti-category"></i>Processes</h5>
                        </div>
                    </div>

                    <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                        <a class="btn btn-success text-white table-sm-btn text-decoration-none" href="#">View
                            Documents</a>
                    </div>
                </div>
                <div class="col-lg-4 file-card red-bg p-3">
                    <div class="file-header mb-0 d-flex align-items-start">
                        <div class="file-info">
                            <h3 class="file-name">Site Safety Induction Manual</h3>
                            <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                <span><i class="ti ti-user"></i> Super Admin</span>
                                <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                <span><i class="ti ti-files"></i> 1 Document</span>
                            </div>
                            <h5 title="Categories"><i class="ti ti-category"></i>Procedures</h5>
                        </div>
                    </div>

                    <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                        <button
                            class="btn btn-danger deletedocument deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg"
                            data-id="1">Unread Document</button>
                    </div>
                </div>
                <div class="col-lg-4 file-card yellow-bg p-3">
                    <div class="file-header mb-0 d-flex align-items-start">
                        <div class="file-info">
                            <h3 class="file-name">Scaffolding Installation Guide</h3>
                            <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                <span><i class="ti ti-user"></i> Super Admin</span>
                                <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                <span><i class="ti ti-files"></i> 7 Documents</span>
                            </div>
                            <h5 title="Categories"><i class="ti ti-category"></i>Documentation</h5>
                        </div>
                    </div>

                    <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                        <form action="http://192.168.0.169/lms/asarco_smartlearn/public/document/1" method="POST"
                            class="delete-document-form d-inline-block">
                            <input type="hidden" name="" value="" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <a class="btn text-white table-sm-btn orangebg text-decoration-none"
                                href="#">Acknowledgement Pending</a>
                        </form>
                    </div>
                </div>
                <div class="col-lg-4 file-card red-bg p-3">
                    <div class="file-header mb-0 d-flex align-items-start">
                        {{-- <div class="file-icon"><img src="https://ui-avatars.com/api/?background=random&rounded=true&name=Super%20Admin" width="100%" height="100%" alt=""></div> --}}
                        <div class="file-info">
                            <h3 class="file-name">Heavy Equipment Operation Guide</h3>
                            <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                <span><i class="ti ti-user"></i> Super Admin</span>
                                <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                <span><i class="ti ti-files"></i> 5 Documents</span>
                            </div>
                            <h5 title="Categories"><i class="ti ti-category"></i>Processes</h5>
                        </div>
                    </div>

                    <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                        <button
                            class="btn btn-danger deletedocument deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg"
                            data-id="1">Unread Document</button>
                    </div>
                </div>
                <div class="col-lg-4 file-card yellow-bg p-3">
                    <div class="file-header mb-0 d-flex align-items-start">
                        <div class="file-info">
                            <h3 class="file-name">Emergency Response Procedures</h3>
                            <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                <span><i class="ti ti-user"></i> Super Admin</span>
                                <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                <span><i class="ti ti-files"></i> 1 Document</span>
                            </div>
                            <h5 title="Categories"><i class="ti ti-category"></i>Procedures</h5>
                        </div>
                    </div>

                    <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                        <form action="http://192.168.0.169/lms/asarco_smartlearn/public/document/1" method="POST"
                            class="delete-document-form d-inline-block">
                            <input type="hidden" name="" value="" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <a class="btn text-white table-sm-btn orangebg text-decoration-none"
                                href="#">Acknowledgement Pending</a>
                        </form>
                    </div>
                </div>
                <div class="col-lg-4 file-card green-bg p-3">
                    <div class="file-header mb-0 d-flex align-items-start">
                        <div class="file-info">
                            <h3 class="file-name">Safety Training Manual 2025</h3>
                            <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                <span><i class="ti ti-user"></i> Super Admin</span>
                                <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                <span><i class="ti ti-files"></i> 7 Documents</span>
                            </div>
                            <h5 title="Categories"><i class="ti ti-category"></i>Documentation</h5>
                        </div>
                    </div>

                    <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                        <a class="btn btn-success text-white table-sm-btn text-decoration-none" href="#">View
                            Documents</a>
                    </div>
                </div>
                <div class="col-lg-4 file-card green-bg p-3">
                    <div class="file-header mb-0 d-flex align-items-start">
                        {{-- <div class="file-icon"><img src="https://ui-avatars.com/api/?background=random&rounded=true&name=Super%20Admin" width="100%" height="100%" alt=""></div> --}}
                        <div class="file-info">
                            <h3 class="file-name">COVID-19 Safety Protocol Update</h3>
                            <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                <span><i class="ti ti-user"></i> Super Admin</span>
                                <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                <span><i class="ti ti-files"></i> 5 Documents</span>
                            </div>
                            <h5 title="Categories"><i class="ti ti-category"></i>Processes</h5>
                        </div>
                    </div>

                    <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                        <a class="btn btn-success text-white table-sm-btn text-decoration-none" href="#">View
                            Documents</a>
                    </div>
                </div>
                <div class="col-lg-4 file-card red-bg p-3">
                    <div class="file-header mb-0 d-flex align-items-start">
                        <div class="file-info">
                            <h3 class="file-name">Site Safety Induction Manual</h3>
                            <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                <span><i class="ti ti-user"></i> Super Admin</span>
                                <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                <span><i class="ti ti-files"></i> 1 Document</span>
                            </div>
                            <h5 title="Categories"><i class="ti ti-category"></i>Procedures</h5>
                        </div>
                    </div>

                    <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                        <button
                            class="btn btn-danger deletedocument deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg"
                            data-id="1">Unread Document</button>
                    </div>
                </div>
                <div class="col-lg-4 file-card yellow-bg p-3">
                    <div class="file-header mb-0 d-flex align-items-start">
                        <div class="file-info">
                            <h3 class="file-name">Scaffolding Installation Guide</h3>
                            <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                                <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                <span><i class="ti ti-user"></i> Super Admin</span>
                                <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                <span><i class="ti ti-files"></i> 7 Documents</span>
                            </div>
                            <h5 title="Categories"><i class="ti ti-category"></i>Documentation</h5>
                        </div>
                    </div>

                    <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                        <form action="http://192.168.0.169/lms/asarco_smartlearn/public/document/1" method="POST"
                            class="delete-document-form d-inline-block">
                            <input type="hidden" name="" value="" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <a class="btn text-white table-sm-btn orangebg text-decoration-none"
                                href="#">Acknowledgement Pending</a>
                        </form>
                    </div>
                </div>
            </div> -->
        </div>

        <!-- <div class="tablesection pb-0">
            <div class="dt-container dt-empty-footer d-flex align-items-center justify-content-between">
                <div class="dt-info" aria-live="polite" id="scorm_track_info" role="status">Showing 1 to 20 of 515
                    entries</div>
                <div class="dt-paging">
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
        let dataArr = $('input[name="document_status_search[]"]:checked').map(function() { return $(this).val(); }).get();
        if(dataArr.length > 0){
            formData1 = 'document_status_search=' + dataArr;
            formData += '&' + formData1;
        }
        let type = '';
        $.ajax({
            url: "{{ route('learner.resources.documents.index') }}" + "?page=" + page,
            data: formData,
            success: function(data) {
                $('#document-list').html(data);
                $("#loader-overlay").hide();
            }
        });
    }
</script>
@endsection
