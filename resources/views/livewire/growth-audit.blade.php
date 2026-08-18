@php
    $progress = $this->progress();
    $question = $this->screen === 'question' ? $this->currentQuestion() : null;
    $conflict = $this->screen === 'clarification' ? $this->contradiction() : null;
@endphp

<div class="flex flex-col gap-10">
    @if ($screen !== 'complete')
        <x-progress-bar :value="$progress['current']" :max="$progress['total']" label="Audit progress" />
    @endif

    @if ($screen === 'industry')
        <div class="flex flex-col gap-6">
            <x-section-header
                eyebrow="01"
                title="What kind of business is this?"
                description="Industry profiles adjust scoring weights. We do not invent a generic template for every market."
            />
            <div class="grid gap-3 sm:grid-cols-2" role="group" aria-label="Industry">
                @foreach ($this->industries() as $industry)
                    <button
                        type="button"
                        wire:click="chooseIndustry('{{ $industry->slug }}')"
                        class="min-h-14 border border-line bg-surface px-4 py-3 text-left font-display text-sm uppercase tracking-widest text-ink-secondary transition duration-micro hover:border-accent hover:text-ink"
                    >
                        {{ $industry->name }}
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    @if ($screen === 'stage')
        <div class="flex flex-col gap-6">
            <x-section-header
                eyebrow="02"
                title="Where are you right now?"
                description="Stage changes which leaks matter first."
            />
            <div class="flex flex-col gap-3" role="group" aria-label="Business stage">
                @foreach ($this->stages() as $stage)
                    <button
                        type="button"
                        wire:click="chooseStage('{{ $stage->value }}')"
                        class="min-h-14 border border-line bg-surface px-4 py-3 text-left font-display text-sm uppercase tracking-widest text-ink-secondary transition duration-micro hover:border-accent hover:text-ink"
                    >
                        {{ $stage->label() }}
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    @if ($screen === 'goal')
        <div class="flex flex-col gap-6">
            <x-section-header
                eyebrow="03"
                title="What's your biggest goal?"
                description="The engine uses this to prioritize recommendations — not to sell every service."
            />
            <div class="flex flex-col gap-3" role="group" aria-label="Primary goal">
                @foreach ($this->goals() as $goal)
                    <button
                        type="button"
                        wire:click="chooseGoal('{{ $goal->value }}')"
                        class="min-h-14 border border-line bg-surface px-4 py-3 text-left font-display text-sm uppercase tracking-widest text-ink-secondary transition duration-micro hover:border-accent hover:text-ink"
                    >
                        {{ $goal->label() }}
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    @if ($screen === 'question' && $question)
        <div class="flex flex-col gap-6">
            <p class="type-overline text-accent">{{ $question->category?->name }}</p>
            <h2 class="font-display text-heading text-ink">{{ $question->question }}</h2>
            @if ($question->help_text)
                <p class="max-w-2xl text-sm leading-relaxed text-ink-secondary">{{ $question->help_text }}</p>
            @endif

            <div class="flex flex-col gap-3" role="radiogroup" aria-label="{{ $question->question }}">
                @foreach ($question->options as $option)
                    <button
                        type="button"
                        wire:click="selectOption({{ $option->id }})"
                        class="min-h-14 border px-4 py-3 text-left transition duration-micro"
                        @class([
                            'border-accent bg-elevated text-ink' => $selectedOptionId === $option->id,
                            'border-line bg-surface text-ink-secondary hover:text-ink' => $selectedOptionId !== $option->id,
                        ])
                        role="radio"
                        aria-checked="{{ $selectedOptionId === $option->id ? 'true' : 'false' }}"
                    >
                        <span class="font-display text-sm uppercase tracking-widest">{{ $option->label }}</span>
                    </button>
                @endforeach
            </div>

            <x-button
                type="button"
                wire:click="submitAnswer"
                :disabled="$selectedOptionId === null"
            >
                Continue
            </x-button>
        </div>
    @endif

    @if ($screen === 'clarification' && $conflict)
        <div class="flex flex-col gap-6">
            <x-section-header
                eyebrow="Clarification"
                title="These answers do not add up."
                :description="$conflict['prompt']"
            />
            <div class="flex flex-col gap-3">
                <button
                    type="button"
                    wire:click="keepAnswer('{{ $conflict['when_key'] }}')"
                    class="min-h-14 border border-line bg-surface px-4 py-3 text-left text-sm text-ink-secondary transition duration-micro hover:border-accent hover:text-ink"
                >
                    Keep: {{ $conflict['when_question']?->question }}
                </button>
                <button
                    type="button"
                    wire:click="keepAnswer('{{ $conflict['conflicts_key'] }}')"
                    class="min-h-14 border border-line bg-surface px-4 py-3 text-left text-sm text-ink-secondary transition duration-micro hover:border-accent hover:text-ink"
                >
                    Keep: {{ $conflict['conflicts_question']?->question }}
                </button>
            </div>
        </div>
    @endif

    @if ($screen === 'complete')
        <div class="flex flex-col gap-6">
            <x-section-header
                title="YOUR DIGITAL GROWTH SCORE"
                description="Opening your result."
            />
            <x-button href="{{ route('audit.results', $audit) }}">See your score</x-button>
        </div>
    @endif
</div>
