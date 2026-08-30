<?php

namespace Database\Factories;

use App\Models\FrameworkDocument;
use App\Models\FrameworkDocumentVersion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FrameworkDocumentVersion>
 */
class FrameworkDocumentVersionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'framework_document_id' => FrameworkDocument::factory(),
            'version_no' => 1,
            'document_data' => [],
            'reason' => 'manual',
            'saved_by' => User::factory(),
        ];
    }
}
