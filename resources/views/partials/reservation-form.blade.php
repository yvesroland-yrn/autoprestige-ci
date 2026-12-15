@if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if (session('error'))<div class="alert alert-error">{{ session('error') }}@if (session('wa_fallback'))<br><a class="btn btn-whatsapp btn-sm" style="margin-top:10px" href="{{ session('wa_fallback') }}" target="_blank" rel="noopener">Envoyer sur WhatsApp</a>@endif</div>@endif
@if ($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
<form class="form" method="post" action="{{ route('reserve') }}" data-booking>
    @csrf
    <div class="segmented">
        <input type="radio" name="type" id="t-essai" value="essai" @checked(old('type', 'essai') === 'essai')><label for="t-essai">Essai</label>
        <input type="radio" name="type" id="t-achat" value="achat" @checked(old('type') === 'achat')><label for="t-achat">Achat</label>
        <input type="radio" name="type" id="t-info" value="info" @checked(old('type') === 'info')><label for="t-info">Question</label>
    </div>
    @isset($car)
        <input type="hidden" name="car_id" value="{{ $car->id }}">
        <input type="hidden" name="color_choice" value="{{ old('color_choice', $car->color_name) }}">
    @else
        <div><label for="rCar">Véhicule</label>
            <select name="car_id" id="rCar"><option value="">Je ne sais pas encore</option>@foreach ($cars as $c)<option value="{{ $c->id }}" @selected(old('car_id') == $c->id)>{{ $c->name }} · {{ $c->price_formatted }}</option>@endforeach</select>
        </div>
    @endisset
    <input type="hidden" name="plan" value="" data-plan>
    <div data-visit>
        <label>Où voulez-vous essayer ?</label>
        <div class="choice">
            <input type="radio" name="visit_place" id="p-dom" value="domicile" @checked(old('visit_place', 'domicile') === 'domicile')><label for="p-dom">Chez moi<small>On vient avec la voiture</small></label>
            <input type="radio" name="visit_place" id="p-show" value="showroom" @checked(old('visit_place') === 'showroom')><label for="p-show">Au showroom<small>{{ \Illuminate\Support\Str::limit(config('app.shop_address'), 28) }}</small></label>
        </div>
    </div>
    <div data-address><label for="rAddr">Adresse (quartier, commune)</label><input name="address" id="rAddr" value="{{ old('address') }}" placeholder="Ex. Cocody Riviera 3, près de…"></div>
    <div class="row" data-visit>
        <div><label for="rDate">Jour</label><input type="date" name="visit_date" id="rDate" value="{{ old('visit_date') }}" min="{{ now()->toDateString() }}"></div>
        <div>
            <label>Créneau</label>
            <div class="slots" style="grid-template-columns:1fr 1fr">
                @foreach (['9 h – 11 h', '11 h – 13 h', '14 h – 16 h', '16 h – 18 h'] as $i => $slot)
                    <input type="radio" name="visit_slot" id="s{{ $i }}" value="{{ $slot }}" @checked(old('visit_slot', '9 h – 11 h') === $slot)><label for="s{{ $i }}">{{ $slot }}</label>
                @endforeach
            </div>
        </div>
    </div>
    <div class="row">
        <div><label for="rName">Nom complet</label><input name="name" id="rName" required value="{{ old('name') }}" placeholder="Kouassi Jean" autocomplete="name"></div>
        <div><label for="rPhone">Téléphone</label><input name="phone" id="rPhone" required value="{{ old('phone') }}" placeholder="+225 07 …" autocomplete="tel" inputmode="tel"></div>
    </div>
    <div><label for="rMsg">Message (facultatif)</label><textarea name="message" id="rMsg" rows="2" placeholder="Reprise de votre véhicule, financement, couleur…">{{ old('message') }}</textarea></div>
    <button class="btn btn-dark btn-block">Envoyer ma demande</button>
    <p class="note" style="margin:0">Un conseiller vous rappelle pour confirmer le créneau. Essai gratuit et sans engagement.</p>
</form>
