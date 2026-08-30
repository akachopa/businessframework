<?php

namespace App\Models;

use App\Enums\DocumentLinkType;
use Database\Factories\FrameworkDocumentLinkFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'source_document_id',
    'target_document_id',
    'link_type',
    'mapping_data',
    'mapping_version',
    'imported_at',
])]
class FrameworkDocumentLink extends Model
{
    /** @use HasFactory<FrameworkDocumentLinkFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'link_type' => DocumentLinkType::class,
            'mapping_data' => 'array',
            'imported_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<FrameworkDocument, $this>
     */
    public function sourceDocument(): BelongsTo
    {
        return $this->belongsTo(FrameworkDocument::class, 'source_document_id');
    }

    /**
     * @return BelongsTo<FrameworkDocument, $this>
     */
    public function targetDocument(): BelongsTo
    {
        return $this->belongsTo(FrameworkDocument::class, 'target_document_id');
    }
}
