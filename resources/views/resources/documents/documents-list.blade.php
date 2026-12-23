<div class="row">
    @if ($documents->isNotEmpty())
        <div class="mb-3 w-100">
            {!! $documents->withPath(route('resources.documents.index'))->links('pagination::bootstrap-5') !!}
        </div>
    @endif
    @if ($documents->isNotEmpty())
        @foreach ($documents as $document)
            <div
                class="col-lg-4 file-card border p-3 docColumn {{ $document?->status == 0 && ($document->single_doc_acknowledge_employees_count > 0 || $document->single_doc_acknowledge_contractors_count > 0 || $document->single_doc_acknowledge_internal_contractors_count > 0) ? 'box-unpublish' : ($document?->status == 0 ? 'box-draft' : 'box-publish') }}">
                <div class="docStatus">
                    @if (
                        $document?->status == 0 &&
                            ($document->single_doc_acknowledge_employees_count > 0 ||
                                $document->single_doc_acknowledge_contractors_count > 0 ||
                                $document->single_doc_acknowledge_internal_contractors_count > 0))
                        <span class="table-sm-btn round-border-btn graybgborder box-unpublish-btn">UnPublish</span>
                    @elseif($document?->status == 0)
                        <span class="table-sm-btn round-border-btn graybgborder">Draft</span>
                    @else
                        <span class="table-sm-btn round-border-btn btn-blue">Publish</span>
                    @endif
                </div>
                <div class="file-header mb-0 d-flex align-items-start">
                    {{-- <div class="file-icon"><img src="https://ui-avatars.com/api/?background=random&rounded=true&name=Super%20Admin" width="100%" height="100%" alt=""></div> --}}
                    <div class="file-info">
                        <h3 class="file-name">{{ $document->doc_title }}</h3>
                        <div class="file-meta d-flex flex-wrap column-gap-2 text-muted small mt-1">
                            <span> <i class="ti ti-calendar-stats"></i>
                                {{ $document?->published_at != '' && $document?->published_at != null ? $document?->published_at?->format('d M Y') : '' }}</span>
                            <span><i class="ti ti-user"></i> {{ $document->user->name }}</span>
                            <span><i class="ti ti-aspect-ratio"></i>
                                {{ format_file_size($document->files->sum('file_size')) }}</span>
                            <span><i class="ti ti-files"></i> {{ $document->files->count() }} Documents</span>
                        </div>
                        <h5><i class="ti ti-category"></i>{{ $document->category->category }}</h5>
                    </div>
                </div>
                @php
                    $learnerTypes = explode(',', $document->learner_type);
                @endphp
                <div class="document-stats new-status-boxbg">
                    <div class="e-c-count d-none">
                        <span class="stat-label">Shared with:</span>
                        @if (in_array('1', $learnerTypes))
                            <span class="badge employee">Salaried Employee ({{ $totalEmployee }})</span>
                        @endif
                        @if (in_array('0', $learnerTypes))
                            <span class="badge contractor">External Contractor ({{ $totalContractor }})</span>
                        @endif
                        @if (in_array('3', $learnerTypes))
                            <span class="badge internal">Internal Contractor ({{ $totalInternalContractor }})</span>
                        @endif
                    </div>
                    <div class="stat">
                        <div class="stat-label">Unread</div>
                        @if (in_array('1', $learnerTypes))
                            <div class="stat-value">
                                {{ $totalEmployee - $document->resource_document_learners_employees_count }}</div>
                        @endif
                        @if (in_array('0', $learnerTypes))
                            <div class="stat-value">
                                {{ $totalContractor - $document->resource_document_learners_contractors_count }}</div>
                        @endif
                        @if (in_array('3', $learnerTypes))
                            <div class="stat-value">
                                {{ $totalInternalContractor - $document->resource_document_learners_internal_contractors_count }}</div>
                        @endif
                    </div>
                    <div class="stat">
                        <div class="stat-label">Read</div>
                        @if (in_array('1', $learnerTypes))
                            <div class="stat-value">{{ $document->single_doc_read_employees_count }}</div>
                        @endif
                        @if (in_array('0', $learnerTypes))
                            <div class="stat-value">{{ $document->single_doc_read_contractors_count }}</div>
                        @endif
                        @if (in_array('3', $learnerTypes))
                            <div class="stat-value">{{ $document->single_doc_read_internal_contractors_count }}</div>
                        @endif
                    </div>
                    <div class="stat">
                        <div class="stat-label">Acknowledged</div>
                        @if (in_array('1', $learnerTypes))
                            <div class="stat-value">{{ $document->single_doc_acknowledge_employees_count }}</div>
                        @endif
                        @if (in_array('0', $learnerTypes))
                            <div class="stat-value">{{ $document->single_doc_acknowledge_contractors_count }}</div>
                        @endif
                        @if (in_array('3', $learnerTypes))
                            <div class="stat-value">{{ $document->single_doc_acknowledge_internal_contractors_count }}</div>
                        @endif
                    </div>
                </div>

                <div class="file-actions d-flex justify-content-end gap-2 mt-auto mb-0">
                    @php
                        $editBtnShow = true;
                        if (count($learnerTypes) > 1) {
                            if (
                                $document->single_doc_acknowledge_employees_count > 0 ||
                                $document->single_doc_acknowledge_contractors_count > 0 ||
                                $document->single_doc_acknowledge_internal_contractors_count > 0
                            ) {
                                $editBtnShow = false;
                            }
                        } elseif (
                            in_array('1', $learnerTypes) &&
                            $document->single_doc_acknowledge_employees_count > 0
                        ) {
                            $editBtnShow = false;
                        } elseif (
                            in_array('3', $learnerTypes) &&
                            $document->single_doc_acknowledge_internal_contractors_count > 0
                        ) {
                            $editBtnShow = false;
                        } elseif (
                            in_array('0', $learnerTypes) &&
                            $document->single_doc_acknowledge_contractors_count > 0
                        ) {
                            $editBtnShow = false;
                        } elseif ($document?->status == 0) {
                            $editBtnShow = true;
                        }
                    @endphp
                    @if ($editBtnShow)
                        <a class="btn text-white table-sm-btn text-decoration-none orangebg" href="javascript:void(0)"
                            onclick="editDocument('{{ $document->id }}')">Edit</a>
                    @endif
                    @if (
                        $document?->status == 0 &&
                            ($document->single_doc_acknowledge_employees_count > 0 ||
                                $document->single_doc_acknowledge_contractors_count > 0 ||
                                $document->single_doc_acknowledge_internal_contractors_count > 0))
                        <button
                            class="btn btn-danger deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg opacity-50"
                            data-id="{{ $document->id }}">Delete</button>
                    @else
                        <button class="btn btn-danger deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg"
                            onclick="deleteDocument({{ $document->id }})"
                            id="deleteDocument{{ $document->id }}">Delete</button>
                    @endif
                    @if (
                        $document?->status == 0 &&
                            ($document->single_doc_acknowledge_employees_count > 0 ||
                                $document->single_doc_acknowledge_contractors_count > 0 ||
                                $document->single_doc_acknowledge_internal_contractors_count > 0))
                        <button class="btn btn-primary btn-sm table-sm-btn publishDocument"
                            onclick="publishDocument({{ $document->id }})"
                            id="publishButton{{ $document->id }}">RePublish</button>
                    @endif
                    @if (
                        $document?->status == 1 ||
                            ($document?->status == 0 &&
                                ($document->single_doc_acknowledge_employees_count > 0 ||
                                    $document->single_doc_acknowledge_contractors_count > 0 ||
                                    $document->single_doc_acknowledge_internal_contractors_count > 0)))
                        <a class="btn btn-outline-warning btn-sm table-sm-btn blackBtn"
                            href="{{ route('resources.documents.view', ['id' => $document->id]) }}">Document Report</a>
                    @endif
                </div>
            </div>
        @endforeach
    @endif
    <!-- <div class="col-lg-4 file-card border p-3">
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
    </div> -->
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
    <div class="mb-3 w-100">
        {!! $documents->withPath(route('resources.documents.index'))->links('pagination::bootstrap-5') !!}
    </div>
@endif
