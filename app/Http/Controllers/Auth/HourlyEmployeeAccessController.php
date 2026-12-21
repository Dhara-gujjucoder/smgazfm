<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Jobs\HourlyEmployeeVerificationJob;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class HourlyEmployeeAccessController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function store(Request $request)
    {
        $key = 'hourly-employee-access:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return response()->json([
                'success' => false,
                'message' => "Too many attempts. Please try again in {$seconds} seconds.",
            ], 429);
        }
        RateLimiter::hit($key, 600);

        $request->validate([
            'payroll_id' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email:rfc,dns', 'max:255'],
        ], [
            'email.email' => 'Please enter a valid email address.',
        ]);

        $user = User::where('learner_type', 2)
            ->where('payroll_id', $request->payroll_id)
            ->whereRaw('LOWER(last_name) = ?', [strtolower(trim($request->last_name))])
            ->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'form' => 'Current information doesn\'t match our records.',
            ]);
        }

        $email = strtolower(trim($request->email));

        $request->validate([
            'email' => [
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ], [
            'email.unique' => 'This email is already registered.',
        ]);

        $user->email = $email;
        $user->email_verified_at = null;
        $user->save();

        HourlyEmployeeVerificationJob::dispatch($user);

        RateLimiter::clear($key);

        $message = 'Check your email to verify your address and continue.';
        session()->flash('status', $message);

        return response()->json([
            'success' => true,
            'message' => $message,
        ], 200);
    }
}
