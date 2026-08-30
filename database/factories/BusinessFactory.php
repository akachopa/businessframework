<?php

namespace Database\Factories;

use App\Enums\BusinessStage;
use App\Enums\BusinessType;
use App\Models\Business;
use App\Models\Industry;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Business>
 */
class BusinessFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'owner_id' => User::factory(),
            'industry_id' => Industry::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'legal_name' => $name.' PT',
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'business_type' => BusinessType::B2B,
            'business_stage' => BusinessStage::Growth,
            'founded_year' => 2020,
            'employee_range' => '6-20',
            'primary_location' => 'Jakarta',
            'website' => 'https://example.test',
            'metadata' => [],
        ];
    }
}
