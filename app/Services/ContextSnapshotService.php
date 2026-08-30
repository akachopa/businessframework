<?php

namespace App\Services;

use App\Models\Business;
use App\Models\BusinessContextSnapshot;

class ContextSnapshotService
{
    /**
     * @return array<string, mixed>
     */
    public function currentContext(Business $business): array
    {
        $business->loadMissing(['industry', 'context']);

        $context = $business->currentContextData();

        return [
            'business_name' => $business->name,
            'legal_name' => $business->legal_name,
            'industry' => $business->industry?->name,
            'business_type' => $business->business_type?->value,
            'business_stage' => $business->business_stage?->value,
            'employee_range' => $business->employee_range,
            'primary_location' => $business->primary_location,
            'description' => $business->description,
            ...$context,
        ];
    }

    public function capture(Business $business, string $source = 'document_create'): BusinessContextSnapshot
    {
        return $business->contextSnapshots()->create([
            'context_data' => $this->currentContext($business),
            'captured_at' => now(),
            'source' => $source,
        ]);
    }

    /**
     * @param  array<string, mixed>  $schema
     * @return list<array{field: string, label: string, values: list<string>}>
     */
    public function suggestions(Business $business, array $schema): array
    {
        $context = $this->currentContext($business);
        $suggestions = [];

        foreach ($schema['sections'] ?? [] as $section) {
            if (! is_array($section) || empty($section['context_sources'])) {
                continue;
            }

            $values = [];

            foreach ($section['context_sources'] as $path) {
                $extracted = data_get($context, str_replace('business.', '', (string) $path));

                if (is_string($extracted) && trim($extracted) !== '') {
                    $values[] = $extracted;
                }

                if (is_array($extracted)) {
                    foreach ($extracted as $item) {
                        if (is_string($item) && trim($item) !== '') {
                            $values[] = $item;
                        }
                    }
                }
            }

            $values = array_values(array_unique($values));

            if ($values === []) {
                continue;
            }

            $suggestions[] = [
                'field' => (string) $section['key'],
                'label' => (string) ($section['label'] ?? $section['key']),
                'values' => $values,
            ];
        }

        return $suggestions;
    }
}
