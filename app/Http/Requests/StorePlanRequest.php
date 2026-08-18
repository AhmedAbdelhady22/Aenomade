<?php

namespace App\Http\Requests;

use App\Enums\BudgetRange;
use App\Enums\BusinessGoal;
use App\Enums\BusinessStage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'goal' => ['required', Rule::enum(BusinessGoal::class)],
            'business_stage' => ['required', Rule::enum(BusinessStage::class)],
            'budget_range' => ['required', Rule::enum(BudgetRange::class)],
            'timeline' => ['required', 'string', Rule::in(array_keys(config('plan.timelines')))],
            'digital_presence' => ['nullable', 'string', 'max:2000'],
            'services' => ['nullable', 'array'],
            'services.*' => ['integer', Rule::exists('services', 'id')->where('is_active', true)],
        ];
    }
}
