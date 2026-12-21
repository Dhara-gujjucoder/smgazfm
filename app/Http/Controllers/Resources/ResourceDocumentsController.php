<?php

namespace App\Http\Controllers\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Arr;

use App\Jobs\Resource\DocumentCreateJob;

use App\Models\ResourceCategory;
use App\Models\ResourceDocument;
use App\Models\ResourceDocumentFile;
use App\Models\ResourceDocumentLearner;

class ResourceDocumentsController extends Controller
{
  public function __construct() {}

  /* ================================================
  Start:: Admin Section 
  ================================================ */
  public function index(Request $request, $type = null)
  {
    // dd($request->all());
    $data['page_title'] = 'Documents';
    $data['categories'] = ResourceCategory::where('status', 1)->get();
    $data['all_categories'] = ResourceCategory::where('deleted_at', null)->get();

    $data['totalEmployee'] = User::role('learner')->active()->where('learner_type', 1)->count();
    $data['totalContractor'] = User::role('learner')->active()->where('learner_type', 0)->count();
    $data['totalInternalContractor'] = User::role('learner')->active()->where('learner_type', 3)->count();

    $data['documents'] = ResourceDocument::select('id', 'resource_category_id', 'learner_type', 'doc_title', 'user_id', 'status', 'published_at')->withCount([
      'resourceDocumentLearnersContractors',
      'resourceDocumentLearnersEmployees',
      'resourceDocumentLearnersInternalContractors',
      'singleDocReadContractors',
      'singleDocReadEmployees',
      'singleDocReadInternalContractors',
      'singleDocAcknowledgeContractors',
      'singleDocAcknowledgeEmployees',
      'singleDocAcknowledgeInternalContractors'
    ])
      ->with(['user:id,name', 'files:id,resource_document_id,file_name,file_path,file_size,file_mime,file_type', 'category:id,category'])
      ->when(request('search'), function ($query) {
        return $query->where('doc_title', 'like', '%' . request('search') . '%');
      })
      ->when(request()->has('category_search'), function ($query) {
        if (request('category_search') == 'all') {
          return;
        }
        return $query->where('resource_category_id', request('category_search'));
      })
      ->when(request()->has('learner_type_search'), function ($query) {
        if (request('learner_type_search') == 'all') {
          return;
        }
        return $query->whereRaw("FIND_IN_SET(?, learner_type)", [request('learner_type_search')]);
      })
      ->when(request()->has('document_status_search'), function ($query) use ($data) {
        /* Document Status of particular learner Filter like unread or read or acknowledged or all like read & unread, read & acknowledged, etc... */
        $status_filters = request('document_status_search');

        // If 'all' is selected, skip filtering
        if ($status_filters == 'all') {
          return;
        }

        $status_filters_array = explode(',', $status_filters);
        $hasStatus0 = in_array('0', $status_filters_array);
        $hasStatus1 = in_array('1', $status_filters_array);
        $hasStatus2 = in_array('2', $status_filters_array);

        // Use orWhere to handle multiple status selections
        $query->where(function ($subQuery) use ($hasStatus0, $hasStatus1, $hasStatus2) {
          // Condition 1: If "0" is selected, find draft documents
          if ($hasStatus0) {
            $subQuery->orWhere(function ($q) {
              $q->where('status', 0)->doesntHave('singleDocAcknowledgeContractors')->doesntHave('singleDocAcknowledgeEmployees')->doesntHave('singleDocAcknowledgeInternalContractors');
            });
          }

          // Condition 2: If "1" is selected, find published documents
          if ($hasStatus1) {
            $subQuery->orWhere('status', 1);
          }

          // Condition 3: If "2" is selected, find unpublished documents
          if ($hasStatus2) {
            $subQuery->orWhere(function ($q) {
              $q->where('status', 0)->whereHas('singleDocAcknowledgeContractors')->orWhereHas('singleDocAcknowledgeEmployees')->orWhereHas('singleDocAcknowledgeInternalContractors');
            });
          }
        });
      })
      ->orderBy('id', 'desc')
      ->paginate(12);

    $data['publishedCount'] = ResourceDocument::where('status', 1)->count();
    $data['draftCount'] = ResourceDocument::where('status', 0)->doesntHave('singleDocAcknowledgeContractors')->doesntHave('singleDocAcknowledgeEmployees')->doesntHave('singleDocAcknowledgeInternalContractors')->count();
    $data['unpublishCount'] = ResourceDocument::where('status', 0)->where(function ($q) {
      $q->whereHas('singleDocAcknowledgeContractors')->orWhereHas('singleDocAcknowledgeEmployees')->orWhereHas('singleDocAcknowledgeInternalContractors');
    })->count();

    if (request()->ajax()) {
      return view('resources.documents.documents-list', $data)->render();
    }
    return view('resources.documents.index', $data);
  }

