<div class="mb-3">
    {{ $all_trainings->links('pagination::bootstrap-5') }}
</div>

@foreach ($all_trainings as $up_training)
    @php
        $is_self_enrolled = $up_training->myInvitation->first()?->is_self_enrolled;
        $status = $up_training->myInvitation->first()?->invitation_status;
        $is_running = $up_training->is_running;
        $is_other_training = 1;
    @endphp

    {{-- <div class="session-box {{ $up_training->required_to_attend == 1 ? 'required_training' : '' }}

        @if ($up_training->status == 5)
            completedbg
        @endif
        @if ($up_training->status == 4)
            red-bg

        @elseif(!$is_self_enrolled && $status == 1)
           orange-bg
        @elseif(!$is_self_enrolled && $status == 2)
            green-bg
        @elseif(!$is_self_enrolled && $status == 3)
            red-bg
        @elseif($is_running)
            black-bg
        @else
            purple-bg @endif "> --}}

    <div class="{{ training_box_class($up_training) }}"
        style="background: linear-gradient(120deg, color-mix(in srgb, {{ $up_training->template->training_types->color }} 18%, #ffffff) 0%, #ffffff 60%);">
        
        <div class="session-content">
            <div class="session-info">
                <div class="session-title flex-nowrap">
                    @if ($up_training->template->training_types->icon)
                        <img src="{{ asset('storage/' . $up_training->template->training_types->icon) }}" />
                    @endif
                    <div class="cls-session-short-info">
                        <h3>{{ $up_training->title }}
                        </h3>
                        <span class="training-type"><b>{{ $up_training->template->title }}</b> ->
                            {{ $up_training->template->training_types->title }}</span>
                        <div class="session-meta">
                            <span class="date"><i class="ti ti-calendar-time"></i>
                                {{ date('M d, Y', strtotime($up_training->scheduled_on)) }}
                            </span>
                            <span class="time"><i class="ti ti-clock-hour-3"></i>
                                {{ date('h:i A', strtotime($up_training->scheduled_from)) . '-' . date('h:i A', strtotime($up_training->scheduled_to)) }}
                            </span>
                            <span class="time"><i class="ti ti-user"></i>{{ $up_training->creator->name }}</span>
                            <span class="make">
                                @if ($up_training->training_type == 2)
                                    <i class="{{ training_location_icon_class($up_training) }}"></i>
                                    <strong>{{ $up_training->location?->parentLocation?->title }}</strong> ->
                                    {{ $up_training->location?->title }}
                                @else
                                    <i class="{{ training_location_icon_class($up_training) }}"></i> <strong>Online</strong>
                                @endif
                            </span>
                        </div>
                    </div>

                </div>
            </div>
            
            @if (auth()->user()->id == $up_training->myInvitation->first()?->user_id)
                @php $documents = $up_training->myInvitation->first()?->documents @endphp
                @if (!empty($documents))
                    <div class="session-meta session-docs">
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
                    </div>
                @endif
            @endif
        </div>

        <div class="session-ls">
            <div class="session-labels-box">
                @if ($up_training->is_private || $up_training->is_recurring || $up_training->parent_schedule_id)
                    <div class="schedule-list-labels">
                        @if ($up_training->is_private)
                            <div class="is_private">Private</div>
                        @endif
                        @if ($up_training->is_recurring || $up_training->parent_schedule_id)
                            <div class="is_recurring">{{ $up_training->seriesDayLabel() }}</div>
                        @endif
                    </div>
                @endif
            </div>
            <div class="session-status">
                <div class="btn-group flex-wrap">

                    @php
                        $status = $up_training->myInvitation->first()?->invitation_status;
                        $is_self_enrolled = $up_training->myInvitation->first()?->is_self_enrolled;
                        // Waitlisted-only learners have no TrainingScheduleLearner row yet, so the
                        // pivot-based is_in_waiting_list accessor above is never reached for them -
                        // check the waiting list directly instead.
                        $is_in_waiting_list = \App\Models\TrainingScheduleWaitingList::where('schedule_id', $up_training->resolveWaitlistSchedule()->id)
                            ->where('user_id', auth()->id())
                            ->where('status', \App\Models\TrainingScheduleWaitingList::STATUS_WAITING)
                            ->exists();
                    @endphp

                
                    @if (!$up_training->is_running && !$up_training->is_due && $up_training->acceptsNewLearners())
                        @if ($status == 1 && $is_self_enrolled == 0)
                            <button type="button" class="btn btn-outline-danger btn-sm table-sm-btn greenbg accept-btn"
                                data-id="{{ $up_training->id }}">✓ Accept
                            </button>

                            <button type="button"
                                class="deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg decline-btn"
                                data-id="{{ $up_training->id }}">✕ Decline
                            </button>
                        @elseif (($status == 2 || $status == 3) && $is_self_enrolled == 0)
                            @if ($status == 2)
                                <button type="button"
                                    class="deleteCourse btn btn-outline-danger btn-sm table-sm-btn greenbg only-visible-btn">Accepted</button>
                                <button type="button"
                                    class="deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg decline-btn"
                                    data-id="{{ $up_training->id }}">✕ Decline
                                </button>
                            @else
                                <button type="button"
                                    class="deleteCourse btn btn-outline-danger btn-sm table-sm-btn redbg only-visible-btn">Declined</button>
                                    <button type="button" class="btn btn-outline-danger btn-sm table-sm-btn greenbg accept-btn"
                                data-id="{{ $up_training->id }}">✓ Accept
                            </button>
                            @endif
                        @elseif($is_self_enrolled == 0 && $is_in_waiting_list == 0)
                            <button type="button" class="deleteCourse btn btn-sm table-sm-btn purplebg self-enroll-btn"
                                data-room-id="{{ $up_training->room_id }}" data-id="{{ $up_training->id }}">Self
                                Enroll</button>
                        @else
                            <button type="button" class="btn btn-sm table-sm-btn purplebg only-visible-btn"
                                data-room-id="{{ $up_training->room_id }}" data-id="{{ $up_training->id }}">Self
                                Enrolled</button>
                        @endif
                    @elseif ($up_training->status == 4)
                        <button type="button" class="btn btn-sm table-sm-btn redbg only-visible-btn">Canceled</button>
                    @elseif ($up_training->status == 5 || $up_training->isSeriesClosedForEnrollment())
                        <button type="button"
                            class="btn btn-sm table-sm-btn completedbg only-visible-btn">{{ $up_training->status == 5 ? 'Completed' : 'Enrollment Closed' }}</button>
                    @endif

                    @if ($up_training->is_recurring || $up_training->parent_schedule_id)
                        <button class="btn btn-outline-info btn-sm table-sm-btn skybluebg view-recurring-btn"
                            data-id="{{ $up_training->id }}"><i class="ti ti-repeat"></i> Recurring</button>
                    @endif

                    <a href="{{ route('class_schedule.show', $up_training->id) }}"
                        class="btn btn-sm table-sm-btn btn-view"><i class="ti ti-eye"></i></a>
                </div>
            </div>
        </div>

    </div>
@endforeach
@if ($all_trainings->isEmpty())
    <div class="no_data_img">
        <div class="text-center w-100 p-2">
            <img src="{{ asset(Config::get('custom.no_data_image')) }}" />
        </div>
        <div class="text-center w-100 p-2 message-text">No Invitation Found.</div>
    </div>
@endif
<div class="mt-3">
    {{ $all_trainings->links('pagination::bootstrap-5') }}
</div>
