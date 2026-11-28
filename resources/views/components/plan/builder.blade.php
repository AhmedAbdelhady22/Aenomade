@props([
    'goals',
    'stages',
    'budgets',
    'timelines',
    'categories',
])

@php
    $initialStep = 1;

    if ($errors->any()) {
        $initialStep = match (true) {
            $errors->has('goal') => 1,
            $errors->has('business_stage') => 2,
            $errors->has('timeline') => 3,
            $errors->has('budget_range') => 4,
            default => 5,
        };
    }

    $oldServices = array_map('strval', old('services', []));
@endphp

<form
    method="POST"
    action="{{ route('plan.store') }}"
    x-cloak
    x-data="planBuilder"
    data-plan="{{ json_encode([
        'step' => (int) $initialStep,
        'goal' => old('goal', ''),
        'business_stage' => old('business_stage', ''),
        'timeline' => old('timeline', ''),
        'budget_range' => old('budget_range', ''),
        'services' => $oldServices,
    ], JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) }}"
    class="flex flex-col gap-10"
>
    @csrf

    <input type="hidden" name="goal" :value="goal">
    <input type="hidden" name="business_stage" :value="business_stage">
    <input type="hidden" name="timeline" :value="timeline">
    <input type="hidden" name="budget_range" :value="budget_range">

    <div>
        <div class="type-overline mb-2 flex items-center justify-between text-ink-secondary">
            <span x-text="labels[step] ?? 'Plan'"></span>
            <span x-text="step + '/' + total"></span>
        </div>
        <div
            class="h-1 bg-elevated"
            role="progressbar"
            :aria-valuenow="step"
            aria-valuemin="1"
            :aria-valuemax="total"
            aria-label="Plan builder"
        >
            <div class="h-full bg-accent transition-[width] duration-ui ease-ui" :style="{ width: progressWidth() }"></div>
        </div>
        <p class="sr-only" aria-live="polite" x-text="'Step ' + step + ' of ' + total"></p>
    </div>

    <div class="flex min-h-[18rem] flex-col gap-8">
        <div x-show="step === 1" data-plan-step="1">
            <div class="flex flex-col gap-6">
                <div>
                    <p class="type-instrument text-accent">01</p>
                    <h2
                        data-plan-title
                        tabindex="-1"
                        class="mt-3 font-display text-heading tracking-tight text-ink"
                    >What's the one outcome that matters?</h2>
                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-ink-secondary">Tap it. We will build the path around that, not a pile of extras.</p>
                    @error('goal')
                        <p class="mt-3 text-sm text-danger" role="alert">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex flex-col" role="group" aria-label="Primary goal">
                    @foreach ($goals as $goal)
                        <button
                            type="button"
                            class="index-row min-h-14 text-left font-display text-sm uppercase tracking-widest"
                            :class="goal === '{{ $goal->value }}' ? 'is-active text-ink' : 'text-ink-secondary hover:text-ink'"
                            :aria-pressed="(goal === '{{ $goal->value }}').toString()"
                            @click="pick('goal', '{{ $goal->value }}')"
                        >{{ $goal->label() }}</button>
                    @endforeach
                </div>
            </div>
        </div>

        <div x-show="step === 2" data-plan-step="2">
            <div class="flex flex-col gap-6">
                <div>
                    <p class="type-instrument text-accent">02</p>
                    <h2 data-plan-title tabindex="-1" class="mt-3 font-display text-heading tracking-tight text-ink">Where is the business right now?</h2>
                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-ink-secondary">Stage changes which leak we close first.</p>
                    @error('business_stage')
                        <p class="mt-3 text-sm text-danger" role="alert">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex flex-col" role="group" aria-label="Business stage">
                    @foreach ($stages as $stage)
                        <button
                            type="button"
                            class="index-row min-h-14 text-left font-display text-sm uppercase tracking-widest"
                            :class="business_stage === '{{ $stage->value }}' ? 'is-active text-ink' : 'text-ink-secondary hover:text-ink'"
                            :aria-pressed="(business_stage === '{{ $stage->value }}').toString()"
                            @click="pick('business_stage', '{{ $stage->value }}')"
                        >{{ $stage->label() }}</button>
                    @endforeach
                </div>
            </div>
        </div>

        <div x-show="step === 3" data-plan-step="3">
            <div class="flex flex-col gap-6">
                <div>
                    <p class="type-instrument text-accent">03</p>
                    <h2 data-plan-title tabindex="-1" class="mt-3 font-display text-heading tracking-tight text-ink">How fast should this move?</h2>
                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-ink-secondary">A deadline keeps the system honest. Ongoing is fine if you are compounding.</p>
                    @error('timeline')
                        <p class="mt-3 text-sm text-danger" role="alert">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex flex-col" role="group" aria-label="Timeline">
                    @foreach ($timelines as $key => $label)
                        <button
                            type="button"
                            class="index-row min-h-14 text-left font-display text-sm uppercase tracking-widest"
                            :class="timeline === '{{ $key }}' ? 'is-active text-ink' : 'text-ink-secondary hover:text-ink'"
                            :aria-pressed="(timeline === '{{ $key }}').toString()"
                            @click="pick('timeline', '{{ $key }}')"
                        >{{ $label }}</button>
                    @endforeach
                </div>
            </div>
        </div>

        <div x-show="step === 4" data-plan-step="4">
            <div class="flex flex-col gap-6">
                <div>
                    <p class="type-instrument text-accent">04</p>
                    <h2 data-plan-title tabindex="-1" class="mt-3 font-display text-heading tracking-tight text-ink">What investment is realistic?</h2>
                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-ink-secondary">Ranges are labels, not published prices.</p>
                    @error('budget_range')
                        <p class="mt-3 text-sm text-danger" role="alert">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex flex-col" role="group" aria-label="Budget range">
                    @foreach ($budgets as $budget)
                        <button
                            type="button"
                            class="index-row min-h-14 text-left font-display text-sm uppercase tracking-widest"
                            :class="budget_range === '{{ $budget->value }}' ? 'is-active text-ink' : 'text-ink-secondary hover:text-ink'"
                            :aria-pressed="(budget_range === '{{ $budget->value }}').toString()"
                            @click="pick('budget_range', '{{ $budget->value }}')"
                        >{{ $budget->label() }}</button>
                    @endforeach
                </div>
            </div>
        </div>

        <div x-show="step === 5" data-plan-step="5">
            <div class="flex flex-col gap-8">
                <div>
                    <p class="type-instrument text-accent">05</p>
                    <h2 data-plan-title tabindex="-1" class="mt-3 font-display text-heading tracking-tight text-ink">Want to steer it, or let the system map it?</h2>
                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-ink-secondary">Optional. Skip the list if you want a path without picking services.</p>
                    @error('services')
                        <p class="mt-3 text-sm text-danger" role="alert">{{ $message }}</p>
                    @enderror
                    @error('services.*')
                        <p class="mt-3 text-sm text-danger" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-8">
                    @foreach ($categories as $category)
                        <fieldset class="flex flex-col">
                            <legend class="type-overline text-accent">{{ $category->name }}</legend>
                            @foreach ($category->services as $service)
                                <x-checkbox
                                    name="services[]"
                                    :value="$service->id"
                                    :label="$service->name"
                                    x-model="services"
                                />
                            @endforeach
                        </fieldset>
                    @endforeach
                </div>

                <x-textarea
                    label="Current digital presence"
                    name="digital_presence"
                    hint="Optional. Website, channels, or what is already in place."
                    placeholder="Website, ads, social — whatever is already live."
                    :error="$errors->first('digital_presence')"
                >{{ old('digital_presence') }}</x-textarea>

                <x-button type="submit">Generate recommended plan</x-button>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-between gap-4" x-show="step > 1">
        <x-button type="button" variant="ghost" @click="go(step - 1)">Back</x-button>
    </div>
