<x-layouts.public :seo="$seo">
    <x-page-hero
        eyebrow="Services"
        title="The growth system, layer by layer."
        description="Every service belongs to a system: foundation, acquisition, conversion, and compounding growth."
    />

    <x-section>
        <x-container class="flex flex-col gap-16">
            @foreach ($categories as $category)
                <section class="flex flex-col" data-reveal="shift" data-layer="{{ $category->slug }}">
                    <x-section-header
                        :eyebrow="$category->name"
                        :title="$category->tagline"
                        :description="$category->description"
                    />
                    <div class="mt-8 flex flex-col">
                        @foreach ($category->services as $service)
                            <x-service-card :service="$service" :index="$loop->iteration" />
                        @endforeach
                    </div>
                </section>
            @endforeach
        </x-container>
    </x-section>
</x-layouts.public>
