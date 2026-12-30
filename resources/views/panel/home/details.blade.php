{{-- What works: the hubs of an agency side by side, or the links and sources of a single page. Nothing to show without visits. --}}
<div class="wv-home-wide" data-wv-part="details">
  @if($isWaiting && $hasPublishedPage)
    <div class="{{ $isAgency || $overview['is_free'] ? '' : 'wv-panel-grid' }}">
      @foreach($isAgency ? ['compare'] : ($overview['is_free'] ? ['top_links'] : ['top_links', 'sources']) as $title)
        <section class="card" aria-busy="true">
          <div class="card-header wv-glance-head"><h2 class="card-title">{{ __('messages.home.'.$title) }}</h2><span>{{ __('messages.home.week') }}</span></div>
          <span class="wv-wait is-plot"></span>
        </section>
      @endforeach
    </div>
  @elseif($week !== null && !$week['is_empty'] && $isAgency)
    <section class="card" aria-labelledby="wv-compare">
      <div class="card-header wv-glance-head"><h2 class="card-title" id="wv-compare">{{ __('messages.home.compare') }}</h2><span>{{ __('messages.home.week') }}</span></div>
      <table class="table wv-ranking wv-compare" aria-labelledby="wv-compare">
        <thead>
          <tr>
            <th scope="col">{{ __('messages.home.hub') }}</th>
            <th scope="col" class="is-number">{{ __('messages.home.views') }}</th>
            <th scope="col" class="is-number is-extra">{{ __('messages.home.to_last_week') }}</th>
            <th scope="col" class="is-number">{{ __('messages.home.clicks') }}</th>
            <th scope="col" class="is-number is-extra">{{ __('messages.home.click_rate') }}</th>
          </tr>
        </thead>
        <tbody>
          @foreach($week['hubs']['rows'] as $hub)
            <tr @if($loop->index >= 10) hidden @endif>
              <th scope="row"><a href="{{ $hub['url'] }}">{{ $hub['name'] }}</a><span class="wv-bar" style="width:{{ $hub['bar'] }}%"></span></th>
              <td class="is-number">{{ $hub['views'] }}</td>
              <td class="is-number is-extra">{{ $hub['change'] }}</td>
              <td class="is-number">{{ $hub['clicks'] }}</td>
              <td class="is-number is-extra">{{ $hub['rate'] }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
      @include('panel.home.more', ['shown' => 10, 'total' => $week['hubs']['total'], 'topic' => __('messages.home.compare')])
    </section>
  @elseif($week !== null && !$week['is_empty'])
    <div class="{{ $week['sources'] === null ? '' : 'wv-panel-grid' }}">
      @include('panel.home.ranking', ['id' => 'wv-top-links', 'title' => __('messages.home.top_links'), 'nameLabel' => __('messages.home.link'), 'valueLabel' => __('messages.home.clicks'), 'rows' => $week['links'], 'emptyText' => __('messages.home.no_clicks'), 'showsPlans' => $overview['is_free'] && !$overview['payment_open']])
      @if($week['sources'] !== null)
        @include('panel.home.ranking', ['id' => 'wv-sources', 'title' => __('messages.home.sources'), 'nameLabel' => __('messages.home.source'), 'valueLabel' => __('messages.home.views'), 'rows' => $week['sources'], 'emptyText' => __('messages.home.no_sources'), 'showsPlans' => false])
      @endif
    </div>
  @endif
</div>
