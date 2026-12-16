<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0c0c0c">
    <title>{{ $car->name }} en 3D · Showroom · {{ config('app.name') }}</title>
    <meta name="description" content="Visitez notre showroom 3D : tournez autour de la {{ $car->name }}, changez sa peinture, allumez les phares, puis réservez votre essai.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="modulepreload" href="{{ asset('vendor/three/three.module.js') }}">
    <link rel="preload" href="{{ $car->model_3d_url }}" as="fetch" crossorigin>
    <script type="importmap">
    { "imports": {
        "three": "{{ asset('vendor/three/three.module.js') }}",
        "three/addons/": "{{ asset('vendor/three/addons') }}/"
    } }
    </script>
</head>
@php($clientCars = $cars->map(fn ($c) => $c->toClient())->values())
<body class="sr-body" data-wa="{{ config('app.shop_whatsapp') }}">
<div class="sr" id="showroom" data-current="{{ $car->slug }}" data-cars='@json($clientCars)'>
    <header class="sr-top">
        <a href="{{ route('home') }}" class="logo">{{ config('app.name') }}</a>
        <nav class="sr-nav">
            <a class="on" href="{{ route('showroom') }}">Showroom 3D</a>
            <a href="{{ route('cars.index') }}">Véhicules</a>
            <a href="{{ route('compare') }}">Comparer</a>
            <a href="{{ route('home') }}#outils">Simulateurs</a>
        </nav>
        <a class="btn btn-accent btn-sm" data-f="book" href="{{ route('cars.show', $car->slug) }}#essai">Réserver un essai</a>
    </header>

    <div class="sr-main">
        <div class="sr-stage">
            <canvas id="srCanvas" aria-label="Voiture en 3D, glisser pour tourner"></canvas>
            <a class="sr-back" href="{{ route('cars.index') }}">← Retour au catalogue</a>
            <div class="sr-loader"><span>Chargement du modèle 3D</span><b data-progress>0 %</b></div>
            <div class="sr-error">La 3D ne s'affiche pas sur cet appareil. <a href="{{ route('cars.show', $car->slug) }}" data-f="sheet">Voir la fiche et les photos</a></div>
            <div class="sr-views" role="group" aria-label="Vues">
                <button data-view="troisquarts" class="on">Trois-quarts</button>
                <button data-view="avant">Avant</button>
                <button data-view="cote">Côté</button>
                <button data-view="arriere">Arrière</button>
                <button data-view="dessus">Dessus</button>
                <span>ou glissez pour tourner</span>
            </div>
            <div class="sr-photo" hidden><img src="{{ $car->image_url }}" alt="Photo réelle du véhicule"><span>Photo réelle · toucher pour fermer</span></div>
        </div>

        <aside class="sr-panel">
            <div>
                <div class="sr-eyebrow" data-f="brand">{{ $car->brand }} · {{ $car->year }} · {{ $car->body_type }}</div>
                <h1 data-f="name">{{ $car->name }}</h1>
                <p class="sr-desc" data-f="desc">{{ $car->description }}</p>
            </div>

            <div class="sr-block">
                <div class="sr-label">Peinture <span data-f="paintName">{{ $car->color_name }}</span></div>
                <div class="sr-swatches" data-f="paints"></div>
            </div>
            <div class="sr-block">
                <div class="sr-label">Mur du hall</div>
                <div class="sr-seg">
                    <button data-wall="jaune" class="on">Jaune</button>
                    <button data-wall="blanc">Blanc</button>
                    <button data-wall="ardoise">Ardoise</button>
                    <button data-wall="orange">Orange</button>
                </div>
            </div>
            <label class="sr-toggle"><span>Phares</span><input type="checkbox" data-lights><i></i></label>

            <div class="sr-specs" data-f="specs"></div>

            <div class="sr-actions">
                <a class="btn btn-whatsapp btn-sm" data-f="wa" target="_blank" rel="noopener" href="https://wa.me/{{ config('app.shop_whatsapp') }}">Devis WhatsApp</a>
                <button class="btn btn-sm sr-btn-ghost" data-f="photo">Voir la photo réelle</button>
            </div>
            <p class="sr-note" data-f="illus">Modèle 3D d'illustration : la forme exacte du véhicule est sur la photo réelle. <a href="{{ route('cars.show', $car->slug) }}" data-f="sheet">Fiche complète</a></p>
            <p class="sr-credit" data-f="credit">Modèle 3D « Car Concept » : Eric Chadwick / Darmstadt Graphics Group, licence <a href="https://creativecommons.org/licenses/by/4.0/deed.fr" target="_blank" rel="noopener">CC BY 4.0</a>.</p>

            <div class="sr-nextprev">
                <button class="btn sr-btn-ghost" data-prev><small>Précédente</small><span data-f="prevName"></span></button>
                <button class="btn btn-accent" data-next><small>Voiture suivante · <span data-f="count"></span></small><span data-f="nextName"></span></button>
            </div>
        </aside>
    </div>
</div>
<script type="module" src="{{ asset('js/showroom.js') }}"></script>
</body>
</html>
