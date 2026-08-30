<?php

namespace Database\Factories;

use App\Models\Framework;
use App\Models\FrameworkContent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FrameworkContent>
 */
class FrameworkContentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'framework_id' => Framework::factory(),
            'locale' => 'id',
            'overview' => fake()->paragraphs(2, true),
            'problems_solved' => fake()->paragraph(),
            'when_to_use' => fake()->paragraph(),
            'when_not_to_use' => fake()->paragraph(),
            'instructions' => fake()->paragraphs(2, true),
            'concepts' => [['term' => 'Konsep', 'definition' => fake()->sentence()]],
            'mistakes' => fake()->paragraph(),
            'tips' => fake()->paragraph(),
            'limitations' => fake()->paragraph(),
            'use_cases' => [fake()->sentence(), fake()->sentence()],
            'references' => [],
        ];
    }
}
