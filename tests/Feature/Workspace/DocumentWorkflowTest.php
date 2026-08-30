<?php

use App\Enums\DocumentStatus;
use App\Enums\FrameworkRelationshipType;
use App\Enums\FrameworkStatus;
use App\Models\Business;
use App\Models\DocumentComparison;
use App\Models\Framework;
use App\Models\FrameworkDocument;
use App\Models\FrameworkExample;
use App\Models\FrameworkRelationship;
use App\Models\FrameworkTemplate;
use App\Models\Industry;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('creates a business profile for the authenticated user', function () {
    $user = User::factory()->create();
    $industry = Industry::factory()->create();

    $this->actingAs($user)
        ->post(route('businesses.store'), [
            'name' => 'Toko Kita',
            'industry_id' => $industry->id,
            'business_type' => 'b2b',
            'description' => 'Bisnis ritel B2B untuk toko kelontong.',
            'context' => [
                'target_customers' => 'Pemilik toko kelontong',
                'current_challenges' => 'Penjualan tidak stabil',
                'current_goals' => 'Menaikkan omzet 20%',
            ],
        ])
        ->assertRedirect();

    expect(Business::query()->where('owner_id', $user->id)->where('name', 'Toko Kita')->exists())->toBeTrue();
});

it('isolates business ownership between users', function () {
    ['user' => $user] = workspace();
    $other = User::factory()->create();
    $foreign = Business::factory()->create(['owner_id' => $other->id]);

    $this->actingAs($user)
        ->get(route('businesses.show', $foreign))
        ->assertForbidden();
});

it('creates a framework document and opens the editor', function () {
    ['user' => $user, 'business' => $business, 'framework' => $framework] = workspace();

    $response = $this->actingAs($user)
        ->post(route('documents.store', [$business, $framework]), [
            'title' => 'SWOT Q1',
            'purpose' => 'Analisis awal',
            'period_label' => 'Q1 2026',
        ]);

    $document = FrameworkDocument::query()->first();

    $response->assertRedirect(route('documents.edit', [$business, $document]));
    expect($document?->title)->toBe('SWOT Q1');
    expect($document?->status)->toBe(DocumentStatus::Draft);
});

it('autosaves document data', function () {
    ['user' => $user, 'business' => $business, 'framework' => $framework] = workspace();
    $document = FrameworkDocument::factory()->create([
        'business_id' => $business->id,
        'framework_id' => $framework->id,
        'framework_version_id' => $framework->versions()->first()->id,
        'created_by' => $user->id,
    ]);

    $this->actingAs($user)
        ->patchJson(route('documents.data', [$business, $document]), [
            'document_data' => ['notes' => 'Catatan tersimpan'],
            'title' => 'Judul baru',
        ])
        ->assertOk()
        ->assertJson(['status' => 'saved']);

    $document->refresh();
    expect($document->title)->toBe('Judul baru');
    expect($document->document_data['notes'] ?? null)->toBe('Catatan tersimpan');
});

it('completes a draft document', function () {
    ['user' => $user, 'business' => $business, 'framework' => $framework] = workspace();
    $document = FrameworkDocument::factory()->create([
        'business_id' => $business->id,
        'framework_id' => $framework->id,
        'framework_version_id' => $framework->versions()->first()->id,
        'created_by' => $user->id,
        'document_data' => ['notes' => 'Siap'],
    ]);

    $this->actingAs($user)
        ->post(route('documents.complete', [$business, $document]))
        ->assertRedirect();

    expect($document->fresh()->status)->toBe(DocumentStatus::Completed);
});

it('marks a completed document as reviewed', function () {
    ['user' => $user, 'business' => $business, 'framework' => $framework] = workspace();
    $document = FrameworkDocument::factory()->completed()->create([
        'business_id' => $business->id,
        'framework_id' => $framework->id,
        'framework_version_id' => $framework->versions()->first()->id,
        'created_by' => $user->id,
    ]);

    $this->actingAs($user)
        ->post(route('documents.review', [$business, $document]))
        ->assertRedirect();

    expect($document->fresh()->status)->toBe(DocumentStatus::Reviewed);
    expect($document->fresh()->reviewed_at)->not->toBeNull();
});

