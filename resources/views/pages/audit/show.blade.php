<x-layouts.public :seo="$seo">
    <x-section class="pt-10 sm:pt-16">
        <x-container class="grid gap-12 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)] lg:items-start">
            <div class="max-w-3xl">
                <p class="mb-8 type-instrument text-accent">System scan in progress</p>
                <livewire:growth-audit :audit="$audit" />
            </div>
            <div class="hidden lg:sticky lg:top-28 lg:block">
                <x-growth-core state="audit" />
            </div>
        </x-container>
    </x-section>
</x-layouts.public>
