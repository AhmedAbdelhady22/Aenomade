<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Services\Settings\SiteSettingService;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'brand_name', 'value' => config('brand.name'), 'group' => 'brand'],
            ['key' => 'tagline', 'value' => config('brand.tagline'), 'group' => 'brand'],
            ['key' => 'cta_primary', 'value' => config('brand.cta.primary_arrow'), 'group' => 'cta'],
            ['key' => 'cta_secondary', 'value' => config('brand.cta.secondary'), 'group' => 'cta'],
            ['key' => 'email', 'value' => 'hello@example.com', 'group' => 'contact'],
            ['key' => 'phone', 'value' => '', 'group' => 'contact'],
            ['key' => 'whatsapp', 'value' => '', 'group' => 'contact'],
            ['key' => 'social_links', 'value' => json_encode(new \stdClass), 'type' => 'json', 'group' => 'social'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::query()->updateOrCreate(
                ['key' => $setting['key']],
                [
                    'value' => $setting['value'],
                    'type' => $setting['type'] ?? 'string',
                    'group' => $setting['group'],
                ],
            );
        }

        app(SiteSettingService::class)->forgetCache();
    }
}
