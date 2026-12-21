@php
  $hubFaqs = \App\Models\Faq::where('status', 1)
    ->orderBy('sort_order')
    ->orderBy('id')
    ->limit(4)
    ->get();
  $quickLinks = get_splash_quick_links();
  $splashSettings = get_splash_welcome_settings();
@endphp

<div class="row bottom g-4">

  <div class="col-12 col-lg-5">
    <h3 class="section-title">Frequently Asked Questions</h3>
    <span class="red-rule small"></span>

    <div class="accordion faq" id="faq">
      @forelse($hubFaqs as $index => $faq)
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f{{ $index + 1 }}">{{ $faq->title }}</button>
          </h2>
          <div id="f{{ $index + 1 }}" class="accordion-collapse collapse" data-bs-parent="#faq">
            <div class="accordion-body">{!! $faq->content !!}</div>
          </div>
        </div>
      @empty
        <p class="text-muted mb-0">No FAQs available at this time.</p>
      @endforelse
    </div>

    <a href="{{ route('faqs.index') }}" class="link-red view-all">View all FAQs <i class="ti ti-arrow-right"></i></a>
  </div>

  <div class="col-12 col-md-6 col-lg-4">
    <h3 class="section-title">Quick Links</h3>
    <span class="red-rule small"></span>
    <ul class="quick-links">
      @foreach($quickLinks as $item)
        <li>
          <a href="{{ $item->link }}" target="_blank" rel="noopener noreferrer">
            <img src="{{ $item->icon ? getCompanylogo($item->icon) : asset('images/login-hub/school.svg') }}" alt="">
            <span>{{ $item->title }}</span>
            <i class="ti ti-chevron-right chev"></i>
          </a>
        </li>
      @endforeach
    </ul>
  </div>

  <div class="col-12 col-md-6 col-lg-3">
    <div class="assist-card">
      <h3>Need assistance?</h3>
      <div class="assist-body">
        <span class="circle-icon tint-red"><i class="ti ti-headset"></i></span>
        <p>{{ $splashSettings->assistance_title ?: 'Contact our support team for assistance.' }}</p>
      </div>
      @if(!empty($splashSettings->contact_support_email) || !empty($splashSettings->assistance_email))
        @php
          $contactEmail = $splashSettings->contact_support_email ?: $splashSettings->assistance_email;
        @endphp
        <a href="mailto:{{ $contactEmail }}" class="assist-mail">{{ $contactEmail }}</a>
        <a href="mailto:{{ $contactEmail }}" class="btn-red w-100 d-block text-center text-decoration-none">Contact Support</a>
      @else
        <a href="#" class="assist-mail">support@smgazfm.com</a>
        <a href="#" class="btn-red w-100 d-block text-center text-decoration-none">Contact Support</a>
      @endif
    </div>
  </div>

</div>
