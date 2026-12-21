<?php

namespace App\Http\Controllers;

use DatePeriod;
use DateInterval;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Company;
use App\Models\ScormSession;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\CourseEnrollment;
use Illuminate\Support\Facades\DB;

class GraphsController extends Controller
{

    public function index(Request $request)
    {
        $data['page_title'] = 'Learner Progress Graph';
        $data['learner'] = auth()->user();
        $data['companies'] = Company::orderBy('name')->get();


        // $startDate = explode(' to ', $request->input('filter_date'))[0] ?? null;
        // $endDate = explode(' to ', $request->input('filter_date'))[1] ?? null;
        // if ($startDate && $endDate) {
        //     $startDate = Carbon::createFromFormat('Y-m-d', trim($startDate))->startOfDay();
        //     $endDate = Carbon::createFromFormat('Y-m-d', trim($endDate))->endOfDay();
        // } else {
        //     $startDate = null;
        //     $endDate = null;
        // }
        // $learner_type = $request->input('filter_learner_type') == 0 || $request->input('filter_learner_type') == 1 ? $request->input('filter_learner_type') : null;
        // $status = $request->input('filter_status') == 0 || $request->input('filter_status') == 1 ? $request->input('filter_status') : null;
        // $company_id = $request->input('filter_company') && $request->input('filter_company') != 'all' ? $request->input('filter_company') : null;


        // $userFilter = function ($query, $prefix) use ($learner_type, $startDate, $endDate, $status, $company_id) {

        //     $query->when(!is_null($learner_type), function ($q) use ($prefix, $learner_type) {
        //         $q->where("$prefix.learner_type", $learner_type);
        //     });

        //     $query->when(!is_null($company_id), function ($q) use ($prefix, $company_id) {
        //         $q->where("$prefix.company_id", $company_id);
        //     });


        //     $query->when(!is_null($status), function ($q) use ($prefix, $status) {
        //         $q->where("$prefix.status", $status);
        //     });
        // };

        // $createdAtFilter = function ($query, $prefix) use ($startDate, $endDate) {
        //     $query->when($startDate && $endDate, function ($q) use ($prefix, $startDate, $endDate) {
        //         $q->whereBetween("$prefix.created_at", [$startDate, $endDate]);
        //     });
        // };

        list($userFilter, $createdAtFilter) = $this->prepareFilters($request);

        $data['active_learners_count'] = User::where(function ($q) use ($userFilter, $createdAtFilter) {
            $userFilter($q, 'users');
            $createdAtFilter($q, 'users');
        })->where('status', 1)->count();

        $data['inactive_learners_count'] = User::where(function ($q) use ($userFilter, $createdAtFilter) {
            $userFilter($q, 'users');
            $createdAtFilter($q, 'users');
        })->where('status', 0)->count();
        $data['average_learning_time'] = round(ScormSession::whereHas('user', function ($q) use ($userFilter, $createdAtFilter) {
            $userFilter($q, 'users');
            $createdAtFilter($q, 'scorm_sessions');
        })
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->avg('session_time') / 3600, 2); //avg learning time of last 6 months in hours 


        //-------------------------------------------------------------------------------------------------------
        //-----------------------------  Average Spent Time by Learner Type graph data  -------------------------
        //-------------------------------------------------------------------------------------------------------

        $data['contractor_avg_learning_time'] = round(
            ScormSession::query()
                // where('created_at', '>=', Carbon::now()->subMonths(6))
                ->whereHas('user', function ($q) use ($userFilter, $createdAtFilter) {
                    $userFilter($q, 'users');
                    $createdAtFilter($q, 'scorm_sessions');
                    $q->where('learner_type', 0);   // filter user type = 0
                })
                ->avg('session_time') / 3600,
            2
        ); //avg learning time of last 6 months in hours 
        $data['employee_avg_learning_time'] = round(
            ScormSession::query()
                // where('created_at', '>=', Carbon::now()->subMonths(6))
                ->whereHas('user', function ($q) use ($userFilter, $createdAtFilter) {
                    $userFilter($q, 'users');
                    $createdAtFilter($q, 'scorm_sessions');
                    $q->where('learner_type', 1);   // filter user type = 1
                })
                ->avg('session_time') / 3600,
            2
        ); //avg learning time of last 6 months in hours 

        //------------------------------------------------------------------------------------------------------
        //-----------------------------  learner activity trend over last 30 days graph data  ------------------
        //------------------------------------------------------------------------------------------------------

        $dailyActive = ScormSession::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(DISTINCT user_id) as active_users')
        )
            ->whereHas('user', function ($q) use ($userFilter, $createdAtFilter) {
                $userFilter($q, 'users');
                // $createdAtFilter($q, 'scorm_sessions');
            })
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'ASC')
            ->get()
            ->keyBy('date');   // Important: index by date
        $dates = [];
        $activeCounts = [];

        $start = Carbon::now()->subDays(29)->startOfDay(); // 30 days range
        $end   = Carbon::now()->startOfDay();

        $period = new DatePeriod($start, new DateInterval('P1D'), $end->copy()->addDay());

        foreach ($period as $date) {
            $formatted = $date->format('Y-m-d');

            $dates[] = $date->format('d M');
            $activeCounts[] = $dailyActive[$formatted]->active_users ?? 0;
        }

        $data['dates'] = $dates;
        $data['activeCounts'] = $activeCounts;

        //------------------------------------------------------------------------------------------------------
        //-----------------------------  Enrollment by Company graph data  -------------------------------------
        //------------------------------------------------------------------------------------------------------

        $companies = User::join('companies', 'users.company_id', '=', 'companies.id')
            ->where(function ($q) use ($userFilter, $createdAtFilter) {
                $userFilter($q, 'users');
                $createdAtFilter($q, 'users');
            })
            ->select('companies.name as company_name', DB::raw('COUNT(users.id) as total'))
            ->groupBy('users.company_id', 'companies.name')
            ->get();

        $data['company_names'] = $companies->pluck('company_name');
        $data['company_counts'] = $companies->pluck('total');
        // dd($data['company_names'], $data['company_counts']);

        //------------------------------------------------------------------------------------------------------
        //-----------------------------  Top Performers Leaderboard  graph data  -------------------------------
        //------------------------------------------------------------------------------------------------------

        $data['top_learners'] = CourseEnrollment::with([
            'user:id,name,company_id,status,profile_path,created_at,deleted_at',
            'user.company:id,name',
            'scorm_sessions:id,course_enrollment_id,session_time'
        ])
            ->whereHas('user', function ($q) use ($userFilter, $createdAtFilter) {
                $userFilter($q, 'users');
                // $createdAtFilter($q, 'users');
            })
            ->get()
            ->groupBy('user_id')
            ->map(function ($enrollments) {

                $user = $enrollments->first()->user;

                $total = $enrollments->count();
                $completed = $enrollments->where('status', 3)->count();

                if ($user->deleted_at === null) {

                    $completionRate = $total > 0 ? ($completed / $total) : 0;

                    return (object)[
                        'id' => $user->id,
                        'name' => $user->name,
                        'profile_path' => $user->profile_path,
                        'company_name' => $user->company?->name ?? null,
                        'total_courses' => $total,
                        'completed_courses' => $completed,
                        'completion_rate' => $completionRate,
                        'spend_time' => convertSecondsToHour(
                            $enrollments
                                ->flatMap(fn($enrollment) => $enrollment->scorm_sessions)
                                ->sum('session_time')
                        ),
                        'average_score' => round(
                            $enrollments->whereNotNull('quiz_score')->avg('quiz_score') ?: 0,
                            2
                        ),
                    ];
                }

                return null;
            })
            ->filter() // remove null items
            ->sortBy(function ($item) {
                return [
                    -$item->completion_rate,   // PRIORITY: highest completion rate
                    -$item->completed_courses  // tie-breaker: highest completed count
                ];
            })
            ->take(10)
            ->values();


        //-------------------------------------------------------------------------------------------------------
        //-----------------------------  Company-wise Performance Breakdown graph data  -------------------------
        //-------------------------------------------------------------------------------------------------------

        $data['company_wise_learners'] = $this->getCompanyWiseLearners($userFilter, $createdAtFilter, true);


        return view('graphs.learner_progress', $data);
    }

    private function prepareFilters(Request $request)
    {
        $startDate = explode(' to ', $request->input('filter_date'))[0] ?? null;
        $endDate = explode(' to ', $request->input('filter_date'))[1] ?? null;

        if ($startDate && $endDate) {
            $startDate = Carbon::createFromFormat('Y-m-d', trim($startDate))->startOfDay();
            $endDate = Carbon::createFromFormat('Y-m-d', trim($endDate))->endOfDay();
        } else {
            $startDate = null;
            $endDate = null;
        }

        $learner_type = $request->input('filter_learner_type') == 0 || $request->input('filter_learner_type') == 1 ? $request->input('filter_learner_type') : null;
        $company_id = $request->input('filter_company') && $request->input('filter_company') != 'all' ? $request->input('filter_company') : null;


        $userFilter = function ($query, $prefix) use ($learner_type, $company_id) {
            if ($learner_type !== null) {
                $query->where("$prefix.learner_type", $learner_type);
            }
            if ($company_id && $company_id !== 'all') {
                $query->where("$prefix.company_id", $company_id);
            }
        };

        $createdAtFilter = function ($query, $prefix) use ($startDate, $endDate) {
            if ($startDate && $endDate) {
                $query->whereBetween("$prefix.created_at", [$startDate, $endDate]);
            }
        };

        return [$userFilter, $createdAtFilter];
    }

    public function exportPdf(Request $request)
    {
        // Same query and filters you already use
        $data = $request->all();

        list($userFilter, $createdAtFilter) = $this->prepareFilters($request);

        $data['company_wise_learners'] = $this->getCompanyWiseLearners($userFilter, $createdAtFilter, false);

        $data['active_learners_count'] = User::where(function ($q) use ($userFilter, $createdAtFilter) {
            $userFilter($q, 'users');
            $createdAtFilter($q, 'users');
        })->where('status', 1)->count();

        $data['inactive_learners_count'] = User::where(function ($q) use ($userFilter, $createdAtFilter) {
            $userFilter($q, 'users');
            $createdAtFilter($q, 'users');
        })->where('status', 0)->count();
        $data['average_learning_time'] = round(ScormSession::whereHas('user', function ($q) use ($userFilter, $createdAtFilter) {
            $userFilter($q, 'users');
            $createdAtFilter($q, 'scorm_sessions');
        })
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->avg('session_time') / 3600, 2); //avg learning time of last 6 months in hours 


        // // Generate PDF
        // $pdf = Pdf::loadView('graphs.learner_progress_pdf', $data)->setPaper('A4', 'landscape');

        // return $pdf->download('Learner-Progress.pdf');


        return view('graphs.learner_progress_pdf', $data);
    }

    public function getCompanyWiseLearners($userFilter, $createdAtFilter, $paginate = true)
    {


        $query = Company::from('companies as c')
            ->leftJoin('users as u', 'u.company_id', '=', 'c.id')
            ->leftJoin('course_enrollments as ce', 'ce.user_id', '=', 'u.id')
            ->leftJoin('scorm_sessions as ss', 'ss.course_enrollment_id', '=', 'ce.id')
            ->where(function ($q) use ($userFilter, $createdAtFilter) {
                $userFilter($q, 'u');
                $createdAtFilter($q, 'u');
            })
            ->select(
                'c.name as company_name',

                // total unique learners
                DB::raw('COUNT(DISTINCT u.id) as total_learners'),

                // course completion % (status = 3)
                DB::raw('ROUND(SUM(CASE WHEN ce.status = 3 THEN 1 ELSE 0 END) / COUNT(ce.id) * 100, 2) as completion_percentage'),

                // Avg time = total scorm session time / number of enrollments
                DB::raw('ROUND(AVG(ss.session_time) / 3600, 2) as avg_time_hours'),

                //  DB::raw('ROUND(SUM(ss.session_time), 2) as total_time'),

                // Avg quiz score from course_enrollments
                DB::raw('ROUND(AVG(ce.quiz_score), 2) as avg_quiz_score')
            )
            ->groupBy('c.id', 'c.name');

        return $paginate
            ? $query->paginate(Config('custom.pagination_limit'))
            : $query->get(); // For PDF, fetch ALL companies


    }
}
