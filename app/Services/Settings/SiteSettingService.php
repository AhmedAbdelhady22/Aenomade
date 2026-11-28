<?php

namespace App\Services\Settings;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSettingService
{
    public const CACHE_KEY = 'site_settings';

    public const CACHE_TTL = 3600;

    private ?bool $tableExists = null;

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

        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function (): array {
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
        Cache::forget(self::CACHE_KEY);
    }

    private function tableReady(): bool
    {
        if ($this->tableExists !== null) {
            return $this->tableExists;
        }

        try {
            return $this->tableExists = Schema::hasTable('site_settings');
        } catch (\Throwable) {
            return $this->tableExists = false;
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
