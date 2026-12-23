<div class="row user-status-view">
    @if ($users->isNotEmpty())
        <div class="mb-3 w-100">
            {!! $users->withPath(route('resources.documents.view', ['id' => $document->id]))->links('pagination::bootstrap-5') !!}
        </div>
    @endif
    @if ($users->isNotEmpty())
        @foreach ($users as $user)
            @php
                $learner_document_record = $user->relationLoaded('resource_document_learner')
                    ? $user->resource_document_learner->first()
                    : $user
                        ->resource_document_learner()
                        ->where('resource_document_id', $document->id)
                        ->first();
            @endphp
            <div
                class="col-lg-4 file-card {{ $learner_document_record?->status == 0 ? 'red-bg' : ($learner_document_record?->status == 1 ? 'yellow-bg' : 'green-bg') }} p-3 userBoxStatus">
                <div class="file-header mb-0 d-flex align-items-start">
                    <div class="file-icon"><img src="{{ getProfileImage($user->profile_path, $user->name) }}"
                            width="100%" height="100%" alt=""></div>
                    <div class="file-info">
                        <h3 class="file-name">{{ $user?->name }}</h3>
                        <a href="mailto:{{ $user?->email }}" class="file-meta d-flex flex-wrap gap-2 text-muted small">
                            <span>
                                @if ($user->learner_type == 2)
                                    <i class="ti ti-id"></i>
                                    {{ $user->payroll_id }}
                                @else
                                    <i class="ti ti-mail"></i>
                                    {{ $user?->email }}
                                @endif
                            </span>
                        </a>
                        @if (in_array($user->learner_type, [1, 3]) && count($user->groups->pluck('name')) > 0)
                            <h5><i class="ti ti-users-group"></i>{{ $user->groups->pluck('name')->implode(', ') }}</h5>
                        @endif

                        <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                            @if ($learner_document_record?->status == 1)
                                <span>
                                    <strong>Last viewed :</strong>
                                    {{ $learner_document_record?->created_at?->format('d M Y') }}
                                </span>
                            @endif
                            @if ($learner_document_record?->status == 2)
                                <span>
                                    <strong>Acknowledged on :</strong>
                                    {{ $learner_document_record->updated_at?->format('d M Y') }}
                                </span>
                            @endif
                            @if (!$learner_document_record?->status == 1 && !$learner_document_record?->status == 2)
                                <span><strong>Shared on :</strong>
                                    {{ $document?->published_at != '' && $document?->published_at != null ? $document?->published_at?->format('d M Y') : '' }}
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="ms-auto">
                        <span
                            class="badge d-none {{ strtolower($user?->learner_type_text) }}">{{ $user?->learner_type_text }}</span>
                        {{-- @if (learnerTypeGet($user?->learner_type) == 'External Contractor')
                            <span class="badge contractor">{{ learnerTypeGet($user?->learner_type) }}12</span>
                        @elseif (learnerTypeGet($user?->learner_type) == 'Salaried Employee')
                            <span class="badge employee">{{ learnerTypeGet($user?->learner_type) }}</span>
                        @else
                            <span class="badge employee">{{ learnerTypeGet($user?->learner_type) }}</span>
                        @endif --}}
                    </div>
                </div>
                <div class="file-actions d-flex justify-content-end gap-2 mt-2 mb-0">

                    {{-- <a class="btn btn-success text-white table-sm-btn text-decoration-none"
                        href="{{ route('resources.documents.user_view', ['id' => $user->id]) }}">User Report</a> --}}

                    @if ($learner_document_record?->status == 0)
                        {{-- <a class="btn btn-danger deletedocument deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg"
                            data-id="1"
                            href="{{ route('resources.documents.user_view', ['id' => $user->id]) }}">View Document</a> --}}
                        <a class="btn btn-danger deletedocument deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg"
                            data-id="1" href="{{ route('learner.documents', ['id' => $user->id]) }}">View
                            Document</a>
                    @elseif ($learner_document_record?->status == 1)
                        {{-- <a class="btn text-white table-sm-btn orangebg text-decoration-none"
                            href="{{ route('resources.documents.user_view', ['id' => $user->id]) }}">View Document</a> --}}
                        <a class="btn text-white table-sm-btn orangebg text-decoration-none"
                            href="{{ route('learner.documents', ['id' => $user->id]) }}">View Document</a>
                    @elseif ($learner_document_record?->status == 2)
                        {{-- <a class="btn btn-success text-white table-sm-btn text-decoration-none"
                            href="{{ route('resources.documents.user_view', ['id' => $user->id]) }}">View Document</a> --}}
                        <a class="btn btn-success text-white table-sm-btn text-decoration-none"
                            href="{{ route('learner.documents', ['id' => $user->id]) }}">View Document</a>
                    @endif

                </div>
            </div>
        @endforeach
    @endif
</div>
@if ($users->isNotEmpty())
    <div class="mb-3 w-100">
        {!! $users->withPath(route('resources.documents.view', ['id' => $document->id]))->links('pagination::bootstrap-5') !!}
    </div>
@endif
