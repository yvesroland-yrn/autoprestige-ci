@extends('layouts.app')

@section('content')
@php
    $slides = ($featured->isNotEmpty() ? $featured : collect([$hero]))->filter()->values()->map(fn ($c) => [
        'brand' => $c->brand,
        'model' => $c->model,
        'sub' => trim($c->year.' · '.$c->body_type.($c->power_hp ? ' · '.$c->power_hp.' ch' : '')),
        'notes' => mb_strtolower(collect([$c->fuel, $c->range_km ? $c->range_km.' km d\'autonomie' : null, $c->transmission])->filter()->join(', ')),
        'price' => $c->price_formatted,
        'color' => $c->color_hex,
        'image' => $c->image_url,
        'url' => route('cars.show', $c->slug),
    ]);
    $first = $slides->first();
@endphp
<header class="showcase" id="showcase" data-slides='@json($slides)'>
    <div class="scene-wrap">
        <canvas id="heroScene" data-showroom data-scroll data-shift data-color="{{ $first['color'] ?? '#c9c4bc' }}"></canvas>
    </div>
    <div class="container showcase-inner">
        @if ($first)
        <article class="stone" id="stone">
            <div class="stone-body" data-stone>
                <div class="eyebrow" data-f="brand">{{ $first['brand'] }}</div>
                <h1 data-f="model">{{ $first['model'] }}</h1>
                <div class="sub" data-f="sub">{{ $first['sub'] }}</div>
                <p class="notes" data-f="notes">{{ $first['notes'] }}</p>
                <div class="price" data-f="price">{{ $first['price'] }}</div>
            </div>
            <div class="stone-actions">
                <a href="{{ $first['url'] }}" class="btn btn-primary" data-f-href="url">Découvrir en 3D</a>
                <a href="{{ route('contact') }}" class="link-under">Réserver un essai gratuit</a>
            </div>
        </article>
        @endif
    </div>
    <div class="showcase-title">Showroom digital · Abidjan · {{ $count }} véhicules · {{ $brands }} marques</div>
    @if ($slides->count() > 1)
    <div class="rail">
        <button class="rail-arrow" data-prev aria-label="Modèle précédent">←</button>
        <div class="rail-thumbs">
            @foreach ($slides as $i => $s)
                <button class="rail-thumb {{ $i === 0 ? 'active' : '' }}" data-go="{{ $i }}" aria-label="{{ $s['brand'] }} {{ $s['model'] }}" style="background:{{ $s['color'] }}">
                    @if ($s['image'])<img src="{{ $s['image'] }}" alt="" loading="lazy">@endif
                </button>
            @endforeach
        </div>
        <span class="rail-count"><b data-idx>01</b> / {{ str_pad($slides->count(), 2, '0', STR_PAD_LEFT) }}</span>
        <button class="rail-arrow" data-next aria-label="Modèle suivant">→</button>
        <div class="rail-progress"><i></i></div>
    </div>
    @endif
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
        <div class="cta stone reveal">
            <h2>Prêt à prendre le volant ? <span class="gradient-text">Réservez votre essai.</span></h2>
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
