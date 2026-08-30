<?php

namespace Database\Factories;

use App\Models\Framework;
use App\Models\Journey;
use App\Models\JourneyStep;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JourneyStep>
 */
class JourneyStepFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'journey_id' => Journey::factory(),
            'framework_id' => Framework::factory(),
            'step_no' => 1,
            'title' => fake()->sentence(3),
            'instruction' => fake()->sentence(),
            'optional' => false,
        ];
    }
}
