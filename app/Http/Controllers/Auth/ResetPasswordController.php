<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Foundation\Auth\ResetsPasswords;

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = '/learner';

    public function showResetForm(Request $request)
    {
        $encryptedEmail = $request->query('email');
        $token = $request->route()->parameter('token');
    
        if (!$encryptedEmail) {
            return redirect('/login');
        }

        try {
            $decryptedEmail = Crypt::decryptString($encryptedEmail);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect('/login');
        }

        $userExists = DB::table('password_reset_tokens')->where('email', $decryptedEmail)->exists();

        if ($userExists) {
            return view('auth.passwords.reset')->with(
             ['token' => $token, 'email' => Crypt::decryptString($request->email)]
            );
        } else {
            return redirect('/login');
        }

    }

    protected function rules()
    {
        return [
            'token' => 'required',
            'email' => 'required|email',
            'password' => [
                'required',
                'confirmed',
                'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d@])[A-Za-z\d!#$%^&*()_+\-=\[\]{};:"\\|,.<>\/?]{8,16}$/'
            ],
        ];
    }

    protected function validationErrorMessages()
    {
        return [
            'password.regex' => "Password must be 8-16 characters long, include at least one uppercase letter, one number, one special character, and must not contain '@'.",
        ];
    }

    public function redirectPath()
    {
        return route('login');
    }

    protected function sendResetResponse(Request $request, $response)
    {
        Auth::logout();
        $message = 'Your password has been successfully reset. You can now log in with your new password.';

        return redirect($this->redirectPath())->with('status', $message);
    }
}
