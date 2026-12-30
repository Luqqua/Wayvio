<section class="card wv-glance" aria-labelledby="wv-glance">
  <div class="card-header wv-glance-head">
    <h2 class="card-title" id="wv-glance">{{ __('messages.home.overview') }}</h2>
    @if(empty($checklist) || $checklist['completed'])
      <span>{{ $overview['open_count'] > 0 ? __('messages.home.open', ['count' => $overview['open_count']]) : __('messages.home.nothing_open') }}</span>
    @endif
  </div>

  @if(!$isAgency)
    <div class="wv-peek">
      <iframe src="{{ url('/'.($page->littlelink_name ?: $page->id)) }}?studio_preview=1" title="{{ __('messages.home.your_page') }}" loading="lazy" tabindex="-1" aria-hidden="true" inert></iframe>
      <a href="{{ $pageUrl }}" target="_blank" rel="noopener" aria-label="{{ __('messages.View Page') }}"></a>
    </div>
  @endif

  <ul>
    @foreach($overview['rows'] as $row)
      @if($row['key'] === 'plan' && $hasMessages)
        @include('panel.home.messages')
      @endif
      <li>@include('panel.home.row')</li>
    @endforeach
  </ul>
</section>
