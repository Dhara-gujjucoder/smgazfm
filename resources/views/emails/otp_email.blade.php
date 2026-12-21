@include('emails.header')


<div style="max-width:500px; margin:auto; background:#ffffff; padding:20px; border-radius:6px;">
    <h2 style="text-align:center; color:#333;">Admin Login OTP</h2>

    <p>Hello,</p>

    <p>Please use the one-time password to access the portal. This OTP is generated for secure authentication.
        {{-- and
        will remain valid for 5 minutes. After expiration, a new OTP must be requested. --}}
    </p>

    <div style="text-align:center; margin:20px 0;">
        <span style="font-size:28px; letter-spacing:5px; font-weight:bold;">
            <strong>{{ $otp }}</strong>
        </span>
    </div>

    <p>This OTP is valid for <strong>5 minutes</strong>. If the OTP expires, please request a new one.</p>
    <p>If you did not request this login, please ignore this email.</p>

    <br>

    <p style="font-size:12px; color:#777;">
        © {{ date('Y') }} {{ config('app.name') }}
    </p>
</div>

@include('emails.footer')
