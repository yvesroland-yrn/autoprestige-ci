@if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if (session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
@if ($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
<form class="form" method="post" action="{{ route('reserve') }}">
    @csrf
    <div class="segmented">
        <input type="radio" name="type" id="t-achat" value="achat" @checked(old('type', 'achat') === 'achat')><label for="t-achat">Acheter</label>
        <input type="radio" name="type" id="t-essai" value="essai" @checked(old('type') === 'essai')><label for="t-essai">Essai</label>
        <input type="radio" name="type" id="t-info" value="info" @checked(old('type') === 'info')><label for="t-info">Infos</label>
    </div>
    @isset($car)
        <input type="hidden" name="car_id" value="{{ $car->id }}">
        <input type="hidden" name="color_choice" value="{{ old('color_choice', $car->color_name) }}">
    @else
        <div><label>Véhicule</label>
            <select name="car_id"><option value="">Je ne sais pas encore</option>@foreach ($cars as $c)<option value="{{ $c->id }}">{{ $c->name }} · {{ $c->price_formatted }}</option>@endforeach</select>
        </div>
    @endisset
    <div class="row">
        <div><label>Nom complet</label><input name="name" required value="{{ old('name') }}" placeholder="Kouassi Jean"></div>
        <div><label>Téléphone</label><input name="phone" required value="{{ old('phone') }}" placeholder="+225 07 …"></div>
    </div>
    <div><label>E-mail (facultatif)</label><input type="email" name="email" value="{{ old('email') }}"></div>
    <div><label>Message</label><textarea name="message" rows="3" placeholder="Date d'essai souhaitée, reprise de véhicule, financement…">{{ old('message') }}</textarea></div>
    <button class="btn btn-primary" style="justify-content:center">Envoyer ma demande</button>
</form>
