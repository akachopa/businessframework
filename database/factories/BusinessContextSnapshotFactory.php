<?php

namespace Database\Factories;

use App\Models\Business;
use App\Models\BusinessContextSnapshot;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BusinessContextSnapshot>
 */
class BusinessContextSnapshotFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'business_id' => Business::factory(),
            'context_data' => [
                'name' => fake()->company(),
                'current_challenges' => ['Margin menipis'],
                'current_goals' => ['Ekspansi cabang'],
            ],
            'captured_at' => now(),
            'source' => 'document_create',
        ];
    }
}
