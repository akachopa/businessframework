<?php

namespace App\Services;

use App\Models\FrameworkDocument;

class CalculatedDataService
{
    /**
     * @param  array<string, mixed>  $schema
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function calculate(array $schema, array $data): array
    {
        $renderer = $schema['renderer'] ?? 'form';

        return match ($renderer) {
            'questionnaire', 'scorecard' => $this->scoreSummary($schema, $data),
            'table' => $this->tableSummary($data),
            default => [
                'section_count' => count($schema['sections'] ?? []),
            ],
        };
    }

    /**
     * @param  array<string, mixed>  $schema
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function scoreSummary(array $schema, array $data): array
    {
        $scores = [];

        foreach ($schema['sections'] ?? [] as $section) {
            if (! is_array($section)) {
                continue;
            }

            $key = (string) $section['key'];
            $value = $data[$key] ?? null;

            if (is_numeric($value)) {
                $scores[$key] = (float) $value;
            }
        }

        if ($scores === []) {
            return ['average_score' => null, 'lowest_dimensions' => []];
        }

        $average = array_sum($scores) / count($scores);
        asort($scores);

        return [
            'average_score' => round($average, 1),
            'lowest_dimensions' => array_slice(array_keys($scores), 0, 2),
            'scores' => $scores,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function tableSummary(array $data): array
    {
        $rows = [];

        foreach ($data as $value) {
            if (is_array($value) && array_is_list($value)) {
                $rows = $value;
                break;
            }
        }

        $onTrack = 0;
        $offTrack = 0;

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $status = strtolower((string) ($row['status'] ?? ''));

            if (in_array($status, ['on_track', 'on-track', 'hijau', 'good'], true)) {
                $onTrack++;
            }

            if (in_array($status, ['off_track', 'off-track', 'merah', 'bad'], true)) {
                $offTrack++;
            }
        }

        $withTarget = collect($rows)->filter(fn ($row) => is_array($row) && isset($row['current'], $row['target']))->values();
        $completion = $withTarget->count() === 0
            ? 0
            : (int) round($withTarget->avg(function (array $row): float {
                $target = (float) $row['target'];

                if ($target === 0.0) {
                    return 0;
                }

                return min(100, ((float) $row['current'] / $target) * 100);
            }));

        return [
            'row_count' => count($rows),
            'on_track_count' => $onTrack,
            'off_track_count' => $offTrack,
            'completion_percentage' => $completion,
        ];
    }

    public function refresh(FrameworkDocument $document): FrameworkDocument
    {
        $schema = $document->frameworkVersion->schema;
        $document->calculated_data = $this->calculate($schema, $document->document_data ?? []);
        $document->save();

        return $document;
    }
}
