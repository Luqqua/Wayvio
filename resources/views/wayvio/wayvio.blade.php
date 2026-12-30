@extends('wayvio.layout')

@php
    $hubAppearance = hubAppearance($userinfo->id, $userinfo->theme ?? null);
@endphp

@section('content')
    @push('wayvio-head')
        @include('wayvio.modules.meta')
        @include('wayvio.modules.assets')
    @endpush

    @push('wayvio-head-end')
        @foreach($information as $info)
            @include('wayvio.modules.theme')
        @endforeach
    @endpush

    @push('wayvio-content')
        @include('wayvio.modules.share-button')
        @foreach($information as $info)
            @include('wayvio.elements.profile-header')
        @endforeach
        @include('wayvio.elements.buttons')
        @yield('content')
        @include('wayvio.modules.footer')
    @endpush
@endsection