  public function store(Request $request)
  {
    $request->validate([
      'doc_title' => 'required|string|max:255',
      'category' => 'required|exists:resource_categories,id',
      'learner_type' => 'required',
      'files.*' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,mp4,heic,heif|max:10240', // 10MB
    ]);
    $uploadedFiles = [];
    if ($request->hasFile('files')) {
      $user_id = Auth::user()->id; // created by
      $files = $request->file('files');


      $data = [
        'resource_category_id' => $request->input('category'),
        'learner_type' => implode(',', $request->input('learner_type', [])),
        'doc_title' => $request->input('doc_title'),
        'user_id' => $user_id,
        'status' => $request->input('status'),
      ];
      if ($request->input('status') == 1) {
        $data['published_at'] = date('Y-m-d H:i:s');
      }

      $store = ResourceDocument::create($data);
      if ($store->id) {
        foreach ($request->file('files') as $file) {
          $path = $file->store('resources/documents', 'public');
          $uploadedFiles[] = [
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_size' => $file->getSize(),
            'file_mime' => $file->getClientMimeType(),
          ];

          $ext  = strtolower($file->getClientOriginalExtension());
          $file_type = get_type_from_extension($file->getClientMimeType(), $ext);
          $document = ResourceDocumentFile::create([
            'resource_document_id' => $store->id,
            'file_name'    => $file->getClientOriginalName(),
            'file_path'    => $path,
            'file_mime'    => $file->getClientMimeType(),
            'file_size'    => $file->getSize(),
            'file_type'    => $file_type,
          ]);
          // Optionally: Save info to DB here
        }

        /* Start:: Email send to learners based on learner_type */
        if (getemailnotification(20)->email_status == 1) { // if document create email switch on then email notification will sent to all specific learners
          DocumentCreateJob::dispatch($request->input('learner_type', []), Auth::user()->id, Auth::user()->name, $request->input('doc_title'));
        }
        /* End:: Email send to learners based on learner_type */

        return response()->json([
          'success' => true,
          'message' => 'Document uploaded successfully.',
          'files' => $uploadedFiles,
        ]);
      } else {
        return response()->json([
          'success' => false,
          'message' => 'Failed to store document, please try again.',
        ]);
      }
    }
  }

  public function edit($id)
  {
    $anyAcknowledged = ResourceDocumentLearner::where(['resource_document_id' => $id, 'status' => 2])->exists();
    if ($anyAcknowledged) {
      return response()->json([
        'success' => false,
        'message' => 'Cannot edit document as it has been acknowledged by one or more learners.',
      ]);
    }
    $data['document'] = ResourceDocument::with('files')->where('id', $id)->first();
    if (!$data['document']) {
      return response()->json([
        'success' => false,
        'message' => 'Document not found.',
      ]);
    }
    return response()->json([
      'success' => true,
      'data' => $data['document'],
    ]);
  }

