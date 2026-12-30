@php
    $blockTitle = old('title', $title ?? '');
    $socialStyle = normalizeContentBlockStyle(old('social_style', $social_style ?? 'glass'), 'glass');
    $testimonialsData = old('testimonials', $testimonials ?? []);

    if (!is_array($testimonialsData) || count($testimonialsData) === 0) {
        $testimonialsData = [
            [
                'customer_name' => '',
                'rating' => 5,
                'review_text' => '',
            ],
        ];
    }

    if (count($testimonialsData) > 5) {
        $testimonialsData = array_slice($testimonialsData, 0, 5);
    }
@endphp

<div class="alert alert-warning" role="note">
    <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
    <div>{{ __('messages.social_proof.editor.notice') }}</div>
</div>

<x-field :label="__('messages.common.internal_title')" for="social-proof-title" :hint="__('messages.common.internal_title_hint')">
    <input type="text" id="social-proof-title" name="title" class="form-control" maxlength="120" value="{{ $blockTitle }}" placeholder="{{ __('messages.social_proof.editor.internal_title_placeholder') }}" aria-describedby="social-proof-title-hint">
</x-field>

<x-block-style-select id="social-style" name="social_style" :value="$socialStyle" :label="__('messages.common.visual_style')" :hint="__('messages.common.visual_style_hint')" />

<section class="wv-repeat" data-wv-repeat data-max="5" data-next-index="{{ max(array_keys($testimonialsData)) + 1 }}" data-label="{{ __('messages.social_proof.editor.testimonial') }}">
    <div class="wv-repeat-head">
        <h3>{{ __('messages.social_proof.editor.testimonials') }} <small data-wv-repeat-count></small></h3>
        <button type="button" class="btn btn-outline-secondary btn-sm" data-wv-repeat-add><i class="bi bi-plus-lg" aria-hidden="true"></i>{{ __('messages.social_proof.editor.add_testimonial') }}</button>
    </div>
    <div data-wv-repeat-list>
        @foreach($testimonialsData as $index => $testimonial)
            @include('social_proof.row')
        @endforeach
    </div>
    <template>@include('social_proof.row', ['index' => '__INDEX__', 'testimonial' => []])</template>

    @if($errors->has('social_style') || $errors->has('testimonials') || $errors->has('testimonials.*.rating') || $errors->has('testimonials.*.review_text'))
        <div class="invalid-feedback d-block">
            {{ $errors->first('social_style') ?: $errors->first('testimonials') ?: $errors->first('testimonials.*.rating') ?: $errors->first('testimonials.*.review_text') }}
        </div>
    @endif
</section>
