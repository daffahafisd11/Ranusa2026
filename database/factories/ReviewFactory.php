<?php

namespace Database\Factories;

use App\Models\Business;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'business_id' => Business::factory(),
            'rating' => fake()->numberBetween(4, 5),
            'title' => fake()->sentence(4),
            'comment' => fake()->paragraph(),
            'status' => Review::STATUS_PUBLISHED,
        ];
    }
}