  public function update(Request $request, $id)
  {
    $request->validate([
      'doc_title' => 'required|string|max:255',
      'category' => 'required|exists:resource_categories,id',
      'learner_type' => 'required',
      'files.*' => 'file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,mp4,heic,heif|max:10240', // 10MB
    ]);

    $document = ResourceDocument::where('id', $id)->first();
    if (!$document) {
      return response()->json([
        'success' => false,
        'message' => 'Document not found.',
      ]);
    }

    /* If new file added then store it */
    if ($request->hasFile('files')) {
      foreach ($request->file('files') as $file) {
        $path = $file->store('resources/documents', 'public');
        $uploadedFiles[] = [
          'file_name' => $file->getClientOriginalName(),
          'file_path' => $path,
          'file_size' => $file->getSize(),
          'file_mime' => $file->getClientMimeType(),
        ];

        $ext  = strtolower($file->getClientOriginalExtension());
        $file_type = get_type_from_extension($file->getClientMimeType(), $ext);
        ResourceDocumentFile::create([
          'resource_document_id' => $id,
          'file_name'    => $file->getClientOriginalName(),
          'file_path'    => $path,
          'file_mime'    => $file->getClientMimeType(),
          'file_size'    => $file->getSize(),
          'file_type'    => $file_type,
        ]);
        // Optionally: Save info to DB here
      }
    }

    /* If old file not exist then remove it */
    $old_removed_files = $request->input('old_removed_files'); // could be "1,2,3" or []
    if ($old_removed_files != '' && $old_removed_files != null) {
      $old_removed_files = explode(',', $old_removed_files);
      foreach ($old_removed_files as $fileId) {
        $fileRecord = ResourceDocumentFile::where('id', $fileId)->where('resource_document_id', $id)->first();
        if ($fileRecord) {
          // Delete file from storage
          Storage::disk('public')->delete($fileRecord->file_path);
          // Delete record from database
          $fileRecord->delete();
        }
      }
    }

    $data = [
      'resource_category_id' => $request->input('category'),
      'learner_type' => implode(',', $request->input('learner_type', [])),
      'doc_title' => $request->input('doc_title'),
      'status' => $request->input('status'),
    ];
    if ($request->input('status') == 1 && $document->published_at == null) {
      $data['published_at'] = date('Y-m-d H:i:s');
    }

    $updated = $document->update($data);

    if ($updated) {
      return response()->json([
        'success' => true,
        'message' => 'Document updated successfully.',
      ]);
    } else {
      return response()->json([
        'success' => false,
        'message' => 'Failed to update document, please try again.',
      ]);
    }
  }

  public function idDeletable($id)
  {
    $documentData = ResourceDocument::select('id', 'learner_type')->with([
      /* Find if any learner have acknowledged the document */
      'singleDocumentAllLearners' => function ($query) use ($id) {
        $query->select('id', 'resource_document_id', 'user_id')->with(['user:id,name,learner_type'])->where('status', 2)->where('resource_document_id', $id);
      }
    ])->where('id', $id)->first();
    if (!$documentData) {
      return response()->json([
        'success' => false,
        'message' => 'Document not found.',
      ]);
    } else {
      if ($documentData->singleDocumentAllLearners->count() > 0) {
        $learnerTypeArr = explode(',', $documentData->learner_type);
        $htmlMessage = '
                      <div><div>
                        <p>
                            This document has multiple acknowledged learners. Below is the complete list of their names:
                        </p>';
        $htmlMessage .= '<div>';
        $htmlMessage .= '<ul>';

        $EmployeeData = '';
        $contractorData = '';
        $internalContractorData = '';
        if (in_array(1, $learnerTypeArr)) {
          $EmployeeData .= '<li class="heading-cls"><span class="content-name">Employee:</span>';
          $EmployeeData .= '<ul  class="sub-heading">';
        }
        if (in_array(0, $learnerTypeArr)) {
          $contractorData .= '<li class="heading-cls"><span class="content-name">External Contractor:</span>';
          $contractorData .= '<ul  class="sub-heading">';
        }
        if (in_array(3, $learnerTypeArr)) {
          $internalContractorData .= '<li class="heading-cls"><span class="content-name">Internal Contractor:</span>';
          $internalContractorData .= '<ul  class="sub-heading">';
        }

        foreach ($documentData->singleDocumentAllLearners as $learner) {
          if ($learner->user->learner_type == 1) {
            $EmployeeData .= '<li>' . htmlspecialchars($learner->user->name) . '</li>';
          } elseif ($learner->user->learner_type == 3) {
            $internalContractorData .= '<li>' . htmlspecialchars($learner->user->name) . '</li>';
          } else {
            $contractorData .= '<li>' . htmlspecialchars($learner->user->name) . '</li>';
          }
        }

        if (in_array(1, $learnerTypeArr)) {
          $EmployeeData .= '</ul></li>';
          $htmlMessage .= $EmployeeData;
        }
        if (in_array(0, $learnerTypeArr)) {
          $contractorData .= '</ul></li>';
          $htmlMessage .= $contractorData;
        }
        if (in_array(3, $learnerTypeArr)) {
          $internalContractorData .= '</ul></li>';
          $htmlMessage .= $internalContractorData;
        }
        $htmlMessage .= '</ul>';
        $htmlMessage .= '</div>';
        $htmlMessage .= '<div class="note-box mx-auto-note"><p><b>Note:</b> This document has already been acknowledged by certain learners. As a result, you can no longer delete it; you can only Unpublish it.</p></div></div>';
        $htmlMessage .= '</div>';

        return response()->json([
          'is_deletable' => false,
          'message' => $htmlMessage,
        ]);
      } else {
        return response()->json([
          'is_deletable' => true,
          'message' => 'You want to remove this Document? Once removed, this document will no longer be accessible to any learners who have read or not read it.',
        ]);
      }
    }
  }

