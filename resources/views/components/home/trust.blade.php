<x-section class="border-t border-line">
    <x-container class="grid gap-12 lg:grid-cols-[minmax(0,0.85fr)_minmax(0,1.15fr)] lg:items-end">
        <x-section-header
            eyebrow="Proof"
            title="A system, not a stack of tactics."
            description="We do not invent logos, awards, or client results. Demo work is labeled. The operating model is the proof until live results exist."
            data-reveal="clip"
        />

        <div class="flex flex-col" data-reveal="shift">
            @foreach ([
                ['01', 'BUILD', 'Brand, website, and infrastructure that can convert.'],
                ['02', 'ATTRACT', 'A measurable way to get found — search, media, social, content.'],
                ['03', 'CONVERT', 'A path from attention to inquiry, without leaking the lead.'],
                ['04', 'GROW', 'Analytics, automation, and iteration after the system works.'],
            ] as [$number, $name, $body])
                <article class="index-row grid gap-3 sm:grid-cols-[3.5rem_minmax(0,8rem)_minmax(0,1fr)] sm:items-baseline">
                    <p class="type-instrument text-accent">{{ $number }}</p>
                    <p class="type-overline text-ink">{{ $name }}</p>
                    <p class="text-sm leading-relaxed text-ink-secondary">{{ $body }}</p>
                </article>
            @endforeach
        </div>
    </x-container>
</x-section>
