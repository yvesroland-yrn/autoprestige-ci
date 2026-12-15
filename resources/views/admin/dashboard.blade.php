@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('content')
<div class="container page-head" style="padding-bottom:20px">
    <div class="section-head" style="margin-bottom:0">
        <div><div class="eyebrow">Espace vendeur</div><h1 style="font-size:2.8rem">Tableau de bord</h1></div>
        <div style="display:flex;gap:10px">
            <a href="{{ route('admin.cars.create') }}" class="btn btn-primary">+ Ajouter une voiture</a>
            <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-ghost">Déconnexion</button></form>
        </div>
    </div>
</div>
<div class="container" style="padding-bottom:100px">
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="stats">
        <div class="spec"><small>Modèles</small><strong>{{ $stats['cars'] }}</strong></div>
        <div class="spec"><small>Véhicules en stock</small><strong>{{ $stats['stock'] }}</strong></div>
        <div class="spec"><small>Valeur du stock</small><strong>{{ number_format($stats['value'], 0, ',', ' ') }} FCFA</strong></div>
        <div class="spec"><small>Nouvelles demandes</small><strong>{{ $stats['new'] }}</strong></div>
    </div>

    <div class="card-box">
        <h2 style="font-size:1.5rem;margin-bottom:14px">Demandes clients</h2>
        <table class="admin-table">
            <tr><th>Date</th><th>Client</th><th>Type</th><th>Véhicule</th><th>Message</th><th>Statut</th></tr>
            @forelse ($reservations as $r)
                <tr>
                    <td>{{ $r->created_at->format('d/m H:i') }}</td>
                    <td><strong>{{ $r->name }}</strong><br><a href="tel:{{ $r->phone }}" class="muted">{{ $r->phone }}</a>@if($r->email)<br><span class="muted">{{ $r->email }}</span>@endif</td>
                    <td>{{ ucfirst($r->type) }}</td>
                    <td>{{ $r->car?->name ?? '—' }}@if($r->color_choice)<br><span class="muted">{{ $r->color_choice }}</span>@endif</td>
                    <td class="muted" style="max-width:260px">{{ $r->message }}</td>
                    <td>
                        <form method="post" action="{{ route('admin.reservations.status', $r) }}">@csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()" style="padding:6px 10px">
                                @foreach (['nouveau', 'contacte', 'vendu', 'annule'] as $s)<option value="{{ $s }}" @selected($r->status === $s)>{{ ucfirst($s) }}</option>@endforeach
                            </select>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">Aucune demande pour l'instant.</td></tr>
            @endforelse
        </table>
    </div>

    <div class="card-box">
        <h2 style="font-size:1.5rem;margin-bottom:14px">Véhicules</h2>
        <table class="admin-table">
            <tr><th></th><th>Véhicule</th><th>Prix</th><th>Stock</th><th>Vedette</th><th></th></tr>
            @foreach ($cars as $car)
                <tr>
                    <td><span class="swatch" style="display:inline-block;width:22px;height:22px;background:{{ $car->color_hex }}"></span></td>
                    <td><a href="{{ route('cars.show', $car->slug) }}"><strong>{{ $car->name }}</strong></a><br><span class="muted">{{ $car->year }} · {{ $car->fuel }}</span></td>
                    <td>{{ $car->price_formatted }}</td>
                    <td>{{ $car->stock }}</td>
                    <td>{{ $car->featured ? '★' : '' }}</td>
                    <td style="white-space:nowrap">
                        <a href="{{ route('admin.cars.edit', $car) }}" class="btn btn-ghost btn-sm">Modifier</a>
                        <form method="post" action="{{ route('admin.cars.destroy', $car) }}" style="display:inline" onsubmit="return confirm('Supprimer ce véhicule ?')">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm" style="color:var(--danger)">Supprimer</button></form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection
