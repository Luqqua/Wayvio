<li data-wv-part="messages"@if($isWaiting) aria-busy="true"@endif>@include('panel.home.row', ['row' => $isWaiting ? ['hubs' => []] + $messages : $messages, 'isWaitingForValue' => $isWaiting])</li>
