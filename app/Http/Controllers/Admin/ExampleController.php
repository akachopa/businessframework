<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Framework;
use App\Models\FrameworkExample;
use App\Models\Sector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ExampleController extends Controller
{
    public function index(): Response
    {
        $examples = FrameworkExample::query()
            ->with(['framework:id,name,slug', 'sector:id,name,slug'])
            ->orderByDesc('id')
            ->paginate(30);

        return Inertia::render('Admin/Examples/Index', [
            'examples' => $examples,
            'frameworks' => Framework::query()->orderBy('name')->get(['id', 'name']),
            'sectors' => Sector::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'framework_id' => ['required', 'exists:frameworks,id'],
            'sector_id' => ['required', 'exists:sectors,id'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'example_data' => ['required', 'array'],
        ]);

        FrameworkExample::query()->create([
            ...$data,
            'published_at' => now(),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Contoh dipublikasikan.']);

        return back();
    }

    public function update(Request $request, FrameworkExample $example): RedirectResponse
    {
        $example->update($request->validate([
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['boolean'],
        ]));

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Contoh diperbarui.']);

        return back();
    }
}
