<?php

use App\Enums\DocumentStatus;
use App\Models\Framework;
use App\Models\FrameworkDocument;
use App\Models\FrameworkVersion;
use App\Services\ComparisonService;
use Illuminate\Support\Str;
use Tests\TestCase;

uses(TestCase::class);

it('summarizes added and removed items between documents', function () {
    $schema = [
        'renderer' => 'matrix_2x2',
        'sections' => [
            ['key' => 'strengths', 'label' => 'Kekuatan', 'type' => 'repeatable_statement'],
        ],
    ];

    $version = new FrameworkVersion;
    $version->schema = $schema;

    $framework = new Framework;
    $framework->id = 1;

    $make = function (string $title, array $texts) use ($version, $framework): FrameworkDocument {
        $document = new FrameworkDocument;
        $document->framework_id = 1;
        $document->title = $title;
        $document->uuid = (string) Str::uuid();
        $document->status = DocumentStatus::Completed;
        $document->document_data = [
            'strengths' => array_map(fn (string $text): array => ['text' => $text], $texts),
        ];
        $document->calculated_data = [];
        $document->setRelation('frameworkVersion', $version);
        $document->setRelation('framework', $framework);
        $document->setRelation('contextSnapshot', null);

        return $document;
    };

    $result = (new ComparisonService)->compare([
        $make('Q1', ['tim kuat', 'brand dikenal']),
        $make('Q2', ['tim kuat', 'kanal digital']),
    ]);

    expect($result['sections'][0]['change_summary']['added'])->toContain('kanal digital');
    expect($result['sections'][0]['change_summary']['removed'])->toContain('brand dikenal');
    expect($result['sections'][0]['change_summary']['retained'])->toContain('tim kuat');
});

it('requires documents from the same framework', function () {
    $version = new FrameworkVersion;
    $version->schema = ['renderer' => 'form', 'sections' => [['key' => 'notes', 'type' => 'textarea']]];

    $first = new FrameworkDocument;
    $first->framework_id = 1;
    $first->status = DocumentStatus::Draft;
    $first->document_data = [];
    $first->calculated_data = [];
    $first->setRelation('frameworkVersion', $version);

    $second = new FrameworkDocument;
    $second->framework_id = 2;
    $second->status = DocumentStatus::Draft;
    $second->document_data = [];
    $second->calculated_data = [];
    $second->setRelation('frameworkVersion', $version);

    expect(fn () => (new ComparisonService)->compare([$first, $second]))
        ->toThrow(InvalidArgumentException::class);
});
