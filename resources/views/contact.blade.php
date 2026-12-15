@extends('layouts.app')
@section('title', 'Essai à domicile et contact')

@section('content')
<div class="container page-head">
    <div class="eyebrow">Essai gratuit</div>
    <h1>On vient chez vous<br>avec la voiture.</h1>
    <p class="muted" style="margin-top:10px;max-width:56ch">Choisissez le véhicule, le jour et le créneau. Un conseiller vous rappelle pour confirmer, puis vient à votre domicile ou à votre bureau à Abidjan.</p>
</div>
<div class="container two-col" style="padding-bottom:90px;align-items:start">
    <div class="panel">@include('partials.reservation-form')</div>
    <div class="panel">
        <h2>Showroom</h2>
        <p>📍 {{ config('app.shop_address') }}</p>
        <p>📞 <a href="tel:{{ preg_replace('/\s+/', '', config('app.shop_phone')) }}">{{ config('app.shop_phone') }}</a></p>
        <p>🕘 Lundi – samedi · 8 h – 19 h</p>
        <a class="btn btn-whatsapp" href="https://wa.me/{{ config('app.shop_whatsapp') }}" target="_blank" rel="noopener">Écrire sur WhatsApp</a>
    </div>
</div>
@endsection
