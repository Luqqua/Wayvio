<section class="card" aria-labelledby="{{ $id }}">
  <div class="card-header wv-glance-head"><h2 class="card-title" id="{{ $id }}">{{ $title }}</h2><span>{{ __('messages.home.week') }}</span></div>
  @if($rows === [])
    <p class="wv-week-note">{{ $emptyText }}</p>
  @else
    <table class="table wv-ranking" aria-labelledby="{{ $id }}">
      <thead>
        <tr>
          <th scope="col">{{ $nameLabel }}</th>
          <th scope="col" class="is-number">{{ $valueLabel }}</th>
        </tr>
      </thead>
      <tbody>
        @foreach($rows as $row)
          <tr>
            <th scope="row">{{ $row['name'] }}<span class="wv-bar" style="width:{{ $row['bar'] }}%"></span></th>
            <td class="is-number">{{ $row['value'] }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif
  @if($showsPlans)
    <p class="wv-week-more">{{ __('messages.home.sources_from_basic') }} <a href="{{ route('subscription.dashboard') }}">{{ __('messages.home.see_plans') }}</a></p>
  @endif
</section>
