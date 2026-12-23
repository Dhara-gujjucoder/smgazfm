<div class="row user-status-view acknowled-status">
    @if ($users->isNotEmpty())
        <div class="mb-3 w-100">
            {!! $users->withPath(route('resources.reports.index'))->links('pagination::bootstrap-5') !!}
        </div>
    @endif
    @if ($users->isNotEmpty())
        {{-- @foreach ($users as $user)
            <div class="col-lg-4 file-card green-bg p-3 userBoxStatus">
                <div class="file-header mb-0 d-flex align-items-start report-boxSec-1">
                    <div class="file-icon">
                        <img src="{{ getProfileImage($user->profile_path, $user->name) }}"
                            width="100%" height="100%" alt="">
                    </div>
                    <div class="file-info">
                        <h3 class="file-name">{{ $user->name }}</h3>
                        <a href="mailto:{{ $user->email }}" class="file-meta d-flex flex-wrap gap-2 text-muted small">
                            <span><i class="ti ti-mail"></i> {{ $user->email }}</span>
                        </a>
                        @if (in_array($user->learner_type, [1, 3]) && count($user->groups->pluck('name')) > 0)
                            <h5><i class="ti ti-users-group"></i>
                                {{ $user->groups->pluck('name')->implode(', ') }}
                            </h5>
                        @endif
                    </div>
                    <div class="e-c-count ms-auto">
                        @if ($user->learner_type == 1)
                            <span class="badge employee">Employee</span>
                        @else
                            <span class="badge employee">External Contractor</span>
                        @endif
                    </div>
                </div>
                <div class="document-stats status-boxbg">
                    <div class="stat">
                        <span class="stat-label">Documents</span>
                        <span class="stat-value">{{ isset($user?->documentStats) ? $user?->documentStats['total_documents'] : 0 }}</span>
                    </div>
                    <div class="stat">
                        <div class="stat-label">Unread</div>
                        <div class="stat-value">{{ isset($user?->documentStats) ? $user?->documentStats['unread'] : 0 }}</div>
                    </div>
                    <div class="stat">
                        <div class="stat-label">Read</div>
                        <div class="stat-value">{{ isset($user?->documentStats) ? $user?->documentStats['read'] : 0 }}</div>
                    </div>
                    <div class="stat">
                        <div class="stat-label">Acknowledged</div>
                        <div class="stat-value">{{ isset($user?->documentStats) ? $user?->documentStats['acknowledge'] : 0 }}</div>
                    </div>
                </div>
                <div class="file-actions d-flex justify-content-end gap-2 mt-2 mb-0">
                    <a class="btn btn-success text-white table-sm-btn text-decoration-none" href="#">View
                        Details</a>
                </div>
            </div>
        @endforeach --}}
        @foreach ($users as $user)
            <div
                class="col-lg-4 file-card {{ $user?->document_status == 0 ? 'red-bg' : ($user?->document_status == 1 ? 'yellow-bg' : 'green-bg') }} p-3 userBoxStatus">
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
                        <!-- <div class="file-meta d-flex flex-wrap gap-2 text-muted small mt-1">
                            <span><strong>Acknowledged on :</strong> 29 Oct 2025</span>
                        </div> -->
                    </div>
                    <div class="ms-auto">
                        <span
                            class="badge d-none {{ strtolower($user?->learner_type_text) }}">{{ $user?->learner_type_text }}</span>

                        {{-- @if (learnerTypeGet($user?->learner_type) == 'External Contractor')
                            <span class="badge contractor">{{ learnerTypeGet($user?->learner_type) }}</span>
                        @elseif (learnerTypeGet($user?->learner_type) == 'Salaried Employee')
                            <span class="badge employee">{{ learnerTypeGet($user?->learner_type) }}</span>
                        @else
                            <span class="badge employee">{{ learnerTypeGet($user?->learner_type) }}</span>
                        @endif --}}
                    </div>
                </div>
                <div class="document-stats status-boxbg reportCountBox">
                    <div class="stat">
                        <span class="stat-label">Documents</span>
                        <span
                            class="stat-value">{{ isset($user?->documentStats) ? $user?->documentStats['total_documents'] : 0 }}</span>
                    </div>
                    <div class="stat">
                        <div class="stat-label">Unread</div>
                        <div class="stat-value">
                            {{ isset($user?->documentStats) ? $user?->documentStats['unread'] : 0 }}</div>
                    </div>
                    <div class="stat">
                        <div class="stat-label">Read</div>
                        <div class="stat-value">{{ isset($user?->documentStats) ? $user?->documentStats['read'] : 0 }}
                        </div>
                    </div>
                    <div class="stat">
                        <div class="stat-label">Acknowledged</div>
                        <div class="stat-value">
                            {{ isset($user?->documentStats) ? $user?->documentStats['acknowledge'] : 0 }}</div>
                    </div>
                </div>
                @if (isset($user?->document_status) && $user?->document_status == 1)
                    <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                        {{-- <a class="btn text-white table-sm-btn orangebg text-decoration-none"
                            href="{{ route('resources.documents.user_view', ['id' => $user->id]) }}">View Document</a> --}}
                        <a class="btn text-white table-sm-btn orangebg text-decoration-none"
                            href="{{ route('learner.documents', ['id' => $user->id]) }}">View Document</a>
                    </div>
                @elseif(isset($user?->document_status) && $user?->document_status == 2)
                    <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                        {{-- <a class="btn btn-success text-white table-sm-btn text-decoration-none"
                            href="{{ route('resources.documents.user_view', ['id' => $user->id]) }}">View Document</a> --}}
                        <a class="btn btn-success text-white table-sm-btn text-decoration-none"
                            href="{{ route('learner.documents', ['id' => $user->id]) }}">View Document</a>
                    </div>
                @else
                    <div class="file-actions d-flex justify-content-end gap-2 mt-3 mb-0">
                        {{-- <a class="btn btn-danger deletedocument deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg"
                            data-id="1"
                            href="{{ route('resources.documents.user_view', ['id' => $user->id]) }}">View Document</a> --}}

                        <a class="btn btn-danger deletedocument deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg"
                            data-id="1" href="{{ route('learner.documents', ['id' => $user->id]) }}">View
                            Document</a>
                    </div>
                @endif

                {{-- <div class="file-actions d-flex justify-content-end gap-2 mt-2 mb-0">
                    <a class="btn btn-success text-white table-sm-btn text-decoration-none"
                        href="{{ route('resources.documents.user_view', ['id' => $id]) }}">User Report</a>
                </div> --}}
            </div>
        @endforeach
    @endif
    @if ($users->isEmpty())
        <div class="col-12">
            <div class="text-center w-100 p-2">
                <img src="{{ asset(Config::get('custom.no_data_image')) }}" />
                <div class="text-center w-100 p-2 message-text">No users Found.</div>
            </div>
        </div>
    @endif
    @if ($users->isNotEmpty())
        <div class="mb-3 w-100">
            {!! $users->withPath(route('resources.reports.index'))->links('pagination::bootstrap-5') !!}
        </div>
    @endif
</div>
