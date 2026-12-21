<?php

namespace App\Http\Controllers;

use App\Jobs\SendOtpEmailJob;
use App\Models\User;
use App\Services\TotpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OtpController extends Controller
{
    public function __construct(private TotpService $totpService)
    {
    }

    /**
     * When email_otp (id 37) is off, finish login without OTP if a pending session exists.
     */
    private function bypassOtpIfDisabled()
    {
        if (get_email_status(37) == 1) {
            return null;
        }

        $user = User::find(session('admin_otp_user_id'));
        $remember = session('remember_me', false);
        session()->forget(['admin_otp_user_id', 'remember_me']);

        if ($user) {
            $user->update([
                'otp' => null,
                'otp_expires_at' => null,
            ]);
            Auth::login($user, (bool) $remember);

            return redirect('/');
        }

        return redirect()->route('login');
    }

    /**
     * Show OTP verification page
     */
    public function show()
    {
        if ($bypass = $this->bypassOtpIfDisabled()) {
            return $bypass;
        }

        // If no OTP session, redirect to login
        if (!session()->has('admin_otp_user_id')) {
            return redirect()->route('login');
        }

        $user = User::find(session('admin_otp_user_id'));

        if (!$user) {
            return redirect()->route('login');
        }

        $totpSecret = $this->totpService->ensureSecret($user);

        return view('auth.admin-otp', [
            'totpSecret' => $totpSecret,
            'totpQrSvg' => $this->totpService->qrCodeSvg($user, $totpSecret),
        ]);
    }

    public function verify(Request $request)
    {
        if ($bypass = $this->bypassOtpIfDisabled()) {
            return $bypass;
        }

        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        $user = User::find(session('admin_otp_user_id'));

        if (
            !$user ||
            now()->gt($user->otp_expires_at) ||
            $request->otp != $user->otp
        ) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP']);
        }

        return $this->completeLogin($user);
    }

    public function verifyTotp(Request $request)
    {
        if ($bypass = $this->bypassOtpIfDisabled()) {
            return $bypass;
        }

        $request->validate(
            ['totp' => 'required|digits:6'],
            ['totp.required' => 'The Authenticator OTP is required.']
        );

        $user = User::find(session('admin_otp_user_id'));

        if (
            !$user ||
            empty($user->google2fa_secret) ||
            !$this->totpService->verify($user->google2fa_secret, $request->totp)
        ) {
            return back()->withErrors(['totp' => 'Invalid authenticator code']);
        }

        return $this->completeLogin($user);
    }

    public function resend()
    {
        if ($bypass = $this->bypassOtpIfDisabled()) {
            return $bypass;
        }

        $user = User::find(session('admin_otp_user_id'));

        if (!$user) {
            return redirect()->route('login');
        }

        $otp = rand(100000, 999999);

        $user->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(5),
        ]);

        // Send OTP (Email)
        SendOtpEmailJob::dispatch($user->email, $otp, 'resend');
        Log::info('OTP email pushed to queue', [
            'email' => $user->email,
            'user_id' => $user->id,
            'queue' => 'default',
            'source' => 'resend',
            'queued_at' => now()->toDateTimeString(),
        ]);

        return back()->with('status', 'A new OTP has been sent. Please check your email.');
    }

    private function completeLogin(User $user)
    {
        $user->update([
            'otp' => null,
            'otp_expires_at' => null,
        ]);

        Auth::login($user, session('remember_me', false));

        session()->forget(['admin_otp_user_id', 'remember_me']);

        return redirect('/');
    }
}
