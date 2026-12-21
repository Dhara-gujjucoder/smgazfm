<?php

namespace App\Http\Controllers;

use App\Models\CoworkerNomination;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class CoworkerNominationController extends Controller
{
    public function index(Request $request)
    {
        $data['page_title'] = 'Coworker Nominations';

        if ($request->ajax()) {
            $query = CoworkerNomination::query()->latest();

            $filteredCount = (clone $query)->count();

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('nomination_date', function ($row) {
                    return $row->nomination_date ? $row->nomination_date->format('Y-m-d') : '-';
                })
                ->addColumn('nomination_types', function ($row) {
                    $types = [];
                    if ($row->is_employee_of_the_month) {
                        $types[] = '<span class="table-sm-btn round-border-btn greenbg">Employee</span>';
                    }
                    if ($row->is_leader_of_the_month) {
                        $types[] = '<span class="table-sm-btn round-border-btn bluebg">Leader</span>';
                    }

                    return $types ? implode(' ', $types) : '-';
                })
                ->addColumn('status', function ($row) {
                    if ((int) $row->status === 1) {
                        return '<div class="table-sm-btn round-border-btn greenbg">Accepted</div>';
                    }

                    return '<div class="table-sm-btn round-border-btn redbg">Pending</div>';
                })
                ->addColumn('action', function ($row) {
                    return '<div class="action_btn">'
                        . '<a href="javascript:void(0)" data-id="' . $row->id . '" '
                        . 'class="btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg">'
                        . __('Edit') . '</a>'
                        . '<a href="javascript:void(0)" data-id="' . $row->id . '" '
                        . 'class="btn btn-outline-warning btn-sm generate-pdf-btn table-sm-btn orangebg">'
                        . 'Generate PDF</a>'
                        . '</div>';
                })
                ->with('filteredCount', $filteredCount)
                ->rawColumns(['nomination_types', 'status', 'action'])
                ->make(true);
        }

        return view('coworker_nominations.index', $data);
    }

    public function store(Request $request)
    {
        $key = 'coworker-nominations:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return response()->json([
                'success' => false,
                'message' => "Too many attempts. Please try again in {$seconds} seconds.",
            ], 429);
        }
        RateLimiter::hit($key, 600);

        $validated = $this->validateNomination($request);
        CoworkerNomination::create(array_merge($validated, [
            'status' => 0,
            'hr_received_date' => now()->toDateString(),
        ]));

        RateLimiter::clear($key);

        return response()->json([
            'success' => true,
            'message' => 'Your nomination has been submitted.',
        ], 200);
    }

    public function edit($id)
    {
        $nomination = CoworkerNomination::findOrFail($id);

        return response()->json([
            'id' => $nomination->id,
            'nominee_name' => $nomination->nominee_name,
            'nomination_date' => $nomination->nomination_date?->format('Y-m-d'),
            'submission_month_year' => $nomination->submission_month_year,
            'examples' => $nomination->examples,
            'is_employee_of_the_month' => (int) $nomination->is_employee_of_the_month,
            'is_leader_of_the_month' => (int) $nomination->is_leader_of_the_month,
            'emp_value_safety' => (int) $nomination->emp_value_safety,
            'emp_value_teamwork' => (int) $nomination->emp_value_teamwork,
            'emp_value_work_ethic' => (int) $nomination->emp_value_work_ethic,
            'emp_value_initiative' => (int) $nomination->emp_value_initiative,
            'emp_value_leadership' => (int) $nomination->emp_value_leadership,
            'leader_goal_safety' => (int) $nomination->leader_goal_safety,
            'leader_goal_environmental' => (int) $nomination->leader_goal_environmental,
            'leader_goal_human_capital' => (int) $nomination->leader_goal_human_capital,
            'leader_goal_productivity' => (int) $nomination->leader_goal_productivity,
            'leader_goal_leadership' => (int) $nomination->leader_goal_leadership,
            'hr_received_date' => $nomination->hr_received_date?->format('Y-m-d'),
            'hr_reviewed_date' => $nomination->hr_reviewed_date?->format('Y-m-d'),
            'hr_selected' => $nomination->hr_selected,
            'status' => (int) $nomination->status,
            'is_confirmed' => (int) $nomination->is_confirmed,
        ]);
    }

    public function update(Request $request, $id)
    {
        $nomination = CoworkerNomination::findOrFail($id);
        $validated = $this->validateNomination($request);

        $request->validate([
            'hr_reviewed_date' => ['required', 'date'],
            'status' => ['required', 'in:0,1'],
        ], [
            'hr_reviewed_date.required' => 'Reviewed Date is required.',
            'hr_reviewed_date.date' => 'Please select a valid reviewed date.',
            'status.required' => 'Status is required.',
            'status.in' => 'Please select a valid status.',
        ]);

        $validated['hr_reviewed_date'] = $request->hr_reviewed_date;
        $validated['hr_selected'] = $validated['nominee_name'];
        $validated['status'] = (int) $request->status;
        // Keep existing hr_received_date; do not overwrite from request

        $nomination->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Nomination updated successfully.',
        ]);
    }

    public function generatePdf($id)
    {
        $nomination = CoworkerNomination::findOrFail($id);

        $html = view('coworker_nominations.pdf', compact('nomination'))->render();
        $pdf = Pdf::setOptions([
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'defaultFont' => 'DejaVu Sans',
                'dpi' => 96,
            ])
            ->loadHtml($html)
            ->setPaper('letter', 'portrait');

        $filename = 'nomination_' . $nomination->id . '_' . bin2hex(random_bytes(6)) . '.pdf';
        $relativePath = 'coworker_nominations/' . $filename;

        if ($nomination->pdf_path && Storage::disk('public')->exists($nomination->pdf_path)) {
            Storage::disk('public')->delete($nomination->pdf_path);
        }

        Storage::disk('public')->put($relativePath, $pdf->output());
        $nomination->update(['pdf_path' => $relativePath]);

        return Storage::disk('public')->download($relativePath, $filename);
    }

    private function validateNomination(Request $request): array
    {
        $type = $request->input('nomination_type');
        $types = is_array($type) ? $type : (array) $type;

        $request->validate([
            'nominee_name' => ['required', 'string', 'max:255'],
            'nomination_date' => ['required', 'date'],
            'submission_month_year' => ['required', 'string', 'max:255'],
            'examples' => ['required', 'string'],
            'nomination_type' => ['required', 'in:employee_of_the_month,leader_of_the_month'],
            'employee_values' => [
                Rule::requiredIf($type === 'employee_of_the_month' || in_array('employee_of_the_month', $types, true)),
                'array',
            ],
            'employee_values.*' => ['in:Safety,Teamwork,Work Ethic,Initiative,Leadership'],
            'leader_goals' => [
                Rule::requiredIf($type === 'leader_of_the_month' || in_array('leader_of_the_month', $types, true)),
                'array',
            ],
            'leader_goals.*' => ['in:Safety,Environmental,Human Capital,Productivity,Leadership'],
            'is_confirmed' => ['accepted'],
        ], [
            'nominee_name.required' => 'This field is required.',
            'nomination_date.required' => 'This field is required.',
            'nomination_date.date' => 'Please select a valid date.',
            'submission_month_year.required' => 'This field is required.',
            'examples.required' => 'This field is required.',
            'nomination_type.required' => 'Please select a nomination type.',
            'nomination_type.in' => 'Please select a nomination type.',
            'employee_values.required' => 'Please select at least one Employee of the Month value.',
            'leader_goals.required' => 'Please select at least one Leader of the Month goal.',
            'is_confirmed.accepted' => 'Please confirm this nomination is accurate.',
        ]);

        $employeeValues = (array) $request->input('employee_values', []);
        $leaderGoals = (array) $request->input('leader_goals', []);

        return [
            'nominee_name' => strip_tags(trim($request->nominee_name)),
            'nomination_date' => $request->nomination_date,
            'is_employee_of_the_month' => $this->ticked($types, 'employee_of_the_month'),
            'is_leader_of_the_month' => $this->ticked($types, 'leader_of_the_month'),
            'submission_month_year' => strip_tags(trim($request->submission_month_year)),
            'emp_value_safety' => $this->ticked($employeeValues, 'Safety'),
            'emp_value_teamwork' => $this->ticked($employeeValues, 'Teamwork'),
            'emp_value_work_ethic' => $this->ticked($employeeValues, 'Work Ethic'),
            'emp_value_initiative' => $this->ticked($employeeValues, 'Initiative'),
            'emp_value_leadership' => $this->ticked($employeeValues, 'Leadership'),
            'leader_goal_safety' => $this->ticked($leaderGoals, 'Safety'),
            'leader_goal_environmental' => $this->ticked($leaderGoals, 'Environmental'),
            'leader_goal_human_capital' => $this->ticked($leaderGoals, 'Human Capital'),
            'leader_goal_productivity' => $this->ticked($leaderGoals, 'Productivity'),
            'leader_goal_leadership' => $this->ticked($leaderGoals, 'Leadership'),
            'examples' => strip_tags(trim($request->examples)),
            'is_confirmed' => $request->boolean('is_confirmed') ? 1 : 0,
        ];
    }

    private function ticked(array $haystack, string $needle): int
    {
        return in_array($needle, $haystack, true) ? 1 : 0;
    }
}
