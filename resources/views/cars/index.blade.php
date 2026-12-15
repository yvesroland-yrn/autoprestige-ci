@extends('layouts.app')
@section('title', 'Véhicules en stock')

@section('content')
<div class="container page-head">
    <div class="eyebrow">Catalogue</div>
    <h1>Véhicules en stock</h1>
    <p class="muted" style="margin-top:10px">{{ $cars->count() }} véhicule(s) · vraies photos · prix et mensualités en FCFA</p>
</div>
<div class="container" style="padding-bottom:90px">
    <form class="filters" method="get">
        <input name="q" value="{{ request('q') }}" placeholder="Rechercher une marque, un modèle…" aria-label="Recherche">
        <select name="brand" aria-label="Marque"><option value="">Toutes marques</option>@foreach ($brands as $b)<option @selected(request('brand') === $b)>{{ $b }}</option>@endforeach</select>
        <select name="fuel" aria-label="Énergie"><option value="">Toutes énergies</option>@foreach ($fuels as $f)<option @selected(request('fuel') === $f)>{{ $f }}</option>@endforeach</select>
        <select name="max" aria-label="Budget">
            <option value="">Tous budgets</option>
            @foreach ([20000000, 25000000, 35000000, 50000000, 80000000] as $m)<option value="{{ $m }}" @selected(request('max') == $m)>Jusqu'à {{ number_format($m / 1000000, 0) }} M FCFA</option>@endforeach
        </select>
        <select name="sort" aria-label="Tri">
            <option value="price">Prix croissant</option>
            <option value="price_desc" @selected(request('sort') === 'price_desc')>Prix décroissant</option>
            <option value="year" @selected(request('sort') === 'year')>Plus récentes</option>
            <option value="power" @selected(request('sort') === 'power')>Plus puissantes</option>
        </select>
        <button class="btn btn-dark">Filtrer</button>
    </form>
    <div class="chips">
        <button class="chip" type="button" data-fav-filter>♥ Mes favoris</button>
        @foreach ($fuels as $f)
            <a class="chip {{ request('fuel') === $f ? 'on' : '' }}" href="{{ route('cars.index', ['fuel' => $f]) }}">{{ $f }}</a>
        @endforeach
        @if (request()->hasAny(['q', 'brand', 'fuel', 'max', 'sort']))<a class="chip" href="{{ route('cars.index') }}">Tout effacer ×</a>@endif
    </div>
    <div class="grid-cars">
        @forelse ($cars as $car)
            @include('partials.car-card')
        @empty
            <div class="empty"><h3>Aucune voiture ne correspond.</h3><p class="muted" style="margin:8px 0 16px">Dites-nous ce que vous cherchez, on vous la trouve.</p><a href="https://wa.me/{{ config('app.shop_whatsapp') }}" class="btn btn-whatsapp" target="_blank" rel="noopener">Demander sur WhatsApp</a></div>
        @endforelse
        <div class="empty" data-fav-empty hidden><h3>Pas encore de favoris.</h3><p class="muted" style="margin-top:8px">Touchez ♥ sur une voiture pour la garder ici.</p></div>
    </div>
</div>
@endsection
