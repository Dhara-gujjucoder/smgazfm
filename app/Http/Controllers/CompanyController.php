<?php

namespace App\Http\Controllers;

use App\Imports\CompaniesImport;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class CompanyController extends Controller
{
    public function index(Request $request)
    { 
        $data['page_title'] = 'Companies';
        $data['verified_companies'] = Company::where('verify', 1)->orderBy('name')->get(['id', 'name']);

        if ($request->ajax()) {
            $query = Company::query()
                ->latest()
                ->when($request->filled('verify_status') && $request->verify_status !== 'all', function ($q) use ($request) {
                    $q->where('verify', $request->verify_status);
                })
                ->when($request->filled('imported') && $request->imported !== 'all', function ($q) use ($request) {
                    $q->where('imported', $request->imported);
                });
            $filteredCount = $query->count();

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('connected_users', function ($row) {
                    return $row->users()->count();
                })
                ->addColumn('verify', function ($row) {
                    if ($row->verify == 1) {
                        return '<div class="table-sm-btn round-border-btn greenbg">Verified</div>';
                    }
                    return '<div class="table-sm-btn round-border-btn redbg">Unverified</div>';
                })
                ->addColumn('verify_label', function ($row) {
                    return $row->verify == 1 ? 'Verified' : 'Unverified';
                })
                ->addColumn('action', function ($row) {
                    $edit_btn = '&nbsp;<a href="javascript:void(0)" data-id="' . $row->id . '"
                        class="btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg">' . __('Edit') . '</a>';

                    if ($row->verify == 1) {
                        // $verify_btn = '&nbsp;<button type="button" class="table-sm-btn redbg unverify-btn" data-id="' . $row->id . '">Unverify</button>';
                        $verify_btn = '';
                    } else {
                        $verify_btn = '&nbsp;<button type="button" class="table-sm-btn greenbg verify-btn" data-id="' . $row->id . '">Verify</button>';
                    }

                    $view_btn   = '&nbsp;<button type="button" class="table-sm-btn blackbg view-btn" data-id="' . $row->id . '" data-name="' . e($row->name) . '">View</button>';
                    $delete_btn = '&nbsp;<button type="button" class="table-sm-btn redbg delete-btn" data-id="' . $row->id . '">Delete</button>';

                    return '<div class="action_btn">' . $verify_btn . $view_btn . $edit_btn . $delete_btn . '</div>';
                })
                ->editColumn('status', function ($row) {
                    return $row->status
                        ? '<div class="table-sm-btn round-border-btn greenbg"> Active </div>'
                        : '<div class="table-sm-btn round-border-btn redbg"> Inactive </div>';
                })
                ->with('filteredCount', $filteredCount)
                ->rawColumns(['action', 'status', 'verify'])


                ->make(true);
        }

        return view('company.index', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'max:255', Rule::unique('companies', 'name')],
        ], [
            'name.unique' => 'This company name already exists.',
        ]);

        Company::create([
            'name'       => $request->name,
            'status'     => $request->status,
        ]);

        return response()->json(['success' => true, 'message' => 'Company added successfully']);
    }

    public function edit($id)
    {
        $company = Company::findOrFail($id);
        return response()->json($company);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => ['required', 'max:255', Rule::unique('companies', 'name')->ignore($id)],
        ], [
            'name.unique' => 'This company name already exists.',
        ]);

        $company = Company::findOrFail($id);
        $company->update([
            'name'   => $request->name,
            'status' => $request->status,
        ]);

        return response()->json(['success' => true, 'message' => 'Company updated successfully']);
    }

    public function isDeletable($id)
    {
        return response()->json([
            'is_deletable' => true,
            'message'      => 'You want to remove this Company? Once removed, it cannot be recovered.'
        ]);
    }

    public function deactive($id)
    {
        $company = Company::findOrFail($id);
        $company->update(['status' => 0]);

        return response()->json(['success' => true, 'message' => 'Company Status Deactivated']);
    }

    public function deleteInfo($id)
    {
        $linkedUsers = User::with('department:id,title')
            ->where('company_id', $id)
            ->get(['id', 'payroll_id', 'name', 'email', 'dept_id'])
            ->map(fn($u) => [
                'id'         => $u->id,
                'payroll_id' => $u->payroll_id,
                'name'       => $u->name,
                'email'      => $u->email,
                'department' => $u->departmentTitles() ?: null,
            ]);

        $verifiedCompanies = Company::where('verify', 1)
            ->where('id', '!=', $id)
            ->orderBy('name')
            ->get(['id', 'name']);


        return response()->json([
            'linked_users'       => $linkedUsers,
            'verified_companies' => $verifiedCompanies,
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $company = Company::findOrFail($id);

        if ($request->filled('transfer_company_id')) {
            $targetCompany = Company::findOrFail($request->transfer_company_id);
            User::where('company_id', $id)
                ->update([
                    'company_id' => $targetCompany->id,
                    'company'    => $targetCompany->name,
                ]);
        }

        $company->delete();

        return response()->json(['success' => true, 'message' => 'Company deleted successfully']);
    }

    public function verify($id)
    {
        $company = Company::findOrFail($id);
        $company->update(['verify' => 1]);

        return response()->json(['success' => true, 'message' => 'Company verified successfully']);
    }

    public function unverify($id)
    {
        $company = Company::findOrFail($id);
        $company->update(['verify' => 0]);

        return response()->json(['success' => true, 'message' => 'Company unverified successfully']);
    }

    public function linkedUsersCount($id)
    {
        $count = \App\Models\User::where('company_id', $id)->count();
        return response()->json(['count' => $count]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'import_file' => ['required', 'file', 'mimes:xlsx,xls'],
        ], [
            'import_file.required' => 'Please choose an Excel file to import.',
            'import_file.mimes'    => 'Only .xlsx and .xls files are allowed.',
        ]);

        try {
            $import = new CompaniesImport();
            Excel::import($import, $request->file('import_file'));
            $summary = $import->getSummary();

            $duplicateCount = count($summary['duplicates']);

            if ($summary['totalCount'] === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid records found in the file. Please check that the "Supplier Name" column exists and has data.',
                ]);
            }

            if ($duplicateCount === 0) {
                return response()->json([
                    'success' => true,
                    'message' => $summary['successCount'] . ' ' . Str::plural('company', $summary['successCount']) . ' imported successfully.',
                    'summary' => $summary,
                ]);
            }

            return response()->json([
                'success'  => true,
                'message'  => 'Import completed.',
                'summary'  => $summary,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing the file.',
                'error'   => $e->getMessage(),
            ]);
        }
    }
}
