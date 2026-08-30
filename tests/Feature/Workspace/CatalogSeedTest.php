<?php

use App\Enums\FrameworkStatus;
use App\Models\Framework;
use App\Models\FrameworkExample;
use App\Models\FrameworkTemplate;
use App\Models\Journey;
use Database\Seeders\FrameworkCatalogSeeder;

it('seeds exactly 25 active frameworks plus coming soon catalog', function () {
    $this->seed(FrameworkCatalogSeeder::class);

    expect(Framework::query()->where('status', FrameworkStatus::Active)->count())->toBe(25);
    expect(Framework::query()->where('status', FrameworkStatus::ComingSoon)->count())->toBeGreaterThan(100);
    expect(FrameworkTemplate::query()->count())->toBe(25);
    expect(FrameworkExample::query()->count())->toBe(75);
    expect(Journey::query()->count())->toBe(5);

    $swot = Framework::query()->where('slug', 'swot')->first();
    expect($swot)->not->toBeNull();
    expect($swot?->examples()->count())->toBe(3);
    expect($swot?->templates()->count())->toBe(1);
    expect($swot?->content?->overview)->not->toBeEmpty();
});
