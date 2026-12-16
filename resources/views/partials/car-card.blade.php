<article class="car-card reveal" data-car="{{ $car->slug }}" data-fuel="{{ $car->fuel }}">
    <a href="{{ route('cars.show', $car->slug) }}" class="media" aria-label="{{ $car->name }}">
        @if ($car->image_url)
            <img src="{{ $car->image_url }}" alt="{{ $car->name }}, photo réelle" loading="lazy">
        @else
            <span class="no-photo">Photo à venir</span>
        @endif
        <span class="tag {{ $car->mileage == 0 ? 'new' : '' }}">{{ $car->mileage == 0 ? 'Neuf' : number_format($car->mileage, 0, ',', ' ').' km' }}</span>
    </a>
    <div class="card-actions">
        <button class="icon-btn" data-fav="{{ $car->slug }}" aria-label="Ajouter {{ $car->name }} aux favoris" title="Favori">♥</button>
        <a class="icon-btn icon-3d" href="{{ route('showroom', $car->slug) }}" aria-label="Voir {{ $car->name }} en 3D" title="Voir en 3D">3D</a>
        <button class="icon-btn" data-compare="{{ $car->slug }}" aria-label="Comparer {{ $car->name }}" title="Comparer">⇄</button>
    </div>
    <div class="body">
        <div class="brand">{{ $car->brand }} · {{ $car->year }}</div>
        <h3><a href="{{ route('cars.show', $car->slug) }}">{{ $car->model }}</a></h3>
        <div class="specs">
            <span>{{ $car->fuel }}</span>
            @if ($car->power_hp)<span>{{ $car->power_hp }} ch</span>@endif
            @if ($car->range_km)<span>{{ number_format($car->range_km, 0, ',', ' ') }} km d'autonomie</span>@endif
            <span>{{ $car->transmission }}</span>
        </div>
        <div class="foot">
            <div>
                <div class="price">{{ $car->price_formatted }}</div>
                <div class="monthly">ou dès <b>{{ $car->monthly_formatted }}</b>/mois</div>
            </div>
            <a href="{{ route('cars.show', $car->slug) }}" class="arrow" aria-label="Voir {{ $car->name }}">→</a>
        </div>
    </div>
</article>
