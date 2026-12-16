<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Support\Catalog;
use Illuminate\Http\Request;
use Throwable;

class ShopController extends Controller
{
    public function home()
    {
        $cars = Catalog::all();

        return view('home', [
            'featured' => $cars->sortByDesc('featured')->take(6)->values(),
            'count' => $cars->count(),
            'brands' => $cars->pluck('brand')->unique()->count(),
            'hero' => $cars->where('featured', true)->sortByDesc('price')->first() ?? $cars->first(),
            'all' => $cars->values(),
            'fuels' => $cars->pluck('fuel')->unique()->sort()->values(),
        ]);
    }

    public function index(Request $request)
    {
        $all = Catalog::all();
        $cars = $all
            ->when($request->filled('q'), fn ($c) => $c->filter(fn ($car) => str_contains(mb_strtolower($car->name), mb_strtolower($request->q))))
            ->when($request->filled('brand'), fn ($c) => $c->where('brand', $request->brand))
            ->when($request->filled('fuel'), fn ($c) => $c->where('fuel', $request->fuel))
            ->when($request->filled('max'), fn ($c) => $c->where('price', '<=', (int) $request->max));

        $cars = match ($request->get('sort')) {
            'price_desc' => $cars->sortByDesc('price'),
            'year' => $cars->sortByDesc('year'),
            'power' => $cars->sortByDesc('power_hp'),
            default => $cars->sortBy('price'),
        };

        return view('cars.index', [
            'cars' => $cars->values(),
            'brands' => $all->pluck('brand')->unique()->sort()->values(),
            'fuels' => $all->pluck('fuel')->unique()->sort()->values(),
        ]);
    }

    public function show(string $slug)
    {
        $car = Catalog::find($slug) ?? abort(404);
        $others = Catalog::all()->where('slug', '!=', $slug)->take(3)->values();

        return view('cars.show', compact('car', 'others'));
    }

    public function reserve(Request $request)
    {
        $data = $request->validate([
            'car_id' => 'nullable|integer',
            'type' => 'required|in:achat,essai,info',
            'name' => 'required|string|max:120',
            'phone' => 'required|string|max:40',
            'email' => 'nullable|email|max:150',
            'color_choice' => 'nullable|string|max:40',
            'message' => 'nullable|string|max:2000',
            'visit_date' => 'nullable|date|after_or_equal:today',
            'visit_slot' => 'nullable|string|max:40',
            'visit_place' => 'nullable|in:showroom,domicile',
            'address' => 'nullable|string|max:200',
            'plan' => 'nullable|string|max:300',
        ]);

        // Essai à domicile, créneau et plan de financement : rangés dans le message pour le vendeur.
        $details = array_filter([
            ! empty($data['visit_date']) ? 'Essai souhaité le '.\Illuminate\Support\Carbon::parse($data['visit_date'])->translatedFormat('l j F Y').(! empty($data['visit_slot']) ? ', '.$data['visit_slot'] : '') : null,
            ($data['visit_place'] ?? null) === 'domicile' ? 'À domicile : '.($data['address'] ?? 'adresse à préciser') : (($data['visit_place'] ?? null) === 'showroom' ? 'Au showroom' : null),
            ! empty($data['plan']) ? 'Financement : '.$data['plan'] : null,
        ]);
        $data['message'] = trim(implode("\n", $details)."\n\n".($data['message'] ?? ''));
        $data = \Illuminate\Support\Arr::only($data, ['car_id', 'type', 'name', 'phone', 'email', 'color_choice', 'message']);

        try {
            Reservation::create($data);
        } catch (Throwable $e) {
            report($e);

            // Base indisponible : on propose d'envoyer la même demande sur WhatsApp en un clic.
            $car = $data['car_id'] ? Catalog::all()->firstWhere('id', $data['car_id']) : null;
            $text = 'Bonjour, je suis '.$data['name'].' ('.$data['phone'].'). Demande : '.$data['type']
                .($car ? ' pour la '.$car->name : '').".\n".$data['message'];
            $wa = 'https://wa.me/'.config('app.shop_whatsapp').'?text='.rawurlencode(trim($text));

            return back()->withInput()
                ->with('error', "Notre formulaire est momentanément indisponible. Envoyez la même demande sur WhatsApp en un clic, on vous répond tout de suite.")
                ->with('wa_fallback', $wa);
        }

        return back()->with('success', 'Merci '.$data['name'].' ! Votre demande est bien reçue, un conseiller vous rappelle très vite.');
    }

    public function showroom(?string $slug = null)
    {
        $cars = Catalog::all()->values();
        $car = $slug ? ($cars->firstWhere('slug', $slug) ?? abort(404)) : $cars->first();
        abort_unless($car, 404);

        return view('showroom', ['car' => $car, 'cars' => $cars]);
    }

    public function compare()
    {
        return view('compare', ['cars' => Catalog::all()->values()]);
    }

    public function contact()
    {
        return view('contact', ['cars' => Catalog::all()]);
    }
}
