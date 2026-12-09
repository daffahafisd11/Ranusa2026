<?php

namespace Database\Factories;

use App\Models\PromotionPackage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PromotionPackage>
 */
class PromotionPackageFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Paket Sorotan ' . fake()->word();

        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . fake()->unique()->numberBetween(1, 999),
            'description' => fake()->sentence(),
            'price' => 30000,
            'duration_days' => 30,
            'max_photos' => 20,
            'max_products' => 50,
            'includes_featured' => true,
            'includes_spotlight' => true,
            'includes_promo_campaign' => true,
            'includes_advanced_analytics' => true,
            'features' => ['Featured Badge', 'Homepage Spotlight', 'Promo Campaign', 'Advanced Analytics'],
            'is_active' => true,
            'sort_order' => 1,
        ];
    }
}
