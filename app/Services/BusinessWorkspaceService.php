<?php

namespace App\Services;

use App\Enums\BusinessMemberRole;
use App\Enums\BusinessMemberStatus;
use App\Events\BusinessCreated;
use App\Events\BusinessUpdated;
use App\Models\Business;
use App\Models\BusinessContext;
use App\Models\User;
use Illuminate\Support\Str;

class BusinessWorkspaceService
{
    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $context
     */
    public function create(User $user, array $data, array $context = []): Business
    {
        $business = Business::create([
            ...$data,
            'owner_id' => $user->id,
            'slug' => $this->uniqueSlug($user, (string) $data['name']),
        ]);

        $business->members()->create([
            'user_id' => $user->id,
            'role' => BusinessMemberRole::Owner,
            'status' => BusinessMemberStatus::Active,
        ]);

        $this->saveContext($business, $context, $user);

        if (! $user->hasCompletedOnboarding()) {
            $user->forceFill(['onboarding_completed_at' => now()])->save();
        }

        $business = $business->fresh(['industry', 'context']) ?? $business;

        BusinessCreated::dispatch($business);

        return $business;
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $context
     */
    public function update(Business $business, array $data, array $context, User $user): Business
    {
        if (isset($data['name']) && $data['name'] !== $business->name) {
            $data['slug'] = $this->uniqueSlug($business->owner, (string) $data['name'], $business->id);
        }

        $business->update($data);
        $this->saveContext($business, $context, $user);

        $business = $business->fresh(['industry', 'context']) ?? $business;

        BusinessUpdated::dispatch($business);

        return $business;
    }

    /**
     * @param  array<string, mixed>  $context
     */
    public function saveContext(Business $business, array $context, User $user): BusinessContext
    {
        $existing = $business->contexts()->latest('effective_at')->first();

        if ($existing) {
            $existing->update([
                'context_data' => $context,
                'effective_at' => now(),
                'updated_by' => $user->id,
            ]);

            return $existing;
        }

        return $business->contexts()->create([
            'context_data' => $context,
            'effective_at' => now(),
            'updated_by' => $user->id,
        ]);
    }

    public function uniqueSlug(User $user, string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'bisnis';
        $slug = $base;
        $i = 1;

        while (
            Business::query()
                ->where('owner_id', $user->id)
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    /**
     * @return array<string, mixed>
     */
    public function profilePayload(Business $business): array
    {
        $context = $business->currentContextData();

        return [
            'id' => $business->id,
            'uuid' => $business->uuid,
            'name' => $business->name,
            'slug' => $business->slug,
            'legal_name' => $business->legal_name,
            'short_description' => $business->short_description,
            'description' => $business->description,
            'business_type' => $business->business_type?->value,
            'business_stage' => $business->business_stage?->value,
            'founded_year' => $business->founded_year,
            'employee_range' => $business->employee_range,
            'primary_location' => $business->primary_location,
            'website' => $business->website,
            'industry' => $business->industry ? [
                'id' => $business->industry->id,
                'name' => $business->industry->name,
                'slug' => $business->industry->slug,
            ] : null,
            'context' => $context,
            'completeness' => $this->completeness($business, $context),
        ];
    }

    /**
     * @param  array<string, mixed>  $context
     */
    public function completeness(Business $business, array $context): int
    {
        $fields = [
            $business->name,
            $business->industry_id,
            $business->business_type,
            $business->description,
            $context['target_customers'] ?? null,
            $context['products'] ?? $context['services'] ?? null,
            $context['current_challenges'] ?? null,
            $context['current_goals'] ?? null,
        ];

        $filled = collect($fields)->filter(function (mixed $value): bool {
            if (is_array($value)) {
                return $value !== [];
            }

            return filled($value);
        })->count();

        return (int) round(($filled / count($fields)) * 100);
    }
}
