@php
    $blockTitle = old('title', $title ?? '');
    $gastroStyle = normalizeContentBlockStyle(old('gastro_style', $gastro_style ?? 'clean'), 'clean');
    $itemsFromData = old('gastro_items', $gastro_items ?? []);
    $badgeOptions = [
        'vegan' => __('messages.gastro_service.badge.vegan'),
        'organic' => __('messages.gastro_service.badge.organic'),
        'spicy' => __('messages.gastro_service.badge.spicy'),
        'new' => __('messages.gastro_service.badge.new'),
    ];
    $legacyBadgeMap = [
        'vegan' => 'vegan',
        'bio' => 'organic',
        'organic' => 'organic',
        'scharf' => 'spicy',
        'spicy' => 'spicy',
        'neu' => 'new',
        'new' => 'new',
    ];

    if (!is_array($itemsFromData) || count($itemsFromData) === 0) {
        $itemsFromData = [
            ['title' => '', 'description' => '', 'price' => '', 'badges' => []],
        ];
    }
    $errorsBag = $errors ?? new \Illuminate\Support\ViewErrorBag();
@endphp

<x-field :label="__('messages.common.internal_title')" for="gastro-block-title" :hint="__('messages.common.internal_title_hint')">
    <input type="text" id="gastro-block-title" name="title" class="form-control" maxlength="120" value="{{ $blockTitle }}" placeholder="{{ __('messages.gastro_service.editor.internal_title_placeholder') }}" aria-describedby="gastro-block-title-hint">
</x-field>

<x-block-style-select id="gastro-style" name="gastro_style" :value="$gastroStyle" :label="__('messages.common.visual_style')" :hint="__('messages.common.visual_style_hint')" />

<section class="wv-repeat" data-wv-repeat data-next-index="{{ max(array_keys($itemsFromData)) + 1 }}" data-label="{{ __('messages.gastro_service.editor.item') }}">
    <div class="wv-repeat-head">
        <h3>{{ __('messages.gastro_service.editor.items') }}</h3>
        <button type="button" class="btn btn-outline-secondary btn-sm" data-wv-repeat-add><i class="bi bi-plus-lg" aria-hidden="true"></i>{{ __('messages.gastro_service.editor.add_item') }}</button>
    </div>
    <div data-wv-repeat-list>
        @foreach($itemsFromData as $index => $item)
            @include('gastro_service.row')
        @endforeach
    </div>
    <template>@include('gastro_service.row', ['index' => '__INDEX__', 'item' => []])</template>

    @if($errorsBag->has('gastro_style') || $errorsBag->has('gastro_items') || $errorsBag->has('gastro_items.*.title') || $errorsBag->has('gastro_items.*.badges.*'))
        <div class="invalid-feedback d-block">
            {{ $errorsBag->first('gastro_style') ?: $errorsBag->first('gastro_items') ?: $errorsBag->first('gastro_items.*.title') ?: $errorsBag->first('gastro_items.*.badges.*') }}
        </div>
    @endif
</section>
