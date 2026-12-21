@extends('layouts.login-hub')
@section('content')
<div class="page">
  <div class="page-shade"></div>

  <div class="page-inner container">

    @php
      $splashWelcome = get_splash_welcome_settings();
      $featurePoints = get_splash_welcome_feature_points();
    @endphp

    <div class="welcome-col">
      <div class="brand">
        <a href="{{ route('login')}}"><img src="{{ getCompanylogo(get_general_settings()->company_logo) ?? asset('images/login-hub/logo.png') }}" alt="{{ get_general_settings()->company_name }}"></a>
      </div>

      <h1 class="welcome-title">{!! nl2br(e($splashWelcome->splash_heading ?: 'Welcome to ASARCO Training Hub')) !!}</h1>
      <p class="welcome-lead">{!! nl2br(e($splashWelcome->short_content ?: 'Your centralized platform for training, certifications, safety and compliance.')) !!}</p>
    </div>

    <div class="top-row otp-verify-row">


      <div class="signin-col">
        <div class="signin-card">
          <h2>Verify OTP</h2>
          <p class="signin-sub">Please check your email for the OTP. It is valid for 5 minutes. If it expires, use Resend to request a new one.</p>

          @if (session('status'))
          <div class="alert alert-success" role="alert"><img src="{{ asset('images/login-hub/check-circle-green.svg') }}" alt=""> {{ session('status') }}</div>
          @endif
          @if (request('message'))
          <div class="alert alert-success" role="alert"><img src="{{ asset('images/login-hub/check-circle-green.svg') }}" alt=""> {{ request('message') }}</div>
          @endif

          <form method="POST" action="{{ route('admin.otp.submit') }}" autocomplete="off" class="email-otp-form">
            @csrf
            <label class="field-label">Enter OTP</label>
            <div class="d-flex otp-boxes email-otp-boxes justify-content-between">
              @for ($i = 0; $i < 6; $i++)
                <input type="text" class="form-control otp-input" maxlength="1"
                inputmode="numeric" autocomplete="one-time-code">
                @endfor
            </div>
            <input type="hidden" name="otp" id="otp">
            @error('otp')
            <div class="alert alert-danger mt-3" role="alert">{{ $message }}</div>
            @enderror

            <button type="submit" class="btn-red w-100 mt-3">Verify OTP</button>
          </form>

          <form method="POST" action="{{ route('admin.otp.resend') }}" class="m-0 text-center resend-otp-btn">
            @csrf
            <button type="submit" class="btn mt-3">Resend OTP</button>
          </form>

          <a href="{{ route('login') }}" class="back-link">Back to Sign in</a>
        </div>
      </div>
      <div class="orcls">OR</div>
      <div class="authenticator-col authcls">
        <div class="signin-card authenticator-section">
          <h2>Google Authenticator</h2>
          <p class="signin-sub">Scan the QR code in Google Authenticator, or enter the secret key manually. Use this code as an alternative to the email OTP.</p>
          <div class="authenticator-qrcode">
            <div class="authenticator-qr">
              {!! $totpQrSvg !!}
            </div>
            <div class="key-cls">
              <label class="field-label">Secret Key</label>
              <div class="authenticator-secret">{{ implode(' ', str_split($totpSecret, 4)) }}</div>

              <form method="POST" action="{{ route('admin.otp.totp') }}" autocomplete="off" class="totp-form">
                @csrf
                <label class="field-label">Enter Authenticator OTP</label>
                <div class="d-flex otp-boxes totp-otp-boxes justify-content-between">
                  @for ($i = 0; $i < 6; $i++)
                    <input type="text" class="form-control totp-input" maxlength="1"
                    inputmode="numeric" autocomplete="one-time-code">
                    @endfor
                </div>
                <input type="hidden" name="totp" id="totp">
                @error('totp')
                <div class="alert alert-danger mt-3" role="alert">{{ $message }}</div>
                @enderror

                <button type="submit" class="btn-red w-100 mt-3">Verify Google Authenticator</button>
              </form>
            </div>
          </div>
        </div>
      </div>

    </div>

    <div class="main-card">
      @include('auth.hub.partials.roles-footer', ['section' => 'roles'])
      <div class="card-divider"></div>
      @include('auth.hub.partials.faq-assist')
    </div>

  </div>
</div>

@include('auth.hub.partials.roles-footer', ['section' => 'footer'])
@include('auth.hub.partials.hourly-modal')
@endsection

@section('scripts')
<script>
  $(document).ready(function() {
    function bindOtpInputs(boxSelector, hiddenSelector) {
      const $boxes = $(boxSelector);
      const $hidden = $(hiddenSelector);

      $boxes.on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');

        let otp = '';
        $boxes.each(function() {
          otp += this.value;
        });
        $hidden.val(otp);

        if (this.value && $(this).next(boxSelector).length) {
          $(this).next(boxSelector).focus();
        }
      });

      $boxes.on('keydown', function(e) {
        if (e.key === 'Backspace' && !this.value) {
          $(this).prev(boxSelector).focus();
        }
      });

      $boxes.on('paste', function(e) {
        let pasteData = e.originalEvent.clipboardData.getData('text').replace(/\D/g, '');
        if (pasteData.length === 6) {
          $boxes.each(function(i) {
            $(this).val(pasteData[i] || '');
          });
          $hidden.val(pasteData);
          $boxes.last().focus();
        }
        e.preventDefault();
      });
    }

    bindOtpInputs('.email-otp-boxes .otp-input', '#otp');
    bindOtpInputs('.totp-otp-boxes .totp-input', '#totp');
  });
</script>
@include('auth.hub.partials.hourly-modal-scripts')
@endsection