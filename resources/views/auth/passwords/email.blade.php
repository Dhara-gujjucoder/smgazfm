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
          <p class="signin-sub">Enter your email to receive a password reset link.</p>

          @if (session('status'))
            <div class="alert alert-success" role="alert"><img src="{{ asset('images/login-hub/check-circle-green.svg') }}" alt=""> {{ session('status') }}</div>
          @endif

          <form method="POST" action="{{ route('password.email') }}" autocomplete="off">
            @csrf

            <label class="field-label" for="email">Email</label>
            <div class="field">
              <i class="ti ti-mail field-icon"></i>
              <input id="email" type="text" name="email" value="{{ old('email') }}"
                placeholder="Enter your Copper Core Email" class="@error('email') is-invalid @enderror" autocomplete="email" autofocus>
            </div>
            <strong class="invalid-feedback validation-msg" id="email-msg">@error('email'){{ $message }}@enderror</strong>
            @if (!empty($errorMessage))
              <div class="alert alert-danger" role="alert">{{ $errorMessage }}</div>
            @endif

            <button type="submit" class="btn-red w-100" id="submit">Send Password Reset Link</button>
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
let isSubmitting = false;

$('#submit').on('click', function (e) {
    if (isSubmitting) {
        e.preventDefault();
        return;
    }

    let email = $('#email').val().trim();
    let hasError = false;

    $('.validation-msg').text('');
    $('#email').removeClass('is-invalid');

    if (email === '') {
        $('#email-msg').text('The Email field is required');
        $('#email').addClass('is-invalid');
        hasError = true;
    } else if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email)) {
        $('#email-msg').text('Please enter a valid Email');
        $('#email').addClass('is-invalid');
        hasError = true;
    }

    if (hasError) {
        e.preventDefault();
        return;
    }

    isSubmitting = true;
    setTimeout(() => $(this).prop('disabled', true), 0);
});

$('#email').on('input', function () {
    $(this).removeClass('is-invalid');
    $('#' + this.id + '-msg').text('');
});
</script>
@include('auth.hub.partials.hourly-modal-scripts')
@endsection
