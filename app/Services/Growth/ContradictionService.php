<?php

namespace App\Services\Growth;

use App\Models\Audit;
use App\Models\AuditQuestion;

class ContradictionService
{
    /**
     * @return array<string, mixed>|null
     */
    public function detect(Audit $audit): ?array
    {
        $answers = $audit->responses()
            ->with(['option', 'question'])
            ->get()
            ->keyBy(fn ($response) => $response->question?->key);

        foreach (config('audit.contradictions', []) as $rule) {
            $when = $answers->get($rule['when_key']);
            $conflict = $answers->get($rule['conflicts_key']);

            if ($when === null || $conflict === null) {
                continue;
            }

            $whenValue = $when->option?->value ?? $when->value_text;
            $conflictValue = $conflict->option?->value ?? $conflict->value_text;

            if ($whenValue !== $rule['when_value']) {
                continue;
            }

            if (! in_array($conflictValue, $rule['conflicts_values'], true)) {
                continue;
            }

            return [
                ...$rule,
                'when_question' => AuditQuestion::query()->where('key', $rule['when_key'])->first(),
                'conflicts_question' => AuditQuestion::query()->where('key', $rule['conflicts_key'])->first(),
            ];
        }

        return null;
    }
}
