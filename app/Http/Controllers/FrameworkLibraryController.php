<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Framework;
use App\Models\FrameworkCategory;
use App\Support\WorkspacePresenter;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FrameworkLibraryController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $categorySlug = $request->string('category')->toString();
        $status = $request->string('status')->toString();
        $search = $request->string('q')->toString();

        $favoriteIds = Favorite::query()
            ->where('user_id', $request->user()->id)
            ->where('favoritable_type', Framework::class)
            ->pluck('favoritable_id');

        $frameworks = Framework::query()
            ->with('categories')
            ->searchable($search !== '' ? $search : null)
            ->when($categorySlug !== '', function ($query) use ($categorySlug): void {
                $query->whereHas('categories', fn ($categoryQuery) => $categoryQuery->where('slug', $categorySlug));
            })
            ->when($status === 'active', fn ($query) => $query->where('status', 'active'))
            ->when($status === 'coming_soon', fn ($query) => $query->where('status', 'coming_soon'))
            ->when($status === 'favorites', fn ($query) => $query->whereIn('id', $favoriteIds))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(fn (Framework $framework): array => WorkspacePresenter::frameworkCard(
                $framework,
                $favoriteIds->contains($framework->id),
            ));

        return Inertia::render('Frameworks/Index', [
            'frameworks' => $frameworks,
            'categories' => FrameworkCategory::query()->orderBy('sort_order')->get(['name', 'slug']),
            'filters' => [
                'q' => $search,
                'category' => $categorySlug,
                'status' => $status,
            ],
        ]);
    }
}
