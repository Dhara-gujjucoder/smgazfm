<div class="mb-3">
    {{ $all_trainings->links('pagination::bootstrap-5') }}
</div>

@foreach ($all_trainings as $up_training)
    <div class="{{ training_box_class($up_training) }}" style="background: linear-gradient(120deg, color-mix(in srgb, {{ $up_training->template->training_types->color }} 18%, #ffffff) 0%, #ffffff 60%);">
        <div class="session-content">
            <div class="session-info">
                <div class="session-title flex-nowrap">
                    @if ($up_training->template->training_types->icon)
                        <img src="{{ asset('storage/' . $up_training->template->training_types->icon) }}" />
                    @endif
                    <div class="cls-session-short-info">
                        <h3>{{ $up_training->title }}
                        @if ($up_training->learners()->where('user_id', $learner->id)->where('is_self_enrolled', 1)->exists())
                            <span class="session-meta session-self-enroll">Self Enroll</span>
                        @endif
                        </h3>
                        <span class="training-type"><b>{{ $up_training->template->title }}</b> -> {{ $up_training->template->training_types->title }}</span>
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
                                {{ $up_training->location?->title }}
                                @else
                                    <strong>Online</strong>
                                @endif
                            </span>
                        </div>
                    </div>

                </div>
            </div>

            <div class="learner-detail">
                <span>Capacity: <strong>{{ $up_training->scheduled_capacity }}</strong></span>
                <span class="acc-colr">Accept:
                    <strong>{{ $up_training->learners()->where('invitation_status', 2)->count() }}</strong></span>
                <span class="ped-colr">Pending:
                    <strong>{{ $up_training->learners()->where('invitation_status', 1)->count() }}</strong></span>
                <span class="dec-colr">Decline:
                    <strong>{{ $up_training->learners()->where('invitation_status', 3)->count() }}</strong></span>
            </div>
        </div>

        <div class="session-ls">
            <div class="session-status">
                @php
                    $status = $up_training->learners()->where('user_id', $learner->id)->pluck('invitation_status')->first();
                @endphp

                @if ($status == 2)
                    <div class="table-sm-btn round-border-btn greenbg only-visible-btn">Accepted</div>
                @elseif($status == 1)
                    <div class="table-sm-btn round-border-btn orangebg only-visible-btn">Pending</div>
                @elseif($status == 3)
                    <div class="table-sm-btn round-border-btn redbg only-visible-btn">Removed</div>
                @endif

                <div class="btn-group">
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
        <div class="text-center w-100 p-2 message-text">No Schedule Found.</div>
    </div>
@endif

<div class="mt-3">
    {{ $all_trainings->links('pagination::bootstrap-5') }}
</div>