</form>

<noscript>
    <form method="POST" action="{{ route('plan.store') }}" class="flex flex-col gap-10">
        @csrf

        <x-select
            label="Primary goal"
            name="goal"
            required
            :error="$errors->first('goal')"
        >
            <option value="">Select a goal</option>
            @foreach ($goals as $goal)
                <option value="{{ $goal->value }}" @selected(old('goal') === $goal->value)>
                    {{ $goal->label() }}
                </option>
            @endforeach
        </x-select>

        <x-select
            label="Business stage"
            name="business_stage"
            required
            :error="$errors->first('business_stage')"
        >
            <option value="">Select a stage</option>
            @foreach ($stages as $stage)
                <option value="{{ $stage->value }}" @selected(old('business_stage') === $stage->value)>
                    {{ $stage->label() }}
                </option>
            @endforeach
        </x-select>

        <x-select
            label="Budget range"
            name="budget_range"
            required
            :error="$errors->first('budget_range')"
            hint="Ranges are labels, not published prices."
        >
            <option value="">Select a range</option>
            @foreach ($budgets as $budget)
                <option value="{{ $budget->value }}" @selected(old('budget_range') === $budget->value)>
                    {{ $budget->label() }}
                </option>
            @endforeach
        </x-select>

        <x-select
            label="Timeline"
            name="timeline"
            required
            :error="$errors->first('timeline')"
        >
            <option value="">Select a timeline</option>
            @foreach ($timelines as $key => $label)
                <option value="{{ $key }}" @selected(old('timeline') === $key)>
                    {{ $label }}
                </option>
            @endforeach
        </x-select>

        <x-textarea
            label="Current digital presence"
            name="digital_presence"
            hint="Optional. Website, channels, or what is already in place."
            placeholder="Website, ads, social — whatever is already live."
            :error="$errors->first('digital_presence')"
        >{{ old('digital_presence') }}</x-textarea>

        <fieldset class="flex flex-col">
            <legend class="type-overline text-ink-secondary">Services to include</legend>
            <p class="mb-4 text-sm text-ink-muted">Optional. Leave blank if you want a path without a service list.</p>
            @foreach ($categories as $category)
                <p class="type-overline mt-6 text-accent">{{ $category->name }}</p>
                @foreach ($category->services as $service)
                    <x-checkbox
                        name="services[]"
                        :value="$service->id"
                        :label="$service->name"
                        :checked="in_array((string) $service->id, $oldServices, true)"
                    />
                @endforeach
            @endforeach
        </fieldset>

        <x-button type="submit">Generate recommended plan</x-button>
    </form>
</noscript>
