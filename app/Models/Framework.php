<?php

namespace App\Models;

use App\Concerns\HasPublicUuid;
use App\Enums\FrameworkDifficulty;
use App\Enums\FrameworkStatus;
use Database\Factories\FrameworkFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @property int $id
 * @property string $uuid
 * @property string $name
 * @property string $slug
 * @property string|null $short_description
 * @property FrameworkStatus $status
 * @property FrameworkDifficulty $difficulty
 * @property int|null $estimated_minutes
 * @property string $renderer
 * @property string|null $icon
 * @property bool $is_featured
 * @property int $current_version
 * @property int $sort_order
 * @property-read FrameworkVersion|null $currentVersion
 * @property-read FrameworkContent|null $content
 */
#[Fillable([
    'name',
    'slug',
    'short_description',
    'status',
    'difficulty',
    'estimated_minutes',
    'renderer',
    'icon',
    'is_featured',
    'current_version',
    'sort_order',
    'published_at',
])]
class Framework extends Model
{
    /** @use HasFactory<FrameworkFactory> */
    use HasFactory, HasPublicUuid;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => FrameworkStatus::class,
            'difficulty' => FrameworkDifficulty::class,
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
            'estimated_minutes' => 'integer',
            'current_version' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return BelongsToMany<FrameworkCategory, $this>
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(FrameworkCategory::class, 'framework_category_links')
            ->withTimestamps();
    }

    /**
     * @return HasMany<FrameworkAlias, $this>
     */
    public function aliases(): HasMany
    {
        return $this->hasMany(FrameworkAlias::class);
    }

    /**
     * @return HasMany<FrameworkVersion, $this>
     */
    public function versions(): HasMany
    {
        return $this->hasMany(FrameworkVersion::class);
    }

    /**
     * @return HasOne<FrameworkVersion, $this>
     */
    public function currentVersion(): HasOne
    {
        return $this->hasOne(FrameworkVersion::class)->whereColumn('version', 'frameworks.current_version');
    }

    /**
     * @return HasMany<FrameworkContent, $this>
     */
    public function contents(): HasMany
    {
        return $this->hasMany(FrameworkContent::class);
    }

    /**
     * @return HasOne<FrameworkContent, $this>
     */
    public function content(): HasOne
    {
        return $this->hasOne(FrameworkContent::class)->where('locale', 'id');
    }

    /**
     * @return HasMany<FrameworkQuestion, $this>
     */
    public function questions(): HasMany
    {
        return $this->hasMany(FrameworkQuestion::class)->orderBy('sort_order');
    }

    /**
     * @return HasMany<FrameworkExample, $this>
     */
    public function examples(): HasMany
    {
        return $this->hasMany(FrameworkExample::class);
    }

    /**
     * @return HasMany<FrameworkTemplate, $this>
     */
    public function templates(): HasMany
    {
        return $this->hasMany(FrameworkTemplate::class);
    }

    /**
     * @return HasMany<FrameworkRelationship, $this>
     */
    public function outboundRelationships(): HasMany
    {
        return $this->hasMany(FrameworkRelationship::class, 'source_framework_id')->orderBy('priority');
    }

    /**
     * @return HasMany<FrameworkRelationship, $this>
     */
    public function inboundRelationships(): HasMany
    {
        return $this->hasMany(FrameworkRelationship::class, 'target_framework_id');
    }

    /**
     * @return MorphMany<Favorite, $this>
     */
    public function favorites(): MorphMany
    {
        return $this->morphMany(Favorite::class, 'favoritable');
    }

    public function isActive(): bool
    {
        return $this->status === FrameworkStatus::Active;
    }

    /**
     * @param  Builder<Framework>  $query
     * @return Builder<Framework>
     */
    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('status', FrameworkStatus::Active);
    }

    /**
     * @param  Builder<Framework>  $query
     * @return Builder<Framework>
     */
    #[Scope]
    protected function searchable(Builder $query, ?string $term): Builder
    {
        if ($term === null || trim($term) === '') {
            return $query;
        }

        $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], trim($term)).'%';

        return $query->where(function (Builder $builder) use ($like): void {
            $builder->where('name', 'like', $like)
                ->orWhere('short_description', 'like', $like)
                ->orWhere('slug', 'like', $like)
                ->orWhereHas('aliases', fn (Builder $aliasQuery) => $aliasQuery->where('alias', 'like', $like));
        });
    }
}
