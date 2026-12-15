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
            'featured' => $cars->where('featured', true)->take(4)->values(),
            'count' => $cars->count(),
            'brands' => $cars->pluck('brand')->unique()->count(),
            'hero' => $cars->where('featured', true)->sortByDesc('price')->first() ?? $cars->first(),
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
        ]);

        try {
            Reservation::create($data);
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', "Votre demande n'a pas pu être enregistrée pour le moment. Appelez-nous directement, nous vous répondons tout de suite.");
        }

        return back()->with('success', 'Merci '.$data['name'].' ! Votre demande est bien reçue, un conseiller vous rappelle très vite.');
    }

    public function contact()
    {
        return view('contact', ['cars' => Catalog::all()]);
    }
}
