<?php

namespace App\Models;

use App\Concerns\HasPublicUuid;
use App\Enums\DocumentStatus;
use Carbon\CarbonInterface;
use Database\Factories\FrameworkDocumentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $uuid
 * @property int $business_id
 * @property int $framework_id
 * @property int $framework_version_id
 * @property string $title
 * @property string|null $purpose
 * @property string|null $period_label
 * @property CarbonInterface|null $period_start
 * @property CarbonInterface|null $period_end
 * @property DocumentStatus $status
 * @property array<string, mixed>|null $document_data
 * @property array<string, mixed>|null $calculated_data
 * @property array<int, string>|null $tags
 * @property string|null $notes
 * @property string|null $key_insights
 * @property string|null $decisions
 * @property string|null $next_actions
 * @property CarbonInterface|null $completed_at
 * @property CarbonInterface|null $reviewed_at
 * @property CarbonInterface|null $archived_at
 * @property-read Business $business
 * @property-read Framework $framework
 * @property-read FrameworkVersion $frameworkVersion
 * @property-read BusinessContextSnapshot|null $contextSnapshot
 */
#[Fillable([
    'business_id',
    'framework_id',
    'framework_version_id',
    'source_template_id',
    'title',
    'purpose',
    'period_label',
    'period_start',
    'period_end',
    'status',
    'document_data',
    'calculated_data',
    'tags',
    'notes',
    'key_insights',
    'decisions',
    'next_actions',
    'context_snapshot_id',
    'created_by',
    'completed_at',
    'reviewed_at',
    'archived_at',
])]
class FrameworkDocument extends Model
{
    /** @use HasFactory<FrameworkDocumentFactory> */
    use HasFactory, HasPublicUuid, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => DocumentStatus::class,
            'document_data' => 'array',
            'calculated_data' => 'array',
            'tags' => 'array',
            'period_start' => 'date',
            'period_end' => 'date',
            'completed_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'archived_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function resolveRouteBinding($value, $field = null): ?Model
    {
        $document = static::withTrashed()
            ->where($field ?? $this->getRouteKeyName(), $value)
            ->first();

        return $document instanceof self ? $document : null;
    }

    /**
     * @return BelongsTo<Business, $this>
     */
    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    /**
     * @return BelongsTo<Framework, $this>
     */
    public function framework(): BelongsTo
    {
        return $this->belongsTo(Framework::class);
    }

    /**
     * @return BelongsTo<FrameworkVersion, $this>
     */
    public function frameworkVersion(): BelongsTo
    {
        return $this->belongsTo(FrameworkVersion::class);
    }

    /**
     * @return BelongsTo<FrameworkTemplate, $this>
     */
    public function sourceTemplate(): BelongsTo
    {
        return $this->belongsTo(FrameworkTemplate::class, 'source_template_id');
    }

    /**
     * @return BelongsTo<BusinessContextSnapshot, $this>
     */
    public function contextSnapshot(): BelongsTo
    {
        return $this->belongsTo(BusinessContextSnapshot::class, 'context_snapshot_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return HasMany<FrameworkDocumentVersion, $this>
     */
    public function versions(): HasMany
    {
        return $this->hasMany(FrameworkDocumentVersion::class);
    }

    /**
     * @param  Builder<FrameworkDocument>  $query
     * @return Builder<FrameworkDocument>
     */
    #[Scope]
    protected function notArchived(Builder $query): Builder
    {
        return $query->where('status', '!=', DocumentStatus::Archived);
    }
}
