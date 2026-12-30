{{-- One entry in gastro_service/form. Expects $index, $item, $badgeOptions and $legacyBadgeMap. --}}
@php
    $badges = [];
    foreach (is_array($item['badges'] ?? null) ? $item['badges'] : [] as $rawBadge) {
        $badges[] = $legacyBadgeMap[strtolower(trim((string) $rawBadge))] ?? null;
    }
@endphp
<div class="wv-repeat-row" data-wv-repeat-row>
    <div class="wv-repeat-row-head">
        <strong data-wv-repeat-label></strong>
        <button type="button" class="btn btn-ghost btn-sm is-danger" data-wv-repeat-remove>{{ __('messages.common.remove') }}</button>
    </div>

    <x-field :label="__('messages.common.title')" :for="'gastro-item-title-' . $index">
        <input type="text" id="gastro-item-title-{{ $index }}" name="gastro_items[{{ $index }}][title]" class="form-control" maxlength="120" value="{{ trim((string) ($item['title'] ?? '')) }}" placeholder="{{ __('messages.common.example_cappuccino') }}">
    </x-field>

    <x-field :label="__('messages.common.description_optional')" :for="'gastro-item-description-' . $index">
        <textarea id="gastro-item-description-{{ $index }}" name="gastro_items[{{ $index }}][description]" class="form-control" rows="2" maxlength="500" placeholder="{{ __('messages.gastro_service.editor.description_placeholder') }}">{{ trim((string) ($item['description'] ?? '')) }}</textarea>
    </x-field>

    <x-field :label="__('messages.gastro_service.editor.price_optional')" :for="'gastro-item-price-' . $index" :hint="__('messages.gastro_service.editor.price_hint')">
        <input type="text" id="gastro-item-price-{{ $index }}" name="gastro_items[{{ $index }}][price]" class="form-control" maxlength="32" value="{{ trim((string) ($item['price'] ?? '')) }}" placeholder="{{ __('messages.gastro_service.editor.price_placeholder') }}" aria-describedby="gastro-item-price-{{ $index }}-hint">
    </x-field>

    <fieldset>
        <legend class="form-label">{{ __('messages.gastro_service.editor.badges') }}</legend>
        <div class="wv-checks-inline">
            @foreach($badgeOptions as $badgeKey => $badgeLabel)
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="gastro-badge-{{ $index }}-{{ $badgeKey }}" name="gastro_items[{{ $index }}][badges][]" value="{{ $badgeKey }}" @checked(in_array($badgeKey, $badges, true))>
                    <label class="form-check-label" for="gastro-badge-{{ $index }}-{{ $badgeKey }}">{{ $badgeLabel }}</label>
                </div>
            @endforeach
        </div>
    </fieldset>
</div>
