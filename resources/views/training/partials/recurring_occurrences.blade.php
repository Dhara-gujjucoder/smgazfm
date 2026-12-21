@forelse ($occurrences as $occ)
    <div class="{{ training_box_class($occ) }}"
        style="background: linear-gradient(120deg, color-mix(in srgb, {{ $occ->template->training_types->color ?? '#667085' }} 18%, #ffffff) 0%, #ffffff 60%);">

        <div class="session-content">
            <div class="session-info">
                <div class="session-title flex-nowrap">
                    @if ($occ->template->training_types->icon)
                        <img src="{{ asset('storage/' . $occ->template->training_types->icon) }}" />
                    @endif
                    <div class="cls-session-short-info">
                        <h3>{{ $occ->title }}</h3>
                        <span class="training-type">
                            <b>{{ $occ->template->title }}</b> -> {{ $occ->template->training_types->title }}
                        </span>
                        <div class="session-meta">
                            <span class="date"><i class="ti ti-calendar-time"></i>
                                {{ date('M d, Y', strtotime($occ->scheduled_on)) }}
                            </span>
                            <span class="time"><i class="ti ti-clock-hour-3"></i>
                                {{ date('h:i A', strtotime($occ->scheduled_from)) . ' - ' . date('h:i A', strtotime($occ->scheduled_to)) }}
                            </span>
                            <span class="time"><i class="ti ti-user"></i>{{ $occ->creator->name }}</span>
                            <span class="make"><i class="{{ training_location_icon_class($occ) }}"></i>
                                @if ($occ->training_type == 2)
                                    <strong>{{ $occ->location?->parentLocation?->title }}</strong> -> {{ $occ->location?->title }}
                                @else
                                    Online
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="learner-detail">
                <span>Capacity: <strong>{{ $occ->scheduled_capacity }}</strong></span>
                <span class="acc-colr">Accept:
                    <strong>{{ $occ->learners()->where('invitation_status', 2)->count() }}</strong></span>
                <span class="ped-colr">Pending:
                    <strong>{{ $occ->learners()->where('invitation_status', 1)->count() }}</strong></span>
                <span class="dec-colr">Decline:
                    <strong>{{ $occ->learners()->where('invitation_status', 3)->count() }}</strong></span>
            </div>
        </div>

        <div class="session-ls">
            <div class="session-status">
                <div class="btn-group">
                    @if (empty($readonly))
                        @if (auth()->user()->can('edit schedule') && $occ->status == 1)
                            <a href="{{ route('class_schedule.edit', $occ->id) }}"
                                class="btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg"
                                data-id="{{ $occ->id }}"
                                @if ($occ->isRecurringMeetingsSeries()) data-recurring="1" @endif>Edit</a>
                        @endif
                        @if (auth()->user()->can('delete schedule') && $occ->status == 1)
                            <button class="btn btn-outline-danger btn-sm table-sm-btn blackbg deleteTraining"
                                data-id="{{ $occ->id }}"
                                @if ($occ->is_recurring || $occ->parent_schedule_id) data-recurring="1" @endif>Delete</button>
                        @endif
                        @if (auth()->user()->can('cancel schedule') && $occ->is_cancelable == 1)
                            <button class="btn btn-outline-warning btn-sm table-sm-btn redbg cancelTraining"
                                data-id="{{ $occ->id }}"
                                @if ($occ->is_recurring || $occ->parent_schedule_id) data-recurring="1" @endif>Cancel</button>
                        @endif
                    @endif
                    @if ($occ->is_draft != 1)
                        @if (empty($readonly))
                            <a href="{{ route('class_schedule.show', $occ->id) }}"
                                class="btn btn-sm table-sm-btn btn-view"><i class="ti ti-eye"></i></a>
                        @else
                            {!! $occ->statusBadge() !!}
                        @endif
                    @else
                        {!! str_replace('Scheduled', 'Waiting', $occ->statusBadge()) !!}
                    @endif
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="no_data_img">
        <div class="text-center w-100 p-2">
            <img src="{{ asset(Config::get('custom.no_data_image')) }}" alt="">
        </div>
        <div class="text-center w-100 p-2 message-text">
            {{ !empty($readonly) ? 'No meetings will be affected.' : 'No other meetings in this series.' }}
        </div>
    </div>
@endforelse
