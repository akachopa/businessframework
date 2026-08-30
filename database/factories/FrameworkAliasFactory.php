<?php

namespace Database\Factories;

use App\Models\Framework;
use App\Models\FrameworkAlias;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FrameworkAlias>
 */
class FrameworkAliasFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'framework_id' => Framework::factory(),
            'alias' => fake()->unique()->words(2, true),
        ];
    }
}
