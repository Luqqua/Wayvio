{{-- Stands right behind a list or table and opens the rest of it. All entries are already in the page. --}}
@if($total > $shown)
  @php($most = min($total, \App\Services\Dashboard\DashboardOverview::MOST_HUBS))
  <div class="wv-more" data-wv-more data-first="{{ $shown }}" data-shown="{{ $shown }}" data-step="{{ \App\Services\Dashboard\DashboardOverview::MORE_HUBS }}" data-most="{{ $most }}" data-count="{{ __('messages.home.shown', ['total' => $total]) }}">
    <button type="button" data-wv-more-open aria-label="{{ __('messages.home.show_more') }}: {{ $topic }}">{{ __('messages.home.show_more') }}</button>
    <button type="button" data-wv-more-less aria-label="{{ __('messages.home.show_less') }}: {{ $topic }}" hidden>{{ __('messages.home.show_less') }}</button>
    @if($total > $most)
      <a href="{{ route('agency.hubs.index') }}" hidden>{{ __('messages.home.all_hubs_link') }}</a>
    @endif
    <span role="status">{{ __('messages.home.shown', ['shown' => $shown, 'total' => $total]) }}</span>
  </div>
@endif
