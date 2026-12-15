{{-- Économies électrique / hybride face à une voiture essence équivalente. $fuel facultatif. --}}
@php($diesel = isset($fuel) && str_contains(mb_strtolower($fuel), 'diesel'))
@php($mode = isset($fuel) ? (str_contains(mb_strtolower($fuel), 'électrique') ? 'ev' : (str_contains(mb_strtolower($fuel), 'hybride') ? 'phev' : 'fuel')) : 'ev')
<div class="tool" data-savings data-mode="{{ $mode }}">
    <div class="eyebrow">Budget carburant</div>
    <h3>{{ $mode === 'fuel' ? 'Combien coûte le plein chaque mois ?' : 'Combien vous économisez ?' }}</h3>
    <p class="muted">{{ $mode === 'fuel' ? 'Votre budget carburant selon vos trajets.' : 'Face à une voiture essence équivalente, selon vos trajets à Abidjan.' }}</p>
    @unless (isset($fuel))
        <div class="field">
            <label for="svMode">Type de motorisation</label>
            <select id="svMode" data-sv-mode>
                <option value="ev">100 % électrique</option>
                <option value="phev">Hybride rechargeable</option>
            </select>
        </div>
    @endunless
    <div class="field">
        <div class="field-top"><label>Kilomètres par jour</label><output data-out="km">40 km</output></div>
        <input type="range" min="10" max="200" step="5" value="40" data-in="km" aria-label="Kilomètres par jour">
    </div>
    <div class="tool-grid2">
        <div class="field"><label>{{ $diesel ? 'Gasoil' : 'Super' }} (FCFA / litre)</label><input type="number" value="{{ $diesel ? 725 : 905 }}" min="100" data-in="fuelPrice"></div>
        <div class="field"><label>Électricité (FCFA / kWh)</label><input type="number" value="90" min="10" data-in="kwhPrice" @if ($mode === 'fuel') disabled @endif></div>
    </div>
    <div class="tool-result">
        <div class="big"><span data-res="main">—</span> <small>FCFA / mois</small></div>
        <div class="muted" data-res="label">{{ $mode === 'fuel' ? 'de carburant' : "d'économies" }}</div>
        <div class="saving-bars">
            <div class="saving-bar"><span>Essence</span><i data-bar="fuel"></i><span data-res="fuelCost">—</span></div>
            @if ($mode !== 'fuel')<div class="saving-bar ev"><span>{{ $mode === 'ev' ? 'Électrique' : 'Hybride' }}</span><i data-bar="ev"></i><span data-res="evCost">—</span></div>@endif
        </div>
        <div class="tool-lines"><div><span>Sur 5 ans</span><strong data-res="five">—</strong></div></div>
    </div>
    <p class="note">Base : 8 L/100 km en essence, 17 kWh/100 km en électrique, hybride rechargeable roulant 60 % en électrique. Prix à la pompe d'août 2026 (super 905 FCFA, gasoil 725 FCFA), modifiables.</p>
</div>
