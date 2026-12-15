@extends('layouts.app')
@section('title', 'Nos voitures')

@section('content')
<div class="container page-head">
    <div class="eyebrow">Catalogue</div>
    <h1>Toutes nos <span class="gradient-text">voitures</span></h1>
    <p class="muted" style="margin-top:12px">{{ $cars->count() }} véhicule(s) disponible(s)</p>
</div>
<div class="container" style="padding-bottom:110px">
    <form class="filters" method="get">
        <input name="q" value="{{ request('q') }}" placeholder="Rechercher un modèle…">
        <select name="brand"><option value="">Toutes marques</option>@foreach ($brands as $b)<option @selected(request('brand') === $b)>{{ $b }}</option>@endforeach</select>
        <select name="fuel"><option value="">Énergie</option>@foreach ($fuels as $f)<option @selected(request('fuel') === $f)>{{ $f }}</option>@endforeach</select>
        <select name="max">
            <option value="">Budget max</option>
            @foreach ([20000000, 30000000, 50000000, 80000000] as $m)<option value="{{ $m }}" @selected(request('max') == $m)>{{ number_format($m, 0, ',', ' ') }} FCFA</option>@endforeach
        </select>
        <select name="sort">
            <option value="price">Prix croissant</option>
            <option value="price_desc" @selected(request('sort') === 'price_desc')>Prix décroissant</option>
            <option value="year" @selected(request('sort') === 'year')>Plus récentes</option>
            <option value="power" @selected(request('sort') === 'power')>Plus puissantes</option>
        </select>
        <button class="btn btn-primary btn-sm" style="justify-content:center">Filtrer</button>
    </form>
    <div class="grid-cars">
        @forelse ($cars as $car)
            @include('partials.car-card')
        @empty
            <p class="muted">Aucune voiture ne correspond à votre recherche. <a href="{{ route('cars.index') }}" style="color:var(--accent)">Réinitialiser</a></p>
        @endforelse
    </div>
</div>
@endsection
