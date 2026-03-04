@php
    $j = 50;
@endphp

@if ($j % 2 == 0 && $j <= 50)
    <p>The variable is even</p>
@elseif ($j % 2 != 0 && $j <= 50)
    <p>The variable is odd</p>
@else
    <p>number is over 50</p>
@endif