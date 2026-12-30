<x-mail::message>
<h1>{{ $greeting }}</h1>

<p>{{ $texts['intro'] }}</p>
@if($lifted)

<p>{{ $lifted }}</p>
@endif

<h2>{{ $texts['contract'] }}</h2>

@include('emails.partials.details', ['rows' => $contract])

<h2>{{ $texts['partner'] }}</h2>

<p>{!! nl2br(e($partner), false) !!}</p>

<h2>{{ $texts['immediate_start'] }}</h2>

<p>{{ $texts['immediate_start_text'] }}</p>

<h2>{{ $texts['warranty'] }}</h2>

<p>{{ $texts['warranty_text'] }}</p>

<p>{{ $terms }}</p>

<h2>{{ $texts['withdrawal'] }}</h2>

@foreach($notice as $block)
@if($block['isHeading'])
<h3>{{ $block['text'] }}</h3>
@else
<p>{!! nl2br(e($block['text']), false) !!}</p>
@endif

@endforeach
</x-mail::message>
