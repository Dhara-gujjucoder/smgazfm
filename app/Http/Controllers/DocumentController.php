<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Group;
use App\Models\Course;
use App\Models\Document;
use App\Models\LearningPath;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class DocumentController extends Controller
{

    public function index(Request $request, $type = null)
    {
        $data['page_title'] =  get_general_settings()->company_name . ' Documents';
        $data['courses'] = Course::query();
        $data['learning_paths'] =  LearningPath::with(['learning_path_courses' => function ($query) {
            $query->whereHas('course', function ($q) {
                $q->whereNull('deleted_at'); // exclude soft-deleted courses
            })->with('course');
        }]);
        $user = auth()->user();
        // Apply learner-specific filter
        if ($user->hasRole('learner')) {
            $data['learning_paths'] = $data['learning_paths']
                ->whereHas('enrollments', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                });

            $data['courses'] = $data['courses']
                ->whereHas('enrollments', function ($q) use ($user) {
                    $q->where('user_id', $user->id)->whereNull('learning_path_id');
                });
        }
        $data['learning_paths'] = $data['learning_paths']->get();
        $data['courses'] = $data['courses']->get();

        $data['documents'] =  Document::with('course', 'learning_path')
            ->when($user->hasRole('learner'), function ($query) use ($user) {
                $query->where(function ($q) use ($user) {
                    $q->where('created_by', $user->id)
                        ->orWhere(function ($q) use ($user) {
                            $q->where('share_type', 1)
                                ->whereIn('course_id', $user->enrollments?->pluck('course_id')->toArray() ?? [-1])
                                ->whereIn('created_by', \App\Models\User::role('admin')->pluck('id') ?? [-1]);
                        })
                        ->orWhere(function ($q) use ($user) {
                            $q->where('share_type', 2)
                                ->whereIn('group_id', $user->groups?->pluck('id')->toArray() ?? [-1]);
                        });
                });
            })
            ->when(request('group_id'), function ($query) {
                return $query->where('group_id', request('group_id'));
            })
            ->when(request('search'), function ($query) {
                return $query->where('original_name', 'like', '%' . request('search') . '%');
            })
            ->when($type, function ($query) use ($type) {
                // dd($type);
                if ($type == 'my_uploads') {
                    return $query->where('created_by', auth()->id());
                } else if ($type == 'shared') {
                    return $query->where('created_by', '!=', auth()->id());
                }
            })
            ->when(request('course_id'), function ($query) {
                return $query->where('course_id', request('course_id'));
            })
            ->when(request('sort_by') === 'oldest', fn($q) => $q->orderBy('created_at', 'asc'))
            ->when(request('sort_by') === 'name_asc', fn($q) => $q->orderBy('original_name', 'asc'))
            ->when(!request('sort_by') || request('sort_by') === 'recent', fn($q) => $q->orderBy('created_at', 'desc'))
            ->when(request('document_type'), fn($q) => $q->where('document_type', request('document_type')))
            ->paginate(config('custom.pagination_limit'));
        $user = User::where('id', auth()->user()->id)->get()->first();
        $data['learner'] = $user;
        $data['type'] = $type;
        $data['groups'] = Group::active()->get();
        if ($request->ajax()) {
            return view('document.document-list', $data)->render();
        }

        return view('document.index', $data);
    }

    public function store(Request $request)
    {
        // $file = $request->file('files')[0] ?? null;
        // Log::info([
        //     'originalName' => $file->getClientOriginalName(),
        //     'mimeType'     => $file->getMimeType(),
        //     'extension'    => $file->getClientOriginalExtension(),
        // ]);
        $data = $request->all();
        $attributeNames = [];

        foreach ($request->file('files') as $index => $file) {
            $attributeNames["files.$index"] = $file->getClientOriginalName();
        }

        $validator = Validator::make($data, [
            'files.*' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,mp4,heic,heif|max:10240'
        ], [
            'files.*.mimes' => 'The file :attribute must be one of the allowed types.',
            'files.*.max'   => 'The file :attribute must not exceed 10MB.',
        ]);

        $validator->setAttributeNames($attributeNames);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $uploadedFiles = [];
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('documents', 'public');
                $uploadedFiles[] = [
                    'original_name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'mime' => $file->getClientMimeType(),
                ];

                $ext  = strtolower($file->getClientOriginalExtension());
                $document_type = get_type_from_extension($file->getClientMimeType(), $ext);
                $document = Document::create([
                    'original_name'    => $file->getClientOriginalName(),
                    'path'             => $path,
                    'document_type'    => $document_type,
                    'share_type'       => $request->input('share_type'),
                    'group_id'         => $request->input('group_id'),
                    'size'             => $file->getSize(),
                    'mime'             => $file->getClientMimeType(),
                    'created_by'       => auth()->id(), // or $request->user_id if passed
                    'course_id'        => $request->input('course_id'),
                    'learning_path_id' => $request->input('learning_path_id'),
                ]);
                // Optionally: Save info to DB here
            }

            $user = auth()->user();
            $course = Course::find($request->input('course_id'));
            $group = Group::find($request->input('group_id'));

            //Notification when admin share docs
            if ($user->hasRole('admin')) {
                if ($request->input('share_type') == 1) {
                    foreach ($course->learners->pluck('id') as $id) {
                        $learners[] = ['user_id' => $id];
                    }
                    // $users[] = ['user_id' => $course->learners()->get()];
                } elseif ($request->input('share_type') == 2) {
                    foreach ($group->learners->pluck('id') as $id) {
                        $learners[] = ['user_id' => $id];
                    }
                }

                if (!empty($learners) && $learners) {
                    sendRoleBasedNotification(
                        2,
                        25,
                        [
                            'user_name' => auth()->user()->name,
                            'share_type' => ($request->input('share_type') == 1 ? 'Course' : 'Group'),
                            'title' => ($request->input('share_type') == 1 ? $course->title : $group->name),
                            'doc_name' => $document->file_name,

                        ],
                        'document.index',
                        [],
                        $learners
                    );
                }

                //Notification when learner share docs
            } elseif ($user->hasRole('learner')) {
                sendRoleBasedNotification(
                    1,
                    25,
                    [
                        'user_name' => auth()->user()->name,
                        'share_type' => ($request->input('share_type') == 1 ? 'Course' : 'Group'),
                        'title' => ($request->input('share_type') == 1 ? $course->title : $group->name),
                        'doc_name' => $document->file_name,
                        // 'doc_name' => ($request->input('share_type') == 1 ? $course->title : $group->name),

                    ],
                    'document.index',
                    [],
                );
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Files uploaded successfully.',
            'files' => $uploadedFiles,
        ]);
    }

    //delete 
    public function destroy(Document $document)
    {
        $document->delete();
        return redirect()->route('document.index')->with('success', 'Document deleted successfully.');
    }
}
