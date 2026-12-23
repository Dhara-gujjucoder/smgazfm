<?php

namespace App\Http\Controllers;

use App\Exports\authLearnerTrainingExport;
use App\Exports\MyTrainingExport;
use App\Exports\RecurringSeriesTrainingExport;
use App\Exports\SingleTrainingExport;
use App\Jobs\GeneralCronJob;
use App\Jobs\SendTrainingAcceptRejectMailJob;
use App\Jobs\SendTrainingInvitationEmail;
use App\Jobs\SendWaitlistPromotedEmailJob;
use App\Jobs\GenerateAsarcoScheduleCertificateJob;
use App\Jobs\TrainingStatusUpdateJob;
use App\Models\Category;
use App\Models\CategoryConnection;
use App\Models\Company;
use App\Models\Group;
use App\Models\GroupManager;
use App\Models\GroupUser;
use App\Models\MSHACheckboxField;
use App\Models\MSHAForms;
use App\Models\MshaFormSelectedTrainingType;
use App\Models\MshaFormSetting;
use App\Models\MshaTrainingType;
use App\Models\AsarcoScheduleCertificate;
use App\Models\ScheduleCertificateSettings;
use App\Models\ScheduleInstructor;
use App\Models\ScheduleTemplate;
use App\Models\TaskManagement;
use App\Models\TaskTrainingCertificate;
use App\Models\TrainingLocation;
use App\Models\TrainingSchedule;
use App\Models\TrainingScheduleFile;
use App\Models\TrainingScheduleGroup;
use App\Models\TrainingScheduleLearner;
use App\Models\TrainingScheduleWaitingList;
use App\Models\TrainingType;
use App\Models\User;
use App\Services\SendGridService;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class TrainingSchedulerController extends Controller
{
    private function isOnlyLearner(): bool
    {
        $user = auth()->user();

        return $user
            && $user->roles()->count() === 1
            && $user->hasRole('learner');
    }

    private function isLearnerScheduleUser(): bool
    {
        $user = auth()->user();

        return $user
            && $user->hasRole('learner')
            && ! $user->hasAnyRole(['super_admin', 'admin', 'scheduling_admin', 'scheduling_manager', 'scheduling_clerk']);
    }

    private function isExternalContractorLearner(): bool
    {
        $user = auth()->user();

        return $user
            && $user->hasRole('learner')
            && (int) $user->learner_type === 0;
    }

    public function load_Learners_pdf() /*------- just PDF HTML view demo -------*/
    {
        // return view('schedule_pdf.learner_pdf');

        $id = 1;
        $pdf = Pdf::loadView('schedule_pdf.learner_pdf');
        return $pdf->stream('schedule_learners_' . $id . '.pdf');
    }

    public function class_attendee_list_pdf(string $id)
    {
        $data['training_schedule'] = TrainingSchedule::findOrFail($id);

        if (!$data['training_schedule']->isVisibleTo()) {
            return redirect_unauthorized_schedule();
        }

        $data['training_schedule_learners'] = TrainingScheduleLearner::where('schedule_id', $id)->whereNot('invitation_status', 3)->whereNot('attendance_status', 3)->get();


        // return view('schedule_pdf.class_attendee_list', $data);

        $html = view('schedule_pdf.class_attendee_list', $data)->render();
        $pdf = Pdf::setOptions(['isRemoteEnabled' => true])
            ->loadHtml($html);

        // $pdf = Pdf::loadView('schedule_pdf.class_attendee_list', $data);
        return $pdf->stream('class_attendee_list-' . $data['training_schedule']->id . '.pdf');
    }


    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (session()->has('impersonating_learner')) {
            return redirect()->back();
        }

        $data = [
            'page_title' => 'Manage Class Schedule',
            'learner' => User::find(auth()->id()),
            'instructors' => User::role(['scheduling_admin', 'scheduling_manager', 'scheduling_clerk', 'admin'])->where('id', '!=', 1)->active()->get(),
            'upcoming_trainings' => TrainingSchedule::with(['template.training_types', 'location.parentLocation'])
                ->visibleTo()
                ->where('is_draft', 0)
                ->whereNotIn('status', [4, 5])
                ->where('scheduled_on', '>', now()->toDateString())
                /* ->orderBy('scheduled_on', 'asc')->take(3)->get(),
                 ->orderBy('scheduled_on', 'desc')*/
                ->orderByRaw('CASE
                        WHEN scheduled_on > CURDATE() THEN 0
                        WHEN scheduled_on = CURDATE() AND scheduled_to >= CURTIME() THEN 0
                        ELSE 1
                    END ASC
                ')
                ->orderBy('scheduled_on')
                ->orderBy('scheduled_to')
                ->paginate(3),
            /* ->get(), */

            'all_trainings' => TrainingSchedule::with(['template.training_types', 'location.parentLocation'])
                ->visibleTo()
                ->when($request->box_type === 'completed', function ($q) {
                    $q->where('status', 5)->where('is_draft', 0);
                })
                ->when($request->box_type === 'cancelled', function ($q) {
                    $q->where('status', 4);
                })
                ->when($request->box_type === 'upcoming', function ($q) {
                    $q->where('is_draft', 0)
                        ->whereNotIn('status', [4, 5])
                        ->where('scheduled_on', '>', now()->toDateString());
                })
                ->when(!in_array($request->box_type, ['completed', 'cancelled', 'upcoming'], true) && $request->filter_status, function ($q) use ($request) {
                    $statuses = $request->filter_status;
                    if (in_array('6', $statuses)) {
                        $q->where(function ($sub) use ($statuses) {
                            $sub->whereIn('status', $statuses)->orWhere('is_draft', 1);
                        });
                    } else {
                        $q->whereIn('status', $statuses)->where('is_draft', 0);
                    }
                })
                ->when($request->filter_location && $request->filter_location != 'all', function ($q) use ($request) {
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
                ->when($request->instructors && $request->instructors != 'all', function ($q) use ($request) {
                    $q->whereHas('instructors', function ($q) use ($request) {
                        $q->where('instructor_id', $request->instructors);
                    });
                })
                ->when($request->filter_recurring === 'recurring', function ($q) {
                    $q->where(function ($sub) {
                        $sub->where('is_recurring', 1)
                            ->orWhereNotNull('parent_schedule_id');
                    });
                })
                ->when($request->filter_recurring === 'single', function ($q) {
                    $q->where('is_recurring', 0)
                        ->whereNull('parent_schedule_id');
                })
                ->orderByRaw('CASE
                        WHEN scheduled_on > CURDATE() THEN 0
                        WHEN scheduled_on = CURDATE() AND scheduled_to >= CURTIME() THEN 0
                        ELSE 1
                    END ASC
                ')
                ->orderBy('scheduled_on', 'desc')
                ->orderBy('scheduled_to')
                ->paginate(config('custom.pagination_limit')),

            // 'rooms' => TrainingLocation::all(),
            'rooms' => TrainingLocation::whereNull('primary_location_id') // parents
                ->with(['subLocations' => function ($q) {
                    $q->where('is_primary', 0)->active();
                }])
                ->get(),
            'schedule_templates' => ScheduleTemplate::all(),
            'upcoming_trainings_count' => TrainingSchedule::visibleTo()
                ->where('is_draft', 0)
                ->whereNotIn('status', [4, 5])
                ->where('scheduled_on', '>', now()->toDateString())
                ->count(),
            'categories' => Category::query()->when(auth()->user()->hasRole('manager'), function ($q) {
                $groupIds = auth()->user()->group_managers->pluck('id');
                $categoryIds = Group::whereIn('id', $groupIds)
                    ->with('categories:id')
                    ->get()
                    ->pluck('categories')
                    ->flatten()
                    ->pluck('id')
                    ->unique()
                    ->toArray();

                $q->whereIn('id', $categoryIds);
            })->active()->get(),
        ];

        // LOAD MORE TRAINING (AJAX)
        if ($request->ajax() && $request->has('load_more_training')) {
            return response()->json([
                'html' => view('training.partials.training_list', [
                    'upcoming_trainings' => $data['upcoming_trainings'],
                ])->render(),
                'hasMore' => $data['upcoming_trainings']->hasMorePages(),
            ]);
        }

        $counts = TrainingSchedule::visibleTo()->selectRaw('COUNT(*) as total,
                SUM(CASE WHEN status = 5 THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = 4 THEN 1 ELSE 0 END) as cancelled
            ')->first();

        $data['all_trainings_count'] = $counts->total;
        $data['completed_trainings_count'] = $counts->completed ?? 0;
        $data['cancelled_trainings_count'] = $counts->cancelled ?? 0;

        $events = TrainingSchedule::with(['template.training_types', 'location.parentLocation', 'instructors:id'])
            ->visibleTo()
            ->where('is_draft', 0)
            ->withCount('attendees')
            ->withCount(['learners' => function ($query) {
                $query->where('attendance_status', '!=', 3)->where('invitation_status', '!=', 3);
            }])
            ->withCount(['waitingList as waiting_list_count' => function ($query) {
                $query->where('status', TrainingScheduleWaitingList::STATUS_WAITING);
            }])
            ->whereBetween('scheduled_on', [
                now()->subDays(180)->toDateString(),
                now()->addDays(180)->toDateString(),
            ])
            ->get();

        $seriesPositions = $this->buildSeriesPositions($events);

        // Meetings of each recurring series (keyed by parent id) for the
        // "Classes in Series" navigator shown in the calendar event popup.
        $seriesIds = $events->map(function ($event) {
            return $event->parent_schedule_id ?: ($event->is_recurring ? $event->id : null);
        })->filter()->unique()->values();

        $seriesByParent = collect();
        if ($seriesIds->isNotEmpty()) {
            $seriesByParent = TrainingSchedule::query()
                ->where(function ($q) use ($seriesIds) {
                    $q->whereIn('parent_schedule_id', $seriesIds->all())
                        ->orWhereIn('id', $seriesIds->all());
                })
                ->orderBy('scheduled_on')
                ->orderBy('id')
                ->get(['id', 'scheduled_on', 'is_last_occurrence', 'parent_schedule_id', 'is_recurring'])
                ->groupBy(function ($row) {
                    return $row->parent_schedule_id ?: $row->id;
                });
        }

        $data['trainingEvents'] = $events->map(function ($event) use ($seriesPositions, $seriesByParent) {

            $parentId = $event->parent_schedule_id
                ?: ((int) $event->is_recurring === 1 ? $event->id : null);
            $series = $parentId ? collect($seriesByParent->get($parentId, [])) : collect();
            $isSeries = $series->count() > 1;

            return [
                'id' => $event->id,
                'date' => $event->scheduled_on ?? '',
                'date_display' => date('M d, Y', strtotime($event->scheduled_on)) ?? '',
                'title' => $event->title ?? '',
                'training_type' => $event->template->training_types->title ?? '',
                'template_id' => $event->template->id ?? '',
                'template_title' => $event->template->title ?? '',
                'type' => ((int) $event->is_draft === 1 ? 'black-bg' : ($event->statusColour() ?? '')),
                'time' => date('h:i a', strtotime($event->scheduled_from)) . ' - ' . date('h:i a', strtotime($event->scheduled_to)) ?? '',
                'room' => $event->training_type == 1 ? 'This is an Online Meeting' : $event->location?->parentLocation?->title . ' -> ' . $event->location?->title ?? '',
                'room_id' => $event->location->id ?? '',
                'parent_room_id' => $event->location ? $event->location->primary_location_id : '',
                'attendees' => $event->attendees_count,
                'style' => 'background-color: color-mix(in srgb, ' . $event->template->training_types->color . ' 30%, #ffffff);' . ' box-shadow: 0 2px 8px color-mix(in srgb, ' . $event->template->training_types->color . ' 20%, transparent);',
                'required_to_attend' => $event->required_to_attend == 1 ? 'training_required' : '',
                'description' => $event->description ?? '',
                'total_learners_accepted' => $event->learners_count ?? '',
                'total_capactiy' => $event->scheduled_capacity ?? '',
                'available' => max(0, $event->scheduled_capacity - $event->learners_count) ?? '',
                'waiting' => $event->waiting_list_count ?? 0,

                'status' => $event->status,
                'is_draft' => (int) $event->is_draft,
                'is_recurring' => (int) $event->is_recurring,
                'is_online' => (int) ($event->training_type == 1),
                'parent_schedule_id' => $event->parent_schedule_id,
                'instructor_ids' => $event->instructors->pluck('id')->map(fn($id) => (int) $id)->values()->all(),
                'series_index' => $seriesPositions[$event->id]['index'] ?? null,
                'series_total' => $seriesPositions[$event->id]['total'] ?? null,
                'is_series' => $isSeries,
                'is_private' => (int) $event->is_private,
                'visible_to_viewer' => $event->isVisibleTo(),
                'series_meetings' => $isSeries
                    ? $series->values()->map(function ($meeting, $index) {
                        return [
                            'id' => $meeting->id,
                            'day' => $index + 1,
                            'date_display' => date('M d, Y', strtotime($meeting->scheduled_on)),
                            'is_last_occurrence' => (int) $meeting->is_last_occurrence,
                        ];
                    })->values()
                    : [],

            ];
        });
        // dd($data['upcoming_trainings']);
        if ($request->ajax()) {
            return response()->json(['html' => view('training.training_schedule_list', ['all_trainings' => $data['all_trainings']])->render()]);
        }
        $data['groups'] = Group::when(auth()->user()->hasRole('manager'), function ($q) {
            $q->whereIn('groups.id', Auth::user()->group_managers->pluck('id'));
        })->get();

        return view('training.index', $data);
    }

    /**
     * Training Schedules list page (from Training dashboard box).
     */
    public function trainingSchedules(Request $request)
    {
        if (session()->has('impersonating_learner')) {
            return redirect()->back();
        }

        $type = $request->query('type', 'training');
        if (!in_array($type, ['training', 'completed', 'upcoming', 'cancelled'], true)) {
            $type = 'training';
        }

        $headings = [
            'training' => 'Training Schedules',
            'completed' => 'Completed Schedules',
            'upcoming' => 'Upcoming Schedules',
            'cancelled' => 'Cancelled Schedules',
        ];

        $isLearnerScheduleUser = $this->isLearnerScheduleUser();

        $data = [
            'page_title' => $isLearnerScheduleUser ? 'My Class Schedule' : 'Manage Class Schedule',
            'learner' => User::find(auth()->id()),
            'schedule_type' => $type,
            'page_heading' => $headings[$type],
            'hide_status_filters' => $isLearnerScheduleUser ? true : $type !== 'training',
            'is_learner_view' => $isLearnerScheduleUser,
            'ajax_route' => $isLearnerScheduleUser ? route('my.class.schedule') : route('class_schedule.index'),
            'instructors' => User::role(['scheduling_admin', 'scheduling_manager', 'scheduling_clerk', 'admin'])->where('id', '!=', 1)->active()->get(),
            'rooms' => TrainingLocation::whereNull('primary_location_id')
                ->with(['subLocations' => function ($q) {
                    $q->where('is_primary', 0)->active();
                }])
                ->get(),
            'schedule_templates' => ScheduleTemplate::all(),
        ];

        if ($isLearnerScheduleUser) {
            $user = auth()->user();
            $myTrainingCount = $user->training_schedules()->visibleTo()->count();
            $otherTrainingCount = TrainingSchedule::visibleTo()
                ->where('is_draft', 0)
                ->whereDoesntHave('learners', function ($q) {
                    $q->where('user_id', auth()->id());
                })
                ->count();

            $data['all_trainings_count'] = $myTrainingCount + $otherTrainingCount;
            $data['completed_trainings_count'] = $user->training_schedules()->visibleTo()->where('status', 5)->count();
            $data['cancelled_trainings_count'] = $user->training_schedules()->visibleTo()->where('status', 4)->count();
            $data['upcoming_trainings_count'] = $user->training_schedules()
                ->visibleTo()
                ->whereNotIn('status', [4, 5])
                ->where('scheduled_on', '>', now()->toDateString())
                ->count();
        } else {
            $data['upcoming_trainings_count'] = TrainingSchedule::visibleTo()
                ->where('is_draft', 0)
                ->whereNotIn('status', [4, 5])
                ->where('scheduled_on', '>', now()->toDateString())
                ->count();

            $counts = TrainingSchedule::visibleTo()->selectRaw('COUNT(*) as total,
                    SUM(CASE WHEN status = 5 THEN 1 ELSE 0 END) as completed,
                    SUM(CASE WHEN status = 4 THEN 1 ELSE 0 END) as cancelled
                ')->first();

            $data['all_trainings_count'] = $counts->total;
            $data['completed_trainings_count'] = $counts->completed ?? 0;
            $data['cancelled_trainings_count'] = $counts->cancelled ?? 0;
        }
        $data['groups'] = Group::when(auth()->user()->hasRole('manager'), function ($q) {
            $q->whereIn('groups.id', Auth::user()->group_managers->pluck('id'));
        })->get();
        $data['categories'] = Category::query()->when(auth()->user()->hasRole('manager'), function ($q) {
            $groupIds = auth()->user()->group_managers->pluck('id');
            $categoryIds = Group::whereIn('id', $groupIds)
                ->with('categories:id')
                ->get()
                ->pluck('categories')
                ->flatten()
                ->pluck('id')
                ->unique()
                ->toArray();
            $q->whereIn('id', $categoryIds);
        })->active()->get();

        return view('training.training_schedules', $data);
    }


    /**
     * Build a map of schedule id => ['index' => n, 'total' => t] describing each
     * schedule's position within its recurring series (master + occurrences),
     * ordered by date. Used to render "Day 1 of 2" / "Class 1 of 2" labels.
     */
    private function buildSeriesPositions($events)
    {
        // The master (series) id for each event: its parent when it's an occurrence,
        // its own id when it's a recurring master.
        $seriesIds = $events->map(function ($event) {
            return $event->parent_schedule_id ?: ($event->is_recurring ? $event->id : null);
        })->filter()->unique()->values();

        if ($seriesIds->isEmpty()) {
            return [];
        }

        // Fetch every schedule in these series (masters + all their occurrences),
        // even those outside the calendar window, so the totals are accurate.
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
            // Day/Class numbering only applies to series using the "last schedule" certificate mode.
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

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $isOnlyLearner =
            auth()->user()->roles()->count() === 1 &&
            auth()->user()->hasRole('learner');
        if ($isOnlyLearner) {
            return redirect()->route('learner.dashboard');
        }
        // dd(TrainingLocation::whereNull('primary_location_id')->with(['subLocations'])->first());
        $calendarEvents = TrainingSchedule::with(['template.training_types', 'location:id,title,capacity,primary_location_id', 'location.parentLocation'])
            ->visibleTo()
            ->where('is_draft', 0)
            ->withCount('attendees')
            ->withCount(['learners' => function ($query) {
                $query->where('attendance_status', '!=', 3)->where('invitation_status', '!=', 3);
            }])
            ->withCount(['waitingList as waiting_list_count' => function ($query) {
                $query->where('status', TrainingScheduleWaitingList::STATUS_WAITING);
            }])
            ->whereBetween('scheduled_on', [
                now()->subDays(180)->toDateString(),
                now()->addDays(180)->toDateString(),
            ])
            ->get();

        $seriesPositions = $this->buildSeriesPositions($calendarEvents);

        $data = [
            'page_title' => 'Class Schedule',
            'learner' => User::find(auth()->id()),
            'schedule_templates' => ScheduleTemplate::active()->with('scheduleCertificate')->get(),
            'scheduleCertificates' => ScheduleCertificateSettings::where('type', 1)->orderBy('certificate_name')->get(),
            'instructors' => User::role(['scheduling_admin', 'scheduling_manager', 'scheduling_clerk', 'admin'])->where('id', '!=', 1)->active()->get(),
            /* 'locations' => TrainingLocation::active()->get(), */
            'sites' => TrainingLocation::where('status', 1)->where('is_primary', 1)->orderBy('title')->get(),
            'rooms' => TrainingLocation::where('status', 1)->where('is_primary', 0)->orderBy('title')->get(),
            'categories' => Category::query()->when(auth()->user()->hasRole('manager'), function ($q) {
                $groupIds = auth()->user()->group_managers->pluck('id');
                $q->whereHas('groups', function ($q) use ($groupIds) {
                    $q->whereIn('groups.id', $groupIds);
                });
            })->active()->get(),
            'training_types' => TrainingType::where('status', 1)->get(),
            'locations' => TrainingLocation::active()
                ->whereNull('primary_location_id') // parents
                ->with(['subLocations' => function ($q) {
                    $q->where('is_primary', 0)->active();
                }])
                ->get(),

            'groups' => Group::when(auth()->user()->hasRole('manager'), function ($q) {
                $q->whereIn('groups.id', Auth::user()->group_managers->pluck('id'));
            })->get(),

            'trainingEvents' => $calendarEvents->map(function ($event) use ($seriesPositions) {
                    return [
                        'id' => $event->id,
                        'date' => $event->scheduled_on,
                        'date_display' => date('M d, Y', strtotime($event->scheduled_on)) ?? '',
                        'title' => $event->title,
                        'template_title' => $event->template->title,
                        'training_type' => $event->template->training_types->title,
                        'type' => $event->statusColour(),
                        'time' => date('h:i a', strtotime($event->scheduled_from)) . ' - ' . date('h:i a', strtotime($event->scheduled_to)),
                        // 'room' => $event->location->title ?? $event->meeting_url,
                        'room' => $event->training_type == 1 ? 'This is an Online Meeting' :     $event->location?->parentLocation?->title . ' -> ' . $event->location?->title ?? '',
                        'attendees' => $event->attendees_count,
                        'style' => 'background-color: color-mix(in srgb, ' . $event->template->training_types->color . ' 30%, #ffffff);' . ' box-shadow: 0 2px 8px color-mix(in srgb, ' . $event->template->training_types->color . ' 20%, transparent);',
                        'required_to_attend' => $event->required_to_attend == 1 ? 'training_required' : '',
                        'description' => $event->description ?? '',
                        'total_learners_accepted' => $event->learners_count ?? '',
                        'total_capactiy' => $event->scheduled_capacity ?? '',
                        'available' => max(0, $event->scheduled_capacity - $event->learners_count) ?? '',
                        'waiting' => $event->waiting_list_count ?? 0,
                        'is_recurring' => (int) $event->is_recurring,
                        'is_online' => (int) ($event->training_type == 1),
                        'parent_schedule_id' => $event->parent_schedule_id,
                        'series_index' => $seriesPositions[$event->id]['index'] ?? null,
                        'series_total' => $seriesPositions[$event->id]['total'] ?? null,
                        'is_private' => (int) $event->is_private,
                        'visible_to_viewer' => $event->isVisibleTo(),
                    ];
                }),

        ];
        // dd($data['locations']);
        if ($request->date) {
            $data['preset_date'] = $request->date;
        }

        return view('training.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        /* $request->validate([
             'template_id' => 'required|integer|exists:training_templates,id',
             'room_id' => 'required|integer|exists:training_rooms,id',
             'scheduled_from' => 'required|date',
             'scheduled_to' => 'required|date|after:scheduled_from',
             'description' => 'nullable|string|max:1000',
             'learners' => 'nullable|array',
             'learners.*' => 'integer|exists:users,id',
             'groups' => 'nullable|array',
             'groups.*' => 'integer|exists:groups,id',
        ]); */

        $isRecurring = (int) $request->input('is_recurring', 0) === 1;

        $rules = [
            'scheduled_on' => ['required', 'date'],
            'scheduled_from' => ['required'],
            'scheduled_to' => ['required', 'after:scheduled_from'],
        ];

        if ($isRecurring) {
            /* Yearly recurrence gets a longer range, otherwise it would only produce a couple of occurrences */
            $maxRangeYears = $request->recurrence_pattern === 'yearly' ? 5 : 2;
            try {
                $maxEndDate = Carbon::parse($request->scheduled_on)->addYears($maxRangeYears)->toDateString();
            } catch (Exception $e) {
                $maxEndDate = now()->addYears($maxRangeYears)->toDateString();
            }

            $rules = array_merge($rules, [
                'recurrence_pattern' => ['required', 'in:daily,weekly,monthly,yearly'],
                'recurrence_interval' => ['nullable', 'required_if:recurrence_pattern,daily', 'integer', 'min:1', 'max:99'],
                'monthly_ordinal' => ['nullable', 'required_if:recurrence_pattern,monthly', 'in:first,second,third,fourth,last'],
                'monthly_weekday' => ['nullable', 'required_if:recurrence_pattern,monthly', 'integer', 'between:0,6'],
                'yearly_month_day' => ['nullable', 'required_if:recurrence_pattern,yearly', 'date'],
                'recurrence_end_date' => [
                    'required',
                    'date',
                    'after:scheduled_on',
                    'before_or_equal:' . $maxEndDate,
                ],
                'recurrence_days' => ['nullable', 'required_if:recurrence_pattern,weekly', 'integer', 'between:0,6'],
                'recurrence_certificate_mode' => ['nullable', 'in:per_schedule,last_schedule'],
            ]);
        }

        $rules = array_merge($rules, $this->asarcoSignatoryRules($request));
        $request->validate($rules, array_merge([
            'scheduled_to.after' => 'End time must be after start time.',
            'recurrence_end_date.after' => 'Recurrence end date must be after the schedule start date.',
            'recurrence_end_date.before_or_equal' => 'Recurrence range cannot exceed ' . ($maxRangeYears ?? 2) . ' years from the start date.',
            'recurrence_days.required_if' => 'Please select a day of the week for weekly recurrence.',
            'recurrence_interval.required_if' => 'Please enter the recurrence interval.',
            'monthly_ordinal.required_if' => 'Please select which week of the month for monthly recurrence.',
            'monthly_weekday.required_if' => 'Please select a day of the week for monthly recurrence.',
            'yearly_month_day.required_if' => 'Please select the month and date for yearly recurrence.',
        ], $this->asarcoSignatoryMessages()));

        $recurrenceDates = [];
        $recurrenceInterval = 1;
        $recurrenceWeekDays = [];
        $monthlyOrdinal = null;
        $yearlyMonthDay = null;
        if ($isRecurring) {
            [$recurrenceDates, $recurrenceInterval, $recurrenceWeekDays, $monthlyOrdinal, $yearlyMonthDay] = $this->resolveRecurrenceInputs($request);

            if (count($recurrenceDates) > 100) {
                throw ValidationException::withMessages([
                    'recurrence_end_date' => 'This recurrence generates more than 100 schedules. Please shorten the range or increase the interval.',
                ]);
            }
        }

        DB::beginTransaction();

        try {

            /* "Day N" title labeling only applies to the "last schedule" certificate mode */
            $useDayLabeling = $isRecurring
                && ! empty($recurrenceDates)
                && ($request->recurrence_certificate_mode ?: 'per_schedule') === 'last_schedule';

            /* The master is the first meeting of a recurring series, so label it "Day 1" */
            $masterTitle = ($useDayLabeling && $request->title)
                ? $request->title . ' - Day 1'
                : $request->title;

            /* Mirror the "Day 1" label in the master slug so it matches the title */
            $slug = $useDayLabeling ? $request->class_slug . '-day-1' : $request->class_slug;
            $originalSlug = $slug;
            $count = 1;

            while (TrainingSchedule::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $count;
                $count++;
            }

            /* Create main schedule */
            $schedule = TrainingSchedule::create([
                'title' => $masterTitle,
                'slug' => $slug,
                'template_id' => $request->template_id,
                'room_id' => $request->room_id,
                'description' => $request->description,
                'scheduled_on' => $request->scheduled_on,
                'scheduled_from' => $request->scheduled_from,
                'scheduled_to' => $request->scheduled_to,
                'scheduled_capacity' => $request->scheduled_capacity ?? 0,
                'status' => 1, // Scheduled
                'training_type' => $request->training_type,
                'meeting_url' => $request->meeting_url,
                'is_private' => $request->boolean('is_private') ? 1 : 0,
                'is_draft' => $request->is_draft, // Not draft
                'is_recurring' => $isRecurring ? 1 : 0,
                'recurrence_pattern' => $isRecurring ? $request->recurrence_pattern : null,
                'recurrence_interval' => $isRecurring ? $recurrenceInterval : null,
                'recurrence_days' => $isRecurring && in_array($request->recurrence_pattern, ['weekly', 'monthly'])
                    ? implode(',', $recurrenceWeekDays)
                    : null,
                'recurrence_monthly_option' => $isRecurring ? $monthlyOrdinal : null,
                'recurrence_yearly_month_day' => $isRecurring ? $yearlyMonthDay : null,
                'recurrence_end_date' => $isRecurring ? $request->recurrence_end_date : null,
                'recurrence_certificate_mode' => $isRecurring ? ($request->recurrence_certificate_mode ?: 'per_schedule') : null,
                // Recurring Meetings always carry learners; Bulk Schedule respects the checkbox.
                'carry_learners' => $isRecurring && (
                    ($request->recurrence_certificate_mode === 'last_schedule') || $request->boolean('carry_learners')
                ) ? 1 : 0,
                /* A recurring master with no generated occurrences is itself the last meeting */
                'is_last_occurrence' => $isRecurring && empty($recurrenceDates) ? 1 : 0,
                'created_by' => auth()->id(),
                'left_side_name_title' => $request->input('left_side_name_title'),
                'right_side_name_title' => $request->input('right_side_name_title'),
            ]);

            $this->persistAsarcoCertificateSignatories($schedule, $request);

            // if ($schedule) {
            if ($request->hasFile('file_name')) {
                foreach ($request->file('file_name') as $file) {
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $filePath = $file->storeAs(
                        'training_schedule_files',
                        $fileName,
                        'public'
                    );
                    TrainingScheduleFile::create([
                        'training_schedule_id' => $schedule->id,
                        'file_name' => $fileName,
                        'file_path' => $filePath,
                        'file_size' => $file->getSize(),
                    ]);
                }
            }
            // }

            $learnersRaw = array_filter(explode(',', $request->input('learners') ?? ''));

            $learners = [];
            foreach ($learnersRaw as $item) {
                [$itemId, $isRequired] = array_pad(explode(':', $item), 2, 0);
                $parsedId = (int) $itemId;
                if ($parsedId <= 0) continue;

                $learners[] = [
                    'id' => $parsedId,
                    'is_required' => (int) $isRequired,
                ];
            }

            $groupsRaw = array_filter(explode(',', $request->input('groups') ?? ''));

            $groups = [];
            foreach ($groupsRaw as $item) {
                [$itemId, $isRequired] = array_pad(explode(':', $item), 2, 0);
                $parsedId = (int) $itemId;
                if ($parsedId <= 0) continue;

                $groups[] = [
                    'id' => $parsedId,
                    'is_required' => (int) $isRequired,
                ];
            }
            /*  Add groups if selected */
            if (! empty($groups) && is_array($groups)) {
                foreach ($groups as $groupData) {
                    TrainingScheduleGroup::create([
                        'schedule_id' => $schedule->id,
                        'template_id' => $request->template_id,
                        'group_id' => $groupData['id'],
                        'is_mandatory_attend' => $groupData['is_required'],
                    ]);

                    /* If you have a pivot table group_users
                     Add all group members as learners (via group) */
                    $groupUsers = GroupUser::where('group_id', $groupData['id'])->active()->pluck('user_id');

                    foreach ($groupUsers as $userId) {
                        $learner = TrainingScheduleLearner::firstOrCreate(
                            [
                                'schedule_id' => $schedule->id,
                                'user_id' => $userId,
                            ],
                            [
                                'template_id' => $request->template_id,
                                'invited_by' => auth()->id(),     // only applied on create
                                'is_self_enrolled' => 0,
                                'invitation_status' => $groupData['is_required'] ? 2 : 1,
                                'attendance_status' => 1,
                                'is_via_group' => 1,
                            ]
                        );

                        // Always update these fields (safe for both existing/new)
                        $learner->group_id = $groupData['id'];
                        $learner->is_mandatory_attend = $groupData['is_required']; //  propagate
                        if ($groupData['is_required'] && $learner->invitation_status === 1) {
                            $learner->invitation_status = 2; // accepted
                        }
                        // Save final result
                        $learner->save();
                    }
                }
            }

            /*  Add direct learners (not via group) */
            if (! empty($learners) && is_array($learners)) {
                foreach ($learners as $learnerData) {

                    $learner = TrainingScheduleLearner::firstOrCreate(
                        [
                            'schedule_id' => $schedule->id,
                            'user_id' => $learnerData['id'],
                        ],
                        [
                            'template_id' => $request->template_id,
                            'invited_by' => auth()->id(),     // only applied on create
                            'is_self_enrolled' => 0,
                            'invitation_status' => $learnerData['is_required'] ? 2 : 1,
                            'attendance_status' => 1,
                            'is_via_group' => 0,
                        ]
                    );

                    $learner->is_mandatory_attend = $learnerData['is_required'] ?? 0;
                    if ($learnerData['is_required'] && $learner->invitation_status === 1) {
                        $learner->invitation_status = 2; // accepted
                    }
                    $learner->save();
                }
            }

            /* Waiting list logic — commented out, preserved for future use
            if (! empty($learners) && is_array($learners)) {
                $capacity      = (int) ($request->scheduled_capacity ?? 0);
                $enrolledCount = TrainingScheduleLearner::where('schedule_id', $schedule->id)->count();
                $waitingPosition = 1;

                foreach ($learners as $learnerData) {
                    $userId     = $learnerData['id'];
                    $isRequired = $learnerData['is_required'] ?? 0;

                    $alreadyEnrolled = TrainingScheduleLearner::where('schedule_id', $schedule->id)
                        ->where('user_id', $userId)
                        ->exists();

                    if ($alreadyEnrolled) {
                        continue;
                    }

                    if ($capacity > 0 && $enrolledCount >= $capacity) {
                        TrainingScheduleWaitingList::create([
                            'schedule_id' => $schedule->id,
                            'user_id'     => $userId,
                            'position'    => $waitingPosition++,
                            'status'      => TrainingScheduleWaitingList::STATUS_WAITING,
                            'remarks'     => null,
                            'promoted_at' => null,
                            'created_by'  => auth()->id(),
                        ]);
                        continue;
                    }

                    $learner = TrainingScheduleLearner::firstOrCreate(
                        ['schedule_id' => $schedule->id, 'user_id' => $userId],
                        [
                            'template_id'       => $request->template_id,
                            'invited_by'        => auth()->id(),
                            'is_self_enrolled'  => 0,
                            'invitation_status' => $isRequired ? 2 : 1,
                            'attendance_status' => 1,
                            'is_via_group'      => 0,
                        ]
                    );

                    $learner->is_mandatory_attend = $isRequired;
                    if ($isRequired && $learner->invitation_status === 1) {
                        $learner->invitation_status = 2;
                    }
                    $learner->save();
                    $enrolledCount++;
                }
            }
            */

            //store instructors
            $schedule->instructors()->sync($request->instructors);

            /* Generate recurring occurrences as draft schedules (master stays as entered) */
            if ($isRecurring && ! empty($recurrenceDates)) {
                $lastOccurrence = null;
                $dayNumber = 1; // the master is Day 1; occurrences continue from Day 2
                foreach ($recurrenceDates as $occurrenceDate) {
                    $dayNumber++;
                    $lastOccurrence = $this->createRecurrenceOccurrence($schedule, $occurrenceDate, $request, $dayNumber);
                }
                /* Dates are generated in ascending order, so the last created occurrence
                   is the final meeting of the series (drives last_schedule certificate mode) */
                $lastOccurrence->update(['is_last_occurrence' => 1]);
            }

            DB::commit();


            /*  Send emails to all Invite learners */
            if ($schedule->is_draft != 1) {
                $schedule->learners()->where('users.learner_type', '!=', 2)->each(function ($learner) use ($schedule) {
                    SendTrainingInvitationEmail::dispatch($learner->id, $schedule->id);
                });

                $schedule->instructors()->each(function ($instructor) use ($schedule) {
                    SendTrainingInvitationEmail::dispatch($instructor->id, $schedule->id);
                });

                /****************** Notification *******************/
                $learners  = $schedule->learners()->whereIn('learner_type', [0, 1, 3])->get()->map(fn($learner) => ['user_id' => $learner->id])->toArray();

                $instructors = $schedule->instructors()->get()->map(fn($instructor) => ['user_id' => $instructor->id]);

                // Merge both
                $notify_users = collect($learners)->merge(collect($instructors))->unique('user_id')->values()->toArray();

                sendMultiRoleNotification(
                    [7],
                    19,
                    [
                        'training_name' => $schedule->title,
                    ],
                    'my.class.schedule',
                    [],
                    $notify_users,
                    [],
                    auth()->id()
                );
            }

            $successMessage = 'Class schedule created successfully.';
            if ($isRecurring && ! empty($recurrenceDates)) {
                $statusLabel = $request->is_draft == 1 ? 'draft' : 'scheduled';
                $successMessage .= ' ' . count($recurrenceDates) . ' recurring schedule(s) generated as ' . $statusLabel . '.';
            }

            $createdSchedules = collect([$schedule]);
            if ($isRecurring) {
                $createdSchedules = $createdSchedules->merge(
                    TrainingSchedule::where('parent_schedule_id', $schedule->id)
                        ->orderBy('scheduled_on')
                        ->orderBy('id')
                        ->get(['id', 'title', 'slug', 'scheduled_on'])
                );
            }

            $createdScheduleUrls = $createdSchedules
                ->filter(fn ($item) => ! empty($item->slug))
                ->map(fn ($item) => [
                    'title' => $item->title,
                    'url' => url('/class/' . $item->slug),
                    'scheduled_on' => $item->scheduled_on
                        ? date('M d, Y', strtotime($item->scheduled_on))
                        : '',
                ])
                ->values()
                ->all();

            return redirect()->route('class_schedule.index')
                ->with('success', $successMessage)
                ->with('created_schedule_urls', $createdScheduleUrls)
                ->with('schedule_urls_popup_title', count($createdScheduleUrls) > 1 ? 'Schedules Created' : 'Schedule Created');
        } catch (Exception $e) {
            DB::rollBack();

            // dd($e->getMessage());
            return redirect()->route('class_schedule.index')->with('error', $e->getMessage());
        }
    }

    /**
     * Parse the recurrence fields of a request and build the occurrence dates.
     * Shared by store() and recurrencePreview() so the preview always matches
     * what actually gets saved.
     *
     * @return array{0: Carbon[], 1: int, 2: int[], 3: ?string, 4: ?string} [dates, interval, weekDays, monthlyOrdinal, yearlyMonthDay]
     */
    private function resolveRecurrenceInputs(Request $request): array
    {
        /* Only the daily pattern has a custom interval; the rest always recur every 1 week/month/year */
        $recurrenceInterval = $request->recurrence_pattern === 'daily'
            ? (int) $request->recurrence_interval
            : 1;
        /* Monthly recurs on the Nth weekday of every month, e.g. the second Tuesday */
        $monthlyOrdinal = $request->recurrence_pattern === 'monthly'
            ? ($request->monthly_ordinal ?: 'first')
            : null;
        /* Weekday(s) driving the recurrence: the weekly day, or the monthly ordinal's weekday */
        $recurrenceWeekDays = [];
        if ($request->recurrence_pattern === 'weekly') {
            $recurrenceWeekDays = array_map('intval', (array) $request->input('recurrence_days', []));
        } elseif ($request->recurrence_pattern === 'monthly') {
            $recurrenceWeekDays = [(int) $request->monthly_weekday];
        }
        /* Yearly recurs on the picked month & day (year of the picked date is ignored) */
        $yearlyMonthDay = null;
        if ($request->recurrence_pattern === 'yearly') {
            $yearlyMonthDay = Carbon::parse($request->yearly_month_day ?: $request->scheduled_on)->format('m-d');
        }

        $recurrenceDates = $this->generateRecurrenceDates(
            $request->recurrence_pattern,
            $recurrenceInterval,
            $recurrenceWeekDays,
            Carbon::parse($request->scheduled_on),
            Carbon::parse($request->recurrence_end_date),
            $monthlyOrdinal,
            $yearlyMonthDay
        );

        return [$recurrenceDates, $recurrenceInterval, $recurrenceWeekDays, $monthlyOrdinal, $yearlyMonthDay];
    }

    /**
     * Return the list of dates a recurring schedule would generate, so the
     * create form can show a confirmation popup before actually saving.
     */
    public function recurrencePreview(Request $request)
    {
        try {
            if ((int) $request->input('is_recurring', 0) !== 1) {
                return response()->json(['status' => false, 'message' => 'Not a recurring schedule.']);
            }

            $request->validate([
                'scheduled_on' => ['required', 'date'],
                'recurrence_pattern' => ['required', 'in:daily,weekly,monthly,yearly'],
                'recurrence_end_date' => ['required', 'date', 'after:scheduled_on'],
            ]);

            [$recurrenceDates] = $this->resolveRecurrenceInputs($request);

            if (count($recurrenceDates) > 100) {
                return response()->json([
                    'status' => false,
                    'message' => 'This recurrence generates more than 100 schedules. Please shorten the range or increase the interval.',
                ]);
            }

            return response()->json([
                'status' => true,
                'master' => Carbon::parse($request->scheduled_on)->format('D, M d, Y'),
                'dates' => array_map(fn(Carbon $date) => $date->format('D, M d, Y'), $recurrenceDates),
            ]);
        } catch (ValidationException $e) {
            return response()->json(['status' => false, 'message' => collect($e->errors())->flatten()->first()]);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'Unable to generate the recurrence preview. Please check the recurrence details.']);
        }
    }

    /**
     * Build the list of occurrence dates for a recurring schedule.
     * The master schedule date itself is excluded.
     */
    private function generateRecurrenceDates(string $pattern, int $interval, array $weekDays, Carbon $startDate, Carbon $endDate, ?string $monthlyOption = null, ?string $yearlyMonthDay = null): array
    {
        $dates = [];
        $startDate = $startDate->copy()->startOfDay();
        $endDate = $endDate->copy()->startOfDay();
        $safetyCap = 101; // just above the validation limit so the >100 check can trigger

        switch ($pattern) {
            case 'daily':
                $current = $startDate->copy()->addDays($interval);
                while ($current->lte($endDate) && count($dates) < $safetyCap) {
                    $dates[] = $current->copy();
                    $current->addDays($interval);
                }
                break;

            case 'weekly':
                $weekDays = array_values(array_unique($weekDays));
                $masterWeekStart = $startDate->copy()->startOfWeek(Carbon::SUNDAY);
                $current = $startDate->copy()->addDay();
                while ($current->lte($endDate) && count($dates) < $safetyCap) {
                    $weeksDiff = $masterWeekStart->diffInWeeks($current->copy()->startOfWeek(Carbon::SUNDAY));
                    if ($weeksDiff % $interval === 0 && in_array($current->dayOfWeek, $weekDays, true)) {
                        $dates[] = $current->copy();
                    }
                    $current->addDay();
                }
                break;

            case 'monthly':
                /* The Nth weekday of every month, e.g. "the second Tuesday" (master date excluded) */
                $ordinal = $monthlyOption ?: 'first';
                $weekday = $weekDays[0] ?? (int) $startDate->dayOfWeek;
                $nthMap = ['first' => 1, 'second' => 2, 'third' => 3, 'fourth' => 4];
                for ($i = 0; count($dates) < $safetyCap; $i++) {
                    $month = $startDate->copy()->startOfMonth()->addMonths($i);
                    $current = $ordinal === 'last'
                        ? $month->copy()->lastOfMonth($weekday)
                        : $month->copy()->nthOfMonth($nthMap[$ordinal], $weekday);
                    if (! $current) {
                        continue;
                    }
                    $current = $current->startOfDay();
                    if ($current->gt($endDate)) {
                        break;
                    }
                    if ($current->lte($startDate)) {
                        continue;
                    }
                    $dates[] = $current;
                }
                break;

            case 'yearly':
                /* Every year on the picked month & day (falls back to the start date's month/day) */
                [$month, $day] = array_map('intval', explode('-', $yearlyMonthDay ?: $startDate->format('m-d')));
                for ($year = $startDate->year; count($dates) < $safetyCap; $year++) {
                    $daysInMonth = Carbon::create($year, $month, 1)->daysInMonth;
                    $current = Carbon::create($year, $month, min($day, $daysInMonth))->startOfDay();
                    if ($current->gt($endDate)) {
                        break;
                    }
                    if ($current->lte($startDate)) {
                        continue;
                    }
                    $dates[] = $current;
                }
                break;
        }

        return $dates;
    }

    private function asarcoSignatoryRules(Request $request, ?TrainingSchedule $existing = null): array
    {
        $template = ScheduleTemplate::find($request->template_id);
        if (!$template || !(int) $template->asarco_certificate) {
            return [];
        }

        $rules = [
            'left_side_name_title' => ['required', 'string', 'max:255'],
            'right_side_name_title' => ['required', 'string', 'max:255'],
        ];

        $leftHasImage = ($existing && $existing->left_side_signature)
            || str_starts_with((string) $request->input('left_side_signature'), 'data:image');
        $rightHasImage = ($existing && $existing->right_side_signature)
            || str_starts_with((string) $request->input('right_side_signature'), 'data:image');

        if (!$leftHasImage) {
            $rules['left_side_signature'] = ['required'];
        }
        if (!$rightHasImage) {
            $rules['right_side_signature'] = ['required'];
        }

        return $rules;
    }

    private function asarcoSignatoryMessages(): array
    {
        return [
            'left_side_name_title.required' => 'Please enter the left side name and title.',
            'right_side_name_title.required' => 'Please enter the right side name and title.',
            'left_side_signature.required' => 'Please add the left side signature.',
            'right_side_signature.required' => 'Please add the right side signature.',
        ];
    }

    private function persistAsarcoCertificateSignatories(TrainingSchedule $schedule, Request $request): void
    {
        $schedule->left_side_name_title = $request->input('left_side_name_title');
        $schedule->right_side_name_title = $request->input('right_side_name_title');

        $leftPath = $this->storeAsarcoSideSignature(
            $request->input('left_side_signature'),
            $schedule,
            'left',
            $schedule->left_side_signature
        );
        if ($leftPath) {
            $schedule->left_side_signature = $leftPath;
        }

        $rightPath = $this->storeAsarcoSideSignature(
            $request->input('right_side_signature'),
            $schedule,
            'right',
            $schedule->right_side_signature
        );
        if ($rightPath) {
            $schedule->right_side_signature = $rightPath;
        }

        $schedule->save();
    }

    private function storeAsarcoSideSignature(?string $payload, TrainingSchedule $schedule, string $side, ?string $existingPath): ?string
    {
        if (!$payload || !str_starts_with($payload, 'data:image')) {
            return null;
        }

        $encoded = explode(',', $payload)[1] ?? '';
        $binary = base64_decode(str_replace(' ', '+', $encoded), true);
        if ($binary === false || strlen($binary) < 500) {
            return null;
        }

        $relative = 'certificates/asarco_signatures/' . $schedule->id . '_' . $side . '_' . bin2hex(random_bytes(4)) . '.png';
        $relative = TrainingSchedule::putAsarcoSignatureBinary($relative, $binary);

        if ($existingPath && $existingPath !== $relative) {
            $this->deleteAsarcoSignatureIfUnused($existingPath, $schedule->id);
        }

        foreach (glob(public_path('certificates/asarco_signatures/' . $schedule->id . '_' . $side . '_*.png')) ?: [] as $legacy) {
            @unlink($legacy);
        }

        return $relative;
    }

    private function asarcoSignaturePathInUse(?string $path, ?int $exceptScheduleId = null): bool
    {
        if (empty($path)) {
            return false;
        }

        return TrainingSchedule::query()
            ->where(function ($q) use ($path) {
                $q->where('left_side_signature', $path)
                    ->orWhere('right_side_signature', $path);
            })
            ->when($exceptScheduleId, function ($q) use ($exceptScheduleId) {
                $q->where('id', '!=', $exceptScheduleId);
            })
            ->exists();
    }

    private function deleteAsarcoSignatureIfUnused(?string $path, ?int $exceptScheduleId = null): void
    {
        if (empty($path) || $this->asarcoSignaturePathInUse($path, $exceptScheduleId)) {
            return;
        }

        TrainingSchedule::deleteAsarcoSignatureFile($path);
    }

    private function copyAsarcoSignatureFile(?string $sourcePath, TrainingSchedule $schedule, string $side): ?string
    {
        if (empty($sourcePath)) {
            return null;
        }

        $sourceFile = TrainingSchedule::asarcoSignatureAbsolutePath($sourcePath);
        if (!$sourceFile) {
            return null;
        }

        $binary = file_get_contents($sourceFile);
        if ($binary === false || $binary === null || strlen($binary) < 500) {
            return null;
        }

        $column = $side === 'left' ? 'left_side_signature' : 'right_side_signature';
        $existingPath = $schedule->{$column} ?? null;
        $newRelative = 'certificates/asarco_signatures/' . $schedule->id . '_' . $side . '_' . bin2hex(random_bytes(4)) . '.png';
        $newRelative = TrainingSchedule::putAsarcoSignatureBinary($newRelative, $binary);

        if ($existingPath && $existingPath !== $newRelative) {
            $this->deleteAsarcoSignatureIfUnused($existingPath, $schedule->id);
        }

        return $newRelative;
    }

    private function asarcoCompleteHasExistingSignatories(array $resolved): bool
    {
        return trim((string) ($resolved['left_side_name_title'] ?? '')) !== ''
            || trim((string) ($resolved['right_side_name_title'] ?? '')) !== ''
            || !empty($resolved['left_side_signature'])
            || !empty($resolved['right_side_signature']);
    }

    private function asarcoCompleteEditTouched(Request $request): bool
    {
        foreach (['left_side_name_title', 'right_side_name_title'] as $nameKey) {
            if (trim((string) $request->input($nameKey, '')) !== '') {
                return true;
            }
        }
        foreach (['left_side_signature', 'right_side_signature'] as $sigKey) {
            if (str_starts_with((string) $request->input($sigKey, ''), 'data:image')) {
                return true;
            }
        }

        return false;
    }

    private function validateAsarcoSignatoriesOnComplete(Request $request, TrainingSchedule $training): void
    {
        $resolved = $training->resolveAsarcoCertificateSignatories();
        $hasExisting = $this->asarcoCompleteHasExistingSignatories($resolved);
        $editTouched = $this->asarcoCompleteEditTouched($request);

        // Existing data + blank edit section: keep saved values.
        if ($hasExisting && !$editTouched) {
            return;
        }

        $validator = Validator::make($request->all(), [
            'left_side_name_title' => ['required', 'string', 'max:255'],
            'right_side_name_title' => ['required', 'string', 'max:255'],
        ], [
            'left_side_name_title.required' => 'Please enter the left side name and title.',
            'right_side_name_title.required' => 'Please enter the right side name and title.',
            'left_side_name_title.max' => 'The left side name and title may not be greater than 255 characters.',
            'right_side_name_title.max' => 'The right side name and title may not be greater than 255 characters.',
            'left_side_signature.required' => 'Please add the left side signature.',
            'right_side_signature.required' => 'Please add the right side signature.',
        ]);

        $validator->after(function ($validator) use ($request) {
            foreach (['left', 'right'] as $side) {
                $sigKey = $side . '_side_signature';
                $payload = (string) $request->input($sigKey, '');
                if (!str_starts_with($payload, 'data:image')) {
                    $validator->errors()->add($sigKey, 'Please add the ' . $side . ' side signature.');
                }
            }
        });

        $validator->validate();
    }

    private function persistAsarcoSignatoriesOnComplete(Request $request, TrainingSchedule $training): void
    {
        $resolved = $training->resolveAsarcoCertificateSignatories();
        $hasExisting = $this->asarcoCompleteHasExistingSignatories($resolved);
        $editTouched = $this->asarcoCompleteEditTouched($request);

        // Existing data + blank edit section: do not overwrite.
        if ($hasExisting && !$editTouched) {
            return;
        }

        $this->applyAsarcoSignatoriesFromRequest($training, $request);

        if ($training->isRecurringMeetingsSeries() && (int) $training->is_last_occurrence === 1) {
            $this->copyAsarcoSignatoriesToSeries($training);
        }
    }

    private function applyAsarcoSignatoriesFromRequest(TrainingSchedule $schedule, Request $request): void
    {
        $leftName = trim((string) $request->input('left_side_name_title', ''));
        $rightName = trim((string) $request->input('right_side_name_title', ''));

        $schedule->left_side_name_title = $leftName !== '' ? $leftName : null;
        $schedule->right_side_name_title = $rightName !== '' ? $rightName : null;

        $this->applyAsarcoSideSignatureFromRequest($schedule, $request, 'left');
        $this->applyAsarcoSideSignatureFromRequest($schedule, $request, 'right');

        $schedule->save();
    }

    private function applyAsarcoSideSignatureFromRequest(
        TrainingSchedule $schedule,
        Request $request,
        string $side
    ): void {
        $column = $side === 'left' ? 'left_side_signature' : 'right_side_signature';
        $payload = $request->input($side . '_side_signature');
        $hasNewImage = str_starts_with((string) $payload, 'data:image');

        if ($hasNewImage) {
            $path = $this->storeAsarcoSideSignature($payload, $schedule, $side, $schedule->{$column});
            if ($path) {
                $schedule->{$column} = $path;
            }
            return;
        }

        // Complete-edit overwrite path always supplies new images when touched;
        // leave existing path alone if somehow missing (should not happen after validation).
    }

    private function copyAsarcoSignatoriesToSeries(TrainingSchedule $source): void
    {
        foreach ($source->seriesSchedules() as $row) {
            if ((int) $row->id === (int) $source->id) {
                continue;
            }

            $row->left_side_name_title = $source->left_side_name_title;
            $row->right_side_name_title = $source->right_side_name_title;

            if (empty($source->left_side_signature)) {
                $this->deleteAsarcoSignatureIfUnused($row->left_side_signature, $row->id);
                $row->left_side_signature = null;
            } else {
                $copiedLeft = $this->copyAsarcoSignatureFile($source->left_side_signature, $row, 'left');
                $row->left_side_signature = $copiedLeft ?: $source->left_side_signature;
            }

            if (empty($source->right_side_signature)) {
                $this->deleteAsarcoSignatureIfUnused($row->right_side_signature, $row->id);
                $row->right_side_signature = null;
            } else {
                $copiedRight = $this->copyAsarcoSignatureFile($source->right_side_signature, $row, 'right');
                $row->right_side_signature = $copiedRight ?: $source->right_side_signature;
            }

            $row->save();
        }
    }

    /**
     * Clone the master schedule into a draft occurrence on the given date,
     * copying files, groups, learners and instructors.
     */
    private function createRecurrenceOccurrence(TrainingSchedule $master, Carbon $occurrenceDate, Request $request, int $dayNumber): TrainingSchedule
    {
        /* Point the title's date at this occurrence's date (titles are auto-generated with the
           master's date, so it must be swapped out or every meeting would read the master's day) */
        $masterDateDisplay = date('M d, Y', strtotime($master->scheduled_on));
        $occurrenceDateDisplay = $occurrenceDate->format('M d, Y');

        /* Build from the user-entered title so the master's " - Day 1" suffix isn't carried over */
        $title = $request->title ?: $master->title;
        if ($title && str_contains($title, $masterDateDisplay)) {
            $title = str_replace($masterDateDisplay, $occurrenceDateDisplay, $title);
        } elseif ($title) {
            $title .= ' - ' . $occurrenceDateDisplay;
        }

        if (($master->recurrence_certificate_mode ?? null) === 'last_schedule') {
            /* "Day N" labeling for the last-schedule certificate mode */
            $title = $title ? $title . ' - Day ' . $dayNumber : $title;
        }

        $slug = Str::slug($title ?: $master->slug . '-' . $occurrenceDate->toDateString());
        $originalSlug = $slug;
        $count = 1;
        while (TrainingSchedule::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        $occurrence = $master->replicate();
        $occurrence->title = $title;
        $occurrence->slug = $slug;
        $occurrence->scheduled_on = $occurrenceDate->toDateString();
        $occurrence->is_draft = (int) $master->is_draft; // occurrences follow the master's Save as Draft / Schedule Training choice
        $occurrence->is_recurring = 0;
        $occurrence->recurrence_pattern = null;
        $occurrence->recurrence_interval = null;
        $occurrence->recurrence_days = null;
        $occurrence->recurrence_monthly_option = null;
        $occurrence->recurrence_yearly_month_day = null;
        $occurrence->recurrence_end_date = null;
        $occurrence->recurrence_certificate_mode = $master->recurrence_certificate_mode;
        $occurrence->carry_learners = 0;
        $occurrence->is_last_occurrence = 0;
        $occurrence->parent_schedule_id = $master->id;
        $occurrence->save();

        /* Copy uploaded files (same stored file, new record) */
        foreach ($master->files as $file) {
            TrainingScheduleFile::create([
                'training_schedule_id' => $occurrence->id,
                'file_name' => $file->file_name,
                'file_path' => $file->file_path,
                'file_size' => $file->file_size,
            ]);
        }

        /* Carry forward the master's learners:
           - Recurring Meetings: always
           - Bulk Schedule: only when the admin opted in */
        $shouldCarryLearners = ((string) $master->recurrence_certificate_mode === 'last_schedule')
            || $request->boolean('carry_learners');

        if ($shouldCarryLearners) {
            /* Copy groups */
            foreach (TrainingScheduleGroup::where('schedule_id', $master->id)->get() as $group) {
                $copy = $group->replicate();
                $copy->schedule_id = $occurrence->id;
                $copy->save();
            }

            /* Copy learners (still in their initial invitation state) */
            foreach (TrainingScheduleLearner::where('schedule_id', $master->id)->get() as $learner) {
                $copy = $learner->replicate();
                $copy->schedule_id = $occurrence->id;
                $copy->save();
            }
        }

        /* Same instructors as the master */
        $occurrence->instructors()->sync($request->instructors);

        return $occurrence;
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        // dd($id);
        $training = TrainingSchedule::findOrFail($id);

        // Block direct URL access if draft
        if ($training->is_draft == 1) {
            abort(404); // or 403
        }

        if (!$training->isVisibleTo()) {
            return redirect_unauthorized_schedule();
        }

        $learner = auth()->user();

        $allTrainers = TrainingScheduleLearner::where('schedule_id', $id)
            ->when($request->filled('filter_status') && $request->filter_status !== 'all', function ($query) use ($request) {
                $query->whereIn('invitation_status', (array) $request->filter_status);
            })
            ->when($request->filled('name'), function ($query) use ($request) {
                $query->whereRelation('learners', function ($q) use ($request) {
                    $q->where('name', 'like', "%{$request->name}%")
                        ->orWhere('email', 'like', "%{$request->name}%");
                });
            })
            ->when($request->filled('filter_group') && $request->filter_group != 0, function ($query) use ($request, $id) {
                $query->whereRelation('group', 'id', $request->filter_group);
            })
            ->when(
                $request->filled('filter_signature') && in_array($request->filter_signature, ['signed', 'pending'], true),
                function ($query) use ($request, $training) {
                    // Match listing logic: signed roster upload marks everyone Signed visually
                    $bulkRosterSigned = !empty($training->is_bulk_signature) && !empty($training->bulk_signature_image);

                    if ($request->filter_signature === 'signed') {
                        if (!$bulkRosterSigned) {
                            $query->whereNotNull('signature_image');
                        }
                    } else {
                        if ($bulkRosterSigned) {
                            $query->whereRaw('1 = 0');
                        } else {
                            $query->whereNull('signature_image');
                        }
                    }
                }
            )
            // ->where('attendance_status', '!=', 3)
            ->where('invitation_status', '!=', 3)
            ->with([
                'learner_training_certificate' => fn($q) => $q->where('training_id', $id)->where('type', '!=', 6),
                'asarco_schedule_certificate' => fn($q) => $q->where('training_id', $id),
            ])
            ->paginate(8);
        $stats = TrainingScheduleLearner::where('schedule_id', $id)
            // ->where('is_self_enrolled', 0)
            ->selectRaw('
                COALESCE(SUM(attendance_status = 1), 0) as pending_attendance_count,
                COALESCE(SUM(attendance_status = 2), 0) as present_count,
                COALESCE(SUM(attendance_status = 3), 0) as absent_count,
                COALESCE(SUM(invitation_status = 2), 0) as accepted_count,
                COALESCE(SUM(invitation_status = 1), 0) as pending_count,
                COALESCE(SUM(invitation_status = 3), 0) as rejected_count,
                COALESCE(SUM(invitation_status NOT IN (3) AND attendance_status NOT IN (2,3)), 0) as final_count
                ')
            ->first();
        // SUM(invitation_status = 2 AND attendance_status NOT IN (2,3)) as final_count
        $presentCount = (int) ($stats->present_count ?? 0);
        $absentCount = (int) ($stats->absent_count ?? 0);
        $pendingAttendanceCount = (int) ($stats->pending_attendance_count ?? 0);
        $acceptedCount = (int) ($stats->accepted_count ?? 0);
        $pendingCount = (int) ($stats->pending_count ?? 0);
        $rejectedCount = (int) ($stats->rejected_count ?? 0);
        $finalCount = (int) ($stats->final_count ?? 0);
        $attendanceRate = $presentCount > 0
            ? number_format(
                ($presentCount / ($presentCount + $absentCount)) * 100,
                2
            )
            : 0;
        $isOnlyLearner =
            auth()->user()->roles()->count() === 1 &&
            auth()->user()->hasRole('learner');
        $months = (int) $training->template->expire_month;
        $total_learners_count = $training->learners()->where('attendance_status', '!=', '3')->where('invitation_status', '!=', '3')->count();
        $doc_count = TaskTrainingCertificate::where('training_id', $id)->where('type', '!=', 6)->count();
        $certCounts = $this->pendingCertificateCounts($training);
        $showManualCertificates = $this->canShowManualCertificates($training);
        $manualCertificatesCount = $showManualCertificates
            ? count($this->getSeriesAttendanceBuckets($training)['unique_learner_ids'])
            : 0;
        $data = [
            'instructors' => User::role(['scheduling_admin', 'scheduling_manager', 'scheduling_clerk', 'admin'])->active()->get(),
            'page_title' => $training->title,
            'learner' => $learner,
            'waitlist_count' => TrainingScheduleWaitingList::where('schedule_id', $training->resolveWaitlistSchedule()->id)
                ->where('status', TrainingScheduleWaitingList::STATUS_WAITING)
                ->count(),
            'training' => $training,
            'all_trainers' => $allTrainers,
            // 'tasks' => TaskManagement::active()->orderBy('title')->get(),
            'tasks' => TaskManagement::where('status', 1)
                ->whereNull('task_category_id') // parents
                ->with(['subLocations' => function ($q) {
                    $q->where('is_parent', 0)->orWhereNULL('is_parent')->active();
                }])
                ->get(),
            'msha_form_setting' => MshaFormSetting::first(),
            'present_count' => $presentCount,
            'absent_count' => $absentCount,
            'pending_attendance_count' => $pendingAttendanceCount,
            'attendance_rate' => $attendanceRate,
            'final_count' => $finalCount,
            'is_cancelable' => $training->is_cancelable,
            'accepted_count' => $acceptedCount,
            'pending_count' => $pendingCount,
            'rejected_count' => $rejectedCount,
            'all_count' => $acceptedCount + $pendingCount + $rejectedCount,

            'pending_sign_count' => TrainingScheduleLearner::where('schedule_id', $id)
                ->whereNotIn('invitation_status', [3])
                ->whereNotIn('attendance_status', [3])
                ->whereNull('signature_image')
                ->count(),
            'pending_doc_count' => $certCounts['pending_doc_count'],
            'pending_msha_count' => $certCounts['pending_msha_count'],
            'isOnlyLearner' => $isOnlyLearner,
            'groups' => $training->groups,
            'all_groups' => Group::when(auth()->user()->hasRole('manager'), function ($q) {
                $groupIds = auth()->user()->group_managers->pluck('id');
                $q->whereIn('id', $groupIds);
            })->active()->get(),
            // 'learners' => User::role('learner')->get(),
            'msha_checkbox_fields' => MSHACheckboxField::forMshaTrainingType(null),
            'msha_training_types' => MshaTrainingType::active()->get(),
            'locations' => TrainingLocation::active()
                ->whereNull('primary_location_id')
                ->with(['subLocations' => function ($q) {
                    $q->where('is_primary', 0)->active();
                }])
                ->get(),
            'selected_room_id' => $training->room_id,
            'selected_instructor_ids' => $training->instructors->pluck('id')->toArray(),
            'default_expiry_date' => $months ? Carbon::now()->addMonths($months)->endOfMonth()->toDateString() : null,
            'canManageSchedule' => auth()->user()->hasAnyRole(['super_admin', 'admin', 'scheduling_admin', 'scheduling_manager', 'scheduling_clerk'])
                || $training->instructors()->where('users.id', auth()->id())->exists(),
            'categories' => Category::query()->when(auth()->user()->hasRole('manager'), function ($q) {
                $groupIds = auth()->user()->group_managers->pluck('id');
                $categoryIds = Group::whereIn('id', $groupIds)
                    ->with('categories:id')
                    ->get()
                    ->pluck('categories')
                    ->flatten()
                    ->pluck('id')
                    ->unique()
                    ->toArray();

                $q->whereIn('id', $categoryIds);
            })->active()->get(),
            'is_last_occurrence' => (int) $training->is_last_occurrence,
            'recurrence_certificate_mode' => $training->recurrence_certificate_mode
                ?? $training->parentSchedule?->recurrence_certificate_mode,
            'parent_carry_learners' => (int) ($training->parentSchedule?->carry_learners
                ?? $training->carry_learners ?? 0),
            // Certificates deferred to the last schedule of the series => no cert UI on this occurrence
            'certificate_deferred' => $this->certificateDeferredToLastSchedule($training),
            'show_manual_certificates' => $showManualCertificates,
            'manual_certificates_count' => $manualCertificatesCount,
            // All meetings of the recurring series (empty for a standalone schedule) for the in-page series list
            'series_schedules' => ($training->parent_schedule_id || $training->is_recurring)
                ? $training->seriesSchedules()
                : collect(),
        ];
        if ($request->ajax()) {
            return response()->json(
                ['html' => view('training.training_view_list', $data)->render(), 'data' => $data]
            );
        }

        return view('training.show', $data);
    }

    public function getWaitingListLearners(Request $request, string $id)
    {
        $training = TrainingSchedule::findOrFail($id);

        if ($training->is_draft == 1) {
            abort(404);
        }

        // Recurring series share one waiting list on the master schedule.
        $waitlistSchedule = $training->resolveWaitlistSchedule();

        $waitingList = TrainingScheduleWaitingList::query()
            ->where('schedule_id', $waitlistSchedule->id)
            ->with(['learner:id,name,email,payroll_id,profile_path,learner_type'])
            ->orderByRaw('CASE WHEN status = ' . TrainingScheduleWaitingList::STATUS_PROMOTED . ' THEN 0 ELSE 1 END')
            ->orderBy('position')
            ->orderBy('id')
            ->get();

        $canManageSchedule = auth()->user()->hasAnyRole(['super_admin', 'admin', 'scheduling_admin', 'scheduling_manager', 'scheduling_clerk'])
            || $training->instructors()->where('users.id', auth()->id())->exists();

        $html = view('training.waiting_list_learners', [
            'waitingList'       => $waitingList,
            'canManageSchedule' => $canManageSchedule,
        ])->render();

        return response()->json([
            'html'  => $html,
            'count' => $waitingList->count(),
        ]);
    }

    private function resequenceWaitingList(int $scheduleId): void
    {
        $entries = TrainingScheduleWaitingList::where('schedule_id', $scheduleId)
            ->where('status', TrainingScheduleWaitingList::STATUS_WAITING)
            ->orderBy('position')
            ->orderBy('id')
            ->get();

        foreach ($entries as $index => $entry) {
            $entry->update(['position' => $index + 1]);
        }
    }

    /**
     * Promote waitlisted learners into freed seats.
     * For recurring series, the queue lives on the master and promotion enrolls
     * the learner into every active meeting in the series.
     */
    private function promoteWaitingListLearners(TrainingSchedule $training): void
    {
        $capacity = (int) $training->scheduled_capacity;
        if ($capacity <= 0) {
            return;
        }

        $enrolled = TrainingScheduleLearner::where('schedule_id', $training->id)
            ->where('invitation_status', '!=', 3)
            ->where('attendance_status', '!=', 3)
            ->count();

        $availableSeats = $capacity - $enrolled;
        if ($availableSeats <= 0) {
            return;
        }

        $isSeries = $training->belongsToRecurringSeries();
        $waitlistSchedule = $training->resolveWaitlistSchedule();
        $seriesTargets = $isSeries
            ? $training->enrollableSeriesSchedules()
            : collect([$training]);

        $waitingEntries = TrainingScheduleWaitingList::where('schedule_id', $waitlistSchedule->id)
            ->where('status', TrainingScheduleWaitingList::STATUS_WAITING)
            ->orderBy('position')
            ->orderBy('id')
            ->take($availableSeats)
            ->get();

        $seriesIds = $seriesTargets->pluck('id')->all();

        foreach ($waitingEntries as $entry) {
            $createdAny = false;

            foreach ($seriesTargets as $target) {
                $learnerRecord = TrainingScheduleLearner::firstOrCreate(
                    [
                        'schedule_id' => $target->id,
                        'user_id'     => $entry->user_id,
                    ],
                    [
                        'template_id'       => $target->template_id,
                        'invited_by'        => auth()->id(),
                        'is_self_enrolled'  => 0,
                        'invitation_status' => 2,
                        'attendance_status' => 1,
                        'is_via_group'      => 0,
                    ]
                );

                if ($learnerRecord->wasRecentlyCreated) {
                    $createdAny = true;
                }
            }

            if (! $createdAny) {
                // Already enrolled on every target meeting — drop this waitlist row and continue.
                $entry->update([
                    'status'      => TrainingScheduleWaitingList::STATUS_PROMOTED,
                    'promoted_at' => now(),
                ]);
                continue;
            }

            // Mark this user promoted on the shared series waitlist (and any legacy per-day rows).
            TrainingScheduleWaitingList::where('user_id', $entry->user_id)
                ->where('status', TrainingScheduleWaitingList::STATUS_WAITING)
                ->where(function ($query) use ($waitlistSchedule, $seriesIds) {
                    $query->where('schedule_id', $waitlistSchedule->id)
                        ->orWhereIn('schedule_id', $seriesIds);
                })
                ->update([
                    'status'      => TrainingScheduleWaitingList::STATUS_PROMOTED,
                    'promoted_at' => now(),
                ]);

            SendWaitlistPromotedEmailJob::dispatch($entry->user_id, $training->id);

            sendMultiRoleNotification(
                [7],
                19,
                ['training_name' => $training->title],
                'my.class.schedule',
                [],
                [['user_id' => $entry->user_id]],
                [],
                auth()->id()
            );
        }

        $this->resequenceWaitingList($waitlistSchedule->id);
    }

    public function reorderWaitingList(Request $request, string $id)
    {
        $training = TrainingSchedule::findOrFail($id);
        $waitlistSchedule = $training->resolveWaitlistSchedule();

        $canManage = auth()->user()->hasAnyRole(['super_admin', 'admin', 'scheduling_admin', 'scheduling_manager', 'scheduling_clerk'])
            || $training->instructors()->where('users.id', auth()->id())->exists();

        if (! $canManage) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $orderedIds = $request->input('order', []);

        foreach ($orderedIds as $position => $entryId) {
            TrainingScheduleWaitingList::where('id', $entryId)
                ->where('schedule_id', $waitlistSchedule->id)
                ->where('status', TrainingScheduleWaitingList::STATUS_WAITING)
                ->update(['position' => $position + 1]);
        }

        // Ensure positions are sequential for STATUS_WAITING entries only
        $this->resequenceWaitingList($waitlistSchedule->id);

        return response()->json(['success' => true]);
    }

    public function sign_bulk_upload(Request $request)
    {
        // dd($request->all());
        $training = TrainingSchedule::findOrFail($request->training_id);
        $training->is_bulk_signature = $request->is_bulk_signature ? 1 : 0;
        if (!$training->is_bulk_signature) {
            if ($training->bulk_signature_image) {
                Storage::disk('public')->delete($training->bulk_signature_image);
                $training->bulk_signature_image = null;
                $training->save();
            }
        }

        $msg = 'Signature bulk upload ' . ($training->is_bulk_signature ? 'enabled' : 'disabled') . ' successfully';
        if ($request->hasFile('bulk_signature_image')) {
            if ($training->bulk_signature_image) {
                Storage::disk('public')->delete($training->bulk_signature_image);
            }
            $training->bulk_signature_image = storeImage($request->file('bulk_signature_image'), 'training/bulk_signature', time() . '_bulk_signature');
            $training->save();
            $msg = 'Bulk Signature uploaded successfully';
        }
        $training->save();

        return response()->json([
            'success' => true,
            'message' => $msg,
            'name' => basename($training->bulk_signature_image),
            'url' => asset('storage/' . $training->bulk_signature_image),
            'is_bulk_signature' => $training->is_bulk_signature,
        ]);
    }

    public function store_default_instructor_sign(Request $request)
    {
        $request->validate([
            'default_instructor_signature' => 'required', // max 2MB
        ]);

        $training = TrainingSchedule::findOrFail($request->training_id);

        // Delete old signature if exists
        if ($training->default_instructor_sign) {
            Storage::disk('public')->delete($training->default_instructor_sign);
        }

        // Store new signature
        if (str_starts_with($request->default_instructor_signature, 'data:image')) {
            $image = explode(',', $request->default_instructor_signature)[1];
            $imageName = 'signature_' . rand() . '.png';
            Storage::disk('public')->put('instructors/default_instructor_sign/' . $training->id . '_' . $imageName, base64_decode($image));
        }
        $training->default_instructor_sign = 'instructors/default_instructor_sign/' . $training->id . '_' . $imageName;
        $training->save();

        return response()->json([
            'success' => true,
            'message' => 'Default instructor signature uploaded successfully',
            'name' => basename($training->default_instructor_sign),
            'url' => asset('storage/' . $training->default_instructor_sign),
        ]);
    }
    public function getScheduleLearner($schedule_learner_id)
    {
        $learner = TrainingScheduleLearner::where('id', $schedule_learner_id)->first();

        $allCertificates = TaskTrainingCertificate::where('user_id', $learner->user_id)
            ->where('training_id', $learner->schedule_id)
            ->get();

        $certificate = $allCertificates->whereIn('type', [1, 2, 3, 5])->first();
        $msha_certificates = $allCertificates->where('type', 4)->values();

        /* Attach each MSHA form's selected training types so the attendance modal can
           pair every form with its MSHA training type button (one form per type) */
        $typesByForm = MshaFormSelectedTrainingType::with('mshaTrainingType')
            ->whereIn('msha_form_id', $msha_certificates->pluck('msha_form_id')->filter()->all())
            ->get()
            ->groupBy('msha_form_id');
        $msha_certificates->each(function ($cert) use ($typesByForm) {
            $types = $typesByForm->get($cert->msha_form_id, collect());
            $cert->msha_training_type_ids = $types->pluck('msha_training_type_id')->values();
            $cert->msha_training_type_titles = $types->map(fn($t) => $t->mshaTrainingType?->title)->filter()->values();
        });

        return response()->json(['learner' => $learner, 'certificate' => $certificate, 'msha_certificates' => $msha_certificates]);
    }

    /**
     * Certificate-related "pending" counts that gate completing a schedule, driven by
     * the class template's certificate settings:
     *   - asarco_certificate: auto-generated on completion => nothing to verify (no count)
     *   - is_certificate: a certificate must be manually uploaded per learner
     *   - msha_certificate: every learner needs an MSHA 5000-23 form for EACH template MSHA type
     *
     * "Qualifying" learners = invited (not rejected) and not marked absent.
     * Returns pending_doc_count and pending_msha_count (0 when the option is off).
     */
    private function pendingCertificateCounts(TrainingSchedule $training): array
    {
        /* Recurring series with "last schedule" certificate mode: every occurrence except the
           final one collects no certificate at all, so nothing is pending on those. */
        if ($this->certificateDeferredToLastSchedule($training)) {
            return ['pending_doc_count' => 0, 'pending_msha_count' => 0];
        }

        $id = $training->id;
        $template = $training->template;

        $qualifyingUserIds = TrainingScheduleLearner::where('schedule_id', $id)
            ->where('invitation_status', '!=', 3)
            ->where('attendance_status', '!=', 3)
            ->pluck('user_id')
            ->unique();

        /* Rule 2 — manual upload. Count learners with no manually-uploaded certificate.
           MSHA forms (type 4) are excluded so the two rules stay independent. */
        $pendingDocCount = 0;
        if ($template && $template->is_certificate) {
            $manualCertUserIds = TaskTrainingCertificate::where('training_id', $id)
                ->whereIn('type', [1, 2, 3, 5])
                ->pluck('user_id')
                ->unique();
            $pendingDocCount = $qualifyingUserIds->diff($manualCertUserIds)->count();
        }

        /* Rule 3 — MSHA 5000-23. Each learner needs a saved form for every template MSHA type. */
        $pendingMshaCount = 0;
        if ($template && $template->msha_certificate) {
            $requiredTypeIds = collect(explode(',', (string) $template->msha_training_type_id))
                ->map(fn($v) => (int) trim($v))
                ->filter()
                ->unique()
                ->values();

            if ($requiredTypeIds->isNotEmpty()) {
                $coveredCountByUser = MshaFormSelectedTrainingType::query()
                    ->join('msha_forms', 'msha_forms.id', '=', 'msha_form_selected_training_types.msha_form_id')
                    ->where('msha_forms.training_id', $id)
                    ->whereIn('msha_form_selected_training_types.msha_training_type_id', $requiredTypeIds->all())
                    ->get(['msha_forms.user_id', 'msha_form_selected_training_types.msha_training_type_id'])
                    ->groupBy('user_id')
                    ->map(fn($rows) => $rows->pluck('msha_training_type_id')->unique()->count());

                $required = $requiredTypeIds->count();
                foreach ($qualifyingUserIds as $uid) {
                    if (($coveredCountByUser[$uid] ?? 0) < $required) {
                        $pendingMshaCount++;
                    }
                }
            }
        }

        return [
            'pending_doc_count' => $pendingDocCount,
            'pending_msha_count' => $pendingMshaCount,
        ];
    }

    /**
     * True when this schedule belongs to a recurring series whose certificates are issued only on
     * the final occurrence, and this schedule is NOT that final occurrence. In that case neither the
     * manual certificate upload nor the MSHA 5000-23 form applies to this occurrence.
     */
    private function certificateDeferredToLastSchedule(TrainingSchedule $training): bool
    {
        $mode = $training->recurrence_certificate_mode
            ?? $training->parentSchedule?->recurrence_certificate_mode;

        return $mode === 'last_schedule' && !$training->is_last_occurrence;
    }

    /**
     * Fresh completion-readiness counts for a schedule (used by the "Complete Training"
     * button so the decision never relies on stale page state).
     */
    public function completionStatus($id)
    {
        $training = TrainingSchedule::with(['template', 'parentSchedule'])->findOrFail($id);

        $finalCount = TrainingScheduleLearner::where('schedule_id', $id)
            ->whereNotIn('invitation_status', [3])
            ->whereNotIn('attendance_status', [2, 3])
            ->count();

        $pendingSignCount = TrainingScheduleLearner::where('schedule_id', $id)
            ->whereNotIn('invitation_status', [3])
            ->whereNotIn('attendance_status', [3])
            ->whereNull('signature_image')
            ->count();

        $certCounts = $this->pendingCertificateCounts($training);

        return response()->json([
            'final_count' => $finalCount,
            'pending_sign_count' => $pendingSignCount,
            'pending_doc_count' => $certCounts['pending_doc_count'],
            'pending_msha_count' => $certCounts['pending_msha_count'],
            'is_bulk_signature' => (int) $training->is_bulk_signature,
            'pending_past_meetings_count' => $this->pendingPastMeetingsCount($training),
        ]);
    }

    /**
     * On the last meeting of a Recurring Meetings series, count the other meetings in that
     * series that are not yet completed (status != 5). The final meeting cannot be completed
     * until every earlier meeting is done, so this drives a blocking warning.
     * Returns 0 for single classes, bulk schedules, and any meeting that is not the last
     * occurrence of a Recurring Meetings series.
     */
    private function pendingPastMeetingsCount(TrainingSchedule $training): int
    {
        $training->loadMissing('parentSchedule');

        if (! $training->isRecurringMeetingsSeries()) {
            return 0;
        }

        if ((int) $training->is_last_occurrence !== 1) {
            return 0;
        }

        $parentId = $training->parent_schedule_id ?: $training->id;

        return TrainingSchedule::where(function ($q) use ($parentId) {
            $q->where('parent_schedule_id', $parentId)
                ->orWhere('id', $parentId);
        })
            ->where('id', '!=', $training->id)
            ->where('is_draft', 0)
            ->whereNotIn('status', [4, 5]) // 4 = cancelled, 5 = completed — neither blocks
            ->count();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $training = TrainingSchedule::with([
            'groups' => function ($q) {
                $q->withCount([
                    'learners as learner_count' => function ($query) {
                        $query->active();
                    }
                ]);
            }
        ])->find($id);

        if (! $training) {
            return redirect()->route('class_schedule.index')
                ->with('error', 'Class schedule not found.');
        }

        /* Single Class / Bulk Schedule: cannot edit once a learner has been marked present. */
        if (! $training->isRecurringMeetingsSeries() && $training->hasPresentLearners()) {
            return redirect()->route('class_schedule.index')
                ->with('error', 'This class schedule cannot be edited because one or more learners have already been marked present.');
        }

        /* Recurring Meetings only: always edit the master so save can recreate the full series.
           Bulk Schedule keeps normal per-meeting edit. */
        if ($training->isRecurringMeetingsSeries()) {
            $master = $training->resolveMasterSchedule();

            if ($training->isRecurringSeriesEditBlocked()) {
                return redirect()->route('class_schedule.index')
                    ->with('error', 'This recurring schedule cannot be edited because one or more learners have already been marked present in this series.');
            }

            if ((int) $master->id !== (int) $training->id) {
                return redirect()->route('class_schedule.edit', $master->id);
            }

            $training = $master->load([
                'groups' => function ($q) {
                    $q->withCount([
                        'learners as learner_count' => function ($query) {
                            $query->active();
                        }
                    ]);
                }
            ]);
        }

        $data = [
            'page_title' => 'Edit Class Schedule',
            'learner' => User::find(auth()->id()),
            'schedule_templates' => ScheduleTemplate::active()->with('scheduleCertificate')->get(),
            'scheduleCertificates' => ScheduleCertificateSettings::where('type', 1)->orderBy('certificate_name')->get(),
            'files' => TrainingScheduleFile::where('training_schedule_id', $training->id)->get(),
            'instructors' => User::role(['scheduling_admin', 'scheduling_manager', 'scheduling_clerk', 'admin'])->where('id', '!=', 1)->active()->get(),
            // 'locations' => TrainingLocation::active()->get(),

            'training_types' => TrainingType::where('status', 1)->get(),
            'locations' => TrainingLocation::active()
                ->whereNull('primary_location_id') // parents
                ->with(['subLocations' => function ($q) {
                    $q->where('is_primary', 0)->active();
                }])
                ->get(),
            'groups' => Group::when(auth()->user()->hasRole('manager'), function ($q) {
                $q->whereIn('groups.id', Auth::user()->group_managers->pluck('id'));
            })->active()->get(),
            'sites' => TrainingLocation::where('status', 1)->where('is_primary', 1)->orderBy('title')->get(),
            'rooms' => TrainingLocation::where('status', 1)->where('is_primary', 0)->orderBy('title')->get(),
            'categories' => Category::query()->when(auth()->user()->hasRole('manager'), function ($q) {
                $groupIds = auth()->user()->group_managers->pluck('id');
                $q->whereHas('groups', function ($q) use ($groupIds) {
                    $q->whereIn('groups.id', $groupIds);
                });
            })->get(),
            'training' => $training,
            'preselectedLearners' => $training->learnersNotInGroup()->where('invitation_status', '!=', 3)->where('attendance_status', '!=', 3)->get(),
        ];

        return view('training.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        try {
            $existing = TrainingSchedule::find($id);
            if (! $existing) {
                return redirect()->route('class_schedule.index')
                    ->with('error', 'Class schedule not found.');
            }

            /* Recurring Meetings only: delete all meetings and recreate from updated form data.
               Bulk Schedule uses the normal single-schedule update below. */
            if ($existing->isRecurringMeetingsSeries()) {
                return $this->recreateRecurringSeries($request, $existing);
            }

            /* Single Class / Bulk Schedule: cannot edit once a learner has been marked present. */
            if ($existing->hasPresentLearners()) {
                return redirect()->route('class_schedule.index')
                    ->with('error', 'This class schedule cannot be edited because one or more learners have already been marked present.');
            }

            $request->validate(array_merge([
                'scheduled_on' => ['required', 'date'],
                'scheduled_from' => ['required'],
                'scheduled_to' => ['required', 'after:scheduled_from'],
            ], $this->asarcoSignatoryRules($request, $existing)), array_merge([
                'scheduled_to.after' => 'End time must be after start time.',
            ], $this->asarcoSignatoryMessages()));

            DB::beginTransaction();

            $slug = $request->class_slug;
            $originalSlug = $slug;
            $count = 1;

            while (TrainingSchedule::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug = $originalSlug . '-' . $count;
                $count++;
            }


            $oldLearners = TrainingScheduleLearner::where('schedule_id', $id)
                ->pluck('user_id')
                ->toArray();

            $oldGroups = TrainingScheduleGroup::where('schedule_id', $id)
                ->pluck('group_id')
                ->toArray();

            $schedule = TrainingSchedule::updateOrCreate(
                ['id' => $id],
                [
                    'template_id' => $request->template_id,
                    'title' => $request->title,
                    'slug' => $slug,
                    'room_id' => $request->room_id,
                    'description' => $request->description,
                    'scheduled_on' => $request->scheduled_on,
                    'scheduled_from' => $request->scheduled_from,
                    'scheduled_to' => $request->scheduled_to,
                    'status' => 1,
                    'training_type' => $request->training_type,
                    'scheduled_capacity' => $request->scheduled_capacity ?? 0,
                    'meeting_url' => $request->meeting_url,
                    'is_private' => $request->boolean('is_private') ? 1 : 0,
                    'is_draft' => $request->is_draft,
                    'created_by' => auth()->id(),
                    'left_side_name_title' => $request->input('left_side_name_title'),
                    'right_side_name_title' => $request->input('right_side_name_title'),
                ]
            );

            $this->persistAsarcoCertificateSignatories($schedule, $request);

            if ($request->hasFile('file_name')) {
                foreach ($request->file('file_name') as $file) {
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $fileSize = $file->getSize();
                    $filePath = $file->storeAs(
                        'training_schedule_files',
                        $fileName,
                        'public'
                    );
                    TrainingScheduleFile::create([
                        'training_schedule_id' => $schedule->id,
                        'file_name' => $fileName,
                        'file_path' => $filePath,
                        'file_size' => $fileSize,
                    ]);
                }
            }

            $learnersRaw = array_filter(explode(',', $request->input('learners') ?? ''));

            $learners = [];
            foreach ($learnersRaw as $item) {
                [$itemId, $isRequired] = array_pad(explode(':', $item), 2, 0);
                $parsedId = (int) $itemId;
                if ($parsedId <= 0) continue;

                $learners[] = [
                    'id' => $parsedId,
                    'is_required' => (int) $isRequired,
                ];
            }

            $groupsRaw = array_filter(explode(',', $request->input('groups') ?? ''));

            $groups = [];
            foreach ($groupsRaw as $item) {
                [$itemId, $isRequired] = array_pad(explode(':', $item), 2, 0);
                $parsedId = (int) $itemId;
                if ($parsedId <= 0) continue;

                $groups[] = [
                    'id' => $parsedId,
                    'is_required' => (int) $isRequired,
                ];
            }

            $learnerIds = array_column($learners, 'id');
            $groupIds = array_column($groups, 'id');
            // ------------------------------------------------
            // REMOVED GROUPS
            // ------------------------------------------------
            $removedGroups = array_diff($oldGroups, $groupIds ?: []);

            TrainingScheduleGroup::where('schedule_id', $schedule->id)
                ->whereIn('group_id', $removedGroups)
                ->delete();

            // Delete only REAL group learners
            if (! empty($removedGroups)) {
                TrainingScheduleLearner::where('schedule_id', $schedule->id)
                    ->where('is_via_group', 1)
                    ->whereIn('group_id', $removedGroups)
                    ->delete();
            }

            // ------------------------------------------------
            //  DIRECT LEARNERS CLEANUP — DO NOT DELETE converted learners
            // ------------------------------------------------
            if (! empty($learners)) {

                TrainingScheduleLearner::where('schedule_id', $schedule->id)
                    ->where('is_via_group', 0)
                    ->where('converted_from_group', '!=', 1)
                    ->whereNotIn('user_id', $learnerIds)
                    ->delete();
            } else {

                TrainingScheduleLearner::where('schedule_id', $schedule->id)
                    ->where('is_via_group', 0)
                    ->where('converted_from_group', '!=', 1)
                    ->delete();
            }

            // ------------------------------------------------
            // GROUPS
            // ------------------------------------------------
            if (! empty($groups)) {
                foreach ($groups as $group) {

                    TrainingScheduleGroup::updateOrCreate(
                        [
                            'schedule_id' => $schedule->id,
                            'group_id' => $group['id'],
                        ],
                        [
                            'template_id' => $request->template_id,
                            'is_mandatory_attend' => $group['is_required'],
                        ]
                    );

                    $currentGroupUsers = GroupUser::where('group_id', $group['id'])
                        ->active()
                        ->pluck('user_id')
                        ->toArray();


                    //  When a user is removed from group → convert them to direct learner
                    TrainingScheduleLearner::where('schedule_id', $schedule->id)
                        ->where('is_via_group', 1)
                        ->where('group_id', $group['id'])
                        ->whereNotIn('user_id', $currentGroupUsers)
                        ->update([
                            'is_via_group' => 0,
                            'group_id' => null,
                            'is_mandatory_attend' => $group['is_required'],
                            'converted_from_group' => 1,   //  CHANGED
                        ]);


                    foreach ($currentGroupUsers as $userId) {
                        $learner = TrainingScheduleLearner::firstOrCreate(
                            [
                                'schedule_id' => $schedule->id,
                                'user_id' => $userId,
                            ],
                            [
                                'template_id' => $request->template_id,
                                'invited_by' => auth()->id(),
                                'is_self_enrolled' => 0,
                                'is_via_group' => 1,
                                'invitation_status' => $group['is_required'] ? 2 : 1,
                                'attendance_status' => 1,
                                'group_id' => $group['id'],

                            ]
                        );

                        // Existing learner was previously removed
                        if ($learner->invitation_status == 3 ||  $learner->attendance_status == 3) {
                            $learner->invitation_status = $user['is_required'] ? 2 : 1;
                            $learner->attendance_status = 1;
                        }

                        $learner->group_id = $group['id'];
                        $learner->is_mandatory_attend = $group['is_required'];
                        if ($group['is_required'] && $learner->invitation_status == '1') {
                            $learner->invitation_status = 2; // accepted
                        }
                        $learner->save();
                    }
                }
            }

            // ------------------------------------------------
            // DIRECT LEARNERS
            // ------------------------------------------------
            if (! empty($learners)) {
                foreach ($learners as $user) {

                    $learner = TrainingScheduleLearner::firstOrCreate(
                        [
                            'schedule_id' => $schedule->id,
                            'user_id' => $user['id'],
                        ],
                        [
                            'template_id' => $request->template_id,
                            'invited_by' => auth()->id(),
                            'is_self_enrolled' => 0,
                            'is_via_group' => 0,
                            'group_id' => null,
                            'invitation_status' => $user['is_required'] ? 2 : 1,
                            'attendance_status' => 1,
                            'converted_from_group' => 0,   // 🔥 CHANGED
                        ]
                    );

                    $learner->group_id = null;
                    $learner->is_mandatory_attend = $user['is_required'] ?? 0;
                    if ($user['is_required'] && $learner->invitation_status == '1') {
                        $learner->invitation_status = 2; // accepted
                    }
                    $learner->save();
                }
            }

            $oldInstructors = $schedule->instructors()->pluck('users.id')->toArray();

            //store instructors
            $schedule->instructors()->sync($request->instructors);
            DB::commit();

            $newInstructors = $schedule->instructors()->pluck('users.id')->toArray();

            $addedInstructors = array_diff($newInstructors, $oldInstructors);

            $newLearners = TrainingScheduleLearner::where('schedule_id', $schedule->id)
                ->pluck('user_id')
                ->toArray();

            $addedLearners = array_diff($newLearners, $oldLearners);


            if ($schedule->is_draft != 1) {
                /*  Send emails to newly added learners */
                foreach ($addedLearners as $userId) {
                    SendTrainingInvitationEmail::dispatch($userId, $schedule->id);

                    /****************** Notification *******************/
                    $notify_users = collect($addedLearners)
                        ->map(fn($id) => ['user_id' => $id])
                        ->toArray();

                    sendMultiRoleNotification(
                        [7],
                        19,
                        [
                            'training_name' => $schedule->title,
                        ],
                        'my.class.schedule',
                        [],
                        $notify_users,
                        [],
                        auth()->id()
                    );
                }

                foreach ($addedInstructors as $userId) {
                    SendTrainingInvitationEmail::dispatch($userId, $schedule->id);

                    $notify_users = collect($addedInstructors)
                        ->map(fn($id) => ['user_id' => $id])
                        ->toArray();

                    sendMultiRoleNotification(
                        [7],
                        19,
                        [
                            'training_name' => $schedule->title,
                        ],
                        'my.class.schedule',
                        [],
                        $notify_users,
                        [],
                        auth()->id()
                    );
                }

                /* Re-notify all invited learners/instructors if the user confirmed on the popup. */
                $shouldNotify = (int) $request->input('notify_learners', 0) === 1;
                if ($shouldNotify) {
                    $reNotifyLearnerIds = collect($newLearners)->diff($addedLearners);
                    $reNotifyInstructors = collect($newInstructors)->diff($addedInstructors);

                    $reNotifyLearnerStatuses = TrainingScheduleLearner::where('schedule_id', $schedule->id)
                        ->whereIn('user_id', $reNotifyLearnerIds)
                        ->pluck('invitation_status', 'user_id');

                    $notifiedLearnerIds = collect();

                    foreach ($reNotifyLearnerIds as $userId) {
                        $status = (int) ($reNotifyLearnerStatuses[$userId] ?? 1);

                        // Rejected: don't re-notify.
                        if ($status === 3) {
                            continue;
                        }

                        // Accepted: notify without Accept/Reject buttons; pending: notify as-is.
                        SendTrainingInvitationEmail::dispatch($userId, $schedule->id, $status === 2);
                        $notifiedLearnerIds->push($userId);
                    }

                    foreach ($reNotifyInstructors as $userId) {
                        SendTrainingInvitationEmail::dispatch($userId, $schedule->id);
                    }

                    $notifyUsers = $notifiedLearnerIds->merge($reNotifyInstructors)
                        ->unique()
                        ->map(fn ($id) => ['user_id' => $id])
                        ->values()
                        ->toArray();

                    if (! empty($notifyUsers)) {
                        sendMultiRoleNotification(
                            [7],
                            19,
                            [
                                'training_name' => $schedule->title,
                            ],
                            'my.class.schedule',
                            [],
                            $notifyUsers,
                            [],
                            auth()->id()
                        );
                    }
                }
            }

            $successMessage = 'Class schedule updated successfully.';

            $schedule = $schedule->fresh();
            $updatedSchedules = $schedule->belongsToRecurringSeries()
                ? $schedule->seriesSchedules()
                : collect([$schedule]);

            $createdScheduleUrls = $updatedSchedules
                ->filter(fn ($item) => ! empty($item->slug))
                ->map(fn ($item) => [
                    'title' => $item->title,
                    'url' => url('/class/' . $item->slug),
                    'scheduled_on' => $item->scheduled_on
                        ? date('M d, Y', strtotime($item->scheduled_on))
                        : '',
                ])
                ->values()
                ->all();

            return redirect()->route('class_schedule.index')
                ->with('success', $successMessage)
                ->with('created_schedule_urls', $createdScheduleUrls)
                ->with('schedule_urls_popup_title', count($createdScheduleUrls) > 1 ? 'Schedules Updated' : 'Schedule Updated');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            DB::rollBack();

            return redirect()->route('class_schedule.index')
                ->with('error', 'Error: ' . $e->getMessage());
        }
    }


    public function deleteFile($id)
    {
        $file = TrainingScheduleFile::find($id);

        if (!$file) {
            return response()->json(['status' => false]);
        }

        if ($file->file_path && Storage::disk('public')->exists($file->file_path)) {
            Storage::disk('public')->delete($file->file_path);
        }

        $file->delete();

        return response()->json(['status' => true, 'message' => 'File deleted successfully']);
    }



    public function isDeletable($id)
    {
        // $training = TrainingSchedule::findOrFail($id);

        // Example condition: If learners already assigned, do not delete
        $hasLearners = TrainingScheduleLearner::where('schedule_id', $id)->where('invitation_status', 2)->exists();
        if ($hasLearners) {
            return response()->json([
                'is_deletable' => false,
                'message' => 'Training cannot be deleted because learners have already accepted invitation.',
            ]);
        }

        return response()->json([
            'is_deletable' => true,
            'message' => 'Do you really want to delete this training?',
        ]);
    }

    /**
     * Whether a schedule (or its recurring series) may be opened in the edit form.
     */
    public function isEditable($id)
    {
        $training = TrainingSchedule::find($id);
        if (! $training) {
            return response()->json([
                'is_editable' => false,
                'message' => 'Class schedule not found.',
            ]);
        }

        if ($training->isRecurringMeetingsSeries() && $training->isRecurringSeriesEditBlocked()) {
            return response()->json([
                'is_editable' => false,
                'message' => 'This recurring schedule cannot be edited because one or more learners have already been marked present in this series.',
            ]);
        }

        $editId = $training->isRecurringMeetingsSeries()
            ? $training->resolveMasterSchedule()->id
            : $training->id;

        return response()->json([
            'is_editable' => true,
            'message' => 'Editable',
            'edit_url' => route('class_schedule.edit', $editId),
        ]);
    }

    public function destroy($id)
    {
        $this->hardDeleteSchedule($id);

        return response()->json(['success' => true, 'message' => 'Training deleted successfully.']);
    }

    public function cancel($id)
    {
        $training = TrainingSchedule::findOrFail($id);
        $training->status = 4; // Cancelled
        $training->save();
        $status = 'cancel';
        $userEmail = auth()->user()->email;
        TrainingStatusUpdateJob::dispatch($id, $status, $userEmail);

        return response()->json(['success' => true, 'message' => 'Training cancelled successfully.']);
    }

    /**
     * Preview HTML for series cancel/delete confirmation popups.
     */
    public function seriesActionPreview(Request $request, $id)
    {
        $action = $request->query('action', 'cancel');
        if (!in_array($action, ['cancel', 'delete'], true)) {
            return response()->json(['success' => false, 'message' => 'Invalid action.'], 422);
        }

        $training = TrainingSchedule::findOrFail($id);
        if (!(int) $training->is_recurring && !$training->parent_schedule_id) {
            return response()->json(['success' => false, 'message' => 'Not a recurring schedule.'], 404);
        }

        $buckets = $this->resolveSeriesBuckets($training);
        $listMeetings = $action === 'delete' ? $buckets['deleteTargets'] : $buckets['cancelTargets'];

        $html = view('training.partials.series_action_preview', [
            'action' => $action,
            'completedCount' => $buckets['completed']->count(),
            'acceptedBlockedCount' => $buckets['acceptedBlocked']->count(),
            'completedMeetings' => $buckets['completed'],
            'acceptedBlockedMeetings' => $buckets['acceptedBlocked'],
            'meetings' => $listMeetings,
        ])->render();

        return response()->json([
            'success' => true,
            'action' => $action,
            'html' => $html,
            'completed_count' => $buckets['completed']->count(),
            'accepted_blocked_count' => $buckets['acceptedBlocked']->count(),
            'target_count' => $listMeetings->count(),
        ]);
    }

    /**
     * Cancel all non-completed meetings in a recurring series.
     */
    public function cancelSeries($id)
    {
        $training = TrainingSchedule::findOrFail($id);
        if (!(int) $training->is_recurring && !$training->parent_schedule_id) {
            return response()->json(['success' => false, 'message' => 'Not a recurring schedule.'], 404);
        }

        $buckets = $this->resolveSeriesBuckets($training);
        $userEmail = auth()->user()->email;

        foreach ($buckets['cancelTargets'] as $meeting) {
            $meeting->status = 4;
            $meeting->save();
            TrainingStatusUpdateJob::dispatch($meeting->id, 'cancel', $userEmail);
        }

        return response()->json([
            'success' => true,
            'message' => 'Recurring schedule cancelled successfully.',
            'cancelled_count' => $buckets['cancelTargets']->count(),
        ]);
    }

    /**
     * Hard-delete deletable meetings in a recurring series (keep completed + accepted-blocked).
     */
    public function deleteSeries($id)
    {
        $training = TrainingSchedule::findOrFail($id);
        if (!(int) $training->is_recurring && !$training->parent_schedule_id) {
            return response()->json(['success' => false, 'message' => 'Not a recurring schedule.'], 404);
        }

        $buckets = $this->resolveSeriesBuckets($training);
        $master = $training->resolveMasterSchedule();
        $masterId = $master->id;
        $masterWasTarget = $buckets['deleteTargets']->contains('id', $masterId);

        $recurrenceFields = [
            'recurrence_pattern' => $master->recurrence_pattern,
            'recurrence_interval' => $master->recurrence_interval,
            'recurrence_days' => $master->recurrence_days,
            'recurrence_monthly_option' => $master->recurrence_monthly_option,
            'recurrence_yearly_month_day' => $master->recurrence_yearly_month_day,
            'recurrence_end_date' => $master->recurrence_end_date,
            'recurrence_certificate_mode' => $master->recurrence_certificate_mode,
            'carry_learners' => $master->carry_learners,
        ];

        $deletedCount = 0;
        DB::transaction(function () use ($buckets, $masterId, $masterWasTarget, $recurrenceFields, &$deletedCount) {
            foreach ($buckets['deleteTargets'] as $meeting) {
                $this->hardDeleteSchedule($meeting->id);
                $deletedCount++;
            }

            if (!$masterWasTarget) {
                return;
            }

            /* Former children still pointing at the deleted master */
            $remaining = TrainingSchedule::where('parent_schedule_id', $masterId)
                ->orderBy('scheduled_on')
                ->orderBy('id')
                ->get();

            if ($remaining->isEmpty()) {
                return;
            }

            $newMaster = $remaining->first();
            $newMaster->is_recurring = 1;
            $newMaster->parent_schedule_id = null;
            $newMaster->recurrence_pattern = $recurrenceFields['recurrence_pattern'];
            $newMaster->recurrence_interval = $recurrenceFields['recurrence_interval'];
            $newMaster->recurrence_days = $recurrenceFields['recurrence_days'];
            $newMaster->recurrence_monthly_option = $recurrenceFields['recurrence_monthly_option'];
            $newMaster->recurrence_yearly_month_day = $recurrenceFields['recurrence_yearly_month_day'];
            $newMaster->recurrence_end_date = $recurrenceFields['recurrence_end_date'];
            $newMaster->recurrence_certificate_mode = $recurrenceFields['recurrence_certificate_mode'];
            $newMaster->carry_learners = $recurrenceFields['carry_learners'];
            $newMaster->save();

            TrainingSchedule::where('parent_schedule_id', $masterId)
                ->where('id', '!=', $newMaster->id)
                ->update(['parent_schedule_id' => $newMaster->id]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Recurring schedule deleted successfully.',
            'deleted_count' => $deletedCount,
        ]);
    }

    public function exportTrainingLearners(Request $request)
    {
        $id = $request->get('schedule_id');
        $training = TrainingSchedule::with([
            'template.training_types',
            'location.parentLocation',
            'creator',
            'instructors',
        ])->findOrFail($id);

        if (!$training->isVisibleTo()) {
            return redirect_unauthorized_schedule();
        }

        $filename = 'scheduletraininglearners-' . date('dmY') . '.xlsx';

        $applyLearnerFilters = function ($query) use ($request, $training) {
            return $query
                ->when($request->input('filter_status'), function ($query) use ($request) {
                    $query->whereIn('invitation_status', $request->input('filter_status'));
                })
                ->when($request->input('name'), function ($query) use ($request) {
                    $query->where(function ($nameQuery) use ($request) {
                        $name = $request->name;
                        $nameQuery->whereRelation('learners', 'name', 'LIKE', '%' . $name . '%')
                            ->orWhereRelation('learners', 'email', 'LIKE', '%' . $name . '%');
                    });
                })
                ->when($request->input('filter_group'), function ($query) use ($request) {
                    $query->whereRelation('group', 'id', $request->filter_group);
                })
                ->when(
                    $request->filled('filter_signature') && in_array($request->filter_signature, ['signed', 'pending'], true),
                    function ($query) use ($request, $training) {
                        $bulkRosterSigned = !empty($training->is_bulk_signature) && !empty($training->bulk_signature_image);

                        if ($request->filter_signature === 'signed') {
                            if (!$bulkRosterSigned) {
                                $query->whereNotNull('signature_image');
                            }
                        } else {
                            if ($bulkRosterSigned) {
                                $query->whereRaw('1 = 0');
                            } else {
                                $query->whereNull('signature_image');
                            }
                        }
                    }
                );
        };

        $isRecurring = (int) $training->is_recurring === 1 || !empty($training->parent_schedule_id);

        if ($isRecurring) {
            $series = $training->seriesSchedules()->load([
                'template.training_types',
                'location.parentLocation',
                'creator',
                'instructors',
            ])->filter(fn ($meeting) => $meeting->isVisibleTo())->values();

            $current = $series->firstWhere('id', (int) $id) ?? $training;
            $others = $series->where('id', '!=', $current->id)
                ->sortBy([
                    ['scheduled_on', 'asc'],
                    ['id', 'asc'],
                ])
                ->values();
            $orderedMeetings = collect([$current])->merge($others)->values();

            $learnersByScheduleId = [];
            foreach ($orderedMeetings as $meeting) {
                $learnersByScheduleId[$meeting->id] = $applyLearnerFilters(
                    TrainingScheduleLearner::where('schedule_id', $meeting->id)
                )->with(['learners', 'group', 'attendanceTakenBy'])->get();
            }

            return Excel::download(
                new RecurringSeriesTrainingExport($orderedMeetings, $learnersByScheduleId),
                $filename
            );
        }

        $learners = $applyLearnerFilters(
            TrainingScheduleLearner::where('schedule_id', $id)
        )->with(['learners', 'group'])->get();

        return Excel::download(new SingleTrainingExport($learners, $training), $filename);
    }

    public function downloadIcs(Request $request, $scheduleId)
    {
        $schedule = TrainingSchedule::with(['location.parentLocation', 'parentSchedule'])
            ->findOrFail($scheduleId);

        $scope = $request->query('scope', 'single');
        $includeSeries = $scope === 'series' && $schedule->shouldIncludeSeriesInCalendar();

        if ($includeSeries) {
            $icsContent = TrainingSchedule::buildIcsContent($schedule->seriesSchedules());
            $filename = 'training-series.ics';
        } else {
            $icsContent = TrainingSchedule::buildIcsContent(collect([$schedule]));
            $filename = 'training.ics';
        }

        return response($icsContent)
            ->header('Content-Type', 'text/calendar; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function sendTrainingReminder(Request $request)
    {
        try {
            $training = TrainingSchedule::with(['template.training_types', 'location.parentLocation', 'creator:id,name'])->find($request->training_id);

            $learner = User::find($request->learner_id);
            $data = [
                'name' => $learner->name,
                'meeting_title' => $training->title ?? 'NULL',
                'host_name' => $training->creator->name,

                'class_detail' => $training->template->title  . ' -> ' . $training->template->training_types->title,
                'location_detail' => $training->training_type == 1 ? $training->meeting_url : $training->location?->parentLocation?->title  . ' -> ' .  $training->location?->title,
                'date' => date('M d, Y', strtotime($training->scheduled_on)),
                'start_time' => date('h:i A', strtotime($training->scheduled_from)),
                'end_time' => date('h:i A', strtotime($training->scheduled_to)),
                'meeting_detail' => $training->description,
                'classes_in_series' => generate_classes_in_series($training->id, $training->id),
            ];
            $to = [$learner->email];
            $subject = getemailnotification(27)->email_subject;
            $htmlContent = view('emails.before_due_date_email', ['data' => $data])->render();
            $sendGrid = new SendGridService;
            $data = [
                'training_name' => $training->title,
                'due_date' => $training->scheduled_on,
                'route' => 'class_schedule.show:' . $training->id,
            ];

            $notify_user = [
                ['user_id' => $learner->id]
            ];

            sendMultiRoleNotification(
                [7],
                22,
                [
                    'training_name' => $data['training_name'],
                    'due_date' => $data['due_date'],
                ],
                $data['route'],
                [],
                $notify_user,
                [],
                $training->creator->id
            );

            if (getemailnotification(27)->email_status == 1) {
                GeneralCronJob::dispatch($to, $subject, $htmlContent);

                return response()->json(['success' => true, 'message' => 'Reminder email sent successfully.']);
            }
        } catch (Exception $e) {
            log::error('Error sending reminder email: ' . $e->getMessage());

            return response()->json(['success' => false, 'message' => 'Failed to send reminder email.'], 500);
        }
    }

    public function attendance_and_files_update(Request $request)
    {

        try {
            // Validation
            $validated = $request->validate([
                'record_id' => 'required|exists:training_schedule_learners,id',
                'files.*' => 'nullable|file|max:10240|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,mp4,heic,heif,svg',
                'certificate_file' => 'nullable|file|max:10240|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,mp4,heic,heif',
                'status' => 'nullable|in:2,3', // Present=2, Absent=3
                'issue_date' => 'nullable|date',
                'expiry_date' => 'nullable|date',
                'signature' => 'nullable|string',
            ], [
                'files.*.mimes' => 'Each file must be a valid document or image and not exceed 10MB.',
            ]);

            $learnerSchedule = TrainingScheduleLearner::findOrFail($validated['record_id']);
            $training = TrainingSchedule::findOrFail($learnerSchedule->schedule_id);
            $disk = 'public';
            $documentData = [];

            // ================= File Uploads =================
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $path = $file->store('uploads/learner_documents', $disk);
                    $documentData[] = [
                        'name' => $file->getClientOriginalName(),
                        'size' => $file->getSize(),
                        'mime_type' => $file->getMimeType(),
                        'path' => $path,
                    ];
                }
            }
            // ================= Certificate Handling =================
            /* Manual upload only — never reuse type 4 (Schedule MSHA) or type 6 (ASARCO)
               rows. firstOrNew(user_id, training_id) previously found the MSHA certificate
               and overwrote its PDF/type when a manual certificate was saved afterward. */
            if ($request->hasFile('certificate_file') || $request->filled('existing_certificate_file')) {

                $certificate = TaskTrainingCertificate::where('user_id', $learnerSchedule->user_id)
                    ->where('training_id', $learnerSchedule->schedule_id)
                    ->whereIn('type', [1, 2, 3, 5])
                    ->first();

                if (!$certificate) {
                    $certificate = new TaskTrainingCertificate([
                        'user_id' => $learnerSchedule->user_id,
                        'training_id' => $learnerSchedule->schedule_id,
                    ]);
                }

                // CASE 1: New file uploaded
                if ($request->hasFile('certificate_file')) {

                    if ($certificate->exists && $certificate->file_path) {
                        Storage::disk($disk)->delete($certificate->file_path);
                    }

                    $certificate->file_path = $request->file('certificate_file')
                        ->store('uploads/learner_certificates', $disk);

                    $certificate->title = 'Cert-' . time() . ($request->expiry_date ? '-exp' . $request->expiry_date : '-expnever') . '.' . $request->file('certificate_file')->getClientOriginalExtension();

                    $certificate->created_by = auth()->id();
                }

                // CASE 2: Existing filename only (do nothing with file)
                elseif ($request->filled('existing_certificate_file')) {
                    // intentionally left empty
                }

                // CASE 3: No file data (do nothing)

                // Dates (apply in all cases)
                if ($request->filled('issue_date')) {
                    $certificate->issue_date = $request->issue_date;
                }

                if ($request->filled('expiry_date')) {
                    $certificate->expiry_date = $request->expiry_date;
                }

                // Save only if something changed
                // if ($certificate->isDirty()) {
                $certificate->type = $request->type;
                $certificate->template_id = $learnerSchedule->schedule->template_id;
                $certificate->status = $request->cert_status;
                $certificate->save();
                // }
            }

            // ================= Signature =================
            if ($request->signature) {
                $image = explode(',', $request->signature)[1];
                $imageName = 'signature_' . time() . '.png';
                Storage::disk($disk)->put('signatures/' . $imageName, base64_decode($image));
                $learnerSchedule->signature_image = 'signatures/' . $imageName;
            } else {
                // delete file if exists
                if ($learnerSchedule->signature_image) {
                    Storage::disk($disk)->delete($learnerSchedule->signature_image);
                }
                $learnerSchedule->signature_image = null;
            }

            // ================= Attendance Status =================
            if ($request->filled('status')) {
                $status = $request->input('status');
                $learnerSchedule->attendance_status = $status;
                $learnerSchedule->attendance_taken_by = auth()->user()->id;
                $statusString = $status == 2 ? 'Present' : ($status == 3 ? 'Absent' : 'Updated');
            }

            if ($status == 3) {

                // Delete learner documents
                $existingDocuments = $learnerSchedule->documents ?? [];

                foreach ($existingDocuments as $doc) {
                    if (!empty($doc['path'])) {
                        Storage::disk($disk)->delete($doc['path']);
                    }
                }

                $learnerSchedule->documents = json_encode([]);

                // Delete manual certificate file(s) only — leave MSHA (4) / ASARCO (6) intact
                $manualCertificates = TaskTrainingCertificate::where('user_id', $learnerSchedule->user_id)
                    ->where('training_id', $learnerSchedule->schedule_id)
                    ->whereIn('type', [1, 2, 3, 5])
                    ->get();

                foreach ($manualCertificates as $certificate) {
                    if (!empty($certificate->file_path)) {
                        Storage::disk($disk)->delete($certificate->file_path);
                    }
                    $certificate->delete();
                }

                // Delete signature
                if ($learnerSchedule->signature_image) {
                    Storage::disk($disk)->delete($learnerSchedule->signature_image);
                    $learnerSchedule->signature_image = null;
                }
            }

            // ================= Merge Documents =================
            $existingDocuments = $learnerSchedule->documents ?? '[]';
            $keep = $request->input('existing_files', []); // paths to keep

            // Delete removed files
            foreach ($existingDocuments as $doc) {
                if (! in_array($doc['path'], $keep)) {
                    Storage::disk($disk)->delete($doc['path'] ?? '');
                }
            }

            // Final docs = kept + new uploads
            $learnerSchedule->documents = json_encode(array_merge(
                array_filter($existingDocuments, fn($d) => in_array($d['path'], $keep)),
                $documentData
            ));
            $learnerSchedule->save();

            // ================= Final Count (Optional) =================
            $final_count = TrainingScheduleLearner::where('schedule_id', $learnerSchedule->schedule_id)
                // ->where('is_self_enrolled', 0)
                // ->where('invitation_status', 2)
                ->whereNotIn('invitation_status', [3])
                ->whereNotIn('attendance_status', [2, 3])
                ->count();

            $total_learners_count = $training->learners()->where('attendance_status', '!=', '3')->where('invitation_status', '!=', '3')->count();

            $doc_count = TaskTrainingCertificate::where('training_id', $training->id)->count();

            $pending_sign_count = TrainingScheduleLearner::where('schedule_id', $learnerSchedule->schedule_id)
                ->whereNotIn('invitation_status', [3])
                ->whereNotIn('attendance_status', [3])
                ->whereNull('signature_image')
                ->count();

            $certCounts = $this->pendingCertificateCounts($training);

            return response()->json([
                'message' => isset($statusString) ? "Attendance successfully marked as {$statusString}." : 'Files updated successfully.',
                'status_code' => 200,
                'final_count' => $final_count,
                'pending_sign_count' => $pending_sign_count,
                'pending_doc_count' => $certCounts['pending_doc_count'],
                'pending_msha_count' => $certCounts['pending_msha_count'],
            ], 200);
        } catch (ValidationException $e) {
            // dd($e);
            return response()->json(['message' => 'Validation Failed', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            dd($e);

            return response()->json(['message' => 'A server error occurred during the update.'], 500);
        }
    }

    public function markAllPresent(Request $request, $scheduleId)
    {
        try {
            $training = TrainingSchedule::findOrFail($scheduleId);

            if (in_array($training->status, [4, 5])) {
                return response()->json(['message' => 'Cannot mark attendance for a completed or cancelled training.'], 422);
            }

            $updated = TrainingScheduleLearner::where('schedule_id', $scheduleId)
                ->where('invitation_status', 2)
                ->where('attendance_status', '!=', 2)
                ->update([
                    'attendance_status' => 2,
                    'attendance_taken_by' => auth()->id(),
                ]);

            $present_count = TrainingScheduleLearner::where('schedule_id', $scheduleId)
                ->whereNotIn('invitation_status', [3])
                ->where('attendance_status', 2)
                ->count();

            $absent_count = TrainingScheduleLearner::where('schedule_id', $scheduleId)
                ->whereNotIn('invitation_status', [3])
                ->where('attendance_status', 3)
                ->count();

            $pending_attendance_count = TrainingScheduleLearner::where('schedule_id', $scheduleId)
                ->whereNotIn('invitation_status', [3])
                ->where('attendance_status', 1)
                ->count();

            $total = $present_count + $absent_count + $pending_attendance_count;
            $attendance_rate = $total > 0 ? round(($present_count / $total) * 100) : 0;

            return response()->json([
                'message' => "{$updated} learner(s) marked as Present.",
                'status_code' => 200,
                'present_count' => $present_count,
                'absent_count' => $absent_count,
                'pending_attendance_count' => $pending_attendance_count,
                'attendance_rate' => $attendance_rate,
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'A server error occurred.'], 500);
        }
    }

    public function updateLearnerStatus(Request $request, $recordId)
    {
        // return response()->json(['message' => 'marked']);

        $request->validate([
            'action' => 'required|in:accept,reject',
        ]);

        $action = $request->input('action');

        try {
            $learnerRecord = TrainingScheduleLearner::findOrFail($recordId);

            // Capture learner name before any deletion so it remains available for notifications
            $learnerUser = User::find($learnerRecord->user_id);
            $learnerName = $learnerUser?->name ?? '-';

            if ($action === 'accept') {
                $newStatus = 2;
                $message = 'Learner successfully accepted for training.';
                $learnerRecord->invitation_status = $newStatus;
                $learnerRecord->save();
            } else {
                $newStatus = 3;
                $message = 'Learner successfully removed from training.';
                $learnerRecord->delete();
            }

            $training = TrainingSchedule::findOrFail($learnerRecord->schedule_id);

            if ($action === 'reject') {
                $waitlistSchedule = $training->resolveWaitlistSchedule();
                $seriesIds = $training->belongsToRecurringSeries()
                    ? $training->seriesSchedules()->pluck('id')->all()
                    : [$training->id];

                // Remove the learner from the series/shared waiting list (and any legacy per-day rows)
                TrainingScheduleWaitingList::where('user_id', $learnerRecord->user_id)
                    ->where(function ($query) use ($waitlistSchedule, $seriesIds) {
                        $query->where('schedule_id', $waitlistSchedule->id)
                            ->orWhereIn('schedule_id', $seriesIds);
                    })
                    ->delete();

                // Resequence remaining waiting list positions after the removal
                $this->resequenceWaitingList($waitlistSchedule->id);

                // Auto-promote the next waiting list learner(s) into the freed seat
                // (series promotion enrolls them across the full series)
                $this->promoteWaitingListLearners($training);
            }

            $data = [
                'training_name' => $training->title,
                'date' => Carbon::parse($training->scheduled_on)->format('d F Y'),
                'start_time' => Carbon::parse($training->scheduled_from)->format('h:i a'),
                'end_time' => Carbon::parse($training->scheduled_to)->format('h:i a'),
                'host_name' => $training->creator->name,
                'learner_name' => $learnerName,
                'learner_id' => $learnerRecord->user_id,
                'route' => 'class_schedule.show:' . $training->id,
            ];

            if ($newStatus == 2) {

                /*-------------------------------------------------
                ****************** Notification ******************
                -------------------------------------------------*/
                if (auth()->user()->id == $learnerRecord->user_id) {
                    //normal accepted notification
                    sendMultiRoleNotification(
                        [3, 4, 5],
                        17,
                        [
                            'learner_name' => $data['learner_name'],
                            'training_name' => $data['training_name'],
                        ],
                        $data['route'],
                        [],
                        [],
                        [],
                        auth()->id()
                    );
                } else {
                    //on behalf accepted notification
                    sendMultiRoleNotification(
                        [3, 4, 5],
                        20,
                        [
                            'learner_name' => $data['learner_name'],
                            'training_name' => $data['training_name'],
                            'created_by' => auth()->user()->name,
                        ],
                        $data['route'],
                        [],
                        [],
                        [],
                        auth()->id()
                    );
                }
            } else {

                /*-------------------------------------------------
                ****************** Notification ******************
                -------------------------------------------------*/
                if (auth()->user()->id == $learnerRecord->user_id) {
                    //normal rejected notification
                    sendMultiRoleNotification(
                        [3, 4, 5],
                        18,
                        [
                            'learner_name' => $data['learner_name'],
                            'training_name' => $data['training_name'],
                        ],
                        $data['route'],
                        [],
                        [],
                        [],
                        auth()->id()
                    );
                } else {
                    //on behalf rejected notification
                    sendMultiRoleNotification(
                        [3, 4, 5],
                        21,
                        [
                            'learner_name' => $data['learner_name'],
                            'training_name' => $data['training_name'],
                            'created_by' => auth()->user()->name,
                        ],
                        $data['route'],
                        [],
                        [],
                        [],
                        auth()->id()
                    );
                }
            }

            return response()->json(['message' => $message]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred while processing the request.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    public function updateLearnerStatusFromEmail($token)
    {
        try {
            // Decrypt token
            $data = Crypt::decrypt($token);

            $recordId  = $data['recordId'];
            $action    = $data['action'];
            $userId    = $data['user_id'];

            // Validate action
            if (!in_array($action, ['accept', 'reject'])) {
                abort(400, 'Invalid action.');
            }

            // Auth check
            // if (auth()->id() != $userId) {
            //     abort(403, 'Unauthorized access.');
            // }

            $learnerRecord = TrainingScheduleLearner::findOrFail($recordId);

            // Double check
            // if ($learnerRecord->user_id != auth()->id()) {
            //     abort(403);
            // }

            // Check if already responded
            if (in_array($learnerRecord->invitation_status, [2, 3])) {
                return redirect()
                    ->route('class_schedule.show', $learnerRecord->schedule_id)
                    ->with('success', 'You have already responded to this training.');
            }

            // Check training status
            $training = TrainingSchedule::findOrFail($learnerRecord->schedule_id);

            // If training is completed or cancelled, do not allow response
            if (in_array($training->status, [4, 5])) {
                return redirect()
                    ->route('class_schedule.show', $training->id)
                    ->with('error', 'This training is already completed or cancelled.');
            }

            // Update status
            $newStatus = $action === 'accept' ? 2 : 3;

            $learnerRecord->update([
                'invitation_status' => $newStatus
            ]);

            $training_invite = $training->learners()->where('user_id', $learnerRecord->user_id)->first();
            $data = [
                'training_name' => $training->title,
                'date' => Carbon::parse($training->scheduled_on)->format('d F Y'),
                'start_time' => Carbon::parse($training->scheduled_from)->format('h:i a'),
                'end_time' => Carbon::parse($training->scheduled_to)->format('h:i a'),
                'host_name' => $training->creator->name,
                'learner_name' => $training_invite->name ?? '-',
                'learner_id' => $training_invite->id ?? '-',
                'route' => 'class_schedule.show:' . $training->id,
            ];

            if ($newStatus == 2) {

                /*-------------------------------------------------
                ****************** Notification ******************
                -------------------------------------------------*/
                if (auth()->user()->id == $learnerRecord->user_id) {

                    sendMultiRoleNotification(
                        [3, 4, 5],
                        17,
                        [
                            'learner_name' => $data['learner_name'],
                            'training_name' => $data['training_name'],
                        ],
                        $data['route'],
                        [],
                        [],
                        [],
                        auth()->id()
                    );
                } else {
                    sendMultiRoleNotification(
                        [3, 4, 5],
                        20,
                        [
                            'learner_name' => $data['learner_name'],
                            'training_name' => $data['training_name'],
                            'created_by' => auth()->user()->name,
                        ],
                        $data['route'],
                        [],
                        [],
                        [],
                        auth()->id()
                    );
                }
            } else {

                /*-------------------------------------------------
                ****************** Notification ******************
                -------------------------------------------------*/
                if (auth()->user()->id == $learnerRecord->user_id) {
                    sendMultiRoleNotification(
                        [3, 4, 5],
                        18,
                        [
                            'learner_name' => $data['learner_name'],
                            'training_name' => $data['training_name'],
                        ],
                        $data['route'],
                        [],
                        [],
                        [],
                        auth()->id()
                    );
                } else {
                    sendMultiRoleNotification(
                        [3, 4, 5],
                        21,
                        [
                            'learner_name' => $data['learner_name'],
                            'training_name' => $data['training_name'],
                            'created_by' => auth()->user()->name,
                        ],
                        $data['route'],
                        [],
                        [],
                        [],
                        auth()->id()
                    );
                }
            }

            // (Optional) You can plug your notification logic here
            return redirect()
                ->route('class_schedule.show', $training->id)
                ->with('success', $action === 'accept'
                    ? 'Training accepted successfully.'
                    : 'Training rejected successfully.');
        } catch (DecryptException $e) {
            abort(403, 'Invalid or tampered link.');
        } catch (\Exception $e) {
            abort(500, 'Something went wrong.');
        }
    }

    public function updateTrainingSchedule(Request $request, $id, $status)
    {
        // try{

        $training = TrainingSchedule::with(['template', 'parentSchedule'])->find($id);
        if ($status == 'completed') {
            /* Server-side guard (mirrors the Complete Training UI checks) so a schedule can't be
               completed while required certificates / MSHA forms are still missing. Signature and
               attendance rules are unchanged: roster (bulk signature) upload waives per-learner signs. */
            $finalCount = TrainingScheduleLearner::where('schedule_id', $id)
                ->whereNotIn('invitation_status', [3])
                ->whereNotIn('attendance_status', [2, 3])
                ->count();
            $pendingSignCount = TrainingScheduleLearner::where('schedule_id', $id)
                ->whereNotIn('invitation_status', [3])
                ->whereNotIn('attendance_status', [3])
                ->whereNull('signature_image')
                ->count();
            $certCounts = $this->pendingCertificateCounts($training);

            $blocked = $finalCount > 0
                || $certCounts['pending_doc_count'] > 0
                || $certCounts['pending_msha_count'] > 0
                || ($pendingSignCount > 0 && ! $training->is_bulk_signature);

            if ($blocked) {
                return redirect()->back()->with('error', 'This training cannot be completed yet. Please ensure attendance, required certificates, MSHA 5000-23 forms and signatures are recorded for all learners.');
            }

            /* Last meeting of a recurring series can only be completed once every earlier meeting is done. */
            if ($this->pendingPastMeetingsCount($training) > 0) {
                return redirect()->back()->with('error', 'Please complete all meetings in the recurring series, as learner certificates can only be generated after all connected meetings have been completed.');
            }

            if ($training->shouldCollectAsarcoSignatoriesOnComplete()) {
                $this->validateAsarcoSignatoriesOnComplete($request, $training);
                $this->persistAsarcoSignatoriesOnComplete($request, $training);
                $training->refresh();
            }

            $userEmail = auth()->user()->email;
            TrainingStatusUpdateJob::dispatch($id, $status, $userEmail);
            $selectedLearnerIds = $request->input('selected_learner_ids', null);
            GenerateAsarcoScheduleCertificateJob::dispatch($id, $selectedLearnerIds, auth()->id());
            $training->status = '5';
        } else {
            $training->status = '4';
            $userEmail = auth()->user()->email;
            TrainingStatusUpdateJob::dispatch($id, $status, $userEmail);
        }
        $training->update();

        return redirect()->back()->with('success', 'Training Status Updated Successfully');
        // }
        // catch (Exception $e) {
        //     return redirect()->back()->with('error', 'Failed to Update');
        // }
    }


    public function loadLearners(Request $request)
    {

        $search = $request->search;
        $limit  = Config::get('custom.schedule_learners_limit');
        $search = $request->input('search');
        $selected_ids = $request->input('selected_ids');
        $learners = User::role(['learner', 'super_admin', 'admin', 'manager'])->active()->when(auth()->user()->hasRole('manager'), function ($q) {
            $q->whereHas('groups', function ($q) {
                $q->whereIn('groups.id', Auth::user()->group_managers->pluck('id'));
            });
        })
            // ->when($selected_ids, function ($query) use ($selected_ids) {
            //     $query->whereNotIn('id', explode(',', $selected_ids));
            // })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('payroll_id', 'like', '%' . $search . '%')
                        ->orWhere('first_name', 'like', '%' . $search . '%')
                        ->orWhere('last_name', 'like', '%' . $search . '%')
                        ->orWhere('job_title', 'like', '%' . $search . '%');
                });
            })->select(['id', 'name', 'email', 'payroll_id', 'profile_path', 'learner_type'])
            ->orderBy('name')
            ->paginate($limit);

        if ($selected_ids) {
            $selectedIdsArray = explode(',', $selected_ids);

            $filtered = $learners->getCollection()
                ->reject(fn($item) => in_array($item->id, $selectedIdsArray));

            $learners->setCollection($filtered->values());
        }

        return response()->json([
            'html' => view('training.partials.learner-card', [
                'learners' => $learners->items()
            ])->render(),
            'next_page' => $learners->hasMorePages()
        ]);

        return response()->json($learners);
    }

    public function my_class_schedule(Request $request)
    {
        if ($this->isExternalContractorLearner() && ! $request->ajax()) {
            $type = $request->query('type', 'training');
            if (! in_array($type, ['training', 'completed', 'upcoming', 'cancelled'], true)) {
                $type = 'training';
            }

            return redirect()->route('class_schedule.training_schedules', ['type' => $type]);
        }

        $events = TrainingSchedule::with(['template.training_types', 'location:id,title,capacity,primary_location_id'])
            ->visibleTo()
            ->where('is_draft', 0)
            ->withCount('attendees')
            ->withCount(['learners' => function ($query) {
                $query->where('attendance_status', '!=', 3)->where('invitation_status', '!=', 3);
            }])
            ->withCount(['waitingList as waiting_list_count' => function ($query) {
                $query->where('status', TrainingScheduleWaitingList::STATUS_WAITING);
            }])
            ->whereBetween('scheduled_on', [
                now()->subDays(180)->toDateString(),
                now()->addDays(180)->toDateString(),
            ])
            ->get();

        $seriesPositions = $this->buildSeriesPositions($events);

        // Meetings of each recurring series (keyed by parent id) for the
        // "Classes in Series" navigator shown in the calendar event popup.
        $seriesIds = $events->map(function ($event) {
            return $event->parent_schedule_id ?: ($event->is_recurring ? $event->id : null);
        })->filter()->unique()->values();

        $seriesByParent = collect();
        if ($seriesIds->isNotEmpty()) {
            $seriesByParent = TrainingSchedule::query()
                ->where(function ($q) use ($seriesIds) {
                    $q->whereIn('parent_schedule_id', $seriesIds->all())
                        ->orWhereIn('id', $seriesIds->all());
                })
                ->orderBy('scheduled_on')
                ->orderBy('id')
                ->get(['id', 'scheduled_on', 'is_last_occurrence', 'parent_schedule_id', 'is_recurring'])
                ->groupBy(function ($row) {
                    return $row->parent_schedule_id ?: $row->id;
                });
        }

        $formattedEvents = $events->map(function ($event) use ($seriesPositions, $seriesByParent) {
            $parentId = $event->parent_schedule_id
                ?: ((int) $event->is_recurring === 1 ? $event->id : null);
            $series = $parentId ? collect($seriesByParent->get($parentId, [])) : collect();
            $isSeries = $series->count() > 1;

            return [
                'id' => $event->id,
                'date' => $event->scheduled_on ?? '',
                'date_display' => date('M d, Y', strtotime($event->scheduled_on)) ?? '',
                'title' => $event->title ?? '',
                'template_title' => $event->template->title ?? '',
                'training_type' => $event->template->training_types->title ?? '',
                'template_id' => $event->template->id ?? '',
                'type' => $event->statusColour() ?? '',
                'time' => date('h:i a', strtotime($event->scheduled_from)) . ' - ' . date('h:i a', strtotime($event->scheduled_to)) ?? '',
                // 'room' => $event->location->title ?? $event->meeting_url,
                'room' => $event->training_type == 1 ? 'This is an Online Meeting' : $event->location?->parentLocation?->title . ' -> ' . $event->location?->title ?? '',
                'room_id' => $event->location?->id ?? '',
                'parent_room_id' => $event->location ? $event->location->primary_location_id : '',
                'attendees' => $event->attendees_count ?? '',
                // 'style' => 'background-color: ' . $event->template->training_types->color . ';',
                'style' => 'background-color: color-mix(in srgb, ' . $event->template->training_types->color . ' 30%, #ffffff);' . ' box-shadow: 0 2px 8px color-mix(in srgb, ' . $event->template->training_types->color . ' 20%, transparent);',
                'required_to_attend' => $event->required_to_attend == 1 ? 'training_required' : '',
                'description' => $event->description ?? '',
                'total_learners_accepted' => $event->learners_count ?? '',
                'total_capactiy' => $event->scheduled_capacity ?? '',
                'available' => max(0, $event->scheduled_capacity - $event->learners_count) ?? '',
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
                'waiting' => $event->waiting_list_count ?? 0,
                'is_recurring' => (int) $event->is_recurring,
                'is_online' => (int) ($event->training_type == 1),
                'parent_schedule_id' => $event->parent_schedule_id,
                'series_index' => $seriesPositions[$event->id]['index'] ?? null,
                'series_total' => $seriesPositions[$event->id]['total'] ?? null,
                'is_series' => $isSeries,
                'is_private' => (int) $event->is_private,
                'visible_to_viewer' => $event->isVisibleTo(),
                'series_meetings' => $isSeries
                    ? $series->values()->map(function ($meeting, $index) {
                        return [
                            'id' => $meeting->id,
                            'day' => $index + 1,
                            'date_display' => date('M d, Y', strtotime($meeting->scheduled_on)),
                            'is_last_occurrence' => (int) $meeting->is_last_occurrence,
                        ];
                    })->values()
                    : [],
            ];
        });
        $currentTime = now()->format('H:i:s');
        $today = Carbon::today()->toDateString();
        $data = [
            'page_title' => 'My Class Schedule',
            'learner' => User::find(auth()->id()),
            'upcoming_trainings' => TrainingSchedule::visibleTo()->where('is_draft', 0)->whereHas('learners', function ($q) {
                $q->where('user_id', auth()->id());
            })->whereNotIn('status', [4, 5])
                ->where('scheduled_on', '>', now()->toDateString())
                ->orderBy('scheduled_on', 'asc')->take(3)->get(),

            /* 'rooms' => TrainingLocation::active()->get(), */
            'rooms' => TrainingLocation::active()->whereNull('primary_location_id') /* parents */
                ->with(['subLocations' => function ($q) {
                    $q->where('is_primary', 0)->active();
                }])
                ->get(),

            'trainingEvents' => $formattedEvents,
            'schedule_templates' => ScheduleTemplate::active()->get(),
        ];

        $all_trainings = TrainingSchedule::visibleTo()->where('is_draft', 0)
            ->when(in_array($request->box_type, ['completed', 'cancelled', 'upcoming'], true), function ($query) {
                $query->whereHas('learners', function ($q) {
                    $q->where('user_id', auth()->id());
                });
            })
            ->when($request->box_type === 'completed', function ($query) {
                $query->where('status', 5);
            })
            ->when($request->box_type === 'cancelled', function ($query) {
                $query->where('status', 4);
            })
            ->when($request->box_type === 'upcoming', function ($query) {
                $query->whereNotIn('status', [4, 5])
                    ->where('scheduled_on', '>', now()->toDateString());
            })
            ->when($request->input('training_search'), function ($query) use ($request) {
                $training_search = $request->input('training_search');
                $query->whereHas('template', function ($r) use ($training_search) {
                    $r->where('title', 'like', "%{$training_search}%");
                });
            })
            ->when($request->filled('filter_template') && ! in_array((string) $request->input('filter_template'), ['all', '0'], true), function ($query) use ($request) {
                $query->where('template_id', $request->input('filter_template'));
            })
            /* ->when($request->input('filter_room') && $request->input('filter_room') != 'all', function ($query) use ($request) {
                 $query->where('room_id', $request->input('filter_room'));
             }) */
            ->when($request->input('from_date'), function ($query) use ($request) {
                $query->where('scheduled_on', '>=', $request->input('from_date'));
            })
            ->when($request->input('to_date'), function ($query) use ($request) {
                $query->where('scheduled_on', '<=', $request->input('to_date'));
            })
            /*->when($request->input('filter_location') && $request->input('filter_location') != 'all', function ($query) use ($request) {
                $query->where('room_id', $request->input('filter_location'));
            })*/
            ->when($request->filter_location && $request->filter_location != 'all', function ($q) use ($request) {
                $location = TrainingLocation::with('subLocations')->find($request->filter_location);
                if ($location->subLocations->count() > 0) {
                    $q->whereIn('room_id', $location->subLocations->pluck('id'));
                } else {
                    $q->where('room_id', $request->filter_location);
                }
            })
            ->when($request->filter_recurring === 'recurring', function ($q) {
                $q->where(function ($sub) {
                    $sub->where('is_recurring', 1)
                        ->orWhereNotNull('parent_schedule_id');
                });
            })
            ->when($request->filter_recurring === 'single', function ($q) {
                $q->where('is_recurring', 0)
                    ->whereNull('parent_schedule_id');
            })

            ->when($request->input('filter_invi_status'), function ($query) use ($request) {
                $invi_status = $request->input('filter_invi_status');
                $invi_statuses = is_array($invi_status) ? $invi_status : [$invi_status];
                if (array_intersect($invi_statuses, [1, 2, 3])) { // pending | accepted | rejected/Declined
                    $query->whereNotIn('status', [4])->whereHas('learners', function ($q) use ($invi_statuses) {
                        $q->where('is_self_enrolled', 0)->whereIn('invitation_status', $invi_statuses)
                            ->where('user_id', auth()->id());
                    });
                }
                if (in_array(4, $invi_statuses)) { // self enrolled
                    $query->whereNotIn('status', [4])->whereHas('learners', function ($q) {
                        $q->where('is_self_enrolled', 1)
                            ->where('user_id', auth()->id());
                    });
                }
            })
            ->when($request->input('filter_status'), function ($query) use ($request) {
                $status = $request->input('filter_status');
                $statuses = is_array($status) ? $status : [$status];
                if (in_array(6, $statuses)) { // my trainings
                    $query->whereHas('learners', function ($q) {
                        $q->where('user_id', auth()->id());
                    });
                }
                if (in_array(7, $statuses)) { // other trainings
                    $query->whereDoesntHave('learners', function ($q) {
                        $q->where('user_id', auth()->id());
                    });
                }
            })
            ->orderByRaw("CASE
                    WHEN scheduled_on > CURDATE() THEN 0
                    WHEN scheduled_on = CURDATE() AND scheduled_to >= CURTIME() THEN 0
                    ELSE 1
                END ASC
            ")
            ->orderBy('scheduled_on')
            ->orderBy('scheduled_to');

        if ($request->boolean('isExport')) {
            $exportQuery = clone $all_trainings;
            $trainings = $exportQuery->with(['template', 'location'])->get();
            $user_id = auth()->id();
            Excel::store(new MyTrainingExport($trainings, $request->all(), $user_id), 'allmytrainings-' . date('dmY') . '.xlsx', 'public'); // authLearnerTrainingExport

            return response()->json([
                'file_url' => asset('storage/' . 'allmytrainings-' . date('dmY') . '.xlsx'),
            ]);
        }

        $data['all_trainings'] = $all_trainings->with([
            'template.training_types',
            'location.parentLocation',
            'creator:id,name',
            'myInvitation',
        ])->paginate(config('custom.pagination_limit'));
        $currentTime = now('Asia/Kolkata')->format('H:i:s'); // e.g., "15:38:00"
        $training_schedule = TrainingSchedule::query();
        $clone = TrainingScheduleLearner::where('user_id', auth()->id())
            ->whereHas('schedule', function ($q) {
                $q->whereNotIn('status', [4, 5])->where('is_draft', 0);
            });
        $data['pending_count'] = (clone $clone)->where('is_self_enrolled', 0)->where('invitation_status', 1)->count();
        $data['accepted_count'] = (clone $clone)->where('is_self_enrolled', 0)->where('invitation_status', 2)->count();
        $data['rejected_count'] = (clone $clone)->where('is_self_enrolled', 0)->where('invitation_status', 3)->count();
        $data['self_enroll_count'] = (clone $clone)->where('is_self_enrolled', 1)->count();
        $data['running_count'] = (clone $clone)
            ->whereHas('schedule', function ($q) use ($currentTime) {
                $q->whereDate('scheduled_on', date('Y-m-d'))
                    ->where('scheduled_from', '<=', $currentTime)
                    ->where('scheduled_to', '>=', $currentTime);
            })->count();
        $data['my_training_count'] = auth()->user()->training_schedules()->count();
        $data['other_training_count'] = TrainingSchedule::where('is_draft', 0)
            ->whereDoesntHave('learners', function ($q) {
                $q->where('user_id', auth()->id());
            })->count();
        $data['completed_count'] = auth()->user()->training_schedules()->where('status', 5)->count();
        $data['cancel_count'] = auth()->user()->training_schedules()->where('status', 4)->count();
        $data['all_count'] = $data['my_training_count'] + $data['other_training_count'];
        if ($request->ajax()) {
            return response()->json(['html' => view('training.learner_training_schedule_list', ['all_trainings' => $data['all_trainings']])->render()]);
        }

        return view('training.my-training-schedule', $data);
    }

    public function status_accept($id)
    {
        // dd('yees');
        $training = TrainingSchedule::with(['template.training_types', 'location.parentLocation', 'creator:id,name', 'instructors'])->findOrFail($id);
        // dd($training->expiry_date);
        $training->learners()->where('user_id', auth()->id())->update(['invitation_status' => 2]);
        $training_invite = $training->learners()->where('user_id', auth()->id())->first();
        // dd( $training_invite);

        $training_instructors_emails = $training->instructors()->pluck('email')->toArray();
        $training_instructors_ids = $training->instructors()->pluck('instructor_id')->toArray();
        $data = [
            'status' => '2',
            'learner_name' => $training_invite->name ?? '-',
            'learner_id' => $training_invite->id ?? '-',
            'route' => 'class_schedule.show:' . $training->id,
            'current_user_email' => auth()->user()->email,

            'training_name' => $training->title ?? '',
            'class_detail' => $training->template?->title  . ' -> ' . $training->template?->training_types?->title ?? '',
            'location_detail' => $training->training_type == 1 ? $training->meeting_url : $training->location?->parentLocation?->title  . ' -> ' .  $training->location?->title,
            'date' => date('M d, Y', strtotime($training->scheduled_on)),
            'start_time' => date('h:i A', strtotime($training->scheduled_from)),
            'end_time' => date('h:i A', strtotime($training->scheduled_to)),
            'host_name' => $training->creator?->name ?? '',
            'meeting_detail' => $training->description ?? '',
            'instructor_emails' => $training_instructors_emails,
            'classes_in_series' => generate_classes_in_series($training->id, $training->id),
        ];

        SendTrainingAcceptRejectMailJob::dispatch($data);

        Log::info($data['learner_name']);
        // $notify_users = User::select('id as user_id')->role(['admin', 'super_admin'])->active()->get()->toArray();
        /*-------------------------------------------------
        ****************** Notification ******************
        -------------------------------------------------*/
        sendMultiRoleNotification(
            [3, 4],
            17,
            [
                'learner_name' => $data['learner_name'],
                'training_name' => $data['training_name'],
            ],
            $data['route'],
            [],
            [],
            $training_instructors_ids,
            auth()->id()
        );

        return response()->json(['success' => true, 'message' => 'Class schedule accepted successfully.']);
    }

    public function status_decline($id)
    {
        $training = TrainingSchedule::with(['template.training_types', 'location.parentLocation', 'creator:id,name'])->findOrFail($id);
        $training->learners()->where('user_id', auth()->id())->update(['invitation_status' => 3]);
        $training_invite = $training->learners()->where('user_id', auth()->id())->first();

        $training_instructors_emails = $training->instructors()->pluck('email')->toArray();
        $training_instructors_ids = $training->instructors()->pluck('instructor_id')->toArray();
        $data = [
            'status' => '3',
            'learner_name' => $training_invite->name ?? '-',
            'learner_id' => $training_invite->id ?? '-',
            'route' => 'class_schedule.show:' . $training->id,
            'current_user_email' => auth()->user()->email,

            'training_name' => $training->title ?? '',
            'class_detail' => $training->template?->title  . ' -> ' . $training->template?->training_types?->title ?? '',
            'location_detail' => $training->training_type == 1 ? $training->meeting_url : $training->location?->parentLocation?->title  . ' -> ' .  $training->location?->title ?? '',

            'date' => date('M d, Y', strtotime($training->scheduled_on)),
            'start_time' => date('h:i A', strtotime($training->scheduled_from)),
            'end_time' => date('h:i A', strtotime($training->scheduled_to)),
            'host_name' => $training->creator?->name ?? '',
            'meeting_detail' => $training->description ?? '',
            'instructor_emails' => $training_instructors_emails,
            'classes_in_series' => generate_classes_in_series($training->id, $training->id),
        ];

        SendTrainingAcceptRejectMailJob::dispatch($data);

        // $notify_users = User::select('id as user_id')->role(['admin', 'super_admin'])->active()->get()->toArray();
        /*-------------------------------------------------
        ****************** Notification ******************
        -------------------------------------------------*/
        sendMultiRoleNotification(
            [3, 4],
            18,
            [
                'learner_name' => $data['learner_name'],
                'training_name' => $data['training_name'],
            ],
            $data['route'],
            [],
            [],
            $training_instructors_ids,
            auth()->id()
        );

        return response()->json(['success' => true, 'message' => 'Class schedule decline successfully.']);
    }

    public function checkRoomAvailability(Request $request)
    {
        $rooms = TrainingSchedule::where('room_id', $request->room_id)
            ->where('scheduled_on', $request->scheduled_on)->whereNotIn('status', ['4', '5'])
            ->when($request->scheduled_to && $request->scheduled_from, function ($query) use ($request) {
                $query->where('scheduled_from', '<', $request->scheduled_to)
                    ->where('scheduled_to', '>', $request->scheduled_from);
            })->get();

        return response()->json(['is_available' => $rooms->isEmpty()]);
    }

    public function getTrainingParticipants($trainingId)
    {
        $training = TrainingSchedule::with([
            'learnersNotInGroup' => function ($query) {
                $query->select('users.id', 'name', 'email', 'profile_path', 'learner_type', 'payroll_id')
                    ->wherePivot('invitation_status', '!=', 3)
                    ->wherePivot('attendance_status', '!=', 3)
                    ->withPivot(['id', 'is_mandatory_attend', 'invitation_status', 'is_self_enrolled', 'invited_by']);
            },
            'groups:id,name'
        ])->findOrFail($trainingId);

        $learners = $training->learnersNotInGroup->map(function ($l) {
            return [
                'id' => $l->id,
                'pivot_record_id' => $l->pivot->id,
                'invitation_status' => $l->pivot->invitation_status,
                'is_self_enrolled' => $l->pivot->is_self_enrolled,
                'is_mandatory_attend' => $l->pivot->is_mandatory_attend,
                'invited_by' => $l->pivot->invited_by,
                'name' => $l->name,
                'email' => $l->email,
                'payroll_id' => $l->payroll_id,
                'learner_type' => $l->learner_type,
                'learner_type_text' => $l->learner_type_text,
                'profile_image' => $l->profile_image,
            ];
        });

        $groups = $training->groups->map(function ($g) {
            return [
                'id' => $g->id,
                'name' => $g->name,
                'learner_count' => $g->learners()->count(),
                'is_pre_required' => $g->pivot->is_mandatory_attend == 1 ? true : false
            ];
        });

        $enrolledCount = $training->learners()
            ->where('attendance_status', '!=', 3)
            ->where('invitation_status', '!=', 3)
            ->count();
        $available = max(0, $training->scheduled_capacity - $enrolledCount);
        $waitingCount = TrainingScheduleWaitingList::where('schedule_id', $trainingId)
            ->where('status', TrainingScheduleWaitingList::STATUS_WAITING)
            ->count();

        return response()->json([
            'learners' => $learners,
            'groups' => $groups,
            'enrolled_count' => $enrolledCount,
            'total_capacity' => $training->scheduled_capacity,
            'available' => $available,
            'waiting' => $waitingCount,
        ]);
    }

    public function storeTrainingParticipants(Request $request, $schedule_id)
    {
        try {
            DB::beginTransaction();


            $oldLearners = TrainingScheduleLearner::where('schedule_id', $schedule_id)
                ->pluck('user_id')
                ->toArray();

            $oldGroups = TrainingScheduleGroup::where('schedule_id', $schedule_id)
                ->pluck('group_id')
                ->toArray();

            $schedule = TrainingSchedule::findOrFail($schedule_id);

            // $learnersRaw = collect($request->input('learners', []))
            //     ->map(fn($item) => trim($item, '"'))
            //     ->toArray();

            $learnersRaw = array_filter(explode(',', $request->input('learners') ?? ''));
            $learners = [];
            foreach ($learnersRaw as $item) {
                [$id, $isRequired] = array_pad(explode(':', $item), 2, 0);

                $learners[] = [
                    'id' => (int) $id,
                    'is_required' => (int) $isRequired,
                ];
            }


            $groupsRaw = array_filter(explode(',', $request->input('groups') ?? ''));

            $groups = [];
            foreach ($groupsRaw as $item) {
                [$id, $isRequired] = array_pad(explode(':', $item), 2, 0);

                $groups[] = [
                    'id' => (int) $id,
                    'is_required' => (int) $isRequired,
                ];
            }

            $learnerIds = array_column($learners, 'id');
            $groupIds = array_column($groups, 'id');

            // Recurring: block adding new learners/groups when master is completed or its date has passed.
            // Allow removals / updates of existing participants.
            $newLearnerIds = array_diff($learnerIds, $oldLearners);
            $newGroupIds = array_diff($groupIds, $oldGroups);
            if ((count($newLearnerIds) > 0 || count($newGroupIds) > 0) && !$schedule->acceptsNewLearners()) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot invite learners: this schedule is completed/cancelled, or the master schedule is completed or its date has passed.',
                ], 422);
            }

            // ------------------------------------------------
            // REMOVED GROUPS
            // ------------------------------------------------
            $removedGroups = array_diff($oldGroups, $groupIds ?: []);

            TrainingScheduleGroup::where('schedule_id', $schedule_id)
                ->whereIn('group_id', $removedGroups)
                ->delete();

            // Delete only REAL group learners
            if (! empty($removedGroups)) {
                TrainingScheduleLearner::where('schedule_id', $schedule_id)
                    ->where('is_via_group', 1)
                    ->whereIn('group_id', $removedGroups)
                    ->delete();
            }

            // ------------------------------------------------
            //  DIRECT LEARNERS CLEANUP — DO NOT DELETE converted learners
            // ------------------------------------------------
            if (!empty($learners)) {

                TrainingScheduleLearner::where('schedule_id', $schedule->id)
                    ->where('is_via_group', 0)
                    ->where('converted_from_group', '!=', 1)
                    ->whereNotIn('user_id', $learnerIds)
                    ->delete();
            } else {

                TrainingScheduleLearner::where('schedule_id', $schedule->id)
                    ->where('is_via_group', 0)
                    ->where('converted_from_group', '!=', 1)
                    ->delete();
            }

            // ------------------------------------------------
            // GROUPS
            // ------------------------------------------------
            if (!empty($groups)) {
                foreach ($groups as $group) {

                    TrainingScheduleGroup::updateOrCreate(
                        [
                            'schedule_id' => $schedule->id,
                            'group_id' => $group['id'],
                        ],
                        [
                            'template_id' => $schedule->template_id,
                            'is_mandatory_attend' => $group['is_required'],
                        ]
                    );

                    $currentGroupUsers = GroupUser::where('group_id', $group['id'])
                        ->active()
                        ->pluck('user_id')
                        ->toArray();

                    //  When a user is removed from group → convert them to direct learner
                    TrainingScheduleLearner::where('schedule_id', $schedule_id)
                        ->where('is_via_group', 1)
                        ->where('group_id', $group['id'])
                        ->whereNotIn('user_id', $currentGroupUsers)
                        ->update([
                            'is_via_group' => 0,
                            'group_id' => null,
                            'is_mandatory_attend' => $group['is_required'],
                            'converted_from_group' => 1,   //  CHANGED
                        ]);

                    foreach ($currentGroupUsers as $userId) {
                        $learner = TrainingScheduleLearner::firstOrCreate(
                            [
                                'schedule_id' => $schedule->id,
                                'user_id' => $userId,
                            ],
                            [
                                'template_id' => $schedule->template_id,
                                'invited_by' => auth()->id(),
                                'is_self_enrolled' => 0,
                                'is_via_group' => 1,
                                'invitation_status' => $group['is_required'] ? 2 : 1,
                                'attendance_status' => 1,
                                'group_id' => $group['id'],

                            ]
                        );

                        $learner->group_id = $group['id'];
                        $learner->is_mandatory_attend = $group['is_required'];
                        if ($group['is_required'] && $learner->invitation_status == '1') {
                            $learner->invitation_status = 2; // accepted
                        }
                        $learner->save();
                    }
                }
            }

            // ------------------------------------------------
            // DIRECT LEARNERS
            // ------------------------------------------------
            if (!empty($learners)) {
                foreach ($learners as $user) {

                    $learner = TrainingScheduleLearner::firstOrCreate(
                        [
                            'schedule_id' => $schedule->id,
                            'user_id' => $user['id'],
                        ],
                        [
                            'template_id' => $schedule->template_id,
                            'invited_by' => auth()->id(),
                            'is_self_enrolled' => 0,
                            'is_via_group' => 0,
                            'group_id' => null,
                            'invitation_status' => $user['is_required'] ? 2 : 1,
                            'attendance_status' => 1,
                            'converted_from_group' => 0,   // 🔥 CHANGED
                        ]
                    );

                    // Existing learner was previously removed
                    if ($learner->invitation_status == 3 || $learner->attendance_status == 3) {
                        $learner->invitation_status = $user['is_required'] ? 2 : 1;
                        $learner->attendance_status = 1;
                    }

                    $learner->group_id = null;
                    $learner->is_mandatory_attend = $user['is_required'] ?? 0;
                    if ($user['is_required'] && $learner->invitation_status == '1') {
                        $learner->invitation_status = 2; // accepted
                    }
                    $learner->save();
                }
            }

            DB::commit();

            $newLearners = TrainingScheduleLearner::where('schedule_id', $schedule->id)
                ->pluck('user_id')
                ->toArray();

            $addedLearners = array_diff($newLearners, $oldLearners);

            if ($schedule->is_draft != 1) {
                /*  Send emails to newly added learners */
                foreach ($addedLearners as $userId) {
                    SendTrainingInvitationEmail::dispatch($userId, $schedule->id);

                    /****************** Notification *******************/
                    $notify_users = collect($addedLearners)
                        ->map(fn($id) => ['user_id' => $id])
                        ->toArray();

                    sendMultiRoleNotification(
                        [7],
                        19,
                        [
                            'training_name' => $schedule->title,
                        ],
                        'my.class.schedule',
                        [],
                        $notify_users,
                        [],
                        auth()->id()
                    );
                }
            }

            return response()->json([
                'status' => true,
                'message' => 'Learner Invited successfully'
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function learnerAddandEnroll(Request $request)
    {
        $request->merge([
            'payroll_id' => $request->filled('payroll_id') ? $request->payroll_id : null,
        ]);

        $request->validate([
            'payroll_id' => 'nullable|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => $request->learner_type == 2 ? 'nullable' : 'required|email|unique:users',
            'phone' => 'nullable|string|max:255',
            'group_id' => 'exists:groups,id',
            'password' => 'required|min:8|confirmed',
            'status' => 'required||in:0,1',
            'schedule_id' => 'required|exists:training_schedules,id',
        ]);

        $schedule = TrainingSchedule::find($request->schedule_id);
        if (!$schedule || !$schedule->acceptsNewLearners()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot add learners: this schedule is completed/cancelled, or the master schedule is completed or its date has passed.',
            ], 422);
        }

        $user = User::create([
            'payroll_id' => $request->filled('payroll_id') ? $request->payroll_id : null,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'name' => trim($request->first_name . ' ' . $request->last_name),
            'phone' => $request->phone,
            'email' => $request->learner_type != 2 ? $request->email : Str::random(20) . '@learner.com',
            'password' => Hash::make($request->password),
            'status' => $request->status,
            'learner_type' => $request->learner_type,
            'job_title' => $request->job_title ?? '',
            'profile_path' => $request->hasFile('profile_photo')
                ? storeImage($request->file('profile_photo'), 'learner-avatars', 'learner_' . time())
                : null,
            'email_verified_at' => now(),
            'created_by' => Auth::id(),
        ]);

        // Company
        if ($request->company_id) {
            User::where('id', $user->id)->update(['company_id' => $request->company_id]);
        } else if ($request->company_name) {
            $company_id = Company::where('name', $request->company_name)->value('id');
            if ($company_id) {
                User::where('id', $user->id)->update(['company_id' => $company_id]);
            } else {
                $company = Company::create([
                    'name' => $request->company_name,
                    'status' => 1,
                ]);
                User::where('id', $user->id)->update(['company_id' => $company->id]);
            }
        }

        if ($request->has('category_id')) {
            //store and update categories for the path
            foreach ((array) $request->category_id as $categoryId) {
                CategoryConnection::updateOrCreate(
                    [
                        'ref_id'      => $user->id,
                        'category_id' => $categoryId,
                        'ref_type'    => 3, // 3 = learner
                    ],
                    [
                        'updated_at'  => now(),
                    ]
                );
            }
        }

        if ($request->group_id) {
            foreach ($request->group_id as $key => $value) {
                // Insert into group_users table
                GroupUser::create([
                    'user_id' => $user->id,
                    'group_id' => $value,
                ]);
            }
        }
        $manager_ids = [];
        $user->assignRole('learner');

        if ($request->scheduling_role) {
            $user->assignRole($request->scheduling_role);
        }

        if ($request->group_id) {
            $manager_ids = GroupManager::whereIn('group_id', $request->group_id)
                ->get()
                ->pluck('user_id')
                ->toArray();        // dd($manager_ids);
        }
        //Notification
        sendMultiRoleNotification(
            [1, 2],
            2,
            [
                'createdby' => auth()->user()->name,
                'username' => $request->first_name . ' ' . $request->last_name
            ],
            'learners.index',
            [],
            [],
            $manager_ids
        );
        try {
            $data = [
                'name' => $user->name,
                'email' => $user->email,
                'password' => $request->password,
            ];
            // Mail::to($user->email)->send(new LearnerRegistrationMail($data));
            $to = $user->email;
            $subject = getemailnotification(1)->email_subject;
            $htmlContent = view('emails.learner_registration', ['data' => $data])->render();
            if (getemailnotification(1)->email_status == 1) {
                $response = GeneralCronJob::dispatch($to, $subject, $htmlContent);
            }

            Log::Info('Email sent to ' . $user->email);
        } catch (\Exception $e) {
            Log::error('Error sending email to ' . $user->email . ': ' . $e->getMessage());
            return 'Failed to send test email: ' . $e->getMessage();
        }

        //Mail
        $data = [
            'name' => 'Admin',
            'learner_name' => $user->name,
        ];

        $to = User::role(['admin', 'super_admin'])->active()->pluck('email')->diff([auth()->user()->email])->toArray();
        $subject = getemailnotification(14)->email_subject;
        $htmlContent = view('emails.learner_add_for_all_email', ['data' => $data])->render();
        $sendGrid = new SendGridService();

        if (getemailnotification(14)->email_status == 1) {
            GeneralCronJob::dispatch($to, $subject, $htmlContent);
        }

        $learner = TrainingScheduleLearner::firstOrCreate(
            [
                'schedule_id' => $request->schedule_id,
                'user_id' => $user->id,
            ],
            [
                'template_id' => $request->template_id,
                'invited_by' => auth()->id(),
                'is_self_enrolled' => 0,
                'invitation_status' => 1,
                'attendance_status' => 1,
                'is_via_group' => 0,
            ]
        );

        $learner->save();

        if ($user->learner_type != 2 && $request->is_draft != 1) {

            SendTrainingInvitationEmail::dispatch($user->id, $request->schedule_id);

            /****************** Notification *******************/
            $notify_users = [['user_id' => $user->id]];

            sendMultiRoleNotification(
                [7],
                19,
                [
                    'training_name' => $request->training_title,
                ],
                'my.class.schedule',
                [],
                $notify_users,
                [],
                auth()->id()
            );
        }

        return response()->json(['success' => true, 'message' => 'Learner added successfully']);
    }

    public function update_capacity(Request $request, $id)
    {
        $training = TrainingSchedule::findOrFail($id);
        $training->scheduled_capacity = $request->scheduled_capacity;
        $training->save();
        if ($training->save()) {
            return response()->json(['success' => true, 'message' => 'Training capacity updated successfully.']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to update training capacity.']);
        }
    }

    public function updateInstructors(Request $request, $id)
    {
        $training = TrainingSchedule::findOrFail($id);
        $training->instructors()->sync($request->instructors);
        return response()->json(['status' => true, 'message' => 'Instructors updated successfully']);
    }


    public function revertTrainingSchedule(Request $request, $id)
    {
        $training = TrainingSchedule::findOrFail($id);

        // Check overlapping schedules
        $alreadyExists = TrainingSchedule::where('id', '!=', $training->id)
            ->where('training_type', '!=', 1)
            ->where('is_draft', 0)
            ->where('room_id', $training->room_id)
            ->whereNotIn('status', ['4', '5']) // active schedules only
            ->where('scheduled_on', $training->scheduled_on)
            ->where(function ($query) use ($training) {
                $query->where('scheduled_from', '<', $training->scheduled_to)
                    ->where('scheduled_to', '>', $training->scheduled_from);
            })
            ->exists();

        if ($alreadyExists) {

            return response()->json([
                'success' => false,
                'message' => 'Another meeting already exists at this time,  you cannot revert this training schedule.'
            ]);
        }

        $training->status = 1;
        $training->save();

        $training->learners()->where('invitation_status', '!=', 3)->where('attendance_status', '!=', 3)->where('users.learner_type', '!=', 2)->each(function ($learner) use ($training) {
            SendTrainingInvitationEmail::dispatch($learner->id, $training->id);
        });

        $training->instructors()->each(function ($instructor) use ($training) {
            SendTrainingInvitationEmail::dispatch($instructor->id, $training->id);
        });

        return response()->json(['success' => true, 'message' => 'Training schedule reverted successfully']);
    }

    public function recurringDetails($id)
    {
        $current = TrainingSchedule::with([
            'template.training_types',
            'location.parentLocation',
            'creator',
        ])->findOrFail($id);

        $master = $current;

        /* A child occurrence resolves to its master so the whole series is shown */
        if (!$master->is_recurring && $master->parent_schedule_id) {
            $master = TrainingSchedule::with([
                'template.training_types',
                'location.parentLocation',
                'creator',
            ])->findOrFail($master->parent_schedule_id);
        }

        if (!$master->is_recurring) {
            return response()->json(['success' => false, 'message' => 'Not a recurring schedule.'], 404);
        }

        $children = TrainingSchedule::with([
            'template.training_types',
            'location.parentLocation',
            'creator',
        ])
            ->where('parent_schedule_id', $master->id)
            ->orderBy('scheduled_on')
            ->orderBy('id')
            ->get();

        $series = collect([$master])->merge($children)
            ->unique('id')
            ->sortBy([
                ['scheduled_on', 'asc'],
                ['id', 'asc'],
            ])
            ->values();

        $currentMeeting = $series->firstWhere('id', $current->id) ?? $current;
        $recurrenceMeetings = $series->where('id', '!=', $current->id)->values();

        $currentHtml = view('training.partials.recurring_current_meeting', [
            'training' => $currentMeeting,
        ])->render();

        $recurrenceHtml = view('training.partials.recurring_occurrences', [
            'occurrences' => $recurrenceMeetings,
        ])->render();

        return response()->json([
            'success' => true,
            'title' => 'Recurring Details',
            'subtitle' => 'View the current meeting and other meetings in this series.',
            'icon_url' => $master->template->training_types->icon
                ? asset('storage/' . $master->template->training_types->icon)
                : null,
            'current_html' => $currentHtml,
            'html' => $recurrenceHtml,
            'count' => $recurrenceMeetings->count(),
        ]);
    }

    public function getLastScheduleLearners($id)
    {
        $training = TrainingSchedule::findOrFail($id);
        $buckets = $this->getSeriesAttendanceBuckets($training);

        $commonLearners = User::whereIn('id', $buckets['common_learner_ids'])
            ->select('id', 'name', 'email')
            ->get();

        $uniqueLearners = User::whereIn('id', $buckets['unique_learner_ids'])
            ->select('id', 'name', 'email')
            ->get();

        /* Learners invited somewhere in the series but never marked present in ANY meeting.
           They earn no certificate — the modal lists them for the admin's awareness only. */
        $invitedUserIds = TrainingScheduleLearner::whereIn('schedule_id', $buckets['schedule_ids'])
            ->where('invitation_status', '!=', 3)
            ->pluck('user_id')
            ->unique();

        $presentUserIds = collect($buckets['common_learner_ids'])
            ->merge($buckets['unique_learner_ids'])
            ->unique();

        $absentLearners = User::whereIn('id', $invitedUserIds->diff($presentUserIds)->values())
            ->select('id', 'name', 'email', 'payroll_id', 'profile_path')
            ->orderBy('name')
            ->get();

        return response()->json([
            'common_count' => $commonLearners->count(),
            'common_learners' => $commonLearners->map(fn($u) => ['id' => $u->id, 'name' => $u->name]),
            'unique_learners' => $uniqueLearners->map(fn($u) => ['id' => $u->id, 'name' => $u->name, 'email' => $u->email]),
            'total_schedule_count' => $buckets['total_schedule_count'],
            'absent_learners' => $absentLearners->map(fn($u) => [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'payroll_id' => $u->payroll_id,
                'avatar' => getProfileImage($u->profile_path, $u->name),
            ]),
        ]);
    }

    /**
     * Partial attendees (present on some but not all meetings) with the meetings they missed.
     * Only available after the last occurrence is completed, with last_schedule mode.
     */
    public function getManualCertificateDisputes($id)
    {
        $training = TrainingSchedule::with(['parentSchedule', 'template'])->findOrFail($id);

        if (!$this->canShowManualCertificates($training)) {
            return response()->json(['message' => 'Manual certificate disputes are not available for this schedule.'], 403);
        }

        $buckets = $this->getSeriesAttendanceBuckets($training);
        $uniqueLearnerIds = $buckets['unique_learner_ids'];

        if (empty($uniqueLearnerIds)) {
            return response()->json(['learners' => []]);
        }

        $schedules = TrainingSchedule::whereIn('id', $buckets['schedule_ids'])
            ->orderBy('scheduled_on')
            ->orderBy('id')
            ->get(['id', 'title', 'scheduled_on', 'scheduled_from', 'scheduled_to']);

        $presentRows = DB::table('training_schedule_learners')
            ->whereIn('schedule_id', $buckets['schedule_ids'])
            ->whereIn('user_id', $uniqueLearnerIds)
            ->where('attendance_status', 2)
            ->select('user_id', 'schedule_id')
            ->get();

        $presentByUser = [];
        foreach ($presentRows as $row) {
            $presentByUser[$row->user_id][] = (int) $row->schedule_id;
        }

        $learners = User::whereIn('id', $uniqueLearnerIds)
            ->select('id', 'name', 'email', 'payroll_id', 'learner_type')
            ->orderBy('name')
            ->get();

        $certUserIds = TaskTrainingCertificate::where('training_id', $training->id)
            ->where('type', 4)
            ->whereIn('user_id', $uniqueLearnerIds)
            ->pluck('user_id')
            ->unique()
            ->all();

        $mshaFormUserIds = MSHAForms::where('training_id', $training->id)
            ->whereIn('user_id', $uniqueLearnerIds)
            ->pluck('user_id')
            ->unique()
            ->all();

        $learnersWithMsha = array_flip(array_unique(array_merge($certUserIds, $mshaFormUserIds)));

        $asarcoUserIds = AsarcoScheduleCertificate::whereIn('training_id', $buckets['schedule_ids'])
            ->whereIn('user_id', $uniqueLearnerIds)
            ->pluck('user_id')
            ->unique()
            ->all();

        $asarcoType6UserIds = TaskTrainingCertificate::whereIn('training_id', $buckets['schedule_ids'])
            ->where('type', 6)
            ->whereIn('user_id', $uniqueLearnerIds)
            ->pluck('user_id')
            ->unique()
            ->all();

        $learnersWithAsarco = array_flip(array_unique(array_merge($asarcoUserIds, $asarcoType6UserIds)));

        // Downloadable certificate rows (from the unified ledger) keyed by user_id,
        // so the modal can list an actual Download link once a certificate exists.
        $mshaCertByUser = TaskTrainingCertificate::where('training_id', $training->id)
            ->where('type', 4)
            ->whereIn('user_id', $uniqueLearnerIds)
            ->whereNotNull('file_path')
            ->get(['id', 'title', 'user_id'])
            ->keyBy('user_id');

        $asarcoCertByUser = TaskTrainingCertificate::whereIn('training_id', $buckets['schedule_ids'])
            ->where('type', 6)
            ->whereIn('user_id', $uniqueLearnerIds)
            ->whereNotNull('file_path')
            ->get(['id', 'title', 'user_id'])
            ->keyBy('user_id');

        $pivotByUser = DB::table('training_schedule_learners')
            ->where('schedule_id', $training->id)
            ->whereIn('user_id', $uniqueLearnerIds)
            ->pluck('id', 'user_id');

        $payload = $learners->map(function ($user) use ($schedules, $presentByUser, $training, $learnersWithMsha, $learnersWithAsarco, $pivotByUser, $mshaCertByUser, $asarcoCertByUser) {
            $presentIds = array_unique($presentByUser[$user->id] ?? []);
            $absentMeetings = $schedules
                ->reject(fn($schedule) => in_array((int) $schedule->id, $presentIds, true))
                ->values()
                ->map(fn($schedule) => [
                    'id' => $schedule->id,
                    'title' => $schedule->title,
                    'scheduled_on' => $schedule->scheduled_on
                        ? date('M d, Y', strtotime($schedule->scheduled_on))
                        : '',
                    'scheduled_from' => $schedule->scheduled_from
                        ? date('h:i A', strtotime($schedule->scheduled_from))
                        : '',
                    'scheduled_to' => $schedule->scheduled_to
                        ? date('h:i A', strtotime($schedule->scheduled_to))
                        : '',
                ]);

            $hasMsha = isset($learnersWithMsha[$user->id]);
            $hasAsarco = isset($learnersWithAsarco[$user->id]);
            $pivotId = $pivotByUser[$user->id] ?? null;

            // Issued certificates with a download link (MSHA labeled "Certificate", then Asarco).
            $certificates = [];
            $mshaCert = $mshaCertByUser[$user->id] ?? null;
            if ($mshaCert) {
                $certificates[] = [
                    'type' => 'msha',
                    'label' => $mshaCert->title ?: 'Certificate',
                    'download_url' => route('specific-certificate.download', encrypt($mshaCert->id)),
                ];
            }
            $asarcoCert = $asarcoCertByUser[$user->id] ?? null;
            if ($asarcoCert) {
                $certificates[] = [
                    'type' => 'asarco',
                    'label' => $asarcoCert->title ?: 'Asarco Certificate',
                    'download_url' => route('specific-certificate.download', encrypt($asarcoCert->id)),
                ];
            }

            $query = array_filter([
                'open_add_cert' => 1,
                'cert_type' => 2,
                'open_msha' => 1,
                'training_id' => $training->id,
                'training_schedule_learner_id' => $pivotId,
            ], fn($v) => $v !== null && $v !== '');

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'payroll_id' => $user->payroll_id,
                'learner_type' => $user->learner_type,
                'learner_type_text' => $user->learner_type_text,
                'absent_meetings' => $absentMeetings,
                'has_msha' => $hasMsha,
                'has_asarco' => $hasAsarco,
                'certificates' => $certificates,
                'training_schedule_learner_id' => $pivotId,
                'certificates_url' => route('learner.certificates', $user->id) . '?' . http_build_query($query),
            ];
        })->values();

        return response()->json(['learners' => $payload]);
    }

    /**
     * Queue Asarco certificate regeneration for a completed schedule.
     */
    public function regenerateAsarcoCertificate(Request $request, $id)
    {
        $training = TrainingSchedule::with(['template', 'parentSchedule'])->findOrFail($id);

        if (!auth()->user()->can('edit schedule') || !$training->canRegenerateAsarcoCertificate()) {
            return response()->json([
                'success' => false,
                'message' => 'Asarco certificate cannot be regenerated for this schedule.',
            ], 403);
        }

        $this->validateAsarcoSignatoriesOnComplete($request, $training);
        $this->persistAsarcoSignatoriesOnComplete($request, $training);
        $training->refresh();

        $this->clearAsarcoCertificatesForRegeneration($training);

        GenerateAsarcoScheduleCertificateJob::dispatch($training->id, null, auth()->id());

        session()->flash('success', 'Asarco certificate generation has started. Certificates will appear once they are ready.');

        return response()->json([
            'success' => true,
            'message' => 'Asarco certificate generation has started. Certificates will appear once they are ready.',
        ]);
    }

    /**
     * Remove existing Asarco certificate files and rows so the attendee list
     * stays empty until regeneration finishes.
     */
    private function clearAsarcoCertificatesForRegeneration(TrainingSchedule $training): void
    {
        $scheduleIds = $training->isRecurringMeetingsSeries()
            ? $this->getSeriesAttendanceBuckets($training)['schedule_ids']
            : [$training->id];

        $asarcoCerts = AsarcoScheduleCertificate::whereIn('training_id', $scheduleIds)->get();
        foreach ($asarcoCerts as $cert) {
            if (!empty($cert->file_path) && Storage::disk('public')->exists($cert->file_path)) {
                Storage::disk('public')->delete($cert->file_path);
            }
        }
        AsarcoScheduleCertificate::whereIn('training_id', $scheduleIds)->delete();

        $taskCerts = TaskTrainingCertificate::where('type', 6)
            ->whereIn('training_id', $scheduleIds)
            ->get();
        foreach ($taskCerts as $cert) {
            if (!empty($cert->file_path) && Storage::disk('public')->exists($cert->file_path)) {
                Storage::disk('public')->delete($cert->file_path);
            }
        }
        TaskTrainingCertificate::where('type', 6)
            ->whereIn('training_id', $scheduleIds)
            ->delete();
    }

    /**
     * Synchronously generate an Asarco certificate for a single partial attendee
     * from the Manually Certificates modal, then return the download link.
     */
    public function generateAsarcoCertificate(Request $request, $id)
    {
        $training = TrainingSchedule::with(['parentSchedule', 'template'])->findOrFail($id);

        if (!$this->canShowManualCertificates($training)) {
            return response()->json([
                'success' => false,
                'message' => 'Manual certificate actions are not available for this schedule.',
            ], 403);
        }

        $template = $training->template;
        if (!$template || !(int) $template->asarco_certificate || empty($template->schedule_certificate_id)) {
            return response()->json([
                'success' => false,
                'message' => 'Asarco certificate is not enabled for this schedule template.',
            ], 422);
        }

        $request->validate([
            'learner_id' => 'required|integer',
        ]);

        $learnerId = (int) $request->learner_id;
        $buckets = $this->getSeriesAttendanceBuckets($training);

        if (!in_array($learnerId, array_map('intval', $buckets['unique_learner_ids']), true)) {
            return response()->json([
                'success' => false,
                'message' => 'This learner is not a partial attendee for this series.',
            ], 422);
        }

        $existingCert = TaskTrainingCertificate::where('user_id', $learnerId)
            ->where('type', 6)
            ->whereIn('training_id', $buckets['schedule_ids'])
            ->whereNotNull('file_path')
            ->first();

        if ($existingCert) {
            return response()->json([
                'success' => false,
                'message' => 'Asarco certificate already exists for this learner.',
            ], 422);
        }

        $hasAsarco = AsarcoScheduleCertificate::where('user_id', $learnerId)
            ->whereIn('training_id', $buckets['schedule_ids'])
            ->exists();

        if ($hasAsarco) {
            return response()->json([
                'success' => false,
                'message' => 'Asarco certificate already exists for this learner.',
            ], 422);
        }

        try {
            $certificate = $this->generateAsarcoCertificateForLearner(
                $training,
                $learnerId,
                $buckets['schedule_ids']
            );
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Failed to generate Asarco certificate. Please try again.',
            ], 500);
        }

        if (!$certificate) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate Asarco certificate. Please try again.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Asarco certificate generated successfully.',
            'certificate' => [
                'type' => 'asarco',
                'label' => $certificate->title ?: 'Asarco Certificate',
                'download_url' => route('specific-certificate.download', encrypt($certificate->id)),
            ],
        ]);
    }

    /**
     * Run Asarco certificate generation for one learner in-process (no queue)
     * and return the resulting type-6 TaskTrainingCertificate row.
     */
    private function generateAsarcoCertificateForLearner(
        TrainingSchedule $training,
        int $learnerId,
        array $scheduleIds
    ): ?TaskTrainingCertificate {
        GenerateAsarcoScheduleCertificateJob::dispatchSync(
            $training->id,
            [$learnerId],
            auth()->id(),
            true
        );

        return TaskTrainingCertificate::where('user_id', $learnerId)
            ->where('type', 6)
            ->whereIn('training_id', $scheduleIds)
            ->whereNotNull('file_path')
            ->latest('id')
            ->first();
    }

    /**
     * Attendance buckets across every meeting in a recurring series.
     *
     * @return array{schedule_ids: array, total_schedule_count: int, common_learner_ids: array, unique_learner_ids: array}
     */
    private function getSeriesAttendanceBuckets(TrainingSchedule $training): array
    {
        $parentId = $training->parent_schedule_id ?? $training->id;

        $scheduleIds = TrainingSchedule::where('parent_schedule_id', $parentId)
            ->pluck('id')
            ->push($parentId)
            ->unique()
            ->values()
            ->toArray();

        $totalScheduleCount = count($scheduleIds);

        $attendanceCounts = DB::table('training_schedule_learners')
            ->whereIn('schedule_id', $scheduleIds)
            ->where('attendance_status', 2)
            ->select('user_id', DB::raw('COUNT(DISTINCT schedule_id) as schedule_count'))
            ->groupBy('user_id')
            ->get();

        $commonLearnerIds = [];
        $uniqueLearnerIds = [];

        foreach ($attendanceCounts as $row) {
            if ($row->schedule_count >= $totalScheduleCount) {
                $commonLearnerIds[] = $row->user_id;
            } else {
                $uniqueLearnerIds[] = $row->user_id;
            }
        }

        return [
            'schedule_ids' => $scheduleIds,
            'total_schedule_count' => $totalScheduleCount,
            'common_learner_ids' => $commonLearnerIds,
            'unique_learner_ids' => $uniqueLearnerIds,
        ];
    }

    /**
     * Show "Manually Certificates" on the completed last occurrence of a
     * last_schedule series (any template certificate option), when there is
     * at least one partial attendee.
     */
    private function canShowManualCertificates(TrainingSchedule $training): bool
    {
        if ((int) $training->is_last_occurrence !== 1) {
            return false;
        }

        if ((int) $training->status !== 5) {
            return false;
        }

        $mode = $training->recurrence_certificate_mode
            ?? $training->parentSchedule?->recurrence_certificate_mode;
        if ($mode !== 'last_schedule') {
            return false;
        }

        $buckets = $this->getSeriesAttendanceBuckets($training);

        return count($buckets['unique_learner_ids']) > 0;
    }

    /**
     * Split a recurring series into completed / accepted-blocked / cancel / delete targets.
     */
    private function resolveSeriesBuckets(TrainingSchedule $training): array
    {
        $series = $training->seriesSchedules()->load([
            'template.training_types',
            'location.parentLocation',
            'creator',
        ]);

        $hasAccepted = function (TrainingSchedule $meeting): bool {
            return TrainingScheduleLearner::where('schedule_id', $meeting->id)
                ->where('invitation_status', 2)
                ->exists();
        };

        $completed = $series->filter(fn(TrainingSchedule $m) => (int) $m->status === 5)->values();

        $notCompleted = $series->filter(fn(TrainingSchedule $m) => (int) $m->status !== 5)->values();

        $acceptedBlocked = $notCompleted->filter(fn(TrainingSchedule $m) => $hasAccepted($m))->values();

        $cancelTargets = $notCompleted
            ->filter(fn(TrainingSchedule $m) => (int) $m->status !== 4)
            ->values();

        $deleteTargets = $notCompleted
            ->filter(fn(TrainingSchedule $m) => !$hasAccepted($m))
            ->values();

        return [
            'series' => $series,
            'completed' => $completed,
            'acceptedBlocked' => $acceptedBlocked,
            'cancelTargets' => $cancelTargets,
            'deleteTargets' => $deleteTargets,
        ];
    }

    /**
     * Edit path for recurring series: wipe the series and recreate from updated form data.
     * Allowed for drafts always; for published series only when no learner is marked present.
     */
    private function recreateRecurringSeries(Request $request, TrainingSchedule $existingSchedule)
    {
        $master = $existingSchedule->resolveMasterSchedule();

        if ($master->isRecurringSeriesEditBlocked()) {
            return redirect()->route('class_schedule.index')
                ->with('error', 'This recurring schedule cannot be edited because one or more learners have already been marked present in this series.');
        }

        /* Preserve master recurrence settings (edit form does not expose pattern controls) */
        $recurrenceDays = [];
        if (! empty($master->recurrence_days)) {
            $recurrenceDays = array_map('intval', array_filter(explode(',', (string) $master->recurrence_days), 'strlen'));
        }

        $baseTitle = preg_replace('/\s*-\s*Day\s+\d+\s*$/i', '', (string) ($request->title ?: $master->title));
        $baseTitle = trim((string) $baseTitle);

        $yearlyMonthDayInput = null;
        if ($master->recurrence_pattern === 'yearly' && ! empty($master->recurrence_yearly_month_day)) {
            /* Stored as m-d; convert to a full date for validation helpers */
            try {
                $yearlyMonthDayInput = Carbon::createFromFormat(
                    'Y-m-d',
                    Carbon::parse($request->scheduled_on ?: $master->scheduled_on)->format('Y') . '-' . $master->recurrence_yearly_month_day
                )->toDateString();
            } catch (Exception $e) {
                $yearlyMonthDayInput = $request->scheduled_on ?: $master->scheduled_on;
            }
        }

        $request->merge([
            'title' => $baseTitle,
            'is_recurring' => 1,
            'recurrence_pattern' => $master->recurrence_pattern,
            'recurrence_interval' => $master->recurrence_interval ?: 1,
            'recurrence_days' => $master->recurrence_pattern === 'weekly'
                ? ($recurrenceDays[0] ?? null)
                : null,
            'monthly_ordinal' => $master->recurrence_monthly_option,
            'monthly_weekday' => $master->recurrence_pattern === 'monthly'
                ? ($recurrenceDays[0] ?? null)
                : null,
            'yearly_month_day' => $yearlyMonthDayInput,
            'recurrence_end_date' => $master->recurrence_end_date,
            'recurrence_certificate_mode' => $master->recurrence_certificate_mode ?: 'per_schedule',
            'carry_learners' => (int) $master->carry_learners === 1 ? 1 : 0,
        ]);

        $maxRangeYears = $request->recurrence_pattern === 'yearly' ? 5 : 2;
        try {
            $maxEndDate = Carbon::parse($request->scheduled_on)->addYears($maxRangeYears)->toDateString();
        } catch (Exception $e) {
            $maxEndDate = now()->addYears($maxRangeYears)->toDateString();
        }

        $request->validate(array_merge([
            'scheduled_on' => ['required', 'date'],
            'scheduled_from' => ['required'],
            'scheduled_to' => ['required', 'after:scheduled_from'],
            'recurrence_pattern' => ['required', 'in:daily,weekly,monthly,yearly'],
            'recurrence_interval' => ['nullable', 'required_if:recurrence_pattern,daily', 'integer', 'min:1', 'max:99'],
            'monthly_ordinal' => ['nullable', 'required_if:recurrence_pattern,monthly', 'in:first,second,third,fourth,last'],
            'monthly_weekday' => ['nullable', 'required_if:recurrence_pattern,monthly', 'integer', 'between:0,6'],
            'yearly_month_day' => ['nullable', 'required_if:recurrence_pattern,yearly', 'date'],
            'recurrence_end_date' => [
                'required',
                'date',
                'after:scheduled_on',
                'before_or_equal:' . $maxEndDate,
            ],
            'recurrence_days' => ['nullable', 'required_if:recurrence_pattern,weekly', 'integer', 'between:0,6'],
            'recurrence_certificate_mode' => ['nullable', 'in:per_schedule,last_schedule'],
        ], $this->asarcoSignatoryRules($request, $master)), array_merge([
            'scheduled_to.after' => 'End time must be after start time.',
            'recurrence_end_date.after' => 'Recurrence end date must be after the schedule start date.',
            'recurrence_end_date.before_or_equal' => 'Recurrence range cannot exceed ' . $maxRangeYears . ' years from the start date.',
            'recurrence_days.required_if' => 'Please select a day of the week for weekly recurrence.',
            'recurrence_interval.required_if' => 'Please enter the recurrence interval.',
            'monthly_ordinal.required_if' => 'Please select which week of the month for monthly recurrence.',
            'monthly_weekday.required_if' => 'Please select a day of the week for monthly recurrence.',
            'yearly_month_day.required_if' => 'Please select the month and date for yearly recurrence.',
        ], $this->asarcoSignatoryMessages()));

        [$recurrenceDates, $recurrenceInterval, $recurrenceWeekDays, $monthlyOrdinal, $yearlyMonthDay] = $this->resolveRecurrenceInputs($request);

        if (count($recurrenceDates) > 100) {
            throw ValidationException::withMessages([
                'recurrence_end_date' => 'This recurrence generates more than 100 schedules. Please shorten the range or increase the interval.',
            ]);
        }

        /* Keep existing uploaded files so recreate does not lose attachments */
        $preservedFiles = TrainingScheduleFile::where('training_schedule_id', $master->id)
            ->get(['file_name', 'file_path', 'file_size'])
            ->map(fn ($file) => [
                'file_name' => $file->file_name,
                'file_path' => $file->file_path,
                'file_size' => $file->file_size,
            ])
            ->all();

        $seriesIds = $master->seriesSchedules()->pluck('id')->all();

        DB::beginTransaction();

        try {
            /* Delete children first, then master */
            foreach ($seriesIds as $seriesId) {
                if ((int) $seriesId !== (int) $master->id) {
                    $this->hardDeleteSchedule($seriesId);
                }
            }
            $this->hardDeleteSchedule($master->id);

            $useDayLabeling = ! empty($recurrenceDates)
                && ($request->recurrence_certificate_mode ?: 'per_schedule') === 'last_schedule';

            $masterTitle = ($useDayLabeling && $baseTitle)
                ? $baseTitle . ' - Day 1'
                : $baseTitle;

            $slug = $useDayLabeling
                ? (($request->class_slug ?: Str::slug($baseTitle)) . '-day-1')
                : ($request->class_slug ?: Str::slug($baseTitle));
            $originalSlug = $slug;
            $count = 1;
            while (TrainingSchedule::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $count;
                $count++;
            }

            $schedule = TrainingSchedule::create([
                'title' => $masterTitle,
                'slug' => $slug,
                'template_id' => $request->template_id,
                'room_id' => $request->room_id,
                'description' => $request->description,
                'scheduled_on' => $request->scheduled_on,
                'scheduled_from' => $request->scheduled_from,
                'scheduled_to' => $request->scheduled_to,
                'scheduled_capacity' => $request->scheduled_capacity ?? 0,
                'status' => 1,
                'training_type' => $request->training_type,
                'meeting_url' => $request->meeting_url,
                'is_private' => $request->boolean('is_private') ? 1 : 0,
                'is_draft' => $request->is_draft,
                'is_recurring' => 1,
                'recurrence_pattern' => $request->recurrence_pattern,
                'recurrence_interval' => $recurrenceInterval,
                'recurrence_days' => in_array($request->recurrence_pattern, ['weekly', 'monthly'], true)
                    ? implode(',', $recurrenceWeekDays)
                    : null,
                'recurrence_monthly_option' => $monthlyOrdinal,
                'recurrence_yearly_month_day' => $yearlyMonthDay,
                'recurrence_end_date' => $request->recurrence_end_date,
                'recurrence_certificate_mode' => $request->recurrence_certificate_mode ?: 'per_schedule',
                'carry_learners' => (
                    ($request->recurrence_certificate_mode === 'last_schedule') || $request->boolean('carry_learners')
                ) ? 1 : 0,
                'is_last_occurrence' => empty($recurrenceDates) ? 1 : 0,
                'created_by' => auth()->id(),
                'left_side_name_title' => $request->input('left_side_name_title'),
                'right_side_name_title' => $request->input('right_side_name_title'),
            ]);

            $this->persistAsarcoCertificateSignatories($schedule, $request);

            /* Re-attach preserved files, then any newly uploaded ones */
            foreach ($preservedFiles as $file) {
                TrainingScheduleFile::create([
                    'training_schedule_id' => $schedule->id,
                    'file_name' => $file['file_name'],
                    'file_path' => $file['file_path'],
                    'file_size' => $file['file_size'],
                ]);
            }

            if ($request->hasFile('file_name')) {
                foreach ($request->file('file_name') as $file) {
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $filePath = $file->storeAs(
                        'training_schedule_files',
                        $fileName,
                        'public'
                    );
                    TrainingScheduleFile::create([
                        'training_schedule_id' => $schedule->id,
                        'file_name' => $fileName,
                        'file_path' => $filePath,
                        'file_size' => $file->getSize(),
                    ]);
                }
            }

            $learnersRaw = array_filter(explode(',', $request->input('learners') ?? ''));
            $learners = [];
            foreach ($learnersRaw as $item) {
                [$itemId, $isRequired] = array_pad(explode(':', $item), 2, 0);
                $parsedId = (int) $itemId;
                if ($parsedId <= 0) {
                    continue;
                }
                $learners[] = [
                    'id' => $parsedId,
                    'is_required' => (int) $isRequired,
                ];
            }

            $groupsRaw = array_filter(explode(',', $request->input('groups') ?? ''));
            $groups = [];
            foreach ($groupsRaw as $item) {
                [$itemId, $isRequired] = array_pad(explode(':', $item), 2, 0);
                $parsedId = (int) $itemId;
                if ($parsedId <= 0) {
                    continue;
                }
                $groups[] = [
                    'id' => $parsedId,
                    'is_required' => (int) $isRequired,
                ];
            }

            if (! empty($groups) && is_array($groups)) {
                foreach ($groups as $groupData) {
                    TrainingScheduleGroup::create([
                        'schedule_id' => $schedule->id,
                        'template_id' => $request->template_id,
                        'group_id' => $groupData['id'],
                        'is_mandatory_attend' => $groupData['is_required'],
                    ]);

                    $groupUsers = GroupUser::where('group_id', $groupData['id'])->active()->pluck('user_id');
                    foreach ($groupUsers as $userId) {
                        $learner = TrainingScheduleLearner::firstOrCreate(
                            [
                                'schedule_id' => $schedule->id,
                                'user_id' => $userId,
                            ],
                            [
                                'template_id' => $request->template_id,
                                'invited_by' => auth()->id(),
                                'is_self_enrolled' => 0,
                                'invitation_status' => $groupData['is_required'] ? 2 : 1,
                                'attendance_status' => 1,
                                'is_via_group' => 1,
                            ]
                        );

                        $learner->group_id = $groupData['id'];
                        $learner->is_mandatory_attend = $groupData['is_required'];
                        if ($groupData['is_required'] && $learner->invitation_status === 1) {
                            $learner->invitation_status = 2;
                        }
                        $learner->save();
                    }
                }
            }

            if (! empty($learners) && is_array($learners)) {
                foreach ($learners as $learnerData) {
                    $learner = TrainingScheduleLearner::firstOrCreate(
                        [
                            'schedule_id' => $schedule->id,
                            'user_id' => $learnerData['id'],
                        ],
                        [
                            'template_id' => $request->template_id,
                            'invited_by' => auth()->id(),
                            'is_self_enrolled' => 0,
                            'invitation_status' => $learnerData['is_required'] ? 2 : 1,
                            'attendance_status' => 1,
                            'is_via_group' => 0,
                        ]
                    );

                    $learner->is_mandatory_attend = $learnerData['is_required'] ?? 0;
                    if ($learnerData['is_required'] && $learner->invitation_status === 1) {
                        $learner->invitation_status = 2;
                    }
                    $learner->save();
                }
            }

            $schedule->instructors()->sync($request->instructors);

            if (! empty($recurrenceDates)) {
                $lastOccurrence = null;
                $dayNumber = 1;
                foreach ($recurrenceDates as $occurrenceDate) {
                    $dayNumber++;
                    $lastOccurrence = $this->createRecurrenceOccurrence($schedule, $occurrenceDate, $request, $dayNumber);
                }
                $lastOccurrence->update(['is_last_occurrence' => 1]);
            }

            DB::commit();

            $shouldNotify = (int) $request->input('notify_learners', 0) === 1;

            if ($schedule->is_draft != 1 && $shouldNotify) {
                $schedule->learners()->where('users.learner_type', '!=', 2)->each(function ($learner) use ($schedule) {
                    SendTrainingInvitationEmail::dispatch($learner->id, $schedule->id);
                });

                $schedule->instructors()->each(function ($instructor) use ($schedule) {
                    SendTrainingInvitationEmail::dispatch($instructor->id, $schedule->id);
                });

                $notifyLearners = $schedule->learners()->whereIn('learner_type', [0, 1, 3])->get()
                    ->map(fn ($learner) => ['user_id' => $learner->id])
                    ->toArray();
                $notifyInstructors = $schedule->instructors()->get()
                    ->map(fn ($instructor) => ['user_id' => $instructor->id]);
                $notifyUsers = collect($notifyLearners)->merge(collect($notifyInstructors))
                    ->unique('user_id')
                    ->values()
                    ->toArray();

                sendMultiRoleNotification(
                    [7],
                    19,
                    [
                        'training_name' => $schedule->title,
                    ],
                    'my.class.schedule',
                    [],
                    $notifyUsers,
                    [],
                    auth()->id()
                );
            }

            $successMessage = 'Class schedule updated successfully.';
            if (! empty($recurrenceDates)) {
                $statusLabel = $request->is_draft == 1 ? 'draft' : 'scheduled';
                $successMessage .= ' Series recreated with ' . count($recurrenceDates) . ' recurring schedule(s) as ' . $statusLabel . '.';
                if ($schedule->is_draft != 1) {
                    $successMessage .= $shouldNotify
                        ? ' Learners were notified.'
                        : ' Learners were not notified.';
                }
            }

            $createdSchedules = collect([$schedule])->merge(
                TrainingSchedule::where('parent_schedule_id', $schedule->id)
                    ->orderBy('scheduled_on')
                    ->orderBy('id')
                    ->get(['id', 'title', 'slug', 'scheduled_on'])
            );

            $createdScheduleUrls = $createdSchedules
                ->filter(fn ($item) => ! empty($item->slug))
                ->map(fn ($item) => [
                    'title' => $item->title,
                    'url' => url('/class/' . $item->slug),
                    'scheduled_on' => $item->scheduled_on
                        ? date('M d, Y', strtotime($item->scheduled_on))
                        : '',
                ])
                ->values()
                ->all();

            return redirect()->route('class_schedule.index')
                ->with('success', $successMessage)
                ->with('created_schedule_urls', $createdScheduleUrls)
                ->with('schedule_urls_popup_title', count($createdScheduleUrls) > 1 ? 'Schedules Updated' : 'Schedule Updated');
        } catch (Exception $e) {
            DB::rollBack();

            return redirect()->route('class_schedule.index')
                ->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Hard-delete a schedule and all related pivot/child rows.
     */
    private function hardDeleteSchedule($id): void
    {
        $training = TrainingSchedule::find($id);
        if (!$training) {
            return;
        }

        TrainingScheduleLearner::where('schedule_id', $id)->delete();
        TrainingScheduleGroup::where('schedule_id', $id)->delete();
        ScheduleInstructor::where('training_id', $id)->delete();
        TrainingScheduleFile::where('training_schedule_id', $id)->delete();
        TrainingScheduleWaitingList::where('schedule_id', $id)->delete();
        TaskTrainingCertificate::where('training_id', $id)->delete();
        AsarcoScheduleCertificate::where('training_id', $id)->delete();

        $training->delete();
    }

    public function class_schedule_demo()
    {
        $page_title = 'Class Schedule Demo';
        return view('class_schedule_demo', compact('page_title'));
    }
}
