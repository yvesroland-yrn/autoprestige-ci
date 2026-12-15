<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (require database_path('data/cars.php') as $car) {
            Car::updateOrCreate(['slug' => $car['slug']], $car);
        }
    }
}
