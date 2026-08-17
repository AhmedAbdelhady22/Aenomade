<?php

namespace App\Support;

use App\Services\Settings\SiteSettingService;

class Brand
{
    public function __construct(private SiteSettingService $settings) {}

    public function name(): string
    {
        return (string) $this->settings->get('brand_name', config('brand.name'));
    }

    public function tagline(): string
    {
        return (string) $this->settings->get('tagline', config('brand.tagline'));
    }

    public function primaryCta(): string
    {
        return (string) $this->settings->get('cta_primary', config('brand.cta.primary_arrow'));
    }

    public function secondaryCta(): string
    {
        return (string) $this->settings->get('cta_secondary', config('brand.cta.secondary'));
    }

    public function email(): ?string
    {
        $value = $this->settings->get('email');

        return $value !== null && $value !== '' ? (string) $value : null;
    }

    public function phone(): ?string
    {
        $value = $this->settings->get('phone');

        return $value !== null && $value !== '' ? (string) $value : null;
    }

    public function whatsapp(): ?string
    {
        $value = $this->settings->get('whatsapp');

        return $value !== null && $value !== '' ? (string) $value : null;
    }
}
