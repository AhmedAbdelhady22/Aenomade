<x-layouts.public
    :title="$brand->name().' — Growth Audit'"
    meta-description="Answer a short set of questions. Scoring is deterministic and based only on what you provide."
    robots="noindex, nofollow"
>
    <x-section class="pt-10 sm:pt-16">
        <x-container class="max-w-3xl">
            <livewire:growth-audit :audit="$audit" />
        </x-container>
    </x-section>
</x-layouts.public>
