<?php

namespace App\Http\Requests;

use App\Models\Business;
use Illuminate\Foundation\Http\FormRequest;

class StoreFrameworkDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $business = $this->route('business');

        return $business instanceof Business
            && $this->user()?->can('update', $business);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'purpose' => ['nullable', 'string', 'max:2000'],
            'period_label' => ['nullable', 'string', 'max:100'],
            'period_start' => ['nullable', 'date'],
            'period_end' => ['nullable', 'date', 'after_or_equal:period_start'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:50'],
            'template_id' => ['nullable', 'exists:framework_templates,id'],
            'example_id' => ['nullable', 'exists:framework_examples,id'],
            'source_document_uuid' => ['nullable', 'uuid'],
        ];
    }
}
