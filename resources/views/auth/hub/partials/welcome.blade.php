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
  <span class="red-rule"></span>

  <ul class="feature-list">
    @foreach($featurePoints as $point)
      <li>
        <img src="{{ $point->icon ? getCompanylogo($point->icon) : asset('images/login-hub/school.svg') }}" alt="">
        <span>{{ $point->icon_title }}</span>
      </li>
    @endforeach
  </ul>
</div>
