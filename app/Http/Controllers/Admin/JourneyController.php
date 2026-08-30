<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Journey;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class JourneyController extends Controller
{
    public function index(): Response
    {
        $journeys = Journey::query()
            ->with('steps.framework')
            ->orderBy('sort_order')
            ->get();

        return Inertia::render('Admin/Journeys/Index', [
            'journeys' => $journeys,
        ]);
    }

    public function update(Request $request, Journey $journey): RedirectResponse
    {
        $journey->update($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'string'],
        ]));

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Journey diperbarui.']);

        return back();
    }
}