it('does not review a draft document', function () {
    ['user' => $user, 'business' => $business, 'framework' => $framework] = workspace();
    $document = FrameworkDocument::factory()->create([
        'business_id' => $business->id,
        'framework_id' => $framework->id,
        'framework_version_id' => $framework->versions()->first()->id,
        'created_by' => $user->id,
    ]);

    $this->actingAs($user)
        ->from(route('documents.show', [$business, $document]))
        ->post(route('documents.review', [$business, $document]))
        ->assertRedirect()
        ->assertSessionHasErrors('document');

    expect($document->fresh()->status)->toBe(DocumentStatus::Draft);
});

it('rejects complete when required sections are empty', function () {
    ['user' => $user, 'business' => $business, 'framework' => $framework] = workspace([
        'renderer' => 'matrix_2x2',
        'slug' => 'swot-required',
    ]);
    $framework->versions()->first()?->update(['schema' => swotSchema()]);

    $document = FrameworkDocument::factory()->create([
        'business_id' => $business->id,
        'framework_id' => $framework->id,
        'framework_version_id' => $framework->versions()->first()->id,
        'created_by' => $user->id,
        'document_data' => [],
    ]);

    $this->actingAs($user)
        ->from(route('documents.edit', [$business, $document]))
        ->post(route('documents.complete', [$business, $document]))
        ->assertRedirect()
        ->assertSessionHasErrors('document');
});

it('duplicates a document', function () {
    ['user' => $user, 'business' => $business, 'framework' => $framework] = workspace();
    $document = FrameworkDocument::factory()->create([
        'business_id' => $business->id,
        'framework_id' => $framework->id,
        'framework_version_id' => $framework->versions()->first()->id,
        'created_by' => $user->id,
        'title' => 'Asli',
    ]);

    $this->actingAs($user)
        ->post(route('documents.duplicate', [$business, $document]))
        ->assertRedirect();

    expect(FrameworkDocument::query()->count())->toBe(2);
    expect(FrameworkDocument::query()->where('title', 'Asli (salinan)')->exists())->toBeTrue();
});

it('archives and restores a document', function () {
    ['user' => $user, 'business' => $business, 'framework' => $framework] = workspace();
    $document = FrameworkDocument::factory()->completed()->create([
        'business_id' => $business->id,
        'framework_id' => $framework->id,
        'framework_version_id' => $framework->versions()->first()->id,
        'created_by' => $user->id,
    ]);

    $this->actingAs($user)
        ->post(route('documents.archive', [$business, $document]))
        ->assertRedirect(route('documents.index', $business));

    expect(FrameworkDocument::query()->find($document->id))->toBeNull();
    expect(FrameworkDocument::withTrashed()->find($document->id)?->trashed())->toBeTrue();

    $this->actingAs($user)
        ->post(route('documents.restore', [$business, $document]))
        ->assertRedirect();

    expect($document->fresh()?->status)->toBe(DocumentStatus::Draft);
});

