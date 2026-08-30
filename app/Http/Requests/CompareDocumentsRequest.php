<?php

namespace App\Http\Requests;

use App\Models\Business;
use App\Models\FrameworkDocument;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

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

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $uuids = $this->input('document_uuids', []);

            if (! is_array($uuids) || count($uuids) < 2) {
                return;
            }

            $frameworkIds = FrameworkDocument::query()
                ->whereIn('uuid', $uuids)
                ->pluck('framework_id')
                ->unique();

            if ($frameworkIds->count() > 1) {
                $validator->errors()->add('document_uuids', 'Hanya dokumen dari framework yang sama yang dapat dibandingkan.');
            }
        });
    }
}
