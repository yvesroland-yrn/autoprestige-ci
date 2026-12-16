@extends('layouts.app')
@section('title', $car->name.' · '.$car->price_formatted)
@section('description', \Illuminate\Support\Str::limit($car->description, 150))

@section('content')
<div class="container detail" data-car-page='@json($car->toClient())'>
    <div class="breadcrumb"><a href="{{ route('cars.index') }}">Véhicules en stock</a> / {{ $car->brand }} / {{ $car->model }}</div>
    <div class="detail-grid">
        <div>
            @if ($car->image_url)
                <button class="gallery" data-zoom="{{ $car->image_url }}" aria-label="Agrandir la photo">
                    <img src="{{ $car->image_url }}" alt="{{ $car->name }}, photo réelle">
                    <span class="zoom-hint">Photo réelle · agrandir</span>
                </button>
            @else
                <div class="gallery"><span class="no-photo">Photo à venir</span></div>
            @endif
            <div class="spec-grid" style="margin-top:20px">
                <div class="spec"><small>Énergie</small><strong>{{ $car->fuel }}</strong></div>
                <div class="spec"><small>Puissance</small><strong>{{ $car->power_hp ? $car->power_hp.' ch' : '—' }}</strong></div>
                <div class="spec"><small>Autonomie</small><strong>{{ $car->range_km ? number_format($car->range_km, 0, ',', ' ').' km' : '—' }}</strong></div>
                <div class="spec"><small>Boîte</small><strong>{{ $car->transmission }}</strong></div>
                <div class="spec"><small>Kilométrage</small><strong>{{ number_format($car->mileage, 0, ',', ' ') }} km</strong></div>
                <div class="spec"><small>Places</small><strong>{{ $car->seats }}</strong></div>
            </div>
        </div>
        <aside class="buybox">
            <div>
                <div class="eyebrow">{{ $car->brand }} · {{ $car->year }} · {{ $car->body_type }}</div>
                <h1 style="margin-top:8px">{{ $car->model }}</h1>
            </div>
            <div>
                <div class="price">{{ $car->price_formatted }}</div>
                <div class="monthly" style="font-size:1rem">ou dès <b>{{ $car->monthly_formatted }}</b>/mois avec 30 % d'apport</div>
            </div>
            <span class="stock">{{ $car->stock > 0 ? $car->stock.' en stock · livraison rapide' : 'Sur commande' }}</span>
            <div class="key-specs">
                <div><small>Couleur</small><strong>{{ $car->color_name }}</strong></div>
                <div><small>État</small><strong>{{ $car->mileage == 0 ? 'Neuf' : 'Occasion' }}</strong></div>
                <div><small>Garantie</small><strong>Incluse</strong></div>
            </div>
            <a href="#essai" class="btn btn-accent btn-block">Réserver un essai à domicile</a>
            <a href="{{ route('showroom', $car->slug) }}" class="btn btn-ghost btn-block btn-3d">Voir en 3D dans le showroom</a>
            <div class="buybox-row">
                <a class="btn btn-whatsapp" data-wa-quote target="_blank" rel="noopener" href="https://wa.me/{{ config('app.shop_whatsapp') }}">Devis WhatsApp</a>
                <button class="icon-btn" data-fav="{{ $car->slug }}" aria-label="Ajouter aux favoris" title="Favori">♥</button>
                <button class="icon-btn" data-compare="{{ $car->slug }}" aria-label="Comparer" title="Comparer">⇄</button>
                <button class="icon-btn" data-share aria-label="Partager" title="Partager">↗</button>
            </div>
        </aside>
    </div>

    <nav class="tabs-nav">
        <a href="#credit">Crédit</a>
        <a href="#carburant">{{ str_contains(mb_strtolower($car->fuel), 'électrique') || str_contains(mb_strtolower($car->fuel), 'hybride') ? 'Économies' : 'Carburant' }}</a>
        <a href="#essai">Essai à domicile</a>
        <a href="#details">Équipements</a>
    </nav>

    <div class="stack">
        <div class="two-col">
            <div id="credit" class="panel" style="padding:0">@include('partials.finance', ['price' => $car->price])</div>
            <div id="carburant" class="panel" style="padding:0">@include('partials.savings', ['fuel' => $car->fuel])</div>
        </div>
        <div class="two-col">
            <div id="essai" class="panel">
                <div><div class="eyebrow">Essai gratuit</div><h2 style="margin-top:6px">Essayez-la chez vous</h2></div>
                @include('partials.reservation-form')
            </div>
            <div id="details" class="panel">
                <div><div class="eyebrow">Le véhicule</div><h2 style="margin-top:6px">À propos</h2></div>
                <p>{{ $car->description }}</p>
                @if ($car->features)
                    <ul class="checklist">@foreach ($car->features as $f)<li>{{ $f }}</li>@endforeach</ul>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($others->isNotEmpty())
<section style="padding-top:40px">
    <div class="container">
        <div class="section-head"><div><div class="eyebrow">À voir aussi</div><h2>Ils pourraient vous plaire</h2></div></div>
        <div class="grid-cars">@foreach ($others as $car)@include('partials.car-card')@endforeach</div>
    </div>
</section>
@endif
@endsection
