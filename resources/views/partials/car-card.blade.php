<a href="{{ route('cars.show', $car->slug) }}" class="car-card reveal" data-tilt style="--car-color: {{ $car->color_hex }}">
    <div class="media">
        @if ($car->image_url)
            <img src="{{ $car->image_url }}" alt="{{ $car->name }}" loading="lazy">
        @else
            @include('partials.car-svg', ['color' => $car->color_hex])
        @endif
        <span class="tag {{ $car->mileage == 0 ? 'new' : '' }}">{{ $car->mileage == 0 ? '● Neuf' : number_format($car->mileage, 0, ',', ' ').' km' }}</span>
    </div>
    <div class="body">
        <div class="brand">{{ $car->brand }}</div>
        <h3>{{ $car->model }}</h3>
        <div class="specs">
            <span>{{ $car->year }}</span>
            <span>{{ $car->fuel }}</span>
            @if ($car->power_hp)<span>{{ $car->power_hp }} ch</span>@endif
            @if ($car->range_km)<span>{{ $car->range_km }} km auton.</span>@endif
        </div>
        <div class="foot">
            <span class="price">{{ $car->price_formatted }}</span>
            <span class="arrow">→</span>
        </div>
    </div>
</a>
