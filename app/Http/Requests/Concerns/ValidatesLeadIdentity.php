<?php

namespace App\Http\Requests\Concerns;

trait ValidatesLeadIdentity
{
    /**
     * Shared identity fields for public lead capture.
     *
     * @return array<string, mixed>
     */
    protected function leadIdentityRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'company' => ['nullable', 'string', 'max:120'],
        ];
    }
}
