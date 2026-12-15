<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#03121a">
    <title>@yield('title', 'Voitures neuves et occasions en 3D') · {{ config('app.name') }}</title>
    <meta name="description" content="@yield('description', 'Achetez votre voiture à Abidjan : BYD, Changan, Toyota, Mercedes… Découvrez chaque modèle en 3D, réservez un essai et payez en toute confiance.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400;1,500&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script type="importmap">
    { "imports": {
        "three": "{{ asset('vendor/three/three.module.js') }}",
        "three/addons/": "{{ asset('vendor/three/addons/') }}/"
    } }
    </script>
</head>
<body>
    <canvas id="iceBg" aria-hidden="true"></canvas>
    <nav class="nav" id="nav">
        <div class="container">
            <a href="{{ route('home') }}" class="logo"><span class="logo-mark">A</span>{{ config('app.name') }}</a>
            <div class="nav-links" id="navLinks">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Accueil</a>
                <a href="{{ route('cars.index') }}" class="{{ request()->routeIs('cars.*') ? 'active' : '' }}">Nos voitures</a>
                <a href="{{ route('home') }}#configurateur">Configurateur</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
                <a href="{{ route('cars.index') }}" class="btn btn-primary btn-sm">Acheter</a>
            </div>
            <button class="burger" id="burger" aria-label="Menu">☰</button>
        </div>
    </nav>

    @yield('content')

    <footer>
        <div class="container">
            <div>
                <div class="logo" style="margin-bottom:10px"><span class="logo-mark">A</span>{{ config('app.name') }}</div>
                <p>Vente de véhicules neufs et d'occasion · {{ config('app.shop_address') }}</p>
            </div>
            <div>
                <p>📞 {{ config('app.shop_phone') }}</p>
                <p>© {{ date('Y') }} {{ config('app.name') }} · <a href="{{ route('admin.login') }}">Espace vendeur</a></p>
            </div>
        </div>
    </footer>

    <a class="wa-float" href="https://wa.me/{{ config('app.shop_whatsapp') }}?text={{ urlencode('Bonjour, je suis intéressé par une voiture sur votre site.') }}" target="_blank" rel="noopener" aria-label="WhatsApp">💬</a>

    <script src="{{ asset('js/ice.js') }}" defer></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
