@php
    $rawTestimonials = is_array($link->testimonials ?? null) ? $link->testimonials : [];
    $testimonials = [];

    foreach ($rawTestimonials as $testimonial) {
        if (!is_array($testimonial)) {
            continue;
        }

        $name = trim(strip_tags((string) ($testimonial['customer_name'] ?? '')));
        $reviewText = trim(strip_tags((string) ($testimonial['review_text'] ?? '')));
        $rating = (int) ($testimonial['rating'] ?? 0);
        if ($rating < 1 || $rating > 5) {
            continue;
        }

        if ($name === '' || $reviewText === '') {
            continue;
        }

        $testimonials[] = [
            'customer_name' => $name,
            'rating' => $rating,
            'review_text' => $reviewText,
        ];

        if (count($testimonials) >= 5) {
            break;
        }
    }

    $useSlider = count($testimonials) >= 4;
    $style = normalizeContentBlockStyle($link->social_style ?? 'glass', 'glass');
@endphp

@if($testimonials !== [])
@if($useSlider)<div>@endif
<ul class="{{ $useSlider ? 'hub-reviews is-slider' : 'hub-card is-' . $style }}" @if($useSlider) tabindex="0"@endif aria-label="{{ __('messages.social_proof.aria_label') }}">
    @foreach($testimonials as $testimonial)
    <li class="hub-review {{ $useSlider ? 'hub-card is-' . $style : 'hub-row' }}">
        <div class="hub-stars" role="img" aria-label="{{ __('messages.social_proof.stars', ['rating' => $testimonial['rating']]) }}">
            @for($star = 1; $star <= 5; $star++)
            <i class="bi bi-star-fill{{ $star > $testimonial['rating'] ? ' is-off' : '' }}"></i>
            @endfor
        </div>
        <blockquote>"{{ $testimonial['review_text'] }}"</blockquote>
        <cite>{{ $testimonial['customer_name'] }}</cite>
    </li>
    @endforeach
</ul>
@if($useSlider)<p class="hub-small hub-swipe">{{ __('messages.social_proof.swipe') }}</p></div>@endif
@endif
