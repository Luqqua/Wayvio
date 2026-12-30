<!DOCTYPE html>
@include('layouts.lang')
<head>
   <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
   @stack('wayvio-head')
   @stack('wayvio-head-end')
</head>
<body @if($hubAppearance->busy ?? false) data-ground="busy" @endif>
   @stack('wayvio-body-start')
   <div class="hub-page {{ $hubPageClass ?? '' }}">
      @stack('wayvio-content')
   </div>
   @stack('wayvio-body-end')
   @include('layouts.autofill-strict-off')
</body>
</html>
