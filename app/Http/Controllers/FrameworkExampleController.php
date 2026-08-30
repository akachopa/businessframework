<?php

namespace App\Http\Controllers;

use App\Models\FrameworkExample;
use App\Models\Sector;
use App\Support\WorkspacePresenter;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FrameworkExampleController extends Controller
{
    public function index(Request $request): Response
    {
        $sector = $request->string('sector')->toString();
        $framework = $request->string('framework')->toString();

        $examples = FrameworkExample::query()
            ->published()
            ->with(['framework', 'sector'])
            ->when($sector !== '', fn ($query) => $query->whereHas('sector', fn ($sectorQuery) => $sectorQuery->where('slug', $sector)))
            ->when($framework !== '', fn ($query) => $query->whereHas('framework', fn ($frameworkQuery) => $frameworkQuery->where('slug', $framework)))
            ->orderByDesc('is_featured')
            ->orderBy('title')
            ->paginate(18)
            ->withQueryString()
            ->through(fn (FrameworkExample $example): array => WorkspacePresenter::example($example));

        return Inertia::render('Examples/Index', [
            'examples' => $examples,
            'sectors' => Sector::query()->orderBy('sort_order')->get(['name', 'slug']),
            'filters' => ['sector' => $sector, 'framework' => $framework],
        ]);
    }

    public function show(FrameworkExample $example): Response
    {
        abort_unless($example->published_at !== null, 404);

        $example->load(['framework', 'sector']);

        return Inertia::render('Examples/Show', [
            'example' => [
                ...WorkspacePresenter::example($example),
                'example_data' => $example->example_data,
                'schema' => $example->framework->versions()->where('version', $example->framework->current_version)->first()?->schema,
            ],
        ]);
    }
}
