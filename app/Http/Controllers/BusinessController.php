<?php

namespace App\Http\Controllers;

use App\Enums\BusinessStage;
use App\Enums\BusinessType;
use App\Http\Requests\StoreBusinessRequest;
use App\Http\Requests\UpdateBusinessRequest;
use App\Models\Business;
use App\Models\Industry;
use App\Services\BusinessWorkspaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class BusinessController extends Controller
{
    public function index(Request $request): Response
    {
        $businesses = Business::query()
            ->where('owner_id', $request->user()->id)
            ->with('industry')
            ->orderBy('name')
            ->get()
            ->map(fn (Business $business): array => [
                'id' => $business->id,
                'name' => $business->name,
                'slug' => $business->slug,
                'industry' => $business->industry?->name,
                'business_type' => $business->business_type?->label(),
                'updated_at' => $business->updated_at?->toIso8601String(),
            ]);

        return Inertia::render('Businesses/Index', [
            'businesses' => $businesses,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Businesses/Create', $this->formOptions());
    }

    public function store(StoreBusinessRequest $request, BusinessWorkspaceService $workspace): RedirectResponse
    {
        $business = $workspace->create($request->user(), $request->businessData(), $request->contextData());
        $request->session()->put('current_business_slug', $business->slug);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Bisnis baru disimpan.']);

        return to_route('businesses.show', $business);
    }

    public function show(Request $request, Business $business, BusinessWorkspaceService $workspace): Response
    {
        Gate::authorize('view', $business);

        $request->session()->put('current_business_slug', $business->slug);

        return Inertia::render('Businesses/Show', [
            'business' => $workspace->profilePayload($business->load(['industry', 'context'])),
        ]);
    }

    public function edit(Business $business): Response
    {
        Gate::authorize('update', $business);

        $business->load(['industry', 'context']);

        return Inertia::render('Businesses/Edit', [
            ...$this->formOptions(),
            'business' => [
                'name' => $business->name,
                'slug' => $business->slug,
                'legal_name' => $business->legal_name,
                'industry_id' => $business->industry_id,
                'business_type' => $business->business_type?->value,
                'business_stage' => $business->business_stage?->value,
                'description' => $business->description,
                'short_description' => $business->short_description,
                'founded_year' => $business->founded_year,
                'employee_range' => $business->employee_range,
                'primary_location' => $business->primary_location,
                'website' => $business->website,
                'context' => $business->currentContextData(),
            ],
        ]);
    }

    public function update(UpdateBusinessRequest $request, Business $business, BusinessWorkspaceService $workspace): RedirectResponse
    {
        $workspace->update($business, $request->businessData(), $request->contextData(), $request->user());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Profil bisnis diperbarui.']);

        return to_route('businesses.show', $business);
    }

    public function destroy(Request $request, Business $business): RedirectResponse
    {
        Gate::authorize('delete', $business);
        $business->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Bisnis dihapus.']);

        return to_route('businesses.index');
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'industries' => Industry::query()->orderBy('name')->get(['id', 'name']),
            'businessTypes' => collect(BusinessType::cases())->map(fn (BusinessType $type): array => [
                'value' => $type->value,
                'label' => $type->label(),
            ]),
            'businessStages' => collect(BusinessStage::cases())->map(fn (BusinessStage $stage): array => [
                'value' => $stage->value,
                'label' => $stage->label(),
            ]),
        ];
    }
}
