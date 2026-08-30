<?php

namespace Database\Factories;

use App\Enums\FrameworkDifficulty;
use App\Enums\FrameworkStatus;
use App\Models\Framework;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Framework>
 */
class FrameworkFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = implode(' ', [fake()->word(), fake()->word(), fake()->word()]);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'short_description' => fake()->sentence(),
            'status' => FrameworkStatus::Active,
            'difficulty' => FrameworkDifficulty::Beginner,
            'estimated_minutes' => 30,
            'renderer' => 'form',
            'icon' => 'layout',
            'is_featured' => false,
            'current_version' => 1,
            'sort_order' => 0,
            'published_at' => now(),
        ];
    }

    public function comingSoon(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => FrameworkStatus::ComingSoon,
        ]);
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Framework $framework): void {
            if ($framework->versions()->exists()) {
                return;
            }

            $framework->versions()->create([
                'version' => 1,
                'schema' => [
                    'renderer' => $framework->renderer,
                    'sections' => [
                        [
                            'key' => 'notes',
                            'label' => 'Catatan',
                            'type' => 'textarea',
                            'required' => false,
                        ],
                    ],
                ],
                'renderer_config' => [],
                'published_at' => now(),
            ]);
        });
    }
}
