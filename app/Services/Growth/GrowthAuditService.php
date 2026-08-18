<?php

namespace App\Services\Growth;

use App\Enums\AuditStatus;
use App\Enums\BusinessGoal;
use App\Enums\BusinessStage;
use App\Models\Audit;
use App\Models\AuditOption;
use App\Models\AuditQuestion;
use App\Models\AuditResponse;
use App\Models\Industry;
use Illuminate\Support\Facades\DB;

class GrowthAuditService
{
    public function __construct(
        private QuestionFlowService $flow,
        private ContradictionService $contradictions,
        private GrowthScoreService $scores,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function start(array $attributes = []): Audit
    {
        return Audit::query()->create([
            'status' => AuditStatus::Started,
            'industry_id' => $attributes['industry_id'] ?? null,
            'business_stage' => $attributes['business_stage'] ?? null,
            'goal' => $attributes['goal'] ?? null,
            'ip_hash' => $attributes['ip_hash'] ?? null,
            'user_agent' => $attributes['user_agent'] ?? null,
        ]);
    }

    public function hashIp(?string $ip): ?string
    {
        if ($ip === null || $ip === '') {
            return null;
        }

        return hash_hmac('sha256', $ip, (string) config('app.key'));
    }

    public function saveProfile(Audit $audit, string $field, mixed $value): Audit
    {
        $this->guardMutable($audit);

        match ($field) {
            'industry' => $audit->industry_id = Industry::query()->where('slug', $value)->value('id'),
            'business_stage' => $audit->business_stage = BusinessStage::from((string) $value),
            'goal' => $audit->goal = BusinessGoal::from((string) $value),
            default => throw new \InvalidArgumentException('Unknown profile field.'),
        };

        $audit->save();

        return $audit;
    }

    public function answer(Audit $audit, AuditQuestion $question, AuditOption $option): Audit
    {
        $this->guardMutable($audit);

        if ($option->audit_question_id !== $question->id) {
            throw new \InvalidArgumentException('Option does not belong to this question.');
        }

        DB::transaction(function () use ($audit, $question, $option): void {
            AuditResponse::query()->updateOrCreate(
                [
                    'audit_id' => $audit->id,
                    'audit_question_id' => $question->id,
                ],
                [
                    'audit_option_id' => $option->id,
                    'value_text' => $option->value,
                ],
            );

            $this->clearInvisibleAnswers($audit);
        });

        return $audit->refresh()->load('responses.option', 'responses.question');
    }

    public function contradiction(Audit $audit): ?array
    {
        return $this->contradictions->detect($audit);
    }

    public function resolveContradiction(Audit $audit, string $keepKey): Audit
    {
        $this->guardMutable($audit);

        $conflict = $this->contradictions->detect($audit);

        if ($conflict === null) {
            return $audit;
        }

        $dropKey = $keepKey === $conflict['when_key']
            ? $conflict['conflicts_key']
            : $conflict['when_key'];

        $questionId = AuditQuestion::query()->where('key', $dropKey)->value('id');

        if ($questionId) {
            AuditResponse::query()
                ->where('audit_id', $audit->id)
                ->where('audit_question_id', $questionId)
                ->delete();
        }

        $this->clearInvisibleAnswers($audit);

        return $audit->refresh();
    }

    public function complete(Audit $audit): Audit
    {
        $this->guardMutable($audit);

        if ($this->flow->nextQuestion($audit) !== null) {
            throw new \RuntimeException('The audit still has unanswered questions.');
        }

        if ($this->contradiction($audit) !== null) {
            throw new \RuntimeException('Resolve the contradictory answers before completing.');
        }

        return $this->scores->complete($audit);
    }

    public function nextQuestion(Audit $audit): ?AuditQuestion
    {
        return $this->flow->nextQuestion($audit);
    }

    /**
     * @return array{current: int, total: int}
     */
    public function progress(Audit $audit): array
    {
        return $this->flow->progress($audit);
    }

    private function clearInvisibleAnswers(Audit $audit): void
    {
        $visibleIds = $this->flow->visibleQuestions($audit)->pluck('id');

        AuditResponse::query()
            ->where('audit_id', $audit->id)
            ->whereNotIn('audit_question_id', $visibleIds)
            ->delete();
    }

    private function guardMutable(Audit $audit): void
    {
        if ($audit->status !== AuditStatus::Started) {
            throw new \RuntimeException('This audit can no longer be changed.');
        }
    }
}
