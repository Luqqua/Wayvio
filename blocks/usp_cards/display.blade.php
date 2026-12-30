@php
    $rawItems = is_array($link->usp_items ?? null) ? $link->usp_items : [];

    $normalizeIcon = function ($value): ?string {
        $icon = strtolower(trim((string) $value));
        if ($icon === '') {
            return null;
        }

        if (preg_match('/^(fa|fas|far|fal|fab)\s+(fa-[a-z0-9-]+)$/', $icon, $matches) === 1) {
            return $matches[1] . ' ' . $matches[2];
        }

        if (preg_match('/^bi\s+(bi-[a-z0-9-]+)$/', $icon, $matches) === 1) {
            return 'bi ' . $matches[1];
        }

        if (preg_match('/^fa-[a-z0-9-]+$/', $icon) === 1) {
            return 'fa ' . $icon;
        }

        if (preg_match('/^bi-[a-z0-9-]+$/', $icon) === 1) {
            return 'bi ' . $icon;
        }

        return null;
    };

    $uspItems = [];
    foreach ($rawItems as $item) {
        if (!is_array($item)) {
            continue;
        }

        $title = trim(strip_tags((string) ($item['title'] ?? '')));
        $description = trim(strip_tags((string) ($item['description'] ?? '')));
        if ($title === '') {
            continue;
        }

        $uspItems[] = [
            'title' => $title,
            'description' => $description,
            'icon' => $normalizeIcon($item['icon'] ?? null) ?? 'fa fa-star',
        ];

        if (count($uspItems) >= 3) {
            break;
        }
    }

    $style = normalizeContentBlockStyle($link->usp_style ?? 'glass', 'glass');
@endphp

@if($uspItems !== [])
<ul class="hub-card is-{{ $style }}" aria-label="{{ __('messages.usp_cards.aria_label') }}">
    @foreach($uspItems as $item)
    <li class="hub-perk hub-row">
        <i class="{{ $item['icon'] }}" aria-hidden="true"></i>
        <h3>{{ $item['title'] }}</h3>
        @if($item['description'] !== '')
        <p class="hub-small">{{ $item['description'] }}</p>
        @endif
    </li>
    @endforeach
</ul>
@endif