  public function deactive($id)
  {
    $document = ResourceDocument::where('id', $id)->first();
    if (!$document) {
      return response()->json([
        'success' => false,
        'message' => 'Document not found.',
      ]);
    }

    $document->status = 0; // set to inactive
    $updated = $document->save();

    if ($updated) {
      return response()->json([
        'success' => true,
        'message' => 'Document deactivated successfully.',
      ]);
    } else {
      return response()->json([
        'success' => false,
        'message' => 'Failed to deactivate document, please try again.',
      ]);
    }
  }

  public function destroy($id)
  {
    $document = ResourceDocument::with(['files:id,file_path'])->where('id', $id)->first();
    if (!$document) {
      return response()->json([
        'success' => false,
        'message' => 'Document not found.',
      ]);
    }

    // Delete associated files from storage
    foreach ($document->files as $file) {
      Storage::disk('public')->delete($file->file_path);
    }

    // Delete the document record (this will also delete related records if cascading is set up)
    $deleted = $document->delete();

    if ($deleted) {
      return response()->json([
        'success' => true,
        'message' => 'Document deleted successfully.',
      ]);
    } else {
      return response()->json([
        'success' => false,
        'message' => 'Failed to delete document, please try again.',
      ]);
    }
  }

  public function publish($id)
  {
    $publish = ResourceDocument::where('id', $id)->update(['status' => 1]);
    if ($publish) {
      return response()->json([
        'success' => true,
        'message' => 'Document published successfully.'
      ]);
    } else {
      return response()->json([
        'success' => false,
        'message' => 'Document not published, please try again.'
      ]);
    }
  }

