<x-layouts.public
    :title="$brand->name().' — Services'"
    meta-description="Build, attract, convert, and grow — a database-driven view of the growth system."
>
    <x-page-hero
        eyebrow="Services"
        title="The growth system, layer by layer."
        description="Every service belongs to a system: foundation, acquisition, conversion, and compounding growth."
    />

    <x-section>
        <x-container class="flex flex-col gap-12">
            @foreach ($categories as $category)
                <section class="flex flex-col gap-6" data-reveal>
                    <x-section-header
                        :eyebrow="$category->name"
                        :title="$category->tagline"
                        :description="$category->description"
                    />
                    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($category->services as $service)
                            <x-service-card :service="$service" />
                        @endforeach
                    </div>
                </section>
            @endforeach
        </x-container>
    </x-section>
</x-layouts.public>
