<?php

namespace App\Http\Controllers;

use App\Exports\LearnerExport;
use App\Exports\RecurringSeriesTrainingExport;
use App\Exports\SingleLearnerExport;
use App\Exports\SingleTrainingExport;
use App\Exports\TrainingExport;
use App\Models\ScheduleTemplate;
use App\Models\TrainingLocation;
use App\Models\TrainingSchedule;
use App\Models\TrainingScheduleLearner;
use App\Models\TrainingType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Maatwebsite\Excel\Facades\Excel;


class TrainingReportController extends Controller
{
    public function index(Request $request)
    {
        $data = [
            'page_title' => 'Training Report',
            'learner' => User::find(auth()->id()),
            'schedule_templates' => ScheduleTemplate::active()->get(),
            'instructors' => User::role(['scheduling_admin', 'scheduling_manager', 'scheduling_clerk', 'admin'])->where('id', '!=', 1)->active()->get(),
            // 'rooms' => TrainingLocation::active()->get()
            'rooms' => TrainingLocation::active()->whereNull('primary_location_id') // parents
                ->with(['subLocations' => function ($q) {
                    $q->where('is_primary', 0)->active();
                }])
                ->get(),
            'primary_rooms' => TrainingLocation::active()->whereNotNull('primary_location_id') // parents
                ->get(),
            // 'training_types' => TrainingType::active()->get()
        ];

        $all_trainings = TrainingSchedule::visibleTo()
            ->where('is_draft', 0)
            ->when($request->input('training_search'), function ($query) use ($request) {
                $training_search = $request->input('training_search');
                $query->whereHas('template', function ($r) use ($training_search) {
                    $r->where('title', 'like', "%{$training_search}%");
                });
            })
            ->when($request->input('filter_template') && $request->input('filter_template') != 'all', function ($query) use ($request) {
                $query->where('template_id', $request->input('filter_template'));
            })
            /*->when($request->input('filter_room') && $request->input('filter_room') != 'all', function ($query) use ($request) {
                $query->where('room_id', $request->input('filter_room'));
            })*/
            ->when($request->instructors && $request->instructors != 'all', function ($q) use ($request) {
                $q->whereHas('instructors', function ($q) use ($request) {
                    $q->where('instructor_id', $request->instructors);
                });
            })
            ->when($request->filter_room && $request->filter_room != 'all', function ($q) use ($request) {
                $location = TrainingLocation::with('subLocations')->find($request->filter_room);
                if ($location->subLocations->count() > 0) {
                    $q->whereIn('room_id', $location->subLocations->pluck('id'));
                } else {
                    $q->where('room_id', $request->filter_room);
                }
            })
            ->when($request->input('filter_schedule_type') && $request->input('filter_schedule_type') != 'all', function ($query) use ($request) {
                if ($request->input('filter_schedule_type') === 'recurring') {
                    $query->where(function ($q) {
                        $q->where('is_recurring', 1)
                            ->orWhereNotNull('parent_schedule_id');
                    });
                } elseif ($request->input('filter_schedule_type') === 'single') {
                    $query->where('is_recurring', 0)
                        ->whereNull('parent_schedule_id');
                }
            })
            ->when($request->input('from_date'), function ($query) use ($request) {
                $query->where('scheduled_on', '>=', $request->input('from_date'));
            })
            ->when($request->input('to_date'), function ($query) use ($request) {
                $query->where('scheduled_on', '<=', $request->input('to_date'));
            })
            ->when($request->input('filter_status'), function ($query) use ($request) {
                $query->whereIn('status', $request->input('filter_status'));
            })
            ->when($request->input('filter_is_must_attend'), function ($query) use ($request) {
                $query->where('required_to_attend', $request->input('filter_is_must_attend'));
            })
            ->when($request->input('filter_is_due'), function ($query) {
                $query->whereNotIn('status', [5, 4])
                    ->whereRaw("STR_TO_DATE(CONCAT(scheduled_on,' ',scheduled_to), '%Y-%m-%d %H:%i:%s') < NOW()");
            })->orderBy('scheduled_on', 'asc');

        /* Report Export */
        if ($request->boolean('isExport')) {
            $exportQuery = clone $all_trainings;
            $trainings = $exportQuery->with(['template', 'location'])->get();
            Excel::store(new TrainingExport($trainings, $request->all()), 'allscheduletrainings-' . date('dmY') . '.xlsx', 'public');
            return response()->json([
                'file_url' => asset('storage/' . 'allscheduletrainings-' . date('dmY') . '.xlsx')
            ]);
        }

        $data['all_trainings'] = $all_trainings->paginate(config('custom.pagination_limit'));
        $counts = TrainingSchedule::visibleTo()->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status = 5 THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = 4 THEN 1 ELSE 0 END) as cancelled
            ")->where('is_draft', 0)->first();
        $data['all_trainings_count'] = $counts->total;
        $data['completed_trainings_count'] = $counts->completed;
        $data['cancelled_trainings_count'] = $counts->cancelled;
        $data['upcoming_trainings_count'] = TrainingSchedule::visibleTo()
            ->where('is_draft', 0)
            ->whereNotIn('status', [4, 5])
            ->where('scheduled_on', '>', now()->toDateString())
            ->count();

