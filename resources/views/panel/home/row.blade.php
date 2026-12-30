{{-- One topic of the overview: a link for a single page, for an agency the topic with the hubs it is about. --}}
@if($row['url'])
  <a class="wv-row-link" href="{{ $row['url'] }}">
@else
  <div class="wv-row-link">
@endif
    <span>{{ $row['label'] }}</span>
    <span>
      @if($isWaitingForValue ?? false)
        <span class="wv-wait"></span>
      @elseif($row['is_open'])
        <span class="wv-status is-warn">{{ $row['value'] }}</span>
      @elseif($row['is_strong'])
        <b>{{ $row['value'] }}</b>
      @else
        {{ $row['value'] }}
      @endif
      @if($row['url'])
        <i class="bi bi-chevron-right" aria-hidden="true"></i>
      @endif
    </span>
@if($row['url'])
  </a>
@else
  </div>
@endif

@if($row['hubs'])
  @php($shownAtFirst = \App\Services\Dashboard\DashboardOverview::shownAtFirst($row['hub_total']))
  <ul class="wv-glance-hubs">
    @foreach($row['hubs'] as $hub)
      <li @if($loop->index >= $shownAtFirst) hidden @endif>
        <a href="{{ $hub['url'] }}">
          <span>{{ $hub['name'] }}@if($hub['note'] !== '')<small>{{ $hub['note'] }}</small>@endif</span>
          <i class="bi bi-chevron-right" aria-hidden="true"></i>
        </a>
      </li>
    @endforeach
  </ul>
  @include('panel.home.more', ['shown' => $shownAtFirst, 'total' => $row['hub_total'], 'topic' => $row['label']])
@endif
