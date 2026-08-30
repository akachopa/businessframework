<?php

namespace App\Http\Middleware;

use App\Models\Business;
use App\Models\Favorite;
use App\Models\Framework;
use App\Models\FrameworkCategory;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * @var string
     */
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $businesses = [];
        $currentBusiness = null;

        if ($user) {
            $businesses = Business::query()
                ->where('owner_id', $user->id)
                ->orWhereHas('members', fn ($query) => $query->where('user_id', $user->id)->where('status', 'active'))
                ->orderBy('name')
                ->get(['id', 'name', 'slug'])
                ->map(fn (Business $business): array => [
                    'id' => $business->id,
                    'name' => $business->name,
                    'slug' => $business->slug,
                ])
                ->all();

            $currentParam = $request->route('business');
            $currentSlug = $currentParam instanceof Business
                ? $currentParam->slug
                : $currentParam;
            $currentBusiness = collect($businesses)->firstWhere('slug', $currentSlug)
                ?? collect($businesses)->firstWhere('slug', $request->session()->get('current_business_slug'))
                ?? ($businesses[0] ?? null);

            if ($currentBusiness) {
                $request->session()->put('current_business_slug', $currentBusiness['slug']);
            }
        }

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $user,
                'isAdmin' => $user?->isPlatformAdmin() ?? false,
            ],
            'workspace' => [
                'businesses' => $businesses,
                'currentBusiness' => $currentBusiness,
                'categories' => $user
                    ? FrameworkCategory::query()->orderBy('sort_order')->get(['name', 'slug'])
                    : [],
                'favoriteFrameworkIds' => $user
                    ? Favorite::query()
                        ->where('user_id', $user->id)
                        ->where('favoritable_type', Framework::class)
                        ->pluck('favoritable_id')
                        ->all()
                    : [],
            ],
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
        ];
    }
}
