<?php

namespace App\Models;

use App\Concerns\HasPublicUuid;
use App\Enums\BusinessMemberRole;
use App\Enums\BusinessMemberStatus;
use App\Enums\BusinessStage;
use App\Enums\BusinessType;
use Database\Factories\BusinessFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $uuid
 * @property int $owner_id
 * @property int|null $industry_id
 * @property string $name
 * @property string $slug
 * @property string|null $legal_name
 * @property string|null $short_description
 * @property string|null $description
 * @property BusinessType|null $business_type
 * @property BusinessStage|null $business_stage
 * @property int|null $founded_year
 * @property string|null $employee_range
 * @property string|null $primary_location
 * @property string|null $website
 * @property string|null $logo_path
 * @property array<string, mixed>|null $metadata
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * @property-read User $owner
 * @property-read Industry|null $industry
 * @property-read BusinessContext|null $context
 */
#[Fillable([
    'owner_id',
    'industry_id',
    'name',
    'slug',
    'legal_name',
    'short_description',
    'description',
    'business_type',
    'business_stage',
    'founded_year',
    'employee_range',
    'primary_location',
    'website',
    'logo_path',
    'metadata',
])]
class Business extends Model
{
    /** @use HasFactory<BusinessFactory> */
    use HasFactory, HasPublicUuid, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'business_type' => BusinessType::class,
            'business_stage' => BusinessStage::class,
            'metadata' => 'array',
            'founded_year' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * @return BelongsTo<Industry, $this>
     */
    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class);
    }

    /**
     * @return HasMany<BusinessMember, $this>
     */
    public function members(): HasMany
    {
        return $this->hasMany(BusinessMember::class);
    }

    /**
     * @return HasOne<BusinessContext, $this>
     */
    public function context(): HasOne
    {
        return $this->hasOne(BusinessContext::class)->latestOfMany('effective_at');
    }

    /**
     * @return HasMany<BusinessContext, $this>
     */
    public function contexts(): HasMany
    {
        return $this->hasMany(BusinessContext::class);
    }

    /**
     * @return HasMany<BusinessContextSnapshot, $this>
     */
    public function contextSnapshots(): HasMany
    {
        return $this->hasMany(BusinessContextSnapshot::class);
    }

    /**
     * @return HasMany<FrameworkDocument, $this>
     */
    public function documents(): HasMany
    {
        return $this->hasMany(FrameworkDocument::class);
    }

    public function isAccessibleBy(User $user): bool
    {
        if ($this->owner_id === $user->id) {
            return true;
        }

        return $this->members()
            ->where('user_id', $user->id)
            ->where('status', BusinessMemberStatus::Active)
            ->exists();
    }

    public function canBeEditedBy(User $user): bool
    {
        if ($this->owner_id === $user->id) {
            return true;
        }

        return $this->members()
            ->where('user_id', $user->id)
            ->where('status', BusinessMemberStatus::Active)
            ->whereIn('role', [BusinessMemberRole::Owner, BusinessMemberRole::Editor])
            ->exists();
    }

    /**
     * @return array<string, mixed>
     */
    public function currentContextData(): array
    {
        $context = $this->getRelationValue('context');

        if (! $context instanceof BusinessContext) {
            $context = $this->contexts()->latest('effective_at')->first();
        }

        if (! $context instanceof BusinessContext) {
            return [];
        }

        return $context->context_data;
    }
}
