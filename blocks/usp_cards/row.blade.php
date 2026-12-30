{{-- One card in usp_cards/form. Expects $index, $item and $iconOptions. --}}
@php
    $itemIcon = trim((string) ($item['icon'] ?? '')) ?: 'fa fa-star';
@endphp
<div class="wv-repeat-row" data-wv-repeat-row>
    <div class="wv-repeat-row-head">
        <strong data-wv-repeat-label></strong>
        <button type="button" class="btn btn-ghost btn-sm is-danger" data-wv-repeat-remove>{{ __('messages.common.remove') }}</button>
    </div>

    <x-field :label="__('messages.common.title')" :for="'usp-item-title-' . $index">
        <input type="text" id="usp-item-title-{{ $index }}" name="usp_items[{{ $index }}][title]" class="form-control" maxlength="80" value="{{ trim(strip_tags((string) ($item['title'] ?? ''))) }}" placeholder="{{ __('messages.common.example_fast_launch') }}">
    </x-field>

    <x-field :label="__('messages.hub_contact_form.editor.description')" :for="'usp-item-description-' . $index">
        <textarea id="usp-item-description-{{ $index }}" name="usp_items[{{ $index }}][description]" class="form-control" rows="2" maxlength="220" placeholder="{{ __('messages.usp_cards.editor.benefit_hint') }}">{{ trim(strip_tags((string) ($item['description'] ?? ''))) }}</textarea>
    </x-field>

    <x-field :label="__('messages.common.icon')" :for="'usp-item-icon-' . $index">
        <select id="usp-item-icon-{{ $index }}" name="usp_items[{{ $index }}][icon]" class="form-select">
            @foreach($iconOptions as $icon)
                <option value="{{ $icon['value'] }}" @selected($itemIcon === $icon['value'])>{{ $icon['label'] }}</option>
            @endforeach
        </select>
    </x-field>
</div>
