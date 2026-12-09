<?php

namespace Database\Factories;

use App\Models\Business;
use App\Models\Category;
use App\Models\Region;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Business>
 */
class BusinessFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->company();

        return [
            'user_id' => User::factory()->owner(),
            'category_id' => Category::factory(),
            'region_id' => Region::factory(),
            'name' => $name,
            'slug' => Str::slug($name) . '-' . fake()->unique()->numberBetween(100, 9999),
            'business_type' => fake()->randomElement([
                Business::TYPE_UMKM,
                Business::TYPE_CULINARY,
                Business::TYPE_TOURISM,
                Business::TYPE_CREATIVE,
            ]),
            'is_hidden_gem' => false,
            'short_description' => fake()->sentence(12),
            'description' => fake()->paragraphs(3, true),
            'local_story' => fake()->paragraphs(2, true),
            'address' => fake()->address(),
            'latitude' => fake()->latitude(-8.8, -6.1),
            'longitude' => fake()->longitude(106.5, 115.2),
            'whatsapp' => '08' . fake()->numerify('##########'),
            'price_range' => 'Rp15.000 - Rp75.000',
            'status' => Business::STATUS_APPROVED,
            'is_featured' => false,
            'is_active' => true,
            'rating_avg' => 0,
            'reviews_count' => 0,
            'views_count' => fake()->numberBetween(20, 450),
            'verified_at' => now(),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => [
            'status' => Business::STATUS_PENDING,
            'verified_at' => null,
        ]);
    }

    public function hiddenGem(): static
    {
        return $this->state(fn () => [
            'is_hidden_gem' => true,
        ]);
    }
}
