<div class="mb-3">
    {{ $all_trainings->links('pagination::bootstrap-5') }}
</div>

@foreach ($all_trainings as $up_training)
    <!-- <div class="{{ training_box_class($up_training) }}" style="background-color: {{ $up_training->template->training_types->color }};"> -->
    <div class="training-item {{ training_box_class($up_training) }}" style="background: linear-gradient(120deg, color-mix(in srgb, {{ $up_training->template->training_types->color ?? '#667085' }} 18%, #ffffff) 0%, #ffffff 60%);">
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
                            <span class="make"><i class="{{ training_location_icon_class($up_training) }}"></i>
                                @if($up_training->training_type == 2)
                                <strong>
                                    {{ $up_training->location?->parentLocation?->title }} </strong> ->
                                {{ $up_training->location?->title }}</span>
                                @else
                                    <strong>Online</strong>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- <div class="learner-detail">
                <span>Capacity: <strong>{{ $up_training->scheduled_capacity }}</strong></span>
                <span class="acc-colr">Accept:
                    <strong>{{ $up_training->learners()->where('invitation_status', 2)->count() }}</strong></span>
                <span class="ped-colr">Pending:
                    <strong>{{ $up_training->learners()->where('invitation_status', 1)->count() }}</strong></span>
                <span class="dec-colr">Decline:
                    <strong>{{ $up_training->learners()->where('invitation_status', 3)->count() }}</strong></span>
            </div> -->
            <div class="learner-detail" data-training-container="{{ $up_training->id }}">
                <span>Capacity: <strong class="cap-count-{{ $up_training->id }}">{{ $up_training->scheduled_capacity }}</strong></span>
                <span class="acc-colr">Accept:
                    <strong class="acc-count-{{ $up_training->id }}">{{ $up_training->learners()->where('invitation_status', 2)->count() }}</strong></span>
                <span class="ped-colr">Pending:
                    <strong class="pen-count-{{ $up_training->id }}">{{ $up_training->learners()->where('invitation_status', 1)->count() }}</strong></span>
                <span class="dec-colr">Decline:
                    <strong class="dec-count-{{ $up_training->id }}">{{ $up_training->learners()->where('invitation_status', 3)->count() }}</strong></span>
            </div>
        </div>

        <div class="session-ls">
            <div class="session-labels-box">
                @if ($up_training->required_to_attend == 1)
                <div class="must-required"><i class="ti ti-tilt-shift"></i>Must Attend</div>
                @endif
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
                    @if (auth()->user()->can('edit schedule') && $up_training->status == 1 && $up_training->acceptsNewLearners())
                        <button class="btn btn-outline-info btn-sm table-sm-btn skybluebg openCapacity manage-capacity-schedule-btn" data-title="{{ $up_training->title }}" data-accepted="{{ $up_training->learners()->where('invitation_status', 2)->count() }}" data-pending="{{ $up_training->learners()->where('invitation_status', 1)->count() }}" data-decline="{{ $up_training->learners()->where('invitation_status', 3)->count() }}" data-training-id="{{ $up_training->id }}" data-capacity="{{ $up_training->location?->capacity ?? 0 }}">Capacity</button>
                        <button class="btn btn-outline-info btn-sm table-sm-btn skybluebg openModal add-learner-schedule-btn" data-training-id="{{ $up_training->id }}" data-template-id="{{ $up_training->template_id }}" data-is-draft="{{ $up_training->is_draft }}" data-title="{{ $up_training->title }}">Add Learner</button>
                        <button class="btn btn-outline-primary btn-sm table-sm-btn blackbg invite-btn invite-schedule-btn"
                            data-training-id="{{ $up_training->id }}" data-capacity="{{ $up_training->scheduled_capacity }}">Invite</button>
                        <a href="{{ route('class_schedule.edit', $up_training->id) }}"
                            class="btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg"
                            data-id="{{ $up_training->id }}"
                            @if ($up_training->isRecurringMeetingsSeries()) data-recurring="1" @endif>Edit</a>
                    @elseif (auth()->user()->can('edit schedule') && $up_training->status == 1)
                        <button class="btn btn-outline-info btn-sm table-sm-btn skybluebg openCapacity manage-capacity-schedule-btn" data-title="{{ $up_training->title }}" data-accepted="{{ $up_training->learners()->where('invitation_status', 2)->count() }}" data-pending="{{ $up_training->learners()->where('invitation_status', 1)->count() }}" data-decline="{{ $up_training->learners()->where('invitation_status', 3)->count() }}" data-training-id="{{ $up_training->id }}" data-capacity="{{ $up_training->location?->capacity ?? 0 }}">Capacity</button>
                        <button class="btn btn-outline-info btn-sm table-sm-btn skybluebg add-learner-schedule-btn" disabled title="Cannot add learners: the master schedule is completed or its date has passed.">Add Learner</button>
                        <button class="btn btn-outline-primary btn-sm table-sm-btn blackbg invite-btn" disabled title="Cannot invite learners: the master schedule is completed or its date has passed.">Invite</button>
                        <a href="{{ route('class_schedule.edit', $up_training->id) }}"
                            class="btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg"
                            data-id="{{ $up_training->id }}"
                            @if ($up_training->isRecurringMeetingsSeries()) data-recurring="1" @endif>Edit</a>
                    @endif
                    @if (auth()->user()->can('delete schedule') && $up_training->status == 1)
                        <button class="btn btn-outline-danger btn-sm table-sm-btn blackbg deleteTraining"
                            data-id="{{ $up_training->id }}"
                            @if ($up_training->is_recurring || $up_training->parent_schedule_id) data-recurring="1" @endif>Delete</button>
                    @endif
                    @if (auth()->user()->can('cancel schedule') && $up_training->is_cancelable == 1)
                        <button class="btn btn-outline-warning btn-sm table-sm-btn redbg cancelTraining"
                            data-id="{{ $up_training->id }}"
                            @if ($up_training->is_recurring || $up_training->parent_schedule_id) data-recurring="1" @endif>Cancel</button>
                    @endif
                    @if($up_training->status == 4)
                        <button class="btn btn-outline-success btn-sm table-sm-btn blackbg revertTraining"
                            data-id="{{ $up_training->id }}">Revert</button>
                    @endif
                    @if ($up_training->is_recurring || $up_training->parent_schedule_id)
                        {{-- Children open the recurring details of their master schedule --}}
                        <button class="btn btn-outline-info btn-sm table-sm-btn skybluebg view-recurring-btn"
                            data-id="{{ $up_training->id }}"><i class="ti ti-repeat"></i> Recurring</button>
                    @endif
                    @if ($up_training->is_draft != 1)
                        <a href="{{ route('class_schedule.show', $up_training->id) }}"
                            class="btn btn-sm table-sm-btn btn-view"><i class="ti ti-eye"></i></a>
                    @endif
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
        <div class="text-center w-100 p-2 message-text">No Schedule Found.</div>
    </div>
@endif

<div class="mt-3">
    {{ $all_trainings->links('pagination::bootstrap-5') }}
</div>
