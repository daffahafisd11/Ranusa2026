<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Region;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Submission>
 */
class SubmissionFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->words(3, true);

        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'region_id' => Region::factory(),
            'title' => ucwords($title),
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(100, 9999),
            'business_type' => fake()->randomElement(['umkm', 'culinary', 'tourism', 'creative']),
            'is_hidden_gem' => false,
            'description' => fake()->paragraphs(2, true),
            'local_story' => fake()->paragraph(),
            'address' => fake()->address(),
            'latitude' => fake()->latitude(-8.8, -6.1),
            'longitude' => fake()->longitude(106.5, 115.2),
            'contact_whatsapp' => '08' . fake()->numerify('##########'),
            'status' => Submission::STATUS_PENDING,
        ];
    }
}
