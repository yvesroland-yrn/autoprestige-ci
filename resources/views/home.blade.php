@extends('layouts.app')

@section('content')
@php
    $slides = $featured->filter(fn ($c) => $c->image_url)->values();
    $first = $slides->first() ?? $hero;
    $slideData = $slides->map(fn ($c) => ['img' => $c->image_url, 'name' => $c->name, 'price' => $c->price_formatted, 'monthly' => $c->monthly_formatted, 'url' => route('cars.show', $c->slug)])->values();
@endphp
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <div>
                <div class="eyebrow">Abidjan · {{ $count }} véhicules disponibles</div>
                <h1 style="margin-top:16px">Votre voiture, <span class="accent">sans surprise.</span></h1>
                <p class="lead">De vraies photos, des prix clairs en FCFA, votre mensualité calculée en direct et l'essai gratuit devant chez vous.</p>
            </div>
            <form class="quick-search" action="{{ route('cars.index') }}" method="get">
                <select name="max" aria-label="Budget">
                    <option value="">Tous budgets</option>
                    @foreach ([20000000, 25000000, 35000000, 50000000] as $m)<option value="{{ $m }}">Jusqu'à {{ number_format($m / 1000000, 0) }} M FCFA</option>@endforeach
                </select>
                <select name="fuel" aria-label="Énergie">
                    <option value="">Toutes énergies</option>
                    @foreach ($fuels as $f)<option>{{ $f }}</option>@endforeach
                </select>
                <button class="btn btn-dark">Voir les voitures</button>
            </form>
            <a href="{{ route('showroom') }}" class="hero-3d">Entrer dans le showroom 3D <span aria-hidden="true">→</span></a>
        </div>
        @if ($first)
        <a href="{{ route('cars.show', $first->slug) }}" class="hero-photo" id="heroPhoto" data-slides='@json($slideData)'>
            @if ($first->image_url)<img src="{{ $first->image_url }}" alt="{{ $first->name }}, photo réelle">@endif
            @if ($slides->count() > 1)
                <div class="hero-dots">@foreach ($slides as $i => $s)<button type="button" class="{{ $i === 0 ? 'on' : '' }}" data-go="{{ $i }}" aria-label="{{ $s->name }}"></button>@endforeach</div>
            @endif
            <div class="hero-tag">
                <div>
                    <strong data-h="name">{{ $first->name }}</strong>
                    <span class="monthly">dès <b data-h="monthly">{{ $first->monthly_formatted }}</b>/mois</span>
                </div>
                <div style="text-align:right">
                    <div class="price" data-h="price">{{ $first->price_formatted }}</div>
                    <span class="stock">En stock</span>
                </div>
            </div>
        </a>
        @endif
    </div>
    <div class="container trust">
        <div><strong>Photos réelles</strong><span>Chaque voiture est photographiée chez nous, pas de photo de catalogue.</span></div>
        <div><strong>Essai à domicile</strong><span>On vient avec la voiture à Abidjan, au créneau de votre choix.</span></div>
        <div><strong>Crédit en direct</strong><span>Votre mensualité en FCFA, calculée avant de vous déplacer.</span></div>
        <div><strong>Devis WhatsApp</strong><span>Prix, financement et options envoyés en un message.</span></div>
    </div>
</section>

<section style="padding-top:40px">
    <div class="container">
        <div class="section-head">
            <div>
                <div class="eyebrow">En stock maintenant</div>
                <h2>Disponibles tout de suite, prix affichés.</h2>
            </div>
            <a href="{{ route('cars.index') }}" class="btn btn-ghost">Tout le stock →</a>
        </div>
        <div class="grid-cars">
            @foreach ($featured as $car)
                @include('partials.car-card')
            @endforeach
        </div>
    </div>
</section>

<section class="section-dark" id="outils">
    <div class="container">
        <div class="section-head">
            <div>
                <div class="eyebrow">Outils exclusifs</div>
                <h2>Décidez avec les vrais chiffres.</h2>
            </div>
            <p class="muted" style="max-width:40ch">Mensualité, économies de carburant, comparaison point par point : tout se calcule ici, avant même de nous appeler.</p>
        </div>
        <div class="tools">
            @include('partials.finance', ['cars' => $all])
            <div style="display:grid;gap:20px">
                @include('partials.savings')
                <a href="{{ route('compare') }}" class="tool" style="display:flex;justify-content:space-between;align-items:center;gap:20px">
                    <div><div class="eyebrow">Comparateur</div><h3 style="margin-top:6px">Mettez 3 voitures côte à côte</h3><p class="muted">Prix, mensualité, puissance, autonomie : le meilleur chiffre est mis en avant.</p></div>
                    <span class="arrow">→</span>
                </a>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="section-head">
            <div>
                <div class="eyebrow">Comment ça marche</div>
                <h2>De l'écran au volant en 4 étapes.</h2>
            </div>
        </div>
        <div class="steps">
            <div class="step"><h3>Choisissez</h3><p class="muted">Vraies photos, prix et fiche complète de chaque voiture en stock.</p></div>
            <div class="step"><h3>Simulez</h3><p class="muted">Apport, durée, mensualité : vous savez exactement où vous allez.</p></div>
            <div class="step"><h3>Essayez chez vous</h3><p class="muted">Un conseiller vient avec la voiture, au jour et à l'heure choisis.</p></div>
            <div class="step"><h3>Roulez</h3><p class="muted">Papiers prêts, livraison partout en Côte d'Ivoire.</p></div>
        </div>
    </div>
</section>

<section style="padding-top:0">
    <div class="container">
        <div class="cta">
            <h2>Essayez votre future voiture devant chez vous.</h2>
            <div>
                <a href="{{ route('contact') }}" class="btn btn-dark">Réserver un essai</a>
                <a href="https://wa.me/{{ config('app.shop_whatsapp') }}" target="_blank" rel="noopener" class="btn btn-light">WhatsApp</a>
            </div>
        </div>
    </div>
</section>
@endsection
