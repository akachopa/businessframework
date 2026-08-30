<?php

namespace App\Models;

use Database\Factories\FrameworkAliasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['framework_id', 'alias'])]
class FrameworkAlias extends Model
{
    /** @use HasFactory<FrameworkAliasFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Framework, $this>
     */
    public function framework(): BelongsTo
    {
        return $this->belongsTo(Framework::class);
    }
}
