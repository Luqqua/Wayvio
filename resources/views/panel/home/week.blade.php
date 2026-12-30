{{-- The last seven days: still loading, not available, nothing published, no visits, or the numbers. --}}
<section class="card wv-week" data-wv-part="week" aria-labelledby="wv-week" @if($isWaiting && $hasPublishedPage) aria-busy="true" @endif>
  <div class="card-header wv-glance-head">
    <h2 class="card-title" id="wv-week" tabindex="-1">{{ $isAgency ? __('messages.home.week_all_hubs') : __('messages.home.week') }}</h2>
    @if(!$isAgency && $hasPublishedPage)
      <a href="{{ route('analytics.dashboard') }}">{{ __('Analytics') }}</a>
    @endif
  </div>

  @if(!$hasPublishedPage && ($week === null || $week['is_empty']))
    <div class="wv-week-empty">
      <strong>{{ __('messages.home.no_numbers') }}</strong>
      <p>{{ $isAgency ? __('messages.home.no_numbers_agency') : __('messages.home.no_numbers_text') }}</p>
    </div>
  @elseif($isWaiting)
    <dl class="wv-figures">
      @foreach(['views', 'clicks', 'click_rate'] as $figure)
        <div>
          <dt>{{ __('messages.home.'.$figure) }}</dt>
          <dd><span class="wv-wait"></span></dd>
          <dd class="wv-figure-note">&nbsp;</dd>
        </div>
      @endforeach
    </dl>
    <span class="wv-wait is-plot"></span>
  @elseif($week === null)
    <div class="wv-week-empty">
      <strong>{{ $messagesMissing ? __('messages.home.unavailable_with_messages') : __('messages.home.unavailable') }}</strong>
      <p>{{ $isAgency ? __('messages.home.unavailable_agency') : __('messages.home.unavailable_text') }}</p>
      <a class="btn btn-outline-secondary" href="{{ route('panelIndex') }}">{{ __('messages.home.retry') }}</a>
    </div>
  @elseif($week['is_empty'])
    <div class="wv-week-empty">
      <strong>{{ __('messages.home.no_views') }}</strong>
      <p>{{ $isAgency ? __('messages.home.no_views_agency') : __('messages.home.no_views_text') }}</p>
      @if(!$isAgency)
        <div class="d-flex flex-wrap gap-2">
          <button type="button" class="btn btn-outline-secondary share-button" data-share="{{ $pageUrl }}">{{ __('messages.onboarding.share_link') }}</button>
          <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">{{ __('messages.QR Code') }}</button>
        </div>
      @endif
    </div>
  @else
    <dl class="wv-figures">
      @foreach($week['figures'] as [$figureLabel, $figureValue, $figureNote])
        <div>
          <dt>{{ $figureLabel }}</dt>
          <dd>{{ $figureValue }}</dd>
          <dd class="wv-figure-note">{!! $figureNote === '' ? '&nbsp;' : e($figureNote) !!}</dd>
        </div>
      @endforeach
    </dl>
    @include('panel.home.chart', ['chart' => $week['chart']])
  @endif
</section>