  public function view(Request $request, $id = null)
  {
    /* If id not found */
    if ($id == null || $id == '') {
      return redirect()->route('learner.resources.documents')->with('error', 'Invalid Document ID.');
    }

    // $id = resource_documents table id
    $data['id'] = $id;
    $data['document'] = ResourceDocument::select('id', 'resource_category_id', 'learner_type', 'doc_title', 'user_id', 'status', 'published_at')
      ->with([
        'files:id,resource_document_id,file_name,file_path,file_size,file_mime,file_type',
        'category:id,category'
      ])
      ->where(['id' => $id])->first();

    /* if document data not found */
    if (empty($data['document'])) {
      return redirect()->route('learner.resources.documents')->with('error', 'Invalid Document ID.');
    }

    $learnerTypeArr = explode(',', $data['document']->learner_type);

    /* Current eligible learners (active audience for unread / totals) */
    $eligibleLearners = User::role('learner')->active()->whereIn('learner_type', $learnerTypeArr);
    $eligibleLearnerIds = (clone $eligibleLearners)->pluck('id');

    /* Historical read/ack actors (any role — e.g. converted admins) */
    $historicalUserIds = ResourceDocumentLearner::where('resource_document_id', $id)
      ->whereIn('status', [1, 2])
      ->pluck('user_id');

    $data['all_users'] = $eligibleLearners;
    $data['learner_count'] = $eligibleLearnerIds->count();
    $data['contractor_count'] = (clone $eligibleLearners)->where('learner_type', 0)->count();
    $data['employee_count'] = (clone $eligibleLearners)->where('learner_type', 1)->count();
    $data['internal_contractor_count'] = (clone $eligibleLearners)->where('learner_type', 3)->count();

    $data['resource_document_learner'] = ResourceDocumentLearner::where('resource_document_id', $id);
    $data['read_count'] = (clone $data['resource_document_learner'])->where('status', 1)->count();
    $data['acknowledged_count'] = (clone $data['resource_document_learner'])->where('status', 2)->count();
    /* Unread = current eligible learners with no row for this document */
    $data['unread_count'] = (clone $eligibleLearners)
      ->whereDoesntHave('resource_document_learner', function ($q) use ($id) {
        $q->where('resource_document_id', $id);
      })
      ->count();

    $eligibleAcknowledgedCount = (clone $data['resource_document_learner'])
      ->where('status', 2)
      ->whereIn('user_id', $eligibleLearnerIds)
      ->count();
    $data['percentage'] = $data['learner_count'] > 0
      ? number_format(($eligibleAcknowledgedCount * 100) / $data['learner_count'], 2)
      : '0.00';

    $statusFilters = request()->has('document_status_search')
      ? explode(',', request('document_status_search'))
      : [];
    $hasUnread = in_array('0', $statusFilters, true);
    $filteredStatus = array_values(array_intersect($statusFilters, ['1', '2']));
    $hasReadOrAck = !empty($filteredStatus);
    $hasStatusFilter = $hasUnread || $hasReadOrAck;

    /* Build the visible user ID set for this document report */
    if (!$hasStatusFilter) {
      /* Default / All: eligible learners + historical read/ack users */
      $visibleUserIds = $eligibleLearnerIds->merge($historicalUserIds)->unique()->values();
    } else {
      $visibleUserIds = collect();

      if ($hasUnread) {
        $unreadIds = (clone $eligibleLearners)
          ->whereDoesntHave('resource_document_learner', function ($q) use ($id) {
            $q->where('resource_document_id', $id);
          })
          ->pluck('id');
        $visibleUserIds = $visibleUserIds->merge($unreadIds);
      }

      if ($hasReadOrAck) {
        $readAckIds = ResourceDocumentLearner::where('resource_document_id', $id)
          ->whereIn('status', $filteredStatus)
          ->pluck('user_id');
        $visibleUserIds = $visibleUserIds->merge($readAckIds);
      }

      $visibleUserIds = $visibleUserIds->unique()->values();
    }

    $data['users'] = User::active()
      ->select('id', 'name', 'email', 'learner_type', 'profile_path', 'payroll_id')
      ->when($visibleUserIds->isEmpty(), function ($q) {
        return $q->whereRaw('1 = 0');
      }, function ($q) use ($visibleUserIds) {
        return $q->whereIn('id', $visibleUserIds);
      })
      ->when(request('search'), function ($query) {
        return $query->where('name', 'like', '%' . request('search') . '%');
      })
      ->when(request()->has('learner_type_search'), function ($query) {
        $type = request('learner_type_search');
        if ($type === 'all') {
          return $query;
        }
        return $query->where('learner_type', $type);
      })
      ->with([
        'groups:id,name',
        'resource_document_learner' => function ($q) use ($id) {
          $q->where('resource_document_id', $id);
        },
        'roles:id,name',
      ])
      ->paginate(12);

    if ($request->ajax()) {
      return view('resources.documents.view-list', $data)->render();
    }
    $data['page_title'] = 'Documents View';
    return view('resources.documents.view', $data);
  }

