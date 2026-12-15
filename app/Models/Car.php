<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    protected $fillable = [
        'slug', 'brand', 'model', 'year', 'price', 'mileage', 'fuel', 'transmission',
        'body_type', 'power_hp', 'range_km', 'seats', 'color_name', 'color_hex',
        'description', 'image', 'features', 'featured', 'stock',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'featured' => 'boolean',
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

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return str_starts_with($this->image, 'http') ? $this->image : asset($this->image);
    }
}
