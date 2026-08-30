<?php

namespace Database\Factories;

use App\Models\Framework;
use App\Models\FrameworkTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FrameworkTemplate>
 */
class FrameworkTemplateFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'framework_id' => Framework::factory(),
            'sector_id' => null,
            'name' => 'Template umum',
            'description' => fake()->sentence(),
            'template_data' => [
                'summary' => 'Isi ringkasan di sini',
            ],
            'visibility' => 'public',
            'published_at' => now(),
        ];
    }
}
