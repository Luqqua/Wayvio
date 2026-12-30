@php
    $allowedBadges = ['vegan', 'organic', 'spicy', 'new'];
    $legacyBadgeMap = [
        'vegan' => 'vegan',
        'bio' => 'organic',
        'organic' => 'organic',
        'scharf' => 'spicy',
        'spicy' => 'spicy',
        'neu' => 'new',
        'new' => 'new',
    ];
    $style = normalizeContentBlockStyle($link->gastro_style ?? 'clean', 'clean');
    $rawItems = is_array($link->gastro_items ?? null) ? $link->gastro_items : [];
    $items = [];

    foreach ($rawItems as $item) {
        if (!is_array($item)) {
            continue;
        }

        $title = trim(strip_tags((string) ($item['title'] ?? '')));
        $description = trim(strip_tags((string) ($item['description'] ?? '')));
        $priceRaw = trim((string) ($item['price'] ?? ''));
        $priceValue = null;

        if ($priceRaw !== '') {
            $normalizedPrice = str_replace(',', '.', $priceRaw);
            if (is_numeric($normalizedPrice) && (float) $normalizedPrice >= 0) {
                $priceValue = number_format((float) $normalizedPrice, 2, ',', '.');
            } else {
                $priceValue = trim(strip_tags($priceRaw));
            }
        }

        $badges = [];
        $incomingBadges = is_array($item['badges'] ?? null) ? $item['badges'] : [];
        foreach ($incomingBadges as $badge) {
            $badge = strtolower(trim((string) $badge));
            $normalizedBadge = $legacyBadgeMap[$badge] ?? null;
            if ($normalizedBadge !== null && in_array($normalizedBadge, $allowedBadges, true) && !in_array($normalizedBadge, $badges, true)) {
                $badges[] = $normalizedBadge;
            }
        }

        if ($title === '') {
            continue;
        }

        $items[] = [
            'title' => $title,
            'description' => $description,
            'price' => $priceValue,
            'badges' => $badges,
        ];
    }
@endphp

@if(count($items) > 0)
<ul class="hub-card is-{{ $style }}" aria-label="{{ __('messages.block.title.gastro_service') }}">
    @foreach($items as $item)
    <li class="hub-dish hub-row">
        <h3>{{ $item['title'] }}</h3>
        @if($item['price'] !== null)
        <span class="hub-price">{{ $item['price'] }}</span>
        @endif
        @if($item['description'] !== '')
        <p class="hub-small">{{ $item['description'] }}</p>
        @endif
        @if($item['badges'] !== [])
        <ul class="hub-tags">
            @foreach($item['badges'] as $badge)
            <li>{{ __('messages.gastro_service.badge.' . $badge) }}</li>
            @endforeach
        </ul>
        @endif
    </li>
    @endforeach
</ul>
@endif
