<?php

namespace App\Services\Seo;

use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\Service;
use App\Support\Brand;
use App\Support\Seo\SeoData;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class SeoBuilder
{
    public function home(Brand $brand): SeoData
    {
        return $this->page(
            brand: $brand,
            title: $brand->name().' — Digital growth systems',
            description: 'Websites, marketing, and digital systems designed to turn attention into customers.',
            canonical: route('home'),
        );
    }

    public function workIndex(Brand $brand): SeoData
    {
        return $this->page(
            brand: $brand,
            title: 'Work — '.$brand->name(),
            description: 'Case studies and systems in practice. Demo content is labeled — never invented client results.',
            canonical: route('work.index'),
            breadcrumbs: [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Work', 'url' => route('work.index')],
            ],
        );
    }

    public function caseStudy(CaseStudy $caseStudy, Brand $brand): SeoData
    {
        $title = $caseStudy->meta_title ?: $caseStudy->title.' — '.$brand->name();
        $description = $caseStudy->meta_description ?: str($caseStudy->challenge)->stripTags()->limit(160)->value();
        $url = route('work.show', $caseStudy);

        return $this->page(
            brand: $brand,
            title: $title,
            description: $description,
            canonical: $url,
            ogType: 'article',
            breadcrumbs: [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Work', 'url' => route('work.index')],
                ['name' => $caseStudy->title, 'url' => $url],
            ],
            jsonLd: [
                $this->articleSchema($title, $description, $url, $caseStudy->updated_at?->toAtomString()),
            ],
            analyticsEvent: 'case_study_viewed',
            analyticsLabel: $caseStudy->slug,
        );
    }

    public function servicesIndex(Brand $brand): SeoData
    {
        return $this->page(
            brand: $brand,
            title: 'Services — '.$brand->name(),
            description: 'Build, attract, convert, and grow — a service catalog mapped to the growth system.',
            canonical: route('services.index'),
            breadcrumbs: [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Services', 'url' => route('services.index')],
            ],
        );
    }

    public function service(Service $service, Brand $brand): SeoData
    {
        $title = $service->meta_title ?: $service->name.' — '.$brand->name();
        $description = $service->meta_description ?: (string) $service->short_description;
        $url = route('services.show', $service);

        return $this->page(
            brand: $brand,
            title: $title,
            description: $description,
            canonical: $url,
            ogImage: $this->imageUrl($service->og_image),
            breadcrumbs: [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Services', 'url' => route('services.index')],
                ['name' => $service->name, 'url' => $url],
            ],
            jsonLd: [
                [
                    '@type' => 'Service',
                    'name' => $service->name,
                    'description' => $description,
                    'provider' => [
                        '@type' => 'Organization',
                        'name' => $brand->name(),
                        'url' => route('home'),
                    ],
                    'areaServed' => 'Worldwide',
                    'url' => $url,
                ],
            ],
            analyticsEvent: 'service_viewed',
            analyticsLabel: $service->slug,
        );
    }

    public function insightsIndex(Brand $brand): SeoData
    {
        return $this->page(
            brand: $brand,
            title: 'Insights — '.$brand->name(),
            description: 'Notes on growth systems, measurement, and building digital infrastructure that converts.',
            canonical: route('insights.index'),
            breadcrumbs: [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Insights', 'url' => route('insights.index')],
            ],
        );
    }

    public function insight(BlogPost $post, Brand $brand): SeoData
    {
        $title = $post->meta_title ?: $post->title.' — '.$brand->name();
        $description = $post->meta_description ?: (string) $post->excerpt;
        $url = route('insights.show', $post);

        return $this->page(
            brand: $brand,
            title: $title,
            description: $description,
            canonical: $url,
            ogImage: $this->imageUrl($post->featured_image),
            ogType: 'article',
            breadcrumbs: [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Insights', 'url' => route('insights.index')],
                ['name' => $post->title, 'url' => $url],
            ],
            jsonLd: [
                $this->articleSchema(
                    $title,
                    $description,
                    $url,
                    $post->published_at?->toAtomString() ?? $post->updated_at?->toAtomString(),
                    $this->imageUrl($post->featured_image),
                ),
            ],
        );
    }

    public function process(Brand $brand): SeoData
    {
        return $this->page(
            brand: $brand,
            title: 'Process — '.$brand->name(),
            description: 'How we discover, design, build, launch, and optimize growth systems.',
            canonical: route('process'),
            breadcrumbs: [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Process', 'url' => route('process')],
            ],
        );
    }

    public function about(Brand $brand): SeoData
    {
        return $this->page(
            brand: $brand,
            title: 'About — '.$brand->name(),
            description: (string) config('about.approach', $brand->tagline()),
            canonical: route('about'),
            breadcrumbs: [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'About', 'url' => route('about')],
            ],
        );
    }

    public function contact(Brand $brand): SeoData
    {
        return $this->page(
            brand: $brand,
            title: 'Contact — '.$brand->name(),
            description: 'Start a conversation about your growth system.',
            canonical: route('contact.create'),
            breadcrumbs: [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Contact', 'url' => route('contact.create')],
            ],
            analyticsEvent: 'contact_started',
        );
    }

    public function noindex(
        string $title,
        string $description,
        ?string $analyticsEvent = null,
        ?string $analyticsLabel = null,
    ): SeoData {
        return new SeoData(
            title: $title,
            description: $description,
            robots: 'noindex, nofollow',
            analyticsEvent: $analyticsEvent,
            analyticsLabel: $analyticsLabel,
        );
    }

    public function auditCreate(Brand $brand): SeoData
    {
        return $this->noindex(
            $brand->name().' — Growth Audit',
            'Find the biggest leaks in your digital path. About a minute. No email required to start.',
        );
    }

    public function auditShow(Brand $brand): SeoData
    {
        return $this->noindex(
            $brand->name().' — Growth Audit',
            'Answer a short set of questions. Scoring is deterministic and based only on what you provide.',
        );
    }

    public function auditResults(Brand $brand): SeoData
    {
        return $this->noindex(
            $brand->name().' — Audit results',
            'Your growth score and recommended next steps.',
            analyticsEvent: 'audit_completed',
        );
    }

    public function planCreate(Brand $brand): SeoData
    {
        return $this->noindex(
            $brand->name().' — Growth plan',
            'Select services, goals, and constraints. The plan is assembled from what you choose — pricing is never invented.',
            analyticsEvent: 'plan_started',
        );
    }

    public function planShow(Brand $brand, ?string $label = null): SeoData
    {
        return $this->noindex(
            $brand->name().' — Your growth plan',
            'Recommended services mapped to Foundation, Acquisition, Conversion, and Optimization.',
            analyticsEvent: 'plan_completed',
            analyticsLabel: $label,
        );
    }

    public function designSystem(Brand $brand): SeoData
    {
        return $this->noindex(
            $brand->name().' — Design system',
            'Internal visual design system for tokens, type, motion, and components.',
        );
    }

    /**
     * @param  list<array{name: string, url: string}>  $breadcrumbs
     * @param  list<array<string, mixed>>  $jsonLd
     */
    private function page(
        Brand $brand,
        string $title,
        string $description,
        string $canonical,
        string $ogType = 'website',
        ?string $ogImage = null,
        array $breadcrumbs = [],
        array $jsonLd = [],
        ?string $analyticsEvent = null,
        ?string $analyticsLabel = null,
    ): SeoData {
        $schemas = array_merge(
            [$this->organizationSchema($brand)],
            $breadcrumbs !== [] ? [$this->breadcrumbSchema($breadcrumbs)] : [],
            $jsonLd,
        );

        return new SeoData(
            title: $title,
            description: $description,
            canonical: $canonical,
            ogImage: $ogImage ?? $this->defaultImage(),
            ogType: $ogType,
            jsonLd: $schemas,
            analyticsEvent: $analyticsEvent,
            analyticsLabel: $analyticsLabel,
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function organizationSchema(Brand $brand): array
    {
        $schema = [
            '@type' => 'Organization',
            'name' => $brand->name(),
            'url' => route('home'),
            'description' => $brand->tagline(),
        ];

        if ($brand->email()) {
            $schema['email'] = $brand->email();
        }

        if ($brand->phone()) {
            $schema['telephone'] = $brand->phone();
        }

        return $schema;
    }

    /**
     * @param  list<array{name: string, url: string}>  $items
     * @return array<string, mixed>
     */
    private function breadcrumbSchema(array $items): array
    {
        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->values()->map(
                fn (array $item, int $index): array => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'name' => $item['name'],
                    'item' => $item['url'],
                ]
            )->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function articleSchema(
        string $title,
        string $description,
        string $url,
        ?string $publishedAt = null,
        ?string $image = null,
    ): array {
        $schema = [
            '@type' => 'Article',
            'headline' => $title,
            'description' => $description,
            'mainEntityOfPage' => $url,
            'url' => $url,
        ];

        if ($publishedAt !== null) {
            $schema['datePublished'] = $publishedAt;
        }

        if ($image !== null) {
            $schema['image'] = [$image];
        }

        return $schema;
    }

    private function defaultImage(): ?string
    {
        $path = config('seo.default_image');

        return $path ? $this->imageUrl($path) : null;
    }

    private function imageUrl(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }

        return URL::to($path);
    }
}
