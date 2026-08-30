<?php

namespace Database\Factories;

use App\Enums\FrameworkRelationshipType;
use App\Models\Framework;
use App\Models\FrameworkRelationship;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FrameworkRelationship>
 */
class FrameworkRelationshipFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'source_framework_id' => Framework::factory(),
            'target_framework_id' => Framework::factory(),
            'relationship_type' => FrameworkRelationshipType::RecommendedNext,
            'mapping_rule' => null,
            'explanation' => fake()->sentence(),
            'priority' => 1,
        ];
    }
}
