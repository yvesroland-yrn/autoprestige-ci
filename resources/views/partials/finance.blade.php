{{-- Simulateur de crédit : $price (FCFA) et $carName facultatifs ; sinon le client choisit le véhicule. --}}
<div class="tool" data-finance @isset($price) data-price="{{ $price }}" @endisset>
    <div class="eyebrow">Simulateur de crédit</div>
    <h3>Combien par mois ?</h3>
    <p class="muted">Réglez l'apport et la durée : la mensualité se calcule en direct, en FCFA.</p>
    @unless (isset($price))
        <div class="field">
            <label for="finCar">Véhicule</label>
            <select id="finCar" data-fin-car>
                @foreach ($cars as $c)<option value="{{ $c->price }}" data-name="{{ $c->name }}">{{ $c->name }} · {{ $c->price_formatted }}</option>@endforeach
            </select>
        </div>
    @endunless
    <div class="field">
        <div class="field-top"><label>Apport</label><output data-out="down">30 %</output></div>
        <input type="range" min="0" max="70" step="5" value="30" data-in="down" aria-label="Apport en pourcentage">
    </div>
    <div class="field">
        <div class="field-top"><label>Durée</label><output data-out="months">60 mois</output></div>
        <input type="range" min="12" max="84" step="12" value="60" data-in="months" aria-label="Durée en mois">
    </div>
    <div class="field">
        <div class="field-top"><label>Taux annuel indicatif</label><output data-out="rate">9 %</output></div>
        <input type="range" min="5" max="15" step="0.5" value="9" data-in="rate" aria-label="Taux annuel">
    </div>
    <div class="tool-result">
        <div class="big"><span data-res="monthly">—</span> <small>FCFA / mois</small></div>
        <div class="tool-lines">
            <div><span>Apport à verser</span><strong data-res="downAmt">—</strong></div>
            <div><span>Montant financé</span><strong data-res="loan">—</strong></div>
            <div><span>Coût total du crédit</span><strong data-res="cost">—</strong></div>
        </div>
    </div>
    @isset($price)
        <a class="btn btn-whatsapp btn-block" style="margin-top:14px" data-wa-quote target="_blank" rel="noopener" href="#">Recevoir ce devis sur WhatsApp</a>
    @endisset
    <p class="note">Simulation indicative. Le taux final dépend de votre banque partenaire, nous montons le dossier avec vous.</p>
</div>
