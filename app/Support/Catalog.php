<?php

namespace App\Support;

use App\Models\Car;
use Illuminate\Support\Collection;
use Throwable;

/**
 * Lit les voitures depuis MySQL. Si la base n'est pas encore configurée
 * (ex. premier déploiement Vercel), on affiche le catalogue de démonstration.
 */
class Catalog
{
    public static function databaseOnline(): bool
    {
        static $online = null;
        if ($online !== null) {
            return $online;
        }
        try {
            Car::query()->limit(1)->get();

            return $online = true;
        } catch (Throwable) {
            return $online = false;
        }
    }

    public static function all(): Collection
    {
        if (self::databaseOnline()) {
            $cars = Car::query()->orderByDesc('featured')->orderBy('price')->get();
            if ($cars->isNotEmpty()) {
                return $cars;
            }
        }

        return self::demo();
    }

    public static function find(string $slug): ?Car
    {
        return self::all()->firstWhere('slug', $slug);
    }

    public static function demo(): Collection
    {
        return collect(require database_path('data/cars.php'))
            ->values()
            ->map(function (array $data, int $i) {
                $car = new Car;
                $car->forceFill($data + ['id' => $i + 1]);
                $car->exists = false;

                return $car;
            });
    }
}
