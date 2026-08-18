<?php

namespace App\Services\Growth;

use App\Models\Audit;
use App\Models\AuditQuestion;
use App\Models\AuditResponse;
use Illuminate\Support\Collection;

class QuestionFlowService
{
    /**
     * @return Collection<int, AuditQuestion>
     */
    public function catalog(): Collection
    {
        return once(function (): Collection {
            return AuditQuestion::query()
                ->active()
                ->with(['options', 'category'])
                ->get()
                ->sortBy(fn (AuditQuestion $question): array => [
                    $question->category?->sort_order ?? 0,
                    $question->sort_order,
                    $question->id,
                ])
                ->values();
        });
    }

    /**
     * @return Collection<int, AuditQuestion>
     */
    public function visibleQuestions(Audit $audit): Collection
    {
        $responses = $this->responsesByQuestionId($audit);

        return $this->catalog()
            ->filter(fn (AuditQuestion $question): bool => $this->isVisible($question, $responses))
            ->values();
    }

    public function nextQuestion(Audit $audit): ?AuditQuestion
    {
        $answered = $audit->responses()->pluck('audit_question_id');

        return $this->visibleQuestions($audit)
            ->first(fn (AuditQuestion $question): bool => ! $answered->contains($question->id));
    }

    /**
     * @return array{current: int, total: int}
     */
    public function progress(Audit $audit): array
    {
        $visible = $this->visibleQuestions($audit);
        $answered = $audit->responses()
            ->whereIn('audit_question_id', $visible->pluck('id'))
            ->count();

        $profileDone = collect([
            $audit->industry_id,
            $audit->business_stage,
            $audit->goal,
        ])->filter()->count();

        $total = $visible->count() + 3;
        $current = min($total, $answered + $profileDone);

        return [
            'current' => $current,
            'total' => max(1, $total),
        ];
    }

    /**
     * @param  Collection<int, AuditResponse>  $responses
     */
    public function isVisible(AuditQuestion $question, Collection $responses): bool
    {
        if ($question->depends_on_question_id === null) {
            return true;
        }

        $parent = $responses->get($question->depends_on_question_id);

        if ($parent === null) {
            return false;
        }

        $parentValue = $parent->option?->value ?? $parent->value_text;
        $expected = collect($question->depends_on_value ?? [])
            ->map(fn ($value) => (string) $value);

        return match ($question->depends_on_operator) {
            'not_equals' => $expected->isNotEmpty()
                ? ! $expected->contains((string) $parentValue)
                : $parent->audit_option_id !== $question->depends_on_option_id,
            default => $expected->isNotEmpty()
                ? $expected->contains((string) $parentValue)
                : $parent->audit_option_id === $question->depends_on_option_id,
        };
    }

    /**
     * @return Collection<int, AuditResponse>
     */
    public function responsesByQuestionId(Audit $audit): Collection
    {
        return $audit->responses()
            ->with('option')
            ->get()
            ->keyBy('audit_question_id');
    }
}
