<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompareDocumentsRequest;
use App\Models\Business;
use App\Models\DocumentComparison;
use App\Models\FrameworkDocument;
use App\Services\ComparisonService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class FrameworkComparisonController extends Controller
{
    public function create(Request $request, Business $business): Response
    {
        Gate::authorize('view', $business);

        $frameworkSlug = $request->string('framework')->toString();

        $documents = FrameworkDocument::query()
            ->where('business_id', $business->id)
            ->with('framework')
            ->when($frameworkSlug !== '', fn ($query) => $query->whereHas('framework', fn ($frameworkQuery) => $frameworkQuery->where('slug', $frameworkSlug)))
            ->orderByDesc('updated_at')
            ->get()
            ->map(fn (FrameworkDocument $document): array => [
                'uuid' => $document->uuid,
                'title' => $document->title,
                'framework' => $document->framework->name,
                'framework_slug' => $document->framework->slug,
                'period_label' => $document->period_label,
                'status' => $document->status->value,
                'updated_at' => $document->updated_at?->toIso8601String(),
            ])
            ->values()
            ->all();

        return Inertia::render('Compare/Create', [
            'business' => ['name' => $business->name, 'slug' => $business->slug],
            'documents' => $documents,
            'framework' => $frameworkSlug,
        ]);
    }

    public function store(CompareDocumentsRequest $request, Business $business): RedirectResponse
    {
        $documents = FrameworkDocument::query()
            ->where('business_id', $business->id)
            ->whereIn('uuid', $request->validated('document_uuids'))
            ->get();

        abort_unless($documents->count() === count($request->validated('document_uuids')), 422);

        $saved = DocumentComparison::query()->create([
            'user_id' => $request->user()->id,
            'business_id' => $business->id,
            'framework_id' => $documents->first()->framework_id,
            'title' => 'Perbandingan '.$documents->first()->framework->name,
            'document_ids' => $documents->pluck('id')->all(),
        ]);

        return to_route('compare.show', [$business, $saved]);
    }

    public function show(Business $business, DocumentComparison $comparison, ComparisonService $service): Response
    {
        Gate::authorize('view', $comparison);
        abort_unless($comparison->business_id === $business->id, 404);

        $documents = FrameworkDocument::query()
            ->whereIn('id', $comparison->document_ids)
            ->with(['framework', 'frameworkVersion', 'contextSnapshot', 'business'])
            ->get()
            ->sortBy(fn (FrameworkDocument $document) => array_search($document->id, $comparison->document_ids, true))
            ->values()
            ->all();

        return Inertia::render('Compare/Show', [
            'business' => ['name' => $business->name, 'slug' => $business->slug],
            'comparison' => $service->compare($documents),
            'title' => $comparison->title,
        ]);
    }
}
