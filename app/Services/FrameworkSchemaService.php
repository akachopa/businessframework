<?php

namespace App\Services;

use Illuminate\Support\Str;
use InvalidArgumentException;

class FrameworkSchemaService
{
    /**
     * @var list<string>
     */
    public const FIELD_TYPES = [
        'text',
        'textarea',
        'rich_text',
        'number',
        'percentage',
        'currency',
        'date',
        'date_range',
        'select',
        'multi_select',
        'rating',
        'boolean',
        'repeatable_text',
        'repeatable_statement',
        'repeatable_object',
        'matrix_cell',
        'table',
        'score',
        'formula',
        'relation',
        'evidence_list',
        'tags',
        'questionnaire_dimension',
    ];

    /**
     * @var list<string>
     */
    public const RENDERERS = [
        'form',
        'guided',
        'matrix_2x2',
        'strategy_matrix',
        'canvas',
        'split_canvas',
        'scorecard',
        'tree',
        'fishbone',
        'timeline',
        'table',
        'card_grid',
        'hierarchy',
        'goal_tree',
        'questionnaire',
        'flow',
        'kanban-lite',
        'chain',
        'cycle',
        'persona',
        'journey',
        'impact_effort',
    ];

    /**
     * @param  array<string, mixed>  $schema
     * @return array<string, mixed>
     */
    public function validate(array $schema): array
    {
        $renderer = $schema['renderer'] ?? 'form';

        if (! is_string($renderer) || ! in_array($renderer, self::RENDERERS, true)) {
            throw new InvalidArgumentException('Renderer tidak didukung.');
        }

        $sections = $schema['sections'] ?? [];

        if (! is_array($sections) || $sections === []) {
            throw new InvalidArgumentException('Schema harus memiliki sections.');
        }

        $keys = [];

        foreach ($sections as $index => $section) {
            if (! is_array($section) || ! isset($section['key'], $section['type'])) {
                throw new InvalidArgumentException("Section ke-{$index} tidak valid.");
            }

            $key = (string) $section['key'];

            if (in_array($key, $keys, true)) {
                throw new InvalidArgumentException("Section key '{$key}' duplikat.");
            }

            $keys[] = $key;

            if (! in_array($section['type'], self::FIELD_TYPES, true)) {
                throw new InvalidArgumentException("Tipe field '{$section['type']}' tidak didukung.");
            }
        }

        return $schema;
    }

    /**
     * @param  array<string, mixed>  $schema
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function normalize(array $schema, array $data): array
    {
        $normalized = [];

        foreach ($schema['sections'] ?? [] as $section) {
            if (! is_array($section) || ! isset($section['key'])) {
                continue;
            }

            $key = (string) $section['key'];
            $value = $data[$key] ?? $this->emptyValue($section);
            $normalized[$key] = $this->normalizeSection($section, $value);
        }

        return $normalized;
    }

    /**
     * @param  array<string, mixed>  $schema
     * @param  array<string, mixed>  $data
     * @return array{completed: int, total: int, percentage: int, missing: list<string>}
     */
    public function completion(array $schema, array $data): array
    {
        $required = [];

        foreach ($schema['sections'] ?? [] as $section) {
            if (! is_array($section) || empty($section['required'])) {
                continue;
            }

            $required[] = $section;
        }

        $total = count($required);
        $completed = 0;
        $missing = [];

        foreach ($required as $section) {
            $key = (string) $section['key'];

            if ($this->sectionHasContent($section, $data[$key] ?? null)) {
                $completed++;
            } else {
                $missing[] = $key;
            }
        }

        $percentage = $total === 0 ? 100 : (int) round(($completed / $total) * 100);

        return [
            'completed' => $completed,
            'total' => $total,
            'percentage' => $percentage,
            'missing' => $missing,
        ];
    }

    /**
     * @param  array<string, mixed>  $schema
     * @param  array<string, mixed>  $data
     */
    public function assertCompletable(array $schema, array $data): void
    {
        $completion = $this->completion($schema, $data);

        if ($completion['missing'] !== []) {
            throw new InvalidArgumentException('Masih ada bagian wajib yang belum diisi: '.implode(', ', $completion['missing']));
        }
    }

    /**
     * @param  array<string, mixed>  $section
     */
    public function emptyValue(array $section): mixed
    {
        return match ($section['type']) {
            'repeatable_text', 'repeatable_statement', 'repeatable_object', 'table', 'evidence_list', 'tags', 'multi_select' => [],
            'boolean' => false,
            'number', 'percentage', 'currency', 'score', 'rating', 'questionnaire_dimension' => null,
            default => '',
        };
    }

    /**
     * @param  array<string, mixed>  $section
     */
    private function normalizeSection(array $section, mixed $value): mixed
    {
        return match ($section['type']) {
            'repeatable_statement' => $this->normalizeStatements(array_values(is_array($value) ? $value : [])),
            'repeatable_text', 'repeatable_object', 'table', 'evidence_list' => array_values(is_array($value) ? $value : []),
            'boolean' => (bool) $value,
            default => $value,
        };
    }

    /**
     * @param  list<mixed>  $items
     * @return list<array<string, mixed>>
     */
    private function normalizeStatements(array $items): array
    {
        $normalized = [];

        foreach ($items as $item) {
            if (is_string($item)) {
                $item = ['text' => $item];
            }

            if (! is_array($item)) {
                continue;
            }

            $normalized[] = [
                'id' => $item['id'] ?? (string) Str::uuid(),
                'text' => (string) ($item['text'] ?? ''),
                'description' => $item['description'] ?? '',
                'evidence' => array_values(is_array($item['evidence'] ?? null) ? $item['evidence'] : []),
                'importance' => isset($item['importance']) ? (int) $item['importance'] : null,
                'confidence' => isset($item['confidence']) ? (int) $item['confidence'] : null,
                'priority' => isset($item['priority']) ? (int) $item['priority'] : null,
                'tags' => array_values(is_array($item['tags'] ?? null) ? $item['tags'] : []),
                'source' => $item['source'] ?? '',
                'note' => $item['note'] ?? '',
            ];
        }

        return $normalized;
    }

    /**
     * @param  array<string, mixed>  $section
     */
    private function sectionHasContent(array $section, mixed $value): bool
    {
        return match ($section['type']) {
            'repeatable_statement', 'repeatable_text', 'repeatable_object', 'table' => is_array($value) && collect($value)->contains(function (mixed $item): bool {
                if (is_string($item)) {
                    return trim($item) !== '';
                }

                if (! is_array($item)) {
                    return false;
                }

                $text = $item['text'] ?? $item['name'] ?? $item['action'] ?? $item['title'] ?? null;

                return is_string($text) && trim($text) !== '';
            }),
            'boolean' => true,
            default => is_string($value) ? trim($value) !== '' : $value !== null && $value !== [],
        };
    }
}
