<?php

namespace Database\Factories;

use App\Enums\DocumentLinkType;
use App\Models\FrameworkDocument;
use App\Models\FrameworkDocumentLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FrameworkDocumentLink>
 */
class FrameworkDocumentLinkFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'source_document_id' => FrameworkDocument::factory(),
            'target_document_id' => FrameworkDocument::factory(),
            'link_type' => DocumentLinkType::Import,
            'mapping_data' => [],
            'mapping_version' => '1',
            'imported_at' => now(),
        ];
    }
}
