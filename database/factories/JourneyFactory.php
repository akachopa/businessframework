<?php

namespace Database\Factories;

use App\Enums\JourneyStatus;
use App\Models\Journey;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Journey>
 */
class JourneyFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = implode(' ', [fake()->word(), fake()->word(), fake()->word()]);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'description' => fake()->sentence(),
            'audience' => 'Pemilik bisnis',
            'status' => JourneyStatus::Published,
            'sort_order' => 1,
        ];
    }
}
