<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Course;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Models\CourseEnrollment;
use App\Models\TaskManagement;
use Illuminate\Support\Facades\Auth;
use App\Models\TaskTrainingCertificate;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class AllCertificateController extends Controller
{
    public function index(Request $request)
    {
        $data['page_title'] = 'All Certificates';
        $data['companies'] = Company::where('status', 1)->orderBy('name')->get();
        $data['learner'] = Auth::user();


        if ($request->ajax()) {
            $query = TaskTrainingCertificate::when($request->from_filter_expire || $request->to_filter_expire, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    if ($request->from_filter_expire) {
                        $q->where('expiry_date', '>=', $request->from_filter_expire);
                    }

                    if ($request->to_filter_expire) {
                        $q->where('expiry_date', '<=', $request->to_filter_expire);
                    }
                });
            })
                ->when($request->filter_expire_type && $request->filter_expire_type !== 'all', function ($query) use ($request) {
                    $query->where('status', (int) $request->filter_expire_type);
                })
                ->when($request->filter_training_type && $request->filter_training_type !== 'all', function ($query) use ($request) {
                    $query->where('type', (int) $request->filter_training_type);
                })
                ->when($request->filter_task_type && $request->filter_task_type !== 'all', function ($query) use ($request) {
                    $query->where('type_id', (int) $request->filter_task_type);
                })
                ->when($request->filter_company && $request->filter_company !== 'all', function ($query) use ($request) {
                    $query->whereHas('user', function ($q) use ($request) {
                        $q->where('company_id', (int) $request->filter_company);
                    });
                })
                ->get();


            return DataTables::of($query)
                ->addIndexColumn()
                // ->setRowClass(function ($row) {
                //     return match ((int) $row->status) {
                //         1 => 'table-greenbg',   /* valid(1) */
                //         2 => 'table-orangebg',  /* Expire in this month(2) */
                //         3 => 'table-yellowbg',  /* Expire in next month(3) */
                //         4 => 'table-redbg',     /* expired(4) */
                //         5 => 'table-greenbg',   /* Never Expire(5) */
                //         6 => 'table-graybg',    /* Archived(6) */
                //         default => 'profile-default-box',
                //     };
                // })
                ->addColumn('file_path', function ($row) {
                    $encryptedId = encrypt($row->id);
                    $url = route('specific-certificate.download', $encryptedId);
                    return '<a class="btn btn-success table-sm-btn greenbg" href="' . $url . '">
                                Download <i class="ti ti-download"></i>
                            </a>';
                })
                ->editColumn('status', function ($row) {
                    return $row->status_text;
                })
                ->editColumn('type', function ($row) {
                    return $row->typeBadge();
                })
                ->editColumn('issue_date', function ($row) {
                    return Carbon::parse($row->issue_date)->format('d M Y');
                })
                ->editColumn('expiry_date', function ($row) {
                    return $row->expiry_date ? Carbon::parse($row->expiry_date)->format('d M Y') : '-';
                })
                ->editColumn('learner_name', function ($row) {
                    return $row->user->name;
                })
                ->editColumn('email', function ($row) {
                    // return $row->user->email;
                    if ($row->user->learner_type == 2) {
                        return $row->user->payroll_id;
                    } else {
                        return $row->user->email;
                    }
                })
                ->editColumn('learner_type', function ($row) {
                    return $row->user->learner_type_text;
                })
                ->rawColumns(['file_path', 'DT_RowClass', 'status', 'type'])
                ->make(true);
        }

        return view('allcertificates.index', $data);
    }

    public function store_certificate(Request $request)
    {

        // dd($task = TaskTrainingCertificate::latest()->value('msha_form_id'));
        $learner = User::where('id', $request->learner_id)->first();

        if(!$learner) {
            return response()->json(['success' => false, 'message' => 'Learner not found']);
        }
        // Save Certificate
        if ($request->hasFile('certificate') && $request->type != 2) {
            // dd($request->all());
            // File name
            $file = $request->file('certificate');
            $fileName = 'CERT' . rand() . ($request->expiry_date ? '-exp' . $request->expiry_date : '-expnever') . '.' . $file->getClientOriginalExtension();
            // Storage path
            $path = 'learner/certificate/' . $fileName;
            $path = $file->storeAs('learner/certificate', $fileName, 'public');

            // store in task training ertificates
            $task_certitifcate = TaskTrainingCertificate::Create([
                'user_id' => $learner->id,
                'training_id' => $request->training_id ?? null,
                'template_id' => $request->template_id ?? null,
                'title' =>  $request->title ?? null,
                'task_id' => $request->task_id ?? null,
                'type_id' => $request->type_id ?? null,
                'type' => $request->type,
                'status' => '1',
                'issue_date' => $request->issue_date ?? date('Y-m-d'),
                'expiry_date' => $request->expiry_date ?? null,
                'created_by' => auth()->user()->id,
                'msha_form_id' => $request->msha_form_id ?? null,
                'file_path' => $path,
            ]);
        } else if ($request->msha_form_id) {
            $mshaFormId = $request->msha_form_id;

            $task_certificate = TaskTrainingCertificate::where('msha_form_id', $mshaFormId)->first();
            if ($task_certificate) {
                $updateData = [
                    'title' => $request->title,
                    'issue_date' => $request->issue_date ?? date('Y-m-d'),
                    'expiry_date' => $request->expiry_date ?? null,
                ];
                if ($request->filled('training_id')) {
                    $updateData['training_id'] = $request->training_id;
                }
                $task_certificate->update($updateData);
            }
        }
        return response()->json(['success' => true, 'message' => 'Certificate uploaded successfully']);
    }

    public function download_certificate($id)
    {
        $id = decrypt($id);
        // dd($id);
        $certificate = TaskTrainingCertificate::findOrFail($id);
        // $fullPath = storage_path('app/public/' . $relativePath);

        $fullPath = storage_path('app/public/' . urldecode($certificate->file_path));

        if (!file_exists($fullPath)) {
            abort(404, 'File not found on server.');
        }

        return response()->download($fullPath);
    }
}
