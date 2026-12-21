<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Jobs\GeneralCronJob;
use Illuminate\Http\Request;
use App\Models\SupportSetting;
use App\Models\EmailCredSettings;
use App\Services\SendGridService;

class SupportController extends Controller
{
    protected $sendGrid;
    public function __construct(SendGridService $sendGrid)
    {
        $this->sendGrid = $sendGrid;
    }

    public function index()
    {
        $page_title = 'Support';
        $learner = auth()->user();
        $supportSettings = SupportSetting::where('id', 1)->first();
        return view('support.index', compact('page_title', 'learner', 'supportSettings'));
    }

    public function SendSupportEmail(Request $request)
    {
        // dd($request->all());
        $data = [
            'name' => auth()->user()->name,
            'email' => auth()->user()->email,
            'support_subject' =>  $request->input('subject'),
            'support_description' => $request->input('description'),
            'date' => Carbon::now()->format('d F Y'),
        ];
        //Send email to admin
        $support_emails = SupportSetting::pluck('support_emails')->first();
        $recipients = array_filter(array_map('trim', explode(',', $support_emails)));
        $subject = str_replace('[support_subject]', $data['support_subject'], getemailnotification(12)->email_subject);
        $htmlContent = view('emails.support_to_admin', ['data' => $data])->render();
        if (getemailnotification(11)->email_status == 1) {
            foreach ($recipients as $to) {
                GeneralCronJob::dispatch($to, $subject, $htmlContent);
            }
        }

        //Send email to user
        $to = auth()->user()->email;
        $subject = str_replace('[support_subject]', $data['support_subject'], getemailnotification(11)->email_subject);
        $htmlContent = view('emails.support_to_user', ['data' => $data])->render();

        if (getemailnotification(11)->email_status == 1) {
            GeneralCronJob::dispatch($to, $subject, $htmlContent);
        }else{
           return response()->json(['success' => false, 'message' => 'Note: Email notifications are temporarily disabled.']);
        }

        if (getemailnotification(11)->email_status == 1) {
            return response()->json(['success' => true, 'message' => 'Support request sent successfully.']);
        } else {
            return response()->json(['success' => false, 'message' => '']);
        }
    }
}
