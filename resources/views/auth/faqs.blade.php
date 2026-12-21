@extends('layouts.login-hub')
@section('content')
<div class="page faqs-page">
  <div class="page-shade"></div>

  <div class="page-inner container">

    <div class="brand">
      <a href="{{ route('login') }}">
        <img src="{{ getCompanylogo(get_general_settings()->company_logo) ?? asset('images/login-hub/logo.png') }}"
          alt="{{ get_general_settings()->company_name }}">
      </a>
    </div>

    <div class="faqs-intro faqs-manage">
      <h1 class="welcome-title">Questions About<br>Access or Training?</h1>
      <p class="welcome-lead">Browse quick answers for sign-in, class schedules, account access, and common training support questions.</p>
      <span class="red-rule"></span>
    </div>

    <div class="main-card faqs-card faqs-manage">
      <h3 class="section-title">Frequently Asked Questions</h3>
      <span class="red-rule small"></span>

      <div class="accordion faq" id="faq-all">
        @forelse($faqs as $index => $faq)
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-item-{{ $index + 1 }}">{{ $faq->title }}</button>
            </h2>
            <div id="faq-item-{{ $index + 1 }}" class="accordion-collapse collapse" data-bs-parent="#faq-all">
              <div class="accordion-body">{!! $faq->content !!}</div>
            </div>
          </div>
        @empty
          <p class="text-muted mb-0">No FAQs available at this time.</p>
        @endforelse
      </div>

      <a href="{{ route('login') }}" class="link-red view-all"><i class="ti ti-arrow-left"></i> Back to Sign In</a>
    </div>

  </div>
</div>
@include('auth.hub.partials.roles-footer', ['section' => 'footer'])
@endsection
