@extends('layouts.app')
@section('title', 'Espace vendeur')
@section('content')
<div class="container page-head" style="max-width:460px">
    <div class="eyebrow">Espace vendeur</div>
    <h1 style="font-size:2.6rem;margin-bottom:24px">Connexion</h1>
    @if (session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
    @if ($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
    <form class="form panel" method="post" action="{{ route('admin.login') }}">
        @csrf
        <div><label>Mot de passe administrateur</label><input type="password" name="password" required autofocus></div>
        <button class="btn btn-primary" style="justify-content:center">Se connecter</button>
    </form>
</div>
@endsection
