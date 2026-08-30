<?php

namespace App\Models;

use App\Enums\JourneyStatus;
use Database\Factories\JourneyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description', 'audience', 'status', 'sort_order'])]
class Journey extends Model
{
    /** @use HasFactory<JourneyFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => JourneyStatus::class,
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return HasMany<JourneyStep, $this>
     */
    public function steps(): HasMany
    {
        return $this->hasMany(JourneyStep::class)->orderBy('step_no');
    }

    /**
     * @param  Builder<Journey>  $query
     * @return Builder<Journey>
     */
    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->where('status', JourneyStatus::Published);
    }
}
