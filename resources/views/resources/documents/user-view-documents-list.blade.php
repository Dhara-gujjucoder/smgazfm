<div class="row">
    @if($documents->isNotEmpty())
        {{-- <div class="mb-3 w-100">
            {!! $documents->withPath(route('learner.resources.documents.index'))->links('pagination::bootstrap-5') !!}
        </div> --}}
    @endif
    @if($documents->isNotEmpty())
        @foreach($documents as $document)
        <div class="col-lg-4 file-card userBoxStatus {{ (isset($document?->singleDocumentSingleLearner?->status) && $document->singleDocumentSingleLearner->status == 1) ? 'yellow-bg' : ((isset($document?->singleDocumentSingleLearner?->status) && $document->singleDocumentSingleLearner->status == 2) ? 'green-bg' : 'red-bg') }} p-3">
            <div class="docStatus">
                @if($document?->status == 0 && ($document->single_doc_acknowledge_employees_count > 0 || $document->single_doc_acknowledge_contractors_count > 0))
                <span class="table-sm-btn round-border-btn graybgborder box-unpublish-btn">UnPublish</span>
                @elseif($document?->status == 0)
                <span class="table-sm-btn round-border-btn graybgborder">Draft</span>
                @endif
            </div>
            <div class="file-header mb-0 d-flex align-items-start">
                <div class="file-info">
                    <h3 class="file-name">{{ $document->doc_title }}</h3>
                    <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                        <span> <i class="ti ti-calendar-stats"></i> {{ ($document?->published_at != '' && $document?->published_at != null) ? $document?->published_at?->format('d M Y') : '' }}</span>
                        <span><i class="ti ti-user"></i> {{ $document->user->name }}</span>
                        <span><i class="ti ti-aspect-ratio"></i> {{ format_file_size($document->files->sum('file_size')) }}</span>
                        <span><i class="ti ti-files"></i> {{ $document->files->count() }} Documents</span>
                    </div>
                    <h5 title="Categories"><i class="ti ti-category"></i>{{ $document->category->category }}</h5>
                </div>
            </div>
            <!-- Document Unread, Read, Acknowledged button -->
           
            @if(isset($document?->singleDocumentSingleLearner?->status) && $document->singleDocumentSingleLearner->status == 1)
                <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                        <a class="btn text-white table-sm-btn orangebg text-decoration-none"
                            href="{{ route('resources.documents.view', ['id' => $document->id]) }}">View Document</a>
                </div>
            @elseif(isset($document?->singleDocumentSingleLearner?->status) && $document->singleDocumentSingleLearner->status == 2)
                <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                    <!-- Show signature -->
                    <a class="btn btn-success text-white table-sm-btn text-decoration-none openModal"
                    data-signature="{{ (isset($document?->singleDocumentSingleLearner) && $document->singleDocumentSingleLearner->signature != '') ? asset('storage/'.$document->singleDocumentSingleLearner->signature) : '' }}">
                        {{ __('Show Acknowledgement') }}
                    </a>

                    <a class="btn btn-success text-white table-sm-btn text-decoration-none"
                        href="{{ route('resources.documents.view', ['id' => $document->id]) }}">View Document</a>

                </div>
            @else
                <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                    <a class="btn btn-danger deletedocument deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg"
                    data-id="1" href="{{ route('resources.documents.view', ['id' => $document->id]) }}">View Document</a>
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
@if($documents->isNotEmpty())
    {{-- <div class="mb-3 w-100">
        {!! $documents->withPath(route('learner.resources.documents.index'))->links('pagination::bootstrap-5') !!}
    </div> --}}
@endif