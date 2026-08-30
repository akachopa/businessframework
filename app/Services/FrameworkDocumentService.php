<?php

namespace App\Services;

use App\Enums\DocumentLinkType;
use App\Enums\DocumentStatus;
use App\Events\FrameworkDocumentArchived;
use App\Events\FrameworkDocumentCompleted;
use App\Events\FrameworkDocumentCreated;
use App\Models\Business;
use App\Models\Framework;
use App\Models\FrameworkDocument;
use App\Models\FrameworkDocumentLink;
use App\Models\FrameworkTemplate;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FrameworkDocumentService
{
    public function __construct(
        private FrameworkSchemaService $schemaService,
        private ContextSnapshotService $snapshotService,
        private CalculatedDataService $calculatedDataService,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function create(
        Business $business,
        Framework $framework,
        User $user,
        array $attributes,
        ?FrameworkTemplate $template = null,
        ?FrameworkDocument $sourceDocument = null,
        bool $keepPreviousContext = false,
    ): FrameworkDocument {
        if (! $framework->isActive()) {
            throw ValidationException::withMessages([
                'framework' => 'Framework ini masih Coming Soon dan belum dapat digunakan.',
            ]);
        }

        $version = $framework->versions()->where('version', $framework->current_version)->first()
            ?? $framework->versions()->orderByDesc('version')->first();

        if ($version === null) {
            throw ValidationException::withMessages([
                'framework' => 'Framework belum memiliki versi schema.',
            ]);
        }

        $schema = $this->schemaService->validate($version->schema);
        $initial = $attributes['document_data'] ?? $this->emptyDocument($schema);

        if ($template) {
            $initial = $this->schemaService->normalize($schema, $template->template_data);
        }

        $snapshot = $keepPreviousContext && $sourceDocument?->contextSnapshot
            ? $sourceDocument->contextSnapshot
            : $this->snapshotService->capture($business);

        $document = DB::transaction(function () use ($business, $framework, $version, $user, $attributes, $template, $initial, $snapshot, $schema): FrameworkDocument {
            $document = FrameworkDocument::create([
                'business_id' => $business->id,
                'framework_id' => $framework->id,
                'framework_version_id' => $version->id,
                'source_template_id' => $template?->id,
                'title' => $attributes['title'] ?? $framework->name.' '.$business->name,
                'purpose' => $attributes['purpose'] ?? null,
                'period_label' => $attributes['period_label'] ?? null,
                'period_start' => $attributes['period_start'] ?? null,
                'period_end' => $attributes['period_end'] ?? null,
                'status' => DocumentStatus::Draft,
                'document_data' => $this->schemaService->normalize($schema, is_array($initial) ? $initial : []),
                'calculated_data' => $this->calculatedDataService->calculate($schema, is_array($initial) ? $initial : []),
                'tags' => $attributes['tags'] ?? [],
                'context_snapshot_id' => $snapshot->id,
                'created_by' => $user->id,
            ]);

            $this->checkpoint($document, $user, 'create');

            return $document;
        });

        FrameworkDocumentCreated::dispatch($document);

        return $document;
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $meta
     */
    public function autosave(FrameworkDocument $document, array $data, array $meta, User $user): FrameworkDocument
    {
        $schema = $document->frameworkVersion->schema;
        $normalized = $this->schemaService->normalize($schema, $data);

        $document->fill([
            'document_data' => $normalized,
            'calculated_data' => $this->calculatedDataService->calculate($schema, $normalized),
            'notes' => $meta['notes'] ?? $document->notes,
            'key_insights' => $meta['key_insights'] ?? $document->key_insights,
            'decisions' => $meta['decisions'] ?? $document->decisions,
            'next_actions' => $meta['next_actions'] ?? $document->next_actions,
            'title' => $meta['title'] ?? $document->title,
            'purpose' => $meta['purpose'] ?? $document->purpose,
            'period_label' => $meta['period_label'] ?? $document->period_label,
            'period_start' => $meta['period_start'] ?? $document->period_start,
            'period_end' => $meta['period_end'] ?? $document->period_end,
            'tags' => $meta['tags'] ?? $document->tags,
        ]);

        $document->save();

        return $document;
    }

    public function complete(FrameworkDocument $document, User $user): FrameworkDocument
    {
        $schema = $document->frameworkVersion->schema;
        $this->schemaService->assertCompletable($schema, $document->document_data ?? []);

        $document->status = DocumentStatus::Completed;
        $document->completed_at = now();
        $document->save();

        $this->checkpoint($document, $user, 'complete');

        FrameworkDocumentCompleted::dispatch($document);

        return $document;
    }

    public function review(FrameworkDocument $document, User $user): FrameworkDocument
    {
        if ($document->status !== DocumentStatus::Completed) {
            throw ValidationException::withMessages([
                'document' => 'Hanya dokumen yang sudah selesai yang dapat ditandai direview.',
            ]);
        }

        $document->status = DocumentStatus::Reviewed;
        $document->reviewed_at = now();
        $document->save();

        $this->checkpoint($document, $user, 'review');

        return $document;
    }

    public function archive(FrameworkDocument $document, User $user): FrameworkDocument
    {
        $document->status = DocumentStatus::Archived;
        $document->archived_at = now();
        $document->save();
        $document->delete();

        FrameworkDocumentArchived::dispatch($document);

        return $document;
    }

    public function restore(FrameworkDocument $document): FrameworkDocument
    {
        $document->restore();
        $document->status = DocumentStatus::Draft;
        $document->archived_at = null;
        $document->save();

        return $document;
    }

    public function duplicate(FrameworkDocument $document, User $user, ?string $title = null, bool $keepPreviousContext = false): FrameworkDocument
    {
        $copy = $this->create(
            $document->business,
            $document->framework,
            $user,
            [
                'title' => $title ?? $document->title.' (salinan)',
                'purpose' => $document->purpose,
                'period_label' => $document->period_label,
                'document_data' => $document->document_data ?? [],
                'tags' => $document->tags,
            ],
            null,
            $document,
            $keepPreviousContext,
        );

        $copy->notes = $document->notes;
        $copy->key_insights = $document->key_insights;
        $copy->decisions = $document->decisions;
        $copy->next_actions = $document->next_actions;
        $copy->save();

        FrameworkDocumentLink::query()->create([
            'source_document_id' => $document->id,
            'target_document_id' => $copy->id,
            'link_type' => DocumentLinkType::Duplicate,
            'mapping_data' => ['keep_previous_context' => $keepPreviousContext],
        ]);

        return $copy;
    }

    /**
     * @param  array<string, mixed>  $schema
     * @return array<string, mixed>
     */
    public function emptyDocument(array $schema): array
    {
        $data = [];

        foreach ($schema['sections'] ?? [] as $section) {
            if (! is_array($section) || ! isset($section['key'])) {
                continue;
            }

            $data[(string) $section['key']] = $this->schemaService->emptyValue($section);
        }

        return $data;
    }

    public function checkpoint(FrameworkDocument $document, User $user, string $reason): void
    {
        $next = (int) $document->versions()->max('version_no') + 1;

        $document->versions()->create([
            'version_no' => $next,
            'document_data' => $document->document_data,
            'reason' => $reason,
            'saved_by' => $user->id,
        ]);
    }
}
