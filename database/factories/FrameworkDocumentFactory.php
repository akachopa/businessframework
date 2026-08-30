<?php

namespace Database\Factories;

use App\Enums\DocumentStatus;
use App\Models\Business;
use App\Models\Framework;
use App\Models\FrameworkDocument;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FrameworkDocument>
 */
class FrameworkDocumentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'business_id' => Business::factory(),
            'framework_id' => Framework::factory(),
            'framework_version_id' => function (array $attributes): int {
                $framework = Framework::query()->findOrFail((int) $attributes['framework_id']);

                return $framework->versions()->firstOrFail()->id;
            },
            'title' => fake()->sentence(3),
            'purpose' => fake()->sentence(),
            'period_label' => 'Q1 2026',
            'status' => DocumentStatus::Draft,
            'document_data' => [],
            'calculated_data' => [],
            'tags' => ['strategi'],
            'created_by' => User::factory(),
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => DocumentStatus::Completed,
            'completed_at' => now(),
        ]);
    }
}
