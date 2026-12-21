<?php

namespace App\Services\Resources;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

use App\Models\ResourceCategory;

class ResourceCategoryDataTableService
{
    public function get(Request $request)
    {
        $data = ResourceCategory::with('parent')
            ->withCount(['resourceDocumentsPublished'])
            ->orderBy('id', 'desc');

        $filteredCount = $data->count();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('category', function ($row) {
                return $row->category;
            })
            ->addColumn('parent', function ($row) {
                return $row->parent ? $row->parent->category : '—';
            })
            ->addColumn('description', function ($row) {
                $description = $row->description ?? '';
                return strlen($description) > 50 ? Str::limit($description, 50).'...' : $description;
            })
            ->addColumn('documents_count', function ($row) {
                return $row->resource_documents_published_count;
            })
            ->addColumn('status', function ($row) {
                return $row->status ? '<div class="table-sm-btn round-border-btn greenbg"> Active </div>' :  '<div class="table-sm-btn round-border-btn redbg"> Inactive </div>';
            })
            ->addColumn('action', function($row) {
                $parentCategoryId = $row->parent_category_id ?? '';
                $edit_btn = '<button
                                            class="editModal btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg "
                                            data-id="' . $row->id . '" data-category="' . e($row->category) . '" data-description="'. e($row->description) .'" data-status="'. $row->status .'" data-parent_category_id="'. $parentCategoryId .'">Edit</button>';

                $delete_btn  = '<button type="button" class=" btn btn-outline-danger btn-sm deleteUser table-sm-btn redbg deletecategory"
                                            data-id="' . $row->id . '">Delete</button>';

                $action_btn = '<div class="action_btn">';
                $action_btn .= $edit_btn;
                $action_btn .= $delete_btn;
                $action_btn .= '</div>';
                return $action_btn;
            })
            ->filterColumn('category', function ($query, $keyword) {
                $query->where('category', 'LIKE', "%$keyword%");
            })
            ->filterColumn('parent', function ($query, $keyword) {
                $query->whereHas('parent', function ($q) use ($keyword) {
                    $q->where('category', 'LIKE', "%$keyword%");
                });
            })
            ->filterColumn('description', function ($query, $keyword) {
                $query->where('description', 'LIKE', "%$keyword%");
            })
            ->with('filteredCount', $filteredCount)
            ->rawColumns(['action', 'status'])
            ->make(true);
    }
}
