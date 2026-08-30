<?php

namespace App\Http\Requests;

use App\Models\FrameworkDocument;
use Illuminate\Foundation\Http\FormRequest;

class UpdateFrameworkDocumentDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        $document = $this->route('document');

        return $document instanceof FrameworkDocument
            && $this->user()?->can('update', $document);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'document_data' => ['required', 'array'],
            'title' => ['sometimes', 'string', 'max:255'],
            'purpose' => ['nullable', 'string', 'max:2000'],
            'period_label' => ['nullable', 'string', 'max:100'],
            'period_start' => ['nullable', 'date'],
            'period_end' => ['nullable', 'date'],
            'tags' => ['nullable', 'array'],
            'notes' => ['nullable', 'string', 'max:10000'],
            'key_insights' => ['nullable', 'string', 'max:10000'],
            'decisions' => ['nullable', 'string', 'max:10000'],
            'next_actions' => ['nullable', 'string', 'max:10000'],
        ];
    }
}
