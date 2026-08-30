<?php

namespace App\Http\Requests;

use App\Enums\BusinessStage;
use App\Enums\BusinessType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBusinessRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'legal_name' => ['nullable', 'string', 'max:255'],
            'industry_id' => ['required', 'exists:industries,id'],
            'business_type' => ['required', Rule::enum(BusinessType::class)],
            'business_stage' => ['nullable', Rule::enum(BusinessStage::class)],
            'description' => ['required', 'string', 'max:5000'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'founded_year' => ['nullable', 'integer', 'min:1800', 'max:2100'],
            'employee_range' => ['nullable', 'string', 'max:50'],
            'primary_location' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'context' => ['nullable', 'array'],
            'context.target_customers' => ['required', 'string', 'max:2000'],
            'context.products' => ['nullable', 'string', 'max:2000'],
            'context.services' => ['nullable', 'string', 'max:2000'],
            'context.current_challenges' => ['required', 'string', 'max:2000'],
            'context.current_goals' => ['required', 'string', 'max:2000'],
            'context.current_priorities' => ['nullable', 'string', 'max:2000'],
            'context.current_revenue_range' => ['nullable', 'string', 'max:100'],
            'context.current_team_size' => ['nullable', 'string', 'max:100'],
            'context.current_market_conditions' => ['nullable', 'string', 'max:2000'],
            'context.current_notes' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function businessData(): array
    {
        return $this->safe()->only([
            'name',
            'legal_name',
            'industry_id',
            'business_type',
            'business_stage',
            'description',
            'short_description',
            'founded_year',
            'employee_range',
            'primary_location',
            'website',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function contextData(): array
    {
        return $this->validated('context') ?? [];
    }
}
