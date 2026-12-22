@extends('layouts.login-hub')
@section('content')
<div class="page">
  <div class="page-shade"></div>

  <div class="page-inner container">

    <div class="top-row">

      @include('auth.hub.partials.welcome')

      <div class="signin-col">
        <div class="signin-card">
          <h2>Reset Password</h2>
          <p class="signin-sub">Choose a new password for your account.</p>

          @if (session('status'))
            <div class="alert alert-success" role="alert"><img src="{{ asset('images/login-hub/check-circle-green.svg') }}" alt=""> {{ session('status') }}</div>
          @endif

          <form method="POST" action="{{ route('password.update') }}" autocomplete="off">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input id="email" type="hidden" name="email" value="{{ $email ?? old('email') }}">

            <label class="field-label" for="password">Password</label>
            <div class="field">
              <i class="ti ti-lock field-icon"></i>
              <input id="password" type="password" name="password" placeholder="Enter password"
                class="@error('password') is-invalid @enderror" autocomplete="new-password">
            </div>
            <strong class="invalid-feedback validation-msg" id="password-msg"></strong>
            @error('password')
              <div class="alert alert-danger" role="alert">{{ $message }}</div>
            @enderror

            <label class="field-label" for="password-confirm">Confirm Password</label>
            <div class="field">
              <i class="ti ti-lock field-icon"></i>
              <input id="password-confirm" type="password" name="password_confirmation"
                placeholder="Confirm password" autocomplete="new-password">
            </div>
            <strong class="invalid-feedback validation-msg" id="password-confirm-msg"></strong>

            <button type="submit" class="btn-red w-100" id="submit">Reset Password</button>
          </form>

          <a href="{{ route('login') }}" class="back-link">Back to Sign in</a>
        </div>
      </div>

      <div class="employee-communication-sec">
        @include('auth.hub.partials.help-card')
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
$('#submit').on('click', function (e) {
    let password = $('#password').val().trim();
    let confirmPassword = $('#password-confirm').val().trim();
    let hasError = false;

    $('.validation-msg').text('');
    $('#password, #password-confirm').removeClass('is-invalid');

    if (password === '') {
        $('#password-msg').text('The Password field is required');
        $('#password').addClass('is-invalid');
        hasError = true;
    } else if (!(password.length >= 8 && password.length <= 16 &&
        /[A-Z]/.test(password) &&
        /\d/.test(password) &&
        /[^A-Za-z\d]/.test(password) &&
        !/@/.test(password))) {
        $('#password-msg').text('Password must be 8-16 characters long, have at least one uppercase letter, one number, one special character, and must not contain "@".');
        $('#password').addClass('is-invalid');
        hasError = true;
    }

    if (confirmPassword === '') {
        $('#password-confirm-msg').text('The Confirm Password field is required');
        $('#password-confirm').addClass('is-invalid');
        hasError = true;
    } else if (password !== confirmPassword) {
        $('#password-confirm-msg').text('Passwords do not match');
        $('#password-confirm').addClass('is-invalid');
        hasError = true;
    }

    if (hasError) {
        e.preventDefault();
    }
});

$('#password, #password-confirm').on('input', function () {
    $(this).removeClass('is-invalid');
    $('#' + this.id + '-msg').text('');
});
</script>
@include('auth.hub.partials.hourly-modal-scripts')
@endsection
