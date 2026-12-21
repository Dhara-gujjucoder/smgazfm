@php
  $splashSettings = get_splash_welcome_settings();
@endphp

@if(($section ?? 'all') === 'roles' || ($section ?? 'all') === 'all')
  <div class="row roles g-0">

    <div class="col-12 col-lg-4 role">
      <div class="role-body">
        <span class="role-icon solid-red"><img src="{{ asset('images/login-hub/briefcase.svg') }}" alt=""></span>
        <div class="role-content">
          <h3>{{ $splashSettings->salaried_heading ?: 'Salaried ASARCO Employee' }}</h3>
          <p>{{ $splashSettings->salaried_title ?: 'Sign in using your ASARCO email and password.' }}</p>
          <div class="check-list red-check-icon">
            <ul>
              @if(!empty($splashSettings->salaried_content))
                {!! $splashSettings->salaried_content !!}
              @else
                {{-- <li>Use your corporate email address</li>
                <li>Reset password if needed</li>
                <li>Contact OIS if account not found</li> --}}
              @endif
            </ul>
          </div>
          <a href="#" class="btn-outline red d-block text-center text-decoration-none">Sign In</a>
        </div>
      </div>
    </div>

    <div class="col-12 col-lg-4 role">
      <div class="role-body">
        <span class="role-icon solid-blue"><img src="{{ asset('images/login-hub/users.svg') }}" alt=""></span>
        <div class="role-content">
          <h3>{{ $splashSettings->hourly_heading ?: 'Hourly ASARCO Employee' }}</h3>
          <p>{{ $splashSettings->hourly_title ?: 'Update your email using your Payroll ID to access the system.' }}</p>
          <div class="check-list blue-check-icon">
            <ul>
              @if(!empty($splashSettings->hourly_content))
                {!! $splashSettings->hourly_content !!}
              @else
                {{-- <li>Enter Payroll ID</li>
                <li>Verify your identity</li>
                <li>Set or update email to sign in</li> --}}
              @endif
            </ul>
          </div>
          <button type="button" class="btn-outline blue" data-bs-toggle="modal" data-bs-target="#hourlyEmployeeAccessModal">Update Email / Get Access</button>
        </div>
      </div>
    </div>

    <div class="col-12 col-lg-4 role">
      <div class="role-body">
        <span class="role-icon solid-purple"><img src="{{ asset('images/login-hub/user-plus.svg') }}" alt=""></span>
        <div class="role-content">
          <h3>{{ $splashSettings->external_heading ?: 'External Contractor' }}</h3>
          <p>{{ $splashSettings->external_title ?: 'Create a new account to access the ASARCO system.' }}</p>
          <div class="check-list purple-check-icon">
            <ul>
              @if(!empty($splashSettings->external_content))
                {!! $splashSettings->external_content !!}
              @else
                {{-- <li>Self-enroll in the system</li>
                <li>Complete required information</li>
                <li>Complete Site Specific Training</li> --}}
              @endif
            </ul>
          </div>
          <a href="{{ route('register.index') }}" class="btn-outline purple d-block text-center text-decoration-none">Register Now</a>
        </div>
      </div>
    </div>

  </div>
@endif
@if(($section ?? 'all') === 'footer' || ($section ?? 'all') === 'all')
<footer class="site-footer">
  <div class="footer-inner">
    <span><i class="ti ti-lock"></i>Your security is important to us. This system is for authorized use only.</span>
    <span>&copy; {{ date('Y') }} Grupo México Mining – ASARCO.&nbsp; All rights reserved.</span>
  </div>
</footer>
@endif
