<?php

namespace App\Http\Requests;

use App\Enums\FrameworkDifficulty;
use App\Enums\FrameworkStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminUpdateFrameworkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPlatformAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::enum(FrameworkStatus::class)],
            'difficulty' => ['required', Rule::enum(FrameworkDifficulty::class)],
            'estimated_minutes' => ['nullable', 'integer', 'min:5', 'max:480'],
            'renderer' => ['required', 'string', 'max:50'],
            'is_featured' => ['boolean'],
            'sort_order' => ['nullable', 'integer'],
            'overview' => ['nullable', 'string'],
            'problems_solved' => ['nullable', 'string'],
            'when_to_use' => ['nullable', 'string'],
            'when_not_to_use' => ['nullable', 'string'],
            'instructions' => ['nullable', 'string'],
            'mistakes' => ['nullable', 'string'],
            'tips' => ['nullable', 'string'],
            'limitations' => ['nullable', 'string'],
        ];
    }
}
