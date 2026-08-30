<?php

use App\Services\FrameworkSchemaService;
use Tests\TestCase;

uses(TestCase::class);

it('rejects an unsupported renderer', function () {
    $service = new FrameworkSchemaService;

    expect(fn () => $service->validate([
        'renderer' => 'unknown',
        'sections' => [['key' => 'a', 'type' => 'text']],
    ]))->toThrow(InvalidArgumentException::class);
});

it('rejects duplicate section keys', function () {
    $service = new FrameworkSchemaService;

    expect(fn () => $service->validate([
        'renderer' => 'form',
        'sections' => [
            ['key' => 'notes', 'type' => 'textarea'],
            ['key' => 'notes', 'type' => 'text'],
        ],
    ]))->toThrow(InvalidArgumentException::class);
});

it('computes completion for required sections', function () {
    $service = new FrameworkSchemaService;
    $schema = [
        'renderer' => 'form',
        'sections' => [
            ['key' => 'notes', 'type' => 'textarea', 'required' => true],
            ['key' => 'extra', 'type' => 'text', 'required' => false],
        ],
    ];

    $empty = $service->completion($schema, ['notes' => '']);
    expect($empty['percentage'])->toBe(0);
    expect($empty['missing'])->toBe(['notes']);

    $filled = $service->completion($schema, ['notes' => 'Ada isi']);
    expect($filled['percentage'])->toBe(100);
});

it('normalizes repeatable statements', function () {
    $service = new FrameworkSchemaService;
    $schema = [
        'renderer' => 'matrix_2x2',
        'sections' => [
            ['key' => 'strengths', 'type' => 'repeatable_statement'],
        ],
    ];

    $normalized = $service->normalize($schema, [
        'strengths' => ['Tim kuat'],
    ]);

    expect($normalized['strengths'][0]['text'])->toBe('Tim kuat');
    expect($normalized['strengths'][0])->toHaveKey('id');
});
