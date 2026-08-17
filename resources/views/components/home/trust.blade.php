<x-section class="border-t border-line">
    <x-container class="grid gap-12 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)] lg:items-start">
        <x-section-header
            eyebrow="Proof"
            title="A system, not a stack of tactics."
            description="We do not invent logos, awards, or client results. Demo work is labeled. The operating model is the proof until live results exist."
            data-reveal
        />

        <div class="grid gap-4 sm:grid-cols-2" data-reveal>
            @foreach ([
                ['BUILD', 'Brand, website, and infrastructure that can convert.'],
                ['ATTRACT', 'A measurable way to get found — search, media, social, content.'],
                ['CONVERT', 'A path from attention to inquiry, without leaking the lead.'],
                ['GROW', 'Analytics, automation, and iteration after the system works.'],
            ] as [$name, $body])
                <article class="border border-line bg-surface p-6">
                    <p class="type-overline text-accent">{{ $name }}</p>
                    <p class="mt-3 text-sm leading-relaxed text-ink-secondary">{{ $body }}</p>
                </article>
            @endforeach
        </div>
    </x-container>
</x-section>
