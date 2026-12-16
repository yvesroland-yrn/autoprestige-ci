@extends('layouts.app')
@section('title', $car->exists ? 'Modifier '.$car->name : 'Nouvelle voiture')
@section('content')
<div class="container page-head" style="padding-bottom:20px">
    <a href="{{ route('admin.dashboard') }}" class="muted">← Tableau de bord</a>
    <h1 style="font-size:2.6rem;margin-top:10px">{{ $car->exists ? 'Modifier '.$car->name : 'Nouvelle voiture' }}</h1>
</div>
<div class="container" style="padding-bottom:100px;max-width:900px">
    @if ($errors->any())<div class="alert alert-error">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    <form class="form panel" method="post" enctype="multipart/form-data" action="{{ $car->exists ? route('admin.cars.update', $car) : route('admin.cars.store') }}">
        @csrf @if ($car->exists) @method('PUT') @endif
        <div class="row">
            <div><label>Marque</label><input name="brand" required value="{{ old('brand', $car->brand) }}"></div>
            <div><label>Modèle</label><input name="model" required value="{{ old('model', $car->model) }}"></div>
        </div>
        <div class="row">
            <div><label>Prix (FCFA)</label><input type="number" name="price" required value="{{ old('price', $car->price) }}"></div>
            <div><label>Année</label><input type="number" name="year" required value="{{ old('year', $car->year) }}"></div>
        </div>
        <div class="row">
            <div><label>Kilométrage</label><input type="number" name="mileage" required value="{{ old('mileage', $car->mileage ?? 0) }}"></div>
            <div><label>Énergie</label><input name="fuel" list="fuels" required value="{{ old('fuel', $car->fuel) }}"><datalist id="fuels"><option>Électrique</option><option>Hybride</option><option>Hybride rechargeable</option><option>Essence</option><option>Diesel</option></datalist></div>
        </div>
        <div class="row">
            <div><label>Boîte</label><input name="transmission" required value="{{ old('transmission', $car->transmission) }}"></div>
            <div><label>Carrosserie</label><input name="body_type" required value="{{ old('body_type', $car->body_type) }}"></div>
        </div>
        <div class="row">
            <div><label>Puissance (ch)</label><input type="number" name="power_hp" value="{{ old('power_hp', $car->power_hp) }}"></div>
            <div><label>Autonomie (km)</label><input type="number" name="range_km" value="{{ old('range_km', $car->range_km) }}"></div>
        </div>
        <div class="row">
            <div><label>Places</label><input type="number" name="seats" required value="{{ old('seats', $car->seats) }}"></div>
            <div><label>Stock</label><input type="number" name="stock" required value="{{ old('stock', $car->stock) }}"></div>
        </div>
        <div class="row">
            <div><label>Nom de la couleur</label><input name="color_name" required value="{{ old('color_name', $car->color_name) }}"></div>
            <div><label>Teinte (pastille de couleur)</label><input type="color" name="color_hex" value="{{ old('color_hex', $car->color_hex) }}" style="height:50px;padding:4px"></div>
        </div>
        <div><label>Photo (fichier)</label><input type="file" name="photo" accept="image/*"></div>
        <div><label>… ou adresse de l'image (URL ou chemin)</label><input name="image" value="{{ old('image', $car->image) }}" placeholder="https://… ou images/cars/ma-voiture.jpg"></div>
        <div><label>Modèle 3D (.glb) : adresse ou chemin</label><input name="model_3d" value="{{ old('model_3d', $car->model_3d) }}" placeholder="https://… ou models/ma-voiture.glb (vide = modèle d'illustration)"></div>
        <label style="display:flex;gap:10px;align-items:center"><input type="checkbox" name="model_3d_exact" value="1" style="width:auto" @checked(old('model_3d_exact', $car->model_3d_exact))> Ce modèle 3D est bien celui de cette voiture (retire la mention « illustration »)</label>
        <div><label>Description</label><textarea name="description" rows="4">{{ old('description', $car->description) }}</textarea></div>
        <div><label>Équipements (un par ligne)</label><textarea name="features_text" rows="5">{{ old('features_text', implode("\n", $car->features ?? [])) }}</textarea></div>
        <div><label>Lien (slug, facultatif)</label><input name="slug" value="{{ old('slug', $car->slug) }}"></div>
        <label style="display:flex;gap:10px;align-items:center"><input type="checkbox" name="featured" value="1" style="width:auto" @checked(old('featured', $car->featured))> Mettre en vedette sur l'accueil</label>
        <button class="btn btn-primary" style="justify-content:center">Enregistrer</button>
    </form>
</div>
@endsection
