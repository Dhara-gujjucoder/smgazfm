<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Jobs\SendOtpEmailJob;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function authenticated(Request $request, $user)
    {
        // dump($user->name);
        if (!auth()->user()->hasVerifiedEmail()) {
            return redirect()->route('login')->withErrors(['email' => 'Please verify your email address.']);
        }

        if ($user->status != 1) {
            auth()->logout();
            return redirect()->route('login')->withErrors(['email' => 'Your account is Inactive. Please contact Admin.']);
        }

        // Extend remember me cookie to 30 days if user chose 'remember me'
        if ($request->remember == '1') {
            Auth::login($user, true); // true for remember me
            Cookie::queue(Auth::getRecallerName(), Auth::user()->getRememberToken(), 60 * 24 * 30);
        }

        //skip when ip is  192.168.0.169
        if (request()->ip() == '192.168.0.169' || request()->ip() == '192.168.0.188') {
            return redirect()->intended('/'); // Redirect to intended URL or default
        }
        // Admin OTP (email_otp / id 37): only when email_status = 1.
        // When email_status = 0, keep the authenticated session and skip OTP.
        if (!app()->environment('local') && !$user->hasRole('learner') && get_email_status(37) == 1) {
            // Generate OTP
            $otp = rand(100000, 999999);

            $user->update([
                // 'otp' => Hash::make($otp),
                'otp' => $otp,
                'otp_expires_at' => now()->addMinutes(5),
            ]);

            // Logout for now (important)
            Auth::logout();

            // Send OTP (Email)
            SendOtpEmailJob::dispatch($user->email, $otp, 'login');
            Log::info('OTP email pushed to queue', [
                'email' => $user->email,
                'user_id' => $user->id,
                'queue' => 'default',
                'source' => 'login',
                'queued_at' => now()->toDateTimeString(),
            ]);

            // Store temp session
            session([
                'admin_otp_user_id' => $user->id,
                'remember_me' => $request->remember
            ]);

            return redirect()->route('admin.otp.verify');
        }


        $intendedUrl = session()->get('url.intended');

        // Do anything extra if needed, like logging ref/shared, etc.
        if ($intendedUrl && str_contains($intendedUrl, 'ref=shared') && $user->hasRole('learner')) {
            // Example: mark as shared or set session flag
            session(['shared_course_url' => $intendedUrl]);
            // Redirect to intended URL (default Laravel behavior)
            return redirect()->to($intendedUrl);
        }

        if ($request->has('ref')) {
            session(['ref_source' => $request->query('ref')]);
        }



        if ($user->hasRole('superadmin')) {
            return redirect()->intended('/'); // Redirect to Superadmin dashboard
        }

        // if ($user->hasRole('admin')) { /*  redirect to admin dashboard */
        //     dd(auth()->user()->name . '10');
        //     return redirect()->intended('/admin');
        // }

        if ($user->hasRole('learner')) {
            return redirect()->intended('/learner'); // Redirect to Learner dashboard
        }
        return redirect('/');
    }




    public function sendFailedLoginResponse(Request $request)
    {
        throw ValidationException::withMessages([
            'email' => ['The provided credentials are incorrect. Please try again.'],
        ]);
    }
}
