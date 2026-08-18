<?php

namespace App\Livewire;

use App\Enums\AuditStatus;
use App\Enums\BusinessGoal;
use App\Enums\BusinessStage;
use App\Models\Audit;
use App\Models\AuditOption;
use App\Models\AuditQuestion;
use App\Models\Industry;
use App\Services\Growth\GrowthAuditService;
use App\Support\GrowthSession;
use Illuminate\Support\Collection;
use Livewire\Attributes\Locked;
use Livewire\Component;

class GrowthAudit extends Component
{
    #[Locked]
    public Audit $audit;

    public string $screen = 'industry';

    public ?int $selectedOptionId = null;

    private GrowthAuditService $audits;

    public function boot(GrowthAuditService $audits): void
    {
        $this->audits = $audits;
    }

    public function mount(Audit $audit): void
    {
        $this->authorizeOwnedAudit($audit);
        $this->audit = $audit->load(['industry', 'responses.option', 'responses.question']);
        $this->refreshScreen();
    }

    public function hydrate(): void
    {
        $this->authorizeOwnedAudit($this->audit);
    }

    public function chooseIndustry(string $slug): void
    {
        $this->authorizeOwnedAudit($this->audit);
        $this->audit = $this->audits->saveProfile($this->audit, 'industry', $slug);
        $this->refreshScreen();
    }

    public function chooseStage(string $stage): void
    {
        $this->authorizeOwnedAudit($this->audit);
        $this->audit = $this->audits->saveProfile($this->audit, 'business_stage', $stage);
        $this->refreshScreen();
    }

    public function chooseGoal(string $goal): void
    {
        $this->authorizeOwnedAudit($this->audit);
        $this->audit = $this->audits->saveProfile($this->audit, 'goal', $goal);
        $this->refreshScreen();
    }

    public function selectOption(int $optionId): void
    {
        $this->authorizeOwnedAudit($this->audit);
        $this->selectedOptionId = $optionId;
    }

    public function submitAnswer(): void
    {
        $this->authorizeOwnedAudit($this->audit);
        $question = $this->audits->nextQuestion($this->audit);

        if ($question === null || $this->selectedOptionId === null) {
            return;
        }

        $option = AuditOption::query()->findOrFail($this->selectedOptionId);
        $this->audit = $this->audits->answer($this->audit, $question, $option);
        $this->dispatch('agency-analytics', name: 'audit_question_answered', label: $question->key);
        $this->selectedOptionId = null;
        $this->refreshScreen();
    }

    public function keepAnswer(string $key): void
    {
        $this->authorizeOwnedAudit($this->audit);
        $this->audit = $this->audits->resolveContradiction($this->audit, $key);
        $this->refreshScreen();
    }

    /**
     * @return array{current: int, total: int}
     */
    public function progress(): array
    {
        return $this->audits->progress($this->audit);
    }

    public function currentQuestion(): ?AuditQuestion
    {
        return $this->audits->nextQuestion($this->audit);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function contradiction(): ?array
    {
        return $this->audits->contradiction($this->audit);
    }

    /**
     * @return Collection<int, Industry>
     */
    public function industries(): Collection
    {
        return Industry::query()->active()->ordered()->get();
    }

    /**
     * @return list<BusinessStage>
     */
    public function stages(): array
    {
        return BusinessStage::cases();
    }

    /**
     * @return list<BusinessGoal>
     */
    public function goals(): array
    {
        return BusinessGoal::cases();
    }

    public function render()
    {
        return view('livewire.growth-audit');
    }

    private function authorizeOwnedAudit(Audit $audit): void
    {
        GrowthSession::authorizeAudit(request(), $audit);
    }

    private function refreshScreen(): void
    {
        $this->audit->refresh()->load(['industry', 'responses.option', 'responses.question.category']);

        if ($this->audit->status === AuditStatus::Completed || $this->audit->status === AuditStatus::Captured) {
            $this->redirect(route('audit.results', $this->audit));
            $this->screen = 'complete';

            return;
        }

        if ($this->audit->industry_id === null) {
            $this->screen = 'industry';

            return;
        }

        if ($this->audit->business_stage === null) {
            $this->screen = 'stage';

            return;
        }

        if ($this->audit->goal === null) {
            $this->screen = 'goal';

            return;
        }

        if ($this->audits->contradiction($this->audit) !== null) {
            $this->screen = 'clarification';

            return;
        }

        if ($this->audits->nextQuestion($this->audit) === null) {
            $this->audit = $this->audits->complete($this->audit);
            $this->redirect(route('audit.results', $this->audit));
            $this->screen = 'complete';

            return;
        }

        $this->screen = 'question';
    }
}
