@php([$railIcon, $railLabel, $railUrl, $railActive] = $item)
<li><a class="wv-rail-link{{ $railActive ? ' active' : '' }}" href="{{ $railUrl }}"@if($railActive) aria-current="page"@endif><i class="bi {{ $railIcon }}" aria-hidden="true"></i><span>{{ $railLabel }}</span></a></li>
