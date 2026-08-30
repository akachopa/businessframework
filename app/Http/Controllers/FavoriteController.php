<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Framework;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FavoriteController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'framework_slug' => ['required', 'exists:frameworks,slug'],
        ]);

        $framework = Framework::query()->where('slug', $validated['framework_slug'])->firstOrFail();

        Favorite::query()->firstOrCreate([
            'user_id' => $request->user()->id,
            'favoritable_type' => Framework::class,
            'favoritable_id' => $framework->id,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Ditambahkan ke favorit.']);

        return back();
    }

    public function destroy(Request $request, Framework $framework): RedirectResponse
    {
        Favorite::query()
            ->where('user_id', $request->user()->id)
            ->where('favoritable_type', Framework::class)
            ->where('favoritable_id', $framework->id)
            ->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Dihapus dari favorit.']);

        return back();
    }
}
