<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Reservation;
use App\Support\Catalog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate(['password' => 'required|string']);
        $expected = (string) config('app.admin_password');

        if ($expected !== '' && hash_equals($expected, $request->password)) {
            $request->session()->regenerate();
            $request->session()->put('is_admin', true);

            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Mot de passe incorrect.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('is_admin');

        return redirect()->route('home');
    }

    public function dashboard()
    {
        if (! Catalog::databaseOnline()) {
            return view('admin.offline');
        }

        return view('admin.dashboard', [
            'cars' => Car::orderBy('brand')->get(),
            'reservations' => Reservation::with('car')->latest()->take(50)->get(),
            'stats' => [
                'cars' => Car::count(),
                'stock' => Car::sum('stock'),
                'value' => Car::selectRaw('SUM(price * stock) as v')->value('v') ?? 0,
                'new' => Reservation::where('status', 'nouveau')->count(),
            ],
        ]);
    }

    public function create()
    {
        return view('admin.form', ['car' => new Car(['year' => date('Y'), 'color_hex' => '#c0c0c0', 'seats' => 5, 'stock' => 1, 'transmission' => 'Automatique', 'body_type' => 'SUV'])]);
    }

    public function store(Request $request)
    {
        Car::create($this->validated($request));

        return redirect()->route('admin.dashboard')->with('success', 'Véhicule ajouté.');
    }

    public function edit(Car $car)
    {
        return view('admin.form', compact('car'));
    }

    public function update(Request $request, Car $car)
    {
        $car->update($this->validated($request, $car));

        return redirect()->route('admin.dashboard')->with('success', 'Véhicule mis à jour.');
    }

    public function destroy(Car $car)
    {
        $car->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Véhicule supprimé.');
    }

    public function reservationStatus(Request $request, Reservation $reservation)
    {
        $reservation->update($request->validate(['status' => 'required|in:nouveau,contacte,vendu,annule']));

        return back()->with('success', 'Statut mis à jour.');
    }

    private function validated(Request $request, ?Car $car = null): array
    {
        $data = $request->validate([
            'brand' => 'required|string|max:60',
            'model' => 'required|string|max:80',
            'slug' => ['nullable', 'string', 'max:120', Rule::unique('cars', 'slug')->ignore($car?->id)],
            'year' => 'required|integer|min:1980|max:2100',
            'price' => 'required|integer|min:0',
            'mileage' => 'required|integer|min:0',
            'fuel' => 'required|string|max:40',
            'transmission' => 'required|string|max:40',
            'body_type' => 'required|string|max:40',
            'power_hp' => 'nullable|integer|min:0',
            'range_km' => 'nullable|integer|min:0',
            'seats' => 'required|integer|min:1|max:12',
            'color_name' => 'required|string|max:40',
            'color_hex' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'description' => 'nullable|string|max:5000',
            'image' => 'nullable|string|max:500',
            'model_3d' => 'nullable|string|max:500',
            'model_3d_exact' => 'nullable|boolean',
            'photo' => 'nullable|image|max:5120',
            'features_text' => 'nullable|string|max:2000',
            'stock' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('photo')) {
            $name = Str::random(12).'.'.$request->file('photo')->extension();
            $request->file('photo')->move(public_path('images/uploads'), $name);
            $data['image'] = 'images/uploads/'.$name;
        }

        $data['slug'] = ($data['slug'] ?? null) ?: Str::slug($data['brand'].' '.$data['model'].' '.Str::random(4));
        $data['features'] = array_values(array_filter(array_map('trim', explode("\n", $data['features_text'] ?? ''))));
        $data['featured'] = $request->boolean('featured');
        $data['model_3d_exact'] = $request->boolean('model_3d_exact');
        unset($data['features_text'], $data['photo']);

        return $data;
    }
}
