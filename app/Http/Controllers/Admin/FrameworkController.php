<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminUpdateFrameworkRequest;
use App\Models\Framework;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class FrameworkController extends Controller
{
    public function index(): Response
    {
        $frameworks = Framework::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'status', 'renderer', 'is_featured', 'estimated_minutes']);

        return Inertia::render('Admin/Frameworks/Index', [
            'frameworks' => $frameworks,
        ]);
    }

    public function edit(Framework $framework): Response
    {
        $framework->load('content');

        return Inertia::render('Admin/Frameworks/Edit', [
            'framework' => [
                'id' => $framework->id,
                'name' => $framework->name,
                'slug' => $framework->slug,
                'short_description' => $framework->short_description,
                'status' => $framework->status->value,
                'difficulty' => $framework->difficulty->value,
                'estimated_minutes' => $framework->estimated_minutes,
                'renderer' => $framework->renderer,
                'is_featured' => $framework->is_featured,
                'sort_order' => $framework->sort_order,
                'overview' => $framework->content?->overview,
                'problems_solved' => $framework->content?->problems_solved,
                'when_to_use' => $framework->content?->when_to_use,
                'when_not_to_use' => $framework->content?->when_not_to_use,
                'instructions' => $framework->content?->instructions,
                'mistakes' => $framework->content?->mistakes,
                'tips' => $framework->content?->tips,
                'limitations' => $framework->content?->limitations,
            ],
        ]);
    }

    public function update(AdminUpdateFrameworkRequest $request, Framework $framework): RedirectResponse
    {
        $data = $request->validated();

        $framework->update([
            'name' => $data['name'],
            'short_description' => $data['short_description'] ?? null,
            'status' => $data['status'],
            'difficulty' => $data['difficulty'],
            'estimated_minutes' => $data['estimated_minutes'] ?? $framework->estimated_minutes,
            'renderer' => $data['renderer'],
            'is_featured' => $data['is_featured'] ?? false,
            'sort_order' => $data['sort_order'] ?? $framework->sort_order,
        ]);

        $framework->contents()->updateOrCreate(
            ['locale' => 'id'],
            [
                'overview' => $data['overview'] ?? null,
                'problems_solved' => $data['problems_solved'] ?? null,
                'when_to_use' => $data['when_to_use'] ?? null,
                'when_not_to_use' => $data['when_not_to_use'] ?? null,
                'instructions' => $data['instructions'] ?? null,
                'mistakes' => $data['mistakes'] ?? null,
                'tips' => $data['tips'] ?? null,
                'limitations' => $data['limitations'] ?? null,
            ],
        );

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Framework diperbarui.']);

        return back();
    }
}
