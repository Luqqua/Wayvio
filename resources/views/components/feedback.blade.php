{{-- Answer to the last form: session messages and all validation errors --}}
@php
    $messages = isset($errors) ? $errors->all() : [];
@endphp

@foreach (['success' => ['alert-success', 'bi-check-circle'], 'status' => ['alert-info', 'bi-info-circle'], 'error' => ['alert-danger', 'bi-exclamation-triangle']] as $key => [$class, $icon])
    @if (session($key))
        <div class="alert {{ $class }}" role="status">
            <i class="bi {{ $icon }}" aria-hidden="true"></i>
            <div>{{ session($key) }}</div>
        </div>
    @endif
@endforeach
@if ($messages !== [])
    <div class="alert alert-danger" role="alert">
        <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
        <div>
            @foreach ($messages as $message)
                <div>{{ $message }}</div>
            @endforeach
        </div>
    </div>
@endif
