<?php

namespace Database\Factories;

use App\Models\Framework;
use App\Models\FrameworkQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FrameworkQuestion>
 */
class FrameworkQuestionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'framework_id' => Framework::factory(),
            'section_key' => 'summary',
            'question' => fake()->sentence().'?',
            'help_text' => fake()->sentence(),
            'sort_order' => 1,
        ];
    }
}
