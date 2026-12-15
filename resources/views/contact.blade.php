@extends('layouts.app')
@section('title', 'Contact et essais')

@section('content')
<div class="container page-head">
    <div class="eyebrow">Contact</div>
    <h1>Parlons de votre <span class="gradient-text">projet</span></h1>
</div>
<div class="container configurator" style="padding-bottom:110px">
    <div class="panel">@include('partials.reservation-form')</div>
    <div class="panel">
        <h3 style="font-size:1.5rem">Showroom</h3>
        <p class="muted">📍 {{ config('app.shop_address') }}</p>
        <p class="muted">📞 {{ config('app.shop_phone') }}</p>
        <p class="muted">🕘 Lun – Sam · 8h – 19h</p>
        <a class="btn btn-whatsapp" style="justify-content:center" href="https://wa.me/{{ config('app.shop_whatsapp') }}" target="_blank" rel="noopener">Écrire sur WhatsApp</a>
    </div>
</div>
@endsection
