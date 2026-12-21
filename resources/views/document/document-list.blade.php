<div class="row">
    <div class="mb-3">
        {!! $documents->withPath(route('document.index', ['type' => $type]))->links('pagination::bootstrap-5') !!}
    </div>
    @foreach ($documents as $document)
        <div class="col-lg-4 file-card border p-3">
            <div class="file-header d-flex align-items-start">
                <div class="file-icon pdf">{{ $document->file_type }}</div>
                <div class="file-info">
                    <h3 class="file-name">{{ $document->file_name }}</h3>
                    <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                        <span> <i class="ti ti-calendar-stats"></i> {{ $document->created_at->format('d M Y') }}</span>
                        <span><i class="ti ti-user"></i> {{ $document->creator->name }}</span>
                        <span><i class="ti ti-aspect-ratio"></i> {{ $document->file_size }} MB</span>
                        @php $creatorRole = $document->creator?->roles?->first(); @endphp
                        @if ($creatorRole)
                            <span class="badge file-role role-badge {{ $creatorRole->name }}">
                                {{ $creatorRole->name }}
                            </span>
                        @endif
                    </div>
                </div>

            </div>

            <div class="file-actions mt-3">
                @if ($document->share_type == '1')
                    <h3 class="course-title">
                        <i class="ti ti-book"></i>{{ $document->course->title }}
                    </h3>
                @elseif($document->share_type == '2')
                    <h3 class="group-title">
                        <i class="ti ti-users-group"></i>{{ $document->group->name }}
                    </h3>
                @endif
            </div>

            <div class="file-actions d-flex gap-2 mt-2">

                <a class="btn btn-success text-white text-decoration-none"
                    href="{{ asset('storage/' . $document->path) }}"
                    download="{{ $document->original_name }}">Download</a>

                @if ($document->created_by == auth()->user()->id)
                    <form action={{ route('document.destroy', $document->id) }} method="POST"
                        class="delete-document-form d-inline-block">
                        @csrf
                        @method('DELETE')
                        <button
                            class="btn btn-danger deleteMaterial btn btn-outline-danger btn-sm table-sm-btn redbg"
                            data-id={{ $document->id }}>Delete</button>
                    </form>
                @endif
            </div>

            <div class="comments-section mt-4">
                <div id="comments-{{ $document->id }}" class="cmt_div">
                    @include('document.comments', ['comments' => $document->comments])
                </div>
                <div class="add-comment mt-3">
                    <form class="comment-form d-flex gap-2" data-document-id="{{ $document->id }}">
                        @csrf
                        <input type="hidden" id="document_id" value="{{ $document->id }}">
                        <input type="hidden" id="comment_{{ $document->id }}_mentions" value="">
                        <div class="comment-input comment_{{ $document->id }}" contenteditable="true" id="comment_{{ $document->id }}"  data-placeholder="Write a comment..."></div>


                        {{-- <input type="text" id="comment_{{ $document->id }}" class="comment-input form-control"
                            placeholder="Add a comment..." autocomplete="off"> --}}
                            <button type="submit" class="bntsize table-sm-btn big-btn blackbg">Post</button>
                        </form>
                        <div id="comment_{{ $document->id }}_error" class="invalid-feedback"></div>
                </div>
                <div class="float-start note-box mx-auto"><strong>Note: </strong>use @ to mention someone.</div>
                <p></p>
            </div>
        </div>
    @endforeach
    @if ($documents->isEmpty())
        <div class="col-12">
            <div class="text-center w-100 p-2">
                <img src="{{ asset(Config::get('custom.no_data_image')) }}" />
                <div class="text-center w-100 p-2 message-text">No document Found.</div>
            </div>
        </div>
    @endif
</div>
<div class="mt-3">
    {!! $documents->withPath(route('document.index', ['type' => $type]))->links('pagination::bootstrap-5') !!}
</div>
