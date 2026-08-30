<?php

namespace App\Http\Controllers;

use App\Enums\BusinessStage;
use App\Enums\BusinessType;
use App\Http\Requests\StoreBusinessRequest;
use App\Models\Industry;
use App\Services\BusinessWorkspaceService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class OnboardingController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Onboarding/Create', [
            'industries' => Industry::query()->orderBy('name')->get(['id', 'name']),
            'businessTypes' => collect(BusinessType::cases())->map(fn (BusinessType $type): array => [
                'value' => $type->value,
                'label' => $type->label(),
            ]),
            'businessStages' => collect(BusinessStage::cases())->map(fn (BusinessStage $stage): array => [
                'value' => $stage->value,
                'label' => $stage->label(),
            ]),
        ]);
    }

    public function store(StoreBusinessRequest $request, BusinessWorkspaceService $workspace): RedirectResponse
    {
        $business = $workspace->create($request->user(), $request->businessData(), $request->contextData());

        $request->session()->put('current_business_slug', $business->slug);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Profil bisnis berhasil dibuat.']);

        return to_route('dashboard');
    }
}
