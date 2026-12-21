<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\RequestTraining;
use Illuminate\Support\Facades\Mail;
use App\Models\RequestTrainingSetting;
use App\Jobs\GeneralCronJob;

class RequestTrainingController extends Controller
{
    public function index()
    {
        $data['page_title'] = 'Request Training';
        $data['learner'] = auth()->user();
        $data['request_training'] = RequestTrainingSetting::where('id', 1)->first();
        return view('request_training.index', $data);
    }



    public function SendRequestTrainingEmail(Request $request)
    {
        $name = auth()->user()->name;
        $roles = auth()->user()->roles->pluck('title')->implode(', ');

        $data = [
            'name' => auth()->user()->name,
            'email' => auth()->user()->email,
            'request_for' => $request->input('request_for'),
            'subject' => $request->input('subject'),
            'description' => $request->input('description'),
            'request_type' => $request->input('request_type'),
            'sender_name' => $name,
            'sender_role' => $roles,
            'date' => Carbon::now()->format('d F Y'),
        ];

        /* $toEmail = [
             'bhavikg.gc@gmail.com',
              'Chauhansunilb@gmail.com'
         ];
          request_training_email
            Mail::send('emails.request_training', ['data' => $data], function ($message) use ($data, $toEmail) {
            Mail::send('emails.request_training_email', ['data' => $data], function ($message) use ($data, $toEmail) {
            $message->to($toEmail)
                 ->subject($data['subject'])
                 ->replyTo($data['email'], $data['name']);
            });*/

        //Send email to admin
        $support_emails = RequestTrainingSetting::pluck('support_emails')->first();
        $recipients = array_filter(array_map('trim', explode(',', $support_emails)));
        $subject1 = str_replace('[subject]', $data['subject'], getemailnotification(30)->email_subject);
        $subject = $subject1 . '-' . $data['request_type'];

        $htmlContent = view('emails.request_training_email', ['data' => $data])->render();

        if (getemailnotification(30)->email_status == 1) {
            foreach ($recipients as $to) {
                GeneralCronJob::dispatch($to, $subject, $htmlContent);
            }

            return response()->json(['success' => true, 'message' => 'Request Training sent successfully.']);
        } else {
            return response()->json(['success' => false, 'message' => 'Note: Email notifications are temporarily disabled.']);
        }

        return response()->json(['success' => true, 'message' => 'Request Training sent successfully.']);
    }




    // public function SendRequestTrainingEmail(Request $request)
    // {
    //     // dd($request->all());
    //     // $data = [
    //     //     'name' => auth()->user()->name,
    //     //     'email' => auth()->user()->email,
    //     //     'support_subject' =>  $request->input('subject'),
    //     //     'support_description' => $request->input('description'),
    //     //     'date' => Carbon::now()->format('d F Y'),
    //     // ];
    //     // //Send email to admin
    //     // $support_emails = SupportSetting::pluck('support_emails')->first();
    //     // $recipients = array_filter(array_map('trim', explode(',', $support_emails)));
    //     // $subject = str_replace('[support_subject]', $data['support_subject'], getemailnotification(12)->email_subject);
    //     // $htmlContent = view('emails.support_to_admin', ['data' => $data])->render();
    //     // if (getemailnotification(11)->email_status == 1) {
    //     //     foreach ($recipients as $to) {
    //     //         GeneralCronJob::dispatch($to, $subject, $htmlContent);
    //     //     }
    //     // }

    //     //Send email to user
    //     // $to = auth()->user()->email;
    //     // $subject = str_replace('[support_subject]', $data['support_subject'], getemailnotification(11)->email_subject);
    //     // $htmlContent = view('emails.support_to_user', ['data' => $data])->render();

    //     // if (getemailnotification(11)->email_status == 1) {
    //     //     GeneralCronJob::dispatch($to, $subject, $htmlContent);
    //     // } else {
    //     //     return response()->json(['success' => false, 'message' => 'Note: Email notifications are temporarily disabled.']);
    //     // }

    //     // if (getemailnotification(11)->email_status == 1) {
    //     //     return response()->json(['success' => true, 'message' => 'Support request sent successfully.']);
    //     // } else {
    //     //     return response()->json(['success' => false, 'message' => '']);
    //     // }
    // }
}
