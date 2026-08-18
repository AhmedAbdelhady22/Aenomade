<x-layouts.public
    :title="$brand->name().' — Growth plan'"
    meta-description="Select services, goals, and constraints. The plan is assembled from what you choose — pricing is never invented."
>
    <x-page-hero
        eyebrow="Growth plan"
        title="Build the growth path."
        description="Choose what the business needs. We map it to Foundation, Acquisition, Conversion, and Optimization. Pricing stays custom."
    />

    <x-section>
        <x-container class="max-w-3xl">
            @if ($audit)
                <p class="mb-8 border border-line bg-elevated px-4 py-3 text-sm text-ink-secondary">
                    This plan can use your latest audit score of {{ (int) $audit->overall_score }}/100.
                </p>
            @endif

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
                    :error="$errors->first('digital_presence')"
                >{{ old('digital_presence') }}</x-textarea>

                <fieldset class="flex flex-col gap-4">
                    <legend class="type-overline text-ink-secondary">Services to include</legend>
                    <p class="text-sm text-ink-muted">Optional. Leave blank if you want a path without a service list.</p>
                    @error('services')
                        <p class="text-sm text-danger" role="alert">{{ $message }}</p>
                    @enderror
                    @error('services.*')
                        <p class="text-sm text-danger" role="alert">{{ $message }}</p>
                    @enderror
                    @foreach ($categories as $category)
                        <div class="border border-line bg-surface p-5">
                            <p class="font-display text-sm uppercase tracking-widest text-accent">{{ $category->name }}</p>
                            <div class="mt-4 flex flex-col gap-3">
                                @foreach ($category->services as $service)
                                    <label class="flex min-h-11 items-center gap-3 text-sm text-ink-secondary">
                                        <input
                                            type="checkbox"
                                            name="services[]"
                                            value="{{ $service->id }}"
                                            class="size-4 accent-accent"
                                            @checked(in_array((string) $service->id, array_map('strval', old('services', [])), true))
                                        >
                                        <span>{{ $service->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </fieldset>

                <x-button type="submit">Generate recommended plan</x-button>
            </form>
        </x-container>
    </x-section>
</x-layouts.public>
