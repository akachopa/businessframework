<?php

namespace App\Models;

use Database\Factories\FrameworkVersionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property array<string, mixed> $schema
 * @property array<string, mixed>|null $renderer_config
 * @property int $version
 */
#[Fillable(['framework_id', 'version', 'schema', 'renderer_config', 'change_notes', 'published_at'])]
class FrameworkVersion extends Model
{
    /** @use HasFactory<FrameworkVersionFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'schema' => 'array',
            'renderer_config' => 'array',
            'published_at' => 'datetime',
            'version' => 'integer',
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
