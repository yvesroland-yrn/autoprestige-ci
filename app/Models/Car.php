<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    protected $fillable = [
        'slug', 'brand', 'model', 'year', 'price', 'mileage', 'fuel', 'transmission',
        'body_type', 'power_hp', 'range_km', 'seats', 'color_name', 'color_hex',
        'description', 'image', 'model_3d', 'model_3d_exact', 'features', 'featured', 'stock',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'featured' => 'boolean',
            'model_3d_exact' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function getNameAttribute(): string
    {
        return $this->brand.' '.$this->model;
    }

    public function getPriceFormattedAttribute(): string
    {
        return number_format($this->price, 0, ',', ' ').' FCFA';
    }

    /** Mensualité indicative : 30 % d'apport, 60 mois, 9 % par an (le simulateur permet de tout changer). */
    public function getMonthlyFromAttribute(): int
    {
        $loan = $this->price * 0.7;
        $r = 0.09 / 12;
        $n = 60;

        return (int) (ceil($loan * $r / (1 - (1 + $r) ** -$n) / 500) * 500);
    }

    public function getMonthlyFormattedAttribute(): string
    {
        return number_format($this->monthly_from, 0, ',', ' ').' FCFA';
    }

    /** Données utiles au navigateur (comparateur, favoris, simulateurs). */
    public function toClient(): array
    {
        return [
            'slug' => $this->slug, 'name' => $this->name, 'brand' => $this->brand, 'model' => $this->model,
            'year' => $this->year, 'price' => (int) $this->price, 'price_f' => $this->price_formatted,
            'monthly_f' => $this->monthly_formatted, 'mileage' => (int) $this->mileage, 'fuel' => $this->fuel,
            'transmission' => $this->transmission, 'body' => $this->body_type, 'power' => $this->power_hp,
            'range' => $this->range_km, 'seats' => $this->seats, 'color' => $this->color_name,
            'stock' => (int) $this->stock, 'image' => $this->image_url, 'url' => route('cars.show', $this->slug),
            'features' => $this->features ?? [],
            'color_hex' => $this->color_hex, 'description' => $this->description,
            'glb' => $this->model_3d_url, 'glb_exact' => (bool) $this->model_3d_exact,
            'monthly' => $this->monthly_from, 'showroom' => route('showroom', $this->slug),
        ];
    }

    /** Modèle 3D (.glb) du véhicule ; à défaut, le modèle d'illustration du showroom. */
    public function getModel3dUrlAttribute(): string
    {
        $path = $this->model_3d ?: 'models/demo-car.glb';

        return str_starts_with($path, 'http') ? $path : asset($path);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return str_starts_with($this->image, 'http') ? $this->image : asset($this->image);
    }
}
