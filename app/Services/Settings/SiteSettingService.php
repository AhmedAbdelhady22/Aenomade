<?php

namespace App\Services\Settings;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSettingService
{
    public function get(string $key, mixed $default = null): mixed
    {
        $settings = $this->all();

        return $settings[$key] ?? $default;
    }

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        if (! $this->tableReady()) {
            return [];
        }

        return Cache::remember('site_settings', 3600, function (): array {
            return SiteSetting::query()
                ->orderBy('id')
                ->get()
                ->mapWithKeys(fn (SiteSetting $setting): array => [
                    $setting->key => $this->castValue($setting),
                ])
                ->all();
        });
    }

    public function forgetCache(): void
    {
        Cache::forget('site_settings');
    }

    private function tableReady(): bool
    {
        try {
            return Schema::hasTable('site_settings');
        } catch (\Throwable) {
            return false;
        }
    }

    private function castValue(SiteSetting $setting): mixed
    {
        return match ($setting->type) {
            'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
            'json' => json_decode((string) $setting->value, true) ?: [],
            default => $setting->value,
        };
    }
}
