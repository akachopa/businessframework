<?php

namespace App\Models;

use App\Enums\FrameworkRelationshipType;
use Database\Factories\FrameworkRelationshipFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property array<string, mixed>|null $mapping_rule
 * @property FrameworkRelationshipType $relationship_type
 * @property string|null $explanation
 * @property-read Framework|null $targetFramework
 */
#[Fillable([
    'source_framework_id',
    'target_framework_id',
    'relationship_type',
    'mapping_rule',
    'explanation',
    'priority',
])]
class FrameworkRelationship extends Model
{
    /** @use HasFactory<FrameworkRelationshipFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'relationship_type' => FrameworkRelationshipType::class,
            'mapping_rule' => 'array',
            'priority' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Framework, $this>
     */
    public function sourceFramework(): BelongsTo
    {
        return $this->belongsTo(Framework::class, 'source_framework_id');
    }

    /**
     * @return BelongsTo<Framework, $this>
     */
    public function targetFramework(): BelongsTo
    {
        return $this->belongsTo(Framework::class, 'target_framework_id');
    }
}
