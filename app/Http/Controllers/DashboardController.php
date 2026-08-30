<?php

namespace App\Http\Controllers;

use App\Enums\DocumentStatus;
use App\Models\Business;
use App\Models\FrameworkDocument;
use App\Services\RecommendationService;
use App\Support\WorkspacePresenter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request, RecommendationService $recommendations): Response|RedirectResponse
    {
        $user = $request->user();
        $businesses = Business::query()
            ->where('owner_id', $user->id)
            ->orderBy('name')
            ->get();

        if ($businesses->isEmpty()) {
            return Inertia::render('Dashboard', [
                'business' => null,
                'drafts' => [],
                'recent' => [],
                'recommended' => [],
                'comparisonSuggestions' => [],
                'progress' => [
                    'completed_frameworks' => 0,
                    'active_documents' => 0,
                    'categories_explored' => 0,
                ],
            ]);
        }

        $slug = $request->session()->get('current_business_slug') ?? $businesses->first()->slug;
        $business = $businesses->firstWhere('slug', $slug) ?? $businesses->first();

        $documents = FrameworkDocument::query()
            ->where('business_id', $business->id)
            ->with(['framework', 'business'])
            ->orderByDesc('updated_at')
            ->get();

        $swotCount = $documents->where('framework.slug', 'swot')->count();

        return Inertia::render('Dashboard', [
            'business' => [
                'name' => $business->name,
                'slug' => $business->slug,
            ],
            'drafts' => $documents
                ->where('status', DocumentStatus::Draft)
                ->take(6)
                ->map(fn (FrameworkDocument $document): array => WorkspacePresenter::document($document))
                ->values()
                ->all(),
            'recent' => $documents
                ->take(8)
                ->map(fn (FrameworkDocument $document): array => WorkspacePresenter::document($document))
                ->values()
                ->all(),
            'recommended' => $recommendations->forBusiness($business),
            'comparisonSuggestions' => $swotCount >= 2
                ? [['message' => 'Anda memiliki '.$swotCount.' dokumen SWOT. Bandingkan perubahannya.', 'framework_slug' => 'swot']]
                : [],
            'progress' => [
                'completed_frameworks' => $documents->whereIn('status', [DocumentStatus::Completed, DocumentStatus::Reviewed])->pluck('framework_id')->unique()->count(),
                'active_documents' => $documents->where('status', '!=', DocumentStatus::Archived)->count(),
                'categories_explored' => $documents->pluck('framework_id')->unique()->count(),
            ],
        ]);
    }
}
