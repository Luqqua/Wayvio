{{-- Part of a settings page: title and explanation on the left, the panels (slot) on the right. Belongs inside .wv-sections. --}}
@props(['id', 'title', 'note' => null, 'scope' => null])

<section {{ $attributes->class('wv-section') }} id="{{ $id }}" aria-labelledby="{{ $id }}-title">
    <div class="wv-section-head">
        <h2 id="{{ $id }}-title">{{ $title }}</h2>
        @if ($note)
            <p>{{ $note }}</p>
        @endif
        @if ($scope)
            <span class="badge">{{ $scope }}</span>
        @endif
    </div>
    <div class="wv-section-body">{{ $slot }}</div>
</section>
