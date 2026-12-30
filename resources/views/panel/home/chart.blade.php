{{-- Drawn on the server from DashboardWeek::chart(), positions in percent. --}}
<figure class="wv-line">
  <figcaption class="wv-line-legend">
    <span>{{ __('messages.home.views') }}</span>
    @if($chart['has_before'])
      <span class="is-before">{{ __('messages.home.last_week') }}</span>
    @endif
  </figcaption>
  <div class="wv-line-plot{{ $chart['is_large'] ? ' is-large' : '' }}" data-wv-days tabindex="0" role="group" aria-label="{{ __('messages.home.chart_label') }}">
    @foreach($chart['ticks'] as [$tickTop, $tickLabel])
      @if(!$loop->last)
        <span class="wv-line-rule" style="top:{{ $tickTop }}%"></span>
      @endif
      <span class="wv-line-tick" style="top:{{ $tickTop }}%" aria-hidden="true">{{ $tickLabel }}</span>
    @endforeach
    <svg viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
      @if($chart['has_before'])
        <path class="is-before" d="{{ $chart['path_before'] }}"/>
      @endif
      <path class="is-area" d="{{ $chart['path_area'] }}"/>
      <path d="{{ $chart['path_complete'] }}"/>
      <path class="is-running" d="{{ $chart['path_today'] }}"/>
    </svg>
    @foreach($chart['days'] as $day)
      <div class="wv-line-day" style="left:{{ $day['left'] }}%" aria-hidden="true">
        <i class="wv-line-dot" style="bottom:calc(1.75rem + (100% - 1.75rem) * {{ $day['height'] }})"></i>
        <span>{{ $day['name'] }}</span>
        <div class="wv-chart-tip">
          <strong>{{ \App\Services\Dashboard\DashboardWeek::number($day['views']) }}</strong> {{ trans_choice('messages.home.views_word', $day['views']) }}{{ $day['is_today'] ? ' '.__('messages.home.so_far') : '' }}
          <span>{{ trans_choice('messages.home.clicks_count', $day['clicks'], ['count' => \App\Services\Dashboard\DashboardWeek::number($day['clicks'])]) }}</span>
          @if($day['before'] !== null)
            <span>{{ __('messages.home.last_week') }}: {{ \App\Services\Dashboard\DashboardWeek::number($day['before']) }}</span>
          @endif
        </div>
      </div>
    @endforeach
  </div>
  <span class="visually-hidden" role="status"></span>
  <table class="visually-hidden">
    <caption>{{ __('messages.home.views_per_day') }}</caption>
    <tr>
      <th scope="col">{{ __('messages.home.day') }}</th>
      <th scope="col">{{ __('messages.home.views') }}</th>
      <th scope="col">{{ __('messages.home.clicks') }}</th>
      @if($chart['has_before'])
        <th scope="col">{{ __('messages.home.last_week') }}</th>
      @endif
    </tr>
    @foreach($chart['days'] as $day)
      <tr>
        <th scope="row">{{ $day['name'] }}</th>
        <td>{{ $day['views'] }}</td>
        <td>{{ $day['clicks'] }}</td>
        @if($chart['has_before'])
          <td>{{ $day['before'] }}</td>
        @endif
      </tr>
    @endforeach
  </table>
</figure>
