@extends('layouts.main')



@section('custom_style')
<link href="{{ asset('css/new-doc.css') }}" rel="stylesheet">
<link href="{{ asset('css/new-doc-responsive.css') }}" rel="stylesheet">
<link href="{{ asset('css/resources.css') }}" rel="stylesheet">
<link href="{{ asset('css/resources-responsive.css') }}" rel="stylesheet">
<link href="{{ asset('css/msha_form.css') }}" rel="stylesheet">
@endsection

@section('content')
@php
$documentList = $documentList ?? [];
$outstandingCount = collect($documentList)->where('class', 'Signature required')->whereIn('status_label', ['Overdue', 'Pending'])->count();
$categories = collect($documentList)->pluck('category')->unique()->values();
@endphp

<div class="main-content">
    <div class="dashboard-middle-wrapper dc-wrap">
        <div>
            <p class="dc-eyebrow">SOW-02 · COPPER CORE DEVELOPMENT PROGRAM</p>
            <!-- <h2 class="fw-bold mb-1">{{ $page_title ?? 'Controlled Documents' }}</h2> -->
            <h2 class="fw-bold mb-1">My Documents</h2>
            <p class="mb-0 text-muted">Review and sign the controlled documents assigned to you.</p>
        </div>
        <div class="row g-3">
            <div class="col-lg-12" id="docTableCol">
                <div class="">
                    <form id="search-form" class="tablesection pb-0 dc-learner-toolbar" onsubmit="return false;">
                        <div class="select-cls">
                            <div class="dt-search">
                                <input type="search" class="dt-input form-control" id="search"
                                    name="search" placeholder="Search document">
                            </div>
                            <select id="category_search" name="category_search" class="select2"
                                data-placeholder="All Categories">
                                <option value="all">All Categories</option>
                                @foreach ($categories as $categoryName)
                                <option value="{{ $categoryName }}">{{ $categoryName }}</option>
                                @endforeach
                            </select>
                            <select id="docFilterClassification" class="form-control select2">
                                <option value="all">All classifications</option>
                                <option value="signature_required">Signature required</option>
                                <option value="company_document">Company document</option>
                            </select>
                           
                        </div>
                        
                    </form>
                    <div class="legend justify-content-end">
                        <div class="note-box mb-0"><strong>Note: </strong>Use the Status filter with SELECT to allow multiple selections.</div>
                    </div>
                     <div class="legend filter-box mb-0 justify-content-end">
                                <span id="signatureStatusFilters" class="document-cls">
                                    <label class="legend-item table-sm-btn round-border-btn redbg" for="filterbtncheck1">
                                        <input class="btn-check" type="checkbox" name="document_status_search[]" id="filterbtncheck1" value="0">
                                        <span>Overdue</span>
                                    </label>
                                    <label class="legend-item table-sm-btn round-border-btn orangebg" for="filterbtncheck2">
                                        <input class="btn-check" type="checkbox" name="document_status_search[]" id="filterbtncheck2" value="1">
                                        <span>Pending</span>
                                    </label>
                                    <label class="legend-item table-sm-btn round-border-btn greenbg" for="filterbtncheck3">
                                        <input class="btn-check" type="checkbox" name="document_status_search[]" id="filterbtncheck3" value="2">
                                        <span>Signed</span>
                                    </label>
                                </span>
                                <span id="companyStatusFilters" class="d-none document-cls">
                                    <label class="legend-item table-sm-btn round-border-btn blackbg" for="filterbtncheck4">
                                        <input class="btn-check" type="checkbox" name="document_status_search[]" id="filterbtncheck4" value="unread">
                                        <span>Unread</span>
                                    </label>
                                    <label class="legend-item table-sm-btn round-border-btn greenbg" for="filterbtncheck5">
                                        <input class="btn-check" type="checkbox" name="document_status_search[]" id="filterbtncheck5" value="read">
                                        <span>Read</span>
                                    </label>
                                </span>
                            </div>
                </div>
                <div class="wf-panel-head">
                    <h5 id="docListHeading">Documents requiring my signature</h5>
                    <span class="sm-pill red" id="outstandingCount">{{ $outstandingCount }} outstanding</span>
                </div>
                <div class="dv-rec-table">
                    <div class="dv-rec-table-head">
                        <span class="dt-orderable-asc dt-orderable-desc" data-sort="document" role="button">
                            Document<span class="dt-column-order"></span>
                        </span>
                        <span class="dt-orderable-asc dt-orderable-desc" data-sort="class" role="button">
                            Classification<span class="dt-column-order"></span>
                        </span>
                        <span class="dt-orderable-asc dt-orderable-desc" data-sort="category" role="button">
                            Category<span class="dt-column-order"></span>
                        </span>
                        <span class="dt-orderable-asc dt-orderable-desc" data-sort="status" role="button">
                            Status<span class="dt-column-order"></span>
                        </span>
                        <span class="dt-orderable-asc dt-orderable-desc" data-sort="date" role="button">
                            Date<span class="dt-column-order"></span>
                        </span>
                    </div>
                    @forelse ($documentList as $item)
                    @php $isSignature = stripos($item['class'], 'signature') !== false; @endphp
                    <div class="dv-rec-table-row js-open-record js-doc-row"
                        data-doc-id="{{ $item['id'] ?? '' }}"
                        data-search="{{ strtolower($item['title'] . ' ' . $item['code'] . ' ' . $item['category']) }}"
                        data-category="{{ $item['category'] }}"
                        data-status="{{ $item['learner_status'] }}"
                        data-name="{{ $item['title'] }}"
                        data-class="{{ $item['class'] }}"
                        data-sort-document="{{ $item['title'] }}"
                        data-sort-class="{{ $item['class'] }}"
                        data-sort-category="{{ $item['category'] }}"
                        data-sort-status="{{ $item['status_label'] }}"
                        data-sort-date="{{ $item['updated'] }}"
                        data-meta="{{ $item['code'] }} · Updated {{ $item['updated'] }}"
                        data-version="{{ $item['version'] }}"
                        data-effective="{{ $item['effective'] }}"
                        data-icon="{{ $item['icon'] }}"
                        data-icon-tone="{{ $item['icon_tone'] }}"
                        data-file="{{ $item['file'] }}"
                        data-signature="{{ $isSignature ? '1' : '0' }}"
                        data-track-read="{{ !empty($item['track_read']) ? '1' : '0' }}"
                        data-classification="{{ $isSignature ? 'signature_required' : 'company_document' }}">
                        <div class="dv-rec-person">
                            <div class="dd-doc-ico {{ $item['icon_tone'] }}"><i class="ti {{ $item['icon'] }}"></i></div>
                            <div>
                                <b>{{ $item['title'] }}</b>
                                <small>{{ $item['code'] }} · Updated {{ $item['updated'] }}</small>
                            </div>
                        </div>
                        <span class="sm-pill {{ $item['icon_tone'] }}">{{ $item['class'] }}</span>
                        <span>{{ $item['category'] }}</span>
                        <span class="sm-pill {{ $item['status_pill'] }} js-doc-status">{{ $item['status_label'] }}</span>
                        <span class="dv-rec-date">{{ $item['updated'] }}</span>
                    </div>
                    @empty
                    <p class="cdb-history-empty mb-0 p-3">No published documents are assigned to you yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="col-lg-4 d-none" id="docRecordCol">

                <div class="bg-white border record-cls p-3 h-100 dd-rec">
                    <div class="dd-rec-head">
                        <h6>Document control record</h6>
                        <span class="dd-dots" style="cursor:pointer;" id="docRecordClose"><i class="ti ti-x"></i></span>
                    </div>

                    <div class="dd-rec-card">
                        <div>
                            <div class="dd-doc-row mb-2">
                                <div class="dd-doc-ico blue" id="recIco"><i class="ti ti-file-text"></i></div>
                                <b id="recClass">—</b>
                            </div>
                            <h5 id="recName">—</h5>
                            <p id="recMeta">—</p>
                        </div>
                    </div>

                    <div class="dd-meta" id="companyDetailBox">
                        <div>
                            <small>Classification</small>
                            <b id="recClassMeta">—</b>
                        </div>
                        <div>
                            <small>Current version</small>
                            <b id="recVersion">—</b>
                        </div>
                        <div class="full">
                            <small>Due date</small>
                            <b id="recEffective">—</b>
                        </div>
                    </div>

                    <div class="cdb-files-readonly" id="docSourceBox">
                        <small>Attached files</small>
                        <p class="cdb-file-hint mb-2" id="recFileHint"></p>
                        <div class="dv-file-list" id="recFileList">
                            <p class="cdb-history-empty mb-0">No files attached.</p>
                        </div>
                    </div>

                    <!-- <div id="companyAckBox">
                        <div class="dd-vh documentcls checkboxcls">
                            <label class="wf-check mb-0">
                                <input type="checkbox" class="pre-required-check" id="ackDocument" name="is_certificate" value="1">
                                <span>
                                    <b>I acknowledge this document.</b>
                                    <small>I confirm that I have read and understand the current version.</small>
                                </span>
                            </label>
                        </div>
                        <button type="button" class="table-sm-btn big-btn redbg w-100 mt-3" id="ackDocumentBtn">Acknowledge document</button>
                    </div> -->

                    <div id="signaturePadBox" class="signature-section digitl-sign d-none">
                        <div class="signature-box">
                            <div class="signature-wrapper">
                                <label class="signature-label">learner signature</label>
                                <div class="signature-cell learner-sign">
                                    <input type="hidden" class="signature-input" name="learner_document_sign" data-sign="learner_doc">
                                    <canvas id="learnerDocSignPad" class="signature-pad singcls" data-sign="learner_doc" width="620" height="150"></canvas>
                                </div>
                                <div class="note-box mt-2"><strong>Note: </strong>signature of person trained</div>
                                <div class="signature-actions mt-3">
                                    <button type="button" data-sign="learner_doc" class="table-sm-btn blackbg" id="clearLearnerDocSign">Clear</button>
                                </div>
                            </div>
                            <div class=" documentcls checkboxcls accordionclss">
                                <label class="wf-check mb-0">
                                    <input type="checkbox" class="pre-required-check" id="ackDocument" name="is_certificate" value="1">
                                    <span>
                                        <b>I acknowledge this document.</b>
                                        <small>I confirm that I have read and understand the current version.</small>
                                    </span>
                                </label>
                            </div>
                            <button type="button" class="table-sm-btn big-btn redbg w-100 mt-3" id="signDocumentBtn">Sign document</button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="cdFileStore" class="d-none" aria-hidden="true">
    @foreach ($documentList as $item)
        <div class="js-stored-files" data-doc-id="{{ $item['id'] ?? '' }}" data-track-read="{{ !empty($item['track_read']) ? '1' : '0' }}">
            @foreach (($item['files'] ?? []) as $file)
                <div class="dv-file-row d-flex align-items-center gap-2" data-file-id="{{ $file['id'] ?? '' }}" data-opened="{{ !empty($file['opened']) ? '1' : '0' }}">
                    <a href="{{ $file['url'] ?? '#' }}" target="_blank" rel="noopener" class="cdb-file-link table-sm-btn big-btn blackbg flex-grow-1" data-file-id="{{ $file['id'] ?? '' }}">
                        <span class="dd-doc-ico blue"><i class="ti ti-file-text"></i></span>
                        <span class="dd-doc-cell">
                            <b>{{ $file['name'] ?? 'Document file' }}</b>
                            @if (!empty($item['track_read']))
                                <span class="sm-pill {{ !empty($file['opened']) ? 'green' : 'gray' }} js-file-status">{{ !empty($file['opened']) ? 'Read' : 'Unread' }}</span>
                            @endif
                        </span>
                    </a>
                    @if (!empty($file['download_url']))
                        <a href="{{ $file['download_url'] }}" class="cdb-file-download" data-file-id="{{ $file['id'] ?? '' }}" title="Download"><i class="ti ti-download"></i></a>
                    @endif
                </div>
            @endforeach
        </div>
    @endforeach
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
    var learnerDocPad = null;

    function resizeLearnerDocPad() {
        var canvas = document.getElementById('learnerDocSignPad');
        if (!canvas || typeof SignaturePad === 'undefined') {
            return;
        }
        var ratio = Math.max(window.devicePixelRatio || 1, 1);
        var width = canvas.offsetWidth || 620;
        canvas.width = width * ratio;
        canvas.height = 150 * ratio;
        canvas.getContext('2d').scale(ratio, ratio);
        if (learnerDocPad) {
            learnerDocPad.clear();
        }
    }

    function initLearnerDocPad() {
        var canvas = document.getElementById('learnerDocSignPad');
        if (!canvas || typeof SignaturePad === 'undefined') {
            return;
        }
        if (!learnerDocPad) {
            learnerDocPad = new SignaturePad(canvas, {
                backgroundColor: 'rgb(255,255,255)'
            });
        }
        resizeLearnerDocPad();
    }

    function showPanel(isSignature) {
        $('#signaturePadBox').addClass('d-none');
        $('#companyAckBox').addClass('d-none');
    }

    function storedFiles($el) {
        var id = String($el.attr('data-doc-id') || '');
        return $('#cdFileStore .js-stored-files[data-doc-id="' + id + '"]');
    }

    function fileHint($store, trackRead) {
        var total = $store.children('.dv-file-row').length;
        if (!total) {
            return '';
        }
        if (!trackRead) {
            return 'Open a file to review the current version.';
        }
        var opened = $store.children('.dv-file-row[data-opened="1"]').length;
        if (opened >= total) {
            return 'All attached files have been opened. This document is marked as read.';
        }
        return 'Open every attached file to mark this document as read. ' + opened + ' of ' + total + ' opened.';
    }

    function renderFileList($el) {
        var $list = $('#recFileList');
        var $hint = $('#recFileHint');
        var $store = storedFiles($el);
        var trackRead = String($el.attr('data-track-read') || $store.attr('data-track-read')) === '1';
        if ($hint.length) {
            $hint.text(fileHint($store, trackRead));
        }
        if (!$list.length) {
            return;
        }
        if (!$store.length || !$store.children('.dv-file-row').length) {
            $list.html('<p class="cdb-history-empty mb-0">No files attached.</p>');
            return;
        }
        $list.html($store.html());
    }

    function markRowRead($row) {
        $row.attr('data-status', 'read');
        $row.data('status', 'read');
        $row.attr('data-sort-status', 'Read');
        var $status = $row.find('.js-doc-status');
        $status.removeClass('gray red yellow').addClass('green is-updated').text('Read');
        $row.addClass('is-just-read');
        setTimeout(function() {
            $status.removeClass('is-updated');
            $row.removeClass('is-just-read');
        }, 700);
        if (typeof applyFilters === 'function') {
            applyFilters();
        }
    }

    function markFileOpened($row, fileId) {
        if (!$row || !$row.length || !fileId) {
            return;
        }
        var $store = storedFiles($row);
        $store.find('.dv-file-row[data-file-id="' + fileId + '"]').attr('data-opened', '1')
            .find('.js-file-status').removeClass('gray').addClass('green').text('Read');
        var trackRead = String($row.attr('data-track-read') || $store.attr('data-track-read')) === '1';
        renderFileList($row);
        var total = $store.children('.dv-file-row').length;
        var opened = $store.children('.dv-file-row[data-opened="1"]').length;
        if (trackRead && total && opened >= total) {
            markRowRead($row);
        }
    }

    function openRecord($el) {
        var isSignature = String($el.data('signature')) === '1';
        var icon = $el.data('icon') || 'ti-file-text';
        var tone = $el.data('icon-tone') || (isSignature ? 'purple' : 'blue');
        var fileName = $el.data('file') || '—';

        $('#recClass').text($el.data('class') || '—');
        $('#recClassMeta').text($el.data('class') || '—');
        $('#recName').text($el.data('name') || '—');
        $('#recMeta').text($el.data('meta') || '—');
        $('#recVersion').text($el.data('version') || '—');
        $('#recEffective').text($el.data('effective') || '—');
        $('#recFileName').text(fileName);
        $('#recIco').attr('class', 'dd-doc-ico ' + tone).html('<i class="ti ' + icon + '"></i>');
        $('#recFileIco').attr('class', 'dd-doc-ico blue').html('<i class="ti ti-file-text"></i>');
        renderFileList($el);

        $('.js-doc-row').removeClass('is-active');
        $el.addClass('is-active');

        $('#docTableCol').removeClass('col-lg-12').addClass('col-lg-8');
        $('#docRecordCol').removeClass('d-none');
        showPanel(isSignature);
        initCategorySelect();
    }

    function closeRecord() {
        $('#docRecordCol').addClass('d-none');
        $('#docTableCol').removeClass('col-lg-8').addClass('col-lg-12');
        $('.js-doc-row').removeClass('is-active');
    }

    $(document).on('click', '.js-open-record', function(e) {
        e.preventDefault();
        e.stopPropagation();
        openRecord($(this));
    });

    $(document).on('click', '.cdb-file-link, .cdb-file-download', function() {
        var fileId = $(this).attr('data-file-id');
        markFileOpened($('.js-doc-row.is-active'), fileId);
    });

    $('#docRecordClose').on('click', closeRecord);

    $('#clearLearnerDocSign').on('click', function() {
        if (learnerDocPad) {
            learnerDocPad.clear();
        }
    });

    $('#ackDocumentBtn').on('click', function() {
        if (!$('#ackDocument').is(':checked')) {
            alert('Please acknowledge this document first.');
        }
    });

    $('#signDocumentBtn').on('click', function() {
        if (!learnerDocPad || learnerDocPad.isEmpty()) {
            alert('Please add your digital signature.');
            return;
        }
        $('.signature-input[data-sign="learner_doc"]').val(learnerDocPad.toDataURL('image/png'));
    });

    function syncStatusFilters() {
        var classification = $('#docFilterClassification').val() || 'all';
        var isCompany = classification === 'company_document';
        $('#signatureStatusFilters').toggleClass('d-none', isCompany);
        $('#companyStatusFilters').toggleClass('d-none', !isCompany);
        if (isCompany) {
            $('#signatureStatusFilters input').prop('checked', false);
        } else {
            $('#companyStatusFilters input').prop('checked', false);
        }
    }

    function applyFilters() {
        var search = ($('#search').val() || '').toLowerCase().trim();
        var category = $('#category_search').val() || 'all';
        var classification = $('#docFilterClassification').val() || 'all';
        var statuses = [];
        $('input[name="document_status_search[]"]:checked').each(function() {
            statuses.push(String($(this).val()));
        });

        var outstanding = 0;
        $('.js-doc-row').each(function() {
            var $row = $(this);
            var rowClass = String($row.attr('data-classification') || '');
            var status = String($row.data('status'));
            var matchesSearch = !search || ($row.data('search') + '').indexOf(search) !== -1;
            var matchesCategory = category === 'all' || $row.data('category') === category;
            var matchesClassification = classification === 'all' || rowClass === classification;
            var matchesStatus = !statuses.length || statuses.indexOf(status) !== -1;
            $row.toggle(matchesSearch && matchesCategory && matchesClassification && matchesStatus);

            if (matchesSearch && matchesCategory && matchesClassification) {
                if (classification === 'company_document') {
                    if (status === 'unread') outstanding++;
                } else if (rowClass === 'signature_required' && (status === '0' || status === '1')) {
                    outstanding++;
                }
            }
        });

        $('#docListHeading').text(classification === 'company_document'
            ? 'Company documents'
            : 'Documents requiring my signature');
        $('#outstandingCount').text(outstanding + ' outstanding');
    }

    function initCategorySelect() {
        if ($.fn.select2 && !$('#category_search').hasClass('select2-hidden-accessible')) {
            $('#category_search').select2({
                width: '100%',
                minimumResultsForSearch: Infinity
            });
        }
    }

    $('#search').on('keyup', applyFilters);
    $('#category_search').on('change', applyFilters);
    $('#docFilterClassification').on('change', function() {
        syncStatusFilters();
        applyFilters();
    });
    $('input[name="document_status_search[]"]').on('change', applyFilters);
    syncStatusFilters();
    applyFilters();

    $('#docTableCol .dv-rec-table-head [data-sort]').on('click', function() {
        var $col = $(this);
        var key = $col.data('sort');
        var dir = $col.hasClass('dt-ordering-asc') ? 'desc' : 'asc';
        $col.siblings('[data-sort]').removeClass('dt-ordering-asc dt-ordering-desc');
        $col.removeClass('dt-ordering-asc dt-ordering-desc').addClass(dir === 'asc' ? 'dt-ordering-asc' : 'dt-ordering-desc');

        var $table = $col.closest('.dv-rec-table');
        var $rows = $table.children('.js-doc-row').get();
        $rows.sort(function(a, b) {
            var av = ($(a).attr('data-sort-' + key) || '').toString();
            var bv = ($(b).attr('data-sort-' + key) || '').toString();
            if (key === 'date') {
                av = Date.parse(av) || 0;
                bv = Date.parse(bv) || 0;
                return dir === 'asc' ? av - bv : bv - av;
            }
            av = av.toLowerCase();
            bv = bv.toLowerCase();
            if (av < bv) return dir === 'asc' ? -1 : 1;
            if (av > bv) return dir === 'asc' ? 1 : -1;
            return 0;
        });
        $table.append($rows);
    });
</script>
@endsection