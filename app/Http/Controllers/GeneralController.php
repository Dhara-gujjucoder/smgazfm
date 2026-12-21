<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\ScheduleTemplate;
use App\Models\TrainingLocation;
use App\Models\TrainingSchedule;
use App\Models\TrainingScheduleLearner;
use App\Models\TrainingScheduleWaitingList;
use App\Jobs\SendTrainingAcceptRejectMailJob;
use Illuminate\Support\Facades\DB;

class GeneralController extends Controller
{
    public function general_data(Request $request, $type)
    {
        if ($type == 'allSchedule') {
            $data = [
                'page_title' => 'Manage Class Schedule',
                // 'learner' => User::find(auth()->id()),
                'upcoming_trainings' => TrainingSchedule::with(['template.training_types', 'location:id,title,capacity'])
                    ->visibleTo()
                    ->where('is_draft', 0)
                    ->whereNotIn('status', [4, 5])
                    ->where('scheduled_on', '>', now()->toDateString())
                    ->orderBy('scheduled_on', 'asc')->take(3)->get(),
                'all_trainings' => TrainingSchedule::with(['template.training_types', 'location:id,title,capacity'])
                    ->visibleTo()
                    ->when($request->filter_status, function ($q, $statuses) {
                        if (in_array('6', $statuses)) {
                            $q->where(function ($sub) use ($statuses) {
                                $sub->whereIn('status', $statuses)->orWhere('is_draft', 1);   // clean grouping
                            });
                        } else {
                            $q->whereIn('status', $statuses)->where('is_draft', 0);
                        }
                    })
                    ->when($request->filter_location && $request->filter_location != 'all', function ($q) use ($request) {
                        /* $q->where('room_id', $request->filter_location); */

                        $location = TrainingLocation::with('subLocations')->find($request->filter_location);
                        if ($location->subLocations->count() > 0) {
                            $q->whereIn('room_id', $location->subLocations->pluck('id'));
                        } else {
                            $q->where('room_id', $request->filter_location);
                        }
                    })
                    ->when($request->filter_template && $request->filter_template != 'all', function ($q) use ($request) {
                        $q->where('template_id', $request->filter_template);
                    })->when($request->from_date, function ($q, $from) {
                        $q->where('scheduled_on', '>=', $from);
                    })->when($request->to_date, function ($q, $to) {
                        $q->where('scheduled_on', '<=', $to);
                    })
                    ->orderByRaw("CASE
                            WHEN scheduled_on > CURDATE() THEN 0
                            WHEN scheduled_on = CURDATE() AND scheduled_to >= CURTIME() THEN 0
                            ELSE 1
                        END ASC
                    ")
                    ->orderBy('scheduled_on')
                    ->orderBy('scheduled_to')
                    ->paginate(config('custom.pagination_limit')),

                /* 'rooms' => TrainingLocation::all(), */
                'rooms' => TrainingLocation::active()->whereNull('primary_location_id') // parents
                    ->with(['subLocations' => function ($q) {
                        $q->where('is_primary', 0)->active();
                    }])
                    ->get(),
                'schedule_templates' => ScheduleTemplate::all(),
            ];
            $counts = TrainingSchedule::visibleTo()->selectRaw("
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 5 THEN 1 ELSE 0 END) as completed,
                    SUM(CASE WHEN status = 4 THEN 1 ELSE 0 END) as cancelled
                ")->first();

            $data['all_trainings_count'] = $counts->total;
            $data['completed_trainings_count'] = $counts->completed ?? 0;
            $data['cancelled_trainings_count'] = $counts->cancelled ?? 0;

            $events = TrainingSchedule::with(['template.training_types', 'location:id,title,capacity,primary_location_id'])
                ->visibleTo()
                ->where('is_draft', 0)
                ->withCount('attendees')
                ->withCount(['learners' => function ($query) {
                    $query->where('invitation_status', 2)->orwhere('invitation_status', 1);
                }])
                ->withCount(['waitingList as waiting_list_count' => function ($query) {
                    $query->where('status', TrainingScheduleWaitingList::STATUS_WAITING);
                }])
                ->whereBetween('scheduled_on', [
                    now()->subDays(180)->toDateString(),
                    now()->addDays(180)->toDateString()
                ])
                ->get();

            $seriesPositions = $this->buildSeriesPositions($events);

            $data['trainingEvents'] = $this->mapTrainingEventsForCalendar($events);
            if ($request->ajax()) {
                return response()->json(['html' => view('general_view.training_schedule_list', ['all_trainings' => $data['all_trainings']])->render()]);
            }
        } else {
            $template_id = ScheduleTemplate::where('slug', $type)->value('id');
            if (!$template_id) {
                return redirect()->route('login');
            }
            $data = [
                'page_title' => 'Manage Class Schedule',
                'template_id' => $template_id,
                'template_slug' => $type,
                // 'rooms' => TrainingLocation::all(),
                'rooms' => TrainingLocation::active()->whereNull('primary_location_id') // parents
                    ->with(['subLocations' => function ($q) {
                        $q->where('is_primary', 0)->active();
                    }])
                    ->get(),
                'all_trainings' => TrainingSchedule::with(['template.training_types', 'location:id,title,capacity'])
                    ->visibleTo()
                    ->when($request->filter_status, function ($q, $statuses) {
                        if (in_array('6', $statuses)) {
                            $q->where(function ($sub) use ($statuses) {
                                $sub->whereIn('status', $statuses)->orWhere('is_draft', 1);   // clean grouping
                            });
                        } else {
                            $q->whereIn('status', $statuses)->where('is_draft', 0);
                        }
                    })
                    ->when($request->filter_location && $request->filter_location != 'all', function ($q) use ($request) {
                        // $q->where('room_id', $request->filter_location);
                        $location = TrainingLocation::with('subLocations')->find($request->filter_location);
                        if ($location->subLocations->count() > 0) {
                            $q->whereIn('room_id', $location->subLocations->pluck('id'));
                        } else {
                            $q->where('room_id', $request->filter_location);
                        }
                    })
                    ->when($request->filter_template && $request->filter_template != 'all', function ($q) use ($request) {
                        $q->where('template_id', $request->filter_template);
                    })->when($request->from_date, function ($q, $from) {
                        $q->where('scheduled_on', '>=', $from);
                    })->when($request->to_date, function ($q, $to) {
                        $q->where('scheduled_on', '<=', $to);
                    })
                    ->orderByRaw("CASE
                            WHEN scheduled_on > CURDATE() THEN 0
                            WHEN scheduled_on = CURDATE() AND scheduled_to >= CURTIME() THEN 0
                            ELSE 1
                        END ASC
                    ")
                    ->orderBy('scheduled_on')
                    ->orderBy('scheduled_to')
                    ->where('template_id', $template_id)
                    ->paginate(config('custom.pagination_limit')),
            ];
            $events = TrainingSchedule::with(['template.training_types', 'location:id,title,capacity,primary_location_id'])
                ->visibleTo()
                ->where('is_draft', 0)
                ->withCount('attendees')
                ->withCount(['learners' => function ($query) {
                    $query->where('invitation_status', 2)->orwhere('invitation_status', 1);
                }])
                ->withCount(['waitingList as waiting_list_count' => function ($query) {
                    $query->where('status', TrainingScheduleWaitingList::STATUS_WAITING);
                }])
                ->whereBetween('scheduled_on', [
                    now()->subDays(180)->toDateString(),
                    now()->addDays(180)->toDateString()
                ])
                ->where('template_id', $template_id)->get();

            $data['trainingEvents'] = $this->mapTrainingEventsForCalendar($events);

            if ($request->ajax()) {
                return response()->json(['html' => view('general_view.training_schedule_list', ['all_trainings' => $data['all_trainings']])->render()]);
            }
        }
        return view('general_view.calendar_data', $data);
    }

    /**
     * Build Day/Class index+total for recurring series that use last_schedule mode.
     * Bulk (per_schedule) series are skipped so they get no "Class X of Y" label.
     */
    private function buildSeriesPositions($events)
    {
        $seriesIds = $events->map(function ($event) {
            return $event->parent_schedule_id ?: ($event->is_recurring ? $event->id : null);
        })->filter()->unique()->values();

        if ($seriesIds->isEmpty()) {
            return [];
        }

        $seriesSchedules = TrainingSchedule::query()
            ->where(function ($q) use ($seriesIds) {
                $q->whereIn('id', $seriesIds)
                    ->orWhereIn('parent_schedule_id', $seriesIds);
            })
            ->orderBy('scheduled_on')
            ->orderBy('scheduled_from')
            ->get(['id', 'parent_schedule_id', 'is_recurring', 'scheduled_on', 'scheduled_from', 'recurrence_certificate_mode']);

        $positions = [];
        $grouped = $seriesSchedules->groupBy(function ($schedule) {
            return $schedule->parent_schedule_id ?: $schedule->id;
        });

        foreach ($grouped as $seriesId => $group) {
            $master = $group->firstWhere('id', $seriesId) ?? $group->first();
            if (($master->recurrence_certificate_mode ?? null) !== 'last_schedule') {
                continue;
            }

            $total = $group->count();
            $index = 0;
            foreach ($group as $schedule) {
                $positions[$schedule->id] = [
                    'index' => ++$index,
                    'total' => $total,
                ];
            }
        }

        return $positions;
    }

    public function checkEnroll(Request $request)
    {
        $user_id = User::where('payroll_id', $request->payrollId)->value('id');

        if (!$user_id) {
            return response()->json('Please Enter a Valid PayRoll ID.');
        }

        if ($user_id) {
            $check_already_enroll = TrainingScheduleLearner::where('user_id', $user_id)->Where('schedule_id', $request->schedule_id)->first();
            if ($check_already_enroll) {
                return response()->json('You are already Enroll in this Training.');
            }
            // To check whether the current user is in same schedule meeting with same template
            $current_template_id = TrainingSchedule::where('id', $request->schedule_id)->value('template_id');

            if ($current_template_id) {
                $duplicate_schedule = TrainingSchedule::where('template_id', $current_template_id)
                    ->where('status', 1)
                    ->where('id', '!=', $request->schedule_id)
                    ->whereHas('learners', function ($query) use ($user_id) {
                        $query->where('user_id', $user_id);
                    })
                    ->first();

                if ($duplicate_schedule) {
                    return response()->json([
                        'You are already enrolled in another meeting with the same template.
                                    <a href="' . route('general-class.view', $duplicate_schedule->slug) . '">
                                        Please click here to view your meeting details.
                                    </a>'
                    ]);
                }
            }
        }

        return response()->json(true);
    }

    public function checkPayrollAction(Request $request)
    {
        $scheduleId = (int) $request->schedule_id;

        $schedule = TrainingSchedule::where('id', $scheduleId)->where('is_draft', 0)->first();
        if (!$schedule) {
            return response()->json(['success' => false, 'message' => 'Invalid training session.']);
        }

        $isRecurringSeries = $this->belongsToRecurringSeries($schedule);

        // Recurring only: block enroll when the master/parent meeting is completed or its date/time has passed.
        if ($isRecurringSeries && $this->hasSeriesAlreadyStarted($schedule)) {
            return response()->json([
                'success' => false,
                'message' => 'This class is a multi-day training course. Attendee cannot enroll once any scheduled training session has been completed.',
            ]);
        }

        $today = now()->toDateString();
        $currentTime = now()->format('H:i:s');
        $isUpcoming = $schedule->scheduled_on > $today
            || ($schedule->scheduled_on == $today && $schedule->scheduled_from > $currentTime);

        if (!$isUpcoming) {
            return response()->json(['success' => false, 'message' => 'This training session has already started or passed and is no longer accepting enrollments.']);
        }

        $user = $this->resolveActingUser($request);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Please Enter a Valid PayRoll ID.']);
        }

        $seriesState = $isRecurringSeries ? $this->getSeriesEnrollmentState($user, $schedule) : null;

        // Recurring only: already enrolled in every meeting of this series.
        if ($isRecurringSeries && $seriesState['is_fully_enrolled']) {
            return response()->json([
                'success' => false,
                'message' => 'You are already enrolled in this series.',
            ]);
        }

        // Already enrolled in this exact session -> nothing to do.
        // Recurring exception: allow continue when other series meetings still need enrollment.
        $alreadyHere = TrainingScheduleLearner::where('user_id', $user->id)
            ->where('schedule_id', $scheduleId)
            ->whereIn('invitation_status', [1, 2])
            ->exists();

        if ($alreadyHere && ! ($isRecurringSeries && ! $seriesState['is_fully_enrolled'])) {
            return response()->json(['success' => false, 'message' => 'You are already Enroll in this Training.']);
        }

        // Transfer + waiting remain unchanged for single/bulk schedules.
        // Recurring series skips transfer (same-series meetings are enrolled together, not transferred).
        if (! $isRecurringSeries) {
            // Enrolled in a different (upcoming) session of the same template -> offer a transfer instead of a plain enroll.
            $otherEnrollment = TrainingScheduleLearner::where('user_id', $user->id)
                ->where('template_id', $schedule->template_id)
                ->where('schedule_id', '!=', $scheduleId)
                ->whereIn('invitation_status', [1, 2])
                ->whereHas('schedule', function ($query) {
                    $query->where('status', 1)->where('is_draft', 0);
                })
                ->exists();

            if ($otherEnrollment) {
                $result = $this->resolveTransfer($request, $schedule->template_id, $scheduleId);
                if (!$result['success']) {
                    return response()->json(['success' => false, 'message' => $result['message']]);
                }

                $currentSchedule = TrainingSchedule::find($result['enrollment']->schedule_id);

                return response()->json([
                    'success' => true,
                    'action' => 'transfer',
                    'employee_name' => $result['user']->name,
                    'at_capacity' => $result['at_capacity'] ?? false,
                    'current_session' => $this->formatSessionForTransfer($currentSchedule),
                    'alternate_session' => $this->formatSessionForTransfer($result['alternate']),
                ]);
            }
        }

        // Non-hourly employees must be logged in as themselves; hourly (type 2) learners have no portal login.
        if ($this->requiresLogin($user)) {
            if (!auth()->check()) {
                return response()->json(['success' => false, 'message' => 'Please log in as ' . $user->name . ' to continue with your enrollment.']);
            }

            if (auth()->id() !== $user->id) {
                return response()->json(['success' => false, 'message' => 'You are currently logged in as <b>' . auth()->user()->name . '.</b> Please log in as <b>' . $user->name . '</b>, the employee whose Payroll ID you entered, to continue.']);
            }
        }

        $scheduleWithCount = TrainingSchedule::where('id', $scheduleId)
            ->withCount(['learners' => function ($query) {
                $query->whereIn('invitation_status', [1, 2]);
            }])
            ->first();

        // Recurring series: capacity is based on the master schedule.
        // Full master -> offer waitlist (unless learner is already on the master completing remaining days).
        if ($isRecurringSeries) {
            $masterId = $schedule->resolveMasterSchedule()->id;
            $alreadyOnMaster = TrainingScheduleLearner::where('user_id', $user->id)
                ->where('schedule_id', $masterId)
                ->whereIn('invitation_status', [1, 2])
                ->exists();

            $atCapacity = $schedule->isMasterAtCapacity() && ! $alreadyOnMaster;
        } else {
            $available = $scheduleWithCount->scheduled_capacity - $scheduleWithCount->learners_count;
            $atCapacity = $available <= 0;
        }

        // Full session/series -> flag it so the frontend can offer the waiting list instead of blocking.
        if ($atCapacity) {
            $waitlistSchedule = $schedule->resolveWaitlistSchedule();
            $alreadyWaiting = TrainingScheduleWaitingList::where('schedule_id', $waitlistSchedule->id)
                ->where('user_id', $user->id)
                ->where('status', TrainingScheduleWaitingList::STATUS_WAITING)
                ->exists();

            if ($alreadyWaiting) {
                return response()->json([
                    'success' => false,
                    'message' => $isRecurringSeries
                        ? 'You are already on the waiting list for this series. You will receive an email notification if a seat becomes available.'
                        : 'You are already on the waiting list for this training session. You will receive an email notification if a seat becomes available.',
                ]);
            }
        }

        // Classes in Series cards for the Self Enroll / Waitlist confirm dialog.
        $seriesMeetings = [];
        $isSeries = false;
        if ($isRecurringSeries) {
            $parentId = $schedule->parent_schedule_id ?: $schedule->id;
            $seriesSchedules = TrainingSchedule::query()
                ->where(function ($q) use ($parentId) {
                    $q->where('parent_schedule_id', $parentId)
                        ->orWhere('id', $parentId);
                })
                ->where('is_draft', 0)
                ->orderBy('scheduled_on')
                ->orderBy('id')
                ->get(['id', 'scheduled_on', 'is_last_occurrence']);

            $isSeries = $seriesSchedules->count() > 1;
            if ($isSeries) {
                $seriesMeetings = $seriesSchedules->values()->map(function ($meeting, $index) {
                    return [
                        'id' => (int) $meeting->id,
                        'day' => $index + 1,
                        'date_display' => date('M d, Y', strtotime($meeting->scheduled_on)),
                        'is_last_occurrence' => (int) $meeting->is_last_occurrence,
                    ];
                })->all();
            }
        }

        return response()->json([
            'success' => true,
            'action' => 'enroll',
            'at_capacity' => $atCapacity,
            'is_series' => $isSeries,
            'series_meetings' => array_values($seriesMeetings),
            'schedule_id' => $scheduleId,
            'employee_name' => $user->name,
            'session' => $this->formatSessionForTransfer($schedule),
        ]);
    }

    public function general_self_enroll(Request $request)
    {
        $schedule = TrainingSchedule::with(['location:id,title,capacity'])->where('id', $request->schedule_id)
            ->withCount(['learners' => function ($query) {
                $query->where('invitation_status', 2)->orwhere('invitation_status', 1);
            }])->first();

        if (!$schedule) {
            return response()->json(['success' => false, 'message' => 'Invalid training session.'], 404);
        }

        // Recurring series: always use the multi-day message when master is completed or its date has passed.
        if ($this->belongsToRecurringSeries($schedule) && $this->hasSeriesAlreadyStarted($schedule)) {
            return response()->json([
                'success' => false,
                'message' => 'This class is a multi-day training course. Attendee cannot enroll once any scheduled training session has been completed.',
            ], 404);
        }

        $today = now()->toDateString();
        $currentTime = now()->format('H:i:s');
        $isUpcoming = $schedule->scheduled_on > $today
            || ($schedule->scheduled_on == $today && $schedule->scheduled_from > $currentTime);

        if (!$isUpcoming) {
            return response()->json(['success' => false, 'message' => 'This training session has already started or passed and is no longer accepting enrollments.'], 404);
        }

        $user = $this->resolveActingUser($request);
        if ($user) {
            if ($this->requiresLogin($user)) {
                if (!auth()->check()) {
                    return response()->json(['success' => false, 'message' => 'Please log in as ' . $user->name . ' to continue with your enrollment.'], 401);
                }

                if (auth()->id() !== $user->id) {
                    return response()->json(['success' => false, 'message' => 'You are currently logged in as <b>' . auth()->user()->name . '.</b> Please log in as <b>' . $user->name . '</b>, the employee whose Payroll ID you entered, to continue.'], 401);
                }
            }

            // Recurring series only: enroll into every meeting in the series.
            if ($this->belongsToRecurringSeries($schedule)) {
                return $this->selfEnrollIntoRecurringSeries($schedule, $user);
            }

            $check_already_enroll = TrainingScheduleLearner::where('user_id', $user->id)->Where('schedule_id', $request->schedule_id)->first();
            if ($check_already_enroll) {
                return response()->json(['success' => false, 'message' =>  'You are already Enroll in this Training.'], 404);
            }

            // Full session -> waitlist instead of enrolling (series share the master queue).
            $available = $schedule->scheduled_capacity - $schedule->learners_count;
            if ($available <= 0) {
                $waitlistSchedule = $schedule->resolveWaitlistSchedule();

                $alreadyWaiting = TrainingScheduleWaitingList::where('schedule_id', $waitlistSchedule->id)
                    ->where('user_id', $user->id)
                    ->where('status', TrainingScheduleWaitingList::STATUS_WAITING)
                    ->exists();

                if ($alreadyWaiting) {
                    return response()->json(['success' => false, 'message' => 'You are already on the waiting list for this training session. You will receive an email notification if a seat becomes available.'], 404);
                }

                $nextPosition = TrainingScheduleWaitingList::where('schedule_id', $waitlistSchedule->id)->max('position') + 1;

                $waitingListEntry = TrainingScheduleWaitingList::create([
                    'schedule_id' => $waitlistSchedule->id,
                    'user_id' => $user->id,
                    'position' => $nextPosition,
                    'status' => TrainingScheduleWaitingList::STATUS_WAITING,
                    'remarks' => null,
                    'promoted_at' => null,
                    'created_by' => auth()->id() ?? $user->id,
                ]);

                dispatch_waitlist_placed_email($schedule, $user, $waitingListEntry->id);

                return response()->json([
                    'success' => true,
                    'waiting_list' => true,
                    'message' => $schedule->belongsToRecurringSeries()
                        ? 'You have been added to the waiting list for this series. If a seat becomes available, you will be enrolled in all schedules of this series.'
                        : 'You have been added to the waiting list for ' . $schedule->title . '. You will receive an email notification if a seat becomes available.',
                ]);
            }

            $new_learner = new TrainingScheduleLearner();
            $new_learner->schedule_id = $schedule->id;
            $new_learner->template_id = $schedule->template_id;
            $new_learner->user_id = $user->id;
            $new_learner->invitation_status = 2;
            $new_learner->attendance_status = 1;
            $new_learner->is_self_enrolled = 1;
            $new_learner->is_via_group = 0;
            $new_learner->group_id = 0;
            $new_learner->save();

            $this->notifyInstructorsOfEnrollment($schedule, $user, $new_learner);

            return response()->json(['success' => true, 'message' => 'You are successfully Enrolled in ' . $schedule->title]);
        }
    }

    public function general_class(Request $request, $type)
    {
        // dd($type);
        $data['training_info'] = TrainingSchedule::where('slug', $type)->withCount(['learners' => function ($query) {
            $query->where('invitation_status', 2)->orwhere('invitation_status', 1);
        }])->first();
        if (!$data['training_info']) {
            return redirect()->route('login');
        }

        if (!$data['training_info']->isVisibleTo()) {
            return redirect_unauthorized_schedule();
        }

        $training = $data['training_info'];
        $waitlistSchedule = $training->resolveWaitlistSchedule();
        $data['available'] = max(0, $training->scheduled_capacity - $training->learners_count) ?? '';
        $data['waiting'] = TrainingScheduleWaitingList::where('schedule_id', $waitlistSchedule->id)
            ->where('status', TrainingScheduleWaitingList::STATUS_WAITING)
            ->count();
        $data['training_learners'] = TrainingScheduleLearner::with('learners')->where('schedule_id', $training->id)->get();

        // Recurring series navigator (same data shape as allSchedule enroll popup).
        $seriesSchedules = collect();
        $isSeries = false;
        $seriesIndex = null;
        $seriesTotal = null;

        if ($training->belongsToRecurringSeries()) {
            $seriesSchedules = $training->seriesSchedules()
                ->where('is_draft', 0)
                ->values();

            $isSeries = $seriesSchedules->count() > 1;
            if ($isSeries) {
                $pos = $seriesSchedules->search(fn ($meeting) => (int) $meeting->id === (int) $training->id);
                if ($pos !== false) {
                    $seriesIndex = $pos + 1;
                    $seriesTotal = $seriesSchedules->count();
                }
            }
        }

        $data['is_series'] = $isSeries;
        $data['series_index'] = $seriesIndex;
        $data['series_total'] = $seriesTotal;
        $data['series_meetings'] = $isSeries
            ? $seriesSchedules->values()->map(function ($meeting, $index) use ($training) {
                return [
                    'id' => $meeting->id,
                    'slug' => $meeting->slug,
                    'day' => $index + 1,
                    'date_display' => date('M d, Y', strtotime($meeting->scheduled_on)),
                    'status' => (int) $meeting->status,
                    'status_label' => $this->scheduleStatusLabel((int) $meeting->status),
                    'is_last_occurrence' => (int) $meeting->is_last_occurrence,
                    'is_current' => (int) $meeting->id === (int) $training->id,
                    'url' => route('general-class.view', $meeting->slug),
                ];
            })
            : collect();

        // Authenticated user enrollment status for direct self-enroll button.
        $data['auth_enrollment'] = null;
        $data['auth_waitlisted'] = false;
        if (auth()->check()) {
            $data['auth_enrollment'] = TrainingScheduleLearner::where('schedule_id', $training->id)
                ->where('user_id', auth()->id())
                ->whereIn('invitation_status', [1, 2])
                ->first();
            $data['auth_waitlisted'] = TrainingScheduleWaitingList::where('schedule_id', $waitlistSchedule->id)
                ->where('user_id', auth()->id())
                ->where('status', TrainingScheduleWaitingList::STATUS_WAITING)
                ->exists();
        }

        return view('general_view.class_data', $data);
    }

    public function checkTransfer(Request $request)
    {
        $schedule = TrainingSchedule::find((int) $request->schedule_id);
        if (!$schedule) {
            return response()->json(['success' => false, 'message' => 'Invalid training session.']);
        }

        $result = $this->resolveTransfer($request, $schedule->template_id, $schedule->id);

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
            ]);
        }

        $currentSchedule = TrainingSchedule::find($result['enrollment']->schedule_id);

        return response()->json([
            'success' => true,
            'action' => 'transfer',
            'employee_name' => $result['user']->name,
            'at_capacity' => $result['at_capacity'] ?? false,
            'current_session' => $this->formatSessionForTransfer($currentSchedule),
            'alternate_session' => $this->formatSessionForTransfer($result['alternate']),
        ]);
    }

    public function general_transfer(Request $request)
    {
        $schedule = TrainingSchedule::find((int) $request->schedule_id);
        if (!$schedule) {
            return response()->json(['success' => false, 'message' => 'Invalid training session.'], 422);
        }

        $result = $this->resolveTransfer($request, $schedule->template_id, $schedule->id);

        if (!$result['success']) {
            return response()->json(['success' => false, 'message' => $result['message']], 422);
        }

        $user = $result['user'];
        $enrollment = $result['enrollment'];
        $alternate = $result['alternate'];
        $waitlisted = false;
        $waitlistEntryId = null;
        $transferredTo = null;
        $newEnrollment = null;

        try {
            DB::transaction(function () use ($user, $enrollment, $alternate, &$waitlisted, &$waitlistEntryId, &$transferredTo, &$newEnrollment) {
                $lockedAlternate = TrainingSchedule::where('id', $alternate->id)
                    ->lockForUpdate()
                    ->withCount(['learners' => function ($query) {
                        $query->whereIn('invitation_status', [1, 2]);
                    }])
                    ->first();

                if (!$lockedAlternate) {
                    throw new \RuntimeException('This training is no longer available. It may have been expired or is not currently scheduled.');
                }

                $lockedEnrollment = TrainingScheduleLearner::where('id', $enrollment->id)
                    ->lockForUpdate()
                    ->first();

                if (!$lockedEnrollment) {
                    throw new \RuntimeException('You are not enrolled in a training session for this template.');
                }

                $alreadyInAlternate = TrainingScheduleLearner::where('user_id', $user->id)
                    ->where('schedule_id', $lockedAlternate->id)
                    ->whereIn('invitation_status', [1, 2])
                    ->exists();

                if ($alreadyInAlternate) {
                    throw new \RuntimeException('You are already enrolled in the other training session.');
                }

                // Destination full -> waitlist there and keep the current enrollment untouched
                // (don't strand the learner with no active enrollment while they wait for a seat).
                $available = $lockedAlternate->scheduled_capacity - $lockedAlternate->learners_count;

                if ($available <= 0) {
                    $waitlistSchedule = $lockedAlternate->resolveWaitlistSchedule();

                    $alreadyWaiting = TrainingScheduleWaitingList::where('schedule_id', $waitlistSchedule->id)
                        ->where('user_id', $user->id)
                        ->where('status', TrainingScheduleWaitingList::STATUS_WAITING)
                        ->exists();

                    if ($alreadyWaiting) {
                        throw new \RuntimeException('You are already on the waiting list for this training session.');
                    }

                    $nextPosition = TrainingScheduleWaitingList::where('schedule_id', $waitlistSchedule->id)->max('position') + 1;

                    $waitingListEntry = TrainingScheduleWaitingList::create([
                        'schedule_id' => $waitlistSchedule->id,
                        'user_id' => $user->id,
                        'position' => $nextPosition,
                        'status' => TrainingScheduleWaitingList::STATUS_WAITING,
                        'remarks' => null,
                        'promoted_at' => null,
                        'created_by' => auth()->id() ?? $user->id,
                    ]);

                    $waitlisted = true;
                    $waitlistEntryId = $waitingListEntry->id;

                    return;
                }

                // Actual transfer: drop the old enrollment and create a fresh pending one on the new schedule.
                $isSelfEnrolled = $lockedEnrollment->is_self_enrolled;

                $lockedEnrollment->delete();

                $newEnrollment = TrainingScheduleLearner::create([
                    'schedule_id' => $lockedAlternate->id,
                    'template_id' => $lockedAlternate->template_id,
                    'user_id' => $user->id,
                    'invitation_status' => 2, // accepted
                    'attendance_status' => 1,
                    'is_self_enrolled' => $isSelfEnrolled,
                    'is_via_group' => 0,
                    'group_id' => 0,
                ]);
                $transferredTo = $lockedAlternate;
            });
        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Transfer could not be completed. Please try again.'], 500);
        }

        if ($transferredTo && $newEnrollment) {
            $this->notifyInstructorsOfEnrollment($transferredTo, $user, $newEnrollment);
        }

        if ($waitlisted) {
            dispatch_waitlist_placed_email($alternate, $user, $waitlistEntryId);

            return response()->json([
                'success' => true,
                'waiting_list' => true,
                'message' => 'You have been added to the waiting list for ' . $alternate->title . '. You will receive an email notification if a seat becomes available. Your current enrollment has not been changed.',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'You have been successfully transferred to ' . $alternate->title . '.',
        ]);
    }



    /**
     * True when this schedule is part of a recurring series (master or occurrence).
     * Bulk/single meetings are never treated as a series here.
     */
    private function belongsToRecurringSeries(TrainingSchedule $schedule): bool
    {
        return (int) $schedule->is_recurring === 1 || ! empty($schedule->parent_schedule_id);
    }

    /**
     * True when the series master/parent is unavailable for new self-enrollment:
     * cancelled, completed, or its scheduled date/time has already passed.
     */
    private function hasSeriesAlreadyStarted(TrainingSchedule $schedule): bool
    {
        return $schedule->isSeriesClosedForEnrollment();
    }

    /**
     * Active meetings in a recurring series that can receive self-enrollment.
     * Excludes drafts, cancelled, and completed schedules.
     */
    private function getEnrollableSeriesSchedules(TrainingSchedule $schedule)
    {
        return $schedule->seriesSchedules()
            ->where('is_draft', 0)
            ->whereNotIn('status', [4, 5])
            ->values();
    }

    /**
     * How many series meetings the user is already enrolled in vs still missing.
     */
    private function getSeriesEnrollmentState(User $user, TrainingSchedule $schedule): array
    {
        $seriesSchedules = $this->getEnrollableSeriesSchedules($schedule);
        $seriesIds = $seriesSchedules->pluck('id')->all();

        $enrolledIds = TrainingScheduleLearner::where('user_id', $user->id)
            ->whereIn('schedule_id', $seriesIds)
            ->whereIn('invitation_status', [1, 2])
            ->pluck('schedule_id')
            ->unique()
            ->values()
            ->all();

        $missingIds = array_values(array_diff($seriesIds, $enrolledIds));

        return [
            'series_schedules' => $seriesSchedules,
            'enrolled_ids' => $enrolledIds,
            'missing_ids' => $missingIds,
            'is_fully_enrolled' => count($seriesIds) > 0 && count($missingIds) === 0,
            'had_partial_enrollment' => count($enrolledIds) > 0,
        ];
    }

    /**
     * Self-enroll into every missing meeting of a recurring series.
     * Master capacity full -> shared series waiting list.
     * Master has seats -> enroll into the entire series.
     */
    private function selfEnrollIntoRecurringSeries(TrainingSchedule $schedule, User $user)
    {
        if ($this->hasSeriesAlreadyStarted($schedule)) {
            return response()->json([
                'success' => false,
                'message' => 'This class is a multi-day training course. Attendee cannot enroll once any scheduled training session has been completed.',
            ], 404);
        }

        $seriesState = $this->getSeriesEnrollmentState($user, $schedule);

        if ($seriesState['is_fully_enrolled']) {
            return response()->json([
                'success' => false,
                'message' => 'You are already enrolled in this series.',
            ], 404);
        }

        $master = $schedule->resolveMasterSchedule();
        $waitlistSchedule = $schedule->resolveWaitlistSchedule();
        $alreadyOnMaster = TrainingScheduleLearner::where('user_id', $user->id)
            ->where('schedule_id', $master->id)
            ->whereIn('invitation_status', [1, 2])
            ->exists();

        // Master full and learner is new to the series -> waitlist only.
        if ($schedule->isMasterAtCapacity() && ! $alreadyOnMaster) {
            $alreadyWaiting = TrainingScheduleWaitingList::where('schedule_id', $waitlistSchedule->id)
                ->where('user_id', $user->id)
                ->where('status', TrainingScheduleWaitingList::STATUS_WAITING)
                ->exists();

            if ($alreadyWaiting) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are already on the waiting list for this series. You will receive an email notification if a seat becomes available.',
                ], 404);
            }

            $nextPosition = TrainingScheduleWaitingList::where('schedule_id', $waitlistSchedule->id)->max('position') + 1;

            $waitingListEntry = TrainingScheduleWaitingList::create([
                'schedule_id' => $waitlistSchedule->id,
                'user_id' => $user->id,
                'position' => $nextPosition,
                'status' => TrainingScheduleWaitingList::STATUS_WAITING,
                'remarks' => null,
                'promoted_at' => null,
                'created_by' => auth()->id() ?? $user->id,
            ]);

            dispatch_waitlist_placed_email($schedule, $user, $waitingListEntry->id);

            return response()->json([
                'success' => true,
                'waiting_list' => true,
                'message' => 'You have been added to the waiting list for this series. If a seat becomes available, you will be enrolled in all schedules of this series.',
            ]);
        }

        // Master has capacity (or learner already on master): enroll into every missing meeting.
        $missingIds = $seriesState['missing_ids'];
        $enrolledCount = 0;
        $notifiedSchedules = [];

        $targets = $seriesState['series_schedules']
            ->whereIn('id', $missingIds)
            ->values();

        foreach ($targets as $target) {
            $locked = TrainingSchedule::where('id', $target->id)->first();

            if (!$locked) {
                continue;
            }

            $alreadyEnrolled = TrainingScheduleLearner::where('user_id', $user->id)
                ->where('schedule_id', $locked->id)
                ->whereIn('invitation_status', [1, 2])
                ->exists();

            if ($alreadyEnrolled) {
                continue;
            }

            $new_learner = new TrainingScheduleLearner();
            $new_learner->schedule_id = $locked->id;
            $new_learner->template_id = $locked->template_id;
            $new_learner->user_id = $user->id;
            $new_learner->invitation_status = 2;
            $new_learner->attendance_status = 1;
            $new_learner->is_self_enrolled = 1;
            $new_learner->is_via_group = 0;
            $new_learner->group_id = 0;
            $new_learner->save();

            $enrolledCount++;
            $notifiedSchedules[] = [$locked, $new_learner];
        }

        // Send one consolidated notification for the entire series enrollment (not one per session).
        if (!empty($notifiedSchedules)) {
            [$firstSchedule, $firstLearner] = $notifiedSchedules[0];
            $this->notifyInstructorsOfEnrollment($firstSchedule, $user, $firstLearner);
        }

        if ($enrolledCount === 0) {
            return response()->json([
                'success' => false,
                'message' => 'You are already enrolled in this series.',
            ], 404);
        }

        $message = $seriesState['had_partial_enrollment']
            ? 'You have been enrolled in the remaining schedules of this series.'
            : 'You have been successfully enrolled in all schedules of this series.';

        return response()->json([
            'success' => true,
            'is_series' => true,
            'message' => $message,
        ]);
    }

    private function resolveTransfer(Request $request, int $templateId, int $targetScheduleId): array
    {
        if (!$templateId) {
            return ['success' => false, 'message' => 'Please enter a valid Payroll ID.'];
        }

        $user = $this->resolveActingUser($request);
        if (!$user) {
            return ['success' => false, 'message' => 'Please Enter a Valid PayRoll ID.'];
        }

        if ($this->requiresLogin($user)) {
            if (!auth()->check()) {
                return ['success' => false, 'message' => 'Please log in as ' . $user->name . ' to continue with your training transfer.'];
            }

            if (auth()->id() !== $user->id) {
                return ['success' => false, 'message' => 'You are currently logged in as <b>' . auth()->user()->name . '.</b> Please log in as <b>' . $user->name . '</b>, the employee whose Payroll ID you entered, to continue.'];
            }
        }

        // The session being transferred FROM. No upcoming/date filter here on purpose:
        // you can transfer away from a past enrollment, only the destination needs to be upcoming.
        $enrollment = TrainingScheduleLearner::where('user_id', $user->id)
            ->where('template_id', $templateId)
            ->where('schedule_id', '!=', $targetScheduleId)
            ->whereIn('invitation_status', [1, 2])
            ->whereHas('schedule', function ($query) {
                $query->where('status', 1)->where('is_draft', 0);
            })
            ->first();

        if (!$enrollment) {
            return ['success' => false, 'message' => 'You are not enrolled in a training session for this template.'];
        }

        $today = now()->toDateString();
        $currentTime = now()->format('H:i:s');

        // The session being transferred TO. Must still be upcoming (future date, or today
        // with a start time still ahead) so nobody gets transferred into an already-started session.
        $alternate = TrainingSchedule::where('id', $targetScheduleId)
            ->where('template_id', $templateId)
            ->where('status', 1)
            ->where('is_draft', 0)
            ->where(function ($query) use ($today, $currentTime) {
                $query->where('scheduled_on', '>', $today)
                    ->orWhere(function ($query) use ($today, $currentTime) {
                        $query->where('scheduled_on', $today)
                            ->where('scheduled_from', '>', $currentTime);
                    });
            })
            ->withCount(['learners' => function ($query) {
                $query->whereIn('invitation_status', [1, 2]);
            }])
            ->first();

        if (!$alternate) {
            return ['success' => false, 'message' => 'This training is no longer available. It may have been expired or is not currently scheduled.'];
        }

        $available = $alternate->scheduled_capacity - $alternate->learners_count;
        $atCapacity = $available <= 0;

        if ($atCapacity) {
            $waitlistSchedule = $alternate->resolveWaitlistSchedule();
            $alreadyWaiting = TrainingScheduleWaitingList::where('schedule_id', $waitlistSchedule->id)
                ->where('user_id', $user->id)
                ->where('status', TrainingScheduleWaitingList::STATUS_WAITING)
                ->exists();

            if ($alreadyWaiting) {
                return ['success' => false, 'message' => 'You are already on the waiting list for this training session. You will receive an email notification if a seat becomes available.'];
            }
        }

        return [
            'success' => true,
            'user' => $user,
            'enrollment' => $enrollment,
            'alternate' => $alternate,
            'at_capacity' => $atCapacity,
        ];
    }

    private function requiresLogin(User $user): bool
    {
        return (int) $user->learner_type !== 2;
    }

    /**
     * Resolve who this enroll/transfer request is acting on behalf of.
     *
     * Public payroll pages identify the employee by payroll ID. The logged-in
     * "My Class Schedule" page has no payroll ID field, so a learner without
     * a payroll ID on file still needs to be able to self-enroll — fall back
     * to their own authenticated identity in that case.
     */
    private function resolveActingUser(Request $request): ?User
    {
        if ($request->filled('payrollId')) {
            return User::where('payroll_id', $request->payrollId)->first();
        }

        return auth()->user();
    }

    private function notifyInstructorsOfEnrollment(TrainingSchedule $schedule, User $user, TrainingScheduleLearner $learner): void
    {
        $instructorEmails = $schedule->instructors()->pluck('email')->toArray();

        $data = [
            'status' => '2',
            'is_self_enrolled' => 1,
            'learner_name' => $user->name ?? '-',
            'learner_id' => $learner->id ?? '-',
            'route' => 'class_schedule.show:' . $schedule->id,
            'current_user_email' => $user->email,

            'training_name' => $schedule->title ?? '',
            'class_detail' => $schedule->template?->title . ' -> ' . $schedule->template?->training_types?->title ?? '',
            'location_detail' => $schedule->training_type == 1 ? $schedule->meeting_url : $schedule->location?->parentLocation?->title . ' -> ' . $schedule->location?->title ?? '',
            'date' => date('M d, Y', strtotime($schedule->scheduled_on)),
            'start_time' => date('h:i A', strtotime($schedule->scheduled_from)),
            'end_time' => date('h:i A', strtotime($schedule->scheduled_to)),
            'host_name' => $schedule->creator?->name ?? '',
            'meeting_detail' => $schedule->description ?? '',
            'instructor_emails' => $instructorEmails,
            'classes_in_series' => generate_classes_in_series($schedule->id, $schedule->id),
        ];

        SendTrainingAcceptRejectMailJob::dispatch($data);
    }

    private function formatSessionForTransfer(?TrainingSchedule $schedule): array
    {
        if (!$schedule) {
            return ['id' => null, 'title' => '', 'date' => '', 'time' => '', 'label' => 'Unknown session'];
        }

        return [
            'id' => $schedule->id,
            'title' => $schedule->title,
            'date' => date('M d, Y', strtotime($schedule->scheduled_on)),
            'time' => date('h:i A', strtotime($schedule->scheduled_from)) . ' - ' . date('h:i A', strtotime($schedule->scheduled_to)),
            'label' => $schedule->title,
        ];
    }

    /**
     * Map schedules into the calendar event payload used by allSchedule / template calendars.
     * Recurring series also get series_meetings for the enroll popup navigator.
     */
    private function mapTrainingEventsForCalendar($events)
    {
        $seriesByParent = $this->buildSeriesMeetingsByParent($events);

        // Series share one waitlist on the master — prefetch counts so child days show the same queue size.
        $masterWaitlistCounts = TrainingScheduleWaitingList::query()
            ->whereIn('schedule_id', $seriesByParent->keys()->all())
            ->where('status', TrainingScheduleWaitingList::STATUS_WAITING)
            ->selectRaw('schedule_id, COUNT(*) as aggregate')
            ->groupBy('schedule_id')
            ->pluck('aggregate', 'schedule_id');

        return $events->map(function ($event) use ($seriesByParent, $masterWaitlistCounts) {
            $parentId = $event->parent_schedule_id
                ?: ((int) $event->is_recurring === 1 ? $event->id : null);

            $series = $parentId
                ? collect($seriesByParent->get($parentId, []))
                : collect();

            $isSeries = $series->count() > 1;

            // "Day X of Y" only for true recurring series (2+ meetings), never bulk/single.
            $seriesIndex = null;
            $seriesTotal = null;
            if ($isSeries) {
                $ordered = $series->values();
                $pos = $ordered->search(fn ($meeting) => (int) $meeting->id === (int) $event->id);
                if ($pos !== false) {
                    $seriesIndex = $pos + 1;
                    $seriesTotal = $ordered->count();
                }
            }

            $waiting = $isSeries && $parentId
                ? (int) ($masterWaitlistCounts[$parentId] ?? 0)
                : (int) ($event->waiting_list_count ?? 0);

            return [
                'id' => $event->id,
                'date' => $event->scheduled_on ?? '',
                'date_display' => date('M d, Y', strtotime($event->scheduled_on)) ?? '',
                'title' => $event->title ?? '',
                'training_type' => $event->template->training_types->title ?? '',
                'template_id' => $event->template->id ?? '',
                'template_title' => $event->template->title ?? '',
                'type' => $event->statusColour() ?? '',
                'time' => date('h:i a', strtotime($event->scheduled_from)) . ' - ' . date('h:i a', strtotime($event->scheduled_to)) ?? '',
                'room' => $event->training_type == 1
                    ? 'This is an Online Meeting'
                    : ($event->location?->parentLocation?->title . ' -> ' . $event->location?->title ?? ''),
                'room_id' => $event->location->id ?? '',
                'parent_room_id' => $event->location ? $event->location->primary_location_id : '',
                'style' => 'background-color: color-mix(in srgb, ' . $event->template->training_types->color . ' 30%, #ffffff);'
                    . ' box-shadow: 0 2px 8px color-mix(in srgb, ' . $event->template->training_types->color . ' 20%, transparent);',
                'required_to_attend' => $event->required_to_attend == 1 ? 'training_required' : '',
                'description' => $event->description ?? '',
                'total_learners_accepted' => $event->learners_count ?? '',
                'total_capactiy' => $event->scheduled_capacity ?? '',
                'available' => max(0, $event->scheduled_capacity - $event->learners_count) ?? '',
                'waiting' => $waiting,
                'is_recurring' => (int) $event->is_recurring,
                'is_online' => (int) ($event->training_type == 1),
                'parent_schedule_id' => $event->parent_schedule_id,
                'is_series' => $isSeries,
                'series_index' => $seriesIndex,
                'series_total' => $seriesTotal,
                'is_private' => (int) $event->is_private,
                'visible_to_viewer' => $event->isVisibleTo(),
                'series_meetings' => $isSeries
                    ? $series->values()->map(function ($meeting, $index) {
                        return [
                            'id' => $meeting->id,
                            'day' => $index + 1,
                            'date_display' => date('M d, Y', strtotime($meeting->scheduled_on)),
                            'status' => (int) $meeting->status,
                            'status_label' => $this->scheduleStatusLabel((int) $meeting->status),
                            'status_class' => $this->scheduleStatusClass((int) $meeting->status),
                            'is_last_occurrence' => (int) $meeting->is_last_occurrence,
                        ];
                    })->values()
                    : [],
                'training_learners' => TrainingScheduleLearner::with('learners')
                    ->where('schedule_id', $event->id)
                    ->get()
                    ->map(function ($learner) {
                        return [
                            'id' => $learner->id,
                            'learners' => $learner->learners ? [
                                'name' => $learner->learners->name,
                                'profile_image' => getProfileImage(
                                    $learner->learners->profile_path,
                                    $learner->learners->name
                                ),
                            ] : null,
                        ];
                    })
                    ->values(),
            ];
        });
    }

    /**
     * Prefetch all meetings for recurring parents in one query, keyed by parent id.
     */
    private function buildSeriesMeetingsByParent($events)
    {
        $parentIds = $events
            ->filter(fn ($event) => (int) $event->is_recurring === 1 || ! empty($event->parent_schedule_id))
            ->map(fn ($event) => $event->parent_schedule_id ?: $event->id)
            ->unique()
            ->values();

        if ($parentIds->isEmpty()) {
            return collect();
        }

        $seriesRows = TrainingSchedule::query()
            ->where(function ($q) use ($parentIds) {
                $q->whereIn('parent_schedule_id', $parentIds->all())
                    ->orWhereIn('id', $parentIds->all());
            })
            ->orderBy('scheduled_on')
            ->orderBy('id')
            ->get(['id', 'scheduled_on', 'status', 'is_last_occurrence', 'parent_schedule_id', 'is_recurring']);

        return $seriesRows->groupBy(fn ($row) => $row->parent_schedule_id ?: $row->id);
    }

    private function scheduleStatusLabel(int $status): string
    {
        return match ($status) {
            1 => 'Scheduled',
            2 => 'Ongoing',
            3 => 'Overdue',
            4 => 'Cancelled',
            5 => 'Completed',
            default => 'Unknown',
        };
    }

    private function scheduleStatusClass(int $status): string
    {
        return match ($status) {
            1 => 'orangebg',
            2 => 'blackbg',
            3 => 'orangebg',
            4 => 'redbg',
            5 => 'greenbg',
            default => 'darkgraybg',
        };
    }
}
