<?php

namespace Database\Factories;

use App\Models\Framework;
use App\Models\FrameworkExample;
use App\Models\Sector;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FrameworkExample>
 */
class FrameworkExampleFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'framework_id' => Framework::factory(),
            'sector_id' => Sector::factory(),
            'title' => 'Contoh '.implode(' ', [fake()->word(), fake()->word(), fake()->word()]),
            'summary' => fake()->sentence(),
            'business_profile' => [
                'sector' => 'Retail',
                'company_size' => '8 orang',
                'market' => 'Local B2C',
                'stage' => 'Growth',
            ],
            'example_data' => [
                'summary' => fake()->paragraph(),
            ],
            'is_featured' => false,
            'published_at' => now(),
        ];
    }
}
