<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesLeadIdentity;
use Illuminate\Foundation\Http\FormRequest;

class StoreAuditLeadRequest extends FormRequest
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
            'whatsapp' => ['nullable', 'string', 'max:40'],
        ];
    }
}
