
<div class="weather-info">
    <div class="d-flex">
        <div>
            @if (isset($data['main']['temp']))
                <h2 class="mb-0 font-weight-normal"><i class="icon-sun mr-2"></i>{{ $data['main']['temp'] }}<sup>°C</sup></h2>
            @endif
        </div>
        <div class="ml-2">
            @if (isset($data['name']))
                <h4 class="location font-weight-normal">{{ $data['name'] }}</h4>
            @endif
            @if (isset($data['sys']['country']))
                <h6 class="font-weight-normal">{{ $data['sys']['country'] }}</h6>
            @endif
        </div>
    </div>
</div>