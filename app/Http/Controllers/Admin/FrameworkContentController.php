<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FrameworkContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FrameworkContentController extends Controller
{
    public function index(): Response
    {
        $contents = FrameworkContent::query()
            ->with('framework:id,name,slug')
            ->orderBy('id')
            ->paginate(30);

        return Inertia::render('Admin/Contents/Index', [
            'contents' => $contents,
        ]);
    }

    public function update(Request $request, FrameworkContent $content): RedirectResponse
    {
        $content->update($request->validate([
            'overview' => ['nullable', 'string'],
            'instructions' => ['nullable', 'string'],
            'tips' => ['nullable', 'string'],
        ]));

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Konten diperbarui.']);

        return back();
    }
}
