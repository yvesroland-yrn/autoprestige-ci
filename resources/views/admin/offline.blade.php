@extends('layouts.app')
@section('title', 'Base de données non connectée')
@section('content')
<div class="container page-head" style="max-width:720px">
    <div class="eyebrow">Admin</div>
    <h1 style="font-size:2.4rem;margin-bottom:20px">La base MySQL n'est pas encore connectée</h1>
    <div class="card-box">
        <p class="muted">Le site affiche actuellement le catalogue de démonstration. Pour gérer vos voitures et recevoir les réservations, renseignez les variables <code>DB_HOST</code>, <code>DB_PORT</code>, <code>DB_DATABASE</code>, <code>DB_USERNAME</code> et <code>DB_PASSWORD</code>, puis lancez <code>php artisan migrate --seed</code>. Les étapes détaillées sont dans le fichier README du projet.</p>
    </div>
    <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-ghost">Se déconnecter</button></form>
</div>
@endsection
