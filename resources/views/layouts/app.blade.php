<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f4f3ef">
    <title>@yield('title', 'Voitures neuves à Abidjan, prix et mensualités en FCFA') · {{ config('app.name') }}</title>
    <meta name="description" content="@yield('description', 'Achetez votre voiture à Abidjan : vraies photos, prix clairs en FCFA, simulateur de crédit, comparateur et essai à domicile.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body data-wa="{{ config('app.shop_whatsapp') }}">
    <header class="topbar" id="nav">
        <div class="container topbar-in">
            <a href="{{ route('home') }}" class="logo">{{ config('app.name') }}</a>
            <nav class="nav-links" id="navLinks">
                <a href="{{ route('cars.index') }}" class="{{ request()->routeIs('cars.*') ? 'active' : '' }}">Véhicules en stock</a>
                <a href="{{ route('showroom') }}" class="nav-3d">Showroom 3D</a>
                <a href="{{ route('home') }}#outils">Simulateurs</a>
                <a href="{{ route('compare') }}" class="{{ request()->routeIs('compare') ? 'active' : '' }}">Comparer <span class="pill-count" data-compare-count hidden>0</span></a>
                <a href="{{ route('cars.index') }}?favoris=1">Favoris <span class="pill-count" data-fav-count hidden>0</span></a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Essai à domicile</a>
            </nav>
            <a class="btn btn-dark btn-sm nav-cta" href="https://wa.me/{{ config('app.shop_whatsapp') }}" target="_blank" rel="noopener">WhatsApp</a>
            <button class="burger" id="burger" aria-label="Menu" aria-expanded="false"><span></span><span></span></button>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container footer-grid">
            <div>
                <div class="logo">{{ config('app.name') }}</div>
                <p class="muted">Vente de véhicules neufs et d'occasion.<br>{{ config('app.shop_address') }}</p>
            </div>
            <div>
                <h4>Acheter</h4>
                <a href="{{ route('cars.index') }}">Véhicules en stock</a>
                <a href="{{ route('showroom') }}">Showroom 3D</a>
                <a href="{{ route('compare') }}">Comparateur</a>
                <a href="{{ route('home') }}#outils">Simulateur de crédit</a>
            </div>
            <div>
                <h4>Nous joindre</h4>
                <a href="tel:{{ preg_replace('/\s+/', '', config('app.shop_phone')) }}">{{ config('app.shop_phone') }}</a>
                <a href="https://wa.me/{{ config('app.shop_whatsapp') }}" target="_blank" rel="noopener">WhatsApp</a>
                <span class="muted">Lun – Sam · 8 h – 19 h</span>
            </div>
            <div>
                <h4>Espace pro</h4>
                <a href="{{ route('admin.login') }}">Espace vendeur</a>
                <span class="muted">© {{ date('Y') }} {{ config('app.name') }}</span>
            </div>
        </div>
    </footer>

    <div class="compare-bar" id="compareBar" hidden>
        <div class="container compare-bar-in">
            <span><strong data-compare-count>0</strong> véhicule(s) à comparer</span>
            <div>
                <button class="btn btn-ghost btn-sm" data-compare-clear>Vider</button>
                <a class="btn btn-accent btn-sm" href="{{ route('compare') }}">Comparer maintenant</a>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
