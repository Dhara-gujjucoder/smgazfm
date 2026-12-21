<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Group;
use App\Models\Course;
use App\Models\Category;
use App\Models\GroupUser;
use App\Jobs\GeneralCronJob;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Services\SendGridService;
use App\Models\CategoryConnection;
use Illuminate\Support\Facades\Auth;

class CategoriesController extends Controller
{
    public function index(Request $request)
    {
        $data['page_title'] = category_type_name(0);
        $data['categories'] = Category::when(auth()->user()->hasRole('manager'), function ($q) {
            $q->whereHas('groups', function ($q) {
                $q->whereIn('groups.id', Auth::user()->group_managers->pluck('id'));
            });
        })->when('search', function ($query) {
            $query->where('title', 'like', '%' . request('search') . '%');
        })->with(['creator'])->where('type', 0)->orderBy('title', 'asc')->paginate(8);
        $data['total_cat'] = $data['categories']->total();
        if ($request->ajax()) {
            $data['html'] = view('categories.category_list', $data)->render();
            return response()->json(['success' => true, 'count' => $data['categories']->total(), 'html' => $data['html'],  'nextPageUrl' => $data['categories']->nextPageUrl()]);
        }
        $data['learners'] =  User::role('learner')->where('status', 1)->when(auth()->user()->hasRole('manager'), function ($q) {
            $q->whereHas('groups', function ($q) {
                $q->whereIn('groups.id', Auth::user()->group_managers->pluck('id'));
            });
        })->whereIn('learner_type', [0, 1, 2])->get();
        $data['groups'] =  Group::active()->when(auth()->user()->hasRole('manager'), function ($q) {
            $q->whereIn('id', Auth::user()->group_managers->pluck('id'));
        })->get();
        return view('categories.index', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'  => 'required|string|max:255',
            'status' => 'required',
            'image'  => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $category = Category::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'created_by' => auth()->user()->id,
            'image' => storeImage($request->file('image'), 'categories', 'categories_' . time()),
            'type' => 0,
            'icon' => category_type_default_icon(0),
        ]);

        if ($request->has('groups')) {
            foreach ((array) $request->groups as $groupId) {
                CategoryConnection::updateOrCreate(
                    [
                        'category_id' => $category->id,
                        'ref_id'      => $groupId,
                        'ref_type'    => 2, // 2 = group
                    ],
                    [
                        'updated_at'  => now(),
                    ]
                );
            }
        }

        if ($request->has('learners')) {
            foreach ((array) $request->learners as $learnerId) {
                CategoryConnection::updateOrCreate(
                    [
                        'category_id' => $category->id,
                        'ref_id'      => $learnerId,
                        'ref_type'    => 3, // 3 = learner
                    ],
                    [
                        'updated_at'  => now(),
                    ]
                );
            }
        }

        //Mail
        $data = [
            'category_name' => $request->title,
        ];

        $to = User::role(['admin', 'super_admin'])->active()->pluck('email')->diff([auth()->user()->email])->toArray();
        $subject = getemailnotification(15)->email_subject;
        $htmlContent = view('emails.category_add', ['data' => $data])->render();
        $sendGrid = new SendGridService();
        if (getemailnotification(15)->email_status == 1) {
            GeneralCronJob::dispatch($to, $subject, $htmlContent);
        }

        //Notification
        sendRoleBasedNotification(
            1,
            13,
            [
                'createdby' => auth()->user()->name,
                'categoryname' => $request->title
            ],
            'categories.index'
        );

