@php
  $helpItems = get_splash_help_signing_in_items();
  $tintClasses = ['tint-red', 'tint-purple'];
@endphp

<div class="help-col">
  <div class="help-card">
    <h3>Need help signing in?</h3>

    @foreach($helpItems as $index => $item)
      @if($index > 0)
        <div class="help-divider"></div>
      @endif

      <div class="help-item">
        <span class="circle-icon {{ $tintClasses[$index % 2] }}">
          <img src="{{ $item->icon ? getCompanylogo($item->icon) : asset('images/login-hub/lock-red.svg') }}" alt="">
        </span>
        <div>
          <h4>{{ $item->title }}</h4>
          {!! $item->content !!}
          @if(!empty($item->link) && !empty($item->link_label))
            <a href="{{ $item->link }}" class="link-red" target="_blank" rel="noopener noreferrer">{{ $item->link_label }} <i class="ti ti-arrow-right"></i></a>
          @endif
        </div>
      </div>
    @endforeach
  </div>
</div>
