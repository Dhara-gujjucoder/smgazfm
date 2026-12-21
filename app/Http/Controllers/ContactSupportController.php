<?php

namespace App\Http\Controllers;

use App\Jobs\SendContactSupportEmailJob;
use App\Models\ManagerSplashSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class ContactSupportController extends Controller
{
    public function index()
    {
        if (auth()->check()) {
            return redirect()->route('home');
        }

        return view('auth.contact_support');
    }

    public function store(Request $request)
    {
        if ($request->filled('website')) {
            return response()->json(['success' => false, 'message' => 'Submission failed.'], 422);
        }

        $key = 'contact-support:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json([
                'success' => false,
                'message' => "Too many attempts. Please try again in {$seconds} seconds.",
            ], 429);
        }
        RateLimiter::hit($key, 600);

        $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'string', 'email:rfc,dns', 'max:255'],
            'phone'                 => ['required', 'digits:10'],
            'company'               => ['required', 'string', 'max:255'],
            'description'           => ['required', 'string', 'min:10'],
            'g-recaptcha-response'  => ['required', 'captcha'],
        ], [
            'name.required'                    => 'Name is required.',
            'email.required'                   => 'Email is required.',
            'email.email'                      => 'Please enter a valid email address.',
            'phone.required'                   => 'Phone number is required.',
            'phone.digits'                     => 'Phone number must be exactly 10 digits.',
            'company.required'                 => 'Company is required.',
            'description.required'             => 'Description of issue is required.',
            'description.min'                  => 'Description must be at least 10 characters.',
            'g-recaptcha-response.required'    => 'Please verify that you are not a robot.',
            'g-recaptcha-response.captcha'     => 'reCAPTCHA verification failed. Please try again.',
        ]);

        $recipient = ManagerSplashSetting::getSettings()->contact_support_email;
        if (empty($recipient)) {
            return response()->json([
                'success' => false,
                'message' => 'Support email not configured.',
            ], 422);
        }

        $payload = [
            'name'        => strip_tags(trim($request->name)),
            'email'       => strtolower(trim($request->email)),
            'phone'       => $request->phone,
            'company'     => strip_tags(trim($request->company)),
            'description' => strip_tags(trim($request->description)),
        ];

        SendContactSupportEmailJob::dispatch($recipient, $payload);

        RateLimiter::clear($key);

        return response()->json([
            'success' => true,
            'message' => 'Your message has been sent. We will get back to you soon.',
        ], 200);
    }
}
