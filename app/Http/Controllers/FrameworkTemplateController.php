<?php

namespace App\Http\Controllers;

use App\Models\FrameworkTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class FrameworkTemplateController extends Controller
{
    public function index(Request $request): Response
    {
        $templates = FrameworkTemplate::query()
            ->published()
            ->with('framework')
            ->when($request->string('framework')->toString(), fn ($query, string $slug) => $query->whereHas('framework', fn ($frameworkQuery) => $frameworkQuery->where('slug', $slug)))
            ->orderBy('name')
            ->get()
            ->map(fn (FrameworkTemplate $template): array => [
                'id' => $template->id,
                'name' => $template->name,
                'description' => $template->description,
                'framework' => [
                    'name' => $template->framework->name,
                    'slug' => $template->framework->slug,
                    'status' => $template->framework->status->value,
                ],
            ]);

        return Inertia::render('Templates/Index', [
            'templates' => $templates,
        ]);
    }

    public function show(FrameworkTemplate $template): Response
    {
        Gate::authorize('view', $template);

        $template->load('framework');

        return Inertia::render('Templates/Show', [
            'template' => [
                'id' => $template->id,
                'name' => $template->name,
                'description' => $template->description,
                'template_data' => $template->template_data,
                'framework' => [
                    'name' => $template->framework->name,
                    'slug' => $template->framework->slug,
                    'status' => $template->framework->status->value,
                ],
            ],
        ]);
    }
}
