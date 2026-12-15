@extends('layouts.app')

@section('content')
<header class="hero">
    <div class="scene-wrap">
        <canvas id="heroScene" data-showroom data-scroll data-shift data-color="{{ $hero->color_hex ?? '#c9c4bc' }}"></canvas>
    </div>
    <div class="container hero-content">
        <div class="eyebrow">Showroom digital · Abidjan</div>
        <h1>Votre prochaine voiture, <span class="gradient-text">en 3D.</span></h1>
        <p class="lead">Faites tourner chaque modèle, changez sa couleur, démarrez le moteur… puis réservez votre essai en un clic. Électrique, hybride ou essence : livraison rapide partout en Côte d'Ivoire.</p>
        <div class="hero-actions">
            <a href="{{ route('cars.index') }}" class="btn btn-primary">Voir le catalogue →</a>
            <button class="btn btn-ghost" data-target="heroScene" data-drive><span>Démarrer le moteur</span></button>
        </div>
        <div class="hero-stats">
            <div><strong data-count="{{ $count }}">0</strong><span>véhicules en stock</span></div>
            <div><strong data-count="{{ $brands }}">0</strong><span>marques</span></div>
            <div><strong data-count="98">0</strong><span>% clients satisfaits</span></div>
        </div>
    </div>
    @if ($hero)
    <a href="{{ route('cars.show', $hero->slug) }}" class="hero-badge">
        <div class="eyebrow" style="font-size:.65rem">À la une</div>
        <div style="font-weight:600;font-size:1.1rem">{{ $hero->name }}</div>
        <div class="price">{{ $hero->price_formatted }}</div>
    </a>
    @endif
    <div class="scroll-hint">Défiler</div>
</header>

<div class="marquee">
    <div class="marquee-track">
        @for ($i = 0; $i < 2; $i++)
            <span>BYD</span><span>CHANGAN</span><span>TOYOTA</span><span>MERCEDES-BENZ</span><span>HYUNDAI</span><span>TESLA</span><span>GEELY</span><span>KIA</span>
        @endfor
    </div>
</div>

<section>
    <div class="container">
        <div class="section-head reveal">
            <div>
                <div class="eyebrow">Arrivages récents</div>
                <h2>Nos modèles <span class="gradient-text">vedettes</span></h2>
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

<section id="configurateur">
    <div class="container">
        <div class="section-head reveal">
            <div>
                <div class="eyebrow">Configurateur</div>
                <h2>Choisissez votre <span class="gradient-text">teinte</span></h2>
            </div>
            <p class="muted" style="max-width:40ch">Faites pivoter la voiture à la souris ou au doigt, zoomez, et testez les couleurs disponibles en temps réel.</p>
        </div>
        <div class="configurator reveal">
            <div class="viewer scene-wrap">
                <canvas id="configScene" data-showroom data-controls data-color="#2a4a9a"></canvas>
                <div class="hint">🖱️ Glisser pour tourner · molette pour zoomer</div>
            </div>
            <div class="panel">
                <div>
                    <div class="eyebrow">Peinture</div>
                    <h3 style="font-size:1.6rem;margin-top:6px" data-color-label>Bleu Outremer</h3>
                </div>
                <div class="swatches">
                    @foreach ([['#2a4a9a','Bleu Outremer'],['#c9c4bc','Gris Aurore'],['#121316','Noir Onyx'],['#e6e6e3','Blanc Glacier'],['#8e1b22','Rouge Carmin'],['#4f5d6e','Bleu Acier'],['#2f5a3c','Vert Forêt'],['#c8a24a','Or Sahel']] as $i => [$hex, $name])
                        <button class="swatch {{ $i === 0 ? 'active' : '' }}" style="background:{{ $hex }}" data-target="configScene" data-color-swatch="{{ $hex }}" data-color-name="{{ $name }}" aria-label="{{ $name }}"></button>
                    @endforeach
                </div>
                <button class="btn btn-ghost" data-target="configScene" data-drive><span>Démarrer le moteur</span></button>
                <p class="muted">Peinture nacrée avec vernis céramique, jantes alliage diamantées et signature lumineuse LED. Toutes nos voitures sont livrées avec carte grise, contrôle technique et garantie.</p>
                <a href="{{ route('cars.index') }}" class="btn btn-primary" style="justify-content:center">Trouver ce modèle</a>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="section-head reveal">
            <div>
                <div class="eyebrow">Pourquoi nous</div>
                <h2>Acheter <span class="gradient-text">l'esprit tranquille</span></h2>
            </div>
        </div>
        <div class="features">
            <div class="feature reveal" data-tilt><div class="icon">🛡️</div><h3>Garantie incluse</h3><p class="muted">Chaque véhicule est contrôlé en 120 points et garanti jusqu'à 2 ans.</p></div>
            <div class="feature reveal" data-tilt><div class="icon">💳</div><h3>Paiement flexible</h3><p class="muted">Comptant, Mobile Money, virement ou financement en plusieurs mensualités.</p></div>
            <div class="feature reveal" data-tilt><div class="icon">🚚</div><h3>Livraison rapide</h3><p class="muted">Livraison à domicile à Abidjan et dans tout le pays, papiers prêts.</p></div>
            <div class="feature reveal" data-tilt><div class="icon">⚡</div><h3>Experts électrique</h3><p class="muted">Installation de borne de recharge et formation à la prise en main.</p></div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="cta reveal">
            <h2>Prêt à prendre le volant ? Réservez votre essai gratuit.</h2>
            <div style="display:flex;gap:12px;flex-wrap:wrap">
                <a href="{{ route('contact') }}" class="btn btn-primary">Réserver un essai</a>
                <a href="https://wa.me/{{ config('app.shop_whatsapp') }}" target="_blank" rel="noopener" class="btn btn-whatsapp">WhatsApp</a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script type="module" src="{{ asset('js/car3d.js') }}"></script>
@endpush
