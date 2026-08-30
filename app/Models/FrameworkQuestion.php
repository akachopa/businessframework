<?php

namespace App\Models;

use Database\Factories\FrameworkQuestionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['framework_id', 'section_key', 'question', 'help_text', 'sort_order'])]
class FrameworkQuestion extends Model
{
    /** @use HasFactory<FrameworkQuestionFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Framework, $this>
     */
    public function framework(): BelongsTo
    {
        return $this->belongsTo(Framework::class);
    }
}
