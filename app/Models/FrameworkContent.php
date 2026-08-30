<?php

namespace App\Models;

use Database\Factories\FrameworkContentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property array<int, mixed>|null $concepts
 * @property array<int, mixed>|null $use_cases
 * @property array<int, mixed>|null $references
 */
#[Fillable([
    'framework_id',
    'locale',
    'overview',
    'problems_solved',
    'when_to_use',
    'when_not_to_use',
    'instructions',
    'concepts',
    'mistakes',
    'tips',
    'limitations',
    'use_cases',
    'references',
])]
class FrameworkContent extends Model
{
    /** @use HasFactory<FrameworkContentFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'concepts' => 'array',
            'use_cases' => 'array',
            'references' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Framework, $this>
     */
    public function framework(): BelongsTo
    {
        return $this->belongsTo(Framework::class);
    }
}
