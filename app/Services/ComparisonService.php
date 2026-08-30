<?php

namespace App\Services;

use App\Models\FrameworkDocument;

class ComparisonService
{
    /**
     * @param  array<int, FrameworkDocument>  $documents
     * @return array<string, mixed>
     */
    public function compare(array $documents): array
    {
        $documents = array_values($documents);

        if (count($documents) < 2 || count($documents) > 4) {
            throw new \InvalidArgumentException('Perbandingan membutuhkan 2 sampai 4 dokumen.');
        }

        $frameworkId = $documents[0]->framework_id;

        foreach ($documents as $document) {
            if ($document->framework_id !== $frameworkId) {
                throw new \InvalidArgumentException('Hanya dokumen dari framework yang sama yang dapat dibandingkan.');
            }
        }

        $schema = $documents[0]->frameworkVersion->schema;
        $sections = [];

        foreach ($schema['sections'] ?? [] as $section) {
            if (! is_array($section) || ! isset($section['key'])) {
                continue;
            }

            $key = (string) $section['key'];
            $columns = [];

            foreach ($documents as $document) {
                $columns[] = $document->document_data[$key] ?? null;
            }

            $sections[] = [
                'key' => $key,
                'label' => (string) ($section['label'] ?? $key),
                'type' => (string) ($section['type'] ?? 'text'),
                'values' => $columns,
                'change_summary' => $this->changeSummary($section, $columns),
            ];
        }

        return [
            'documents' => array_values(collect($documents)->map(fn (FrameworkDocument $document): array => [
                'uuid' => $document->uuid,
                'title' => $document->title,
                'period_label' => $document->period_label,
                'status' => $document->status->value,
                'updated_at' => $document->updated_at?->toIso8601String(),
                'calculated_data' => $document->calculated_data,
                'context' => $document->contextSnapshot?->context_data,
            ])->all()),
            'sections' => $sections,
            'score_deltas' => $this->scoreDeltas($documents),
            'context_comparison' => $this->contextComparison($documents),
        ];
    }

    /**
     * @param  array<string, mixed>  $section
     * @param  list<mixed>  $columns
     * @return array{added: list<string>, removed: list<string>, retained: list<string>, changed: list<string>}
     */
    public function changeSummary(array $section, array $columns): array
    {
        $first = $this->texts($section, $columns[0] ?? null);
        $last = $this->texts($section, $columns[count($columns) - 1] ?? null);

        $added = array_values(array_diff($last, $first));
        $removed = array_values(array_diff($first, $last));
        $retained = array_values(array_intersect($first, $last));

        return [
            'added' => $added,
            'removed' => $removed,
            'retained' => $retained,
            'changed' => [],
        ];
    }

    /**
     * @param  array<string, mixed>  $section
     * @return list<string>
     */
    private function texts(array $section, mixed $value): array
    {
        if (is_string($value) && trim($value) !== '') {
            return [trim($value)];
        }

        if (! is_array($value)) {
            return [];
        }

        $texts = [];

        foreach ($value as $item) {
            if (is_string($item) && trim($item) !== '') {
                $texts[] = $this->normalizeText($item);
            }

            if (is_array($item)) {
                $text = $item['text'] ?? $item['name'] ?? $item['action'] ?? $item['title'] ?? null;

                if (is_string($text) && trim($text) !== '') {
                    $texts[] = $this->normalizeText($text);
                }
            }
        }

        return array_values(array_unique($texts));
    }

    private function normalizeText(string $value): string
    {
        return mb_strtolower(trim(preg_replace('/\s+/', ' ', $value) ?? $value));
    }

    /**
     * @param  array<int, FrameworkDocument>  $documents
     * @return list<array<string, mixed>>
     */
    private function scoreDeltas(array $documents): array
    {
        $keys = collect($documents)
            ->flatMap(fn (FrameworkDocument $document) => array_keys($document->calculated_data ?? []))
            ->unique()
            ->filter(fn (string $key): bool => is_numeric(data_get($documents[0]->calculated_data, $key)))
            ->values();

        return array_values($keys->map(function (string $key) use ($documents): array {
            $values = array_map(fn (FrameworkDocument $document): mixed => $document->calculated_data[$key] ?? null, $documents);
            $first = is_numeric($values[0] ?? null) ? (float) $values[0] : null;
            $last = is_numeric($values[count($values) - 1] ?? null) ? (float) $values[count($values) - 1] : null;

            return [
                'key' => $key,
                'values' => $values,
                'delta' => $first !== null && $last !== null ? round($last - $first, 2) : null,
            ];
        })->all());
    }

    /**
     * @param  array<int, FrameworkDocument>  $documents
     * @return list<array<string, mixed>>
     */
    private function contextComparison(array $documents): array
    {
        $fields = ['employee_range', 'current_revenue_range', 'current_goals', 'current_challenges', 'current_market_conditions'];
        $rows = [];

        foreach ($fields as $field) {
            $rows[] = [
                'key' => $field,
                'values' => array_map(function (FrameworkDocument $document) use ($field): mixed {
                    return data_get($document->contextSnapshot?->context_data, $field);
                }, $documents),
            ];
        }

        return $rows;
    }
}
