{{-- The confirmation as a file (App\Services\Contract\ContractPdf). Expects: $declaration. No tables: a row of one cannot run on to the next page. --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <title>{{ $declaration->title() }}</title>
    <style>
        @page { margin: 2.2cm 2.4cm; }
        body { color: #17211f; font-family: "DejaVu Sans", sans-serif; font-size: 10pt; line-height: 1.5; }
        .brand { border-bottom: .5pt solid #b9c4c1; color: #0f3d3a; font-weight: bold; margin: 0 0 24pt; padding: 0 0 8pt; }
        h1 { font-size: 16pt; line-height: 1.3; margin: 0 0 12pt; }
        p { margin: 0 0 10pt; }
        dl { border-bottom: .5pt solid #b9c4c1; border-top: .5pt solid #b9c4c1; margin: 16pt 0; padding: 10pt 0 2pt; }
        dt { color: #52605d; font-size: 8.5pt; margin: 0; }
        dd { margin: 0 0 8pt; overflow-wrap: anywhere; }
    </style>
</head>
<body>
    <p class="brand">Wayvio</p>
    <h1>{{ $declaration->title() }}</h1>
    @foreach($declaration->paragraphs() as $paragraph)
        <p>{{ $paragraph }}</p>
    @endforeach
    <dl>
        @foreach($declaration->rows() as $label => $value)
            <dt>{{ $label }}</dt>
            <dd>{!! nl2br(e($value), false) !!}</dd>
        @endforeach
    </dl>
    <p>{{ $declaration->outcome() }}</p>
</body>
</html>
