@extends('layouts.app')
@section('title', 'Comparateur')

@section('content')
<div class="container page-head">
    <div class="eyebrow">Comparateur</div>
    <h1>Côte à côte</h1>
    <p class="muted" style="margin-top:10px">Jusqu'à 3 voitures. Le meilleur chiffre de chaque ligne est marqué en vert.</p>
</div>
<div class="container" style="padding-bottom:90px" id="compareApp" data-cars='@json($cars->map->toClient())'>
    <div class="compare-wrap" data-compare-table></div>
    <div style="margin-top:30px">
        <h3 style="font-size:1.3rem;margin-bottom:14px" data-pick-title>Ajouter une voiture</h3>
        <div class="compare-pick" data-compare-pick></div>
    </div>
</div>
@endsection
