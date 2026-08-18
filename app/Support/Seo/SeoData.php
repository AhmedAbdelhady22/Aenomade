<?php

namespace App\Support\Seo;

final class SeoData
{
    /**
     * @param  list<array<string, mixed>>  $jsonLd
     */
    public function __construct(
        public string $title,
        public string $description,
        public ?string $canonical = null,
        public ?string $robots = null,
        public ?string $ogImage = null,
        public string $ogType = 'website',
        public array $jsonLd = [],
        public ?string $analyticsEvent = null,
        public ?string $analyticsLabel = null,
    ) {}

    /**
     * @param  list<array<string, mixed>>  $jsonLd
     */
    public function withJsonLd(array $jsonLd): self
    {
        return new self(
            title: $this->title,
            description: $this->description,
            canonical: $this->canonical,
            robots: $this->robots,
            ogImage: $this->ogImage,
            ogType: $this->ogType,
            jsonLd: $jsonLd,
            analyticsEvent: $this->analyticsEvent,
            analyticsLabel: $this->analyticsLabel,
        );
    }
}
