<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Services\Settings\SiteSettingService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SiteSettingCacheTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_settings_are_cached_after_the_first_read(): void
    {
        SiteSetting::factory()->create([
            'key' => 'brand_name',
            'value' => 'Cached Agency',
        ]);

        $settings = app(SiteSettingService::class);

        $this->assertSame('Cached Agency', $settings->get('brand_name'));
        $this->assertTrue(Cache::has(SiteSettingService::CACHE_KEY));
        $this->assertSame('Cached Agency', $settings->get('brand_name'));
        $this->assertSame('Cached Agency', $settings->get('brand_name'));
    }

    public function test_updating_a_setting_invalidates_the_cache(): void
    {
        $setting = SiteSetting::factory()->create([
            'key' => 'tagline',
            'value' => 'Old tagline',
        ]);

        $settings = app(SiteSettingService::class);
        $this->assertSame('Old tagline', $settings->get('tagline'));

        $setting->update(['value' => 'New tagline']);

        $this->assertSame('New tagline', app(SiteSettingService::class)->get('tagline'));
    }

    public function test_deleting_a_setting_invalidates_the_cache(): void
    {
        $setting = SiteSetting::factory()->create([
            'key' => 'phone',
            'value' => '123',
        ]);

        $settings = app(SiteSettingService::class);
        $this->assertSame('123', $settings->get('phone'));

        $setting->delete();

        $this->assertNull(app(SiteSettingService::class)->get('phone'));
    }

    public function test_newly_created_settings_are_reflected_immediately(): void
    {
        SiteSetting::factory()->create([
            'key' => 'brand_name',
            'value' => 'Agency',
        ]);

        $settings = app(SiteSettingService::class);
        $this->assertSame('Agency', $settings->get('brand_name'));
        $this->assertNull($settings->get('cta_primary'));

        SiteSetting::factory()->create([
            'key' => 'cta_primary',
            'value' => 'Start now',
        ]);

        $this->assertSame('Start now', app(SiteSettingService::class)->get('cta_primary'));
    }
}
