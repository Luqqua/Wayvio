@push('sidebar-scripts')
@foreach (['assets/js/file-preview.js', 'assets/js/domain-settings.js'] as $script)
<script src="{{ asset($script) }}?v={{ filemtime(base_path($script)) }}"></script>
@endforeach
@endpush