it('compares two documents of the same framework', function () {
    ['user' => $user, 'business' => $business, 'framework' => $framework] = workspace();
    $first = FrameworkDocument::factory()->create([
        'business_id' => $business->id,
        'framework_id' => $framework->id,
        'framework_version_id' => $framework->versions()->first()->id,
        'created_by' => $user->id,
        'title' => 'Q1',
    ]);
    $second = FrameworkDocument::factory()->create([
        'business_id' => $business->id,
        'framework_id' => $framework->id,
        'framework_version_id' => $framework->versions()->first()->id,
        'created_by' => $user->id,
        'title' => 'Q2',
    ]);

    $response = $this->actingAs($user)
        ->post(route('compare.store', $business), [
            'document_uuids' => [$first->uuid, $second->uuid],
        ]);

    $comparison = DocumentComparison::query()->first();
    $response->assertRedirect(route('compare.show', [$business, $comparison]));

    $this->actingAs($user)
        ->get(route('compare.show', [$business, $comparison]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Compare/Show')
            ->has('comparison.sections'));
});

it('creates a document from a template', function () {
    ['user' => $user, 'business' => $business, 'framework' => $framework] = workspace();
    $template = FrameworkTemplate::factory()->create([
        'framework_id' => $framework->id,
        'template_data' => ['notes' => 'Dari template'],
    ]);

    $this->actingAs($user)
        ->post(route('documents.store', [$business, $framework]), [
            'title' => 'Dari template',
            'template_id' => $template->id,
        ])
        ->assertRedirect();

    expect(FrameworkDocument::query()->first()?->document_data['notes'] ?? null)->toBe('Dari template');
});

it('creates a document from an example', function () {
    ['user' => $user, 'business' => $business, 'framework' => $framework] = workspace();
    $example = FrameworkExample::factory()->create([
        'framework_id' => $framework->id,
        'example_data' => ['notes' => 'Dari contoh'],
    ]);

    $this->actingAs($user)
        ->post(route('documents.store', [$business, $framework]), [
            'title' => 'Dari contoh',
            'example_id' => $example->id,
        ])
        ->assertRedirect();

    expect(FrameworkDocument::query()->first()?->document_data['notes'] ?? null)->toBe('Dari contoh');
});

it('blocks coming soon frameworks from the editor', function () {
    ['user' => $user, 'business' => $business] = workspace();
    $comingSoon = Framework::factory()->comingSoon()->create();

    $this->actingAs($user)
        ->get(route('documents.create', [$business, $comingSoon]))
        ->assertForbidden();

    $this->actingAs($user)
        ->from(route('frameworks.show', $comingSoon))
        ->post(route('documents.store', [$business, $comingSoon]), [
            'title' => 'Tidak boleh',
        ])
        ->assertRedirect()
        ->assertSessionHasErrors('framework');

    expect($comingSoon->status)->toBe(FrameworkStatus::ComingSoon);
    expect(FrameworkDocument::query()->count())->toBe(0);
});

it('prevents another user from viewing a document', function () {
    ['user' => $user, 'business' => $business, 'framework' => $framework] = workspace();
    $document = FrameworkDocument::factory()->create([
        'business_id' => $business->id,
        'framework_id' => $framework->id,
        'framework_version_id' => $framework->versions()->first()->id,
        'created_by' => $user->id,
    ]);
    $stranger = User::factory()->create();

    $this->actingAs($stranger)
        ->get(route('documents.show', [$business, $document]))
        ->assertForbidden();
});

it('imports mapped data from a related framework', function () {
    ['user' => $user, 'business' => $business] = workspace();
    $swot = Framework::factory()->create(['slug' => 'swot', 'name' => 'SWOT', 'renderer' => 'matrix_2x2']);
    $tows = Framework::factory()->create(['slug' => 'tows', 'name' => 'TOWS', 'renderer' => 'strategy_matrix']);
    $swot->versions()->first()?->update(['schema' => swotSchema()]);
    $tows->versions()->first()?->update(['schema' => swotSchema()]);

    FrameworkRelationship::factory()->create([
        'source_framework_id' => $swot->id,
        'target_framework_id' => $tows->id,
        'relationship_type' => FrameworkRelationshipType::ConvertsTo,
        'mapping_rule' => [
            'fields' => [
                'strengths' => 'strengths',
                'weaknesses' => 'weaknesses',
                'opportunities' => 'opportunities',
                'threats' => 'threats',
            ],
        ],
    ]);

    $source = FrameworkDocument::factory()->completed()->create([
        'business_id' => $business->id,
        'framework_id' => $swot->id,
        'framework_version_id' => $swot->versions()->first()->id,
        'created_by' => $user->id,
        'document_data' => [
            'strengths' => statements('Tim kuat'),
            'weaknesses' => statements('Proses manual'),
            'opportunities' => statements('Pasar baru'),
            'threats' => statements('Kompetitor'),
        ],
    ]);
    $target = FrameworkDocument::factory()->create([
        'business_id' => $business->id,
        'framework_id' => $tows->id,
        'framework_version_id' => $tows->versions()->first()->id,
        'created_by' => $user->id,
        'document_data' => [],
    ]);

    $this->actingAs($user)
        ->post(route('documents.import', [$business, $target]), [
            'source_document_uuid' => $source->uuid,
        ])
        ->assertRedirect();

    $imported = $target->fresh()->document_data['strengths'][0]['text'] ?? null;
    expect($imported)->toBe('Tim kuat');
});