  public function user_view($id = null)
  { /* $id = user id */
    $data['page_title'] = 'User View';

    $data['learner'] = User::where('id', $id)->first();
    $resourceIds = ResourceDocument::whereRaw("FIND_IN_SET(?, learner_type)", $data['learner']->learner_type)->where('status', 1)->pluck('id')->toArray();
    $data['count'] = ResourceDocumentLearner::select('id')->where('user_id', $data['learner']->id)->whereIn('resource_document_id', $resourceIds);
    $data['read'] = (clone $data['count'])->where('status', 1)->count();
    $data['acknowledge'] = (clone $data['count'])->where('status', 2)->count();
    $data['total_documents'] = ResourceDocument::whereRaw("FIND_IN_SET(?, learner_type)", $data['learner']->learner_type)->where('status', 1)->count();
    $data['unread'] = $data['total_documents'] - ($data['read'] + $data['acknowledge']);
    $data['percentage'] = ($data['total_documents'] != 0 && $data['total_documents'] != null && $data['total_documents'] != '') ? number_format(($data['acknowledge'] * 100) / $data['total_documents'], 2) : 0;
    $data['user'] = User::select('id');
    // $data['total_employees'] = (clone $data['user'])->where('learner_type', 1)->count();
    // $data['total_contractors'] = (clone $data['user'])->where('learner_type', 0)->count();

    $data['categories'] = ResourceCategory::where('status', 1)->get();
    $data['documents'] = ResourceDocument::select('id', 'resource_category_id', 'learner_type', 'doc_title', 'user_id', 'status', 'published_at')->with([
      'files:id,resource_document_id,file_name,file_path,file_size,file_mime,file_type',
      'category:id,category',
      'singleDocumentSingleLearner' => function ($query) use ($data) {
        $query->select(['id', 'resource_document_id', 'status', 'signature'])->where('user_id', $data['learner']->id);
      },

    ])
      ->withCount([
        'singleDocAcknowledgeContractors',
        'singleDocAcknowledgeEmployees'
      ])
      ->where(function ($query) use ($data) {
        if ($data['learner']->learner_type == 1) {
          $query->whereRaw("FIND_IN_SET(1, learner_type)");
        } else if ($data['learner']->learner_type == 2) {
          $query->whereRaw("FIND_IN_SET(2, learner_type)");
        } else if ($data['learner']->learner_type == 3) {
          $query->whereRaw("FIND_IN_SET(3, learner_type)");
        } else {
          $query->whereRaw("FIND_IN_SET(0, learner_type)");
        }
      })
      ->when(request('search'), function ($query) {
        return $query->where('doc_title', 'like', '%' . request('search') . '%');
      })
      ->when(request()->has('category_search'), function ($query) {
        if (request('category_search') == 'all') {
          return;
        }
        return $query->where('resource_category_id', request('category_search'));
      })
      ->when(request()->has('document_status_search'), function ($query) use ($data) {
        /* Document Status of particular learner Filter like unread or read or acknowledged or all like read & unread, read & acknowledged, etc... */
        $status_filters = request('document_status_search');
        $status_filters_array = explode(',', $status_filters);
        $hasStatus0 = in_array('0', $status_filters_array);
        $hasStatus1 = in_array('1', $status_filters_array);
        $hasStatus2 = in_array('2', $status_filters_array);
        // Condition 1: If "0" is selected, find documents NOT in ResourceDocumentLearner
        if ($hasStatus0) {
          $query->whereDoesntHave('singleDocumentSingleLearner', function ($subQ) use ($data) {
            $subQ->where('user_id', $data['learner']->id);
          })->where('status', 1);
        }

        // Condition 2: If "1" is selected, find documents where learner has status = 1 (read)
        if ($hasStatus1) {
          if ($hasStatus0) {
            $query->orWhereHas('singleDocumentSingleLearner', function ($subQ) use ($data) {
              $subQ->where('user_id', $data['learner']->id)->where('status', 1);
            });
          } else {
            $query->whereHas('singleDocumentSingleLearner', function ($subQ) use ($data) {
              $subQ->where('user_id', $data['learner']->id)->where('status', 1);
            });
          }
        }

        // Condition 3: If "2" is selected, find documents where learner has status = 2 (acknowledged)
        if ($hasStatus2) {
          if ($hasStatus0 || $hasStatus1) {
            $query->orWhereHas('singleDocumentSingleLearner', function ($subQ) use ($data) {
              $subQ->where('user_id', $data['learner']->id)->where('status', 2);
            });
          } else {
            $query->whereHas('singleDocumentSingleLearner', function ($subQ) use ($data) {
              $subQ->where('user_id', $data['learner']->id)->where('status', 2);
            });
          }
        }
      })
      ->where(function ($query) use ($data) {
        /* Either document status 1 or document learner status is acknowledged or read */
        $query->where('status', [1])->orWhereHas('singleDocumentSingleLearner', function ($q) use ($data) {
          $q->where('user_id', $data['learner']->id)->where('status', 2);
        })
          ->orWhereHas('singleDocumentSingleLearner', function ($q) use ($data) {
            $q->where('user_id', $data['learner']->id)->where('status', 1);
          });
      })
      ->orderBy('id', 'desc')
      ->paginate(12);

    if (request()->ajax()) {
      return view('resources.documents.user-view-documents-list', $data)->render();
    }



    return view('resources.documents.user-view', $data);
  }
  /* ================================================
  End:: Admin Section 
  ================================================ */

