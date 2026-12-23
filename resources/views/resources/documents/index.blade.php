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

<div class="main-content">
    <div class="material-section resources-section">
        <div class="section-header border-0 mb-0">
            <h2 class="section-title">Upload Document</h2>
        </div>
        <div class="upload-area text-center" id="uploadArea">
            <form id="uploadForm" enctype="multipart/form-data">
                <div class="course-form-mb upload-resource-title">
                    <label class="contact-label" for="contact-subject">Title <span
                            class="contact-required">*</span></label>
                    <input type="text" name="doc_title" id="doc_title" class="contact-input form-control"
                        placeholder="Enter title" maxlength="255" value="">
                    <span id="doc_title_error" class="text-danger error-text"></span>
                </div>
                <div class="up-pit-rel">
                    <div class="browser-file-bor form-input-icon browserbox p-3">
                        <div class="user-profile">
                            <div id="uploadzip-conv-browser" class="file-img-prev1">
                                <img src="{{ asset('images/upload-icon.svg') }}" alt="">
                            </div>
                            <div class="uploadOuter">
                                <div class="photo-text-cover"> Drag &amp; drop or click to upload</div>
                                <p class="upload-doc-info">Supported formats: PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, JPG,
                                    JPEG, PNG, MP4</p>
                                <p class="upload-doc-info">Maximum file size: 10 MB</p>
                            </div>
                        </div>
                        <span class="dragBox">
                            <input type="file" id="files" class="form-control" multiple="">
                            <div id="files_error" class="invalid-feedback"></div>
                        </span>
                    </div>
                    <div id="previewArea" style="margin-top:20px;"></div>
                    <div id="progressArea" style="margin-top:20px;"></div>
                    <!-- upload documents view -->
                    {{-- <div id="previewArea" style="margin-top:20px;">
                        <div class="file-item"
                            id="file-row-CopperCore-Learning-Advanced-LMS-Software-for-Corporate-Training-Skill-Development-10-29-2025_11_42_AM.png_283984"
                            style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
                            <div><img
                                    src=""
                                    style="height:60px;width:60px;border:1px solid #ccc;"></div>
                            <div style="flex:1;">
                                <div style="display:flex;justify-content:space-between;align-items:center;">
                                    <small
                                        style="font-weight:bold;">CopperCore-Learning-Advanced-LMS-Software-for-Corporate-Training-Skill-Development-10-29-2025_11_42_AM.png</small>
                                    <button type="button" class="remove-btn"
                                        data-key="CopperCore-Learning-Advanced-LMS-Software-for-Corporate-Training-Skill-Development-10-29-2025_11_42_AM.png_283984"
                                        style="cursor:pointer;color:red;"><i class="ti ti-x"></i></button>
                                </div>
                                <div class="progress" style="height:8px;margin-top:5px;">
                                    <div id="progress_Q29wcGVyQ29yZS1MZWFybmluZy1BZHZhbmNlZC1MTVMtU29mdHdhcmUtZm9yLUNvcnBvcmF0ZS1UcmFpbmluZy1Ta2lsbC1EZXZlbG9wbWVudC0xMC0yOS0yMDI1XzExXzQyX0FNLnBuZ18yODM5ODQ"
                                        class="progress-bar bg-info bg-success" style="width: 100%;">100%</div>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                </div>
                <!-- Edited Documents Show -->
                <div id="editedDocuments"></div>

                <div class="note-box mx-auto"><strong>Note: </strong>You can share documents for acknowledgment with
                    learners and external contractors.
                </div>
                <div class="m-3 text-center d-none">
                    <div class="form-cls">
                        <div class="form-check radio-divs">
                            <input type="checkbox" name="learner_type[]" value="0" id="learner_type1"
                                class="form-check-input">
                            <label for="learner_type1" class="form-check-label">External Contractor</label>
                        </div>
                        <div class="form-check radio-divs">
                            <input type="checkbox" name="learner_type[]" value="1" id="learner_type2"
                                class="form-check-input" checked>
                            <label for="learner_type2" class="form-check-label">Employee</label>
                        </div>
                        <div class="form-check radio-divs">
                            <input type="checkbox" name="learner_type[]" value="3" id="learner_type3"
                                class="form-check-input">
                            <label for="learner_type3" class="form-check-label">Internal Contractor</label>
                        </div>
                    </div>
                    <span id="learner_type_error" class="text-danger error-text"></span>
                </div>
                <!-- <div id="group_selection" class="submit-btn col-5" style="display: none;">
                    <select name="group_id" id="group_id" class="form-control select2 select2-hidden-accessible"
                        data-placeholder="Select Groups" data-select2-id="select2-data-group_id" tabindex="-1"
                        aria-hidden="true">
                        <option value="" data-select2-id="select2-data-2-5lqs">Select Group</option>
                        <option value="1">ASARCO Ray Mine Employees</option>
                        <option value="2">ASARCO Hayden Mine Employees</option>
                        <option value="3">ASARCO Mission Mine Employees</option>
                        <option value="4">ASARCO Silver Bell Mine Employees</option>
                        <option value="5">ASARCO Ray Mine Site Specific</option>
                        <option value="6">ASARCO Hayden Mine Site Specific</option>
                        <option value="7">ASARCO Mission Mine Site Specific</option>
                        <option value="8">ASARCO Silver Bell Mine Site Specific</option>
                    </select>
                    <span class="select2 select2-container select2-container--default" dir="ltr"
                        data-select2-id="select2-data-1-2q53" style="width: auto;"><span class="selection"><span
                                class="select2-selection select2-selection--single" role="combobox"
                                aria-haspopup="true" aria-expanded="false" tabindex="0" aria-disabled="false"
                                aria-labelledby="select2-group_id-container"
                                aria-controls="select2-group_id-container"><span class="select2-selection__rendered"
                                    id="select2-group_id-container" role="textbox" aria-readonly="true"
                                    title="Select Groups"><span class="select2-selection__placeholder">Select
                                        Groups</span></span><span class="select2-selection__arrow"
                                    role="presentation"><b role="presentation"></b></span></span></span><span
                            class="dropdown-wrapper" aria-hidden="true"></span></span>
                    <span id="group_id_error" class="invalid-feedback"></span>
                </div> -->
                <div id="course_selection" class="submit-btn col-5">
                    <select name="category" id="category" data-placeholder="Select a category"
                        class="form-control select2">
                        <option value="">Select Category</option>
                        @if ($categories->isNotEmpty())
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->category }}</option>
                            @endforeach
                        @endif
                        <!-- <option value="1">ASARCO Processes</option>
                        <option value="2">ASARCO Procedures</option>
                        <option value="3">ASARCO Documentation</option> -->
                    </select>
                    <span id="category_error" class="text-danger error-text"></span>
                </div>
                <div class="submit-btn col-5 mt-3 text-center">
                    <label class="form-label">Status</label>
                    <div class="form-cls">
                        <div class="form-check radio-divs">
                            <input type="radio" name="status" value="1" id="status1"
                                class="form-check-input" checked>
                            <label for="status1" class="form-check-label">Publish</label>
                        </div>
                        <div class="form-check radio-divs">
                            <input type="radio" name="status" value="0" id="status2"
                                class="form-check-input">
                            <label for="status2" class="form-check-label">Draft</label>
                        </div>
                        <span class="text-danger error-text status_error"></span>
                    </div>
                </div>
                <input type="hidden" id="learning_path_id" name="learning_path_id">
                <a href="javascript:void(0);" class="upload-btn bntsize table-sm-btn big-btn redbg d-none"
                    id="cancelBtn" onclick="cancelEditForm()">
                    Cancel</a>
                <button type="submit" class="upload-btn bntsize table-sm-btn big-btn redbg" id="uploadBtn">Save
                    File</button>
            </form>
            <div class="text-white p-2 rounded-2 mt-3 submit-btn col-5 documentFormNote">
                Note:
                <p class="mb-0">- If any learner has acknowledged the document, then after it will not edit.</p>
                <p>- If document is in <b>Draft status</b>, it will not show to learner.</p>
            </div>
        </div>
    </div>

    <div class="material-section resources-section reports-page minHeightBox">
        <div class="section-header border-0 mb-0">
            <h2 class="section-title">Shared Documents</h2>
            <form id="search-form" class="tablesection" method="POST">
                <div class="select-cls select-cls reports-select-cls">
                    <div class="dt-search w-100"><input type="search" class="dt-input form-control" id="search"
                            name="search" placeholder="Search document" aria-controls="course"
                            onkeyup="searchDocuments()">
                    </div>
                    <div class="d-none">
                    <select id="learner_type_search" name="learner_type_search" class="select2"
                        onchange="loadDocuments()" tabindex="-1" aria-hidden="true">
                        <option value="all">All Type</option>
                        <option value="0">External Contractor</option>
                        <option value="1">Salaried Employee</option>
                        <option value="3">Internal Contractor</option>
                    </select>
                    </div>
                    <select id="category_search" name="category_search" class="select2" onchange="loadDocuments()"
                        tabindex="-1" aria-hidden="true">
                        <option value="all">All Categories</option>
                        @if ($all_categories->isNotEmpty())
                            @foreach ($all_categories as $category)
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
        <form action="" method="GET">
            <div class="legend filter-box mt-0 mb-3 justify-content-end graybgborderNew">
                <label class="legend-item table-sm-btn round-border-btn redbg" for="filterbtncheck1">
                    <input class="btn-check" type="checkbox" name="document_status_search[]" id="filterbtncheck1"
                        value="1">
                    <span>Publish ({{ $publishedCount }})</span>
                </label>
                <label class="legend-item table-sm-btn round-border-btn orangebg" for="filterbtncheck2">
                    <input class="btn-check" type="checkbox" name="document_status_search[]" id="filterbtncheck2"
                        value="0">
                    <span>Draft ({{ $draftCount }})</span>
                </label>
                <label class="legend-item table-sm-btn round-border-btn greenbg" for="filterbtncheck3">
                    <input class="btn-check" type="checkbox" name="document_status_search[]" id="filterbtncheck3"
                        value="2">
                    <span>UnPublish ({{ $unpublishCount }})</span>
                </label>
            </div>
        </form>
        <div class="legend justify-content-end">
            <div class="note-box"><strong>Note: </strong>Use the Status filter with SELECT to allow multiple
                selections.
            </div>
        </div>
        <div style="position: relative;">
            <div id="loader-overlay"
                style="display: none; position: absolute; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.7);  z-index:10;\align-items:center; justify-content:center;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden"><img src="{{ asset('images/li_loader.gif') }}"></span>
                </div>
            </div>
            <div id="document-list">
                @include('resources.documents.documents-list', ['documents' => $documents])
            </div>
            <!-- <div class="row">
                <div class="col-lg-4 file-card border p-3">
                    <div class="file-header mb-0 d-flex align-items-start">
                        {{-- <div class="file-icon"><img src="https://ui-avatars.com/api/?background=random&rounded=true&name=Super%20Admin" width="100%" height="100%" alt=""></div> --}}
                        <div class="file-info">
                            <h3 class="file-name">Equipment Operation Guide</h3>
                            <div class="file-meta d-flex flex-wrap column-gap-2 text-muted small mt-1">
                                <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                <span><i class="ti ti-user"></i> Super Admin</span>
                                <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                <span><i class="ti ti-files"></i> 5 Documents</span>
                            </div>
                            <h5><i class="ti ti-category"></i>Processes</h5>
                        </div>
                    </div>

                    <div class="document-stats status-boxbg">
                        <div class="e-c-count">
                            <span class="stat-label">Shared with:</span>
                            <span class="badge contractor">External Contractor (85)</span>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Unread</div>
                            <div class="stat-value">35</div>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Read</div>
                            <div class="stat-value">28</div>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Acknowledged</div>
                            <div class="stat-value">22</div>
                        </div>
                    </div>

                    <div class="file-actions d-flex justify-content-end gap-2 mt-auto mb-0">
                        <form action="#" method="POST"
                            class="delete-document-form d-inline-block">
                            <input type="hidden" name="" value="" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button
                                class="btn btn-danger deletedocument deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg"
                                data-id="1">Delete</button>
                        </form>
                        <a class="btn btn-success text-white table-sm-btn text-decoration-none"
                            href="{{ route('resources.documents.view', ['id' => 1]) }}"
                            >View & Acknowledge</a>
                    </div>
                </div>
                <div class="col-lg-4 file-card border p-3">
                    <div class="file-header mb-0 d-flex align-items-start">
                        <div class="file-info">
                            <h3 class="file-name">Employee Handbook Update</h3>
                            <div class="file-meta d-flex flex-wrap column-gap-2 text-muted small mt-1">
                                <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                <span><i class="ti ti-user"></i> Super Admin</span>
                                <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                <span><i class="ti ti-files"></i> 1 Document</span>
                            </div>
                            <h5><i class="ti ti-category"></i>Procedures</h5>
                        </div>
                    </div>

                    <div class="document-stats status-boxbg">
                        <div class="e-c-count">
                            <span class="stat-label">Shared with:</span>
                            <span class="badge employee">Employee (135)</span>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Unread</div>
                            <div class="stat-value">22</div>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Read</div>
                            <div class="stat-value">98</div>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Acknowledged</div>
                            <div class="stat-value">15</div>
                        </div>
                    </div>

                    <div class="file-actions d-flex justify-content-end gap-2 mt-auto mb-0">
                        <form action="#" method="POST"
                            class="delete-document-form d-inline-block">
                            <input type="hidden" name="" value="" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button
                                class="btn btn-danger deletedocument deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg"
                                data-id="1">Delete</button>
                        </form>
                        <a class="btn btn-success text-white table-sm-btn text-decoration-none"
                            href="{{ route('resources.documents.view', ['id' => 1]) }}"
                            >View & Acknowledge</a>
                    </div>
                </div>
                <div class="col-lg-4 file-card border p-3">
                    <div class="file-header mb-0 d-flex align-items-start">
                        <div class="file-info">
                            <h3 class="file-name">Equipment Operation Guide</h3>
                            <div class="file-meta d-flex flex-wrap column-gap-2 text-muted small mt-1">
                                <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                <span><i class="ti ti-user"></i> Super Admin</span>
                                <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                <span><i class="ti ti-files"></i> 7 Documents</span>
                            </div>
                            <h5><i class="ti ti-category"></i>Documentation</h5>
                        </div>
                    </div>

                    <div class="document-stats status-boxbg">
                        <div class="e-c-count">
                            <span class="stat-label">Shared with:</span>
                            <span class="badge employee">Employee (200)</span>
                            <span class="badge contractor">External Contractor (100)</span>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Unread</div>
                            <div class="stat-value">50</div>
                            <div class="stat-value">20</div>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Read</div>
                            <div class="stat-value">120</div>
                            <div class="stat-value">55</div>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Acknowledged</div>
                            <div class="stat-value">30</div>
                            <div class="stat-value">25</div>
                        </div>
                    </div>

                    <div class="file-actions d-flex justify-content-end gap-2 mt-auto mb-0">
                        <form action="#" method="POST"
                            class="delete-document-form d-inline-block">
                            <input type="hidden" name="" value="" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button
                                class="btn btn-danger deletedocument deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg"
                                data-id="1">Delete</button>
                        </form>
                        <a class="btn btn-success text-white table-sm-btn text-decoration-none"
                            href="{{ route('resources.documents.view', ['id' => 1]) }}"
                            >View & Acknowledge</a>
                    </div>
                </div>
                <div class="col-lg-4 file-card border p-3">
                    <div class="file-header mb-0 d-flex align-items-start">
                        <div class="file-info">
                            <h3 class="file-name">Equipment Operation Guide</h3>
                            <div class="file-meta d-flex flex-wrap column-gap-2 text-muted small mt-1">
                                <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                <span><i class="ti ti-user"></i> Super Admin</span>
                                <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                <span><i class="ti ti-files"></i> 15 Documents</span>
                            </div>
                            <h5><i class="ti ti-category"></i>Procedures</h5>
                        </div>
                    </div>

                    <div class="document-stats status-boxbg">
                        <div class="e-c-count">
                            <span class="stat-label">Shared with:</span>
                            <span class="badge employee">Employee (135)</span>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Unread</div>
                            <div class="stat-value">25</div>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Read</div>
                            <div class="stat-value">90</div>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Acknowledged</div>
                            <div class="stat-value">20</div>
                        </div>
                    </div>

                    <div class="file-actions d-flex justify-content-end gap-2 mt-auto mb-0">
                        <form action="#" method="POST"
                            class="delete-document-form d-inline-block">
                            <input type="hidden" name="" value="" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button
                                class="btn btn-danger deletedocument deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg"
                                data-id="1">Delete</button>
                        </form>
                        <a class="btn btn-success text-white table-sm-btn text-decoration-none"
                            href="{{ route('resources.documents.view', ['id' => 1]) }}"
                            >View & Acknowledge</a>
                    </div>
                </div>
                <div class="col-lg-4 file-card border p-3">
                    <div class="file-header mb-0 d-flex align-items-start">
                        <div class="file-info">
                            <h3 class="file-name">Equipment Operation Guide</h3>
                            <div class="file-meta d-flex flex-wrap column-gap-2 text-muted small mt-1">
                                <span> <i class="ti ti-calendar-stats"></i> 29 Oct 2025</span>
                                <span><i class="ti ti-user"></i> Super Admin</span>
                                <span><i class="ti ti-aspect-ratio"></i> 0.7 MB</span>
                                <span><i class="ti ti-files"></i> 2 Documents</span>
                            </div>
                            <h5><i class="ti ti-category"></i>Processes</h5>
                        </div>
                    </div>

                    <div class="document-stats status-boxbg">
                        <div class="e-c-count">
                            <span class="stat-label">Shared with:</span>
                            <span class="badge contractor">External Contractor (185)</span>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Unread</div>
                            <div class="stat-value">50</div>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Read</div>
                            <div class="stat-value">85</div>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Acknowledged</div>
                            <div class="stat-value">50</div>
                        </div>
                    </div>

                    <div class="file-actions d-flex justify-content-end gap-2 mt-auto mb-0">
                        <form action="#" method="POST"
                            class="delete-document-form d-inline-block">
                            <input type="hidden" name="" value="" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button
                                class="btn btn-danger deletedocument deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg"
                                data-id="1">Delete</button>
                        </form>
                        <a class="btn btn-success text-white table-sm-btn text-decoration-none"
                            href="{{ route('resources.documents.view', ['id' => 1]) }}"
                            >View & Acknowledge</a>
                    </div>
                </div>
            </div> -->
        </div>

        <!-- <div class="tablesection">
            <div class="dt-container dt-empty-footer">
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
    $('#learner_type_search').select2({
        placeholder: 'Select Type',
        allowClear: true
    });
    $('#category_search').select2({
        placeholder: 'Select Category',
        allowClear: true
    });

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


    $(document).on('click', '#document-list .pagination a', function(e) {
        e.preventDefault();
        let page = $(this).attr('href').split('page=')[1];
        loadDocuments(page);
    });

    $('input[name="document_status_search[]"]').on('click', function() {
        loadDocuments();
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
            url: "{{ route('resources.documents.index') }}" + "?page=" + page,
            data: formData,
            success: function(data) {
                $('#document-list').html(data);
                $("#loader-overlay").hide();
            }
        });
    }


    /* =============
    Start:: Select Documents Progress 
    ============= */
    let selectedFiles = [];
    let progressMap = {}; // Track file key → progress %
    let total_file_size = 0;

    $('#files').on('change', function() {
        const files = Array.from(this.files);
        const allowed = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'mp4',
            'heic',
            'heif'
        ];
        var maxSize = {{ config('custom.document_max_size', 10) }} * 1024 * 1024; // 10 MB
        var total_file_maxSize = {{ config('custom.all_resources_document_max_size', 100) }} * 1024 * 1024; // 100 MB
        let errors = [];

        files.forEach(file => {
            const ext = file.name.split('.').pop().toLowerCase();
            const key = file.name + '_' + file.size;
            
            if (!allowed.includes(ext)) return errors.push(` ${file.name} (invalid type)`);
            if (file.size > maxSize) return errors.push(` ${file.name} (too large)`);
            if (progressMap[key]) return errors.push(` ${file.name} (already added)`);

            // console.log('total_file_maxSize',total_file_maxSize,'Current total size:', total_file_size, 'Adding file:', file.name, 'Size:', file.size);
            total_file_size += file.size;
            if (total_file_size > total_file_maxSize) {
                total_file_size -= file.size; // revert addition
                return errors.push(` ${file.name} (total size {{ config('custom.all_resources_document_max_size', 100) }} MB exceeded)`);
            }

            selectedFiles.push(file);
            progressMap[key] = 0;
        });

        if (errors.length) {
            showError('files', " \n" + errors.join(",\n"));

        }
        renderAll(); // Refresh previews and progress
        this.value = ''; // Reset input to allow re-selection
    });

    function renderAll() {
        $('#clearAll').toggle(selectedFiles.length > 0); // Show/hide master clear
        $('#previewArea').empty();
        $('#progressArea').empty();

        selectedFiles.forEach((file, index) => {
            const ext = file.name.split('.').pop().toLowerCase();
            const key = file.name + '_' + file.size;
            const id = 'progress_' + btoa(key).replace(/[^a-z0-9]/gi, '');

            // === Preview with Close Button ===
            const icon = {
                pdf: '📄',
                heic: '📄',
                heif: '📄',
                xls: '📊',
                xlsx: '📊',
                doc: '📝',
                docx: '📝',
                ppt: '📽️',
                pptx: '📽️'

            } [ext] || '📁';

            let previewHtml =
                `<div class="file-box" id="preview-${key}" style="display:inline-block;position:relative;margin:5px;text-align:center">`;


            let fileRowHtml =
                `<div class="file-item" id="file-row-${key}" style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">`;

            if (['jpg', 'jpeg', 'png'].includes(ext)) {
                const reader = new FileReader();
                reader.onload = e => {
                    fileRowHtml +=
                        `<div><img src="${e.target.result}" style="height:60px;width:60px;border:1px solid #ccc;"></div>`;
                    fileRowHtml += getFileDetailsHTML(file, key, id);
                    $('#previewArea').append(fileRowHtml);
                    animateIfNeeded(id, key);
                };
                reader.readAsDataURL(file);
            } else {
                fileRowHtml += `<div style="font-size:40px;">${icon}</div>`;
                fileRowHtml += getFileDetailsHTML(file, key, id);
                $('#previewArea').append(fileRowHtml);
                animateIfNeeded(id, key);
            }
            // Animate only new
            // if (progressMap[key] === 0) animateProgress(id, key);
        });
    }

    // === Handle remove click ===.
    $(document).on('click', '.remove-btn', function(event) {
        const key = $(this).data('key');
        // Remove from selectedFiles
        selectedFiles = selectedFiles.filter(f => (f.name + '_' + f.size) !== key);
        delete progressMap[key];
        // Re-render everything
        renderAll();
    });

    function getFileDetailsHTML(file, key, id) {
        return `
        <div style="flex:1;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <small style="font-weight:bold;">${file.name}</small>
                <button type="button" class="remove-btn" data-key="${key}" style="cursor:pointer;color:red;"><i class="ti ti-x"></i></button>
            </div>
            <div class="progress" style="height:8px;margin-top:5px;">
                <div id="${id}" class="progress-bar bg-info" style="width:${progressMap[key]}%;">${progressMap[key]}%</div>
            </div>
        </div>
        </div>`;
    }

    function animateIfNeeded(id, key) {
        if (progressMap[key] === 0) animateProgress(id, key);
    }

    function animateProgress(id, key) {
        let percent = 1;
        const bar = $('#' + id);
        const interval = setInterval(() => {
            percent += Math.floor(Math.random() * 10) + 1;
            if (percent >= 100) {
                percent = 100;
                clearInterval(interval);
                bar.addClass('bg-success');
            }
            progressMap[key] = percent;
            bar.css('width', percent + '%').text(percent + '%');
        }, 80);
    }

    /* =============
    End:: Select Documents Progress 
    ============= */

    function showError(id, message) {
        $('#' + id).addClass('is-invalid');
        $('#' + id + '_error').text(message);
    }

    /* =============
    Start:: Store Document or Update Document
    ============= */
    let editedDocumentId = null;
    let oldFiles = [];
    let oldRemovedFiles = [];

    $('#uploadBtn').on('click', function(e) {
        e.preventDefault();
        $('.text-danger').text('');
        $('.is-invalid').removeClass('is-invalid');
        let hasError = false;

        if (!$('#doc_title').val()) {
            showError('doc_title', 'Please enter document title.');
            hasError = true;
        }
        if (!selectedFiles.length && (editedDocumentId == null || editedDocumentId == '')) {
            showError('files', 'Please select at least one file.');
            hasError = true;
        }
        if (!$('input[name="learner_type[]"]:checked').length) {
            showError('learner_type', 'Please select at least one learner type.');
            hasError = true;
        }
        if ($('#category').val() === null || $('#category').val() === '') {
            showError('category', 'Please select a category.');
            hasError = true;
        }


        if (hasError) return;

        let formData = new FormData();

        // Append each selected file
        selectedFiles.forEach((file, i) => {
            formData.append('files[]', file);
        });

        // If needed, add other form fields:
        let learnerTypes = [];
        $('input[name="learner_type[]"]:checked').each(function() {
            learnerTypes.push($(this).val());
        });
        learnerTypes.forEach(function(value) {
            formData.append('learner_type[]', value);
        });
        formData.append('doc_title', $('#doc_title').val() ?? '');
        formData.append('category', $('#category').val() ?? '');
        formData.append('status', $('input[name="status"]:checked').val());

        let url = '';
        console.log(editedDocumentId);
        if (editedDocumentId != null && editedDocumentId != '') {
            formData.append('old_removed_files', oldRemovedFiles.join(','));
            url = "{{ route('resources.documents.update', ':id') }}";
            url = url.replace(':id', editedDocumentId);
        } else {
            url = "{{ route('resources.documents.store') }}";
        }

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}' // Laravel CSRF
            },
            beforeSend: function() {
                if (editedDocumentId != null && editedDocumentId != '') {
                    $('#uploadBtn').prop('disabled', true).text("Updating...");
                } else {
                    $('#uploadBtn').prop('disabled', true).text("Uploading...");
                }
                $('#uploadBtn').append(
                    '<span class="spinner-border spinner-border-sm ms-2" role="status" aria-hidden="true"></span>'
                );
            },
            success: function(response) {
                if (response.success) {
                    show_success(response.message || "Upload successful!");
                    selectedFiles = [];
                    progressMap = {};
                    $("#uploadForm")[0].reset();
                    $('#course_id').val('').trigger('change');
                    loadDocuments();
                    renderAll(); // Clears previews
                    cancelEditForm();
                } else {
                    showError(response.message || 'Something went wrong, please try again later.');
                }
            },
            error: function(xhr) {
                show_error(xhr.responseText);
            },
            complete: function() {
                $('#uploadBtn').prop('disabled', false).text("Save file");
            }
        });
    });
    /* =============
    End:: Store Document or Update Document
    ============= */

    /* =============
    Start:: Edit Document
    ============= */
    function editDocument(documentId) {
        let url = "{{ route('resources.documents.edit', ':id') }}";
        url = url.replace(':id', documentId);
        $.ajax({
            url: url,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    editedDocumentId = response.data.id;
                    $('#doc_title').val(response.data.doc_title);
                    /* Show Learner Type - Employee, External Contractor */
                    let learnerTypes = response.data.learner_type ? response.data.learner_type.split(',') :
                        [];
                    $('input[name="learner_type[]"]').prop('checked', false); // Uncheck all
                    learnerTypes.forEach(function(value) {
                        $('input[name="learner_type[]"][value="' + value + '"]').prop('checked',
                            true);
                    });
                    /* Category Select */
                    $('#category').val(response.data.resource_category_id).trigger('change');
                    /* Publis or Draft Show Status */
                    if (response.data.status == 1) {
                        $('input[name="status"][value="1"]').prop('checked', true);
                    } else {
                        $('input[name="status"][value="0"]').prop('checked', true);
                    }
                    /* Edited Files */
                    if (response.data.files && response.data.files.length) {
                        let fileData = EditFilesList(response.data.files);
                        $('#editedDocuments').html(fileData.htmlView);
                    } else {
                        $('#editedDocuments').html('');
                        oldFiles = [];
                    }
                    $('#uploadBtn').text('Update File');
                    $('#cancelBtn').removeClass('d-none');

                    // Scroll to title box
                    $('html, body').animate({
                        scrollTop: $('#doc_title').offset().top - 100
                    }, 0);
                } else {
                    show_error(response.message || 'something went wrong, please try again later.');
                }
            },
            error: function(xhr) {
                show_error(xhr.responseText || 'something went wrong, please try again later.');
            }
        });
    }

    function EditFilesList(files) {
        let htmlView = '<div class="dash-resent-comp dashboard-resent-sec title-table-head-sec mb-0">';
        htmlView += '<div class="wrapper row justify-content-center">';
        if (files.length > 0) {
            files.forEach(function(file) {
                oldFiles.push(file.id);

                // Get file extension
                const fileName = file.file_name || '';
                const fileExtension = fileName.split('.').pop().toLowerCase();
                const fileExtensionUpper = fileExtension.toUpperCase();

                // Format file size using JavaScript function
                const fileSizeFormatted = format_file_size(file.file_size);

                htmlView += '<div class="col-xxl-4 col-lg-6 col-md-6" id="old_file_' + file.id + '">';
                htmlView += '<div class="session-box yellow-bg editedFileBox">';
                htmlView += '<div class="file-icon-large ' + fileExtension + '">' + fileExtensionUpper +
                    ' <div class="file-size">' + fileSizeFormatted + '</div></div>';
                htmlView += '<div class="session-content"><h3 class="session-title">' + file.file_name +
                    '</h3></div>';
                htmlView += '<button class="download-btn btn-pos" onclick="removeOldFile(' + file.id +
                    ')"><i class="ti ti-trash"></i></button>';
                htmlView += '</div>';
                htmlView += '</div>';
            });
        }

        htmlView += '</div></div>';
        let fileData = {
            'htmlView': htmlView
        };
        return fileData;
    }
    /* =============
    End:: Edit Document
    ============= */

    // File Size from Bytes to MB converter
    function format_file_size(bytes, precision = 2) {
        bytes = parseInt(bytes) || 0;

        if (bytes >= 1073741824) {
            return parseFloat((bytes / 1073741824).toFixed(precision)) + ' GB';
        } else if (bytes >= 1048576) {
            return parseFloat((bytes / 1048576).toFixed(precision)) + ' MB';
        } else if (bytes >= 1024) {
            return parseFloat((bytes / 1024).toFixed(precision)) + ' KB';
        } else {
            return bytes + ' bytes';
        }
    }

    /* Remove Old File */
    function removeOldFile(fileId) {
        oldFiles = oldFiles.map(String).filter(id => id !== fileId.toString());
        oldRemovedFiles.push(fileId.toString());
        // Remove from HTML
        $('#old_file_' + fileId).remove();
    }

    /* =============
    Start:: Reset Document Form
    ============= */
    function cancelEditForm() {
        editedDocumentId = null;
        oldFiles = [];
        oldRemovedFiles = [];
        $('#uploadForm')[0].reset();
        $('#editedDocuments').html('');
        $('#uploadBtn').text('Save file');
        $('#cancelBtn').addClass('d-none');
    }
    /* =============
    End:: Reset Document Form
    ============= */

    /* =============
    Start:: Delete Document
    ============= */
    function deleteDocument(id) {
        let documentId = id;

        let url = "{{ route('resources.documents.idDeletable', ':id') }}";
        url = url.replace(':id', documentId);
        $.ajax({
            url: url,
            method: 'GET',
            success: function(response) {

                let title, content, btnName, new_url, method;
                if (response.is_deletable == true) {
                    title = 'Are you sure?';
                    content = response.message;
                    btnName = 'Delete';
                    new_url = "{{ route('resources.documents.destroy', ':id') }}".replace(':id',
                        documentId);
                    method = 'DELETE';
                } else {
                    title = 'Alert!';
                    content = response.message;
                    btnName = 'UnPublish';
                    new_url = "{{ route('resources.documents.deactive', ':id') }}".replace(':id',
                        documentId);
                    method = 'POST';
                }

                Swal.fire({
                    title: title,
                    html: content,
                    icon: 'warning', // Set the icon to warning
                    showCancelButton: true, // Display a cancel button
                    confirmButtonText: btnName, // Text for the confirm button
                    customClass: {
                        popup: 'my-custom-popup cust-pop-mess delete-popup-note', // Custom class for the popup
                        title: 'my-custom-title', // Custom class for the title
                        confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
                        cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
                        icon: 'my-custom-icon swal2-warning'
                    }

                }).then((result) => {
                    if (result.isConfirmed) {
                        if (method == 'POST' || method == 'DELETE') {
                            $.ajax({
                                url: new_url,
                                type: method,
                                data: {
                                    _method: method,
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    if (response.success) {
                                        loadDocuments();
                                        show_success(response.message);
                                    } else {
                                        show_error(response.message ||
                                            'Something went wrong, please try again later.'
                                        );
                                    }
                                }
                            });
                        } else {
                            form.submit(); // Submit form if confirmed
                        }
                    }
                });
            },
            error: function(xhr) {
                show_error(xhr.responseText || 'Something went wrong, please try again later.');
            }
        });
    }
    /* =============
    End:: Delete Document
    ============= */

    /* =============
    Start:: Active Document
    ============= */
    function publishDocument(id) {
        let documentId = id;

        let new_url = "{{ route('resources.documents.publish', ':id') }}".replace(':id', documentId);
        Swal.fire({
            title: 'Are you sure?',
            html: 'You want to publish this document again?',
            icon: 'warning', // Set the icon to warning
            showCancelButton: true, // Display a cancel button
            confirmButtonText: 'Publish', // Text for the confirm button
            customClass: {
                popup: 'my-custom-popup cust-pop-mess delete-popup-note', // Custom class for the popup
                title: 'my-custom-title', // Custom class for the title
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
                icon: 'my-custom-icon swal2-warning'
            }

        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: new_url,
                    type: 'POST',
                    data: {
                        _method: 'POSt',
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            loadDocuments();
                            show_success(response.message);
                        } else {
                            show_error(response.message ||
                                'Something went wrong, please try again later.');
                        }
                    }
                });
            }
        });
    }
    /* =============
    End:: Active Document
    ============= */
</script>
@endsection