        return response()->json(['success' => true, 'message' => 'Category added successfully']);
    }

    /**
     * Return a category for edit by id
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function edit($id)
    {
        $category = Category::with(['groups', 'learners'])->find($id);
        return response()->json($category);
    }


    public function update(Request $request, $id)
    {
        $category = Category::find($id);
        $category->update([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'type' => 0,
            'icon' => category_type_default_icon(0),
        ]);
        if ($request->hasFile('image')) {
            if ($category->image) {
                $fileName = basename($category->image);
                unlinkFile($fileName, 'categories');
            }
            $category->update([
                'image' => storeImage($request->file('image'), 'categories', 'categories_' . time()),
            ]);
        }


        if (auth()->user()->hasRole('manager')) {
            $allowedGroupIds = Auth::user()->group_managers->pluck('id');
            $allowedLearnerIds = GroupUser::whereIn('group_id', Auth::user()->group_managers->pluck('id'))->pluck('user_id');


            // Requested ones but only allowed
            $groups   = collect($request->groups ?? [])->intersect($allowedGroupIds);
            $learners = collect($request->learners ?? [])->intersect($allowedLearnerIds);


            // --- Groups ---
            // Delete old group connections not in current request
            CategoryConnection::where('category_id', $category->id)
                ->where('ref_type', 2)
                ->whereIn('ref_id', $allowedGroupIds)
                ->delete();

            if (!empty($groups)) {
                foreach ($groups as $groupId) {
                    CategoryConnection::updateOrCreate(
                        [
                            'category_id' => $category->id,
                            'ref_id'      => $groupId,
                            'ref_type'    => 2, // 2 = group
                        ],
                        [
                            'updated_at' => now(),
                        ]
                    );
                }
            }


            // Delete old learner connections not in current request
            CategoryConnection::where('category_id', $category->id)
                ->where('ref_type', 3)
                ->whereIn('ref_id', $allowedLearnerIds)
                ->delete();

            if (!empty($learners)) {
                foreach ($learners as $learnerId) {
                    CategoryConnection::updateOrCreate(
                        [
                            'category_id' => $category->id,
                            'ref_id'      => $learnerId,
                            'ref_type'    => 3, // 3 = learner
                        ],
                        [
                            'updated_at' => now(),
                        ]
                    );
                }
            }
        } else {
            // --- Sync Groups ---
            $groupIds = (array) ($request->groups ?? []);
            foreach ($groupIds as $groupId) {
                CategoryConnection::updateOrCreate(
                    [
                        'category_id' => $category->id,
                        'ref_id'      => $groupId,
                        'ref_type'    => 2, // 2 = group
                    ],
                    [
                        'updated_at' => now(),
                    ]
                );
            }

            // Delete old group connections not in current request
            CategoryConnection::where('category_id', $category->id)
                ->where('ref_type', 2)
                ->whereNotIn('ref_id', $groupIds)
                ->delete();


            // --- Sync Learners ---
            $learnerIds = (array) ($request->learners ?? []);
            foreach ($learnerIds as $learnerId) {
                CategoryConnection::updateOrCreate(
                    [
                        'category_id' => $category->id,
                        'ref_id'      => $learnerId,
                        'ref_type'    => 3, // 3 = learner
                    ],
                    [
                        'updated_at' => now(),
                    ]
                );
            }

            // Delete old learner connections not in current request
            CategoryConnection::where('category_id', $category->id)
                ->where('ref_type', 3)
                ->whereNotIn('ref_id', $learnerIds)
                ->delete();
        }

        return response()->json(['success' => true, 'message' => 'Category updated successfully']);
    }

    public function isDeletable($id)
    {
        $category = Category::find($id);

        if ($category->courses->count() > 0 || $category->groups->count() > 0 ||  $category->learners->count() > 0) {
            $htmlMessage = "<div><div>There are {$category->courses->count()} Course(s), {$category->groups->count()} Group(s) and {$category->learners->count()} Learner(s)  present in this Category.";
            $restrictionDetails = [];

            if ($category->courses->count() > 0) {
                $course_title = $category->courses->pluck('title')->toArray();
                $restrictionDetails['Courses'] = $course_title;
            }

            if ($category->groups->count() > 0) {
                $group_title = $category->groups->pluck('name')->toArray();
                $restrictionDetails['Groups'] = $group_title;
            }

            if ($category->learners->count() > 0) {
                $learner_title = $category->learners->pluck('name')->toArray();
                $restrictionDetails['Learners'] = $learner_title;
            }

            if (!empty($restrictionDetails)) {
                $htmlMessage .= '<div>';
                $htmlMessage .= '<ul>';

                foreach ($restrictionDetails as $heading => $names) {
                    $htmlMessage .= '<li class="heading-cls"><span class="content-name">' . $heading . ': (' . count($names) . ')</span>';
                    $htmlMessage .= '<ul  class="sub-heading">';
                    foreach ($names as $name) {
                        $htmlMessage .= '<li>' . htmlspecialchars($name) . '</li>';
                    }
                    $htmlMessage .= '</ul></li>';
                }

                $htmlMessage .= '<div class="note-box mx-auto-note">
                            <p><b>Note:</b> Once the category is removed, the associated links with the learner and group are automatically disconnected.</p>
                        </div>';

                $htmlMessage .= '</ul></div>';
            }

            return response()->json([
                'is_deletable' => true,
                'message' => $htmlMessage
            ]);
        }
        return response()->json([
            'is_deletable' => true,
            'message' => 'Are you sure you want to permanently delete this category?'
        ]);



        // $note = '<ul class="sub-heading pb-2">';
        // $data_present = false;

        // if ($category && $category->courses->count() > 0) {
            //     $data_present = true;
            //     $course_title = $category->courses->pluck('title')->toArray();
            //     $note .= "<strong>Courses ({$category->courses->count()}):</strong><ul>";
            //     foreach ($course_title as $course) {
            //         $note .= "<li>{$course}</li>";
            //     }
            //     $note .= "</ul></li>";

            // }
            // if ($category && $category->groups->count() > 0) {
            //     $group_title = $category->groups->pluck('name')->toArray();

            //     $note .= "<strong>Groups ({$category->groups->count()}):</strong><ul>";
            //     foreach ($group_title as $group) {
            //         $note .= "<li>{$group}</li>";
            //     }
            //     $note .= "</ul></li>";
            // }
            // if ($category && $category->learners->count() > 0) {
            //     $learner_title = $category->learners->pluck('name')->toArray();
            //       $note .= "<strong>Learners ({$category->learners->count()}):</strong><ul>";
            //     foreach ($learner_title as $learner) {
            //         $note .= "<li>{$learner}</li>";
            //     }
            //     $note .= "</ul></li>";
            // }

            // $note .= '</ul>';
            // return response()->json([
            // 'message' => $data_present ? $note : 'Nothing Found',
            // 'is_deletable' => true,
            // 'message' => $note //'Nothing Found'
        // ]);
    }

    /* public function isDeletable($id)
    {
        dd('yees hear');
        $category = Category::find($id);
        if ($category->courses_count > 0) {
            return response()->json([
                'is_deletable' => false,
                'message' => 'This category is in ' . $category->courses_count . ' course' . ($category->courses_count === 1 ? '' : 's') . '. You cannot delete it, but you can deactivate it to disable access.'
            ]);
        }

        if ($category->groups_count > 0) {
            return response()->json([
                'is_deletable' => false,
                'message' => 'This category is in ' . $category->groups_count . ' group' . ($category->groups_count === 1 ? '' : 's') . '. You cannot delete it, but you can deactivate it to disable access.'
            ]);
        }

        if ($category->learners_count > 0) {
            return response()->json([
                'is_deletable' => false,
                'message' => 'This category is in ' . $category->learners_count . ' learner' . ($category->learners_count === 1 ? '' : 's') . '. You cannot delete it, but you can deactivate it to disable access.'
            ]);
        }

        return response()->json([
            'is_deletable' => true,
            'message' => 'Nothing Found'
        ]);
    }*/

    public function deactive($id)
    {
        $category = Category::find($id);
        if ($category) {
            $category->update(['status' => 0]);
            return response()->json(['success' => true, 'msg' => 'Category deactivated successfully']);
        }
        return response()->json(['success' => false, 'msg' => 'Category not found'], 404);
    }

    public function destroy(Category $category)
    {
        $category_connection = CategoryConnection::where('category_id', $category->id)->get();
        // die();
        $category_connection->each->delete();

        if ($category->image) {
            $fileName = basename($category->image);
            unlinkFile($fileName, 'categories');
        }
        $category->forceDelete();
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }

    public function show($id)
    {
        $category = Category::findOrFail($id);
        // $learner = User::find(auth()->id());
        // $learnerId = $learner->id;
        $query = $category->courses()->when(request('search'), function ($query) {
            $query->where('title', 'like', '%' . request('search') . '%');
        });
        $data = [
            'page_title' => $category->title,
            // 'learner' => $learner,
            'category' => $category,
            // 'total_course_count' => (clone $query)->count(),
            // based on publish status
            'courses' => (clone $query)->where('publish', 1)->orderBy('title', 'asc')->paginate(6),

            'categories' => Category::query()->when(auth()->user()->hasRole('manager'), function ($q) {
                $groupIds = auth()->user()->group_managers->pluck('id');
                $categoryIds = Group::whereIn('id', $groupIds)
                    ->with('categories:id')
                    ->get()
                    ->pluck('categories')
                    ->flatten()
                    ->pluck('id')
                    ->unique()
                    ->toArray();

                $q->whereIn('id', $categoryIds);
            })->where('type', 0)->active()->get()
        ];

        $data['courses'] = $data['courses']->appends(['search' => request('search')]);
        if (request()->ajax()) {
            $data['html'] = view('categories.course_list', ['courses' => $data['courses']])->render();
            return response()->json(['success' => true, 'count' => $data['courses']->total(), 'html' => $data['html'],  'nextPageUrl' => $data['courses']->nextPageUrl()]);
        }
        return view('categories.show', $data);
    }


    public function searchCategories(Request $request)
    {
        $search = $request->input('search');
        $categories = collect();
        if ($search) {
            $categories = Category::where('title', 'like', '%' . $search . '%')
                ->where('status', 1)
                ->get();
        }
        return response()->json($categories);
    }
}
