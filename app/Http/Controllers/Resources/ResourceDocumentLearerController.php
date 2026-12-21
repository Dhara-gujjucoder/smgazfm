<?php

namespace App\Http\Controllers\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\ResourceCategory;
use App\Models\ResourceDocument;
use App\Services\SendGridService;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;
use App\Models\ResourceDocumentLearner;
use Illuminate\Support\Facades\Storage;
use App\Jobs\Resource\DocumentReadEmailJob;
use App\Jobs\Resource\DocumentAcknowledgeEmailJob;

class ResourceDocumentLearerController extends Controller
{

  /* ================================================
  Start:: Learner Section 
  ================================================ */
  public function learner_documents(Request $request)
  {
    //echo "<pre>";print_r($request->all());die;
    $data['page_title'] = 'Documents';
    $data['learner'] = User::where('id', auth()->user()->id)->first();
    $resourceIds = ResourceDocument::whereRaw("FIND_IN_SET(?, learner_type)", $data['learner']->learner_type)->where('status', 1)->pluck('id')->toArray();
    $data['count'] = ResourceDocumentLearner::select('id')->where('user_id', $data['learner']->id)->whereIn('resource_document_id', $resourceIds);
    $data['read'] = (clone $data['count'])->where('status', 1)->count();
    $data['acknowledge'] = (clone $data['count'])->where('status', 2)->count();
    $data['total_documents'] = ResourceDocument::whereRaw("FIND_IN_SET(?, learner_type)", $data['learner']->learner_type)->where('status', 1)->count();
    $data['unread'] = $data['total_documents'] - ($data['read'] + $data['acknowledge']);

    $data['categories'] = ResourceCategory::where('status', 1)->get();
    $data['documents'] = ResourceDocument::select('id', 'resource_category_id', 'learner_type', 'doc_title', 'user_id', 'status', 'published_at')->with([
      'files:id,resource_document_id,file_name,file_path,file_size,file_mime,file_type',
      'category:id,category',
      'singleDocumentSingleLearner' => function ($query) use ($data) {
        $query->select(['id', 'resource_document_id', 'status'])->where('user_id', $data['learner']->id);
      }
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
        /* Either document status 1 or document learner status is acknowledged */
        $query->where('status', 1)->orWhereHas('singleDocumentSingleLearner', function ($q) use ($data) {
          $q->where('user_id', $data['learner']->id)->where('status', 2);
        })
          ->orWhereHas('singleDocumentSingleLearner', function ($q) use ($data) {
            $q->where('user_id', $data['learner']->id)->where('status', 1);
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
    $documentData = ResourceDocument::where('id', $resource_document_id)->first();


    /* If Document is in draft */
    // if ($documentData->status == 0) {
    //   return redirect()->route('learner.resources.documents.index')->with('error', 'This document is inactive.');
    // }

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

        /***** Email sending *****/
        $data1 = [
          'user_name' => $data['learner']->name,
          'document_name' => $documentData->doc_title,
          'login_user_email' => auth()->user()->email,
          'login_user_name' => $data['learner']->name,
          'login_user_id' => $data['learner']->id,
          'route' => 'resources.documents.view:' . $resource_document_id,
        ];

        if (getemailnotification(21)->email_status == 1) {
          DocumentReadEmailJob::dispatch($data1);
        }
        /* End */
      }

      $data['document'] = ResourceDocument::select('id', 'resource_category_id', 'learner_type', 'doc_title', 'user_id', 'status', 'published_at')->with([
        'files:id,resource_document_id,file_name,file_path,file_size,file_mime,file_type',
        'category:id,category',
        'singleDocumentSingleLearner' => function ($query) use ($data) {
          $query->select(['id', 'resource_document_id', 'status', 'signature'])->where('user_id', $data['learner']->id);
        },
        'documentCreatedBy:id,name'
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
      'document_accept'      => 'required|in:1',   // must be checked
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



    $data['learner'] = User::where('id', $userId)->first();
    $documentData = ResourceDocument::where('id', $entry->resource_document_id)->first();

    /***** Email sending *****/
    $data = [
      'user_name' => $data['learner']->name,
      'document_name' => $documentData->doc_title,
      'login_user_email' => auth()->user()->email,
      'login_user_name' => $data['learner']->name,
      'login_user_id' => $data['learner']->id,
      'route' => 'resources.documents.view:' . $entry->resource_document_id,
    ];

    if (getemailnotification(22)->email_status == 1) {
      DocumentAcknowledgeEmailJob::dispatch($data);
    }
    /* End */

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
