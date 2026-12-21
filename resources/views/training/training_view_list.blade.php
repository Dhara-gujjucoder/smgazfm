<div class="my-3">
    {{ $all_trainers->appends(request()->all())->links('pagination::bootstrap-5') }}
</div>
<div class="session-box employee-header">
    <div class="session-content">
        <h6 class="session-title">Learners</h6>
    </div>
    <div class="session-status signature-status-col">
        <div class="session-content">
            <h6 class="session-title text-center justify-content-center">Signature Status</h6>
        </div>
    </div>
    <div class="session-status">
        <div class="session-content">
            <h6 class="session-title text-center justify-content-center">Status</h6>
        </div>
    </div>
    <div class="session-status w-30p">
        <div class="session-content">
            <h6 class="session-title text-center justify-content-center">Action</h6>
        </div>
    </div>
</div>
@foreach ($all_trainers as $learner)
    <div
        class="session-box newboxcls @if ($learner->invitation_status == 2 && $learner->is_self_enrolled == 1) purple-bg @elseif($learner->invitation_status == 1) yellow-bg
        @elseif($learner->invitation_status == 2) green-bg @else red-bg @endif">

        <div class="session-content">
            <div class="schedullinglearner-user-details">
                <div class="session-icon brand-icon"><img
                        src="{{ getProfileImage($learner->learners->profile_path, $learner->learners->name) }}"
                        alt=''>
                </div>
                <div class="content-cls">
                <h3 class="session-title">
                 <span class="titleclsmain">  {{ $learner->learners->name }}</span> 
                    <div class="learner-type">
                        <span
                            class="badge {{ strtolower($learner->learners->learner_type_text) }}">{{ $learner->learners->learner_type_text }}</span>
                    </div>
                    @if ($learner->invitation_status == 2 && $learner->is_self_enrolled == 1)
                        <span class="session-meta mx-0 session-self-enroll">Self Enroll</span>
                    @elseif($learner->is_mandatory_attend == 1)
                        <span class="session-meta mx-0 session-mandatory">Mandatory Attendance</span>
                    @elseif($learner->invitation_status == 2)
                        <span class="session-meta mx-0 session-accepted">Enrolled</span>
                    @elseif($learner->invitation_status == 3)
                        <span class="session-meta mx-0 session-mandatory">Removed</span>
                    @elseif($learner->invited_by != null)
                        <span class="session-meta mx-0 session-invited">Invited</span>
                    @endif
                </h3>

                <div class="session-meta">
                    <span class="">
                        @if ($learner->learners->learner_type == '2')
                            <i class="ti ti-id"></i>
                            {{ $learner->learners->payroll_id }}
                        @else
                            <i class="ti ti-mail"></i>
                            {{ $learner->learners->email }}
                        @endif
                    </span>
                    <!-- email -->
                    @if ($learner->is_via_group == 1)
                        <span class=""><i class="ti ti-users"></i>{{ $learner->group?->name }}</span>
                    @endif
                </div>
                </div>
            </div>

            @php
                // 1. Decode the JSON string from the database column.
                //$documents = json_decode($learner->documents ?? '[]', true);
                $documents = $learner->documents ?? [];
                $certificates = $learner->all_certificates()
                    ->where('training_id', $learner->schedule_id)
                    ->where('type', '!=', 6)
                    ->get();
                $asarcoCert = $learner->asarco_schedule_certificate;
                // We use ?? '[]' to handle cases where the documents column is NULL.
            @endphp
            <!-- If the user has only learner role and the id of user should match the record user_id(Only documents related to them are shown here) -->
            @if ($isOnlyLearner && auth()->user()->id == $learner->user_id)
                <div class="session-meta session-docs">
                    @if (!empty($documents))
                        <span><strong>Documents :</strong>
                            @foreach ($documents as $index => $doc)
                                <a href="{{ Storage::disk($doc['storage_disk'] ?? 'public')->url($doc['path']) }}"
                                    title="Download {{ $doc['name'] }}" class="document-link"
                                    download="{{ $doc['name'] }}">
                                    {{ $doc['name'] }}
                                </a>

                                {{-- Add a comma separator between links, but not after the last one --}}
                                @if (!$loop->last)
                                    ,
                                @endif
                            @endforeach
                        </span>
                    @endif
                    @if ($certificates->isNotEmpty())
                        @foreach ($certificates as $certificate)
                            
                        <span><strong>Certificate :</strong>
                            <a href="{{ Storage::disk('public')->url($certificate->file_path) }}"
                                title="Download {{ $certificate->title }}" class="document-link"
                                download="{{ $certificate->title }}">
                                {{ $certificate->title }}
                            </a>
                        </span>
                        @endforeach
                    @endif
                    @if ($asarcoCert)
                        <span><strong>Asarco certificate :</strong>
                            <a href="{{ Storage::disk('public')->url($asarcoCert->file_path) }}"
                                title="Download {{ basename($asarcoCert->file_path) }}" class="document-link"
                                download="{{ basename($asarcoCert->file_path) }}">
                                {{ basename($asarcoCert->file_path) }}
                            </a>
                        </span>
                    @endif
                </div>
                <!-- If the user has multiple role then show all documents of every user  -->
            @elseif(!$isOnlyLearner)
                <div class="session-meta session-docs">
                    @if (!empty($documents))
                        <span><strong>Documents :</strong>
                            @foreach ($documents as $index => $doc)
                                <a href="{{ Storage::disk($doc['storage_disk'] ?? 'public')->url($doc['path']) }}"
                                    title="Download {{ $doc['name'] }}" class="document-link"
                                    download="{{ $doc['name'] }}">
                                    {{ $doc['name'] }}
                                </a>

                                {{-- Add a comma separator between links, but not after the last one --}}
                                @if (!$loop->last)
                                    ,
                                @endif
                            @endforeach
                        </span>
                    @endif
                     @if ($certificates->isNotEmpty())
                        @foreach ($certificates as $certificate)
                            
                        <span><strong>Certificate :</strong>
                            <a href="{{ Storage::disk('public')->url($certificate->file_path) }}"
                                title="Download {{ $certificate->title }}" class="document-link"
                                download="{{ $certificate->title }}">
                                {{ $certificate->title }}
                            </a>
                        </span>
                        @endforeach
                    @endif
                    @if ($asarcoCert)
                        <span><strong>Asarco certificate :</strong>
                            <a href="{{ Storage::disk('public')->url($asarcoCert->file_path) }}"
                                title="Download {{ basename($asarcoCert->file_path) }}" class="document-link"
                                download="{{ basename($asarcoCert->file_path) }}">
                                {{ basename($asarcoCert->file_path) }}
                            </a>
                        </span>
                    @endif
                </div>
            @endif
            {{-- @if ($learner->invitation_status == 2 && $learner->is_self_enrolled == 1)
                    <div class="session-meta session-self-enroll"><span><strong>Self Enroll</strong></span></div>
                @endif --}}
        </div>
     
        @php
            // Listing-only: signed roster upload covers all learners visually
            $bulkRosterSigned = !empty($training->is_bulk_signature) && !empty($training->bulk_signature_image);
            $learnerIsSigned = $bulkRosterSigned || !empty($learner->signature_image);
        @endphp
        <div class="session-status justify-content-center statuscls signature-status-col">
            @if ($learnerIsSigned)
                <div class="table-sm-btn round-border-btn greenbg only-visible-btn signature-status-badge"
                    title="Signed">
                    <i class="ti ti-check"></i>
                    <span>Signed</span>
                </div>
            @else
                <div class="table-sm-btn round-border-btn orangebg only-visible-btn signature-status-badge"
                    title="Pending signature">
                    <i class="ti ti-alert-circle"></i>
                    <span>Pending</span>
                </div>
            @endif
        </div>
        <div class="session-status justify-content-center statuscls">
            @if ($learner->attendance_status == 1)
                <div class="table-sm-btn round-border-btn orangebg only-visible-btn">Pending</div>
            @elseif($learner->attendance_status == 2)
                <div class="table-sm-btn round-border-btn greenbg only-visible-btn">Present</div>
            @else
                <div class="table-sm-btn round-border-btn redbg only-visible-btn">Absent</div>
            @endif
        </div>
        {{-- {{ dd($learner->schedule_id); }} --}}

        <div class="session-status w-30p">
            <div class="btn-group flex-wrap justify-content-end">

                <div class="lerner-actions-button">
                    <div class="btn-group greenbg-cls flex-grow-0">
                        @if (!$isOnlyLearner && $learner->learners->learner_type != 2)
                            <button
                                class="deleteCourse btn btn-outline-danger btn-sm table-sm-btn orangebg sendreminder"
                                data-id="{{ $learner->learners->id }}">Send Reminder</button>
                        @endif
                    </div>

                    <!-- <button class=" table-sm-btn round-border-btn greenbg">✓ Present</button> -->
                    @if ($learner->schedule->status != 4 && $learner->schedule->status != 5)

                        @if (($isOnlyLearner && auth()->user()->id == $learner->user_id) || !$isOnlyLearner)
                            @if (in_array($learner->attendance_status, [1, 2, 3]))
                                <div
                                    class="btn-group greenbg-cls grow-0 gap-2 d-flex flex-wrap align-items-center">
                                    @if (!$isOnlyLearner && $learner->invitation_status == 2)
                                        @if ($learner->attendance_status == 3 || $learner->attendance_status == 1)
                                            <button
                                                class="deleteCourse btn btn-outline-danger btn-sm table-sm-btn present greenbg"
                                                data-bs-toggle="modal" data-bs-target="#presentModal"
                                                data-serial_number="{{ $learner->learners->payroll_id ?? null }}"
                                                data-user_id="{{ $learner->user_id }}"
                                                data-user_name="{{ $learner->learners->name }}"
                                                data-user_initials="{{ trim(($learner->learners->first_name ?? '') . ' ' . ($learner->learners->last_name ?? '')) ?: $learner->learners->name }}"
                                                data-id="{{ $learner->id }}">Present</button>
                                        @else
                                            <button
                                                class="deleteCourse btn btn-outline-danger btn-sm table-sm-btn absent redbg flex-grow-0"
                                                data-bs-toggle="modal" data-bs-target="#absentModal"
                                                data-document-count="{{ $learner->learner_certificates->count() + count($learner->documents ?? []) }}"
                                                data-id="{{ $learner->id }}">Absent</button>
                                        @endif
                                    @endif
                                    {{-- Separate Sign button after invitation accepted (hidden when already signed / bulk roster) --}}
                                    @if ($learner->invitation_status == 2 && !$learnerIsSigned)
                                        <button
                                            class="btn btn-outline-danger btn-sm table-sm-btn learner-sign-btn skybluebg"
                                            data-bs-toggle="modal" data-bs-target="#learnerSignModal"
                                            data-id="{{ $learner->id }}">Sign</button>
                                    @endif
                                    @if ($learner->invitation_status == 1)
                                        <button class="btn btn-outline-danger btn-sm table-sm-btn accept greenbg"
                                            data-bs-toggle="modal" data-bs-target="#acceptModal"
                                            data-id="{{ $learner->id }}">Accept</button>
                                        <button
                                            class="btn btn-outline-danger btn-sm table-sm-btn reject redbg flex-grow-0"
                                            data-bs-toggle="modal" data-id="{{ $learner->id }}" id="reject"
                                            data-document-count="{{ $learner->learner_certificates->count() + count($learner->documents ?? []) }}"
                                            data-bs-target="#rejectModal">Remove</button>
                                    @elseif($learner->invitation_status == 3)
                                        <button class="btn btn-outline-danger btn-sm table-sm-btn accept greenbg"
                                            data-bs-toggle="modal" data-bs-target="#acceptModal"
                                            data-id="{{ $learner->id }}">Accept</button>
                                    @elseif($learner->invitation_status == 2)
                                        <button
                                            class="btn btn-outline-danger btn-sm table-sm-btn reject redbg flex-grow-0"
                                            data-bs-toggle="modal" data-id="{{ $learner->id }}" id="reject"
                                            data-document-count="{{ $learner->learner_certificates->count() + count($learner->documents ?? []) }}"
                                            data-bs-target="#rejectModal">Remove</button>
                                    @endif


                                </div>
                                {{-- @elseif($learner->invitation_status == 1)
                            <div class="btn-group greenbg-cls flex-grow-0">
                                @if (!$isOnlyLearner && $learner->learners->learner_type != 2)
                                    <button
                                        class="deleteCourse btn btn-outline-danger btn-sm table-sm-btn orangebg sendreminder"
                                        data-id="{{ $learner->learners->id }}">Send Reminder</button>
                                @endif
                            </div> --}}
                            @endif
                            <!-- If invitation is accepted and also the learner is present then the upload document will show -->
                            @if (!$isOnlyLearner && ($learner->invitation_status == 2 && $learner->attendance_status == 2))
                                <div class="btn-group greenbg-cls">
                                    <button
                                        class="deleteCourse btn btn-outline-danger btn-sm table-sm-btn present greenbg"
                                        data-bs-toggle="modal" data-bs-target="#presentModal"
                                        data-user_id="{{ $learner->user_id }}"
                                        data-serial_number="{{ $learner->learners->payroll_id ?? null }}"
                                        data-user_name="{{ $learner->learners->name }}"
                                        data-user_initials="{{ trim(($learner->learners->first_name ?? '') . ' ' . ($learner->learners->last_name ?? '')) ?: $learner->learners->name }}"
                                        data-id="{{ $learner->id }}"
                                        data-present="2">Upload File(s)</button>
                                </div>
                            @endif
                        @endif
                    @endif


                    @if (!$isOnlyLearner || ($isOnlyLearner && auth()->user()->id == $learner->user_id))
                        <a href="{{ route('learner.training_report', $learner->learners->id) }}"
                            class="btn btn-sm table-sm-btn btn-view flex-grow-0"><i class="ti ti-eye"></i></a>
                    @endif
                </div>
            </div>

        </div>
    </div>
@endforeach

@if ($all_trainers->count() == 0)
    <div class="no_data_img">
        <div class="text-center w-100 p-2">
            <img src="{{ asset(Config::get('custom.no_data_image')) }}" />
        </div>
        <div class="text-center w-100 p-2 message-text">No Attendees Found.</div>
    </div>
@endif

<div class="mt-3">
    {{ $all_trainers->appends(request()->all())->links('pagination::bootstrap-5') }}
</div>
