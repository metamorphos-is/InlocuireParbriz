{{-- Linkuri către paginile „Reparații parbrize + oraș”. $items = config('repair-cities') (sau fără orașul curent). --}}
<ul class="ip-city-links">
    @foreach ($items as $s => $c)
        <li><a href="{{ url('/reparatie-parbriz-'.$s) }}">@include('partials.icon', ['name' => 'chip', 'size' => 16]) Reparații parbrize {{ $c['name'] }}</a></li>
    @endforeach
</ul>