  /* ================================================
  Start:: Learner Section 
  ================================================ */
  public function learner_documents(Request $request)
  {
    //echo "<pre>";print_r($request->all());die;
    $data['page_title'] = 'Documents';
    $data['learner'] = User::where('id', auth()->user()->id)->first();
    $data['count'] = ResourceDocumentLearner::where('user_id', $data['learner']->id);
    $data['read'] = (clone $data['count'])->where('status', 1)->count();
    $data['acknowledge'] = (clone $data['count'])->where('status', 2)->count();
    $data['resource_documents'] = ResourceDocument::where('learner_type', 1)->get();
    // $data['learner_type'] = (clone $data['learner'])->where('learner_type', )


    // dd($data['read'] .'----'.$data['acknowledge']);

    $data['categories'] = ResourceCategory::where('status', 1)->get();
    $data['documents'] = ResourceDocument::with([
      'files:id,resource_document_id,file_name,file_path,file_size,file_mime,file_type',
      'category:id,category',
      'singleDocumentSingleLearner' => function ($query) use ($data) {
        $query->select(['id', 'resource_document_id', 'status'])->where('user_id', $data['learner']->id);
      }
    ])
      ->where(function ($query) use ($data) {
        if ($data['learner']->learner_type == 1) {
          $query->whereRaw("FIND_IN_SET(1, learner_type)");
        } else if ($data['learner']->learner_type == 2) {
          $query->whereRaw("FIND_IN_SET(2, learner_type)");
        } else if ($data['learner']->learner_type == 3) {
          $query->whereRaw("FIND_IN_SET(3, learner_type)");
        } else {
          $query->whereRaw("FIND_IN_SET(0, learner_type)");
        }
      })
      ->when(request('search'), function ($query) {
        return $query->where('doc_title', 'like', '%' . request('search') . '%');
      })
      ->when(request()->has('category_search'), function ($query) {
        if (request('category_search') == 'all') {
          return;
        }
        return $query->where('resource_category_id', request('category_search'));
      })
      ->when(request()->has('document_status_search'), function ($query) use ($data) {
        /* Document Status of particular learner Filter like unread or read or acknowledged or all like read & unread, read & acknowledged, etc... */
        $status_filters = request('document_status_search');
        $status_filters_array = explode(',', $status_filters);
        $hasStatus0 = in_array('0', $status_filters_array);
        $hasStatus1 = in_array('1', $status_filters_array);
        $hasStatus2 = in_array('2', $status_filters_array);
        // Condition 1: If "0" is selected, find documents NOT in ResourceDocumentLearner
        if ($hasStatus0) {
          $query->whereDoesntHave('singleDocumentSingleLearner', function ($subQ) use ($data) {
            $subQ->where('user_id', $data['learner']->id);
          });
        }

        // Condition 2: If "1" is selected, find documents where learner has status = 1 (read)
        if ($hasStatus1) {
          if ($hasStatus0) {
            $query->orWhereHas('singleDocumentSingleLearner', function ($subQ) use ($data) {
              $subQ->where('user_id', $data['learner']->id)->where('status', 1);
            });
          } else {
            $query->whereHas('singleDocumentSingleLearner', function ($subQ) use ($data) {
              $subQ->where('user_id', $data['learner']->id)->where('status', 1);
            });
          }
        }

        // Condition 3: If "2" is selected, find documents where learner has status = 2 (acknowledged)
        if ($hasStatus2) {
          if ($hasStatus0 || $hasStatus1) {
            $query->orWhereHas('singleDocumentSingleLearner', function ($subQ) use ($data) {
              $subQ->where('user_id', $data['learner']->id)->where('status', 2);
            });
          } else {
            $query->whereHas('singleDocumentSingleLearner', function ($subQ) use ($data) {
              $subQ->where('user_id', $data['learner']->id)->where('status', 2);
            });
          }
        }
      })
      ->where(function ($query) use ($data) {
        /* Either document status 1 or document learner status is acknowledged */
        $query->where('status', 1)->orWhereHas('singleDocumentSingleLearner', function ($q) use ($data) {
          $q->where('user_id', $data['learner']->id)->where('status', 2);
        });
      })
      ->orderBy('id', 'desc')
      ->paginate(12);

    if (request()->ajax()) {
      return view('resources.documents.learner.documents-list', $data)->render();
    }
    return view('resources.documents.learner.index', $data);
  }

