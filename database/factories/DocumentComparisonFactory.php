<?php

namespace Database\Factories;

use App\Models\Business;
use App\Models\DocumentComparison;
use App\Models\Framework;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DocumentComparison>
 */
class DocumentComparisonFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'business_id' => Business::factory(),
            'framework_id' => Framework::factory(),
            'title' => 'Perbandingan',
            'document_ids' => [1, 2],
        ];
    }
}
