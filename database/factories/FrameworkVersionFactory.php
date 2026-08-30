<?php

namespace Database\Factories;

use App\Models\Framework;
use App\Models\FrameworkVersion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FrameworkVersion>
 */
class FrameworkVersionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'framework_id' => Framework::factory(),
            'version' => 1,
            'schema' => [
                'renderer' => 'form',
                'sections' => [
                    [
                        'key' => 'summary',
                        'label' => 'Ringkasan',
                        'type' => 'textarea',
                        'required' => true,
                    ],
                ],
            ],
            'renderer_config' => [],
            'change_notes' => 'Versi awal',
            'published_at' => now(),
        ];
    }
}
