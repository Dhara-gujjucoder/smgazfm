<?php

namespace App\Http\Controllers;

use App\Models\EmailLog;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class EmailLogController extends Controller
{
    public function index(Request $request)
    {
        $data['page_title'] = 'Email Logs';

        if ($request->ajax()) {
            $logs = EmailLog::query()->orderBy('id', 'desc');

            return DataTables::of($logs)
                ->editColumn('from', fn($log) => $log->from ?: '-')
                ->editColumn('created_at', fn($log) => $log->created_at?->format('d-m-Y H:i:s') ?? '-')
                ->addColumn('action', function ($log) {
                    return '<form action="' . route('admin.email-logs.destroy', $log->id) . '" method="POST" style="display:inline;" class="delete-form">
                                ' . csrf_field() . '
                                <button type="submit" class="deleteemaillog btn btn-outline-danger btn-sm table-sm-btn redbg">
                                    Delete
                                </button>
                            </form>';
                })
                ->filter(function ($query) use ($request) {
                    $keyword = $request->input('search.value');
                    if ($keyword === null || $keyword === '') {
                        return;
                    }

                    $query->where(function ($q) use ($keyword) {
                        $like = '%' . $keyword . '%';
                        $q->where('to', 'like', $like)
                            ->orWhere('from', 'like', $like)
                            ->orWhere('subject', 'like', $like)
                            ->orWhereRaw("DATE_FORMAT(created_at, '%d-%m-%Y %H:%i:%s') like ?", [$like])
                            ->orWhereRaw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:%s') like ?", [$like]);
                    });
                }, true)
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.email_logs', $data);
    }

    public function destroy($id)
    {
        $log = EmailLog::find($id);
        if ($log) {
            $log->delete();
        }

        return redirect()->back()->with('success', 'Email log deleted successfully');
    }

    public function destroyAll()
    {
        EmailLog::query()->delete();

        return redirect()->back()->with('success', 'All email logs deleted successfully');
    }
}
