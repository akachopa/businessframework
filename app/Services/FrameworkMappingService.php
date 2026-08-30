<?php

namespace App\Services;

use App\Enums\DocumentLinkType;
use App\Enums\FrameworkRelationshipType;
use App\Events\FrameworkImported;
use App\Models\Framework;
use App\Models\FrameworkDocument;
use App\Models\FrameworkDocumentLink;
use App\Models\FrameworkRelationship;
use App\Models\User;

class FrameworkMappingService
{
    /**
     * @return list<array<string, mixed>>
     */
    public function importableSources(Framework $target, int $businessId): array
    {
        $relationships = FrameworkRelationship::query()
            ->where('target_framework_id', $target->id)
            ->whereIn('relationship_type', [
                FrameworkRelationshipType::ProvidesInputTo,
                FrameworkRelationshipType::ConvertsTo,
            ])
            ->with('sourceFramework')
            ->get();

        $sourceIds = $relationships->pluck('source_framework_id')->unique()->all();

        if ($sourceIds === []) {
            return [];
        }

        return array_values(FrameworkDocument::query()
            ->where('business_id', $businessId)
            ->whereIn('framework_id', $sourceIds)
            ->with('framework')
            ->orderByDesc('updated_at')
            ->get()
            ->map(fn (FrameworkDocument $document): array => [
                'id' => $document->id,
                'uuid' => $document->uuid,
                'title' => $document->title,
                'framework' => $document->framework->name,
                'framework_slug' => $document->framework->slug,
                'updated_at' => $document->updated_at?->toIso8601String(),
            ])
            ->all());
    }

    /**
     * @return array{mapping: array<string, string>, preview: array<string, mixed>}
     */
    public function preview(FrameworkDocument $source, Framework $target): array
    {
        $mapping = $this->mappingRule($source->framework, $target);
        $preview = $this->applyMapping($source->document_data ?? [], $mapping);

        return [
            'mapping' => $mapping,
            'preview' => $preview,
        ];
    }

    public function import(FrameworkDocument $source, FrameworkDocument $target, User $user): FrameworkDocument
    {
        $mapping = $this->mappingRule($source->framework, $target->framework);
        $imported = $this->applyMapping($source->document_data ?? [], $mapping);
        $merged = array_replace($target->document_data ?? [], $imported);

        $target->document_data = $merged;
        $target->save();

        FrameworkDocumentLink::query()->create([
            'source_document_id' => $source->id,
            'target_document_id' => $target->id,
            'link_type' => DocumentLinkType::Import,
            'mapping_data' => $mapping,
            'mapping_version' => '1',
            'imported_at' => now(),
        ]);

        FrameworkImported::dispatch($source, $target);

        return $target;
    }

    /**
     * @return array<string, string>
     */
    public function mappingRule(Framework $source, Framework $target): array
    {
        $relationship = FrameworkRelationship::query()
            ->where('source_framework_id', $source->id)
            ->where('target_framework_id', $target->id)
            ->whereIn('relationship_type', [
                FrameworkRelationshipType::ProvidesInputTo,
                FrameworkRelationshipType::ConvertsTo,
            ])
            ->first();

        $rule = $relationship?->mapping_rule['fields'] ?? null;

        if (is_array($rule) && $rule !== []) {
            return $rule;
        }

        return $this->defaultMapping($source, $target);
    }

    /**
     * @return array<string, string>
     */
    private function defaultMapping(Framework $source, Framework $target): array
    {
        if ($source->slug === 'swot' && $target->slug === 'tows') {
            return [
                'strengths' => 'strengths',
                'weaknesses' => 'weaknesses',
                'opportunities' => 'opportunities',
                'threats' => 'threats',
            ];
        }

        $sourceSections = $source->versions()->where('version', $source->current_version)->first()?->schema['sections'] ?? [];
        $targetSections = $target->versions()->where('version', $target->current_version)->first()?->schema['sections'] ?? [];
        $sourceKeys = [];
        $targetKeys = [];

        if (is_array($sourceSections)) {
            foreach ($sourceSections as $section) {
                if (is_array($section) && isset($section['key'])) {
                    $sourceKeys[] = (string) $section['key'];
                }
            }
        }

        if (is_array($targetSections)) {
            foreach ($targetSections as $section) {
                if (is_array($section) && isset($section['key'])) {
                    $targetKeys[] = (string) $section['key'];
                }
            }
        }

        $mapping = [];

        foreach (array_intersect($sourceKeys, $targetKeys) as $key) {
            $mapping[$key] = $key;
        }

        return $mapping;
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, string>  $mapping
     * @return array<string, mixed>
     */
    private function applyMapping(array $data, array $mapping): array
    {
        $result = [];

        foreach ($mapping as $from => $to) {
            if (array_key_exists($from, $data)) {
                $result[$to] = $data[$from];
            }
        }

        return $result;
    }
}
