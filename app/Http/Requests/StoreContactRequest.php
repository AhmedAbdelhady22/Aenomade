<?php

namespace App\Http\Requests;

use App\Enums\BusinessStage;
use App\Http\Requests\Concerns\ValidatesLeadIdentity;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactRequest extends FormRequest
{
    use ValidatesLeadIdentity;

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
            ...$this->leadIdentityRules(),
            'phone' => ['nullable', 'string', 'max:40'],
            'website' => ['nullable', 'url', 'max:255'],
            'business_stage' => ['nullable', Rule::enum(BusinessStage::class)],
            'message' => ['required', 'string', 'max:2000'],
        ];
    }
}
