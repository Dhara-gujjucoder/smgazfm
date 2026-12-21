<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Jobs\RegisterUserJob;
use App\Services\SendGridService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    protected $sendGrid;
    public function __construct(SendGridService $sendGrid)
    {
        $this->sendGrid = $sendGrid;
    }
    public function index()
    {
        if (auth()->check()) {
            return redirect()->route('home');
        }

        $companies = Company::where('status', 1)->where('verify', 1)->orderBy('name')->get();
        return view('auth.register', compact('companies'));
    }

    public function store(Request $request)
    {
        // Honeypot: reject if bot filled the hidden field
        if ($request->filled('website')) {
            return response()->json(['success' => false, 'message' => 'Registration failed.'], 422);
        }

        // Rate limit: max 5 registration attempts per IP per 10 minutes
        $key = 'register:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json([
                'success' => false,
                'message' => "Too many registration attempts. Please try again in {$seconds} seconds.",
            ], 429);
        }
        RateLimiter::hit($key, 600);

        $request->validate([
            'first_name'          => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s\-\']+$/u'],
            'last_name'           => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s\-\']+$/u'],
            'email'               => ['required', 'string', 'email:rfc,dns', 'max:255', 'unique:users,email'],
            'phone'               => ['nullable', 'digits:10'],
            'password'            => ['required', 'string', 'confirmed',
                Password::min(8)->max(16)->mixedCase()->numbers()->symbols()->uncompromised(),
            ],
            'company_id'          => ['nullable', 'integer', 'exists:companies,id'],
            'company_name'        => ['nullable', 'string', 'max:255'],
            'g-recaptcha-response'=> ['required', 'captcha'],
        ], [
            'first_name.regex'            => 'First name may only contain letters, spaces, hyphens and apostrophes.',
            'last_name.regex'             => 'Last name may only contain letters, spaces, hyphens and apostrophes.',
            'email.email'                 => 'Please enter a valid email address.',
            'email.unique'                => 'This email is already registered.',
            'phone.digits'                => 'Phone number must be exactly 10 digits.',
            'g-recaptcha-response.required' => 'Please verify that you are not a robot.',
            'g-recaptcha-response.captcha'  => 'reCAPTCHA verification failed. Please try again.',
        ]);

        $user = User::create([
            'first_name'        => strip_tags(trim($request->first_name)),
            'last_name'         => strip_tags(trim($request->last_name)),
            'name'              => strip_tags(trim($request->first_name . ' ' . $request->last_name)),
            'email'             => strtolower(trim($request->email)),
            'phone'             => $request->phone,
            'password'          => Hash::make($request->password),
            'status'            => 2,
            'learner_type'      => 0,
            'email_verified_at' => null,
            'created_by'        => 0,
        ]);
        $user->assignRole('learner');

        if ($request->company_id) {
            $user->update(['company_id' => $request->company_id]);
        } elseif ($request->filled('company_name')) {
            $companyName = strip_tags(trim($request->company_name));
            $company = Company::firstOrCreate(
                ['name' => $companyName],
                ['status' => 1, 'verify' => 0]
            );
            $user->update(['company_id' => $company->id]);
        }

        RegisterUserJob::dispatch($user);

        // Clear rate limit on successful registration
        RateLimiter::clear($key);

        return response()->json(['success' => true, 'message' => 'Your account is ready! Check your email to complete verification.'], 200);
    }




    public function checkEmail(Request $request)
    {
        $query = User::where('email', $request->email);

        if ($request->filled('user_id')) {
            $query->where('id', '!=', $request->user_id);
        } elseif ($request->filled('learner_id')) { //The learner_id is used for checking email in the learner module
            $query->where('id', '!=', $request->learner_id);
        }
        $emailExists = $query->exists();

        return response()->json(!$emailExists); // `true` if available, `false` if taken
    }
}
