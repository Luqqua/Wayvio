{{-- One testimonial in social_proof/form. Expects $index and $testimonial. --}}
@php
    $rating = (int) ($testimonial['rating'] ?? 5);
    if ($rating < 1 || $rating > 5) {
        $rating = 5;
    }
@endphp
<div class="wv-repeat-row" data-wv-repeat-row>
    <div class="wv-repeat-row-head">
        <strong data-wv-repeat-label></strong>
        <button type="button" class="btn btn-ghost btn-sm is-danger" data-wv-repeat-remove>{{ __('messages.common.remove') }}</button>
    </div>

    <div class="wv-field-grid">
        <x-field :label="__('messages.common.name')" :for="'testimonial-name-' . $index">
            <input type="text" id="testimonial-name-{{ $index }}" name="testimonials[{{ $index }}][customer_name]" class="form-control" maxlength="80" value="{{ trim((string) ($testimonial['customer_name'] ?? '')) }}" placeholder="{{ __('messages.social_proof.editor.name_placeholder') }}">
        </x-field>

        <x-field :label="__('messages.social_proof.editor.rating')" :for="'testimonial-rating-' . $index">
            <select id="testimonial-rating-{{ $index }}" name="testimonials[{{ $index }}][rating]" class="form-select">
                @for($stars = 1; $stars <= 5; $stars++)
                    <option value="{{ $stars }}" @selected($rating === $stars)>{{ $stars }} / 5</option>
                @endfor
            </select>
        </x-field>
    </div>

    <x-field :label="__('messages.social_proof.editor.review_text')" :for="'testimonial-text-' . $index">
        <textarea id="testimonial-text-{{ $index }}" name="testimonials[{{ $index }}][review_text]" class="form-control" rows="3" maxlength="600" placeholder="{{ __('messages.social_proof.editor.review_placeholder') }}">{{ trim((string) ($testimonial['review_text'] ?? '')) }}</textarea>
    </x-field>
</div>
