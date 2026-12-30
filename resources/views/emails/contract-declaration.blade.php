<x-mail::message>
<h1>{{ $title }}</h1>

@foreach($lead as $paragraph)
<p>{{ $paragraph }}</p>

@endforeach
@if($takeBackUrl)
<x-mail::button :url="$takeBackUrl">{{ $takeBack }}</x-mail::button>

@endif
@foreach($before as $paragraph)
<p>{{ $paragraph }}</p>

@endforeach
@if($rows)
@include('emails.partials.details', ['rows' => $rows])

@endif
@foreach($after as $paragraph)
<p>{{ $paragraph }}</p>

@endforeach
</x-mail::message>
