<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        abort_unless(Auth::user()->hasRole('super_admin'), 403);

        $data['page_title'] = 'Roles Management';

        if ($request->ajax()) {
            $query = Role::query()
                ->withCount('permissions')
                ->orderBy('id');

            $filteredCount = Role::query()->count();

            $userCounts = DB::table('model_has_roles')
                ->select('role_id', DB::raw('COUNT(*) as total'))
                ->groupBy('role_id')
                ->pluck('total', 'role_id');

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('title', function ($row) {
                    return $row->title ?: '-';
                })
                ->editColumn('permissions_count', function ($row) {
                    return (int) $row->permissions_count;
                })
                ->addColumn('users_count', function ($row) use ($userCounts) {
                    return (int) ($userCounts[$row->id] ?? 0);
                })
                ->addColumn('action', function ($row) {
                    $editBtn = '&nbsp;<a href="' . route('roles.edit', $row->id) . '"
                        class="btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg">' . __('Edit') . '</a>';

                    return '<div class="action_btn">' . $editBtn . '</div>';
                })
                ->with('filteredCount', $filteredCount)
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('roles.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        abort(404);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        abort_unless(Auth::user()->hasRole('super_admin'), 403);

        $role = Role::findOrFail($id);
        $permissions = Permission::orderBy('name')->get();
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        $page_title = 'Edit Role';

        return view('roles.edit', compact('role', 'permissions', 'rolePermissions', 'page_title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        abort_unless(Auth::user()->hasRole('super_admin'), 403);

        $request->validate([
            'title' => 'required|string|max:255',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|exists:permissions,name',
        ]);

        $role = Role::findOrFail($id);

        $role->update([
            'title' => $request->title,
        ]);

        $role->syncPermissions($request->permissions ?? []);

        return redirect()->route('roles.index')->with('success', 'Role updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        abort(404);
    }
}
