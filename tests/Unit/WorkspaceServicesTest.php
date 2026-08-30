<?php

use App\Enums\DocumentStatus;
use App\Enums\FrameworkRelationshipType;
use App\Models\Framework;
use App\Models\FrameworkDocument;
use App\Models\FrameworkRelationship;
use App\Services\FrameworkDocumentService;
use App\Services\FrameworkMappingService;
use App\Services\RecommendationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

it('maps swot sections onto tows', function () {
    $swot = Framework::factory()->create(['slug' => 'swot', 'name' => 'SWOT']);
    $tows = Framework::factory()->create(['slug' => 'tows', 'name' => 'TOWS']);
    $swot->versions()->first()?->update(['schema' => swotSchema()]);
    $tows->versions()->first()?->update(['schema' => swotSchema()]);

    FrameworkRelationship::factory()->create([
        'source_framework_id' => $swot->id,
        'target_framework_id' => $tows->id,
        'relationship_type' => FrameworkRelationshipType::ConvertsTo,
        'mapping_rule' => ['fields' => ['strengths' => 'strengths', 'threats' => 'threats']],
    ]);

    ['business' => $business, 'user' => $user] = workspace();

    $source = FrameworkDocument::factory()->create([
        'business_id' => $business->id,
        'framework_id' => $swot->id,
        'framework_version_id' => $swot->versions()->first()->id,
        'created_by' => $user->id,
        'document_data' => [
            'strengths' => statements('Produk unggulan'),
            'threats' => statements('Harga kompetitor'),
        ],
    ]);
    $target = FrameworkDocument::factory()->create([
        'business_id' => $business->id,
        'framework_id' => $tows->id,
        'framework_version_id' => $tows->versions()->first()->id,
        'created_by' => $user->id,
        'document_data' => [],
    ]);

    $preview = app(FrameworkMappingService::class)->preview($source, $tows);
    expect($preview['preview']['strengths'][0]['text'])->toBe('Produk unggulan');

    app(FrameworkMappingService::class)->import($source, $target, $user);
    expect($target->fresh()->document_data['threats'][0]['text'])->toBe('Harga kompetitor');
});

it('recommends the next framework after a completed document', function () {
    ['user' => $user, 'business' => $business] = workspace();
    $swot = Framework::factory()->create(['slug' => 'swot', 'name' => 'SWOT']);
    $tows = Framework::factory()->create(['slug' => 'tows', 'name' => 'TOWS']);

    FrameworkRelationship::factory()->create([
        'source_framework_id' => $swot->id,
        'target_framework_id' => $tows->id,
        'relationship_type' => FrameworkRelationshipType::RecommendedNext,
        'priority' => 1,
    ]);

    FrameworkDocument::factory()->completed()->create([
        'business_id' => $business->id,
        'framework_id' => $swot->id,
        'framework_version_id' => $swot->versions()->first()->id,
        'created_by' => $user->id,
        'completed_at' => now(),
    ]);

    $recommended = app(RecommendationService::class)->forBusiness($business);

    expect(collect($recommended)->pluck('slug')->all())->toContain('tows');
});

it('transitions a document from draft to completed to archived', function () {
    ['user' => $user, 'business' => $business, 'framework' => $framework] = workspace();
    $document = FrameworkDocument::factory()->create([
        'business_id' => $business->id,
        'framework_id' => $framework->id,
        'framework_version_id' => $framework->versions()->first()->id,
        'created_by' => $user->id,
        'document_data' => ['notes' => 'Isi'],
    ]);

    $service = app(FrameworkDocumentService::class);
    $service->complete($document, $user);
    expect($document->fresh()->status)->toBe(DocumentStatus::Completed);

    $service->review($document, $user);
    expect($document->fresh()->status)->toBe(DocumentStatus::Reviewed);

    $service->archive($document, $user);
    expect(FrameworkDocument::withTrashed()->find($document->id)?->trashed())->toBeTrue();

    $restored = $service->restore(FrameworkDocument::withTrashed()->findOrFail($document->id));
    expect($restored->status)->toBe(DocumentStatus::Draft);
});
