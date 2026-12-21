@if ($waitingList->isEmpty())
    <div class="text-center py-4 px-3">
        <p class="text-muted mb-0">No learners are currently on the waiting list.</p>
    </div>
@else
    <div class="session-box employee-header">
        <div class="session-content">
            <h6 class="session-title">Learners @if($canManageSchedule)<small class="text-muted" style="font-size:11px; font-weight:400;">(Use drag and drop to set learner position)</small>@endif</h6>
        </div>
        <div class="session-status">
            <div class="session-content">
                <h6 class="session-title text-center justify-content-center">Status</h6>
            </div>
        </div>
    </div>

    <ul id="waitingListSortable" class="list-unstyled mb-0" data-schedule-id="{{ $waitingList->first()->schedule_id }}">
        @foreach ($waitingList as $entry)
            @php
                $learner = $entry->learner;
                $rowClass = match ((int) $entry->status) {
                    \App\Models\TrainingScheduleWaitingList::STATUS_WAITING   => 'yellow-bg',
                    \App\Models\TrainingScheduleWaitingList::STATUS_PROMOTED  => 'green-bg',
                    \App\Models\TrainingScheduleWaitingList::STATUS_CANCELLED => 'red-bg',
                    default => '',
                };
            @endphp
            @if ($learner)
                <li class="session-box newboxcls {{ $rowClass }}"
                    data-id="{{ $entry->id }}"
                    data-status="{{ $entry->status }}"
                    style="list-style: none;">
                    <div class="session-content">
                        <div class="schedullinglearner-user-details">
                            @if ($canManageSchedule && $entry->status === \App\Models\TrainingScheduleWaitingList::STATUS_WAITING)
                                <div class="wl-drag-handle" style="cursor: grab; padding: 0 8px; display:flex; align-items:center; color:#aaa; font-size:18px; user-select:none;">
                                    &#x2237;&#x2237;
                                </div>
                            @else
                                <div style="width: 34px; flex-shrink: 0;"></div>
                            @endif
                            <div class="session-icon brand-icon">
                                <img src="{{ getProfileImage($learner->profile_path, $learner->name) }}" alt="">
                            </div>
                            <div class="content-cls">
                                <h3 class="session-title">
                                    <span class="titleclsmain">{{ $learner->name }}</span>
                                    <div class="learner-type">
                                        <span class="badge {{ strtolower($learner->learner_type_text) }}">{{ $learner->learner_type_text }}</span>
                                    </div>
                                    @if ($entry->status == \App\Models\TrainingScheduleWaitingList::STATUS_WAITING)
                                        <span class="session-meta session-priority wl-priority-label">{{ $entry->priority_label }}</span>
                                    @else
                                        {{-- $entry->priority_label --}}
                                    @endif
                                </h3>
                                <div class="session-meta d-flex flex-wrap gap-2">
                                    @if ($learner->payroll_id)
                                        <span><i class="ti ti-id"></i> {{ $learner->payroll_id }}</span>
                                    @endif
                                    @if ($learner->learner_type == 2)
                                        @if (!$learner->payroll_id)
                                            <span><i class="ti ti-id"></i> —</span>
                                        @endif
                                    @else
                                        <span><i class="ti ti-mail"></i> {{ $learner->email }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="session-status">
                        <div class="session-content text-center">
                            <span class="session-meta {{ $entry->status_badge_class }}">{{ $entry->status_label }}</span>
                        </div>
                    </div>
                </li>
            @endif
        @endforeach
    </ul>
@endif