  public function learner_documents_view(Request $request, $resource_document_id = null)
  {
    $data['page_title'] = 'Documents';
    $data['learner'] = User::where('id', auth()->user()->id)->first();

    if ($resource_document_id != null && $resource_document_id != '') {
      $documentLearner = ResourceDocumentLearner::where('resource_document_id', $resource_document_id)
        ->where('user_id', $data['learner']->id)
        ->first();
      if (!$documentLearner) {
        /* If no record found then create new record with status as read(1) */
        ResourceDocumentLearner::create([
          'resource_document_id' => $resource_document_id,
          'user_id' => $data['learner']->id
        ]);
      }
      $data['document'] = ResourceDocument::with([
        'files:id,resource_document_id,file_name,file_path,file_size,file_mime,file_type',
        'category:id,category',
        'singleDocumentSingleLearner' => function ($query) use ($data) {
          $query->select(['id', 'resource_document_id', 'status', 'signature'])->where('user_id', $data['learner']->id);
        }
      ])
        ->where('id', $resource_document_id)
        ->first();
      return view('resources.documents.learner.view', $data);
    } else {
      return redirect()->route('learner.resources.documents')->with('error', 'Invalid Document ID.');
    }
  }

  public function learner_document_acknowledge(Request $request)
  {
    $user = Auth::user();
    $request->validate([
      'resource_document_id' => 'required|exists:resource_documents,id',
      'document_accept'      => 'required|in:1', // must be checked
      'signature'            => 'required|string', // base64 data URL
      'learner_id'           => 'nullable|exists:users,id', // optional; use auth if absent
    ], [
      'document_accept.in'   => 'You must accept and acknowledge the documents.',
      'signature.required'   => 'Please provide your digital signature.',
    ]);

    $userId = $request->input('learner_id') ?: $user->id;

    // Decode base64 signature
    $dataUrl = $request->input('signature');
    if (! str_starts_with($dataUrl, 'data:image')) {
      return response()->json(['success' => false, 'message' => 'Invalid signature data.'], 422);
    }
    [$meta, $content] = explode(',', $dataUrl, 2);
    $ext = str_contains($meta, 'image/png') ? 'png' : (str_contains($meta, 'image/jpeg') ? 'jpg' : 'png');
    $binary = base64_decode($content, true);
    if ($binary === false) {
      return response()->json(['success' => false, 'message' => 'Invalid signature encoding.'], 422);
    }

    // Store signature file
    $dir = 'resources/signatures';
    $filename = 'sig_' . $request->resource_document_id . '_' . $userId . '_' . time() . '.' . $ext;
    Storage::disk('public')->put($dir . '/' . $filename, $binary);
    $signaturePath = $dir . '/' . $filename;

    // Upsert learner record
    $entry = ResourceDocumentLearner::firstOrNew([
      'resource_document_id' => $request->resource_document_id,
      'user_id'              => $userId,
    ]);
    $entry->status          = 2;            // 2 = acknowledged
    $entry->document_accept = 1;            // accepted
    $entry->signature       = $signaturePath; // store path
    $entry->save();

    return response()->json([
      'success' => true,
      'message' => 'Acknowledgement submitted successfully.',
      'signature_path' => asset('storage/' . $signaturePath),
    ]);
  }
  /* ================================================
  End:: Learner Section 
  ================================================ */
}
