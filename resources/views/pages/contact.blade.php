<x-layouts.public
    :title="$brand->name().' — Contact'"
    meta-description="Start a conversation about your growth system. No fake urgency, no invented social proof."
>
    <x-page-hero
        eyebrow="Contact"
        title="Start the conversation."
        description="Tell us what the business needs. We will map it to the system — build, attract, convert, grow."
    />

    <x-section>
        <x-container class="grid gap-12 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)] lg:items-start">
            <div class="flex flex-col gap-6" data-reveal>
                <x-section-header
                    title="Direct contact"
                    description="Use the form for project inquiries. Demo content and placeholder contact details may appear in local environments."
                />
                <dl class="flex flex-col gap-4 text-sm text-ink-secondary">
                    @if ($brand->email())
                        <div>
                            <dt class="type-overline text-ink-muted">Email</dt>
                            <dd class="mt-2"><a href="mailto:{{ $brand->email() }}" class="hover:text-accent">{{ $brand->email() }}</a></dd>
                        </div>
                    @endif
                    @if ($brand->phone())
                        <div>
                            <dt class="type-overline text-ink-muted">Phone</dt>
                            <dd class="mt-2">{{ $brand->phone() }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <div class="border border-line bg-surface p-6 sm:p-8" data-reveal>
                @if (session('status'))
                    <x-toast class="mb-6">{{ session('status') }}</x-toast>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="flex flex-col gap-6">
                    @csrf

                    <x-input
                        label="Name"
                        name="name"
                        :value="old('name')"
                        required
                        :error="$errors->first('name')"
                    />

                    <x-input
                        label="Email"
                        name="email"
                        type="email"
                        :value="old('email')"
                        required
                        :error="$errors->first('email')"
                    />

                    <x-input
                        label="Company"
                        name="company"
                        :value="old('company')"
                        :error="$errors->first('company')"
                    />

                    <x-input
                        label="Website"
                        name="website"
                        type="url"
                        :value="old('website')"
                        hint="Optional. Include https://"
                        :error="$errors->first('website')"
                    />

                    <x-input
                        label="Phone"
                        name="phone"
                        :value="old('phone')"
                        :error="$errors->first('phone')"
                    />

                    <x-select
                        label="Business stage"
                        name="business_stage"
                        :error="$errors->first('business_stage')"
                    >
                        <option value="">Select a stage</option>
                        @foreach ($stages as $stage)
                            <option value="{{ $stage->value }}" @selected(old('business_stage') === $stage->value)>
                                {{ str($stage->name)->headline() }}
                            </option>
                        @endforeach
                    </x-select>

                    <x-textarea
                        label="What do you need?"
                        name="message"
                        required
                        :error="$errors->first('message')"
                    >{{ old('message') }}</x-textarea>

                    <x-button type="submit">Send message</x-button>
                </form>
            </div>
        </x-container>
    </x-section>
</x-layouts.public>
