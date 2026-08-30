<?php

namespace App\Models;

use Database\Factories\FrameworkDocumentVersionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['framework_document_id', 'version_no', 'document_data', 'reason', 'saved_by'])]
class FrameworkDocumentVersion extends Model
{
    /** @use HasFactory<FrameworkDocumentVersionFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'document_data' => 'array',
            'version_no' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<FrameworkDocument, $this>
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(FrameworkDocument::class);
    }
}
