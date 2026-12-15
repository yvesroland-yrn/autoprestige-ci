@extends('layouts.app')
@section('title', $car->name)
@section('description', \Illuminate\Support\Str::limit($car->description, 150))

@section('content')
<div class="container detail-hero">
    <div class="breadcrumb"><a href="{{ route('cars.index') }}">Nos voitures</a> / {{ $car->brand }}</div>
    <div class="detail-title">
        <div>
            <div class="eyebrow">{{ $car->brand }} · {{ $car->year }} · {{ $car->body_type }}</div>
            <h1>{{ $car->model }}</h1>
        </div>
        <div style="text-align:right">
            <div class="price" style="font-size:2rem">{{ $car->price_formatted }}</div>
            <div class="muted">{{ $car->stock > 0 ? $car->stock.' en stock · disponible immédiatement' : 'Sur commande' }}</div>
        </div>
    </div>

    <div class="configurator">
        <div>
            <div class="tabs">
                <button class="btn btn-ghost btn-sm active" data-view="3d">Vue 3D</button>
                @if ($car->image_url)<button class="btn btn-ghost btn-sm" data-view="photo">Photo réelle</button>@endif
            </div>
            <div class="viewer scene-wrap" id="viewer">
                <canvas id="carScene" data-showroom data-controls data-color="{{ $car->color_hex }}"></canvas>
                @if ($car->image_url)<div class="photo-view"><img src="{{ $car->image_url }}" alt="{{ $car->name }}"></div>@endif
                <div class="hint">🖱️ Glisser pour tourner · molette pour zoomer · rendu 3D indicatif</div>
            </div>
        </div>
        <div class="panel">
            <div>
                <div class="eyebrow">Couleur</div>
                <h3 style="font-size:1.4rem;margin-top:6px" data-color-label>{{ $car->color_name }}</h3>
            </div>
            <div class="swatches">
                @foreach (collect([[$car->color_hex, $car->color_name], ['#121316','Noir Onyx'], ['#e6e6e3','Blanc Glacier'], ['#4f5d6e','Bleu Acier'], ['#8e1b22','Rouge Carmin']])->unique(0) as $i => [$hex, $name])
                    <button class="swatch {{ $loop->first ? 'active' : '' }}" style="background:{{ $hex }}" data-target="carScene" data-color-swatch="{{ $hex }}" data-color-name="{{ $name }}" aria-label="{{ $name }}"></button>
                @endforeach
            </div>
            <button class="btn btn-ghost" data-target="carScene" data-drive><span>Démarrer le moteur</span></button>
            @include('partials.reservation-form')
        </div>
    </div>
</div>

<section style="padding-top:60px">
    <div class="container">
        <div class="spec-grid reveal">
            <div class="spec"><small>Énergie</small><strong>{{ $car->fuel }}</strong></div>
            <div class="spec"><small>Puissance</small><strong>{{ $car->power_hp ? $car->power_hp.' ch' : '—' }}</strong></div>
            <div class="spec"><small>Autonomie</small><strong>{{ $car->range_km ? $car->range_km.' km' : '—' }}</strong></div>
            <div class="spec"><small>Boîte</small><strong>{{ $car->transmission }}</strong></div>
            <div class="spec"><small>Kilométrage</small><strong>{{ number_format($car->mileage, 0, ',', ' ') }} km</strong></div>
            <div class="spec"><small>Places</small><strong>{{ $car->seats }}</strong></div>
        </div>
        <div class="card-box reveal" style="margin-top:30px">
            <h2 style="font-size:1.8rem;margin-bottom:14px">À propos de ce véhicule</h2>
            <p class="muted" style="margin-bottom:22px;max-width:75ch">{{ $car->description }}</p>
            @if ($car->features)
                <ul class="checklist">@foreach ($car->features as $f)<li>{{ $f }}</li>@endforeach</ul>
            @endif
        </div>

        @if ($others->isNotEmpty())
            <div class="section-head reveal" style="margin-top:80px"><h2>Vous aimerez <span class="gradient-text">aussi</span></h2></div>
            <div class="grid-cars">@foreach ($others as $car)@include('partials.car-card')@endforeach</div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script type="module" src="{{ asset('js/car3d.js') }}"></script>
<script>
document.querySelectorAll('[data-view]').forEach(b => b.addEventListener('click', () => {
    document.querySelectorAll('[data-view]').forEach(x => x.classList.toggle('active', x === b));
    document.getElementById('viewer').classList.toggle('show-photo', b.dataset.view === 'photo');
}));
</script>
@endpush
