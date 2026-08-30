<?php

namespace App\Models;

use App\Concerns\HasPublicUuid;
use Database\Factories\BusinessContextSnapshotFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $uuid
 * @property array<string, mixed> $context_data
 */
#[Fillable(['business_id', 'context_data', 'captured_at', 'source'])]
class BusinessContextSnapshot extends Model
{
    /** @use HasFactory<BusinessContextSnapshotFactory> */
    use HasFactory, HasPublicUuid;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'context_data' => 'array',
            'captured_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Business, $this>
     */
    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }
}
