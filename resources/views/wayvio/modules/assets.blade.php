<!-- Custom icons font-awesome -->
<style>{!! str_replace('../', 'studio/', file_get_contents(base_path("assets/external-dependencies/fontawesome.css"))) !!}</style>
@php
    $bootstrapIconsCss = file_get_contents(base_path('assets/external-dependencies/bootstrap-icons.css'));
    $bootstrapIconsCss = str_replace(
        ['url("./fonts/', 'url(./fonts/'],
        ['url("' . asset('assets/external-dependencies/fonts/') . '/', 'url(' . asset('assets/external-dependencies/fonts/') . '/'],
        $bootstrapIconsCss
    );
@endphp
<style>{!! $bootstrapIconsCss !!}</style>
