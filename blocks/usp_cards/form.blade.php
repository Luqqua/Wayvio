@php
    $blockTitle = old('title', $title ?? '');
    $uspStyle = normalizeContentBlockStyle(old('usp_style', $usp_style ?? 'glass'), 'glass');

    $uspItems = old('usp_items', $usp_items ?? []);
    if (!is_array($uspItems) || count($uspItems) === 0) {
        $uspItems = [
            ['title' => __('messages.usp_cards.example.title_1'), 'description' => __('messages.usp_cards.example.description_1'), 'icon' => 'fa fa-bolt'],
            ['title' => __('messages.usp_cards.example.title_2'), 'description' => __('messages.usp_cards.example.description_2'), 'icon' => 'fa fa-shield'],
            ['title' => __('messages.usp_cards.example.title_3'), 'description' => __('messages.usp_cards.example.description_3'), 'icon' => 'fa fa-check-circle'],
        ];
    }

    if (count($uspItems) > 3) {
        $uspItems = array_slice($uspItems, 0, 3);
    }

    $iconOptions = [
        ['value' => 'fa fa-bolt', 'label' => __('messages.usp_cards.icon.bolt')],
        ['value' => 'fa fa-shield', 'label' => __('messages.usp_cards.icon.shield')],
        ['value' => 'fa fa-check-circle', 'label' => __('messages.usp_cards.icon.check')],
        ['value' => 'fa fa-star', 'label' => __('messages.usp_cards.icon.star')],
        ['value' => 'fa fa-heart', 'label' => __('messages.usp_cards.icon.heart')],
        ['value' => 'fa fa-rocket', 'label' => __('messages.usp_cards.icon.rocket')],
        ['value' => 'bi bi-lightning-charge-fill', 'label' => __('messages.usp_cards.icon.lightning')],
        ['value' => 'bi bi-shield-check', 'label' => __('messages.usp_cards.icon.shield_check')],
        ['value' => 'bi bi-graph-up-arrow', 'label' => __('messages.usp_cards.icon.growth')],
        ['value' => 'bi bi-award-fill', 'label' => __('messages.usp_cards.icon.award')],
    ];
@endphp

<x-field :label="__('messages.common.internal_title')" for="usp-cards-title" :hint="__('messages.common.internal_title_hint')">
    <input type="text" id="usp-cards-title" name="title" class="form-control" maxlength="120" value="{{ $blockTitle }}" placeholder="{{ __('messages.common.example_why_choose_us') }}" aria-describedby="usp-cards-title-hint">
</x-field>

<x-block-style-select id="usp-style" name="usp_style" :value="$uspStyle" :label="__('messages.common.visual_style')" :hint="__('messages.common.visual_style_hint')" />

<section class="wv-repeat" data-wv-repeat data-max="3" data-next-index="{{ max(array_keys($uspItems)) + 1 }}" data-label="{{ __('messages.usp_cards.editor.card') }}">
    <div class="wv-repeat-head">
        <h3>{{ __('messages.usp_cards.editor.cards_max_3') }} <small data-wv-repeat-count></small></h3>
        <button type="button" class="btn btn-outline-secondary btn-sm" data-wv-repeat-add><i class="bi bi-plus-lg" aria-hidden="true"></i>{{ __('messages.usp_cards.editor.add_card') }}</button>
    </div>
    <div data-wv-repeat-list>
        @foreach($uspItems as $index => $item)
            @include('usp_cards.row')
        @endforeach
    </div>
    <template>@include('usp_cards.row', ['index' => '__INDEX__', 'item' => ['icon' => 'fa fa-bolt']])</template>

    @if($errors->has('usp_items') || $errors->has('usp_items.*.title') || $errors->has('usp_style'))
        <div class="invalid-feedback d-block">
            {{ $errors->first('usp_items') ?: $errors->first('usp_items.*.title') ?: $errors->first('usp_style') }}
        </div>
    @endif
</section>
