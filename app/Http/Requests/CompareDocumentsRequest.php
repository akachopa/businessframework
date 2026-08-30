<?php

namespace App\Http\Requests;

use App\Models\Business;
use Illuminate\Foundation\Http\FormRequest;

class CompareDocumentsRequest extends FormRequest
{
    public function authorize(): bool
    {
        $business = $this->route('business');

        return $business instanceof Business
            && $this->user()?->can('view', $business);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'document_uuids' => ['required', 'array', 'min:2', 'max:4'],
            'document_uuids.*' => ['uuid', 'exists:framework_documents,uuid'],
        ];
    }
}
