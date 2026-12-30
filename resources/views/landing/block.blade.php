{{-- One flat block of the sketch in the hero. Expects: $block, $lifted (optional), $formatPrice. --}}
<div @class(['block', 'block-' . $block, 'is-lifted' => $lifted ?? false]) data-block="{{ $block }}">
  @switch($block)
    @case('links')
      <span>{{ __('Portfolio') }}</span><span>{{ __('Shop') }}</span><span>{{ __('Newsletter') }}</span>
      @break
    @case('hours')
      <b>{{ __('Opening hours') }}</b>
      <p><span>{{ __('Mon – Fri') }}</span><span>9:00 – 18:00</span></p>
      <p><span>{{ __('Saturday') }}</span><span>10:00 – 14:00</span></p>
      @break
    @case('menu')
      <b>{{ __('Menu') }}</b>
      <p><span>{{ __('Soup of the day') }}</span><span>{{ $formatPrice(650) }}</span></p>
      <p><span>{{ __('Cake') }}</span><span>{{ $formatPrice(380) }}</span></p>
      @break
    @case('map')
      <svg viewBox="0 0 360 134" preserveAspectRatio="xMidYMid slice"><path d="M-10 96h170L262-6M60-10l154 154M236 74h140"/><path class="pin" d="M236 26a19 19 0 0 0-19 19c0 13.5 19 30 19 30s19-16.5 19-30a19 19 0 0 0-19-19z"/><circle cx="236" cy="45" r="6.5"/></svg>
      @break
    @case('reviews')
      <svg viewBox="0 0 132 24" fill="currentColor">@foreach([0, 27, 54, 81, 108] as $offset)<path transform="translate({{ $offset }} 0)" d="M12 2.5l2.9 6.1 6.6.9-4.8 4.6 1.2 6.6L12 17.5l-5.9 3.2 1.2-6.6L2.5 9.5l6.6-.9z"/>@endforeach</svg>
      <i></i><i></i>
      @break
    @case('form')
      <b>{{ __('Write to me') }}</b>
      <div><i></i><span>{{ __('Send message') }}</span></div>
      @break
    @case('video')
      <svg viewBox="0 0 48 48"><path d="M10 6v36l32-18z"/></svg>
      @break
  @endswitch
</div>
