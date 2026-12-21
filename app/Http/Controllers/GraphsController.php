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

        [
            'userFilter'       => $userFilter,
            'createdAtFilter'  => $createdAtFilter,
            'startDate'        => $startDate,
            'endDate'          => $endDate,
            'filter_date_range'     => $data['filter_date_range'],
            'filter_learner_type'     => $data['filter_learner_type'],
            'filter_company_name'     => $data['filter_company_name']

        ] = $this->prepareFilters($request);

        /* Include converted admins with learning history; exclude pure admins with none */
        $learnersStats = User::withLearnerRoleOrHistory()->whereNotNull('email_verified_at')
            ->where(function ($q) use ($userFilter) {
                $userFilter($q, 'users');
            })
            ->leftJoin('scorm_sessions', function ($join) use ($createdAtFilter) {
                $join->on('scorm_sessions.user_id', '=', 'users.id');
                $createdAtFilter($join, 'scorm_sessions');
            })
            ->selectRaw("
                COUNT(DISTINCT users.id) AS total_count,
                COUNT(DISTINCT CASE WHEN scorm_sessions.user_id IS NOT NULL THEN users.id END) AS active_count
            ")
            ->first();

        $data['active_learners_count']   = $learnersStats->active_count;
        $data['total_learners_count']   = $learnersStats->total_count;
        $data['inactive_learners_count'] = $data['total_learners_count'] - $data['active_learners_count'];


        $data['average_learning_time'] = round(ScormSession::whereHas('user', function ($q) use ($userFilter, $createdAtFilter) {
            $userFilter($q, 'users');
        })
            ->where(function ($q) use ($createdAtFilter) {
                $createdAtFilter($q, 'scorm_sessions');
            })
            ->avg('session_time') / 3600, 2); //avg learning time of last 6 months in hours 


        //-------------------------------------------------------------------------------------------------------
        //-----------------------------  Average Spent Time by Learner Type graph data  -------------------------
        //-------------------------------------------------------------------------------------------------------

        $data['contractor_avg_learning_time'] = round(
            ScormSession::query()
                // where('created_at', '>=', Carbon::now()->subMonths(6))
                ->whereHas('user', function ($q) use ($userFilter, $createdAtFilter) {
                    $userFilter($q, 'users');
                    $q->where('learner_type', 0);   // filter user type = 0
                })
                ->where(function ($q) use ($createdAtFilter) {
                    $createdAtFilter($q, 'scorm_sessions');
                })
                ->avg('session_time') / 3600,
            2
        ); //avg learning time of last 6 months in hours 
        $data['employee_avg_learning_time'] = round(
            ScormSession::query()
                // where('created_at', '>=', Carbon::now()->subMonths(6))
                ->whereHas('user', function ($q) use ($userFilter, $createdAtFilter) {
                    $userFilter($q, 'users');
                    $q->where('learner_type', 1);   // filter user type = 1
                })
                ->where(function ($q) use ($createdAtFilter) {
                    $createdAtFilter($q, 'scorm_sessions');
                })
                ->avg('session_time') / 3600,
            2
        ); //avg learning time of last 6 months in hours 

        // dd($data['contractor_avg_learning_time'], $data['employee_avg_learning_time']);
        //------------------------------------------------------------------------------------------------------
        //-----------------------------  learner activity trend over last 30 days graph data  ------------------
        //------------------------------------------------------------------------------------------------------

        $dailyActive =  ScormSession::query()

            ->where(function ($q) use ($createdAtFilter) {
                $createdAtFilter($q, 'scorm_sessions');
            })
            ->whereHas('user', function ($q) use ($userFilter) {
                $userFilter($q, 'users');
            })
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(DISTINCT user_id) as active_users')
            )
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'ASC')
            ->get()->keyBy('date');
        $dates = [];
        $activeCounts = [];

        $period = new DatePeriod($startDate, new DateInterval('P1D'), $endDate->copy());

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

        /* Join requires enrollments, so converted admins with history remain; pure admins without do not */
        $companies = User::whereNotNull('email_verified_at')
            ->join('course_enrollments', 'course_enrollments.user_id', '=', 'users.id')
            ->join('companies', 'users.company_id', '=', 'companies.id')
            ->where(function ($q) use ($userFilter) {
                $userFilter($q, 'users'); // your user filters
            })
            ->where(function ($q) use ($createdAtFilter) {
                $createdAtFilter($q, 'course_enrollments'); // apply date filter on enrollment date
            })
            ->select(
                'companies.name as company_name',
                DB::raw('COUNT(DISTINCT users.id) as total_learners')
            )
            ->groupBy('users.company_id', 'companies.name')
            ->get();

        $data['company_names']  = $companies->pluck('company_name');
        $data['company_counts'] = $companies->pluck('total_learners');

        //------------------------------------------------------------------------------------------------------
        //-----------------------------  Top Performers Leaderboard  graph data  -------------------------------
        //------------------------------------------------------------------------------------------------------
        $data['top_learners'] = CourseEnrollment::query()
            ->leftJoinSub(
                DB::table('scorm_sessions')
                    ->selectRaw('course_enrollment_id, SUM(session_time) as total_seconds')
                    ->groupBy('course_enrollment_id'),
                'scorm_totals',
                'course_enrollments.id',
                '=',
                'scorm_totals.course_enrollment_id'
            )
            ->selectRaw('
                course_enrollments.user_id,
                COUNT(course_enrollments.id) as total_courses,
                SUM(CASE WHEN course_enrollments.status = 3 THEN 1 ELSE 0 END) as completed_courses,
                AVG(course_enrollments.quiz_score) as average_score,
                SUM(scorm_totals.total_seconds) as total_seconds
            ')
            ->whereNotNull('scorm_totals.total_seconds')
            ->where(function ($q) use ($createdAtFilter) {
                $createdAtFilter($q, 'course_enrollments');
            })
            ->whereHas('user', function ($q) use ($userFilter) {
                $userFilter($q, 'users');
            })
            ->whereNull('course_enrollments.deleted_at')
            ->groupBy('course_enrollments.user_id')
            ->with([
                'user:id,name,company_id,profile_path,deleted_at',
                'user.company:id,name',
            ])
            ->get()
            ->map(function ($row) {

                $user = $row->user;

                if (!$user || $user->deleted_at !== null) {
                    return null;
                }

                $completionRate = $row->total_courses > 0
                    ? ($row->completed_courses / $row->total_courses)
                    : 0;

                if ($row->total_seconds <= 0) {
                    return null;
                }

                return (object)[
                    'name' => $user->name,
                    'profile_path' => $user->profile_path,
                    'company_name' => $user->company?->name ?? null,
                    'total_courses' => $row->total_courses,
                    'completed_courses' => $row->completed_courses,
                    'completion_rate' => $completionRate,
                    'total_seconds' => $row->total_seconds,
                    'spend_time' => convertSecondsToHour($row->total_seconds),
                    'average_score' => round($row->average_score ?? 0, 2),
                ];
            })
            ->filter()
            ->sortBy(fn($item) => [
                -$item->completion_rate,
                -$item->average_score,
                $item->total_seconds
            ])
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

        $filterValue = $request->input('filter_learner_type');
        $learner_type = in_array((int) $filterValue, [0, 1, 2, 3], true) ? (int) $filterValue : null;
        $company_id = $request->input('filter_company') && $request->input('filter_company') != 'all' ? $request->input('filter_company') : null;


        $filter_company_name = $company_id ? Company::find($company_id)->name : 'All Companies';
        $filter_learner_type = $learner_type !== null ? learnerTypeGet($learner_type) : 'All';
        $filter_date_range =  $request->input('filter_date') ?? 'Last 30 days';

        $startDate = explode(' to ', $request->input('filter_date'))[0] ?? null;
        $endDate = explode(' to ', $request->input('filter_date'))[1] ?? null;

        if ($startDate && $endDate) {
            $startDate = Carbon::createFromFormat('Y-m-d', trim($startDate))->startOfDay();
            $endDate = Carbon::createFromFormat('Y-m-d', trim($endDate))->endOfDay();
        } else {
            //if not than take last 30 days data
            $startDate = Carbon::now()->subDays(30)->startOfDay();
            $endDate = Carbon::yesterday()->endOfDay(); // if not pass yesterday
        }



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

        return [
            'userFilter'      => $userFilter,
            'createdAtFilter' => $createdAtFilter,
            'startDate'       => $startDate,
            'endDate'         => $endDate,
            'filter_date_range' => $filter_date_range,
            'filter_learner_type' => $filter_learner_type,
            'filter_company_name' => $filter_company_name
        ];
    }

    public function exportPdf(Request $request)
    {
        // Same query and filters you already use
        $data = $request->all();

        [
            'userFilter' => $userFilter,
            'createdAtFilter' => $createdAtFilter,
            'filter_date_range'     => $data['filter_date_range'],
            'filter_learner_type'     => $data['filter_learner_type'],
            'filter_company_name'     => $data['filter_company_name']
        ] = $this->prepareFilters($request);

        $data['company_wise_learners'] = $this->getCompanyWiseLearners($userFilter, $createdAtFilter, false);

        $learnersStats = User::withLearnerRoleOrHistory()->whereNotNull('email_verified_at')
            ->where(function ($q) use ($userFilter) {
                $userFilter($q, 'users');
            })
            ->leftJoin('scorm_sessions', function ($join) use ($createdAtFilter) {
                $join->on('scorm_sessions.user_id', '=', 'users.id');
                $createdAtFilter($join, 'scorm_sessions');
            })
            ->selectRaw("
                COUNT(DISTINCT users.id) AS total_count,
                COUNT(DISTINCT CASE WHEN scorm_sessions.user_id IS NOT NULL THEN users.id END) AS active_count
            ")
            ->first();

        $data['active_learners_count']   = $learnersStats->active_count;
        $data['total_learners_count']   = $learnersStats->total_count;
        $data['inactive_learners_count'] = $data['total_learners_count'] - $data['active_learners_count'];

        $data['average_learning_time'] = round(ScormSession::whereHas('user', function ($q) use ($userFilter, $createdAtFilter) {
            $userFilter($q, 'users');
        })
            ->where(function ($q) use ($createdAtFilter) {
                $createdAtFilter($q, 'scorm_sessions');
            })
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
                $createdAtFilter($q, 'ss');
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
