<?php

namespace Database\Factories;

use App\Models\Region;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Region>
 */
class RegionFactory extends Factory
{
    public function definition(): array
    {
        $city = fake()->unique()->city();

        return [
            'name' => $city,
            'slug' => Str::slug($city) . '-' . fake()->unique()->numberBetween(10, 999),
            'province' => fake()->randomElement(['DI Yogyakarta', 'Jawa Tengah', 'Jawa Barat', 'Bali', 'Sumatera Barat']),
            'type' => 'kota',
            'description' => fake()->paragraph(),
            'latitude' => fake()->latitude(-8.8, -5.5),
            'longitude' => fake()->longitude(105.0, 115.5),
            'is_featured' => false,
        ];
    }
}
