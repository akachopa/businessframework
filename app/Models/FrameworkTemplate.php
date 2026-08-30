<?php

namespace App\Models;

use Database\Factories\FrameworkTemplateFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property array<string, mixed> $template_data
 */
#[Fillable([
    'framework_id',
    'sector_id',
    'name',
    'description',
    'template_data',
    'visibility',
    'published_at',
])]
class FrameworkTemplate extends Model
{
    /** @use HasFactory<FrameworkTemplateFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'template_data' => 'array',
            'published_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Framework, $this>
     */
    public function framework(): BelongsTo
    {
        return $this->belongsTo(Framework::class);
    }

    /**
     * @return BelongsTo<Sector, $this>
     */
    public function sector(): BelongsTo
    {
        return $this->belongsTo(Sector::class);
    }

    /**
     * @param  Builder<FrameworkTemplate>  $query
     * @return Builder<FrameworkTemplate>
     */
    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->whereNotNull('published_at');
    }
}
