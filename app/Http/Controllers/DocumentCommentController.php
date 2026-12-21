<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Document;
use Illuminate\Http\Request;
use App\Models\DocumentComment;
use App\Services\SendGridService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use App\Jobs\SendMentionNotification;

class DocumentCommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        $comment = DocumentComment::create([
            'document_id' => $request->document_id,
            'created_by'     => auth()->id(),
            'mentioned_users'     => $request->mentions,
            'comment'     => $request->comment,
        ]);

        $document = Document::find($comment->document_id);
        //send email to mentioned users
        if ($request->mentions) {
            $users = User::whereIn('id', explode(',', $request->mentions))->get();
            $title = $document->share_type == 1 ? $document->course?->title : $document->group?->name;
            foreach ($users as $key => $user) {
                $mail_data[] = [
                    'from_name'  => auth()->user()->name,
                    'to_name' => $user->name,
                    'to' => $user->email,
                    'doc_name' => $document->file_name,
                    'comment' => $comment->comment,
                    'date_time' => Carbon::parse($comment->created_at)->format('d F Y h:i A'),
                    'title' => $title, // If the enrollment was just created, no note needed
                    'share_type' => $document->share_type == 1 ? 'Course' : 'Group', // Type of enrollment is set to Learning Path
                ];
            }
            dispatch(new SendMentionNotification($mail_data));
        
        }
        // sendRoleBasedNotification(
        //     1,
        //     14,
        //     [
        //         'user_name' => auth()->user()->name,
        //         'share_type' => ($document->share_type== 1 ? 'Course' : 'Group'),
        //         'title' => ($document->share_type == 1 ? $document->course?->title : $document->group?->name),
            // dispatch(new SendMentionNotification($mail_data));
        // sendRoleBasedNotification(
        //     1,
        //     14,
        //     [
        //         'user_name' => auth()->user()->name,
        //         'share_type' => ($document->share_type== 1 ? 'Course' : 'Group'),
        //         'title' => ($document->share_type == 1 ? $document->course?->title : $document->group?->name),
        //     ],
        //     'document.index',
        //     [],
        // );

        $comments = DocumentComment::where('document_id', $request->document_id)->get();
        $html = view('document.comments', compact('comments'))->render();

        return response()->json([
            'success' => true,
            'comment' => $html
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function show_last_2(string $document_id)
    {
        //get last 2 comment of document
        $comments = DocumentComment::where('document_id', $document_id)->get();
        $html = view('document.comments', compact('comments'))->render();
        return response()->json([
            'success' => true,
            'comment' => $html
        ]);
    }
}
