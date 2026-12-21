<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Group;
use App\Models\Category;
use App\Models\GroupUser;
use App\Jobs\GeneralCronJob;
use App\Services\SendGridService;
use App\Models\CategoryConnection;
use Illuminate\Support\Facades\Auth;

class JanitorialCategoryController extends Controller
{
    public function index()
    {
        if (!learner_has_category_type(auth()->id(), 2)) {
            abort(403);
        }

        $learner = User::find(auth()->id());
        $learnerId = $learner->id;
        $data = [
            'learner' => $learner,
            'page_title' => category_type_name(2)
        ];

        $query = Category::from('categories_master as cm')
            ->join('category_connection as cc', 'cm.id', '=', 'cc.category_id')
            ->leftJoin('group_users as lgm', function ($join) {
                $join->on('cc.ref_id', '=', 'lgm.group_id')
                    ->where('cc.ref_type', '=', 2);
            })
            ->where(function ($query) use ($learnerId) {
                $query->where(function ($q) use ($learnerId) {
                    $q->where('cc.ref_type', 3)
                        ->where('cc.ref_id', $learnerId);
                })->orWhere('lgm.user_id', $learnerId);
            })
            ->when(request('search'), function ($query) {
                $query->where('cm.title', 'like', '%' . request('search') . '%');
            })
            ->select('cm.*')
            ->distinct();
        // Paginated result
        $data['total_category_count'] = (clone $query)->where('type', 2)->count();
        $data['categories'] = (clone $query)->where('type', 2)->orderBy('title', 'asc')->paginate(8);

        // Total count


        $data['categories'] = $data['categories']->appends(['search' => request('search')]);

        if (request()->ajax()) {
            $data['html'] = view('learner.janitorial_categories.category_list', $data)->render();
            return response()->json(['success' => true, 'count' => $data['categories']->total(), 'html' => $data['html'],  'nextPageUrl' => $data['categories']->nextPageUrl()]);
        }
        return view('learner.janitorial_categories.index', $data);
    }

    public function show($categoryId)
    {
        $category = Category::findOrFail($categoryId);
        if ((int) $category->type !== 2 || !learner_has_category_type(auth()->id(), 2)) {
            abort(403);
        }

        $learner = User::find(auth()->id());
        $learnerId = $learner->id;
        $query = $category->courses()->when(request('search'), function ($query) {
            $query->where('title', 'like', '%' . request('search') . '%');
        })->where('publish', 1); // based on publish status
        $data = [
            'page_title' => $category->title,
            'learner' => $learner,
            'category' => $category,
            // 'total_course_count' => (clone $query)->count(),
            'courses' => (clone $query)->orderBy('title', 'asc')->paginate(8),

            'categories' => Category::from('categories_master as cm')
                ->join('category_connection as cc', 'cm.id', '=', 'cc.category_id')
                ->leftJoin('group_users as lgm', function ($join) {
                    $join->on('cc.ref_id', '=', 'lgm.group_id')
                        ->where('cc.ref_type', '=', 2);
                })
                ->where(function ($query) use ($learnerId) {
                    $query->where(function ($q) use ($learnerId) {
                        $q->where('cc.ref_type', 3)
                            ->where('cc.ref_id', $learnerId);
                    })->orWhere('lgm.user_id', $learnerId);
                })
                ->when(request('search'), function ($query) {
                    $query->where('cm.title', 'like', '%' . request('search') . '%');
                })
                ->select('cm.title', 'cm.id', 'cm.description')
                ->distinct()
                ->where('type', 2)
                ->get()
        ];

        $data['courses'] = $data['courses']->appends(['search' => request('search')]);
        if (request()->ajax()) {
            $data['html'] = view('learner.janitorial_categories.course_list', ['courses' => $data['courses']])->render();
            return response()->json(['success' => true, 'count' => $data['courses']->total(), 'html' => $data['html'],  'nextPageUrl' => $data['courses']->nextPageUrl()]);
        }
        return view('learner.janitorial_categories.show', $data);
    }
}
