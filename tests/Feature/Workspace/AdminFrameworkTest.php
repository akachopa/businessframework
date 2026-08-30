<?php

use App\Enums\FrameworkDifficulty;
use App\Enums\FrameworkStatus;
use App\Models\Framework;
use App\Models\FrameworkContent;
use App\Models\User;

it('allows a platform admin to update a framework', function () {
    $admin = User::factory()->admin()->create();
    $framework = Framework::factory()->create(['name' => 'SWOT']);
    FrameworkContent::factory()->create(['framework_id' => $framework->id]);

    $this->actingAs($admin)
        ->patch(route('admin.frameworks.update', $framework), [
            'name' => 'SWOT Analysis',
            'short_description' => 'Analisis internal dan eksternal',
            'status' => FrameworkStatus::Active->value,
            'difficulty' => FrameworkDifficulty::Beginner->value,
            'estimated_minutes' => 45,
            'renderer' => 'matrix_2x2',
            'is_featured' => true,
            'sort_order' => 1,
            'overview' => 'Overview baru',
            'instructions' => 'Isi empat kuadran',
        ])
        ->assertRedirect();

    expect($framework->fresh()->name)->toBe('SWOT Analysis');
    expect($framework->fresh()->content?->overview)->toBe('Overview baru');
});

it('blocks regular users from the admin cms', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.frameworks.index'))
        ->assertForbidden();
});