        if ($request->ajax()) {
            return response()->json(['html' => view('training.report_schedule_list', ['all_trainings' => $data['all_trainings']])->render()]);
        }
        return view('training.report', $data);
    }

    public function single_training_export($id)
    {
        $training = TrainingSchedule::with([
            'template.training_types',
            'location.parentLocation',
            'creator',
            'instructors',
        ])->find($id);

        if (!$training) {
            abort(404, 'Training not found');
        }

        if (!$training->isVisibleTo()) {
            return redirect_unauthorized_schedule();
        }

        $filename = 'scheduletraininglearners-' . date('dmY') . '.xlsx';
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
                $learnersByScheduleId[$meeting->id] = TrainingScheduleLearner::where('schedule_id', $meeting->id)
                    ->with(['learners', 'group', 'attendanceTakenBy'])
                    ->get();
            }

            return Excel::download(
                new RecurringSeriesTrainingExport($orderedMeetings, $learnersByScheduleId),
                $filename
            );
        }

        $learner = TrainingScheduleLearner::where('schedule_id', $id)->get();

        return Excel::download(new SingleTrainingExport($learner, $training), $filename);
    }

    public function learners(Request $request)
    {

        /* History-driven: include converted admins who still have schedule invite rows */
        $learners = User::active()
            ->whereHas('schedule_invited_learner.schedule', function ($q) {
                $q->visibleTo();
            })
            ->when($request->input('learner_search'), function ($query) use ($request) {
                $learner_search = $request->input('learner_search');
                $query->where('name', 'like', "%{$learner_search}%");
            })
            ->when($request->input('learner_type') !== null  && $request->input('learner_type') != 'all', function ($query) use ($request) {
                $learner_type = $request->input('learner_type');
                $query->where('learner_type', $learner_type);
            })
            ->when($request->site_id && $request->site_id != 'all', function ($q) use ($request) {
                $location = TrainingLocation::with('subLocations')->find($request->site_id);
                if ($location->subLocations?->count() > 0) {
                    $q->whereHas('schedule_invited_learner.schedule', function ($qs) use ($request, $location) {
                        $qs->visibleTo()->whereIn('room_id', $location->subLocations->pluck('id'));
                    });
                } else {
                    $q->whereHas('schedule_invited_learner.schedule', function ($qs) use ($request, $location) {
                        $qs->visibleTo()->where('room_id', $request->site_id);
                    });
                }
            })

            ->when($request->filled('template_id') && $request->template_id != 'all', function ($query) use ($request) {

                $query->whereHas('schedule_invited_learner.schedule', function ($q) use ($request) {
                    $q->visibleTo()->where('template_id', $request->template_id);
                });
            });
        if ($request->boolean('isLearnerExport')) {
            $exportQuery = clone $learners;
            $learnerss = $exportQuery->get();
            Excel::store(new LearnerExport($learnerss), 'allschedulelearner-' . date('dmY') . '.xlsx', 'public');
            return response()->json([
                'file_url' => asset('storage/' . 'allschedulelearner-' . date('dmY') . '.xlsx')
            ]);
        }
        $data['learners'] = $learners->paginate(Config::get('custom.pagination_limit') ?? 20);



        return response()->json(['html' => view('training.report_learner_list', ['learners' => $data['learners']])->render()]);
    }

    public function single_learner_export($id)
    {
        // $learner = TrainingScheduleLearner::where('user_id', $id)->first();
        $learner = User::where('id', $id)->first();
        if (!$learner) {
            abort(404, "Training not found");
        }
        return Excel::download(new SingleLearnerExport($learner), 'schedulelearner-' . date('dmY') . '.xlsx');
    }


    public function learner_detail_report(Request $request, $id)
    {
        $data['page_title'] = 'Learner Training Report';
        $data['learner'] = User::with('training_schedules')->find($id);
        $data['schedule_templates'] = ScheduleTemplate::active()->get();
        // $data['rooms'] = TrainingLocation::active()->get();

        $data['rooms'] = TrainingLocation::active()->whereNull('primary_location_id') // parents
            ->with(['subLocations' => function ($q) {
                $q->where('is_primary', 0)->active();
            }])
            ->get();

        $data['schedule_ids'] = TrainingScheduleLearner::where('user_id', $id)
            ->when($request->type && $request->type == 'learner_profile', function ($query) use ($request) {
                $query->where('invitation_status', 2);
            })
            ->when($request->input('filter_invi_status'), function ($query) use ($request, $id) {
                $status = $request->input('filter_invi_status');
                $statuses = array_map('intval', is_array($status) ? $status : [$status]);

                if (array_intersect($statuses, [1, 2, 3])) {
                    $query->where('is_self_enrolled', 0)->whereIn('invitation_status', $statuses);
                }

                if (in_array(4, $statuses)) {
                    $query->where('is_self_enrolled', 1);
                }
            })->pluck('schedule_id')->toArray();
        $data['all_trainings'] = TrainingSchedule::visibleTo()->whereIn('id', $data['schedule_ids']);
        if ($request->ajax()) {

            if ($request->boolean('isLearnerExport')) {
                $learner = User::where('id', $id)->first();
                Excel::store(new SingleLearnerExport($learner, $request->type), 'schedule_learner-' . date('dmY') . '.xlsx', 'public');
                return response()->json([
                    'file_url' => asset('storage/' . 'schedule_learner-' . date('dmY') . '.xlsx')
                ]);
            }

            $data['all_trainings'] = $data['all_trainings']
                ->when($request->input('filter_status'), function ($query) use ($request) {
                    $query->whereIn('status', $request->input('filter_status'));
                })
                ->when($request->search, function ($query) use ($request) {
                    /* $query->whereHas('template', function ($q) use ($request) { */
                    $query->where('title', 'like', "%{$request->search}%");
                    /* }); */
                })
                ->when($request->input('filter_template') && $request->input('filter_template') != 'all', function ($query) use ($request) {
                    $query->where('template_id', $request->input('filter_template'));
                })
                /*->when($request->input('filter_room') && $request->input('filter_room') != 'all', function ($query) use ($request) {
                    dd('yees here');
                    $query->where('room_id', $request->input('filter_room'));
                })*/
                ->when($request->filter_room && $request->filter_room != 'all', function ($q) use ($request) {
                    $location = TrainingLocation::with('subLocations')->find($request->filter_room);
                    if ($location->subLocations->count() > 0) {
                        $q->whereIn('room_id', $location->subLocations->pluck('id'));
                    } else {
                        $q->where('room_id', $request->filter_room);
                    }
                })
                ->when($request->input('from_date'), function ($query) use ($request) {
                    $query->where('scheduled_on', '>=', $request->input('from_date'));
                })
                ->when($request->input('to_date'), function ($query) use ($request) {
                    $query->where('scheduled_on', '<=', $request->input('to_date'));
                })->paginate(config('custom.pagination_limit'));
            return response()->json(['html' => view('training.report_learner_view_list', ['all_trainings' => $data['all_trainings'], 'learner' => $data['learner']])->render()]);
        }
        return view('training.report_learner_view', $data);
    }



    public function export_all_training(Request $request)
    {
        dd('yees here');
    }
}
