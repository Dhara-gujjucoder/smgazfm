<?php

namespace App\Http\Controllers;

use App\Models\Pages;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class PagesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data['page_title'] = 'Pages';
        $data['pages'] = Pages::query();
        $data['page_count'] =  $data['pages']->count();

        if ($request->ajax()) {
            return DataTables::of($data['pages'])
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $show_btn = '<a href="' . route('pages.show', $row->id) . '"
                    class="btn btn-outline-info btn-sm"><i class="bi bi-eye-fill"></i> ' . __('Show') . '</a>';
                    if (Auth::user()->hasRole('admin')) {

                        $edit_btn = '&nbsp;<a href="' . route('pages.edit', $row->id) . '"  data-id="' . $row->id . '"
                        class="btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg">' . __('Edit') . '</a>';

                        $show_btn = '&nbsp;<a href="' . url('/pages/' . $row->slug) . '" target="_blank" data-id="' . $row->id . '"
                            class="btn btn-outline-warning btn-sm edit-btn table-sm-btn bg-info">View</a>';

                        $delete_btn = '<form action="' . route('pages.destroy', $row->id) . '" method="POST" class="delete-form" style="display:inline-block;">'
                            . csrf_field()
                            . method_field('DELETE') . '
                            <button type="submit" class="btn btn-outline-danger btn-sm table-sm-btn redbg deletePage" data-id="' . $row->id . '" >
                            <i class="bi bi-trash-fill"></i> Delete
                            </button>
                            </form>';

                        $action_btn = '<div class="action_btn">';
                        (Auth::user()->hasRole('admin')) ? $action_btn .= $edit_btn : '';
                        (Auth::user()->hasRole('admin')) ? $action_btn .= $delete_btn : '';
                        (Auth::user()->hasRole('admin')) ? $action_btn .= $show_btn : '';

                        return $action_btn . '</div>';
                    }
                })
                ->editColumn('status', function ($row) {
                    return $row->status ? '<div class="table-sm-btn round-border-btn greenbg"> Active </div>' :  '<div class="table-sm-btn round-border-btn redbg"> Inactive </div>';
                })
                // ->with('filteredCount', $filteredCount)
                ->rawColumns(['action', 'status'])
                ->make(true);
        }

        return view('pages.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['page_title'] = 'Pages';
        return view('pages.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $request->validate([
        //     'title' => 'required|string|max:255',
        //     'content' => 'required',
        //     'status' => 'required|in:1,0',
        // ]);
        $slug = $request->slug;
        if (!$slug) {

            $slug = Str::slug($request->title);
            $originalSlug = $slug;
            $i = 1;

            while (Pages::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $i++;
            }
        }



        $page = Pages::create([
            'title' => $request->title,
            'slug' => $slug,
            'content' => $request->content,
            'status' => $request->status,
            'page_url' => url('/pages/' . $slug),
        ]);

        return redirect()->route('pages.index')->with('success', 'Page added successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $page = Pages::where('slug', $slug)->firstOrFail();
        return view('pages.show', compact('page'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pages $page)
    {
        $data['page_title'] = 'Edit Page';
        return view('pages.edit', compact('page'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pages $page)
    {
        // $request->validate([
        //     'title' => 'required|string|max:255',
        //     'content' => 'required',
        //     'status' => 'required|in:Active,Deactive',
        // ]);

        $slug = $request->slug;
        if (!$slug) {

            $slug = Str::slug($request->title);
            $originalSlug = $slug;
            $i = 1;

            while (Pages::where('slug', $slug)->where('id', '!=', $page->id)->exists()) {
                $slug = $originalSlug . '-' . $i++;
            }
        }


        $page->update([
            'title' => $request->title,
            'slug' => $slug,
            'content' => $request->content,
            'status' => $request->status,
            'page_url' => url('/pages/' . $slug),
        ]);

        return redirect()->route('pages.index')->with('success', 'Page updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pages $page)
    {
        $page->delete();
        return redirect()->route('pages.index')->with('success', 'Page deleted successfully.');
    }


    public function checkSlug(Request $request)
    {
        $query = Pages::where('slug', $request->slug);
        if ($request->filled('page_id')) {
            $query->where('id', '!=', $request->page_id);
        }
        $slugExists = $query->exists();
        return response()->json(!$slugExists); // `true` if available, `false` if taken
    }
}
