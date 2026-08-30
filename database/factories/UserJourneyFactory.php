<?php

namespace Database\Factories;

use App\Enums\UserJourneyStatus;
use App\Models\Business;
use App\Models\Journey;
use App\Models\User;
use App\Models\UserJourney;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserJourney>
 */
class UserJourneyFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'business_id' => Business::factory(),
            'journey_id' => Journey::factory(),
            'current_step' => 1,
            'status' => UserJourneyStatus::Active,
            'started_at' => now(),
        ];
    }
}
