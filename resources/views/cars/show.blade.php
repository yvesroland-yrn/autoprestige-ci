@extends('layouts.app')
@section('title', $car->name)
@section('description', \Illuminate\Support\Str::limit($car->description, 150))

@section('content')
<div class="container detail-hero">
    <div class="breadcrumb"><a href="{{ route('cars.index') }}">Nos voitures</a> / {{ $car->brand }}</div>
    <div class="detail-stage">
        <article class="stone">
            <div class="eyebrow">{{ $car->brand }}</div>
            <h1>{{ $car->model }}</h1>
            <div class="sub">{{ $car->year }} · {{ $car->body_type }}@if ($car->power_hp) · {{ $car->power_hp }} ch @endif</div>
            <p class="notes" style="margin:16px 0">{{ mb_strtolower(collect([$car->fuel, $car->range_km ? $car->range_km." km d'autonomie" : null, $car->transmission])->filter()->join(', ')) }}</p>
            <div class="price">{{ $car->price_formatted }}</div>
            <div class="sub" style="margin-top:6px">{{ $car->stock > 0 ? $car->stock.' en stock · disponible immédiatement' : 'Sur commande' }}</div>
            <div style="margin-top:22px">
                <label>Teinte · <span data-color-label style="color:var(--text)">{{ $car->color_name }}</span></label>
                <div class="swatches">
                    @foreach (collect([[$car->color_hex, $car->color_name], ['#121316','Noir Onyx'], ['#e6e6e3','Blanc Glacier'], ['#4f5d6e','Bleu Acier'], ['#8e1b22','Rouge Carmin']])->unique(0) as $i => [$hex, $name])
                        <button class="swatch {{ $loop->first ? 'active' : '' }}" style="background:{{ $hex }}" data-target="carScene" data-color-swatch="{{ $hex }}" data-color-name="{{ $name }}" aria-label="{{ $name }}"></button>
                    @endforeach
                </div>
            </div>
            <div class="stone-actions">
                <a href="#reserver" class="btn btn-primary">Réserver ce véhicule</a>
                <button class="link-under" style="background:none;border-top:0;border-inline:0;cursor:pointer;font-family:inherit" data-target="carScene" data-drive><span>Démarrer le moteur</span></button>
            </div>
        </article>
        <div class="detail-viewer scene-wrap" id="viewer">
            @if ($car->image_url)
            <div class="tabs">
                <button class="btn btn-ghost btn-sm active" data-view="3d">Vue 3D</button>
                <button class="btn btn-ghost btn-sm" data-view="photo">Photo réelle</button>
            </div>
            @endif
            <canvas id="carScene" data-showroom data-controls data-color="{{ $car->color_hex }}"></canvas>
            @if ($car->image_url)<div class="photo-view"><img src="{{ $car->image_url }}" alt="{{ $car->name }}"></div>@endif
            <div class="hint">Glisser pour tourner · molette pour zoomer · rendu 3D indicatif</div>
        </div>
    </div>
</div>

<section id="reserver" style="padding-top:40px">
    <div class="container configurator">
        <div class="panel reveal">
            <div><div class="eyebrow">Réservation</div><h2 style="font-size:1.4rem;margin-top:10px">Acheter ou essayer la <span class="gradient-text">{{ $car->model }}</span></h2></div>
            @include('partials.reservation-form')
        </div>
        <div class="panel reveal">
            <div class="eyebrow">Paiement & livraison</div>
            <p class="muted">Comptant, Mobile Money, virement ou financement en plusieurs mensualités. Livraison à domicile à Abidjan et dans tout le pays, papiers prêts.</p>
            <a class="btn btn-whatsapp" href="https://wa.me/{{ config('app.shop_whatsapp') }}?text={{ urlencode('Bonjour, je suis intéressé par la '.$car->name) }}" target="_blank" rel="noopener">Écrire sur WhatsApp</a>
        </div>
    </div>
</section>

<section style="padding-top:20px">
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
