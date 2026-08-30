<?php

namespace App\Services;

use App\Enums\DocumentStatus;
use App\Enums\FrameworkRelationshipType;
use App\Models\Business;
use App\Models\Framework;
use App\Models\FrameworkDocument;
use App\Models\FrameworkRelationship;

class RecommendationService
{
    /**
     * @return list<array<string, mixed>>
     */
    public function forBusiness(Business $business): array
    {
        $completed = FrameworkDocument::query()
            ->where('business_id', $business->id)
            ->whereIn('status', [DocumentStatus::Completed, DocumentStatus::Reviewed])
            ->orderByDesc('completed_at')
            ->with('framework')
            ->get();

        $completedSlugs = $completed->pluck('framework.slug')->filter()->unique()->values();

        if ($completedSlugs->isEmpty()) {
            return $this->frameworksBySlug(['wheel-of-business', 'swot']);
        }

        $latest = $completed->first();
        $next = FrameworkRelationship::query()
            ->where('source_framework_id', $latest?->framework_id)
            ->where('relationship_type', FrameworkRelationshipType::RecommendedNext)
            ->orderBy('priority')
            ->with('targetFramework')
            ->get()
            ->pluck('targetFramework')
            ->filter()
            ->unique('id')
            ->values();

        if ($next->isNotEmpty()) {
            return array_values($next->map(fn (Framework $framework): array => $this->toArray($framework))->all());
        }

        if (! $completedSlugs->contains('swot')) {
            return $this->frameworksBySlug(['swot']);
        }

        return $this->frameworksBySlug(['tows', 'gap-analysis']);
    }

    /**
     * @param  list<string>  $slugs
     * @return list<array<string, mixed>>
     */
    private function frameworksBySlug(array $slugs): array
    {
        return array_values(Framework::query()
            ->whereIn('slug', $slugs)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (Framework $framework): array => $this->toArray($framework))
            ->all());
    }

    /**
     * @return array<string, mixed>
     */
    private function toArray(Framework $framework): array
    {
        return [
            'id' => $framework->id,
            'name' => $framework->name,
            'slug' => $framework->slug,
            'short_description' => $framework->short_description,
            'status' => $framework->status->value,
            'estimated_minutes' => $framework->estimated_minutes,
        ];
    }
}
