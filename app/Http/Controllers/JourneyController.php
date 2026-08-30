<?php

namespace App\Http\Controllers;

use App\Http\Requests\StartJourneyRequest;
use App\Models\Business;
use App\Models\Journey;
use App\Models\UserJourney;
use App\Services\JourneyService;
use App\Support\WorkspacePresenter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class JourneyController extends Controller
{
    public function index(): Response
    {
        $journeys = Journey::query()
            ->published()
            ->with('steps.framework')
            ->orderBy('sort_order')
            ->get()
            ->map(fn (Journey $journey): array => WorkspacePresenter::journey($journey));

        return Inertia::render('Journeys/Index', [
            'journeys' => $journeys,
        ]);
    }

    public function show(Journey $journey): Response
    {
        $journey->load('steps.framework');

        return Inertia::render('Journeys/Show', [
            'journey' => WorkspacePresenter::journey($journey),
        ]);
    }

    public function start(StartJourneyRequest $request, Business $business, Journey $journey, JourneyService $service): RedirectResponse
    {
        $userJourney = $service->start($request->user(), $business, $journey);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Journey dimulai.']);

        return to_route('user-journeys.show', [$business, $userJourney]);
    }

    public function showProgress(Business $business, UserJourney $userJourney): Response
    {
        Gate::authorize('view', $business);
        abort_unless($userJourney->business_id === $business->id, 404);
        abort_unless($userJourney->user_id === request()->user()->id, 403);

        $userJourney->load('journey.steps.framework');

        return Inertia::render('Journeys/Progress', [
            'business' => ['name' => $business->name, 'slug' => $business->slug],
            'userJourney' => [
                'id' => $userJourney->id,
                'current_step' => $userJourney->current_step,
                'status' => $userJourney->status->value,
            ],
            'journey' => WorkspacePresenter::journey($userJourney->journey),
        ]);
    }

    public function advance(Request $request, Business $business, UserJourney $userJourney, JourneyService $service): RedirectResponse
    {
        abort_unless($userJourney->business_id === $business->id, 404);
        abort_unless($userJourney->user_id === $request->user()->id, 403);

        $service->advance($userJourney);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Langkah journey diperbarui.']);

        return back();
    }
}
